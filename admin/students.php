<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $id = (int)($_POST['id'] ?? 0);
    $s = db_one("SELECT full_name, status FROM students WHERE id = ?", 'i', [$id]);
    if ($s) {
        $new = $s['status'] === 'active' ? 'inactive' : 'active';
        db_run("UPDATE students SET status = ? WHERE id = ?", 'si', [$new, $id]);
        flash_set('success', $s['full_name'] . "'s account is now " . $new . '.');
    } else {
        flash_set('error', 'Student not found.');
    }
    redirect('admin/students.php' . (!empty($_POST['back']) ? '?view=' . $id : ''));
}
$view = (int)($_GET['view'] ?? 0);
$student = $view > 0 ? db_one("SELECT * FROM students WHERE id = ?", 'i', [$view]) : null;
$search = trim($_GET['search'] ?? '');
$sql = "SELECT s.*, (SELECT COUNT(*) FROM registrations r WHERE r.student_id = s.id) AS regs FROM students s";
$types = '';
$params = [];
if ($search !== '') {
    $sql .= " WHERE s.full_name LIKE ? OR s.roll_number LIKE ? OR s.email LIKE ?";
    $like = '%' . $search . '%';
    $types = 'sss';
    $params = [$like, $like, $like];
}
$students = db_all($sql . " ORDER BY s.created_at DESC", $types, $params);
$layout = 'admin';
$pageTitle = 'Students';
require __DIR__ . '/../includes/header.php';
if ($student):
    $regs = db_all("SELECT e.title, e.event_date, r.registered_at FROM registrations r JOIN events e ON e.id = r.event_id WHERE r.student_id = ? ORDER BY r.registered_at DESC", 'i', [$student['id']]);
?>
<div class="welcome"><div><h1><?= e($student['full_name']) ?></h1><p>Student details</p></div><a class="btn btn-outline" href="<?= BASE_URL ?>admin/students.php">&larr; All Students</a></div>
<div class="two-col">
<section class="box"><h2>Profile</h2>
<dl class="details">
<div><dt>Roll Number</dt><dd><?= e($student['roll_number']) ?></dd></div>
<div><dt>Email</dt><dd><?= e($student['email']) ?></dd></div>
<div><dt>Phone</dt><dd><?= e($student['phone']) ?></dd></div>
<div><dt>Department</dt><dd><?= e($student['department']) ?></dd></div>
<div><dt>Semester</dt><dd><?= (int)$student['semester'] ?></dd></div>
<div><dt>Status</dt><dd><span class="pill pill-<?= $student['status'] === 'active' ? 'open' : 'closed' ?>"><?= e(ucfirst($student['status'])) ?></span></dd></div>
<div><dt>Joined</dt><dd><?= fmt_date($student['created_at']) ?></dd></div>
</dl>
<form method="post" data-confirm="Change this account's status?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$student['id'] ?>"><input type="hidden" name="back" value="1"><button class="btn <?= $student['status'] === 'active' ? 'btn-danger' : 'btn-primary' ?>" type="submit"><?= $student['status'] === 'active' ? 'Deactivate Account' : 'Activate Account' ?></button></form>
</section>
<section class="box"><h2>Registrations (<?= count($regs) ?>)</h2>
<?php if ($regs): ?><ul class="list"><?php foreach ($regs as $r): ?><li><div><strong><?= e($r['title']) ?></strong><small>Event on <?= fmt_date($r['event_date']) ?> &middot; registered <?= fmt_date($r['registered_at']) ?></small></div></li><?php endforeach; ?></ul>
<?php else: ?><p class="empty">No registrations.</p><?php endif; ?>
</section></div>
<?php else: ?>
<div class="welcome"><div><h1>Students</h1><p><?= count($students) ?> student(s) found.</p></div></div>
<section class="box">
<form class="filter-bar" method="get"><div class="search-box"><?= icon('search', 18) ?><input type="text" name="search" value="<?= e($search) ?>" placeholder="Search by name, roll number or email"></div><button class="btn btn-primary" type="submit">Search</button><a class="btn btn-outline" href="<?= BASE_URL ?>admin/students.php">Reset</a></form>
<?php if ($students): ?>
<div class="table-wrap"><table class="table"><thead><tr><th>Name</th><th>Roll Number</th><th>Email</th><th>Department</th><th>Regs</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($students as $s): ?>
<tr><td><strong><?= e($s['full_name']) ?></strong></td><td><?= e($s['roll_number']) ?></td><td><?= e($s['email']) ?></td><td><?= e($s['department']) ?> (Sem <?= (int)$s['semester'] ?>)</td><td><?= (int)$s['regs'] ?></td>
<td><span class="pill pill-<?= $s['status'] === 'active' ? 'open' : 'closed' ?>"><?= e(ucfirst($s['status'])) ?></span></td>
<td class="actions"><a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>admin/students.php?view=<?= (int)$s['id'] ?>">View</a>
<form method="post" data-confirm="Change this account's status?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$s['id'] ?>"><button class="btn btn-sm <?= $s['status'] === 'active' ? 'btn-danger' : 'btn-primary' ?>" type="submit"><?= $s['status'] === 'active' ? 'Deactivate' : 'Activate' ?></button></form></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php else: ?><p class="empty">No students found.</p><?php endif; ?>
</section>
<?php endif; ?>
<?php require __DIR__ . '/../includes/footer.php'; ?>
