<?php
require_once __DIR__ . '/../includes/auth.php';
$sid = require_student();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $s = db_one("SELECT password FROM students WHERE id = ?", 'i', [$sid]);
    if (!password_verify($current, $s['password'])) $errors[] = 'Current password is incorrect.';
    if (!valid_password($new)) $errors[] = 'New password must be at least 8 characters with an uppercase letter, a lowercase letter and a digit.';
    if ($new !== $confirm) $errors[] = 'New password and confirm password do not match.';
    if (!$errors && $current === $new) $errors[] = 'New password must be different from the current password.';
    if (!$errors) {
        db_run("UPDATE students SET password = ? WHERE id = ?", 'si', [password_hash($new, PASSWORD_DEFAULT), $sid]);
        session_regenerate_id(true);
        flash_set('success', 'Password changed successfully.');
        redirect('student/profile.php');
    }
}
$layout = 'student';
$pageTitle = 'Change Password';
require __DIR__ . '/../includes/header.php';
?>
<div class="welcome"><div><h1>Change Password</h1><p>Choose a strong password you do not use elsewhere.</p></div></div>
<section class="box form-box narrow-box">
<?php show_errors($errors); ?>
<form method="post" data-form="password" novalidate>
<?= csrf_field() ?>
<?php input_field('Current Password', 'current_password', 'password'); ?>
<?php input_field('New Password', 'new_password', 'password'); ?>
<?php input_field('Confirm New Password', 'confirm_password', 'password'); ?>
<button class="btn btn-primary" type="submit">Update Password</button>
</form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
