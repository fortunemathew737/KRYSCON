<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/DB.php';

$token = $_GET['token'] ?? ($_POST['token'] ?? null);
if (!$token) { echo 'Invalid token'; exit; }
$pdo = App\DB::getConnection();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pw = trim($_POST['password'] ?? '');
    if (strlen($pw) < 8) { echo 'Password too short'; exit; }
    $stmt = $pdo->prepare('SELECT * FROM password_resets WHERE token = :token AND expires_at > NOW()');
    $stmt->execute(['token' => $token]);
    $row = $stmt->fetch();
    if (!$row) { echo 'Token invalid or expired'; exit; }
    $stmtU = $pdo->prepare('UPDATE users SET password = :pw WHERE id = :id');
    $stmtU->execute(['pw' => password_hash($pw, PASSWORD_DEFAULT), 'id' => $row['user_id']]);
    // delete token
    $stmtD = $pdo->prepare('DELETE FROM password_resets WHERE id = :id');
    $stmtD->execute(['id' => $row['id']]);
    echo 'Password updated. You may close this page.';
    exit;
}
?><!doctype html>
<html><head><meta charset="utf-8"><title>Reset Password</title></head><body>
  <h1>Reset Password</h1>
  <form method="post">
    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
    <label>New password<br><input type="password" name="password" required></label><br>
    <button type="submit">Set password</button>
  </form>
</body></html>
