<?php
// ════════════════════════════════════════
// login.php — Autenticação via MySQL
// ════════════════════════════════════════
require_once 'config.php';

// Configura cookie de sessão antes de qualquer output
session_set_cookie_params([
    'lifetime' => SESSION_LIFETIME,
    'path'     => '/',
    'secure'   => true,
    'httponly' => true,
    'samesite' => 'Strict',
]);
session_name('kcs_sess');
session_start();

// Já logado?
if (!empty($_SESSION['uid'])) {
    header('Location: home.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['senha'] ?? '';

    if ($user && $pass) {
        try {
            $st = db()->prepare(
                "SELECT id, nome, senha_hash, ativo FROM usuarios WHERE username = ? LIMIT 1"
            );
            $st->execute([$user]);
            $row = $st->fetch();

            if ($row && $row['ativo'] && password_verify($pass, $row['senha_hash'])) {
                session_regenerate_id(true);

                $_SESSION['uid']     = $row['id'];
                $_SESSION['nome']    = $row['nome'];
                $_SESSION['expires'] = time() + SESSION_LIFETIME;

                $token = bin2hex(random_bytes(32));
                db()->prepare(
                    "INSERT INTO sessoes (token, usuario_id, expira_em, ip)
                     VALUES (?, ?, DATE_ADD(NOW(), INTERVAL ? SECOND), ?)"
                )->execute([
                    $token,
                    $row['id'],
                    SESSION_LIFETIME,
                    $_SERVER['REMOTE_ADDR'] ?? null
                ]);

                db()->prepare("UPDATE usuarios SET ultimo_login = NOW() WHERE id = ?")
                    ->execute([$row['id']]);

                header('Location: home.php');
                exit;
            } else {
                $erro = 'Usuário ou senha incorretos.';
                sleep(1);
            }
        } catch (Exception $e) {
            $erro = 'Erro de conexão. Tente novamente.';
        }
    } else {
        $erro = 'Preencha todos os campos.';
    }
}

$shake = $erro ? ' shake' : '';
$uVal  = htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8');
$eHtml = $erro ? '⚠ ' . $erro : '';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>KCS PSI — Acesso</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#080c12; --s1:#0d1520; --s2:#121d2e;
  --brd:#1e2f45; --brd2:#253a54;
  --tx:#e2eaf4; --tx2:#8ba4be; --tx3:#4d6a84;
  --red:#e03a2a; --red2:#f06050; --teal:#0a9e8c; --r:10px
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html,body{
  height:100%;
  background:var(--bg);
  color:var(--tx);
  font-family:'Plus Jakarta Sans',system-ui,sans-serif;
  font-size:14px
}
body::before{
  content:'';
  position:fixed;
  inset:0;
  background:
    radial-gradient(ellipse at 20% 50%,rgba(10,158,140,.06),transparent 60%),
    radial-gradient(ellipse at 80% 20%,rgba(224,58,42,.05),transparent 50%);
  pointer-events:none
}
.wrap{
  min-height:100vh;
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  padding:24px 16px
}
.brand{
  display:flex;
  flex-direction:column;
  align-items:center;
  margin-bottom:32px
}
.brand-icon{
  width:56px;
  height:56px;
  background:linear-gradient(135deg,var(--red),var(--red2));
  border-radius:16px;
  display:flex;
  align-items:center;
  justify-content:center;
  font-weight:800;
  font-size:16px;
  color:#fff;
  letter-spacing:.3px;
  box-shadow:
    0 0 0 1px rgba(255,255,255,.08),
    0 8px 24px rgba(224,58,42,.3);
  margin-bottom:14px
}
.brand-name{
  font-size:22px;
  font-weight:800;
  color:#fff;
  letter-spacing:-.4px;
  margin-bottom:4px
}
.brand-sub{
  font-size:12px;
  color:var(--tx3);
  font-family:'JetBrains Mono',monospace;
  letter-spacing:.4px;
  text-align:center
}
.card{
  background:var(--s1);
  border:1px solid var(--brd);
  border-radius:18px;
  padding:32px;
  width:100%;
  max-width:380px;
  box-shadow:0 16px 48px rgba(0,0,0,.4)
}
.card-title{
  font-size:16px;
  font-weight:700;
  color:var(--tx);
  margin-bottom:6px
}
.card-sub{
  font-size:12px;
  color:var(--tx3);
  margin-bottom:24px;
  line-height:1.5
}
.field{margin-bottom:14px}
.fl{
  display:block;
  font-size:10px;
  font-weight:700;
  letter-spacing:.8px;
  text-transform:uppercase;
  color:var(--tx3);
  margin-bottom:6px
}
.fw{position:relative}
.fi{
  position:absolute;
  left:12px;
  top:50%;
  transform:translateY(-50%);
  font-size:15px;
  opacity:.5;
  pointer-events:none
}
input{
  width:100%;
  padding:10px 12px 10px 38px;
  background:var(--s2);
  border:1.5px solid var(--brd2);
  border-radius:var(--r);
  color:var(--tx);
  font-size:14px;
  font-family:'Plus Jakarta Sans',sans-serif;
  outline:none;
  transition:all .2s
}
input::placeholder{color:var(--tx3)}
input:focus{
  border-color:var(--teal);
  background:#111d2e;
  box-shadow:0 0 0 3px rgba(10,158,140,.12)
}
input.err{
  border-color:var(--red);
  box-shadow:0 0 0 3px rgba(224,58,42,.12)
}
.ptg{
  position:absolute;
  right:12px;
  top:50%;
  transform:translateY(-50%);
  background:none;
  border:none;
  color:var(--tx3);
  cursor:pointer;
  font-size:14px;
  padding:0;
  transition:color .15s
}
.ptg:hover{color:var(--tx2)}
.em{
  font-size:12px;
  color:var(--red2);
  min-height:18px;
  margin-bottom:4px
}
.btn{
  width:100%;
  padding:11px;
  background:linear-gradient(135deg,var(--red),var(--red2));
  color:#fff;
  border:none;
  border-radius:var(--r);
  font-size:14px;
  font-weight:700;
  font-family:'Plus Jakarta Sans',sans-serif;
  cursor:pointer;
  transition:all .2s;
  box-shadow:0 4px 16px rgba(224,58,42,.3);
  margin-top:6px
}
.btn:hover{
  opacity:.92;
  transform:translateY(-1px)
}
.footer{
  margin-top:28px;
  font-size:11px;
  color:var(--tx3);
  text-align:center;
  line-height:1.6;
  font-family:'JetBrains Mono',monospace
}
@keyframes shake{
  0%,100%{transform:translateX(0)}
  20%{transform:translateX(-8px)}
  40%{transform:translateX(8px)}
  60%{transform:translateX(-5px)}
  80%{transform:translateX(5px)}
}
.shake{animation:shake .4s ease}
@media(max-width:440px){
  .card{padding:24px 20px;border-radius:14px}
}
</style>
</head>
<body>
<div class="wrap">
  <div class="brand">
    <div class="brand-icon">KCS</div>
    <div class="brand-name">KCS PSI</div>
    <div class="brand-sub">Sistema de Correção Psicológica · Acesso Restrito</div>
  </div>

  <div class="card<?= $shake ?>" id="card">
    <div class="card-title">Entrar</div>
    <div class="card-sub">Acesso exclusivo para profissionais autorizados.</div>

    <form method="POST">
      <div class="field">
        <label class="fl">Usuário</label>
        <div class="fw">
          <span class="fi">👤</span>
          <input
            type="text"
            name="username"
            placeholder="Seu usuário"
            autocomplete="username"
            value="<?= $uVal ?>"
            class="<?= $erro ? 'err' : '' ?>"
          >
        </div>
      </div>

      <div class="field">
        <label class="fl">Senha</label>
        <div class="fw">
          <span class="fi">🔒</span>
          <input
            type="password"
            name="senha"
            id="pw"
            placeholder="••••••••"
            autocomplete="current-password"
            class="<?= $erro ? 'err' : '' ?>"
          >
          <button class="ptg" type="button" onclick="togglePw(event)">👁</button>
        </div>
      </div>

      <div class="em"><?= htmlspecialchars($eHtml, ENT_QUOTES, 'UTF-8') ?></div>
      <button class="btn" type="submit">Entrar →</button>
    </form>
  </div>

  <div class="footer">
    kcspsi.com.br &nbsp;·&nbsp; Uso profissional exclusivo<br>
    Plataforma de avaliação psicológica
  </div>
</div>

<script>
function togglePw(ev){
  const i = document.getElementById('pw');
  const s = i.type === 'password';
  i.type = s ? 'text' : 'password';
  ev.currentTarget.textContent = s ? '🙈' : '👁';
}

document.addEventListener('DOMContentLoaded', () => {
  const u = document.querySelector('input[name="username"]');
  const p = document.getElementById('pw');
  (u.value ? p : u).focus();
});
</script>
</body>
</html>