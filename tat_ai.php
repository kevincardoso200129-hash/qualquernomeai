<?php
session_set_cookie_params(['lifetime'=>86400,'path'=>'/','secure'=>true,'httponly'=>true,'samesite'=>'Strict']);
session_name('kcs_sess');
session_start();
header('Content-Type: application/json');

if (empty($_SESSION['uid'])) {
    http_response_code(401);
    echo json_encode(['erro' => 'Não autorizado']);
    exit;
}

require_once 'config.php';

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data || empty($data['pranchas']) || !is_array($data['pranchas'])) {
    http_response_code(400);
    echo json_encode(['erro' => 'Dados inválidos. Deve conter ao menos uma prancha transcrita.']);
    exit;
}

if (empty(OPENAI_KEY) || OPENAI_KEY === 'SUA_CHAVE_AQUI') {
    http_response_code(500);
    echo json_encode(['erro' => 'Chave da API OpenAI não configurada no servidor (config.php)']);
    exit;
}

$sexo = $data['sexo'] ?? '—';
$idade = $data['idade'] ?? '—';
$pranchas = $data['pranchas']; // Array de objetos {titulo, latencia, tempo, pausas, historia}

$prompt = "Você é um psicólogo clínico especialista na aplicação e interpretação do Teste de Apercepção Temática (TAT) de Murray.\n";
$prompt .= "O paciente (Sexo: $sexo, Idade: $idade) respondeu a " . count($pranchas) . " pranchas durante a sessão.\n\n";

$prompt .= "Aqui estão as respostas transcritas para cada prancha:\n";
$prompt .= "=================================================\n";

foreach ($pranchas as $idx => $p) {
    $num = $idx + 1;
    $titulo = $p['titulo'] ?: "Prancha não identificada";
    $prompt .= "PRANCHA $num: $titulo\n";
    $prompt .= "- Tempo de Latência: " . ($p['latencia'] ?: "Não informado") . "\n";
    $prompt .= "- Tempo Total: " . ($p['tempo'] ?: "Não informado") . "\n";
    $prompt .= "- Pausas e Comportamentos: " . ($p['pausas'] ?: "Nada digno de nota") . "\n";
    $prompt .= "- História (Transição Literal):\n\"" . $p['historia'] . "\"\n";
    $prompt .= "-------------------------------------------------\n";
}

$prompt .= "=================================================\n\n";
$prompt .= "COMO VOCÊ DEVE RESPONDER:\n";
$prompt .= "1. Para CADA prancha enviada, forneça uma análise estruturada (Tema Principal e Tom Emocional, Herói/Identificação, Necessidades/Pressões, Desfecho).\n";
$prompt .= "2. Após analisar todas as pranchas, forneça uma 'SÍNTESE INTEGRATIVA E CONCLUSÃO GERAL', unindo os padrões de personalidade e conflitos observados em todas as histórias criadas pelo sujeito.\n";
$prompt .= "Formate sua resposta usando marcações Markdown limpas (## Título, **Negrito**), com parágrafos claros.\n";

$ch = curl_init('https://api.openai.com/v1/chat/completions');
$payload = json_encode([
    'model' => 'gpt-4o', // Modelo mais robusto para análise psicanalítica de múltiplas pranchas
    'messages' => [
        ['role' => 'system', 'content' => 'Você é um clínico experiente em TAT e psicodiagnóstico. Suas análises devem ajudar o psicólogo responsável.'],
        ['role' => 'user', 'content' => $prompt]
    ],
    'temperature' => 0.7
]);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . OPENAI_KEY
]);

$res = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($status !== 200 || !$res) {
    http_response_code(502);
    echo json_encode(['erro' => 'Erro ao comunicar com a OpenAI. Status: ' . $status]);
    exit;
}

$resDecoded = json_decode($res, true);
$conclusao = $resDecoded['choices'][0]['message']['content'] ?? null;

if (!$conclusao) {
    http_response_code(500);
    echo json_encode(['erro' => 'Resposta nula da API da OpenAI.']);
    exit;
}

echo json_encode(['interpretacao' => $conclusao]);
