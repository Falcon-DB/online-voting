<?php
require 'includes/db.php';
$elections = $pdo->query("SELECT * FROM elections")->fetchAll();
?>
<!doctype html><title>Results</title>
<?php foreach($elections as $e): ?>
  <h2><?=htmlspecialchars($e['title'])?></h2>
  <?php
    $stmt = $pdo->prepare("SELECT c.name, COUNT(v.id) AS votes
      FROM candidates c LEFT JOIN votes v ON v.candidate_id=c.id
      WHERE c.election_id=? GROUP BY c.id ORDER BY votes DESC");
    $stmt->execute([$e['id']]);
    foreach($stmt->fetchAll() as $row){
      echo htmlspecialchars($row['name']) . " - " . $row['votes'] . " votes<br>";
    }
  ?>
<?php endforeach; ?>
<a href="dashboard.php">Back</a>
