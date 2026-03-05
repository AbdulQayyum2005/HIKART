<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get User Loyalty Data
$stmt = $pdo->prepare("SELECT loyalty_points, lifetime_points, loyalty_tier FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$loyalty = $stmt->fetch();

// Get Points History
$stmt_history = $pdo->prepare("SELECT * FROM loyalty_history WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
$stmt_history->execute([$user_id]);
$history = $stmt_history->fetchAll();

// Tier Colors & Multipliers
$config = [
    'Bronze' => ['color' => '#f59e0b', 'next' => 1000, 'label' => 'Bronze Tier'],
    'Silver' => ['color' => '#94a3b8', 'next' => 5000, 'label' => 'Silver Tier'],
    'Gold' => ['color' => '#fbbf24', 'next' => 10000, 'label' => 'Gold Tier']
];

$current_tier = $loyalty['loyalty_tier'] ?? 'Bronze';
$progress = ($loyalty['lifetime_points'] / $config[$current_tier]['next']) * 100;
if ($progress > 100)
    $progress = 100;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loyalty Program - Hikart Apparel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .reward-card {
            transition: var(--transition-base);
            position: relative;
            overflow: hidden;
        }

        .reward-card:hover {
            transform: translateY(-5px);
            border-color: var(--accent-color);
            box-shadow: 0 0 30px rgba(99, 102, 241, 0.2);
        }

        .progress-bar-inner {
            height: 100%;
            background: var(--accent-color);
            box-shadow: 0 0 15px var(--accent-glow);
            transition: width 1s ease-out;
        }
    </style>
</head>

<body>
    <nav class="navbar fixed-top scrolled" id="mainNavbar">
        <div class="container nav-content">
            <a href="home.php" class="nav-brand">HIKART</a>
            <div class="nav-links">
                <a href="home.php">Shop</a>
                <a href="my_orders.php">My Orders</a>
                <a href="cart.php"><i class="fas fa-shopping-cart"></i></a>
            </div>
        </div>
    </nav>

    <main class="container" style="margin-top: 8rem; margin-bottom: 6rem;">
        <div data-aos>
            <h1 style="font-size: 3rem; font-weight: 800; letter-spacing: -0.05em; margin-bottom: 0.5rem;">Loyalty <span
                    style="color: var(--accent-color);">Program</span></h1>
            <p style="color: var(--text-light); margin-bottom: 3rem;">Your loyalty rewards and progress.</p>
        </div>

        <div
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-bottom: 4rem;">
            <!-- Point Balance -->
            <div class="glass-panel" style="padding: 2.5rem; border-color: var(--accent-glow);" data-aos>
                <span
                    style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.15em; color: var(--text-light);">Available
                    Points</span>
                <div
                    style="font-size: 4rem; font-weight: 800; color: var(--accent-color); line-height: 1; margin: 1rem 0;">
                    <?php echo number_format($loyalty['loyalty_points']); ?>
                </div>
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <span
                        style="background: rgba(99, 102, 241, 0.1); color: var(--accent-color); padding: 0.4rem 1rem; border-radius: 2rem; font-size: 0.8rem; font-weight: 700;">
                        <?php echo $current_tier; ?> Status
                    </span>
                    <span style="color: var(--text-light); font-size: 0.8rem;">Tier Mult: x
                        <?php echo ($current_tier === 'Gold' ? '1.5' : ($current_tier === 'Silver' ? '1.2' : '1.0')); ?>
                    </span>
                </div>
            </div>

            <!-- Tier Progress -->
            <div class="glass-panel" style="padding: 2.5rem;" data-aos>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <span
                        style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.15em; color: var(--text-light);">Rank
                        Progress</span>
                    <span style="font-weight: 700; font-size: 0.9rem; color: var(--accent-color);">
                        <?php echo floor($progress); ?>%
                    </span>
                </div>
                <div
                    style="height: 12px; background: rgba(255,255,255,0.05); border-radius: 6px; overflow: hidden; margin-bottom: 1.5rem;">
                    <div class="progress-bar-inner" style="width: <?php echo $progress; ?>%"></div>
                </div>
                <p style="font-size: 0.85rem; color: var(--text-light);">
                    Earn
                    <?php echo number_format($config[$current_tier]['next'] - $loyalty['lifetime_points']); ?> more
                    lifetime points to reach the next tier.
                </p>
            </div>
        </div>

        <!-- Rewards Marketplace -->
        <section style="margin-bottom: 6rem;" data-aos>
            <h2 style="font-size: 2rem; font-weight: 800; margin-bottom: 2.5rem;">Redeem <span
                    style="color: var(--accent-color);">Rewards</span></h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem;">

                <!-- Reward 1 -->
                <div class="glass-panel reward-card" style="padding: 2rem; text-align: center;">
                    <div style="font-size: 2.5rem; color: var(--accent-color); margin-bottom: 1rem;"><i
                            class="fas fa-ticket-alt"></i></div>
                    <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 0.5rem;">Starter Credit</h3>
                    <p style="color: var(--text-light); font-size: 0.9rem; margin-bottom: 1.5rem;">₹50 Fixed Discount on
                        any order.</p>
                    <div style="font-weight: 800; color: var(--accent-color); margin-bottom: 1.5rem;">100 Points</div>
                    <button class="btn-primary redeem-btn" data-points="100" data-reward="50_FIXED" style="width: 100%;"
                        <?php echo $loyalty['loyalty_points'] < 100 ? 'disabled' : ''; ?>>Redeem</button>
                </div>

                <!-- Reward 2 -->
                <div class="glass-panel reward-card" style="padding: 2rem; text-align: center;">
                    <div style="font-size: 2.5rem; color: var(--neon-blue); margin-bottom: 1rem;"><i
                            class="fas fa-percent"></i></div>
                    <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 0.5rem;">10% Discount</h3>
                    <p style="color: var(--text-light); font-size: 0.9rem; margin-bottom: 1.5rem;">10% Off (Max ₹200) on
                        your next haul.</p>
                    <div style="font-weight: 800; color: var(--accent-color); margin-bottom: 1.5rem;">500 Points</div>
                    <button class="btn-primary redeem-btn" data-points="500" data-reward="10_PERC" style="width: 100%;"
                        <?php echo $loyalty['loyalty_points'] < 500 ? 'disabled' : ''; ?>>Redeem</button>
                </div>

                <!-- Reward 3 -->
                <div class="glass-panel reward-card" style="padding: 2rem; text-align: center;">
                    <div style="font-size: 2.5rem; color: var(--neon-pink); margin-bottom: 1rem;"><i
                            class="fas fa-crown"></i></div>
                    <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 0.5rem;">20% Discount</h3>
                    <p style="color: var(--text-light); font-size: 0.9rem; margin-bottom: 1.5rem;">20% Off (Max ₹500)
                        for loyal members.</p>
                    <div style="font-weight: 800; color: var(--accent-color); margin-bottom: 1.5rem;">1000 Points</div>
                    <button class="btn-primary redeem-btn" data-points="1000" data-reward="20_PERC" style="width: 100%;"
                        <?php echo $loyalty['loyalty_points'] < 1000 ? 'disabled' : ''; ?>>Redeem</button>
                </div>

            </div>
        </section>

        <!-- History -->
        <section data-aos>
            <div class="glass-panel" style="padding: 2.5rem; border-color: var(--glass-border);">
                <h3 style="font-size: 1.25rem; font-weight: 800; margin-bottom: 2rem;"><i class="fas fa-history"
                        style="margin-right: 0.75rem;"></i> Points History</h3>
                <?php if (count($history) > 0): ?>
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <?php foreach ($history as $h): ?>
                            <div
                                style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 1rem; border-bottom: 1px solid var(--glass-border);">
                                <div>
                                    <div style="font-weight: 700;">
                                        <?php echo htmlspecialchars($h['description']); ?>
                                    </div>
                                    <div style="font-size: 0.75rem; color: var(--text-light);">
                                        <?php echo date('M d, Y • H:i', strtotime($h['created_at'])); ?>
                                    </div>
                                </div>
                                <div
                                    style="font-weight: 800; color: <?php echo $h['type'] === 'earned' ? 'var(--success-color)' : 'var(--error-color)'; ?>;">
                                    <?php echo $h['type'] === 'earned' ? '+' : '-'; ?>
                                    <?php echo abs($h['points']); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p style="text-align: center; color: var(--text-light); padding: 2rem;">No history found.</p>
                <?php endif; ?>
            </div>
        </section>
    </main>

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

        document.querySelectorAll('.redeem-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const points = this.dataset.points;
                const reward = this.dataset.reward;

                if (confirm(`Confirm point redemption: ${points} points?`)) {
                    const formData = new FormData();
                    formData.append('points', points);
                    formData.append('reward_type', reward);

                    fetch('loyalty_process.php', {
                        method: 'POST',
                        body: formData
                    })
                        .then(r => r.json())
                        .then(data => {
                            if (data.success) {
                                showToast(data.message, 'success');
                                setTimeout(() => location.reload(), 2000);
                            } else {
                                showToast(data.message, 'error');
                            }
                        });
                }
            });
        });

        // Intersection Observer for Animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('aos-animate');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('[data-aos]').forEach(el => observer.observe(el));
    </script>
</body>

</html>