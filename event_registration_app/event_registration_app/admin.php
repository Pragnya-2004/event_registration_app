<?php session_start(); include 'db.php'; if (!isset($_SESSION['admin'])) { header('Location: admin_login.php'); exit; } ?>
<!doctype html><html lang='en'><head><meta charset='utf-8'><title>Admin Panel</title>
<meta name='viewport' content='width=device-width,initial-scale=1'>
<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'>
<link rel='stylesheet' href='assets/css/style.css'></head><body>
<nav class='navbar navbar-expand-lg navbar-dark neon-nav'><div class='container'><a class='navbar-brand' href='index.php'>Evently Admin</a><div class='ms-auto'><a href='logout.php' class='btn btn-outline-light btn-sm'>Logout</a></div></div></nav>
<div class='container my-5'>
  <div class='d-flex gap-3 mb-4'>
    <a class='btn btn-success' href='add_event.php'>+ Add Event</a>
    <a class='btn btn-secondary' href='admin.php?view=registrations'>View Registrations</a>
  </div>

  <?php
    if (isset($_GET['view']) && $_GET['view']==='registrations') {
      $r = $conn->query('SELECT r.*, e.title FROM registrations r JOIN events e ON e.id=r.event_id ORDER BY r.created_at DESC');
      echo "<div class='card shadow-sm'><div class='card-body'><h5>Registrations</h5><div class='table-responsive'><table class='table'><thead><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Event</th><th>Time</th><th>Action</th></tr></thead><tbody>";
      while($row = $r->fetch_assoc()) {
        echo "<tr><td>{$row['id']}</td><td>".htmlspecialchars($row['name'])."</td><td>".htmlspecialchars($row['email'])."</td><td>".htmlspecialchars($row['phone'])."</td><td>".htmlspecialchars($row['title'])."</td><td>{$row['created_at']}</td><td><a href='delete_registration.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Delete?\")'>Delete</a></td></tr>";
      }
      echo "</tbody></table></div></div></div>";
    } else {
      // show events with registration counts
      $e = $conn->query('SELECT e.*, (SELECT COUNT(*) FROM registrations r WHERE r.event_id=e.id) as reg_count FROM events e ORDER BY e.event_date DESC');
      echo "<div class='row g-3'>";
      while($ev = $e->fetch_assoc()) {
        echo "<div class='col-12'><div class='card p-3 shadow-sm'><div class='d-flex justify-content-between'><div><h5 class='mb-1'>".htmlspecialchars($ev['title'])."</h5><div class='small text-muted'>".htmlspecialchars($ev['location'])." • ".date('M d, Y',strtotime($ev['event_date']))."</div></div><div class='text-end'><div class='small'>Registered: <strong>{$ev['reg_count']}</strong></div><a href='edit_event.php?id={$ev['id']}' class='btn btn-sm btn-outline-primary mt-2'>Edit</a> <a href='delete_event.php?id={$ev['id']}' class='btn btn-sm btn-danger mt-2' onclick='return confirm("Delete event?")'>Delete</a></div></div></div></div>";
      }
      echo "</div>";
    }
  ?>

</div></body></html>
