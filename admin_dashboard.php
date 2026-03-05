<?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Fetch stats
$userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$adminCount = $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
$orderCount = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status != 'cancelled'")->fetchColumn() ?: 0;
$subCount = $pdo->query("SELECT COUNT(*) FROM subscriptions")->fetchColumn();

// Fetch sales data for chart (last 7 days)
$salesData = $pdo->query("
    SELECT DATE(created_at) as date, SUM(total_amount) as total 
    FROM orders 
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) AND status != 'cancelled'
    GROUP BY DATE(created_at)
    ORDER BY date ASC
")->fetchAll();

$chartLabels = [];
$chartValues = [];
foreach ($salesData as $row) {
    $chartLabels[] = date('M j', strtotime($row['date']));
    $chartValues[] = $row['total'];
}

// Fetch Top Selling Products
$topSelling = $pdo->query("
    SELECT p.name, SUM(oi.quantity) as sold 
    FROM products p 
    JOIN order_items oi ON p.id = oi.product_id 
    GROUP BY p.id 
    ORDER BY sold DESC 
    LIMIT 5
")->fetchAll();

$topLabels = [];
$topValues = [];
foreach ($topSelling as $row) {
    $topLabels[] = $row['name'];
    $topValues[] = $row['sold'];
}

// Fetch Critical Stock
$criticalStock = $pdo->query("SELECT COUNT(*) FROM products WHERE stock_quantity = 0")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - AdminPanel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>

<body>
    <nav class="navbar">
        <div class="container nav-content">
            <a href="#" class="nav-brand">HIKART <span
                    style="font-size: 0.8rem; font-family: 'Inter', sans-serif; letter-spacing: 0.2em; vertical-align: middle; margin-left: 0.5rem; color: var(--accent-color);">ADMIN</span></a>
            <div class="nav-links">
                <a href="admin_dashboard.php" class="active">Overview</a>
                <a href="home.php" target="_blank">Storefront</a>
                <a href="admin_products.php">Inventory</a>
                <a href="admin_orders.php">Orders</a>
                <a href="admin_users.php">System Users</a>
                <a href="logout.php" style="color: var(--error-color); font-weight: 700;">Sign Out</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php if ($criticalStock > 0): ?>
            <div
                style="background: #fff1f2; border: 1.5px solid #fda4af; color: #9f1239; padding: 1.5rem; border-radius: var(--border-radius-md); margin-top: 2rem; display: flex; align-items: center; gap: 1.5rem; box-shadow: var(--shadow-sm);">
                <div
                    style="width: 48px; height: 48px; background: #ffe4e6; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-exclamation-triangle" style="font-size: 1.25rem;"></i>
                </div>
                <div>
                    <strong style="display: block; font-size: 1.1rem; margin-bottom: 0.25rem;">Inventory Alert: Critical
                        Stock Levels</strong>
                    <span style="font-size: 0.95rem; opacity: 0.9;">You have <strong><?php echo $criticalStock; ?></strong>
                        items currently out of stock. <a href="admin_products.php"
                            style="color: #9f1239; font-weight: 700; text-decoration: underline; margin-left: 0.5rem;">Manage
                            Inventory</a></span>
                </div>
            </div>
        <?php endif; ?>

        <header style="margin-top: 3rem; margin-bottom: 3rem;">
            <h1 style="font-size: 2.5rem; color: var(--primary-color);">Insights <span
                    style="color: var(--text-light); font-weight: 300;">& Overview</span></h1>
            <p style="color: var(--text-light); margin-top: 0.5rem;">Real-time performance metrics and system status.
            </p>
        </header>

        <div class="dashboard-grid">
            <div class="stat-card" style="border-top: 4px solid var(--primary-color);">
                <div
                    style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem;">
                    <div class="stat-title">Customer Base</div>
                    <i class="fas fa-users" style="color: #94a3b8;"></i>
                </div>
                <div class="stat-value"><?php echo $userCount; ?></div>
                <div style="margin-top: 1rem; font-size: 0.75rem; color: var(--accent-color); font-weight: 700;">+12% vs
                    last month</div>
            </div>

            <div class="stat-card" style="border-top: 4px solid var(--accent-color);">
                <div
                    style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem;">
                    <div class="stat-title">Catalog Size</div>
                    <i class="fas fa-box-open" style="color: #94a3b8;"></i>
                </div>
                <div class="stat-value"><?php echo $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn(); ?></div>
                <div style="margin-top: 1rem; font-size: 0.75rem; color: var(--text-light);">Active items in catalog
                </div>
            </div>

            <div class="stat-card" style="border-top: 4px solid var(--gold-color);">
                <div
                    style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem;">
                    <div class="stat-title">Total Revenue</div>
                    <i class="fas fa-indian-rupee-sign" style="color: #94a3b8;"></i>
                </div>
                <div class="stat-value" style="color: var(--gold-color);">
                    ₹<?php echo number_format($totalRevenue, 0); ?></div>
                <div style="margin-top: 1rem; font-size: 0.75rem; color: var(--accent-color); font-weight: 700;">Live
                    earnings</div>
            </div>

            <div class="stat-card" style="border-top: 4px solid var(--primary-light);">
                <div
                    style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem;">
                    <div class="stat-title">Circle Members</div>
                    <i class="fas fa-envelope-open-text" style="color: #94a3b8;"></i>
                </div>
                <div class="stat-value"><?php echo $subCount; ?></div>
                <div style="margin-top: 1rem; font-size: 0.75rem; color: var(--text-light);">Newsletter subscribers
                </div>
            </div>
        </div>
    </div>
    </div>

    <div class="stat-card">
        <div class="stat-title">Pending Orders</div>
        <div class="stat-value" style="color: var(--warning-color);">
            <?php echo $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn(); ?>
        </div>
    </div>
    </div>

    <div
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
        <!-- Sales Chart -->
        <div
            style="background: var(--surface-color); border-radius: 0.75rem; padding: 1.5rem; box-shadow: var(--shadow-md); border: 1px solid var(--glass-border);">
            <h3 class="mb-4">Sales Analytics (Last 7 Days)</h3>
            <canvas id="salesChart" height="150"></canvas>
        </div>

        <!-- Top Selling Chart -->
        <div
            style="background: var(--surface-color); border-radius: 0.75rem; padding: 1.5rem; box-shadow: var(--shadow-md); border: 1px solid var(--glass-border);">
            <h3 class="mb-4">Top Selling Products</h3>
            <canvas id="topProductsChart" height="150"></canvas>
        </div>

        <!-- Out of Stock Alerts -->
        <div
            style="background: var(--surface-color); border-radius: 0.75rem; padding: 1.5rem; box-shadow: var(--shadow-md); border: 1px solid var(--glass-border);">
            <h3 class="mb-4">Low Stock Items</h3>
            <?php
            $lowStock = $pdo->query("SELECT name, stock_quantity FROM products WHERE stock_quantity <= 5 ORDER BY stock_quantity ASC LIMIT 5")->fetchAll();
            if (count($lowStock) > 0): ?>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <?php foreach ($lowStock as $item): ?>
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 0.5rem; border-bottom: 1px solid var(--glass-border);">
                            <span
                                style="font-weight: 600; font-size: 0.9rem;"><?php echo htmlspecialchars($item['name']); ?></span>
                            <span
                                style="font-size: 0.8rem; background: <?php echo $item['stock_quantity'] == 0 ? '#fee2e2' : '#fef9c3'; ?>; color: <?php echo $item['stock_quantity'] == 0 ? '#991b1b' : '#854d0e'; ?>; padding: 0.2rem 0.5rem; border-radius: 4px; font-weight: 700;">
                                <?php echo $item['stock_quantity']; ?> left
                            </span>
                        </div>
                    <?php endforeach; ?>
                    <a href="admin_products.php"
                        style="font-size: 0.8rem; color: var(--accent-color); font-weight: 700; text-align: center;">View
                        All Inventory</a>
                </div>
            <?php else: ?>
                <p style="color: var(--text-light); text-align: center; font-size: 0.9rem;">All items are well stocked!
                </p>
            <?php endif; ?>
        </div>
    </div>

    <div
        style="background: var(--surface-color); border-radius: var(--border-radius-lg); padding: 2.5rem; margin-top: 3rem; box-shadow: var(--shadow-lg); border: 1px solid rgba(15, 23, 42, 0.05);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h3 style="font-size: 1.5rem; font-family: 'Playfair Display', serif;">Member Journal</h3>
            <a href="admin_users.php"
                style="font-size: 0.8rem; font-weight: 600; color: var(--accent-color); text-decoration: none;">VIEW ALL
                RECORDS</a>
        </div>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: separate; border-spacing: 0 0.5rem; text-align: left;">
                <thead>
                    <tr>
                        <th
                            style="padding: 1rem; color: var(--text-light); font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #f1f5f9;">
                            Identity</th>
                        <th
                            style="padding: 1rem; color: var(--text-light); font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #f1f5f9;">
                            Designation</th>
                        <th
                            style="padding: 1rem; color: var(--text-light); font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #f1f5f9;">
                            Contact</th>
                        <th
                            style="padding: 1rem; color: var(--text-light); font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid #f1f5f9;">
                            Onboarding</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5");
                    while ($row = $stmt->fetch()) {
                        echo "<tr>";
                        echo "<td style='padding: 1.25rem 1rem; background: #fafafa; border-radius: 8px 0 0 8px; font-weight: 700; color: var(--primary-color);'>#" . $row['id'] . "</td>";
                        echo "<td style='padding: 1.25rem 1rem; background: #fafafa; font-weight: 600;'>" . htmlspecialchars($row['username']) . "</td>";
                        echo "<td style='padding: 1.25rem 1rem; background: #fafafa; color: var(--text-light); font-size: 0.9rem;'>" . htmlspecialchars($row['email']) . "</td>";
                        echo "<td style='padding: 1.25rem 1rem; background: #fafafa; border-radius: 0 8px 8px 0; color: var(--text-light); font-size: 0.9rem;'>" . date('M d, Y', strtotime($row['created_at'])) . "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    </div>
    </div>

    <script>


        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($chartLabels); ?>,
                datasets: [{
                    label: 'Revenue (₹)',
                    data: <?php echo json_encode($chartValues); ?>,
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#10b981',
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f3f4f6' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        const ctxTop = document.getElementById('topProductsChart').getContext('2d');
        new Chart(ctxTop, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($topLabels); ?>,
                datasets: [{
                    label: 'Units Sold',
                    data: <?php echo json_encode($topValues); ?>,
                    backgroundColor: 'rgba(236, 72, 153, 0.6)',
                    borderColor: '#ec4899',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f3f4f6' } },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
</body>

</html>