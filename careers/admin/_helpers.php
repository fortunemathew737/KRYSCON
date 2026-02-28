<?php
session_start();
// CSRF helpers and auth checks
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    $t = htmlspecialchars(csrf_token(), ENT_QUOTES);
    return "<input type=\"hidden\" name=\"csrf_token\" value=\"$t\">";
}

function csrf_check() {
    if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'])) {
        http_response_code(400);
        echo 'Invalid CSRF token';
        exit;
    }
}

function require_admin() {
    if (empty($_SESSION['admin'])) {
        header('Location: login.php'); exit;
    }
}
