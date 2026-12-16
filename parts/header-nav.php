<?php
/**
 * ヘッダーのメニュー（PCのナビ＋SPのハンバーガーメニュー）
 *
 * header.php（下層ページ）と header-top.php（トップページ）で共通。
 * $args['sub_page'] が true のとき、下層ページ用の配色（緑の文字）にする。
 *
 * 業種別LPを追加したときは、下の $programs に1行足す。
 */

$sub_page = !empty($args['sub_page']);

// 業界特化型現地育成プログラム（業種別LP）
$programs = array(
  array('label' => '造船業向け', 'url' => home_url('/lp/shipbuilding/')),
  array('label' => '介護施設向け', 'url' => home_url('/lp/care/')),
);

// メニュー（日本語＋英語）
$menu = array(
  array('jp' => '会社概要', 'en' => 'COMPANY', 'url' => home_url('/company/')),
  array('jp' => 'お知らせ', 'en' => 'NEWS', 'url' => home_url('/news/')),
  array('jp' => '採用情報', 'en' => 'RECRUIT', 'url' => 'https://www.wantedly.com/companies/kurofune-inc', 'external' => true),
  array('jp' => 'お問い合わせ', 'en' => 'CONTACT', 'url' => home_url('/contact/')),
);
?>
<nav class="header-nav<?php echo $sub_page ? ' sub-page' : ''; ?>" aria-label="メインメニュー">
  <ul>
    <li class="menu-item has-dropdown">
      <button type="button" class="menu-link dropdown-toggle" aria-expanded="false" aria-controls="header-program-menu">
        <span class="menu-jp">業界特化型現地育成プログラム</span>
        <span class="menu-en">PROGRAM</span>
      </button>
      <ul class="dropdown" id="header-program-menu">
        <?php foreach ($programs as $program) : ?>
          <li><a href="<?php echo esc_url($program['url']); ?>"><?php echo esc_html($program['label']); ?></a></li>
        <?php endforeach; ?>
      </ul>
    </li>
    <?php foreach ($menu as $item) : ?>
      <li class="menu-item">
        <a class="menu-link" href="<?php echo esc_url($item['url']); ?>"<?php echo !empty($item['external']) ? ' target="_blank" rel="noopener"' : ''; ?>>
          <span class="menu-jp"><?php echo esc_html($item['jp']); ?></span>
          <span class="menu-en"><?php echo esc_html($item['en']); ?></span>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
</nav>
<div class="hamburger-menu<?php echo $sub_page ? ' sub-page-humburger' : ''; ?>">
  <button class="hamburger-overlay" aria-label="メニュー" aria-controls="overlay-menu" aria-expanded="false">
    <span class="hamburger-overlay__line"></span>
    <span class="hamburger-overlay__line"></span>
    <span class="hamburger-overlay__line"></span>
  </button>

  <nav id="overlay-menu" class="nav-overlay" aria-hidden="true">
    <div class="nav-overlay__content">
      <ul class="nav-overlay__list">
        <li class="nav-overlay__item">
          <a href="<?php echo esc_url(home_url('/')); ?>" class="nav-overlay__link">
            <span class="menu-jp">ホーム</span>
            <span class="menu-en">HOME</span>
          </a>
        </li>
        <li class="nav-overlay__item">
          <p class="nav-overlay__link nav-overlay__heading">
            <span class="menu-jp">業界特化型現地育成プログラム</span>
            <span class="menu-en">PROGRAM</span>
          </p>
          <ul class="nav-overlay__sub">
            <?php foreach ($programs as $program) : ?>
              <li><a href="<?php echo esc_url($program['url']); ?>"><?php echo esc_html($program['label']); ?></a></li>
            <?php endforeach; ?>
          </ul>
        </li>
        <?php foreach ($menu as $item) : ?>
          <li class="nav-overlay__item">
            <a href="<?php echo esc_url($item['url']); ?>" class="nav-overlay__link"<?php echo !empty($item['external']) ? ' target="_blank" rel="noopener"' : ''; ?>>
              <span class="menu-jp"><?php echo esc_html($item['jp']); ?></span>
              <span class="menu-en"><?php echo esc_html($item['en']); ?></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </nav>
</div>
