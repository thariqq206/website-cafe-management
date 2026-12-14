<?php
require_once __DIR__ . '/inc/auth.php';
if (is_logged_in()) {
    $u = current_user();
    if ($u['role'] === 'admin') header('Location: /cafe-management/admin/dashboard.php');
    else header('Location: /cafe-management/kasir/dashboard.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Cafe Management System</title>
  <link rel="stylesheet" href="/cafe-management/assets/style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body class="login-page">
  <div class="container login-container">
    <div class="login-header">
      <h1>☕ Cafe Management</h1>
      <p style="color: var(--text-secondary); margin-top: -1rem;">Welcome back! Please sign in to continue.</p>
    </div>
    
    <?php if (!empty($login_error)): ?>
      <div class="error"><?php echo e($login_error); ?></div>
    <?php endif; ?>
    
    <form method="post">
      <input type="hidden" name="action" value="login">
      <label>
        <span>Username</span>
        <input name="username" type="text" placeholder="Enter your username" required>
      </label>
      <label>
        <span>Password</span>
        <input name="password" type="password" placeholder="Enter your password" required>
      </label>
      <button type="submit">🔐 Sign In</button>
    </form>
    
    <div class="login-demo-info">
      <strong>Demo Accounts:</strong><br>
      <code>admin / admin123</code> (Administrator)<br>
      <code>kasir1 / kasir123</code> (Cashier 1)<br>
      <code>kasir2 / kasir123</code> (Cashier 2)
    </div>
  </div>
</body>
</html>
