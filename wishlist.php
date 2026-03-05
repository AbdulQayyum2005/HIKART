<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("
    SELECT w.*, p.name, p.price, p.image_url, p.category 
    FROM wishlist w 
    JOIN products p ON w.product_id = p.id 
    WHERE w.user_id = ? 
    ORDER BY w.created_at DESC
");
$stmt->execute([$user_id]);
$wishlist_items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Wishlist - Hikart Apparel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <nav class="navbar sticky">
        <div class="container nav-content">
            <a href="home.php" class="nav-brand">HIKART APPAREL</a>
            <div class="nav-links">
                <a href="home.php">Shop</a>
                <a href="my_orders.php">My Orders</a>
                <a href="wishlist.php" class="active">Wishlist</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="margin-top: 3rem;">
        <h1 class="mb-6">My Wishlist</h1>

        <?php if (count($wishlist_items) > 0): ?>
            <div class="product-grid">
                <?php foreach ($wishlist_items as $item): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <a href="product_details.php?id=<?php echo $item['product_id']; ?>">
                                <img src="<?php echo htmlspecialchars($item['image_url']); ?>"
                                    alt="<?php echo htmlspecialchars($item['name']); ?>">
                            </a>
                        </div>
                        <div class="product-info">
                            <span class="category">
                                <?php echo htmlspecialchars($item['category']); ?>
                            </span>
                            <h3>
                                <a href="product_details.php?id=<?php echo $item['product_id']; ?>"
                                    style="color: inherit; text-decoration: none;">
                                    <?php echo htmlspecialchars($item['name']); ?>
                                </a>
                            </h3>
                            <p class="price">₹
                                <?php echo number_format($item['price'], 2); ?>
                            </p>

                            <div style="display: flex; gap: 0.5rem; margin-top: 1rem;">
                                <form action="cart_process.php" method="POST" style="flex: 1;">
                                    <input type="hidden" name="action" value="add">
                                    <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <?php csrf_field(); ?>
                                    <button type="submit" class="btn-add-cart" style="margin-top: 0;">Add to Cart</button>
                                </form>
                                <button class="btn-remove-wishlist" data-id="<?php echo $item['product_id']; ?>"
                                    style="background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; border-radius: 0.5rem; padding: 0.75rem; cursor: pointer;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center" style="padding: 4rem; background: white; border-radius: 1rem;">
                <h3>Your wishlist is empty.</h3>
                <a href="home.php" class="btn-primary" style="margin-top: 1rem; display: inline-block; width: auto;">Browse
                    Products</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Toast Container -->
    <div class="toast-container" id="toast-container"></div>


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

        document.querySelectorAll('.btn-remove-wishlist').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.dataset.id;
                const card = this.closest('.product-card');

                const formData = new FormData();
                formData.append('action', 'remove');
                formData.append('product_id', id);

                fetch('wishlist_process.php', {
                    method: 'POST',
                    body: formData
                })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            showToast(data.message);
                            card.remove();
                            if (document.querySelectorAll('.product-card').length === 0) {
                                location.reload();
                            }
                        } else {
                            showToast(data.message, 'error');
                        }
                    });
            });
        });
    </script>
</body>

</html>