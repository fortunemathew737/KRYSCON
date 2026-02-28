<?php
require_once __DIR__ . '/../../src/Services/Auth.php';
use App\Services\Auth;
if (session_status() === PHP_SESSION_NONE) session_start();
$user = Auth::user();
if (empty($user) || ($user['role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo 'Forbidden';
    exit;
}
require __DIR__ . '/../../public/templates/layout.php';
render_head('Applications');
?>
<h1>Applications</h1>

<form method="get">
  <input type="text" name="q" placeholder="search name/email/message" value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>">
  <input type="text" name="job_id" placeholder="job id" value="<?php echo htmlspecialchars($_GET['job_id'] ?? ''); ?>">
  <label>Date from: <input type="date" name="date_from" value="<?php echo htmlspecialchars($_GET['date_from'] ?? ''); ?>"></label>
  <label>Date to: <input type="date" name="date_to" value="<?php echo htmlspecialchars($_GET['date_to'] ?? ''); ?>"></label>
  <label>Per page:
    <select name="per_page">
      <option value="10" <?php if(($_GET['per_page'] ?? '')==='10') echo 'selected'; ?>>10</option>
      <option value="20" <?php if(($_GET['per_page'] ?? '')==='20') echo 'selected'; ?>>20</option>
      <option value="50" <?php if(($_GET['per_page'] ?? '')==='50') echo 'selected'; ?>>50</option>
    </select>
  </label>
  <button type="submit">Filter</button>
</form>

<?php if (empty($apps)): ?>
  <p>No applications found.</p>
<?php else: ?>
  <table>
    <thead><tr><th>ID</th><th>Job</th><th>Name</th><th>Email</th><th>Resume</th><th>Received</th></tr></thead>
    <tbody>
      <?php foreach ($apps as $a): ?>
        <tr>
          <td><?php echo (int)$a['id']; ?></td>
          <td><?php echo htmlspecialchars($a['job_title'] ?? ''); ?></td>
          <td><?php echo htmlspecialchars($a['name']); ?></td>
          <td><?php echo htmlspecialchars($a['email']); ?></td>
          <td><?php if (!empty($a['resume_path'])): ?><a href="/download.php?t=<?php echo urlencode(\App\Services\SignedDownload::makeToken($a['resume_path'], 3600)); ?>">Download</a><?php endif; ?></td>
          <td><?php echo htmlspecialchars($a['created_at']); ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <?php
    $totalPages = (int)ceil(($total ?? 0) / ($perPage ?? 20));
    $current = $page ?? 1;
    if ($totalPages > 1):
  ?>
    <nav>
      <?php for ($p = 1; $p <= $totalPages; $p++): ?>
        <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $p])); ?>"><?php echo $p; ?></a>
      <?php endfor; ?>
    </nav>
  <?php endif; ?>

<?php endif; ?>

<?php render_footer(); ?>
