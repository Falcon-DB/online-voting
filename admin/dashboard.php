<?php
require '../includes/db.php';
require '../includes/auth.php';
require_login();
if($_SESSION['role']!=='admin'){ echo "Forbidden"; exit; }
$elections = $pdo->query("SELECT * FROM elections")->fetchAll();
?>
<a href="add_election.php">Create Election</a>
<h2>Elections</h2>
<?php foreach($elections as $e) echo $e['id']." - ".htmlspecialchars($e['title'])." (".$e['status'].")<br>"; ?>
