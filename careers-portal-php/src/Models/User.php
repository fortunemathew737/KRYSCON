<?php
namespace App\Models;

use App\DB;

class User
{
    public static function findById(int $id)
    {
        $pdo = DB::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public static function findByEmail(string $email)
    {
        $pdo = DB::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    public static function create(array $data)
    {
        $pdo = DB::getConnection();
        $stmt = $pdo->prepare('INSERT INTO users (email, password, name, role) VALUES (:email, :password, :name, :role)');
        $stmt->execute([
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'name' => $data['name'] ?? null,
            'role' => $data['role'] ?? 'user',
        ]);
        return $pdo->lastInsertId();
    }

    public static function update(int $id, array $data)
    {
        $pdo = DB::getConnection();
        $fields = [];
        $params = ['id' => $id];
        foreach ($data as $k => $v) {
            $fields[] = "`$k` = :$k";
            $params[$k] = $v;
        }
        if (empty($fields)) return false;
        $sql = 'UPDATE users SET ' . implode(', ', $fields) . ' WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        return $stmt->execute($params);
    }

    public static function incrementFailedLogin(int $id)
    {
        $pdo = DB::getConnection();
        $stmt = $pdo->prepare('UPDATE users SET failed_login_attempts = failed_login_attempts + 1 WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function resetFailedLogin(int $id)
    {
        $pdo = DB::getConnection();
        $stmt = $pdo->prepare('UPDATE users SET failed_login_attempts = 0, locked_until = NULL WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public static function lockAccount(int $id, int $minutes = 15)
    {
        $pdo = DB::getConnection();
        $until = date('Y-m-d H:i:s', time() + ($minutes * 60));
        $stmt = $pdo->prepare('UPDATE users SET locked_until = :until WHERE id = :id');
        $stmt->execute(['id' => $id, 'until' => $until]);
    }

    public static function isLocked(array $user): bool
    {
        if (empty($user['locked_until'])) return false;
        return (strtotime($user['locked_until']) > time());
    }

    public static function verifyPassword(string $email, string $password)
    {
        $user = self::findByEmail($email);
        if (!$user) return false;
        return password_verify($password, $user['password']);
    }
}
