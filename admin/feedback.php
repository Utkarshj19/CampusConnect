<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
$eventId = (int)($_GET['event'] ?? 0);
$events = db_all("SELECT id, title FROM events ORDER BY event_date DESC");
$sql = "SELECT f.rating, f.comments, f.created_at, s.full_name, s.roll_number, e.title FROM feedback f JOIN students s ON s.id = f.student_id JOIN events e ON e.id = f.event_id";
$types = '';
$params = [];
if ($eventId > 0) { $sql .= " WHERE e.id = ?"; $types = 'i'; $params = [$eventId]; }
$rows = db_all($sql . " ORDER BY f.created_at DESC", $types, $params);
$avg = $rows ? round(array_sum(array_column($rows, 'rating')) / count($rows), 1) : 0;
$layout = 'admin';
$pageTitle = 'Feedback';
require __DIR__ . '/../includes/header.php';
?>
<div class="welcome"><div><h1>Student Feedback</h1><p><?= count($rows) ?> response(s) &middot; average rating <?= $avg ?> / 5</p></div></div>
<section class="box">
<form class="filter-bar" method="get">
<select name="event" id="eventFilter"><option value="0">All Events</option>
<?php foreach ($events as $ev): ?><option value="<?= (int)$ev['id'] ?>" <?= $eventId === (int)$ev['id'] ? 'selected' : '' ?>><?= e($ev['title']) ?></option><?php endforeach; ?>
</select>
<button class="btn btn-primary" type="submit">Filter</button><a class="btn btn-outline" href="<?= BASE_URL ?>admin/feedback.php">Reset</a>
</form>
<?php if ($rows): ?>
<div class="table-wrap"><table class="table"><thead><tr><th>Event</th><th>Student</th><th>Rating</th><th>Comments</th><th>Submitted</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr><td><?= e($r['title']) ?></td><td><strong><?= e($r['full_name']) ?></strong><br><small><?= e($r['roll_number']) ?></small></td><td><span class="stars"><?= str_repeat('&#9733;', (int)$r['rating']) . str_repeat('&#9734;', 5 - (int)$r['rating']) ?></span></td><td><?= e($r['comments'] ?: '-') ?></td><td><?= fmt_date($r['created_at']) ?></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php else: ?><p class="empty">No feedback found.</p><?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
