<?php
/**
 * ZettoN landing page.
 */

defined('ABSPATH') || exit;

$zetton_assets = get_theme_file_uri('media/images/zetton-lp/');
$zetton_booking = 'https://beauty.hotpepper.jp/slnH000813497/?cstt=1';
$zetton_instagram = 'https://www.instagram.com/zetton.takasaki';
// 他ページ（header.php）と同じ優先順で og:site_name を決める。
$zetton_site_name = function_exists('get_field')
  ? (get_field('common_og_site_name', 'option') ?: (get_field('common_og_title', 'option') ?: get_bloginfo('name')))
  : get_bloginfo('name');
$zetton_description ='群馬県高崎市宮元町のメンズトータルビューティーサロンZettoN。ヘア、美眉スタイリング、フェイスパックをマンツーマンで。料金・アクセス・ご予約はこちら。';

add_action('wp_enqueue_scripts', static function () {
  // The supplied LP has its own layout and no site navigation or carousel.
  foreach (['theme-style', 'theme-dev-style', 'ifh-lower', 'swiper'] as $handle) {
    wp_dequeue_style($handle);
  }
  wp_dequeue_script('theme-main');
  wp_enqueue_style(
    'ifh-zetton-lp',
    get_theme_file_uri('assets/css/zetton-lp.css'),
    [],
    (string) filemtime(get_theme_file_path('assets/css/zetton-lp.css'))
  );
}, 100);
?>
<!doctype html>
<html <?php language_attributes(); ?> class="zetton-lp-document">
<head class="zetton-lp-document__head">
  <meta class="zetton-lp-document__charset" charset="<?php bloginfo('charset'); ?>">
  <meta class="zetton-lp-document__viewport" name="viewport" content="width=device-width, initial-scale=1">
  <meta class="zetton-lp-document__description" name="description" content="<?php echo esc_attr($zetton_description); ?>">
  <meta class="zetton-lp-document__og" property="og:title" content="<?php echo esc_attr(wp_get_document_title()); ?>">
  <meta class="zetton-lp-document__og" property="og:type" content="website">
  <meta class="zetton-lp-document__og" property="og:url" content="<?php echo esc_url(get_permalink()); ?>">
  <meta class="zetton-lp-document__og" property="og:image" content="<?php echo esc_url($zetton_assets . 'zetton_01-1@2x.webp'); ?>">
  <meta class="zetton-lp-document__og" property="og:image:alt" content="高崎市宮元町にあるZettoNの店舗外観">
  <meta class="zetton-lp-document__og" property="og:description" content="<?php echo esc_attr($zetton_description); ?>">
  <meta class="zetton-lp-document__og" property="og:site_name" content="<?php echo esc_attr($zetton_site_name); ?>">
  <meta class="zetton-lp-document__og" property="og:locale" content="ja_JP">
  <meta class="zetton-lp-document__twitter" name="twitter:card" content="summary_large_image">
  <?php if (!current_theme_supports('title-tag')) : ?>
    <title class="zetton-lp-document__title"><?php echo esc_html(wp_get_document_title()); ?></title>
  <?php endif; ?>
  <?php wp_head(); ?>
</head>
<body <?php body_class('zetton-lp'); ?>>
  <?php wp_body_open(); ?>
  <a class="zetton-lp__skip" href="#zetton-content">本文へ移動</a>

  <main class="zetton-lp__content" id="zetton-content" tabindex="-1">
    <header class="zetton-lp__hero">
      <img class="zetton-lp__art zetton-lp__storefront" src="<?php echo esc_url($zetton_assets . 'zetton_01-1@2x.webp'); ?>" width="751" height="1257" alt="高崎市宮元町にあるZettoNの店舗外観" fetchpriority="high">
      <h1 class="zetton-lp__title">
        <img class="zetton-lp__art zetton-lp__logo" src="<?php echo esc_url($zetton_assets . 'zetton_01-2.svg'); ?>" width="375" height="628" alt="ZettoN — Men's Total Grooming">
      </h1>
    </header>

    <section class="zetton-lp__panel" aria-labelledby="zetton-concept">
      <div class="zetton-lp__text">
        <h2 class="zetton-lp__heading" id="zetton-concept">Concept</h2>
        <p class="zetton-lp__paragraph">バーバーとは違う、メンズの為のメンズトータルビューティーサロン</p>
        <p class="zetton-lp__paragraph">髪を整えるだけでなく、眉毛メンテナンスやお肌のケアまでこだわることで、いつもの自分をワンランク上の印象へ。ZettoNは完全マンツーマンの落ち着いた空間で、大人の男性の魅力を引き出す新しいメンズサロンです。</p>
        <ul class="zetton-lp__list">
          <li class="zetton-lp__item">カジュアルからフォーマルスタイルまで幅広くご提案</li>
          <li class="zetton-lp__item">ヘア・眉毛スタイリング・スキンケアを一店舗で完結</li>
          <li class="zetton-lp__item">平日21時まで営業しているので、仕事終わりでも施術可能</li>
        </ul>
      </div>
      <img class="zetton-lp__art" src="<?php echo esc_url($zetton_assets . 'zetton_02@2x.webp'); ?>" width="751" height="2187" alt="" fetchpriority="low" decoding="async">
    </section>

    <section class="zetton-lp__panel" aria-labelledby="zetton-about">
      <div class="zetton-lp__text">
        <h2 class="zetton-lp__heading" id="zetton-about">About</h2>
        <h3 class="zetton-lp__heading">美眉スタイリングで差をつける</h3>
        <p class="zetton-lp__paragraph">顔立ちやヘアスタイルに合わせて、眉の形や毛量を整えます。自分に似合う眉を見つけ、毎朝のお手入れをしやすくします。</p>
        <ol class="zetton-lp__list">
          <li class="zetton-lp__item">カウンセリングで理想の眉と仕上がりのイメージを共有</li>
          <li class="zetton-lp__item">肌を保護し、専用ワックスで眉の形を整える</li>
          <li class="zetton-lp__item">ワックスで取りきれなかった毛をピンセットやハサミで整える</li>
        </ol>
      </div>
      <img class="zetton-lp__art" src="<?php echo esc_url($zetton_assets . 'zetton_03@2x.webp'); ?>" width="751" height="3361" alt="" loading="lazy" fetchpriority="low" decoding="async">
      <div class="zetton-lp__text">
        <h3 class="zetton-lp__heading">全セットメニューにフェイスパック付き</h3>
        <p class="zetton-lp__paragraph">美容成分EGF、CICA成分配合のフェイスパックで肌をケアします。</p>
        <h3 class="zetton-lp__heading">完全マンツーマンでストレスフリー</h3>
        <p class="zetton-lp__paragraph">カウンセリングからカット、シャンプー、仕上げまで専任スタイリストが担当します。</p>
        <h3 class="zetton-lp__heading">平日21時まで営業。仕事帰りに自分磨き</h3>
        <p class="zetton-lp__paragraph">駅近で仕事帰りにも立ち寄れます。ヘアカットから眉毛までトータルでサポートします。</p>
      </div>
      <img class="zetton-lp__art" src="<?php echo esc_url($zetton_assets . 'zetton_04@2x.webp'); ?>" width="751" height="3967" alt="" loading="lazy" fetchpriority="low" decoding="async">
    </section>

    <div class="zetton-lp__details">
      <img class="zetton-lp__art" src="<?php echo esc_url($zetton_assets . 'zetton_05@2x.webp'); ?>" width="751" height="3053" alt="" loading="lazy" decoding="async">

      <section class="zetton-lp__text" aria-labelledby="zetton-price">
        <h2 class="zetton-lp__heading" id="zetton-price">Opening price</h2>
        <ul class="zetton-lp__list">
          <li class="zetton-lp__item">カット ＋ 美眉スタイリング ＋ フェイスパック 6,900円（通常10,400円）</li>
          <li class="zetton-lp__item">カット ＋ 眉カット ＋ フェイスパック 5,000円（通常7,100円）</li>
          <li class="zetton-lp__item">カット ＋ カラー ＋ フェイスパック 9,900円</li>
          <li class="zetton-lp__item">ニュアンスパーマ 9,900円、シャドウパーマ 11,000円、ストレートパーマ 13,200円。各カット・フェイスパック付き。</li>
          <li class="zetton-lp__item">カット ＋ 白髪染め ＋ フェイスパック 9,900円</li>
        </ul>
        <p class="zetton-lp__paragraph">すべて税込価格</p>
      </section>

      <nav class="zetton-lp__contact" aria-label="ZettoNの予約とSNS">
        <a class="zetton-lp__art-link zetton-lp__art-link--reservation" href="<?php echo esc_url($zetton_booking); ?>" target="_blank" rel="noopener">
          <span class="zetton-lp__text">ホットペッパーでZettoNを予約する（別タブで開きます）</span>
        </a>
        <a class="zetton-lp__art-link zetton-lp__art-link--instagram" href="<?php echo esc_url($zetton_instagram); ?>" target="_blank" rel="noopener">
          <span class="zetton-lp__text">ZettoNのInstagramを見る（別タブで開きます）</span>
        </a>
      </nav>

      <section class="zetton-lp__access" aria-labelledby="zetton-access">
        <div class="zetton-lp__text">
          <h2 class="zetton-lp__heading" id="zetton-access">Access</h2>
          <address class="zetton-lp__address">〒370-0828 高崎市宮元町270 MIYAMOTOCHO BUILDING 1F</address>
        </div>
        <a class="zetton-lp__art-link zetton-lp__art-link--telephone" href="tel:0273862461">
          <span class="zetton-lp__text">ZettoNに電話する（027-386-2461）</span>
        </a>
        <dl class="zetton-lp__text">
          <dt class="zetton-lp__term">受付時間</dt>
          <dd class="zetton-lp__description">平日12:00〜21:00、土日9:00〜19:00</dd>
          <dt class="zetton-lp__term">定休日</dt>
          <dd class="zetton-lp__description">月曜</dd>
          <dt class="zetton-lp__term">駐車場</dt>
          <dd class="zetton-lp__description">あらまちパーク（5,000円で60分無料）</dd>
        </dl>
      </section>
    </div>
  </main>

  <nav class="zetton-lp__fixed" aria-label="固定バナーの予約とSNS">
    <img class="zetton-lp__fixed-art" src="<?php echo esc_url($zetton_assets . 'zetton_01-3.svg'); ?>" width="751" height="81" alt="">
    <a class="zetton-lp__fixed-link zetton-lp__fixed-link--reservation" href="<?php echo esc_url($zetton_booking); ?>" target="_blank" rel="noopener">
      <span class="zetton-lp__text">ホットペッパーでZettoNを予約する（別タブで開きます）</span>
    </a>
    <a class="zetton-lp__fixed-link zetton-lp__fixed-link--instagram" href="<?php echo esc_url($zetton_instagram); ?>" target="_blank" rel="noopener">
      <span class="zetton-lp__text">ZettoNのInstagramを見る（別タブで開きます）</span>
    </a>
  </nav>

  <?php wp_footer(); ?>
</body>
</html>
