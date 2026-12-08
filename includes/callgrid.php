<?php if (!empty($config['callgrid_organization_id']) && !empty($config['callgrid_campaign_source_id'])): ?>
<script>
// CallGrid: every .js-call link starts on the static number from config.php
// and switches to the pool tracking number as soon as CallGrid assigns one.
(function () {
  function applyNumber(number) {
    var tel = String(number).replace(/[^0-9+]/g, '');
    if (!tel) return;
    document.querySelectorAll('.js-call').forEach(function (el) {
      el.href = 'tel:' + tel;
    });
    var digits = tel.replace(/\D/g, '');
    if (digits.length === 11 && digits.charAt(0) === '1') digits = digits.slice(1);
    var pretty = digits.length === 10
      ? '(' + digits.slice(0, 3) + ') ' + digits.slice(3, 6) + '-' + digits.slice(6)
      : number;
    document.querySelectorAll('.js-phone-display').forEach(function (el) {
      el.textContent = pretty;
    });
  }

  document.addEventListener('callgrid:numberAssigned', function (event) {
    if (event.detail && event.detail.phoneNumber) applyNumber(event.detail.phoneNumber);
  });

  function loadCallGrid() {
    if (document.querySelector('script[src*="callgrid.com"]')) return;
    var script = document.createElement('script');
    script.src = 'https://cdn.callgrid.com/callgrid.js';
    script.dataset.organizationId = <?= json_encode($config['callgrid_organization_id']) ?>;
    script.dataset.campaignSourceId = <?= json_encode($config['callgrid_campaign_source_id']) ?>;
    script.async = true;
    document.head.appendChild(script);
  }

  // The whole page is a call CTA, so load right away: the tracking number
  // needs to be on the buttons before the visitor taps one.
  loadCallGrid();
})();
</script>
<?php endif; ?>
