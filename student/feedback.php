<?php
require_once __DIR__ . '/../includes/auth.php';
$sid = require_student();
$today = date('Y-m-d');
$errors = [];
$selected = (int)($_GET['event'] ?? 0);
$comments = '';
$rating = 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $selected = (int)($_POST['event_id'] ?? 0);
    $rating = (int)($_POST['rating'] ?? 0);
    $comments = trim($_POST['comments'] ?? '');
    $ok = db_one("SELECT e.id FROM registrations r JOIN events e ON e.id = r.event_id WHERE r.student_id = ? AND e.id = ? AND e.event_date < ?", 'iis', [$sid, $selected, $today]);
    if (!$ok) $errors[] = 'You can give feedback only for past events you registered for.';
    if ($rating < 1 || $rating > 5) $errors[] = 'Please select a rating from 1 to 5.';
    if (strlen($comments) > 500) $errors[] = 'Comments must be 500 characters or fewer.';
    if (!$errors && db_one("SELECT id FROM feedback WHERE student_id = ? AND event_id = ?", 'ii', [$sid, $selected])) $errors[] = 'You have already submitted feedback for this event.';
    if (!$errors) {
        db_run("INSERT INTO feedback (student_id, event_id, rating, comments) VALUES (?, ?, ?, ?)", 'iiis', [$sid, $selected, $rating, $comments]);
        flash_set('success', 'Thank you! Your feedback has been submitted.');
        redirect('student/feedback.php');
    }
}
$eligible = db_all("SELECT e.id, e.title, e.event_date FROM registrations r JOIN events e ON e.id = r.event_id WHERE r.student_id = ? AND e.event_date < ? AND NOT EXISTS (SELECT 1 FROM feedback f WHERE f.student_id = r.student_id AND f.event_id = e.id) ORDER BY e.event_date DESC", 'is', [$sid, $today]);
$given = db_all("SELECT f.rating, f.comments, f.created_at, e.title FROM feedback f JOIN events e ON e.id = f.event_id WHERE f.student_id = ? ORDER BY f.created_at DESC", 'i', [$sid]);
$layout = 'student';
$pageTitle = 'Feedback';
require __DIR__ . '/../includes/header.php';
?>
<div class="welcome"><div><h1>Event Feedback</h1><p>Tell us about the events you attended.</p></div></div>
<div class="two-col">
<section class="box"><h2>Submit Feedback</h2>
<?php show_errors($errors); ?>
<?php if ($eligible): ?>
<form method="post" data-form="feedback" novalidate>
<?= csrf_field() ?>
<div class="form-group"><label for="event_id">Event</label><select name="event_id" id="event_id">
<option value="">Select event</option>
<?php foreach ($eligible as $ev): ?><option value="<?= (int)$ev['id'] ?>" <?= $selected === (int)$ev['id'] ? 'selected' : '' ?>><?= e($ev['title']) ?> (<?= fmt_date($ev['event_date']) ?>)</option><?php endforeach; ?>
</select><small class="field-error"></small></div>
<div class="form-group"><label>Rating</label>
<div class="rating" id="rating"><?php for ($i = 1; $i <= 5; $i++): ?><button type="button" class="star" data-value="<?= $i ?>" aria-label="<?= $i ?> star">&#9733;</button><?php endfor; ?></div>
<input type="hidden" name="rating" id="ratingValue" value="<?= $rating ?>"><small class="field-error"></small></div>
<div class="form-group"><label for="comments">Comments</label><textarea name="comments" id="comments" rows="4" maxlength="500"><?= e($comments) ?></textarea><small class="counter" id="commentsCount">0 / 500</small></div>
<button class="btn btn-primary" type="submit">Submit Feedback</button>
</form>
<?php else: ?><p class="empty">No events are waiting for your feedback. Feedback opens after an event you registered for has ended.</p><?php endif; ?>
</section>
<section class="box"><h2>My Submitted Feedback</h2>
<?php if ($given): ?>
<ul class="list">
<?php foreach ($given as $g): ?>
<li><div><strong><?= e($g['title']) ?></strong><span class="stars"><?= str_repeat('&#9733;', (int)$g['rating']) . str_repeat('&#9734;', 5 - (int)$g['rating']) ?></span><small><?= e($g['comments'] ?: 'No comments') ?> &middot; <?= fmt_date($g['created_at']) ?></small></div></li>
<?php endforeach; ?>
</ul>
<?php else: ?><p class="empty">You have not submitted any feedback yet.</p><?php endif; ?>
</section>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
