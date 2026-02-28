<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/DB.php';

\App\Services\Auth::requireAuth();
$user = \App\Services\Auth::user();
if (!$user || ($user['role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo 'Forbidden';
    exit;
}

// admin rate-limit
try {
    $rl = new \App\Services\RateLimiter();
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    if (!$rl->allow('admin_' . $ip, 10, 60)) {
        http_response_code(429);
        echo 'Too many admin requests, try again later.';
        exit;
    }
} catch (\Throwable $e) {}

$providersFile = __DIR__ . '/../config/providers.json';
$providers = file_exists($providersFile) ? json_decode(file_get_contents($providersFile), true) : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../src/Security/CSRF.php';
    if (!\App\Security\CSRF::check()) { http_response_code(400); echo 'Invalid CSRF'; exit; }
    foreach (['google','linkedin','github'] as $p) {
        $providers[$p] = isset($_POST[$p]) && $_POST[$p] === 'on' ? true : false;
        // write env vars if provided
        if (!empty($_POST[strtoupper($p) . '_CLIENT_ID'])) {
            // write to .env (append or replace)
            $envPath = __DIR__ . '/../.env';
            $kv = [
                strtoupper($p) . '_CLIENT_ID' => trim($_POST[strtoupper($p) . '_CLIENT_ID']),
                strtoupper($p) . '_CLIENT_SECRET' => trim($_POST[strtoupper($p) . '_CLIENT_SECRET']),
                strtoupper($p) . '_REDIRECT' => trim($_POST[strtoupper($p) . '_REDIRECT']),
            ];
            // load existing
            $env = file_exists($envPath) ? file($envPath, FILE_IGNORE_NEW_LINES) : [];
            foreach ($kv as $k => $v) {
                $found = false;
                foreach ($env as $i => $line) {
                    if (strpos($line, $k . '=') === 0) { $env[$i] = $k . '=' . $v; $found = true; break; }
                }
                if (!$found) $env[] = $k . '=' . $v;
            }
            file_put_contents($envPath, implode("\n", $env) . "\n");
        }
    }
    file_put_contents($providersFile, json_encode($providers, JSON_PRETTY_PRINT));
    header('Location: /admin/providers.php');
    exit;
}

?><!doctype html>
<html><head><meta charset="utf-8"><title>OAuth Providers</title></head><body>
  <h1>OAuth Providers</h1>
  <form method="post">
    <?php echo \App\Security\CSRF::field(); ?>
    <?php foreach (['google','linkedin','github'] as $p): ?>
      <label><input type="checkbox" name="<?php echo $p; ?>" <?php if(!empty($providers[$p])) echo 'checked'; ?>> <?php echo ucfirst($p); ?></label><br>
      <label><?php echo strtoupper($p); ?>_CLIENT_ID <input type="text" name="<?php echo strtoupper($p); ?>_CLIENT_ID"></label><br>
      <label><?php echo strtoupper($p); ?>_CLIENT_SECRET <input type="text" name="<?php echo strtoupper($p); ?>_CLIENT_SECRET"></label><br>
      <label><?php echo strtoupper($p); ?>_REDIRECT <input type="text" name="<?php echo strtoupper($p); ?>_REDIRECT"></label><br>
      <hr>
    <?php endforeach; ?>
    <button type="submit">Save</button>
  </form>
  <p><a href="/admin">Back</a></p>
</body></html>
