<?php
// ════════════════════════════════════════
// home.php — Dashboard principal (pós-login)
// ════════════════════════════════════════
require_once 'config.php';
session_set_cookie_params(['lifetime'=>SESSION_LIFETIME,'path'=>'/','secure'=>true,'httponly'=>true,'samesite'=>'Strict']);
session_name('kcs_sess');
session_start();
if (empty($_SESSION['uid']) || time() >= ($_SESSION['expires'] ?? 0)) {
    session_destroy(); header('Location: login.php'); exit;
}
$nome = htmlspecialchars($_SESSION['nome'] ?? 'Usuário');
$primeiroNome = explode(' ', $nome)[0];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>KCS PSI — Painel</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
<style>
:root{--bg:#080c12;--s1:#0d1520;--s2:#121d2e;--brd:#1e2f45;--brd2:#253a54;--tx:#e2eaf4;--tx2:#8ba4be;--tx3:#4d6a84;--red:#e03a2a;--red2:#f06050;--teal:#0a9e8c;--teal2:#0cc5b0;--gold:#c9963a;--r:10px}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html,body{min-height:100%;background:var(--bg);color:var(--tx);font-family:'Plus Jakarta Sans',system-ui,sans-serif;font-size:14px}
body::before{content:'';position:fixed;inset:0;background:radial-gradient(ellipse at 10% 60%,rgba(10,158,140,.05),transparent 55%),radial-gradient(ellipse at 90% 10%,rgba(224,58,42,.04),transparent 50%);pointer-events:none}

/* ── NAVBAR ── */
.nav{position:sticky;top:0;z-index:100;background:rgba(8,12,18,.85);backdrop-filter:blur(16px);border-bottom:1px solid var(--brd);padding:0 24px;display:flex;align-items:center;justify-content:space-between;height:56px}
.nav-brand{display:flex;align-items:center;gap:10px}
.nav-icon{width:32px;height:32px;background:linear-gradient(135deg,var(--red),var(--red2));border-radius:8px;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:11px;color:#fff;letter-spacing:-.5px}
.nav-name{font-size:14px;font-weight:700;color:#fff}
.nav-right{display:flex;align-items:center;gap:16px}
.nav-user{font-size:12px;color:var(--tx3);font-family:'JetBrains Mono',monospace}
.nav-user span{color:var(--tx2)}
.btn-logout{background:none;border:1px solid var(--brd2);border-radius:6px;color:var(--tx3);font-size:11px;font-family:'Plus Jakarta Sans',sans-serif;padding:5px 12px;cursor:pointer;transition:all .2s}
.btn-logout:hover{border-color:var(--red);color:var(--red2)}

/* ── MAIN ── */
.main{max-width:1000px;margin:0 auto;padding:40px 24px 60px}

/* ── HERO ── */
.hero{margin-bottom:40px}
.hero-eyebrow{font-size:11px;font-family:'JetBrains Mono',monospace;color:var(--teal);letter-spacing:.8px;text-transform:uppercase;margin-bottom:10px}
.hero-title{font-size:28px;font-weight:800;color:#fff;letter-spacing:-.5px;margin-bottom:8px}
.hero-title span{background:linear-gradient(90deg,var(--teal),var(--teal2));-webkit-background-clip:text;-webkit-text-fill-color:transparent}
.hero-sub{font-size:13px;color:var(--tx3);line-height:1.6}

/* ── SECTION ── */
.section-title{font-size:11px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;color:var(--tx3);font-family:'JetBrains Mono',monospace;margin-bottom:16px;padding-bottom:10px;border-bottom:1px solid var(--brd)}

/* ── GRID ── */
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px;margin-bottom:40px}

/* ── TEST CARD ── */
.card{background:var(--s1);border:1px solid var(--brd);border-radius:14px;padding:24px;display:flex;flex-direction:column;gap:16px;transition:all .25s;cursor:pointer;text-decoration:none;position:relative;overflow:hidden}
.card::before{content:'';position:absolute;inset:0;opacity:0;transition:opacity .3s;border-radius:14px}
.card:hover{transform:translateY(-2px);box-shadow:0 12px 40px rgba(0,0,0,.35)}
.card.teal::before{background:radial-gradient(ellipse at top left,rgba(10,158,140,.08),transparent 60%)}
.card.red::before{background:radial-gradient(ellipse at top left,rgba(224,58,42,.07),transparent 60%)}
.card.gray{opacity:.55;cursor:not-allowed}
.card.gray:hover{transform:none;box-shadow:none}
.card:not(.gray):hover::before{opacity:1}
.card:not(.gray):hover{border-color:var(--brd2)}

.card-header{display:flex;align-items:flex-start;justify-content:space-between;gap:12px}
.card-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0}
.card-icon.teal{background:rgba(10,158,140,.15);border:1px solid rgba(10,158,140,.25)}
.card-icon.red{background:rgba(224,58,42,.12);border:1px solid rgba(224,58,42,.2)}
.card-icon.gray{background:rgba(255,255,255,.05);border:1px solid var(--brd)}
.badge{font-size:10px;font-weight:700;font-family:'JetBrains Mono',monospace;padding:3px 9px;border-radius:20px;letter-spacing:.3px}
.badge.ok{background:rgba(10,158,140,.15);color:var(--teal2);border:1px solid rgba(10,158,140,.25)}
.badge.soon{background:rgba(255,255,255,.05);color:var(--tx3);border:1px solid var(--brd)}
.badge.new{background:rgba(201,150,58,.15);color:#daa84a;border:1px solid rgba(201,150,58,.25)}

.card-body{}
.card-code{font-size:10px;font-family:'JetBrains Mono',monospace;color:var(--tx3);margin-bottom:5px;letter-spacing:.4px}
.card-name{font-size:16px;font-weight:700;color:#fff;margin-bottom:6px;letter-spacing:-.2px}
.card-desc{font-size:12px;color:var(--tx2);line-height:1.65}

.card-footer{display:flex;align-items:center;justify-content:space-between;padding-top:14px;border-top:1px solid var(--brd);margin-top:auto}
.card-meta{font-size:11px;color:var(--tx3);font-family:'JetBrains Mono',monospace}
.card-arrow{font-size:18px;color:var(--tx3);transition:all .2s}
.card:not(.gray):hover .card-arrow{color:var(--teal);transform:translateX(4px)}
.card.red:not(.gray):hover .card-arrow{color:var(--red2)}

/* ── STATS BAR ── */
.stats{display:flex;gap:1px;background:var(--brd);border-radius:12px;overflow:hidden;margin-bottom:40px}
.stat{flex:1;background:var(--s1);padding:16px 20px}
.stat-val{font-size:22px;font-weight:800;color:#fff;margin-bottom:3px}
.stat-lbl{font-size:11px;color:var(--tx3);font-family:'JetBrains Mono',monospace;letter-spacing:.3px}

/* ── FOOTER ── */
.foot{text-align:center;font-size:11px;color:var(--tx3);font-family:'JetBrains Mono',monospace;line-height:1.7;padding-top:20px;border-top:1px solid var(--brd)}

@media(max-width:600px){.main{padding:24px 16px 48px}.hero-title{font-size:22px}.grid{grid-template-columns:1fr}.stats{flex-direction:column;gap:0}.nav{padding:0 16px}}
</style>
</head>
<body>

<nav class="nav">
  <div class="nav-brand">
    <div class="nav-icon">KCS</div>
    <div class="nav-name">KCS PSI</div>
  </div>
  <div class="nav-right">
    <div class="nav-user">Olá, <span><?= $primeiroNome ?></span></div>
    <form action="logout.php" method="POST" style="margin:0">
      <button class="btn-logout" type="submit">Sair →</button>
    </form>
  </div>
</nav>

<main class="main">

  <div class="hero">
    <div class="hero-eyebrow">// Painel de Avaliações</div>
    <h1 class="hero-title">Bem-vindo, <span><?= $primeiroNome ?></span></h1>
    <p class="hero-sub">Selecione o instrumento de avaliação psicológica para iniciar uma nova aplicação.</p>
  </div>

  <div class="stats">
    <div class="stat">
      <div class="stat-val">6</div>
      <div class="stat-lbl">instrumentos_ativos</div>
    </div>
    <div class="stat">
      <div class="stat-val">IA</div>
      <div class="stat-lbl">interpretação_assistida</div>
    </div>
    <div class="stat">
      <div class="stat-val">v7</div>
      <div class="stat-lbl">versão_atual</div>
    </div>
  </div>

  <div class="section-title">Instrumentos disponíveis</div>

  <div class="grid">

    <!-- Vineland-3 -->
    <a class="card teal" href="vineland3_v5.html">
      <div class="card-header">
        <div class="card-icon teal">📊</div>
        <span class="badge ok">Disponível</span>
      </div>
      <div class="card-body">
        <div class="card-code">VINELAND-3</div>
        <div class="card-name">Vineland-3</div>
        <div class="card-desc">Escala de Comportamento Adaptativo — Formulário para Pais/Cuidadores e Professores. Avalia comunicação, AVD, socialização e habilidades motoras.</div>
      </div>
      <div class="card-footer">
        <div class="card-meta">Hogrefe CETEPP · 2024</div>
        <div class="card-arrow">→</div>
      </div>
    </a>

    <!-- TAT -->
    <a class="card red" href="tat.php">
      <div class="card-header">
        <div class="card-icon red">🃏</div>
        <span class="badge new">Novo</span>
      </div>
      <div class="card-body">
        <div class="card-code">TAT · MURRAY</div>
        <div class="card-name">Teste de Apercepção Temática</div>
        <div class="card-desc">Interpretação clínica assistida por IA — análise de conteúdo (Bellak) e análise formal (Shentoub). Baseado em Silva, M.C.V.M. (1989).</div>
      </div>
      <div class="card-footer">
        <div class="card-meta">31 pranchas · Análise IA</div>
        <div class="card-arrow">→</div>
      </div>
    </a>

    <!-- Escalas Beck -->
    <a class="card" href="beck.php" style="--accent:rgba(201,150,58,.12);--accent-brd:rgba(201,150,58,.2)">
      <style>
        a[href="beck.php"]::before{background:radial-gradient(ellipse at top left,rgba(201,150,58,.08),transparent 60%)}
        a[href="beck.php"]:not(.gray):hover .card-arrow{color:#daa84a}
        a[href="beck.php"]:not(.gray):hover{border-color:rgba(201,150,58,.3)}
      </style>
      <div class="card-header">
        <div class="card-icon" style="background:rgba(201,150,58,.12);border:1px solid rgba(201,150,58,.22)">📋</div>
        <span class="badge new">Novo</span>
      </div>
      <div class="card-body">
        <div class="card-code" style="color:#daa84a">BDI · BAI · BHS</div>
        <div class="card-name">Escalas de Beck</div>
        <div class="card-desc">Inventários de Depressão (BDI), Ansiedade (BAI) e Desesperança (BHS). Aplicação integrada com interpretação clínica assistida por IA.</div>
      </div>
      <div class="card-footer">
        <div class="card-meta">Beck, A.T. (1961–1988) · 3 escalas · IA</div>
        <div class="card-arrow">→</div>
      </div>
    </a>

    <!-- Pirâmides de Pfister -->
    <a class="card" href="pfister.php" style="--accent:rgba(139,92,246,.12);--accent-brd:rgba(139,92,246,.2)">
      <style>
        a[href="pfister.php"]::before{background:radial-gradient(ellipse at top left,rgba(139,92,246,.08),transparent 60%)}
        a[href="pfister.php"]:not(.gray):hover .card-arrow{color:#a78bfa}
        a[href="pfister.php"]:not(.gray):hover{border-color:rgba(139,92,246,.3)}
      </style>
      <div class="card-header">
        <div class="card-icon" style="background:rgba(139,92,246,.15);border:1px solid rgba(139,92,246,.25)">🔺</div>
        <span class="badge" style="background:rgba(139,92,246,.15);color:#a78bfa;border:1px solid rgba(139,92,246,.25)">Novo</span>
      </div>
      <div class="card-body">
        <div class="card-code">PFISTER · PROJETIVO</div>
        <div class="card-name">Pirâmides Coloridas de Pfister</div>
        <div class="card-desc">Avaliação projetiva da dinâmica afetiva e personalidade. Registro das 3 pirâmides com cálculo automático da Fórmula Cromática, Tabela de Frequência, Síndromes e interpretação clínica por IA.</div>
      </div>
      <div class="card-footer">
        <div class="card-meta">Pfister (1950) · Villemor-Amaral (2005) · IA</div>
        <div class="card-arrow">→</div>
      </div>
    </a>

    <!-- BFP -->
    <a class="card" href="bfp.php" style="--accent:rgba(124,92,191,.12);--accent-brd:rgba(124,92,191,.2)">
      <style>
        a[href="bfp.php"]::before{background:radial-gradient(ellipse at top left,rgba(124,92,191,.08),transparent 60%)}
        a[href="bfp.php"]:not(.gray):hover .card-arrow{color:#9b7de0}
        a[href="bfp.php"]:not(.gray):hover{border-color:rgba(124,92,191,.3)}
      </style>
      <div class="card-header">
        <div class="card-icon" style="background:rgba(124,92,191,.15);border:1px solid rgba(124,92,191,.25)">🧩</div>
        <span class="badge" style="background:rgba(124,92,191,.15);color:#9b7de0;border:1px solid rgba(124,92,191,.25)">Novo</span>
      </div>
      <div class="card-body">
        <div class="card-code" style="color:#9b7de0">BFP · CGF</div>
        <div class="card-name">Bateria Fatorial de Personalidade</div>
        <div class="card-desc">Avaliação dos Cinco Grandes Fatores de Personalidade (N, E, S, R, A) com cálculo automático por faceta, percentis e interpretação clínica assistida por IA.</div>
      </div>
      <div class="card-footer">
        <div class="card-meta">Nunes, Hutz & Nunes (2010) · 126 itens · IA</div>
        <div class="card-arrow">→</div>
      </div>
    </a>

    <!-- RAVLT -->
    <a class="card" href="ravlt.php" style="--accent:rgba(6,182,212,.12);--accent-brd:rgba(6,182,212,.2)">
      <style>
        a[href="ravlt.php"]::before{background:radial-gradient(ellipse at top left,rgba(6,182,212,.08),transparent 60%)}
        a[href="ravlt.php"]:not(.gray):hover .card-arrow{color:#22d3ee}
        a[href="ravlt.php"]:not(.gray):hover{border-color:rgba(6,182,212,.3)}
      </style>
      <div class="card-header">
        <div class="card-icon" style="background:rgba(6,182,212,.15);border:1px solid rgba(6,182,212,.25)">🧠</div>
        <span class="badge" style="background:rgba(6,182,212,.15);color:#22d3ee;border:1px solid rgba(6,182,212,.25)">Novo</span>
      </div>
      <div class="card-body">
        <div class="card-code" style="color:#22d3ee">RAVLT · NEUROPSICOLOGIA</div>
        <div class="card-name">Teste de Rey — RAVLT</div>
        <div class="card-desc">Avaliação da memória auditivo-verbal e aprendizagem. Curva A1–A5, interferência, evocação tardia, reconhecimento e índices derivados com interpretação neuropsicológica por IA.</div>
      </div>
      <div class="card-footer">
        <div class="card-meta">Rey (1964) · Paula & Malloy-Diniz · IA</div>
        <div class="card-arrow">→</div>
      </div>
    </a>

  </div>

  <div class="foot">
    kcspsi.com.br &nbsp;·&nbsp; Uso profissional exclusivo &nbsp;·&nbsp; Sessão expira em 8h<br>
    Vineland-3 © Hogrefe CETEPP · TAT © Murray (1943) · BDI/BAI/BHS © Aaron T. Beck · Pfister © Villemor-Amaral (2005) CETEPP · BFP © Nunes, Hutz & Nunes (2010) Casa do Psicólogo · RAVLT © Rey (1964) normas Paula & Malloy-Diniz · Interpretação IA: uso auxiliar, não substitui julgamento clínico
  </div>

</main>
</body>
</html>
