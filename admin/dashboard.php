<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
$today = date('Y-m-d');
$totalStudents = db_val("SELECT COUNT(*) FROM students");
$totalEvents = db_val("SELECT COUNT(*) FROM events");
$totalRegs = db_val("SELECT COUNT(*) FROM registrations");
$upcomingCount = db_val("SELECT COUNT(*) FROM events WHERE event_date >= ? AND status = 'active'", 's', [$today]);
$upcoming = db_all(event_select() . " WHERE e.event_date >= ? AND e.status = 'active' ORDER BY e.event_date LIMIT 5", 's', [$today]);
$recent = db_all("SELECT s.full_name, s.roll_number, e.title, r.registered_at FROM registrations r JOIN students s ON s.id = r.student_id JOIN events e ON e.id = r.event_id ORDER BY r.registered_at DESC, r.id DESC LIMIT 6");
$layout = 'admin';
$pageTitle = 'Admin Dashboard';
require __DIR__ . '/../includes/header.php';
?>
<div class="welcome"><div><h1>Admin Dashboard</h1><p>Overview of CampusConnect.</p></div><a class="btn btn-primary" href="<?= BASE_URL ?>admin/add-event.php"><?= icon('plus', 16) ?> Add Event</a></div>
<div class="stat-grid">
<div class="stat-card"><span class="stat-icon"><?= icon('users', 22) ?></span><div><strong><?= (int)$totalStudents ?></strong><small>Total Students</small></div></div>
<div class="stat-card"><span class="stat-icon"><?= icon('calendar', 22) ?></span><div><strong><?= (int)$totalEvents ?></strong><small>Total Events</small></div></div>
<div class="stat-card"><span class="stat-icon"><?= icon('clipboard', 22) ?></span><div><strong><?= (int)$totalRegs ?></strong><small>Total Registrations</small></div></div>
<div class="stat-card"><span class="stat-icon"><?= icon('clock', 22) ?></span><div><strong><?= (int)$upcomingCount ?></strong><small>Upcoming Events</small></div></div>
</div>
<div class="quick-actions">
<a class="btn btn-primary" href="<?= BASE_URL ?>admin/add-event.php">Add Event</a>
<a class="btn btn-outline" href="<?= BASE_URL ?>admin/categories.php">Manage Categories</a>
<a class="btn btn-outline" href="<?= BASE_URL ?>admin/students.php">View Students</a>
<a class="btn btn-outline" href="<?= BASE_URL ?>admin/registrations.php">View Registrations</a>
<a class="btn btn-outline" href="<?= BASE_URL ?>admin/feedback.php">View Feedback</a>
</div>
<div class="two-col">
<section class="box"><h2>Upcoming Events</h2>
<?php if ($upcoming): ?>
<ul class="list"><?php foreach ($upcoming as $e): ?>
<li><div><strong><?= e($e['title']) ?></strong><small><?= fmt_date($e['event_date']) ?> &middot; <?= e($e['venue']) ?></small></div><span class="badge badge-cat"><?= (int)$e['registered'] ?> / <?= (int)$e['max_participants'] ?></span></li>
<?php endforeach; ?></ul>
<?php else: ?><p class="empty">No upcoming events.</p><?php endif; ?>
</section>
<section class="box"><h2>Recent Registrations</h2>
<?php if ($recent): ?>
<ul class="timeline"><?php foreach ($recent as $r): ?>
<li><span class="dot"></span><div><strong><?= e($r['full_name']) ?></strong> registered for <?= e($r['title']) ?><small><?= e($r['roll_number']) ?> &middot; <?= date('d M Y, h:i A', strtotime($r['registered_at'])) ?></small></div></li>
<?php endforeach; ?></ul>
<?php else: ?><p class="empty">No registrations yet.</p><?php endif; ?>
</section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
