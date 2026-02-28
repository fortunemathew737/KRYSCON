<?php
// Admin notification when user enables 2FA
?>
<p>User <?php echo htmlspecialchars($user['email']); ?> has enabled 2FA.</p>
<p>User ID: <?php echo (int)$user['id']; ?></p>
