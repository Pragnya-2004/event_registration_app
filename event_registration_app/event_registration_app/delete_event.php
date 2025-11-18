<?php session_start(); include 'db.php'; if(!isset($_SESSION['admin'])){ header('Location: admin_login.php'); exit; }
if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $conn->query("DELETE FROM events WHERE id=$id");
}
header('Location: admin.php'); exit;
?>