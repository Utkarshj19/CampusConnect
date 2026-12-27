<?php
function read_event_input() {
    $d = [];
    foreach (['category_id', 'title', 'description', 'event_date', 'start_time', 'end_time', 'venue', 'max_participants', 'registration_deadline', 'status'] as $k) {
        $d[$k] = trim((string)($_POST[$k] ?? ''));
    }
    $d['is_featured'] = !empty($_POST['is_featured']) ? 1 : 0;
    return $d;
}
function valid_ymd($s) {
    $dt = DateTime::createFromFormat('Y-m-d', $s);
    return $dt && $dt->format('Y-m-d') === $s;
}
function valid_hm($s) { return preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9](:[0-5][0-9])?$/', $s) === 1; }
function validate_event_input($d, $isNew, $minSeats = 0) {
    $errors = [];
    if (strlen($d['title']) < 3 || strlen($d['title']) > 150) $errors[] = 'Event title must be 3 to 150 characters.';
    if (strlen($d['description']) < 10) $errors[] = 'Description must be at least 10 characters.';
    if (!db_one("SELECT id FROM categories WHERE id = ?", 'i', [(int)$d['category_id']])) $errors[] = 'Select a valid category.';
    if (!valid_ymd($d['event_date'])) $errors[] = 'Enter a valid event date.';
    elseif ($isNew && $d['event_date'] < date('Y-m-d')) $errors[] = 'Event date cannot be in the past.';
    if (!valid_hm($d['start_time']) || !valid_hm($d['end_time'])) $errors[] = 'Enter valid start and end times.';
    elseif (strtotime($d['end_time']) <= strtotime($d['start_time'])) $errors[] = 'End time must be after start time.';
    if (strlen($d['venue']) < 2 || strlen($d['venue']) > 150) $errors[] = 'Venue must be 2 to 150 characters.';
    if (!ctype_digit($d['max_participants']) || $d['max_participants'] < 1 || $d['max_participants'] > 10000) $errors[] = 'Maximum participants must be between 1 and 10000.';
    elseif ($d['max_participants'] < $minSeats) $errors[] = 'Maximum participants cannot be less than the current registrations (' . $minSeats . ').';
    if (!valid_ymd($d['registration_deadline'])) $errors[] = 'Enter a valid registration deadline.';
    elseif (valid_ymd($d['event_date']) && $d['registration_deadline'] > $d['event_date']) $errors[] = 'Registration deadline cannot be after the event date.';
    if (!in_array($d['status'], ['active', 'inactive'])) $errors[] = 'Select a valid status.';
    return $errors;
}
function event_form($d, $action, $button, $currentImage = '') {
    $cats = db_all("SELECT id, name FROM categories ORDER BY name");
    $opts = [];
    foreach ($cats as $c) $opts[$c['id']] = $c['name'];
    echo '<form method="post" action="' . e($action) . '" enctype="multipart/form-data" data-form="event" novalidate>' . csrf_field();
    echo '<div class="form-row">';
    input_field('Event Title', 'title', 'text', $d['title'], 'maxlength="150"');
    select_field('Category', 'category_id', $opts, $d['category_id']);
    echo '</div><div class="form-group"><label for="description">Description</label><textarea name="description" id="description" rows="5">' . e($d['description']) . '</textarea><small class="field-error"></small></div>';
    echo '<div class="form-row three">';
    input_field('Event Date', 'event_date', 'date', $d['event_date']);
    input_field('Start Time', 'start_time', 'time', $d['start_time']);
    input_field('End Time', 'end_time', 'time', $d['end_time']);
    echo '</div><div class="form-row three">';
    input_field('Venue', 'venue', 'text', $d['venue'], 'maxlength="150"');
    input_field('Maximum Participants', 'max_participants', 'number', $d['max_participants'], 'min="1" max="10000"');
    input_field('Registration Deadline', 'registration_deadline', 'date', $d['registration_deadline']);
    echo '</div><div class="form-row">';
    select_field('Event Status', 'status', ['active' => 'Active', 'inactive' => 'Inactive'], $d['status']);
    echo '<div class="form-group"><label for="image">Event Image (JPG, PNG, WEBP, GIF, max 2 MB)</label><input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp,.gif">';
    if ($currentImage !== '') echo '<small>Current image: ' . e($currentImage) . '. Upload a new one to replace it.</small>';
    echo '</div></div>';
    echo '<label class="check"><input type="checkbox" name="is_featured" value="1" ' . ($d['is_featured'] ? 'checked' : '') . '> Show as featured event on the homepage</label>';
    echo '<div class="btn-group"><button class="btn btn-primary" type="submit">' . e($button) . '</button><a class="btn btn-outline" href="' . BASE_URL . 'admin/events.php">Cancel</a></div></form>';
}
