<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Hikart Apparel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <nav class="navbar sticky">
        <div class="container nav-content">
            <a href="home.php" class="nav-brand">HIKART</a>
            <div class="nav-links">
                <a href="home.php">Shop</a>
                <a href="settings.php">Settings</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="margin-top: 3rem;">
        <div class="container" style="margin-top: 3rem; margin-bottom: 6rem;">
            <h1
                style="font-size: clamp(2rem, 5vw, 2.75rem); font-weight: 800; letter-spacing: -0.04em; margin-bottom: 2.5rem; color: var(--primary-color);">
                Order History</h1>

            <?php if (count($orders) > 0): ?>
                <div style="display: grid; gap: 2rem; grid-template-columns: repeat(auto-fill, minmax(100%, 1fr));">
                    <?php foreach ($orders as $order): ?>
                        <div
                            style="background: white; padding: 2rem; border-radius: var(--border-radius-lg); box-shadow: var(--shadow-sm); border: 1px solid var(--glass-border); transition: var(--transition-base); overflow: hidden;">
                            <div
                                style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem; gap: 1.5rem; flex-wrap: wrap;">
                                <div style="flex: 1; min-width: 200px;">
                                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                                        <h3 style="font-size: 1.125rem; font-weight: 800; color: var(--primary-color);">Order
                                            #<?php echo $order['id']; ?></h3>
                                        <span style="
                                        padding: 0.4rem 1rem; 
                                        border-radius: 2rem; 
                                        font-size: 0.65rem; 
                                        font-weight: 800; 
                                        text-transform: uppercase;
                                        letter-spacing: 0.1em;
                                        background: <?php echo $order['status'] == 'delivered' ? '#ecfdf5' : ($order['status'] == 'cancelled' ? '#fef2f2' : '#eff6ff'); ?>;
                                        color: <?php echo $order['status'] == 'delivered' ? '#059669' : ($order['status'] == 'cancelled' ? '#dc2626' : '#2563eb'); ?>;
                                        border: 1px solid <?php echo $order['status'] == 'delivered' ? '#10b98133' : ($order['status'] == 'cancelled' ? '#ef444433' : '#3b82f633'); ?>;
                                    ">
                                            <?php echo htmlspecialchars($order['status']); ?>
                                        </span>
                                    </div>
                                    <span
                                        style="color: var(--text-light); font-size: 0.875rem; font-weight: 600; display: block;">
                                        Placed on <?php echo date('M j, Y • g:i A', strtotime($order['created_at'])); ?>
                                    </span>
                                </div>
                                <div style="text-align: right;">
                                    <div
                                        style="font-weight: 900; font-size: 1.5rem; color: var(--primary-color); letter-spacing: -0.03em;">
                                        ₹<?php echo number_format($order['total_amount'], 2); ?></div>
                                    <span
                                        style="font-size: 0.75rem; color: var(--text-light); font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">Order
                                        Total</span>
                                </div>
                            </div>
                        </div>

                        <button class="btn-primary view-order-details" data-id="<?php echo $order['id']; ?>"
                            style="width: 100%; margin-bottom: 2rem; background: transparent; border: 1.5px solid var(--accent-color); color: var(--accent-color); font-size: 0.8rem; height: 40px; display: flex; align-items: center; justify-content: center; gap: 0.5rem; border-radius: 0.75rem;">
                            <i class="fas fa-list-ul"></i> View Purchased Items
                        </button>

                        <!-- Visual Tracking -->
                        <?php
                        $status = $order['status'];
                        $steps = ['pending', 'processing', 'shipped', 'delivered'];
                        $current_index = array_search($status, $steps);
                        if ($status == 'cancelled') {
                            $current_index = -1; // Special case
                        }
                        ?>
                        <div class="progress-track">
                            <?php foreach ($steps as $idx => $step_name):
                                $class = '';
                                if ($status == 'cancelled') {
                                    $class = '';
                                } elseif ($idx < $current_index) {
                                    $class = 'completed';
                                } elseif ($idx == $current_index) {
                                    $class = 'active';
                                }
                                ?>
                                <div class="step <?php echo $class; ?>">
                                    <i class="fas <?php
                                    echo $step_name == 'pending' ? 'fa-clock' :
                                        ($step_name == 'processing' ? 'fa-cog' :
                                            ($step_name == 'shipped' ? 'fa-truck' : 'fa-check'));
                                    ?>"></i>
                                    <div class="step-label"><?php echo ucwords($step_name); ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if ($status == 'cancelled'): ?>
                            <p
                                style="text-align: center; color: var(--error-color); font-weight: 700; font-size: 0.8rem; margin-top: 1.5rem;">
                                This order was cancelled.</p>
                        <?php endif; ?>

                        <div
                            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; background: #fafafa; padding: 1.5rem; border-radius: var(--border-radius-md); border: 1px dashed #e5e7eb; margin-top: 2rem;">
                            <div style="display: flex; align-items: flex-start; gap: 1rem;">
                                <div
                                    style="width: 32px; height: 32px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-sm); flex-shrink: 0; color: var(--accent-color);">
                                    <i class="fas fa-credit-card" style="font-size: 0.8rem;"></i>
                                </div>
                                <div>
                                    <span
                                        style="font-size: 0.7rem; font-weight: 800; text-transform: uppercase; color: var(--text-light); display: block; margin-bottom: 0.25rem;">Payment
                                        Flow</span>
                                    <span
                                        style="font-weight: 600; color: var(--text-color); font-size: 0.9375rem;"><?php echo htmlspecialchars($order['payment_method']); ?></span>
                                </div>
                            </div>
                            <div style="display: flex; align-items: flex-start; gap: 1rem;">
                                <div
                                    style="width: 32px; height: 32px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: var(--shadow-sm); flex-shrink: 0; color: var(--accent-color);">
                                    <i class="fas fa-map-marker-alt" style="font-size: 0.8rem;"></i>
                                </div>
                                <div>
                                    <span
                                        style="font-size: 0.7rem; font-weight: 800; text-transform: uppercase; color: var(--text-light); display: block; margin-bottom: 0.25rem;">Shipment
                                        Path</span>
                                    <span
                                        style="font-weight: 500; color: var(--text-color); font-size: 0.9375rem; line-height: 1.5;"><?php echo htmlspecialchars($order['shipping_address']); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center" style="padding: 4rem; background: white; border-radius: 1rem;">
                <h3>No orders yet.</h3>
                <a href="home.php" class="btn-primary" style="margin-top: 1rem; display: inline-block; width: auto;">Start
                    Shopping</a>
            </div>
        <?php endif; ?>
    </div>
    <div id="orderModal"
        style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center;">
        <div class="glass-panel"
            style="max-width: 500px; width: 90%; max-height: 80vh; overflow-y: auto; position: relative; padding: 1rem; background: white;">
            <button onclick="document.getElementById('orderModal').style.display='none'"
                style="position: absolute; top: 1rem; right: 1rem; background: none; border: none; font-size: 1.5rem; cursor: pointer; color: var(--text-color);">&times;</button>
            <div id="orderModalContent"></div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.view-order-details').forEach(btn => {
            btn.addEventListener('click', () => {
                const orderId = btn.getAttribute('data-id');
                const modal = document.getElementById('orderModal');
                const content = document.getElementById('orderModalContent');

                content.innerHTML = '<div style="padding: 2rem; text-align: center; color: var(--text-color);"><i class="fas fa-spinner fa-spin"></i> Loading Luxury Details...</div>';
                modal.style.display = 'flex';

                fetch('order_items_ajax.php?order_id=' + orderId)
                    .then(r => r.text())
                    .then(html => {
                        content.innerHTML = html;
                    });
            });
        });

        const navbar = document.getElementById('mainNavbar');
    </script>
</body>

</html>