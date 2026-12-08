<?php
require __DIR__ . '/includes/bootstrap.php';

$check = '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 6 9 17l-5-5" stroke="#16a34a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
$phoneIcon = '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6.6 10.8c1.6 3 3.9 5.3 6.9 6.9l2.3-2.3c.4-.4 1-.6 1.6-.4 1 .3 2 .5 3 .5.8 0 1.6.7 1.6 1.6V20c0 .9-.7 1.6-1.6 1.6C10.5 21.6 2.4 13.5 2.4 3.6 2.4 2.7 3.1 2 4 2h2.9c.9 0 1.6.7 1.6 1.6 0 1 .2 2 .5 3 .2.6 0 1.2-.4 1.6l-2 2.2Z" stroke="white" stroke-width="2" stroke-linejoin="round"/></svg>';

// Visible phone number; includes/callgrid.php swaps the text when a tracking number is assigned.
$num = '<span class="js-phone-display">' . e($phoneDisplay) . '</span>';

$situations = [
    'Burst pipes &amp; plumbing leaks',
    'Flooded basement / crawlspace',
    'Storm &amp; roof leak water intrusion',
    'Wet drywall, ceilings, warped floors',
    'Sewage backup &amp; contaminated water',
];

$whenYouCall = [
    'Describe the issue (leak / flood / storm)',
    'Confirm your location &amp; property type',
    'Get pricing &amp; next steps immediately',
    'Help with insurance questions (if needed)',
];

$photos = [
    ['https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=1400&q=80', 'Cleanup technician in protective gear'],
    ['https://images.unsplash.com/photo-1547683905-f686c993aae5?auto=format&fit=crop&w=1400&q=80', 'Flooding after a storm'],
    ['https://images.unsplash.com/photo-1600585152220-90363fe7e115?auto=format&fit=crop&w=1400&q=80', 'Home interior after restoration'],
];
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($config['page_title']) ?></title>
  <meta name="description" content="<?= e($config['meta_description']) ?>">
  <meta name="robots" content="index, follow">
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= e($config['page_title']) ?>">
  <meta property="og:description" content="<?= e($config['meta_description']) ?>">
  <meta property="og:site_name" content="<?= e($config['site_name']) ?>">
  <link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg">
  <meta name="theme-color" content="#e10600">
  <link rel="preconnect" href="https://images.unsplash.com">
  <link rel="stylesheet" href="assets/css/style.css">
  <?php include __DIR__ . '/includes/tracking-head.php'; ?>
</head>
<body>

<div class="wd2-wrap">
  <div class="wd2-container">

    <!-- HERO -->
    <section class="wd2-hero">
      <div class="wd2-hero-inner">
        <div class="wd2-badge">
          <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M12 2s7 6.2 7 12.2A7 7 0 1 1 5 14.2C5 8.2 12 2 12 2Z" stroke="white" stroke-width="2"/>
            <path d="M9.8 15.5c.7 1.7 2.2 2.5 4.4 2.5" stroke="white" stroke-width="2" stroke-linecap="round"/>
          </svg>
          24/7 EMERGENCY • FAST RESPONSE • FREE PHONE QUOTE
        </div>

        <h1 class="wd2-h1">Emergency Water Damage Cleanup &amp; Restoration</h1>
        <p class="wd2-sub">
          If you have a leak, flood, or water intrusion — call now. A restoration specialist will guide you over the phone and help arrange fast local service.
        </p>

        <div class="wd2-ctaRow">
          <a class="wd2-call js-call" href="<?= e($telHref) ?>">
            <?= $phoneIcon ?>
            Call <?= $num ?>
          </a>
          <a class="wd2-secondary js-call" href="<?= e($telHref) ?>">
            Speak to a Specialist
          </a>
        </div>

        <div class="wd2-mini">
          <span>✅ Residential &amp; Commercial</span>
          <span>✅ Insurance Guidance</span>
          <span>✅ Mold Prevention</span>
        </div>
      </div>
    </section>

    <!-- CONTENT GRID -->
    <section class="wd2-grid">
      <div class="wd2-card">
        <h2>Situations We Commonly Handle</h2>
        <p class="wd2-p">Water spreads behind walls and under floors quickly. Calling early can reduce repair costs.</p>
        <ul class="wd2-list">
          <?php foreach ($situations as $item): ?>
            <li><?= $check ?> <?= $item ?></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="wd2-card">
        <h2>What Happens When You Call</h2>
        <p class="wd2-p">A specialist will ask a few quick questions and provide a quote over the phone.</p>
        <ul class="wd2-list">
          <?php foreach ($whenYouCall as $item): ?>
            <li><?= $check ?> <?= $item ?></li>
          <?php endforeach; ?>
        </ul>
        <div class="wd2-card-cta">
          <a class="wd2-call js-call" href="<?= e($telHref) ?>">📞 Call <?= $num ?></a>
          <p class="wd2-p">Available 24/7 • No obligation • Fast response for active emergencies</p>
        </div>
      </div>
    </section>

    <!-- 3 STEPS -->
    <section class="wd2-steps">
      <div class="wd2-step">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 2h8l4 4v16H6V2Z" stroke="#0f172a" stroke-width="2"/><path d="M14 2v6h6" stroke="#0f172a" stroke-width="2"/></svg>
        <b>1) Quick Call</b>
        <p>Tell us what happened and whether water is actively spreading.</p>
      </div>
      <div class="wd2-step">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 12h16" stroke="#0f172a" stroke-width="2" stroke-linecap="round"/><path d="M12 4v16" stroke="#0f172a" stroke-width="2" stroke-linecap="round"/></svg>
        <b>2) Phone Quote</b>
        <p>Get estimated costs and recommended next steps over the phone.</p>
      </div>
      <div class="wd2-step">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 12l2-2 4 4 10-10 2 2-12 12-6-6Z" stroke="#0f172a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        <b>3) Arrange Service</b>
        <p>Local restoration providers may be scheduled quickly for emergencies.</p>
      </div>
    </section>

    <!-- PHOTO STRIP -->
    <section class="wd2-photos">
      <?php foreach ($photos as [$src, $alt]): ?>
        <div class="wd2-photo">
          <img src="<?= e($src) ?>" alt="<?= e($alt) ?>" loading="lazy" decoding="async">
        </div>
      <?php endforeach; ?>
    </section>

    <!-- FINAL CTA -->
    <section class="wd2-card wd2-final">
      <h2>Don’t Wait — Water Damage Gets Worse Fast</h2>
      <p>If you see wet drywall, ceiling stains, or warped floors, call now to reduce mold risk and prevent higher repair costs.</p>
      <a class="wd2-call js-call" href="<?= e($telHref) ?>">📞 Call <?= $num ?></a>
    </section>

    <!-- DISCLAIMER -->
    <div class="wd2-footer">
      <p>
        Disclaimer: This page connects homeowners to independent local restoration providers. Availability varies by location.
        For emergencies, call immediately. Homeowners only. Not for claims older than 30 days.
      </p>
    </div>

  </div>

  <!-- Sticky Mobile Call Bar -->
  <div class="wd2-sticky">
    <div class="wd2-sticky-inner">
      <strong>24/7 Water Damage Help</strong>
      <a class="js-call" href="<?= e($telHref) ?>">
        <?= $phoneIcon ?>
        <?= $num ?>
      </a>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/callgrid.php'; ?>
<script>
  // Fire a conversion event on every call click (only for pixels that are configured).
  document.querySelectorAll('.js-call').forEach(function (el) {
    el.addEventListener('click', function () {
      var phone = el.getAttribute('href').replace(/^tel:/, '');
      try { if (window.fbq) fbq('track', 'Contact'); } catch (e) {}
      try { if (window.gtag) gtag('event', 'click_to_call', { phone: phone }); } catch (e) {}
      try { if (window.ttq) ttq.track('Contact'); } catch (e) {}
    });
  });
</script>
</body>
</html>
