<?php
require_once "config.php";
include "includes/header.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT s.*, c.category_name FROM services s JOIN categories c ON s.category_id=c.id WHERE s.id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$svc = $res->fetch_assoc();
if(!$svc){ echo '<div class="alert">Service not found.</div>'; include "includes/footer.php"; exit; }
?>
<div class="card">
  <h2><?= htmlspecialchars($svc['name']) ?></h2>
  <p><span class="badge"><?= htmlspecialchars($svc['category_name']) ?></span></p>
  <p><strong>Address:</strong> <?= htmlspecialchars($svc['address']) ?></p>
  <p><strong>City:</strong> <?= htmlspecialchars($svc['city']) ?></p>
  <p><strong>Contact:</strong> <a href="tel:<?= htmlspecialchars($svc['contact']) ?>"><?= htmlspecialchars($svc['contact']) ?></a></p>
  <?php if(!empty($svc['timings'])): ?>
    <p><strong>Timings:</strong> <?= htmlspecialchars($svc['timings']) ?></p>
  <?php endif; ?>
  <?php if(!empty($svc['description'])): ?>
    <p><?= nl2br(htmlspecialchars($svc['description'])) ?></p>
  <?php endif; ?>
</div>
<?php include "includes/footer.php"; ?>
