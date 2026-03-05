<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header("Location: home.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $address = $_POST['address'];
    $payment_method = $_POST['payment_method'];
    $total_amount = 0;

    foreach ($_SESSION['cart'] as $item) {
        $total_amount += $item['price'] * $item['quantity'];
    }

    $coupon_code = $_POST['coupon_code'] ?? null;
    $discount_amount = (float) ($_POST['discount_amount'] ?? 0);
    $final_amount = $total_amount - $discount_amount;

    try {
        $pdo->beginTransaction();

        // 1. Create Order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status, payment_method, shipping_address, coupon_code, discount_amount) VALUES (?, ?, 'pending', ?, ?, ?, ?)");
        $stmt->execute([$user_id, $final_amount, $payment_method, $address, $coupon_code, $discount_amount]);
        $order_id = $pdo->lastInsertId();

        // 1.5 Update Coupon Usage
        if (!empty($coupon_code)) {
            $stmt_coupon = $pdo->prepare("UPDATE coupons SET used_count = used_count + 1 WHERE code = ?");
            $stmt_coupon->execute([$coupon_code]);
        }

        // 2. Create Order Items
        $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price, size) VALUES (?, ?, ?, ?, ?)");

        foreach ($_SESSION['cart'] as $id => $item) {
            $stmt_item->execute([$order_id, $item['id'], $item['quantity'], $item['price'], $item['size'] ?? 'Standard']);
        }

        // 2.5 Loyalty Points Earning
        $stmt_user = $pdo->prepare("SELECT loyalty_tier FROM users WHERE id = ?");
        $stmt_user->execute([$user_id]);
        $user_data = $stmt_user->fetch();
        $tier = $user_data['loyalty_tier'] ?? 'Bronze';

        $multiplier = 1.0;
        if ($tier === 'Silver')
            $multiplier = 1.2;
        if ($tier === 'Gold')
            $multiplier = 1.5;

        $points_earned = floor(($final_amount / 10) * $multiplier);

        if ($points_earned > 0) {
            // Update User Points
            $stmt_update_user = $pdo->prepare("UPDATE users SET loyalty_points = loyalty_points + ?, lifetime_points = lifetime_points + ? WHERE id = ?");
            $stmt_update_user->execute([$points_earned, $points_earned, $user_id]);

            // Log Loyalty History
            $stmt_history = $pdo->prepare("INSERT INTO loyalty_history (user_id, order_id, points, type, description) VALUES (?, ?, ?, 'earned', ?)");
            $stmt_history->execute([$user_id, $order_id, $points_earned, "Earned from Order #$order_id"]);

            // Re-check Tier Progression (Simple logic: 1000 for Silver, 5000 for Gold)
            $stmt_check = $pdo->prepare("SELECT lifetime_points FROM users WHERE id = ?");
            $stmt_check->execute([$user_id]);
            $life_points = $stmt_check->fetchColumn();

            $new_tier = 'Bronze';
            if ($life_points >= 5000)
                $new_tier = 'Gold';
            elseif ($life_points >= 1000)
                $new_tier = 'Silver';

            if ($new_tier !== $tier) {
                $stmt_tier_up = $pdo->prepare("UPDATE users SET loyalty_tier = ? WHERE id = ?");
                $stmt_tier_up->execute([$new_tier, $user_id]);
            }
        }

        // 3. Clear Cart and Coupon
        unset($_SESSION['cart']);
        unset($_SESSION['applied_coupon']);

        $pdo->commit();

        header("Location: order_success.php?id=" . $order_id);
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = "Order failed: " . $e->getMessage();
        header("Location: checkout.php");
        exit();
    }
}
?>