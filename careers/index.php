<?php
require __DIR__ . '/db.php';
// simple search/filter
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$sql = "SELECT * FROM jobs";
$params = [];
if ($q !== '') {
    $sql .= " WHERE title LIKE :q OR description LIKE :q";
    $params[':q'] = "%$q%";
}
$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$jobs = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Careers - Kryscon</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<?php include __DIR__ . '/../header-snippet.php' ?? ''; ?>
<main class="container">
  <h2>Open Positions</h2>
  <form method="get" style="margin-bottom:20px;">
    <input name="q" placeholder="Search jobs" value="<?php echo htmlspecialchars($q); ?>">
    <button class="btn">Search</button>
  </form>
  <?php if (empty($jobs)): ?>
    <p>No current openings. Please check back later.</p>
  <?php else: ?>
    <div class="grid">
      <?php foreach ($jobs as $job): ?>
        <div class="grid-item">
          <h3><?php echo htmlspecialchars($job['title']); ?></h3>
          <p><strong>Location:</strong> <?php echo htmlspecialchars($job['location']); ?> &nbsp; <strong>Type:</strong> <?php echo htmlspecialchars($job['type']); ?></p>
          <p><?php echo nl2br(htmlspecialchars(substr($job['description'],0,300))); ?>...</p>
          <p><a class="btn" href="job.php?id=<?php echo $job['id']; ?>">View & Apply</a></p>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>
<?php include __DIR__ . '/../footer-snippet.php' ?? ''; ?>
</body>
</html>
