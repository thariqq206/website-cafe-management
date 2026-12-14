<?php
require_once __DIR__ . '/../inc/auth.php';
require_role(['admin']);
$u = current_user();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - Cafe Management</title>
  <link rel="stylesheet" href="/cafe-management/assets/style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>
<div class="container">
  <div class="nav-breadcrumb">
    <span>👋 Welcome back, <strong><?php echo e($u['username']); ?></strong> (Administrator)</span>
    <div style="float: right;">
      <a href="/cafe-management/logout.php" class="nav-link">🚪 Logout</a>
    </div>
    <div style="clear: both;"></div>
  </div>

  <h1>🏪 Admin Dashboard</h1>
  
  <div class="dashboard-grid">
    <div class="dashboard-card">
      <div class="card-icon">🍽️</div>
      <h3>Menu Management</h3>
      <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">
        Add, edit, and manage your cafe's menu items, prices, and descriptions.
      </p>
      <a href="menu.php" class="btn">Manage Menu Items</a>
    </div>
    
    <div class="dashboard-card">
      <div class="card-icon">👥</div>
      <h3>Staff Management</h3>
      <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">
        Manage cashier accounts, permissions, and user access control.
      </p>
      <a href="users.php" class="btn">Manage Staff</a>
    </div>
    
    <div class="dashboard-card">
      <div class="card-icon">📊</div>
      <h3>Quick Stats</h3>
      <div style="color: var(--text-secondary);">
        <p>🛍️ Total Menu Items: <strong>
        <?php 
        $menu_count = $mysqli->query("SELECT COUNT(*) as count FROM menu")->fetch_assoc()['count'];
        echo $menu_count;
        ?></strong></p>
        <p>👤 Total Staff: <strong>
        <?php 
        $user_count = $mysqli->query("SELECT COUNT(*) as count FROM users WHERE role != 'admin'")->fetch_assoc()['count'];
        echo $user_count;
        ?></strong></p>
      </div>
    </div>
  </div>

  <div style="margin-top: 3rem; text-align: center; color: var(--text-muted);">
    <small>Cafe Management System • Admin Panel</small>
  </div>
</div>
</body>
</html>
