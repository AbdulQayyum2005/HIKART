<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - HIKART</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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
        <h2 class="text-center mb-6">Reset Password</h2>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php echo $_SESSION['success'];
                unset($_SESSION['success']); ?>
            </div>
            <div class="text-center">
                <a href="login.php" class="btn-primary" style="display:inline-block; margin-top:1rem;">Back to Login</a>
            </div>
        <?php else: ?>

            <p class="text-center mb-6" style="color: var(--text-light); font-size: 0.875rem;">
                Enter your email address and we'll send you a link to reset your password.
            </p>

            <form action="" method="POST">

                <div class="form-group">
                    <label for="email"
                        style="font-weight: 600; color: var(--text-color); margin-bottom: 0.5rem; display: block;">Email
                        Address</label>
                    <input type="email" id="email" name="email" required placeholder="your@email.com"
                        style="width: 100%; padding: 0.75rem; border-radius: var(--border-radius-sm); border: 1px solid var(--glass-border); background: var(--background-color); color: var(--text-color); outline: none;">
                </div>

                <button type="submit" name="reset" class="btn-primary mb-4">Send Reset Link</button>

                <div class="text-center" style="font-size: 0.875rem;">
                    Remember your password? <a href="login.php"
                        style="color: var(--accent-color); text-decoration: none; font-weight: 600;">Login</a>
                </div>
                <div class="text-center mt-4">
                    <a href="home.php"
                        style="display: block; text-align: center; margin-top: 1rem; font-size: 0.8rem; color: var(--text-light); text-decoration: none;">Back
                        to home</a>
                </div>
            </form>

            <?php
            if (isset($_POST['reset'])) {
                // Simulation of password reset
                $_SESSION['success'] = "If an account exists for that email, we have sent password reset instructions.";
                echo "<script>window.location.href='forgot_password.php';</script>";
            }
            ?>
        <?php endif; ?>
    </div>
</body>

</html>