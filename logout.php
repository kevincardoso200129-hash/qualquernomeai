<?php
// ════════════════════════════════════════
// logout.php — Encerra sessão
// ════════════════════════════════════════
require_once 'config.php';
session_set_cookie_params(['lifetime'=>SESSION_LIFETIME,'path'=>'/','secure'=>true,'httponly'=>true,'samesite'=>'Strict']);
session_name('kcs_sess');
session_start();

// Remove token da DB
if (!empty($_SESSION['uid'])) {
    try {
        db()->prepare("DELETE FROM sessoes WHERE usuario_id=?")->execute([$_SESSION['uid']]);
    } catch (Exception $e) {}
}

session_destroy();
setcookie('kcs_sess', '', time()-3600, '/', '', true, true);
header('Location: login.php');
exit;
