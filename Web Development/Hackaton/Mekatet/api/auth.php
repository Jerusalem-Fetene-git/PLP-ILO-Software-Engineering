<?php
require_once __DIR__ . '/../config.php';

$action = $_GET['action'] ?? '';
$db = getDB();

if ($action === 'me') {
    jsonResponse(['user' => currentUser()]);
}

if ($action === 'demo_switch') {
    $input = getJsonInput();
    $userId = (int)($input['user_id'] ?? 1);
    $stmt = $db->prepare("SELECT id, full_name, email, role, origin_country, ethiopia_location, company_name, languages FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    if (!$user) jsonResponse(['error' => 'Demo user not found'], 404);
    $_SESSION['user_id'] = $user['id'];
    jsonResponse(['user' => $user]);
}

if ($action === 'login') {
    $input = getJsonInput();
    $email = trim($input['email'] ?? '');
    $pass = $input['password'] ?? '';
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if (!$user || !password_verify($pass, $user['password_hash'])) {
        jsonResponse(['error' => 'Invalid email or password'], 401);
    }
    $_SESSION['user_id'] = $user['id'];
    unset($user['password_hash']);
    jsonResponse(['user' => $user]);
}

if ($action === 'register') {
    $input = getJsonInput();
    $name = trim($input['full_name'] ?? '');
    $email = trim($input['email'] ?? '');
    $pass = $input['password'] ?? 'mekatet123';
    $role = in_array($input['role'] ?? '', ['refugee', 'employer']) ? $input['role'] : 'refugee';
    $origin = trim($input['origin_country'] ?? 'Sudan');
    $loc = trim($input['ethiopia_location'] ?? 'Addis Ababa');
    $company = trim($input['company_name'] ?? '');

    if (!$name || !$email) {
        jsonResponse(['error' => 'Name and email are required'], 422);
    }

    try {
        $hash = password_hash($pass, PASSWORD_BCRYPT);
        $stmt = $db->prepare("INSERT INTO users (full_name, email, password_hash, role, origin_country, ethiopia_location, company_name) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $hash, $role, $origin, $loc, $company ?: null]);
        $newId = (int)$db->lastInsertId();
        $_SESSION['user_id'] = $newId;

        if ($role === 'refugee') {
            $db->prepare("INSERT INTO compliance_records (user_id, action_plan_json) VALUES (?, ?)")
               ->execute([$newId, json_encode(["Complete your RRS & Fayda Digital ID check to unlock formal work pathways."])]);
        }

        jsonResponse(['user' => currentUser()], 201);
    } catch (PDOException $e) {
        jsonResponse(['error' => 'Email already registered'], 409);
    }
}

if ($action === 'logout') {
    session_destroy();
    jsonResponse(['ok' => true]);
}

jsonResponse(['error' => 'Invalid auth action'], 400);