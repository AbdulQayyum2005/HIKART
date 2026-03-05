<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header("Location: cart.php");
    exit();
}

$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

$discount = $_SESSION['applied_coupon']['discount_amount'] ?? 0;
$coupon_code = $_SESSION['applied_coupon']['code'] ?? '';
$final_total = $total - $discount;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Checkout - Hikart Apparel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <nav class="navbar fixed-top" id="mainNavbar">
        <div class="container nav-content">
            <a href="home.php" class="nav-brand">HIKART</a>
            <div class="nav-links">
                <a href="cart.php" style="text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.1em;"><i
                        class="fas fa-arrow-left"></i> Back to Cart</a>
            </div>
        </div>
    </nav>

    <div class="container" style="margin-top: 3rem; margin-bottom: 6rem;">
        <h1
            style="font-size: 2.25rem; font-weight: 800; letter-spacing: -0.04em; margin-bottom: 2.5rem; color: var(--primary-color);">
            Secure Checkout</h1>

        <div style="display: flex; gap: 2.5rem; flex-wrap: wrap;">
            <div style="flex: 1.5; min-width: 300px;">
                <form action="order_process.php" method="POST" id="checkout-form">
                    <div class="glass-panel"
                        style="padding: 2.5rem; margin-bottom: 2rem; border-color: var(--glass-border);">
                        <h3
                            style="font-size: 1.125rem; font-weight: 800; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem; color: var(--neon-blue);">
                            <i class="fas fa-shipping-fast"></i> Shipping Details
                        </h3>
                        <div class="form-group">
                            <label style="font-weight: 700; margin-bottom: 0.75rem; display: block;">Destination
                                Delivery Address</label>
                            <textarea id="address" name="address" rows="3" required
                                placeholder="Street name, City, Postcode..."
                                style="width: 100%; padding: 1rem; border: 1.5px solid #e5e7eb; border-radius: 0.75rem; font-family: inherit; font-size: 1rem;"></textarea>
                        </div>
                    </div>

                    <div class="glass-panel"
                        style="padding: 2.5rem; margin-bottom: 2.5rem; border-color: var(--glass-border);">
                        <h3
                            style="font-size: 1.125rem; font-weight: 800; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem; color: var(--neon-pink);">
                            <i class="fas fa-wallet"></i> Payment Method
                        </h3>
                        <div style="display: flex; flex-direction: column; gap: 1rem;">
                            <label
                                style="display: flex; align-items: center; gap: 1rem; padding: 1.25rem; border: 1.5px solid #e5e7eb; border-radius: var(--border-radius-md); cursor: pointer; transition: var(--transition-base);">
                                <input type="radio" name="payment_method" value="Credit Card" checked>
                                <span style="font-weight: 600;"><i class="fas fa-credit-card"
                                        style="margin-right: 0.5rem; color: var(--text-light);"></i> Credit / Debit
                                    Card</span>
                            </label>
                            <label
                                style="display: flex; align-items: center; gap: 1rem; padding: 1.25rem; border: 1.5px solid #e5e7eb; border-radius: var(--border-radius-md); cursor: pointer; transition: var(--transition-base);">
                                <input type="radio" name="payment_method" value="PayPal">
                                <span style="font-weight: 600;"><i class="fab fa-paypal"
                                        style="margin-right: 0.5rem; color: #003087;"></i> PayPal Express</span>
                            </label>
                            <label
                                style="display: flex; align-items: center; gap: 1rem; padding: 1.25rem; border: 1.5px solid #e5e7eb; border-radius: var(--border-radius-md); cursor: pointer; transition: var(--transition-base);">
                                <input type="radio" name="payment_method" value="COD">
                                <span style="font-weight: 600;"><i class="fas fa-money-bill-wave"
                                        style="margin-right: 0.5rem; color: #059669;"></i> Cash on Delivery (COD)</span>
                            </label>
                        </div>
                    </div>

                    <div class="glass-panel"
                        style="padding: 2.5rem; border-color: var(--glass-border); margin-bottom: 2rem;">
                        <h3
                            style="font-size: 1.125rem; font-weight: 800; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
                            <i class="fas fa-ticket-alt" style="color: var(--accent-color);"></i> Coupons & Offers
                        </h3>

                        <div id="applied-coupon-box"
                            style="display: <?php echo $discount > 0 ? 'flex' : 'none'; ?>; background: rgba(16, 185, 129, 0.05); border: 1px solid rgba(16, 185, 129, 0.2); border-radius: 0.75rem; padding: 1rem; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
                            <div>
                                <span
                                    style="font-size: 0.75rem; color: var(--text-light); display: block; text-transform: uppercase; font-weight: 700;">Applied
                                    Coupon</span>
                                <span class="coupon-code-display"
                                    style="font-weight: 800; color: var(--success-color);"><?php echo htmlspecialchars($coupon_code); ?></span>
                            </div>
                            <button type="button" id="remove-coupon"
                                style="background: transparent; border: none; color: var(--error-color); cursor: pointer; padding: 0.5rem;"><i
                                    class="fas fa-times-circle"></i></button>
                        </div>

                        <div id="coupon-input-group"
                            style="display: <?php echo $discount > 0 ? 'none' : 'flex'; ?>; gap: 0.75rem;">
                            <input type="text" id="coupon-code" placeholder="Enter Coupon Code"
                                style="flex: 1; padding: 1rem; border: 1.5px solid #e5e7eb; border-radius: 0.75rem; font-size: 0.95rem;">
                            <button type="button" id="apply-coupon" class="btn-primary"
                                style="padding: 1rem 1.5rem; border-radius: 0.75rem; font-size: 0.875rem;">Apply</button>
                        </div>
                        <div id="coupon-message" style="font-size: 0.85rem; margin-top: 0.75rem; font-weight: 600;">
                        </div>
                    </div>

                    <input type="hidden" name="coupon_code" value="<?php echo htmlspecialchars($coupon_code); ?>">
                    <input type="hidden" name="discount_amount" value="<?php echo $discount; ?>">

                    <button type="submit" class="btn-primary"
                        style="width: 100%; padding: 1.25rem; font-size: 1.125rem; text-transform: uppercase; letter-spacing: 0.05em;">
                        Place Order (₹<?php echo number_format($final_total, 2); ?>)
                    </button>
                </form>
            </div>

            <div style="flex: 1; min-width: 300px;">
                <div class="glass-panel"
                    style="padding: 2.5rem; border-color: var(--accent-glow); box-shadow: 0 0 30px rgba(99, 102, 241, 0.1); position: sticky; top: 100px;">
                    <h3 style="font-size: 1.125rem; font-weight: 800; margin-bottom: 2rem; color: var(--neon-blue);">
                        Order Summary</h3>
                    <div
                        style="max-height: 400px; overflow-y: auto; margin-bottom: 2rem; padding-right: 0.5rem; scrollbar-width: none;">
                        <?php foreach ($_SESSION['cart'] as $item): ?>
                            <div
                                style="display: flex; justify-content: space-between; margin-bottom: 1rem; font-size: 0.9375rem; border-bottom: 1px solid var(--glass-border); padding-bottom: 0.75rem;">
                                <div style="flex: 1;">
                                    <span
                                        style="font-weight: 700; color: var(--text-color); display: block;"><?php echo htmlspecialchars($item['name']); ?></span>
                                    <div style="display: flex; gap: 1rem; align-items: center; margin-top: 0.2rem;">
                                        <span style="color: var(--text-light); font-size: 0.8rem;">Size:
                                            <?php echo htmlspecialchars($item['size'] ?? 'Standard'); ?></span>
                                        <span style="color: var(--text-light); font-size: 0.8rem;">Qty:
                                            <?php echo $item['quantity']; ?></span>
                                    </div>
                                </div>
                                <span
                                    style="font-weight: 800; color: var(--neon-blue);">₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div
                        style="display: flex; justify-content: space-between; font-weight: 500; color: var(--text-light); margin-bottom: 1rem;">
                        <span>Subtotal</span>
                        <span>₹<?php echo number_format($total, 2); ?></span>
                    </div>
                    <div id="summary-discount-row"
                        style="display: <?php echo $discount > 0 ? 'flex' : 'none'; ?>; justify-content: space-between; font-weight: 500; color: var(--success-color); margin-bottom: 1rem;">
                        <span>Discount</span>
                        <span id="summary-discount-amount">-₹<?php echo number_format($discount, 2); ?></span>
                    </div>
                    <div
                        style="display: flex; justify-content: space-between; font-weight: 900; font-size: 1.25rem; color: var(--primary-color); border-top: 2px solid var(--primary-color); padding-top: 1.5rem;">
                        <span>Final Total</span>
                        <span id="summary-final-total">₹<?php echo number_format($final_total, 2); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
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

        const navbar = document.getElementById('mainNavbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Coupon Logic
        const applyBtn = document.getElementById('apply-coupon');
        const removeBtn = document.getElementById('remove-coupon');
        const couponInput = document.getElementById('coupon-code');
        const messageDiv = document.getElementById('coupon-message');
        const subtotal = <?php echo (float) $total; ?>;

        if (applyBtn) {
            applyBtn.addEventListener('click', function () {
                const code = couponInput.value.trim();
                if (!code) {
                    showToast('Please enter a coupon code.', 'error');
                    return;
                }

                const formData = new FormData();
                formData.append('action', 'apply');
                formData.append('code', code);
                formData.append('total', subtotal);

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

                            document.getElementById('summary-discount-row').style.display = 'flex';
                            document.getElementById('summary-discount-amount').innerText = `-₹${data.discount.toFixed(2)}`;
                            document.getElementById('summary-final-total').innerText = `₹${(subtotal - data.discount).toFixed(2)}`;

                            // Update hidden fields
                            document.querySelector('input[name="coupon_code"]').value = data.code;
                            document.querySelector('input[name="discount_amount"]').value = data.discount;

                            // Update place order button text
                            document.querySelector('button[type="submit"]').innerText = `Place Order (₹${(subtotal - data.discount).toFixed(2)})`;

                            messageDiv.innerHTML = '';
                        } else {
                            showToast(data.message, 'error');
                            messageDiv.innerHTML = `<span style="color: var(--error-color);">${data.message}</span>`;
                        }
                    });
            });
        }

        if (removeBtn) {
            removeBtn.addEventListener('click', function () {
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
                            couponInput.value = '';

                            document.getElementById('summary-discount-row').style.display = 'none';
                            document.getElementById('summary-final-total').innerText = `₹${subtotal.toFixed(2)}`;

                            // Update hidden fields
                            document.querySelector('input[name="coupon_code"]').value = '';
                            document.querySelector('input[name="discount_amount"]').value = '0';

                            // Update place order button text
                            document.querySelector('button[type="submit"]').innerText = `Place Order (₹${subtotal.toFixed(2)})`;
                        }
                    });
            });
        }
    </script>
</body>

</html>