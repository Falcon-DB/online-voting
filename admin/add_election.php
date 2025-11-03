<?php
require '../includes/db.php';
require '../includes/auth.php';
require_login();
if($_SESSION['role']!=='admin') exit('Forbidden');
if($_SERVER['REQUEST_METHOD']==='POST'){
  $title = $_POST['title']; $stmt=$pdo->prepare("INSERT INTO elections (title,status) VALUES (?,?)"); $stmt->execute([$title,'open']);
  header('Location: dashboard.php'); exit;
}
?>
<form method="post">
  <input name="title" placeholder="Election title" required><br>
  <button>Create</button>
</form>
