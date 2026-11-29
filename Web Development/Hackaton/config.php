<?php
// config.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Database Configuration (XAMPP / Laragon Default)
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'mekatet_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// 2. Optional Live AI Keys (Leave empty to use built-in Smart Ethiopian Domain Engine)
define('GEMINI_API_KEY', ''); // Optional: Google Gemini API Key
define('OPENAI_API_KEY', ''); // Optional: OpenAI API Key

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    }
    return $pdo;
}

function jsonResponse(array $data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function getJsonInput(): array {
    $raw = file_get_contents('php://input');
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function e(?string $str): string {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

function currentUser(): ?array {
    if (empty($_SESSION['user_id'])) return null;
    $stmt = getDB()->prepare("SELECT id, full_name, email, role, origin_country, ethiopia_location, company_name, languages FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    return $user ?: null;
}

/**
 * Calls Live LLM (Gemini or OpenAI) if configured; otherwise returns null so smart local engine handles it.
 */
function callLiveAI(string $systemPrompt, string $userPrompt, bool $expectJson = true): ?string {
    if (!empty(GEMINI_API_KEY)) {
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . urlencode(GEMINI_API_KEY);
        $payload = [
            "contents" => [[
                "parts" => [["text" => $systemPrompt . "\n\nUser Input:\n" . $userPrompt]]
            ]],
            "generationConfig" => $expectJson ? ["responseMimeType" => "application/json"] : []
        ];
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ["Content-Type: application/json"],
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_TIMEOUT => 20
        ]);
        $res = curl_exec($ch);
        curl_close($ch);
        if ($res) {
            $json = json_decode($res, true);
            $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? null;
            if ($text) return $text;
        }
    }

    if (!empty(OPENAI_API_KEY)) {
        $url = "https://api.openai.com/v1/chat/completions";
        $payload = [
            "model" => "gpt-4o-mini",
            "messages" => [
                ["role" => "system", "content" => $systemPrompt],
                ["role" => "user", "content" => $userPrompt]
            ]
        ];
        if ($expectJson) {
            $payload["response_format"] = ["type" => "json_object"];
        }
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "Authorization: Bearer " . OPENAI_API_KEY
            ],
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_TIMEOUT => 20
        ]);
        $res = curl_exec($ch);
        curl_close($ch);
        if ($res) {
            $json = json_decode($res, true);
            $text = $json['choices'][0]['message']['content'] ?? null;
            if ($text) return $text;
        }
    }
    return null;
}