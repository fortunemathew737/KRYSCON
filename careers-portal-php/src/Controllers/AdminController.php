<?php
namespace App\Controllers;

use App\DB;
use App\Services\Auth;

class AdminController
{
    public static function applications()
    {
        Auth::requireAuth();
        $user = Auth::user();
        if (empty($user) || ($user['role'] ?? '') !== 'admin') {
            http_response_code(403);
            echo 'Forbidden';
            return;
        }

        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = max(5, min(200, (int)($_GET['per_page'] ?? 20)));
        $q = trim($_GET['q'] ?? '');
        $jobId = isset($_GET['job_id']) ? (int)$_GET['job_id'] : null;
        $dateFrom = trim($_GET['date_from'] ?? '');
        $dateTo = trim($_GET['date_to'] ?? '');

        $pdo = DB::getConnection();
        $where = [];
        $params = [];
        if ($jobId) { $where[] = 'a.job_id = :job_id'; $params['job_id'] = $jobId; }
        if ($q) { $where[] = '(a.name LIKE :q OR a.email LIKE :q OR a.message LIKE :q)'; $params['q'] = '%' . $q . '%'; }
        if ($dateFrom) { $where[] = 'a.created_at >= :date_from'; $params['date_from'] = $dateFrom; }
        if ($dateTo) { $where[] = 'a.created_at <= :date_to'; $params['date_to'] = $dateTo; }
        $whereSql = empty($where) ? '1' : implode(' AND ', $where);
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT SQL_CALC_FOUND_ROWS a.*, j.title as job_title FROM applications a LEFT JOIN jobs j ON j.id = a.job_id WHERE $whereSql ORDER BY a.created_at DESC LIMIT :offset, :perPage";
        $stmt = $pdo->prepare($sql);
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->bindValue('offset', (int)$offset, \PDO::PARAM_INT);
        $stmt->bindValue('perPage', (int)$perPage, \PDO::PARAM_INT);
        $stmt->execute();
        $apps = $stmt->fetchAll();
        $total = (int)$pdo->query('SELECT FOUND_ROWS()')->fetchColumn();

        require __DIR__ . '/../../public/admin/applications.php';
    }
}
