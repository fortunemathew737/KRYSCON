<?php
session_start();
require __DIR__ . '/_helpers.php';
require __DIR__ . '/../db.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $title = trim($_POST['title'] ?? '');
  $location = trim($_POST['location'] ?? '');
  $type = trim($_POST['type'] ?? '');
  $description = trim($_POST['description'] ?? '');
  $requirements = trim($_POST['requirements'] ?? '');
  if ($title === '') { echo 'Title required'; exit; }
  $stmt = $pdo->prepare('INSERT INTO jobs (title, location, type, description, requirements) VALUES (:t, :l, :y, :d, :r)');
  $stmt->execute([':t'=>$title, ':l'=>$location, ':y'=>$type, ':d'=>$description, ':r'=>$requirements]);
  header('Location: dashboard.php'); exit;
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Create Job</title><link rel="stylesheet" href="/css/style.css"></head>
<body>
<main class="container">
  <h2>Create Job</h2>
  <form method="post">
    <?php echo csrf_field(); ?>
    <div class="form-group"><label>Title</label><input name="title" required></div>
    <div class="form-group"><label>Location</label><input name="location"></div>
    <div class="form-group"><label>Type</label><input name="type"></div>
    <div class="form-group"><label>Description</label><textarea name="description"></textarea></div>
    <div class="form-group"><label>Requirements</label><textarea name="requirements"></textarea></div>
    <button class="btn">Create</button>
  </form>
  <p><a href="dashboard.php">Back</a></p>
</main>
</body></html>
