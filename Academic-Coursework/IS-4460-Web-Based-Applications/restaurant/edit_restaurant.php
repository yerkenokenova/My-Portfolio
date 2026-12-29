<?php
<?php include('../session_check.php'); ?>

require_once __DIR__ . '/../db_connect.php';
session_start();
if (!($_SESSION['role'] ?? '')==='admin') {
  header("Location: ../login.php"); exit;
}
$id = intval($_GET['id'] ?? 0);
$r  = $mysqli->query("SELECT * FROM restaurant WHERE id=$id")
               ->fetch_assoc();
if (!$r) {
  header("Location: restaurant-list.php"); exit;
}
?>
<!doctype html>
<h1>Edit “<?= htmlspecialchars($r['name']) ?>”</h1>
<form method="post" action="edit_restaurant_process.php">
  <input type="hidden" name="id" value="<?= $r['id'] ?>">
  Name:        <input name="name" value="<?= htmlspecialchars($r['name']) ?>"><br>
  Description: <textarea name="description"><?= htmlspecialchars($r['description']) ?></textarea><br>
  Address:     <input name="address" value="<?= htmlspecialchars($r['address']) ?>"><br>
  Phone:       <input name="phone" value="<?= htmlspecialchars($r['phone']) ?>"><br>
  Email:       <input name="email" value="<?= htmlspecialchars($r['email']) ?>"><br>
  <button>Save Changes</button>
</form>
<p><a href="restaurant-list.php">← Back to List</a></p>
