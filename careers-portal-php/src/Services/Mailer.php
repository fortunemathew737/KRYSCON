<?php
namespace App\Services;

class Mailer
{
    public static function send(array $to, string $subject, string $body, array $options = [])
    {
        // Optional attachments support
        $attachments = $options['attachments'] ?? [];

        // Use PHPMailer if available (supports attachments)
        if (class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            try {
                $config = require __DIR__ . '/../../config/config.php';
                $m = $config['mail'];

                if (!empty($m['host'])) {
                    $mail->isSMTP();
                    $mail->Host = $m['host'];
                    $mail->Port = $m['port'];
                    if (!empty($m['username'])) {
                        $mail->SMTPAuth = true;
                        $mail->Username = $m['username'];
                        $mail->Password = $m['password'];
                    }
                    if (!empty($m['encryption'])) {
                        $mail->SMTPSecure = $m['encryption'];
                    }
                }

                $mail->setFrom($m['from'], $m['from_name'] ?? 'Careers Portal');
                foreach ($to as $addr) {
                    $mail->addAddress($addr);
                }
                $mail->isHTML(true);
                $mail->Subject = $subject;
                $mail->Body = $body;

                // attachments: array of file paths
                foreach ($attachments as $filePath) {
                    if (is_file($filePath)) {
                        $mail->addAttachment($filePath);
                    }
                }

                $mail->send();
                return true;
            } catch (\Throwable $e) {
                error_log('PHPMailer error: ' . $e->getMessage());
            }
        }

        // Fallback to basic mail(); attachments won't be sent in fallback
        $from = $options['from'] ?? 'noreply@example.com';
        $headers = "From: Careers Portal <" . $from . ">\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        foreach ($to as $addr) {
            mail($addr, $subject, $body, $headers);
        }
        return true;
    }
}
