<?php
require_once __DIR__ . '/includes/functions.php';
$id = (int)($_GET['id'] ?? 0);
$e = db_one(event_select() . " WHERE e.id = ? AND e.status = 'active'", 'i', [$id]);
if (!$e) {
    flash_set('error', 'That event could not be found.');
    redirect('events.php');
}
[$label, $cls] = reg_status($e);
$left = max(0, $e['max_participants'] - $e['registered']);
$alreadyRegistered = false;
if (!empty($_SESSION['student_id'])) {
    $alreadyRegistered = (bool)db_one("SELECT id FROM registrations WHERE student_id = ? AND event_id = ?", 'ii', [$_SESSION['student_id'], $id]);
}
$pageTitle = $e['title'];
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner"><div class="container"><a class="back-link" href="<?= BASE_URL ?>events.php">&larr; Back to events</a><h1><?= e($e['title']) ?></h1><p><span class="badge badge-cat"><?= e($e['category_name']) ?></span> <span class="pill pill-<?= $cls ?>"><?= $label ?></span></p></div></section>
<section class="section"><div class="container detail-layout">
<div class="detail-main">
<img class="detail-img" src="<?= e(event_image($e)) ?>" alt="<?= e($e['title']) ?>">
<h2>About this event</h2>
<p class="pre"><?= e($e['description']) ?></p>
</div>
<aside class="detail-side">
<h3>Event Information</h3>
<ul class="info-list">
<li><?= icon('calendar') ?><div><small>Date</small><strong><?= fmt_date($e['event_date']) ?></strong></div></li>
<li><?= icon('clock') ?><div><small>Time</small><strong><?= fmt_time($e['start_time']) ?> - <?= fmt_time($e['end_time']) ?></strong></div></li>
<li><?= icon('pin') ?><div><small>Venue</small><strong><?= e($e['venue']) ?></strong></div></li>
<li><?= icon('tag') ?><div><small>Category</small><strong><?= e($e['category_name']) ?></strong></div></li>
<li><?= icon('users') ?><div><small>Maximum Participants</small><strong><?= (int)$e['max_participants'] ?></strong></div></li>
<li><?= icon('check') ?><div><small>Available Seats</small><strong><?= $left ?></strong></div></li>
<li><?= icon('clock') ?><div><small>Registration Deadline</small><strong><?= fmt_date($e['registration_deadline']) ?></strong></div></li>
<li><?= icon('shield') ?><div><small>Registration Status</small><strong><?= $label ?></strong></div></li>
</ul>
<?php if ($alreadyRegistered): ?>
<div class="alert alert-success">You are registered for this event.</div>
<a class="btn btn-outline btn-block" href="<?= BASE_URL ?>student/my-registrations.php">View My Registrations</a>
<?php elseif ($cls !== 'open'): ?>
<button class="btn btn-block" disabled>Registration <?= $label ?></button>
<?php elseif (empty($_SESSION['student_id'])): ?>
<a class="btn btn-primary btn-block" href="<?= BASE_URL ?>auth/login.php">Login to Register</a>
<?php else: ?>
<form method="post" action="<?= BASE_URL ?>student/register-event.php"><?= csrf_field() ?><input type="hidden" name="event_id" value="<?= (int)$e['id'] ?>"><button class="btn btn-primary btn-block" type="submit">Register Now</button></form>
<?php endif; ?>
</aside>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
