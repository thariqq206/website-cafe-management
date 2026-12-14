<?php
require_once __DIR__ . '/../inc/auth.php';
require_role(['kasir1','kasir2']);

// create a new transaction (open) and add items
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['start_order'])){
    // create transaksi
    $cashier = current_user()['username'];
    $mysqli->query("INSERT INTO transaksi (total,cashier) VALUES (0,'".$mysqli->real_escape_string($cashier)."')");
    $tid = $mysqli->insert_id;
    header('Location: order.php?tid='.$tid);
    exit;
}

if (isset($_GET['tid'])){
    $tid = (int)$_GET['tid'];
    // add item
    if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add_item'])){
        $menu_id = (int)$_POST['menu_id']; $qty = (int)$_POST['qty'];
        $m = $mysqli->query("SELECT * FROM menu WHERE id=$menu_id")->fetch_assoc();
        $price = $m['price'];
        $mysqli->query("INSERT INTO order_items (transaksi_id,menu_id,qty,price) VALUES ($tid,$menu_id,$qty,$price)");
        // update total
        $res = $mysqli->query("SELECT SUM(qty*price) as total FROM order_items WHERE transaksi_id=$tid")->fetch_assoc();
        $total = $res['total'] ?: 0;
        $mysqli->query("UPDATE transaksi SET total=$total WHERE id=$tid");
    }
    if (isset($_GET['remove_item'])){
        $iid = (int)$_GET['remove_item']; $mysqli->query("DELETE FROM order_items WHERE id=$iid");
        $res = $mysqli->query("SELECT SUM(qty*price) as total FROM order_items WHERE transaksi_id=$tid")->fetch_assoc();
        $total = $res['total'] ?: 0; $mysqli->query("UPDATE transaksi SET total=$total WHERE id=$tid");
    }

    $tran = $mysqli->query("SELECT * FROM transaksi WHERE id=$tid")->fetch_assoc();
    $items = $mysqli->query("SELECT oi.*, m.name FROM order_items oi JOIN menu m ON m.id=oi.menu_id WHERE oi.transaksi_id=$tid");
}

$menu_list = $mysqli->query("SELECT * FROM menu ORDER BY name");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Management - Cafe Management</title>
  <link rel="stylesheet" href="/cafe-management/assets/style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>
<div class="container">
  <div class="nav-breadcrumb">
    <a href="dashboard.php" class="nav-link">🏠 Dashboard</a> • 
    <span>🛒 Order Management</span>
  </div>

  <h1>🛒 Order Management</h1>
  
  <?php if (!isset($tid)): ?>
    <div class="dashboard-card" style="text-align: center; max-width: 500px; margin: 2rem auto;">
      <div class="card-icon">🆕</div>
      <h3>Start New Order</h3>
      <p style="color: var(--text-secondary); margin-bottom: 2rem;">
        Create a new customer order to begin adding items and processing payment.
      </p>
      <form method="post">
        <button name="start_order" type="submit" class="btn btn-success" style="font-size: 1.1rem; padding: 1rem 2rem;">
          🚀 Start New Order
        </button>
      </form>
    </div>
  <?php else: ?>
    <div style="background: var(--bg-secondary); padding: 1.5rem; border-radius: var(--border-radius-sm); margin-bottom: 2rem; border-left: 4px solid var(--success-color);">
      <h2 style="margin-bottom: 0.5rem;">📋 Order #<?php echo $tid; ?></h2>
      <div style="font-size: 1.3rem; font-weight: 600; color: var(--success-color);">
        Total: Rp <?php echo e(number_format($tran['total'],0,',','.')); ?>
      </div>
    </div>

    <h2>➕ Add Item to Order</h2>
    <form method="post">
      <label>
        <span>🍽️ Select Menu Item</span>
        <select name="menu_id" required>
          <option value="">Choose an item...</option>
          <?php 
          $menu_list = $mysqli->query("SELECT * FROM menu ORDER BY name");
          while($m=$menu_list->fetch_assoc()): ?>
            <option value="<?php echo $m['id']; ?>">
              <?php echo e($m['name']); ?> - Rp <?php echo e(number_format($m['price'],0,',','.')); ?>
            </option>
          <?php endwhile; ?>
        </select>
      </label>
      <label>
        <span>🔢 Quantity</span>
        <input name="qty" type="number" value="1" min="1" max="99" required>
      </label>
      <button name="add_item" type="submit">🛒 Add to Order</button>
    </form>

    <h2>📝 Order Items</h2>
    <?php $items = $mysqli->query("SELECT oi.*, m.name FROM order_items oi JOIN menu m ON m.id=oi.menu_id WHERE oi.transaksi_id=$tid"); ?>
    <?php if ($items->num_rows > 0): ?>
      <div class="table-container">
        <table>
          <tr>
            <th>🍽️ Item</th>
            <th>🔢 Qty</th>
            <th>💰 Unit Price</th>
            <th>💵 Subtotal</th>
            <th>🗑️ Remove</th>
          </tr>
          <?php while($it=$items->fetch_assoc()): ?>
            <tr>
              <td><strong><?php echo e($it['name']); ?></strong></td>
              <td><span style="background: var(--bg-secondary); padding: 0.25rem 0.5rem; border-radius: 4px;"><?php echo e($it['qty']); ?></span></td>
              <td>Rp <?php echo e(number_format($it['price'],0,',','.')); ?></td>
              <td><strong>Rp <?php echo e(number_format($it['price']*$it['qty'],0,',','.')); ?></strong></td>
              <td class="actions">
                <a href="order.php?tid=<?php echo $tid; ?>&remove_item=<?php echo $it['id']; ?>" 
                   class="btn btn-danger" 
                   onclick="return confirm('Remove this item from the order?')">❌ Remove</a>
              </td>
            </tr>
          <?php endwhile; ?>
        </table>
      </div>

      <div style="margin-top: 2rem; text-align: center;">
        <a class="btn btn-success" href="payment.php?tid=<?php echo $tid; ?>" style="font-size: 1.1rem; padding: 1rem 2rem;">
          💳 Process Payment
        </a>
      </div>
    <?php else: ?>
      <div style="text-align: center; padding: 3rem; color: var(--text-muted);">
        <div style="font-size: 3rem; margin-bottom: 1rem;">🛒</div>
        <p>No items in this order yet. Add some items above to get started!</p>
      </div>
    <?php endif; ?>
  <?php endif; ?>
</div></body></html>
