<?php
// ════════════════════════════════════════
// beck.php — Escalas de Beck (BDI, BAI, BHS)
// ════════════════════════════════════════
require_once 'config.php';
session_set_cookie_params(['lifetime'=>SESSION_LIFETIME,'path'=>'/','secure'=>true,'httponly'=>true,'samesite'=>'Strict']);
session_name('kcs_sess');
session_start();
if (empty($_SESSION['uid']) || time() >= ($_SESSION['expires'] ?? 0)) {
    session_destroy();
    header('Location: login.php');
    exit;
}
$nome = htmlspecialchars(explode(' ', $_SESSION['nome'] ?? 'Usuário')[0]);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>KCS PSI — Escalas Beck</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#080c12;--s1:#0d1520;--s2:#121d2e;--brd:#1e2f45;--brd2:#253a54;
  --tx:#e2eaf4;--tx2:#8ba4be;--tx3:#4d6a84;
  --red:#e03a2a;--red2:#f06050;
  --teal:#0a9e8c;--teal2:#0cc5b0;
  --gold:#c9963a;--gold2:#daa84a;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html,body{min-height:100%;background:var(--bg);color:var(--tx);font-family:'Plus Jakarta Sans',system-ui,sans-serif;font-size:14px}
body::before{content:'';position:fixed;inset:0;background:
  radial-gradient(ellipse at 15% 40%,rgba(201,150,58,.06),transparent 50%),
  radial-gradient(ellipse at 85% 70%,rgba(10,158,140,.05),transparent 55%),
  radial-gradient(ellipse at 50% 0%,rgba(224,58,42,.04),transparent 40%);
  pointer-events:none}
.nav{position:sticky;top:0;z-index:100;background:rgba(8,12,18,.9);backdrop-filter:blur(16px);border-bottom:1px solid var(--brd);padding:0 24px;display:flex;align-items:center;gap:12px;height:56px}
.nav-back{display:flex;align-items:center;gap:6px;font-size:12px;color:var(--tx3);text-decoration:none;border:1px solid var(--brd);border-radius:6px;padding:5px 12px;transition:all .2s;white-space:nowrap}
.nav-back:hover{border-color:var(--brd2);color:var(--tx2)}
.nav-title{font-size:13px;font-weight:700;color:var(--tx2);flex:1}
.nav-badge{font-size:10px;font-family:'JetBrains Mono',monospace;background:rgba(201,150,58,.15);color:var(--gold2);border:1px solid rgba(201,150,58,.25);padding:3px 10px;border-radius:20px}
.main{max-width:860px;margin:0 auto;padding:36px 24px 80px}
.page-header{margin-bottom:32px}
.page-eyebrow{font-size:10px;font-family:'JetBrains Mono',monospace;color:var(--gold);letter-spacing:.8px;text-transform:uppercase;margin-bottom:8px}
.page-title{font-size:26px;font-weight:800;color:#fff;letter-spacing:-.4px;margin-bottom:6px}
.page-title span{background:linear-gradient(90deg,var(--gold),var(--gold2));-webkit-background-clip:text;-webkit-text-fill-color:transparent}
.page-sub{font-size:12px;color:var(--tx3);line-height:1.6}
.patient-card{background:var(--s1);border:1px solid var(--brd);border-radius:14px;padding:24px;margin-bottom:28px}
.patient-card-title{font-size:10px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;color:var(--tx3);font-family:'JetBrains Mono',monospace;margin-bottom:16px}
.patient-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:12px}
.field-group{display:flex;flex-direction:column;gap:5px}
.field-label{font-size:10px;font-family:'JetBrains Mono',monospace;color:var(--tx3);letter-spacing:.5px;text-transform:uppercase}
.field-input{background:var(--s2);border:1px solid var(--brd);border-radius:8px;padding:9px 12px;font-size:13px;color:var(--tx);font-family:'Plus Jakarta Sans',sans-serif;outline:none;transition:border-color .2s;width:100%}
.field-input:focus{border-color:var(--gold)}
.field-input::placeholder{color:var(--tx3)}
select.field-input{cursor:pointer}
.tabs-wrap{margin-bottom:24px}
.tabs{display:flex;gap:4px;background:var(--s1);border:1px solid var(--brd);border-radius:12px;padding:5px}
.tab-btn{flex:1;padding:10px 16px;border:none;border-radius:8px;font-size:12px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;cursor:pointer;background:transparent;color:var(--tx3);transition:all .2s;white-space:nowrap}
.tab-btn.active{color:#fff}
.tab-btn[data-scale="BDI"].active{background:rgba(224,58,42,.2);color:var(--red2)}
.tab-btn[data-scale="BAI"].active{background:rgba(10,158,140,.2);color:var(--teal2)}
.tab-btn[data-scale="BHS"].active{background:rgba(201,150,58,.2);color:var(--gold2)}
.tab-btn:hover:not(.active){color:var(--tx2)}
.scale-panel{display:none}
.scale-panel.active{display:block}
.scale-header{background:var(--s1);border:1px solid var(--brd);border-radius:14px;padding:20px 24px;margin-bottom:16px;display:flex;align-items:center;justify-content:space-between;gap:16px}
.scale-code{font-size:10px;font-family:'JetBrains Mono',monospace;letter-spacing:.6px;text-transform:uppercase;margin-bottom:4px}
.scale-code.bdi{color:var(--red2)}
.scale-code.bai{color:var(--teal2)}
.scale-code.bhs{color:var(--gold2)}
.scale-name{font-size:16px;font-weight:700;color:#fff}
.scale-desc{font-size:11px;color:var(--tx3);margin-top:3px}
.score-display{text-align:right;flex-shrink:0}
.score-val{font-size:32px;font-weight:800;color:#fff;font-family:'JetBrains Mono',monospace;line-height:1}
.score-max{font-size:12px;color:var(--tx3);margin-top:2px}
.score-label{font-size:11px;font-weight:600;margin-top:4px;padding:3px 10px;border-radius:20px;display:inline-block}
.questionnaire{display:flex;flex-direction:column;gap:10px;margin-bottom:24px}
.q-group{background:var(--s1);border:1px solid var(--brd);border-radius:12px;overflow:hidden;transition:border-color .2s}
.q-group:has(input:checked){border-color:var(--brd2)}
.q-group-header{padding:14px 18px 10px;display:flex;align-items:center;gap:10px}
.q-num{width:24px;height:24px;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;font-family:'JetBrains Mono',monospace;flex-shrink:0}
.q-num.bdi{background:rgba(224,58,42,.15);color:var(--red2)}
.q-num.bai{background:rgba(10,158,140,.15);color:var(--teal2)}
.q-num.bhs{background:rgba(201,150,58,.15);color:var(--gold2)}
.q-topic{font-size:12px;color:var(--tx3)}
.q-options{padding:0 18px 14px;display:flex;flex-direction:column;gap:6px}
.opt-radio{display:flex;align-items:flex-start;gap:10px;padding:8px 12px;border-radius:8px;cursor:pointer;transition:background .15s;border:1px solid transparent}
.opt-radio:hover{background:rgba(255,255,255,.03)}
.opt-radio input[type=radio]{display:none}
.opt-radio-indicator{width:18px;height:18px;border-radius:50%;border:2px solid var(--brd2);flex-shrink:0;margin-top:1px;transition:all .2s;display:flex;align-items:center;justify-content:center}
.opt-radio input:checked + .opt-radio-indicator{border-color:var(--red2);background:var(--red2)}
.opt-radio input:checked + .opt-radio-indicator::after{content:'';width:6px;height:6px;border-radius:50%;background:#fff}
.opt-radio-label{font-size:13px;color:var(--tx2);line-height:1.5}
.opt-score{font-size:10px;font-family:'JetBrains Mono',monospace;color:var(--tx3);margin-left:auto;flex-shrink:0;padding-top:2px}
.opt-radio:has(input:checked){background:rgba(255,255,255,.04);border-color:var(--brd2)}
.q-row-bai{display:flex;align-items:center;gap:0;padding:10px 18px;transition:background .15s;border-radius:8px}
.q-row-bai:hover{background:rgba(255,255,255,.02)}
.q-row-bai:has(input:checked){background:rgba(10,158,140,.05)}
.q-row-text{flex:1;font-size:13px;color:var(--tx2);padding-right:16px;line-height:1.4}
.q-row-num{font-size:10px;font-family:'JetBrains Mono',monospace;color:var(--tx3);margin-right:8px;width:16px;flex-shrink:0}
.bai-cols{display:flex;gap:0;flex-shrink:0}
.bai-col{display:flex;align-items:center;justify-content:center;width:64px}
.bai-col input[type=radio]{display:none}
.bai-radio-btn{width:28px;height:28px;border-radius:8px;border:2px solid var(--brd2);cursor:pointer;transition:all .2s;display:flex;align-items:center;justify-content:center;font-size:10px;color:var(--tx3)}
.bai-col input:checked ~ .bai-radio-btn,.bai-col:has(input:checked) .bai-radio-btn{border-color:var(--teal2);background:rgba(10,158,140,.2);color:var(--teal2)}
.bai-col-headers{display:flex;flex-shrink:0;margin-bottom:4px}
.bai-col-header{width:64px;text-align:center;font-size:9px;font-family:'JetBrains Mono',monospace;color:var(--tx3);letter-spacing:.3px;line-height:1.3;padding:0 4px}
.q-row-bhs{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 18px;border-radius:8px;transition:background .15s}
.q-row-bhs:hover{background:rgba(255,255,255,.02)}
.q-row-bhs:has(input:checked){background:rgba(201,150,58,.04)}
.bhs-text{font-size:13px;color:var(--tx2);line-height:1.5;flex:1}
.bhs-toggle{display:flex;gap:6px;flex-shrink:0}
.bhs-opt{display:flex;flex-direction:column;align-items:center;gap:4px}
.bhs-opt input[type=radio]{display:none}
.bhs-opt-btn{width:52px;height:32px;border-radius:8px;border:1.5px solid var(--brd2);cursor:pointer;font-size:11px;font-weight:700;font-family:'JetBrains Mono',monospace;color:var(--tx3);transition:all .2s;display:flex;align-items:center;justify-content:center;letter-spacing:.3px}
.bhs-opt.correct input:checked ~ .bhs-opt-btn,.bhs-opt.correct:has(input:checked) .bhs-opt-btn{border-color:var(--teal2);background:rgba(10,158,140,.2);color:var(--teal2)}
.bhs-opt.wrong input:checked ~ .bhs-opt-btn,.bhs-opt.wrong:has(input:checked) .bhs-opt-btn{border-color:var(--red2);background:rgba(224,58,42,.15);color:var(--red2)}
.bhs-opt-lbl{font-size:9px;font-family:'JetBrains Mono',monospace;color:var(--tx3)}
.result-title{font-size:10px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;color:var(--tx3);font-family:'JetBrains Mono',monospace;margin-bottom:16px;padding-bottom:10px;border-bottom:1px solid var(--brd)}
.result-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:20px}
.result-card{background:var(--s1);border:1px solid var(--brd);border-radius:12px;padding:18px;text-align:center;position:relative;overflow:hidden}
.result-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px}
.result-card.bdi::before{background:linear-gradient(90deg,var(--red),var(--red2))}
.result-card.bai::before{background:linear-gradient(90deg,var(--teal),var(--teal2))}
.result-card.bhs::before{background:linear-gradient(90deg,var(--gold),var(--gold2))}
.result-card-code{font-size:10px;font-family:'JetBrains Mono',monospace;color:var(--tx3);margin-bottom:8px;letter-spacing:.5px}
.result-card-score{font-size:36px;font-weight:800;font-family:'JetBrains Mono',monospace;color:#fff;line-height:1;margin-bottom:6px}
.result-card-max{font-size:11px;color:var(--tx3)}
.result-card-level{font-size:12px;font-weight:700;margin-top:10px;padding:4px 12px;border-radius:20px;display:inline-block}
.level-minimal,.level-none{background:rgba(10,158,140,.15);color:var(--teal2);border:1px solid rgba(10,158,140,.25)}
.level-mild{background:rgba(201,150,58,.15);color:var(--gold2);border:1px solid rgba(201,150,58,.25)}
.level-moderate{background:rgba(224,130,42,.15);color:#f09040;border:1px solid rgba(224,130,42,.25)}
.level-severe{background:rgba(224,58,42,.15);color:var(--red2);border:1px solid rgba(224,58,42,.25)}
.gauge-wrap{margin-bottom:20px}
.gauge-row{display:flex;align-items:center;gap:12px;margin-bottom:10px}
.gauge-label{font-size:11px;color:var(--tx3);width:36px;font-family:'JetBrains Mono',monospace;flex-shrink:0}
.gauge-bar-bg{flex:1;height:8px;background:var(--brd);border-radius:4px;overflow:hidden}
.gauge-bar-fill{height:100%;border-radius:4px;transition:width .6s cubic-bezier(.25,.8,.25,1)}
.gauge-bar-fill.bdi{background:linear-gradient(90deg,var(--red),var(--red2))}
.gauge-bar-fill.bai{background:linear-gradient(90deg,var(--teal),var(--teal2))}
.gauge-bar-fill.bhs{background:linear-gradient(90deg,var(--gold),var(--gold2))}
.gauge-score{font-size:12px;font-weight:700;font-family:'JetBrains Mono',monospace;width:28px;text-align:right;flex-shrink:0}
.gauge-score.bdi{color:var(--red2)}
.gauge-score.bai{color:var(--teal2)}
.gauge-score.bhs{color:var(--gold2)}
.cutoff-table{width:100%;border-collapse:collapse;margin-top:8px;font-size:12px}
.cutoff-table th{text-align:left;padding:8px 12px;font-family:'JetBrains Mono',monospace;font-size:10px;color:var(--tx3);letter-spacing:.4px;border-bottom:1px solid var(--brd)}
.cutoff-table td{padding:8px 12px;color:var(--tx2);border-bottom:1px solid rgba(30,47,69,.5)}
.cutoff-table tr:last-child td{border-bottom:none}
.cutoff-table tr.highlighted td{background:rgba(255,255,255,.03);color:#fff}
.cutoff-dot{width:8px;height:8px;border-radius:50%;display:inline-block;margin-right:6px;vertical-align:middle}
.ai-section{background:var(--s1);border:1px solid var(--brd);border-radius:14px;overflow:hidden;margin-top:20px}
.ai-header{padding:16px 20px;border-bottom:1px solid var(--brd);display:flex;align-items:center;justify-content:space-between;gap:12px}
.ai-title{display:flex;align-items:center;gap:8px;font-size:12px;font-weight:700;color:var(--tx2)}
.ai-dot{width:8px;height:8px;border-radius:50%;background:var(--gold2);animation:pulse 2s infinite}
@keyframes pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.5;transform:scale(.85)}}
.ai-body{padding:20px;min-height:80px;font-size:13px;color:var(--tx2);line-height:1.8;white-space:pre-wrap}
.ai-body.empty{color:var(--tx3);font-style:italic;font-size:12px}
.ai-body.loading{display:flex;align-items:center;gap:10px;color:var(--tx3)}
.ai-spinner{width:16px;height:16px;border:2px solid var(--brd2);border-top-color:var(--gold2);border-radius:50%;animation:spin .7s linear infinite;flex-shrink:0}
@keyframes spin{to{transform:rotate(360deg)}}
.btn-gerar{background:linear-gradient(135deg,rgba(201,150,58,.2),rgba(201,150,58,.1));border:1px solid rgba(201,150,58,.3);border-radius:8px;color:var(--gold2);font-size:12px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;padding:8px 18px;cursor:pointer;transition:all .25s;white-space:nowrap}
.btn-gerar:hover{background:linear-gradient(135deg,rgba(201,150,58,.3),rgba(201,150,58,.15));border-color:rgba(201,150,58,.5)}
.btn-gerar:disabled{opacity:.4;cursor:not-allowed}
.actions{display:flex;gap:10px;margin-top:24px;flex-wrap:wrap}
.btn-primary{background:linear-gradient(135deg,var(--gold),var(--gold2));border:none;border-radius:10px;color:#000;font-size:13px;font-weight:700;font-family:'Plus Jakarta Sans',sans-serif;padding:12px 28px;cursor:pointer;transition:all .25s}
.btn-primary:hover{transform:translateY(-1px);box-shadow:0 8px 24px rgba(201,150,58,.3)}
.btn-secondary{background:var(--s1);border:1px solid var(--brd2);border-radius:10px;color:var(--tx2);font-size:13px;font-weight:600;font-family:'Plus Jakarta Sans',sans-serif;padding:12px 28px;cursor:pointer;transition:all .2s}
.btn-secondary:hover{border-color:var(--tx3);color:var(--tx)}
.btn-print{background:none;border:1px solid var(--brd);border-radius:10px;color:var(--tx3);font-size:12px;font-family:'JetBrains Mono',monospace;padding:12px 20px;cursor:pointer;transition:all .2s}
.btn-print:hover{border-color:var(--brd2);color:var(--tx2)}
.alert{background:rgba(224,58,42,.08);border:1px solid rgba(224,58,42,.2);border-radius:10px;padding:12px 16px;font-size:12px;color:var(--red2);margin-top:12px;display:none}
.alert.show{display:flex;align-items:center;gap:8px}
#resultado-completo{display:none}
#resultado-completo.visible{display:block}
.resultado-header{background:linear-gradient(135deg,var(--s2),var(--s1));border:1px solid var(--brd);border-radius:14px;padding:28px;margin-bottom:20px;position:relative;overflow:hidden}
.resultado-header::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--red),var(--gold),var(--teal))}
.resultado-header-grid{display:grid;grid-template-columns:1fr auto;gap:20px;align-items:start}
.resultado-nome{font-size:20px;font-weight:800;color:#fff;margin-bottom:4px}
.resultado-info{font-size:12px;color:var(--tx3);font-family:'JetBrains Mono',monospace;line-height:1.8}
.resultado-date{font-size:11px;font-family:'JetBrains Mono',monospace;color:var(--tx3);text-align:right}
@media print{
  body{background:#fff!important;color:#000!important}
  .nav,.tabs-wrap,.actions,.tab-btn,#panels,.alert{display:none!important}
  #resultado-completo{display:block!important}
  .resultado-header,.result-card,.ai-section{border:1px solid #ccc!important;background:#fff!important}
  .result-card-score,.resultado-nome{color:#000!important}
  .ai-body{color:#222!important}
  *{color-adjust:exact;-webkit-print-color-adjust:exact;print-color-adjust:exact}
}
@media(max-width:640px){
  .result-grid{grid-template-columns:1fr}
  .bai-cols,.bai-col-headers{display:none}
  .q-row-bai{flex-direction:column;align-items:flex-start}
  .tabs{flex-wrap:wrap}
  .patient-grid{grid-template-columns:1fr 1fr}
}
</style>
</head>
<body>

<nav class="nav">
  <a class="nav-back" href="home.php">← Painel</a>
  <div class="nav-title">Escalas Beck — BDI · BAI · BHS</div>
  <div class="nav-badge">Análise IA</div>
</nav>

<main class="main">

  <div class="page-header">
    <div class="page-eyebrow">// Inventários de Beck</div>
    <h1 class="page-title">Escalas <span>Beck</span></h1>
    <p class="page-sub">Avaliação de depressão, ansiedade e desesperança. Preencha os dados do paciente e responda aos três inventários.</p>
  </div>

  <div class="patient-card">
    <div class="patient-card-title">Dados do Avaliado</div>
    <div class="patient-grid">
      <div class="field-group">
        <label class="field-label" for="f-nome">Nome completo</label>
        <input class="field-input" type="text" id="f-nome" placeholder="Nome do paciente">
      </div>
      <div class="field-group">
        <label class="field-label" for="f-idade">Idade</label>
        <input class="field-input" type="number" id="f-idade" placeholder="Ex: 32" min="13" max="120">
      </div>
      <div class="field-group">
        <label class="field-label" for="f-sexo">Sexo</label>
        <select class="field-input" id="f-sexo">
          <option value="">Selecione</option>
          <option value="Masculino">Masculino</option>
          <option value="Feminino">Feminino</option>
          <option value="Não informado">Não informado</option>
        </select>
      </div>
      <div class="field-group">
        <label class="field-label" for="f-escolaridade">Escolaridade</label>
        <select class="field-input" id="f-escolaridade">
          <option value="">Selecione</option>
          <option value="Ensino Fundamental">Ensino Fundamental</option>
          <option value="Ensino Médio">Ensino Médio</option>
          <option value="Ensino Superior">Ensino Superior</option>
          <option value="Pós-graduação">Pós-graduação</option>
        </select>
      </div>
      <div class="field-group">
        <label class="field-label" for="f-estado-civil">Estado Civil</label>
        <select class="field-input" id="f-estado-civil">
          <option value="">Selecione</option>
          <option value="Solteiro(a)">Solteiro(a)</option>
          <option value="Casado(a)">Casado(a)</option>
          <option value="Divorciado(a)">Divorciado(a)</option>
          <option value="Viúvo(a)">Viúvo(a)</option>
          <option value="União estável">União estável</option>
        </select>
      </div>
      <div class="field-group">
        <label class="field-label" for="f-queixa">Queixa principal</label>
        <input class="field-input" type="text" id="f-queixa" placeholder="Opcional">
      </div>
    </div>
  </div>

  <div class="tabs-wrap">
    <div class="tabs">
      <button class="tab-btn active" data-scale="BDI" onclick="switchTab('BDI')">📊 BDI — Depressão</button>
      <button class="tab-btn" data-scale="BAI" onclick="switchTab('BAI')">💠 BAI — Ansiedade</button>
      <button class="tab-btn" data-scale="BHS" onclick="switchTab('BHS')">🔮 BHS — Desesperança</button>
    </div>
  </div>

  <div id="panels">

    <div class="scale-panel active" id="panel-BDI">
      <div class="scale-header">
        <div class="scale-info">
          <div class="scale-code bdi">BDI · Inventário de Depressão de Beck</div>
          <div class="scale-name">Beck Depression Inventory</div>
          <div class="scale-desc">21 grupos de afirmações · última semana, incluindo hoje</div>
        </div>
        <div class="score-display">
          <div class="score-val" id="bdi-score-display">—</div>
          <div class="score-max">/ 63</div>
          <div class="score-label" id="bdi-level-display">—</div>
        </div>
      </div>
      <div class="questionnaire" id="bdi-questionnaire"></div>
    </div>

    <div class="scale-panel" id="panel-BAI">
      <div class="scale-header">
        <div class="scale-info">
          <div class="scale-code bai">BAI · Inventário de Ansiedade de Beck</div>
          <div class="scale-name">Beck Anxiety Inventory</div>
          <div class="scale-desc">21 sintomas · intensidade na última semana, incluindo hoje</div>
        </div>
        <div class="score-display">
          <div class="score-val" id="bai-score-display">—</div>
          <div class="score-max">/ 63</div>
          <div class="score-label" id="bai-level-display">—</div>
        </div>
      </div>
      <div class="questionnaire" id="bai-questionnaire"></div>
    </div>

    <div class="scale-panel" id="panel-BHS">
      <div class="scale-header">
        <div class="scale-info">
          <div class="scale-code bhs">BHS · Escala de Desesperança de Beck</div>
          <div class="scale-name">Beck Hopelessness Scale</div>
          <div class="scale-desc">20 afirmações · responda Certo ou Errado conforme sua atitude na última semana</div>
        </div>
        <div class="score-display">
          <div class="score-val" id="bhs-score-display">—</div>
          <div class="score-max">/ 20</div>
          <div class="score-label" id="bhs-level-display">—</div>
        </div>
      </div>
      <div class="questionnaire" id="bhs-questionnaire"></div>
    </div>

  </div>

  <div class="actions">
    <button class="btn-primary" onclick="calcularTodos()">Calcular Resultados</button>
    <button class="btn-secondary" onclick="verResultado()">Ver Resultado Completo</button>
    <button class="btn-print" onclick="imprimirLaudo()">⎙ Imprimir Laudo</button>
  </div>

  <div class="alert" id="alert-box">
    <span>⚠</span> <span id="alert-msg">Preencha todos os itens antes de calcular.</span>
  </div>

  <div id="resultado-completo">

    <div class="resultado-header">
      <div class="resultado-header-grid">
        <div>
          <div style="font-size:10px;font-family:'JetBrains Mono',monospace;color:var(--tx3);letter-spacing:.6px;margin-bottom:6px">ESCALAS BECK · KCS PSI</div>
          <div class="resultado-nome" id="r-nome">—</div>
          <div class="resultado-info" id="r-info">—</div>
        </div>
        <div class="resultado-date" id="r-date">—</div>
      </div>
    </div>

    <div class="result-title">Escores por Escala</div>

    <div class="result-grid">
      <div class="result-card bdi">
        <div class="result-card-code">BDI · DEPRESSÃO</div>
        <div class="result-card-score" id="r-bdi-score">—</div>
        <div class="result-card-max">pontos / 63</div>
        <div class="result-card-level" id="r-bdi-level">—</div>
      </div>
      <div class="result-card bai">
        <div class="result-card-code">BAI · ANSIEDADE</div>
        <div class="result-card-score" id="r-bai-score">—</div>
        <div class="result-card-max">pontos / 63</div>
        <div class="result-card-level" id="r-bai-level">—</div>
      </div>
      <div class="result-card bhs">
        <div class="result-card-code">BHS · DESESPERANÇA</div>
        <div class="result-card-score" id="r-bhs-score">—</div>
        <div class="result-card-max">pontos / 20</div>
        <div class="result-card-level" id="r-bhs-level">—</div>
      </div>
    </div>

    <div class="result-title">Perfil Gráfico</div>
    <div class="gauge-wrap">
      <div class="gauge-row">
        <div class="gauge-label">BDI</div>
        <div class="gauge-bar-bg"><div class="gauge-bar-fill bdi" id="gauge-bdi" style="width:0%"></div></div>
        <div class="gauge-score bdi" id="gauge-bdi-val">—</div>
      </div>
      <div class="gauge-row">
        <div class="gauge-label">BAI</div>
        <div class="gauge-bar-bg"><div class="gauge-bar-fill bai" id="gauge-bai" style="width:0%"></div></div>
        <div class="gauge-score bai" id="gauge-bai-val">—</div>
      </div>
      <div class="gauge-row">
        <div class="gauge-label">BHS</div>
        <div class="gauge-bar-bg"><div class="gauge-bar-fill bhs" id="gauge-bhs" style="width:0%"></div></div>
        <div class="gauge-score bhs" id="gauge-bhs-val">—</div>
      </div>
    </div>

    <div class="result-title">Pontos de Corte Normativos</div>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:16px;margin-bottom:24px">

      <div style="background:var(--s1);border:1px solid var(--brd);border-radius:12px;overflow:hidden">
        <div style="padding:12px 16px;border-bottom:1px solid var(--brd);font-size:10px;font-family:'JetBrains Mono',monospace;color:var(--red2)">BDI · DEPRESSÃO</div>
        <table class="cutoff-table">
          <tr><th><span class="cutoff-dot" style="background:#0cc5b0"></span>Nível</th><th>Pontuação</th></tr>
          <tr id="cut-bdi-0"><td><span class="cutoff-dot" style="background:#0cc5b0"></span>Mínimo</td><td>0 – 9</td></tr>
          <tr id="cut-bdi-1"><td><span class="cutoff-dot" style="background:#daa84a"></span>Leve a moderado</td><td>10 – 18</td></tr>
          <tr id="cut-bdi-2"><td><span class="cutoff-dot" style="background:#f09040"></span>Moderado a grave</td><td>19 – 29</td></tr>
          <tr id="cut-bdi-3"><td><span class="cutoff-dot" style="background:#f06050"></span>Grave</td><td>30 – 63</td></tr>
        </table>
      </div>

      <div style="background:var(--s1);border:1px solid var(--brd);border-radius:12px;overflow:hidden">
        <div style="padding:12px 16px;border-bottom:1px solid var(--brd);font-size:10px;font-family:'JetBrains Mono',monospace;color:var(--teal2)">BAI · ANSIEDADE</div>
        <table class="cutoff-table">
          <tr><th>Nível</th><th>Pontuação</th></tr>
          <tr id="cut-bai-0"><td><span class="cutoff-dot" style="background:#0cc5b0"></span>Mínima</td><td>0 – 10</td></tr>
          <tr id="cut-bai-1"><td><span class="cutoff-dot" style="background:#daa84a"></span>Leve</td><td>11 – 19</td></tr>
          <tr id="cut-bai-2"><td><span class="cutoff-dot" style="background:#f09040"></span>Moderada</td><td>20 – 30</td></tr>
          <tr id="cut-bai-3"><td><span class="cutoff-dot" style="background:#f06050"></span>Grave</td><td>31 – 63</td></tr>
        </table>
      </div>

      <div style="background:var(--s1);border:1px solid var(--brd);border-radius:12px;overflow:hidden">
        <div style="padding:12px 16px;border-bottom:1px solid var(--brd);font-size:10px;font-family:'JetBrains Mono',monospace;color:var(--gold2)">BHS · DESESPERANÇA</div>
        <table class="cutoff-table">
          <tr><th>Nível</th><th>Pontuação</th></tr>
          <tr id="cut-bhs-0"><td><span class="cutoff-dot" style="background:#0cc5b0"></span>Mínima</td><td>0 – 3</td></tr>
          <tr id="cut-bhs-1"><td><span class="cutoff-dot" style="background:#daa84a"></span>Leve</td><td>4 – 8</td></tr>
          <tr id="cut-bhs-2"><td><span class="cutoff-dot" style="background:#f09040"></span>Moderada</td><td>9 – 14</td></tr>
          <tr id="cut-bhs-3"><td><span class="cutoff-dot" style="background:#f06050"></span>Grave</td><td>15 – 20</td></tr>
        </table>
      </div>

    </div>

    <div class="result-title">Interpretação Clínica Assistida por IA</div>
    <div class="ai-section">
      <div class="ai-header">
        <div class="ai-title">
          <div class="ai-dot"></div>
          Análise clínica auxiliar
        </div>
        <button class="btn-gerar" id="btn-gerar" onclick="gerarConclusao()">Gerar Interpretação</button>
      </div>
      <div class="ai-body empty" id="ai-body">
        Clique em "Gerar Interpretação" para obter uma análise clínica baseada nos escores.
      </div>
    </div>

    <div style="margin-top:16px;font-size:10px;color:var(--tx3);font-family:'JetBrains Mono',monospace;line-height:1.7">
      ⚠ A interpretação gerada por IA é auxiliar e não substitui o julgamento clínico do profissional.<br>
      BDI, BAI e BHS © Aaron T. Beck · Tradução e adaptação brasileira: Casa do Psicólogo, 2001.
    </div>

  </div>

</main>

<script>
const BDI_ITEMS = [
  { topic: 'Tristeza', opts: ['Não me sinto triste.','Eu me sinto triste.','Estou sempre triste e não consigo sair disto.','Estou tão triste ou infeliz que não consigo suportar.'] },
  { topic: 'Pessimismo', opts: ['Não estou especialmente desanimado quanto ao futuro.','Eu me sinto desanimado quanto ao futuro.','Acho que nada tenho a esperar.','Acho o futuro sem esperança e tenho a impressão de que as coisas não podem melhorar.'] },
  { topic: 'Fracasso', opts: ['Não me sinto um fracasso.','Acho que fracassei mais do que uma pessoa comum.','Quando olho para trás, na minha vida, tudo o que posso ver é um monte de fracassos.','Acho que, como pessoa, sou um completo fracasso.'] },
  { topic: 'Perda de Prazer', opts: ['Tenho tanto prazer em tudo como antes.','Não sinto mais prazer nas coisas como antes.','Não encontro um prazer real em mais nada.','Estou insatisfeito ou aborrecido com tudo.'] },
  { topic: 'Culpa', opts: ['Não me sinto especialmente culpado.','Eu me sinto culpado grande parte do tempo.','Eu me sinto culpado na maior parte do tempo.','Eu me sinto sempre culpado.'] },
  { topic: 'Punição', opts: ['Não acho que esteja sendo punido.','Acho que posso ser punido.','Creio que vou ser punido.','Acho que estou sendo punido.'] },
  { topic: 'Autodepreciação', opts: ['Não me sinto decepcionado comigo mesmo.','Estou decepcionado comigo mesmo.','Estou enojado de mim.','Eu me odeio.'] },
  { topic: 'Autocrítica', opts: ['Não me sinto de qualquer modo pior que os outros.','Sou crítico em relação a mim por minhas fraquezas ou erros.','Eu me culpo sempre por minhas falhas.','Eu me culpo por tudo de mal que acontece.'] },
  { topic: 'Ideação Suicida', opts: ['Não tenho quaisquer ideias de me matar.','Tenho ideias de me matar, mas não as executaria.','Gostaria de me matar.','Eu me mataria se tivesse oportunidade.'] },
  { topic: 'Choro', opts: ['Não choro mais que o habitual.','Choro mais agora do que costumava.','Agora, choro o tempo todo.','Costumava ser capaz de chorar, mas agora não consigo, mesmo que o queira.'] },
  { topic: 'Agitação', opts: ['Não sou mais irritado agora do que já fui.','Fico aborrecido ou irritado mais facilmente do que costumava.','Agora, eu me sinto irritado o tempo todo.','Não me irrito mais com coisas que costumavam me irritar.'] },
  { topic: 'Perda de Interesse', opts: ['Não perdi o interesse pelas outras pessoas.','Estou menos interessado pelas outras pessoas do que costumava estar.','Perdi a maior parte do meu interesse pelas outras pessoas.','Perdi todo o interesse pelas outras pessoas.'] },
  { topic: 'Indecisão', opts: ['Tomo decisões tão bem quanto antes.','Adio as tomadas de decisões mais do que costumava.','Tenho mais dificuldades de tomar decisões do que antes.','Absolutamente não consigo mais tomar decisões.'] },
  { topic: 'Inutilidade', opts: ['Não acho que de qualquer modo pareço pior do que antes.','Estou preocupado em estar parecendo velho ou sem atrativo.','Acho que há mudanças permanentes na minha aparência, que me fazem parecer sem atrativo.','Acredito que pareço feio.'] },
  { topic: 'Perda de Energia', opts: ['Posso trabalhar tão bem quanto antes.','É preciso algum esforço extra para fazer alguma coisa.','Tenho que me esforçar muito para fazer alguma coisa.','Não consigo mais fazer qualquer trabalho.'] },
  { topic: 'Insônia', opts: ['Consigo dormir tão bem como o habitual.','Não durmo tão bem como costumava.','Acordo 1 a 2 horas mais cedo do que habitualmente e acho difícil voltar a dormir.','Acordo várias horas mais cedo do que costumava e não consigo voltar a dormir.'] },
  { topic: 'Irritabilidade', opts: ['Não fico mais cansado do que o habitual.','Fico cansado mais facilmente do que costumava.','Fico cansado em fazer qualquer coisa.','Estou cansado demais para fazer qualquer coisa.'] },
  { topic: 'Apetite', opts: ['O meu apetite não está pior do que o habitual.','Meu apetite não é tão bom como costumava ser.','Meu apetite é muito pior agora.','Absolutamente não tenho mais apetite.'] },
  { topic: 'Perda de Peso', opts: ['Não tenho perdido muito peso, se é que perdi algum recentemente.','Perdi mais do que 2 quilos e meio.','Perdi mais do que 5 quilos.','Perdi mais do que 7 quilos.'] },
  { topic: 'Hipocondria', opts: ['Não estou mais preocupado com a minha saúde do que o habitual.','Estou preocupado com problemas físicos, tais como dores, indisposição do estômago ou constipação.','Estou muito preocupado com problemas físicos e é difícil pensar em outra coisa.','Estou tão preocupado com meus problemas físicos que não consigo pensar em qualquer outra coisa.'] },
  { topic: 'Libido', opts: ['Não notei qualquer mudança recente no meu interesse por sexo.','Estou menos interessado por sexo do que costumava.','Estou muito menos interessado por sexo agora.','Perdi completamente o interesse por sexo.'] }
];

const BAI_ITEMS = [
  'Dormência ou formigamento.',
  'Sensação de calor.',
  'Tremores nas pernas.',
  'Incapaz de relaxar.',
  'Medo que aconteça o pior.',
  'Atordoado ou tonto.',
  'Palpitação ou aceleração do coração.',
  'Sem equilíbrio.',
  'Aterrorizado.',
  'Nervoso.',
  'Sensação de sufocação.',
  'Tremores nas mãos.',
  'Trêmulo.',
  'Medo de perder o controle.',
  'Dificuldade de respirar.',
  'Medo de morrer.',
  'Assustado.',
  'Indigestão ou desconforto no abdômen.',
  'Sensação de desmaio.',
  'Rosto afogueado.',
  'Suor (não devido ao calor).'
];

const BHS_ITEMS = [
  { text: 'Penso no futuro com esperança e entusiasmo.', score: 'E' },
  { text: 'Seria melhor desistir, porque nada há que eu possa fazer para tornar as coisas melhores para mim.', score: 'C' },
  { text: 'Quando as coisas vão mal, me ajuda saber que elas não podem continuar assim para sempre.', score: 'E' },
  { text: 'Não consigo imaginar que espécie de vida será a minha em dez anos.', score: 'C' },
  { text: 'Tenho tempo suficiente para realizar as coisas que quero fazer.', score: 'E' },
  { text: 'No futuro, eu espero ter sucesso no que mais me interessa.', score: 'E' },
  { text: 'Meu futuro me parece negro.', score: 'C' },
  { text: 'Acontece que tenho uma sorte especial e espero conseguir mais coisas boas da vida do que uma pessoa comum.', score: 'E' },
  { text: 'Simplesmente não consigo aproveitar as oportunidades e não há razão para que consiga, no futuro.', score: 'C' },
  { text: 'Minhas experiências passadas me prepararam bem para o futuro.', score: 'E' },
  { text: 'Tudo o que posso ver à minha frente é mais desprazer do que prazer.', score: 'C' },
  { text: 'Não espero conseguir o que realmente quero.', score: 'C' },
  { text: 'Quando penso no futuro, espero ser mais feliz do que sou agora.', score: 'E' },
  { text: 'As coisas simplesmente não se resolvem da maneira que eu quero.', score: 'C' },
  { text: 'Tenho uma grande fé no futuro.', score: 'E' },
  { text: 'Nunca consigo o que quero. Assim, é tolice querer qualquer coisa.', score: 'C' },
  { text: 'É pouco provável que eu vá obter qualquer satisfação real, no futuro.', score: 'C' },
  { text: 'O futuro me parece vago e incerto.', score: 'C' },
  { text: 'Posso esperar mais tempos bons do que maus.', score: 'E' },
  { text: 'Não adianta tentar realmente obter algo que quero, porque provavelmente não vou conseguir.', score: 'C' }
];

function renderBDI() {
  const el = document.getElementById('bdi-questionnaire');
  el.innerHTML = BDI_ITEMS.map((item, i) => `
    <div class="q-group" id="bdi-group-${i}">
      <div class="q-group-header">
        <div class="q-num bdi">${i+1}</div>
        <div class="q-topic">${item.topic}</div>
      </div>
      <div class="q-options">
        ${item.opts.map((opt, j) => `
          <label class="opt-radio">
            <input type="radio" name="bdi_${i}" value="${j}" onchange="updateBDI()">
            <div class="opt-radio-indicator"></div>
            <div class="opt-radio-label">${opt}</div>
            <div class="opt-score">${j}</div>
          </label>
        `).join('')}
      </div>
    </div>
  `).join('');
}

function renderBAI() {
  const el = document.getElementById('bai-questionnaire');
  const cols = ['Absolutamente não','Levemente','Moderadamente','Gravemente'];
  el.innerHTML = `
    <div class="q-group">
      <div class="q-group-header" style="padding-bottom:4px">
        <div class="q-num bai">—</div>
        <div class="q-topic" style="flex:1">Sintoma</div>
        <div class="bai-col-headers">
          ${cols.map(c=>`<div class="bai-col-header">${c}</div>`).join('')}
        </div>
      </div>
      <div class="q-options" style="padding-top:0">
        ${BAI_ITEMS.map((item,i)=>`
          <div class="q-row-bai">
            <div class="q-row-num">${i+1}</div>
            <div class="q-row-text">${item}</div>
            <div class="bai-cols">
              ${[0,1,2,3].map(v=>`
                <div class="bai-col">
                  <label>
                    <input type="radio" name="bai_${i}" value="${v}" onchange="updateBAI()">
                    <div class="bai-radio-btn">${v}</div>
                  </label>
                </div>
              `).join('')}
            </div>
          </div>
        `).join('')}
      </div>
    </div>
  `;
}

function renderBHS() {
  const el = document.getElementById('bhs-questionnaire');
  el.innerHTML = `
    <div class="q-group">
      <div class="q-options" style="padding-top:14px">
        ${BHS_ITEMS.map((item,i)=>`
          <div class="q-row-bhs">
            <div style="display:flex;align-items:center;gap:10px;flex:1">
              <div class="q-num bhs" style="flex-shrink:0">${i+1}</div>
              <div class="bhs-text">${item.text}</div>
            </div>
            <div class="bhs-toggle">
              <div class="bhs-opt correct">
                <input type="radio" name="bhs_${i}" value="C" id="bhs_${i}_c" onchange="updateBHS()">
                <label class="bhs-opt-btn" for="bhs_${i}_c">C</label>
                <div class="bhs-opt-lbl">CERTO</div>
              </div>
              <div class="bhs-opt wrong">
                <input type="radio" name="bhs_${i}" value="E" id="bhs_${i}_e" onchange="updateBHS()">
                <label class="bhs-opt-btn" for="bhs_${i}_e">E</label>
                <div class="bhs-opt-lbl">ERRADO</div>
              </div>
            </div>
          </div>
        `).join('')}
      </div>
    </div>
  `;
}

function getBDIScore() {
  let s=0, count=0;
  for(let i=0;i<21;i++){
    const v=document.querySelector(`input[name="bdi_${i}"]:checked`);
    if(v){s+=parseInt(v.value);count++;}
  }
  return {score:s,answered:count,total:21};
}

function getBAIScore() {
  let s=0, count=0;
  for(let i=0;i<21;i++){
    const v=document.querySelector(`input[name="bai_${i}"]:checked`);
    if(v){s+=parseInt(v.value);count++;}
  }
  return {score:s,answered:count,total:21};
}

function getBHSScore() {
  let s=0, count=0;
  for(let i=0;i<20;i++){
    const v=document.querySelector(`input[name="bhs_${i}"]:checked`);
    if(v){
      count++;
      if(v.value===BHS_ITEMS[i].score) s++;
    }
  }
  return {score:s,answered:count,total:20};
}

function classifyBDI(n){
  if(n<=9) return {label:'Mínimo',cls:'level-minimal'};
  if(n<=18) return {label:'Leve a Moderado',cls:'level-mild'};
  if(n<=29) return {label:'Moderado a Grave',cls:'level-moderate'};
  return {label:'Grave',cls:'level-severe'};
}
function classifyBAI(n){
  if(n<=10) return {label:'Mínima',cls:'level-minimal'};
  if(n<=19) return {label:'Leve',cls:'level-mild'};
  if(n<=30) return {label:'Moderada',cls:'level-moderate'};
  return {label:'Grave',cls:'level-severe'};
}
function classifyBHS(n){
  if(n<=3) return {label:'Mínima',cls:'level-none'};
  if(n<=8) return {label:'Leve',cls:'level-mild'};
  if(n<=14) return {label:'Moderada',cls:'level-moderate'};
  return {label:'Grave',cls:'level-severe'};
}

function updateBDI(){
  const {score,answered}=getBDIScore();
  const d=document.getElementById('bdi-score-display');
  const l=document.getElementById('bdi-level-display');
  d.textContent=answered>0?score:'—';
  if(answered>0){
    const cl=classifyBDI(score);
    l.textContent=cl.label;
    l.className='score-label '+cl.cls;
  }
}
function updateBAI(){
  const {score,answered}=getBAIScore();
  const d=document.getElementById('bai-score-display');
  const l=document.getElementById('bai-level-display');
  d.textContent=answered>0?score:'—';
  if(answered>0){
    const cl=classifyBAI(score);
    l.textContent=cl.label;
    l.className='score-label '+cl.cls;
  }
}
function updateBHS(){
  const {score,answered}=getBHSScore();
  const d=document.getElementById('bhs-score-display');
  const l=document.getElementById('bhs-level-display');
  d.textContent=answered>0?score:'—';
  if(answered>0){
    const cl=classifyBHS(score);
    l.textContent=cl.label;
    l.className='score-label '+cl.cls;
  }
}

function switchTab(scale){
  document.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));
  document.querySelectorAll('.scale-panel').forEach(p=>p.classList.remove('active'));
  document.querySelector(`[data-scale="${scale}"]`).classList.add('active');
  document.getElementById(`panel-${scale}`).classList.add('active');
}

function calcularTodos(){
  const bdi=getBDIScore(), bai=getBAIScore(), bhs=getBHSScore();
  const alertEl=document.getElementById('alert-box');
  const alertMsg=document.getElementById('alert-msg');

  const missing=[];
  if(bdi.answered<21) missing.push(`BDI (${bdi.answered}/21)`);
  if(bai.answered<21) missing.push(`BAI (${bai.answered}/21)`);
  if(bhs.answered<20) missing.push(`BHS (${bhs.answered}/20)`);

  if(missing.length>0){
    alertMsg.textContent=`Itens incompletos: ${missing.join(', ')}. Complete todos os itens.`;
    alertEl.classList.add('show');
    return;
  }
  alertEl.classList.remove('show');

  preencherResultado(bdi.score, bai.score, bhs.score);
}

function preencherResultado(bdi, bai, bhs){
  const nome=document.getElementById('f-nome').value||'Paciente não identificado';
  const idade=document.getElementById('f-idade').value;
  const sexo=document.getElementById('f-sexo').value;
  const escol=document.getElementById('f-escolaridade').value;
  const ec=document.getElementById('f-estado-civil').value;

  document.getElementById('r-nome').textContent=nome;
  let info=[];
  if(sexo) info.push(sexo);
  if(idade) info.push(`${idade} anos`);
  if(escol) info.push(escol);
  if(ec) info.push(ec);
  document.getElementById('r-info').textContent=info.join(' · ')||'—';
  document.getElementById('r-date').textContent=new Date().toLocaleDateString('pt-BR',{day:'2-digit',month:'2-digit',year:'numeric'})+'\n'+new Date().toLocaleTimeString('pt-BR',{hour:'2-digit',minute:'2-digit'});

  const bdiCl=classifyBDI(bdi), baiCl=classifyBAI(bai), bhsCl=classifyBHS(bhs);

  document.getElementById('r-bdi-score').textContent=bdi;
  document.getElementById('r-bdi-level').textContent=bdiCl.label;
  document.getElementById('r-bdi-level').className='result-card-level '+bdiCl.cls;

  document.getElementById('r-bai-score').textContent=bai;
  document.getElementById('r-bai-level').textContent=baiCl.label;
  document.getElementById('r-bai-level').className='result-card-level '+baiCl.cls;

  document.getElementById('r-bhs-score').textContent=bhs;
  document.getElementById('r-bhs-level').textContent=bhsCl.label;
  document.getElementById('r-bhs-level').className='result-card-level '+bhsCl.cls;

  setTimeout(()=>{
    document.getElementById('gauge-bdi').style.width=(bdi/63*100)+'%';
    document.getElementById('gauge-bai').style.width=(bai/63*100)+'%';
    document.getElementById('gauge-bhs').style.width=(bhs/20*100)+'%';
    document.getElementById('gauge-bdi-val').textContent=bdi;
    document.getElementById('gauge-bai-val').textContent=bai;
    document.getElementById('gauge-bhs-val').textContent=bhs;
  },100);

  highlightCutoff('bdi', bdi);
  highlightCutoff('bai', bai);
  highlightCutoff('bhs', bhs);

  document.getElementById('ai-body').textContent='Clique em "Gerar Interpretação" para obter uma análise clínica baseada nos escores.';
  document.getElementById('ai-body').className='ai-body empty';
  document.getElementById('btn-gerar').disabled=false;

  document.getElementById('resultado-completo').classList.add('visible');
}

function verResultado(){
  const bdi=getBDIScore(), bai=getBAIScore(), bhs=getBHSScore();
  if(bdi.answered===0&&bai.answered===0&&bhs.answered===0){
    const alertEl=document.getElementById('alert-box');
    document.getElementById('alert-msg').textContent='Preencha ao menos uma escala para ver o resultado.';
    alertEl.classList.add('show');
    return;
  }
  preencherResultado(bdi.score, bai.score, bhs.score);
  document.getElementById('resultado-completo').scrollIntoView({behavior:'smooth'});
}

function highlightCutoff(scale, score){
  let idx=0;
  if(scale==='bdi') idx=score<=9?0:score<=18?1:score<=29?2:3;
  else if(scale==='bai') idx=score<=10?0:score<=19?1:score<=30?2:3;
  else idx=score<=3?0:score<=8?1:score<=14?2:3;

  for(let i=0;i<4;i++){
    const row=document.getElementById(`cut-${scale}-${i}`);
    if(row) row.classList.toggle('highlighted',i===idx);
  }
}

async function gerarConclusao(){
  const btn = document.getElementById('btn-gerar');
  const body = document.getElementById('ai-body');

  const bdi = getBDIScore();
  const bai = getBAIScore();
  const bhs = getBHSScore();

  const bdiCl = classifyBDI(bdi.score);
  const baiCl = classifyBAI(bai.score);
  const bhsCl = classifyBHS(bhs.score);

  const payload = {
    nome: document.getElementById('f-nome').value || 'Paciente',
    sexo: document.getElementById('f-sexo').value || '',
    idade: document.getElementById('f-idade').value || '',
    escolaridade: document.getElementById('f-escolaridade').value || '',
    queixa: document.getElementById('f-queixa').value || '',
    bdi_score: bdi.score,
    bdi_nivel: bdiCl.label,
    bai_score: bai.score,
    bai_nivel: baiCl.label,
    bhs_score: bhs.score,
    bhs_nivel: bhsCl.label
  };

  btn.disabled = true;
  body.className = 'ai-body loading';
  body.innerHTML = '<div class="ai-spinner"></div> Gerando interpretação clínica...';

  try {
    const resp = await fetch('./beck_ai.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify(payload)
    });

    const text = await resp.text();
    console.log('RESPOSTA BACKEND:', text);

    let data;
    try {
      data = JSON.parse(text);
    } catch(e) {
      body.className = 'ai-body';
      body.textContent = 'ERRO (não é JSON):\n\n' + text;
      btn.disabled = false;
      return;
    }

    if (data.erro) {
      body.className = 'ai-body';
      body.textContent = 'ERRO BACKEND:\n\n' + JSON.stringify(data, null, 2);
      btn.disabled = false;
      return;
    }

    const texto = data.interpretacao || data.conclusao || '';

    if (!texto) {
      body.className = 'ai-body';
      body.textContent = 'Sem texto retornado:\n\n' + JSON.stringify(data, null, 2);
      btn.disabled = false;
      return;
    }

    body.className = 'ai-body';
    body.textContent = texto;

  } catch(e) {
    body.className = 'ai-body';
    body.textContent = 'Erro de conexão: ' + e.message;
  }

  btn.disabled = false;
}

function imprimirLaudo() {
  const nome = document.getElementById('f-nome')?.value || 'Paciente não identificado';
  const idade = document.getElementById('f-idade')?.value || '-';
  const sexo = document.getElementById('f-sexo')?.value || '-';
  const escol = document.getElementById('f-escolaridade')?.value || '-';
  const ec = document.getElementById('f-estado-civil')?.value || '-';
  const queixa = document.getElementById('f-queixa')?.value || '-';

  const bdi = document.getElementById('r-bdi-score')?.textContent || '-';
  const bai = document.getElementById('r-bai-score')?.textContent || '-';
  const bhs = document.getElementById('r-bhs-score')?.textContent || '-';

  const bdiNivel = document.getElementById('r-bdi-level')?.textContent || '-';
  const baiNivel = document.getElementById('r-bai-level')?.textContent || '-';
  const bhsNivel = document.getElementById('r-bhs-level')?.textContent || '-';

  const interpretacao = document.getElementById('ai-body')?.textContent || 'Não gerada.';

  const novaJanela = window.open('', '_blank');

  novaJanela.document.write(`
    <html>
    <head>
      <title>Laudo - Escalas Beck</title>
      <style>
        body {
          font-family: Arial, sans-serif;
          padding: 40px;
          color: #000;
          line-height: 1.5;
        }
        h1 { font-size: 22px; margin-bottom: 4px; }
        h2 {
          font-size: 14px;
          margin-top: 24px;
          margin-bottom: 8px;
          border-bottom: 1px solid #000;
          padding-bottom: 4px;
        }
        p { font-size: 12px; margin-bottom: 6px; }
        .info { margin-bottom: 20px; font-size: 12px; }
        table {
          width: 100%;
          border-collapse: collapse;
          margin-top: 10px;
        }
        th, td {
          border: 1px solid #000;
          padding: 6px;
          font-size: 11px;
          text-align: left;
        }
      </style>
    </head>

    <body>
      <h1>Relatório Psicológico</h1>
      <p><strong>Escalas Beck — BDI, BAI e BHS</strong></p>

      <div class="info">
        <p><strong>Nome:</strong> ${nome}</p>
        <p><strong>Idade:</strong> ${idade} | <strong>Sexo:</strong> ${sexo}</p>
        <p><strong>Escolaridade:</strong> ${escol}</p>
        <p><strong>Estado civil:</strong> ${ec}</p>
        <p><strong>Motivo da avaliação:</strong> ${queixa}</p>
        <p><strong>Data:</strong> ${new Date().toLocaleString('pt-BR')}</p>
      </div>

      <h2>Resultados</h2>
      <table>
        <thead>
          <tr>
            <th>Escala</th>
            <th>Escore</th>
            <th>Classificação</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>BDI — Depressão</td>
            <td>${bdi}</td>
            <td>${bdiNivel}</td>
          </tr>
          <tr>
            <td>BAI — Ansiedade</td>
            <td>${bai}</td>
            <td>${baiNivel}</td>
          </tr>
          <tr>
            <td>BHS — Desesperança</td>
            <td>${bhs}</td>
            <td>${bhsNivel}</td>
          </tr>
        </tbody>
      </table>

      <h2>Interpretação Clínica</h2>
      <p>${interpretacao.replace(/\n/g, '<br>')}</p>
    </body>
    </html>
  `);

  novaJanela.document.close();
  novaJanela.focus();
  novaJanela.print();
}

renderBDI();
renderBAI();
renderBHS();
</script>
</body>
</html>