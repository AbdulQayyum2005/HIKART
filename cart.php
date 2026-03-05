<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Hikart Apparel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <nav class="navbar fixed-top" id="mainNavbar">
        <div class="container nav-content">
            <a href="home.php" class="nav-brand">HIKART</a>
            <div class="nav-links">
                <a href="home.php">Shop</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="loyalty.php">Loyalty</a>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container" style="margin-top: 3rem;">
        <h1 class="mb-6">Shopping Cart</h1>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION['success'];
                unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
            <div style="display: flex; gap: 2rem; flex-wrap: wrap;">
                <div style="flex: 2; min-width: 300px;">
                    <?php
                    $total = 0;
                    foreach ($_SESSION['cart'] as $id => $item):
                        $item_total = $item['price'] * $item['quantity'];
                        $total += $item_total;
                        ?>
                        <div class="glass-panel"
                            style="padding: 1.5rem; margin-bottom: 1rem; display: flex; align-items: center; gap: 1.5rem; border-color: var(--glass-border); flex-wrap: wrap;">
                            <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="img"
                                style="width: 100px; height: 100px; object-fit: cover; border-radius: 0.75rem; border: 1px solid var(--glass-border);">

                            <div style="flex: 1; min-width: 180px;">
                                <h3
                                    style="font-size: 1.15rem; font-weight: 700; color: var(--text-color); margin-bottom: 0.25rem;">
                                    <?php echo htmlspecialchars($item['name']); ?>
                                </h3>
                                <div style="margin-bottom: 0.5rem;">
                                    <span
                                        style="font-size: 0.75rem; background: #f3f4f6; padding: 0.25rem 0.6rem; border-radius: 4px; font-weight: 700; color: var(--text-light);">
                                        Size: <?php echo htmlspecialchars($item['size'] ?? 'Standard'); ?>
                                    </span>
                                </div>
                                <p style="color: var(--accent-color); font-weight: 800; font-size: 1.1rem;">₹
                                    <?php echo number_format($item['price'], 2); ?>
                                </p>
                            </div>

                            <div
                                style="display: flex; align-items: center; gap: 1.5rem; flex-wrap: wrap; width: 100%; justify-content: space-between; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #f3f4f6;">
                                <form action="cart_process.php" method="POST"
                                    style="display: flex; align-items: center; gap: 0.75rem;">
                                    <input type="hidden" name="action" value="update_quantity">
                                    <input type="hidden" name="cart_key" value="<?php echo $id; ?>">
                                    <div
                                        style="display: flex; align-items: center; border: 1.5px solid #e5e7eb; border-radius: 0.5rem; overflow: hidden; height: 40px;">
                                        <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1"
                                            style="width: 50px; border: none; text-align: center; font-weight: 700; height: 100%;">
                                        <button type="submit"
                                            style="background: #f9fafb; border: none; border-left: 1.5px solid #e5e7eb; padding: 0 0.75rem; cursor: pointer; height: 100%; color: var(--primary-color);"><i
                                                class="fas fa-sync-alt"></i></button>
                                    </div>
                                </form>

                                <div style="display: flex; align-items: center; gap: 1.5rem;">
                                    <div style="text-align: right;">
                                        <span
                                            style="font-size: 0.75rem; color: var(--text-light); display: block; text-transform: uppercase; font-weight: 700;">Subtotal</span>
                                        <span
                                            style="font-weight: 800; color: var(--primary-color);">₹<?php echo number_format($item_total, 2); ?></span>
                                    </div>

                                    <form action="cart_process.php" method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="remove">
                                        <input type="hidden" name="cart_key" value="<?php echo $id; ?>">
                                        <button type="submit"
                                            style="background: #fee2e2; border: none; width: 40px; height: 40px; border-radius: 0.5rem; cursor: pointer; color: var(--error-color); transition: var(--transition-base);">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div style="flex: 1; min-width: 300px;">
                    <div class="glass-panel"
                        style="padding: 2.5rem 2rem; border-color: var(--accent-glow); box-shadow: 0 0 30px rgba(99, 102, 241, 0.1); position: sticky; top: 100px;">
                        <h3
                            style="font-size: 1.25rem; font-weight: 800; letter-spacing: -0.02em; margin-bottom: 2rem; color: var(--neon-blue);">
                            Order Summary</h3>
                        <div
                            style="display: flex; justify-content: space-between; margin-bottom: 1.25rem; color: var(--text-light); font-weight: 500;">
                            <span>Subtotal</span>
                            <span
                                style="color: var(--text-color); font-weight: 700;">₹<?php echo number_format($total, 2); ?></span>
                        </div>

                        <!-- Coupon Section -->
                        <div
                            style="margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--glass-border);">
                            <?php if (isset($_SESSION['applied_coupon'])): ?>
                                <div id="applied-coupon-box"
                                    style="background: rgba(16, 185, 129, 0.05); border: 1px solid rgba(16, 185, 129, 0.2); border-radius: 0.75rem; padding: 1rem; display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <span
                                            style="font-size: 0.75rem; color: var(--text-light); display: block; text-transform: uppercase; font-weight: 700;">Coupon
                                            Applied</span>
                                        <span
                                            style="font-weight: 800; color: var(--success-color);"><?php echo $_SESSION['applied_coupon']['code']; ?></span>
                                    </div>
                                    <button id="remove-coupon"
                                        style="background: transparent; border: none; color: var(--error-color); cursor: pointer; padding: 0.5rem;"><i
                                            class="fas fa-times-circle"></i></button>
                                </div>
                                <div id="coupon-input-group" style="display: none; gap: 0.5rem;">
                                    <input type="text" id="coupon-code" placeholder="Coupon Code"
                                        style="flex: 1; padding: 0.6rem; border: 1.5px solid #e5e7eb; border-radius: 0.5rem; font-size: 0.9rem;">
                                    <button id="apply-coupon" class="btn-primary"
                                        style="padding: 0.6rem 1rem; font-size: 0.8rem;">Apply</button>
                                </div>
                            <?php else: ?>
                                <div id="applied-coupon-box"
                                    style="display: none; background: rgba(16, 185, 129, 0.05); border: 1px solid rgba(16, 185, 129, 0.2); border-radius: 0.75rem; padding: 1rem; justify-content: space-between; align-items: center;">
                                    <div>
                                        <span
                                            style="font-size: 0.75rem; color: var(--text-light); display: block; text-transform: uppercase; font-weight: 700;">Coupon
                                            Applied</span>
                                        <span class="coupon-code-display"
                                            style="font-weight: 800; color: var(--success-color);"></span>
                                    </div>
                                    <button id="remove-coupon"
                                        style="background: transparent; border: none; color: var(--error-color); cursor: pointer; padding: 0.5rem;"><i
                                            class="fas fa-times-circle"></i></button>
                                </div>
                                <div id="coupon-input-group" style="display: flex; gap: 0.5rem;">
                                    <input type="text" id="coupon-code" placeholder="Coupon Code"
                                        style="flex: 1; padding: 0.6rem; border: 1.5px solid #e5e7eb; border-radius: 0.5rem; font-size: 0.9rem;">
                                    <button id="apply-coupon" class="btn-primary"
                                        style="padding: 0.6rem 1rem; font-size: 0.8rem;">Apply</button>
                                </div>
                            <?php endif; ?>
                            <div id="coupon-message" style="font-size: 0.8rem; margin-top: 0.5rem;"></div>
                        </div>

                        <?php
                        $discount = $_SESSION['applied_coupon']['discount_amount'] ?? 0;
                        $tax = ($total - $discount) * 0.05; // 5% GST placeholder
                        $grand_total = ($total - $discount) + $tax;
                        ?>

                        <div id="discount-row"
                            style="display: <?php echo $discount > 0 ? 'flex' : 'none'; ?>; justify-content: space-between; margin-bottom: 1.25rem; color: var(--success-color); font-weight: 500;">
                            <span>Discount</span>
                            <span id="discount-amount"
                                style="font-weight: 700;">-₹<?php echo number_format($discount, 2); ?></span>
                        </div>

                        <div
                            style="display: flex; justify-content: space-between; margin-bottom: 1.25rem; color: var(--text-light); font-weight: 500;">
                            <span>Estimated GST (5%)</span>
                            <span id="tax-amount"
                                style="color: var(--text-color); font-weight: 700;">₹<?php echo number_format($tax, 2); ?></span>
                        </div>

                        <div
                            style="display: flex; justify-content: space-between; margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 2px dashed #f3f4f6; color: var(--text-light); font-weight: 500;">
                            <span>Shipping</span>
                            <span style="color: var(--success-color); font-weight: 700;">Complimentary</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 2.5rem;">
                            <span style="font-weight: 800; font-size: 1.1rem;">Grand Total</span>
                            <span id="final-total"
                                style="font-weight: 900; font-size: 1.5rem; color: var(--primary-color); letter-spacing: -0.03em;">₹<?php echo number_format($grand_total, 2); ?></span>
                        </div>

                        <a href="checkout.php" class="btn-primary"
                            style="width: 100%; text-align: center; padding: 1.1rem; font-size: 1.1rem; text-transform: uppercase; letter-spacing: 0.05em;">Proceed
                            to Checkout</a>
                        <a href="home.php"
                            style="display: block; text-align: center; margin-top: 1.5rem; font-size: 0.875rem; color: var(--text-light); text-decoration: none; font-weight: 600;">Continue
                            Shopping</a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center" style="padding: 4rem; background: white; border-radius: 1rem;">
                <i class="fas fa-shopping-cart" style="font-size: 3rem; color: #d1d5db; margin-bottom: 1rem;"></i>
                <h3>Your cart is empty</h3>
                <p style="color: var(--text-light); margin-bottom: 2rem;">Looks like you haven't added anything to your cart
                    yet.</p>
                <a href="home.php" class="btn-primary" style="display: inline-block; width: auto;">Start Shopping</a>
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

        document.getElementById('apply-coupon').addEventListener('click', function () {
            const code = document.getElementById('coupon-code').value.trim();
            const total = <?php echo (float) $total; ?>;
            const messageDiv = document.getElementById('coupon-message');

            if (!code) {
                showToast('Please enter a coupon code.', 'error');
                return;
            }

            const formData = new FormData();
            formData.append('action', 'apply');
            formData.append('code', code);
            formData.append('total', total);

            fetch('coupon_ajax.php', {
                method: 'POST',
                body: formData
            })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message);
                        // Update UI
                        document.getElementById('applied-coupon-box').style.display = 'flex';
                        document.getElementById('applied-coupon-box').querySelector('.coupon-code-display').innerText = data.code;
                        document.getElementById('coupon-input-group').style.display = 'none';

                        document.getElementById('discount-row').style.display = 'flex';
                        document.getElementById('discount-row').querySelector('span:first-child').innerText = `Discount (${data.code})`;
                        document.getElementById('discount-amount').innerText = `-₹${data.discount.toFixed(2)}`;

                        // Update Tax and Final Total
                        const newTax = data.new_total * 0.05;
                        const grandTotal = data.new_total + newTax;

                        document.getElementById('tax-amount').innerText = `₹${newTax.toFixed(2)}`;
                        document.getElementById('final-total').innerText = `₹${grandTotal.toFixed(2)}`;
                        messageDiv.innerHTML = '';
                    } else {
                        showToast(data.message, 'error');
                        messageDiv.innerHTML = `<span style="color: var(--error-color);">${data.message}</span>`;
                    }
                })
                .catch(err => {
                    console.error(err);
                    showToast('Something went wrong.', 'error');
                });
        });

        document.getElementById('remove-coupon').addEventListener('click', function () {
            const formData = new FormData();
            formData.append('action', 'remove');

            fetch('coupon_ajax.php', {
                method: 'POST',
                body: formData
            })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message);
                        // Update UI
                        document.getElementById('applied-coupon-box').style.display = 'none';
                        document.getElementById('coupon-input-group').style.display = 'flex';
                        document.getElementById('coupon-code').value = '';

                        document.getElementById('discount-row').style.display = 'none';

                        // Reset totals (simplified calculation for UI)
                        const subtotal = <?php echo (float) $total; ?>;
                        const tax = subtotal * 0.05;
                        const grandTotal = subtotal + tax;

                        document.getElementById('tax-amount').innerText = `₹${tax.toFixed(2)}`;
                        document.getElementById('final-total').innerText = `₹${grandTotal.toFixed(2)}`;
                    }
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
    </script>
</body>

</html>