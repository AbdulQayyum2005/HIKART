<?php
session_start();
require 'db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}


$action = $_POST['action'] ?? '';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($action === 'add') {
    $product_id = $_POST['product_id'] ?? 0;
    $quantity = (int) ($_POST['quantity'] ?? 1);

    if ($quantity < 1)
        $quantity = 1;

    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();

    if ($product) {
        $size = $_POST['size'] ?? 'Standard';
        $cart_key = $product_id . '_' . $size;

        if (isset($_SESSION['cart'][$cart_key])) {
            $_SESSION['cart'][$cart_key]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$cart_key] = [
                'id' => $product_id,
                'name' => $product['name'],
                'price' => $product['price'],
                'image_url' => $product['image_url'],
                'quantity' => $quantity,
                'size' => $size
            ];
        }

        // Calculate total cart count
        $cart_count = 0;
        foreach ($_SESSION['cart'] as $item) {
            $cart_count += $item['quantity'];
        }

        // Recalculate Coupon
        $discount = 0;
        $final_total = 0;
        if (isset($_SESSION['applied_coupon'])) {
            $temp_total = 0;
            foreach ($_SESSION['cart'] as $item) {
                $temp_total += $item['price'] * $item['quantity'];
            }

            $stmt_c = $pdo->prepare("SELECT * FROM coupons WHERE code = ? AND status = 'active' LIMIT 1");
            $stmt_c->execute([$_SESSION['applied_coupon']['code']]);
            $coupon = $stmt_c->fetch();

            if ($coupon && $temp_total >= $coupon['min_order_amount']) {
                if ($coupon['type'] === 'percentage') {
                    $discount = ($temp_total * $coupon['value']) / 100;
                } else {
                    $discount = (float) $coupon['value'];
                }
                if ($discount > $temp_total)
                    $discount = $temp_total;
                $_SESSION['applied_coupon']['discount_amount'] = $discount;
                $final_total = $temp_total - $discount;
            } else {
                unset($_SESSION['applied_coupon']);
            }
        }

        echo json_encode([
            'success' => true,
            'message' => 'Product added to cart!',
            'cart_count' => $cart_count,
            'has_coupon' => isset($_SESSION['applied_coupon']),
            'discount' => $discount,
            'final_total' => $final_total
        ]);
        exit;
    } else {
        echo json_encode(['success' => false, 'message' => 'Product not found.']);
        exit;
    }
}

echo json_encode(['success' => false, 'message' => 'Invalid action.']);
?>