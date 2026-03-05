<?php
session_start();
require 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access.']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $points_to_redeem = (int) $_POST['points'];
    $reward_type = $_POST['reward_type'];

    // Basic Validation
    $reward_map = [
        '50_FIXED' => ['points' => 100, 'type' => 'fixed', 'value' => 50, 'min' => 200],
        '10_PERC' => ['points' => 500, 'type' => 'percentage', 'value' => 10, 'min' => 500],
        '20_PERC' => ['points' => 1000, 'type' => 'percentage', 'value' => 20, 'min' => 1000]
    ];

    if (!isset($reward_map[$reward_type]) || $reward_map[$reward_type]['points'] !== $points_to_redeem) {
        echo json_encode(['success' => false, 'message' => 'Invalid reward configuration.']);
        exit();
    }

    try {
        $pdo->beginTransaction();

        // 1. Verify Points
        $stmt = $pdo->prepare("SELECT loyalty_points FROM users WHERE id = ? FOR UPDATE");
        $stmt->execute([$user_id]);
        $current_points = $stmt->fetchColumn();

        if ($current_points < $points_to_redeem) {
            throw new Exception("Insufficient points for redemption.");
        }

        // 2. Deduct Points
        $stmt_deduct = $pdo->prepare("UPDATE users SET loyalty_points = loyalty_points - ? WHERE id = ?");
        $stmt_deduct->execute([$points_to_redeem, $user_id]);

        // 3. Generate Unique Coupon
        $coupon_code = "LOYAL-" . strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));
        $reward = $reward_map[$reward_type];

        $stmt_coupon = $pdo->prepare("INSERT INTO coupons (code, type, value, min_order_amount, usage_limit, status) VALUES (?, ?, ?, ?, 1, 'active')");
        $stmt_coupon->execute([
            $coupon_code,
            $reward['type'],
            $reward['value'],
            $reward['min']
        ]);

        // 4. Log History
        $stmt_history = $pdo->prepare("INSERT INTO loyalty_history (user_id, points, type, description) VALUES (?, ?, 'redeemed', ?)");
        $stmt_history->execute([
            $user_id,
            $points_to_redeem,
            "Redeemed Reward: $coupon_code"
        ]);

        // 5. AUTO-APPLY TO SESSION
        // Calculate current cart total to set initial discount
        $cart_total = 0;
        if (isset($_SESSION['cart'])) {
            foreach ($_SESSION['cart'] as $item) {
                $cart_total += $item['price'] * $item['quantity'];
            }
        }

        $discount = 0;
        if ($reward['type'] === 'percentage') {
            $discount = ($cart_total * $reward['value']) / 100;
        } else {
            $discount = (float) $reward['value'];
        }
        if ($discount > $cart_total)
            $discount = $cart_total;

        $_SESSION['applied_coupon'] = [
            'code' => $coupon_code,
            'type' => $reward['type'],
            'value' => $reward['value'],
            'discount_amount' => $discount
        ];

        $pdo->commit();
        echo json_encode([
            'success' => true,
            'message' => "Reward redeemed! Coupon code $coupon_code has been automatically applied to your cart."
        ]);

    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}
?>