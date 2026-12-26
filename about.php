<?php
declare(strict_types=1);
/** Served at /about/. Built from the same confirmed content as the home page. */
require __DIR__ . '/app/bootstrap.php';
require_once OLIVE_ROOT . '/app/render.php';
require_once OLIVE_ROOT . '/app/leads.php';
require_once OLIVE_ROOT . '/app/blog.php';
require_once OLIVE_ROOT . '/app/services.php';
if (cfg('site_live') !== true && !is_staging()) {
    header('Location: /', true, 302);
    exit;
}
$page_type = 'about';
$base = '/';
$b = content('business', []);
$waH = wa_href('Hi Olive, I would like a catering quote. (via website)');
$waExt = str_starts_with($waH, 'http') ? ' target="_blank" rel="noopener"' : '';
$assoc = array_filter(content('associations', []), 'visible');
$meta = [
    'title' => 'About Olive Catering Company | Pure Veg Caterers, Gandhidham',
    'desc' => 'Olive Catering Company is a pure veg and Jain caterer in Gandhidham, Kutch, started in 2023. Meet our kitchen, our food safety steps and the areas we serve.',
    'canonical' => canonical_url('/about/'),
    'schema' => page_schema('AboutPage', 'About Olive Catering Company', '/about/'),
];
require OLIVE_ROOT . '/partials/site-head.php';
require OLIVE_ROOT . '/partials/site-header.php';
?>
<main id="main">
  <article class="post">
    <div class="wrap post__wrap">
      <nav class="crumbs" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">/</span><span>About</span></nav>
      <header class="post__head">
        <p class="eyebrow">Pure veg &amp; Jain</p>
        <h1 class="post__title">About Olive Catering Company</h1>
      </header>
      <div class="prose">
        <?php foreach (content('about.body', []) as $i => $para): ?><p<?= $i === 0 ? ' class="post__lead"' : '' ?>><?= e($para) ?></p><?php endforeach; ?>
        <h2>Our kitchen and food safety</h2>
        <ul><?php foreach (content('hygiene.steps', []) as $s): ?><li><strong><?= e($s['title']) ?>.</strong> <?= e($s['text']) ?></li><?php endforeach; ?></ul>
        <?php if (!empty($b['fssai'])): ?><p>FSSAI licence number: <?= e($b['fssai']) ?>.</p><?php endif; ?>
        <?php if ($assoc): ?><h2>Resorts we have been associated with</h2>
        <ul><?php foreach ($assoc as $a): ?><li><?= e($a['name']) ?></li><?php endforeach; ?></ul><?php endif; ?>
        <h2>Where we cater</h2>
        <p><?= e(content('areas.intro', '')) ?></p>
        <h2>What we cater</h2>
        <ul><?php foreach (service_pages() as $sslug => $sp): ?><li><a href="<?= e(service_url($sslug)) ?>"><?= e($sp['title']) ?></a></li><?php endforeach; ?></ul>
      </div>
      <aside class="post__cta" data-track-location="about_page">
        <p class="eyebrow">Olive Catering Company</p>
        <h2 class="post__cta-title">Get a quote for your event</h2>
        <p>Tell us your date, type of event and guest count. We will call you back with menu ideas and a quote.</p>
        <div class="post__cta-actions">
          <a class="btn btn--cta" href="/#enquiry">Get a quote</a>
          <a class="btn btn--line" href="<?= e($waH) ?>"<?= $waExt ?>>WhatsApp us</a>
        </div>
      </aside>
    </div>
  </article>
</main>
<?php require OLIVE_ROOT . '/partials/site-footer.php'; ?>
