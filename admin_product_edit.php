<?php
session_start();
require 'db.php';
require 'csrf_helper.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: admin_products.php");
    exit();
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    echo "Product not found.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - AdminPanel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        .form-card {
            background: var(--surface-color);
            border-radius: var(--border-radius-lg);
            padding: 3.5rem;
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(15, 23, 42, 0.08);
            margin: 4rem auto;
            max-width: 800px;
            animation: fadeIn 0.6s ease-out;
        }

        .input-pill {
            padding: 1rem 1.25rem !important;
            border-radius: var(--border-radius-md) !important;
            border: 1px solid var(--glass-border) !important;
            font-size: 1rem !important;
            transition: var(--transition-base) !important;
        }

        .input-pill:focus {
            border-color: var(--accent-color) !important;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1) !important;
            outline: none !important;
        }

        .form-section-title {
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-light);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-section-title::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--glass-border);
        }
    </style>
</head>

<body>
    <nav class="navbar sticky">
        <div class="container nav-content">
            <a href="admin_dashboard.php" class="nav-brand">AdminPanel</a>
            <div class="nav-links">
                <a href="admin_dashboard.php">Overview</a>
                <a href="admin_products.php">Products</a>
                <a href="admin_orders.php">Orders</a>
                <a href="admin_users.php">Users</a>

                <a href="logout.php" style="color: var(--error-color);">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="form-card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 3rem;">
                <div>
                    <h2
                        style="font-size: 2rem; font-weight: 800; letter-spacing: -0.04em; color: var(--primary-color);">
                        Update Product</h2>
                    <p style="color: var(--text-light); font-weight: 500;">Modify existing product details.</p>
                </div>
                <a href="admin_products.php"
                    style="color: var(--text-light); font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 0.5rem;"
                    class="hover-opacity">
                    <i class="fas fa-arrow-left"></i> Back to Inventory
                </a>
            </div>

            <form action="product_process.php" method="POST" enctype="multipart/form-data">
                <?php csrf_field(); ?>
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="id" value="<?php echo $product['id']; ?>">

                <div class="form-section-title">Essential Details</div>

                <div class="form-group">
                    <label style="font-weight: 700; margin-bottom: 0.75rem; display: block;">Product Name</label>
                    <input type="text" name="name" class="input-pill" required
                        value="<?php echo htmlspecialchars($product['name']); ?>">
                </div>

                <div class="form-group">
                    <label style="font-weight: 700; margin-bottom: 0.75rem; display: block;">Detailed
                        Description</label>
                    <textarea name="description" rows="5" class="input-pill" style="width: 100%; resize: none;"
                        placeholder="Describe the product..."><?php echo htmlspecialchars($product['description']); ?></textarea>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2.5rem;">
                    <div class="form-group">
                        <label style="font-weight: 700; margin-bottom: 0.75rem; display: block;">Price (₹)</label>
                        <div style="position: relative;">
                            <span
                                style="position: absolute; left: 1.25rem; top: 50%; transform: translateY(-50%); font-weight: 700; color: var(--text-light);">₹</span>
                            <input type="number" name="price" step="0.01" min="0" class="input-pill"
                                style="width: 100%; padding-left: 2.5rem !important;" required
                                value="<?php echo number_format($product['price'], 2, '.', ''); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label
                            style="font-weight: 700; margin-bottom: 0.75rem; display: block;">Collection/Category</label>
                        <input type="text" name="category" class="input-pill" required
                            value="<?php echo htmlspecialchars($product['category']); ?>">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2.5rem;">
                    <div class="form-group">
                        <label style="font-weight: 700; margin-bottom: 0.75rem; display: block;">Stock Quantity</label>
                        <input type="number" name="stock_quantity"
                            value="<?php echo $product['stock_quantity'] ?? 10; ?>" min="0" class="input-pill"
                            style="width: 100%;" required>
                    </div>

                    <div class="form-group" style="display: flex; align-items: flex-end;">
                        <label
                            style="display: flex; align-items: center; gap: 0.75rem; cursor: pointer; background: #f9fafb; padding: 1rem; border-radius: var(--border-radius-md); border: 1.5px solid #e5e7eb; width: 100%;">
                            <input type="checkbox" name="is_featured" <?php echo $product['is_featured'] ? 'checked' : ''; ?> style="width: 1.25rem; height: 1.25rem; accent-color: var(--accent-color);">
                            <span style="font-weight: 700; color: var(--primary-color);">Feature on Homepage</span>
                        </label>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 2.5rem;">
                    <label style="font-weight: 700; margin-bottom: 0.75rem; display: block;">Available Sizes</label>
                    <input type="text" name="sizes" class="input-pill"
                        value="<?php echo htmlspecialchars($product['sizes'] ?? ''); ?>"
                        placeholder="e.g. S, M, L, XL (Comma separated)" style="width: 100%;">
                    <small style="color: var(--text-light); display: block; margin-top: 0.5rem;">Leave empty if sizes
                        are not applicable.</small>
                </div>

                <div class="form-section-title">Visual Identity</div>

                <div style="display: flex; gap: 2rem; align-items: flex-start; margin-bottom: 2rem;">
                    <div style="flex: 0 0 150px;">
                        <label style="font-weight: 700; margin-bottom: 1rem; display: block;">Current Main</label>
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="Current"
                            style="width: 150px; height: 150px; object-fit: cover; border-radius: var(--border-radius-md); box-shadow: var(--shadow-sm); border: 4px solid #fff;">
                    </div>
                    <div style="flex: 1;">
                        <label style="font-weight: 700; margin-bottom: 1rem; display: block;">Change Main Image</label>
                        <div
                            style="border: 2px dashed #e5e7eb; border-radius: var(--border-radius-md); padding: 2rem; text-align: center; background: #fafafa;">
                            <input type="file" name="image" accept="image/*" style="display: none;" id="image_upload">
                            <label for="image_upload"
                                style="cursor: pointer; color: var(--accent-color); display: flex; flex-direction: column; align-items: center; gap: 0.5rem;">
                                <i class="fas fa-sync-alt" style="font-size: 1.5rem;"></i>
                                <span style="font-weight: 700;" id="main_upload_label">Replace Main Image</span>
                            </label>
                        </div>
                        <input type="text" name="image_url_text" class="input-pill" placeholder="Or enter URL..."
                            style="margin-top: 1rem; width: 100%;"
                            value="<?php echo htmlspecialchars($product['image_url']); ?>">
                    </div>
                </div>

                <div class="form-group" style="margin-top: 2rem;">
                    <label style="font-weight: 700; margin-bottom: 1rem; display: block;">Add More Gallery
                        Images</label>
                    <div
                        style="border: 2px dashed #e5e7eb; border-radius: var(--border-radius-md); padding: 2rem; text-align: center; background: #fafafa;">
                        <input type="file" name="gallery[]" accept="image/*" multiple style="display: none;"
                            id="gallery_upload">
                        <label for="gallery_upload"
                            style="cursor: pointer; color: var(--text-light); display: flex; flex-direction: column; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-images" style="font-size: 1.5rem;"></i>
                            <span style="font-weight: 600;">Click to select multiple images</span>
                        </label>
                    </div>
                    <p id="gallery_status"
                        style="font-size: 0.8rem; color: var(--accent-color); margin-top: 0.5rem; font-weight: 600;">
                    </p>
                </div>

                <?php
                $stmt_gal = $pdo->prepare("SELECT * FROM product_images WHERE product_id = ?");
                $stmt_gal->execute([$id]);
                $gallery = $stmt_gal->fetchAll();
                if (count($gallery) > 0):
                    ?>
                    <div style="margin-top: 2rem;">
                        <label style="font-weight: 700; margin-bottom: 1rem; display: block;">Existing Gallery</label>
                        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                            <?php foreach ($gallery as $img): ?>
                                <div style="position: relative;">
                                    <img src="<?php echo htmlspecialchars($img['image_url']); ?>"
                                        style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid #e5e7eb;">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div style="margin-top: 4rem; display: flex; gap: 1.5rem;">
                    <button type="submit" class="btn-primary" style="flex: 2; padding: 1.25rem; font-size: 1.1rem;">
                        <i class="fas fa-check-circle" style="margin-right: 0.5rem;"></i> Save Enhancements
                    </button>
                    <a href="admin_products.php" class="btn-secondary"
                        style="flex: 1; display: flex; align-items: center; justify-content: center; text-decoration: none; background: #f3f4f6; color: var(--text-color); border: none;">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
    <script>
        document.getElementById('gallery_upload').addEventListener('change', function () {
            const count = this.files.length;
            document.getElementById('gallery_status').innerText = count + " new images selected for gallery.";
        });

        document.getElementById('image_upload').addEventListener('change', function () {
            if (this.files.length > 0) {
                document.getElementById('main_upload_label').innerText = "Selected: " + this.files[0].name;
                document.getElementById('main_upload_label').style.color = 'var(--success-color)';
            }
        });
    </script>

</body>

</html>