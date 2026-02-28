<?php
namespace App\Models;

use App\DB;

class SocialAccount
{
    public static function findByProviderId(string $provider, string $providerId)
    {
        $pdo = DB::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM social_accounts WHERE provider = :provider AND provider_id = :pid');
        $stmt->execute(['provider' => $provider, 'pid' => $providerId]);
        return $stmt->fetch();
    }

    public static function attachToUser(int $userId, string $provider, string $providerId, array $data = [])
    {
        $pdo = DB::getConnection();
        $stmt = $pdo->prepare('INSERT INTO social_accounts (user_id, provider, provider_id, data) VALUES (:uid, :provider, :pid, :data)');
        $stmt->execute(['uid' => $userId, 'provider' => $provider, 'pid' => $providerId, 'data' => json_encode($data)]);
        return $pdo->lastInsertId();
    }
}
