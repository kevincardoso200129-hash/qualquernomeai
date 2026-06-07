<?php
// ════════════════════════════════════════
// auth_check.php — Valida sessão (chamado pelo JS)
// ════════════════════════════════════════
require_once 'config.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

session_set_cookie_params(['lifetime'=>SESSION_LIFETIME,'path'=>'/','secure'=>true,'httponly'=>true,'samesite'=>'Strict']);
session_name('kcs_sess');
session_start();

$uid     = $_SESSION['uid']     ?? null;
$expires = $_SESSION['expires'] ?? 0;

if ($uid && time() < $expires) {
    echo json_encode(['ok' => true, 'nome' => $_SESSION['nome'] ?? '']);
} else {
    session_destroy();
    echo json_encode(['ok' => false]);
}
