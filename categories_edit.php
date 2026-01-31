<?php include "guard.php"; require_once "../config.php";
$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM categories WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$res = $stmt->get_result();
$cat = $res->fetch_assoc();
if(!$cat){ die('Category not found'); }
?>
<!DOCTYPE html>
<html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width">
<title>Edit Category</title>
<link rel="stylesheet" href="../assets/styles.css">
</head><body class="container">
  <h2>Edit Category</h2>
  <div class="card">
    <form method="post" action="categories.php?action=edit">
      <input type="hidden" name="id" value="<?= $cat['id'] ?>">
      <label>Category Name</label>
      <input class="input" name="category_name" value="<?= htmlspecialchars($cat['category_name']) ?>" required>
      <button class="btn primary" type="submit">Save</button>
    </form>
  </div>
  <p class="small"><a href="categories.php">← Back</a></p>
</body></html>
