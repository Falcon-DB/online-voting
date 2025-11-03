<?php
require 'includes/db.php';
require 'includes/auth.php';
require_login();
$user_id = $_SESSION['user_id'];
$elections = $pdo->query("SELECT * FROM elections WHERE status='open'")->fetchAll();
?>
<!doctype html><title>Dashboard</title>
<h2>Open Elections</h2>
<?php foreach($elections as $e): ?>
  <h3><?=htmlspecialchars($e['title'])?></h3>
  <?php
    $stmt = $pdo->prepare("SELECT * FROM candidates WHERE election_id=?");
    $stmt->execute([$e['id']]);
    $candidates = $stmt->fetchAll();
    foreach($candidates as $c):
  ?>
    <form method="post" action="vote.php">
      <input type="hidden" name="election_id" value="<?=$e['id']?>">
      <input type="hidden" name="candidate_id" value="<?=$c['id']?>">
      <button type="submit" name="vote"><?=htmlspecialchars($c['name'])?></button>
    </form>
  <?php endforeach; ?>
<?php endforeach; ?>
<a href="result.php">View Results</a> | <a href="logout.php">Logout</a>
