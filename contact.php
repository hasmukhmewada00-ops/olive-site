<?php
declare(strict_types=1);
/** Served at /contact/. Contact details come from the admin's Business details. */
require __DIR__ . '/app/bootstrap.php';
require_once OLIVE_ROOT . '/app/render.php';
require_once OLIVE_ROOT . '/app/leads.php';
require_once OLIVE_ROOT . '/app/blog.php';
require_once OLIVE_ROOT . '/app/services.php';
if (cfg('site_live') !== true && !is_staging()) {
    header('Location: /', true, 302);
    exit;
}
$page_type = 'contact';
$base = '/';
$b = content('business', []);
$waH = wa_href('Hi Olive, I would like a catering quote. (via website)');
$waExt = str_starts_with($waH, 'http') ? ' target="_blank" rel="noopener"' : '';
$meta = [
    'title' => 'Contact Olive Catering Company | Caterers in Gandhidham',
    'desc' => 'Call, WhatsApp or email Olive Catering Company, pure veg and Jain caterers at Radisson Resort and Spa, Airport Road, Gandhidham, Kutch.',
    'canonical' => canonical_url('/contact/'),
    'schema' => page_schema('ContactPage', 'Contact Olive Catering Company', '/contact/'),
];
require OLIVE_ROOT . '/partials/site-head.php';
require OLIVE_ROOT . '/partials/site-header.php';
$map = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode((string) ($b['map_query'] ?? full_address()));
?>
<main id="main">
  <article class="post">
    <div class="wrap post__wrap">
      <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><span>Contact</span></nav>
      <header class="post__head">
        <p class="eyebrow">Get in touch</p>
        <h1 class="post__title">Contact Olive Catering Company</h1>
      </header>
      <div class="prose" data-track-location="contact_page">
        <p class="post__lead">Share your event date, type of event and approximate guest count, and we will call you back with menu ideas and a quote.</p>
        <h2>Call, WhatsApp or email</h2>
        <ul>
          <?php if ($phone = (string) ($b['phone'] ?? '')): ?><li>Phone: <a href="<?= e(tel_href()) ?>"><?= e($phone) ?></a></li><?php endif; ?>
          <li>WhatsApp: <a href="<?= e($waH) ?>"<?= $waExt ?>>Chat with us</a></li>
          <?php if (!empty($b['email'])): ?><li>Email: <a href="mailto:<?= e($b['email']) ?>"><?= e($b['email']) ?></a></li><?php endif; ?>
          <?php if (!empty($b['instagram'])): ?><li>Instagram: <a href="https://www.instagram.com/<?= e($b['instagram']) ?>/" target="_blank" rel="noopener">@<?= e($b['instagram']) ?></a></li><?php endif; ?>
        </ul>
        <h2>Address</h2>
        <p><?= e(full_address()) ?></p>
        <p><a href="<?= e($map) ?>" target="_blank" rel="noopener">Get directions</a></p>
        <h2>Areas we serve</h2>
        <p><?= e(implode(', ', service_areas())) ?>, and across Kutch and Gujarat.</p>
      </div>
      <aside class="post__cta" data-track-location="contact_page_cta">
        <p class="eyebrow">Olive Catering Company</p>
        <h2 class="post__cta-title">Prefer to send the details?</h2>
        <p>Use the short enquiry form and we will call you back.</p>
        <div class="post__cta-actions">
          <a class="btn btn--cta" href="/#enquiry">Open the enquiry form</a>
          <a class="btn btn--line" href="<?= e($waH) ?>"<?= $waExt ?>>WhatsApp us</a>
        </div>
      </aside>
    </div>
  </article>
</main>
<?php require OLIVE_ROOT . '/partials/site-footer.php'; ?>
