<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/event-form.php';
require_admin();
$errors = [];
$d = ['category_id' => '', 'title' => '', 'description' => '', 'event_date' => '', 'start_time' => '', 'end_time' => '', 'venue' => '', 'max_participants' => '', 'registration_deadline' => '', 'status' => 'active', 'is_featured' => 0];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $d = read_event_input();
    $errors = validate_event_input($d, true);
    $image = '';
    if (!$errors) {
        $err = '';
        $image = upload_image($_FILES['image'] ?? null, $err);
        if ($image === null) $errors[] = $err;
    }
    if (!$errors) {
        db_run("INSERT INTO events (category_id, title, description, event_date, start_time, end_time, venue, max_participants, registration_deadline, image, status, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", 'issssssisssi',
            [(int)$d['category_id'], $d['title'], $d['description'], $d['event_date'], $d['start_time'], $d['end_time'], $d['venue'], (int)$d['max_participants'], $d['registration_deadline'], $image, $d['status'], $d['is_featured']]);
        flash_set('success', 'Event "' . $d['title'] . '" was added successfully.');
        redirect('admin/events.php');
    }
}
$layout = 'admin';
$pageTitle = 'Add Event';
require __DIR__ . '/../includes/header.php';
?>
<div class="welcome"><div><h1>Add New Event</h1><p>Fill in the details to publish a new event.</p></div></div>
<section class="box form-box">
<?php show_errors($errors); event_form($d, BASE_URL . 'admin/add-event.php', 'Add Event'); ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
