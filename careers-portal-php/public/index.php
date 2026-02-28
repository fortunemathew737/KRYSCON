<?php
// Minimal front controller / router for the pure-PHP portal
declare(strict_types=1);

// Optional Composer autoload (may not be present on shared hosting)
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
}
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../src/Router.php';
require_once __DIR__ . '/../src/Controllers/HomeController.php';
require_once __DIR__ . '/../src/Controllers/AuthController.php';
require_once __DIR__ . '/../src/Controllers/UserController.php';
require_once __DIR__ . '/../src/Controllers/JobController.php';
require_once __DIR__ . '/../src/Controllers/ApplicationController.php';
require_once __DIR__ . '/../src/Controllers/AdminController.php';
require_once __DIR__ . '/../src/DB.php';
require_once __DIR__ . '/../src/Services/Auth.php';
require_once __DIR__ . '/../src/Services/Shortlink.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

use App\Router;

$router = new Router($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);

// Routes (expand as needed)

$router->get('/', ['App\\Controllers\\HomeController', 'index']);
$router->get('/jobs', ['App\\Controllers\\JobController', 'list']);
$router->get('/job', ['App\\Controllers\\JobController', 'detail']);

$router->get('/apply', ['App\\Controllers\\ApplicationController', 'showForm']);
$router->post('/apply', ['App\\Controllers\\ApplicationController', 'submit']);

// Auth & user
$router->get('/register', ['App\\Controllers\\UserController', 'showRegister']);
$router->post('/register', ['App\\Controllers\\UserController', 'register']);
$router->get('/login', ['App\\Controllers\\UserController', 'showLogin']);
$router->post('/login', ['App\\Controllers\\UserController', 'login']);
$router->get('/logout', ['App\\Controllers\\UserController', 'logout']);
$router->get('/dashboard', ['App\\Controllers\\UserController', 'dashboard']);

// Account 2FA enrollment
$router->get('/account/2fa', ['App\\Controllers\\UserController', 'show2FA']);
$router->post('/account/2fa', ['App\\Controllers\\UserController', 'enable2FA']);

// Job create
$router->get('/job/create', ['App\\Controllers\\JobController', 'createForm']);
$router->post('/job/create', ['App\\Controllers\\JobController', 'create']);

// OAuth routes
$router->get('/auth/([^/]+)/redirect', ['App\\Controllers\\AuthController', 'redirect']);
$router->get('/auth/([^/]+)/callback', ['App\\Controllers\\AuthController', 'callback']);

// Admin toggle UI
$router->get('/admin', function() {
    require __DIR__ . '/admin.php';
});

$router->get('/admin/users', function() {
    require __DIR__ . '/admin_users.php';
});

$router->get('/admin/applications', ['App\Controllers\AdminController', 'applications']);

// Shortlink redirect
$router->get('/s/([A-Za-z0-9]+)', function($code) {
    $sl = \App\Services\Shortlink::find($code);
    if ($sl) {
        header('Location: ' . $sl['target_url']);
        exit;
    }
    http_response_code(404);
    echo 'Not found';
});

$router->dispatch();
