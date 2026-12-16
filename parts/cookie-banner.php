<?php /*?>
Cookie同意バナー（全ページ共通・画面下に固定）
同意／拒否を選ぶと localStorage に保存し、以後は表示しない。処理は js/cookie-consent.js
<?php */?>
<div class="cookie-banner" id="cookie-banner" role="region" aria-label="Cookieの利用について" hidden>
  <div class="cookie-banner__inner">
    <p class="cookie-banner__text">
      当サイトでは、アクセス状況の分析や広告配信のためにCookieを使用しています。「同意する」を押すと、Cookieの使用に同意したものとみなします。詳しくは<a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">プライバシーポリシー</a>をご覧ください。
    </p>
    <div class="cookie-banner__buttons">
      <button type="button" class="cookie-banner__btn cookie-banner__btn--reject" data-cookie-consent="denied">拒否する</button>
      <button type="button" class="cookie-banner__btn cookie-banner__btn--accept" data-cookie-consent="granted">同意する</button>
    </div>
  </div>
</div>
<script src="<?php echo esc_url(get_theme_file_uri('js/cookie-consent.js')); ?>?ver=<?php echo esc_attr(filemtime(get_theme_file_path('js/cookie-consent.js'))); ?>"></script>
