<?php
require_once __DIR__ . '/../config.php';
$db = getDB();

$passports = (int)$db->query("SELECT COUNT(*) FROM skills_passports WHERE is_verified = 1")->fetchColumn();
$compliant = (int)$db->query("SELECT COUNT(*) FROM compliance_records WHERE readiness_score >= 75")->fetchColumn();
$opps = (int)$db->query("SELECT COUNT(*) FROM opportunities")->fetchColumn();
$matches = (int)$db->query("SELECT COUNT(*) FROM applications")->fetchColumn();

jsonResponse([
    'verified_passports' => $passports,
    'compliance_ready' => $compliant,
    'active_opportunities' => $opps,
    'talent_matches' => $matches
]);