<?php
$layout = $layout ?? 'public';
if ($layout === 'public'): ?>
<footer class="site-footer">
<div class="container footer-grid">
<div><div class="brand brand-light"><span class="brand-mark">CC</span>CampusConnect</div><p>A single place for college events, registrations and feedback.</p></div>
<div><h4>Explore</h4><a href="<?= BASE_URL ?>index.php">Home</a><a href="<?= BASE_URL ?>events.php">Events</a><a href="<?= BASE_URL ?>about.php">About</a><a href="<?= BASE_URL ?>contact.php">Contact</a></div>
<div><h4>Account</h4><a href="<?= BASE_URL ?>auth/login.php">Student Login</a><a href="<?= BASE_URL ?>auth/register.php">Student Registration</a><a href="<?= BASE_URL ?>auth/admin-login.php">Admin Login</a></div>
</div>
<div class="footer-bottom">&copy; <?= date('Y') ?> CampusConnect &middot; MCA Web Technology Minor Project</div>
</footer>
<?php elseif ($layout === 'student' || $layout === 'admin'): ?>
</main></div>
<?php endif; ?>
<script src="<?= BASE_URL ?>assets/js/script.js"></script>
</body>
</html>
