<?php
require __DIR__ . '/layout.php';
render_head('Jobs', ['description' => 'Latest jobs']);
?>
<h1>Jobs</h1>

<form method="get" action="/jobs">
  <input type="text" name="q" placeholder="Search" value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>">
  <input type="text" name="location" placeholder="Location" value="<?php echo htmlspecialchars($_GET['location'] ?? ''); ?>">
  <label>Date from: <input type="date" name="date_from" value="<?php echo htmlspecialchars($_GET['date_from'] ?? ''); ?>"></label>
  <label>Date to: <input type="date" name="date_to" value="<?php echo htmlspecialchars($_GET['date_to'] ?? ''); ?>"></label>
  <select name="type">
    <option value="">Any type</option>
    <option value="full-time" <?php if(($_GET['type'] ?? '')==='full-time') echo 'selected'; ?>>Full-time</option>
    <option value="part-time" <?php if(($_GET['type'] ?? '')==='part-time') echo 'selected'; ?>>Part-time</option>
  </select>
  <label>Per page:
    <select name="per_page">
      <option value="10" <?php if(($_GET['per_page'] ?? '')==='10') echo 'selected'; ?>>10</option>
      <option value="20" <?php if(($_GET['per_page'] ?? '')==='20') echo 'selected'; ?>>20</option>
      <option value="50" <?php if(($_GET['per_page'] ?? '')==='50') echo 'selected'; ?>>50</option>
    </select>
  </label>
  <button type="submit">Filter</button>
</form>

<?php if (empty($jobs)): ?>
  <p>No jobs found.</p>
<?php else: ?>
  <ul>
    <?php foreach ($jobs as $j): ?>
      <li>
        <a href="/job?slug=<?php echo urlencode($j['slug']); ?>"><?php echo htmlspecialchars($j['title']); ?></a>
        — <?php echo htmlspecialchars($j['location']); ?>
      </li>
    <?php endforeach; ?>
  </ul>

  <?php
    $totalPages = (int)ceil(($total ?? 0) / ($perPage ?? 20));
    $current = $page ?? 1;
    if ($totalPages > 1):
  ?>
    <nav aria-label="Pagination">
      <?php for ($p = 1; $p <= $totalPages; $p++): ?>
        <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $p])); ?>" <?php if ($p == $current) echo 'aria-current="page"'; ?>><?php echo $p; ?></a>
      <?php endfor; ?>
    </nav>
  <?php endif; ?>

<?php endif; ?>

<?php render_footer(); ?>
