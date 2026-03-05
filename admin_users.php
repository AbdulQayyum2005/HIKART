<?php
session_start();
require 'db.php';
require 'csrf_helper.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// Handle user deletion
if (isset($_POST['action']) && $_POST['action'] === 'delete') {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        die("CSRF validation failed.");
    }
    $id = $_POST['id'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin_users.php?msg=User deleted successfully");
    exit();
}

$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users - AdminPanel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>

<body>
    <nav class="navbar" style="border-bottom: 2px solid var(--glass-border);">
        <div class="container nav-content">
            <a href="admin_dashboard.php" class="nav-brand" style="color: var(--text-color);">AdminPanel</a>
            <div class="nav-links">
                <a href="admin_dashboard.php">Overview</a>
                <a href="admin_products.php">Products</a>
                <a href="admin_orders.php">Orders</a>
                <a href="admin_users.php" class="active">Users</a>

                <a href="logout.php" style="color: var(--error-color);">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div
            style="display: flex; justify-content: space-between; align-items: center; margin-top: 2.5rem; margin-bottom: 2rem;">
            <h1>User Management</h1>
            <span
                style="background: var(--accent-glow); color: var(--accent-color); padding: 0.5rem 1rem; border-radius: 2rem; font-weight: 700; font-size: 0.8rem;">
                Total Users:
                <?php echo count($users); ?>
            </span>
        </div>

        <?php if (isset($_GET['msg'])): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($_GET['msg']); ?>
            </div>
        <?php endif; ?>

        <div <div
            style="background: var(--surface-color); border-radius: 0.75rem; padding: 1.5rem; box-shadow: var(--shadow-md); border: 1px solid var(--glass-border);">
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead style="border-bottom: 2px solid var(--glass-border);">
                        <tr>
                            <th style="padding: 1rem;">ID</th>
                            <th style="padding: 1rem;">Username</th>
                            <th style="padding: 1rem;">Email</th>
                            <th style="padding: 1rem;">Joined Date</th>
                            <th style="padding: 1rem; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr style="border-bottom: 1px solid var(--glass-border); transition: var(--transition-base);">
                                <td style="padding: 1rem; color: var(--text-light);">#
                                    <?php echo $user['id']; ?>
                                </td>
                                <td style="padding: 1rem;">
                                    <div style="display: flex; align-items: center; gap: 0.75rem;">
                                        <div
                                            style="width: 32px; height: 32px; background: #e0e7ff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--accent-color); font-weight: 700;">
                                            <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                                        </div>
                                        <span style="font-weight: 600; color: var(--text-color);">
                                            <?php echo htmlspecialchars($user['username']); ?>
                                        </span>
                                    </div>
                                </td>
                                <td style="padding: 1rem; color: var(--text-light);">
                                    <?php echo htmlspecialchars($user['email']); ?>
                                </td>
                                <td style="padding: 1rem; color: var(--text-light); font-size: 0.9rem;">
                                    <?php echo date('M j, Y', strtotime($user['created_at'])); ?>
                                </td>
                                <td style="padding: 1rem; text-align: right;">
                                    <form action="admin_users.php" method="POST" style="display:inline;">
                                        <?php csrf_field(); ?>
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                        <button type="submit"
                                            onclick="return confirm('Are you sure you want to delete this user?')"
                                            style="background:none; border:none; color: var(--error-color); cursor: pointer; font-family: inherit; font-size: 0.9rem; font-weight: 700;">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>

</html>