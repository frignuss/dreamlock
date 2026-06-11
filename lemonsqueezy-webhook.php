<?php
require_once 'config.php';

function verifyWebhookSignature(string $payload, string $signature, string $secret): bool
{
    if ($signature === '' || $secret === '') {
        return false;
    }

    $expectedSignature = hash_hmac('sha256', $payload, $secret);
    return hash_equals($expectedSignature, $signature);
}

function getDbConnection(): PDO
{
    return new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
}

function processWebhook(string $eventName, array $data): void
{
    $pdo = getDbConnection();
    $payload = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    $stmt = $pdo->prepare(
        'INSERT INTO lemonsqueezy_webhooks (event_name, payload, processed, processed_at)
         VALUES (?, ?, 1, CURRENT_TIMESTAMP)'
    );
    $stmt->execute([$eventName, $payload]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

$payload = file_get_contents('php://input');
if ($payload === false || $payload === '') {
    http_response_code(400);
    exit('Empty payload');
}

$signature = $_SERVER['HTTP_X_SIGNATURE'] ?? '';
if (!verifyWebhookSignature($payload, $signature, LEMONSQUEEZY_WEBHOOK_SECRET)) {
    http_response_code(401);
    exit('Invalid signature');
}

$data = json_decode($payload, true);
if (!is_array($data)) {
    http_response_code(400);
    exit('Invalid JSON');
}

$eventName = $data['meta']['event_name'] ?? '';
if ($eventName === '') {
    http_response_code(400);
    exit('Missing event name');
}

try {
    processWebhook($eventName, $data);
    http_response_code(200);
    echo json_encode(['status' => 'success']);
} catch (Throwable $e) {
    error_log('Webhook error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error']);
}
