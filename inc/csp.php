<?php
if (!defined('ABSPATH')) {
	exit;
}

/**
 * CSP (Report-Only) + nonce
 * - 許可ドメインを明示（https: の包括許可を避ける）
 * - report-uri（互換） + report-to（推奨）を併用
 * - WordPressの script / inline script へ nonce を付与（可能な範囲）
 */
add_action('send_headers', function () {

	// 既に送信済みの場合は何もしません
	if (headers_sent()) {
		return;
	}

	// レスポンス単位の nonce
	$nonce = rtrim(strtr(base64_encode(random_bytes(16)), '+/', '-_'), '=');
	$GLOBALS['csp_nonce'] = $nonce;

	// -----------------------------
	// 許可先ドメイン（必要に応じて調整）
	// GA4/gtag単体の場合でも、GTM統一の場合でも、いずれか一方に整理する前提です
	// -----------------------------
	$google_script = [
		'https://www.googletagmanager.com',
		'https://www.google-analytics.com',
	];

	// GA4 の計測送信先。Google の CSP ガイド（Google Analytics・広告機能あり）に合わせる。
	// 国別ドメインはワイルドカードで書けないため、日本の google.co.jp を個別に入れる。
	$google_connect = [
		'https://www.googletagmanager.com',
		'https://*.google-analytics.com',
		'https://*.google.com',
		'https://*.google.co.jp',
		'https://*.g.doubleclick.net',
		'https://pagead2.googlesyndication.com',
	];

	$google_img = [
		'https://www.googletagmanager.com',
		'https://*.google-analytics.com',
		'https://*.google.com',
		'https://*.google.co.jp',
		'https://*.g.doubleclick.net',
	];

	$google_frame = [
		'https://www.googletagmanager.com',
	];

	$fonts = [
		'https://fonts.googleapis.com',
		'https://fonts.gstatic.com',
	];

	// 文字列化ヘルパ
	$join = static function (array $list): string {
		$list = array_values(array_unique(array_filter($list)));
		return $list ? (' ' . implode(' ', $list)) : '';
	};

	// -----------------------------
	// CSPポリシー（Report-Only）
	// -----------------------------
	$policy  = "default-src 'self'; ";
	$policy .= "base-uri 'self'; ";
	$policy .= "object-src 'none'; ";
	$policy .= "frame-ancestors 'self'; ";
	$policy .= "form-action 'self'; ";
	$policy .= "upgrade-insecure-requests; ";
	$policy .= "block-all-mixed-content; ";

	// 画像
	$policy .= "img-src 'self' data:" . $join($google_img) . " https:; ";

	// フォント
	$policy .= "font-src 'self' data:" . $join($fonts) . "; ";

	// CSS（nonce を付ける場合は inline style にも対応可能ですが、原則は外部化が安定です）
	$policy .= "style-src 'self' 'nonce-{$nonce}'" . $join($fonts) . "; ";
	$policy .= "style-src-elem 'self' 'nonce-{$nonce}'" . $join($fonts) . "; ";

	// JS（nonce を許可し、必要な外部ドメインを列挙）
	// 'unsafe-inline' は付与しません
	$policy .= "script-src 'self' 'nonce-{$nonce}'" . $join($google_script) . "; ";
	$policy .= "script-src-elem 'self' 'nonce-{$nonce}'" . $join($google_script) . "; ";

	// XHR/fetch/websocket 等
	$policy .= "connect-src 'self'" . $join($google_connect) . "; ";

	// レポート送信先
	// report-uri は互換のため残し、report-to を併用します
	$policy .= "report-uri /csp-report-endpoint; ";
	$policy .= "report-to csp-endpoint; ";

	// Report-To ヘッダー（report-to が参照するグループ）
	$reportTo = [
		'group' => 'csp-endpoint',
		'max_age' => 10886400,
		'endpoints' => [
			['url' => home_url('/csp-report-endpoint')],
		],
		'include_subdomains' => false,
	];

	if (is_front_page()) {
		$asset_origin = static function (string $url): string {
			$parts = wp_parse_url($url);
			if (empty($parts['host']) || !in_array($parts['scheme'] ?? '', ['https', 'http'], true)) {
				return '';
			}
			return $parts['scheme'] . '://' . $parts['host'] . (isset($parts['port']) ? ':' . $parts['port'] : '');
		};
		$theme_origin = $asset_origin(get_template_directory_uri());
		$uploads_origin = $asset_origin(wp_get_upload_dir()['baseurl']);
		$dev_script_origin = '';
		$dev_sources = [];
		$host = strtolower(preg_replace('/:\d+$/', '', (string) ($_SERVER['HTTP_HOST'] ?? '')));
		if (in_array($host, ['ifh.localhost', 'ifh.test'], true) && ($_SERVER['HTTP_X_IFH_VITE'] ?? '') === '1') {
			$dev_sources[] = 'wss://' . $host;
		} elseif (in_array($host, ['localhost', '127.0.0.1'], true)) {
			$dev_script_origin = 'http://localhost:5173';
			$dev_sources = [$dev_script_origin, 'ws://localhost:5173'];
		}

		$policy = "default-src 'none'; base-uri 'self'; object-src 'none'; frame-ancestors 'self'; form-action 'self'; ";
		$policy .= "script-src 'self' 'nonce-{$nonce}'" . $join(array_merge([$theme_origin, $dev_script_origin], $google_script)) . "; script-src-attr 'none'; ";
		$policy .= "style-src 'self' 'nonce-{$nonce}'" . $join(array_merge([$theme_origin], $fonts)) . "; style-src-attr 'none'; ";
		$policy .= "img-src 'self' data:" . $join(array_merge([$theme_origin, $uploads_origin], $google_img)) . "; ";
		$policy .= "font-src 'self' data:" . $join(array_merge([$theme_origin], $fonts)) . "; ";
		$policy .= "connect-src 'self'" . $join(array_merge($dev_sources, $google_connect)) . "; ";
		$policy .= "media-src 'self'" . $join([$theme_origin, $uploads_origin]) . "; ";
		$policy .= "frame-src" . $join($google_frame) . "; manifest-src 'self'; worker-src 'none'; ";
		header('Content-Security-Policy: ' . $policy . 'report-uri /csp-report-endpoint; report-to csp-endpoint');
		header('X-Frame-Options: SAMEORIGIN');
	} else {
		header('Content-Security-Policy-Report-Only: ' . $policy);
	}
	header('Report-To: ' . wp_json_encode($reportTo, JSON_UNESCAPED_SLASHES));
}, 0);

// WordPressのスタイル出力には、nonce属性を付けるフィルターを通らないものがある。
add_action('wp', static function () {
	$nonce = $GLOBALS['csp_nonce'] ?? '';
	if (!is_front_page() || $nonce === '') {
		return;
	}

	foreach (['wp_print_styles', 'wp_custom_css_cb'] as $callback) {
		$priority = has_action('wp_head', $callback);
		if ($priority === false) {
			continue;
		}
		remove_action('wp_head', $callback, $priority);
		add_action('wp_head', static function () use ($callback, $nonce) {
			ob_start();
			$callback();
			$styles = new WP_HTML_Tag_Processor(ob_get_clean());
			while ($styles->next_tag('style')) {
				$styles->set_attribute('nonce', $nonce);
			}
			echo $styles->get_updated_html();
		}, $priority);
	}

	// WordPressがフッターからheadに移した登録済みのCSSにもnonceを引き継ぐ。
	add_filter('wp_template_enhancement_output_buffer', static function ($html) use ($nonce) {
		$ids = array_map(static fn($handle) => $handle . '-inline-css', wp_styles()->done);
		$head = new WP_HTML_Tag_Processor($html);
		if (!$head->next_tag('head')) {
			return $html;
		}
		while ($head->next_tag(['tag_closers' => 'visit'])) {
			if ($head->get_tag() === 'HEAD' && $head->is_tag_closer()) {
				break;
			}
			if ($head->get_tag() === 'STYLE' && in_array($head->get_attribute('id'), $ids, true)) {
				$head->set_attribute('nonce', $nonce);
			}
		}
		return $head->get_updated_html();
	}, PHP_INT_MAX);

	// Viteは開発時に挿入するstyle要素に、このmeta要素のnonceを使う。
	add_action('wp_head', static function () use ($nonce) {
		printf('<meta property="csp-nonce" content="" nonce="%s">' . "\n", esc_attr($nonce));
	}, 0);
});

// 配布版のトップCSSは通常のstylesheetとして読み込み、イベント属性を使わない。
add_filter('style_loader_tag', static function ($html, $handle, $href, $media) {
	if ($handle !== 'theme-style' || !is_front_page()) {
		return $html;
	}
	return sprintf(
		'<link rel="stylesheet" id="theme-style-css" href="%s" media="%s">' . "\n",
		esc_url($href),
		esc_attr($media ?: 'all')
	);
}, 20, 4);


/**
 * WordPressが出力する <script> タグへ nonce を付与します（外部JSでも付与可）。
 * これにより、enqueueされたスクリプトの実装側で nonce 管理がしやすくなります。
 */
add_filter('script_loader_tag', function ($tag, $handle, $src) {
	if (empty($GLOBALS['csp_nonce'])) {
		return $tag;
	}
	if (stripos($tag, ' nonce=') !== false) {
		return $tag;
	}
	$nonce = esc_attr($GLOBALS['csp_nonce']);
	return preg_replace('/^<script\b/', '<script nonce="' . $nonce . '"', $tag, 1);
}, 10, 3);


/**
 * wp_add_inline_script 等で出力されるインライン script へ nonce を付与します（WPが対応している場合）。
 * 環境によりフィルターが存在しない場合があるため、存在確認の上で適用します。
 */
if (has_filter('wp_inline_script_attributes') || function_exists('add_filter')) {
	add_filter('wp_inline_script_attributes', function ($attrs) {
		if (empty($GLOBALS['csp_nonce'])) {
			return $attrs;
		}
		$attrs['nonce'] = $GLOBALS['csp_nonce'];
		return $attrs;
	});
}

/**
 * インライン style へも nonce を付与する場合（WPが対応している場合）。
 * ただし、運用上は「インライン style の外部化」が安定します。
 */
if (has_filter('wp_inline_style_attributes') || function_exists('add_filter')) {
	add_filter('wp_inline_style_attributes', function ($attrs) {
		if (empty($GLOBALS['csp_nonce'])) {
			return $attrs;
		}
		$attrs['nonce'] = $GLOBALS['csp_nonce'];
		return $attrs;
	});
}
