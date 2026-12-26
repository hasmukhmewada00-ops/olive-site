<?php
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';
require_once OLIVE_ROOT . '/app/render.php';
require_once OLIVE_ROOT . '/app/leads.php';
require_once OLIVE_ROOT . '/app/blog.php';
$page_type = 'privacy';
$base = '/';
$b = content('business', []);
$meta = [
    'title' => 'Privacy | Olive Catering Company',
    'desc' => 'What Olive Catering Company collects when you send an enquiry, and how to see, correct or delete it.',
    'canonical' => canonical_url('/privacy.php'),
    'robots' => 'noindex, follow',
];
require OLIVE_ROOT . '/partials/site-head.php';
require OLIVE_ROOT . '/partials/site-header.php';
?>
<main class="section" id="main">
  <div class="wrap" style="max-width:760px">
    <h1 class="h2">Privacy</h1>
    <p class="lead">When you send an enquiry on this website, we collect your name, mobile number, event date, event type, approximate guest count and any message you write. We use these only to reply to your enquiry and plan your event.</p>
    <p class="lead">We also note how you found our website (for example Google or Instagram) so we know which of our listings help people find us. This site uses Google Analytics and similar tools that set cookies to measure visits.</p>
    <p class="lead">Your details are seen only by the Olive team and the people who manage this website for us. We do not sell or share them for anyone else's marketing.</p>
    <p class="lead">To see, correct or delete the details you sent us, email <a href="mailto:<?= e($b['email'] ?? '') ?>"><?= e($b['email'] ?? '') ?></a>.</p>
  </div>
</main>
<?php require OLIVE_ROOT . '/partials/site-footer.php'; ?>
