<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/config.php';
// Require auth and admin role
\App\Services\Auth::requireAuth();
$currentUser = \App\Services\Auth::user();
if (!$currentUser || ($currentUser['role'] ?? '') !== 'admin') {
  http_response_code(403);
  echo 'Forbidden';
  exit;
}

// basic admin rate-limit
try {
  $rl = new \App\Services\RateLimiter();
  $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
  if (!$rl->allow('admin_' . $ip, 10, 60)) {
    http_response_code(429);
    echo 'Too many admin requests, try again later.';
    exit;
  }
} catch (\Throwable $e) {
  // ignore failures
}

// Minimal admin toggle UI for OAuth providers (file-based for now)
$providersFile = __DIR__ . '/../config/providers.json';
if (!file_exists($providersFile)) {
    file_put_contents($providersFile, json_encode([
        'google' => false,
        'linkedin' => false,
        'github' => false
    ], JSON_PRETTY_PRINT));
}
$providers = json_decode(file_get_contents($providersFile), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  require_once __DIR__ . '/../src/Security/CSRF.php';
  if (!\App\Security\CSRF::check()) {
    http_response_code(400);
    echo 'Invalid CSRF token';
    exit;
  }
  foreach ($providers as $k => $v) {
    $providers[$k] = isset($_POST[$k]) && $_POST[$k] === 'on' ? true : false;
  }
  file_put_contents($providersFile, json_encode($providers, JSON_PRETTY_PRINT));
  header('Location: /admin');
  exit;
}

?><!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin — OAuth Providers</title>
</head>
<body>
  <h1>Admin — OAuth Providers</h1>
  <form method="post">
    <?php require_once __DIR__ . '/../src/Security/CSRF.php'; echo \App\Security\CSRF::field(); ?>
    <label><input type="checkbox" name="google" <?php if($providers['google']) echo 'checked'; ?>> Google</label><br>
    <label><input type="checkbox" name="linkedin" <?php if($providers['linkedin']) echo 'checked'; ?>> LinkedIn</label><br>
    <label><input type="checkbox" name="github" <?php if($providers['github']) echo 'checked'; ?>> GitHub</label><br>
    <button type="submit">Save</button>
  </form>
  <p><a href="/admin/users">Manage Users</a></p>
  <p><a href="/admin/audit_logs.php">View Audit Logs</a></p>
  <p><a href="/admin/audit_dashboard.php">Audit Dashboard</a></p>
  <p><a href="/">Back to site</a></p>
  <li><a href="/admin/user_security">User Security (2FA / Lockouts)</a></li>
</body>
</html>
