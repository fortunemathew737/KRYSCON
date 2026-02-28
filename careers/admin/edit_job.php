<?php
session_start();
require __DIR__ . '/_helpers.php';
require __DIR__ . '/../db.php';
require_admin();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: dashboard.php'); exit; }
$stmt = $pdo->prepare('SELECT * FROM jobs WHERE id = :id');
$stmt->execute([':id'=>$id]);
$job = $stmt->fetch();
if (!$job) { header('Location: dashboard.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $title = trim($_POST['title'] ?? '');
    if ($title === '') { echo 'Title required'; exit; }
    $location = trim($_POST['location'] ?? '');
    $type = trim($_POST['type'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $requirements = trim($_POST['requirements'] ?? '');
    $upd = $pdo->prepare('UPDATE jobs SET title=:t, location=:l, type=:y, description=:d, requirements=:r WHERE id=:id');
    $upd->execute([':t'=>$title, ':l'=>$location, ':y'=>$type, ':d'=>$description, ':r'=>$requirements, ':id'=>$id]);
    header('Location: dashboard.php'); exit;
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Edit Job</title><link rel="stylesheet" href="/css/style.css"></head>
<body>
<main class="container">
  <h2>Edit Job</h2>
  <form method="post">
    <?php echo csrf_field(); ?>
    <div class="form-group"><label>Title</label><input name="title" required value="<?php echo htmlspecialchars($job['title']); ?>"></div>
    <div class="form-group"><label>Location</label><input name="location" value="<?php echo htmlspecialchars($job['location']); ?>"></div>
    <div class="form-group"><label>Type</label><input name="type" value="<?php echo htmlspecialchars($job['type']); ?>"></div>
    <div class="form-group"><label>Description</label><textarea name="description"><?php echo htmlspecialchars($job['description']); ?></textarea></div>
    <div class="form-group"><label>Requirements</label><textarea name="requirements"><?php echo htmlspecialchars($job['requirements']); ?></textarea></div>
    <button class="btn">Save</button>
  </form>
  <p><a href="dashboard.php">Back</a></p>
</main>
</body></html>
