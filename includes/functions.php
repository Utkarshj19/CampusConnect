<?php
ini_set('display_errors', '0');
set_exception_handler(function ($ex) {
    error_log($ex->getMessage());
    http_response_code(500);
    echo '<!DOCTYPE html><html><head><title>Error</title></head><body style="font-family:Arial,sans-serif;text-align:center;padding:60px"><h2>Something went wrong</h2><p>The server could not complete your request. Make sure MySQL is running and database.sql is imported, then try again.</p></body></html>';
});
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
define('ROOT_PATH', dirname(__DIR__));
$docRoot = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?: '.'));
$rootPath = str_replace('\\', '/', ROOT_PATH);
$rel = stripos($rootPath, $docRoot) === 0 ? substr($rootPath, strlen($docRoot)) : '/campusconnect';
define('BASE_URL', rtrim($rel, '/') . '/');
require_once ROOT_PATH . '/config/database.php';

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function redirect($path) { header('Location: ' . BASE_URL . ltrim($path, '/')); exit; }
function flash_set($type, $msg) { $_SESSION['flash'] = ['type' => $type, 'msg' => $msg]; }
function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field() { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_verify() {
    $t = $_POST['csrf'] ?? '';
    if (!is_string($t) || !hash_equals($_SESSION['csrf'] ?? '', $t)) {
        http_response_code(419);
        die('Invalid or expired form. Please go back, refresh the page and try again.');
    }
}
function db_run($sql, $types = '', $params = []) {
    global $conn;
    $st = $conn->prepare($sql);
    if ($types !== '') $st->bind_param($types, ...$params);
    $st->execute();
    return $st;
}
function db_all($sql, $types = '', $params = []) { return db_run($sql, $types, $params)->get_result()->fetch_all(MYSQLI_ASSOC); }
function db_one($sql, $types = '', $params = []) { $r = db_all($sql, $types, $params); return $r[0] ?? null; }
function db_val($sql, $types = '', $params = []) { $r = db_one($sql, $types, $params); return $r ? array_values($r)[0] : 0; }

function fmt_date($d) { return date('d M Y', strtotime($d)); }
function fmt_time($t) { return date('h:i A', strtotime($t)); }
function departments() { return ['MCA', 'BCA', 'B.Tech CSE', 'B.Tech IT', 'B.Tech ECE', 'M.Tech', 'MBA', 'BBA']; }
function valid_phone($p) { return preg_match('/^[6-9][0-9]{9}$/', $p) === 1; }
function valid_password($p) { return strlen($p) >= 8 && preg_match('/[A-Z]/', $p) && preg_match('/[a-z]/', $p) && preg_match('/[0-9]/', $p); }
function valid_roll($r) { return preg_match('/^[A-Za-z0-9]{6,20}$/', $r) === 1; }

function icon($n, $s = 18) {
    $p = [
        'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
        'pin' => '<path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/>',
        'users' => '<path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>',
        'clock' => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
        'home' => '<path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><path d="M9 22V12h6v10"/>',
        'user' => '<path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'list' => '<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>',
        'star' => '<path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01z"/>',
        'logout' => '<path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'edit' => '<path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.12 2.12 0 013 3L12 15l-4 1 1-4z"/>',
        'trash' => '<path d="M3 6h18M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6M10 11v6M14 11v6M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/>',
        'tag' => '<path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><path d="M7 7h.01"/>',
        'check' => '<path d="M20 6L9 17l-5-5"/>',
        'search' => '<circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>',
        'mail' => '<path d="M4 4h16a2 2 0 012 2v12a2 2 0 01-2 2H4a2 2 0 01-2-2V6a2 2 0 012-2z"/><path d="M22 6l-10 7L2 6"/>',
        'phone' => '<path d="M22 16.92v3a2 2 0 01-2.18 2 19.8 19.8 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.8 19.8 0 012.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.13.96.36 1.9.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0122 16.92z"/>',
        'grid' => '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>',
        'lock' => '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/>',
        'menu' => '<path d="M3 12h18M3 6h18M3 18h18"/>',
        'shield' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>',
        'clipboard' => '<path d="M16 4h2a2 2 0 012 2v14a2 2 0 01-2 2H6a2 2 0 01-2-2V6a2 2 0 012-2h2"/><rect x="8" y="2" width="8" height="4" rx="1"/>',
    ];
    return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($p[$n] ?? '') . '</svg>';
}

function input_field($label, $name, $type = 'text', $value = '', $extra = '') {
    echo '<div class="form-group"><label for="' . $name . '">' . e($label) . '</label><input type="' . $type . '" id="' . $name . '" name="' . $name . '" value="' . e($value) . '" ' . $extra . '><small class="field-error"></small></div>';
}
function select_field($label, $name, $options, $selected = '', $extra = '') {
    echo '<div class="form-group"><label for="' . $name . '">' . e($label) . '</label><select id="' . $name . '" name="' . $name . '" ' . $extra . '><option value="">Select</option>';
    foreach ($options as $v => $t) {
        echo '<option value="' . e($v) . '"' . ((string)$v === (string)$selected ? ' selected' : '') . '>' . e($t) . '</option>';
    }
    echo '</select><small class="field-error"></small></div>';
}
function show_errors($errors) {
    if (!$errors) return;
    echo '<div class="alert alert-error"><ul>';
    foreach ($errors as $er) echo '<li>' . e($er) . '</li>';
    echo '</ul></div>';
}

function event_select() {
    return "SELECT e.*, c.name AS category_name, (SELECT COUNT(*) FROM registrations r WHERE r.event_id = e.id) AS registered FROM events e JOIN categories c ON c.id = e.category_id";
}
function event_image($e) {
    if (!empty($e['image'])) {
        if (is_file(ROOT_PATH . '/uploads/' . $e['image'])) return BASE_URL . 'uploads/' . $e['image'];
        if (is_file(ROOT_PATH . '/assets/images/' . $e['image'])) return BASE_URL . 'assets/images/' . $e['image'];
    }
    return BASE_URL . 'assets/images/event-' . (($e['id'] % 5) + 1) . '.svg';
}
function reg_status($e) {
    $today = date('Y-m-d');
    if ($e['status'] !== 'active') return ['Inactive', 'closed'];
    if ($e['event_date'] < $today) return ['Event Ended', 'closed'];
    if ($e['registration_deadline'] < $today) return ['Deadline Passed', 'closed'];
    if ($e['registered'] >= $e['max_participants']) return ['Full', 'full'];
    return ['Open', 'open'];
}
function event_card($e) {
    [$label, $cls] = reg_status($e);
    $left = max(0, $e['max_participants'] - $e['registered']);
    $id = (int)$e['id'];
    echo '<article class="event-card" data-title="' . e(strtolower($e['title'] . ' ' . $e['category_name'] . ' ' . $e['venue'])) . '">';
    echo '<div class="event-img"><img src="' . e(event_image($e)) . '" alt="' . e($e['title']) . '"><span class="badge badge-cat">' . e($e['category_name']) . '</span><span class="pill pill-' . $cls . '">' . $label . '</span></div>';
    echo '<div class="event-body"><h3><a href="' . BASE_URL . 'event-details.php?id=' . $id . '">' . e($e['title']) . '</a></h3><ul class="meta">';
    echo '<li>' . icon('calendar', 16) . fmt_date($e['event_date']) . '</li>';
    echo '<li>' . icon('pin', 16) . e($e['venue']) . '</li>';
    echo '<li>' . icon('users', 16) . $left . ' of ' . (int)$e['max_participants'] . ' seats left</li>';
    echo '<li>' . icon('clock', 16) . 'Register by ' . fmt_date($e['registration_deadline']) . '</li></ul>';
    echo '<div class="card-actions"><a class="btn btn-outline btn-sm" href="' . BASE_URL . 'event-details.php?id=' . $id . '">View Details</a>';
    if ($cls !== 'open') {
        echo '<button class="btn btn-sm" disabled>' . $label . '</button>';
    } elseif (empty($_SESSION['student_id'])) {
        echo '<a class="btn btn-primary btn-sm" href="' . BASE_URL . 'auth/login.php">Register</a>';
    } else {
        echo '<form method="post" action="' . BASE_URL . 'student/register-event.php">' . csrf_field() . '<input type="hidden" name="event_id" value="' . $id . '"><button class="btn btn-primary btn-sm" type="submit">Register</button></form>';
    }
    echo '</div></div></article>';
}
function upload_image($file, &$error) {
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) return '';
    if ($file['error'] !== UPLOAD_ERR_OK) { $error = 'Image upload failed. Please try again.'; return null; }
    if ($file['size'] > 2 * 1024 * 1024) { $error = 'Image must be 2 MB or smaller.'; return null; }
    $allowed = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp', 'gif' => 'image/gif'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!isset($allowed[$ext])) { $error = 'Only JPG, PNG, WEBP or GIF images are allowed.'; return null; }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if ($mime !== $allowed[$ext] || !@getimagesize($file['tmp_name'])) { $error = 'The uploaded file is not a valid image.'; return null; }
    $name = bin2hex(random_bytes(10)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], ROOT_PATH . '/uploads/' . $name)) { $error = 'Could not save the image.'; return null; }
    return $name;
}
