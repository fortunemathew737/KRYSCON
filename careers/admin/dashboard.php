<?php
session_start();
require __DIR__ . '/../db.php';
if (empty($_SESSION['admin'])) { header('Location: login.php'); exit; }

// simple admin dashboard: show jobs and unread notifications count
$jobs = $pdo->query('SELECT * FROM jobs ORDER BY created_at DESC')->fetchAll();
$notesCount = $pdo->query('SELECT COUNT(*) AS c FROM notifications WHERE read_flag = 0')->fetchColumn();
?>
<!doctype html>
<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin - Dashboard</title><link rel="stylesheet" href="/css/style.css"></head>
<body>
<main class="container">
  <h2>Admin Dashboard</h2>
  <p>Unread notifications: <?php echo (int)$notesCount; ?></p>
  <p><a class="btn" href="create_job.php">Create Job</a> <a class="btn" href="applications.php">View Applications</a> <a class="btn" href="change_password.php">Change Password</a></p>
  <h3>Jobs</h3>
  <div class="grid">
    <?php foreach($jobs as $j): ?>
      <div class="grid-item">
        <h4><?php echo htmlspecialchars($j['title']); ?></h4>
        <p><?php echo htmlspecialchars($j['location']); ?> — <?php echo htmlspecialchars($j['type']); ?></p>
        <p>
          <a href="edit_job.php?id=<?php echo $j['id']; ?>">Edit</a> |
          <form action="delete_job.php" method="post" style="display:inline;" onsubmit="return confirm('Delete this job?');">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="id" value="<?php echo $j['id']; ?>">
            <button style="background:none;border:none;color:var(--secondary-color);cursor:pointer;">Delete</button>
          </form>
        </p>
      </div>
    <?php endforeach; ?>
  </div>
</main>
</body></html>
