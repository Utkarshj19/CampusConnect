<?php
require_once __DIR__ . '/includes/functions.php';
$search = trim($_GET['search'] ?? '');
$category = (int)($_GET['category'] ?? 0);
$when = $_GET['when'] ?? 'upcoming';
if (!in_array($when, ['upcoming', 'past', 'all'])) $when = 'upcoming';
$today = date('Y-m-d');
$sql = event_select() . " WHERE e.status = 'active'";
$types = '';
$params = [];
if ($when === 'upcoming') { $sql .= " AND e.event_date >= ?"; $types .= 's'; $params[] = $today; }
if ($when === 'past') { $sql .= " AND e.event_date < ?"; $types .= 's'; $params[] = $today; }
if ($category > 0) { $sql .= " AND e.category_id = ?"; $types .= 'i'; $params[] = $category; }
if ($search !== '') {
    $sql .= " AND (e.title LIKE ? OR e.venue LIKE ? OR e.description LIKE ?)";
    $like = '%' . $search . '%';
    $types .= 'sss';
    array_push($params, $like, $like, $like);
}
$sql .= $when === 'past' ? " ORDER BY e.event_date DESC" : " ORDER BY e.event_date ASC";
$events = db_all($sql, $types, $params);
$categories = db_all("SELECT id, name FROM categories ORDER BY name");
$pageTitle = 'Events';
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner"><div class="container"><h1>College Events</h1><p>Search, filter and register for events happening on campus.</p></div></section>
<section class="section"><div class="container">
<form class="filter-bar" method="get" action="<?= BASE_URL ?>events.php" id="filterForm">
<div class="search-box"><?= icon('search', 18) ?><input type="text" name="search" id="liveSearch" value="<?= e($search) ?>" placeholder="Search by title, venue or keyword"></div>
<select name="category" id="categoryFilter">
<option value="0">All Categories</option>
<?php foreach ($categories as $c): ?><option value="<?= (int)$c['id'] ?>" <?= $category === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
</select>
<select name="when" id="whenFilter">
<option value="upcoming" <?= $when === 'upcoming' ? 'selected' : '' ?>>Upcoming</option>
<option value="past" <?= $when === 'past' ? 'selected' : '' ?>>Past Events</option>
<option value="all" <?= $when === 'all' ? 'selected' : '' ?>>All Events</option>
</select>
<button class="btn btn-primary" type="submit">Search</button>
<a class="btn btn-outline" href="<?= BASE_URL ?>events.php">Reset</a>
</form>
<p class="result-count"><span id="resultCount"><?= count($events) ?></span> event(s) found</p>
<?php if ($events): ?>
<div class="grid grid-3" id="eventGrid"><?php foreach ($events as $e) event_card($e); ?></div>
<p class="empty" id="noMatch" hidden>No events match your search.</p>
<?php else: ?>
<p class="empty">No events found. Try a different search or filter.</p>
<?php endif; ?>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
