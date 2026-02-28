<?php
// Minimal config loader. Prefer ENV variables; fallback to .env.example values.
$env = [];
$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        [$k, $v] = array_pad(explode('=', $line, 2), 2, null);
        $env[trim($k)] = isset($v) ? trim($v) : null;
    }
}

// Basic DB config
return [
    'db' => [
        'host' => $env['DB_HOST'] ?? '127.0.0.1',
        'port' => $env['DB_PORT'] ?? '3306',
        'database' => $env['DB_DATABASE'] ?? 'careers',
        'username' => $env['DB_USERNAME'] ?? 'careers',
        'password' => $env['DB_PASSWORD'] ?? 'secret',
    ],
    'mail' => [
        'driver' => $env['MAIL_DRIVER'] ?? 'smtp',
        'host' => $env['MAIL_HOST'] ?? '',
        'port' => $env['MAIL_PORT'] ?? '',
        'username' => $env['MAIL_USERNAME'] ?? '',
        'password' => $env['MAIL_PASSWORD'] ?? '',
        'from' => $env['MAIL_FROM_ADDRESS'] ?? 'noreply@example.com',
        'from_name' => $env['MAIL_FROM_NAME'] ?? 'Careers Portal',
    ],
    'paths' => [
        // default uploads path outside webroot; adjust for shared hosting if needed
        'uploads' => dirname(__DIR__) . '/uploads',
    ],
    'oauth' => (function() use ($env) {
        return [
            'google' => [
                'enabled' => ($env['GOOGLE_CLIENT_ID'] ?? '') !== '' ? true : false,
                'client_id' => $env['GOOGLE_CLIENT_ID'] ?? null,
                'client_secret' => $env['GOOGLE_CLIENT_SECRET'] ?? null,
                'redirect' => $env['GOOGLE_REDIRECT'] ?? null,
            ],
            'linkedin' => [
                'enabled' => ($env['LINKEDIN_CLIENT_ID'] ?? '') !== '' ? true : false,
                'client_id' => $env['LINKEDIN_CLIENT_ID'] ?? null,
                'client_secret' => $env['LINKEDIN_CLIENT_SECRET'] ?? null,
                'redirect' => $env['LINKEDIN_REDIRECT'] ?? null,
            ],
            'github' => [
                'enabled' => ($env['GITHUB_CLIENT_ID'] ?? '') !== '' ? true : false,
                'client_id' => $env['GITHUB_CLIENT_ID'] ?? null,
                'client_secret' => $env['GITHUB_CLIENT_SECRET'] ?? null,
                'redirect' => $env['GITHUB_REDIRECT'] ?? null,
            ],
        ];
    })(),
];
