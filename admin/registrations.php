<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
$eventId = (int)($_GET['event'] ?? 0);
$events = db_all("SELECT id, title FROM events ORDER BY event_date DESC");
$sql = "SELECT s.full_name, s.roll_number, s.email, s.department, e.title, e.event_date, r.registered_at FROM registrations r JOIN students s ON s.id = r.student_id JOIN events e ON e.id = r.event_id";
$types = '';
$params = [];
if ($eventId > 0) { $sql .= " WHERE e.id = ?"; $types = 'i'; $params = [$eventId]; }
$rows = db_all($sql . " ORDER BY e.event_date DESC, r.registered_at DESC", $types, $params);
$report = db_all(event_select() . " ORDER BY e.event_date DESC");
$layout = 'admin';
$pageTitle = 'Registrations';
require __DIR__ . '/../includes/header.php';
?>
<div class="welcome"><div><h1>Event Registrations</h1><p><?= count($rows) ?> registration(s) shown.</p></div></div>
<section class="box">
<form class="filter-bar" method="get">
<select name="event" id="eventFilter"><option value="0">All Events</option>
<?php foreach ($events as $ev): ?><option value="<?= (int)$ev['id'] ?>" <?= $eventId === (int)$ev['id'] ? 'selected' : '' ?>><?= e($ev['title']) ?></option><?php endforeach; ?>
</select>
<button class="btn btn-primary" type="submit">Filter</button><a class="btn btn-outline" href="<?= BASE_URL ?>admin/registrations.php">Reset</a>
</form>
<?php if ($rows): ?>
<div class="table-wrap"><table class="table"><thead><tr><th>Student</th><th>Roll Number</th><th>Email</th><th>Department</th><th>Event</th><th>Event Date</th><th>Registered On</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr><td><strong><?= e($r['full_name']) ?></strong></td><td><?= e($r['roll_number']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['department']) ?></td><td><?= e($r['title']) ?></td><td><?= fmt_date($r['event_date']) ?></td><td><?= date('d M Y, h:i A', strtotime($r['registered_at'])) ?></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php else: ?><p class="empty">No registrations found.</p><?php endif; ?>
</section>
<section class="box"><h2>Registration Report</h2>
<div class="table-wrap"><table class="table"><thead><tr><th>Event</th><th>Date</th><th>Registered</th><th>Capacity</th><th>Seats Left</th><th>Filled</th></tr></thead><tbody>
<?php foreach ($report as $e): $pct = $e['max_participants'] > 0 ? round($e['registered'] * 100 / $e['max_participants']) : 0; ?>
<tr><td><a href="<?= BASE_URL ?>admin/registrations.php?event=<?= (int)$e['id'] ?>"><?= e($e['title']) ?></a></td><td><?= fmt_date($e['event_date']) ?></td><td><?= (int)$e['registered'] ?></td><td><?= (int)$e['max_participants'] ?></td><td><?= max(0, $e['max_participants'] - $e['registered']) ?></td><td><div class="bar"><span style="width:<?= min(100, (int)$pct) ?>%"></span></div><small><?= (int)$pct ?>%</small></td></tr>
<?php endforeach; ?>
</tbody></table></div>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
