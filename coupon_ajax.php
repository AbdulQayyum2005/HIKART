<?php
session_start();
require 'db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$action = $_POST['action'] ?? 'apply';
$code = $_POST['code'] ?? '';
$total = (float) ($_POST['total'] ?? 0);

if ($action === 'remove') {
    unset($_SESSION['applied_coupon']);
    echo json_encode(['success' => true, 'message' => 'Coupon removed.']);
    exit;
}

if (empty($code)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a coupon code.']);
    exit;
}

// Fetch coupon details
$stmt = $pdo->prepare("SELECT * FROM coupons WHERE code = ? AND status = 'active' LIMIT 1");
$stmt->execute([$code]);
$coupon = $stmt->fetch();

if (!$coupon) {
    echo json_encode(['success' => false, 'message' => 'Invalid or inactive coupon code.']);
    exit;
}

// Check expiry date
if ($coupon['expiry_date'] && strtotime($coupon['expiry_date']) < strtotime(date('Y-m-d'))) {
    echo json_encode(['success' => false, 'message' => 'This coupon has expired.']);
    exit;
}

// Check usage limit
if ($coupon['usage_limit'] !== null && $coupon['used_count'] >= $coupon['usage_limit']) {
    echo json_encode(['success' => false, 'message' => 'This coupon usage limit has been reached.']);
    exit;
}

// Check minimum order amount
if ($total < $coupon['min_order_amount']) {
    echo json_encode(['success' => false, 'message' => 'Minimum order amount for this coupon is ₹' . number_format($coupon['min_order_amount'], 2)]);
    exit;
}

// Calculate discount
$discount = 0;
if ($coupon['type'] === 'percentage') {
    $discount = ($total * $coupon['value']) / 100;
} else {
    $discount = (float) $coupon['value'];
}

// Ensure discount doesn't exceed total
if ($discount > $total) {
    $discount = $total;
}

// Store coupon in session
$_SESSION['applied_coupon'] = [
    'code' => $coupon['code'],
    'type' => $coupon['type'],
    'value' => $coupon['value'],
    'discount_amount' => $discount
];

echo json_encode([
    'success' => true,
    'message' => 'Coupon applied successfully!',
    'discount' => $discount,
    'new_total' => $total - $discount,
    'code' => $coupon['code']
]);
?>