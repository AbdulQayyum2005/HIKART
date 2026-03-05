<?php
session_start();
require 'db.php';
require 'csrf_helper.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - AdminPanel</title>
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
                        Add New Product</h2>
                    <p style="color: var(--text-light); font-weight: 500;">Add a new product to your inventory.</p>
                </div>
                <a href="admin_products.php"
                    style="color: var(--text-light); font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 0.5rem;"
                    class="hover-opacity">
                    <i class="fas fa-arrow-left"></i> Back to Inventory
                </a>
            </div>

            <form action="product_process.php" method="POST" enctype="multipart/form-data">
                <?php csrf_field(); ?>
                <input type="hidden" name="action" value="add">

                <div class="form-section-title">Basic Information</div>

                <div class="form-group">
                    <label style="font-weight: 700; margin-bottom: 0.75rem; display: block;">Product Name</label>
                    <input type="text" name="name" class="input-pill" required placeholder="e.g. Silk Evening Gown">
                </div>

                <div class="form-group">
                    <label style="font-weight: 700; margin-bottom: 0.75rem; display: block;">Detailed
                        Description</label>
                    <textarea name="description" rows="5" class="input-pill" style="width: 100%; resize: none;"
                        placeholder="Describe the material, fit, and luxury details..."></textarea>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2.5rem;">
                    <div class="form-group">
                        <label style="font-weight: 700; margin-bottom: 0.75rem; display: block;">Price (₹)</label>
                        <div style="position: relative;">
                            <span
                                style="position: absolute; left: 1.25rem; top: 50%; transform: translateY(-50%); font-weight: 700; color: var(--text-light);">₹</span>
                            <input type="number" name="price" step="0.01" min="0" class="input-pill"
                                style="width: 100%; padding-left: 2.5rem !important;" required placeholder="0.00">
                        </div>
                    </div>

                    <div class="form-group">
                        <label
                            style="font-weight: 700; margin-bottom: 0.75rem; display: block;">Collection/Category</label>
                        <input type="text" name="category" class="input-pill" required placeholder="e.g. Occasion Wear">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2.5rem;">
                    <div class="form-group">
                        <label style="font-weight: 700; margin-bottom: 0.75rem; display: block;">Stock Quantity</label>
                        <input type="number" name="stock_quantity" value="10" min="0" class="input-pill"
                            style="width: 100%;" required>
                    </div>

                    <div class="form-group" style="display: flex; align-items: flex-end;">
                        <label
                            style="display: flex; align-items: center; gap: 0.75rem; cursor: pointer; background: #f9fafb; padding: 1rem; border-radius: var(--border-radius-md); border: 1.5px solid #e5e7eb; width: 100%;">
                            <input type="checkbox" name="is_featured"
                                style="width: 1.25rem; height: 1.25rem; accent-color: var(--accent-color);">
                            <span style="font-weight: 700; color: var(--primary-color);">Feature on Homepage</span>
                        </label>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 2.5rem;">
                    <label style="font-weight: 700; margin-bottom: 0.75rem; display: block;">Available Sizes</label>
                    <input type="text" name="sizes" class="input-pill"
                        placeholder="e.g. S, M, L, XL or 8, 9, 10 (Comma separated)" style="width: 100%;">
                    <small style="color: var(--text-light); display: block; margin-top: 0.5rem;">Leave empty if sizes
                        are not applicable to this product.</small>
                </div>

                <div class="form-section-title">Visual Representation</div>

                <div class="form-group">
                    <label style="font-weight: 700; margin-bottom: 1rem; display: block;">Main Product Image</label>
                    <div style="border: 2px dashed #e5e7eb; border-radius: var(--border-radius-md); padding: 3rem; text-align: center; background: #fafafa; transition: var(--transition-base);"
                        onmouseover="this.style.borderColor='var(--accent-color)'; this.style.backgroundColor='#f8f9ff';"
                        onmouseout="this.style.borderColor='#e5e7eb'; this.style.backgroundColor='#fafafa';">
                        <input type="file" name="image" accept="image/*" style="display: none;" id="image_upload">
                        <label for="image_upload"
                            style="cursor: pointer; color: var(--accent-color); display: flex; flex-direction: column; align-items: center; gap: 1rem;">
                            <i class="fas fa-camera" style="font-size: 2.5rem;"></i>
                            <span style="font-weight: 700; font-size: 1.1rem;">Upload Main Image</span>
                        </label>
                    </div>
                    <input type="text" name="image_url_text" class="input-pill" placeholder="Or enter image URL here..."
                        style="margin-top: 1rem; width: 100%;">
                </div>

                <div class="form-group" style="margin-top: 2rem;">
                    <label style="font-weight: 700; margin-bottom: 1rem; display: block;">Gallery Images
                        (Multiple)</label>
                    <div
                        style="border: 2px dashed #e5e7eb; border-radius: var(--border-radius-md); padding: 2rem; text-align: center; background: #fafafa; transition: var(--transition-base);">
                        <input type="file" name="gallery[]" accept="image/*" multiple style="display: none;"
                            id="gallery_upload">
                        <label for="gallery_upload"
                            style="cursor: pointer; color: var(--text-light); display: flex; flex-direction: column; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-images" style="font-size: 1.5rem;"></i>
                            <span style="font-weight: 600;">Click to select multiple gallery images</span>
                        </label>
                    </div>
                    <p id="gallery_status"
                        style="font-size: 0.8rem; color: var(--accent-color); margin-top: 0.5rem; font-weight: 600;">
                    </p>
                </div>

                <div style="margin-top: 4rem; display: flex; gap: 1.5rem;">
                    <button type="submit" class="btn-primary" style="flex: 2; padding: 1.25rem; font-size: 1.1rem;">
                        <i class="fas fa-save" style="margin-right: 0.5rem;"></i> Publish to Catalog
                    </button>
                    <a href="admin_products.php" class="btn-secondary"
                        style="flex: 1; display: flex; align-items: center; justify-content: center; text-decoration: none; background: #f3f4f6; color: var(--text-color); border: none;">
                        Discard
                    </a>
                </div>
            </form>
        </div>
    </div>
    <script>
        document.getElementById('gallery_upload').addEventListener('change', function () {
            const count = this.files.length;
            document.getElementById('gallery_status').innerText = count + " images selected for gallery.";
        });

        document.getElementById('image_upload').addEventListener('change', function () {
            if (this.files.length > 0) {
                const label = this.parentElement.querySelector('label span');
                label.innerText = "Re-upload: " + this.files[0].name;
                label.style.color = 'var(--success-color)';
            }
        });
    </script>

</body>

</html>