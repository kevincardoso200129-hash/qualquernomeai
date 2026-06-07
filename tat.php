<?php
// ════════════════════════════════════════
// tat.php — Interface do TAT
// ════════════════════════════════════════
require_once 'config.php';
session_set_cookie_params(['lifetime' => SESSION_LIFETIME, 'path' => '/', 'secure' => true, 'httponly' => true, 'samesite' => 'Strict']);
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
  <title>KCS PSI — TAT</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap"
    rel="stylesheet">
  <style>
    :root {
      --bg: #080c12;
      --s1: #0d1520;
      --s2: #121d2e;
      --brd: #1e2f45;
      --brd2: #253a54;
      --tx: #e2eaf4;
      --tx2: #8ba4be;
      --tx3: #4d6a84;
      --red: #e03a2a;
      --red2: #f06050;
      --teal: #0a9e8c;
      --teal2: #0cc5b0;
      --r: 10px
    }

    *,
    *::before,
    *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0
    }

    html,
    body {
      min-height: 100%;
      background: var(--bg);
      color: var(--tx);
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      font-size: 14px
    }

    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background: radial-gradient(ellipse at 80% 20%, rgba(224, 58, 42, .05), transparent 55%), radial-gradient(ellipse at 10% 80%, rgba(10, 158, 140, .04), transparent 50%);
      pointer-events: none
    }

    /* ── NAVBAR ── */
    .nav {
      position: sticky;
      top: 0;
      z-index: 100;
      background: rgba(8, 12, 18, .9);
      backdrop-filter: blur(16px);
      border-bottom: 1px solid var(--brd);
      padding: 0 24px;
      display: flex;
      align-items: center;
      gap: 12px;
      height: 56px
    }

    .nav-back {
      display: flex;
      align-items: center;
      gap: 6px;
      font-size: 12px;
      color: var(--tx3);
      text-decoration: none;
      border: 1px solid var(--brd);
      border-radius: 6px;
      padding: 5px 12px;
      transition: all .2s;
      white-space: nowrap
    }

    .nav-back:hover {
      border-color: var(--brd2);
      color: var(--tx2)
    }

    .nav-sep {
      width: 1px;
      height: 24px;
      background: var(--brd);
      flex-shrink: 0
    }

    .nav-icon {
      width: 32px;
      height: 32px;
      background: linear-gradient(135deg, var(--red), var(--red2));
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 14px;
      flex-shrink: 0
    }

    .nav-info {
      flex: 1;
      min-width: 0
    }

    .nav-title {
      font-size: 13px;
      font-weight: 700;
      color: #fff;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis
    }

    .nav-sub {
      font-size: 10px;
      color: var(--tx3);
      font-family: 'JetBrains Mono', monospace;
      white-space: nowrap
    }

    .nav-user {
      font-size: 11px;
      color: var(--tx3);
      font-family: 'JetBrains Mono', monospace;
      margin-left: auto;
      white-space: nowrap
    }

    /* ── LAYOUT ── */
    .wrap {
      max-width: 1100px;
      margin: 0 auto;
      padding: 28px 20px 60px;
      display: grid;
      grid-template-columns: 380px 1fr;
      gap: 20px;
      align-items: start
    }

    @media(max-width:820px) {
      .wrap {
        grid-template-columns: 1fr
      }
    }

    /* ── PANEL (shared) ── */
    .panel {
      background: var(--s1);
      border: 1px solid var(--brd);
      border-radius: 14px;
      overflow: hidden
    }

    .panel-hdr {
      padding: 16px 20px;
      border-bottom: 1px solid var(--brd);
      display: flex;
      align-items: center;
      gap: 10px
    }

    .panel-hdr-icon {
      width: 28px;
      height: 28px;
      border-radius: 7px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 13px;
      flex-shrink: 0
    }

    .panel-hdr-icon.red {
      background: rgba(224, 58, 42, .15);
      border: 1px solid rgba(224, 58, 42, .2)
    }

    .panel-hdr-icon.teal {
      background: rgba(10, 158, 140, .15);
      border: 1px solid rgba(10, 158, 140, .2)
    }

    .panel-hdr-text {
      flex: 1
    }

    .panel-hdr-title {
      font-size: 13px;
      font-weight: 700;
      color: #fff
    }

    .panel-hdr-sub {
      font-size: 10px;
      color: var(--tx3);
      font-family: 'JetBrains Mono', monospace
    }

    .panel-body {
      padding: 20px
    }

    /* ── FORM ── */
    .fgroup {
      margin-bottom: 16px
    }

    .fl {
      display: block;
      font-size: 10px;
      font-weight: 700;
      letter-spacing: .8px;
      text-transform: uppercase;
      color: var(--tx3);
      margin-bottom: 6px;
      font-family: 'JetBrains Mono', monospace
    }

    .fi-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px
    }

    input,
    select,
    textarea {
      width: 100%;
      padding: 9px 12px;
      background: var(--s2);
      border: 1.5px solid var(--brd2);
      border-radius: var(--r);
      color: var(--tx);
      font-size: 13px;
      font-family: 'Plus Jakarta Sans', sans-serif;
      outline: none;
      transition: border-color .2s
    }

    input::placeholder,
    textarea::placeholder {
      color: var(--tx3)
    }

    input:focus,
    select:focus,
    textarea:focus {
      border-color: var(--red);
      box-shadow: 0 0 0 3px rgba(224, 58, 42, .1)
    }

    select {
      cursor: pointer;
      appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='7'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%234d6a84' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 12px center;
      padding-right: 32px
    }

    select option {
      background: var(--s2)
    }

    textarea {
      resize: vertical;
      line-height: 1.7;
      min-height: 120px;
      font-size: 13px
    }

    .char-count {
      font-size: 10px;
      color: var(--tx3);
      text-align: right;
      margin-top: 3px;
      font-family: 'JetBrains Mono', monospace
    }

    /* ── TIMING ── */
    .timing-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px
    }

    /* ── PRANCHA CARD ── */
    .prancha-card {
      background: rgba(255, 255, 255, 0.02);
      border: 1px solid var(--brd2);
      border-radius: 8px;
      padding: 16px;
      margin-bottom: 20px;
      position: relative;
      transition: all 0.2s;
    }

    .prancha-hdr {
      font-size: 11px;
      font-weight: 700;
      color: var(--tx);
      margin-bottom: 12px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .prancha-remove {
      color: var(--red2);
      cursor: pointer;
      font-size: 10px;
      background: rgba(224, 58, 42, .15);
      padding: 2px 6px;
      border-radius: 4px;
      transition: .2s;
    }

    .prancha-remove:hover {
      background: var(--red);
      color: #fff;
    }

    /* ── BTN ── */
    .btn-submit {
      width: 100%;
      padding: 12px;
      background: linear-gradient(135deg, var(--red), var(--red2));
      color: #fff;
      border: none;
      border-radius: var(--r);
      font-size: 14px;
      font-weight: 700;
      font-family: 'Plus Jakarta Sans', sans-serif;
      cursor: pointer;
      transition: all .2s;
      box-shadow: 0 4px 16px rgba(224, 58, 42, .25);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      margin-top: 4px
    }

    .btn-submit:hover:not(:disabled) {
      opacity: .9;
      transform: translateY(-1px)
    }

    .btn-submit:disabled {
      background: #253a54;
      color: var(--tx3);
      cursor: not-allowed;
      box-shadow: none;
      transform: none
    }

    .btn-add {
      background: transparent;
      border: 1px dashed var(--tx3);
      color: var(--tx2);
      box-shadow: none;
      margin-bottom: 20px;
    }

    .btn-add:hover {
      border-color: var(--tx2);
      color: var(--tx);
    }

    /* ── RESULT PANEL ── */
    .result-empty {
      padding: 48px 20px;
      text-align: center
    }

    .result-empty-icon {
      font-size: 36px;
      margin-bottom: 12px
    }

    .result-empty-title {
      font-size: 14px;
      font-weight: 600;
      color: var(--tx2);
      margin-bottom: 6px
    }

    .result-empty-sub {
      font-size: 12px;
      color: var(--tx3);
      line-height: 1.6;
      max-width: 280px;
      margin: 0 auto
    }

    /* ── LOADING ── */
    .loading {
      padding: 48px 20px;
      text-align: center
    }

    .spinner {
      width: 36px;
      height: 36px;
      border: 3px solid var(--brd2);
      border-top: 3px solid var(--red);
      border-radius: 50%;
      animation: spin .8s linear infinite;
      margin: 0 auto 16px
    }

    @keyframes spin {
      to {
        transform: rotate(360deg)
      }
    }

    .loading-txt {
      font-size: 13px;
      color: var(--tx2);
      font-style: italic
    }

    .loading-sub {
      font-size: 11px;
      color: var(--tx3);
      margin-top: 6px;
      font-family: 'JetBrains Mono', monospace
    }

    /* ── RESULT CONTENT ── */
    .result-meta {
      padding: 14px 20px;
      border-bottom: 1px solid var(--brd);
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 8px
    }

    .result-meta-tag {
      font-size: 11px;
      font-family: 'JetBrains Mono', monospace;
      color: var(--tx3)
    }

    .result-meta-tag span {
      color: var(--tx2)
    }

    .badge-interp {
      font-size: 10px;
      font-weight: 700;
      background: rgba(224, 58, 42, .15);
      color: var(--red2);
      border: 1px solid rgba(224, 58, 42, .25);
      border-radius: 20px;
      padding: 3px 10px;
      font-family: 'JetBrains Mono', monospace;
      text-transform: uppercase
    }

    .sections {
      padding: 0
    }

    .sec {
      border-bottom: 1px solid var(--brd)
    }

    .sec:last-child {
      border-bottom: none
    }

    .sec-hdr {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 13px 20px;
      cursor: pointer;
      transition: background .15s;
      user-select: none
    }

    .sec-hdr:hover {
      background: rgba(255, 255, 255, .02)
    }

    .sec-hdr-left {
      display: flex;
      align-items: center;
      gap: 10px
    }

    .sec-num {
      width: 22px;
      height: 22px;
      background: var(--s2);
      border-radius: 5px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 10px;
      font-family: 'JetBrains Mono', monospace;
      color: var(--tx3);
      flex-shrink: 0
    }

    .sec-hdr.active .sec-num {
      background: rgba(224, 58, 42, .15);
      color: var(--red2)
    }

    .sec-title {
      font-size: 12px;
      font-weight: 700;
      color: var(--tx);
      letter-spacing: .02em
    }

    .sec-chevron {
      font-size: 10px;
      color: var(--tx3);
      transition: transform .2s
    }

    .sec.open .sec-chevron {
      transform: rotate(180deg)
    }

    .sec-body {
      display: none;
      padding: 0 20px 16px;
      font-size: 13px;
      color: var(--tx2);
      line-height: 1.75;
      white-space: pre-wrap
    }

    .sec.open .sec-body {
      display: block
    }

    /* ── AVISO & ERROR ── */
    .aviso {
      margin: 16px 20px;
      padding: 12px 14px;
      background: rgba(201, 150, 58, .08);
      border: 1px solid rgba(201, 150, 58, .2);
      border-radius: 8px;
      font-size: 11px;
      color: #c9963a;
      line-height: 1.6
    }

    .aviso strong {
      color: #daa84a
    }

    .error-box {
      padding: 20px;
      margin: 16px 20px;
      background: rgba(224, 58, 42, .08);
      border: 1px solid rgba(224, 58, 42, .2);
      border-radius: 8px;
      font-size: 13px;
      color: var(--red2)
    }

    @media(max-width:600px) {
      .wrap {
        padding: 16px 12px 48px
      }

      .timing-row {
        grid-template-columns: 1fr
      }

      .fi-row {
        grid-template-columns: 1fr
      }
    }
  </style>
</head>

<body>

  <nav class="nav">
    <a class="nav-back" href="home.php">← Voltar</a>
    <div class="nav-sep"></div>
    <div class="nav-icon">🃏</div>
    <div class="nav-info">
      <div class="nav-title">Teste de Apercepção Temática</div>
      <div class="nav-sub">TAT · Avaliação Múltipla · IA OpenAI</div>
    </div>
    <div class="nav-user"><?= $nome ?></div>
  </nav>

  <div class="wrap">

    <!-- ── PAINEL ESQUERDO: FORMULÁRIO ── -->
    <div>
      <div class="panel">
        <div class="panel-hdr">
          <div class="panel-hdr-icon red">📋</div>
          <div class="panel-hdr-text">
            <div class="panel-hdr-title">Dados do Protocolo</div>
            <div class="panel-hdr-sub">paciente · pranchas enviadas</div>
          </div>
        </div>
        <div class="panel-body">

          <div class="fgroup">
            <label class="fl"
              style="color:var(--tx);font-size:12px;margin-bottom:12px;border-bottom:1px solid var(--brd2);padding-bottom:6px">1.
              Avaliado</label>
          </div>
          <div class="fi-row">
            <div class="fgroup">
              <label class="fl">Sexo</label>
              <select id="sexo">
                <option value="">—</option>
                <option value="Masculino">Masculino</option>
                <option value="Feminino">Feminino</option>
              </select>
            </div>
            <div class="fgroup">
              <label class="fl">Idade</label>
              <input type="text" id="idade" placeholder="Ex: 28 anos">
            </div>
          </div>

          <div class="fgroup" style="margin-top:12px">
            <label class="fl"
              style="color:var(--tx);font-size:12px;margin-bottom:12px;border-bottom:1px solid var(--brd2);padding-bottom:6px">2.
              Pranchas Aplicadas</label>
          </div>

          <div id="pranchas-container">
            <!-- Boards will be dynamically added here -->
          </div>

          <button class="btn-submit btn-add" id="btnAddBd" onclick="addPrancha()">
            <span>+ Adicionar Relato (Nova Prancha)</span>
          </button>

          <div id="form-error" style="display:none;font-size:12px;color:var(--red2);margin-bottom:10px"></div>

          <button class="btn-submit" id="btnSend" onclick="interpretar()">
            <span id="btn-icon">🧠</span>
            <span id="btn-txt">Processar no GPT-4o</span>
          </button>

        </div>
      </div>
    </div>

    <!-- ── PAINEL DIREITO: RESULTADO ── -->
    <div class="panel" id="resultPanel" style="position:sticky;top:72px">
      <div class="panel-hdr">
        <div class="panel-hdr-icon teal">📖</div>
        <div class="panel-hdr-text">
          <div class="panel-hdr-title">Interpretação Integrada no GPT</div>
          <div class="panel-hdr-sub">Síntese por Prancha e Conclusão Geral TAT</div>
        </div>
      </div>
      <div id="resultContent">
        <div class="result-empty">
          <div class="result-empty-icon">🧠</div>
          <div class="result-empty-title">Aguardando pranchas</div>
          <div class="result-empty-sub">Adicione os relatos do paciente acima e processe com a IA para gerar a análise
            unificada.</div>
        </div>
      </div>
    </div>

  </div>

  <script>
    let pranchaCount = 0;

    const tatOptions = `
<option value="1 — Menino e o violino (universal)">1 — Menino e o violino (universal)</option>
<option value="2 — Estudante no campo (universal)">2 — Estudante no campo (universal)</option>
<option value="3RH — Curvado sobre o divã (masculina)">3RH — Curvado sobre o divã (masculina)</option>
<option value="3MF — Jovem na porta (feminina)">3MF — Jovem na porta (feminina)</option>
<option value="4 — Mulher que retém o homem (universal)">4 — Mulher que retém o homem (universal)</option>
<option value="5 — Senhora na porta (universal)">5 — Senhora na porta (universal)</option>
<option value="6RH — O filho que parte (masculina)">6RH — O filho que parte (masculina)</option>
<option value="6MF — Mulher surpreendida (feminina)">6MF — Mulher surpreendida (feminina)</option>
<option value="7RH — Pai e filho (masculina)">7RH — Pai e filho (masculina)</option>
<option value="7FM — Menina e boneca (feminina)">7FM — Menina e boneca (feminina)</option>
<option value="8RH — Intervenção cirúrgica (masculina)">8RH — Intervenção cirúrgica (masculina)</option>
<option value="8MF — Mulher pensativa (feminina)">8MF — Mulher pensativa (feminina)</option>
<option value="9RH — Grupo de vagabundos (masculina)">9RH — Grupo de vagabundos (masculina)</option>
<option value="9FM — Duas mulheres na praia (feminina)">9FM — Duas mulheres na praia (feminina)</option>
<option value="10 — O abraço (universal)">10 — O abraço (universal)</option>
<option value="11 — Paisagem primitiva de pedra (universal)">11 — Paisagem primitiva de pedra (universal)</option>
<option value="12RH — O hipnotizador (homens)">12RH — O hipnotizador (homens)</option>
<option value="12FM — Mulher jovem e velha (mulheres)">12FM — Mulher jovem e velha (mulheres)</option>
<option value="12B — Bote abandonado (crianças)">12B — Bote abandonado (crianças)</option>
<option value="13HF — Mulher na cama (adultos)">13HF — Mulher na cama (adultos)</option>
<option value="13B — Menino na soleira (rapazes)">13B — Menino na soleira (rapazes)</option>
<option value="13G — Menina subindo escadas (meninas)">13G — Menina subindo escadas (meninas)</option>
<option value="14 — Homem na janela (universal)">14 — Homem na janela (universal)</option>
<option value="15 — No cemitério (universal)">15 — No cemitério (universal)</option>
<option value="16 — Em branco (universal)">16 — Em branco (universal)</option>
<option value="17RH — O acrobata (masculina)">17RH — O acrobata (masculina)</option>
<option value="17FM — A ponte (feminina)">17FM — A ponte (feminina)</option>
<option value="18RH — Atacado por trás (masculina)">18RH — Atacado por trás (masculina)</option>
<option value="18FM — Mulher que estrangula (feminina)">18FM — Mulher que estrangula (feminina)</option>
<option value="19 — Cabana na neve (universal)">19 — Cabana na neve (universal)</option>
<option value="20 — Só sob a luz (universal)">20 — Só sob a luz (universal)</option>
`;

    function addPrancha() {
      pranchaCount++;
      const id = pranchaCount;
      const container = document.getElementById('pranchas-container');

      const div = document.createElement('div');
      div.className = 'prancha-card';
      div.id = 'pcard-' + id;

      // Show remove button only if there is more than 1
      const removeBtn = `<span class="prancha-remove" onclick="removePrancha(${id})" title="Remover">Remover ✖</span>`;

      div.innerHTML = `
    <div class="prancha-hdr">
      <span>📄 Relato #${id}</span>
      ${removeBtn}
    </div>
    <div class="fgroup">
      <select id="p-titulo-${id}">
        <option value="">— Selecione a prancha visualizada —</option>
        ${tatOptions}
      </select>
    </div>
    <div class="timing-row" style="margin-bottom:12px">
      <div>
        <label class="fl">T. Latência</label>
        <input type="text" id="p-latencia-${id}" placeholder="Ex: 15s">
      </div>
      <div>
        <label class="fl">T. Total</label>
        <input type="text" id="p-tempo-${id}" placeholder="Ex: 3m">
      </div>
    </div>
    <div class="fgroup" style="margin-bottom:12px">
      <label class="fl">Pausas / Comportamento (Opcional)</label>
      <input type="text" id="p-pausas-${id}" placeholder="Ex: hesitou, sorriu...">
    </div>
    <div class="fgroup" style="margin-bottom:0">
      <label class="fl">História Dita *</label>
      <textarea id="p-historia-${id}" placeholder="Transcreva a narração exatamente como foi dita..." oninput="updateCount(${id})"></textarea>
      <div class="char-count" id="p-ccount-${id}">0 caracteres</div>
    </div>
  `;
      container.appendChild(div);

      // Update numbers logic
      updateNumeration();
    }

    function removePrancha(id) {
      const el = document.getElementById('pcard-' + id);
      if (el) {
        el.remove();
        updateNumeration();
      }
    }

    function updateNumeration() {
      const cards = document.querySelectorAll('.prancha-card');
      cards.forEach((card, idx) => {
        const hdr = card.querySelector('.prancha-hdr span:first-child');
        if (hdr) hdr.textContent = '📄 Relato da Prancha ' + (idx + 1);
      });
    }

    function updateCount(id) {
      const t = document.getElementById('p-historia-' + id).value;
      document.getElementById('p-ccount-' + id).textContent = t.length + ' caracteres';
    }

    function setLoading(on) {
      const btn = document.getElementById('btnSend');
      btn.disabled = on;
      document.getElementById('btn-icon').textContent = on ? '⏳' : '🧠';
      document.getElementById('btn-txt').textContent = on ? 'Processando...' : 'Processar no GPT-4o';
      if (on) {
        document.getElementById('resultContent').innerHTML = `
      <div class="loading">
        <div class="spinner"></div>
        <div class="loading-txt">Analisando contexto integrado das pranchas...</div>
        <div class="loading-sub">Conectado na API OpenAI</div>
      </div>`;
      }
    }

    // Extract headers and texts cleanly combining multiple formats
    function parseResult(text) {
      const blocks = [];
      const lines = text.split('\n');
      let cur = null;
      for (const line of lines) {
        // Try to catch Markdown Headers "## " or similar
        const m = line.match(/^(?:#{1,4}\s+|\*\*(?:PRANCHA|SÍNTESE|CONCLUSÃO)|PRANCHA \d)[^*:;]*(?::|\*\*|$)/i);
        let potentialTitle = m ? line.replace(/#/g, '').replace(/\*/g, '').trim() : null;
        if (potentialTitle) {
          if (cur) blocks.push(cur);
          cur = { title: potentialTitle, lines: [] };
        } else {
          if (!cur) cur = { title: 'Feedback da Inteligência Artificial', lines: [] };
          cur.lines.push(line);
        }
      }
      if (cur) blocks.push(cur);
      return blocks.filter(b => b.lines.join('').trim().length > 0);
    }

    function renderResult(qtdPranchas, sexo, idade, text) {
      const blocks = parseResult(text);

      let html = `<div class="result-meta">
    <div class="result-meta-tag">Pacote: <span>${qtdPranchas} pranchas enviadas</span>${sexo ? ' · Demos: <span>' + sexo + ' / ' + idade + '</span>' : ''}</div>
    <div class="badge-interp">Análise GPT Integrada</div>
  </div><div class="sections">`;

      blocks.forEach((b, i) => {
        const id = 'sec' + i;
        const isSynthesis = b.title.toLowerCase().includes('síntese') || b.title.toLowerCase().includes('conclusão');
        const open = i === 0 || isSynthesis;
        html += `<div class="sec${open ? ' open' : ''}" id="${id}">
      <div class="sec-hdr${open ? ' active' : ''}" onclick="toggleSec('${id}')">
        <div class="sec-hdr-left">
          <div class="sec-num ${isSynthesis ? 'syn' : ''}">${String(i + 1).padStart(2, '0')}</div>
          <div class="sec-title">${escHtml(b.title)}</div>
        </div>
        <div class="sec-chevron">▼</div>
      </div>
      <div class="sec-body">${parseMarkdownBasic(b.lines.join('\n').trim())}</div>
    </div>`;
      });

      html += `</div><div class="aviso"><strong>⚠ Aviso clínico:</strong> Esta interpretação integrada é formulada por Inteligência Artificial unindo as respostas isoladas das pranchas do sujeito. É de uso instrutivo, e o laudo final deve integrar o raciocínio global do Psicólogo com dados sociodemográficos, anamnese e observação clínica, sendo assinado via CRP.</div>`;
      document.getElementById('resultContent').innerHTML = html;
    }

    function toggleSec(id) {
      const sec = document.getElementById(id);
      const isOpen = sec.classList.contains('open');
      sec.classList.toggle('open', !isOpen);
      sec.querySelector('.sec-hdr').classList.toggle('active', !isOpen);
    }

    function escHtml(t) {
      return t.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function parseMarkdownBasic(txt) {
      let h = escHtml(txt);
      // bolds
      h = h.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
      // new lines
      h = h.replace(/\n\n/g, '<br><br>').replace(/\n/g, '<br>');
      // simple bullets
      h = h.replace(/<br>- /g, '<br>• ');
      if (h.startsWith('- ')) h = '• ' + h.substring(2);
      return h;
    }

    async function interpretar() {
      const errEl = document.getElementById('form-error');
      errEl.style.display = 'none';

      const sexo = document.getElementById('sexo').value;
      const idade = document.getElementById('idade').value.trim();

      // Gather boards
      const pranchasInputs = [];
      const cards = document.querySelectorAll('.prancha-card');
      if (cards.length === 0) {
        errEl.textContent = 'Adicione ao menos uma prancha!';
        errEl.style.display = 'block';
        return;
      }

      for (let i = 0; i < cards.length; i++) {
        const card = cards[i];
        const idAttr = card.id.replace('pcard-', '');
        const titulo = document.getElementById('p-titulo-' + idAttr).value.trim();
        const latencia = document.getElementById('p-latencia-' + idAttr).value.trim();
        const tempo = document.getElementById('p-tempo-' + idAttr).value.trim();
        const pausas = document.getElementById('p-pausas-' + idAttr).value.trim();
        const historia = document.getElementById('p-historia-' + idAttr).value.trim();

        if (!historia) {
          errEl.textContent = `Você deixou a transcrição vazia na linha do Relato #${i + 1}. Preencha ou remova a prancha.`;
          errEl.style.display = 'block';
          return;
        }
        pranchasInputs.push({ titulo, latencia, tempo, pausas, historia });
      }

      setLoading(true);

      try {
        const res = await fetch('tat_ai.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ sexo, idade, pranchas: pranchasInputs })
        });
        const data = await res.json();
        if (data.erro) {
          document.getElementById('resultContent').innerHTML = `<div class="error-box">⚠ ${escHtml(data.erro)}</div>`;
        } else {
          renderResult(pranchasInputs.length, sexo, idade, data.interpretacao);
        }
      } catch (e) {
        document.getElementById('resultContent').innerHTML = `<div class="error-box">⚠ Erro de conexão com o servidor. Tente novamente.</div>`;
      } finally {
        setLoading(false);
      }
    }

    // Init one prancha
    addPrancha();
  </script>
</body>

</html>