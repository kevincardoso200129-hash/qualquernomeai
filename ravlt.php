<?php
require_once 'config.php';
session_set_cookie_params(['lifetime'=>SESSION_LIFETIME,'path'=>'/','secure'=>true,'httponly'=>true,'samesite'=>'Strict']);
session_name('kcs_sess');
session_start();
if (empty($_SESSION['uid']) || time() >= ($_SESSION['expires'] ?? 0)) {
    session_destroy(); header('Location: login.php'); exit;
}
$nome = htmlspecialchars(explode(' ', $_SESSION['nome'] ?? 'Usuário')[0]);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>KCS PSI — RAVLT</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
<style>
:root{--bg:#080c12;--s1:#0d1520;--s2:#121d2e;--s3:#0a1828;--brd:#1e2f45;--brd2:#253a54;--tx:#e2eaf4;--tx2:#8ba4be;--tx3:#4d6a84;--red:#e03a2a;--red2:#f06050;--teal:#0a9e8c;--teal2:#0cc5b0;--gold:#c9963a;--gold2:#daa84a;--r:8px}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html,body{min-height:100%;background:var(--bg);color:var(--tx);font-family:'Plus Jakarta Sans',system-ui,sans-serif;font-size:14px}
body::before{content:'';position:fixed;inset:0;background:radial-gradient(ellipse at 70% 10%,rgba(201,150,58,.04),transparent 50%),radial-gradient(ellipse at 20% 80%,rgba(10,158,140,.04),transparent 50%);pointer-events:none}
/* ── NAV ── */
.nav{position:sticky;top:0;z-index:100;background:rgba(8,12,18,.92);backdrop-filter:blur(16px);border-bottom:1px solid var(--brd);padding:0 20px;display:flex;align-items:center;gap:10px;height:52px}
.nav-back{display:flex;align-items:center;gap:5px;font-size:11px;color:var(--tx3);text-decoration:none;border:1px solid var(--brd);border-radius:5px;padding:4px 10px;transition:all .2s}
.nav-back:hover{border-color:var(--brd2);color:var(--tx2)}
.nav-sep{width:1px;height:20px;background:var(--brd);flex-shrink:0}
.nav-icon{width:28px;height:28px;background:linear-gradient(135deg,var(--gold),var(--gold2));border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:12px;flex-shrink:0}
.nav-info{flex:1;min-width:0}
.nav-title{font-size:12px;font-weight:700;color:#fff}
.nav-sub{font-size:9px;color:var(--tx3);font-family:'JetBrains Mono',monospace}
.nav-user{font-size:11px;color:var(--tx3);font-family:'JetBrains Mono',monospace;margin-left:auto}
/* ── LAYOUT ── */
.wrap{max-width:1180px;margin:0 auto;padding:20px 16px 60px;display:grid;grid-template-columns:420px 1fr;gap:18px;align-items:start}
@media(max-width:860px){.wrap{grid-template-columns:1fr}}
/* ── PANELS ── */
.panel{background:var(--s1);border:1px solid var(--brd);border-radius:12px;overflow:hidden}
.ph{padding:13px 18px;border-bottom:1px solid var(--brd);display:flex;align-items:center;gap:9px}
.ph-icon{width:26px;height:26px;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:12px;flex-shrink:0}
.ph-icon.gold{background:rgba(201,150,58,.15);border:1px solid rgba(201,150,58,.25)}
.ph-icon.teal{background:rgba(10,158,140,.15);border:1px solid rgba(10,158,140,.2)}
.ph-title{font-size:12px;font-weight:700;color:#fff}
.ph-sub{font-size:9px;color:var(--tx3);font-family:'JetBrains Mono',monospace}
.pb{padding:16px 18px}
/* ── STEP INDICATOR ── */
.steps{display:flex;gap:3px;padding:12px 18px;border-bottom:1px solid var(--brd);overflow-x:auto;scrollbar-width:none}
.steps::-webkit-scrollbar{display:none}
.step{flex-shrink:0;width:32px;height:28px;border-radius:5px;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;font-family:'JetBrains Mono',monospace;border:1px solid var(--brd);color:var(--tx3);cursor:pointer;transition:all .15s}
.step.active{background:rgba(201,150,58,.2);border-color:var(--gold);color:var(--gold2)}
.step.done{background:rgba(10,158,140,.12);border-color:rgba(10,158,140,.3);color:var(--teal2)}
.step.disabled{opacity:.4;cursor:not-allowed}
/* ── FORM FIELDS ── */
.fgroup{margin-bottom:12px}
.fl{display:block;font-size:9px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;color:var(--tx3);margin-bottom:5px;font-family:'JetBrains Mono',monospace}
.frow{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.frow3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px}
input,select{width:100%;padding:8px 10px;background:var(--s2);border:1.5px solid var(--brd2);border-radius:var(--r);color:var(--tx);font-size:13px;font-family:'Plus Jakarta Sans',sans-serif;outline:none;transition:border-color .2s}
input:focus,select:focus{border-color:var(--gold);box-shadow:0 0 0 2px rgba(201,150,58,.12)}
select{cursor:pointer;appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%234d6a84' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 10px center;padding-right:28px}
select option{background:var(--s2)}
/* ── WORD GRID ── */
.trial-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px}
.trial-name{font-size:16px;font-weight:800;color:#fff;letter-spacing:-.3px}
.trial-desc{font-size:11px;color:var(--tx3);margin-top:2px;line-height:1.4}
.trial-count{font-size:22px;font-weight:800;color:var(--gold2);font-family:'JetBrains Mono',monospace}
.word-grid{display:grid;grid-template-columns:1fr 1fr 1fr;gap:6px;margin-bottom:14px}
.word-btn{padding:9px 6px;border:1.5px solid var(--brd2);border-radius:6px;background:var(--s2);color:var(--tx2);font-size:12px;font-weight:600;text-align:center;cursor:pointer;transition:all .15s;user-select:none}
.word-btn:hover{border-color:var(--brd2);background:var(--s3)}
.word-btn.selected{background:rgba(201,150,58,.18);border-color:var(--gold);color:var(--gold2)}
.word-btn.selected.listb{background:rgba(10,158,140,.15);border-color:var(--teal);color:var(--teal2)}
/* Recognition grid */
.rec-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:5px;margin-bottom:14px}
.rec-word{padding:7px 4px;border:1.5px solid var(--brd2);border-radius:5px;background:var(--s2);color:var(--tx2);font-size:11px;font-weight:600;text-align:center;cursor:pointer;transition:all .15s;user-select:none;position:relative}
.rec-word:hover{border-color:var(--brd2);background:var(--s3)}
.rec-word.selected{background:rgba(201,150,58,.15);border-color:var(--gold);color:var(--gold2)}
/* ── NAV BUTTONS ── */
.nav-btns{display:flex;gap:8px;margin-top:4px}
.btn-prev{flex:1;padding:10px;background:var(--s2);color:var(--tx2);border:1px solid var(--brd2);border-radius:var(--r);font-size:13px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;cursor:pointer;transition:all .2s}
.btn-prev:hover{border-color:var(--brd2);color:var(--tx)}
.btn-next{flex:2;padding:10px;background:linear-gradient(135deg,var(--gold),var(--gold2));color:#000;border:none;border-radius:var(--r);font-size:13px;font-weight:700;font-family:'Plus Jakarta Sans',sans-serif;cursor:pointer;transition:all .2s;box-shadow:0 3px 12px rgba(201,150,58,.25)}
.btn-next:hover{opacity:.9;transform:translateY(-1px)}
.btn-next:disabled{background:#253a54;color:var(--tx3);box-shadow:none;transform:none;cursor:not-allowed}
/* ── SCORES ── */
.scores-empty{padding:40px 16px;text-align:center}
.scores-empty-icon{font-size:32px;margin-bottom:10px}
.scores-empty-title{font-size:13px;font-weight:600;color:var(--tx2);margin-bottom:4px}
.scores-empty-sub{font-size:11px;color:var(--tx3);line-height:1.6}
.score-section{padding:14px 18px;border-bottom:1px solid var(--brd)}
.score-section:last-child{border-bottom:none}
.ss-title{font-size:10px;font-weight:700;letter-spacing:.6px;text-transform:uppercase;color:var(--tx3);font-family:'JetBrains Mono',monospace;margin-bottom:10px}
.score-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:7px}
.sr-label{font-size:12px;color:var(--tx2)}
.sr-val{font-size:14px;font-weight:700;color:#fff;font-family:'JetBrains Mono',monospace}
.sr-pct{font-size:10px;padding:2px 7px;border-radius:10px;font-family:'JetBrains Mono',monospace;font-weight:700}
.pct-vlow{background:rgba(224,58,42,.15);color:#f06050;border:1px solid rgba(224,58,42,.2)}
.pct-low{background:rgba(201,150,58,.15);color:var(--gold2);border:1px solid rgba(201,150,58,.2)}
.pct-avg{background:rgba(10,158,140,.12);color:var(--teal2);border:1px solid rgba(10,158,140,.2)}
.pct-high{background:rgba(100,180,100,.12);color:#7ed07e;border:1px solid rgba(100,180,100,.2)}
/* Curve mini chart */
.curve-wrap{margin:6px 0 12px;padding:10px 12px;background:var(--s2);border-radius:6px;border:1px solid var(--brd)}
.curve-label{font-size:9px;color:var(--tx3);font-family:'JetBrains Mono',monospace;margin-bottom:6px}
.curve-bars{display:flex;align-items:flex-end;gap:4px;height:44px}
.curve-bar-wrap{flex:1;display:flex;flex-direction:column;align-items:center;gap:2px}
.curve-bar{width:100%;background:var(--gold);border-radius:2px 2px 0 0;min-height:2px;transition:height .3s}
.curve-bar-label{font-size:8px;color:var(--tx3);font-family:'JetBrains Mono',monospace}
.curve-bar-val{font-size:9px;color:var(--gold2);font-family:'JetBrains Mono',monospace;font-weight:700}
/* AI btn */
.btn-ai{width:100%;padding:11px;background:linear-gradient(135deg,#1a365d,#2c5282);color:#fff;border:none;border-radius:var(--r);font-size:13px;font-weight:700;font-family:'Plus Jakarta Sans',sans-serif;cursor:pointer;transition:all .2s;display:flex;align-items:center;justify-content:center;gap:7px;margin-top:2px}
.btn-ai:hover:not(:disabled){opacity:.9;transform:translateY(-1px)}
.btn-ai:disabled{background:#253a54;color:var(--tx3);cursor:not-allowed;transform:none}
/* AI result */
.ai-result{padding:14px 18px;border-top:1px solid var(--brd)}
.ai-text{font-size:13px;color:var(--tx2);line-height:1.75;white-space:pre-wrap}
.ai-sec{margin-bottom:10px}
.ai-sec-title{font-size:11px;font-weight:700;color:var(--gold2);font-family:'JetBrains Mono',monospace;margin-bottom:4px}
/* Spinner */
.spinner{width:18px;height:18px;border:2px solid rgba(255,255,255,.2);border-top:2px solid #fff;border-radius:50%;animation:spin .7s linear infinite;flex-shrink:0}
@keyframes spin{to{transform:rotate(360deg)}}
/* Aviso */
.aviso{margin:12px 18px;padding:10px 12px;background:rgba(201,150,58,.07);border:1px solid rgba(201,150,58,.18);border-radius:6px;font-size:11px;color:var(--gold);line-height:1.6}
.step-page{display:none}
.step-page.active{display:block}
/* FREE RECALL note */
.free-recall-note{background:var(--s2);border:1px solid var(--brd2);border-radius:6px;padding:10px 12px;font-size:12px;color:var(--tx2);line-height:1.6;margin-bottom:12px}
.free-recall-note strong{color:var(--gold2)}
@media(max-width:600px){.frow,.frow3{grid-template-columns:1fr}.word-grid{grid-template-columns:1fr 1fr}.rec-grid{grid-template-columns:repeat(4,1fr)}}

/* ── BOTÃO IMPRIMIR ── */
.btn-print{width:100%;padding:10px;background:var(--s2);color:var(--tx2);border:1px solid var(--brd2);border-radius:var(--r);font-size:13px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;cursor:pointer;transition:all .2s;display:flex;align-items:center;justify-content:center;gap:6px;margin-top:8px}
.btn-print:hover{border-color:var(--brd2);color:var(--tx);background:var(--s3)}

/* ── IMPRESSÃO ── */
@media print{
  *{-webkit-print-color-adjust:exact!important;print-color-adjust:exact!important}
  body{background:#fff!important;color:#000!important;font-size:12px}
  body::before{display:none}
  .nav,.panel#inputPanel,.btn-ai,.btn-print,#aiPanel .pb,#aiAviso{display:none!important}
  .wrap{display:block!important;max-width:100%;padding:0;margin:0}
  .panel{border:1px solid #ccc!important;background:#fff!important;border-radius:6px;margin-bottom:16px;break-inside:avoid}
  .ph{border-bottom:1px solid #ccc!important;background:#f5f5f5!important;padding:10px 14px}
  .ph-title{color:#000!important;font-size:13px}
  .ph-sub,.ph-icon{color:#555!important}
  .ph-icon{background:#eee!important;border-color:#ccc!important}
  .score-section{border-bottom:1px solid #eee!important;padding:10px 14px}
  .ss-title{color:#555!important}
  .sr-label{color:#333!important}
  .sr-val{color:#000!important}
  .sr-pct{border:1px solid #ccc!important;color:#000!important;background:#eee!important}
  .pct-vlow,.pct-low,.pct-avg,.pct-high{background:#eee!important;color:#000!important;border-color:#ccc!important}
  .curve-wrap{background:#f9f9f9!important;border-color:#ccc!important}
  .curve-bar{background:#555!important}
  .curve-bar-label,.curve-bar-val,.curve-label{color:#555!important}
  .ai-sec-title{color:#333!important}
  .ai-text{color:#222!important}
  .aviso{background:#fff8e1!important;border-color:#e0b030!important;color:#7a5500!important;display:block!important}
  #aiPanel{display:block!important}
  #aiContent{display:block!important}
  .scores-empty{display:none}

  /* Cabeçalho de impressão */
  #print-header{display:block!important}
}
#print-header{display:none}
</style>
</head>
<body>
<nav class="nav">
  <a class="nav-back" href="home.php">← Voltar</a>
  <div class="nav-sep"></div>
  <div class="nav-icon">🧠</div>
  <div class="nav-info">
    <div class="nav-title">RAVLT — Teste de Aprendizagem Auditivo-Verbal de Rey</div>
    <div class="nav-sub">Rey (1964) · Normas brasileiras: Paula & Malloy-Diniz</div>
  </div>
  <div class="nav-user"><?= $nome ?></div>
</nav>

<!-- Cabeçalho visível apenas na impressão -->
<div id="print-header" style="padding:16px 24px 0;font-family:'Plus Jakarta Sans',sans-serif">
  <div style="font-size:18px;font-weight:800;margin-bottom:2px">RAVLT — Teste de Aprendizagem Auditivo-Verbal de Rey</div>
  <div style="font-size:11px;color:#555;margin-bottom:2px">Rey (1964) · Normas brasileiras: Paula &amp; Malloy-Diniz</div>
  <div style="font-size:11px;color:#555;border-top:1px solid #ccc;padding-top:6px;margin-top:8px">
    Paciente: <strong id="ph-nome">—</strong> &nbsp;|&nbsp;
    Idade: <strong id="ph-idade">—</strong> &nbsp;|&nbsp;
    Sexo: <strong id="ph-sexo">—</strong> &nbsp;|&nbsp;
    Examinador: <strong id="ph-exam">—</strong> &nbsp;|&nbsp;
    Data: <strong id="ph-data">—</strong>
  </div>
  <div style="font-size:11px;color:#777;margin-top:4px">KCS PSI · kcspsi.com.br · Uso profissional exclusivo · Interpretação IA: uso auxiliar, não substitui julgamento clínico</div>
</div>

<div class="wrap">
<!-- ══ LEFT PANEL ══ -->
<div class="panel" id="inputPanel">
  <div class="ph">
    <div class="ph-icon gold">📋</div>
    <div>
      <div class="ph-title">Registro do Protocolo</div>
      <div class="ph-sub">tentativas A1→A5 · B1 · A6 · A7 · reconhecimento</div>
    </div>
  </div>
  <div class="steps" id="stepsBar">
    <div class="step active" onclick="goStep(0)" id="stp0">INF</div>
    <div class="step disabled" onclick="goStep(1)" id="stp1">A1</div>
    <div class="step disabled" onclick="goStep(2)" id="stp2">A2</div>
    <div class="step disabled" onclick="goStep(3)" id="stp3">A3</div>
    <div class="step disabled" onclick="goStep(4)" id="stp4">A4</div>
    <div class="step disabled" onclick="goStep(5)" id="stp5">A5</div>
    <div class="step disabled" onclick="goStep(6)" id="stp6">B1</div>
    <div class="step disabled" onclick="goStep(7)" id="stp7">A6</div>
    <div class="step disabled" onclick="goStep(8)" id="stp8">A7</div>
    <div class="step disabled" onclick="goStep(9)" id="stp9">REC</div>
  </div>

  <!-- STEP 0: DADOS -->
  <div class="step-page active pb" id="page0">
    <div class="fgroup">
      <label class="fl">Nome do paciente</label>
      <input type="text" id="pac-nome" placeholder="Nome completo">
    </div>
    <div class="frow">
      <div class="fgroup">
        <label class="fl">Data de Nascimento</label>
        <input type="date" id="pac-dn" oninput="calcIdade()">
      </div>
      <div class="fgroup">
        <label class="fl">Idade (calculada)</label>
        <input type="text" id="pac-idade" placeholder="—" readonly style="color:var(--gold2)">
      </div>
    </div>
    <div class="frow">
      <div class="fgroup">
        <label class="fl">Sexo</label>
        <select id="pac-sexo">
          <option value="">—</option>
          <option value="Masculino">Masculino</option>
          <option value="Feminino">Feminino</option>
        </select>
      </div>
      <div class="fgroup">
        <label class="fl">Escolaridade</label>
        <select id="pac-esc">
          <option value="">—</option>
          <option value="Analfabeto">Analfabeto</option>
          <option value="Ensino fundamental">Ens. Fundamental</option>
          <option value="Ensino médio">Ens. Médio</option>
          <option value="Ensino superior">Ens. Superior</option>
        </select>
      </div>
    </div>
    <div class="frow">
      <div class="fgroup">
        <label class="fl">Examinador</label>
        <input type="text" id="pac-exam" placeholder="Nome">
      </div>
      <div class="fgroup">
        <label class="fl">Data da avaliação</label>
        <input type="date" id="pac-data">
      </div>
    </div>
    <div class="fgroup">
      <label class="fl">Observações clínicas</label>
      <input type="text" id="pac-obs" placeholder="Queixa principal, contexto…">
    </div>
    <div style="margin-top:6px">
      <button class="btn-next" onclick="goStep(1)">Iniciar Registro →</button>
    </div>
  </div>

  <!-- STEPS 1-5: Lista A tentativas -->
  <div class="step-page pb" id="page1" data-trial="A1" data-list="A"></div>
  <div class="step-page pb" id="page2" data-trial="A2" data-list="A"></div>
  <div class="step-page pb" id="page3" data-trial="A3" data-list="A"></div>
  <div class="step-page pb" id="page4" data-trial="A4" data-list="A"></div>
  <div class="step-page pb" id="page5" data-trial="A5" data-list="A"></div>

  <!-- STEP 6: B1 -->
  <div class="step-page pb" id="page6" data-trial="B1" data-list="B"></div>

  <!-- STEP 7: A6 (pós-interferência, sem leitura) -->
  <div class="step-page pb" id="page7" data-trial="A6" data-list="A" data-free="1"></div>

  <!-- STEP 8: A7 (evocação tardia) -->
  <div class="step-page pb" id="page8" data-trial="A7" data-list="A" data-free="1"></div>

  <!-- STEP 9: RECONHECIMENTO -->
  <div class="step-page pb" id="page9">
    <div class="trial-header">
      <div>
        <div class="trial-name">Reconhecimento</div>
        <div class="trial-desc">O paciente identifica palavras da Lista A entre as 50 palavras lidas. Marque as que ele selecionou.</div>
      </div>
      <div style="text-align:right">
        <div class="trial-count" id="rec-count">0</div>
        <div style="font-size:9px;color:var(--tx3)">selecionadas</div>
      </div>
    </div>
    <div class="rec-grid" id="recGrid"></div>
    <div style="display:flex;gap:8px;font-size:10px;color:var(--tx3);margin-bottom:12px;flex-wrap:wrap">
      <span style="color:var(--gold2)">■ Selecionado</span>
      <span style="color:var(--teal2)">✓ Lista A (correto)</span>
      <span style="color:#f06050">✗ Não-A (falso positivo)</span>
    </div>
    <div class="nav-btns">
      <button class="btn-prev" onclick="goStep(8)">← A7</button>
      <button class="btn-next" onclick="finalize()">Calcular Resultados →</button>
    </div>
  </div>
</div>

<!-- ══ RIGHT PANEL ══ -->
<div style="display:flex;flex-direction:column;gap:14px;position:sticky;top:62px">
  <div class="panel" id="resultsPanel">
    <div class="ph">
      <div class="ph-icon teal">📊</div>
      <div>
        <div class="ph-title">Escores & Percentis</div>
        <div class="ph-sub">Normas brasileiras — Paula & Malloy-Diniz</div>
      </div>
    </div>
    <div id="scoresContent">
      <div class="scores-empty">
        <div class="scores-empty-icon">🧠</div>
        <div class="scores-empty-title">Aguardando protocolo</div>
        <div class="scores-empty-sub">Registre todas as tentativas e o reconhecimento para calcular os escores normatizados.</div>
      </div>
    </div>
  </div>
  <div class="panel" id="aiPanel" style="display:none">
    <div class="ph">
      <div class="ph-icon" style="background:rgba(44,82,130,.2);border:1px solid rgba(44,82,130,.3)">🤖</div>
      <div>
        <div class="ph-title">Interpretação Clínica — IA</div>
        <div class="ph-sub">Claude AI · análise neuropsicológica</div>
      </div>
    </div>
    <div class="pb">
      <button class="btn-ai" id="btnAI" onclick="getAI()">
        <span id="ai-icon">✦</span>
        <span id="ai-txt">Gerar Interpretação Clínica</span>
      </button>
    </div>
    <div id="aiContent"></div>
    <div class="aviso" style="display:none" id="aiAviso"><strong>⚠ Aviso:</strong> Interpretação auxiliar gerada por IA. Não substitui o julgamento clínico especializado. Confirmar com protocolo completo e dados de entrevista.</div>
    <div class="pb" style="padding-top:0">
      <button class="btn-print" onclick="imprimirResultado()">⎙ Imprimir / Salvar PDF</button>
    </div>
</div>
</div>
<script>
// ══════════════════════════════════════════════════════
// WORD LISTS
// ══════════════════════════════════════════════════════
const LISTA_A = ['Tambor','Cortina','Sino','Café','Escola','Pai','Lua','Jardim','Chapéu','Cantor','Nariz','Peru','Cor','Casa','Rio'];
const LISTA_B = ['Carteira','Guarda','Ave','Sapato','Forno','Montanha','Óculos','Toalha','Nuvem','Barco','Carneiro','Canhão','Lápis','Igreja','Peixe'];
const LISTA_A_SET = new Set(LISTA_A.map(w=>w.toUpperCase()));

// Recognition list: [word, type] — A=lista A, B=lista B, SA=similar A, SB=similar B, FA=foil A, FB=foil B
const REC_LIST = [
  ['Sino','A'],['Lar','SA'],['Toalha','B'],['Barco','B'],['Óculos','B'],
  ['Janela','SA'],['Peixe','B'],['Cortina','A'],['Estola','FA'],['Bota','SB'],
  ['Chapéu','A'],['Lua','A'],['Flor','SA'],['Pai','A'],['Sapato','B'],
  ['Música','SA'],['Pino','FA'],['Cor','A'],['Água','SA'],['Professor','SA'],
  ['Guarda','B'],['Rua','FA'],['Carteira','B'],['Cantor','A'],['Forno','B'],
  ['Nariz','A'],['Ave','B'],['Canhão','B'],['Bule','SA'],['Ninho','SB'],
  ['Chuva','SB'],['Montanha','B'],['Giz','SA'],['Nuvem','B'],['Filho','SA'],
  ['Escola','A'],['Café','A'],['Igreja','B'],['Casa','A'],['Tambor','A'],
  ['Papel','FA'],['Asa','FA'],['Peru','A'],['Feixe','FB'],['Rape','FA'],
  ['Lápis','B'],['Rio','A'],['Torno','FB'],['Jardim','A'],['Carneiro','B']
];

// ══════════════════════════════════════════════════════
// NORMATIVE TABLES (Paula & Malloy-Diniz, N=1458)
// Structure: { ageGroup: { percentile: { metric: value } } }
// Metrics: a1,a2,a3,a4,a5,b1,a6,a7,rec,et,alt,ve,ip,ir
// ══════════════════════════════════════════════════════
const NORMS = {
  '6-8':{
    p5: {a1:2,a2:3,a3:4,a4:4,a5:4,b1:2,a6:3,a7:3,rec:-2,et:19,alt:-4,ve:0.67,ip:0.50,ir:0.50},
    p25:{a1:3,a2:5,a3:5,a4:6,a5:7,b1:3,a6:5,a7:6,rec:8, et:26,alt:6, ve:0.89,ip:0.75,ir:0.71},
    p50:{a1:4,a2:6,a3:7,a4:8,a5:8,b1:4,a6:7,a7:7,rec:10,et:33,alt:12,ve:1.00,ip:1.00,ir:0.88},
    p75:{a1:5,a2:7,a3:9,a4:10,a5:10,b1:5,a6:8,a7:9,rec:15,et:40,alt:16,ve:1.20,ip:1.29,ir:1.00},
    p95:{a1:8,a2:10,a3:12,a4:13,a5:13,b1:7,a6:13,a7:13,rec:15,et:52,alt:23,ve:1.75,ip:2.00,ir:1.25}
  },
  '9-11':{
    p5: {a1:3,a2:4,a3:3,a4:4,a5:5,b1:3,a6:4,a7:4,rec:2, et:24,alt:-1,ve:0.75,ip:0.50,ir:0.56},
    p25:{a1:4,a2:6,a3:6,a4:8,a5:8,b1:4,a6:7,a7:7,rec:11,et:32,alt:8, ve:0.90,ip:0.71,ir:0.73},
    p50:{a1:5,a2:7,a3:9,a4:9,a5:10,b1:5,a6:9,a7:9,rec:14,et:40,alt:13,ve:1.00,ip:0.86,ir:0.85},
    p75:{a1:7,a2:9,a3:11,a4:11,a5:12,b1:6,a6:11,a7:11,rec:15,et:46,alt:19,ve:1.11,ip:1.20,ir:1.00},
    p95:{a1:8,a2:11,a3:13,a4:14,a5:14,b1:8,a6:12,a7:13,rec:15,et:58,alt:26,ve:1.33,ip:2.00,ir:1.38}
  },
  '12-14':{
    p5: {a1:4,a2:4,a3:4,a4:3,a5:6,b1:3,a6:5,a7:5,rec:0, et:28,alt:-2,ve:0.60,ip:0.50,ir:0.60},
    p25:{a1:5,a2:6,a3:7,a4:9,a5:10,b1:4,a6:9,a7:7,rec:12,et:39,alt:7, ve:0.89,ip:0.73,ir:0.80},
    p50:{a1:6,a2:8,a3:10,a4:10,a5:11,b1:6,a6:10,a7:10,rec:15,et:46,alt:13,ve:1.00,ip:0.88,ir:0.90},
    p75:{a1:8,a2:10,a3:12,a4:12,a5:13,b1:7,a6:11,a7:12,rec:15,et:51,alt:20,ve:1.11,ip:1.13,ir:1.00},
    p95:{a1:9,a2:12,a3:14,a4:14,a5:15,b1:9,a6:13,a7:14,rec:15,et:59,alt:25,ve:1.40,ip:1.50,ir:1.22}
  },
  '15-17':{
    p5: {a1:4,a2:4,a3:4,a4:6,a5:7,b1:3,a6:5,a7:6,rec:4, et:34,alt:2, ve:0.79,ip:0.54,ir:0.64},
    p25:{a1:5,a2:7,a3:8,a4:10,a5:10,b1:4,a6:9,a7:9,rec:11,et:41,alt:13,ve:0.90,ip:0.69,ir:0.82},
    p50:{a1:6,a2:8,a3:10,a4:11,a5:11,b1:5,a6:10,a7:11,rec:13,et:46,alt:17,ve:1.00,ip:0.86,ir:0.93},
    p75:{a1:7,a2:9,a3:11,a4:13,a5:14,b1:6,a6:13,a7:12,rec:15,et:53,alt:21,ve:1.11,ip:1.06,ir:1.00},
    p95:{a1:8,a2:11,a3:13,a4:14,a5:14,b1:9,a6:14,a7:14,rec:15,et:58,alt:26,ve:1.35,ip:1.42,ir:1.23}
  },
  '18-20':{
    p5: {a1:4,a2:6,a3:8,a4:8,a5:8,b1:4,a6:6,a7:6,rec:-1,et:36,alt:6, ve:0.75,ip:0.56,ir:0.63},
    p25:{a1:6,a2:8,a3:10,a4:10,a5:11,b1:5,a6:9,a7:9,rec:5, et:46,alt:12,ve:0.91,ip:0.73,ir:0.82},
    p50:{a1:7,a2:9,a3:11,a4:12,a5:12,b1:6,a6:12,a7:11,rec:13,et:52,alt:18,ve:1.00,ip:0.89,ir:0.92},
    p75:{a1:8,a2:11,a3:13,a4:14,a5:14,b1:7,a6:13,a7:13,rec:15,et:58,alt:22,ve:1.10,ip:1.10,ir:1.00},
    p95:{a1:10,a2:13,a3:14,a4:15,a5:15,b1:9,a6:15,a7:15,rec:15,et:65,alt:29,ve:1.33,ip:1.50,ir:1.18}
  },
  '21-30':{
    p5: {a1:4,a2:5,a3:6,a4:7,a5:8,b1:3,a6:6,a7:6,rec:1, et:34,alt:5, ve:0.75,ip:0.50,ir:0.63},
    p25:{a1:5,a2:7,a3:9,a4:10,a5:11,b1:4,a6:9,a7:9,rec:11,et:44,alt:13,ve:0.91,ip:0.68,ir:0.80},
    p50:{a1:7,a2:9,a3:11,a4:12,a5:13,b1:6,a6:11,a7:11,rec:13,et:50,alt:17,ve:1.00,ip:0.86,ir:0.91},
    p75:{a1:8,a2:10,a3:12,a4:13,a5:14,b1:7,a6:13,a7:13,rec:14,et:56,alt:21,ve:1.09,ip:1.00,ir:1.00},
    p95:{a1:9,a2:12,a3:14,a4:15,a5:15,b1:9,a6:15,a7:15,rec:15,et:63,alt:27,ve:1.33,ip:1.50,ir:1.10}
  },
  '31-40':{
    p5: {a1:4,a2:5,a3:6,a4:7,a5:8,b1:2,a6:6,a7:6,rec:-2,et:35,alt:6, ve:0.75,ip:0.50,ir:0.58},
    p25:{a1:5,a2:7,a3:9,a4:10,a5:11,b1:4,a6:9,a7:9,rec:10,et:43,alt:14,ve:0.86,ip:0.67,ir:0.80},
    p50:{a1:6,a2:9,a3:10,a4:11,a5:12,b1:5,a6:11,a7:11,rec:13,et:49,alt:18,ve:0.93,ip:0.86,ir:0.91},
    p75:{a1:7,a2:10,a3:12,a4:13,a5:14,b1:6,a6:12,a7:12,rec:14,et:54,alt:23,ve:1.08,ip:1.00,ir:0.93},
    p95:{a1:9,a2:12,a3:14,a4:15,a5:15,b1:8,a6:14,a7:14,rec:15,et:60,alt:29,ve:1.29,ip:1.50,ir:1.18}
  },
  '41-50':{
    p5: {a1:4,a2:5,a3:5,a4:6,a5:7,b1:3,a6:5,a7:5,rec:-3,et:29,alt:5, ve:0.71,ip:0.40,ir:0.54},
    p25:{a1:5,a2:7,a3:8,a4:9,a5:10,b1:4,a6:8,a7:7,rec:8, et:40,alt:12,ve:0.85,ip:0.67,ir:0.73},
    p50:{a1:6,a2:8,a3:10,a4:11,a5:12,b1:5,a6:10,a7:10,rec:12,et:49,alt:17,ve:1.00,ip:0.80,ir:0.86},
    p75:{a1:7,a2:10,a3:11,a4:12,a5:14,b1:6,a6:12,a7:11,rec:14,et:53,alt:22,ve:1.10,ip:1.00,ir:0.97},
    p95:{a1:9,a2:12,a3:14,a4:15,a5:15,b1:8,a6:14,a7:14,rec:15,et:61,alt:27,ve:1.38,ip:1.50,ir:1.13}
  },
  '51-60':{
    p5: {a1:3,a2:5,a3:5,a4:7,a5:8,b1:2,a6:5,a7:4,rec:-2,et:31,alt:4, ve:0.80,ip:0.40,ir:0.45},
    p25:{a1:5,a2:6,a3:8,a4:9,a5:10,b1:4,a6:7,a7:8,rec:10,et:37,alt:12,ve:0.90,ip:0.63,ir:0.67},
    p50:{a1:6,a2:8,a3:10,a4:11,a5:12,b1:5,a6:10,a7:10,rec:13,et:47,alt:15,ve:1.00,ip:0.80,ir:0.84},
    p75:{a1:7,a2:10,a3:11,a4:12,a5:13,b1:6,a6:12,a7:12,rec:14,et:53,alt:19,ve:1.11,ip:1.00,ir:1.00},
    p95:{a1:9,a2:12,a3:14,a4:14,a5:15,b1:8,a6:14,a7:14,rec:15,et:61,alt:26,ve:1.38,ip:1.40,ir:1.08}
  },
  '61-70':{
    p5: {a1:3,a2:5,a3:6,a4:7,a5:8,b1:2,a6:4,a7:5,rec:3, et:30,alt:6, ve:0.78,ip:0.50,ir:0.55},
    p25:{a1:5,a2:6,a3:8,a4:9,a5:10,b1:4,a6:8,a7:8,rec:9, et:40,alt:13,ve:0.90,ip:0.67,ir:0.74},
    p50:{a1:5,a2:8,a3:9,a4:10,a5:11,b1:5,a6:10,a7:10,rec:11,et:44,alt:17,ve:1.00,ip:0.83,ir:0.86},
    p75:{a1:6,a2:9,a3:10,a4:12,a5:13,b1:5,a6:11,a7:11,rec:13,et:49,alt:20,ve:1.10,ip:1.00,ir:0.93},
    p95:{a1:8,a2:11,a3:12,a4:13,a5:14,b1:7,a6:13,a7:14,rec:15,et:58,alt:27,ve:1.38,ip:1.40,ir:1.04}
  },
  '71-79':{
    p5: {a1:3,a2:5,a3:5,a4:5,a5:7,b1:1,a6:3,a7:4,rec:1, et:25,alt:4, ve:0.25,ip:0.46,ir:0.73},
    p25:{a1:4,a2:6,a3:7,a4:8,a5:9,b1:3,a6:7,a7:7,rec:6, et:35,alt:10,ve:0.60,ip:0.73,ir:0.88},
    p50:{a1:5,a2:7,a3:8,a4:9,a5:10,b1:4,a6:8,a7:8,rec:7, et:39,alt:14,ve:0.80,ip:0.80,ir:1.00},
    p75:{a1:6,a2:8,a3:9,a4:11,a5:12,b1:5,a6:10,a7:9,rec:10,et:44,alt:18,ve:1.00,ip:0.91,ir:1.11},
    p95:{a1:8,a2:10,a3:11,a4:13,a5:14,b1:7,a6:12,a7:12,rec:14,et:55,alt:24,ve:1.75,ip:1.11,ir:1.50}
  },
  '80+':{
    p5: {a1:2,a2:4,a3:5,a4:6,a5:7,b1:0,a6:4,a7:4,rec:-2,et:24,alt:5, ve:0.64,ip:0.00,ir:0.45},
    p25:{a1:3,a2:5,a3:6,a4:7,a5:8,b1:2,a6:6,a7:6,rec:3, et:31,alt:11,ve:0.75,ip:0.57,ir:0.67},
    p50:{a1:4,a2:6,a3:7,a4:8,a5:10,b1:3,a6:8,a7:7,rec:6, et:34,alt:13,ve:0.89,ip:0.80,ir:0.78},
    p75:{a1:5,a2:7,a3:7,a4:9,a5:11,b1:4,a6:9,a7:8,rec:9, et:36,alt:17,ve:1.00,ip:1.00,ir:0.89},
    p95:{a1:6,a2:9,a3:10,a4:11,a5:13,b1:6,a6:11,a7:10,rec:14,et:47,alt:22,ve:1.20,ip:1.50,ir:1.13}
  }
};

// ══════════════════════════════════════════════════════
// STATE
// ══════════════════════════════════════════════════════
const TRIALS = ['A1','A2','A3','A4','A5','B1','A6','A7'];
let recalled = { A1:new Set(),A2:new Set(),A3:new Set(),A4:new Set(),A5:new Set(),B1:new Set(),A6:new Set(),A7:new Set() };
let recSelected = new Set(); // word indices selected in recognition
let currentStep = 0;
let maxReached = 0;
let scores = {};

// ══════════════════════════════════════════════════════
// STEP NAVIGATION
// ══════════════════════════════════════════════════════
function goStep(n){
  if(n > maxReached + 1) return;
  document.querySelectorAll('.step-page').forEach(p=>p.classList.remove('active'));
  document.getElementById('page'+n).classList.add('active');
  updateStepBar(n);
  currentStep = n;
  if(n > 0 && n < 9) renderTrialPage(n);
  if(n === 9) renderRecognition();
  updateScores();
}

function updateStepBar(n){
  for(let i=0;i<=9;i++){
    const s=document.getElementById('stp'+i);
    s.classList.remove('active','done','disabled');
    if(i===n) s.classList.add('active');
    else if(i<=maxReached) s.classList.add('done');
    else s.classList.add('disabled');
  }
}

function advanceMax(n){
  if(n > maxReached) maxReached = n;
}

// ══════════════════════════════════════════════════════
// RENDER TRIAL PAGES
// ══════════════════════════════════════════════════════
function renderTrialPage(step){
  const page = document.getElementById('page'+step);
  const trial = page.dataset.trial;
  const listName = page.dataset.list;
  const isFree = page.dataset.free === '1';
  const words = listName === 'A' ? LISTA_A : LISTA_B;
  const trialSet = recalled[trial];

  const descriptions = {
    A1:'Lista A lida pela 1ª vez. Marque as palavras que o paciente evocou.',
    A2:'Lista A lida pela 2ª vez. Marque todas as palavras evocadas (incluindo as anteriores).',
    A3:'Lista A lida pela 3ª vez. Marque todas as palavras evocadas.',
    A4:'Lista A lida pela 4ª vez. Marque todas as palavras evocadas.',
    A5:'Lista A lida pela 5ª vez. Marque todas as palavras evocadas.',
    B1:'Lista de interferência (B) lida uma vez. Marque as palavras que o paciente evocou.',
    A6:'<strong>Evocação imediata pós-interferência</strong> — A lista A NÃO é lida novamente. Marque apenas as palavras da Lista A que o paciente mencionar espontaneamente.',
    A7:'<strong>Evocação tardia</strong> (após 20–30 min de atividades não-verbais). Marque as palavras da Lista A que o paciente recordar.'
  };

  const count = trialSet.size;
  const isBlist = listName === 'B';

  let html = `<div class="trial-header">
    <div>
      <div class="trial-name">${trial}</div>
      <div class="trial-desc">${descriptions[trial]}</div>
    </div>
    <div style="text-align:right">
      <div class="trial-count" id="tc-${trial}">${count}</div>
      <div style="font-size:9px;color:var(--tx3)">palavras</div>
    </div>
  </div>`;

  if(isFree){
    html += `<div class="free-recall-note">⚠ <strong>Evocação livre</strong> — não leia a lista. Marque abaixo conforme o paciente evocar.</div>`;
  }

  html += `<div class="word-grid">`;
  words.forEach((w,i)=>{
    const sel = trialSet.has(w);
    html += `<div class="word-btn${sel?' selected':''}${isBlist?' listb':''}" onclick="toggleWord('${trial}','${w}',this)">${w}</div>`;
  });
  html += `</div>`;

  const prevLabel = step===1 ? 'Dados' : TRIALS[step-2] || '—';
  const nextLabel = step===8 ? 'Reconhecimento →' : (TRIALS[step] || 'Reconhecimento') + ' →';
  const prevStep = step - 1;
  const nextStep = step + 1;

  html += `<div class="nav-btns">
    <button class="btn-prev" onclick="goStep(${prevStep})">← ${prevLabel}</button>
    <button class="btn-next" onclick="nextFromTrial(${nextStep})">${nextLabel}</button>
  </div>`;

  page.innerHTML = html;
}

function toggleWord(trial, word, el){
  if(recalled[trial].has(word)){
    recalled[trial].delete(word);
    el.classList.remove('selected');
  } else {
    recalled[trial].add(word);
    el.classList.add('selected');
  }
  const cnt = document.getElementById('tc-'+trial);
  if(cnt) cnt.textContent = recalled[trial].size;
  updateScores();
}

function nextFromTrial(nextStep){
  advanceMax(nextStep);
  goStep(nextStep);
}

// ══════════════════════════════════════════════════════
// RECOGNITION
// ══════════════════════════════════════════════════════
function renderRecognition(){
  const grid = document.getElementById('recGrid');
  let html = '';
  REC_LIST.forEach(([word, type], i) => {
    const isA = type === 'A';
    const sel = recSelected.has(i);
    let cls = 'rec-word';
    if(sel) cls += ' selected';
    html += `<div class="${cls}" onclick="toggleRec(${i},this)">${word}</div>`;
  });
  grid.innerHTML = html;
  updateRecCount();
}

function toggleRec(i, el){
  if(recSelected.has(i)){
    recSelected.delete(i);
    el.classList.remove('selected');
  } else {
    recSelected.add(i);
    el.classList.add('selected');
  }
  updateRecCount();
  updateScores();
}

function updateRecCount(){
  document.getElementById('rec-count').textContent = recSelected.size;
}

// ══════════════════════════════════════════════════════
// SCORE CALCULATION
// ══════════════════════════════════════════════════════
function calcScores(){
  const a1=recalled.A1.size, a2=recalled.A2.size, a3=recalled.A3.size;
  const a4=recalled.A4.size, a5=recalled.A5.size, b1=recalled.B1.size;
  const a6=recalled.A6.size, a7=recalled.A7.size;

  const et = a1+a2+a3+a4+a5;
  const itp = a1>0 ? +(b1/a1).toFixed(2) : null;
  const itr = a5>0 ? +(a6/a5).toFixed(2) : null;
  const ve  = a6>0 ? +(a7/a6).toFixed(2) : null;

  // Recognition: hits - false alarms
  let hits=0, fa=0;
  recSelected.forEach(i=>{
    if(REC_LIST[i][1]==='A') hits++; else fa++;
  });
  const rec = hits - fa;

  return {a1,a2,a3,a4,a5,b1,a6,a7,et,itp,itr,ve,rec,hits,fa};
}

// ══════════════════════════════════════════════════════
// NORMATIVE LOOKUP
// ══════════════════════════════════════════════════════
function getAgeGroup(age){
  if(age<6) return null;
  if(age<=8) return '6-8';
  if(age<=11) return '9-11';
  if(age<=14) return '12-14';
  if(age<=17) return '15-17';
  if(age<=20) return '18-20';
  if(age<=30) return '21-30';
  if(age<=40) return '31-40';
  if(age<=50) return '41-50';
  if(age<=60) return '51-60';
  if(age<=70) return '61-70';
  if(age<=79) return '71-79';
  return '80+';
}

function getPctBand(val, norms, metric){
  if(val===null||val===undefined) return null;
  const {p5,p25,p50,p75,p95} = norms;
  // Higher = better for most metrics; but for itr/ip higher can mean worse
  const v=parseFloat(val);
  if(v < p5[metric]) return {label:'< P5',css:'pct-vlow',pct:5};
  if(v < p25[metric]) return {label:'P5–P25',css:'pct-low',pct:25};
  if(v < p50[metric]) return {label:'P25–P50',css:'pct-avg',pct:50};
  if(v < p75[metric]) return {label:'P50–P75',css:'pct-avg',pct:75};
  if(v < p95[metric]) return {label:'P75–P95',css:'pct-high',pct:95};
  return {label:'> P95',css:'pct-high',pct:99};
}

// For ratios where LOWER is better (ve=close to 1 is ok, ir/ip close to 1 is ok)
// Actually for ve, itr, itp: value close to 1.0 = normal; < 1 could mean deterioration
// We just report the band without special inversion

// ══════════════════════════════════════════════════════
// UPDATE SCORES PANEL
// ══════════════════════════════════════════════════════
function updateScores(){
  scores = calcScores();
  const any = Object.values(recalled).some(s=>s.size>0) || recSelected.size>0;
  if(!any){ return; }

  const ageStr = document.getElementById('pac-idade').value;
  const age = parseInt(ageStr);
  const ageGroup = !isNaN(age) ? getAgeGroup(age) : null;
  const norms = ageGroup ? NORMS[ageGroup] : null;

  function row(label, val, metric, fmt){
    const display = val===null?'—':(fmt?fmt(val):val);
    const band = norms && metric && val!==null ? getPctBand(val,norms,metric) : null;
    const pctHtml = band ? `<span class="sr-pct ${band.css}">${band.label}</span>` : '';
    return `<div class="score-row"><span class="sr-label">${label}</span><div style="display:flex;align-items:center;gap:7px">${pctHtml}<span class="sr-val">${display}</span></div></div>`;
  }

  // Build learning curve
  const trials = [scores.a1,scores.a2,scores.a3,scores.a4,scores.a5];
  const maxTrial = Math.max(...trials,1);
  const curveHtml = trials.map((v,i)=>`<div class="curve-bar-wrap">
    <div class="curve-bar-val">${v}</div>
    <div class="curve-bar" style="height:${Math.round((v/Math.max(maxTrial,1))*36)+2}px"></div>
    <div class="curve-bar-label">A${i+1}</div>
  </div>`).join('');

  let html = `
  <div class="score-section">
    <div class="ss-title">Curva de aprendizagem</div>
    <div class="curve-wrap">
      <div class="curve-label">Palavras evocadas por tentativa</div>
      <div class="curve-bars">${curveHtml}</div>
    </div>
    ${row('Escore Total (ΣA1–A5)', scores.et, 'et')}
  </div>
  <div class="score-section">
    <div class="ss-title">Evocações</div>
    ${row('A1 — 1ª Tentativa', scores.a1,'a1')}
    ${row('A5 — 5ª Tentativa', scores.a5,'a5')}
    ${row('B1 — Interferência', scores.b1,'b1')}
    ${row('A6 — Pós-interferência', scores.a6,'a6')}
    ${row('A7 — Evocação tardia', scores.a7,'a7')}
  </div>
  <div class="score-section">
    <div class="ss-title">Índices derivados</div>
    ${row('Interferência Retroativa (A6/A5)', scores.itr,'ir',v=>v===null?'—':v.toFixed(2))}
    ${row('Interferência Proativa (B1/A1)', scores.itp,'ip',v=>v===null?'—':v.toFixed(2))}
    ${row('Velocidade de Esquecimento (A7/A6)', scores.ve,'ve',v=>v===null?'—':v.toFixed(2))}
  </div>
  <div class="score-section">
    <div class="ss-title">Reconhecimento (Acertos − Falsos Positivos)</div>
    ${row('Acertos (palavras Lista A)', scores.hits, null)}
    ${row('Falsos Positivos', scores.fa, null)}
    ${row('Reconhecimento (líquido)', scores.rec, 'rec')}
  </div>`;

  if(norms){
    html += `<div class="score-section"><div class="ss-title">Grupo normativo: ${ageGroup} anos</div><div style="font-size:11px;color:var(--tx3);line-height:1.5">Normas brasileiras — Paula & Malloy-Diniz (N=1.458). Percentis calculados por faixa etária.<br>Sexo apresenta efeito &lt;1% — normas não estratificadas por sexo.</div></div>`;
  } else {
    html += `<div class="score-section" style="font-size:11px;color:var(--tx3)">Informe a data de nascimento para comparação normativa por faixa etária.</div>`;
  }

  document.getElementById('scoresContent').innerHTML = html;
  document.getElementById('aiPanel').style.display = 'block';
}

function finalize(){
  advanceMax(9);
  updateScores();
  document.getElementById('aiPanel').style.display='block';
  document.getElementById('resultsPanel').scrollIntoView({behavior:'smooth'});
}

// ══════════════════════════════════════════════════════
// AGE CALCULATION
// ══════════════════════════════════════════════════════
function calcIdade(){
  const dn = document.getElementById('pac-dn').value;
  if(!dn) return;
  const d=new Date(dn), today=new Date();
  let age=today.getFullYear()-d.getFullYear();
  const m=today.getMonth()-d.getMonth();
  if(m<0||(m===0&&today.getDate()<d.getDate())) age--;
  document.getElementById('pac-idade').value = age > 0 ? age + ' anos' : '—';
  updateScores();
}

// ══════════════════════════════════════════════════════
// AI INTERPRETATION
// ══════════════════════════════════════════════════════
async function getAI(){
  const btn=document.getElementById('btnAI');
  btn.disabled=true;
  document.getElementById('ai-icon').innerHTML='<div class="spinner"></div>';
  document.getElementById('ai-txt').textContent='Gerando interpretação…';
  document.getElementById('aiContent').innerHTML='';

  const pac = {
    nome: document.getElementById('pac-nome').value || '—',
    dn: document.getElementById('pac-dn').value || '—',
    idade: document.getElementById('pac-idade').value || '—',
    sexo: document.getElementById('pac-sexo').value || '—',
    esc: document.getElementById('pac-esc').value || '—',
    exam: document.getElementById('pac-exam').value || '—',
    obs: document.getElementById('pac-obs').value || '—',
  };

  const ageStr = document.getElementById('pac-idade').value;
  const age = parseInt(ageStr);
  const ageGroup = !isNaN(age) ? getAgeGroup(age) : null;

  const payload = { pac, scores, ageGroup };

  try {
    const res = await fetch('ravlt_ai.php',{
      method:'POST',
      headers:{'Content-Type':'application/json'},
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if(data.erro){
      document.getElementById('aiContent').innerHTML=`<div style="padding:14px 18px;font-size:13px;color:var(--red2)">⚠ ${data.erro}</div>`;
    } else {
      renderAI(data.interpretacao);
      document.getElementById('aiAviso').style.display='block';
    }
  } catch(e){
    document.getElementById('aiContent').innerHTML=`<div style="padding:14px 18px;font-size:13px;color:var(--red2)">⚠ Erro de conexão.</div>`;
  } finally {
    btn.disabled=false;
    document.getElementById('ai-icon').textContent='✦';
    document.getElementById('ai-txt').textContent='Gerar Interpretação Clínica';
  }
}

function renderAI(text){
  const blocks=[];
  let cur=null;
  text.split('\n').forEach(line=>{
    const m=line.match(/^##\s+(.+)/);
    if(m){if(cur)blocks.push(cur);cur={t:m[1],ls:[]};}
    else{if(!cur)cur={t:'Análise',ls:[]};cur.ls.push(line);}
  });
  if(cur)blocks.push(cur);

  let html='<div style="padding:0 18px 14px">';
  blocks.filter(b=>b.ls.join('').trim()).forEach(b=>{
    html+=`<div class="ai-sec"><div class="ai-sec-title">${b.t}</div><div class="ai-text">${esc(b.ls.join('\n').trim())}</div></div>`;
  });
  html+='</div>';
  document.getElementById('aiContent').innerHTML=html;
}

function esc(t){return t.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');}

// ══════════════════════════════════════════════════════
// IMPRIMIR
// ══════════════════════════════════════════════════════
function imprimirResultado(){
  // Preenche cabeçalho de impressão com dados atuais
  document.getElementById('ph-nome').textContent  = document.getElementById('pac-nome').value  || '—';
  document.getElementById('ph-idade').textContent = document.getElementById('pac-idade').value || '—';
  document.getElementById('ph-sexo').textContent  = document.getElementById('pac-sexo').value  || '—';
  document.getElementById('ph-exam').textContent  = document.getElementById('pac-exam').value  || '—';
  const dataVal = document.getElementById('pac-data').value;
  document.getElementById('ph-data').textContent  = dataVal
    ? new Date(dataVal + 'T12:00:00').toLocaleDateString('pt-BR')
    : '—';
  window.print();
}

// ══ INIT ══
document.addEventListener('DOMContentLoaded',()=>{
  // Set today as exam date
  document.getElementById('pac-data').valueAsDate = new Date();
  // Mark all steps initially
  updateStepBar(0);
});
</script>
</body></html>
