<?php
require_once __DIR__ . '/../includes/functions.php';
if (!empty($_SESSION['student_id'])) redirect('student/dashboard.php');
$errors = [];
$email = $_COOKIE['cc_email'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($email === '' || $password === '') {
        $errors[] = 'Email and password are required.';
    } else {
        $s = db_one("SELECT * FROM students WHERE email = ?", 's', [$email]);
        if (!$s || !password_verify($password, $s['password'])) {
            $errors[] = 'Invalid email or password.';
        } elseif ($s['status'] !== 'active') {
            $errors[] = 'Your account is deactivated. Please contact the administrator.';
        } else {
            session_regenerate_id(true);
            unset($_SESSION['admin_id'], $_SESSION['admin_name']);
            $_SESSION['student_id'] = (int)$s['id'];
            $_SESSION['student_name'] = $s['full_name'];
            if (!empty($_POST['remember'])) {
                setcookie('cc_email', $email, time() + 60 * 60 * 24 * 30, '/', '', false, true);
            } else {
                setcookie('cc_email', '', time() - 3600, '/');
            }
            flash_set('success', 'Welcome back, ' . $s['full_name'] . '!');
            redirect('student/dashboard.php');
        }
    }
}
$layout = 'auth';
$pageTitle = 'Student Login';
require __DIR__ . '/../includes/header.php';
?>
<div class="auth-page">
<div class="auth-side"><a class="brand brand-light" href="<?= BASE_URL ?>index.php"><span class="brand-mark">CC</span>CampusConnect</a><h2>Welcome back</h2><p>Log in to see your events, manage registrations and give feedback.</p></div>
<div class="auth-main">
<div class="auth-card">
<h1>Student Login</h1>
<?php include __DIR__ . '/../includes/flash-message.php'; show_errors($errors); ?>
<form method="post" id="loginForm" data-form="login" novalidate>
<?= csrf_field() ?>
<?php input_field('Email', 'email', 'email', $email); ?>
<?php input_field('Password', 'password', 'password'); ?>
<label class="check"><input type="checkbox" name="remember" value="1" <?= $email !== '' ? 'checked' : '' ?>> Remember my email</label>
<button class="btn btn-primary btn-block" type="submit">Login</button>
</form>
<p class="auth-switch">New student? <a href="<?= BASE_URL ?>auth/register.php">Create an account</a></p>
<p class="auth-switch"><a href="<?= BASE_URL ?>auth/admin-login.php">Administrator login</a></p>
</div></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
