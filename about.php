<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'About Us';
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner"><div class="container"><h1>About CampusConnect</h1><p>One platform for college events and student activities.</p></div></section>
<section class="section"><div class="container about-split">
<div>
<h2>Why CampusConnect?</h2>
<p>Many colleges still share event information through notice boards, messaging groups and word of mouth, and collect registrations on paper. This leads to missed events, repeated names and extra work for organisers.</p>
<p>CampusConnect solves this by storing event details, registrations and feedback in one MySQL database that students and administrators can access through a web browser.</p>
</div>
<div class="about-box"><?= icon('calendar', 48) ?><h3>Our Mission</h3><p>Make every college event easy to find, easy to join and easy to manage.</p></div>
</div></section>
<section class="section section-alt"><div class="container">
<div class="section-head"><h2>What You Can Do</h2></div>
<div class="grid grid-3">
<div class="feature"><span class="cat-icon"><?= icon('user', 22) ?></span><h3>For Students</h3><p>Create an account, explore events, register, cancel and submit feedback after attending.</p></div>
<div class="feature"><span class="cat-icon"><?= icon('grid', 22) ?></span><h3>For Administrators</h3><p>Create, edit and delete events and categories, manage students and review registrations.</p></div>
<div class="feature"><span class="cat-icon"><?= icon('lock', 22) ?></span><h3>Safe and Reliable</h3><p>Passwords are hashed, forms are validated on the server and the admin panel is protected.</p></div>
</div></div></section>
<section class="section"><div class="container">
<div class="section-head"><h2>Project Team</h2><p>MCA Web Technology Minor Project</p></div>
<div class="grid grid-4">
<?php foreach ([['Ujval Verma', '992510170012', 'Frontend and Public Website'], ['Utkarsh Jaiswal', '992510170018', 'Student Management'], ['Kartik Kumar', '992510170028', 'Admin and Event Management'], ['Md. Fahad', '992510170029', 'Registration and Feedback']] as $m): ?>
<div class="team-card"><span class="avatar avatar-lg"><?= e(substr($m[0], 0, 1)) ?></span><h3><?= e($m[0]) ?></h3><small><?= e($m[1]) ?></small><p><?= e($m[2]) ?></p></div>
<?php endforeach; ?>
</div></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
