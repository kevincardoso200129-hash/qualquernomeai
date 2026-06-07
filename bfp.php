<?php
// ════════════════════════════════════════
// bfp.php — Interface da BFP sem enunciado
// ════════════════════════════════════════
require_once 'config.php';

session_set_cookie_params([
    'lifetime' => SESSION_LIFETIME,
    'path'     => '/',
    'secure'   => true,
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

$nomeUsuario = htmlspecialchars(explode(' ', $_SESSION['nome'] ?? 'Usuário')[0], ENT_QUOTES, 'UTF-8');

$facetas = [
    'N1' => ['fator'=>'N', 'fator_nome'=>'Neuroticismo', 'nome'=>'Vulnerabilidade',              'itens'=>[55,60,73,75,79,82,89,110,118],               'invertidos'=>[]],
    'N2' => ['fator'=>'N', 'fator_nome'=>'Neuroticismo', 'nome'=>'Instabilidade Emocional',      'itens'=>[25,51,65,77,86,102],                         'invertidos'=>[]],
    'N3' => ['fator'=>'N', 'fator_nome'=>'Neuroticismo', 'nome'=>'Passividade',                  'itens'=>[13,22,35,37,95,100],                         'invertidos'=>[]],
    'N4' => ['fator'=>'N', 'fator_nome'=>'Neuroticismo', 'nome'=>'Depressão',                    'itens'=>[16,29,40,48,70,106,121,124],                 'invertidos'=>[16]],

    'E1' => ['fator'=>'E', 'fator_nome'=>'Extroversão', 'nome'=>'Comunicação',                   'itens'=>[17,38,66,97,105,120],                        'invertidos'=>[17,38,66]],
    'E2' => ['fator'=>'E', 'fator_nome'=>'Extroversão', 'nome'=>'Altivez',                       'itens'=>[3,5,14,78,93,99,111],                        'invertidos'=>[]],
    'E3' => ['fator'=>'E', 'fator_nome'=>'Extroversão', 'nome'=>'Dinamismo',                     'itens'=>[21,26,32,108,117],                           'invertidos'=>[]],
    'E4' => ['fator'=>'E', 'fator_nome'=>'Extroversão', 'nome'=>'Interações Sociais',            'itens'=>[8,11,47,50,52,71,90],                        'invertidos'=>[]],

    'S1' => ['fator'=>'S', 'fator_nome'=>'Socialização', 'nome'=>'Amabilidade',                  'itens'=>[2,4,12,15,20,43,46,61,92,96,104,125],        'invertidos'=>[]],
    'S2' => ['fator'=>'S', 'fator_nome'=>'Socialização', 'nome'=>'Pró-sociabilidade',            'itens'=>[18,24,27,63,76,87,107,109],                  'invertidos'=>[18,24,27,63,87,107]],
    'S3' => ['fator'=>'S', 'fator_nome'=>'Socialização', 'nome'=>'Confiança nas Pessoas',        'itens'=>[7,10,30,39,57,68,98,119],                    'invertidos'=>[10,30,39,57,98,119]],

    'R1' => ['fator'=>'R', 'fator_nome'=>'Realização', 'nome'=>'Competência',                    'itens'=>[28,41,58,64,67,72,83,85,91,122],             'invertidos'=>[]],
    'R2' => ['fator'=>'R', 'fator_nome'=>'Realização', 'nome'=>'Ponderação/Prudência',           'itens'=>[9,19,45,101],                                'invertidos'=>[19]],
    'R3' => ['fator'=>'R', 'fator_nome'=>'Realização', 'nome'=>'Empenho/Comprometimento',        'itens'=>[34,54,80,103,112,114,116],                   'invertidos'=>[]],

    'A1' => ['fator'=>'A', 'fator_nome'=>'Abertura', 'nome'=>'Abertura a Ideias',                'itens'=>[23,33,36,42,53,56,62,81,88,115],             'invertidos'=>[23,33,42,56,62,81,115]],
    'A2' => ['fator'=>'A', 'fator_nome'=>'Abertura', 'nome'=>'Liberalismo',                      'itens'=>[1,31,59,69,74,123,126],                      'invertidos'=>[1]],
    'A3' => ['fator'=>'A', 'fator_nome'=>'Abertura', 'nome'=>'Busca por Novidades',              'itens'=>[6,44,49,84,94,113],                          'invertidos'=>[84]],
];

$fatores = [
    'N' => 'Neuroticismo',
    'E' => 'Extroversão',
    'S' => 'Socialização',
    'R' => 'Realização',
    'A' => 'Abertura',
];

$fatorCores = [
    'N' => ['#e03a2a','rgba(224,58,42,.14)','rgba(224,58,42,.22)'],
    'E' => ['#0a9e8c','rgba(10,158,140,.14)','rgba(10,158,140,.22)'],
    'S' => ['#c9963a','rgba(201,150,58,.14)','rgba(201,150,58,.22)'],
    'R' => ['#7c5cbf','rgba(124,92,191,.14)','rgba(124,92,191,.22)'],
    'A' => ['#2a7ae0','rgba(42,122,224,.14)','rgba(42,122,224,.22)'],
];

$itemMap = [];
for ($i = 1; $i <= 126; $i++) {
    foreach ($facetas as $sigla => $dados) {
        if (in_array($i, $dados['itens'], true)) {
            $itemMap[$i] = [
                'numero'      => $i,
                'faceta'      => $sigla,
                'faceta_nome' => $dados['nome'],
                'fator'       => $dados['fator'],
                'fator_nome'  => $dados['fator_nome'],
                'invertido'   => in_array($i, $dados['invertidos'], true)
            ];
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>KCS PSI — BFP</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#080c12;
  --s1:#0d1520;
  --s2:#121d2e;
  --brd:#1e2f45;
  --brd2:#253a54;
  --tx:#e2eaf4;
  --tx2:#8ba4be;
  --tx3:#4d6a84;
  --red:#e03a2a;
  --red2:#f06050;
  --teal:#0a9e8c;
  --teal2:#0cc5b0;
  --purple:#7c5cbf;
  --purple2:#9b7de0;
  --gold:#c9963a;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html,body{
  min-height:100%;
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
    radial-gradient(ellipse at 85% 15%, rgba(124,92,191,.05), transparent 55%),
    radial-gradient(ellipse at 10% 85%, rgba(10,158,140,.04), transparent 50%);
  pointer-events:none
}
.nav{
  position:sticky;
  top:0;
  z-index:100;
  background:rgba(8,12,18,.9);
  backdrop-filter:blur(16px);
  border-bottom:1px solid var(--brd);
  padding:0 24px;
  display:flex;
  align-items:center;
  gap:12px;
  min-height:58px
}
.nav-back{
  display:flex;
  align-items:center;
  gap:6px;
  font-size:12px;
  color:var(--tx3);
  text-decoration:none;
  border:1px solid var(--brd);
  border-radius:7px;
  padding:7px 10px;
  transition:all .15s
}
.nav-back:hover{border-color:var(--purple);color:var(--tx2)}
.nav-sep{width:1px;height:24px;background:var(--brd)}
.nav-icon{
  width:34px;height:34px;border-radius:10px;
  display:flex;align-items:center;justify-content:center;
  background:rgba(124,92,191,.14);border:1px solid rgba(124,92,191,.22);
  font-size:16px
}
.nav-info{display:flex;flex-direction:column;gap:2px;min-width:0}
.nav-title{font-size:13px;font-weight:700;color:#fff}
.nav-sub{
  font-size:10px;
  color:var(--tx3);
  font-family:'JetBrains Mono',monospace
}
.nav-user{
  margin-left:auto;
  font-size:12px;
  color:var(--tx2);
  font-weight:600
}
.wrap{
  max-width:1540px;
  margin:0 auto;
  padding:24px 18px 40px;
  display:grid;
  grid-template-columns:minmax(0,1.6fr) minmax(340px,.9fr);
  gap:18px
}
.panel{
  background:var(--s1);
  border:1px solid var(--brd);
  border-radius:14px;
  overflow:hidden
}
.panel-hdr{
  display:flex;
  align-items:center;
  gap:12px;
  padding:16px 18px;
  border-bottom:1px solid var(--brd)
}
.panel-hdr-icon{
  width:34px;height:34px;border-radius:10px;
  display:flex;align-items:center;justify-content:center;
  font-size:15px;font-weight:700
}
.panel-hdr-icon.purple{
  background:rgba(124,92,191,.15);
  border:1px solid rgba(124,92,191,.25);
  color:var(--purple2)
}
.panel-hdr-icon.teal{
  background:rgba(10,158,140,.15);
  border:1px solid rgba(10,158,140,.25);
  color:var(--teal2)
}
.panel-hdr-text{display:flex;flex-direction:column;gap:2px}
.panel-hdr-title{font-size:14px;font-weight:700;color:#fff}
.panel-hdr-sub{
  font-size:11px;
  color:var(--tx3);
  line-height:1.5
}
.panel-body{padding:18px}
.fgroup{margin-bottom:14px}
.fl{
  display:block;
  font-size:10px;
  font-weight:700;
  text-transform:uppercase;
  letter-spacing:.8px;
  color:var(--tx3);
  margin-bottom:6px
}
input[type="text"], input[type="number"], select, textarea{
  width:100%;
  background:var(--s2);
  border:1.5px solid var(--brd2);
  border-radius:10px;
  color:var(--tx);
  outline:none;
  font-family:'Plus Jakarta Sans',system-ui,sans-serif;
  transition:all .2s
}
input[type="text"], input[type="number"], select{
  padding:10px 12px;
  min-height:42px;
  font-size:14px
}
textarea{
  padding:12px;
  min-height:90px;
  resize:vertical;
  font-size:14px
}
input:focus, select:focus, textarea:focus{
  border-color:var(--purple);
  box-shadow:0 0 0 3px rgba(124,92,191,.12)
}
.fi-row{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:10px
}
.search-row{
  display:grid;
  grid-template-columns:1fr 160px 150px 170px;
  gap:10px;
  margin-bottom:14px
}
.info-note{
  font-size:12px;
  line-height:1.65;
  color:var(--tx2);
  background:rgba(124,92,191,.08);
  border:1px solid rgba(124,92,191,.18);
  border-radius:10px;
  padding:12px 14px;
  margin-bottom:14px
}
.itens-lista{
  display:flex;
  flex-direction:column;
  gap:12px;
}
.item-card{
  background:var(--s2);
  border:1px solid var(--brd);
  border-radius:12px;
  padding:14px;
}
.item-card-top{
  display:flex;
  gap:12px;
  align-items:flex-start;
  margin-bottom:12px;
}
.item-numero{
  min-width:58px;
  height:42px;
  display:flex;
  align-items:center;
  justify-content:center;
  border-radius:10px;
  background:#0f1826;
  border:1px solid var(--brd2);
  color:#fff;
  font-family:'JetBrains Mono',monospace;
  font-weight:700;
}
.item-meta{
  flex:1;
  min-width:0;
}
.item-enunciado{
  font-size:14px;
  line-height:1.6;
  color:var(--tx);
  margin-bottom:10px;
  font-weight:700;
}
.item-tags{
  display:flex;
  flex-wrap:wrap;
  gap:8px;
}
.item-tag{
  display:inline-flex;
  align-items:center;
  gap:6px;
  font-size:11px;
  font-weight:700;
  font-family:'JetBrains Mono',monospace;
  padding:3px 8px;
  border-radius:999px
}
.item-tag-neutral{
  color:var(--tx2);
  background:rgba(255,255,255,.03);
  border:1px solid var(--brd2);
}
.inv-dot{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  min-width:38px;
  height:22px;
  padding:0 8px;
  border-radius:999px;
  font-size:10px;
  font-weight:800;
  background:rgba(224,58,42,.12);
  color:#f38b80;
  border:1px solid rgba(224,58,42,.25)
}
.item-respostas{
  display:grid;
  grid-template-columns:repeat(7, minmax(44px, 1fr));
  gap:8px;
}
.resp-option{
  cursor:pointer;
}
.resp-option input{
  display:none;
}
.resp-option span{
  display:flex;
  align-items:center;
  justify-content:center;
  min-height:42px;
  border-radius:10px;
  background:var(--s1);
  border:1.5px solid var(--brd2);
  color:var(--tx2);
  font-weight:700;
  transition:all .18s ease;
}
.resp-option input:checked + span{
  border-color:var(--purple2);
  background:rgba(124,92,191,.18);
  color:#fff;
  box-shadow:0 0 0 3px rgba(124,92,191,.10);
}
.resp-option span:hover{
  border-color:var(--purple);
  color:#fff;
}
.resumo-grid{
  display:grid;
  grid-template-columns:1fr;
  gap:12px
}
.faceta-card{
  background:var(--s2);
  border:1px solid var(--brd);
  border-radius:12px;
  padding:14px
}
.faceta-top{
  display:flex;
  align-items:flex-start;
  justify-content:space-between;
  gap:10px;
  margin-bottom:10px
}
.faceta-title{
  display:flex;
  flex-direction:column;
  gap:4px
}
.faceta-code{
  display:inline-flex;
  align-items:center;
  gap:8px;
  font-size:11px;
  font-weight:700;
  font-family:'JetBrains Mono',monospace
}
.faceta-name{
  font-size:13px;
  font-weight:700;
  color:#fff
}
.faceta-items{
  font-size:10px;
  color:var(--tx3);
  font-family:'JetBrains Mono',monospace;
  line-height:1.5
}
.faceta-stats{
  display:grid;
  grid-template-columns:repeat(3, 1fr);
  gap:8px;
  margin-top:10px
}
.stat-box{
  background:var(--s1);
  border:1px solid var(--brd2);
  border-radius:9px;
  padding:9px 8px
}
.stat-label{
  font-size:10px;
  color:var(--tx3);
  margin-bottom:4px;
  font-family:'JetBrains Mono',monospace
}
.stat-value{
  font-size:13px;
  font-weight:700;
  color:#fff;
  min-height:20px
}
.class-box{
  display:flex;
  align-items:center;
  justify-content:center;
  text-align:center;
  min-height:36px;
  border-radius:9px;
  border:1px solid var(--brd2);
  background:var(--s1);
  font-size:10px;
  font-weight:700;
  font-family:'JetBrains Mono',monospace;
  padding:4px 6px
}
.percentil-input{
  width:100%;
  min-height:36px !important;
  text-align:center;
  font-weight:700
}
.fator-summary{
  background:var(--s2);
  border:1px solid var(--brd);
  border-radius:12px;
  padding:14px
}
.fator-summary-title{
  font-size:10px;
  font-weight:700;
  letter-spacing:.6px;
  text-transform:uppercase;
  color:var(--tx3);
  font-family:'JetBrains Mono',monospace;
  margin-bottom:10px
}
.fator-row{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:10px;
  padding:8px 0;
  border-bottom:1px solid rgba(30,47,69,.8)
}
.fator-row:last-child{border-bottom:none}
.fator-left{
  display:flex;
  flex-direction:column;
  gap:2px
}
.fator-name{
  font-size:13px;
  font-weight:700
}
.fator-small{
  font-size:10px;
  color:var(--tx3);
  font-family:'JetBrains Mono',monospace
}
.fator-right{
  text-align:right
}
.fator-eb{
  font-size:14px;
  font-weight:800;
  color:#fff
}
.fator-class{
  font-size:10px;
  color:var(--tx3);
  font-family:'JetBrains Mono',monospace
}
.btn-row{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:10px;
  margin-top:12px
}
.btn{
  width:100%;
  min-height:44px;
  padding:11px 14px;
  border:none;
  border-radius:10px;
  font-size:14px;
  font-weight:700;
  font-family:'Plus Jakarta Sans',sans-serif;
  cursor:pointer;
  transition:all .2s;
  display:flex;
  align-items:center;
  justify-content:center;
  gap:8px
}
.btn:disabled{opacity:.6;cursor:not-allowed}
.btn-primary{
  background:linear-gradient(135deg,var(--purple),var(--purple2));
  color:#fff;
  box-shadow:0 4px 18px rgba(124,92,191,.28)
}
.btn-primary:hover:not(:disabled){
  opacity:.94;
  transform:translateY(-1px)
}
.btn-secondary{
  background:var(--s2);
  border:1.5px solid var(--brd2);
  color:var(--tx2)
}
.btn-secondary:hover{border-color:var(--purple);color:#fff}
.result-panel{
  background:var(--s1);
  border:1px solid var(--brd);
  border-radius:14px;
  overflow:hidden;
  position:sticky;
  top:78px;
  height:max-content
}
.result-empty{
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  text-align:center;
  padding:60px 24px;
  gap:12px
}
.result-empty-icon{font-size:40px;opacity:.42}
.result-empty-title{font-size:15px;font-weight:700;color:var(--tx2)}
.result-empty-sub{
  font-size:12px;
  color:var(--tx3);
  line-height:1.7;
  max-width:280px
}
#resultContent{padding:18px}
.loading{
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  gap:14px;
  padding:60px 24px;
  text-align:center
}
.spinner{
  width:36px;height:36px;
  border:3px solid var(--brd2);
  border-top-color:var(--purple2);
  border-radius:50%;
  animation:spin .8s linear infinite
}
@keyframes spin{to{transform:rotate(360deg)}}
.loading-txt{font-size:13px;font-weight:600;color:var(--tx2)}
.loading-sub{
  font-size:11px;
  color:var(--tx3);
  font-family:'JetBrains Mono',monospace
}
.result-meta{
  display:flex;
  align-items:center;
  justify-content:space-between;
  margin-bottom:16px;
  flex-wrap:wrap;
  gap:8px
}
.result-meta-tag{
  font-size:11px;
  color:var(--tx3);
  font-family:'JetBrains Mono',monospace
}
.result-meta-tag span{color:var(--tx2);font-weight:600}
.badge-interp{
  font-size:10px;
  font-weight:700;
  font-family:'JetBrains Mono',monospace;
  padding:3px 10px;
  border-radius:20px;
  background:rgba(124,92,191,.15);
  color:var(--purple2);
  border:1px solid rgba(124,92,191,.3)
}
.sections{
  display:flex;
  flex-direction:column;
  gap:8px;
  margin-bottom:16px
}
.sec{
  background:var(--s2);
  border:1px solid var(--brd);
  border-radius:10px;
  overflow:hidden
}
.sec-hdr{
  display:flex;
  align-items:center;
  justify-content:space-between;
  padding:12px 14px;
  cursor:pointer;
  user-select:none;
  transition:background .15s
}
.sec-hdr:hover{background:rgba(255,255,255,.03)}
.sec-hdr.active{border-bottom:1px solid var(--brd)}
.sec-hdr-left{display:flex;align-items:center;gap:10px}
.sec-num{
  width:24px;height:24px;border-radius:6px;
  background:rgba(124,92,191,.2);
  border:1px solid rgba(124,92,191,.3);
  display:flex;align-items:center;justify-content:center;
  font-size:10px;font-weight:700;color:var(--purple2);
  font-family:'JetBrains Mono',monospace;flex-shrink:0
}
.sec-num.syn{
  background:rgba(10,158,140,.15);
  border-color:rgba(10,158,140,.25);
  color:var(--teal2)
}
.sec-title{font-size:12px;font-weight:700;color:var(--tx)}
.sec-chevron{font-size:10px;color:var(--tx3);transition:transform .2s}
.sec.open .sec-chevron{transform:rotate(180deg)}
.sec-body{
  display:none;
  padding:14px;
  font-size:12px;
  color:var(--tx2);
  line-height:1.75
}
.sec.open .sec-body{display:block}
.aviso{
  font-size:11px;
  color:var(--tx3);
  background:rgba(201,150,58,.08);
  border:1px solid rgba(201,150,58,.2);
  border-radius:8px;
  padding:10px 12px;
  line-height:1.6
}
.error-box{
  background:rgba(224,58,42,.1);
  border:1px solid rgba(224,58,42,.3);
  border-radius:8px;
  padding:14px;
  color:var(--red2);
  font-size:12px
}
.form-error{
  font-size:12px;
  color:var(--red2);
  background:rgba(224,58,42,.08);
  border:1px solid rgba(224,58,42,.2);
  border-radius:7px;
  padding:9px 12px;
  margin-top:12px;
  display:none
}
.progress-line{
  margin-top:12px;
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:12px;
  flex-wrap:wrap
}
.progress-bar{
  flex:1;
  min-width:180px;
  height:10px;
  border-radius:999px;
  background:var(--s2);
  border:1px solid var(--brd);
  overflow:hidden
}
.progress-fill{
  height:100%;
  width:0%;
  background:linear-gradient(90deg,var(--purple),var(--purple2));
  transition:width .2s
}
.progress-txt{
  font-size:11px;
  color:var(--tx3);
  font-family:'JetBrains Mono',monospace
}
@media(max-width:1180px){
  .wrap{grid-template-columns:1fr}
  .result-panel{position:static}
}
@media(max-width:760px){
  .wrap{padding:16px 12px 34px}
  .fi-row,.search-row,.faceta-stats,.btn-row{grid-template-columns:1fr}
  .nav{padding:10px 14px;flex-wrap:wrap}
  .nav-user{margin-left:0}
  .item-respostas{grid-template-columns:repeat(4, 1fr)}
}
</style>
</head>
<body>

<nav class="nav">
  <a class="nav-back" href="home.php">← Painel</a>
  <div class="nav-sep"></div>
  <div class="nav-icon">🧩</div>
  <div class="nav-info">
    <div class="nav-title">Bateria Fatorial de Personalidade — BFP</div>
    <div class="nav-sub">Preenchimento sequencial dos 126 itens</div>
  </div>
  <div class="nav-user"><?= $nomeUsuario ?></div>
</nav>

<div class="wrap">
  <div>
    <div class="panel" style="margin-bottom:16px">
      <div class="panel-hdr">
        <div class="panel-hdr-icon purple">👤</div>
        <div class="panel-hdr-text">
          <div class="panel-hdr-title">Dados do Examinando</div>
          <div class="panel-hdr-sub">Identificação e dados demográficos</div>
        </div>
      </div>
      <div class="panel-body">
        <div class="fgroup">
          <label class="fl">Nome completo</label>
          <input type="text" id="nome" placeholder="Nome do examinando">
        </div>

        <div class="fi-row fgroup">
          <div>
            <label class="fl">Idade</label>
            <input type="number" id="idade" placeholder="Ex: 28" min="10" max="99">
          </div>
          <div>
            <label class="fl">Sexo</label>
            <select id="sexo">
              <option value="">— Selecione —</option>
              <option value="Masculino">Masculino</option>
              <option value="Feminino">Feminino</option>
            </select>
          </div>
        </div>

        <div class="fi-row fgroup">
          <div>
            <label class="fl">Escolaridade</label>
            <select id="escolaridade">
              <option value="">— Selecione —</option>
              <option value="Ensino Fundamental">Fund. Incompleto</option>
              <option value="Ensino Fundamental Completo">Fund. Completo</option>
              <option value="Ensino Médio">Médio Incompleto</option>
              <option value="Ensino Médio Completo">Médio Completo</option>
              <option value="Superior Incompleto">Superior Incompleto</option>
              <option value="Superior Completo">Superior Completo</option>
              <option value="Pós-Graduação">Pós-Graduação</option>
            </select>
          </div>
          <div>
            <label class="fl">Ocupação</label>
            <input type="text" id="ocupacao" placeholder="Ex: Estudante">
          </div>
        </div>

        <div class="fgroup" style="margin-bottom:0">
          <label class="fl">Observações clínicas (opcional)</label>
          <textarea id="observacoes" placeholder="Comportamento durante a aplicação, contexto do encaminhamento..."></textarea>
        </div>
      </div>
    </div>

    <div class="panel" style="margin-bottom:16px">
      <div class="panel-hdr">
        <div class="panel-hdr-icon purple">📝</div>
        <div class="panel-hdr-text">
          <div class="panel-hdr-title">Lançamento dos Itens</div>
          <div class="panel-hdr-sub">Questões 1 a 126 em ordem numérica, com resposta visível</div>
        </div>
      </div>
      <div class="panel-body">
        <div class="info-note">
          Preencha os itens em sequência. Os itens marcados com <strong>INV</strong> são invertidos no cálculo automaticamente.
          Os percentis podem ser inseridos depois, no resumo das facetas.
        </div>

        <div class="search-row">
          <div>
            <label class="fl">Filtrar por número ou faceta</label>
            <input type="text" id="filtroItens" placeholder="Ex: 16, N4, E1, S2...">
          </div>
          <div>
            <label class="fl">Filtrar fator</label>
            <select id="filtroFator">
              <option value="">Todos</option>
              <option value="N">N · Neuroticismo</option>
              <option value="E">E · Extroversão</option>
              <option value="S">S · Socialização</option>
              <option value="R">R · Realização</option>
              <option value="A">A · Abertura</option>
            </select>
          </div>
          <div>
            <label class="fl">Exibir</label>
            <select id="filtroInvertidos">
              <option value="">Todos os itens</option>
              <option value="1">Só invertidos</option>
              <option value="0">Só não invertidos</option>
            </select>
          </div>
          <div>
            <label class="fl">Atalho</label>
            <select id="filtroPendentes">
              <option value="">Todos</option>
              <option value="1">Só não respondidos</option>
              <option value="0">Só respondidos</option>
            </select>
          </div>
        </div>

        <div id="itensLista" class="itens-lista">
          <?php for ($i = 1; $i <= 126; $i++): ?>
            <?php
              $dados = $itemMap[$i] ?? null;
              if (!$dados) continue;
              $f = $dados['fator'];
              $cor = $fatorCores[$f];
            ?>
            <div
              class="item-card"
              data-item="<?= $i ?>"
              data-fator="<?= $dados['fator'] ?>"
              data-faceta="<?= htmlspecialchars($dados['faceta'], ENT_QUOTES, 'UTF-8') ?>"
              data-invertido="<?= $dados['invertido'] ? '1' : '0' ?>"
            >
              <div class="item-card-top">
                <div class="item-numero"><?= str_pad((string)$i, 3, '0', STR_PAD_LEFT) ?></div>
                <div class="item-meta">
                  <div class="item-enunciado">Questão <?= $i ?></div>
                  <div class="item-tags">
                    <span class="item-tag" style="color:<?= $cor[0] ?>; background:<?= $cor[1] ?>; border:1px solid <?= $cor[2] ?>">
                      <?= $dados['fator'] ?> · <?= htmlspecialchars($dados['fator_nome'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                    <span class="item-tag item-tag-neutral">
                      <?= htmlspecialchars($dados['faceta'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($dados['faceta_nome'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                    <?php if ($dados['invertido']): ?>
                      <span class="inv-dot">INV</span>
                    <?php endif; ?>
                  </div>
                </div>
              </div>

              <div class="item-respostas">
                <?php for ($r = 1; $r <= 7; $r++): ?>
                  <label class="resp-option">
                    <input
                      type="radio"
                      name="item-<?= $i ?>"
                      value="<?= $r ?>"
                      class="item-radio"
                      data-item="<?= $i ?>"
                      data-faceta="<?= htmlspecialchars($dados['faceta'], ENT_QUOTES, 'UTF-8') ?>"
                      data-fator="<?= htmlspecialchars($dados['fator'], ENT_QUOTES, 'UTF-8') ?>"
                    >
                    <span><?= $r ?></span>
                  </label>
                <?php endfor; ?>
              </div>
            </div>
          <?php endfor; ?>
        </div>

        <div class="progress-line">
          <div class="progress-bar">
            <div class="progress-fill" id="progressFill"></div>
          </div>
          <div class="progress-txt" id="progressTxt">0 / 126 respondidos</div>
        </div>
      </div>
    </div>

    <div class="panel" style="margin-bottom:16px">
      <div class="panel-hdr">
        <div class="panel-hdr-icon purple">📊</div>
        <div class="panel-hdr-text">
          <div class="panel-hdr-title">Resumo por Faceta</div>
          <div class="panel-hdr-sub">Os escores brutos são calculados automaticamente. Informe os percentis quando tiver as tabelas em mãos.</div>
        </div>
      </div>
      <div class="panel-body">
        <div class="resumo-grid">
          <?php foreach ($facetas as $sigla => $dados): ?>
            <?php
              $f = $dados['fator'];
              $cor = $fatorCores[$f];
            ?>
            <div class="faceta-card">
              <div class="faceta-top">
                <div class="faceta-title">
                  <div class="faceta-code">
                    <span class="item-tag" style="color:<?= $cor[0] ?>; background:<?= $cor[1] ?>; border:1px solid <?= $cor[2] ?>">
                      <?= $sigla ?>
                    </span>
                    <span style="color:var(--tx3)"><?= $dados['fator'] ?> · <?= htmlspecialchars($dados['fator_nome'], ENT_QUOTES, 'UTF-8') ?></span>
                  </div>
                  <div class="faceta-name"><?= htmlspecialchars($dados['nome'], ENT_QUOTES, 'UTF-8') ?></div>
                </div>
              </div>

              <div class="faceta-items">
                Itens: <?= implode(', ', $dados['itens']) ?>
                <?php if (!empty($dados['invertidos'])): ?>
                  · Invertidos: <?= implode(', ', $dados['invertidos']) ?>
                <?php endif; ?>
              </div>

              <div class="faceta-stats">
                <div class="stat-box">
                  <div class="stat-label">Escore Bruto</div>
                  <div class="stat-value" id="eb-<?= $sigla ?>">—</div>
                </div>
                <div class="stat-box">
                  <div class="stat-label">Percentil</div>
                  <input type="number" min="1" max="99" class="percentil-input" id="perc-<?= $sigla ?>" placeholder="%">
                </div>
                <div class="stat-box">
                  <div class="stat-label">Classificação</div>
                  <div class="class-box" id="class-<?= $sigla ?>">—</div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>

          <div class="fator-summary">
            <div class="fator-summary-title">Resumo dos 5 Fatores</div>
            <?php foreach ($fatores as $sigla => $nome): ?>
              <?php $cor = $fatorCores[$sigla]; ?>
              <div class="fator-row">
                <div class="fator-left">
                  <div class="fator-name" style="color:<?= $cor[0] ?>"><?= $sigla ?> · <?= htmlspecialchars($nome, ENT_QUOTES, 'UTF-8') ?></div>
                  <div class="fator-small">Média das facetas respondidas</div>
                </div>
                <div class="fator-right">
                  <div class="fator-eb" id="fator-eb-<?= $sigla ?>">—</div>
                  <div class="fator-class" id="fator-class-<?= $sigla ?>">—</div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div id="form-error" class="form-error"></div>

        <div class="btn-row">
          <button class="btn btn-secondary" onclick="limparTudo()">🔄 Limpar tudo</button>
          <button class="btn btn-primary" id="btnSend" onclick="interpretar()">
            <span id="btn-icon">🧠</span>
            <span id="btn-txt">Interpretar com IA</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <div class="result-panel">
    <div class="panel-hdr">
      <div class="panel-hdr-icon teal">✨</div>
      <div class="panel-hdr-text">
        <div class="panel-hdr-title">Interpretação Clínica — IA</div>
        <div class="panel-hdr-sub">BFP · Cinco Grandes Fatores · análise automática</div>
      </div>
    </div>
    <div id="resultContent">
      <div class="result-empty">
        <div class="result-empty-icon">🧩</div>
        <div class="result-empty-title">Aguardando dados</div>
        <div class="result-empty-sub">Preencha os itens, confira os escores por faceta e clique em “Interpretar com IA”.</div>
      </div>
    </div>
  </div>
</div>

<script>
const FACETAS = <?= json_encode($facetas, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
const FATORES = <?= json_encode($fatores, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;

// ══════════════════════════════════════════════════════════════════
// TABELAS NORMATIVAS BFP — Manual Técnico (Nunes, Hutz & Nunes)
// Tabelas 45-59 — Amostra Geral, Masculino e Feminino
// Formato: { percentil: escore_bruto } por faceta/fator e sexo
// ══════════════════════════════════════════════════════════════════
const BFP_NORMAS = {
  // ── NEUROTICISMO (Tabelas 45/50/55) ──────────────────────────
  N1: {
    G: {5:1.57,10:1.86,15:2.14,20:2.33,25:2.57,30:2.71,35:2.89,40:3.11,45:3.29,50:3.44,55:3.57,60:3.78,65:3.89,70:4.11,75:4.33,80:4.56,85:4.86,90:5.14,95:5.67},
    M: {5:1.43,10:1.71,15:2.00,20:2.14,25:2.33,30:2.44,35:2.67,40:2.86,45:3.00,50:3.14,55:3.33,60:3.44,65:3.67,70:3.86,75:4.00,80:4.29,85:4.56,90:4.89,95:5.33},
    F: {5:1.57,10:2.00,15:2.29,20:2.56,25:2.71,30:2.89,35:3.00,40:3.22,45:3.43,50:3.57,55:3.71,60:3.89,65:4.11,70:4.29,75:4.44,80:4.67,85:5.00,90:5.33,95:5.71}
  },
  N2: {
    G: {5:1.50,10:1.83,15:2.17,20:2.33,25:2.50,30:2.83,35:3.00,40:3.25,45:3.33,50:3.50,55:3.83,60:4.00,65:4.25,70:4.50,75:4.67,80:5.00,85:5.25,90:5.67,95:6.17},
    M: {5:1.33,10:1.75,15:2.00,20:2.17,25:2.33,30:2.50,35:2.75,40:3.00,45:3.17,50:3.33,55:3.50,60:3.67,65:4.00,70:4.17,75:4.33,80:4.67,85:4.83,90:5.33,95:6.00},
    F: {5:1.50,10:2.00,15:2.25,20:2.50,25:2.67,30:3.00,35:3.17,40:3.33,45:3.50,50:3.75,55:4.00,60:4.17,65:4.33,70:4.61,75:4.83,80:5.00,85:5.50,90:5.75,95:6.25}
  },
  N3: {
    G: {5:1.50,10:1.83,15:2.17,20:2.33,25:2.50,30:2.67,35:2.83,40:3.00,45:3.20,50:3.40,55:3.60,60:3.80,65:4.00,70:4.17,75:4.33,80:4.60,85:4.83,90:5.00,95:5.50},
    M: {5:1.50,10:1.83,15:2.17,20:2.33,25:2.50,30:2.67,35:3.00,40:3.17,45:3.33,50:3.50,55:3.67,60:3.83,65:4.00,70:4.17,75:4.33,80:4.67,85:4.83,90:5.00,95:5.50},
    F: {5:1.50,10:1.83,15:2.17,20:2.33,25:2.50,30:2.67,35:2.83,40:3.00,45:3.18,50:3.40,55:3.60,60:3.67,65:4.00,70:4.17,75:4.33,80:4.50,85:4.83,90:5.00,95:5.67}
  },
  N4: {
    G: {5:1.00,10:1.14,15:1.25,20:1.38,25:1.50,30:1.63,35:1.75,40:1.83,45:2.00,50:2.00,55:2.14,60:2.29,65:2.50,70:2.63,75:2.88,80:3.17,85:3.50,90:3.88,95:4.63},
    M: {5:1.00,10:1.14,15:1.29,20:1.38,25:1.50,30:1.63,35:1.75,40:1.86,45:2.00,50:2.13,55:2.17,60:2.38,65:2.50,70:2.75,75:3.00,80:3.25,85:3.61,90:3.88,95:4.70},
    F: {5:1.00,10:1.14,15:1.25,20:1.38,25:1.50,30:1.63,35:1.75,40:1.80,45:2.00,50:2.00,55:2.14,60:2.29,65:2.50,70:2.63,75:2.88,80:3.14,85:3.50,90:4.00,95:4.57}
  },
  N: {
    G: {5:1.66,10:1.92,15:2.13,20:2.30,25:2.45,30:2.59,35:2.73,40:2.87,45:3.00,50:3.12,55:3.25,60:3.39,65:3.54,70:3.68,75:3.86,80:4.05,85:4.25,90:4.52,95:4.94},
    M: {5:1.59,10:1.81,15:1.99,20:2.15,25:2.29,30:2.45,35:2.60,40:2.73,45:2.91,50:3.02,55:3.14,60:3.27,65:3.39,70:3.57,75:3.71,80:3.91,85:4.10,90:4.39,95:4.89},
    F: {5:1.70,10:1.98,15:2.20,20:2.38,25:2.53,30:2.66,35:2.81,40:2.94,45:3.06,50:3.18,55:3.32,60:3.47,65:3.60,70:3.73,75:3.92,80:4.13,85:4.32,90:4.59,95:4.98}
  },

  // ── EXTROVERSÃO (Tabelas 46/51/56) ───────────────────────────
  E1: {
    G: {5:2.00,10:2.50,15:3.00,20:3.17,25:3.50,30:3.67,35:3.83,40:4.00,45:4.17,50:4.33,55:4.50,60:4.67,65:4.83,70:5.00,75:5.17,80:5.33,85:5.67,90:6.00,95:6.33},
    M: {5:2.17,10:2.50,15:2.83,20:3.17,25:3.50,30:3.67,35:3.83,40:4.00,45:4.17,50:4.17,55:4.33,60:4.67,65:4.67,70:4.83,75:5.00,80:5.33,85:5.50,90:5.83,95:6.33},
    F: {5:2.00,10:2.50,15:3.00,20:3.17,25:3.50,30:3.67,35:3.83,40:4.00,45:4.17,50:4.33,55:4.50,60:4.67,65:4.83,70:5.00,75:5.33,80:5.50,85:5.67,90:6.00,95:6.44}
  },
  E2: {
    G: {5:2.00,10:2.29,15:2.57,20:2.71,25:2.86,30:3.09,35:3.17,40:3.33,45:3.43,50:3.57,55:3.71,60:3.86,65:4.00,70:4.14,75:4.43,80:4.57,85:4.83,90:5.14,95:5.57},
    M: {5:2.00,10:2.43,15:2.67,20:2.83,25:3.00,30:3.14,35:3.29,40:3.43,45:3.50,50:3.57,55:3.71,60:3.86,65:4.00,70:4.14,75:4.29,80:4.57,85:4.71,90:5.00,95:5.43},
    F: {5:2.00,10:2.29,15:2.57,20:2.71,25:2.86,30:3.00,35:3.14,40:3.29,45:3.43,50:3.57,55:3.71,60:3.86,65:4.00,70:4.14,75:4.43,80:4.57,85:4.86,90:5.14,95:5.57}
  },
  E3: {
    G: {5:3.00,10:3.40,15:3.80,20:4.00,25:4.20,30:4.20,35:4.40,40:4.60,45:4.60,50:4.80,55:5.00,60:5.00,65:5.20,70:5.40,75:5.60,80:5.80,85:5.80,90:6.20,95:6.40},
    M: {5:3.12,10:3.40,15:3.80,20:4.00,25:4.20,30:4.20,35:4.40,40:4.60,45:4.60,50:4.80,55:4.80,60:5.00,65:5.20,70:5.40,75:5.40,80:5.60,85:5.80,90:6.00,95:6.40},
    F: {5:3.00,10:3.40,15:3.80,20:4.00,25:4.20,30:4.20,35:4.40,40:4.60,45:4.60,50:4.80,55:5.00,60:5.00,65:5.20,70:5.40,75:5.60,80:5.80,85:6.00,90:6.20,95:6.40}
  },
  E4: {
    G: {5:2.83,10:3.33,15:3.67,20:3.86,25:4.14,30:4.29,35:4.43,40:4.57,45:4.71,50:4.86,55:5.00,60:5.17,65:5.33,70:5.50,75:5.67,80:5.83,85:6.00,90:6.29,95:6.57},
    M: {5:2.83,10:3.29,15:3.57,20:3.83,25:4.00,30:4.17,35:4.33,40:4.50,45:4.67,50:4.83,55:5.00,60:5.14,65:5.17,70:5.33,75:5.50,80:5.71,85:5.86,90:6.14,95:6.50},
    F: {5:2.83,10:3.33,15:3.71,20:4.00,25:4.14,30:4.33,35:4.50,40:4.67,45:4.83,50:5.00,55:5.00,60:5.29,65:5.34,70:5.57,75:5.71,80:5.86,85:6.00,90:6.29,95:6.57}
  },
  E: {
    G: {5:2.87,10:3.19,15:3.44,20:3.62,25:3.77,30:3.89,35:4.02,40:4.15,45:4.25,50:4.38,55:4.48,60:4.58,65:4.68,70:4.80,75:4.93,80:5.07,85:5.24,90:5.44,95:5.72},
    M: {5:2.89,10:3.20,15:3.40,20:3.56,25:3.69,30:3.83,35:3.96,40:4.08,45:4.20,50:4.33,55:4.44,60:4.53,65:4.62,70:4.72,75:4.86,80:4.98,85:5.16,90:5.36,95:5.60},
    F: {5:2.84,10:3.21,15:3.47,20:3.67,25:3.81,30:3.93,35:4.05,40:4.17,45:4.27,50:4.39,55:4.50,60:4.61,65:4.72,70:4.84,75:4.96,80:5.10,85:5.28,90:5.49,95:5.77}
  },

  // ── SOCIALIZAÇÃO (Tabelas 47/52/57) ──────────────────────────
  S1: {
    G: {5:3.92,10:4.42,15:4.73,20:4.92,25:5.09,30:5.25,35:5.42,40:5.50,45:5.58,50:5.73,55:5.83,60:5.92,65:6.08,70:6.17,75:6.26,80:6.36,85:6.50,90:6.64,95:6.82},
    M: {5:3.45,10:4.08,15:4.35,20:4.64,25:4.82,30:5.00,35:5.08,40:5.18,45:5.33,50:5.45,55:5.55,60:5.64,65:5.75,70:5.91,75:6.08,80:6.18,85:6.33,90:6.50,95:6.73},
    F: {5:4.17,10:4.64,15:4.92,20:5.09,25:5.27,30:5.42,35:5.55,40:5.67,45:5.75,50:5.83,55:5.92,60:6.00,65:6.17,70:6.25,75:6.36,80:6.45,85:6.55,90:6.72,95:6.83}
  },
  S2: {
    G: {5:3.71,10:4.25,15:4.57,20:4.86,25:5.00,30:5.19,35:5.38,40:5.50,45:5.63,50:5.75,55:5.88,60:6.00,65:6.13,70:6.25,75:6.29,80:6.50,85:6.57,90:6.75,95:7.00},
    M: {5:3.14,10:3.75,15:4.13,20:4.38,25:4.57,30:4.75,35:4.88,40:5.00,45:5.25,50:5.38,55:5.50,60:5.63,65:5.75,70:5.88,75:6.00,80:6.14,85:6.38,90:6.57,95:6.80},
    F: {5:4.00,10:4.57,15:4.86,20:5.13,25:5.25,30:5.43,35:5.57,40:5.71,45:5.86,50:5.88,55:6.00,60:6.13,65:6.25,70:6.29,75:6.43,80:6.57,85:6.63,90:6.86,95:7.00}
  },
  S3: {
    G: {5:3.00,10:3.38,15:3.63,20:3.88,25:4.13,30:4.25,35:4.38,40:4.50,45:4.63,50:4.75,55:5.00,60:5.13,65:5.13,70:5.25,75:5.50,80:5.63,85:5.75,90:6.00,95:6.25},
    M: {5:2.88,10:3.25,15:3.50,20:3.68,25:3.88,30:4.00,35:4.25,40:4.38,45:4.50,50:4.63,55:4.75,60:4.88,65:5.00,70:5.13,75:5.25,80:5.50,85:5.63,90:5.88,95:6.13},
    F: {5:3.00,10:3.50,15:3.75,20:4.00,25:4.14,30:4.38,35:4.50,40:4.63,45:4.75,50:4.88,55:5.00,60:5.13,65:5.25,70:5.38,75:5.50,80:5.63,85:5.88,90:6.00,95:6.25}
  },
  S: {
    G: {5:3.97,10:4.35,15:4.57,20:4.74,25:4.88,30:4.99,35:5.10,40:5.21,45:5.29,50:5.39,55:5.49,60:5.57,65:5.65,70:5.75,75:5.85,80:5.94,85:6.05,90:6.18,95:6.35},
    M: {5:3.62,10:4.00,15:4.25,20:4.43,25:4.58,30:4.69,35:4.82,40:4.90,45:5.00,50:5.10,55:5.19,60:5.28,65:5.38,70:5.49,75:5.60,80:5.73,85:5.86,90:6.01,95:6.19},
    F: {5:4.22,10:4.56,15:4.75,20:4.92,25:5.03,30:5.15,35:5.26,40:5.35,45:5.43,50:5.51,55:5.59,60:5.67,65:5.76,70:5.83,75:5.92,80:6.01,85:6.11,90:6.23,95:6.38}
  },

  // ── REALIZAÇÃO (Tabelas 48/53/58) ────────────────────────────
  R1: {
    G: {5:3.50,10:3.90,15:4.20,20:4.43,25:4.60,30:4.80,35:4.90,40:5.00,45:5.14,50:5.29,55:5.40,60:5.50,65:5.60,70:5.70,75:5.86,80:6.00,85:6.10,90:6.29,95:6.50},
    M: {5:3.42,10:3.90,15:4.30,20:4.50,25:4.60,30:4.80,35:4.90,40:5.00,45:5.20,50:5.30,55:5.40,60:5.50,65:5.60,70:5.70,75:5.86,80:6.00,85:6.13,90:6.29,95:6.57},
    F: {5:3.50,10:3.90,15:4.20,20:4.41,25:4.60,30:4.80,35:4.90,40:5.00,45:5.12,50:5.25,55:5.40,60:5.50,65:5.60,70:5.70,75:5.86,80:5.90,85:6.10,90:6.20,95:6.50}
  },
  R2: {
    G: {5:2.75,10:3.25,15:3.75,20:4.00,25:4.00,30:4.25,35:4.50,40:4.75,45:4.75,50:5.00,55:5.25,60:5.25,65:5.50,70:5.50,75:5.75,80:6.00,85:6.25,90:6.50,95:6.75},
    M: {5:2.75,10:3.50,15:3.75,20:4.00,25:4.25,30:4.50,35:4.50,40:4.75,45:5.00,50:5.00,55:5.25,60:5.50,65:5.50,70:5.75,75:5.75,80:6.00,85:6.25,90:6.50,95:7.00},
    F: {5:2.75,10:3.25,15:3.75,20:4.00,25:4.00,30:4.25,35:4.50,40:4.50,45:4.75,50:5.00,55:5.00,60:5.25,65:5.50,70:5.50,75:5.75,80:6.00,85:6.25,90:6.50,95:6.75}
  },
  R3: {
    G: {5:3.00,10:3.29,15:3.57,20:3.86,25:4.00,30:4.17,35:4.43,40:4.57,45:4.71,50:4.86,55:5.00,60:5.14,65:5.29,70:5.43,75:5.57,80:5.71,85:5.86,90:6.14,95:6.43},
    M: {5:2.71,10:3.14,15:3.57,20:3.71,25:4.00,30:4.14,35:4.29,40:4.43,45:4.57,50:4.71,55:4.86,60:5.00,65:5.14,70:5.29,75:5.33,80:5.57,85:5.71,90:6.00,95:6.29},
    F: {5:3.00,10:3.43,15:3.71,20:3.86,25:4.14,30:4.29,35:4.43,40:4.57,45:4.71,50:4.86,55:5.00,60:5.14,65:5.29,70:5.43,75:5.67,80:5.83,85:6.00,90:6.17,95:6.50}
  },
  R: {
    G: {5:3.50,10:3.85,15:4.11,20:4.30,25:4.46,30:4.58,35:4.70,40:4.83,45:4.94,50:5.03,55:5.13,60:5.24,65:5.33,70:5.43,75:5.54,80:5.65,85:5.78,90:5.95,95:6.18},
    M: {5:3.34,10:3.80,15:4.08,20:4.30,25:4.49,30:4.61,35:4.73,40:4.84,45:4.92,50:5.01,55:5.11,60:5.24,65:5.32,70:5.41,75:5.51,80:5.63,85:5.81,90:5.97,95:6.19},
    F: {5:3.58,10:3.86,15:4.11,20:4.30,25:4.45,30:4.57,35:4.68,40:4.82,45:4.95,50:5.04,55:5.14,60:5.24,65:5.33,70:5.43,75:5.55,80:5.66,85:5.77,90:5.95,95:6.18}
  },

  // ── ABERTURA (Tabelas 49/54/59) ───────────────────────────────
  A1: {
    G: {5:2.90,10:3.30,15:3.50,20:3.70,25:3.90,30:4.00,35:4.10,40:4.30,45:4.40,50:4.60,55:4.70,60:4.80,65:5.00,70:5.10,75:5.30,80:5.50,85:5.70,90:6.00,95:6.30},
    M: {5:2.90,10:3.30,15:3.49,20:3.70,25:3.90,30:4.00,35:4.20,40:4.30,45:4.40,50:4.60,55:4.70,60:4.89,65:5.00,70:5.13,75:5.30,80:5.50,85:5.80,90:6.10,95:6.30},
    F: {5:2.90,10:3.30,15:3.58,20:3.70,25:3.90,30:4.00,35:4.10,40:4.30,45:4.40,50:4.56,55:4.70,60:4.80,65:4.90,70:5.10,75:5.30,80:5.50,85:5.70,90:5.90,95:6.30}
  },
  A2: {
    G: {5:3.14,10:3.57,15:3.71,20:4.00,25:4.14,30:4.29,35:4.43,40:4.57,45:4.71,50:4.86,55:5.00,60:5.14,65:5.29,70:5.43,75:5.57,80:5.71,85:6.00,90:6.14,95:6.43},
    M: {5:3.00,10:3.43,15:3.57,20:3.86,25:4.00,30:4.14,35:4.29,40:4.43,45:4.57,50:4.71,55:4.86,60:5.00,65:5.14,70:5.29,75:5.57,80:5.71,85:5.86,90:6.14,95:6.57},
    F: {5:3.20,10:3.57,15:3.86,20:4.00,25:4.29,30:4.43,35:4.57,40:4.71,45:4.71,50:4.86,55:5.00,60:5.14,65:5.29,70:5.43,75:5.57,80:5.71,85:6.00,90:6.14,95:6.43}
  },
  A3: {
    G: {5:2.83,10:3.33,15:3.50,20:3.75,25:4.00,30:4.00,35:4.23,40:4.33,45:4.50,50:4.67,55:4.83,60:5.00,65:5.00,70:5.17,75:5.33,80:5.50,85:5.67,90:6.00,95:6.17},
    M: {5:2.83,10:3.33,15:3.50,20:3.67,25:4.00,30:4.00,35:4.31,40:4.50,45:4.50,50:4.67,55:4.83,60:5.00,65:5.00,70:5.17,75:5.33,80:5.50,85:5.67,90:5.97,95:6.17},
    F: {5:2.83,10:3.33,15:3.50,20:3.75,25:4.00,30:4.00,35:4.23,40:4.33,45:4.50,50:4.67,55:4.83,60:5.00,65:5.00,70:5.17,75:5.33,80:5.50,85:5.67,90:6.00,95:6.33}
  },
  A: {
    G: {5:3.54,10:3.78,15:3.95,20:4.08,25:4.18,30:4.30,35:4.39,40:4.48,45:4.56,50:4.65,55:4.73,60:4.82,65:4.91,70:5.03,75:5.16,80:5.29,85:5.47,90:5.66,95:5.90},
    M: {5:3.46,10:3.70,15:3.89,20:4.01,25:4.12,30:4.24,35:4.33,40:4.42,45:4.52,50:4.58,55:4.69,60:4.78,65:4.89,70:5.01,75:5.12,80:5.30,85:5.51,90:5.77,95:5.94},
    F: {5:3.61,10:3.81,15:3.98,20:4.11,25:4.22,30:4.33,35:4.41,40:4.50,45:4.58,50:4.67,55:4.75,60:4.84,65:4.92,70:5.04,75:5.16,80:5.29,85:5.45,90:5.63,95:5.89}
  }
};

// ──────────────────────────────────────────────────────────────
// Interpolação linear: dado EB, retorna percentil estimado
// ──────────────────────────────────────────────────────────────
function ebParaPercentil(sigla, eb, sexo) {
  const sexKey = (sexo === 'Masculino') ? 'M' : (sexo === 'Feminino') ? 'F' : 'G';
  const tabela = BFP_NORMAS[sigla]?.[sexKey];
  if (!tabela || eb === null || isNaN(eb)) return null;

  const pontos = Object.entries(tabela)
    .map(([p, e]) => [parseFloat(p), parseFloat(e)])
    .sort((a, b) => a[1] - b[1]);

  if (eb <= pontos[0][1]) return pontos[0][0];
  if (eb >= pontos[pontos.length - 1][1]) return pontos[pontos.length - 1][0];

  for (let i = 0; i < pontos.length - 1; i++) {
    const [p1, e1] = pontos[i];
    const [p2, e2] = pontos[i + 1];
    if (eb >= e1 && eb <= e2) {
      const frac = (eb - e1) / (e2 - e1);
      return Math.round(p1 + frac * (p2 - p1));
    }
  }
  return null;
}

function getClassificacao(perc){
  if (perc === null || isNaN(perc)) return '—';
  if (perc <= 14) return 'Muito Baixo';
  if (perc <= 29) return 'Baixo';
  if (perc <= 70) return 'Médio';
  if (perc <= 85) return 'Alto';
  return 'Muito Alto';
}

function getClassColor(cls){
  const mapa = {
    'Muito Baixo':'#e03a2a',
    'Baixo':'#e07030',
    'Médio':'#8ba4be',
    'Alto':'#0a9e8c',
    'Muito Alto':'#0cc5b0',
    '—':'#4d6a84'
  };
  return mapa[cls] || '#8ba4be';
}

function getSexo() {
  return document.getElementById('sexo')?.value || '';
}

function getRespostaItem(item){
  const el = document.querySelector(`input[name="item-${item}"]:checked`);
  if (!el) return null;
  const v = parseFloat(el.value);
  return isNaN(v) ? null : v;
}

function calcularFaceta(sigla){
  const dados = FACETAS[sigla];
  if (!dados) return;

  const itens = dados.itens || [];
  const invertidos = dados.invertidos || [];

  let pos = 0;
  let neg = 0;
  let posCount = 0;
  let negCount = 0;

  itens.forEach((item) => {
    const v = getRespostaItem(item);
    if (v === null || v < 1 || v > 7) return;

    if (invertidos.includes(item)) {
      neg += v;
      negCount++;
    } else {
      pos += v;
      posCount++;
    }
  });

  let eb = null;
  const total = posCount + negCount;

  if (total > 0) {
    if (negCount > 0) {
      eb = (pos + (8 * negCount - neg)) / total;
    } else {
      eb = pos / total;
    }
    eb = Math.round(eb * 100) / 100;
  }

  const ebEl    = document.getElementById('eb-'    + sigla);
  const percEl  = document.getElementById('perc-'  + sigla);
  const classEl = document.getElementById('class-' + sigla);

  if (ebEl) ebEl.textContent = eb !== null ? eb.toFixed(2) : '—';

  // Lookup automático de percentil quando EB é calculado
  const sexo = getSexo();
  let percVal = NaN;

  if (eb !== null && sexo) {
    const autoPerc = ebParaPercentil(sigla, eb, sexo);
    if (autoPerc !== null) {
      if (percEl) {
        percEl.value = autoPerc;
        percEl.title = 'Percentil calculado automaticamente das tabelas normativas BFP';
      }
      percVal = autoPerc;
    }
  } else if (percEl) {
    percVal = parseFloat(percEl.value);
  }

  const cls = getClassificacao(!isNaN(percVal) ? percVal : null);

  if (classEl) {
    classEl.textContent = cls;
    classEl.style.color = getClassColor(cls);
  }
}

function atualizarFatores(){
  const mapa = {
    N: ['N1','N2','N3','N4'],
    E: ['E1','E2','E3','E4'],
    S: ['S1','S2','S3'],
    R: ['R1','R2','R3'],
    A: ['A1','A2','A3']
  };

  Object.keys(mapa).forEach((fator) => {
    let soma = 0;
    let qtd = 0;
    const classes = [];

    mapa[fator].forEach((sigla) => {
      const ebText = document.getElementById('eb-' + sigla)?.textContent || '';
      const eb = parseFloat(ebText);
      if (!isNaN(eb)) {
        soma += eb;
        qtd++;
      }

      const cls = document.getElementById('class-' + sigla)?.textContent || '—';
      if (cls !== '—') classes.push(cls);
    });

    const ebFinal = qtd > 0 ? (soma / qtd) : null;
    document.getElementById('fator-eb-' + fator).textContent = ebFinal !== null ? ebFinal.toFixed(2) : '—';

    // Percentil automático do fator geral
    if (ebFinal !== null) {
      const sexo = getSexo();
      const autoPerc = sexo ? ebParaPercentil(fator, ebFinal, sexo) : null;
      const cls = getClassificacao(autoPerc);
      const el = document.getElementById('fator-class-' + fator);
      if (el) {
        el.textContent = autoPerc !== null ? cls + ' (' + autoPerc + ')' : (classes.length > 0 ? classes[0] : '—');
        el.style.color = getClassColor(cls);
      }
    } else if (classes.length > 0) {
      const freq = {};
      classes.forEach(c => freq[c] = (freq[c] || 0) + 1);
      const modo = Object.entries(freq).sort((a,b) => b[1] - a[1])[0][0];
      const el = document.getElementById('fator-class-' + fator);
      if (el) {
        el.textContent = modo;
        el.style.color = getClassColor(modo);
      }
    } else {
      const el = document.getElementById('fator-class-' + fator);
      if (el) { el.textContent = '—'; el.style.color = ''; }
    }
  });
}

function recalcularTudo(){
  Object.keys(FACETAS).forEach(sigla => calcularFaceta(sigla));
  atualizarFatores();
  atualizarProgresso();
}

function atualizarProgresso(){
  let respondidos = 0;
  for (let i = 1; i <= 126; i++) {
    if (document.querySelector(`input[name="item-${i}"]:checked`)) {
      respondidos++;
    }
  }

  const total = 126;
  const pct = (respondidos / total) * 100;

  document.getElementById('progressFill').style.width = pct.toFixed(2) + '%';
  document.getElementById('progressTxt').textContent = respondidos + ' / ' + total + ' respondidos';
}

function aplicarFiltros(){
  const txt = (document.getElementById('filtroItens').value || '').trim().toLowerCase();
  const fator = document.getElementById('filtroFator').value;
  const inv = document.getElementById('filtroInvertidos').value;
  const pend = document.getElementById('filtroPendentes').value;

  document.querySelectorAll('.item-card').forEach((card) => {
    const item = String(card.dataset.item || '').toLowerCase();
    const faceta = String(card.dataset.faceta || '').toLowerCase();
    const fatorRow = String(card.dataset.fator || '');
    const invertido = String(card.dataset.invertido || '');
    const numero = parseInt(card.dataset.item || '0', 10);
    const respondido = !!document.querySelector(`input[name="item-${numero}"]:checked`);

    let ok = true;

    if (txt) {
      ok = item.includes(txt) || faceta.includes(txt);
    }

    if (ok && fator) {
      ok = fatorRow === fator;
    }

    if (ok && inv !== '') {
      ok = invertido === inv;
    }

    if (ok && pend === '1') {
      ok = !respondido;
    }

    if (ok && pend === '0') {
      ok = respondido;
    }

    card.style.display = ok ? '' : 'none';
  });
}

function limparTudo(){
  if (!confirm('Limpar todos os dados preenchidos?')) return;

  ['nome','idade','sexo','escolaridade','ocupacao','observacoes','filtroItens','filtroFator','filtroInvertidos','filtroPendentes'].forEach((id) => {
    const el = document.getElementById(id);
    if (el) el.value = '';
  });

  document.querySelectorAll('.item-radio').forEach(el => {
    el.checked = false;
  });

  document.querySelectorAll('input[id^="perc-"]').forEach(el => el.value = '');

  document.querySelectorAll('[id^="eb-"]').forEach(el => el.textContent = '—');
  document.querySelectorAll('[id^="class-"]').forEach(el => {
    el.textContent = '—';
    el.style.color = '';
  });
  document.querySelectorAll('[id^="fator-eb-"]').forEach(el => el.textContent = '—');
  document.querySelectorAll('[id^="fator-class-"]').forEach(el => {
    el.textContent = '—';
    el.style.color = '';
  });

  document.querySelectorAll('.item-card').forEach(card => card.style.display = '');

  document.getElementById('resultContent').innerHTML = `
    <div class="result-empty">
      <div class="result-empty-icon">🧩</div>
      <div class="result-empty-title">Aguardando dados</div>
      <div class="result-empty-sub">Preencha os itens, confira os escores por faceta e clique em "Interpretar com IA".</div>
    </div>
  `;

  const errEl = document.getElementById('form-error');
  errEl.style.display = 'none';
  errEl.textContent = '';

  atualizarProgresso();
}

function setLoading(on){
  const btn = document.getElementById('btnSend');
  btn.disabled = on;
  document.getElementById('btn-icon').textContent = on ? '⏳' : '🧠';
  document.getElementById('btn-txt').textContent = on ? 'Processando...' : 'Interpretar com IA';

  if (on) {
    document.getElementById('resultContent').innerHTML = `
      <div class="loading">
        <div class="spinner"></div>
        <div class="loading-txt">Analisando perfil de personalidade...</div>
        <div class="loading-sub">BFP · OpenAI · interpretação em andamento</div>
      </div>
    `;
  }
}

function escHtml(t){
  return String(t)
    .replace(/&/g,'&amp;')
    .replace(/</g,'&lt;')
    .replace(/>/g,'&gt;')
    .replace(/"/g,'&quot;');
}

function parseMarkdownBasic(txt){
  let h = escHtml(txt);
  h = h.replace(/\*\*(.*?)\*\*/g,'<strong>$1</strong>');
  h = h.replace(/\n\n/g,'<br><br>').replace(/\n/g,'<br>');
  h = h.replace(/<br>- /g,'<br>• ');
  if (h.startsWith('- ')) h = '• ' + h.substring(2);
  return h;
}

function parseResult(text){
  const blocks = [];
  const lines  = String(text).split('\n');
  let cur = null;

  for (const line of lines) {
    const m = line.match(/^(?:#{1,4}\s+|\*\*(?:ANÁLISE|SÍNTESE|CONSIDERAÇÕES|FATOR|CONCLUSÃO))[^*:]*(?::|\*\*|$)/i);
    let potentialTitle = m ? line.replace(/#/g,'').replace(/\*/g,'').trim() : null;

    if (potentialTitle) {
      if (cur) blocks.push(cur);
      cur = { title: potentialTitle, lines: [] };
    } else {
      if (!cur) cur = { title: 'Análise BFP', lines: [] };
      cur.lines.push(line);
    }
  }

  if (cur) blocks.push(cur);
  return blocks.filter(b => b.lines.join('').trim().length > 0);
}

function renderResult(nomeExam, text){
  const blocks = parseResult(text);

  let html = `
    <div class="result-meta">
      <div class="result-meta-tag">Examinando: <span>${escHtml(nomeExam || '—')}</span></div>
      <div class="badge-interp">BFP · GPT</div>
    </div>
    <div class="sections">
  `;

  blocks.forEach((b, i) => {
    const id = 'sec' + i;
    const isSynthesis = /síntese|conclusão|considerações/i.test(b.title);
    const open = i === 0 || isSynthesis;

    html += `
      <div class="sec${open ? ' open' : ''}" id="${id}">
        <div class="sec-hdr${open ? ' active' : ''}" onclick="toggleSec('${id}')">
          <div class="sec-hdr-left">
            <div class="sec-num ${isSynthesis ? 'syn' : ''}">${String(i + 1).padStart(2, '0')}</div>
            <div class="sec-title">${escHtml(b.title)}</div>
          </div>
          <div class="sec-chevron">▼</div>
        </div>
        <div class="sec-body">${parseMarkdownBasic(b.lines.join('\n').trim())}</div>
      </div>
    `;
  });

  html += `
    </div>
    <div class="aviso">
      <strong>⚠ Aviso clínico:</strong> Esta interpretação é gerada por IA com base nos escores informados. É de uso auxiliar e não substitui a análise técnica do psicólogo responsável.
    </div>
  `;

  document.getElementById('resultContent').innerHTML = html;
}

function toggleSec(id){
  const sec = document.getElementById(id);
  const isOpen = sec.classList.contains('open');
  sec.classList.toggle('open', !isOpen);
  sec.querySelector('.sec-hdr').classList.toggle('active', !isOpen);
}

async function interpretar(){
  const errEl = document.getElementById('form-error');
  errEl.style.display = 'none';
  errEl.textContent = '';

  const nome = document.getElementById('nome').value.trim();
  const idade = document.getElementById('idade').value.trim();
  const sexo = document.getElementById('sexo').value;
  const escolaridade = document.getElementById('escolaridade').value;
  const ocupacao = document.getElementById('ocupacao').value.trim();
  const observacoes = document.getElementById('observacoes').value.trim();

  const fatoresPayload = {
    N: { eb:null, percentil:null, classificacao:'Neuroticismo', facetas:[] },
    E: { eb:null, percentil:null, classificacao:'Extroversão', facetas:[] },
    S: { eb:null, percentil:null, classificacao:'Socialização', facetas:[] },
    R: { eb:null, percentil:null, classificacao:'Realização', facetas:[] },
    A: { eb:null, percentil:null, classificacao:'Abertura', facetas:[] }
  };

  let algumDado = false;
  const fatorAcumulado = { N:[], E:[], S:[], R:[], A:[] };

  Object.entries(FACETAS).forEach(([sigla, dados]) => {
    const ebText = document.getElementById('eb-' + sigla)?.textContent || '';
    const eb = parseFloat(ebText);

    const percVal = parseFloat(document.getElementById('perc-' + sigla)?.value || '');
    const cls = document.getElementById('class-' + sigla)?.textContent || '—';

    if (!isNaN(eb)) {
      algumDado = true;
      fatorAcumulado[dados.fator].push(eb);
    }

    fatoresPayload[dados.fator].facetas.push({
      sigla: sigla,
      nome: dados.nome,
      eb: isNaN(eb) ? null : eb,
      percentil: isNaN(percVal) ? null : percVal,
      classificacao: cls
    });
  });

  Object.keys(fatorAcumulado).forEach((f) => {
    if (fatorAcumulado[f].length > 0) {
      const media = fatorAcumulado[f].reduce((a,b) => a+b, 0) / fatorAcumulado[f].length;
      fatoresPayload[f].eb = Math.round(media * 100) / 100;

      // Percentil do fator geral via tabelas normativas
      if (sexo) {
        const autoPerc = ebParaPercentil(f, fatoresPayload[f].eb, sexo);
        if (autoPerc !== null) {
          fatoresPayload[f].percentil = autoPerc;
          fatoresPayload[f].classificacao = getClassificacao(autoPerc);
        }
      }
    }
  });

  if (!algumDado) {
    errEl.textContent = 'Preencha ao menos alguns itens antes de interpretar.';
    errEl.style.display = 'block';
    return;
  }

  setLoading(true);

  try {
    const res = await fetch('bfp_ai.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        nome,
        idade,
        sexo,
        escolaridade,
        ocupacao,
        observacoes,
        fatores: fatoresPayload
      })
    });

    const data = await res.json();

    if (data.erro) {
      document.getElementById('resultContent').innerHTML = `<div class="error-box">⚠ ${escHtml(data.erro)}</div>`;
    } else {
      renderResult(nome, data.interpretacao || '');
    }
  } catch (e) {
    document.getElementById('resultContent').innerHTML = `<div class="error-box">⚠ Erro de conexão com o servidor. Tente novamente.</div>`;
  } finally {
    setLoading(false);
  }
}

document.querySelectorAll('.item-radio').forEach((el) => {
  el.addEventListener('change', () => {
    const sigla = el.dataset.faceta;
    if (sigla) calcularFaceta(sigla);
    atualizarFatores();
    atualizarProgresso();
    aplicarFiltros();
  });
});

document.querySelectorAll('input[id^="perc-"]').forEach((el) => {
  el.addEventListener('input', () => {
    const sigla = el.id.replace('perc-', '');
    calcularFaceta(sigla);
    atualizarFatores();
  });
});

// Quando o sexo muda, recalcular todos os percentis automaticamente
document.getElementById('sexo').addEventListener('change', () => {
  recalcularTudo();
});

document.getElementById('filtroItens').addEventListener('input', aplicarFiltros);
document.getElementById('filtroFator').addEventListener('change', aplicarFiltros);
document.getElementById('filtroInvertidos').addEventListener('change', aplicarFiltros);
document.getElementById('filtroPendentes').addEventListener('change', aplicarFiltros);

document.addEventListener('DOMContentLoaded', () => {
  recalcularTudo();
});
</script>
</body>
</html>
