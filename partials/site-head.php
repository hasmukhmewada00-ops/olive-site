<?php
/**
 * Shared <head>. Expects $meta = [title, desc, canonical, og_image, og_type, schema(json string), robots?]
 */
$meta += ['og_type' => 'website', 'og_image' => canonical_url('/assets/img/olive-share.jpg'), 'robots' => '', 'schema' => ''];
$siteName = (string) content('business.name', 'Olive Catering Company');
require_once OLIVE_ROOT . '/app/agents.php';
agent_headers((string) $meta['canonical']);
?><!doctype html>
<html lang="en-IN">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php if (!empty($meta['preload_img']) && preg_match('/^(.*)-\d+\.webp$/', (string) $meta['preload_img'], $pm)): ?><link rel="preload" as="image" type="image/webp" fetchpriority="high" imagesrcset="<?= e($pm[1] . '-480.webp 480w, ' . $pm[1] . '-960.webp 960w, ' . $pm[1] . '-1600.webp 1600w') ?>" imagesizes="(min-width: 900px) 42vw, 90vw">
<?php endif; ?>
<?php require OLIVE_ROOT . '/partials/loader-head.php'; ?>
<?php require OLIVE_ROOT . '/partials/gtm-head.php'; ?>
<title><?= e($meta['title']) ?></title>
<meta name="description" content="<?= e($meta['desc']) ?>">
<?php if (is_staging()): ?><meta name="robots" content="noindex, nofollow"><?php elseif ($meta['robots'] !== ''): ?><meta name="robots" content="<?= e($meta['robots']) ?>"><?php endif; ?>
<link rel="canonical" href="<?= e($meta['canonical']) ?>">
<meta property="og:type" content="<?= e($meta['og_type']) ?>">
<meta property="og:site_name" content="<?= e($siteName) ?>">
<meta property="og:title" content="<?= e($meta['title']) ?>">
<meta property="og:description" content="<?= e($meta['desc']) ?>">
<meta property="og:url" content="<?= e($meta['canonical']) ?>">
<meta property="og:image" content="<?= e($meta['og_image']) ?>">
<meta property="og:locale" content="en_IN">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#3A4733">
<link rel="icon" href="/favicon.ico" sizes="48x48">
<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml" sizes="any">
<link rel="icon" href="/assets/img/favicon-192.png" type="image/png" sizes="192x192">
<link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">
<link rel="alternate" type="text/plain" href="/llms.txt" title="LLM summary">
<link rel="stylesheet" href="<?= e(asset('assets/css/main.css')) ?>">
<?php if ($meta['schema'] !== ''): ?><script type="application/ld+json"><?= $meta['schema'] ?></script><?php endif; ?>
</head>
