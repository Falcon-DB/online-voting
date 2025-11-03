<?php
require '../includes/db.php';
session_start();
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email=$_POST['email']; $password=$_POST['password'];
  $stmt=$pdo->prepare("SELECT * FROM users WHERE email=? AND role='admin'"); $stmt->execute([$email]); $user=$stmt->fetch();
  if($user && password_verify($password,$user['password'])){ $_SESSION['user_id']=$user['id']; $_SESSION['role']=$user['role']; header('Location: dashboard.php'); exit; }
  else $err="Invalid";
}
?>
<form method="post">
  <input name="email" type="email" placeholder="Admin email"><br>
  <input name="password" type="password" placeholder="Password"><br>
  <button>Login</button>
</form>
