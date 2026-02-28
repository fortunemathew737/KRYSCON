<?php
// 2FA enrollment email template
?>
<p>Hello <?php echo htmlspecialchars($user['name'] ?? $user['email']); ?>,</p>
<p>You have requested to enable two-factor authentication for your account. Use the following secret in your authenticator app, or scan the QR code displayed on the account settings page:</p>
<p><strong><?php echo htmlspecialchars($secret); ?></strong></p>
<p>If you did not request this, please contact an administrator.</p>
