<?php include "guard.php"; require_once "../config.php"; ?>
<!DOCTYPE html>
<html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="../assets/styles.css">
</head><body class="container">
  <h1>Admin Dashboard</h1>
  <div class="grid">
    <a class="card" href="categories.php"><h3>Manage Categories</h3><p>Add/Edit/Delete service categories.</p></a>
    <a class="card" href="services.php"><h3>Manage Services</h3><p>Add/Edit/Delete services for cities.</p></a>
    <a class="card" href="logout.php"><h3>Logout</h3></a>
  </div>
  <p class="small"><a href="../index.php">← Back to site</a></p>
</body></html>
