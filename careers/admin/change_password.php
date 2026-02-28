<?php
session_start();
require __DIR__ . '/_helpers.php';
require __DIR__ . '/../db.php';
require_admin();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $current = $_POST['current'] ?? '';
    $new = $_POST['new'] ?? '';
    if (strlen($new) < 8) { $msg = 'New password must be at least 8 characters'; }
    else {
        $stmt = $pdo->prepare('SELECT * FROM admins WHERE id = :id');
        $stmt->execute([':id'=>$_SESSION['admin']]);
        $admin = $stmt->fetch();
        if ($admin && password_verify($current, $admin['password'])) {
            $h = password_hash($new, PASSWORD_DEFAULT);
            $u = $pdo->prepare('UPDATE admins SET password = :p WHERE id = :id');
            $u->execute([':p'=>$h, ':id'=>$_SESSION['admin']]);
            $msg = 'Password changed';
        } else { $msg = 'Current password incorrect'; }
    }
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Change Password</title><link rel="stylesheet" href="/css/style.css"></head>
<body>
<main class="container">
  <h2>Change Password</h2>
  <?php if($msg) echo '<p>'.htmlspecialchars($msg).'</p>'; ?>
  <form method="post">
    <?php echo csrf_field(); ?>
    <div class="form-group"><label>Current Password</label><input name="current" type="password" required></div>
    <div class="form-group"><label>New Password</label><input name="new" type="password" required></div>
    <button class="btn">Change</button>
  </form>
  <p><a href="dashboard.php">Back</a></p>
</main>
</body></html>
