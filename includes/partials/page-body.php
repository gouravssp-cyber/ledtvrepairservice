<?php
/**
 * Approved page copy: H2 sections, then "Frequently Asked Questions".
 * Vars: $copy (entry from config/pages.php), $aside (optional HTML for a sticky right column),
 *       $sections (optional subset of $copy['sections']), $faq (bool, default true), $bg (section class)
 */
$sections = $sections ?? $copy['sections'];
$faq = ($faq ?? true) && !empty($copy['faqs']);
$aside = $aside ?? '';
?>
<section class="<?= e($bg ?? 'bg-white') ?> py-16 lg:py-24">
  <div class="wrap <?= $aside ? 'grid gap-12 lg:grid-cols-[1fr_360px] lg:gap-16' : '' ?>">
    <div class="<?= $aside ? '' : 'mx-auto max-w-4xl' ?>">
      <?php if ($sections): ?>
      <div class="grid gap-5 <?= $aside ? '' : 'md:grid-cols-2' ?>" data-stagger>
        <?php foreach ($sections as [$h2, $p]): ?>
        <section class="rounded-xl border border-ink-100 bg-white p-6 shadow-card sm:p-8">
          <h2 class="flex items-start gap-3 font-display text-xl font-bold leading-snug text-ink-950 sm:text-[1.35rem]"><span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-sun" aria-hidden="true"></span><?= e($h2) ?></h2>
          <p class="mt-3 text-[1.0625rem] leading-[1.75] text-ink-600"><?= e($p) ?></p>
        </section>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>

      <?php if ($faq): ?>
      <div class="<?= $sections ? 'mt-14' : '' ?>" data-reveal>
        <span class="chip">FAQs</span>
        <h2 class="h-md mb-6 mt-4">Frequently Asked Questions</h2>
        <?php partial('faq', ['faqs' => $copy['faqs']]); ?>
      </div>
      <?php endif; ?>
    </div>

    <?php if ($aside): ?>
    <aside class="lg:sticky lg:top-32 lg:self-start"><?= $aside ?></aside>
    <?php endif; ?>
  </div>
</section>
