<?php session_start(); include 'db.php'; if(!isset($_SESSION['admin'])){ header('Location: admin_login.php'); exit; }
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $title = $_POST['title']; $desc = $_POST['description']; $loc = $_POST['location'];
  $date = $_POST['event_date']; $time = $_POST['event_time']; $cap = intval($_POST['capacity']);
  $stmt = $conn->prepare('INSERT INTO events (title,description,location,event_date,event_time,capacity) VALUES (?,?,?,?,?,?)');
  $stmt->bind_param('sssssi',$title,$desc,$loc,$date,$time,$cap);
  if ($stmt->execute()) header('Location: admin.php');
  else die('Error: '.$conn->error);
}
?>
<!doctype html><html lang='en'><head><meta charset='utf-8'><title>Add Event</title>
<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'><link rel='stylesheet' href='assets/css/style.css'></head><body>
<div class='container my-5'><div class='card p-4 shadow-sm'><h4 class='neon mb-3'>Add Event</h4>
<form method='POST'>
  <div class='mb-3'><label>Title</label><input name='title' class='form-control' required></div>
  <div class='mb-3'><label>Description</label><textarea name='description' class='form-control' rows='4'></textarea></div>
  <div class='mb-3'><label>Location</label><input name='location' class='form-control'></div>
  <div class='row g-2'><div class='col'><label>Date</label><input name='event_date' type='date' class='form-control' required></div><div class='col'><label>Time</label><input name='event_time' type='time' class='form-control' required></div></div>
  <div class='mb-3 mt-3'><label>Capacity</label><input name='capacity' type='number' class='form-control' value='0'></div>
  <button class='btn btn-success'>Create Event</button> <a href='admin.php' class='btn btn-secondary'>Cancel</a>
</form></div></div></body></html>
