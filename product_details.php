<?php
session_start();
require 'db.php';

if (!isset($_GET['id'])) {
    header("Location: home.php");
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

// Check Wishlist Status
$is_favorite = false;
if (isset($_SESSION['user_id'])) {
    $stmt_wish = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
    $stmt_wish->execute([$_SESSION['user_id'], $id]);
    $is_favorite = $stmt_wish->rowCount() > 0;
}

// Fetch Reviews
$stmt_reviews = $pdo->prepare("
    SELECT r.*, u.username 
    FROM reviews r 
    JOIN users u ON r.user_id = u.id 
    WHERE r.product_id = ? 
    ORDER BY r.created_at DESC
");
$stmt_reviews->execute([$id]);
$reviews = $stmt_reviews->fetchAll();

// Fetch Gallery Images
$stmt_gallery = $pdo->prepare("SELECT image_url FROM product_images WHERE product_id = ?");
$stmt_gallery->execute([$id]);
$gallery = $stmt_gallery->fetchAll();
// Add primary image to gallery as first item
array_unshift($gallery, ['image_url' => $product['image_url']]);

// Calculate Average Rating
$avg_rating = 0;
if (count($reviews) > 0) {
    $sum = 0;
    foreach ($reviews as $r)
        $sum += $r['rating'];
    $avg_rating = round($sum / count($reviews), 1);
}

// Fetch Related Products
$stmt_related = $pdo->prepare("SELECT * FROM products WHERE category = ? AND id != ? LIMIT 4");
$stmt_related->execute([$product['category'], $id]);
$related_products = $stmt_related->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Hikart Apparel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .star-filled {
            color: #fbbf24;
        }

        .star-empty {
            color: #d1d5db;
        }

        /* Gallery Styles */
        .gallery-container {
            position: relative;
        }

        .main-image-container {
            width: 100%;
            height: 500px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f9fafb;
        }

        .main-image-container img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        .thumbnails-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
            gap: 10px;
            padding: 1rem;
            background: white;
        }

        .thumbnail {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.2s;
        }

        .thumbnail:hover,
        .thumbnail.active {
            border-color: var(--accent-color);
            opacity: 0.8;
        }

        .stock-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }

        .in-stock {
            background: #dcfce7;
            color: #166534;
        }

        .low-stock {
            background: #fef9c3;
            color: #854d0e;
        }

        .out-of-stock {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Size Chart Modal */
        .size-chart-modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
        }

        .size-chart-content {
            background-color: white;
            margin: 5% auto;
            padding: 2.5rem;
            border-radius: var(--border-radius-lg);
            width: 90%;
            max-width: 600px;
            box-shadow: var(--shadow-lg);
            position: relative;
            animation: modalSlideUp 0.4s ease-out;
        }

        @keyframes modalSlideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .close-size-chart {
            position: absolute;
            right: 1.5rem;
            top: 1.5rem;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--text-light);
            transition: var(--transition-base);
        }

        .close-size-chart:hover {
            color: var(--primary-color);
        }

        .size-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1.5rem;
        }

        .size-table th,
        .size-table td {
            padding: 1rem;
            text-align: center;
            border-bottom: 1px solid #f3f4f6;
        }

        .size-table th {
            background: #f8fafc;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.8rem;
            color: var(--text-light);
        }

        .size-table tr:hover {
            background: #f8fafc;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar fixed-top" id="mainNavbar">
        <div class="container nav-content">
            <a href="home.php" class="nav-brand">HIKART</a>
            <div class="nav-links">
                <a href="home.php">Shop</a>
                <?php if (isset($_SESSION['admin_id'])): ?>
                    <a href="admin_dashboard.php" style="color: var(--accent-color);">Admin Panel</a>
                <?php endif; ?>
                <a href="cart.php" style="position: relative;">
                    <i class="fas fa-shopping-cart"></i>
                    <?php
                    $cart_count = 0;
                    if (isset($_SESSION['cart'])) {
                        foreach ($_SESSION['cart'] as $item) {
                            $cart_count += $item['quantity'];
                        }
                    }
                    if ($cart_count > 0):
                        ?>
                        <span
                            style="position: absolute; top: -8px; right: -8px; background: var(--error-color); color: white; border-radius: 50%; padding: 2px 6px; font-size: 0.75rem;">
                            <?php echo $cart_count; ?>
                        </span>
                    <?php endif; ?>
                </a>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="dropdown">
                        <button class="dropbtn">
                            <i class="fas fa-user-circle"></i>
                            <?php echo htmlspecialchars($_SESSION['username']); ?>
                        </button>
                        <div class="dropdown-content">
                            <a href="loyalty.php"><i class="fas fa-star"></i> Loyalty Program</a>
                            <a href="my_orders.php"><i class="fas fa-box"></i> My Orders</a>
                            <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
                            <a href="logout.php" style="color: var(--error-color);"><i class="fas fa-sign-out-alt"></i>
                                Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="login.php">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container" style="margin-top: 4rem; margin-bottom: 6rem;">
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success" style="border-radius: var(--border-radius-md); font-weight: 500;">
                <?php echo $_SESSION['success'];
                unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error" style="border-radius: var(--border-radius-md); font-weight: 500;">
                <?php echo $_SESSION['error'];
                unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <div class="glass-panel" style="overflow: hidden; border-color: var(--glass-border);">
            <div style="display: flex; flex-wrap: wrap;">
                <div style="flex: 1.2; min-width: 300px; background: rgba(255,255,255,0.02);" class="gallery-container">
                    <div class="main-image-container" style="background: transparent;">
                        <img id="mainImage" src="<?php echo htmlspecialchars($product['image_url']); ?>"
                            alt="<?php echo htmlspecialchars($product['name']); ?>" style="padding: 2rem;">
                    </div>
                    <?php if (count($gallery) > 1): ?>
                        <div class="thumbnails-grid">
                            <?php foreach ($gallery as $index => $img): ?>
                                <img src="<?php echo htmlspecialchars($img['image_url']); ?>"
                                    class="thumbnail <?php echo $index === 0 ? 'active' : ''; ?>"
                                    onclick="changeMainImage('<?php echo htmlspecialchars($img['image_url']); ?>', this)">
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div style="flex: 1; padding: 2.5rem 1.5rem; min-width: 300px; display: flex; flex-direction: column;">
                    <nav style="margin-bottom: 1rem;">
                        <span
                            style="color: var(--accent-color); font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; font-size: 0.75rem;">
                            <?php echo htmlspecialchars($product['category']); ?>
                        </span>
                    </nav>

                    <h1
                        style="font-size: clamp(1.75rem, 5vw, 2.5rem); font-weight: 800; letter-spacing: -0.03em; margin-bottom: 1rem; color: var(--primary-color);">
                        <?php echo htmlspecialchars($product['name']); ?>
                    </h1>

                    <div
                        style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem; flex-wrap: wrap;">
                        <div class="star-rating" style="font-size: 0.875rem;">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?php echo $i <= $avg_rating ? 'star-filled' : 'star-empty'; ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <span style="color: var(--text-light); font-size: 0.875rem; font-weight: 600;">
                            <?php echo $avg_rating; ?> / 5 (<?php echo count($reviews); ?> Reviews)
                        </span>
                    </div>

                    <?php
                    $stock = $product['stock_quantity'] ?? 10;
                    if ($stock > 5): ?>
                        <div class="stock-badge in-stock"><i class="fas fa-check-circle"></i> In Stock</div>
                    <?php elseif ($stock > 0): ?>
                        <div class="stock-badge low-stock"><i class="fas fa-exclamation-triangle"></i> Only
                            <?php echo $stock; ?> left!
                        </div>
                    <?php else: ?>
                        <div class="stock-badge out-of-stock"><i class="fas fa-times-circle"></i> Out of Stock</div>
                    <?php endif; ?>

                    <div
                        style="font-size: 2rem; font-weight: 800; color: var(--primary-color); margin-bottom: 2rem; letter-spacing: -0.02em;">
                        ₹<?php echo number_format($product['price'], 2); ?>
                    </div>

                    <?php if (!empty($product['sizes'])): ?>
                        <div style="margin-bottom: 2.5rem;">
                            <div
                                style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                                <h3
                                    style="font-size: 0.75rem; font-weight: 800; text-transform: uppercase; color: var(--text-light); letter-spacing: 0.05em; margin: 0;">
                                    Select Size: <span id="selected-size-display" style="color: var(--accent-color); font-weight: 700;">Please Choose</span></h3>
                                <button type="button" id="openSizeChart"
                                    style="background: none; border: none; color: var(--accent-color); font-weight: 700; font-size: 0.75rem; cursor: pointer; text-decoration: underline;">Size
                                    Chart</button>
                            </div>
                            <div class="size-selection">
                                <?php
                                $sizes = explode(',', $product['sizes']);
                                foreach ($sizes as $index => $size_val):
                                    $size_val = trim($size_val);
                                    if (empty($size_val))
                                        continue;
                                    ?>
                                    <label class="size-pill" style="position: relative;">
                                        <input type="radio" name="size" value="<?php echo htmlspecialchars($size_val); ?>" required style="position: absolute; opacity: 0; width: 0; height: 0;">
                                        <span class="size-name"><?php echo htmlspecialchars($size_val); ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div style="margin-bottom: 2.5rem;">
                        <h3
                            style="font-size: 0.75rem; font-weight: 800; text-transform: uppercase; color: var(--text-light); margin-bottom: 1rem; letter-spacing: 0.05em;">
                            Description</h3>
                        <p style="color: var(--text-color); line-height: 1.7; font-size: 1rem; opacity: 0.85;">
                            <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                        </p>
                    </div>

                    <form action="cart_process.php" method="POST" style="margin-top: auto;">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

                        <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                            <div style="width: 80px;">
                                <input type="number" name="quantity" value="1" min="1" max="<?php echo $stock; ?>" <?php echo $stock <= 0 ? 'disabled' : ''; ?>
                                    style="width: 100%; height: 50px; text-align: center; font-weight: 700; border-radius: var(--border-radius-md); border: 2px solid #f3f4f6; font-size: 1.1rem;">
                            </div>
                            <button type="submit" class="btn-secondary w-full-mobile" <?php echo $stock <= 0 ? 'disabled' : ''; ?>
                                style="flex: 1; min-width: 160px; height: 50px; display: flex; align-items: center; justify-content: center; gap: 0.5rem; font-weight: 700; border: 2px solid var(--primary-color);">
                                <i class="fas fa-shopping-bag"></i> Add to Cart
                            </button>
                            <button type="submit" name="buy_now" value="1" class="btn-primary w-full-mobile" <?php echo $stock <= 0 ? 'disabled' : ''; ?>
                                style="flex: 1.2; min-width: 180px; height: 50px; display: flex; align-items: center; justify-content: center; gap: 0.5rem; background: var(--accent-color); border: none;">
                                <i class="fas fa-bolt"></i> Buy Now
                            </button>
                            <button type="button" class="btn-wishlist" data-id="<?php echo $product['id']; ?>"
                                style="width: 50px; height: 50px; border: 2px solid #f3f4f6; border-radius: var(--border-radius-md); background: white; color: var(--error-color); cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
                                <i class="<?php echo $is_favorite ? 'fas' : 'far'; ?> fa-heart"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Reviews Section -->
        <div class="container" style="margin-top: 3rem; max-width: 800px; margin-left: 0;">
            <h2 class="mb-6">Customer Reviews</h2>

            <!-- Add Review Form -->
            <?php if (isset($_SESSION['user_id'])): ?>
                <div
                    style="background: white; padding: 2rem; border-radius: 1rem; box-shadow: var(--shadow-sm); margin-bottom: 2rem;">
                    <h3 class="mb-4">Write a Review</h3>
                    <form action="review_process.php" method="POST">
                        <input type="hidden" name="action" value="add_review">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

                        <div class="form-group">
                            <label>Rating</label>
                            <div class="rating-input"
                                style="justify-content: flex-end; flex-direction: row-reverse; display: inline-flex;">
                                <input type="radio" name="rating" id="star5" value="5" required>
                                <label for="star5" title="5 stars"></label>
                                <input type="radio" name="rating" id="star4" value="4">
                                <label for="star4" title="4 stars"></label>
                                <input type="radio" name="rating" id="star3" value="3">
                                <label for="star3" title="3 stars"></label>
                                <input type="radio" name="rating" id="star2" value="2">
                                <label for="star2" title="2 stars"></label>
                                <input type="radio" name="rating" id="star1" value="1">
                                <label for="star1" title="1 star"></label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="comment">Your Review</label>
                            <textarea name="comment" id="comment" rows="3" required placeholder="Share your thoughts..."
                                style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem;"></textarea>
                        </div>
                        <button type="submit" class="btn-primary">Submit Review</button>
                    </form>
                </div>
            <?php else: ?>
                <div class="alert" style="background: #e0f2fe; color: #0369a1; margin-bottom: 2rem;">
                    Please <a href="login.php" style="text-decoration: underline; color: inherit;">login</a> to write a
                    review.
                </div>
            <?php endif; ?>

            <!-- Reviews List -->
            <div style="background: white; padding: 0 2rem; border-radius: 1rem; box-shadow: var(--shadow-sm);">
                <?php if (count($reviews) > 0): ?>
                    <?php foreach ($reviews as $review): ?>
                        <div class="review-card">
                            <div class="review-header">
                                <div class="review-user">
                                    <i class="fas fa-user-circle" style="color: var(--text-light); margin-right: 0.5rem;"></i>
                                    <?php echo htmlspecialchars($review['username']); ?>
                                </div>
                                <div class="review-date">
                                    <?php echo date('M j, Y', strtotime($review['created_at'])); ?>
                                </div>
                            </div>
                            <div class="star-rating" style="font-size: 0.875rem; margin-bottom: 0.5rem;">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i
                                        class="fas fa-star <?php echo $i <= $review['rating'] ? 'star-filled' : 'star-empty'; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <p style="color: var(--text-color);">
                                <?php echo nl2br(htmlspecialchars($review['comment'])); ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="padding: 2rem; text-align: center; color: var(--text-light);">
                        No reviews yet. Be the first to review!
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <!-- Related Products -->
        <?php if (count($related_products) > 0): ?>
            <section class="container" style="margin-top: 6rem;">
                <h2 style="font-size: 2rem; font-weight: 800; margin-bottom: 3rem; text-align: center;">Related <span
                        style="color: var(--accent-color);">Products</span></h2>
                <div class="product-grid">
                    <?php foreach ($related_products as $rel): ?>
                        <div class="product-card">
                            <div class="product-image-container">
                                <a href="product_details.php?id=<?php echo $rel['id']; ?>">
                                    <img src="<?php echo htmlspecialchars($rel['image_url']); ?>" class="product-image"
                                        alt="<?php echo htmlspecialchars($rel['name']); ?>">
                                </a>
                            </div>
                            <div class="product-info">
                                <span class="product-category"><?php echo htmlspecialchars($rel['category']); ?></span>
                                <h3 class="product-title"><a
                                        href="product_details.php?id=<?php echo $rel['id']; ?>"><?php echo htmlspecialchars($rel['name']); ?></a>
                                </h3>
                                <p class="product-price">₹<?php echo number_format($rel['price'], 2); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

    </div>

    <!-- Toast Container -->
    <div class="toast-container" id="toast-container"></div>
    <form id="csrf-form">
        <?php csrf_field(); ?>
    </form>

    <!-- Size Chart Modal -->
    <div id="sizeChartModal" class="size-chart-modal">
        <div class="size-chart-content">
            <span class="close-size-chart">&times;</span>
            <h2 style="font-weight: 800; margin-bottom: 0.5rem;">Size Guide</h2>
            <p style="color: var(--text-light); font-size: 0.9rem; margin-bottom: 2rem;">All measurements are in inches
                unless otherwise stated.</p>

            <table class="size-table">
                <thead>
                    <tr>
                        <th>Size</th>
                        <th>Chest</th>
                        <th>Waist</th>
                        <th>Hip</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>S</strong></td>
                        <td>34-36</td>
                        <td>28-30</td>
                        <td>35-37</td>
                    </tr>
                    <tr>
                        <td><strong>M</strong></td>
                        <td>38-40</td>
                        <td>32-34</td>
                        <td>39-41</td>
                    </tr>
                    <tr>
                        <td><strong>L</strong></td>
                        <td>42-44</td>
                        <td>36-38</td>
                        <td>43-45</td>
                    </tr>
                    <tr>
                        <td><strong>XL</strong></td>
                        <td>46-48</td>
                        <td>40-42</td>
                        <td>47-49</td>
                    </tr>
                    <tr>
                        <td><strong>XXL</strong></td>
                        <td>50-52</td>
                        <td>44-46</td>
                        <td>51-53</td>
                    </tr>
                </tbody>
            </table>

            <div
                style="margin-top: 2rem; padding: 1rem; background: #f0fdf4; border-radius: 0.5rem; font-size: 0.85rem; color: #166534;">
                <i class="fas fa-info-circle"></i> <strong>Pro Tip:</strong> For the best fit, measure yourself over
                your undergarments.
            </div>
        </div>
    </div>

    <script>
        // Size Selection Logic
        const sizePills = document.querySelectorAll('.size-pill');
        const sizeDisplay = document.getElementById('selected-size-display');
        
        sizePills.forEach(pill => {
            pill.addEventListener('click', function() {
                sizePills.forEach(p => p.classList.remove('active'));
                this.classList.add('active');
                const radio = this.querySelector('input[type="radio"]');
                if (radio) {
                    radio.checked = true;
                    if (sizeDisplay) sizeDisplay.innerText = radio.value;
                }
            });
        });

        // Size Chart Modal Logic
        const sizeModal = document.getElementById('sizeChartModal');
        const openSizeBtn = document.getElementById('openSizeChart');
        const closeSizeBtn = document.querySelector('.close-size-chart');

        if (openSizeBtn) {
            openSizeBtn.onclick = function () {
                sizeModal.style.display = "block";
                document.body.style.overflow = "hidden"; // Prevent scrolling
            }
        }

        closeSizeBtn.onclick = function () {
            sizeModal.style.display = "none";
            document.body.style.overflow = "auto";
        }

        window.onclick = function (event) {
            if (event.target == sizeModal) {
                sizeModal.style.display = "none";
                document.body.style.overflow = "auto";
            }
        }

        function changeMainImage(src, thumb) {
            document.getElementById('mainImage').src = src;
            document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
            thumb.classList.add('active');
        }

        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = `toast ${type}`;
            toast.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i> ${message}`;
            container.appendChild(toast);
            toast.offsetHeight;
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        const csrfTokenElement = document.querySelector('#csrf-form input[name="csrf_token"]');
        const csrfToken = csrfTokenElement ? csrfTokenElement.value : '';

        // Wishlist AJAX
        const wishlistBtn = document.querySelector('.btn-wishlist');
        if (wishlistBtn) {
            wishlistBtn.addEventListener('click', function () {
                const id = this.dataset.id;
                const icon = this.querySelector('i');
                const isActive = icon.classList.contains('fas'); // fas means it's already in wishlist
                const action = isActive ? 'remove' : 'add';

                const formData = new FormData();
                formData.append('action', action);
                formData.append('product_id', id);

                fetch('wishlist_process.php', {
                    method: 'POST',
                    body: formData
                })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            showToast(data.message);
                            if (action === 'add') {
                                icon.classList.remove('far');
                                icon.classList.add('fas');
                            } else {
                                icon.classList.remove('fas');
                                icon.classList.add('far');
                            }
                        } else {
                            showToast(data.message, 'error');
                        }
                    })
                    .catch(err => console.error('Error:', err));
            });
        }

        const form = document.querySelector('form[action="cart_process.php"]');
        const addCartBtn = form ? form.querySelector('.btn-secondary') : null;

        if (addCartBtn) {
            addCartBtn.addEventListener('click', function (e) {
                e.preventDefault();
                const formData = new FormData(form);

                if (!formData.get('size')) {
                    showToast('Please select a size first!', 'error');
                    // Focus the size selection area
                    const sizeSelection = document.querySelector('.size-selection');
                    if (sizeSelection) {
                        sizeSelection.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        sizeSelection.style.outline = '2px solid var(--error-color)';
                        sizeSelection.style.borderRadius = 'var(--border-radius-md)';
                        setTimeout(() => sizeSelection.style.outline = 'none', 2000);
                    }
                    return;
                }

                fetch('cart_ajax.php', {
                    method: 'POST',
                    body: formData
                })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            showToast(data.message);
                            const cartCount = document.querySelector('.fa-shopping-cart + span');
                            if (cartCount) {
                                cartCount.innerText = data.cart_count;
                            } else {
                                const cartIcon = document.querySelector('.fa-shopping-cart');
                                const badge = document.createElement('span');
                                badge.style.cssText = 'position: absolute; top: -8px; right: -8px; background: var(--error-color); color: white; border-radius: 50%; padding: 2px 6px; font-size: 0.75rem;';
                                badge.innerText = data.cart_count;
                                if (cartIcon && cartIcon.parentNode) cartIcon.parentNode.appendChild(badge);
                            }
                        } else {
                            showToast(data.message, 'error');
                        }
                    });
            });
        }

        if (form) {
            form.addEventListener('submit', function(e) {
                const formData = new FormData(this);
                if (!formData.get('size')) {
                    e.preventDefault();
                    showToast('Please select a size first!', 'error');
                    const sizeSelection = document.querySelector('.size-selection');
                    if (sizeSelection) {
                        sizeSelection.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        sizeSelection.style.outline = '2px solid var(--error-color)';
                        setTimeout(() => sizeSelection.style.outline = 'none', 2000);
                    }
                }
            });
        }

        const navbar = document.getElementById('mainNavbar');
        if (navbar) {
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });
        }
    </script>
</body>

</html>