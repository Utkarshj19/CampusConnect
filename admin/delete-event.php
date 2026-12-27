<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
require_post();
$id = (int)($_POST['id'] ?? 0);
$ev = db_one("SELECT title, image, (SELECT COUNT(*) FROM registrations r WHERE r.event_id = events.id) AS registered FROM events WHERE id = ?", 'i', [$id]);
if (!$ev) {
    flash_set('error', 'Event not found.');
} else {
    db_run("DELETE FROM events WHERE id = ?", 'i', [$id]);
    if ($ev['image'] !== '' && is_file(ROOT_PATH . '/uploads/' . $ev['image'])) unlink(ROOT_PATH . '/uploads/' . $ev['image']);
    $extra = $ev['registered'] > 0 ? ' Its ' . (int)$ev['registered'] . ' registration(s) and related feedback were also removed.' : '';
    flash_set('success', 'Event "' . $ev['title'] . '" was deleted.' . $extra);
}
redirect('admin/events.php');
