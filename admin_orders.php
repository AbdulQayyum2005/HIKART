<?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Handle Status Update
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $order_id]);
    $_SESSION['success'] = "Order status updated!";
    header("Location: admin_orders.php");
    exit();
}

$stmt = $pdo->query("
    SELECT o.*, u.username, u.email 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC
");
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders - AdminPanel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>

<body>
    <nav class="navbar" style="border-bottom: 2px solid var(--glass-border);">
        <div class="container nav-content">
            <a href="admin_dashboard.php" class="nav-brand" style="color: var(--text-color);">AdminPanel</a>
            <div class="nav-links">
                <a href="admin_dashboard.php">Overview</a>
                <a href="admin_products.php">Products</a>
                <a href="admin_orders.php" class="active" style="color: var(--primary-color);">Orders</a>
                <a href="admin_users.php">Users</a>

                <a href="logout.php" style="color: var(--error-color);">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <h1 class="mt-4 mb-6">Manage Orders</h1>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION['success'];
                unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <div
            style="background: var(--surface-color); border-radius: 0.75rem; padding: 1.5rem; box-shadow: var(--shadow-md); overflow-x: auto; border: 1px solid var(--glass-border);">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead style="border-bottom: 2px solid var(--glass-border); background-color: var(--primary-light);">
                    <tr>
                        <th style="padding: 1rem;">ID</th>
                        <th style="padding: 1rem;">Customer</th>
                        <th style="padding: 1rem;">Total</th>
                        <th style="padding: 1rem;">Date</th>
                        <th style="padding: 1rem;">Status</th>
                        <th style="padding: 1rem;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr style="border-bottom: 1px solid #f3f4f6;">
                            <td style="padding: 1rem; color: var(--text-light);">#
                                <?php echo $order['id']; ?>
                            </td>
                            <td style="padding: 1rem;">
                                <div style="font-weight: 500;">
                                    <?php echo htmlspecialchars($order['username']); ?>
                                </div>
                                <div style="font-size: 0.875rem; color: var(--text-light);">
                                    <?php echo htmlspecialchars($order['email']); ?>
                                </div>
                            </td>
                            <td style="padding: 1rem; font-family: monospace;">₹
                                <?php echo number_format($order['total_amount'], 2); ?>
                            </td>
                            <td style="padding: 1rem; color: var(--text-light);">
                                <?php echo date('M j, Y', strtotime($order['created_at'])); ?>
                            </td>
                            <td style="padding: 1rem;">
                                <span style="
                                display: inline-block; 
                                padding: 0.25rem 0.75rem; 
                                border-radius: 9999px; 
                                font-size: 0.75rem; 
                                font-weight: 600; 
                                text-transform: uppercase;
                                background: <?php echo $order['status'] == 'delivered' ? '#d1fae5' : ($order['status'] == 'cancelled' ? '#fee2e2' : '#dbeafe'); ?>;
                                color: <?php echo $order['status'] == 'delivered' ? '#065f46' : ($order['status'] == 'cancelled' ? '#991b1b' : '#1e40af'); ?>;
                            ">
                                    <?php echo htmlspecialchars($order['status']); ?>
                                </span>
                            </td>
                            <td style="padding: 1rem;">
                                <div style="display: flex; gap: 0.5rem; align-items: center;">
                                    <button class="btn-sm view-order-details" data-id="<?php echo $order['id']; ?>"
                                        style="background: var(--primary-color); color: white; border: none; padding: 0.4rem 0.8rem; border-radius: 4px; cursor: pointer;">
                                        <i class="fas fa-eye"></i> Details
                                    </button>
                                    <form action="admin_orders.php" method="POST" style="display: flex; gap: 0.5rem;">
                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                        <select name="status"
                                            style="padding: 0.25rem; border-radius: 0.25rem; border: 1px solid #d1d5db;">
                                            <option value="pending" <?php if ($order['status'] == 'pending')
                                                echo 'selected'; ?>>
                                                Pending</option>
                                            <option value="processing" <?php if ($order['status'] == 'processing')
                                                echo 'selected'; ?>>Processing</option>
                                            <option value="shipped" <?php if ($order['status'] == 'shipped')
                                                echo 'selected'; ?>>
                                                Shipped</option>
                                            <option value="delivered" <?php if ($order['status'] == 'delivered')
                                                echo 'selected'; ?>>Delivered</option>
                                            <option value="cancelled" <?php if ($order['status'] == 'cancelled')
                                                echo 'selected'; ?>>Cancelled</option>
                                        </select>
                                        <button type="submit" name="update_status" class="btn-sm"
                                            style="padding: 0.25rem 0.5rem;">Update</button>
                                    </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?php if (empty($orders)): ?>
                <div class="text-center" style="padding: 2rem;">No orders found.</div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Order Details Modal -->
    <div id="orderModal"
        style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center;">
        <div class="glass-panel"
            style="max-width: 500px; width: 90%; max-height: 80vh; overflow-y: auto; position: relative; padding: 1rem;">
            <button onclick="document.getElementById('orderModal').style.display='none'"
                style="position: absolute; top: 1rem; right: 1rem; background: none; border: none; font-size: 1.5rem; cursor: pointer;">&times;</button>
            <div id="orderModalContent"></div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.view-order-details').forEach(btn => {
            btn.addEventListener('click', () => {
                const orderId = btn.getAttribute('data-id');
                const modal = document.getElementById('orderModal');
                const content = document.getElementById('orderModalContent');

                content.innerHTML = '<div style="padding: 2rem; text-align: center;"><i class="fas fa-spinner fa-spin"></i> Loading...</div>';
                modal.style.display = 'flex';

                fetch('order_items_ajax.php?order_id=' + orderId)
                    .then(r => r.text())
                    .then(html => {
                        content.innerHTML = html;
                    });
            });
        });
    </script>
</body>

</html>