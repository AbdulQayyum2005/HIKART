<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - AdminPanel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

</head>

<body>
    <div class="auth-container">
        <h2 class="text-center mb-6">Admin Panel</h2>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <?php echo $_SESSION['error'];
                unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form action="auth_process.php" method="POST">
            <input type="hidden" name="action" value="admin_login">

            <div class="form-group">
                <label for="username">Admin Username</label>
                <input type="text" id="username" name="username" required placeholder="Enter admin username">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="Enter admin password">
            </div>

            <button type="submit" class="btn-primary mb-4">Admin Login</button>

            <div class="text-center" style="font-size: 0.875rem;">
                <a href="index.php">Back to Home</a>
            </div>
        </form>

        <div class="text-center mt-4" style="font-size: 0.75rem; color: var(--text-light);">
            Default: admin / admin123
        </div>
    </div>
</body>

</html>