<?php
require_once __DIR__ . '/../inc/auth.php';
require_role(['admin']);
// simple CRUD for menu
if ($_SERVER['REQUEST_METHOD']==='POST'){
    if (isset($_POST['add'])){
        $name = $_POST['name']; $price = $_POST['price']; $desc = $_POST['description'];
        $stmt = $mysqli->prepare("INSERT INTO menu (name,price,description) VALUES (?,?,?)");
        $stmt->bind_param('sds',$name,$price,$desc); $stmt->execute();
    }
    if (isset($_POST['edit'])){
        $id = $_POST['id']; $name = $_POST['name']; $price = $_POST['price']; $desc = $_POST['description'];
        $stmt = $mysqli->prepare("UPDATE menu SET name=?,price=?,description=? WHERE id=?");
        $stmt->bind_param('sdsi',$name,$price,$desc,$id); $stmt->execute();
    }
}
if (isset($_GET['delete'])){
    $id = (int)$_GET['delete']; $mysqli->query("DELETE FROM menu WHERE id=$id");
}
$res = $mysqli->query("SELECT * FROM menu ORDER BY id DESC");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menu Management - Cafe Management</title>
  <link rel="stylesheet" href="/cafe-management/assets/style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>
<div class="container">
  <div class="nav-breadcrumb">
    <a href="dashboard.php" class="nav-link">🏠 Dashboard</a> • 
    <span>🍽️ Menu Management</span>
    <div style="float: right;">
      <a href="/cafe-management/logout.php" class="nav-link">🚪 Logout</a>
    </div>
    <div style="clear: both;"></div>
  </div>

  <h1>🍽️ Menu Management</h1>
  
  <h2>➕ Add New Menu Item</h2>
  <form method="post">
    <label>
      <span>🏷️ Item Name</span>
      <input name="name" type="text" placeholder="e.g., Cappuccino" required>
    </label>
    <label>
      <span>💰 Price (Rp)</span>
      <input name="price" type="number" step="0.01" placeholder="e.g., 25000" required>
    </label>
    <label>
      <span>📝 Description</span>
      <textarea name="description" placeholder="Brief description of the item (optional)"></textarea>
    </label>
    <button name="add" type="submit">✨ Add Menu Item</button>
  </form>

  <h2>📋 Current Menu Items</h2>
  <div class="table-container">
    <table>
      <tr>
        <th>ID</th>
        <th>🏷️ Name</th>
        <th>💰 Price</th>
        <th>📝 Description</th>
        <th>⚙️ Actions</th>
      </tr>
      <?php while($row=$res->fetch_assoc()): ?>
        <tr>
          <td><strong>#<?php echo e($row['id']); ?></strong></td>
          <td><?php echo e($row['name']); ?></td>
          <td><strong>Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></strong></td>
          <td><?php echo e($row['description']) ?: '<em style="color: var(--text-muted);">No description</em>'; ?></td>
          <td class="actions">
            <a class="btn btn-warning" href="menu.php?edit=<?php echo $row['id']; ?>">✏️ Edit</a>
            <a class="btn btn-danger" href="menu.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this menu item?')">🗑️ Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>

  <?php if (isset($_GET['edit'])):
    $eid = (int)$_GET['edit']; $rs = $mysqli->query("SELECT * FROM menu WHERE id=$eid")->fetch_assoc();
  ?>
    <h2>Edit Item #<?php echo $eid; ?></h2>
    <form method="post">
      <input type="hidden" name="id" value="<?php echo $eid; ?>">
      <label>Name<br><input name="name" value="<?php echo e($rs['name']); ?>" required></label>
      <label>Price<br><input name="price" type="number" step="0.01" value="<?php echo e($rs['price']); ?>" required></label>
      <label>Description<br><textarea name="description"><?php echo e($rs['description']); ?></textarea></label>
      <button name="edit" type="submit">Save</button>
    </form>
  <?php endif; ?>
</div></body></html>
