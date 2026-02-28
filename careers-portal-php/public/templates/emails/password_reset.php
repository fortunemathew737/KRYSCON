<?php
// Password reset email (HTML)
?>
<p>Hello,</p>
<p>A password reset was requested for your account. Click the link below to set a new password (expires in 1 hour):</p>
<p><a href="<?php echo htmlspecialchars($resetLink); ?>"><?php echo htmlspecialchars($resetLink); ?></a></p>
<p>If you did not request this, please ignore this email.</p>
<p>— Careers Portal</p>
