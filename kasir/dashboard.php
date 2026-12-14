<?php
require_once __DIR__ . '/../inc/auth.php';
require_role(['kasir1','kasir2']);
$u = current_user();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cashier Dashboard - Cafe Management</title>
  <link rel="stylesheet" href="/cafe-management/assets/style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>
<div class="container">
  <div class="nav-breadcrumb">
    <span>👋 Welcome, <strong><?php echo e($u['username']); ?></strong> (Cashier)</span>
    <div style="float: right;">
      <a href="/cafe-management/logout.php" class="nav-link">🚪 Logout</a>
    </div>
    <div style="clear: both;"></div>
  </div>

  <h1>💰 Cashier Dashboard</h1>
  
  <div class="dashboard-grid">
    <div class="dashboard-card">
      <div class="card-icon">🛒</div>
      <h3>Create Order</h3>
      <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">
        Start a new customer order, add items, and process transactions.
      </p>
      <a href="order.php" class="btn btn-success">📝 New Order</a>
    </div>
    
    <div class="dashboard-card">
      <div class="card-icon">📋</div>
      <h3>View Menu</h3>
      <p style="color: var(--text-secondary); margin-bottom: 1.5rem;">
        Browse the current menu items and their prices for reference.
      </p>
      <a href="/cafe-management/admin/menu.php" class="btn btn-secondary">👀 Browse Menu</a>
    </div>
    
    <div class="dashboard-card">
      <div class="card-icon">📈</div>
      <h3>Today's Activity</h3>
      <div style="color: var(--text-secondary);">
        <p>🛍️ Orders Today: <strong>
        <?php 
        $today_orders = $mysqli->query("SELECT COUNT(*) as count FROM transaksi WHERE DATE(created_at) = CURDATE() AND cashier = '".$mysqli->real_escape_string($u['username'])."'")->fetch_assoc()['count'];
        echo $today_orders;
        ?></strong></p>
        <p>💵 Revenue Today: <strong>Rp 
        <?php 
        $today_revenue = $mysqli->query("SELECT COALESCE(SUM(total), 0) as revenue FROM transaksi WHERE DATE(created_at) = CURDATE() AND status = 'paid' AND cashier = '".$mysqli->real_escape_string($u['username'])."'")->fetch_assoc()['revenue'];
        echo number_format($today_revenue, 0, ',', '.');
        ?></strong></p>
      </div>
    </div>
  </div>

  <div style="margin-top: 3rem; text-align: center; color: var(--text-muted);">
    <small>Cafe Management System • Cashier Panel</small>
  </div>
</div>
</body>
</html>
