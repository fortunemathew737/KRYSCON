<?php
namespace App\Controllers;

use App\Services\Auth;
use App\Models\User;

class UserController
{
    public static function showRegister()
    {
        require __DIR__ . '/../../public/templates/register.php';
    }

    public static function register()
    {
        require_once __DIR__ . '/../Security/CSRF.php';
        if (!\App\Security\CSRF::check()) {
            http_response_code(400);
            echo 'Invalid CSRF token';
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $name = trim($_POST['name'] ?? '');

        if (empty($email) || empty($password)) {
            echo 'Email and password required';
            return;
        }

        if (User::findByEmail($email)) {
            echo 'Email already registered';
            return;
        }

        $id = User::create(['email' => $email, 'password' => $password, 'name' => $name]);
        if ($id) {
            Auth::attempt($email, $password);
            header('Location: /dashboard');
            exit;
        }

        echo 'Registration failed';
    }

    public static function showLogin()
    {
        require __DIR__ . '/../../public/templates/login.php';
    }

    public static function login()
    {
        require_once __DIR__ . '/../Security/CSRF.php';
        if (!\App\Security\CSRF::check()) {
            http_response_code(400);
            echo 'Invalid CSRF token';
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $rl = new \App\Services\RateLimiter();
        if (!$rl->allow('login_ip_' . $ip, 20, 3600)) {
            http_response_code(429);
            echo 'Too many login attempts from your IP, try later.';
            return;
        }

        $user = \App\Models\User::findByEmail($email);
        if ($user) {
            // check account lockout
            if (\App\Models\User::isLocked($user)) {
                echo 'Account locked. Try again later.';
                return;
            }
            if (\App\Models\User::verifyPassword($email, $password)) {
                // if 2FA enabled, verify TOTP code
                if (!empty($user['two_factor_enabled'])) {
                    $code = trim($_POST['2fa_code'] ?? '');
                    require_once __DIR__ . '/../Security/TOTP.php';
                    if (empty($code) || !\App\Security\TOTP::verifyCode($user['two_factor_secret'] ?? '', $code)) {
                        // failed 2FA
                        \App\Models\User::incrementFailedLogin((int)$user['id']);
                        if ((int)$user['failed_login_attempts'] + 1 >= 5) {
                            \App\Models\User::lockAccount((int)$user['id'], 15);
                        }
                        echo 'Invalid 2FA code';
                        return;
                    }
                }

                // successful auth
                \App\Models\User::resetFailedLogin((int)$user['id']);
                \App\Services\Auth::loginById((int)$user['id']);
                header('Location: /dashboard');
                exit;
            } else {
                // invalid password
                \App\Models\User::incrementFailedLogin((int)$user['id']);
                $newCount = (int)$user['failed_login_attempts'] + 1;
                if ($newCount >= 5) {
                    \App\Models\User::lockAccount((int)$user['id'], 15);
                }
            }
        }
        echo 'Invalid credentials';
    }

    public static function logout()
    {
        Auth::logout();
        header('Location: /');
        exit;
    }

    public static function dashboard()
    {
        $user = Auth::user();
        require __DIR__ . '/../../public/templates/dashboard.php';
    }

    public static function show2FA()
    {
        $user = Auth::user();
        if (!$user) {
            header('Location: /login');
            exit;
        }
        require_once __DIR__ . '/../Security/TOTP.php';
        // if user has a secret, show it (for re-enrollment) else generate a temp secret
        $secret = $user['two_factor_secret'] ?? \App\Security\TOTP::generateSecret(16);
        $issuer = rawurlencode((getenv('APP_NAME') ?: 'CareersPortal'));
        $provision = 'otpauth://totp/' . $issuer . ':' . rawurlencode($user['email']) . '?secret=' . $secret . '&issuer=' . $issuer;

        // Try server-side QR generation if Endroid is available, otherwise fall back to Google Chart
        $qrUrl = null;
        if (class_exists('Endroid\\QrCode\\QrCode')) {
            try {
                // Endroid 4.x API
                if (class_exists('Endroid\\QrCode\\Writer\\PngWriter')) {
                    $qr = new \Endroid\QrCode\QrCode($provision);
                    $qr->setSize(200);
                    $writer = new \Endroid\QrCode\Writer\PngWriter();
                    $result = $writer->write($qr);
                    $data = $result->getString();
                    $qrUrl = 'data:image/png;base64,' . base64_encode($data);
                } else {
                    // older Endroid compatibility
                    $qr = new \Endroid\QrCode\QrCode($provision);
                    $qr->setSize(200);
                    $data = $qr->writeString();
                    $qrUrl = 'data:image/png;base64,' . base64_encode($data);
                }
            } catch (\Throwable $e) {
                error_log('QR generation failed: ' . $e->getMessage());
                $qrUrl = null;
            }
        }

        if ($qrUrl === null) {
            // fallback to Google Chart
            $qrUrl = 'https://chart.googleapis.com/chart?chs=200x200&cht=qr&chl=' . rawurlencode($provision);
        }
        require __DIR__ . '/../../public/templates/enable_2fa.php';
    }

    public static function enable2FA()
    {
        require_once __DIR__ . '/../Security/CSRF.php';
        if (!\App\Security\CSRF::check()) {
            http_response_code(400);
            echo 'Invalid CSRF token';
            return;
        }
        $user = Auth::user();
        if (!$user) { header('Location: /login'); exit; }
        $password = $_POST['password'] ?? '';
        $code = trim($_POST['code'] ?? '');
        if (!\App\Models\User::verifyPassword($user['email'], $password)) {
            echo 'Invalid password'; return;
        }
        $secret = $_POST['secret'] ?? '';
        require_once __DIR__ . '/../Security/TOTP.php';
        if (!\App\Security\TOTP::verifyCode($secret, $code)) {
            echo 'Invalid 2FA code'; return;
        }
        \App\Models\User::update((int)$user['id'], ['two_factor_secret' => $secret, 'two_factor_enabled' => 1]);
        // notify admins
        ob_start();
        $u = $user;
        $user = \App\Models\User::findById((int)$user['id']);
        $body = '';
        require __DIR__ . '/../../public/templates/emails/2fa_admin_notification.php';
        $adminBody = ob_get_clean();
        \App\Services\Notification::notifyAdmins('User enabled 2FA', $adminBody);

        // send user confirmation email
        ob_start();
        $secret = $secret;
        require __DIR__ . '/../../public/templates/emails/2fa_enrollment.php';
        $enBody = ob_get_clean();
        \App\Services\Mailer::send([$user['email']], 'Two-factor authentication enabled', $enBody);

        echo '2FA enabled successfully';
    }
}
