<?php
namespace App\Services;

use App\Models\User;

class Auth
{
    public static function attempt(string $email, string $password): bool
    {
        if (User::verifyPassword($email, $password)) {
            $user = User::findByEmail($email);
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            return true;
        }
        return false;
    }

    public static function loginById(int $id)
    {
        if (!isset($_SESSION)) session_start();
        session_regenerate_id(true);
        $_SESSION['user_id'] = $id;
    }

    public static function user()
    {
        if (!isset($_SESSION)) session_start();
        if (!empty($_SESSION['user_id'])) {
            return User::findById((int)$_SESSION['user_id']);
        }
        return null;
    }

    public static function logout()
    {
        if (!empty($_SESSION['user_id'])) {
            unset($_SESSION['user_id']);
        }
    }

    public static function requireAuth()
    {
        if (!self::user()) {
            header('Location: /login');
            exit;
        }
    }
}
