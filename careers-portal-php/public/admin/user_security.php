<?php
require_once __DIR__ . '/../../src/Services/Auth.php';
require_once __DIR__ . '/../../src/Security/CSRF.php';
use App\Services\Auth;
use App\Security\CSRF;
if (session_status() === PHP_SESSION_NONE) session_start();
$user = Auth::user();
if (empty($user) || ($user['role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo 'Forbidden';
    exit;
}

require_once __DIR__ . '/../../src/Models/User.php';
require_once __DIR__ . '/../../src/Security/TOTP.php';
use App\Models\User;
use App\Security\TOTP;

$pdo = (require __DIR__ . '/../../config/config.php');

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!CSRF::check()) { echo 'Invalid CSRF'; exit; }
    $action = $_POST['action'] ?? '';
    $uid = (int)($_POST['user_id'] ?? 0);
    $u = User::findById($uid);
    if (!$u) { echo 'User not found'; exit; }
    if ($action === 'enable_2fa') {
        $secret = TOTP::generateSecret(16);
        User::update($uid, ['two_factor_secret' => $secret, 'two_factor_enabled' => 1]);
    } elseif ($action === 'disable_2fa') {
        User::update($uid, ['two_factor_secret' => null, 'two_factor_enabled' => 0]);
    } elseif ($action === 'reset_lockout') {
        User::resetFailedLogin($uid);
    }
}

$stmt = \App\DB::getConnection()->query('SELECT id, email, name, two_factor_enabled, failed_login_attempts, locked_until FROM users ORDER BY id DESC LIMIT 200');
$users = $stmt->fetchAll();

require __DIR__ . '/../../public/templates/layout.php';
render_head('User Security');
?>
<h1>User Security</h1>
<form method="post">
  <?php echo CSRF::field(); ?>
  <table>
    <thead><tr><th>ID</th><th>Email</th><th>Name</th><th>2FA</th><th>Failed</th><th>Locked Until</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><?php echo (int)$u['id']; ?></td>
          <td><?php echo htmlspecialchars($u['email']); ?></td>
          <td><?php echo htmlspecialchars($u['name'] ?? ''); ?></td>
          <td><?php echo $u['two_factor_enabled'] ? 'Enabled' : 'Disabled'; ?></td>
          <td><?php echo (int)$u['failed_login_attempts']; ?></td>
          <td><?php echo htmlspecialchars($u['locked_until']); ?></td>
          <td>
            <form method="post" class="confirm-form" data-confirm="Are you sure you want to perform this action for user <?php echo htmlspecialchars($u['email']); ?>?">
              <?php echo CSRF::field(); ?>
              <input type="hidden" name="user_id" value="<?php echo (int)$u['id']; ?>">
              <?php if ($u['two_factor_enabled']): ?>
                <button type="submit" name="action" value="disable_2fa">Disable 2FA</button>
              <?php else: ?>
                <button type="submit" name="action" value="enable_2fa">Enable 2FA</button>
              <?php endif; ?>
              <button type="submit" name="action" value="reset_lockout">Reset Lockout</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</form>
<?php render_footer(); ?>
