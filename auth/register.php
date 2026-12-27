<?php
require_once __DIR__ . '/../includes/functions.php';
if (!empty($_SESSION['student_id'])) redirect('student/dashboard.php');
$errors = [];
$old = ['full_name' => '', 'roll_number' => '', 'email' => '', 'phone' => '', 'department' => '', 'semester' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    foreach ($old as $k => $v) $old[$k] = trim($_POST[$k] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    if ($old['full_name'] === '' || strlen($old['full_name']) < 3 || strlen($old['full_name']) > 100) $errors[] = 'Full name must be 3 to 100 characters.';
    elseif (!preg_match("/^[A-Za-z .'-]+$/", $old['full_name'])) $errors[] = 'Full name can contain only letters and spaces.';
    if (!valid_roll($old['roll_number'])) $errors[] = 'Roll number must be 6 to 20 letters or digits.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || strlen($old['email']) > 120) $errors[] = 'Enter a valid email address.';
    if (!valid_phone($old['phone'])) $errors[] = 'Enter a valid 10 digit phone number.';
    if (!in_array($old['department'], departments())) $errors[] = 'Select a department.';
    if (!ctype_digit($old['semester']) || $old['semester'] < 1 || $old['semester'] > 8) $errors[] = 'Select a semester between 1 and 8.';
    if (!valid_password($password)) $errors[] = 'Password must be at least 8 characters with an uppercase letter, a lowercase letter and a digit.';
    if ($password !== $confirm) $errors[] = 'Password and confirm password do not match.';
    if (!$errors) {
        if (db_one("SELECT id FROM students WHERE email = ?", 's', [$old['email']])) $errors[] = 'This email is already registered.';
        if (db_one("SELECT id FROM students WHERE roll_number = ?", 's', [$old['roll_number']])) $errors[] = 'This roll number is already registered.';
    }
    if (!$errors) {
        db_run("INSERT INTO students (full_name, roll_number, email, phone, department, semester, password) VALUES (?, ?, ?, ?, ?, ?, ?)", 'sssssis',
            [$old['full_name'], $old['roll_number'], $old['email'], $old['phone'], $old['department'], (int)$old['semester'], password_hash($password, PASSWORD_DEFAULT)]);
        flash_set('success', 'Registration successful. You can now log in.');
        redirect('auth/login.php');
    }
}
$layout = 'auth';
$pageTitle = 'Student Registration';
require __DIR__ . '/../includes/header.php';
?>
<div class="auth-page">
<div class="auth-side"><a class="brand brand-light" href="<?= BASE_URL ?>index.php"><span class="brand-mark">CC</span>CampusConnect</a><h2>Join your campus community</h2><p>Create a student account to register for events and share feedback.</p></div>
<div class="auth-main">
<div class="auth-card auth-card-wide">
<h1>Create Student Account</h1>
<?php show_errors($errors); ?>
<form method="post" id="registerForm" data-form="register" novalidate>
<?= csrf_field() ?>
<div class="form-row">
<?php input_field('Full Name', 'full_name', 'text', $old['full_name'], 'maxlength="100"'); ?>
<?php input_field('Roll Number', 'roll_number', 'text', $old['roll_number'], 'maxlength="20"'); ?>
</div>
<div class="form-row">
<?php input_field('Email', 'email', 'email', $old['email'], 'maxlength="120"'); ?>
<?php input_field('Phone Number', 'phone', 'text', $old['phone'], 'maxlength="10"'); ?>
</div>
<div class="form-row">
<?php select_field('Department', 'department', array_combine(departments(), departments()), $old['department']); ?>
<?php select_field('Semester', 'semester', array_combine(range(1, 8), range(1, 8)), $old['semester']); ?>
</div>
<div class="form-row">
<?php input_field('Password', 'password', 'password'); ?>
<?php input_field('Confirm Password', 'confirm_password', 'password'); ?>
</div>
<p class="hint">Password needs 8+ characters with uppercase, lowercase and a digit.</p>
<button class="btn btn-primary btn-block" type="submit">Register</button>
</form>
<p class="auth-switch">Already have an account? <a href="<?= BASE_URL ?>auth/login.php">Login</a></p>
</div></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
