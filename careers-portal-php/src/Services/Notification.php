<?php
namespace App\Services;

use App\DB;

class Notification
{
    public static function create(int $userId, string $type, array $payload = [])
    {
        $pdo = DB::getConnection();
        $stmt = $pdo->prepare('INSERT INTO notifications (user_id, type, payload) VALUES (:uid, :type, :payload)');
        $stmt->execute(['uid' => $userId, 'type' => $type, 'payload' => json_encode($payload)]);
        return $pdo->lastInsertId();
    }

    public static function notifyAdmins(string $subject, string $body)
    {
        $pdo = DB::getConnection();
        $stmt = $pdo->query("SELECT email FROM users WHERE role = 'admin'");
        $emails = array_column($stmt->fetchAll(), 'email');
        if (!empty($emails)) {
            // Render admin email template
            ob_start();
            $bodyHtml = $body;
            require __DIR__ . '/../../public/templates/emails/admin_notification.php';
            $html = ob_get_clean();
            Mailer::send($emails, $subject, $html);
        }
    }
}
