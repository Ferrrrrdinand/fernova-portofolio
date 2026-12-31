<?php
declare(strict_types=1);

session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../data/store.php';

if (!isset($_SESSION['fn_cart']) || !is_array($_SESSION['fn_cart'])) {
    $_SESSION['fn_cart'] = [];
}

$raw = file_get_contents('php://input');
$input = json_decode($raw ?: '', true);
if (!is_array($input)) {
    $input = $_POST;
}

$action = (string)($input['action'] ?? $_GET['action'] ?? '');

$ordersDir = __DIR__ . '/../storage';
if (!is_dir($ordersDir)) {
    @mkdir($ordersDir, 0775, true);
}
if (!is_writable($ordersDir)) {
    $ordersDir = sys_get_temp_dir() . '/fernova_storage';
    if (!is_dir($ordersDir)) {
        @mkdir($ordersDir, 0775, true);
    }
}
$ordersFile = $ordersDir . '/orders.json';

function loadOrders(string $file): array
{
    if (!file_exists($file)) {
        return [];
    }
    $decoded = json_decode((string)file_get_contents($file), true);
    return is_array($decoded) ? $decoded : [];
}

function saveOrders(string $file, array $orders): void
{
    file_put_contents($file, json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function buildCartState(array $products, array $vouchers): array
{
    $items = [];
    $subtotal = 0;
    $count = 0;

    foreach ($_SESSION['fn_cart'] as $key => $qty) {
        $parts = explode('__', (string)$key);
        $pid = $parts[0];
        $license = ($parts[1] ?? 'personal') === 'commercial' ? 'commercial' : 'personal';
        $prod = findProductById($products, $pid);
        if (!$prod) {
            continue;
        }
        $unitPrice = $license === 'commercial' ? (int)round($prod['price'] * 2) : (int)$prod['price'];
        $qty = max(1, (int)$qty);
        $lineTotal = $unitPrice * $qty;
        $subtotal += $lineTotal;
        $count += $qty;
        $items[] = [
            'key' => $key,
            'id' => $prod['id'],
            'title' => $prod['title'] . ($license === 'commercial' ? ' (Commercial)' : ' (Personal)'),
            'license' => $license,
            'price' => $unitPrice,
            'qty' => $qty,
            'line_total' => $lineTotal,
            'version' => $prod['version'],
        ];
    }

    $voucherCode = (string)($_SESSION['fn_voucher'] ?? '');
    $discount = 0;
    $voucherLabel = '';
    if ($voucherCode !== '' && isset($vouchers[$voucherCode]) && $subtotal > 0) {
        $v = $vouchers[$voucherCode];
        $voucherLabel = $v['label'];
        if ($v['type'] === 'percent') {
            $discount = (int)round($subtotal * ($v['value'] / 100));
        } else {
            $discount = min($subtotal, (int)$v['value']);
        }
    }

    return [
        'items' => $items,
        'count' => $count,
        'subtotal' => $subtotal,
        'voucher' => $voucherCode,
        'voucher_label' => $voucherLabel,
        'discount' => $discount,
        'total' => max(0, $subtotal - $discount),
    ];
}

if ($action === 'get_state') {
    echo json_encode([
        'ok' => true,
        'cart' => buildCartState($storeProducts, $storeVouchers),
        'orders' => array_reverse(loadOrders($ordersFile)),
    ]);
    exit;
}

if ($action === 'add_to_cart') {
    $pid = trim((string)($input['product_id'] ?? ''));
    $license = ($input['license'] ?? 'personal') === 'commercial' ? 'commercial' : 'personal';
    $prod = findProductById($storeProducts, $pid);
    if (!$prod) {
        http_response_code(404);
        echo json_encode(['ok' => false, 'error' => 'Product not found.']);
        exit;
    }
    $key = "{$pid}__{$license}";
    $_SESSION['fn_cart'][$key] = ($_SESSION['fn_cart'][$key] ?? 0) + 1;
    echo json_encode(['ok' => true, 'cart' => buildCartState($storeProducts, $storeVouchers)]);
    exit;
}

if ($action === 'update_qty') {
    $key = trim((string)($input['product_key'] ?? $input['product_id'] ?? ''));
    $delta = (int)($input['delta'] ?? 0);
    if (isset($_SESSION['fn_cart'][$key])) {
        $newQty = $_SESSION['fn_cart'][$key] + $delta;
        if ($newQty <= 0) {
            unset($_SESSION['fn_cart'][$key]);
        } else {
            $_SESSION['fn_cart'][$key] = $newQty;
        }
    }
    echo json_encode(['ok' => true, 'cart' => buildCartState($storeProducts, $storeVouchers)]);
    exit;
}

if ($action === 'apply_voucher') {
    $code = strtoupper(trim((string)($input['code'] ?? '')));
    if ($code === '') {
        unset($_SESSION['fn_voucher']);
        echo json_encode(['ok' => true, 'message' => 'Voucher cleared.', 'cart' => buildCartState($storeProducts, $storeVouchers)]);
        exit;
    }
    if (!isset($storeVouchers[$code])) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Invalid voucher code. Try FERNOVA10 or CYBER25.']);
        exit;
    }
    $_SESSION['fn_voucher'] = $code;
    echo json_encode(['ok' => true, 'message' => "Voucher {$code} applied!", 'cart' => buildCartState($storeProducts, $storeVouchers)]);
    exit;
}

if ($action === 'checkout') {
    $cart = buildCartState($storeProducts, $storeVouchers);
    if (empty($cart['items'])) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Your cart is empty.']);
        exit;
    }

    $buyerName = trim((string)($input['buyer_name'] ?? ''));
    $buyerEmail = trim((string)($input['buyer_email'] ?? ''));
    $paymentMethod = trim((string)($input['payment_method'] ?? 'QRIS Instant'));

    if ($buyerName === '' || !filter_var($buyerEmail, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Please enter a valid name and email.']);
        exit;
    }

    $orderId = 'FN-' . strtoupper(bin2hex(random_bytes(3)));
    $order = [
        'order_id' => $orderId,
        'created_at' => date('Y-m-d H:i:s'),
        'buyer_name' => $buyerName,
        'buyer_email' => $buyerEmail,
        'payment_method' => $paymentMethod,
        'items' => $cart['items'],
        'subtotal' => $cart['subtotal'],
        'discount' => $cart['discount'],
        'total' => $cart['total'],
        'status' => $paymentMethod === 'QRIS Instant' ? 'PAID_UNLOCKED' : 'AWAITING_VERIFY',
    ];

    $orders = loadOrders($ordersFile);
    $orders[] = $order;
    saveOrders($ordersFile, $orders);

    $_SESSION['fn_cart'] = [];
    unset($_SESSION['fn_voucher']);

    echo json_encode([
        'ok' => true,
        'order' => $order,
        'cart' => buildCartState($storeProducts, $storeVouchers),
        'orders' => array_reverse($orders),
    ]);
    exit;
}

if ($action === 'approve_order') {
    $orderId = trim((string)($input['order_id'] ?? ''));
    $orders = loadOrders($ordersFile);
    foreach ($orders as &$o) {
        if ($o['order_id'] === $orderId) {
            $o['status'] = 'PAID_UNLOCKED';
        }
    }
    unset($o);
    saveOrders($ordersFile, $orders);

    echo json_encode(['ok' => true, 'orders' => array_reverse($orders)]);
    exit;
}

http_response_code(400);
echo json_encode(['ok' => false, 'error' => 'Unknown action.']);
