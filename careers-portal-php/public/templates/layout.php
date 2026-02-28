<?php
function render_head($title = 'Careers Portal', $meta = []) {
    ?><!doctype html>
    <html>
    <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width,initial-scale=1">
      <title><?php echo htmlspecialchars($title); ?></title>
      <?php if (!empty($meta['description'])): ?>
        <meta name="description" content="<?php echo htmlspecialchars($meta['description']); ?>">
      <?php endif; ?>
    </head>
    <body>
    <header>
      <a href="/">Home</a> | <a href="/jobs">Jobs</a> | <a href="/dashboard">Dashboard</a>
    </header>
    <main>
    <?php
}

function render_footer() {
    ?>
    </main>
    <footer>
      <p>&copy; <?php echo date('Y'); ?> Careers Portal</p>
    </footer>
    <script>
      (function(){
        var s = document.createElement('script');
        s.src = '/js/confirm.js';
        s.defer = true;
        document.body.appendChild(s);
      })();
    </script>
    </body>
    </html>
    <?php
}
?>
