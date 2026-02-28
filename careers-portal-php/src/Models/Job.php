<?php
namespace App\Models;

use App\DB;

class Job
{
    public static function findAllPublished(int $limit = 50)
    {
        $pdo = DB::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM jobs WHERE is_published = 1 ORDER BY created_at DESC LIMIT :limit');
        $stmt->bindValue('limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function findById(int $id)
    {
        $pdo = DB::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM jobs WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public static function findBySlug(string $slug)
    {
        $pdo = DB::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM jobs WHERE slug = :slug');
        $stmt->execute(['slug' => $slug]);
        return $stmt->fetch();
    }

    public static function create(array $data)
    {
        $pdo = DB::getConnection();
        $slug = self::slugify($data['title']);
        $stmt = $pdo->prepare('INSERT INTO jobs (user_id, title, slug, description, requirements, location, type, is_published) VALUES (:user_id, :title, :slug, :description, :requirements, :location, :type, :is_published)');
        $stmt->execute([
            'user_id' => $data['user_id'] ?? null,
            'title' => $data['title'],
            'slug' => $slug,
            'description' => $data['description'] ?? null,
            'requirements' => $data['requirements'] ?? null,
            'location' => $data['location'] ?? null,
            'type' => $data['type'] ?? null,
            'is_published' => isset($data['is_published']) ? (int)$data['is_published'] : 0,
        ]);
        return $pdo->lastInsertId();
    }

    private static function slugify(string $text): string
    {
        $text = preg_replace('~[^\pL0-9]+~u', '-', $text);
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        $text = preg_replace('~[^-a-z0-9]+~', '', strtolower($text));
        $text = trim($text, '-');
        if (empty($text)) {
            return uniqid('job-');
        }
        return $text;
    }
}
