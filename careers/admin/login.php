<?php
session_start();
require __DIR__ . '/../db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $u = trim($_POST['username'] ?? '');
  $p = $_POST['password'] ?? '';
  $stmt = $pdo->prepare('SELECT * FROM admins WHERE username = :u');
  $stmt->execute([':u'=>$u]);
  $admin = $stmt->fetch();
  if ($admin && password_verify($p, $admin['password'])) {
    session_regenerate_id(true);
    $_SESSION['admin'] = $admin['id'];
    header('Location: dashboard.php'); exit;
  }
  $error = 'Invalid credentials';
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login</title><link rel="stylesheet" href="/css/style.css"></head>
<body>
<main class="container">
  <h2>Admin Login</h2>
  <?php if(!empty($error)) echo '<p style="color:red;">'.htmlspecialchars($error).'</p>'; ?>
  <form method="post">
    <div class="form-group"><label>Username</label><input name="username" required></div>
    <div class="form-group"><label>Password</label><input name="password" type="password" required></div>
    <button class="btn">Login</button>
  </form>
  <p><a href="../index.php">Back to careers</a></p>
</main>
</body></html>
