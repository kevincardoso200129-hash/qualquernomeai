<?php
// ════════════════════════════════════════
// config.php — ⚠ NÃO fazer commit/upload público
// ════════════════════════════════════════

// ── MySQL (dados da Hostinger → Banco de Dados) ──
define('DB_HOST', 'localhost');
define('DB_NAME', 'u999294674_kcs_v3');
define('DB_USER', 'u999294674_Kevin');   // ex: u123456789_kcs
define('DB_PASS', 'Tiburcio29@');

// ── OpenAI API ──
define('OPENAI_KEY', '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');
// Obtenha em: https://platform.openai.com/api-keys

// ── Sessão ──
define('SESSION_LIFETIME', 8 * 3600);   // 8 horas em segundos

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

// ── Retorna JSON e encerra ──
function jsonOut(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
