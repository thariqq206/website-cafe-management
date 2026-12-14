<?php
require_once __DIR__ . '/../inc/auth.php';
require_role(['kasir1','kasir2']);

if (!isset($_GET['tid'])) { header('Location: order.php'); exit; }
$tid = (int)$_GET['tid'];
$tran = $mysqli->query("SELECT * FROM transaksi WHERE id=$tid")->fetch_assoc();
if (!$tran) { echo 'Transaction not found'; exit; }
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['pay'])){
    $paid = (float)$_POST['paid_amount'];
    $change = $paid - $tran['total'];
    if ($paid < $tran['total']) {
        $error = 'Paid amount is less than total.';
    } else {
        $stmt = $mysqli->prepare("UPDATE transaksi SET paid_amount=?, change_amount=?, status='paid' WHERE id=?");
        $stmt->bind_param('ddi',$paid,$change,$tid); $stmt->execute();
        header('Location: print.php?tid='.$tid);
        exit;
    }
}

?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Pembayaran</title><link rel="stylesheet" href="/cafe-management/assets/style.css"></head>
<body><div class="container">
  <h1>Pembayaran Pesanan #<?php echo $tid; ?></h1>
  <p>Total: Rp <?php echo e(number_format($tran['total'],0,',','.')); ?></p>
  <?php if (!empty($error)): ?><div class="error"><?php echo e($error); ?></div><?php endif; ?>
  <form method="post">
    <label>Paid amount (Rp)<br><input name="paid_amount" type="number" step="0.01" required></label>
    <button name="pay" type="submit">Bayar</button>
  </form>
</div></body></html>
