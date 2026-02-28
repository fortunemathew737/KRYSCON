<?php
namespace App\Services;

class SignedDownload
{
    public static function makeToken(string $path, int $ttl = 3600): string
    {
        $expires = time() + $ttl;
        $secret = self::secret();
        $data = $path . '|' . $expires;
        $sig = hash_hmac('sha256', $data, $secret);
        return base64_encode($data . '|' . $sig);
    }

    public static function verifyToken(string $token)
    {
        $decoded = base64_decode($token, true);
        if ($decoded === false) return false;
        $parts = explode('|', $decoded);
        if (count($parts) !== 3) return false;
        [$path, $expires, $sig] = $parts;
        if ((int)$expires < time()) return false;
        $expected = hash_hmac('sha256', $path . '|' . $expires, self::secret());
        if (!hash_equals($expected, $sig)) return false;
        return $path;
    }

    private static function secret(): string
    {
        $env = __DIR__ . '/../../config/config.php';
        // simple secret from env or fallback
        $cfg = require __DIR__ . '/../../config/config.php';
        return $cfg['signed_secret'] ?? (getenv('SIGNED_SECRET') ?: 'change-me');
    }
}
