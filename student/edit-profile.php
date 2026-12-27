<?php
require_once __DIR__ . '/../includes/auth.php';
$sid = require_student();
$s = db_one("SELECT * FROM students WHERE id = ?", 'i', [$sid]);
$errors = [];
$old = ['full_name' => $s['full_name'], 'phone' => $s['phone'], 'department' => $s['department'], 'semester' => (string)$s['semester']];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    foreach ($old as $k => $v) $old[$k] = trim($_POST[$k] ?? '');
    if (strlen($old['full_name']) < 3 || strlen($old['full_name']) > 100 || !preg_match("/^[A-Za-z .'-]+$/", $old['full_name'])) $errors[] = 'Full name must be 3 to 100 letters.';
    if (!valid_phone($old['phone'])) $errors[] = 'Enter a valid 10 digit phone number.';
    if (!in_array($old['department'], departments())) $errors[] = 'Select a department.';
    if (!ctype_digit($old['semester']) || $old['semester'] < 1 || $old['semester'] > 8) $errors[] = 'Select a semester between 1 and 8.';
    if (!$errors) {
        db_run("UPDATE students SET full_name = ?, phone = ?, department = ?, semester = ? WHERE id = ?", 'sssii', [$old['full_name'], $old['phone'], $old['department'], (int)$old['semester'], $sid]);
        $_SESSION['student_name'] = $old['full_name'];
        flash_set('success', 'Profile updated successfully.');
        redirect('student/profile.php');
    }
}
$layout = 'student';
$pageTitle = 'Edit Profile';
require __DIR__ . '/../includes/header.php';
?>
<div class="welcome"><div><h1>Edit Profile</h1><p>Roll number and email cannot be changed.</p></div></div>
<section class="box form-box">
<?php show_errors($errors); ?>
<form method="post" data-form="profile" novalidate>
<?= csrf_field() ?>
<div class="form-row">
<div class="form-group"><label>Roll Number</label><input type="text" value="<?= e($s['roll_number']) ?>" disabled></div>
<div class="form-group"><label>Email</label><input type="text" value="<?= e($s['email']) ?>" disabled></div>
</div>
<div class="form-row">
<?php input_field('Full Name', 'full_name', 'text', $old['full_name'], 'maxlength="100"'); ?>
<?php input_field('Phone Number', 'phone', 'text', $old['phone'], 'maxlength="10"'); ?>
</div>
<div class="form-row">
<?php select_field('Department', 'department', array_combine(departments(), departments()), $old['department']); ?>
<?php select_field('Semester', 'semester', array_combine(range(1, 8), range(1, 8)), $old['semester']); ?>
</div>
<div class="btn-group"><button class="btn btn-primary" type="submit">Save Changes</button><a class="btn btn-outline" href="<?= BASE_URL ?>student/profile.php">Cancel</a></div>
</form>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
