<?php
require_once "config.php";
include "includes/header.php";

$name=$email=$msg="";
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name = trim($_POST['name'] ?? "");
  $email = trim($_POST['email'] ?? "");
  $password = $_POST['password'] ?? "";
  if($name && $email && $password){
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $conn->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)");
    $stmt->bind_param("sss",$name,$email,$hash);
    if($stmt->execute()){
      $msg = "Registration successful. You can login now.";
    } else {
      $msg = "Error: " . $conn->error;
    }
  } else { $msg = "All fields are required."; }
}
?>
<div class="card">
  <h2>Create Account</h2>
  <?php if($msg): ?><div class="alert"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
  <form method="post">
    <label>Name</label>
    <input class="input" name="name" value="<?= htmlspecialchars($name) ?>">
    <label>Email</label>
    <input class="input" name="email" type="email" value="<?= htmlspecialchars($email) ?>">
    <label>Password</label>
    <input class="input" name="password" type="password">
    <button class="btn primary" type="submit">Register</button>
  </form>
</div>
<?php include "includes/footer.php"; ?>
