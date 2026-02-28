<?php
require __DIR__ . '/layout.php';
render_head('Dashboard');
?>
<h1>Dashboard</h1>
<?php if ($user): ?>
  <p>Welcome, <?php echo htmlspecialchars($user['name'] ?? $user['email']); ?></p>
  <p>Your role: <?php echo htmlspecialchars($user['role']); ?></p>
  <p><a href="/job/create">Create Job</a></p>
  <p><a href="/logout">Logout</a></p>
<?php else: ?>
  <p>Please <a href="/login">login</a>.</p>
<?php endif; ?>
<?php render_footer(); ?>
