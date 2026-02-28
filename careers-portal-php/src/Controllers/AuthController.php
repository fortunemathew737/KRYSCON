<?php
namespace App\Controllers;

require_once __DIR__ . '/../Auth/OAuthManager.php';
use App\Auth\OAuthManager;

class AuthController
{
    public static function redirect(string $provider)
    {
        try {
            $mgr = new OAuthManager();
            $url = $mgr->getAuthorizationUrl($provider);
            header('Location: ' . $url);
            exit;
        } catch (\Exception $e) {
            http_response_code(500);
            echo "OAuth redirect error: " . htmlspecialchars($e->getMessage());
        }
    }

    public static function callback(string $provider)
    {
        try {
            $mgr = new OAuthManager();
            $user = $mgr->handleCallback($provider);
            echo "<h1>OAuth callback received</h1>";
            echo "<pre>" . htmlspecialchars(print_r($user, true)) . "</pre>";
        } catch (\Exception $e) {
            http_response_code(500);
            echo "OAuth callback error: " . htmlspecialchars($e->getMessage());
        }
    }
}
