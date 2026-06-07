<?php
require_once 'config.php';
session_set_cookie_params([
  'lifetime' => SESSION_LIFETIME,
  'path' => '/',
  'secure' => true,
  'httponly' => true,
  'samesite' => 'Strict'
]);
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
<title>KCS PSI — Pirâmides de Pfister</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#080c12;--s1:#0d1520;--s2:#121d2e;--brd:#1e2f45;--brd2:#253a54;
  --tx:#e2eaf4;--tx2:#8ba4be;--tx3:#4d6a84;
  --red:#e03a2a;--red2:#f06050;
  --teal:#0a9e8c;--teal2:#0cc5b0;
  --gold:#c9963a;--gold2:#daa84a;
  --pfister:#8b5cf6;--pfister2:#a78bfa;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html,body{min-height:100%;background:var(--bg);color:var(--tx);font-family:'Plus Jakarta Sans',system-ui,sans-serif;font-size:14px}
body::before{content:'';position:fixed;inset:0;background:
  radial-gradient(ellipse at 20% 30%,rgba(139,92,246,.06),transparent 50%),
  radial-gradient(ellipse at 80% 70%,rgba(10,158,140,.04),transparent 55%),
  radial-gradient(ellipse at 50% 100%,rgba(201,150,58,.04),transparent 40%);
  pointer-events:none}
.nav{position:sticky;top:0;z-index:100;background:rgba(8,12,18,.9);backdrop-filter:blur(16px);border-bottom:1px solid var(--brd);padding:0 24px;display:flex;align-items:center;gap:12px;height:56px}
.nav-back{display:flex;align-items:center;gap:6px;font-size:12px;color:var(--tx3);text-decoration:none;border:1px solid var(--brd);border-radius:6px;padding:5px 12px;transition:all .2s;white-space:nowrap}
.nav-back:hover{border-color:var(--brd2);color:var(--tx2)}
.nav-title{font-size:13px;font-weight:700;color:var(--tx2);flex:1}
.nav-badge{font-size:10px;font-family:'JetBrains Mono',monospace;background:rgba(139,92,246,.15);color:var(--pfister2);border:1px solid rgba(139,92,246,.25);padding:3px 10px;border-radius:20px}
.main{max-width:920px;margin:0 auto;padding:36px 24px 80px}
.page-header{margin-bottom:32px}
.page-eyebrow{font-size:10px;font-family:'JetBrains Mono',monospace;color:var(--pfister);letter-spacing:.8px;text-transform:uppercase;margin-bottom:8px}
.page-title{font-size:26px;font-weight:800;color:#fff;letter-spacing:-.4px;margin-bottom:6px}
.page-title span{background:linear-gradient(90deg,var(--pfister),var(--pfister2));-webkit-background-clip:text;-webkit-text-fill-color:transparent}
.page-sub{font-size:12px;color:var(--tx3);line-height:1.6}
.patient-card{background:var(--s1);border:1px solid var(--brd);border-radius:14px;padding:24px;margin-bottom:28px}
.patient-card-title{font-size:10px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;color:var(--tx3);font-family:'JetBrains Mono',monospace;margin-bottom:16px}
.patient-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:12px}
.field-group{display:flex;flex-direction:column;gap:5px}
.field-label{font-size:10px;font-family:'JetBrains Mono',monospace;color:var(--tx3);letter-spacing:.5px;text-transform:uppercase}
.field-input{background:var(--s2);border:1px solid var(--brd);border-radius:8px;padding:9px 12px;font-size:13px;color:var(--tx);outline:none;transition:border-color .2s;width:100%}
.field-input:focus{border-color:var(--pfister)}
.field-input::placeholder{color:var(--tx3)}
select.field-input{cursor:pointer}
.pyramid-tabs{display:flex;gap:4px;background:var(--s1);border:1px solid var(--brd);border-radius:12px;padding:5px;margin-bottom:24px}
.pyramid-tab{flex:1;padding:10px 16px;border:none;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;background:transparent;color:var(--tx3);transition:all .2s}
.pyramid-tab.active{background:rgba(139,92,246,.2);color:var(--pfister2)}
.pyramid-tab:hover:not(.active){color:var(--tx2)}
.pyramid-panel{display:none}
.pyramid-panel.active{display:block}
.pyramid-section{background:var(--s1);border:1px solid var(--brd);border-radius:14px;padding:24px;margin-bottom:20px}
.pyramid-section-title{font-size:10px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;color:var(--tx3);font-family:'JetBrains Mono',monospace;margin-bottom:16px}
.pyramid-wrap{display:flex;flex-direction:column;align-items:center;gap:4px;margin-bottom:24px}
.pyramid-row{display:flex;gap:4px;justify-content:center}
.pyramid-cell{
  width:50px;height:50px;border-radius:6px;border:1.5px solid var(--brd2);
  cursor:pointer;transition:all .2s;position:relative;
  display:flex;align-items:center;justify-content:center;
  font-size:9px;font-family:'JetBrains Mono',monospace;color:var(--tx3);
  background:var(--s2);overflow:hidden
}
.pyramid-cell:hover{border-color:var(--pfister);transform:scale(1.05)}
.pyramid-cell.filled{border-color:transparent}
.pyramid-cell .cell-order{position:absolute;top:2px;left:3px;font-size:8px;opacity:.7}
.pyramid-cell .cell-color-name{font-size:8px;font-weight:600;text-align:center;line-height:1.1;padding:2px}
.color-picker-section{background:var(--s2);border:1px solid var(--brd);border-radius:12px;padding:16px;margin-bottom:20px}
.color-picker-title{font-size:10px;font-family:'JetBrains Mono',monospace;color:var(--tx3);letter-spacing:.4px;margin-bottom:12px}
.color-palette{display:flex;flex-wrap:wrap;gap:8px}
.color-swatch{width:36px;height:36px;border-radius:8px;cursor:pointer;border:2px solid transparent;transition:all .2s;position:relative}
.color-swatch:hover{transform:scale(1.15);border-color:rgba(255,255,255,.4)}
.color-swatch-wrap{display:flex;flex-direction:column;align-items:center;gap:4px}
.color-swatch-label{font-size:8px;font-family:'JetBrains Mono',monospace;color:var(--tx3);text-align:center;max-width:40px;line-height:1.1}
.selected-color-bar{display:flex;align-items:center;gap:12px;background:var(--s1);border:1px solid var(--brd);border-radius:10px;padding:12px 16px;margin-bottom:16px}
.selected-color-dot{width:28px;height:28px;border-radius:8px;flex-shrink:0;border:2px solid rgba(255,255,255,.2)}
.selected-color-info{flex:1}
.selected-color-name{font-size:13px;font-weight:600;color:#fff}
.selected-color-code{font-size:10px;font-family:'JetBrains Mono',monospace;color:var(--tx3)}
.btn-clear-cell{background:rgba(224,58,42,.1);border:1px solid rgba(224,58,42,.2);border-radius:8px;color:var(--red2);font-size:11px;padding:7px 14px;cursor:pointer;transition:all .2s}
.btn-clear-cell:hover{background:rgba(224,58,42,.2)}
.progress-wrap{margin-bottom:16px}
.progress-label{font-size:10px;font-family:'JetBrains Mono',monospace;color:var(--tx3);margin-bottom:6px;display:flex;justify-content:space-between}
.progress-bar-bg{height:6px;background:var(--brd);border-radius:3px;overflow:hidden}
.progress-bar-fill{height:100%;border-radius:3px;background:linear-gradient(90deg,var(--pfister),var(--pfister2));transition:width .4s}
.pyramid-info-grid{display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;margin-bottom:16px}
.result-title{font-size:10px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;color:var(--tx3);font-family:'JetBrains Mono',monospace;margin-bottom:16px;padding-bottom:10px;border-bottom:1px solid var(--brd)}
.freq-table-wrap{background:var(--s1);border:1px solid var(--brd);border-radius:14px;overflow:hidden;margin-bottom:20px}
.freq-table{width:100%;border-collapse:collapse;font-size:12px}
.freq-table th{text-align:left;padding:10px 14px;font-family:'JetBrains Mono',monospace;font-size:10px;color:var(--tx3);letter-spacing:.4px;border-bottom:1px solid var(--brd);background:var(--s2)}
.freq-table td{padding:10px 14px;color:var(--tx2);border-bottom:1px solid rgba(30,47,69,.4)}
.freq-table tr:last-child td{border-bottom:none}
.freq-table tr.highlighted td{background:rgba(139,92,246,.06)}
.color-dot{width:14px;height:14px;border-radius:4px;display:inline-block;vertical-align:middle;margin-right:6px}
.pct-bar{display:inline-block;height:6px;border-radius:3px;background:var(--pfister);vertical-align:middle;margin-left:6px}
.formula-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:20px}
.formula-card{background:var(--s1);border:1px solid var(--brd);border-radius:12px;padding:16px;text-align:center}
.formula-card-code{font-size:10px;font-family:'JetBrains Mono',monospace;color:var(--tx3);margin-bottom:6px;letter-spacing:.4px}
.formula-card-val{font-size:28px;font-weight:800;font-family:'JetBrains Mono',monospace;color:#fff;line-height:1}
.formula-card-label{font-size:10px;color:var(--tx3);margin-top:4px}
.formula-card.ca .formula-card-val{color:var(--pfister2)}
.formula-card.cr .formula-card-val{color:var(--red2)}
.formula-card.v .formula-card-val{color:var(--teal2)}
.formula-card.aus .formula-card-val{color:var(--gold2)}
.syndrome-section{background:var(--s1);border:1px solid var(--brd);border-radius:14px;padding:20px;margin-bottom:20px}
.syndrome-title{font-size:10px;font-family:'JetBrains Mono',monospace;color:var(--tx3);letter-spacing:.5px;text-transform:uppercase;margin-bottom:14px}
.syndrome-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:10px}
.syndrome-item{background:var(--s2);border:1px solid var(--brd);border-radius:10px;padding:12px 14px}
.syndrome-name{font-size:11px;font-weight:700;color:var(--tx2);margin-bottom:4px}
.syndrome-formula{font-size:10px;font-family:'JetBrains Mono',monospace;color:var(--tx3)}
.syndrome-status{font-size:11px;font-weight:600;margin-top:6px}
.syndrome-status.match{color:var(--teal2)}
.syndrome-status.no-match{color:var(--tx3)}
.resultado-header{background:linear-gradient(135deg,var(--s2),var(--s1));border:1px solid var(--brd);border-radius:14px;padding:28px;margin-bottom:20px;position:relative;overflow:hidden}
.resultado-header::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--pfister),var(--pfister2),var(--teal2))}
.resultado-nome{font-size:20px;font-weight:800;color:#fff;margin-bottom:4px}
.resultado-info{font-size:12px;color:var(--tx3);font-family:'JetBrains Mono',monospace;line-height:1.8}
.ai-section{background:var(--s1);border:1px solid var(--brd);border-radius:14px;overflow:hidden;margin-top:20px}
.ai-header{padding:16px 20px;border-bottom:1px solid var(--brd);display:flex;align-items:center;justify-content:space-between;gap:12px}
.ai-title{display:flex;align-items:center;gap:8px;font-size:12px;font-weight:700;color:var(--tx2)}
.ai-dot{width:8px;height:8px;border-radius:50%;background:var(--pfister2);animation:pulse 2s infinite}
@keyframes pulse{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.5;transform:scale(.85)}}
.ai-body{padding:20px;min-height:80px;font-size:13px;color:var(--tx2);line-height:1.8;white-space:pre-wrap}
.ai-body.empty{color:var(--tx3);font-style:italic;font-size:12px}
.ai-body.loading{display:flex;align-items:center;gap:10px;color:var(--tx3)}
.ai-spinner{width:16px;height:16px;border:2px solid var(--brd2);border-top-color:var(--pfister2);border-radius:50%;animation:spin .7s linear infinite;flex-shrink:0}
@keyframes spin{to{transform:rotate(360deg)}}
.btn-gerar{background:linear-gradient(135deg,rgba(139,92,246,.2),rgba(139,92,246,.1));border:1px solid rgba(139,92,246,.3);border-radius:8px;color:var(--pfister2);font-size:12px;font-weight:600;padding:8px 18px;cursor:pointer;transition:all .25s;white-space:nowrap}
.btn-gerar:hover{background:linear-gradient(135deg,rgba(139,92,246,.3),rgba(139,92,246,.15));border-color:rgba(139,92,246,.5)}
.btn-gerar:disabled{opacity:.4;cursor:not-allowed}
.actions{display:flex;gap:10px;margin-top:24px;flex-wrap:wrap}
.btn-primary{background:linear-gradient(135deg,var(--pfister),var(--pfister2));border:none;border-radius:10px;color:#fff;font-size:13px;font-weight:700;padding:12px 28px;cursor:pointer;transition:all .25s}
.btn-secondary{background:var(--s1);border:1px solid var(--brd2);border-radius:10px;color:var(--tx2);font-size:13px;font-weight:600;padding:12px 28px;cursor:pointer}
.btn-reset{background:none;border:1px solid rgba(224,58,42,.2);border-radius:10px;color:var(--red2);font-size:12px;font-family:'JetBrains Mono',monospace;padding:12px 20px;cursor:pointer}
.btn-print{background:none;border:1px solid var(--brd);border-radius:10px;color:var(--tx3);font-size:12px;font-family:'JetBrains Mono',monospace;padding:12px 20px;cursor:pointer}
.alert{background:rgba(224,58,42,.08);border:1px solid rgba(224,58,42,.2);border-radius:10px;padding:12px 16px;font-size:12px;color:var(--red2);margin-top:12px;display:none}
.alert.show{display:flex;align-items:center;gap:8px}
#resultado-completo{display:none}
#resultado-completo.visible{display:block}
.liked-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:20px}
.liked-card{background:var(--s1);border:1px solid var(--brd);border-radius:12px;padding:16px;text-align:center}
.liked-card-label{font-size:10px;font-family:'JetBrains Mono',monospace;color:var(--tx3);margin-bottom:6px}
.liked-card-val{font-size:20px;font-weight:800;color:#fff}
.liked-card-sub{font-size:11px;color:var(--tx3);margin-top:4px}
.liked-card.first{border-color:rgba(139,92,246,.3)}
.liked-card.first .liked-card-val{color:var(--pfister2)}
.liked-card.last{border-color:rgba(224,58,42,.2)}
.liked-card.last .liked-card-val{color:var(--red2)}
@media(max-width:640px){
  .patient-grid{grid-template-columns:1fr 1fr}
  .formula-grid{grid-template-columns:repeat(2,1fr)}
  .syndrome-grid{grid-template-columns:1fr}
  .pyramid-info-grid{grid-template-columns:1fr}
  .liked-grid{grid-template-columns:1fr}
  .pyramid-cell{width:38px;height:38px}
}
</style>
</head>
<body>

<nav class="nav">
  <a class="nav-back" href="home.php">← Painel</a>
  <div class="nav-title">Pirâmides Coloridas de Pfister</div>
  <div class="nav-badge">Análise IA</div>
</nav>

<main class="main">
  <div class="page-header">
    <div class="page-eyebrow">// Teste Projetivo</div>
    <h1 class="page-title">Pirâmides de <span>Pfister</span></h1>
    <p class="page-sub">Registre as cores de cada pirâmide. O sistema calculará automaticamente a Fórmula Cromática, Tabela de Frequência e Síndromes.</p>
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
        <input class="field-input" type="number" id="f-idade" placeholder="Ex: 28" min="5" max="100">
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
        <label class="field-label" for="f-queixa">Queixa / motivo</label>
        <input class="field-input" type="text" id="f-queixa" placeholder="Opcional">
      </div>
    </div>
  </div>

  <div class="pyramid-tabs" id="pyramid-tabs">
    <button class="pyramid-tab active" data-p="1" onclick="switchPyramid(1)">🔺 Pirâmide I</button>
    <button class="pyramid-tab" data-p="2" onclick="switchPyramid(2)">🔺 Pirâmide II</button>
    <button class="pyramid-tab" data-p="3" onclick="switchPyramid(3)">🔺 Pirâmide III</button>
  </div>

  <div id="panels">
    <?php for($p=1;$p<=3;$p++): ?>
    <div class="pyramid-panel <?= $p===1?'active':'' ?>" id="panel-P<?= $p ?>">
      <div class="pyramid-section">
        <div class="pyramid-section-title">Pirâmide <?= ['I','II','III'][$p-1] ?> — Clique na célula e escolha a cor</div>

        <div class="pyramid-info-grid">
          <div class="field-group">
            <label class="field-label">Tempo de execução</label>
            <input class="field-input" type="text" id="p<?=$p?>-tempo" placeholder="Ex: 2min30s">
          </div>
          <div class="field-group">
            <label class="field-label">Processo de execução</label>
            <input class="field-input" type="text" id="p<?=$p?>-processo" placeholder="Ex: ordenado, aleatório...">
          </div>
          <div class="field-group">
            <label class="field-label">Aspecto formal</label>
            <input class="field-input" type="text" id="p<?=$p?>-formal" placeholder="Ex: compacto, fragmentado...">
          </div>
        </div>

        <div class="progress-wrap">
          <div class="progress-label">
            <span>Células preenchidas</span>
            <span id="p<?=$p?>-count">0 / 15</span>
          </div>
          <div class="progress-bar-bg">
            <div class="progress-bar-fill" id="p<?=$p?>-progress" style="width:0%"></div>
          </div>
        </div>

        <div class="pyramid-wrap" id="pyramid-<?=$p?>">
          <div class="pyramid-row"><div class="pyramid-cell" data-p="<?=$p?>" data-pos="1" onclick="selectCell(<?=$p?>,1)"><span class="cell-order">1</span></div></div>
          <div class="pyramid-row">
            <div class="pyramid-cell" data-p="<?=$p?>" data-pos="2" onclick="selectCell(<?=$p?>,2)"><span class="cell-order">2</span></div>
            <div class="pyramid-cell" data-p="<?=$p?>" data-pos="3" onclick="selectCell(<?=$p?>,3)"><span class="cell-order">3</span></div>
          </div>
          <div class="pyramid-row">
            <div class="pyramid-cell" data-p="<?=$p?>" data-pos="4" onclick="selectCell(<?=$p?>,4)"><span class="cell-order">4</span></div>
            <div class="pyramid-cell" data-p="<?=$p?>" data-pos="5" onclick="selectCell(<?=$p?>,5)"><span class="cell-order">5</span></div>
            <div class="pyramid-cell" data-p="<?=$p?>" data-pos="6" onclick="selectCell(<?=$p?>,6)"><span class="cell-order">6</span></div>
          </div>
          <div class="pyramid-row">
            <div class="pyramid-cell" data-p="<?=$p?>" data-pos="7" onclick="selectCell(<?=$p?>,7)"><span class="cell-order">7</span></div>
            <div class="pyramid-cell" data-p="<?=$p?>" data-pos="8" onclick="selectCell(<?=$p?>,8)"><span class="cell-order">8</span></div>
            <div class="pyramid-cell" data-p="<?=$p?>" data-pos="9" onclick="selectCell(<?=$p?>,9)"><span class="cell-order">9</span></div>
            <div class="pyramid-cell" data-p="<?=$p?>" data-pos="10" onclick="selectCell(<?=$p?>,10)"><span class="cell-order">10</span></div>
          </div>
          <div class="pyramid-row">
            <div class="pyramid-cell" data-p="<?=$p?>" data-pos="11" onclick="selectCell(<?=$p?>,11)"><span class="cell-order">11</span></div>
            <div class="pyramid-cell" data-p="<?=$p?>" data-pos="12" onclick="selectCell(<?=$p?>,12)"><span class="cell-order">12</span></div>
            <div class="pyramid-cell" data-p="<?=$p?>" data-pos="13" onclick="selectCell(<?=$p?>,13)"><span class="cell-order">13</span></div>
            <div class="pyramid-cell" data-p="<?=$p?>" data-pos="14" onclick="selectCell(<?=$p?>,14)"><span class="cell-order">14</span></div>
            <div class="pyramid-cell" data-p="<?=$p?>" data-pos="15" onclick="selectCell(<?=$p?>,15)"><span class="cell-order">15</span></div>
          </div>
        </div>

        <div class="selected-color-bar" id="p<?=$p?>-selected-bar" style="display:none">
          <div class="selected-color-dot" id="p<?=$p?>-selected-dot"></div>
          <div class="selected-color-info">
            <div class="selected-color-name" id="p<?=$p?>-selected-name">—</div>
            <div class="selected-color-code" id="p<?=$p?>-selected-code">Nenhuma célula selecionada</div>
          </div>
          <button class="btn-clear-cell" onclick="clearCell(<?=$p?>)">✕ Limpar célula</button>
        </div>

        <div class="color-picker-section">
          <div class="color-picker-title">// Paleta Pfister — Clique para pintar a célula selecionada</div>
          <div class="color-palette" id="palette-<?=$p?>"></div>
        </div>
      </div>
    </div>
    <?php endfor; ?>
  </div>

  <div class="actions">
    <button class="btn-primary" onclick="calcularResultados()">Calcular Resultados</button>
    <button class="btn-secondary" onclick="verResultado()">Ver Resultado Completo</button>
    <button class="btn-reset" onclick="resetarTudo()">↺ Resetar Tudo</button>
    <button class="btn-print" onclick="imprimirLaudo()">⎙ Imprimir Laudo</button>
  </div>

  <div class="alert" id="alert-box">
    <span>⚠</span> <span id="alert-msg">Preencha todas as pirâmides antes de calcular.</span>
  </div>

  <div id="resultado-completo">
    <div class="resultado-header">
      <div style="font-size:10px;font-family:'JetBrains Mono',monospace;color:var(--tx3);letter-spacing:.6px;margin-bottom:6px">PFISTER · KCS PSI</div>
      <div class="resultado-nome" id="r-nome">—</div>
      <div class="resultado-info" id="r-info">—</div>
      <div style="font-size:11px;font-family:'JetBrains Mono',monospace;color:var(--tx3);margin-top:8px" id="r-date">—</div>
    </div>

    <div class="result-title">Preferências — Inquérito Pós-Teste</div>
    <div class="liked-grid">
      <div class="liked-card first">
        <div class="liked-card-label">Pirâmide mais bonita</div>
        <div class="liked-card-val" id="r-mais-bonita">—</div>
        <div class="liked-card-sub">preferida</div>
      </div>
      <div class="liked-card">
        <div class="liked-card-label">Segunda preferida</div>
        <div class="liked-card-val" id="r-segunda">—</div>
        <div class="liked-card-sub">segunda</div>
      </div>
      <div class="liked-card last">
        <div class="liked-card-label">Pirâmide menos bonita</div>
        <div class="liked-card-val" id="r-menos-bonita">—</div>
        <div class="liked-card-sub">rejeitada</div>
      </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:24px">
      <div class="field-group">
        <label class="field-label">Mais bonita</label>
        <select class="field-input" id="pref-mais" onchange="atualizarPrefs()">
          <option value="">Selecione</option>
          <option value="I">Pirâmide I</option>
          <option value="II">Pirâmide II</option>
          <option value="III">Pirâmide III</option>
        </select>
      </div>
      <div class="field-group">
        <label class="field-label">Segunda preferida</label>
        <select class="field-input" id="pref-segunda" onchange="atualizarPrefs()">
          <option value="">Selecione</option>
          <option value="I">Pirâmide I</option>
          <option value="II">Pirâmide II</option>
          <option value="III">Pirâmide III</option>
        </select>
      </div>
      <div class="field-group">
        <label class="field-label">Menos bonita</label>
        <select class="field-input" id="pref-menos" onchange="atualizarPrefs()">
          <option value="">Selecione</option>
          <option value="I">Pirâmide I</option>
          <option value="II">Pirâmide II</option>
          <option value="III">Pirâmide III</option>
        </select>
      </div>
    </div>

    <div class="result-title">Tabela de Frequência de Cores</div>
    <div class="freq-table-wrap">
      <table class="freq-table">
        <thead>
          <tr>
            <th>Cor</th>
            <th>P I</th>
            <th>P II</th>
            <th>P III</th>
            <th>Total</th>
            <th>%</th>
            <th>Distribuição</th>
          </tr>
        </thead>
        <tbody id="freq-tbody"></tbody>
      </table>
    </div>

    <div class="result-title">Fórmula Cromática</div>
    <div class="formula-grid">
      <div class="formula-card ca">
        <div class="formula-card-code">CA · Quentes-Ativas</div>
        <div class="formula-card-val" id="r-ca">—</div>
        <div class="formula-card-label">Verm + Laranja + Amarelo</div>
      </div>
      <div class="formula-card cr">
        <div class="formula-card-code">CR · Frias-Reativas</div>
        <div class="formula-card-val" id="r-cr">—</div>
        <div class="formula-card-label">Azul + Verde</div>
      </div>
      <div class="formula-card v">
        <div class="formula-card-code">V · Intermediárias</div>
        <div class="formula-card-val" id="r-v">—</div>
        <div class="formula-card-label">Violeta + Marrom</div>
      </div>
      <div class="formula-card aus">
        <div class="formula-card-code">AUS · Acromáticas</div>
        <div class="formula-card-val" id="r-aus">—</div>
        <div class="formula-card-label">Preto + Branco + Cinza</div>
      </div>
    </div>

    <div class="result-title">Análise de Síndromes</div>
    <div class="syndrome-section">
      <div class="syndrome-title">// Correspondência com padrões normativos</div>
      <div class="syndrome-grid" id="syndrome-grid"></div>
    </div>

    <div class="result-title">Observações Clínicas por Pirâmide</div>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:20px">
      <?php for($p=1;$p<=3;$p++): ?>
      <div style="background:var(--s1);border:1px solid var(--brd);border-radius:12px;overflow:hidden">
        <div style="padding:10px 14px;background:var(--s2);font-size:10px;font-family:'JetBrains Mono',monospace;color:var(--pfister2)">PIRÂMIDE <?= ['I','II','III'][$p-1] ?></div>
        <div style="padding:12px 14px">
          <div style="font-size:11px;color:var(--tx3);margin-bottom:4px">Tempo: <span style="color:var(--tx2)" id="res-p<?=$p?>-tempo">—</span></div>
          <div style="font-size:11px;color:var(--tx3);margin-bottom:4px">Processo: <span style="color:var(--tx2)" id="res-p<?=$p?>-processo">—</span></div>
          <div style="font-size:11px;color:var(--tx3)">Aspecto formal: <span style="color:var(--tx2)" id="res-p<?=$p?>-formal">—</span></div>
        </div>
      </div>
      <?php endfor; ?>
    </div>

    <div class="result-title">Interpretação Clínica Assistida por IA</div>
    <div class="ai-section">
      <div class="ai-header">
        <div class="ai-title">
          <div class="ai-dot"></div>
          Análise clínica auxiliar — Pfister
        </div>
        <button class="btn-gerar" id="btn-gerar" onclick="gerarConclusao()">Gerar Interpretação</button>
      </div>
      <div class="ai-body empty" id="ai-body">
        Clique em "Gerar Interpretação" para obter uma análise clínica baseada nos dados do Pfister.
      </div>
    </div>
  </div>
</main>

<script>
const CORES = [
  { id:'az1', nome:'Azul 1', hex:'#b3d9f7', grupo:'az', grupoNome:'Azul' },
  { id:'az2', nome:'Azul 2', hex:'#1aabdb', grupo:'az', grupoNome:'Azul' },
  { id:'az3', nome:'Azul 3', hex:'#1a6db5', grupo:'az', grupoNome:'Azul' },
  { id:'az4', nome:'Azul 4', hex:'#0a2e6e', grupo:'az', grupoNome:'Azul' },
  { id:'vm1', nome:'Verm. 1', hex:'#f4a0b0', grupo:'vm', grupoNome:'Vermelho' },
  { id:'vm2', nome:'Verm. 2', hex:'#d81515', grupo:'vm', grupoNome:'Vermelho' },
  { id:'vm3', nome:'Verm. 3', hex:'#8b0000', grupo:'vm', grupoNome:'Vermelho' },
  { id:'vm4', nome:'Verm. 4', hex:'#5a0000', grupo:'vm', grupoNome:'Vermelho' },
  { id:'vd1', nome:'Verde 1', hex:'#a8e44a', grupo:'vd', grupoNome:'Verde' },
  { id:'vd2', nome:'Verde 2', hex:'#5dba32', grupo:'vd', grupoNome:'Verde' },
  { id:'vd3', nome:'Verde 3', hex:'#1e7a1e', grupo:'vd', grupoNome:'Verde' },
  { id:'vd4', nome:'Verde 4', hex:'#0d3d0d', grupo:'vd', grupoNome:'Verde' },
  { id:'vi1', nome:'Violeta 1', hex:'#d4a0e0', grupo:'vi', grupoNome:'Violeta' },
  { id:'vi2', nome:'Violeta 2', hex:'#7b1fa2', grupo:'vi', grupoNome:'Violeta' },
  { id:'vi3', nome:'Violeta 3', hex:'#5e35b1', grupo:'vi', grupoNome:'Violeta' },
  { id:'la1', nome:'Laranja 1', hex:'#ff8c00', grupo:'la', grupoNome:'Laranja' },
  { id:'la2', nome:'Laranja 2', hex:'#cc4400', grupo:'la', grupoNome:'Laranja' },
  { id:'am1', nome:'Amar. 1', hex:'#ffe300', grupo:'am', grupoNome:'Amarelo' },
  { id:'am2', nome:'Amar. 2', hex:'#f0a500', grupo:'am', grupoNome:'Amarelo' },
  { id:'ma1', nome:'Marrom 1', hex:'#8b4513', grupo:'ma', grupoNome:'Marrom' },
  { id:'ma2', nome:'Marrom 2', hex:'#4a2000', grupo:'ma', grupoNome:'Marrom' },
  { id:'pr', nome:'Preto', hex:'#1a1a1a', grupo:'pr', grupoNome:'Preto' },
  { id:'br', nome:'Branco', hex:'#f5f5f5', grupo:'br', grupoNome:'Branco' },
  { id:'ci', nome:'Cinza', hex:'#9e9e9e', grupo:'ci', grupoNome:'Cinza' }
];

const COR_MAP = {};
CORES.forEach(c => COR_MAP[c.id] = c);

const GRUPOS_FC = {
  ca: ['vm','la','am'],
  cr: ['az','vd'],
  v: ['vi','ma'],
  aus: ['pr','br','ci']
};

const estado = {
  1: Array(16).fill(null),
  2: Array(16).fill(null),
  3: Array(16).fill(null)
};

let celulaSelecionada = null;

const SINDROMES = [
  {
    nome: 'Normal',
    formula: 'az + vm + vd (predominância)',
    descricao: 'Equilíbrio entre cores quentes, frias e intermediárias.',
    check: (totals) => {
      const az = totals['Azul']?.total || 0;
      const vm = totals['Vermelho']?.total || 0;
      const vd = totals['Verde']?.total || 0;
      return az >= 3 && vm >= 3 && vd >= 3;
    }
  },
  {
    nome: 'Estímulo',
    formula: 'vm + am + la (elevados)',
    descricao: 'Predomínio de cores quentes.',
    check: (totals) => {
      const vm = totals['Vermelho']?.total || 0;
      const am = totals['Amarelo']?.total || 0;
      const la = totals['Laranja']?.total || 0;
      return (vm + am + la) >= 18;
    }
  },
  {
    nome: 'Fria',
    formula: 'az + vd (elevados)',
    descricao: 'Predomínio de cores frias.',
    check: (totals) => {
      const az = totals['Azul']?.total || 0;
      const vd = totals['Verde']?.total || 0;
      return (az + vd) >= 18;
    }
  },
  {
    nome: 'Incolor',
    formula: 'pr + br + ci (elevados)',
    descricao: 'Predomínio de acromáticas.',
    check: (totals) => {
      const pr = totals['Preto']?.total || 0;
      const br = totals['Branco']?.total || 0;
      const ci = totals['Cinza']?.total || 0;
      return (pr + br + ci) >= 15;
    }
  }
];

function renderPaletas() {
  for (let p = 1; p <= 3; p++) {
    const el = document.getElementById(`palette-${p}`);
    el.innerHTML = CORES.map(c => `
      <div class="color-swatch-wrap" onclick="paintCell(${p},'${c.id}')">
        <div class="color-swatch" style="background:${c.hex}" title="${c.nome}"></div>
        <div class="color-swatch-label">${c.nome}</div>
      </div>
    `).join('');
  }
}

function switchPyramid(p) {
  document.querySelectorAll('.pyramid-tab').forEach(b => b.classList.remove('active'));
  document.querySelectorAll('.pyramid-panel').forEach(pan => pan.classList.remove('active'));
  document.querySelector(`[data-p="${p}"]`).classList.add('active');
  document.getElementById(`panel-P${p}`).classList.add('active');
  celulaSelecionada = null;
}

function selectCell(p, pos) {
  if (celulaSelecionada) {
    const prev = document.querySelector(`[data-p="${celulaSelecionada.p}"][data-pos="${celulaSelecionada.pos}"]`);
    if (prev) prev.style.outline = 'none';
  }

  celulaSelecionada = { p, pos };
  const cell = document.querySelector(`[data-p="${p}"][data-pos="${pos}"]`);
  if (cell) cell.style.outline = '3px solid var(--pfister2)';

  const bar = document.getElementById(`p${p}-selected-bar`);
  bar.style.display = 'flex';
  const corId = estado[p][pos];
  const nameEl = document.getElementById(`p${p}-selected-name`);
  const codeEl = document.getElementById(`p${p}-selected-code`);
  const dotEl = document.getElementById(`p${p}-selected-dot`);

  if (corId && COR_MAP[corId]) {
    const c = COR_MAP[corId];
    nameEl.textContent = c.nome;
    codeEl.textContent = `Posição ${pos} — ${c.grupoNome}`;
    dotEl.style.background = c.hex;
  } else {
    nameEl.textContent = 'Sem cor';
    codeEl.textContent = `Posição ${pos} — clique na paleta para pintar`;
    dotEl.style.background = 'var(--s2)';
  }
}

function hexBrightness(hex) {
  const r = parseInt(hex.slice(1,3),16);
  const g = parseInt(hex.slice(3,5),16);
  const b = parseInt(hex.slice(5,7),16);
  return (r*299 + g*587 + b*114) / 1000;
}

function paintCell(p, corId) {
  if (!celulaSelecionada || celulaSelecionada.p !== p) {
    let next = null;
    for (let i = 1; i <= 15; i++) {
      if (!estado[p][i]) {
        next = i;
        break;
      }
    }
    if (next) {
      selectCell(p, next);
    } else {
      return;
    }
  }

  const { pos } = celulaSelecionada;
  estado[p][pos] = corId;

  const cell = document.querySelector(`[data-p="${p}"][data-pos="${pos}"]`);
  const c = COR_MAP[corId];
  cell.style.background = c.hex;
  cell.classList.add('filled');

  const bright = hexBrightness(c.hex);
  cell.innerHTML = `
    <span class="cell-order" style="color:${bright > 128 ? 'rgba(0,0,0,.5)' : 'rgba(255,255,255,.6)'}">${pos}</span>
    <div class="cell-color-name" style="color:${bright > 128 ? '#000' : '#fff'};font-size:7px">${c.nome}</div>
  `;

  document.getElementById(`p${p}-selected-name`).textContent = c.nome;
  document.getElementById(`p${p}-selected-code`).textContent = `Posição ${pos} — ${c.grupoNome}`;
  document.getElementById(`p${p}-selected-dot`).style.background = c.hex;

  updateProgress(p);

  let next = null;
  for (let i = pos + 1; i <= 15; i++) {
    if (!estado[p][i]) {
      next = i;
      break;
    }
  }

  if (next) {
    selectCell(p, next);
  } else {
    celulaSelecionada = null;
    cell.style.outline = 'none';
  }
}

function clearCell(p) {
  if (!celulaSelecionada || celulaSelecionada.p !== p) return;
  const { pos } = celulaSelecionada;
  estado[p][pos] = null;
  const cell = document.querySelector(`[data-p="${p}"][data-pos="${pos}"]`);
  cell.style.background = 'var(--s2)';
  cell.classList.remove('filled');
  cell.style.outline = '3px solid var(--pfister2)';
  cell.innerHTML = `<span class="cell-order">${pos}</span>`;
  updateProgress(p);
}

function updateProgress(p) {
  const filled = estado[p].slice(1,16).filter(x => x !== null).length;
  const pct = Math.round(filled / 15 * 100);
  document.getElementById(`p${p}-count`).textContent = `${filled} / 15`;
  document.getElementById(`p${p}-progress`).style.width = pct + '%';
}

function contarGrupo(p, grupo) {
  let total = 0;
  for (let i = 1; i <= 15; i++) {
    const c = estado[p][i];
    if (c && COR_MAP[c] && COR_MAP[c].grupo === grupo) total++;
  }
  return total;
}

function calcFormulaRow(p) {
  let ca = 0, cr = 0, v = 0, aus = 0;
  GRUPOS_FC.ca.forEach(g => ca += contarGrupo(p, g));
  GRUPOS_FC.cr.forEach(g => cr += contarGrupo(p, g));
  GRUPOS_FC.v.forEach(g => v += contarGrupo(p, g));
  GRUPOS_FC.aus.forEach(g => aus += contarGrupo(p, g));
  return { ca, cr, v, aus };
}

function totalPorGrupo() {
  const grupos = {};
  CORES.forEach(c => {
    if (!grupos[c.grupoNome]) grupos[c.grupoNome] = {p1:0,p2:0,p3:0,total:0,hex:c.hex};
  });

  for (let p = 1; p <= 3; p++) {
    for (let i = 1; i <= 15; i++) {
      const cId = estado[p][i];
      if (cId && COR_MAP[cId]) {
        const gn = COR_MAP[cId].grupoNome;
        grupos[gn][`p${p}`]++;
        grupos[gn].total++;
      }
    }
  }
  return grupos;
}

function showAlert(msg) {
  const el = document.getElementById('alert-box');
  document.getElementById('alert-msg').textContent = msg;
  el.classList.add('show');
  setTimeout(() => el.classList.remove('show'), 5000);
}

function calcularResultados() {
  let incompletas = [];
  for (let p = 1; p <= 3; p++) {
    const filled = estado[p].slice(1,16).filter(x => x !== null).length;
    if (filled < 15) incompletas.push(`P${['I','II','III'][p-1]} (${filled}/15)`);
  }
  if (incompletas.length > 0) {
    showAlert(`Pirâmides incompletas: ${incompletas.join(', ')}`);
    return;
  }
  preencherResultado();
}

function verResultado() {
  preencherResultado();
  document.getElementById('resultado-completo').scrollIntoView({behavior:'smooth'});
}

function atualizarPrefs() {
  document.getElementById('r-mais-bonita').textContent = document.getElementById('pref-mais').value || '—';
  document.getElementById('r-segunda').textContent = document.getElementById('pref-segunda').value || '—';
  document.getElementById('r-menos-bonita').textContent = document.getElementById('pref-menos').value || '—';
}

function preencherResultado() {
  const nome = document.getElementById('f-nome').value || 'Paciente não identificado';
  const idade = document.getElementById('f-idade').value;
  const sexo = document.getElementById('f-sexo').value;
  const escol = document.getElementById('f-escolaridade').value;

  document.getElementById('r-nome').textContent = nome;
  let infoParts = [];
  if (sexo) infoParts.push(sexo);
  if (idade) infoParts.push(`${idade} anos`);
  if (escol) infoParts.push(escol);
  document.getElementById('r-info').textContent = infoParts.join(' · ') || '—';
  document.getElementById('r-date').textContent = new Date().toLocaleString('pt-BR');

  for (let p = 1; p <= 3; p++) {
    document.getElementById(`res-p${p}-tempo`).textContent = document.getElementById(`p${p}-tempo`).value || '—';
    document.getElementById(`res-p${p}-processo`).textContent = document.getElementById(`p${p}-processo`).value || '—';
    document.getElementById(`res-p${p}-formal`).textContent = document.getElementById(`p${p}-formal`).value || '—';
  }

  const totals = totalPorGrupo();
  const ordem = ['Azul','Vermelho','Verde','Violeta','Laranja','Amarelo','Marrom','Preto','Branco','Cinza'];
  const tbody = document.getElementById('freq-tbody');
  tbody.innerHTML = ordem.map(gn => {
    const g = totals[gn] || {p1:0,p2:0,p3:0,total:0,hex:'#888'};
    const pct = Math.round(g.total / 45 * 100);
    return `
      <tr ${g.total ? 'class="highlighted"' : ''}>
        <td><span class="color-dot" style="background:${g.hex}"></span>${gn}</td>
        <td>${g.p1}</td>
        <td>${g.p2}</td>
        <td>${g.p3}</td>
        <td><strong>${g.total}</strong></td>
        <td>${pct}%</td>
        <td><span class="pct-bar" style="width:${Math.min(pct*2,100)}px"></span> ${pct}%</td>
      </tr>
    `;
  }).join('');

  let caTotal=0, crTotal=0, vTotal=0, ausTotal=0;
  for (let p = 1; p <= 3; p++) {
    const row = calcFormulaRow(p);
    caTotal += row.ca;
    crTotal += row.cr;
    vTotal += row.v;
    ausTotal += row.aus;
  }
  document.getElementById('r-ca').textContent = caTotal;
  document.getElementById('r-cr').textContent = crTotal;
  document.getElementById('r-v').textContent = vTotal;
  document.getElementById('r-aus').textContent = ausTotal;

  document.getElementById('syndrome-grid').innerHTML = SINDROMES.map(s => {
    const match = s.check(totals);
    return `
      <div class="syndrome-item">
        <div class="syndrome-name">${s.nome}</div>
        <div class="syndrome-formula">${s.formula}</div>
        <div class="syndrome-status ${match ? 'match' : 'no-match'}">${match ? '✓ Presente' : '— Não evidenciado'}</div>
        <div style="font-size:10px;color:var(--tx3);margin-top:4px;line-height:1.4">${s.descricao}</div>
      </div>
    `;
  }).join('');

  document.getElementById('resultado-completo').classList.add('visible');
}

async function gerarConclusao() {
  const btn = document.getElementById('btn-gerar');
  const body = document.getElementById('ai-body');

  const totals = totalPorGrupo();
  let caTotal=0, crTotal=0, vTotal=0, ausTotal=0;
  for (let p = 1; p <= 3; p++) {
    const row = calcFormulaRow(p);
    caTotal += row.ca;
    crTotal += row.cr;
    vTotal += row.v;
    ausTotal += row.aus;
  }

  const sindromePresente = SINDROMES.filter(s => s.check(totals)).map(s => s.nome).join(', ') || 'Nenhuma síndrome clássica identificada';

  const coresPorPiramide = {};
  for (let p = 1; p <= 3; p++) {
    const list = [];
    for (let i = 1; i <= 15; i++) {
      const cId = estado[p][i];
      if (cId && COR_MAP[cId]) list.push(COR_MAP[cId].nome);
    }
    coresPorPiramide[p] = list;
  }

  const ordem = ['Azul','Vermelho','Verde','Violeta','Laranja','Amarelo','Marrom','Preto','Branco','Cinza'];
  const freqResumo = ordem
    .filter(gn => (totals[gn]?.total || 0) > 0)
    .map(gn => `${gn}: ${totals[gn].total} (P1:${totals[gn].p1}, P2:${totals[gn].p2}, P3:${totals[gn].p3})`)
    .join('\n');

  const payload = {
    nome: document.getElementById('f-nome').value || 'Paciente',
    sexo: document.getElementById('f-sexo').value || '',
    idade: document.getElementById('f-idade').value || '',
    escolaridade: document.getElementById('f-escolaridade').value || '',
    queixa: document.getElementById('f-queixa').value || '',
    formula_ca: caTotal,
    formula_cr: crTotal,
    formula_v: vTotal,
    formula_aus: ausTotal,
    sindromes: sindromePresente,
    freq_cores: freqResumo,
    cores_p1: coresPorPiramide[1].join(', '),
    cores_p2: coresPorPiramide[2].join(', '),
    cores_p3: coresPorPiramide[3].join(', '),
    mais_bonita: document.getElementById('pref-mais').value || '',
    menos_bonita: document.getElementById('pref-menos').value || '',
    tempo_p1: document.getElementById('p1-tempo').value || '',
    tempo_p2: document.getElementById('p2-tempo').value || '',
    tempo_p3: document.getElementById('p3-tempo').value || '',
    processo_p1: document.getElementById('p1-processo').value || '',
    processo_p2: document.getElementById('p2-processo').value || '',
    processo_p3: document.getElementById('p3-processo').value || '',
    formal_p1: document.getElementById('p1-formal').value || '',
    formal_p2: document.getElementById('p2-formal').value || '',
    formal_p3: document.getElementById('p3-formal').value || ''
  };

  btn.disabled = true;
  body.className = 'ai-body loading';
  body.innerHTML = '<div class="ai-spinner"></div> Gerando interpretação clínica...';

  try {
    const resp = await fetch('pfister_ai.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify(payload)
    });

    const data = await resp.json();
    const texto = data.interpretacao || data.conclusao || '';

    if (texto) {
      body.className = 'ai-body';
      body.textContent = texto;
    } else {
      body.className = 'ai-body';
      body.textContent = 'Erro: ' + (data.erro || JSON.stringify(data));
    }
  } catch (e) {
    body.className = 'ai-body';
    body.textContent = 'Erro de conexão ao gerar interpretação.';
  }

  btn.disabled = false;
}

function imprimirLaudo() {
  const nome = document.getElementById('f-nome').value || 'Paciente não identificado';
  const idade = document.getElementById('f-idade').value || '-';
  const sexo = document.getElementById('f-sexo').value || '-';
  const escol = document.getElementById('f-escolaridade').value || '-';
  const queixa = document.getElementById('f-queixa').value || '-';

  const ca = document.getElementById('r-ca').textContent || '-';
  const cr = document.getElementById('r-cr').textContent || '-';
  const v = document.getElementById('r-v').textContent || '-';
  const aus = document.getElementById('r-aus').textContent || '-';

  const maisBonita = document.getElementById('r-mais-bonita').textContent || '-';
  const segunda = document.getElementById('r-segunda').textContent || '-';
  const menosBonita = document.getElementById('r-menos-bonita').textContent || '-';

  const interpretacao = document.getElementById('ai-body').textContent || 'Não gerada.';
  const freqTabela = document.getElementById('freq-tbody').innerHTML;

  const novaJanela = window.open('', '_blank');

  novaJanela.document.write(`
    <html>
    <head>
      <title>Laudo - Pfister</title>
      <style>
        body {
          font-family: Arial, sans-serif;
          padding: 40px;
          color: #000;
          line-height: 1.5;
        }
        h1 {
          font-size: 22px;
          margin-bottom: 4px;
        }
        h2 {
          font-size: 14px;
          margin-top: 24px;
          margin-bottom: 8px;
          border-bottom: 1px solid #000;
          padding-bottom: 4px;
        }
        p {
          font-size: 12px;
          margin-bottom: 6px;
        }
        .info {
          margin-bottom: 20px;
          font-size: 12px;
        }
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
        .formula {
          display: flex;
          gap: 12px;
          margin-top: 10px;
          margin-bottom: 16px;
        }
        .box {
          border: 1px solid #000;
          padding: 10px;
          flex: 1;
          text-align: center;
          font-size: 12px;
          font-weight: bold;
        }
        .preferencias {
          margin-top: 10px;
          margin-bottom: 16px;
        }
        .assinatura {
          margin-top: 50px;
        }
      </style>
    </head>
    <body>
      <h1>Relatório Psicológico</h1>
      <p><strong>Teste das Pirâmides Coloridas de Pfister</strong></p>

      <div class="info">
        <p><strong>Nome:</strong> ${nome}</p>
        <p><strong>Idade:</strong> ${idade} | <strong>Sexo:</strong> ${sexo}</p>
        <p><strong>Escolaridade:</strong> ${escol}</p>
        <p><strong>Motivo da avaliação:</strong> ${queixa}</p>
        <p><strong>Data:</strong> ${new Date().toLocaleString('pt-BR')}</p>
      </div>

      <h2>Preferências</h2>
      <div class="preferencias">
        <p><strong>Pirâmide mais bonita:</strong> ${maisBonita}</p>
        <p><strong>Segunda preferida:</strong> ${segunda}</p>
        <p><strong>Pirâmide menos bonita:</strong> ${menosBonita}</p>
      </div>

      <h2>Fórmula Cromática</h2>
      <div class="formula">
        <div class="box">CA: ${ca}</div>
        <div class="box">CR: ${cr}</div>
        <div class="box">V: ${v}</div>
        <div class="box">AUS: ${aus}</div>
      </div>

      <h2>Distribuição das Cores</h2>
      <table>
        <thead>
          <tr>
            <th>Cor</th>
            <th>P I</th>
            <th>P II</th>
            <th>P III</th>
            <th>Total</th>
            <th>%</th>
            <th>Distribuição</th>
          </tr>
        </thead>
        <tbody>
          ${freqTabela}
        </tbody>
      </table>

      <h2>Interpretação Clínica</h2>
      <p>${interpretacao.replace(/\n/g, '<br>')}</p>

      <div class="assinatura">
        <p>__________________________________________</p>
      </div>
    </body>
    </html>
  `);

  novaJanela.document.close();
  novaJanela.focus();
  novaJanela.print();
}

function resetarTudo() {
  if (!confirm('Deseja resetar todas as pirâmides?')) return;
  for (let p = 1; p <= 3; p++) {
    estado[p] = Array(16).fill(null);
    for (let i = 1; i <= 15; i++) {
      const cell = document.querySelector(`[data-p="${p}"][data-pos="${i}"]`);
      if (cell) {
        cell.style.background = 'var(--s2)';
        cell.style.outline = 'none';
        cell.classList.remove('filled');
        cell.innerHTML = `<span class="cell-order">${i}</span>`;
      }
    }
    updateProgress(p);
    const bar = document.getElementById(`p${p}-selected-bar`);
    if (bar) bar.style.display = 'none';
  }
  document.getElementById('resultado-completo').classList.remove('visible');
}

renderPaletas();
</script>
</body>
</html>