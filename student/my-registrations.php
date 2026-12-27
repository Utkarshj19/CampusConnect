<?php
require_once __DIR__ . '/../includes/auth.php';
$sid = require_student();
$today = date('Y-m-d');
$rows = db_all("SELECT e.id, e.title, e.event_date, e.start_time, e.venue, c.name AS category_name, r.registered_at, (SELECT COUNT(*) FROM feedback f WHERE f.student_id = r.student_id AND f.event_id = e.id) AS has_feedback FROM registrations r JOIN events e ON e.id = r.event_id JOIN categories c ON c.id = e.category_id WHERE r.student_id = ? ORDER BY e.event_date DESC", 'i', [$sid]);
$upcoming = array_filter($rows, fn($r) => $r['event_date'] >= $today);
$past = array_filter($rows, fn($r) => $r['event_date'] < $today);
$layout = 'student';
$pageTitle = 'My Registrations';
require __DIR__ . '/../includes/header.php';
?>
<div class="welcome"><div><h1>My Registrations</h1><p>Events you have registered for.</p></div><a class="btn btn-primary" href="<?= BASE_URL ?>events.php">Register for More</a></div>
<section class="box"><h2>Upcoming Events (<?= count($upcoming) ?>)</h2>
<?php if ($upcoming): ?>
<div class="table-wrap"><table class="table"><thead><tr><th>Event</th><th>Category</th><th>Date and Time</th><th>Venue</th><th>Registered On</th><th>Action</th></tr></thead><tbody>
<?php foreach (array_reverse($upcoming) as $r): ?>
<tr><td><a href="<?= BASE_URL ?>event-details.php?id=<?= (int)$r['id'] ?>"><?= e($r['title']) ?></a></td><td><?= e($r['category_name']) ?></td><td><?= fmt_date($r['event_date']) ?>, <?= fmt_time($r['start_time']) ?></td><td><?= e($r['venue']) ?></td><td><?= fmt_date($r['registered_at']) ?></td>
<td><form method="post" action="<?= BASE_URL ?>student/cancel-registration.php" data-confirm="Cancel your registration for this event?"><?= csrf_field() ?><input type="hidden" name="event_id" value="<?= (int)$r['id'] ?>"><button class="btn btn-danger btn-sm" type="submit">Cancel</button></form></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php else: ?><p class="empty">No upcoming registrations.</p><?php endif; ?>
</section>
<section class="box"><h2>Past Events (<?= count($past) ?>)</h2>
<?php if ($past): ?>
<div class="table-wrap"><table class="table"><thead><tr><th>Event</th><th>Category</th><th>Date</th><th>Venue</th><th>Feedback</th></tr></thead><tbody>
<?php foreach ($past as $r): ?>
<tr><td><a href="<?= BASE_URL ?>event-details.php?id=<?= (int)$r['id'] ?>"><?= e($r['title']) ?></a></td><td><?= e($r['category_name']) ?></td><td><?= fmt_date($r['event_date']) ?></td><td><?= e($r['venue']) ?></td>
<td><?php if ($r['has_feedback']): ?><span class="pill pill-open">Submitted</span><?php else: ?><a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>student/feedback.php?event=<?= (int)$r['id'] ?>">Give Feedback</a><?php endif; ?></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php else: ?><p class="empty">No past events yet.</p><?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
