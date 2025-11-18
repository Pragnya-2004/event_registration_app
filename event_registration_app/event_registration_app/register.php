<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
$event_id = intval($_POST['event_id']);
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone']);

// basic validation
if (empty($name) || empty($email) || $event_id<=0) {
  die('Missing required fields');
}

// prepared statement
$stmt = $conn->prepare('INSERT INTO registrations (event_id,name,email,phone) VALUES (?,?,?,?)');
$stmt->bind_param('isss', $event_id, $name, $email, $phone);
if ($stmt->execute()) {
  header('Location: index.php?registered=1');
  exit;
} else {
  die('Error: '.$conn->error);
}
?>