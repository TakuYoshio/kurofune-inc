<?php
/**
 * Feature（KUROFUNE PASSPORT の各機能）のモックアップ
 *
 * ふだんは端末の画像に「点線の枠（見せたい部分）」と「その部分を拡大したカード」を重ねて表示。
 * 「拡大して見る」ボタン（または端末・カード）を押すと、画面全体をポップアップで大きく表示する
 * （ポップアップの器は index.php の #feature-lightbox、動きは js/feature-zoom.js）。
 *
 * 画面の画像を差し替えるときは images/feature/screen-{key}.webp（画面全体）と
 * images/feature/zoom-{key}.webp（拡大カード）を置き換える。
 *
 * $args['key']  機能のキー（chat / buddy / dashboard / document / learning）
 * $args['type'] phone（スマホアプリ）または laptop（PCの管理画面）
 * $args['img']  ふだん表示する端末込みの画像（テーマ内のパス）
 * $args['alt']  代替テキスト
 * $args['mark'] 点線の枠の位置 [left, top, width, height]（画像に対する %）
 * $args['zoom'] 拡大カードの位置 [left, top, width]（画像に対する %）
 */
$key  = $args['key'];
$type = isset($args['type']) ? $args['type'] : 'phone';
$alt  = isset($args['alt']) ? $args['alt'] : '';
$mark = $args['mark'];
$zoom = $args['zoom'];

$screen_path = 'images/feature/screen-' . $key . '.webp';
$zoom_path   = 'images/feature/zoom-' . $key . '.webp';
$screen_url  = get_theme_file_uri($screen_path) . '?ver=' . filemtime(get_theme_file_path($screen_path));
$zoom_url    = get_theme_file_uri($zoom_path) . '?ver=' . filemtime(get_theme_file_path($zoom_path));
list($zw, $zh) = getimagesize(get_theme_file_path($zoom_path));

$open_attrs = sprintf(
  'data-feature-zoom data-type="%s" data-src="%s" data-alt="%s"',
  esc_attr($type),
  esc_url($screen_url),
  esc_attr($alt)
);
?>
<div class="feature-mock feature-mock--<?php echo esc_attr($type); ?>">
  <button type="button" class="feature-mock__device" <?php echo $open_attrs; ?> aria-label="<?php echo esc_attr($alt); ?>の画面を拡大して見る">
    <img src="<?php echo esc_url(get_theme_file_uri($args['img']) . '?ver=' . filemtime(get_theme_file_path($args['img']))); ?>" alt="<?php echo esc_attr($alt); ?>" loading="lazy">
  </button>
  <span class="feature-mock__mark" aria-hidden="true" style="left:<?php echo (float) $mark[0]; ?>%;top:<?php echo (float) $mark[1]; ?>%;width:<?php echo (float) $mark[2]; ?>%;height:<?php echo (float) $mark[3]; ?>%;"></span>
  <button type="button" class="feature-mock__zoom" <?php echo $open_attrs; ?> tabindex="-1" aria-hidden="true" style="left:<?php echo (float) $zoom[0]; ?>%;top:<?php echo (float) $zoom[1]; ?>%;width:<?php echo (float) $zoom[2]; ?>%;aspect-ratio:<?php echo (int) $zw; ?>/<?php echo (int) $zh; ?>;">
    <img src="<?php echo esc_url($zoom_url); ?>" alt="" loading="lazy">
  </button>
  <button type="button" class="feature-mock__open" <?php echo $open_attrs; ?>>
    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="2"/><path d="M16 16l4 4M11 8v6M8 11h6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
    <span>拡大して見る</span>
  </button>
</div>
