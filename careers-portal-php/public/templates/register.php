<?php
require __DIR__ . '/layout.php';
render_head('Register');
?>
<h1>Register</h1>
<form method="post" action="/register">
  <?php require_once __DIR__ . '/../../src/Security/CSRF.php'; echo \App\Security\CSRF::field(); ?>
  <label>Name <input type="text" name="name"></label><br>
  <label>Email <input type="email" name="email"></label><br>
  <label>Password <input type="password" name="password"></label><br>
  <button type="submit">Register</button>
</form>
<?php render_footer(); ?>
