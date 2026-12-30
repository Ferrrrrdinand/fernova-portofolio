<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'ok' => false,
        'error' => 'METHOD_NOT_ALLOWED: Use POST to send a transmission.'
    ]);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw ?: '', true);
if (!is_array($data)) {
    $data = $_POST;
}

$name = trim((string)($data['senderName'] ?? ''));
$email = trim((string)($data['senderEmail'] ?? ''));
$mission = trim((string)($data['missionType'] ?? 'Freelance Quest'));
$message = trim((string)($data['senderMsg'] ?? ''));

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
    http_response_code(400);
    echo json_encode([
        'ok' => false,
        'error' => 'INVALID_PACKET: Ensure name, valid email, and message are provided.'
    ]);
    exit;
}

$storageDir = __DIR__ . '/../storage';
if (!is_dir($storageDir)) {
    @mkdir($storageDir, 0775, true);
}
if (!is_writable($storageDir)) {
    $storageDir = sys_get_temp_dir() . '/portfolio_storage';
    if (!is_dir($storageDir)) {
        @mkdir($storageDir, 0775, true);
    }
}

$logFile = $storageDir . '/comms_log.json';
$existing = [];
if (file_exists($logFile)) {
    $decoded = json_decode((string)file_get_contents($logFile), true);
    if (is_array($decoded)) {
        $existing = $decoded;
    }
}

$packetId = 'PKT-' . strtoupper(bin2hex(random_bytes(3)));
$entry = [
    'packet_id' => $packetId,
    'timestamp' => date('c'),
    'name' => $name,
    'email' => $email,
    'mission' => $mission,
    'message' => $message,
];

$existing[] = $entry;
file_put_contents($logFile, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo json_encode([
    'ok' => true,
    'packet_id' => $packetId,
    'name' => $name,
    'mission' => $mission,
    'timestamp' => $entry['timestamp'],
]);
