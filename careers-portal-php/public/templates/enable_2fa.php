<?php
require_once __DIR__ . '/../../src/Security/CSRF.php';
require __DIR__ . '/layout.php';
render_head('Enable 2FA');
?>
<h1>Enable Two-Factor Authentication</h1>
<p>Scan this QR code with your authenticator app, then enter the 6-digit code to enable 2FA.</p>
<img src="<?php echo htmlspecialchars($qrUrl); ?>" alt="QR code">
<form method="post" action="/account/2fa">
  <?php echo \App\Security\CSRF::field(); ?>
  <input type="hidden" name="secret" value="<?php echo htmlspecialchars($secret); ?>">
  <label>Your account password: <input type="password" name="password" required></label><br>
  <label>Authenticator code: <input type="text" name="code" pattern="\d{6}" required></label><br>
  <button type="submit">Enable 2FA</button>
</form>
<?php render_footer(); ?>
