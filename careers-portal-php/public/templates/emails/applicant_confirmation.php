<?php
// Applicant confirmation email template
?>
<p>Hi <?php echo htmlspecialchars($application['name']); ?>,</p>
<p>Thanks for applying to <strong><?php echo htmlspecialchars($jobForEmail['title'] ?? 'the job'); ?></strong>.</p>
<p>We'll notify the employer and let you know if your application progresses.</p>
<p>Regards,<br>Careers Portal</p>
<?php
/** @var array $application */
/** @var array $job */
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Application Received</title></head>
<body>
  <p>Hi <?php echo htmlspecialchars($application['name'] ?? ''); ?>,</p>
  <p>Thanks for applying to <strong><?php echo htmlspecialchars($job['title'] ?? ''); ?></strong>.</p>
  <p>We've received your application and our team will review it. If your application matches the employer's requirements, they will contact you at <?php echo htmlspecialchars($application['email'] ?? ''); ?>.</p>
  <p>Best regards,<br>Careers Portal Team</p>
</body>
</html>
