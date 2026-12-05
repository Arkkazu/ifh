<?php
$salon_image_dir = '/wp-content/themes/ifh_theme/assets/media/images/hair/';
$salon_slides = [
  ['number' => '01', 'alt' => 'ZettoNの外観'],
  ['number' => '02', 'alt' => 'ZettoNのカットスペース'],
  ['number' => '03', 'alt' => 'ZettoNのカウンタースペース'],
  ['number' => '04', 'alt' => 'ZettoNのシャンプー台'],
];
$salon_map_url = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('ZettoN 群馬県高崎市宮元町270');
$salon_booking_url = 'https://beauty.hotpepper.jp/slnH000813497/';
?>
<main id="main-content" class="relative pb-80 pc:pb-160">
  <section class="c-sec">
    <div class="c-width --sub">
      <div class="c-salon-hero relative">
        <div class="c-salon-swiper swiper" data-salon-swiper>
          <div class="c-salon-swiper__wrapper swiper-wrapper">
            <?php foreach ($salon_slides as $index => $slide) : ?>
              <div class="c-salon-swiper__slide swiper-slide">
                <picture class="c-salon-swiper__picture">
                  <source class="c-salon-swiper__source" media="(max-width: 767px)" srcset="<?php echo esc_url($salon_image_dir . 'zt-slide-sp-' . $slide['number'] . '.webp'); ?>" width="750" height="600">
                  <img class="c-salon-swiper__img" src="<?php echo esc_url($salon_image_dir . 'zt-slide-' . $slide['number'] . '.webp'); ?>" alt="<?php echo esc_attr($slide['alt']); ?>" width="1510" height="1010" <?php echo 0 === $index ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
                </picture>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        <button type="button" class="c-salon-hero__toggle absolute right-8 bottom-8 z-10 min-h-28 px-12 rounded-full border border-black bg-white text-12 leading-none text-black" data-salon-swiper-toggle>スライドを停止</button>
      </div><!-- /.c-salon-hero -->

      <div class="underbar-ttl-wrap u-mt150">
        <h1 class="underbar-ttl u-block-center">ZettoN</h1>
      </div><!-- /.underbar-ttl-wrap -->

      <div class="c-salon-cat u-mt80">
        <div class="c-salon-cat__label bg-black w-60 pc:w-90 h-20 pc:h-24 flex justify-center items-center text-white font-josefin font-light">HAIR</div>
        <div class="c-salon-cat__label bg-black w-90 h-20 pc:h-24 flex justify-center items-center text-white font-josefin font-light">EYEBROW</div>
      </div>

      <p class="c-txt u-txt-center u-mt80">
        <span class="c-txt__line block">ZettoN は完全マンツーマンの落ち着いた空間で</span>
        <span class="c-txt__line block">大人の男性の魅力を引き出す</span>
        <span class="c-txt__line block">新しいメンズトータルビューティーサロンです。</span>
        <span class="c-txt__line block">髪を整えるだけでなく、眉毛メンテナンスや</span>
        <span class="c-txt__line block">お肌のケアまでこだわることで、</span>
        <span class="c-txt__line block">いつもの自分をワンランク上の印象へ。</span>
      </p>

      <dl class="c-salon-info u-mt150">
        <dt class="c-salon-info__term">住　　所</dt>
        <dd class="c-salon-info__desc">〒370-0828<span class="c-salon-info__space u-sp-none">　</span><br class="c-salon-info__break u-tb-none">高崎市宮元町270<span class="c-salon-info__space u-sp-none">　</span><br class="c-salon-info__break u-tb-none">MIYAMOTOCHO BUILDING 1F</dd>
        <dt class="c-salon-info__term">電　　話</dt>
        <dd class="c-salon-info__desc">027-386-2461</dd>
        <dt class="c-salon-info__term">営業時間</dt>
        <dd class="c-salon-info__desc">平　日 …&nbsp;12:00～21:00 <br class="c-salon-info__break u-tb-none"><span class="c-salon-info__paren u-sp-none">（</span><span class="c-salon-info__desc-ib-sp">カット受付 20:00</span><br class="c-salon-info__break u-tb-none"><span class="c-salon-info__separator u-sp-none"> / </span><span class="c-salon-info__desc-ib-sp">パーマ・カラー受付 19:00</span><span class="c-salon-info__paren u-sp-none">）</span><br class="c-salon-info__break">土・日 …&emsp;9:00～19:00<br class="c-salon-info__break u-tb-none"><span class="c-salon-info__paren u-sp-none">（</span><span class="c-salon-info__desc-ib-sp">カット受付 18:00</span><br class="c-salon-info__break u-tb-none"><span class="c-salon-info__separator u-sp-none"> / </span><span class="c-salon-info__desc-ib-sp">パーマ・カラー受付 17:00</span><span class="c-salon-info__paren u-sp-none">）</span></dd>
        <dt class="c-salon-info__term">定 休 日</dt>
        <dd class="c-salon-info__desc">月曜日</dd>
        <dt class="c-salon-info__term">駐 車 場</dt>
        <dd class="c-salon-info__desc">あらまちパーク（¥5,000で60分無料）</dd>
      </dl><!-- /.c-salon-info -->

      <div class="c-salon-link-btn-cntr u-mt150">
        <a href="<?php echo esc_url($salon_map_url); ?>" target="_blank" rel="noopener" class="c-salon-link-btn">MAP<span class="c-salon-link-btn__note sr-only">（Googleマップを新しいタブで開きます）</span></a>
        <a href="<?php echo esc_url($salon_booking_url); ?>" target="_blank" rel="noopener" class="c-salon-link-btn">WEB 予約／クーポン<span class="c-salon-link-btn__note sr-only">（ホットペッパービューティーを新しいタブで開きます）</span></a>
      </div><!-- /.c-salon-link-btn-cntr -->

    </div><!-- /.c-width -->
  </section><!-- /.c-sec -->

  <section class="c-sec">
    <div class="c-width">
      <?php get_template_part('inc', 'hairsalon_list'); ?>
    </div>
  </section><!-- /.c-sec -->
</main>

<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
