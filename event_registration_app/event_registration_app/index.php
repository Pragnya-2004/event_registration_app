<?php include 'db.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Event Registration</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark neon-nav">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Evently</a>
    <div class="d-flex gap-2">
      <a href="admin_login.php" class="btn btn-outline-light btn-sm">Admin</a>
    </div>
  </div>
</nav>

<header class="hero py-5">
  <div class="container text-center text-white">
    <h1 class="display-5 fw-bold">Upcoming Workshops & Events</h1>
    <p class="lead">Join interactive workshops — register in a click.</p>
  </div>
</header>

<main class="container my-5">
  <div class="row g-4">
    <?php
      $q = "SELECT * FROM events ORDER BY event_date ASC, event_time ASC";
      $res = $conn->query($q);
      if ($res && $res->num_rows>0) {
        while ($e = $res->fetch_assoc()) {
          $date = date('M d, Y', strtotime($e['event_date']));
          $time = date('g:i A', strtotime($e['event_time']));
          echo "<div class='col-12 col-md-6 col-lg-4'>
            <div class='card event-card shadow-sm h-100'>
              <div class='card-body d-flex flex-column'>
                <h5 class='card-title neon'>{$e['title']}</h5>
                <p class='card-text small mb-2'>".htmlspecialchars(substr($e['description'],0,120))."</p>
                <ul class='list-unstyled small mb-3'>
                  <li>📍 <strong>".htmlspecialchars($e['location'])."</strong></li>
                  <li>📅 $date</li>
                  <li>⏰ $time</li>
                </ul>
                <div class='mt-auto d-flex gap-2'>
                  <button class='btn btn-primary btn-sm registerBtn' data-id='{$e['id']}' data-title='".htmlspecialchars($e['title'],ENT_QUOTES)."'>Register</button>
                  <a href='event_details.php?id={$e['id']}' class='btn btn-outline-secondary btn-sm'>Details</a>
                </div>
              </div>
            </div>
          </div>";
        }
      } else {
        echo "<div class='col-12'><p class='text-center text-muted'>No upcoming events.</p></div>";
      }
    ?>
  </div>
</main>

<!-- Register Modal -->
<div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" id="regForm" method="POST" action="register.php" novalidate>
      <div class="modal-header">
        <h5 class="modal-title">Register for Event</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="event_id" id="event_id">
        <div class="mb-3">
          <label class="form-label">Event</label>
          <input id="event_title" type="text" class="form-control" disabled>
        </div>
        <div class="mb-3">
          <label class="form-label">Your name</label>
          <input name="name" type="text" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input name="email" type="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Phone</label>
          <input name="phone" type="text" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-success" type="submit">Submit Registration</button>
      </div>
    </form>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
