    <?php /*?>KUROFUNE WORK のバナー（全ページ共通・フッターCTAの上）<?php */?>
    <?php get_template_part('parts/app-banner'); ?>
    <div id="cta">
      <div class="cta-container">
        <div class="cta-buttons">
          <a href="https://www.wantedly.com/companies/kurofune-inc" class="btn white" target="_blank">
            <div class="btn-text">
              <div class="btn-text-en">RECRUIT</div>
              <div class="btn-text-jp">私たちと一緒に世界を繋げませんか？</div>
            </div>
            <img src="<?php echo get_theme_file_uri('images/arrow-green.svg'); ?>" alt="arrow">
          </a>
          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn white">
            <div class="btn-text">
              <div class="btn-text-en">CONTACT</div>
              <div class="btn-text-jp">お気軽にお問い合わせください</div>
            </div>
            <img src="<?php echo get_theme_file_uri('images/arrow-green.svg'); ?>" alt="arrow">
          </a>
        </div>
        <div class="cta-obj">
          <img src="<?php echo get_theme_file_uri('images/cta-KUROFUNE.svg'); ?>" alt="">
        </div>
      </div>
    </div>
    <!-- Footer -->
    <footer id="footer" class="footer-obj">
      <div class="footer-obj women">
        <img src="<?php echo get_theme_file_uri('images/footer-obj-women.svg'); ?>" alt="Footer Object">
      </div>
      <div class="footer-obj ship">
        <img src="<?php echo get_theme_file_uri('images/footer-obj-ship.svg'); ?>" alt="Footer Object">
      </div>
      <div class="footer-container">
        <div class="info">
          <a href="/" class="logo">
            <img src="<?php echo get_theme_file_uri('images/Logo-white.svg'); ?>" alt="KUROFUNE Logo">
          </a>
          <div class="address">
            <p class="p-03">
              〒460-0008<br>
              愛知県名古屋市中区栄1丁目10-29<br>
              伏見FGビルディング8階
            </p>
          </div>
          <?php get_template_part('parts/sns-links'); ?>
        </div>
        <div class="footer-menu">
          <div class="menu">
            <div class="menu-program menu-item">
              <p class="p-03 menu-program-title">業界特化型現地育成プログラム</p>
              <ul class="menu-program-list">
                <?php foreach (kurofune_programs() as $program) : ?>
                  <li class="menu-item"><a href="<?php echo esc_url($program['url']); ?>"><p class="p-03"><?php echo esc_html($program['label']); ?></p></a></li>
                <?php endforeach; ?>
              </ul>
            </div>
            <ul class="menu-main">
              <li class="menu-item"><a href="<?php echo esc_url(home_url('/company/')); ?>">
                <p class="p-03">
                  会社概要
                </p>
              </a></li>
              <li class="menu-item"><a href="https://prtimes.jp/main/html/searchrlp/company_id/48531" target="_blank">
                <p class="p-03">
                  新着情報
                </p>
              </a></li>
              <li class="menu-item"><a href="https://www.wantedly.com/companies/kurofune-inc" target="_blank">
                <p class="p-03">
                  採用情報
                </p>
              </a></li>
              <li class="menu-item"><a href="<?php echo esc_url(home_url('/contact/')); ?>">
                <p class="p-03">
                  お問い合わせ
                </p>
              </a></li>
            </ul>
          </div>
        </div>
      </div>
      <div class="footer-legal">
        <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">プライバシーポリシー</a>
      </div>
      <div class="copy-write">
        <small>
          &copy; KUROFUNE INC.
        </small>
      </div>
    </footer>
  </div>
  <?php get_template_part('parts/cookie-banner'); ?>
  <?php wp_footer(); ?>
  <script src="<?php echo get_theme_file_uri('js/main.js'); ?>"></script>
  <?php if (is_front_page()) : ?>
    <script src="<?php echo get_theme_file_uri('js/feature-zoom.js'); ?>?ver=<?php echo esc_attr(filemtime(get_theme_file_path('js/feature-zoom.js'))); ?>"></script>
  <?php endif; ?>
</body>
</html>