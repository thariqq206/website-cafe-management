<?php
require_once __DIR__ . '/../inc/auth.php';
require_role(['admin']);
// manage kasir users
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    if (isset($_POST['add'])){
        $username = $_POST['username']; $password = $_POST['password']; $role = $_POST['role'];
        $stmt = $mysqli->prepare("INSERT INTO users (username,password,role) VALUES (?,?,?)");
        $stmt->bind_param('sss',$username,$password,$role); $stmt->execute();
    }
    if (isset($_POST['delete'])){
        $id = (int)$_POST['id']; $mysqli->query("DELETE FROM users WHERE id=$id");
    }
}
$res = $mysqli->query("SELECT id,username,role FROM users ORDER BY id DESC");
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Manage Kasir</title><link rel="stylesheet" href="/cafe-management/assets/style.css"></head>
<body><div class="container">
  <h1>Manage Kasir</h1>
  <p><a href="dashboard.php">Back</a></p>
  <h2>Add Kasir</h2>
  <form method="post">
    <label>Username<br><input name="username" required></label>
    <label>Password<br><input name="password" required></label>
    <label>Role<br>
      <select name="role">
        <option value="kasir1">kasir1</option>
        <option value="kasir2">kasir2</option>
      </select>
    </label>
    <button name="add" type="submit">Add</button>
  </form>

  <h2>Existing Users</h2>
  <table>
    <tr><th>ID</th><th>Username</th><th>Role</th><th>Action</th></tr>
    <?php while($row=$res->fetch_assoc()): ?>
      <tr>
        <td><?php echo e($row['id']); ?></td>
        <td><?php echo e($row['username']); ?></td>
        <td><?php echo e($row['role']); ?></td>
        <td>
          <?php if($row['username']!=='admin'): ?>
            <form method="post" style="display:inline">
              <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
              <button name="delete" onclick="return confirm('Delete user?')">Delete</button>
            </form>
          <?php endif; ?>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
</div></body></html>
