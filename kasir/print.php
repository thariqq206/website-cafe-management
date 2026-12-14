<?php
require_once __DIR__ . '/../inc/auth.php';
require_role(['kasir1','kasir2']);
if (!isset($_GET['tid'])) { header('Location: order.php'); exit; }
$tid = (int)$_GET['tid'];
$tran = $mysqli->query("SELECT * FROM transaksi WHERE id=$tid")->fetch_assoc();
if (!$tran) { echo 'Not found'; exit; }
$items = $mysqli->query("SELECT oi.*, m.name FROM order_items oi JOIN menu m ON m.id=oi.menu_id WHERE oi.transaksi_id=$tid");
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Struk #<?php echo $tid; ?></title><link rel="stylesheet" href="/cafe-management/assets/style.css"></head>
<body>
<div class="container">
  <h2>STRUK PEMBAYARAN</h2>
  <p>Transaksi #: <?php echo $tid; ?> <br>Waktu: <?php echo $tran['created_at']; ?></p>
  <table>
    <tr><th>Item</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr>
    <?php while($it=$items->fetch_assoc()): ?>
      <tr>
        <td><?php echo e($it['name']); ?></td>
        <td><?php echo e($it['qty']); ?></td>
        <td><?php echo e(number_format($it['price'],0,',','.')); ?></td>
        <td><?php echo e(number_format($it['qty']*$it['price'],0,',','.')); ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
  <p>Total: Rp <?php echo e(number_format($tran['total'],0,',','.')); ?></p>
  <p>Paid: Rp <?php echo e(number_format($tran['paid_amount'],0,',','.')); ?> | Change: Rp <?php echo e(number_format($tran['change_amount'],0,',','.')); ?></p>
  <p><a href="javascript:window.print()">Cetak</a> | <a href="/cafe-management/kasir/dashboard.php">Selesai</a></p>
</div>
</body>
</html>
