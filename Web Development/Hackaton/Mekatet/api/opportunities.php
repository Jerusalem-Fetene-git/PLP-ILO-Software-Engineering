<?php
require_once __DIR__ . '/../config.php';

$user = currentUser();
if (!$user) jsonResponse(['error' => 'Authentication required'], 401);

$db = getDB();
$action = $_GET['action'] ?? 'list';

function computeMatch(array $skills, string $reqSkillsStr): int {
    if (empty($skills)) return 60;
    $req = array_map('trim', explode(',', strtolower($reqSkillsStr)));
    $cand = array_map('strtolower', $skills);
    $hits = 0;
    foreach ($req as $r) {
        foreach ($cand as $c) {
            if (str_contains($c, $r) || str_contains($r, $c)) {
                $hits++;
                break;
            }
        }
    }
    $ratio = count($req) > 0 ? ($hits / count($req)) : 0;
    return min(98, max(62, 65 + (int)round($ratio * 33)));
}

if ($action === 'list') {
    $opps = $db->query("SELECT * FROM opportunities ORDER BY id DESC")->fetchAll();

    if ($user['role'] === 'refugee') {
        $pStmt = $db->prepare("SELECT competency_tags FROM skills_passports WHERE user_id = ?");
        $pStmt->execute([$user['id']]);
        $passport = $pStmt->fetch();
        $tags = $passport ? (json_decode($passport['competency_tags'], true) ?: []) : [];

        $appStmt = $db->prepare("SELECT opportunity_id, status FROM applications WHERE refugee_id = ?");
        $appStmt->execute([$user['id']]);
        $apps = [];
        foreach ($appStmt->fetchAll() as $a) {
            $apps[$a['opportunity_id']] = $a['status'];
        }

        foreach ($opps as &$o) {
            $o['match_score'] = computeMatch($tags, $o['required_skills']);
            $o['application_status'] = $apps[$o['id']] ?? null;
        }
        usort($opps, fn($a, $b) => $b['match_score'] <=> $a['match_score']);
        jsonResponse(['opportunities' => $opps]);
    } else {
        // Employer view: return opportunities + verified refugee talent pool + incoming applications
        $talent = $db->query("
            SELECT u.id, u.full_name, u.origin_country, u.ethiopia_location, u.languages,
                   sp.profession, sp.years_exp, sp.ethiopian_tvet_equivalent, sp.ai_verified_score,
                   sp.competency_tags, sp.passport_slug, sp.is_verified,
                   COALESCE(cr.readiness_score, 0) AS readiness_score
            FROM users u
            JOIN skills_passports sp ON sp.user_id = u.id
            LEFT JOIN compliance_records cr ON cr.user_id = u.id
            WHERE u.role = 'refugee'
            ORDER BY sp.ai_verified_score DESC
        ")->fetchAll();

        foreach ($talent as &$t) {
            $t['competency_tags'] = json_decode($t['competency_tags'], true) ?: [];
        }

        $appStmt = $db->prepare("
            SELECT a.id AS application_id, a.status, a.match_score, a.applied_at,
                   o.title AS opp_title, u.full_name AS candidate_name, sp.profession, sp.passport_slug,
                   sp.ai_verified_score, COALESCE(cr.readiness_score, 0) AS readiness_score
            FROM applications a
            JOIN opportunities o ON o.id = a.opportunity_id
            JOIN users u ON u.id = a.refugee_id
            LEFT JOIN skills_passports sp ON sp.user_id = u.id
            LEFT JOIN compliance_records cr ON cr.user_id = u.id
            WHERE o.employer_id = ?
            ORDER BY a.applied_at DESC
        ");
        $appStmt->execute([$user['id']]);
        $incoming = $appStmt->fetchAll();

        jsonResponse(['opportunities' => $opps, 'talent' => $talent, 'incoming_applications' => $incoming]);
    }
}

if ($action === 'apply') {
    $input = getJsonInput();
    $oppId = (int)($input['opportunity_id'] ?? 0);
    $matchScore = (int)($input['match_score'] ?? 80);

    $stmt = $db->prepare("INSERT IGNORE INTO applications (opportunity_id, refugee_id, match_score, status) VALUES (?, ?, ?, 'pending')");
    $stmt->execute([$oppId, $user['id'], $matchScore]);
    jsonResponse(['ok' => true, 'status' => 'pending']);
}

if ($action === 'create') {
    if ($user['role'] !== 'employer') jsonResponse(['error' => 'Employers only'], 403);
    $input = getJsonInput();
    $title = trim($input['title'] ?? '');
    $type = in_array($input['opp_type'] ?? '', ['apprenticeship', 'full_time', 'remote_contract']) ? $input['opp_type'] : 'apprenticeship';
    $loc = trim($input['location'] ?? $user['ethiopia_location']);
    $skills = trim($input['required_skills'] ?? '');
    $stipend = trim($input['stipend_etb'] ?? '15,000 ETB / month');
    $weeks = (int)($input['duration_weeks'] ?? 12);
    $desc = trim($input['description'] ?? '');

    if (!$title || !$skills) jsonResponse(['error' => 'Title and required skills are needed'], 422);

    $stmt = $db->prepare("INSERT INTO opportunities (employer_id, company_name, title, opp_type, location, required_skills, stipend_etb, duration_weeks, ilo_r208_compliant, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1, ?)");
    $stmt->execute([$user['id'], $user['company_name'] ?: $user['full_name'], $title, $type, $loc, $skills, $stipend, $weeks, $desc]);
    jsonResponse(['ok' => true, 'id' => $db->lastInsertId()], 201);
}

if ($action === 'update_status') {
    if ($user['role'] !== 'employer') jsonResponse(['error' => 'Employers only'], 403);
    $input = getJsonInput();
    $appId = (int)($input['application_id'] ?? 0);
    $status = in_array($input['status'] ?? '', ['pending', 'shortlisted', 'accepted']) ? $input['status'] : 'shortlisted';
    $stmt = $db->prepare("UPDATE applications SET status = ? WHERE id = ?");
    $stmt->execute([$status, $appId]);
    jsonResponse(['ok' => true, 'status' => $status]);
}

jsonResponse(['error' => 'Invalid action'], 400);