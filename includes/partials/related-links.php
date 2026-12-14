<?php
/**
 * "Related Services & Areas" (or "Explore More") link block, placed right after the FAQs.
 * Vars: $copy (entry from config/pages.php), $title (optional), $skip (hrefs already shown as cards on the page)
 * The CTA's own link is shown as the CTA button, and self-links are never shown.
 */
$skip = $skip ?? [];
$title = $title ?? 'Related Services & Areas';
$items = array_values(array_filter($copy['links'], fn($l) =>
    $l[0] !== $copy['cta'] && $l[1] !== $copy['url'] && !in_array($l[1], $skip, true)));
if (!$items) return;
?>
<section class="border-t border-ink-100 bg-paper py-14 lg:py-16" aria-labelledby="related-links-title">
  <div class="wrap">
    <h2 id="related-links-title" class="h-md"><?= e($title) ?></h2>
    <ul class="mt-6 flex flex-wrap gap-2.5">
      <?php foreach ($items as [$anchor, $href]): $ext = str_starts_with($href, 'http'); ?>
      <li><a href="<?= e($href) ?>" class="inline-flex items-center gap-2 rounded-full border border-ink-100 bg-white px-4 py-2.5 font-display text-[0.9375rem] font-semibold text-ink-900 shadow-card transition hover:border-signal hover:text-signal-600"<?= $ext ? ' target="_blank" rel="noopener"' : '' ?>><?= e($anchor) ?><?= icon('chevron-right', 'h-4 w-4 text-ink-300') ?></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
