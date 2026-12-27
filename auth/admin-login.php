<?php
require_once __DIR__ . '/../includes/functions.php';
if (!empty($_SESSION['admin_id'])) redirect('admin/dashboard.php');
$errors = [];
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($email === '' || $password === '') {
        $errors[] = 'Email and password are required.';
    } else {
        $a = db_one("SELECT * FROM admins WHERE email = ?", 's', [$email]);
        if (!$a || !password_verify($password, $a['password'])) {
            $errors[] = 'Invalid administrator credentials.';
        } else {
            session_regenerate_id(true);
            unset($_SESSION['student_id'], $_SESSION['student_name']);
            $_SESSION['admin_id'] = (int)$a['id'];
            $_SESSION['admin_name'] = $a['name'];
            flash_set('success', 'Welcome, ' . $a['name'] . '.');
            redirect('admin/dashboard.php');
        }
    }
}
$layout = 'auth';
$pageTitle = 'Admin Login';
require __DIR__ . '/../includes/header.php';
?>
<div class="auth-page">
<div class="auth-side"><a class="brand brand-light" href="<?= BASE_URL ?>index.php"><span class="brand-mark">CC</span>CampusConnect</a><h2>Administrator Panel</h2><p>Manage events, categories, students, registrations and feedback.</p></div>
<div class="auth-main">
<div class="auth-card">
<h1>Admin Login</h1>
<?php include __DIR__ . '/../includes/flash-message.php'; show_errors($errors); ?>
<form method="post" id="loginForm" data-form="login" novalidate>
<?= csrf_field() ?>
<?php input_field('Admin Email', 'email', 'email', $email); ?>
<?php input_field('Password', 'password', 'password'); ?>
<button class="btn btn-primary btn-block" type="submit">Login</button>
</form>
<p class="auth-switch"><a href="<?= BASE_URL ?>auth/login.php">Student login</a></p>
</div></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
