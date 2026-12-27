<?php
require_once __DIR__ . '/../includes/auth.php';
$sid = require_student();
require_post();
$eid = (int)($_POST['event_id'] ?? 0);
$today = date('Y-m-d');

function stop($msg, $eid) {
    global $conn;
    $conn->rollback();
    flash_set('error', $msg);
    redirect($eid > 0 ? 'event-details.php?id=' . $eid : 'events.php');
}

$conn->begin_transaction();
$e = db_one("SELECT id, title, status, event_date, registration_deadline, max_participants FROM events WHERE id = ? FOR UPDATE", 'i', [$eid]);
if (!$e || $e['status'] !== 'active') stop('This event is not available.', 0);
if ($e['event_date'] < $today) stop('You cannot register for a past event.', $eid);
if ($e['registration_deadline'] < $today) stop('The registration deadline for this event has passed.', $eid);
if (db_one("SELECT id FROM registrations WHERE student_id = ? AND event_id = ?", 'ii', [$sid, $eid])) stop('You are already registered for this event.', $eid);
$count = db_val("SELECT COUNT(*) FROM registrations WHERE event_id = ?", 'i', [$eid]);
if ($count >= $e['max_participants']) stop('Sorry, this event is full.', $eid);
db_run("INSERT INTO registrations (student_id, event_id) VALUES (?, ?)", 'ii', [$sid, $eid]);
$conn->commit();
flash_set('success', 'You are now registered for ' . $e['title'] . '.');
redirect('student/my-registrations.php');
