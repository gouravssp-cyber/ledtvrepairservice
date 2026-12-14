<?php
require_once __DIR__ . '/includes/bootstrap.php';

$slug = (string) ($_GET['slug'] ?? '');
if (!preg_match('/^[a-z0-9-]+$/', $slug) || !isset($AREAS[$slug])) not_found();
$a = $AREAS[$slug];
$name = $a['name'];
$path = '/led-tv-repair-' . $slug;
$copy = page_copy($path);

$meta = page_meta('area', ['path' => $path]);
$nav = 'areas';
$crumbs = [['Home', '/'], ['Service Areas', '/service-areas'], [$name, null]];

$schema = [
    business_schema(),
    breadcrumb_schema($crumbs),
    [
        '@type' => 'Service',
        '@id' => site_url($path . '#service'),
        'name' => $copy['h1'],
        'serviceType' => 'TV repair',
        'description' => $copy['description'],
        'url' => site_url($path),
        'provider' => ['@id' => site_url('/#business')],
        'areaServed' => ['@type' => 'Place', 'name' => $name],
    ],
    faq_schema($copy['faqs']),
];

include INC . '/header.php';
partial('page-hero', [
    'crumbs' => $crumbs,
    'eyebrow' => 'Serving ' . $name,
    'title' => e($copy['h1']),
    'intro' => $copy['intro'],
    'image' => 'boardtech',
]);
partial('page-body', [
    'copy' => $copy,
    'aside' => render_partial('booking-card', ['label' => $copy['cta'], 'href' => cta_href($copy), 'wa_text' => 'Hi, I need a TV repair in ' . $name . '. My TV brand and model: ', 'image' => 'service']),
]);
partial('related-links', ['copy' => $copy]);
partial('cta', ['label' => $copy['cta'], 'href' => cta_href($copy), 'bg' => '#F3F5F9']);
include INC . '/footer.php';
