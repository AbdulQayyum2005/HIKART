<?php
header('Content-Type: application/json');
require 'db.php';

$search = $_GET['search'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';
$sort = $_GET['sort'] ?? 'newest';
$limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 20;

$sql = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($min_price !== '') {
    $sql .= " AND price >= ?";
    $params[] = $min_price;
}
if ($max_price !== '') {
    $sql .= " AND price <= ?";
    $params[] = $max_price;
}

if (!empty($search)) {
    $sql .= " AND (name LIKE ? OR description LIKE ? OR category LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// Sorting
switch ($sort) {
    case 'price_asc':
        $sql .= " ORDER BY price ASC";
        break;
    case 'price_desc':
        $sql .= " ORDER BY price DESC";
        break;
    case 'name_asc':
        $sql .= " ORDER BY name ASC";
        break;
    default:
        $sql .= " ORDER BY created_at DESC";
        break;
}

$sql .= " LIMIT " . $limit;

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();

    // Generate HTML for the product cards to be injected via AJAX
    $html = "";
    if (count($products) > 0) {
        foreach ($products as $index => $product) {
            $formatted_price = number_format($product['price'], 2);
            $product_name = htmlspecialchars($product['name']);
            $product_category = htmlspecialchars($product['category']);
            $product_image = htmlspecialchars($product['image_url']);
            $product_id = $product['id'];
            $delay = ($index % 4) * 0.1;

            $html .= "
            <div class='product-card' data-aos style='transition-delay: {$delay}s'>
                <div class='product-image-container'>
                    <a href='product_details.php?id={$product_id}' aria-label='View {$product_name}'>
                        <img src='{$product_image}' alt='{$product_name}' class='product-image' loading='lazy'>
                    </a>
                    <button class='btn-quick-view' data-id='{$product_id}' aria-label='Quick View'>
                        <i class='fas fa-eye'></i>
                    </button>
                </div>
                <div class='product-info'>
                    <span class='product-category'>{$product_category}</span>
                    <h3 class='product-title'>
                        <a href='product_details.php?id={$product_id}'>{$product_name}</a>
                    </h3>
                    <div style='display: flex; justify-content: space-between; align-items: center;'>
                        <p class='product-price'>₹{$formatted_price}</p>
                        <form action='cart_process.php' method='POST' class='add-to-cart-form'>
                            <input type='hidden' name='action' value='add'>
                            <input type='hidden' name='product_id' value='{$product_id}'>
                            <input type='hidden' name='quantity' value='1'>
                            <button type='submit' class='btn-primary btn-add-cart' style='padding: 0.5rem 1rem; font-size: 0.8rem; border-radius: 2rem;'>
                                <i class='fas fa-plus'></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>";
        }
    } else {
        $html = "
        <div class='text-center py-fluid-lg' style='background: white; border-radius: var(--border-radius-lg); width: 100%; grid-column: 1 / -1;'>
            <i class='fas fa-search' style='font-size: 3rem; color: #e5e7eb; margin-bottom: 1.5rem;'></i>
            <h3 style='font-weight: 800; color: var(--primary-color);'>No matches found</h3>
            <p style='color: var(--text-light); margin-bottom: 2rem;'>Our collection doesn't seem to have what you're looking for yet.</p>
            <a href='home.php' class='btn-primary' style='display: inline-block; width: auto;'>View Entire Collection</a>
        </div>";
    }

    echo json_encode(['success' => true, 'html' => $html, 'count' => count($products)]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>