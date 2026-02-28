<?php
namespace App\Models;

use App\DB;

class Job
{
    public static function findAllPublished(int $page = 1, int $perPage = 20, array $filters = [])
    {
        $pdo = DB::getConnection();
        $offset = max(0, ($page - 1) * $perPage);
        $where = ['is_published = 1'];
        $params = [];
        if (!empty($filters['location'])) {
            // allow partial match for location
            $where[] = 'location LIKE :location';
            $params['location'] = '%' . $filters['location'] . '%';
        }
        if (!empty($filters['type'])) {
            $where[] = 'type = :type';
            $params['type'] = $filters['type'];
        }
        if (!empty($filters['q'])) {
            $where[] = '(title LIKE :q OR description LIKE :q)';
            $params['q'] = '%' . $filters['q'] . '%';
        }
        if (!empty($filters['date_from'])) {
            $where[] = 'created_at >= :date_from';
            $params['date_from'] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[] = 'created_at <= :date_to';
            $params['date_to'] = $filters['date_to'];
        }
        $sql = 'SELECT SQL_CALC_FOUND_ROWS * FROM jobs WHERE ' . implode(' AND ', $where) . ' ORDER BY created_at DESC LIMIT :offset, :perPage';
        $stmt = $pdo->prepare($sql);
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->bindValue('offset', (int)$offset, \PDO::PARAM_INT);
        $stmt->bindValue('perPage', (int)$perPage, \PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll();
        $total = (int)$pdo->query('SELECT FOUND_ROWS()')->fetchColumn();
        return ['data' => $rows, 'total' => $total, 'page' => $page, 'perPage' => $perPage];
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
