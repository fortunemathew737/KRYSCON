<?php
// application form template expects $job
?><!doctype html>
<html>
<head><meta charset="utf-8"><title>Apply - <?php echo htmlspecialchars($job['title']); ?></title></head>
<body>
  <h1>Apply for: <?php echo htmlspecialchars($job['title']); ?></h1>
  <form method="post" action="/apply/submit?job_id=<?php echo (int)$job['id']; ?>" enctype="multipart/form-data">
    <?php echo \App\Security\CSRF::field(); ?>
    <label>Name<br><input name="name" required></label><br>
    <label>Email<br><input name="email" type="email" required></label><br>
    <label>Phone<br><input name="phone"></label><br>
    <label>Message<br><textarea name="message"></textarea></label><br>
    <label>Resume (PDF, &lt;2MB)<br><input type="file" name="resume" accept="application/pdf"></label><br>
    <button type="submit">Submit Application</button>
  </form>
</body>
</html>
<?php
require __DIR__ . '/layout.php';
render_head('Apply for Job');
?>
<h1>Apply for: <?php echo htmlspecialchars($job['title'] ?? ''); ?></h1>
<form method="post" action="/apply?job_id=<?php echo (int)$job['id']; ?>" enctype="multipart/form-data">
  <?php require_once __DIR__ . '/../../src/Security/CSRF.php'; echo \App\Security\CSRF::field(); ?>
  <input type="hidden" name="job_id" value="<?php echo (int)$job['id']; ?>">
  <label>Name <input type="text" name="name" required></label><br>
  <label>Email <input type="email" name="email" required></label><br>
  <label>Phone <input type="text" name="phone"></label><br>
  <label>Message <textarea name="message"></textarea></label><br>
  <label>Resume (PDF, max 2MB) <input type="file" name="resume" accept="application/pdf"></label><br>
  <button type="submit">Submit Application</button>
</form>
<?php render_footer(); ?>
