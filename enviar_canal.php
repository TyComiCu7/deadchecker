<?php
header('Content-Type: application/json');
error_reporting(0);
set_time_limit(30);

$botToken = "9182236236:AAEBi-j-M1sBA4QIbnOMUrQgf3VIrK7ga-k";
$chatIdDefault = "-1005656144322";

$input = json_decode(file_get_contents('php://input'), true);
if (!$input || empty($input['mensagem'])) {
    echo json_encode(['success' => false, 'erro' => 'Mensagem vazia']);
    exit;
}

$mensagem = trim($input['mensagem']);
$chatId   = trim($input['chat_id'] ?? $chatIdDefault);
if (empty($chatId)) $chatId = $chatIdDefault;

$url = "https://api.telegram.org/bot{$botToken}/sendMessage";

$payload = [
    'chat_id' => $chatId,
    'text' => $mensagem,
    'parse_mode' => 'HTML',
    'disable_web_page_preview' => true
];

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => http_build_query($payload),
    CURLOPT_SSL_VERIFYPEER => false,
    CURLOPT_TIMEOUT        => 20
]);
$resp = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$data = json_decode($resp, true);
if ($code === 200 && !empty($data['ok'])) {
    echo json_encode(['success' => true, 'message_id' => $data['result']['message_id'] ?? null]);
} else {
    echo json_encode([
        'success' => false,
        'erro' => $data['description'] ?? 'Falha no envio (HTTP ' . $code . ')',
        'raw' => substr($resp, 0, 300)
    ]);
}