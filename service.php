<?php
require_once __DIR__ . '/includes/bootstrap.php';

$slug = (string) ($_GET['slug'] ?? '');
if (!preg_match('/^[a-z0-9-]+$/', $slug) || !isset($SERVICES[$slug])) not_found();
$s = $SERVICES[$slug];

$path = '/services/' . $slug;
$copy = page_copy($path);
$meta = page_meta('service', ['path' => $path]);
$nav = 'services';
$preload = $s['image'];
$crumbs = [['Home', '/'], ['Services', '/services'], [$s['name'], null]];

$schema = [
    business_schema(),
    breadcrumb_schema($crumbs),
    [
        '@type' => 'Service',
        '@id' => site_url($path . '#service'),
        'name' => $copy['h1'],
        'serviceType' => $s['name'],
        'description' => $copy['description'],
        'url' => site_url($path),
        'image' => site_url(img_url($s['image'])),
        'provider' => ['@id' => site_url('/#business')],
        'areaServed' => array_values(array_map(fn($a) => ['@type' => 'Place', 'name' => $a['name']], $AREAS)),
    ],
    faq_schema($copy['faqs']),
];

include INC . '/header.php';
partial('page-hero', [
    'crumbs' => $crumbs,
    'eyebrow' => in_array($slug, ['tv-installation', 'tv-wall-mounting'], true) ? 'At-home service' : 'Doorstep repair service',
    'title' => e($copy['h1']),
    'intro' => $copy['intro'],
    'image' => $s['image'],
]);
partial('page-body', [
    'copy' => $copy,
    'aside' => render_partial('booking-card', ['label' => $copy['cta'], 'href' => cta_href($copy), 'wa_text' => 'Hi, I need ' . $s['name'] . '. My TV brand and model: ', 'image' => 'testtech']),
]);
partial('related-links', ['copy' => $copy]);
partial('cta', ['label' => $copy['cta'], 'href' => cta_href($copy), 'bg' => '#F3F5F9']);
include INC . '/footer.php';
