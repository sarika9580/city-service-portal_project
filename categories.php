<?php include "guard.php"; require_once "../config.php";
$action = $_GET['action'] ?? '';
$msg = '';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name = trim($_POST['category_name'] ?? '');
  $id = (int)($_POST['id'] ?? 0);
  if($action==='add' && $name){
    $stmt = $conn->prepare("INSERT INTO categories(category_name) VALUES(?)");
    $stmt->bind_param("s",$name);
    $stmt->execute();
    $msg='Category added.';
  } elseif($action==='edit' && $id && $name){
    $stmt = $conn->prepare("UPDATE categories SET category_name=? WHERE id=?");
    $stmt->bind_param("si",$name,$id);
    $stmt->execute();
    $msg='Category updated.';
  }
}
if($action==='delete'){
  $id = (int)($_GET['id'] ?? 0);
  if($id){ $conn->query("DELETE FROM categories WHERE id=$id"); $msg='Category deleted.'; }
}
$cats = $conn->query("SELECT * FROM categories ORDER BY category_name");
?>
<!DOCTYPE html>
<html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width">
<title>Manage Categories</title>
<link rel="stylesheet" href="../assets/styles.css">
</head><body class="container">
  <h2>Categories</h2>
  <?php if($msg): ?><div class="alert"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <div class="card">
    <form method="post" action="?action=add">
      <label>Category Name</label>
      <input class="input" name="category_name" required>
      <button class="btn primary" type="submit">Add Category</button>
    </form>
  </div>
  <table class="table">
    <tr><th>ID</th><th>Name</th><th>Actions</th></tr>
    <?php while($c=$cats->fetch_assoc()): ?>
      <tr>
        <td><?= $c['id'] ?></td>
        <td><?= htmlspecialchars($c['category_name']) ?></td>
        <td>
          <a class="btn" href="categories_edit.php?id=<?= $c['id'] ?>">Edit</a>
          <a class="btn" href="?action=delete&id=<?= $c['id'] ?>" onclick="return confirm('Delete category?');">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
  <p class="small"><a href="dashboard.php">← Back to Dashboard</a></p>
</body></html>
