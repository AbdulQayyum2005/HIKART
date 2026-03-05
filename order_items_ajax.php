<?php
require 'db.php';
session_start();

if (!isset($_GET['order_id'])) {
    echo "No order ID specified.";
    exit;
}

$order_id = $_GET['order_id'];

// Check if user is admin or the owner of the order
$stmt = $pdo->prepare("SELECT * FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll();

if (empty($items)) {
    echo "No items found for this order.";
    exit;
}
?>
<div style="padding: 1rem;">
    <h3 style="margin-bottom: 1.5rem; border-bottom: 1px solid #eee; padding-bottom: 0.5rem;">Order #
        <?php echo htmlspecialchars($order_id); ?> Items
    </h3>
    <div style="display: grid; gap: 1rem;">
        <?php foreach ($items as $item): ?>
            <div
                style="display: flex; gap: 1rem; align-items: center; border-bottom: 1px solid #fafafa; padding-bottom: 0.75rem;">
                <img src="<?php echo htmlspecialchars($item['image_url']); ?>"
                    style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                <div style="flex: 1;">
                    <div style="font-weight: 700;">
                        <?php echo htmlspecialchars($item['name']); ?>
                    </div>
                    <div style="font-size: 0.85rem; color: #666;">
                        Size: <span style="font-weight: 700; color: var(--accent-color);">
                            <?php echo htmlspecialchars($item['size'] ?? 'Standard'); ?>
                        </span> |
                        Qty:
                        <?php echo $item['quantity']; ?>
                    </div>
                </div>
                <div style="font-weight: 700;">₹
                    <?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>