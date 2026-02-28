<?php
// Employer notification email template
?>
<p>A new application has been received for <strong><?php echo htmlspecialchars($jobForEmail['title'] ?? 'your job'); ?></strong>.</p>
<p>Applicant: <?php echo htmlspecialchars($application['name']); ?> (<?php echo htmlspecialchars($application['email']); ?>)</p>
<?php if (!empty($downloadLink)): ?>
  <p>Download resume: <a href="<?php echo htmlspecialchars($downloadLink); ?>">Download</a></p>
<?php endif; ?>
<p>Message:</p>
<pre><?php echo htmlspecialchars($application['message'] ?? ''); ?></pre>
<?php
/** @var array $application */
/** @var array $job */
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>New Application Received</title></head>
<body>
  <p>Hi,</p>
  <p>A new application has been submitted for your job posting: <strong><?php echo htmlspecialchars($job['title'] ?? ''); ?></strong></p>
  <p>Applicant: <?php echo htmlspecialchars($application['name'] ?? ''); ?> (<?php echo htmlspecialchars($application['email'] ?? ''); ?>)</p>
  <p>Message:</p>
  <p><?php echo nl2br(htmlspecialchars($application['message'] ?? '')); ?></p>
  <p>Review the application in the admin dashboard.</p>
</body>
</html>
