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

                // attachments: array of file paths. Only allow files inside configured uploads path.
                $config = require __DIR__ . '/../../config/config.php';
                $uploadsPath = realpath($config['paths']['uploads'] ?? dirname(__DIR__, 3) . '/uploads');
                foreach ($attachments as $filePath) {
                    $real = realpath($filePath);
                    if ($real && $uploadsPath && strpos($real, $uploadsPath) === 0 && is_file($real)) {
                        $mail->addAttachment($real);
                    } else {
                        error_log('Mailer: rejected attachment outside uploads: ' . $filePath);
                    }
                }
                // If a 'downloadLink' option was provided, append it to the message body and also attach a PDF copy if requested
                if (!empty($options['downloadLink'])) {
                    $mail->Body .= '<p>Download: <a href="' . htmlspecialchars($options['downloadLink']) . '">' . htmlspecialchars($options['downloadLink']) . '</a></p>';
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
