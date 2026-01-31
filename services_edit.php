<?php include "guard.php"; require_once "../config.php";
$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM services WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$res = $stmt->get_result();
$svc = $res->fetch_assoc();
if(!$svc){ die('Service not found'); }
$cats = $conn->query("SELECT * FROM categories ORDER BY category_name");
?>
<!DOCTYPE html>
<html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width">
<title>Edit Service</title>
<link rel="stylesheet" href="../assets/styles.css">
</head><body class="container">
  <h2>Edit Service</h2>
  <div class="card">
    <form method="post" action="services.php?action=edit">
      <input type="hidden" name="id" value="<?= $svc['id'] ?>">
      <div class="form-row">
        <div>
          <label>Name</label>
          <input class="input" name="name" value="<?= htmlspecialchars($svc['name']) ?>" required>
        </div>
        <div>
          <label>Category</label>
          <select class="input" name="category_id" required>
            <?php while($c=$cats->fetch_assoc()): ?>
              <option value="<?= $c['id'] ?>" <?= $svc['category_id']==$c['id']?'selected':''; ?>><?= htmlspecialchars($c['category_name']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
      </div>
      <div class="form-row">
        <div>
          <label>City</label>
          <input class="input" name="city" value="<?= htmlspecialchars($svc['city']) ?>" required>
        </div>
        <div>
          <label>Contact</label>
          <input class="input" name="contact" value="<?= htmlspecialchars($svc['contact']) ?>" required>
        </div>
      </div>
      <label>Address</label>
      <input class="input" name="address" value="<?= htmlspecialchars($svc['address']) ?>" required>
      <label>Timings</label>
      <input class="input" name="timings" value="<?= htmlspecialchars($svc['timings']) ?>">
      <label>Description</label>
      <textarea class="input" name="description" rows="3"><?= htmlspecialchars($svc['description']) ?></textarea>
      <button class="btn primary" type="submit">Save</button>
    </form>
  </div>
  <p class="small"><a href="services.php">← Back</a></p>
</body></html>
