<?php
require_once __DIR__ . '/../includes/auth.php';
$sid = require_student();
$today = date('Y-m-d');
$totalReg = db_val("SELECT COUNT(*) FROM registrations WHERE student_id = ?", 'i', [$sid]);
$upcomingReg = db_all(event_select() . " JOIN registrations r ON r.event_id = e.id WHERE r.student_id = ? AND e.event_date >= ? ORDER BY e.event_date LIMIT 5", 'is', [$sid, $today]);
$upcomingCount = db_val("SELECT COUNT(*) FROM registrations r JOIN events e ON e.id = r.event_id WHERE r.student_id = ? AND e.event_date >= ?", 'is', [$sid, $today]);
$feedbackCount = db_val("SELECT COUNT(*) FROM feedback WHERE student_id = ?", 'i', [$sid]);
$openEvents = db_val("SELECT COUNT(*) FROM events WHERE status = 'active' AND event_date >= ? AND registration_deadline >= ?", 'ss', [$today, $today]);
$activity = db_all("(SELECT 'Registered for' AS action, e.title, r.registered_at AS happened FROM registrations r JOIN events e ON e.id = r.event_id WHERE r.student_id = ?) UNION ALL (SELECT 'Submitted feedback for', e.title, f.created_at FROM feedback f JOIN events e ON e.id = f.event_id WHERE f.student_id = ?) ORDER BY happened DESC LIMIT 5", 'ii', [$sid, $sid]);
$layout = 'student';
$pageTitle = 'Student Dashboard';
require __DIR__ . '/../includes/header.php';
?>
<div class="welcome"><div><h1>Welcome, <?= e($_SESSION['student_name']) ?></h1><p>Here is a quick look at your campus activity.</p></div><a class="btn btn-primary" href="<?= BASE_URL ?>events.php">Browse Events</a></div>
<div class="stat-grid">
<div class="stat-card"><span class="stat-icon"><?= icon('clipboard', 22) ?></span><div><strong><?= (int)$totalReg ?></strong><small>Total Registrations</small></div></div>
<div class="stat-card"><span class="stat-icon"><?= icon('calendar', 22) ?></span><div><strong><?= (int)$upcomingCount ?></strong><small>Upcoming Registered</small></div></div>
<div class="stat-card"><span class="stat-icon"><?= icon('star', 22) ?></span><div><strong><?= (int)$feedbackCount ?></strong><small>Feedback Given</small></div></div>
<div class="stat-card"><span class="stat-icon"><?= icon('users', 22) ?></span><div><strong><?= (int)$openEvents ?></strong><small>Events Open Now</small></div></div>
</div>
<div class="quick-actions">
<a class="btn btn-primary" href="<?= BASE_URL ?>events.php"><?= icon('search', 16) ?> Find Events</a>
<a class="btn btn-outline" href="<?= BASE_URL ?>student/my-registrations.php"><?= icon('clipboard', 16) ?> My Registrations</a>
<a class="btn btn-outline" href="<?= BASE_URL ?>student/feedback.php"><?= icon('star', 16) ?> Give Feedback</a>
<a class="btn btn-outline" href="<?= BASE_URL ?>student/edit-profile.php"><?= icon('edit', 16) ?> Edit Profile</a>
</div>
<div class="two-col">
<section class="box"><h2>Your Upcoming Events</h2>
<?php if ($upcomingReg): ?>
<ul class="list">
<?php foreach ($upcomingReg as $e): ?>
<li><div><strong><a href="<?= BASE_URL ?>event-details.php?id=<?= (int)$e['id'] ?>"><?= e($e['title']) ?></a></strong><small><?= fmt_date($e['event_date']) ?> &middot; <?= e($e['venue']) ?></small></div><span class="badge badge-cat"><?= e($e['category_name']) ?></span></li>
<?php endforeach; ?>
</ul>
<?php else: ?><p class="empty">You have no upcoming registrations.</p><?php endif; ?>
</section>
<section class="box"><h2>Recent Activity</h2>
<?php if ($activity): ?>
<ul class="timeline">
<?php foreach ($activity as $a): ?>
<li><span class="dot"></span><div><strong><?= e($a['action']) ?></strong> <?= e($a['title']) ?><small><?= date('d M Y, h:i A', strtotime($a['happened'])) ?></small></div></li>
<?php endforeach; ?>
</ul>
<?php else: ?><p class="empty">No activity yet. Register for an event to get started.</p><?php endif; ?>
</section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
