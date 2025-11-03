<?php
require 'includes/db.php';
require 'includes/auth.php';
require_login();
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['vote'])){
  $user_id = $_SESSION['user_id'];
  $election_id = (int)$_POST['election_id'];
  $candidate_id = (int)$_POST['candidate_id'];
  // check already voted
  $stmt = $pdo->prepare("SELECT id FROM votes WHERE user_id=? AND election_id=?");
  $stmt->execute([$user_id,$election_id]);
  if($stmt->fetch()){ echo "<script>alert('You already voted'); window.location='dashboard.php'</script>"; exit; }
  $stmt = $pdo->prepare("INSERT INTO votes (user_id,candidate_id,election_id) VALUES (?,?,?)");
  $stmt->execute([$user_id,$candidate_id,$election_id]);
  echo "<script>alert('Vote cast'); window.location='dashboard.php'</script>"; exit;
}
header('Location: dashboard.php'); exit;
