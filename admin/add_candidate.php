<?php
require '../includes/db.php';
require '../includes/auth.php';
require_login();
if($_SESSION['role']!=='admin') exit('Forbidden');
if($_SERVER['REQUEST_METHOD']==='POST'){
  $election_id=(int)$_POST['election_id']; $name=$_POST['name'];
  $stmt=$pdo->prepare("INSERT INTO candidates (election_id,name) VALUES (?,?)"); $stmt->execute([$election_id,$name]);
  header('Location: dashboard.php'); exit;
}
$elections = $pdo->query("SELECT * FROM elections")->fetchAll();
?>
<form method="post">
  <select name="election_id"><?php foreach($elections as $e) echo "<option value='{$e['id']}'>".htmlspecialchars($e['title'])."</option>";?></select><br>
  <input name="name" placeholder="Candidate name"><br>
  <button>Add</button>
</form>
