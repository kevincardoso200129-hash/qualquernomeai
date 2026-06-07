<?php
// ════════════════════════════════════════
// bfp_ai.php — Endpoint IA para interpretação da BFP
// ════════════════════════════════════════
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

if (!$data || empty($data['fatores'])) {
    http_response_code(400);
    echo json_encode(['erro' => 'Dados inválidos. Fatores não enviados.']);
    exit;
}

if (empty(OPENAI_KEY) || OPENAI_KEY === 'SUA_CHAVE_AQUI') {
    http_response_code(500);
    echo json_encode(['erro' => 'Chave da API OpenAI não configurada no servidor (config.php)']);
    exit;
}

$nome     = $data['nome']        ?? '—';
$idade    = $data['idade']       ?? '—';
$sexo     = $data['sexo']        ?? '—';
$ocup     = $data['ocupacao']    ?? '—';
$escola   = $data['escolaridade']?? '—';
$fatores  = $data['fatores'];    // { N, E, S, R, A } com facetas e escores brutos + percentis + classificação
$obs      = $data['observacoes'] ?? '';

// Monta o resumo estruturado para o prompt
function fatorBloco(string $sigla, string $nome, array $info): string {
    $r  = "## $sigla — $nome\n";
    $r .= "  Escore Bruto: {$info['eb']} | Percentil: {$info['percentil']} | Classificação: {$info['classificacao']}\n";
    foreach ($info['facetas'] as $fac) {
        $r .= "  • {$fac['nome']}: EB={$fac['eb']} | %={$fac['percentil']} | {$fac['classificacao']}\n";
    }
    return $r;
}

$blocos = '';
$nomes_fatores = [
    'N' => 'Neuroticismo',
    'E' => 'Extroversão',
    'S' => 'Socialização',
    'R' => 'Realização',
    'A' => 'Abertura',
];
foreach ($nomes_fatores as $sig => $nome_f) {
    if (!empty($fatores[$sig])) {
        $blocos .= fatorBloco($sig, $nome_f, $fatores[$sig]) . "\n";
    }
}

$prompt  = "Você é um psicólogo clínico especialista na interpretação da Bateria Fatorial de Personalidade (BFP) de Nunes, Hutz e Nunes, baseada no Modelo dos Cinco Grandes Fatores de Personalidade (MCGFP).\n\n";
$prompt .= "Dados do examinando:\n";
$prompt .= "- Nome: $nome\n";
$prompt .= "- Idade: $idade\n";
$prompt .= "- Sexo: $sexo\n";
$prompt .= "- Ocupação: $ocup\n";
$prompt .= "- Escolaridade: $escola\n\n";
$prompt .= "Resultados obtidos na BFP:\n";
$prompt .= "=================================================\n";
$prompt .= $blocos;
$prompt .= "=================================================\n\n";
if ($obs) {
    $prompt .= "Observações clínicas do aplicador: $obs\n\n";
}
$prompt .= "COMO VOCÊ DEVE RESPONDER:\n";
$prompt .= "1. Apresente uma **Análise por Fator**, comentando cada um dos cinco fatores com suas facetas, destacando os pontos clinicamente relevantes (escores muito altos, muito baixos, inconsistências entre facetas).\n";
$prompt .= "2. Apresente uma **Síntese Integrativa** que una o perfil geral de personalidade, os padrões de interação, pontos fortes e áreas de atenção.\n";
$prompt .= "3. Finalize com **Considerações Clínicas**, apontando hipóteses funcionais, possíveis áreas de acompanhamento e cuidados na interpretação.\n";
$prompt .= "Use Markdown limpo (## Título, **Negrito**, - listas). Seja preciso, clínico e contextualizado ao perfil do examinando.\n";

$ch = curl_init('https://api.openai.com/v1/chat/completions');
$payload = json_encode([
    'model'    => 'gpt-4o',
    'messages' => [
        ['role' => 'system', 'content' => 'Você é um clínico experiente em psicodiagnóstico e interpretação da BFP. Suas análises devem auxiliar o psicólogo responsável, sendo fundamentadas nos dados fornecidos.'],
        ['role' => 'user',   'content' => $prompt],
    ],
    'temperature' => 0.65,
]);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST,           true);
curl_setopt($ch, CURLOPT_POSTFIELDS,     $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . OPENAI_KEY,
]);

$res    = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($status !== 200 || !$res) {
    http_response_code(502);
    echo json_encode(['erro' => 'Erro ao comunicar com a OpenAI. Status: ' . $status]);
    exit;
}

$decoded = json_decode($res, true);
$texto   = $decoded['choices'][0]['message']['content'] ?? null;

if (!$texto) {
    http_response_code(500);
    echo json_encode(['erro' => 'Resposta nula da API da OpenAI.']);
    exit;
}

echo json_encode(['interpretacao' => $texto]);
