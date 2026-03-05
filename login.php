<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HIKART</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--primary-color);
            background-image: radial-gradient(circle at 20% 50%, rgba(16, 185, 129, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(217, 119, 6, 0.05) 0%, transparent 50%);
            margin: 0;
        }
    </style>
</head>

<body>
    <div class="auth-container"
        style="background: var(--surface-color); padding: 4rem; border-radius: var(--border-radius-lg); box-shadow: var(--shadow-premium); width: 100%; max-width: 440px; position: relative; z-index: 2;">
        <div style="text-align: center; margin-bottom: 3rem;">
            <h2
                style="font-size: 2.25rem; font-family: 'Playfair Display', serif; color: var(--primary-color); margin-bottom: 0.5rem;">
                The Return</h2>
            <div style="height: 3px; width: 40px; background: var(--accent-color); margin: 0 auto; border-radius: 2px;">
            </div>
            <p style="color: var(--text-light); font-size: 1rem; margin-top: 1.5rem; font-weight: 300;">Step back into
                sustainable luxury.</p>
        </div>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error"
                style="border-radius: var(--border-radius-md); font-size: 0.9rem; margin-bottom: 2rem;">
                <i class="fas fa-exclamation-circle" style="margin-right: 0.5rem;"></i>
                <?php echo $_SESSION['error'];
                unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form action="auth_process.php" method="POST" style="display: flex; flex-direction: column; gap: 2rem;">
            <input type="hidden" name="action" value="login">
            <div class="form-group">
                <label
                    style="font-weight: 600; font-size: 0.8rem; color: var(--primary-color); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.75rem; display: block;">Email
                    Address</label>
                <input type="email" name="email" required placeholder="your.name@luxury.com"
                    style="width: 100%; padding: 1rem 1.25rem; border-radius: var(--border-radius-md); border: 1.5px solid #f1f5f9; background: #f8fafc; color: var(--text-color); outline: none; transition: var(--transition-base); font-size: 0.95rem;">
            </div>
            <div class="form-group">
                <div
                    style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                    <label
                        style="font-weight: 600; font-size: 0.8rem; color: var(--primary-color); text-transform: uppercase; letter-spacing: 0.05em; margin: 0;">Password</label>
                    <a href="forgot_password.php"
                        style="color: var(--accent-color); text-decoration: none; font-weight: 600; font-size: 0.75rem; letter-spacing: 0.02em;">FORGOT?</a>
                </div>
                <input type="password" name="password" required placeholder="••••••••"
                    style="width: 100%; padding: 1rem 1.25rem; border-radius: var(--border-radius-md); border: 1.5px solid #f1f5f9; background: #f8fafc; color: var(--text-color); outline: none; transition: var(--transition-base); font-size: 0.95rem;">
            </div>
            <div
                style="display: flex; align-items: center; gap: 0.75rem; font-size: 0.85rem; color: var(--text-light);">
                <input type="checkbox" id="remember"
                    style="width: 1rem; height: 1rem; cursor: pointer; accent-color: var(--primary-color);">
                <label for="remember" style="cursor: pointer; font-weight: 400;">Keep me signed in</label>
            </div>
            <button type="submit" class="btn-primary"
                style="padding: 1.25rem; width: 100%; font-size: 0.95rem; letter-spacing: 0.1em; font-weight: 700; border-radius: var(--border-radius-md);">SIGN
                IN</button>
            <div style="text-align: center; font-size: 0.9rem; color: var(--text-light); margin-top: 2rem;">
                New to HIKART? <a href="register.php"
                    style="color: var(--accent-color); text-decoration: none; font-weight: 700; border-bottom: 1.5px solid var(--accent-color); padding-bottom: 2px;">Become
                    a Member</a>
            </div>
            <a href="home.php"
                style="display: block; text-align: center; margin-top: 1rem; font-size: 0.8rem; color: var(--text-light); text-decoration: none; transition: var(--transition-base);"
                onmouseover="this.style.color='var(--primary-color)'" onmouseout="this.style.color='var(--text-light)'">
                <i class="fas fa-chevron-left" style="font-size: 0.7rem; margin-right: 0.5rem;"></i>DISCOVER COLLECTION
            </a>
        </form>
    </div>
</body>

</html>