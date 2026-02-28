<?php
require __DIR__ . '/layout.php';
render_head('Login');
?>
<h1>Login</h1>
<form method="post" action="/login">
  <?php require_once __DIR__ . '/../../src/Security/CSRF.php'; echo \App\Security\CSRF::field(); ?>
  <label>Email <input type="email" name="email"></label><br>
  <label>Password <input type="password" name="password"></label><br>
  <button type="submit">Login</button>
</form>
<p>Or <a href="/auth/google/redirect">Sign in with Google</a> | <a href="/auth/linkedin/redirect">LinkedIn</a> | <a href="/auth/github/redirect">GitHub</a></p>
<?php render_footer(); ?>
