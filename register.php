<?php
require 'includes/db.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name=trim($_POST['name']);
    $email=trim($_POST['email']);
    $pwd=password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt=$pdo->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
    $stmt->execute([$name,$email,$pwd]);
    header('Location: login.php'); exit;
}
?>
<!doctype html><title>Register</title>
<form method="post">
  <input name="name" placeholder="Full name" required><br>
  <input name="email" type="email" placeholder="Email" required><br>
  <input name="password" type="password" placeholder="Password" required><br>
  <button type="submit">Register</button>
</form>
<a href="login.php">Login</a>
