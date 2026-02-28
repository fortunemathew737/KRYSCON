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

    public static function verifyPassword(string $email, string $password)
    {
        $user = self::findByEmail($email);
        if (!$user) return false;
        return password_verify($password, $user['password']);
    }
}
