<?php
require_once "../config.php";
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$msg="";
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email = trim($_POST['email'] ?? "");
  $password = $_POST['password'] ?? "";
  $stmt = $conn->prepare("SELECT id,name,email,password,is_admin FROM users WHERE email=? AND is_admin=1");
  $stmt->bind_param("s",$email);
  $stmt->execute();
  $res = $stmt->get_result();
  if($row=$res->fetch_assoc()){
    if(password_verify($password, $row['password'])){
      $_SESSION['admin']=$row;
      header("Location: dashboard.php"); exit;
    }
  }
  $msg="Invalid admin credentials.";
}
?>
<!DOCTYPE html>
<html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width">
<title>Admin Login</title>
<link rel="stylesheet" href="../assets/styles.css">
</head><body class="container">
  <div class="card">
    <h2>Admin Login</h2>
    <?php if($msg): ?><div class="alert"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
    <form method="post">
      <label>Email</label>
      <input class="input" name="email" type="email">
      <label>Password</label>
      <input class="input" name="password" type="password">
      <button class="btn primary" type="submit">Login</button>
    </form>
    <p class="small"><a href="../index.php">← Back to site</a></p>
  </div>
</body></html>
