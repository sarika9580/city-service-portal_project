<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>City Service Finder Portal</title>
  <link rel="stylesheet" href="assets/styles.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
  <header class="site-header">
    <div class="container">
      <h1>City Service Finder</h1>
      <nav>
        <a href="index.php">Home</a>
        <?php if(isset($_SESSION['user'])): ?>
          <span>Hi, <?= htmlspecialchars($_SESSION['user']['name']) ?></span>
          <a href="logout.php">Logout</a>
        <?php else: ?>
          <a href="register.php">Register</a>
          <a href="login.php">Login</a>
        <?php endif; ?>
        <a class="admin-link" href="admin/admin_login.php">Admin</a>
      </nav>
    </div>
  </header>
  <main class="container">
