<?php
require_once __DIR__ . '/includes/bootstrap.php';

$copy = page_copy('/services');
$meta = page_meta('services');
$nav = 'services';
$preload = 'motherboard';
$crumbs = [['Home', '/'], ['Services', null]];
$schema = [
    business_schema(),
    breadcrumb_schema($crumbs),
    [
        '@type' => 'ItemList',
        'name' => 'TV repair services',
        'itemListElement' => array_values(array_map(fn($slug, $s, $i) => [
            '@type' => 'ListItem', 'position' => $i + 1, 'name' => $s['name'], 'url' => site_url('/services/' . $slug),
        ], array_keys($SERVICES), $SERVICES, array_keys(array_values($SERVICES)))),
    ],
    faq_schema($copy['faqs']),
];

include INC . '/header.php';
partial('page-hero', [
    'crumbs' => $crumbs,
    'eyebrow' => 'TV repair services',
    'title' => e($copy['h1']),
    'intro' => $copy['intro'],
    'image' => 'motherboard',
]);
?>

<section class="bg-white pt-16 lg:pt-24" aria-label="Our TV services">
  <div class="wrap"><?php partial('services-list'); ?></div>
</section>

<?php
partial('page-body', ['copy' => $copy]);
partial('related-links', ['copy' => $copy, 'skip' => array_map(fn($k) => '/services/' . $k, array_keys($SERVICES))]);
partial('cta', ['label' => $copy['cta'], 'href' => cta_href($copy), 'bg' => '#F3F5F9']);
include INC . '/footer.php';
