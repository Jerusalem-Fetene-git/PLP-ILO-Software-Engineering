<?php
require_once __DIR__ . '/../config.php';

$user = currentUser();
if (!$user) jsonResponse(['error' => 'Authentication required'], 401);

$db = getDB();
$action = $_GET['action'] ?? 'get';

if ($action === 'get') {
    $stmt = $db->prepare("SELECT * FROM compliance_records WHERE user_id = ?");
    $stmt->execute([$user['id']]);
    $rec = $stmt->fetch();
    if (!$rec) {
        $rec = [
            'has_rrs_id' => 0, 'has_fayda_id' => 0, 'fayda_last4' => '',
            'has_tin' => 0, 'has_bank_telebirr' => 0, 'readiness_score' => 0,
            'action_plan_json' => json_encode(["Start by verifying your RRS registration & Fayda Digital ID."])
        ];
    }
    $rec['action_plan'] = json_decode($rec['action_plan_json'], true) ?: [];
    jsonResponse(['compliance' => $rec]);
}

if ($action === 'save') {
    $input = getJsonInput();
    $rrs = !empty($input['has_rrs_id']) ? 1 : 0;
    $fayda = !empty($input['has_fayda_id']) ? 1 : 0;
    $last4 = preg_replace('/[^0-9]/', '', substr($input['fayda_last4'] ?? '', 0, 4));
    $tin = !empty($input['has_tin']) ? 1 : 0;
    $bank = !empty($input['has_bank_telebirr']) ? 1 : 0;

    $score = ($rrs * 25) + ($fayda * 30) + ($tin * 25) + ($bank * 20);
    $plan = [];
    if (!$rrs) $plan[] = "Register with Ethiopia's Refugees and Returnees Service (RRS) to obtain recognized refugee/asylum seeker proof under Proclamation No. 1110/2019.";
    if (!$fayda) $plan[] = "Book an RRS + NIDP Fayda Digital ID enrollment slot in {$user['ethiopia_location']} to get your 12-digit Fayda Unique ID.";
    if (!$tin) $plan[] = "Present your Fayda ID & RRS proof at the Ministry of Revenue / Regional Revenue Bureau to receive your Tax Identification Number (TIN).";
    if (!$bank) $plan[] = "Open a Commercial Bank of Ethiopia (CBE) account or verify Telebirr using your Fayda ID (mandatory under National Bank of Ethiopia rules).";
    if ($score === 100) $plan[] = "100% Compliant! You are legally ready for formal employment, remote contracts, and ILO R-208 apprenticeships under Directive No. 1019/2024.";

    $stmt = $db->prepare("
        INSERT INTO compliance_records (user_id, has_rrs_id, has_fayda_id, fayda_last4, has_tin, has_bank_telebirr, readiness_score, action_plan_json)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            has_rrs_id = VALUES(has_rrs_id),
            has_fayda_id = VALUES(has_fayda_id),
            fayda_last4 = VALUES(fayda_last4),
            has_tin = VALUES(has_tin),
            has_bank_telebirr = VALUES(has_bank_telebirr),
            readiness_score = VALUES(readiness_score),
            action_plan_json = VALUES(action_plan_json)
    ");
    $stmt->execute([$user['id'], $rrs, $fayda, $last4, $tin, $bank, $score, json_encode($plan)]);

    jsonResponse([
        'compliance' => [
            'has_rrs_id' => $rrs, 'has_fayda_id' => $fayda, 'fayda_last4' => $last4,
            'has_tin' => $tin, 'has_bank_telebirr' => $bank, 'readiness_score' => $score,
            'action_plan' => $plan
        ]
    ]);
}

if ($action === 'copilot') {
    $input = getJsonInput();
    $question = trim($input['question'] ?? '');
    if (!$question) jsonResponse(['error' => 'Please enter a question.'], 422);

    $sysPrompt = "You are Mekatet's Ethiopian Refugee Labor & Legal Copilot. Ground answers strictly in Ethiopia's Refugees Proclamation No. 1110/2019, Directive No. 1019/2024 (Right to Work of Recognized Refugees and Asylum Seekers), RRS & NIDP Fayda Digital ID integration (required for TIN, SIM cards, and NBE bank accounts), ETA foreign credential equivalence alternatives, and ILO Recommendation No. 208 apprenticeships. Be concise, accurate, and practical for both refugees and Ethiopian HR managers.";

    $answer = callLiveAI($sysPrompt, $question, false);

    if (!$answer) {
        $q = strtolower($question);
        if (str_contains($q, 'fayda') || str_contains($q, 'bank') || str_contains($q, 'telebirr') || str_contains($q, 'tin')) {
            $answer = "**Fayda Digital ID & Financial Access in Ethiopia:** Under the RRS-NIDP-UNHCR integration, recognized refugees receive a 12-digit **Fayda ID**. Since National Bank of Ethiopia & Ministry of Revenue rules require Fayda for new KYC, your Fayda ID unlocks: (1) a **TIN** for legal payroll/taxation, (2) a **CBE / private bank account or Telebirr** to receive salaries, and (3) **Ethio Telecom SIM** registration.";
        } elseif (str_contains($q, 'hire') || str_contains($q, 'employer') || str_contains($q, 'legal') || str_contains($q, '1019') || str_contains($q, 'permit')) {
            $answer = "**Hiring Refugees Legally (Directive No. 1019/2024):** Under Ethiopia's **Refugees Proclamation No. 1110/2019** and **Directive No. 1019/2024**, Ethiopian employers can legally employ or contract recognized refugees and asylum seekers with valid RRS documentation and work authorization pathways overseen by RRS and the Ministry of Labor and Skills (MoLS). Use Mekatet's printable **Employer Legal Assurance & ILO R-208 Contract Pack** on any candidate's Skills Passport for HR compliance.";
        } elseif (str_contains($q, 'degree') || str_contains($q, 'eta') || str_contains($q, 'certificate') || str_contains($q, 'paper')) {
            $answer = "**Missing Foreign Paperwork & ETA Alternatives:** Ethiopia's **Education and Training Authority (ETA)** normally requires MoFA-authenticated originals. When refugees flee conflict without stamped transcripts, Mekatet bridges the gap by running scenario-based competency verification mapped to **MoLS TVET Occupational Standards** and pairing candidates with **ILO Recommendation No. 208 paid apprenticeships** so employers verify real skills on the job.";
        } else {
            $answer = "**Ethiopian Right-to-Work Summary:** Under **Directive No. 1019/2024** and the national **Makatet** inclusion roadmap, skilled refugees can transition into formal work or ILO R-208 apprenticeships by completing 4 steps: (1) Valid RRS ID, (2) 12-digit **Fayda Digital ID**, (3) Ministry of Revenue **TIN**, and (4) **Bank/Telebirr** account. Ask me specifically about *Fayda*, *Directive 1019/2024*, *TIN/Banking*, or *ETA Credentials*!";
        }
    }

    jsonResponse(['answer' => $answer]);
}

jsonResponse(['error' => 'Invalid compliance action'], 400);