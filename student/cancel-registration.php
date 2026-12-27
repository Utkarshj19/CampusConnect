<?php
require_once __DIR__ . '/../includes/auth.php';
$sid = require_student();
require_post();
$eid = (int)($_POST['event_id'] ?? 0);
$e = db_one("SELECT e.title, e.event_date FROM registrations r JOIN events e ON e.id = r.event_id WHERE r.student_id = ? AND r.event_id = ?", 'ii', [$sid, $eid]);
if (!$e) {
    flash_set('error', 'Registration not found.');
} elseif ($e['event_date'] < date('Y-m-d')) {
    flash_set('error', 'You cannot cancel registration for a past event.');
} else {
    db_run("DELETE FROM registrations WHERE student_id = ? AND event_id = ?", 'ii', [$sid, $eid]);
    flash_set('success', 'Your registration for ' . $e['title'] . ' has been cancelled.');
}
redirect('student/my-registrations.php');
