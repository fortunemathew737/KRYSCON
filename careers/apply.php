<?php
require __DIR__ . '/db.php';
$config = require __DIR__ . '/config.php';
require __DIR__ . '/admin/_helpers.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
csrf_check();

$job_id = (int)($_POST['job_id'] ?? 0);
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$message = trim($_POST['message'] ?? '');
if (!$job_id || !$name || !$email) {
    echo 'Missing required fields.'; exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { echo 'Invalid email'; exit; }

// Rate limiting: max 6 applications per hour per IP
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rateDir = __DIR__ . '/rate';
if (!is_dir($rateDir)) mkdir($rateDir, 0755, true);
$rateFile = $rateDir . '/' . preg_replace('/[^a-z0-9._-]/i','_', $ip) . '.log';
$now = time();
$window = 3600; // 1 hour
$limit = 6;
$timestamps = [];
if (file_exists($rateFile)) {
    $timestamps = array_filter(array_map('intval', explode("\n", trim((string)file_get_contents($rateFile)))), function($t) use ($now, $window){ return ($t > $now - $window); });
}
if (count($timestamps) >= $limit) {
    echo 'Rate limit exceeded. Please try again later.'; exit;
}
$timestamps[] = $now;
file_put_contents($rateFile, implode("\n", $timestamps));

// Handle resume upload (PDF only, <= 2MB)
$resume_path = null;
if (!empty($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
    if ($_FILES['resume']['size'] > 2 * 1024 * 1024) { echo 'Resume too large (max 2MB)'; exit; }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES['resume']['tmp_name']);
    if ($mime !== 'application/pdf') { echo 'Resume must be a PDF'; exit; }
    $tmp = $_FILES['resume']['tmp_name'];
    $fn = basename($_FILES['resume']['name']);
    $safe = preg_replace('/[^a-zA-Z0-9._-]/', '_', $fn);
    $dir = __DIR__ . '/uploads';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $dest = $dir . '/' . time() . '_' . $safe;
    if (move_uploaded_file($tmp, $dest)) {
        // store relative web path
        $resume_path = 'careers/uploads/' . basename($dest);
    }
}

$stmt = $pdo->prepare('INSERT INTO applications (job_id, name, email, phone, message, resume_path) VALUES (:job, :name, :email, :phone, :message, :resume)');
$stmt->execute([':job'=>$job_id, ':name'=>$name, ':email'=>$email, ':phone'=>$phone, ':message'=>$message, ':resume'=>$resume_path]);

// create a notification for admin
$note = $pdo->prepare('INSERT INTO notifications (type, message) VALUES (:t, :m)');
$note->execute([':t'=>'application', ':m'=>"New applicant for job #$job_id from $name"]);

// Send email: use PHPMailer if available and smtp enabled, otherwise mail()
$to = $config['from_email'];
$sub = "New application: job #$job_id";
$body = "Name: $name\nEmail: $email\nPhone: $phone\n\n$message\n";
if ($resume_path) $body .= "Resume: " . (isset($_SERVER['HTTP_HOST'])? (isset($_SERVER['HTTPS'])? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . '/' : '') . $resume_path . "\n";

$sent = false;
if (!empty($config['smtp']['enabled']) && class_exists('PHPMailer\PHPMailer\PHPMailer')) {
    // use PHPMailer (assumes composer autoload in vendor/autoload.php)
    try {
        if (file_exists(__DIR__ . '/../vendor/autoload.php')) require_once __DIR__ . '/../vendor/autoload.php';
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $config['smtp']['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $config['smtp']['username'];
        $mail->Password = $config['smtp']['password'];
        $mail->SMTPSecure = $config['smtp']['secure'];
        $mail->Port = $config['smtp']['port'];
        $mail->setFrom($config['from_email'], $config['smtp']['from_name'] ?? 'Kryscon Careers');
        $mail->addAddress($to);
        $mail->Subject = $sub;
        $mail->Body = $body;
        $mail->addReplyTo($email);
        if ($resume_path && file_exists(__DIR__ . '/' . basename($resume_path))) {
            $mail->addAttachment(__DIR__ . '/' . basename($resume_path));
        }
        $mail->send();
        $sent = true;
    } catch (Exception $e) {
        // fallback to mail()
        $sent = false;
    }
}
if (!$sent) {
    @mail($to, $sub, $body, "From: $email\r\nReply-To: $email");
}

header('Location: job.php?id=' . $job_id . '&applied=1');
exit;
