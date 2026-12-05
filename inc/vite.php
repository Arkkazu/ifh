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
  if (is_page() && ($is_dev || is_page('welfare'))) {
    // 開発用・福利厚生用モジュールと旧ページバンドルの二重実行を避ける。
    $page_script_handle = 'page-' . get_post_field('post_name');
    add_action('wp_enqueue_scripts', static function () use ($page_script_handle) {
      wp_dequeue_script($page_script_handle);
    }, 100);
  }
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
  $candidates = [];

  /* 1) テンプレートファイル名（例: archive-staff.php → archive-staff.js） */
  if (isset($GLOBALS['template'])) {
    $base = basename($GLOBALS['template'], '.php');
    $candidates[] = "src/js/{$base}.js";
  }

  /* 2) 投稿タイプ別汎用 (例: archive-{post_type}.js / single-{post_type}.js) */
  if (is_post_type_archive()) {
    $pt = get_query_var('post_type');

    if (is_array($pt)) {
      $pt = reset($pt);
    }

    if (is_string($pt) && $pt !== '') {
      $candidates[] = "src/js/archive-{$pt}.js";
    }
  }
  if (is_singular()) {
    $pt = get_post_type();
    $candidates[] = "src/js/single-{$pt}.js";
  }

  /* 3) 固定ページ slug (例: page-{slug}.js) */
  if (is_page()) {
    $slug = get_post_field('post_name');
    $candidates[] = "src/js/page-{$slug}.js";
  }

  /* 重複除去 */
  $candidates = array_unique($candidates);

  /* ファイルが存在する最初の候補を採用 */
  foreach ($candidates as $rel_path) {

    $prod_path = get_template_directory() . '/dist/assets/' . basename($rel_path, '.js') . '.js';

    if ($is_dev) {
      if (!file_exists(get_template_directory() . '/' . $rel_path)) {
        continue;
      }
      add_action(
        'wp_footer',
        fn() =>
        print('<script type="module" src="' . $vite . '/' . $rel_path . '"></script>')
      );
      break;
    } elseif (file_exists($prod_path)) {
      $page_base = basename($rel_path, '.js');
      $page_style = $page_base . '.css';
      $page_style_path = get_template_directory() . '/dist/assets/' . $page_style;

      if (file_exists($page_style_path)) {
        wp_enqueue_style(
          'page-style',
          $vite . '/' . $page_style,
          [],
          $asset_version($page_style)
        );
      }

      $page_script = $page_base . '.js';

      wp_enqueue_script(
        'page-script',
        $vite . '/' . $page_script,
        [],
        $asset_version($page_script),
        true
      );
      break;
    }
  }
}, 10);

/**
 * Vite 生成 JS を ES Modules として読み込む
 */
add_filter('script_loader_tag', function ($tag, $handle, $src) {
  $module_handles = ['theme-main', 'page-script'];

  if (in_array($handle, $module_handles, true)) {
    return sprintf('<script type="module" src="%s"></script>', esc_url($src));
  }
  return $tag;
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
