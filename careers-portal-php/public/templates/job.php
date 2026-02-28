<?php
// job detail template. Expects $job
?><!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?php echo htmlspecialchars($job['title'] ?? 'Job'); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars(substr($job['description'] ?? '', 0, 150)); ?>">
</head>
<body>
  <h1><?php echo htmlspecialchars($job['title']); ?></h1>
  <p><?php echo nl2br(htmlspecialchars($job['description'] ?? '')); ?></p>
  <p><strong>Location:</strong> <?php echo htmlspecialchars($job['location'] ?? ''); ?></p>
  <p><a href="/apply?job_id=<?php echo (int)$job['id']; ?>">Apply for this job</a></p>
  <p><a href="/">Back to jobs</a></p>
</body>
</html>
<?php
require __DIR__ . '/layout.php';
$meta = ['description' => substr(strip_tags($job['description'] ?? ''), 0, 160)];
render_head($job['title'] ?? 'Job', $meta);
?>
<article>
  <h1><?php echo htmlspecialchars($job['title']); ?></h1>
  <p><strong>Location:</strong> <?php echo htmlspecialchars($job['location']); ?></p>
  <section>
    <?php echo nl2br(htmlspecialchars($job['description'] ?? '')); ?>
  </section>
  <section>
    <h3>Requirements</h3>
    <?php echo nl2br(htmlspecialchars($job['requirements'] ?? '')); ?>
  </section>
  <p><a href="/apply?job_id=<?php echo (int)$job['id']; ?>">Apply for this job</a></p>
  <p>Share: <a href="/s/<?php echo htmlspecialchars(substr(md5($job['id']),0,8)); ?>">Short link</a> | <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode((isset($_SERVER['REQUEST_SCHEME'])?$_SERVER['REQUEST_SCHEME']:'http').'://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']); ?>">Facebook</a></p>
</article>
<?php render_footer(); ?>
