<?php
// ════════════════════════════════════════
// ravlt_ai.php — Interpretação RAVLT via Anthropic Claude
// ════════════════════════════════════════
require_once 'config.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

session_set_cookie_params(['lifetime'=>SESSION_LIFETIME,'path'=>'/','secure'=>true,'httponly'=>true,'samesite'=>'Strict']);
session_name('kcs_sess');
session_start();
if (empty($_SESSION['uid']) || time() >= ($_SESSION['expires'] ?? 0)) {
    jsonOut(['erro' => 'Sessão expirada.'], 401);
}
if (!defined('ANTHROPIC_KEY') || strpos(ANTHROPIC_KEY, 'COLE') !== false || strlen(ANTHROPIC_KEY) < 20) {
    jsonOut(['erro' => 'ANTHROPIC_KEY não configurada no config.php'], 503);
}

$body = json_decode(file_get_contents('php://input'), true);
if (!$body) jsonOut(['erro' => 'Dados inválidos.'], 400);

$pac    = $body['pac']      ?? [];
$sc     = $body['scores']   ?? [];
$ageGrp = $body['ageGroup'] ?? null;

$nome   = htmlspecialchars($pac['nome']  ?? '—');
$idade  = htmlspecialchars($pac['idade'] ?? '—');
$sexo   = htmlspecialchars($pac['sexo']  ?? '—');
$esc    = htmlspecialchars($pac['esc']   ?? '—');
$obs    = htmlspecialchars($pac['obs']   ?? '—');

function fmt(?float $v): string {
    if ($v === null) return '—';
    return number_format($v, 2, '.', '');
}

$systemPrompt = <<<PROMPT
Você é um neuropsicólogo clínico experiente especialista em avaliação de memória, interpretando resultados do RAVLT (Teste de Aprendizagem Auditivo-Verbal de Rey, Rey 1964; normas brasileiras: Paula & Malloy-Diniz).

## FUNDAMENTOS DO RAVLT

**O que avalia:** memória auditivo-verbal, aprendizagem verbal, memória imediata (A1-A5), susceptibilidade a interferências, retenção após interferência (A6), memória de longo prazo (A7), reconhecimento, primazia, recência, perseveração, intrusão.

**Estrutura:**
- A1-A5: 5 tentativas de evocação da Lista A (15 palavras). Espera-se curva ascendente.
- B1: Evocação da Lista de interferência B (1 tentativa) — avalia memória de curto prazo e resistência à interferência proativa.
- A6: Evocação imediata pós-interferência da Lista A (sem releitura) — índice de interferência retroativa.
- A7: Evocação tardia da Lista A após 20-30 min — avalia consolidação/estocagem.
- Reconhecimento: Lista A corretamente identificada entre 50 palavras (hits - falsos positivos).

**Índices derivados:**
- **Escore Total (ΣA1-A5):** capacidade geral de aprendizagem verbal. Quanto maior, melhor.
- **Interferência Retroativa (A6/A5):** razão entre evocação pós-B e melhor desempenho. Próximo a 1,00 = normal; muito abaixo = alta interferência retroativa (sensível a Alzheimer).
- **Interferência Proativa (B1/A1):** razão entre evocação da Lista B e 1ª evocação da Lista A. Próximo a 1,00 = normal; abaixo de 1,00 = A interferiu na aprendizagem de B (distúrbios frontais).
- **Velocidade de Esquecimento (A7/A6):** razão entre evocação tardia e imediata pós-interferência. Próximo a 1,00 = retenção normal; abaixo = esquecimento acelerado.
- **Reconhecimento (líquido):** acertos menos falsos positivos. Negativo ou muito baixo = dificuldade de reconhecimento e/ou tendência à confabulação.

**Padrões clínicos comuns:**
- Doença de Alzheimer: déficit em A1-A5 (curva plana), alta interferência retroativa (A6/A5 baixo), baixo A7, reconhecimento comprometido.
- Lesão frontal: interferência proativa elevada (B1/A1 baixo), perseveração, intrusões.
- Depressão: desempenho reduzido em A1, melhora progressiva nas tentativas (efeito de esforço).
- Déficit de estocagem vs. recuperação: se A7 baixo mas reconhecimento preservado → déficit de recuperação; se ambos baixos → déficit de estocagem.
- Curva ascendente normal: ganho progressivo de A1 a A5, com manutenção em A6 e A7.
- Efeito de primazia/recência: palavras iniciais e finais da lista tendem a ser melhor lembradas.

## FORMATO DA RESPOSTA
Organize em seções com cabeçalhos ##:
## Curva de Aprendizagem
## Interferência e Retenção
## Reconhecimento
## Padrão Neuropsicológico
## Síntese Clínica (1 parágrafo formal para laudo)

Na Síntese Clínica: linguagem formal, impessoal, terceira pessoa. Mencione o desempenho geral, os índices derivados, a comparação ao grupo normativo (se disponível) e as hipóteses clínicas. NÃO faça diagnósticos — descreva o perfil mnemônico.
PROMPT;

$a1=intval($sc['a1']??0); $a2=intval($sc['a2']??0); $a3=intval($sc['a3']??0);
$a4=intval($sc['a4']??0); $a5=intval($sc['a5']??0); $b1=intval($sc['b1']??0);
$a6=intval($sc['a6']??0); $a7=intval($sc['a7']??0); $et=intval($sc['et']??0);
$itr=$sc['itr']??null; $itp=$sc['itp']??null; $ve=$sc['ve']??null;
$rec=intval($sc['rec']??0); $hits=intval($sc['hits']??0); $fa=intval($sc['fa']??0);

$normInfo = $ageGrp ? "Grupo normativo: {$ageGrp} anos (normas brasileiras Paula & Malloy-Diniz, N=1.458)" : "Grupo normativo não disponível (data de nascimento não informada)";

$userMsg = "DADOS DO PACIENTE:\n"
    . "Sexo: {$sexo} | Idade: {$idade} | Escolaridade: {$esc}\n"
    . "Queixa/contexto: {$obs}\n"
    . "{$normInfo}\n\n"
    . "RESULTADOS DO RAVLT:\n"
    . "Curva de aprendizagem: A1={$a1}, A2={$a2}, A3={$a3}, A4={$a4}, A5={$a5}\n"
    . "Escore Total (ΣA1-A5): {$et}\n"
    . "Lista B (interferência): B1={$b1}\n"
    . "Evocação pós-interferência: A6={$a6}\n"
    . "Evocação tardia (20-30 min): A7={$a7}\n\n"
    . "ÍNDICES DERIVADOS:\n"
    . "Interferência Retroativa (A6/A5): " . fmt($itr) . " (referência ≈ 1,00)\n"
    . "Interferência Proativa (B1/A1): " . fmt($itp) . " (referência ≈ 1,00)\n"
    . "Velocidade de Esquecimento (A7/A6): " . fmt($ve) . " (referência ≈ 1,00)\n\n"
    . "RECONHECIMENTO:\n"
    . "Acertos (Lista A): {$hits}/15 | Falsos Positivos: {$fa} | Score líquido: {$rec}\n\n"
    . "---\nInterprete estes resultados conforme as instruções do sistema.";

$payload = json_encode([
    'model'   => 'claude-sonnet-4-5',
    'max_tokens' => 1800,
    'system'  => $systemPrompt,
    'messages'=> [['role'=>'user','content'=>$userMsg]]
], JSON_UNESCAPED_UNICODE);

$ch = curl_init('https://api.anthropic.com/v1/messages');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $payload,
    CURLOPT_TIMEOUT        => 60,
    CURLOPT_HTTPHEADER     => [
        'Content-Type: application/json',
        'x-api-key: ' . ANTHROPIC_KEY,
        'anthropic-version: 2023-06-01',
    ],
]);

$res  = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($code !== 200 || !$res) jsonOut(['erro'=>"Erro na API Anthropic (HTTP {$code})."], 502);

$data = json_decode($res, true);
$text = $data['content'][0]['text'] ?? null;
if (!$text) jsonOut(['erro'=>'Resposta inválida da API.'], 502);

jsonOut(['interpretacao' => trim($text)]);
