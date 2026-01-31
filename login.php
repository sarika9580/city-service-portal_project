<?php
require_once "config.php";
include "includes/header.php";
$msg="";
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email = trim($_POST['email'] ?? "");
  $password = $_POST['password'] ?? "";
  $stmt = $conn->prepare("SELECT id,name,email,password FROM users WHERE email=?");
  $stmt->bind_param("s",$email);
  $stmt->execute();
  $res = $stmt->get_result();
  if($row=$res->fetch_assoc()){
    if(password_verify($password, $row['password'])){
      $_SESSION['user'] = ['id'=>$row['id'],'name'=>$row['name'],'email'=>$row['email']];
      header("Location: index.php"); exit;
    }
  }
  $msg="Invalid email or password.";
}
?>
<div class="card">
  <h2>Login</h2>
  <?php if($msg): ?><div class="alert"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <form method="post">
    <label>Email</label>
    <input class="input" name="email" type="email">
    <label>Password</label>
    <input class="input" name="password" type="password">
    <button class="btn primary" type="submit">Login</button>
  </form>
</div>
<?php include "includes/footer.php"; ?>
