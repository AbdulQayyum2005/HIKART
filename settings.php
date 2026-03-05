<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - HIKART</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <nav class="navbar">
        <div class="container nav-content">
            <a href="home.php" class="nav-brand">HIKART</a>
            <div class="nav-links">
                <a href="home.php">Shop</a>
                <a href="settings.php" style="color: var(--primary-color);">Settings</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div
            style="background: white; padding: 2rem; border-radius: 1rem; box-shadow: var(--shadow-md); margin-top: 2rem; max-width: 600px; margin-left: auto; margin-right: auto;">
            <h2 class="mb-6">Account Settings</h2>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?php echo $_SESSION['success'];
                    unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <?php echo $_SESSION['error'];
                    unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <form action="auth_process.php" method="POST">
                <input type="hidden" name="action" value="update_password">

                <div class="form-group">
                    <label>Display Name</label>
                    <input type="text" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" readonly
                        style="background-color: #f3f4f6;">
                    <small style="color: var(--text-light);">Username cannot be changed.</small>
                </div>

                <div class="form-group">
                    <label>Change Password</label>
                    <input type="password" name="current_password" placeholder="Current Password" class="mb-4" required>
                    <input type="password" name="new_password" placeholder="New Password" class="mb-4" required>
                    <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
                </div>

                <button type="submit" class="btn-primary">Update Password</button>
            </form>
        </div>
    </div>
</body>

</html>