<?php
namespace App\Auth;

use Dotenv\Dotenv;

class OAuthManager
{
    private array $config;

    public function __construct()
    {
        $this->loadEnv();
        $this->config = require __DIR__ . '/../../config/config.php';
    }

    private function loadEnv()
    {
        if (class_exists('\Dotenv\Dotenv')) {
            $envPath = dirname(__DIR__, 2);
            $dot = Dotenv::createImmutable($envPath);
            $dot->safeLoad();
        }
    }

    public function getAuthorizationUrl(string $provider)
    {
        $provider = strtolower($provider);
        $services = $this->config['oauth'] ?? [];
        if (empty($services[$provider]['enabled'])) {
            throw new \Exception('Provider not enabled');
        }

        if (!class_exists('\League\OAuth2\Client\Provider\GenericProvider')) {
            throw new \Exception('OAuth library not installed. Run "composer install"');
        }

        $opts = $this->getProviderOptions($provider);
        $prov = new \League\OAuth2\Client\Provider\GenericProvider($opts);

        // store state to validate in callback
        if (session_status() === PHP_SESSION_NONE) session_start();
        $authUrl = $prov->getAuthorizationUrl(['scope' => $opts['scopes'] ?? null]);
        $_SESSION['oauth2state'] = $prov->getState();
        return $authUrl;
    }

    public function handleCallback(string $provider)
    {
        $provider = strtolower($provider);
        $services = $this->config['oauth'] ?? [];
        if (empty($services[$provider]['enabled'])) {
            throw new \Exception('Provider not enabled');
        }

        if (!class_exists('\League\OAuth2\Client\Provider\GenericProvider')) {
            throw new \Exception('OAuth library not installed. Run "composer install"');
        }

        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_GET['state']) || ($_GET['state'] !== ($_SESSION['oauth2state'] ?? null))) {
            unset($_SESSION['oauth2state']);
            throw new \Exception('Invalid OAuth state');
        }

        $opts = $this->getProviderOptions($provider);
        $prov = new \League\OAuth2\Client\Provider\GenericProvider($opts);

        $accessToken = $prov->getAccessToken('authorization_code', [
            'code' => $_GET['code'] ?? ''
        ]);

        // attempt to get resource owner data
        try {
            $owner = $prov->getResourceOwner($accessToken);
            $data = $owner->toArray();
        } catch (\Exception $e) {
            // fallback: request resource endpoint directly
            $res = $prov->getAuthenticatedRequest('GET', $opts['resource'], $accessToken);
            $client = new \GuzzleHttp\Client();
            $resp = $client->send($res);
            $data = json_decode((string)$resp->getBody(), true);
        }

        // normalize user data and persist social account
        $email = $data['email'] ?? ($data['emailAddress'] ?? null);
        $providerId = $data['sub'] ?? ($data['id'] ?? null);

        if (!$providerId) {
            throw new \Exception('Provider did not return user id');
        }

        // create or find user
        $pdo = \App\DB::getConnection();
        // check social account
        $stmt = $pdo->prepare('SELECT * FROM social_accounts WHERE provider = :provider AND provider_id = :pid');
        $stmt->execute(['provider' => $provider, 'pid' => $providerId]);
        $sa = $stmt->fetch();
        if ($sa) {
            $stmtUser = $pdo->prepare('SELECT * FROM users WHERE id = :id');
            $stmtUser->execute(['id' => $sa['user_id']]);
            $user = $stmtUser->fetch();
        } else {
            // if email exists, attach; otherwise create user
            $stmtEmail = $pdo->prepare('SELECT * FROM users WHERE email = :email');
            $stmtEmail->execute(['email' => $email]);
            $user = $stmtEmail->fetch();
            if (!$user) {
                $stmtCreate = $pdo->prepare('INSERT INTO users (email, name) VALUES (:email, :name)');
                $stmtCreate->execute(['email' => $email, 'name' => $data['name'] ?? $data['given_name'] ?? null]);
                $userId = $pdo->lastInsertId();
                $stmtUser = $pdo->prepare('SELECT * FROM users WHERE id = :id');
                $stmtUser->execute(['id' => $userId]);
                $user = $stmtUser->fetch();
            }

            // insert social account
            $stmtIns = $pdo->prepare('INSERT INTO social_accounts (user_id, provider, provider_id, data) VALUES (:uid, :provider, :pid, :data)');
            $stmtIns->execute(['uid' => $user['id'], 'provider' => $provider, 'pid' => $providerId, 'data' => json_encode($data)]);
        }

        // log in user
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['user_id'] = $user['id'];

        return $user;
    }

    private function getProviderOptions(string $provider): array
    {
        $cfg = $this->config['oauth'][$provider] ?? [];
        $opts = [];
        switch ($provider) {
            case 'google':
                $opts = [
                    'clientId' => $cfg['client_id'],
                    'clientSecret' => $cfg['client_secret'],
                    'redirectUri' => $cfg['redirect'],
                    'urlAuthorize' => 'https://accounts.google.com/o/oauth2/v2/auth',
                    'urlAccessToken' => 'https://oauth2.googleapis.com/token',
                    'urlResourceOwnerDetails' => 'https://www.googleapis.com/oauth2/v3/userinfo',
                    'scopes' => ['openid','email','profile'],
                    'resource' => 'https://www.googleapis.com/oauth2/v3/userinfo',
                ];
                break;
            case 'linkedin':
                $opts = [
                    'clientId' => $cfg['client_id'],
                    'clientSecret' => $cfg['client_secret'],
                    'redirectUri' => $cfg['redirect'],
                    'urlAuthorize' => 'https://www.linkedin.com/oauth/v2/authorization',
                    'urlAccessToken' => 'https://www.linkedin.com/oauth/v2/accessToken',
                    'urlResourceOwnerDetails' => 'https://api.linkedin.com/v2/me',
                    'scopes' => ['r_liteprofile','r_emailaddress'],
                    'resource' => 'https://api.linkedin.com/v2/me',
                ];
                break;
            case 'github':
                $opts = [
                    'clientId' => $cfg['client_id'],
                    'clientSecret' => $cfg['client_secret'],
                    'redirectUri' => $cfg['redirect'],
                    'urlAuthorize' => 'https://github.com/login/oauth/authorize',
                    'urlAccessToken' => 'https://github.com/login/oauth/access_token',
                    'urlResourceOwnerDetails' => 'https://api.github.com/user',
                    'scopes' => ['user:email'],
                    'resource' => 'https://api.github.com/user',
                ];
                break;
            default:
                throw new \Exception('Unsupported provider');
        }
        return $opts;
    }
}
