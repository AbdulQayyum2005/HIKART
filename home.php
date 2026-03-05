<?php
session_start();
require 'db.php';

// Search Logic
// Search & Filter Logic
$search = $_GET['search'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';
$sort = $_GET['sort'] ?? 'newest';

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

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Recommendation Logic
$recommendations = [];
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    // Get last ordered category or wishlist category
    $rec_stmt = $pdo->prepare("
        SELECT category FROM products 
        WHERE id IN (
            SELECT product_id FROM order_items WHERE order_id IN (SELECT id FROM orders WHERE user_id = ?)
            UNION
            SELECT product_id FROM wishlist WHERE user_id = ?
        ) LIMIT 1
    ");
    $rec_stmt->execute([$user_id, $user_id]);
    $rec_cat = $rec_stmt->fetchColumn();

    if ($rec_cat) {
        $rec_stmt = $pdo->prepare("SELECT * FROM products WHERE category = ? AND id NOT IN (SELECT product_id FROM wishlist WHERE user_id = ?) LIMIT 4");
        $rec_stmt->execute([$rec_cat, $user_id]);
        $recommendations = $rec_stmt->fetchAll();
    }
}

if (empty($recommendations)) {
    // Fallback: Random featured or new products
    $rec_stmt = $pdo->query("SELECT * FROM products ORDER BY RAND() LIMIT 4");
    $recommendations = $rec_stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hikart Apparel - Future of Fashion</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .scrolled {
            padding: 0.8rem 0 !important;
            background: rgba(255, 255, 255, 0.9) !important;
            box-shadow: var(--shadow-md);
        }

        .hero-mesh {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--primary-color);
            background-image: radial-gradient(circle at 20% 50%, rgba(16, 185, 129, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(217, 119, 6, 0.1) 0%, transparent 50%);
            z-index: 1;
        }

        .stagger-up {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .stagger-up.active {
            opacity: 1;
            transform: translateY(0);
        }
    </style>

</head>

<body>
    <!-- Navbar -->
    <nav class="navbar" id="mainNavbar">
        <div class="container nav-content">
            <a href="home.php" class="nav-brand">HIKART</a>



            <div class="nav-links">

                <a href="home.php" class="active">Shop</a>
                <?php if (isset($_SESSION['admin_id'])): ?>
                    <a href="admin_dashboard.php" style="color: var(--accent-color);">Admin Panel</a>
                <?php endif; ?>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="my_orders.php">My Orders</a>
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
                            style="position: absolute; top: -10px; right: -12px; background: var(--accent-color); color: white; border-radius: 50%; padding: 2px 6px; font-size: 0.7rem; font-weight: 700; border: 2px solid white;"><?php echo $cart_count; ?></span>
                    <?php endif; ?>
                </a>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="dropdown">
                        <button class="dropbtn">
                            <i class="fas fa-user-circle"></i>
                            <?php echo htmlspecialchars($_SESSION['username']); ?>
                        </button>
                        <div class="dropdown-content">
                            <a href="loyalty.php"><i class="fas fa-gem"></i> Loyalty Program</a>
                            <a href="my_orders.php"><i class="fas fa-box"></i> My Orders</a>
                            <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
                            <a href="logout.php" style="color: var(--error-color);"><i class="fas fa-sign-out-alt"></i>
                                Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php" class="btn-sm">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Newsletter Section -->
    <div class="container" style="margin-top: 4rem;">
        <div class="glass-panel"
            style="padding: 4rem; text-align: center; background: white; border: 1px solid rgba(0,0,0,0.05); box-shadow: var(--shadow-lg); border-radius: var(--border-radius-lg);">
            <h2 style="font-size: 2rem; font-weight: 700; margin-bottom: 1rem; font-family: 'Playfair Display', serif;">
                Elevate Your Style</h2>
            <p
                style="color: var(--text-light); margin-bottom: 2.5rem; max-width: 500px; margin-left: auto; margin-right: auto;">
                Join our inner circle for exclusive previews of new sustainable collections and luxury style guides.</p>
            <form action="newsletter_process.php" method="POST"
                style="display: flex; gap: 0.75rem; max-width: 500px; margin: 0 auto; flex-wrap: wrap;">
                <input type="email" name="email" placeholder="Email Address" required
                    style="flex: 1; padding: 1rem 1.5rem; border: 1.5px solid #e2e8f0; border-radius: var(--border-radius-md); background: #f8fafc; outline: none; transition: var(--transition-base); min-width: 250px;">
                <button type="submit" class="btn-primary" style="padding: 1rem 2.5rem;">Join Hikart</button>
            </form>
        </div>
    </div>
    <!-- Filter Bar -->
    <div class="container" style="margin-top: 3rem;">
        <div
            style="padding: 1.5rem; background: white; border-radius: var(--border-radius-md); box-shadow: var(--shadow-md); border: 1px solid rgba(0,0,0,0.05);">
            <form id="filterForm" action="home.php" method="GET"
                style="display: flex; flex-wrap: wrap; gap: 1.25rem; align-items: center;">
                <div style="display: flex; align-items: center; gap: 1rem; flex: 1; min-width: 250px;">
                    <div style="position: relative; flex: 1;">
                        <input type="number" name="min_price" placeholder="Min ₹" value="<?php echo $min_price; ?>"
                            style="width: 100%; padding: 0.875rem; border: 1.5px solid #f1f5f9; border-radius: 0.5rem; font-size: 0.9rem; background: #f8fafc;">
                    </div>
                    <span style="color: #cbd5e1;">&mdash;</span>
                    <div style="position: relative; flex: 1;">
                        <input type="number" name="max_price" placeholder="Max ₹" value="<?php echo $max_price; ?>"
                            style="width: 100%; padding: 0.875rem; border: 1.5px solid #f1f5f9; border-radius: 0.5rem; font-size: 0.9rem; background: #f8fafc;">
                    </div>
                </div>

                <div style="display: flex; gap: 0.75rem; flex: 1; min-width: 300px;">
                    <select name="sort"
                        style="flex: 1; padding: 0.875rem; border: 1.5px solid #f1f5f9; border-radius: 0.5rem; background: #f8fafc; font-size: 0.9rem; cursor: pointer; color: var(--text-color);">
                        <option value="newest" <?php echo $sort == 'newest' ? 'selected' : ''; ?>>LATEST ARRIVALS</option>
                        <option value="price_asc" <?php echo $sort == 'price_asc' ? 'selected' : ''; ?>>PRICE: LOW TO HIGH
                        </option>
                        <option value="price_desc" <?php echo $sort == 'price_desc' ? 'selected' : ''; ?>>PRICE: HIGH TO
                            LOW</option>
                        <option value="name_asc" <?php echo $sort == 'name_asc' ? 'selected' : ''; ?>>ALPHABETICAL
                        </option>
                    </select>
                    <button type="submit" class="btn-primary" style="padding: 0.875rem 2rem;">FILTER</button>
                    <a href="home.php" class="btn-secondary"
                        style="padding: 0.875rem 1.25rem; display: flex; align-items: center; justify-content: center; border-color: #f1f5f9;">
                        <i class="fas fa-undo-alt" style="font-size: 0.9rem;"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Hero Section -->
    <?php if (empty($search)): ?>
        <header class="hero">
            <div class="hero-mesh"></div>
            <div class="container" style="position: relative; z-index: 2;">
                <div class="stagger-up active">
                    <h1>Simple <span>Elegance.</span></h1>
                    <p>Clean designs. Quality pieces. Your style, simplified.</p>
                    <div style="display: flex; gap: 1.5rem; justify-content: center; flex-wrap: wrap;">
                        <a href="#products" class="btn-primary">Shop Collection</a>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="my_orders.php" class="btn-secondary">View My Orders</a>
                        <?php else: ?>
                            <a href="register.php" class="btn-secondary">New Member?</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </header>
    <?php endif; ?>

    <!-- Categories -->
    <?php if (empty($search)): ?>
        <section class="container" style="margin-top: 5rem;">
            <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 2.5rem;">
                <h2 style="font-size: 2rem; font-weight: 700; font-family: 'Playfair Display', serif;">Curated Categories
                </h2>
                <a href="home.php"
                    style="color: var(--accent-color); font-weight: 600; text-decoration: none; font-size: 0.9rem;">VIEW ALL
                    <i class="fas fa-chevron-right" style="font-size: 0.75rem; margin-left: 0.5rem;"></i></a>
            </div>
            <div
                style="display: flex; gap: 1.5rem; overflow-x: auto; padding: 0.5rem 0.5rem 2rem; scrollbar-width: none; -ms-overflow-style: none;">
                <?php
                $cats = [
                    ['name' => 'T-Shirts', 'icon' => 'shirt'],
                    ['name' => 'Jackets', 'icon' => 'user-tie'],
                    ['name' => 'Pants', 'icon' => 'person-walking'],
                    ['name' => 'Dresses', 'icon' => 'person-dress'],
                    ['name' => 'Shoes', 'icon' => 'socks'],
                    ['name' => 'Sweaters', 'icon' => 'vest']
                ];
                foreach ($cats as $cat): ?>
                    <a href="home.php?search=<?php echo urlencode($cat['name']); ?>"
                        style="min-width: 180px; padding: 2.5rem 2rem; background: white; border-radius: var(--border-radius-lg); text-align: center; text-decoration: none; color: var(--text-color); border: 1px solid rgba(0,0,0,0.03); transition: var(--transition-base); display: flex; flex-direction: column; align-items: center; gap: 1.25rem; box-shadow: var(--shadow-sm);">
                        <div
                            style="width: 64px; height: 64px; background: #f8fafc; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary-color); border: 1px solid #f1f5f9; transition: var(--transition-base);">
                            <i class="fas fa-<?php echo $cat['icon']; ?>" style="font-size: 1.5rem;"></i>
                        </div>
                        <span
                            style="font-weight: 600; font-size: 0.95rem; letter-spacing: 0.02em; text-transform: uppercase;"><?php echo $cat['name']; ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Recommended for You -->
        <section class="container" style="margin-top: 4rem;">
            <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem;">
                <h2 style="font-size: 1.75rem; font-weight: 800; letter-spacing: -0.04em; color: var(--text-color);">
                    Recommended <span style="color: var(--accent-color);">For You</span></h2>
                <div style="flex: 1; height: 1px; background: var(--glass-border);"></div>
            </div>
            <div class="product-grid" style="grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));">
                <?php foreach ($recommendations as $index => $rec): ?>
                    <div class="product-card">
                        <div class="product-image-container">
                            <a href="product_details.php?id=<?php echo $rec['id']; ?>">
                                <img src="<?php echo htmlspecialchars($rec['image_url']); ?>" class="product-image"
                                    alt="<?php echo htmlspecialchars($rec['name']); ?>">
                            </a>
                            <button class="wishlist-btn <?php
                            if (isset($_SESSION['user_id'])) {
                                $check_wish = $pdo->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
                                $check_wish->execute([$_SESSION['user_id'], $rec['id']]);
                                if ($check_wish->rowCount() > 0)
                                    echo 'active';
                            }
                            ?>" data-id="<?php echo $rec['id']; ?>">
                                <i class="fas fa-heart"></i>
                            </button>
                        </div>
                        <div class="product-info">
                            <span class="product-category"><?php echo htmlspecialchars($rec['category']); ?></span>
                            <h3 class="product-title"><a href="product_details.php?id=<?php echo $rec['id']; ?>"
                                    style="color: var(--text-color);"><?php echo htmlspecialchars($rec['name']); ?></a></h3>
                            <p class="product-price">₹<?php echo number_format($rec['price'], 2); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Featured Products -->
        <?php
        $stmt_featured = $pdo->prepare("SELECT * FROM products WHERE is_featured = 1 LIMIT 4");
        $stmt_featured->execute();
        $featured = $stmt_featured->fetchAll();
        if (count($featured) > 0):
            ?>
            <section class="container" id="products" style="margin-top: 4rem;">
                <h2 style="font-size: 2rem; font-weight: 700; margin-bottom: 2.5rem; text-align: center;">Featured Products</h2>
                <div class="product-grid">
                    <?php foreach ($featured as $pf): ?>
                        <div class="product-card">
                            <div class="product-image-container">
                                <a href="product_details.php?id=<?php echo $pf['id']; ?>">
                                    <img src="<?php echo htmlspecialchars($pf['image_url']); ?>" class="product-image"
                                        alt="<?php echo htmlspecialchars($pf['name']); ?>">
                                </a>
                                <span
                                    style="position: absolute; top: 1rem; left: 1rem; background: var(--accent-color); color: white; padding: 0.3rem 0.8rem; border-radius: 4px; font-size: 0.65rem; font-weight: 700; z-index: 10; letter-spacing: 0.05em;">
                                    FEATURED
                                </span>
                            </div>
                            <div class="product-info">
                                <span class="product-category"><?php echo htmlspecialchars($pf['category']); ?></span>
                                <h3 class="product-title"><a
                                        href="product_details.php?id=<?php echo $pf['id']; ?>"><?php echo htmlspecialchars($pf['name']); ?></a>
                                </h3>
                                <p class="product-price">₹<?php echo number_format($pf['price'], 2); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    <?php endif; ?>

    <main id="products" class="container" style="margin-top: 2rem;">
        <h2 class="mb-6" id="productsTitle">
            <?php echo empty($search) ? 'New Arrivals' : 'Search Results for "' . htmlspecialchars($search) . '"'; ?>
        </h2>

        <div id="productGridContainer">
            <?php if (count($products) > 0): ?>
                <div class="product-grid" id="mainProductGrid">
                    <?php foreach ($products as $index => $product): ?>
                        <div class="product-card">
                            <div class="product-image-container">
                                <a href="product_details.php?id=<?php echo $product['id']; ?>"
                                    aria-label="View <?php echo htmlspecialchars($product['name']); ?>">
                                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>"
                                        alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image"
                                        loading="lazy">
                                </a>
                                <button class="btn-quick-view" data-id="<?php echo $product['id']; ?>" aria-label="Quick View">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="product-info">
                                <span class="product-category">
                                    <?php echo htmlspecialchars($product['category']); ?>
                                </span>
                                <h3 class="product-title">
                                    <a href="product_details.php?id=<?php echo $product['id']; ?>">
                                        <?php echo htmlspecialchars($product['name']); ?>
                                    </a>
                                </h3>
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <p class="product-price">₹<?php echo number_format($product['price'], 2); ?></p>
                                    <form action="cart_process.php" method="POST" class="add-to-cart-form">
                                        <input type="hidden" name="action" value="add">
                                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn-primary btn-add-cart"
                                            style="padding: 0.5rem 1rem; font-size: 0.8rem; border-radius: 2rem;">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-fluid-lg"
                    style="background: var(--surface-color); border-radius: var(--border-radius-lg);">
                    <i class="fas fa-search" style="font-size: 3rem; color: #e5e7eb; margin-bottom: 1.5rem;"></i>
                    <h3 style="font-weight: 800; color: var(--primary-color);">No matches found</h3>
                    <p style="color: var(--text-light); margin-bottom: 2rem;">Our collection doesn't seem to have what
                        you're looking for.</p>
                    <a href="home.php" class="btn-primary" style="display: inline-block; width: auto;">View Entire
                        Collection</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Newsletter Section -->
    <section class="newsletter-section"
        style="padding: 6rem 0; margin-top: 6rem; position: relative; overflow: hidden;">
        <div
            style="background: var(--surface-color); position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0.1;">
        </div>
        <div class="container" style="position: relative; z-index: 2;">
            <div class="glass-panel"
                style="padding: 4rem; text-align: center; border-radius: var(--border-radius-lg); border-color: var(--accent-glow);">
                <div data-aos>
                    <h2 id="productsTitle" style="font-size: 2rem; font-weight: 700; margin-bottom: 2rem;">Products</h2>
                    <p style="color: var(--text-light); max-width: 600px; margin: 0 auto 3rem;">Receive priority
                        notifications on drop dates and exclusive early access.</p>
                </div>
                <form id="newsletterForm"
                    style="max-width: 500px; margin: 0 auto; display: flex; gap: 1rem; flex-wrap: wrap;" data-aos>
                    <input type="email" name="email" placeholder="Your email address" required
                        style="flex: 1; min-width: 250px; padding: 1.25rem 2rem; border-radius: 0.5rem; background: var(--background-color); border: 1px solid var(--glass-border); color: var(--text-color); outline: none; transition: var(--transition-base);">
                    <button type="submit" class="btn-primary"
                        style="border-radius: 0.5rem; padding: 1.25rem 2.5rem;">Subscribe</button>
                </form>
            </div>
        </div>
    </section>

    <footer
        style="background: white; padding: 2rem 0; text-align: center; color: var(--text-light); border-top: 1px solid #e5e7eb;">
        <div class="container">
            <p>&copy;
                <?php echo date('Y'); ?> Hikart Apparel. All rights reserved.
            </p>
        </div>
    </footer>
    <!-- Toast Container -->
    <div class="toast-container" id="toast-container"></div>


    <!-- Quick View Modal -->
    <div id="quickViewModal" class="modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <div id="modal-body"
                style="min-height: 200px; display: flex; justify-content: center; align-items: center;">
                <i class="fas fa-spinner fa-spin" style="font-size: 2rem; color: var(--primary-color);"></i>
            </div>
            </di v>
        </div>

        <script>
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

            // Quick View Logic
            const modal = document.getElementById('quickViewModal');
            const modalBody = document.getElementById('modal-body');
            const closeBtn = document.querySelector('.close-modal');

            document.querySelectorAll('.btn-quick-view').forEach(btn => {
                btn.addEventListener('click', function () {
                    const id = this.dataset.id;
                    modal.classList.add('show');
                    modalBody.innerHTML = '<i class="fas fa-spinner fa-spin" style="font-size: 2rem; color: var(--primary-color);"></i>';

                    fetch('get_product_modal.php?id=' + id)
                        .then(r => r.json())
                        .then(data => {
                            if (data.html) {
                                modalBody.innerHTML = data.html;
                                // Attach add to cart listener to the new form inside modal
                                const form = modalBody.querySelector('form');
                                form.addEventListener('submit', function (e) {
                                    e.preventDefault();
                                    const formData = new FormData(this);
                                    fetch('cart_ajax.php', {
                                        method: 'POST',
                                        body: formData
                                    })
                                        .then(r => r.json())
                                        .then(res => {
                                            if (res.success) {
                                                showToast(res.message);
                                                modal.classList.remove('show');
                                                // Update cart count
                                                const cartCount = document.querySelector('.fa-shopping-cart + span');
                                                if (cartCount) {
                                                    cartCount.innerText = res.cart_count;
                                                } else {
                                                    const cartIcon = document.querySelector('.fa-shopping-cart');
                                                    const badge = document.createElement('span');
                                                    badge.style.cssText = 'position: absolute; top: -8px; right: -8px; background: var(--error-color); color: white; border-radius: 50%; padding: 2px 6px; font-size: 0.75rem;';
                                                    badge.innerText = res.cart_count;
                                                    cartIcon.parentNode.appendChild(badge);
                                                }
                                            } else {
                                                showToast(res.message, 'error');
                                            }
                                        });
                                });
                            } else {
                                modalBody.innerHTML = '<p class="text-center">Failed to load product.</p>';
                            }
                        })
                        .catch(e => {
                            console.error(e);
                            modalBody.innerHTML = '<p class="text-center">Error loading product.</p>';
                        });
                });
            });

            closeBtn.onclick = function () {
                modal.classList.remove('show');
            }

            window.onclick = function (event) {
                if (event.target == modal) {
                    modal.classList.remove('show');
                }
            }

            // Add to Cart AJAX
            document.querySelectorAll('.btn-add-cart').forEach(button => {
                button.addEventListener('click', function (e) {
                    e.preventDefault();
                    const form = this.closest('form');
                    const formData = new FormData(form);

                    fetch('cart_ajax.php', {
                        method: 'POST',
                        body: formData
                    })
                        .then(response => response.json())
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
                                    cartIcon.parentNode.appendChild(badge);
                                }
                            } else {
                                showToast(data.message, 'error');
                            }
                        })
                        .catch(error => console.error('Error:', error));
                });
            });

            // Newsletter AJAX
            document.getElementById('newsletterForm').addEventListener('submit', function (e) {
                e.preventDefault();
                const formData = new FormData(this);
                fetch('newsletter_process.php', {
                    method: 'POST',
                    body: formData
                })
                    .then(r => r.json())
                    .then(data => {
                        showToast(data.message, data.success ? 'success' : 'error');
                        if (data.success) this.reset();
                    });
            });

            // Navbar Scroll Effect
            const navbar = document.getElementById('mainNavbar');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });



            // AJAX Search & Filter Logic
            const filterForm = document.getElementById('filterForm');
            const productGridContainer = document.getElementById('productGridContainer');
            const productsTitle = document.getElementById('productsTitle');
            let searchTimeout;

            function updateProducts() {
                const formData = new FormData(filterForm);
                const params = new URLSearchParams(formData);
                const search = formData.get('search');

                productGridContainer.classList.add('ajax-loading');

                fetch('live_search_ajax.php?' + params.toString())
                    .then(r => r.json())
                    .then(data => {
                        productGridContainer.classList.remove('ajax-loading');
                        if (data.success) {
                            productGridContainer.innerHTML = data.html;
                            productsTitle.innerText = search ? `Search Results for "${search}"` : 'New Arrivals';
                            // Re-init AOS for new elements
                            document.querySelectorAll('#productGridContainer [data-aos]').forEach(el => observer.observe(el));
                            // Re-init Quick View and Add to Cart listeners
                            initDynamicListeners();
                        }
                    });
            }

            filterForm.querySelectorAll('input, select').forEach(input => {
                input.addEventListener('input', () => {
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(updateProducts, 500);
                });
            });

            filterForm.addEventListener('submit', (e) => {
                e.preventDefault();
                updateProducts();
            });

            // Wishlist Toggle Logic
            function initWishlistListeners() {
                document.querySelectorAll('.wishlist-btn').forEach(btn => {
                    btn.addEventListener('click', function (e) {
                        e.preventDefault();
                        const id = this.dataset.id;
                        const action = this.classList.contains('active') ? 'remove' : 'add';
                        const formData = new FormData();
                        formData.append('product_id', id);
                        formData.append('action', action);

                        fetch('wishlist_process.php', {
                            method: 'POST',
                            body: formData
                        })
                            .then(r => r.json())
                            .then(data => {
                                if (data.success) {
                                    this.classList.toggle('active');
                                    showToast(data.message);
                                } else {
                                    showToast(data.message, 'error');
                                }
                            });
                    });
                });
            }

            function initDynamicListeners() {
                // Re-attach all listeners that might be lost during AJAX updates
                initWishlistListeners();

                // Re-attach Quick View
                document.querySelectorAll('.btn-quick-view').forEach(btn => {
                    // (Logic from current script, simplified for re-init)
                    btn.addEventListener('click', function () {
                        const id = this.dataset.id;
                        modal.classList.add('show');
                        modalBody.innerHTML = '<i class="fas fa-spinner fa-spin" style="font-size: 2rem; color: var(--primary-color);"></i>';
                        fetch('get_product_modal.php?id=' + id)
                            .then(r => r.json())
                            .then(data => {
                                if (data.html) {
                                    modalBody.innerHTML = data.html;
                                    const form = modalBody.querySelector('form');
                                    form.addEventListener('submit', handleAddToCart);
                                }
                            });
                    });
                });

                // Re-attach Add to Cart
                document.querySelectorAll('.btn-add-cart').forEach(btn => {
                    btn.addEventListener('click', handleAddToCart);
                });
            }

            function handleAddToCart(e) {
                e.preventDefault();
                const form = this.closest('form') || this;
                const formData = new FormData(form);
                formData.append('action', 'add'); // Ensure action is set

                fetch('cart_ajax.php', {
                    method: 'POST',
                    body: formData
                })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            showToast(data.message);
                            const cartCount = document.querySelector('.fa-shopping-cart + span');
                            if (cartCount) cartCount.innerText = data.cart_count;
                            else {
                                const cartIcon = document.querySelector('.fa-shopping-cart');
                                const badge = document.createElement('span');
                                badge.style.cssText = 'position: absolute; top: -8px; right: -8px; background: var(--error-color); color: white; border-radius: 50%; padding: 2px 6px; font-size: 0.75rem;';
                                badge.innerText = data.cart_count;
                                cartIcon.parentNode.appendChild(badge);
                            }
                        } else {
                            showToast(data.message, 'error');
                        }
                    });
            }

            initDynamicListeners();
            document.querySelectorAll('[data-aos], .stagger-up').forEach(el => observer.observe(el));
        </script>
</body>

</html>