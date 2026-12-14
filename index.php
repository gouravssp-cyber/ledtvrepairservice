<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once INC . '/enquiry.php';

$copy = page_copy('/');
$sec = array_column($copy['sections'], 1, 0); // H2 => paragraph
$meta = page_meta('home');
$nav = 'home';
$preload = 'bench';
$schema = [
    business_schema(),
    ['@type' => 'WebSite', '@id' => site_url('/#website'), 'url' => site_url('/'), 'name' => $B['name'], 'inLanguage' => $B['language'], 'publisher' => ['@id' => site_url('/#business')]],
    faq_schema($copy['faqs']),
];
$years = claim('experience_years');
$rating = claim('rating');
$reviews = (!empty($B['testimonials']['show']) && !empty($B['testimonials']['items'])) ? $B['testimonials']['items'] : [];

include INC . '/header.php';
?>

<!-- ================= HERO ================= -->
<section class="hero-dark relative isolate overflow-hidden pb-16 pt-[112px] lg:pb-24 lg:pt-[140px]" aria-labelledby="hero-title">
  <?php partial('hero-trails'); ?>
  <div class="wrap relative grid items-center gap-12 lg:grid-cols-[1.15fr_1fr] lg:gap-10">
    <div>
      <p class="rise inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[.06] px-3.5 py-1.5 text-[11.5px] font-semibold uppercase tracking-[0.16em] text-ink-200"><span class="h-1.5 w-1.5 rounded-full bg-sun"></span>Doorstep TV repair · Greater Noida West</p>
      <h1 id="hero-title" class="h-xl rise mt-5" style="--d:.06s">LED TV Repair Service in <span class="hl">Greater Noida West &amp; Gaur City</span></h1>
      <p class="rise mt-6 max-w-xl text-[1.0625rem] leading-relaxed text-ink-300" style="--d:.12s"><?= e($copy['intro']) ?></p>

      <!-- quick booking bar -->
      <form action="/contact#enquiry" method="get" class="rise relative z-10 mt-9 grid gap-2 rounded-xl bg-white p-2.5 shadow-lift ring-1 ring-ink-100 sm:grid-cols-[1fr_1fr_auto] sm:rounded-full lg:max-w-[640px] lg:grid-cols-[1fr_1fr_1fr_auto]" style="--d:.18s" aria-label="Quick repair booking">
        <label class="flex items-center gap-3 rounded-full px-4 py-2 transition hover:bg-paper">
          <?= icon('tv', 'h-5 w-5 shrink-0 text-signal') ?>
          <span class="min-w-0 flex-1">
            <span class="block font-display text-[12.5px] font-semibold text-ink-950">TV brand</span>
            <select name="brand" class="w-full cursor-pointer appearance-none truncate bg-transparent text-[13px] text-ink-500 outline-none">
              <option value="">Any brand</option>
              <?php foreach (enquiry_brands() as $br): ?><option><?= e($br) ?></option><?php endforeach; ?>
            </select>
          </span>
        </label>
        <label class="flex items-center gap-3 rounded-full px-4 py-2 transition hover:bg-paper sm:border-l sm:border-ink-100">
          <?= icon('search', 'h-5 w-5 shrink-0 text-signal') ?>
          <span class="min-w-0 flex-1">
            <span class="block font-display text-[12.5px] font-semibold text-ink-950">Problem</span>
            <select name="problem" class="w-full cursor-pointer appearance-none truncate bg-transparent text-[13px] text-ink-500 outline-none">
              <option value="">Not sure</option>
              <?php foreach (ENQUIRY_PROBLEMS as $p): ?><option><?= e($p) ?></option><?php endforeach; ?>
            </select>
          </span>
        </label>
        <label class="hidden items-center gap-3 rounded-full px-4 py-2 transition hover:bg-paper lg:flex lg:border-l lg:border-ink-100">
          <?= icon('pin', 'h-5 w-5 shrink-0 text-signal') ?>
          <span class="min-w-0 flex-1">
            <span class="block font-display text-[12.5px] font-semibold text-ink-950">Your area</span>
            <select name="area" class="w-full cursor-pointer appearance-none truncate bg-transparent text-[13px] text-ink-500 outline-none">
              <option value="">Select area</option>
              <?php foreach ($AREAS as $a): ?><option><?= e($a['name']) ?></option><?php endforeach; ?>
            </select>
          </span>
        </label>
        <button type="submit" class="btn btn-sun !min-h-[52px] w-full sm:w-auto">Book Your TV Repair <?= icon('arrow', 'arrow') ?></button>
      </form>

      <div class="rise mt-7 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-ink-300" style="--d:.24s">
        <a href="<?= e(tel_link()) ?>" class="inline-flex items-center gap-2 font-semibold text-white hover:text-sun"><?= icon('phone', 'h-4 w-4 text-sun') ?>Call Now · <?= e($B['phone_display']) ?></a>
        <a href="https://wa.me/<?= e($B['whatsapp']) ?>" target="_blank" rel="noopener" class="inline-flex items-center gap-2 font-semibold text-white hover:text-[#5BE08F]"><?= icon('whatsapp', 'h-4 w-4 text-[#1FAF5A]') ?>WhatsApp Us</a>
        <span class="inline-flex items-center gap-2"><span class="led led-off" data-open-led aria-hidden="true"></span><span data-open-text data-open="Open now · " data-closed="Closed now · "></span><?= e($B['hours_display']) ?></span>
      </div>
    </div>

    <!-- capsule images -->
    <div class="relative mx-auto grid w-full max-w-[500px] grid-cols-2 gap-4 sm:gap-5" data-hero-art>
      <div class="wipe capsule overflow-hidden shadow-lift ring-4 ring-white/10" style="--d:.15s" data-float="-10">
        <?= img('bench', ['class' => 'aspect-[9/15] img-cover object-[40%_50%]', 'eager' => true, 'priority' => true, 'sizes' => '(min-width:1024px) 240px, 46vw']) ?>
      </div>
      <div class="wipe relative mt-16 sm:mt-24" style="--d:.3s" data-float="10">
        <span class="absolute -top-5 left-1/2 z-10 grid h-14 w-14 -translate-x-1/2 place-items-center rounded-full bg-sun text-ink-950 shadow-sun ring-4 ring-ink-950" aria-hidden="true"><?= icon('tool', 'h-6 w-6') ?></span>
        <div class="capsule overflow-hidden shadow-lift ring-4 ring-white/10">
          <?= img('boardtech', ['class' => 'aspect-[9/15] img-cover object-[30%_50%]', 'eager' => true, 'sizes' => '(min-width:1024px) 240px, 46vw']) ?>
        </div>
      </div>
      <div class="rise absolute -left-2 bottom-8 flex items-center gap-3 rounded-full bg-white py-2 pl-2 pr-5 shadow-lift ring-1 ring-ink-100 sm:-left-8" style="--d:.5s">
        <span class="grid h-10 w-10 place-items-center rounded-full bg-signal text-white"><?= icon('home', 'h-5 w-5') ?></span>
        <span class="leading-tight"><span class="block font-display text-sm font-bold text-ink-950">Repaired at home</span><span class="block text-[12px] text-ink-500">No need to carry your TV</span></span>
      </div>
    </div>
  </div>
</section>

<!-- ================= SERVICES ================= -->
<section class="bg-white py-20 lg:py-28" aria-labelledby="services-title">
  <div class="wrap">
    <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between" data-reveal>
      <div>
        <span class="chip">What we do</span>
        <h2 id="services-title" class="h-lg mt-4">TV Repair Services We Offer</h2>
        <p class="mt-3 max-w-2xl text-ink-500"><?= e($sec['TV Repair Services We Offer']) ?></p>
      </div>
    </div>
    <div class="mt-10"><?php partial('services-list'); ?></div>
  </div>
</section>

<!-- ================= COMMON TV PROBLEMS ================= -->
<section class="relative isolate overflow-hidden bg-ink-950 py-20 text-white lg:py-24" aria-labelledby="problems-title">
  <div class="absolute inset-0 -z-10 opacity-[.18]" aria-hidden="true"><?= img('motherboard', ['class' => 'img-cover', 'alt' => '', 'sizes' => '100vw']) ?></div>
  <div class="absolute inset-0 -z-10 bg-gradient-to-r from-ink-950 via-ink-950/90 to-ink-950/60" aria-hidden="true"></div>
  <div class="wrap grid items-center gap-12 lg:grid-cols-[1fr_1.15fr] lg:gap-16">
    <div data-reveal>
      <span class="chip chip-dark">Home visits</span>
      <h2 id="problems-title" class="h-lg mt-5 !text-white">Doorstep TV Repair Near You</h2>
      <p class="mt-4 max-w-md leading-relaxed text-ink-300"><?= e($sec['Doorstep TV Repair Near You']) ?></p>
      <div class="mt-8 flex flex-wrap gap-3">
        <a href="/contact" class="btn btn-sun">Book Your TV Repair <?= icon('arrow', 'arrow') ?></a>
        <a href="https://wa.me/<?= e($B['whatsapp']) ?>" target="_blank" rel="noopener" class="btn btn-line-dark"><?= icon('whatsapp') ?>WhatsApp Us</a>
      </div>
    </div>

    <ul class="space-y-3.5" data-stagger>
      <?php
      $problems = [
          ['Sound but no picture', 'Most common', 'strips', 'LED backlight strips or backlight driver', 'tv-backlight-repair', 'Backlight repair'],
          ['Lines or patches on the screen', 'Display', 'backpanel', 'Loose ribbon cable, T-con board or panel', 'tv-screen-repair', 'Screen repair'],
          ['TV not turning on / blinking light', 'Power', 'psu', 'Power supply board or main board fault', 'tv-motherboard-repair', 'Board repair'],
          ['Stuck on logo or Wi-Fi not working', 'Smart TV', 'smarttv', 'Software, memory chip or Wi-Fi module', 'smart-tv-repair', 'Smart TV repair'],
      ];
      foreach ($problems as [$t, $tag, $im, $cause, $sl, $fix]): ?>
      <li>
        <a href="/services/<?= e($sl) ?>" class="group grid grid-cols-[104px_1fr] gap-4 rounded-lg bg-white p-2.5 text-ink-950 shadow-lift transition hover:-translate-y-0.5 sm:grid-cols-[150px_1fr]">
          <span class="relative min-h-[104px] overflow-hidden rounded-md">
            <?= img($im, ['class' => 'absolute inset-0 img-cover transition duration-500 group-hover:scale-105', 'sizes' => '150px']) ?>
            <span class="absolute left-1.5 top-1.5 rounded bg-sun px-1.5 py-0.5 text-[9.5px] font-bold uppercase tracking-wide text-ink-950"><?= e($tag) ?></span>
          </span>
          <span class="flex min-w-0 flex-col py-1.5 pr-2">
            <span class="flex items-start justify-between gap-3"><span class="font-display text-[1rem] font-bold leading-snug sm:text-[1.0625rem]"><?= e($t) ?></span><?= icon('arrow', 'mt-1 h-4 w-4 shrink-0 text-ink-400 transition group-hover:translate-x-1 group-hover:text-signal') ?></span>
            <span class="mt-1 text-[12.5px] leading-snug text-ink-500">Likely cause: <?= e($cause) ?></span>
            <span class="mt-auto flex items-center justify-between gap-3 pt-3 text-[12px]"><span class="text-ink-400">Fix</span><span class="font-display text-[0.95rem] font-bold text-signal-600"><?= e($fix) ?></span></span>
          </span>
        </a>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>


<!-- ================= TV BRANDS ================= -->
<section class="overflow-hidden bg-white py-20 lg:py-24" aria-labelledby="brands-title">
  <div class="wrap text-center" data-reveal>
    <span class="chip">Brands</span>
    <h2 id="brands-title" class="h-lg mx-auto mt-5 max-w-2xl">TV Brands We Repair</h2>
    <p class="mx-auto mt-4 max-w-xl text-ink-500"><?= e($sec['TV Brands We Repair']) ?></p>
  </div>
  <div class="mt-12 space-y-4">
    <div class="marquee overflow-hidden py-2">
      <ul class="marquee-track flex w-max gap-4 px-2">
        <?php for ($r = 0; $r < 2; $r++): foreach ($B['brands'] as $key => $label): ?>
        <li class="flex h-16 w-[170px] items-center justify-center rounded-full border border-ink-100 bg-white px-6 shadow-card" <?= $r ? 'aria-hidden="true"' : '' ?>>
          <img src="/assets/images/brands/<?= e($key) ?>-tv-repair.webp" width="360" height="132" loading="lazy" decoding="async" alt="<?= $r ? '' : e($label) . ' TV repair' ?>" class="max-h-8 w-auto object-contain">
        </li>
        <?php endforeach; endfor; ?>
      </ul>
    </div>
    <div class="marquee overflow-hidden py-2" aria-hidden="true">
      <ul class="marquee-track marquee-rev flex w-max gap-4 px-2">
        <?php
        $chips = [['bulb', 'Backlight faults'], ['screen', 'Screen lines'], ['chip', 'Board repair'], ['wifi', 'Smart TV issues'], ['tool', 'Installation'], ['mount', 'Wall mounting'], ['tv', 'No picture'], ['monitor', 'LCD repair']];
        $tones = ['bg-ink-950 text-white', 'bg-sun text-ink-950', 'bg-signal text-white', 'bg-signal-50 text-signal'];
        for ($r = 0; $r < 2; $r++): foreach ($chips as $ci => [$ic, $label]): ?>
        <li class="flex items-center gap-3 rounded-full border border-ink-100 bg-white py-2 pl-2 pr-6 shadow-card">
          <span class="grid h-10 w-10 place-items-center rounded-full <?= $tones[$ci % 4] ?>"><?= icon($ic, 'h-[18px] w-[18px]') ?></span>
          <span class="whitespace-nowrap font-display font-semibold text-ink-900"><?= e($label) ?></span>
        </li>
        <?php endforeach; endfor; ?>
      </ul>
    </div>
  </div>
</section>

<!-- ================= REVIEWS ================= -->
<section class="border-t border-ink-100 bg-white py-20 lg:py-24" aria-labelledby="reviews-title">
  <div class="wrap grid gap-12 lg:grid-cols-[0.85fr_2fr] lg:gap-16">
    <div class="lg:sticky lg:top-28 lg:self-start" data-reveal>
      <p class="eyebrow">Our work</p>
      <h2 id="reviews-title" class="h-lg mt-4">Recent TV Repairs &amp; Customer Feedback</h2>
      <p class="mt-4 leading-relaxed text-ink-500"><?= e($sec['Recent TV Repairs & Customer Feedback']) ?></p>
      <?php if ($rating): ?>
      <div class="mt-7 flex items-center gap-4 border-t border-ink-100 pt-6">
        <span class="font-display text-4xl font-bold text-ink-950"><?= e($rating['value']) ?></span>
        <span class="text-[12.5px] leading-snug text-ink-500">Average rating from <?= e($rating['count']) ?> customer reviews</span>
      </div>
      <?php endif; ?>
    </div>

    <?php if ($reviews): ?>
    <ul class="grid gap-x-12 sm:grid-cols-2" data-stagger>
      <?php foreach ($reviews as $rv):
        $initials = implode('', array_map(fn($w) => mb_substr($w, 0, 1), array_slice(explode(' ', $rv['name']), 0, 2))); ?>
      <li class="border-b border-ink-100 py-7">
        <?php if (!empty($rv['title'])): ?><p class="font-display font-bold text-ink-950"><?= e($rv['title']) ?></p><?php endif; ?>
        <blockquote class="mt-2 text-[0.9375rem] leading-relaxed text-ink-600">“<?= e($rv['quote']) ?>”</blockquote>
        <p class="mt-5 flex items-center gap-3">
          <span class="grid h-10 w-10 place-items-center rounded-full bg-ink-950 font-display text-xs font-bold text-white"><?= e(mb_strtoupper($initials)) ?></span>
          <span class="leading-tight"><span class="block font-display text-sm font-bold text-ink-950"><?= e($rv['name']) ?></span><?php if (!empty($rv['area'])): ?><span class="block text-[12px] text-ink-500"><?= e($rv['area']) ?></span><?php endif; ?></span>
        </p>
      </li>
      <?php endforeach; ?>
    </ul>
    <?php else: ?>
    <div class="grid gap-5 sm:grid-cols-2" data-stagger>
      <a href="<?= e($B['map_link']) ?>" target="_blank" rel="noopener" class="group flex flex-col rounded-xl border border-ink-100 bg-paper p-8 transition hover:border-ink-950">
        <span class="grid h-12 w-12 place-items-center rounded-full bg-white text-signal shadow-card"><?= icon('pin', 'h-6 w-6') ?></span>
        <h3 class="mt-6 font-display text-xl font-bold">Read customer feedback on Google</h3>
        <p class="mt-2 text-[0.9375rem] leading-relaxed text-ink-500">See what customers say about <?= e($B['name']) ?> on our Google Maps listing.</p>
        <span class="mt-auto inline-flex items-center gap-2 pt-6 font-display font-semibold text-ink-950 group-hover:text-signal-600">Open Google Maps <?= icon('arrow-up-right', 'h-4 w-4') ?></span>
      </a>
      <a href="/gallery" class="group flex flex-col rounded-xl bg-ink-950 p-8 text-white">
        <span class="grid h-12 w-12 place-items-center rounded-full bg-sun text-ink-950"><?= icon('expand', 'h-6 w-6') ?></span>
        <h3 class="mt-6 font-display text-xl font-bold !text-white">See our repair gallery</h3>
        <p class="mt-2 text-[0.9375rem] leading-relaxed text-ink-300">Photos of real television repair work from our workshop and repair bench.</p>
        <span class="mt-auto inline-flex items-center gap-2 pt-6 font-display font-semibold group-hover:text-sun">Open the repair gallery <?= icon('arrow', 'h-4 w-4') ?></span>
      </a>
    </div>
    <?php endif; ?>
  </div>
</section>

<!-- ================= AREAS ================= -->
<section class="bg-paper py-20 lg:py-24" aria-labelledby="areas-title">
  <div class="wrap">
    <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between" data-reveal>
      <div>
        <span class="chip">Home visits</span>
        <h2 id="areas-title" class="h-lg mt-4">Areas We Serve</h2>
        <p class="mt-3 max-w-2xl text-ink-500"><?= e($sec['Areas We Serve']) ?></p>
      </div>
      <a href="/service-areas" class="btn btn-signal shrink-0">View All Areas <?= icon('arrow', 'arrow') ?></a>
    </div>
    <ul class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-5" data-stagger>
      <?php foreach (['gaur-city', 'gaur-city-2', 'ek-murti-chowk', 'crossing-republik', 'bisrakh'] as $ar): ?>
      <li><a href="/led-tv-repair-<?= e($ar) ?>" class="group flex h-full items-center justify-between gap-3 rounded-xl border border-ink-100 bg-white p-5 shadow-card transition hover:-translate-y-0.5 hover:border-signal">
        <span class="flex items-center gap-3"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-signal-50 text-signal"><?= icon('pin', 'h-5 w-5') ?></span><span class="font-display font-bold text-ink-950"><?= e($AREAS[$ar]['name']) ?></span></span>
        <?= icon('arrow', 'h-4 w-4 shrink-0 text-ink-300 transition group-hover:translate-x-1 group-hover:text-signal') ?>
      </a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<!-- ================= FAQ ================= -->
<section class="bg-white py-20 lg:py-28" aria-labelledby="faq-title">
  <div class="wrap grid gap-12 lg:grid-cols-[0.85fr_1.6fr] lg:gap-20">
    <div class="lg:sticky lg:top-28 lg:self-start" data-reveal>
      <p class="eyebrow">Questions</p>
      <h2 id="faq-title" class="h-lg mt-4">Frequently Asked Questions</h2>
      <a href="https://wa.me/<?= e($B['whatsapp']) ?>" target="_blank" rel="noopener" class="mt-7 flex w-fit items-center gap-3">
        <span class="grid h-11 w-11 place-items-center rounded-full bg-white text-[#1FAF5A] shadow-card"><?= icon('whatsapp', 'h-5 w-5') ?></span>
        <span class="leading-tight"><span class="block text-[10.5px] font-semibold uppercase tracking-[0.14em] text-ink-400">WhatsApp us</span><span class="block font-display text-lg font-bold text-ink-950"><?= e($B['phone_display']) ?></span></span>
      </a>
    </div>
    <div data-reveal>
      <?php partial('faq', ['faqs' => $copy['faqs']]); ?>
    </div>
  </div>
</section>

<?php partial('related-links', ['copy' => $copy, 'skip' => ['/led-tv-repair-gaur-city', '/led-tv-repair-gaur-city-2', '/led-tv-repair-ek-murti-chowk', '/led-tv-repair-crossing-republik', '/led-tv-repair-bisrakh', '/service-areas']]); ?>

<!-- ================= CTA ================= -->
<?php partial('cta', ['label' => $copy['cta'], 'bg' => '#F3F5F9']); ?>

<?php include INC . '/footer.php'; ?>
