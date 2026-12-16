<?php /*?>
Googleの同意モード（v2）の初期設定。GTMより前に読み込むこと。
Cookieバナーで同意されるまでは計測・広告のCookieを使わない（denied）。
同意済み（localStorage に kurofune_cookie_consent = granted）ならすぐに granted にする。
バナーの表示・ボタンの処理は parts/cookie-banner.php と js/cookie-consent.js。
<?php */?>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('consent', 'default', {
    ad_storage: 'denied',
    ad_user_data: 'denied',
    ad_personalization: 'denied',
    analytics_storage: 'denied',
    wait_for_update: 500
  });
  try {
    if (localStorage.getItem('kurofune_cookie_consent') === 'granted') {
      gtag('consent', 'update', {
        ad_storage: 'granted',
        ad_user_data: 'granted',
        ad_personalization: 'granted',
        analytics_storage: 'granted'
      });
    }
  } catch (e) {}
</script>
