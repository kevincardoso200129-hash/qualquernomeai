<?php
ini_set('display_errors', 0);
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

register_shutdown_function(function () {
    $err = error_get_last();
    if ($err !== null) {
        http_response_code(500);
        echo json_encode([
            'erro' => 'FATAL_PHP',
            'detalhe' => $err['message'],
            'arquivo' => $err['file'],
            'linha' => $err['line']
        ], JSON_UNESCAPED_UNICODE);
    }
});

set_error_handler(function ($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

set_exception_handler(function ($e) {
    http_response_code(500);
    echo json_encode([
        'erro' => 'EXCEPTION',
        'detalhe' => $e->getMessage(),
        'arquivo' => $e->getFile(),
        'linha' => $e->getLine()
    ], JSON_UNESCAPED_UNICODE);
    exit;
});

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

if (!function_exists('jsonOut')) {
    function jsonOut($data, $status = 200) {
        http_response_code($status);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}

if (empty($_SESSION['uid']) || time() >= ($_SESSION['expires'] ?? 0)) {
    jsonOut(['erro' => 'Sessão expirada.'], 401);
}

if (!defined('OPENAI_KEY') || empty(OPENAI_KEY)) {
    jsonOut(['erro' => 'OPENAI_KEY não configurada.'], 500);
}

$raw = file_get_contents('php://input');
$body = json_decode($raw, true);

if (!$body || !is_array($body)) {
    jsonOut(['erro' => 'Dados inválidos.', 'raw' => $raw], 400);
}

$nome = isset($body['nome']) ? $body['nome'] : 'Paciente';
$sexo = isset($body['sexo']) ? $body['sexo'] : '';
$idade = isset($body['idade']) ? $body['idade'] : '';
$escolaridade = isset($body['escolaridade']) ? $body['escolaridade'] : '';
$queixa = isset($body['queixa']) ? $body['queixa'] : '';

$bdi_score = isset($body['bdi_score']) ? intval($body['bdi_score']) : 0;
$bdi_nivel = isset($body['bdi_nivel']) ? $body['bdi_nivel'] : '-';

$bai_score = isset($body['bai_score']) ? intval($body['bai_score']) : 0;
$bai_nivel = isset($body['bai_nivel']) ? $body['bai_nivel'] : '-';

$bhs_score = isset($body['bhs_score']) ? intval($body['bhs_score']) : 0;
$bhs_nivel = isset($body['bhs_nivel']) ? $body['bhs_nivel'] : '-';

$identificacao = '';
if ($sexo !== '') {
    $identificacao .= $sexo;
}
if ($idade !== '') {
    $identificacao .= ($identificacao ? ', ' : '') . $idade . ' anos';
}
if ($escolaridade !== '') {
    $identificacao .= ($identificacao ? ', ' : '') . $escolaridade;
}

$prompt = "Você é um psicólogo clínico experiente, especialista em avaliação psicológica.

Elabore uma interpretação clínica breve, técnica e em linguagem de laudo psicológico, em português do Brasil, com 2 a 3 parágrafos, sem listas.

Paciente: " . $nome .
($identificacao ? "\nIdentificação: " . $identificacao : '') .
($queixa ? "\nQueixa principal: " . $queixa : '') . "

Resultados:
- BDI: " . $bdi_score . " pontos (" . $bdi_nivel . ")
- BAI: " . $bai_score . " pontos (" . $bai_nivel . ")
- BHS: " . $bhs_score . " pontos (" . $bhs_nivel . ")

Instruções:
- Integrar os três resultados em uma leitura clínica coerente.
- Não fechar diagnóstico nosológico.
- Se houver desesperança relevante, mencionar necessidade de atenção clínica.
- Finalizar indicando pertinência de aprofundamento clínico e acompanhamento profissional.";

$payload = json_encode([
    'model' => 'gpt-4o-mini',
    'messages' => [
        [
            'role' => 'system',
            'content' => 'Você é um psicólogo clínico especialista em avaliação psicológica. Responda em português do Brasil com linguagem técnica.'
        ],
        [
            'role' => 'user',
            'content' => $prompt
        ]
    ],
    'max_tokens' => 500
], JSON_UNESCAPED_UNICODE);

if ($payload === false) {
    jsonOut(['erro' => 'Falha ao gerar payload JSON.'], 500);
}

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
        'erro' => 'CURL_FALHOU',
        'detalhe' => $curlErr
    ], 500);
}

$http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$data = json_decode($res, true);

if ($http !== 200) {
    jsonOut([
        'erro' => 'OPENAI_HTTP',
        'http' => $http,
        'resposta' => $data ? $data : $res
    ], 500);
}

if (!$data || !isset($data['choices'][0]['message']['content'])) {
    jsonOut([
        'erro' => 'FORMATO_INVALIDO',
        'resposta' => $data ? $data : $res
    ], 500);
}

$texto = trim($data['choices'][0]['message']['content']);

if ($texto === '') {
    jsonOut([
        'erro' => 'SEM_TEXTO',
        'resposta' => $data
    ], 500);
}

jsonOut([
    'interpretacao' => $texto,
    'conclusao' => $texto
]);