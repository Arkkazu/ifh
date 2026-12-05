<?php
//// vite用設定
add_action('wp_enqueue_scripts', function () {

  /* ───── 環境判定 ───── */
  $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
  $host = preg_replace('/:\d+$/', '', $host);
  // ローカルの正規URLは https://ifh.localhost/（旧 ifh.test は Caddy で転送）。Vite 経由の要求だけを開発モードにする。
  $is_vite_proxy = in_array($host, ['ifh.localhost', 'ifh.test'], true) && ($_SERVER['HTTP_X_IFH_VITE'] ?? '') === '1';
  $is_direct_vite = in_array($host, ['localhost', '127.0.0.1'], true);
  $is_dev = $is_vite_proxy || $is_direct_vite;
  $vite = $is_vite_proxy
    ? 'https://' . $host
    : ($is_direct_vite ? 'http://localhost:5173' : get_template_directory_uri() . '/dist/assets');

  $asset_version = function ($filename) {
    $path = get_template_directory() . '/dist/assets/' . $filename;
    return file_exists($path) ? filemtime($path) : null;
  };

  /* ───── 共通アセット ───── */
  if ($is_dev) {
    // 開発用CSSの再生成中も初回描画を安定させる。更新はViteが上書きする。
    if (file_exists(get_template_directory() . '/dist/assets/style.css')) {
      wp_enqueue_style(
        'theme-dev-style',
        get_template_directory_uri() . '/dist/assets/style.css',
        [],
        $asset_version('style.css')
      );
    }
    add_action('wp_footer', fn() => print(
      '<script type="module" src="' . $vite . '/@vite/client"></script>'
      . '<script type="module" src="' . $vite . '/__ifh_live/client.js"></script>'
      . '<script type="module" src="' . $vite . '/src/main.js"></script>'
    ));
  } else {
    wp_enqueue_style('theme-style',  $vite . '/style.css', [], $asset_version('style.css'));
    // wp_enqueue_style('theme-main-style', $vite . '/main.css', [], null);
    wp_enqueue_script('theme-main',  $vite . '/main.js',  [], $asset_version('main.js'), true);
  }

  /* ───── ページ専用バンドル ───── */
  $theme_dir = get_template_directory();
  foreach (ifh_page_script_candidates() as $entry) {
    $filename = $entry . '.js';
    $script = $is_dev ? 'src/js/' . $filename : $filename;
    $local_path = $is_dev ? $script : 'dist/assets/' . $script;
    if (!is_file($theme_dir . '/' . $local_path)) {
      continue;
    }

    $style = $entry . '.css';
    if (!$is_dev && is_file($theme_dir . '/dist/assets/' . $style)) {
      wp_enqueue_style('page-style', $vite . '/' . $style, [], $asset_version($style));
    }

    wp_enqueue_script(
      'page-script',
      $vite . '/' . $script,
      [],
      $is_dev ? null : $asset_version($filename),
      true
    );
    break;
  }
}, 10);

/**
 * Vite 生成 JS を ES Modules として読み込む
 */
add_filter('script_loader_tag', function ($tag, $handle, $src) {
  if (!in_array($handle, ['theme-main', 'page-script'], true)) {
    return $tag;
  }

  $processor = new WP_HTML_Tag_Processor($tag);
  if ($processor->next_tag('script')) {
    $processor->set_attribute('type', 'module');
    // ローカルの配布確認用ホストでも、現在のオリジンからモジュールを取得する。
    if (str_starts_with($src, 'https://ifh.localhost/') && str_contains($src, '/dist/assets/')) {
      $processor->set_attribute('src', wp_make_link_relative($src));
    }
  }
  return $processor->get_updated_html();
}, 10, 3);

/**
 * Vite 生成 CSS のうち theme-style は preload + onload で読み込む
 */
add_filter('style_loader_tag', function ($html, $handle, $href, $media) {
  if ($handle === 'theme-dev-style') {
    return str_replace('<link ', '<link data-ifh-dev-fallback="" ', $html);
  }
  if ($handle !== 'theme-style') {
    return $html;
  }

  $media_attr = $media && $media !== 'all'
    ? ' media="' . esc_attr($media) . '"'
    : '';

  return sprintf(
    '<link rel="preload" href="%1$s" as="style"%2$s onload="this.onload=null;this.rel=\'stylesheet\'">' .
      '<noscript><link rel="stylesheet" href="%1$s"%2$s></noscript>',
    esc_url($href),
    $media_attr
  );
}, 10, 4);
//// vite用設定 end
