<?php
session_start();
require 'db.php';
require 'csrf_helper.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - AdminPanel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        .admin-table-container {
            background: var(--surface-color);
            border-radius: var(--border-radius-lg);
            padding: 2rem;
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(15, 23, 42, 0.08);
            margin-top: 2rem;
            animation: fadeIn 0.5s ease-out;
        }

        .admin-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 0.75rem;
        }

        .admin-table th {
            padding: 1.25rem 1.5rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-size: 0.75rem;
            color: var(--text-light);
            border-bottom: 2px solid var(--glass-border);
        }

        .admin-table td {
            padding: 1.25rem 1.5rem;
            background: var(--surface-color);
            vertical-align: middle;
            transition: var(--transition-base);
            color: var(--text-color);
        }

        .admin-table tr:hover td {
            background: var(--primary-light);
        }

        .admin-table td:first-child {
            border-radius: var(--border-radius-md) 0 0 var(--border-radius-md);
        }

        .admin-table td:last-child {
            border-radius: 0 var(--border-radius-md) var(--border-radius-md) 0;
        }

        .btn-action {
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius-sm);
            font-weight: 600;
            font-size: 0.875rem;
            text-decoration: none;
            transition: var(--transition-base);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-edit {
            color: var(--accent-color);
            background: rgba(99, 102, 241, 0.1);
        }

        .btn-edit:hover {
            background: var(--accent-color);
            color: white;
        }

        .btn-delete {
            color: var(--error-color);
            background: rgba(239, 68, 68, 0.1);
            border: none;
            cursor: pointer;
        }

        .btn-delete:hover {
            background: var(--error-color);
            color: white;
        }
    </style>
</head>

<body>
    <nav class="navbar sticky">
        <div class="container nav-content">
            <a href="admin_dashboard.php" class="nav-brand">AdminPanel</a>
            <div class="nav-links">
                <a href="admin_dashboard.php">Overview</a>
                <a href="admin_products.php" class="active">Products</a>
                <a href="admin_orders.php">Orders</a>
                <a href="admin_users.php">Users</a>

                <a href="logout.php" style="color: var(--error-color);">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div
            style="display: flex; justify-content: space-between; align-items: flex-end; margin-top: 3rem; margin-bottom: 1rem;">
            <div>
                <h1 style="font-size: 2rem; font-weight: 700; color: var(--text-color);">Products</h1>
                <p style="color: var(--text-light); font-weight: 500;">Manage your store products.</p>
            </div>
            <a href="admin_product_add.php" class="btn-primary" style="padding: 1rem 2rem;">
                <i class="fas fa-plus"></i> Add New Product
            </a>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"
                style="margin-top: 1.5rem; border-radius: var(--border-radius-md); font-weight: 600;">
                <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success'];
                unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error"
                style="margin-top: 1.5rem; border-radius: var(--border-radius-md); font-weight: 600;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $_SESSION['error'];
                unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <div class="admin-table-container">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status / Featured</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 1.25rem;">
                                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="product"
                                        style="width: 64px; height: 64px; object-fit: cover; border-radius: var(--border-radius-md); box-shadow: var(--shadow-sm); border: 2px solid #fff;">
                                    <div>
                                        <div style="font-weight: 700; color: var(--primary-color); font-size: 1.05rem;">
                                            <?php echo htmlspecialchars($product['name']); ?>
                                        </div>
                                        <div
                                            style="font-size: 0.75rem; color: var(--text-light); text-transform: uppercase; letter-spacing: 0.05em;">
                                            ID: #<?php echo $product['id']; ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span
                                    style="background: var(--primary-light); padding: 0.35rem 0.75rem; border-radius: 2rem; font-size: 0.75rem; font-weight: 700; color: var(--text-light);">
                                    <?php echo htmlspecialchars($product['category']); ?>
                                </span>
                            </td>
                            <td style="font-weight: 800; color: var(--primary-color); font-size: 1.15rem;">
                                ₹<?php echo number_format($product['price'], 2); ?>
                            </td>
                            <td>
                                <?php
                                $stock = $product['stock_quantity'] ?? 10;
                                $stock_color = $stock > 5 ? 'var(--success-color)' : ($stock > 0 ? 'var(--warning-color)' : 'var(--error-color)');
                                ?>
                                <span
                                    style="font-weight: 700; color: <?php echo $stock_color; ?>;"><?php echo $stock; ?></span>
                            </td>
                            <td>
                                <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                    <span
                                        style="display: flex; align-items: center; gap: 0.4rem; color: var(--success-color); font-weight: 600; font-size: 0.875rem;">
                                        <span
                                            style="width: 8px; height: 8px; background: var(--success-color); border-radius: 50%;"></span>
                                        Active
                                    </span>
                                    <?php if ($product['is_featured']): ?>
                                        <span
                                            style="font-size: 0.7rem; background: var(--accent-color); color: white; padding: 0.1rem 0.4rem; border-radius: 4px; font-weight: 800; width: fit-content;">FEATURED</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                                    <a href="admin_product_edit.php?id=<?php echo $product['id']; ?>"
                                        class="btn-action btn-edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="product_process.php" method="POST" style="display:inline;">
                                        <?php csrf_field(); ?>
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                        <button type="submit" class="btn-action btn-delete"
                                            onclick="return confirm('Are you sure you want to delete this product? This action cannot be undone.');">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?php if (empty($products)): ?>
                <div class="text-center" style="padding: 4rem; color: var(--text-light);">
                    <i class="fas fa-box-open" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.2;"></i>
                    <p style="font-weight: 500;">No luxury items in your inventory yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <script>

    </script>
</body>

</html>