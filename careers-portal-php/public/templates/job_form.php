<?php
// job create/edit form
?><!doctype html>
<html>
<head><meta charset="utf-8"><title>Create Job</title></head>
<body>
  <h1>Create Job</h1>
  <form method="post" action="/job/create">
    <?php echo \App\Security\CSRF::field(); ?>
    <label>Title<br><input name="title" required></label><br>
    <label>Description<br><textarea name="description"></textarea></label><br>
    <label>Requirements<br><textarea name="requirements"></textarea></label><br>
    <label>Location<br><input name="location"></label><br>
    <label>Type<br><input name="type"></label><br>
    <label>Publish <input type="checkbox" name="is_published"></label><br>
    <button type="submit">Create</button>
  </form>
</body>
</html>
<?php
require __DIR__ . '/layout.php';
require_once __DIR__ . '/../../src/Security/CSRF.php';
render_head('Create Job');
?>
<h1>Create Job</h1>
<form method="post" action="/job/create">
  <?php echo \App\Security\CSRF::field(); ?>
  <label>Title <input type="text" name="title" required></label><br>
  <label>Location <input type="text" name="location"></label><br>
  <label>Type <input type="text" name="type"></label><br>
  <label>Description <textarea name="description"></textarea></label><br>
  <label>Requirements <textarea name="requirements"></textarea></label><br>
  <label>Publish <input type="checkbox" name="is_published"></label><br>
  <button type="submit">Create</button>
</form>
<?php render_footer(); ?>
