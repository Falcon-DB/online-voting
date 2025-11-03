<?php
require 'includes/db.php';
session_start();
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email=$_POST['email']; $password=$_POST['password'];
  $stmt=$pdo->prepare("SELECT * FROM users WHERE email=?"); $stmt->execute([$email]); $user=$stmt->fetch();
  if($user && password_verify($password,$user['password'])){
    $_SESSION['user_id']=$user['id']; $_SESSION['role']=$user['role'];
    header('Location: dashboard.php'); exit;
  } else { $err="Invalid credentials"; }
}
?>
<!doctype html><title>Login</title>
<?php if(!empty($err)) echo "<p>$err</p>"; ?>
<form method="post">
  <input name="email" type="email" placeholder="Email" required><br>
  <input name="password" type="password" placeholder="Password" required><br>
  <button type="submit">Login</button>
</form>
<a href="register.php">Register</a>
