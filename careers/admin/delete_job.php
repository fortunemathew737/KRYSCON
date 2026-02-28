<?php
session_start();
require __DIR__ . '/_helpers.php';
require __DIR__ . '/../db.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: dashboard.php'); exit; }
csrf_check();
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id) {
    $stmt = $pdo->prepare('DELETE FROM jobs WHERE id = :id');
    $stmt->execute([':id'=>$id]);
}
header('Location: dashboard.php');
exit;
