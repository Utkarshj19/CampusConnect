<?php
require_once __DIR__ . '/functions.php';

function require_student() {
    if (empty($_SESSION['student_id'])) {
        flash_set('error', 'Please log in to continue.');
        redirect('auth/login.php');
    }
    $s = db_one("SELECT id, status FROM students WHERE id = ?", 'i', [$_SESSION['student_id']]);
    if (!$s || $s['status'] !== 'active') {
        unset($_SESSION['student_id'], $_SESSION['student_name']);
        flash_set('error', 'Your account is not available. Please contact the administrator.');
        redirect('auth/login.php');
    }
    return $s['id'];
}
function require_admin() {
    if (empty($_SESSION['admin_id'])) {
        flash_set('error', 'Please log in as administrator.');
        redirect('auth/admin-login.php');
    }
    return $_SESSION['admin_id'];
}
function require_post() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        die('This action must be submitted from a form.');
    }
    csrf_verify();
}
