<?php
require_once 'config.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if (!function_exists('jsonOut')) {
    function jsonOut($data, $status = 200) {
        http_response_code($status);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}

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
    jsonOut(['erro' => 'Sessão expirada.'], 401);
}

if (!defined('OPENAI_KEY') || empty(OPENAI_KEY)) {
    jsonOut(['erro' => 'Chave da API OpenAI não configurada.'], 503);
}

$body = json_decode(file_get_contents('php://input'), true);
if (!$body) {
    jsonOut(['erro' => 'Dados inválidos.'], 400);
}

$nome      = htmlspecialchars($body['nome'] ?? 'Avaliado');
$sexo      = htmlspecialchars($body['sexo'] ?? '');
$idade     = htmlspecialchars($body['idade'] ?? '');
$form      = htmlspecialchars($body['form'] ?? 'Vineland-3');
$ccaSS     = intval($body['ccaSS'] ?? 0);
$ccaPct    = htmlspecialchars($body['ccaPct'] ?? '—');
$domScores = $body['domScores'] ?? [];
$subScores = $body['subScores'] ?? [];
$pcA       = intval($body['pcA'] ?? 0);
$pcB       = intval($body['pcB'] ?? 0);
$pcC       = intval($body['pcC'] ?? 0);
$crits     = $body['crits'] ?? [];

function classifSS($ss) {
    if ($ss >= 130) return 'Muito Superior';
    if ($ss >= 120) return 'Superior';
    if ($ss >= 110) return 'Acima da Média';
    if ($ss >= 90)  return 'Médio';
    if ($ss >= 80)  return 'Abaixo da Média';
    if ($ss >= 70)  return 'Limítrofe';
    return 'Muito Baixo / Déficit Significativo';
}

$domNomes = [
    'COM'  => 'Comunicação',
    'AVD'  => 'Atividades de Vida Diária',
    'SOC'  => 'Socialização',
    'HMOT' => 'Habilidades Motoras'
];

$domTexto = '';
foreach ($domScores as $dom => $info) {
    $ss  = $info['ss'] ?? '—';
    $pct = $info['p'] ?? ($info['pct'] ?? '—');
    $cl  = is_numeric($ss) ? classifSS((int)$ss) : '—';
    $nomeDom = $domNomes[$dom] ?? $dom;
    $domTexto .= "- {$nomeDom}: SS={$ss} ({$cl}, percentil {$pct})\n";
}

$subTexto = '';
foreach ($subScores as $sub => $info) {
    $sv = $info['v'] ?? '—';
    $ie = $info['ie'] ?? '—';
    $subTexto .= "- {$sub}: v-escala={$sv}, IE={$ie}\n";
}

$compTexto = "Internalizante (A): {$pcA}; Externalizante (B): {$pcB}; Itens críticos (C): {$pcC}";
if (!empty($crits)) {
    $nums = [];
    foreach ($crits as $c) {
        if (isset($c['n'])) $nums[] = $c['n'];
    }
    if ($nums) {
        $compTexto .= ". Itens críticos assinalados: " . implode(', ', $nums);
    }
}

$prompt = "Você é um neuropsicólogo clínico experiente.

Com base nos resultados abaixo da Vineland-3, escreva uma conclusão técnica em português do Brasil, com 2 a 3 parágrafos, linguagem formal, clínica e própria para laudo.

Dados:
Nome: {$nome}
Sexo: {$sexo}
Idade: {$idade}
Formulário: {$form}

CCA: {$ccaSS} (" . classifSS($ccaSS) . "), percentil {$ccaPct}

Domínios:
{$domTexto}

Subdomínios:
{$subTexto}

Comportamento desadaptativo:
{$compTexto}

Instruções obrigatórias:
- Fazer síntese técnica do funcionamento adaptativo geral.
- Apontar fragilidades e também potencialidades relativas.
- Indicar em quais domínios e/ou subdomínios o avaliado apresentou melhor desenvolvimento relativo.
- Indicar em quais domínios e/ou subdomínios o avaliado apresentou pior desenvolvimento relativo.
- Mesmo quando o desempenho global for baixo, destacar as áreas comparativamente mais preservadas.
- Comparar internamente os resultados e explicitar a área de melhor desempenho relativo e a de maior prejuízo.
- Mencionar comportamento desadaptativo quando relevante.
- Não fechar diagnóstico.
- Não usar tópicos ou listas.
- Escrever em tom técnico, equilibrado e clínico, evitando focar apenas em aspectos negativos.";

$payload = json_encode([
    'model' => 'gpt-4o-mini',
    'messages' => [
        [
            'role' => 'system',
            'content' => 'Você é um neuropsicólogo clínico experiente, especialista em avaliação adaptativa e redação técnica para laudos. Sua escrita deve ser equilibrada, apontando fragilidades e também áreas relativamente mais desenvolvidas ou preservadas.'
        ],
        [
            'role' => 'user',
            'content' => $prompt
        ]
    ],
    'max_tokens' => 900
], JSON_UNESCAPED_UNICODE);

if (!function_exists('curl_init')) {
    jsonOut(['erro' => 'cURL não está habilitado no servidor.'], 500);
}

$ch = curl_init('https://api.openai.com/v1/chat/completions');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_TIMEOUT => 45,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . OPENAI_KEY
    ]
]);

$res = curl_exec($ch);

if ($res === false) {
    $curlErr = curl_error($ch);
    curl_close($ch);
    jsonOut([
        'erro' => 'Falha de comunicação com a OpenAI.',
        'detalhe' => $curlErr
    ], 500);
}

$http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$data = json_decode($res, true);

if ($http !== 200) {
    jsonOut([
        'erro' => 'Erro da OpenAI.',
        'http' => $http,
        'resposta' => $data ? $data : $res
    ], 500);
}

$parecer = trim($data['choices'][0]['message']['content'] ?? '');
if ($parecer === '') {
    jsonOut([
        'erro' => 'A OpenAI respondeu sem conteúdo.',
        'resposta' => $data
    ], 500);
}

jsonOut([
    'ok' => true,
    'parecer' => $parecer
]);