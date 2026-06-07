<?php
// ════════════════════════════════════════
// config.php — ⚠ NÃO fazer commit/upload público
// ════════════════════════════════════════

// ── MySQL ──
define('DB_HOST', 'localhost');
define('DB_NAME', 'kcs_v3');
define('DB_USER', 'SEU_USUARIO_MYSQL');
define('DB_PASS', 'SUA_SENHA_MYSQL');

// ── OpenAI API (usado em ai_conclusao.php — Vineland) ──
define('OPENAI_KEY', 'sk-COLE_SUA_CHAVE_AQUI');

// ── Anthropic API (usado em tat_ai.php — TAT) ──
// Obtenha em: https://console.anthropic.com/settings/keys
define('ANTHROPIC_KEY', 'sk-ant-COLE_SUA_CHAVE_AQUI');

// ── Sessão ──
define('SESSION_LIFETIME', 8 * 3600);

// ── Conexão singleton ──
function db(): PDO {
    static $pdo;
    if (!$pdo) {
        $pdo = new PDO(
            "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4",
            DB_USER, DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
             PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
             PDO::ATTR_EMULATE_PREPARES => false]
        );
    }
    return $pdo;
}

function jsonOut(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
