<?php $cur = basename($_SERVER['SCRIPT_NAME']);
$items = [
    ['dashboard.php', 'grid', 'Dashboard'],
    ['events.php', 'calendar', 'Events'],
    ['add-event.php', 'plus', 'Add Event'],
    ['categories.php', 'tag', 'Categories'],
    ['students.php', 'users', 'Students'],
    ['registrations.php', 'clipboard', 'Registrations'],
    ['feedback.php', 'star', 'Feedback'],
]; ?>
<div class="mobile-bar"><button class="nav-toggle" id="sideToggle" type="button" aria-label="Menu"><?= icon('menu', 24) ?></button><span class="brand">CampusConnect Admin</span></div>
<aside class="sidebar" id="sidebar">
<a class="brand brand-light" href="<?= BASE_URL ?>admin/dashboard.php"><span class="brand-mark">CC</span>Admin Panel</a>
<div class="side-user"><span class="avatar"><?= e(strtoupper(substr($_SESSION['admin_name'] ?? 'A', 0, 1))) ?></span><div><strong><?= e($_SESSION['admin_name'] ?? '') ?></strong><small>Administrator</small></div></div>
<nav>
<?php foreach ($items as $i): ?>
<a href="<?= BASE_URL ?>admin/<?= $i[0] ?>" class="<?= $cur === $i[0] ? 'active' : '' ?>"><?= icon($i[1]) ?><?= $i[2] ?></a>
<?php endforeach; ?>
<a href="<?= BASE_URL ?>index.php"><?= icon('home') ?>View Website</a>
<a href="<?= BASE_URL ?>auth/logout.php" class="logout"><?= icon('logout') ?>Logout</a>
</nav>
</aside>
