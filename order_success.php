<?php
session_start();
if (!isset($_GET['id'])) {
    header("Location: home.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Order Confirmed - HIKART</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <?php
    require 'db.php';
    $order_id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT points FROM loyalty_history WHERE order_id = ? AND type = 'earned'");
    $stmt->execute([$order_id]);
    $earned = $stmt->fetchColumn();
    ?>
</head>

<body>
    <nav class="navbar fixed-top scrolled">
        <div class="container nav-content">
            <a href="home.php" class="nav-brand">HIKART</a>
        </div>
    </nav>

    <div class="container" style="margin-top: 8rem; text-align: center;">
        <div class="glass-panel"
            style="padding: 4rem 2rem; max-width: 600px; margin: 0 auto; border-color: var(--accent-glow);">
            <div data-aos>
                <i class="fas fa-check-circle"
                    style="font-size: 5rem; color: var(--neon-blue); margin-bottom: 2rem; filter: drop-shadow(0 0 15px var(--accent-glow));"></i>
                <h1 style="font-size: 2.5rem; font-weight: 800; margin-bottom: 1rem;">Order <span
                        style="color: var(--accent-color);">Confirmed</span></h1>
                <p style="font-size: 1.1rem; color: var(--text-light); margin-bottom: 2.5rem;">Order
                    #<?php echo htmlspecialchars($order_id); ?> has been placed successfully.</p>

                <?php if ($earned): ?>
                    <div
                        style="background: rgba(99, 102, 241, 0.05); border: 1px solid var(--accent-glow); border-radius: 1rem; padding: 1.5rem; margin-bottom: 3rem; display: inline-block; animation: pulse 2s infinite;">
                        <div
                            style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--accent-color); font-weight: 700;">
                            Loyalty Points Earned</div>
                        <div style="font-size: 2rem; font-weight: 800; color: var(--accent-color);">+<?php echo $earned; ?>
                            Points</div>
                    </div>
                <?php endif; ?>

                <div style="display: flex; justify-content: center; gap: 1.5rem; flex-wrap: wrap;">
                    <a href="my_orders.php" class="btn-primary" style="padding: 1rem 2.5rem;">Track Order</a>
                    <a href="home.php" class="btn-primary"
                        style="background: transparent; border: 1px solid var(--glass-border); padding: 1rem 2.5rem;">Return
                        to Home</a>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Trigger AOS-like animation
        document.querySelector('[data-aos]').style.opacity = '1';
        document.querySelector('[data-aos]').style.transform = 'translateY(0)';
    </script>
</body>

</html>