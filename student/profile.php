<?php
require_once __DIR__ . '/../includes/auth.php';
$sid = require_student();
$s = db_one("SELECT * FROM students WHERE id = ?", 'i', [$sid]);
$layout = 'student';
$pageTitle = 'My Profile';
require __DIR__ . '/../includes/header.php';
?>
<div class="welcome"><div><h1>My Profile</h1><p>Your account details.</p></div>
<div class="btn-group"><a class="btn btn-primary" href="<?= BASE_URL ?>student/edit-profile.php">Edit Profile</a><a class="btn btn-outline" href="<?= BASE_URL ?>student/change-password.php">Change Password</a></div></div>
<section class="box profile-box">
<span class="avatar avatar-lg"><?= e(strtoupper(substr($s['full_name'], 0, 1))) ?></span>
<dl class="details">
<div><dt>Full Name</dt><dd><?= e($s['full_name']) ?></dd></div>
<div><dt>Roll Number</dt><dd><?= e($s['roll_number']) ?></dd></div>
<div><dt>Email</dt><dd><?= e($s['email']) ?></dd></div>
<div><dt>Phone</dt><dd><?= e($s['phone']) ?></dd></div>
<div><dt>Department</dt><dd><?= e($s['department']) ?></dd></div>
<div><dt>Semester</dt><dd><?= (int)$s['semester'] ?></dd></div>
<div><dt>Account Status</dt><dd><?= e(ucfirst($s['status'])) ?></dd></div>
<div><dt>Member Since</dt><dd><?= fmt_date($s['created_at']) ?></dd></div>
</dl>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
