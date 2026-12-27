<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/event-form.php';
require_admin();
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$ev = db_one("SELECT e.*, (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id) AS registered FROM events e WHERE e.id = ?", 'i', [$id]);
if (!$ev) {
    flash_set('error', 'Event not found.');
    redirect('admin/events.php');
}
$errors = [];
$d = $ev;
$d['start_time'] = substr($ev['start_time'], 0, 5);
$d['end_time'] = substr($ev['end_time'], 0, 5);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $d = read_event_input();
    $errors = validate_event_input($d, false, (int)$ev['registered']);
    $image = $ev['image'];
    if (!$errors) {
        $err = '';
        $new = upload_image($_FILES['image'] ?? null, $err);
        if ($new === null) $errors[] = $err;
        elseif ($new !== '') $image = $new;
    }
    if (!$errors) {
        db_run("UPDATE events SET category_id = ?, title = ?, description = ?, event_date = ?, start_time = ?, end_time = ?, venue = ?, max_participants = ?, registration_deadline = ?, image = ?, status = ?, is_featured = ? WHERE id = ?", 'issssssisssii',
            [(int)$d['category_id'], $d['title'], $d['description'], $d['event_date'], $d['start_time'], $d['end_time'], $d['venue'], (int)$d['max_participants'], $d['registration_deadline'], $image, $d['status'], $d['is_featured'], $id]);
        if ($image !== $ev['image'] && $ev['image'] !== '' && is_file(ROOT_PATH . '/uploads/' . $ev['image'])) unlink(ROOT_PATH . '/uploads/' . $ev['image']);
        flash_set('success', 'Event "' . $d['title'] . '" was updated successfully.');
        redirect('admin/events.php');
    }
}
$layout = 'admin';
$pageTitle = 'Edit Event';
require __DIR__ . '/../includes/header.php';
?>
<div class="welcome"><div><h1>Edit Event</h1><p><?= (int)$ev['registered'] ?> student(s) have registered for this event.</p></div></div>
<section class="box form-box">
<?php show_errors($errors); event_form($d, BASE_URL . 'admin/edit-event.php?id=' . $id, 'Save Changes', $ev['image']); ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
