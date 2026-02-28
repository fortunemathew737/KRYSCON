<?php
namespace App\Controllers;

use App\Models\Job;
use App\Services\Shortlink;
use App\Services\Auth;

class JobController
{
    public static function list()
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = max(5, min(100, (int)($_GET['per_page'] ?? 20)));
        $filters = [
            'location' => $_GET['location'] ?? null,
            'type' => $_GET['type'] ?? null,
            'q' => $_GET['q'] ?? null,
        ];
        $result = Job::findAllPublished($page, $perPage, $filters);
        $jobs = $result['data'];
        $total = $result['total'];
        require __DIR__ . '/../../public/templates/jobs.php';
    }

    public static function detail()
    {
        // support ?id= or /job/slug via router
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        $slug = $_GET['slug'] ?? null;
        if ($id) {
            $job = Job::findById($id);
        } elseif ($slug) {
            $job = Job::findBySlug($slug);
        } else {
            echo 'Job not found';
            return;
        }

        if (!$job) {
            echo 'Job not found';
            return;
        }

        // Render template which includes SEO meta tags
        require __DIR__ . '/../../public/templates/job.php';
    }

    public static function createForm()
    {
        Auth::requireAuth();
        require __DIR__ . '/../../public/templates/job_form.php';
    }

    public static function create()
    {
        Auth::requireAuth();
        require_once __DIR__ . '/../Security/CSRF.php';
        if (!\App\Security\CSRF::check()) {
            http_response_code(400);
            echo 'Invalid CSRF token';
            return;
        }
        $user = Auth::user();
        $id = Job::create([
            'user_id' => $user['id'],
            'title' => $_POST['title'] ?? '',
            'description' => $_POST['description'] ?? '',
            'requirements' => $_POST['requirements'] ?? '',
            'location' => $_POST['location'] ?? '',
            'type' => $_POST['type'] ?? '',
            'is_published' => isset($_POST['is_published']) ? 1 : 0,
        ]);
        if ($id) {
            // generate shortlink
            $url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/job?slug=' . urlencode($_POST['title']);
            $code = Shortlink::create($url, $user['id']);

            // create notification for admins and user
            require_once __DIR__ . '/../Services/Notification.php';
            $subject = 'New job created: ' . ($_POST['title'] ?? '');
            $body = '<p>User ' . htmlspecialchars($user['email']) . ' created a new job: ' . htmlspecialchars($_POST['title'] ?? '') . '</p>';
            \App\Services\Notification::notifyAdmins($subject, $body);

            header('Location: /job?slug=' . urlencode($_POST['title']));
            exit;
        }
        echo 'Failed to create job';
    }
}
