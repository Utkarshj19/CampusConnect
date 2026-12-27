<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
$search = trim($_GET['search'] ?? '');
$sql = event_select();
$types = '';
$params = [];
if ($search !== '') {
    $sql .= " WHERE e.title LIKE ? OR e.venue LIKE ? OR c.name LIKE ?";
    $like = '%' . $search . '%';
    $types = 'sss';
    $params = [$like, $like, $like];
}
$events = db_all($sql . " ORDER BY e.event_date DESC", $types, $params);
$layout = 'admin';
$pageTitle = 'Manage Events';
require __DIR__ . '/../includes/header.php';
?>
<div class="welcome"><div><h1>Manage Events</h1><p><?= count($events) ?> event(s) found.</p></div><a class="btn btn-primary" href="<?= BASE_URL ?>admin/add-event.php"><?= icon('plus', 16) ?> Add Event</a></div>
<section class="box">
<form class="filter-bar" method="get"><div class="search-box"><?= icon('search', 18) ?><input type="text" name="search" value="<?= e($search) ?>" placeholder="Search by title, venue or category"></div><button class="btn btn-primary" type="submit">Search</button><a class="btn btn-outline" href="<?= BASE_URL ?>admin/events.php">Reset</a></form>
<?php if ($events): ?>
<div class="table-wrap"><table class="table"><thead><tr><th>Event</th><th>Category</th><th>Date</th><th>Venue</th><th>Seats</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($events as $e): ?>
<tr>
<td><strong><?= e($e['title']) ?></strong><?= $e['is_featured'] ? ' <span class="badge badge-cat">Featured</span>' : '' ?></td>
<td><?= e($e['category_name']) ?></td>
<td><?= fmt_date($e['event_date']) ?></td>
<td><?= e($e['venue']) ?></td>
<td><?= (int)$e['registered'] ?> / <?= (int)$e['max_participants'] ?></td>
<td><span class="pill pill-<?= $e['status'] === 'active' ? 'open' : 'closed' ?>"><?= e(ucfirst($e['status'])) ?></span></td>
<td class="actions">
<a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>event-details.php?id=<?= (int)$e['id'] ?>">View</a>
<a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>admin/edit-event.php?id=<?= (int)$e['id'] ?>">Edit</a>
<form method="post" action="<?= BASE_URL ?>admin/delete-event.php" data-confirm="<?= $e['registered'] > 0 ? 'This event has ' . (int)$e['registered'] . ' registration(s). Deleting it will remove them too. Continue?' : 'Delete this event permanently?' ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$e['id'] ?>"><button class="btn btn-danger btn-sm" type="submit">Delete</button></form>
</td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<?php else: ?><p class="empty">No events found.</p><?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
