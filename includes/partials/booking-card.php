<?php
/**
 * Sticky booking card for service and area pages.
 * Vars: $label (CTA label), $href (CTA href), $wa_text (optional WhatsApp prefill), $image (optional image key)
 */
$label = $label ?? 'Book Your TV Repair';
$href = $href ?? '/contact';
?>
<div class="overflow-hidden rounded-xl bg-ink-950 text-white shadow-lift">
  <div class="border-b border-white/10 p-6">
    <p class="flex items-center gap-2 label text-ink-400"><span class="led led-off" data-open-led aria-hidden="true"></span><span data-open-text data-open="Open now" data-closed="<?= e($B['days_short']) ?> 10 AM – 8 PM"><?= e($B['days_short']) ?> 10 AM – 8 PM</span></p>
    <p class="mt-3 text-[0.9375rem] leading-relaxed text-ink-300">Share your TV brand, model, issue and locality with our team.</p>
  </div>
  <div class="grid gap-3 p-6">
    <a href="<?= e($href) ?>" class="btn btn-signal w-full"><?= e($label) ?> <?= icon('arrow', 'arrow') ?></a>
    <a href="<?= e(tel_link()) ?>" class="btn btn-line-dark w-full"><?= icon('phone') ?>Call Now</a>
    <a href="https://wa.me/<?= e($B['whatsapp']) ?><?= !empty($wa_text) ? '?text=' . e(rawurlencode($wa_text)) : '' ?>" target="_blank" rel="noopener" class="btn btn-wa w-full"><?= icon('whatsapp') ?>WhatsApp Us</a>
  </div>
  <p class="flex items-center gap-2 border-t border-white/10 px-6 py-4 text-sm text-ink-400"><?= icon('clock', 'h-4 w-4 text-signal') ?><?= e($B['hours_display']) ?></p>
</div>
<?php if (!empty($image)): ?>
<div class="mt-5 overflow-hidden rounded-xl" data-img-reveal>
  <?= img($image, ['class' => 'aspect-[16/10] img-cover', 'sizes' => '360px']) ?>
</div>
<?php endif; ?>
