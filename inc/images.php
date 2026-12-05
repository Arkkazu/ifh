<?php
//// テーマ内の相対パスから width/height 属性文字列を生成
// テーマ内の相対パスから src と width/height を返す
function theme_img_wh(string $rel_path): string
{
  $rel_path  = ltrim($rel_path, '/');
  $file_path = get_theme_file_path($rel_path);

  if (!is_readable($file_path)) {
    return '';
  }

  $size = @getimagesize($file_path);
  if (!is_array($size) || empty($size[0]) || empty($size[1])) {
    return '';
  }

  $w = (int) $size[0];
  $h = (int) $size[1];

  // 「@2x」がパス（ファイル名）に含まれる場合は 0.5 倍（切り捨て）
  if (strpos($rel_path, '@2x') !== false) {
    $w = intdiv($w, 2);
    $h = intdiv($h, 2);
  }

  return ' width="' . esc_attr((string) $w) . '" height="' . esc_attr((string) $h) . '"';
}

/**
 * テーマ内の相対パスから src と width/height を返します。
 * src は get_theme_file_uri() を使用し、子テーマ利用時も整合します。
 */
function theme_img_src_wh(string $rel_path): array
{
  $rel_path = ltrim($rel_path, '/');

  $src = esc_url(get_theme_file_uri($rel_path));
  $wh  = theme_img_wh($rel_path);

  return array($src, $wh);
}
//// end テーマ内の相対パスから width/height 属性文字列を生成
/**
 * トップ専用。アップロード内の既存WebP、または生成済みのWebPを返す。
 * 元画像は保持する。WebPが未配備の画像は呼び出し側で代替表示する。
 */
function ifh_front_webp_url(string $url): string
{
  $path = wp_parse_url($url, PHP_URL_PATH);
  if (!is_string($path)) {
    return '';
  }

  $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
  if (!in_array($extension, ['webp', 'jpg', 'jpeg', 'png'], true)) {
    return '';
  }

  $uploads = wp_get_upload_dir();
  $base_path = wp_parse_url($uploads['baseurl'], PHP_URL_PATH);
  if (!is_string($base_path) || !str_starts_with($path, rtrim($base_path, '/') . '/')) {
    return $extension === 'webp' ? $url : '';
  }

  if (wp_parse_url($url, PHP_URL_HOST) !== wp_parse_url($uploads['baseurl'], PHP_URL_HOST)) {
    return $extension === 'webp' ? $url : '';
  }

  $relative = substr($path, strlen(rtrim($base_path, '/')) + 1);
  $suffix = $extension === 'webp' ? '' : '.webp';
  $file = realpath(trailingslashit($uploads['basedir']) . rawurldecode($relative) . $suffix);
  $root = realpath($uploads['basedir']);
  if ($file === false || $root === false || !str_starts_with($file, $root . DIRECTORY_SEPARATOR) || !is_readable($file)) {
    return '';
  }

  return trailingslashit($uploads['baseurl']) . $relative . $suffix;
}
