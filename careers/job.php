<?php
require __DIR__ . '/db.php';
require __DIR__ . '/admin/_helpers.php';
// ensure session for CSRF
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: index.php'); exit; }
$stmt = $pdo->prepare('SELECT * FROM jobs WHERE id = :id');
$stmt->execute([':id'=>$id]);
$job = $stmt->fetch();
if (!$job) { header('Location: index.php'); exit; }
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?php echo htmlspecialchars($job['title']); ?> - Apply</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<?php include __DIR__ . '/../header-snippet.php' ?? ''; ?>
<main class="container">
  <h2><?php echo htmlspecialchars($job['title']); ?></h2>
  <p><strong>Location:</strong> <?php echo htmlspecialchars($job['location']); ?> &nbsp; <strong>Type:</strong> <?php echo htmlspecialchars($job['type']); ?></p>
  <div><?php echo nl2br(htmlspecialchars($job['description'])); ?></div>
  <h3>Requirements</h3>
  <div><?php echo nl2br(htmlspecialchars($job['requirements'])); ?></div>

  <h3>Apply</h3>
  <form action="apply.php" method="post" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">
    <div class="form-group">
      <label>Name</label>
      <input name="name" required>
    </div>
    <div class="form-group">
      <label>Email</label>
      <input name="email" type="email" required>
    </div>
    <div class="form-group">
      <label>Phone</label>
      <input name="phone">
    </div>
    <div class="form-group">
      <label>Message</label>
      <textarea name="message"></textarea>
    </div>
    <div class="form-group">
      <label>Resume (PDF, optional)</label>
      <input type="file" name="resume" accept="application/pdf">
    </div>
    <button class="btn">Submit Application</button>
  </form>
</main>
<?php include __DIR__ . '/../footer-snippet.php' ?? ''; ?>
</body>
</html>
