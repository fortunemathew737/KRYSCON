<?php
// jobs list template
?><!doctype html>
<html>
<head><meta charset="utf-8"><title>Jobs</title></head>
<body>
  <h1>Jobs</h1>
  <?php foreach ($jobs as $j): ?>
    <article>
      <h2><a href="/job?slug=<?php echo urlencode($j['slug']); ?>"><?php echo htmlspecialchars($j['title']); ?></a></h2>
      <p><?php echo nl2br(htmlspecialchars(substr($j['description'] ?? '', 0, 300))); ?>...</p>
      <p><a href="/job?slug=<?php echo urlencode($j['slug']); ?>">View & Apply</a></p>
    </article>
  <?php endforeach; ?>
</body>
</html>
<?php
require __DIR__ . '/layout.php';
render_head('Jobs', ['description' => 'Latest jobs']);
?>
<h1>Jobs</h1>
<?php if (empty($jobs)): ?>
  <p>No jobs yet.</p>
<?php else: ?>
  <ul>
    <?php foreach ($jobs as $j): ?>
      <li>
        <a href="/job?slug=<?php echo urlencode($j['slug']); ?>"><?php echo htmlspecialchars($j['title']); ?></a>
        — <?php echo htmlspecialchars($j['location']); ?>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
<?php render_footer(); ?>
