<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_review') {
    $product_id = $_POST['product_id'];
    $user_id = $_SESSION['user_id'];
    $rating = (int) $_POST['rating'];
    $comment = trim($_POST['comment']);

    if ($rating < 1 || $rating > 5) {
        $_SESSION['error'] = "Invalid rating.";
        header("Location: product_details.php?id=" . $product_id);
        exit();
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO reviews (product_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
        $stmt->execute([$product_id, $user_id, $rating, $comment]);
        $_SESSION['success'] = "Review submitted successfully!";
    } catch (Exception $e) {
        $_SESSION['error'] = "Failed to submit review. You may have already reviewed this product.";
    }

    header("Location: product_details.php?id=" . $product_id);
    exit();
}

header("Location: home.php");
exit();
?>