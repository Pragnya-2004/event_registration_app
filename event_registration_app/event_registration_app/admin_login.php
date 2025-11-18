<?php session_start();
if (isset($_SESSION['admin'])) { header('Location: admin.php'); exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $u = $_POST['username'] ?? '';
  $p = $_POST['password'] ?? '';
  // simple credentials - change in production
  if ($u==='admin' && $p==='password123') {
    $_SESSION['admin'] = true;
    header('Location: admin.php'); exit;
  } else { $err = 'Invalid credentials'; }
}
?>
<!doctype html><html lang='en'><head><meta charset='utf-8'><title>Admin Login</title>
<meta name='viewport' content='width=device-width,initial-scale=1'>
<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'>
<link rel='stylesheet' href='assets/css/style.css'></head><body>
<div class='d-flex align-items-center justify-content-center' style='min-height:100vh;background:linear-gradient(180deg,#07031a,#08112a);'>
  <div class='card p-4 shadow-lg' style='width:360px;'>
    <h4 class='neon mb-3'>Admin Login</h4>
    <?php if($err): ?><div class='alert alert-danger'><?php echo $err; ?></div><?php endif; ?>
    <form method='POST'>
      <div class='mb-3'><label>Username</label><input name='username' class='form-control' required></div>
      <div class='mb-3'><label>Password</label><input name='password' type='password' class='form-control' required></div>
      <button class='btn btn-primary w-100'>Login</button>
    </form>
    <p class='mt-2 small text-muted'>Default: admin / password123</p>
  </div>
</div>
</body></html>
