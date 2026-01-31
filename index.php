<?php
require_once "config.php";
include "includes/header.php";
$cats = $conn->query("SELECT id, category_name FROM categories ORDER BY category_name");

$city = isset($_GET['city']) ? trim($_GET['city']) : "";
$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;

$sql = "SELECT s.*, c.category_name FROM services s 
        JOIN categories c ON s.category_id = c.id
        WHERE 1=1";
$types = "";
$params = [];

if ($city !== "") { $sql .= " AND s.city LIKE ?"; $params[] = "%{$city}%"; $types .= "s"; }
if ($category_id > 0) { $sql .= " AND s.category_id = ?"; $params[] = $category_id; $types .= "i"; }
$sql .= " ORDER BY s.name ASC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
  $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<section class="hero">
  <h2>Find services in your city</h2>
  <form method="get" class="search-row" action="index.php">
    <input class="input" type="text" name="city" placeholder="Enter city (e.g., Basti)" value="<?= htmlspecialchars($city) ?>">
    <select name="category" class="input">
      <option value="0">All Categories</option>
      <?php while($row = $cats->fetch_assoc()): ?>
        <option value="<?= $row['id'] ?>" <?= $category_id == $row['id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($row['category_name']) ?>
        </option>
      <?php endwhile; ?>
    </select>
    <button class="btn primary" type="submit">Search</button>
  </form>
  <p class="small">Tip: Type your city name in English or Hindi (e.g., Basti / बस्ती).</p>
</section>

<h2>Results</h2>
<div class="grid">
<?php while($svc = $result->fetch_assoc()): ?>
  <div class="card">
    <h3><?= htmlspecialchars($svc['name']) ?></h3>
    <p><span class="badge"><?= htmlspecialchars($svc['category_name']) ?></span></p>
    <p><?= htmlspecialchars($svc['address']) ?></p>
    <p>City: <strong><?= htmlspecialchars($svc['city']) ?></strong></p>
    <p>Contact: <a href="tel:<?= htmlspecialchars($svc['contact']) ?>"><?= htmlspecialchars($svc['contact']) ?></a></p>
    <a class="btn" href="service_detail.php?id=<?= $svc['id'] ?>">View Details</a>
  </div>
<?php endwhile; ?>
</div>

<?php include "includes/footer.php"; ?>
