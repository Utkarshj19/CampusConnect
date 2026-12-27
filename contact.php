<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Contact Us';
require __DIR__ . '/includes/header.php';
?>
<section class="page-banner"><div class="container"><h1>Contact Us</h1><p>Questions about events or your account? Get in touch.</p></div></section>
<section class="section"><div class="container grid grid-3">
<div class="feature"><span class="cat-icon"><?= icon('mail', 22) ?></span><h3>Email</h3><p>admin@campusconnect.local</p><a class="btn btn-primary btn-sm" href="mailto:admin@campusconnect.local?subject=CampusConnect%20Enquiry">Send an Email</a></div>
<div class="feature"><span class="cat-icon"><?= icon('pin', 22) ?></span><h3>Event Help Desk</h3><p>Student Activity Centre, Campus Main Building</p></div>
<div class="feature"><span class="cat-icon"><?= icon('clock', 22) ?></span><h3>Office Hours</h3><p>Monday to Saturday<br>10:00 AM to 5:00 PM</p></div>
</div></section>
<section class="section section-alt"><div class="container narrow">
<div class="section-head"><h2>Frequently Asked Questions</h2></div>
<div class="faq"><h3>How do I register for an event?</h3><p>Create a student account, log in, open an event and click Register.</p></div>
<div class="faq"><h3>Can I cancel my registration?</h3><p>Yes. Open My Registrations from your dashboard and cancel any upcoming event.</p></div>
<div class="faq"><h3>When can I give feedback?</h3><p>After an event you registered for has finished, open the Feedback page from your dashboard.</p></div>
<div class="faq"><h3>I forgot my password. What should I do?</h3><p>Please email the administrator, who can help you regain access.</p></div>
</div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
