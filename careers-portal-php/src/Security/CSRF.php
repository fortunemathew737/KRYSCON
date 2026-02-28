<?php
namespace App\Security;

class CSRF
{
    public static function token(): string
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(16));
        }
        return $_SESSION['_csrf_token'];
    }

    public static function field(): string
    {
        $t = self::token();
        return '<input type="hidden" name="_csrf" value="' . htmlspecialchars($t) . '">';
    }

    public static function check(): bool
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $provided = $_POST['_csrf'] ?? null;
        if (!$provided) return false;
        return hash_equals($_SESSION['_csrf_token'] ?? '', $provided);
    }
}
