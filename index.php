<?php
require_once __DIR__ . '/includes/functions.php';
$today = date('Y-m-d');
$featured = db_all(event_select() . " WHERE e.status = 'active' AND e.is_featured = 1 AND e.event_date >= ? ORDER BY e.event_date LIMIT 3", 's', [$today]);
$upcoming = db_all(event_select() . " WHERE e.status = 'active' AND e.event_date >= ? ORDER BY e.event_date LIMIT 6", 's', [$today]);
$categories = db_all("SELECT c.id, c.name, c.description, (SELECT COUNT(*) FROM events e WHERE e.category_id = c.id AND e.status = 'active' AND e.event_date >= ?) AS total FROM categories c ORDER BY c.name", 's', [$today]);
$stats = [
    ['Events Hosted', db_val("SELECT COUNT(*) FROM events WHERE status = 'active'")],
    ['Registered Students', db_val("SELECT COUNT(*) FROM students")],
    ['Event Registrations', db_val("SELECT COUNT(*) FROM registrations")],
    ['Event Categories', db_val("SELECT COUNT(*) FROM categories")],
];
$pageTitle = 'Home';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
<div class="container hero-inner">
<div class="hero-text">
<span class="hero-tag">College Event &amp; Student Activity Management</span>
<h1>Discover, register and enjoy every campus event in one place</h1>
<p>CampusConnect brings seminars, workshops, cultural nights and sports meets together so you never miss an opportunity again.</p>
<div class="hero-actions">
<a class="btn btn-primary btn-lg" href="<?= BASE_URL ?>events.php">Explore Events</a>
<?php if (empty($_SESSION['student_id'])): ?><a class="btn btn-light btn-lg" href="<?= BASE_URL ?>auth/register.php">Create Account</a><?php endif; ?>
</div>
<p class="hero-note" id="lastVisit"></p>
</div>
<div class="hero-visual">
<div class="hero-card"><?= icon('calendar', 28) ?><div><strong><?= (int)$stats[0][1] ?> Events</strong><small>Open for registration</small></div></div>
<div class="hero-card"><?= icon('users', 28) ?><div><strong><?= (int)$stats[1][1] ?> Students</strong><small>Already connected</small></div></div>
<div class="hero-card"><?= icon('star', 28) ?><div><strong>Share Feedback</strong><small>Help improve every event</small></div></div>
</div>
</div>
</section>

<?php if ($featured): ?>
<section class="section"><div class="container">
<div class="section-head"><h2>Featured Events</h2><p>Hand-picked events you should not miss.</p></div>
<div class="grid grid-3"><?php foreach ($featured as $e) event_card($e); ?></div>
</div></section>
<?php endif; ?>

<section class="section section-alt"><div class="container">
<div class="section-head"><h2>Upcoming Events</h2><p>Register before the deadline to secure your seat.</p></div>
<?php if ($upcoming): ?>
<div class="grid grid-3"><?php foreach ($upcoming as $e) event_card($e); ?></div>
<?php else: ?><p class="empty">No upcoming events right now. Please check back soon.</p><?php endif; ?>
<div class="center"><a class="btn btn-outline" href="<?= BASE_URL ?>events.php">View All Events</a></div>
</div></section>

<section class="section"><div class="container">
<div class="section-head"><h2>Event Categories</h2><p>Find events that match your interests.</p></div>
<div class="grid grid-3">
<?php foreach ($categories as $c): ?>
<a class="cat-card" href="<?= BASE_URL ?>events.php?category=<?= (int)$c['id'] ?>">
<span class="cat-icon"><?= icon('tag', 22) ?></span>
<div><h3><?= e($c['name']) ?></h3><p><?= e($c['description']) ?></p><small><?= (int)$c['total'] ?> upcoming</small></div>
</a>
<?php endforeach; ?>
</div>
</div></section>

<section class="stats-band"><div class="container grid grid-4">
<?php foreach ($stats as $s): ?><div class="stat-item"><strong><?= (int)$s[1] ?></strong><span><?= e($s[0]) ?></span></div><?php endforeach; ?>
</div></section>

<section class="section"><div class="container about-split">
<div>
<h2>About CampusConnect</h2>
<p>Events are an important part of college life, but information is often scattered across notice boards and messaging groups. CampusConnect keeps event details, registrations and feedback together in one simple platform.</p>
<ul class="check-list"><li>Browse and search all college events</li><li>Register and cancel with one click</li><li>Give feedback after every event</li><li>Administrators manage everything from one panel</li></ul>
<a class="btn btn-primary" href="<?= BASE_URL ?>about.php">Learn More</a>
</div>
<div class="about-box"><?= icon('shield', 48) ?><h3>Simple and Secure</h3><p>Every student has a personal account and the administrator panel is protected by a separate login.</p></div>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
