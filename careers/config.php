<?php
// Database configuration - update with your credentials
return [
    'host' => '127.0.0.1',
    'dbname' => 'kryscon_jobs',
    'user' => 'root',
    'pass' => '',
    'from_email' => 'noreply@example.com',
    // SMTP settings (optional). If using PHPMailer, set these.
    'smtp' => [
        'enabled' => false,
        'host' => 'smtp.example.com',
        'port' => 587,
        'username' => '',
        'password' => '',
        'secure' => 'tls',
        'from_name' => 'Kryscon Careers'
    ]
];
