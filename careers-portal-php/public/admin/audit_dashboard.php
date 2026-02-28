<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/DB.php';

\App\Services\Auth::requireAuth();
$user = \App\Services\Auth::user();
if (!$user || ($user['role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo 'Forbidden';
    exit;
}

// rate-limit
try {
    $rl = new \App\Services\RateLimiter();
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    if (!$rl->allow('admin_' . $ip, 10, 60)) {
        http_response_code(429);
        echo 'Too many admin requests, try again later.';
        exit;
    }
} catch (\Throwable $e) {}

$pdo = App\DB::getConnection();

// summary counts by action (top 10 actions)
$stmt = $pdo->query("SELECT action, COUNT(*) AS cnt FROM audit_logs GROUP BY action ORDER BY cnt DESC LIMIT 10");
$byAction = $stmt->fetchAll();

// recent critical actions (defined set)
$critical = ['update_user','request_password_reset','delete_job','create_job','login_failed'];
$in = implode(',', array_fill(0, count($critical), '?'));
$stmt2 = $pdo->prepare("SELECT a.*, u.email as actor_email FROM audit_logs a LEFT JOIN users u ON u.id = a.actor_id WHERE a.action IN ($in) ORDER BY a.created_at DESC LIMIT 25");
$stmt2->execute($critical);
$recentCritical = $stmt2->fetchAll();

?><!doctype html>
<html><head><meta charset="utf-8"><title>Admin — Audit Dashboard</title></head><body>
  <h1>Audit Dashboard</h1>
  <section>
    <h2>Top actions</h2>
    <ul>
      <?php foreach ($byAction as $r): ?>
        <li><?php echo htmlspecialchars($r['action']); ?>: <?php echo (int)$r['cnt']; ?></li>
      <?php endforeach; ?>
    </ul>
  </section>
  <section>
    <h2>Recent critical actions</h2>
    <table border="1" cellpadding="6" cellspacing="0">
      <tr><th>When</th><th>Actor</th><th>Action</th><th>Target</th><th>Meta</th></tr>
      <?php foreach ($recentCritical as $c): ?>
        <tr>
          <td><?php echo htmlspecialchars($c['created_at']); ?></td>
          <td><?php echo htmlspecialchars($c['actor_email'] ?? $c['actor_id']); ?></td>
          <td><?php echo htmlspecialchars($c['action']); ?></td>
          <td><?php echo htmlspecialchars(($c['target_type'] ?? '') . ':' . ($c['target_id'] ?? '')); ?></td>
          <td><?php echo htmlspecialchars(is_string($c['meta']) ? $c['meta'] : json_encode($c['meta'])); ?></td>
        </tr>
      <?php endforeach; ?>
    </table>
  </section>
  <p><a href="/admin">Back</a> — <a href="/admin/audit_logs.php">View full audit logs</a></p>
</body></html>
