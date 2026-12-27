<?php $cur = basename($_SERVER['SCRIPT_NAME']); ?>
<header class="navbar">
<div class="container nav-inner">
<a class="brand" href="<?= BASE_URL ?>index.php"><span class="brand-mark">CC</span>CampusConnect</a>
<button class="nav-toggle" id="navToggle" type="button" aria-label="Menu"><?= icon('menu', 24) ?></button>
<nav class="nav-links" id="navLinks">
<a href="<?= BASE_URL ?>index.php" class="<?= $cur === 'index.php' ? 'active' : '' ?>">Home</a>
<a href="<?= BASE_URL ?>events.php" class="<?= in_array($cur, ['events.php', 'event-details.php']) ? 'active' : '' ?>">Events</a>
<a href="<?= BASE_URL ?>about.php" class="<?= $cur === 'about.php' ? 'active' : '' ?>">About</a>
<a href="<?= BASE_URL ?>contact.php" class="<?= $cur === 'contact.php' ? 'active' : '' ?>">Contact</a>
<?php if (!empty($_SESSION['student_id'])): ?>
<a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>student/dashboard.php">My Dashboard</a>
<a class="btn btn-primary btn-sm" href="<?= BASE_URL ?>auth/logout.php">Logout</a>
<?php elseif (!empty($_SESSION['admin_id'])): ?>
<a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>admin/dashboard.php">Admin Panel</a>
<a class="btn btn-primary btn-sm" href="<?= BASE_URL ?>auth/logout.php">Logout</a>
<?php else: ?>
<a class="btn btn-outline btn-sm" href="<?= BASE_URL ?>auth/login.php">Login</a>
<a class="btn btn-primary btn-sm" href="<?= BASE_URL ?>auth/register.php">Register</a>
<?php endif; ?>
</nav>
</div>
</header>
