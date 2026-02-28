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

// rate-limit admin access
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
$page = max(1, (int)($_GET['page'] ?? 1));
$per = 50;
$q = trim($_GET['q'] ?? '');

// Filters: action
$actionFilter = trim($_GET['action'] ?? '');
// CSV export for audit logs
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
  header('Content-Type: text/csv');
  header('Content-Disposition: attachment; filename="audit_logs.csv"');
  $out = fopen('php://output', 'w');
  fputcsv($out, ['id','actor_id','action','target_type','target_id','meta','created_at']);
  if ($actionFilter !== '') {
    $stmtAll = $pdo->prepare('SELECT * FROM audit_logs WHERE action = :action ORDER BY created_at DESC');
    $stmtAll->execute(['action' => $actionFilter]);
  } else {
    $stmtAll = $pdo->query('SELECT * FROM audit_logs ORDER BY created_at DESC');
  }
  while ($row = $stmtAll->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($out, [$row['id'],$row['actor_id'],$row['action'],$row['target_type'],$row['target_id'],$row['meta'],$row['created_at']]);
  }
  fclose($out);
  exit;
}
// build query with optional filters
$sql = 'SELECT a.*, u.email AS actor_email FROM audit_logs a LEFT JOIN users u ON u.id = a.actor_id';
$where = [];
$params = [];
if ($q !== '') { $where[] = '(a.action LIKE :q OR a.meta LIKE :q)'; $params['q'] = '%' . $q . '%'; }
if ($actionFilter !== '') { $where[] = 'a.action = :action'; $params['action'] = $actionFilter; }
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$sql .= ' ORDER BY a.created_at DESC LIMIT :off, :lim';
$stmt = $pdo->prepare($sql);
foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
$stmt->bindValue('off', ($page-1)*$per, PDO::PARAM_INT);
$stmt->bindValue('lim', $per, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

?><!doctype html>
<html><head><meta charset="utf-8"><title>Audit Logs</title></head><body>
  <h1>Audit Logs</h1>
  <form method="get" style="margin-bottom:8px">
    <input type="text" name="q" placeholder="Search action/meta" value="<?php echo htmlspecialchars($q); ?>">
    <label>Action <input type="text" name="action" value="<?php echo htmlspecialchars($actionFilter); ?>"></label>
    <button type="submit">Filter</button>
    <a href="?<?php $e = $_GET; $e['export'] = 'csv'; echo htmlspecialchars(http_build_query($e)); ?>">Export CSV</a>
  </form>
  <table border="1" cellpadding="6" cellspacing="0">
    <tr><th>ID</th><th>Actor</th><th>Action</th><th>Target</th><th>Meta</th><th>When</th></tr>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?php echo htmlspecialchars($r['id']); ?></td>
        <td><?php echo htmlspecialchars($r['actor_email'] ?? $r['actor_id']); ?></td>
        <td><?php echo htmlspecialchars($r['action']); ?></td>
        <td><?php echo htmlspecialchars($r['target_type'] . ':' . ($r['target_id'] ?? '')); ?></td>
        <td><?php echo htmlspecialchars(is_string($r['meta']) ? $r['meta'] : json_encode($r['meta'])); ?></td>
        <td><?php echo htmlspecialchars($r['created_at']); ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
  <?php
    // pagination controls
    $prev = $page > 1 ? $page - 1 : null;
    $next = (count($rows) === $per) ? $page + 1 : null;
  ?>
  <div style="margin-top:8px">
    <?php if ($prev): ?>
      <a href="?<?php $e = $_GET; $e['page'] = $prev; echo htmlspecialchars(http_build_query($e)); ?>">&laquo; Previous</a>
    <?php endif; ?>
    <?php if ($next): ?>
      <a href="?<?php $e = $_GET; $e['page'] = $next; echo htmlspecialchars(http_build_query($e)); ?>" style="margin-left:12px">Next &raquo;</a>
    <?php endif; ?>
  </div>
  <p><a href="/admin">Back</a></p>
</body></html>
