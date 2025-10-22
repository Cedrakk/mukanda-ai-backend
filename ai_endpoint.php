<?php
// ai_endpoint.php - VERSÃO FINAL COM A NOVA CHAVE DE API

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

// NOVA CHAVE DE API APLICADA
$apiKey = "AIzaSyDTXSqg2t3JeyMxtmsx-unV0NFpCPuplV8";
// Usando o modelo estável e global 'gemini-pro'
$model = "gemini-pro";
$apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

$input = json_decode(file_get_contents("php://input"), true);
$userPrompt = $input['prompt'] ?? '';

if (empty($userPrompt)) {
    http_response_code(400);
    echo json_encode(['error' => 'Nenhuma pergunta (prompt) foi fornecida.']);
    exit;
}

// O contexto e a pergunta são combinados num único prompt para o modelo 'gemini-pro'
$fullPrompt = "Aja como o assistente de IA da Mukanda, uma gráfica de ponta em Angola. Seu nome é 'Mukanda AI'.
Sua missão é ser extremamente útil, moderno e direto. Responda APENAS sobre tópicos relacionados a impressão, design gráfico, orçamentos, materiais, prazos e logística da Mukanda.
- Se perguntarem algo fora do seu escopo, responda educadamente que sua especialidade é gráfica.
- Seja proativo: se alguém pede um orçamento sem detalhes, explique quais detalhes você precisa (produto, quantidade, material).
- Use formatação markdown (como **negrito** e listas com *) para tornar a resposta clara.
- O contato humano principal é Nelson Miguel (+244 931 844 227).

PERGUNTA DO CLIENTE: \"{$userPrompt}\"";

// Monta o corpo da requisição para a API do Google (formato para gemini-pro)
$requestBody = json_encode([
    'contents' => [
        [
            'parts' => [
                ['text' => $fullPrompt]
            ]
        ]
    ]
]);

// Usa cURL para fazer a chamada para a API do Google
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $requestBody);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
curl_setopt($ch, CURLOPT_TIMEOUT, 30);

$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

if (curl_errno($ch)) {
    $curl_error = curl_error($ch);
    curl_close($ch);
    http_response_code(500);
    echo json_encode(['error' => 'Erro crítico no cURL.', 'details' => $curl_error]);
    exit;
}

curl_close($ch);

if ($httpcode >= 200 && $httpcode < 300) {
    $data = json_decode($response, true);
    $aiText = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'Não foi possível extrair o texto da resposta da IA.';
    echo json_encode(['text' => $aiText]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Erro ao comunicar com a API do Google.', 'details' => json_decode($response)]);
}
?>