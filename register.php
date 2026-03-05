<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - HIKART</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            background: var(--background-color);
        }
    </style>
</head>

<body>
    <div class="auth-container"
        style="background: var(--surface-color); padding: 3rem; border-radius: var(--border-radius-lg); border: 1px solid var(--glass-border); width: 100%; max-width: 400px;">
        <h2 class="text-center mb-4" style="font-weight: 700; color: var(--text-color);">Create Account</h2>
        <p class="text-center" style="color: var(--text-light); font-size: 0.9rem; margin-bottom: 2rem;">Join HIKART
            today.</p>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error" style="border-radius: var(--border-radius-md);">
                <?php echo $_SESSION['error'];
                unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form action="auth_process.php" method="POST" style="display: flex; flex-direction: column; gap: 1.25rem;">
            <input type="hidden" name="action" value="register">

            <div class="form-group">
                <label
                    style="font-weight: 600; color: var(--text-color); margin-bottom: 0.5rem; display: block;">Username</label>
                <input type="text" name="username" required placeholder="Choose a username"
                    style="width: 100%; padding: 0.75rem; border-radius: var(--border-radius-sm); border: 1px solid var(--glass-border); background: var(--background-color); color: var(--text-color); outline: none;">
            </div>

            <div class="form-group">
                <label
                    style="font-weight: 600; color: var(--text-color); margin-bottom: 0.5rem; display: block;">Email</label>
                <input type="email" name="email" required placeholder="your@email.com"
                    style="width: 100%; padding: 0.75rem; border-radius: var(--border-radius-sm); border: 1px solid var(--glass-border); background: var(--background-color); color: var(--text-color); outline: none;">
            </div>

            <div class="form-group">
                <label
                    style="font-weight: 600; color: var(--text-color); margin-bottom: 0.5rem; display: block;">Password</label>
                <input type="password" name="password" required placeholder="••••••••"
                    style="width: 100%; padding: 0.75rem; border-radius: var(--border-radius-sm); border: 1px solid var(--glass-border); background: var(--background-color); color: var(--text-color); outline: none;">
            </div>

            <button type="submit" class="btn-primary"
                style="padding: 0.75rem; width: 100%; font-size: 1rem; margin-top: 1rem;">Register</button>

            <div class="text-center" style="font-size: 0.875rem; color: var(--text-light);">
                Already have an account? <a href="login.php"
                    style="color: var(--accent-color); text-decoration: none; font-weight: 600;">Login</a>
            </div>
            <a href="home.php"
                style="display: block; text-align: center; margin-top: 1rem; font-size: 0.8rem; color: var(--text-light); text-decoration: none;">Back
                to home</a>
        </form>
    </div>
</body>

</html>