<?php
require_once __DIR__ . '/includes/bootstrap.php';

$copy = page_copy('/service-areas');
$meta = page_meta('areas');
$nav = 'areas';
$crumbs = [['Home', '/'], ['Service Areas', null]];
$schema = [business_schema(), breadcrumb_schema($crumbs), faq_schema($copy['faqs'])];

// The twelve-area link map from the approved copy, shown as cards.
$areaLinks = array_values(array_filter($copy['links'], fn($l) => str_starts_with($l[1], '/led-tv-repair-')));

include INC . '/header.php';
partial('page-hero', [
    'crumbs' => $crumbs,
    'eyebrow' => 'Service areas',
    'title' => e($copy['h1']),
    'intro' => $copy['intro'],
    'image' => 'service',
]);
?>

<section class="bg-white pt-16 lg:pt-24" aria-label="Choose your locality">
  <div class="wrap">
    <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4" data-stagger>
      <?php foreach ($areaLinks as [$anchor, $href]): ?>
      <li><a href="<?= e($href) ?>" class="group flex h-full items-center justify-between gap-3 rounded-xl border border-ink-100 bg-white p-5 shadow-card transition hover:-translate-y-0.5 hover:border-signal">
        <span class="flex items-center gap-3"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-signal-50 text-signal"><?= icon('pin', 'h-5 w-5') ?></span><span class="font-display font-bold text-ink-950"><?= e($anchor) ?></span></span>
        <?= icon('arrow', 'h-4 w-4 shrink-0 text-ink-300 transition group-hover:translate-x-1 group-hover:text-signal') ?>
      </a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<?php
partial('page-body', ['copy' => $copy]);
partial('related-links', ['copy' => $copy, 'skip' => array_column($areaLinks, 1)]);
partial('cta', ['label' => $copy['cta'], 'href' => cta_href($copy), 'bg' => '#F3F5F9']);
include INC . '/footer.php';
