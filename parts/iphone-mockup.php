<?php
/**
 * iPhone（Pro系・Dynamic Island）のモックアップ。枠はCSSで描画（css/common.scss の .iphone）
 *
 * $args['src'] 画面の画像（テーマ内のパス）。縦横比 約 9:19.5 の縦長スクリーンショット
 * $args['alt'] 代替テキスト
 */
$src = isset($args['src']) ? $args['src'] : 'images/app/kurofune-work-screen.webp';
$alt = isset($args['alt']) ? $args['alt'] : '';
?>
<div class="iphone">
  <span class="iphone__btn iphone__btn--action" aria-hidden="true"></span>
  <span class="iphone__btn iphone__btn--vol-up" aria-hidden="true"></span>
  <span class="iphone__btn iphone__btn--vol-down" aria-hidden="true"></span>
  <span class="iphone__btn iphone__btn--power" aria-hidden="true"></span>
  <div class="iphone__body">
    <div class="iphone__screen">
      <img src="<?php echo esc_url(get_theme_file_uri($src)); ?>?ver=<?php echo esc_attr(filemtime(get_theme_file_path($src))); ?>" alt="<?php echo esc_attr($alt); ?>" loading="lazy">
      <span class="iphone__island" aria-hidden="true"></span>
      <span class="iphone__glare" aria-hidden="true"></span>
    </div>
  </div>
</div>
