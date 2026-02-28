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
        if (Auth::attempt($email, $password)) {
            header('Location: /dashboard');
            exit;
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
}
