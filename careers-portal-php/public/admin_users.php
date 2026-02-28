<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/DB.php';

// require admin
\App\Services\Auth::requireAuth();
$currentUser = \App\Services\Auth::user();
if (!$currentUser || ($currentUser['role'] ?? '') !== 'admin') {
  http_response_code(403);
  echo 'Forbidden';
  exit;
}

// simple rate-limit for admin endpoints (per-IP)
try {
  $rl = new \App\Services\RateLimiter();
  $adminIp = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
  if (!$rl->allow('admin_' . $adminIp, 10, 60)) {
    http_response_code(429);
    echo 'Too many admin requests, try again later.';
    exit;
  }
} catch (\Throwable $e) {
  // allow on rate-limiter failure
}

$pdo = App\DB::getConnection();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // simple role update
  require_once __DIR__ . '/../src/Security/CSRF.php';
  if (!\App\Security\CSRF::check()) {
    http_response_code(400);
    echo 'Invalid CSRF token';
    exit;
  }
  // password reset request -> generate token and email user
  $resetId = (int)($_POST['reset_id'] ?? 0);
  if ($resetId) {
  $stmt = $pdo->prepare('SELECT email FROM users WHERE id = :id');
  $stmt->execute(['id' => $resetId]);
  $u = $stmt->fetch();
  if ($u && !empty($u['email'])) {
    // create token
    $token = bin2hex(random_bytes(32));
    $expires = time() + 3600; // 1 hour
    $stmtIns = $pdo->prepare('INSERT INTO password_resets (user_id, token, expires_at) VALUES (:uid, :token, FROM_UNIXTIME(:exp))');
    $stmtIns->execute(['uid' => $resetId, 'token' => $token, 'exp' => $expires]);
    // build reset link and send email using template
    $resetLink = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/admin/reset_password.php?token=' . urlencode($token);
    ob_start();
    $resetLinkVar = $resetLink; // local var for template
    $resetLink = $resetLinkVar; // keep name expected in template
    require __DIR__ . '/../templates/emails/password_reset.php';
    $body = ob_get_clean();
    \App\Services\Mailer::send([$u['email']], 'Password reset request', $body);
    // audit
    \App\Services\Audit::log((int)($currentUser['id'] ?? null), 'request_password_reset', 'user', $resetId, ['via' => 'admin']);
    $resetMessage = 'Password reset email sent to ' . $u['email'];
  } else {
    $resetMessage = 'User email not found';
  }
  } else {
    $id = (int)($_POST['id'] ?? 0);
    $role = $_POST['role'] ?? 'user';
    $isActive = isset($_POST['is_active']) ? 1 : 0;
    if ($id) {
      $stmt = $pdo->prepare('UPDATE users SET role = :role, is_active = :is_active WHERE id = :id');
      $stmt->execute(['role' => $role, 'is_active' => $isActive, 'id' => $id]);
      // audit
      \App\Services\Audit::log((int)($currentUser['id'] ?? null), 'update_user', 'user', $id, ['role' => $role, 'is_active' => $isActive]);
      header('Location: /admin/users');
      exit;
    }
  }
}
$q = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$per = 20;
// CSV export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
  header('Content-Type: text/csv');
  header('Content-Disposition: attachment; filename="users.csv"');
  $out = fopen('php://output', 'w');
  fputcsv($out, ['id','email','name','role','is_active','created_at']);
  $stmtAll = $pdo->query('SELECT id, email, name, role, COALESCE(is_active,1) AS is_active, created_at FROM users ORDER BY created_at DESC');
  while ($row = $stmtAll->fetch(
    PDO::FETCH_ASSOC)) {
    fputcsv($out, [$row['id'],$row['email'],$row['name'],$row['role'],$row['is_active'],$row['created_at']]);
  }
  fclose($out);
  exit;
}
if ($q !== '') {
  $stmt = $pdo->prepare('SELECT id, email, name, role, created_at, COALESCE(is_active,1) AS is_active FROM users WHERE email LIKE :q OR name LIKE :q ORDER BY created_at DESC LIMIT :off, :lim');
  $stmt->bindValue('q', '%' . $q . '%');
  $stmt->bindValue('off', ($page-1)*$per, PDO::PARAM_INT);
  $stmt->bindValue('lim', $per, PDO::PARAM_INT);
  $stmt->execute();
  $users = $stmt->fetchAll();
  $countStmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE email LIKE :q OR name LIKE :q');
  $countStmt->execute(['q' => '%' . $q . '%']);
  $total = (int)$countStmt->fetchColumn();
} else {
  $stmt = $pdo->prepare('SELECT id, email, name, role, created_at, COALESCE(is_active,1) AS is_active FROM users ORDER BY created_at DESC LIMIT :off, :lim');
  $stmt->bindValue('off', ($page-1)*$per, PDO::PARAM_INT);
  $stmt->bindValue('lim', $per, PDO::PARAM_INT);
  $stmt->execute();
  $users = $stmt->fetchAll();
  $countStmt = $pdo->query('SELECT COUNT(*) FROM users');
  $total = (int)$countStmt->fetchColumn();
}
?><!doctype html>
<html>
<head><meta charset="utf-8"><title>Admin — Users</title></head>
<body>
  <h1>Users</h1>
  <form method="get" style="margin-bottom:12px">
    <input type="text" name="q" placeholder="Search by email or name" value="<?php echo htmlspecialchars($q ?? ''); ?>">
    <button type="submit">Search</button>
  </form>
  <p><a href="?<?php $e = $_GET; $e['export'] = 'csv'; echo htmlspecialchars(http_build_query($e)); ?>">Export CSV</a></p>
  <?php if (!empty($resetMessage)): ?>
    <div style="background:#efe;color:#000;padding:8px;border:1px solid #ccc;margin-bottom:10px"><?php echo htmlspecialchars($resetMessage); ?></div>
  <?php endif; ?>
  <table border="1" cellpadding="6" cellspacing="0">
    <tr><th>ID</th><th>Email</th><th>Name</th><th>Role</th><th>Status</th><th>Created</th><th>Action</th></tr>
    <?php foreach ($users as $u): ?>
      <tr>
        <td><?php echo htmlspecialchars($u['id']); ?></td>
        <td><?php echo htmlspecialchars($u['email']); ?></td>
        <td><?php echo htmlspecialchars($u['name']); ?></td>
        <td><?php echo htmlspecialchars($u['role']); ?></td>
        <td><?php echo !empty($u['is_active']) ? 'Active' : 'Disabled'; ?></td>
        <td><?php echo htmlspecialchars($u['created_at']); ?></td>
        <td>
          <form method="post" style="display:inline">
            <?php echo \App\Security\CSRF::field(); ?>
            <input type="hidden" name="id" value="<?php echo (int)$u['id']; ?>">
            <select name="role">
              <option value="user" <?php if($u['role']==='user') echo 'selected'; ?>>User</option>
              <option value="employer" <?php if($u['role']==='employer') echo 'selected'; ?>>Employer</option>
              <option value="admin" <?php if($u['role']==='admin') echo 'selected'; ?>>Admin</option>
            </select>
            <label>Active <input type="checkbox" name="is_active" <?php if(!empty($u['is_active'])) echo 'checked'; ?>></label>
            <button type="submit">Update</button>
          </form>
          <form method="post" style="display:inline;margin-left:8px">
            <?php echo \App\Security\CSRF::field(); ?>
            <input type="hidden" name="reset_id" value="<?php echo (int)$u['id']; ?>">
            <button type="submit">Reset Password</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
  <?php
    $pages = max(1, ceil(($total ?? 0) / $per));
    if ($pages > 1):
  ?>
    <div style="margin-top:12px">
      <?php for ($p = 1; $p <= $pages; $p++): ?>
        <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $p])); ?>" style="margin-right:6px"><?php echo $p === $page ? '<strong>' . $p . '</strong>' : $p; ?></a>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
  <p><a href="/admin">Back</a></p>
</body>
</html>
