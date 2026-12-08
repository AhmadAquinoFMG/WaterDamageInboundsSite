<script>
// Capture NewsBreak click ID from URL and store in cookie
(function() {
  var urlParams = new URLSearchParams(window.location.search);
  var nbCid = urlParams.get('nb_cid') || urlParams.get('newsbreak_cid');
  if (nbCid) {
    // Store in cookie for 30 days
    var expires = new Date();
    expires.setDate(expires.getDate() + 30);
    document.cookie = "nb_cid=" + encodeURIComponent(nbCid) + "; expires=" + expires.toUTCString() + "; path=/; SameSite=Lax";
  }
})();
</script>

<?php if (!empty($config['ga4_id'])): ?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?= e($config['ga4_id']) ?>"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', <?= json_encode($config['ga4_id']) ?>);
</script>
<?php endif; ?>

<?php if (!empty($config['meta_pixel_id'])): ?>
<script>
!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
document,'script','https://connect.facebook.net/en_US/fbevents.js');
fbq('init', <?= json_encode($config['meta_pixel_id']) ?>);
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none" alt="" src="https://www.facebook.com/tr?id=<?= e($config['meta_pixel_id']) ?>&ev=PageView&noscript=1"></noscript>
<?php endif; ?>

<?php if (!empty($config['newsbreak_pixel_id'])): ?>
<script>
!(function (e, n, t, i, p, a, s) {
  e[i] ||
    (((p = e[i] =
      function () {
        p.process ? p.process.apply(p, arguments) : p.queue.push(arguments);
      }).queue = []),
    (p.t = +new Date()),
    ((a = n.createElement(t)).async = 1),
    (a.src = 'https://static.newsbreak.com/business/tracking/nbpixel.js?t=' + 864e5 * Math.ceil(new Date() / 864e5)),
    (s = n.getElementsByTagName(t)[0]).parentNode.insertBefore(a, s));
})(window, document, 'script', 'nbpix'),
  nbpix('init', <?= json_encode($config['newsbreak_pixel_id']) ?>),
  nbpix('event', 'pageload');
</script>
<?php endif; ?>

<?php if (!empty($config['tiktok_pixel_id'])): ?>
<script>
!function (w, d, t) {
  w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie"],ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e},ttq.load=function(e,n){var i="https://analytics.tiktok.com/i18n/pixel/events.js";ttq._i=ttq._i||{},ttq._i[e]=[],ttq._i[e]._u=i,ttq._t=ttq._t||{},ttq._t[e]=+new Date,ttq._o=ttq._o||{},ttq._o[e]=n||{};var o=document.createElement("script");o.type="text/javascript",o.async=!0,o.src=i+"?sdkid="+e+"&lib="+t;var a=document.getElementsByTagName("script")[0];a.parentNode.insertBefore(o,a)};
  ttq.load(<?= json_encode($config['tiktok_pixel_id']) ?>);
  ttq.page();
}(window, document, 'ttq');
</script>
<?php endif; ?>
