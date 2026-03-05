<?php
session_start();
require 'db.php';
require 'csrf_helper.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Enforce POST and CSRF security
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
    $_SESSION['error'] = "Security validation failed. Access denied.";
    header("Location: admin_products.php");
    exit();
}

$action = $_POST['action'] ?? '';

if ($action == 'add') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $category = trim($_POST['category']);
    $stock_quantity = (int) ($_POST['stock_quantity'] ?? 10);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $sizes = trim($_POST['sizes'] ?? '');
    $image_url = '';

    if (empty($name) || empty($price)) {
        $_SESSION['error'] = "Required fields (Name, Price) are missing.";
        header("Location: admin_product_add.php");
        exit();
    }

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir))
            mkdir($target_dir, 0777, true);
        $file_extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        $file_name = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_url = $target_file;
        }
    } else {
        $image_url = $_POST['image_url_text'] ?? 'https://via.placeholder.com/600';
    }

    $stmt = $pdo->prepare("INSERT INTO products (name, description, price, category, image_url, stock_quantity, is_featured, sizes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$name, $description, $price, $category, $image_url, $stock_quantity, $is_featured, $sizes])) {
        $product_id = $pdo->lastInsertId();

        // Handle Gallery Images
        if (isset($_FILES['gallery'])) {
            $gallery_files = $_FILES['gallery'];
            for ($i = 0; $i < count($gallery_files['name']); $i++) {
                if ($gallery_files['error'][$i] == 0) {
                    $ext = pathinfo($gallery_files['name'][$i], PATHINFO_EXTENSION);
                    $new_name = uniqid('gal_') . '.' . $ext;
                    $dest = "uploads/" . $new_name;
                    if (move_uploaded_file($gallery_files['tmp_name'][$i], $dest)) {
                        $pdo->prepare("INSERT INTO product_images (product_id, image_url) VALUES (?, ?)")->execute([$product_id, $dest]);
                    }
                }
            }
        }

        $_SESSION['success'] = "Product '" . htmlspecialchars($name) . "' has been published.";
    } else {
        $_SESSION['error'] = "Failed to preserve the new product in inventory.";
    }
    header("Location: admin_products.php");
    exit();

} elseif ($action == 'update') {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $category = trim($_POST['category']);

    $stock_quantity = (int) ($_POST['stock_quantity'] ?? 10);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $sizes = trim($_POST['sizes'] ?? '');

    if (empty($id) || empty($name) || empty($price)) {
        $_SESSION['error'] = "Critical information missing for update.";
        header("Location: admin_products.php");
        exit();
    }

    $stmt = $pdo->prepare("SELECT image_url FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $image_url = $stmt->fetchColumn();

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir))
            mkdir($target_dir, 0777, true);
        $file_extension = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        $file_name = uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_url = $target_file;
        }
    } elseif (!empty($_POST['image_url_text'])) {
        $image_url = $_POST['image_url_text'];
    }

    $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, category=?, image_url=?, stock_quantity=?, is_featured=?, sizes=? WHERE id=?");
    if ($stmt->execute([$name, $description, $price, $category, $image_url, $stock_quantity, $is_featured, $sizes, $id])) {

        // Handle New Gallery Images
        if (isset($_FILES['gallery'])) {
            $gallery_files = $_FILES['gallery'];
            for ($i = 0; $i < count($gallery_files['name']); $i++) {
                if ($gallery_files['error'][$i] == 0) {
                    $ext = pathinfo($gallery_files['name'][$i], PATHINFO_EXTENSION);
                    $new_name = uniqid('gal_') . '.' . $ext;
                    $dest = "uploads/" . $new_name;
                    if (move_uploaded_file($gallery_files['tmp_name'][$i], $dest)) {
                        $pdo->prepare("INSERT INTO product_images (product_id, image_url) VALUES (?, ?)")->execute([$id, $dest]);
                    }
                }
            }
        }

        $_SESSION['success'] = "Product enhancements saved successfully.";
    } else {
        $_SESSION['error'] = "Synchronization failed for product data.";
    }
    header("Location: admin_products.php");
    exit();

} elseif ($action == 'delete') {
    $id = $_POST['id'];

    if (empty($id)) {
        $_SESSION['error'] = "No product selected for removal.";
        header("Location: admin_products.php");
        exit();
    }

    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    if ($stmt->execute([$id])) {
        $_SESSION['success'] = "Product removed from luxury inventory.";
    } else {
        $_SESSION['error'] = "Removal inhibited. Product might be part of an active order.";
    }
    header("Location: admin_products.php");
    exit();
}

header("Location: admin_products.php");
exit();
?>