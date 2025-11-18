<?php include 'db.php'; ?>
<?php
if (!isset($_GET['id'])) { header('Location: index.php'); exit; }
$id = intval($_GET['id']);
$stmt = $conn->prepare('SELECT * FROM events WHERE id=?');
$stmt->bind_param('i',$id); $stmt->execute(); $res = $stmt->get_result();
$e = $res->fetch_assoc();
if (!$e) { header('Location: index.php'); exit; }
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><title>Event Details</title>
<meta name='viewport' content='width=device-width,initial-scale=1'>
<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'>
<link rel='stylesheet' href='assets/css/style.css'></head><body>
<nav class='navbar navbar-expand-lg navbar-dark neon-nav'><div class='container'><a class='navbar-brand' href='index.php'>Evently</a></div></nav>
<div class='container my-5'>
  <div class='card p-4 shadow-sm'>
    <h3 class='neon'>{$e['title']}</h3>
    <p class='text-muted small'>".htmlspecialchars($e['location'])." • ".date('M d, Y',strtotime($e['event_date']))." • ".date('g:i A',strtotime($e['event_time']))."</p>
    <p>".nl2br(htmlspecialchars($e['description']))."</p>
    <a href='index.php' class='btn btn-outline-secondary'>Back</a>
    <button class='btn btn-success registerBtn' data-id='{$e['id']}' data-title='".htmlspecialchars($e['title'],ENT_QUOTES)."'>Register</button>
  </div>
</div>
<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js'></script>
<script src='assets/js/script.js'></script>
</body></html>
