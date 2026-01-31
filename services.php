<?php include "guard.php"; require_once "../config.php";
$msg = '';
$action = $_GET['action'] ?? '';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $id = (int)($_POST['id'] ?? 0);
  $name = trim($_POST['name'] ?? '');
  $category_id = (int)($_POST['category_id'] ?? 0);
  $city = trim($_POST['city'] ?? '');
  $address = trim($_POST['address'] ?? '');
  $contact = trim($_POST['contact'] ?? '');
  $timings = trim($_POST['timings'] ?? '');
  $description = trim($_POST['description'] ?? '');

  if($action==='add'){
    $stmt = $conn->prepare("INSERT INTO services(name,category_id,city,address,contact,timings,description) VALUES(?,?,?,?,?,?,?)");
    $stmt->bind_param("sisssss",$name,$category_id,$city,$address,$contact,$timings,$description);
    $stmt->execute(); $msg='Service added.';
  } elseif($action==='edit' && $id){
    $stmt = $conn->prepare("UPDATE services SET name=?, category_id=?, city=?, address=?, contact=?, timings=?, description=? WHERE id=?");
    $stmt->bind_param("sisssssi",$name,$category_id,$city,$address,$contact,$timings,$description,$id);
    $stmt->execute(); $msg='Service updated.';
  }
}
if($action==='delete'){
  $id = (int)($_GET['id'] ?? 0);
  if($id){ $conn->query("DELETE FROM services WHERE id=$id"); $msg='Service deleted.'; }
}
$cats = $conn->query("SELECT * FROM categories ORDER BY category_name");
$services = $conn->query("SELECT s.*, c.category_name FROM services s JOIN categories c ON s.category_id=c.id ORDER BY s.id DESC");
?>
<!DOCTYPE html>
<html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width">
<title>Manage Services</title>
<link rel="stylesheet" href="../assets/styles.css">
</head><body class="container">
  <h2>Services</h2>
  <?php if($msg): ?><div class="alert"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <div class="card">
    <form method="post" action="?action=add">
      <div class="form-row">
        <div>
          <label>Name</label>
          <input class="input" name="name" required>
        </div>
        <div>
          <label>Category</label>
          <select class="input" name="category_id" required>
            <?php while($c=$cats->fetch_assoc()): ?>
              <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['category_name']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div>
          <label>City</label>
          <input class="input" name="city" required>
        </div>
        <div>
          <label>Contact</label>
          <input class="input" name="contact" required>
        </div>
      </div>
      <label>Address</label>
      <input class="input" name="address" required>
      <label>Timings</label>
      <input class="input" name="timings" placeholder="10AM - 8PM (Mon-Sat)">
      <label>Description</label>
      <textarea class="input" name="description" rows="3"></textarea>
      <button class="btn primary" type="submit">Add Service</button>
    </form>
  </div>

  <table class="table">
    <tr><th>ID</th><th>Name</th><th>Category</th><th>City</th><th>Contact</th><th>Actions</th></tr>
    <?php while($s=$services->fetch_assoc()): ?>
      <tr>
        <td><?= $s['id'] ?></td>
        <td><?= htmlspecialchars($s['name']) ?></td>
        <td><?= htmlspecialchars($s['category_name']) ?></td>
        <td><?= htmlspecialchars($s['city']) ?></td>
        <td><?= htmlspecialchars($s['contact']) ?></td>
        <td>
          <a class="btn" href="services_edit.php?id=<?= $s['id'] ?>">Edit</a>
          <a class="btn" href="?action=delete&id=<?= $s['id'] ?>" onclick="return confirm('Delete service?');">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
  <p class="small"><a href="dashboard.php">← Back to Dashboard</a></p>
</body></html>
