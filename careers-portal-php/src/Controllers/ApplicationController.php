<?php
namespace App\Controllers;

use App\DB;
use App\Validation;
use App\Services\RateLimiter;
use App\Services\Mailer;
use App\Services\Notification;
use App\Services\Auth;

class ApplicationController
{
    public static function showForm()
    {
        $jobId = isset($_GET['job_id']) ? (int)$_GET['job_id'] : null;
        if (!$jobId) {
            echo 'Missing job id';
            return;
        }
        $job = \App\Models\Job::findById($jobId);
        if (!$job) {
            echo 'Job not found';
            return;
        }
        require __DIR__ . '/../../public/templates/apply.php';
    }

    public static function submit()
    {
        // process application
        require_once __DIR__ . '/../Security/CSRF.php';
        if (!\App\Security\CSRF::check()) {
            http_response_code(400);
            echo 'Invalid CSRF token';
            return;
        }

        $jobId = isset($_GET['job_id']) ? (int)$_GET['job_id'] : (int)($_POST['job_id'] ?? 0);
        if (!$jobId) {
            echo 'Missing job id';
            return;
        }

        $name = Validation::sanitizeString($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = Validation::sanitizeString($_POST['phone'] ?? '');
        $message = Validation::sanitizeString($_POST['message'] ?? '');

        $errors = [];
        if (!Validation::validateEmail($email)) $errors['email'] = 'Invalid email';
        if (empty($name)) $errors['name'] = 'Name required';

        if (!empty($errors)) {
            echo '<p>Errors:</p><pre>' . htmlspecialchars(json_encode($errors)) . '</pre>';
            return;
        }

        // rate limit per IP
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $rl = new RateLimiter();
        if (!$rl->allow('apply_' . $ip, 6, 3600)) {
            http_response_code(429);
            echo 'Too many applications from your IP, try again later.';
            return;
        }

        // handle resume upload
        $resumePath = null;
        if (!empty($_FILES['resume']) && $_FILES['resume']['error'] !== UPLOAD_ERR_NO_FILE) {
            if (!Validation::isPdfUpload($_FILES['resume'])) {
                echo 'Resume must be a PDF under 2MB';
                return;
            }
            // Run virus-scan hook (placeholder) before accepting file
            $scanner = dirname(__DIR__, 3) . '/tools/virus_scan_placeholder.php';
            if (is_file($scanner) && is_executable($scanner) || is_file($scanner)) {
                $cmd = escapeshellarg((defined('PHP_BINARY') ? PHP_BINARY : 'php')) . ' ' . escapeshellarg($scanner) . ' ' . escapeshellarg($_FILES['resume']['tmp_name']);
                exec($cmd, $out, $code);
                if ($code !== 0) {
                    error_log('Virus-scan failed: ' . implode("\n", $out));
                    echo 'Resume failed virus scan';
                    return;
                }
            }
            $orig = basename($_FILES['resume']['name']);
            $safe = Validation::sanitizeFilename($orig);
                $config = require __DIR__ . '/../../config/config.php';
                $targetDir = $config['paths']['uploads'] ?? dirname(__DIR__, 3) . '/uploads';
                if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
            $unique = time() . '_' . bin2hex(random_bytes(6)) . '_' . $safe;
            $target = $targetDir . '/' . $unique;
            if (!move_uploaded_file($_FILES['resume']['tmp_name'], $target)) {
                echo 'Failed to store resume';
                return;
            }
            $resumePath = $target;
        }

        // insert application
        $pdo = DB::getConnection();
        $stmt = $pdo->prepare('INSERT INTO applications (job_id, user_id, name, email, phone, message, resume_path) VALUES (:job_id, :user_id, :name, :email, :phone, :message, :resume_path)');
        $user = Auth::user();
        $stmt->execute([
            'job_id' => $jobId,
            'user_id' => $user['id'] ?? null,
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'message' => $message,
            'resume_path' => $resumePath,
        ]);

        // notifications
        $appId = $pdo->lastInsertId();
        // notify job owner and admins
        $stmtJob = $pdo->prepare('SELECT * FROM jobs WHERE id = :id');
        $stmtJob->execute(['id' => $jobId]);
        $job = $stmtJob->fetch();

        $subject = 'New application for: ' . ($job['title'] ?? '');
        $body = '<p>New application received for <strong>' . htmlspecialchars($job['title'] ?? '') . '</strong></p>';
        $body .= '<p>Applicant: ' . htmlspecialchars($name) . ' (' . htmlspecialchars($email) . ')</p>';

        // notify admins via Notification service
        if (!empty($job['user_id'])) {
            Notification::create((int)$job['user_id'], 'application', ['application_id' => $appId]);
        }
        Notification::notifyAdmins($subject, $body);

        // send confirmation to applicant
        $application = [
            'id' => $appId,
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'message' => $message,
            'resume' => $resumePath,
        ];

        // render applicant email
        ob_start();
        $jobForEmail = $job; // local var for template
        require __DIR__ . '/../../public/templates/emails/applicant_confirmation.php';
        $appBody = ob_get_clean();
        \App\Services\Mailer::send([$email], 'Application received: ' . ($job['title'] ?? ''), $appBody);

        // send notification to job owner (employer) with resume attached if available
        if (!empty($job['user_id'])) {
            $stmtOwner = $pdo->prepare('SELECT email FROM users WHERE id = :id');
            $stmtOwner->execute(['id' => $job['user_id']]);
            $owner = $stmtOwner->fetch();
            if ($owner && !empty($owner['email'])) {
                ob_start();
                require __DIR__ . '/../../public/templates/emails/employer_notification.php';
                $emBody = ob_get_clean();
                // generate signed download link for resume when available
                $downloadLink = null;
                if (!empty($resumePath) && is_file($resumePath)) {
                    require_once __DIR__ . '/../Services/SignedDownload.php';
                    $token = \App\Services\SignedDownload::makeToken($resumePath, 60*60);
                    $downloadLink = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/download.php?t=' . urlencode($token);
                }

                $attachments = [];
                if (!empty($resumePath) && is_file($resumePath)) {
                    // keep attaching for hosts that prefer direct attachment
                    $attachments[] = $resumePath;
                }
                \App\Services\Mailer::send([$owner['email']], 'New application: ' . ($job['title'] ?? ''), $emBody, ['attachments' => $attachments, 'downloadLink' => $downloadLink]);
            }
        }

        echo '<p>Application submitted successfully.</p>';
    }
}
