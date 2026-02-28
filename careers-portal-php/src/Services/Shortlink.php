<?php
namespace App\Services;

use App\DB;

class Shortlink
{
    public static function create(string $targetUrl, ?int $userId = null): string
    {
        $code = self::randomCode();
        $pdo = DB::getConnection();
        $stmt = $pdo->prepare('INSERT INTO shortlinks (code, target_url, created_by) VALUES (:code, :target_url, :created_by)');
        $stmt->execute(['code' => $code, 'target_url' => $targetUrl, 'created_by' => $userId]);
        return $code;
    }

    public static function find(string $code)
    {
        $pdo = DB::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM shortlinks WHERE code = :code');
        $stmt->execute(['code' => $code]);
        return $stmt->fetch();
    }

    private static function randomCode(int $len = 8): string
    {
        $pool = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $code = '';
        for ($i = 0; $i < $len; $i++) {
            $code .= $pool[random_int(0, strlen($pool) - 1)];
        }
        return $code;
    }
}
