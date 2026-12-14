<?php
require_once __DIR__ . '/includes/bootstrap.php';

$copy = page_copy('/about');
$meta = page_meta('about');
$nav = 'about';
$preload = 'workbench';
$crumbs = [['Home', '/'], ['About', null]];
$schema = [
    business_schema(),
    breadcrumb_schema($crumbs),
    ['@type' => 'AboutPage', 'url' => site_url('/about'), 'name' => $meta['title'], 'about' => ['@id' => site_url('/#business')]],
    faq_schema($copy['faqs']),
];

include INC . '/header.php';
partial('page-hero', [
    'crumbs' => $crumbs,
    'eyebrow' => 'About us',
    'title' => e($copy['h1']),
    'intro' => $copy['intro'],
    'image' => 'workbench',
]);
ob_start(); ?>
<div class="grid grid-cols-2 gap-4">
  <div class="col-span-2 overflow-hidden rounded-xl" data-img-reveal><?= img('psu', ['class' => 'aspect-[16/11] img-cover object-top', 'sizes' => '360px']) ?></div>
  <div class="overflow-hidden rounded-xl" data-img-reveal><?= img('testtech', ['class' => 'aspect-[3/4] img-cover', 'sizes' => '180px']) ?></div>
  <div class="overflow-hidden rounded-xl" data-img-reveal><?= img('strips', ['class' => 'aspect-[3/4] img-cover', 'sizes' => '180px']) ?></div>
</div>
<?php
$photos = (string) ob_get_clean();
partial('page-body', ['copy' => $copy, 'aside' => $photos]);
partial('related-links', ['copy' => $copy, 'title' => 'Explore More']);
partial('cta', ['label' => $copy['cta'], 'href' => cta_href($copy), 'bg' => '#F3F5F9']);
include INC . '/footer.php';
