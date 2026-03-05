<?php
session_start();
require 'db.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($action == 'add') {
    $product_id = $_POST['product_id'];
    $quantity = (int) $_POST['quantity'];

    if ($quantity < 1)
        $quantity = 1;

    // Check if product exists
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
        $_SESSION['success'] = "Product added to cart!";
    }

    // Redirect logic
    if (isset($_POST['buy_now']) && $_POST['buy_now'] == '1') {
        header("Location: checkout.php");
    } elseif (isset($_SERVER['HTTP_REFERER'])) {
        header("Location: " . $_SERVER['HTTP_REFERER']);
    } else {
        header("Location: home.php");
    }
    exit();

} elseif ($action == 'remove') {
    $cart_key = $_POST['cart_key'];
    if (isset($_SESSION['cart'][$cart_key])) {
        unset($_SESSION['cart'][$cart_key]);
        $_SESSION['success'] = "Item removed from cart.";
    }
    header("Location: cart.php");
    exit();

} elseif ($action == 'update_quantity') {
    $cart_key = $_POST['cart_key'];
    $quantity = (int) $_POST['quantity'];

    if (isset($_SESSION['cart'][$cart_key])) {
        if ($quantity > 0) {
            $_SESSION['cart'][$cart_key]['quantity'] = $quantity;
            $_SESSION['success'] = "Cart updated.";
        } else {
            unset($_SESSION['cart'][$cart_key]);
            $_SESSION['success'] = "Item removed from cart.";
        }
    }
    header("Location: cart.php");
    exit();
}

// Recalculate Coupon if exists
if (isset($_SESSION['applied_coupon'])) {
    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    $stmt_c = $pdo->prepare("SELECT * FROM coupons WHERE code = ? AND status = 'active' LIMIT 1");
    $stmt_c->execute([$_SESSION['applied_coupon']['code']]);
    $coupon = $stmt_c->fetch();

    if ($coupon && $total >= $coupon['min_order_amount']) {
        $discount = 0;
        if ($coupon['type'] === 'percentage') {
            $discount = ($total * $coupon['value']) / 100;
        } else {
            $discount = (float) $coupon['value'];
        }
        if ($discount > $total)
            $discount = $total;
        $_SESSION['applied_coupon']['discount_amount'] = $discount;
    } else {
        unset($_SESSION['applied_coupon']);
    }
}

header("Location: home.php");
exit();
?>