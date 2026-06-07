<?php
// pfister_ai.php — interpretação clínica assistida por IA (Pfister)

session_set_cookie_params([
    'lifetime' => 86400,
    'path' => '/',
    'secure' => true,
    'httponly' => true,
    'samesite' => 'Strict'
]);
session_name('kcs_sess');
session_start();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

if (empty($_SESSION['uid'])) {
    http_response_code(401);
    echo json_encode(['erro' => 'Não autorizado']);
    exit;
}

require_once 'config.php';

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data) {
    http_response_code(400);
    echo json_encode(['erro' => 'Dados inválidos']);
    exit;
}

if (empty(OPENAI_KEY) || OPENAI_KEY === 'SUA_CHAVE_AQUI') {
    http_response_code(500);
    echo json_encode(['erro' => 'Chave da API OpenAI não configurada no servidor (config.php)']);
    exit;
}

function campo($arr, $key, $default = '—') {
    $v = $arr[$key] ?? $default;
    if (is_array($v)) {
        return json_encode($v, JSON_UNESCAPED_UNICODE);
    }
    $v = trim((string)$v);
    return $v === '' ? $default : $v;
}

$nome         = campo($data, 'nome', 'Paciente');
$sexo         = campo($data, 'sexo', '—');
$idade        = campo($data, 'idade', '—');
$escolaridade = campo($data, 'escolaridade', '—');
$queixa       = campo($data, 'queixa', '—');

$formula_ca   = campo($data, 'formula_ca', '0');
$formula_cr   = campo($data, 'formula_cr', '0');
$formula_v    = campo($data, 'formula_v', '0');
$formula_aus  = campo($data, 'formula_aus', '0');

$sindromes    = campo($data, 'sindromes', 'Não informadas');
$freq_cores   = campo($data, 'freq_cores', 'Não informado');

$cores_p1     = campo($data, 'cores_p1', 'Não informado');
$cores_p2     = campo($data, 'cores_p2', 'Não informado');
$cores_p3     = campo($data, 'cores_p3', 'Não informado');

$mais_bonita  = campo($data, 'mais_bonita', 'Não informado');
$menos_bonita = campo($data, 'menos_bonita', 'Não informado');

$tempo_p1     = campo($data, 'tempo_p1', 'Não informado');
$tempo_p2     = campo($data, 'tempo_p2', 'Não informado');
$tempo_p3     = campo($data, 'tempo_p3', 'Não informado');

$prompt = <<<PROMPT
Você é um psicólogo clínico experiente em avaliação psicológica e no Teste das Pirâmides Coloridas de Pfister.

Seu papel é produzir uma interpretação clínica auxiliar, em linguagem técnica, clara e útil ao profissional psicólogo responsável, sem fechar diagnóstico nosológico.

Dados do examinando:
- Nome: {$nome}
- Sexo: {$sexo}
- Idade: {$idade}
- Escolaridade: {$escolaridade}
- Queixa/motivo da avaliação: {$queixa}

Resultados do protocolo de Pfister:
- Fórmula CA: {$formula_ca}
- Fórmula CR: {$formula_cr}
- Fórmula V: {$formula_v}
- Fórmula AUS: {$formula_aus}

- Síndromes identificadas: {$sindromes}
- Frequência de cores: {$freq_cores}

Sequência das pirâmides:
- Pirâmide I: {$cores_p1}
- Pirâmide II: {$cores_p2}
- Pirâmide III: {$cores_p3}

Preferências:
- Pirâmide mais bonita: {$mais_bonita}
- Pirâmide menos bonita: {$menos_bonita}

Tempos:
- Pirâmide I: {$tempo_p1}
- Pirâmide II: {$tempo_p2}
- Pirâmide III: {$tempo_p3}

Instruções:
1. Redija de 2 a 4 parágrafos.
2. Comente organização emocional, modulação afetiva, vitalidade, controle interno e possíveis indicadores de estabilidade/instabilidade.
3. Considere a fórmula cromática e as síndromes informadas.
4. Não invente dados ausentes.
5. Não dê diagnóstico fechado.
6. Responda apenas em português do Brasil.
PROMPT;

$payload = json_encode([
    'model' => 'gpt-4o',
    'messages' => [
        [
            'role' => 'system',
            'content' => 'Você é um psicólogo clínico experiente em avaliação psicológica e no Teste das Pirâmides Coloridas de Pfister. Responda em português do Brasil, com linguagem técnica e prudente.'
        ],
        [
            'role' => 'user',
            'content' => $prompt
        ]
    ],
    'temperature' => 0.7
], JSON_UNESCAPED_UNICODE);

$ch = curl_init('https://api.openai.com/v1/chat/completions');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_TIMEOUT, 60);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . OPENAI_KEY
]);

$res = curl_exec($ch);
$curlErr = curl_error($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($res === false) {
    http_response_code(502);
    echo json_encode([
        'erro' => 'Erro CURL ao comunicar com a OpenAI.',
        'detalhe' => $curlErr
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$resDecoded = json_decode($res, true);

if ($status !== 200) {
    http_response_code(502);
    echo json_encode([
        'erro' => 'Erro ao comunicar com a OpenAI.',
        'status' => $status,
        'resposta_bruta' => $resDecoded ?: $res
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$texto = $resDecoded['choices'][0]['message']['content'] ?? null;

if (!$texto) {
    http_response_code(500);
    echo json_encode([
        'erro' => 'Resposta inválida da API da OpenAI.',
        'resposta_bruta' => $resDecoded ?: $res
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode([
    'interpretacao' => trim($texto)
], JSON_UNESCAPED_UNICODE);