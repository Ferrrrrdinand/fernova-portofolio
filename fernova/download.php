<?php
declare(strict_types=1);

$orderId = trim((string)($_GET['order_id'] ?? ''));
$productId = trim((string)($_GET['product_id'] ?? ''));

$ordersFile = __DIR__ . '/storage/orders.json';
if (!file_exists($ordersFile)) {
    $tmpOrders = sys_get_temp_dir() . '/fernova_storage/orders.json';
    if (file_exists($tmpOrders)) {
        $ordersFile = $tmpOrders;
    }
}
if (!file_exists($ordersFile)) {
    http_response_code(404);
    exit('Order not found.');
}

$orders = json_decode((string)file_get_contents($ordersFile), true);
if (!is_array($orders)) {
    http_response_code(404);
    exit('Order not found.');
}

$matchedOrder = null;
$matchedItem = null;
foreach ($orders as $o) {
    if ($o['order_id'] === $orderId && $o['status'] === 'PAID_UNLOCKED') {
        foreach ($o['items'] as $item) {
            if ($item['id'] === $productId) {
                $matchedOrder = $o;
                $matchedItem = $item;
                break 2;
            }
        }
    }
}

if (!$matchedOrder || !$matchedItem) {
    http_response_code(403);
    exit('Unauthorized or order not yet paid.');
}

$licenseKey = 'FN-LIC-' . strtoupper(substr(hash('sha256', $orderId . $productId), 0, 12));
$filename = strtolower($productId) . '-package.txt';

header('Content-Type: text/plain; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');

echo "============================================================\n";
echo "FERNOVA DIGITAL STORE - OFFICIAL PACKAGE LICENSE\n";
echo "============================================================\n";
echo "Order ID    : {$matchedOrder['order_id']}\n";
echo "Buyer       : {$matchedOrder['buyer_name']} ({$matchedOrder['buyer_email']})\n";
echo "Product     : {$matchedItem['title']} ({$matchedItem['version']})\n";
echo "License Key : {$licenseKey}\n";
echo "Issued At   : {$matchedOrder['created_at']}\n";
echo "============================================================\n\n";
echo "Thank you for supporting FERNOVA (Ideas * Craft * Evolve)!\n";
echo "Replace this generated file with your production .zip archive in /fernova/packages/.\n";
