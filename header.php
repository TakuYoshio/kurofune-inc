<!DOCTYPE html>
<html lang="jp">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php get_template_part('parts/consent-default'); ?>
  <?php get_template_part('parts/gtm-head'); ?>
  <link rel="stylesheet" href="<?php echo get_theme_file_uri('css/destyle.css'); ?>">
  <link rel="stylesheet" href="<?php echo get_theme_file_uri('css/common.css'); ?>">
  <link rel="stylesheet" href="<?php echo get_theme_file_uri('css/cookie-banner.css'); ?>">
  <?php /*?>トップページの場合<?php */?>
  <?php if ( is_home() || is_front_page() ) : ?>
    <link rel="stylesheet" href="<?php echo get_theme_file_uri('css/top.css'); ?>">
  <?php endif; ?>
  <?php /*?>固定ページの場合<?php */?>
  <?php if ( is_page('company') ): ?>
    <link rel="stylesheet" href="<?php echo get_theme_file_uri('css/company.css'); ?>">
  <?php endif; ?>
  <?php if ( is_page('contact') ): ?>
    <link rel="stylesheet" href="<?php echo get_theme_file_uri('css/contact.css'); ?>">
  <?php endif; ?>
  <?php if ( is_page('privacy-policy') || kurofune_is_thanks_page() || is_404() ): ?>
    <link rel="stylesheet" href="<?php echo get_theme_file_uri('css/privacy.css'); ?>">
  <?php endif; ?>
  <?php /*?>サンクスページ（業種別含む）は検索結果に表示させない<?php */?>
  <?php if ( kurofune_is_thanks_page() ): ?>
    <meta name="robots" content="noindex, nofollow">
  <?php endif; ?>
  <!-- ============ Google font ============ -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Mochiy+Pop+One&family=Noto+Sans+JP:wght@100..900&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=M+PLUS+1p&display=swap" rel="stylesheet">
  <title><?php echo esc_html(kurofune_seo_title()); ?></title>
  <meta name="description" content="<?php echo esc_attr(KUROFUNE_SEO_DESCRIPTION); ?>">
  <link rel="icon" href="<?php echo get_theme_file_uri('images/favicon/favicon.ico'); ?>" sizes="32x32">
  <link rel="icon" href="<?php echo get_theme_file_uri('images/favicon/favicon.svg'); ?>" type="image/svg+xml">
  <link rel="apple-touch-icon" href="<?php echo get_theme_file_uri('images/favicon/apple-touch-icon.png'); ?>">
  <?php wp_head(); ?>
</head>
<body>
  <?php get_template_part('parts/gtm-body'); ?>
  <div class="wrap">
    <header id="header">
      <div class="header-container">
        <a href="/" class="logo">
          <img src="<?php echo get_theme_file_uri('images/logo-color.svg'); ?>" alt="KUROFUNE Logo">
        </a>
        <?php get_template_part('parts/header-nav', null, array('sub_page' => true)); ?>
      </div>
    </header>