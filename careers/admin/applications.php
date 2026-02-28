<?php
session_start();
require __DIR__ . '/../db.php';
if (empty($_SESSION['admin'])) { header('Location: login.php'); exit; }
$apps = $pdo->query('SELECT a.*, j.title FROM applications a JOIN jobs j ON a.job_id = j.id ORDER BY a.created_at DESC')->fetchAll();
?>
<!doctype html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Applications</title><link rel="stylesheet" href="/css/style.css"></head>
<body>
<main class="container">
  <h2>Applications</h2>
  <?php foreach($apps as $app): ?>
    <div class="grid-item">
      <h4><?php echo htmlspecialchars($app['name']); ?> — <?php echo htmlspecialchars($app['title']); ?></h4>
      <p><strong>Email:</strong> <?php echo htmlspecialchars($app['email']); ?> <strong>Phone:</strong> <?php echo htmlspecialchars($app['phone']); ?></p>
      <p><?php echo nl2br(htmlspecialchars($app['message'])); ?></p>
      <?php if ($app['resume_path']): ?><p><a href="/<?php echo htmlspecialchars($app['resume_path']); ?>">Download Resume</a></p><?php endif; ?>
      <p><small>Applied: <?php echo htmlspecialchars($app['created_at']); ?></small></p>
    </div>
  <?php endforeach; ?>
  <p><a href="dashboard.php">Back</a></p>
</main>
</body></html>
