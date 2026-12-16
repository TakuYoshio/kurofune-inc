// Cookie同意バナー
// 初期設定（denied）は parts/consent-default.php で GTM より前に行っている
(function () {
  var KEY = 'kurofune_cookie_consent';
  var banner = document.getElementById('cookie-banner');
  if (!banner) return;

  var saved = null;
  try {
    saved = localStorage.getItem(KEY);
  } catch (e) {}
  if (saved === 'granted' || saved === 'denied') return;

  banner.hidden = false;

  banner.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-cookie-consent]');
    if (!btn) return;
    var value = btn.getAttribute('data-cookie-consent') === 'granted' ? 'granted' : 'denied';

    if (typeof window.gtag === 'function') {
      window.gtag('consent', 'update', {
        ad_storage: value,
        ad_user_data: value,
        ad_personalization: value,
        analytics_storage: value
      });
    }
    // GTMのトリガーで使えるようにイベントも送る
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({ event: 'cookie_consent_update', cookie_consent: value });

    try {
      localStorage.setItem(KEY, value);
    } catch (e) {}
    banner.hidden = true;
  });
})();
