<?php
$salon_image_dir = '/wp-content/themes/ifh_theme/assets/media/images/hair/';
$salon_slides = [
  ['number' => '01', 'alt' => 'flanellaの個室へ続くアーチ型の入口'],
  ['number' => '02', 'alt' => 'flanellaの個室の施術チェア'],
  ['number' => '03', 'alt' => 'flanellaのヘッドスパ'],
  ['number' => '04', 'alt' => 'flanellaが入るMIYAMOTOCHO BUILDINGの外観'],
];
$salon_map_url = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('flanella 群馬県高崎市宮元町270');
$salon_booking_url = 'https://beauty.hotpepper.jp/slnH000809603/';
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
                  <source class="c-salon-swiper__source" media="(max-width: 767px)" srcset="<?php echo esc_url($salon_image_dir . 'fl-slide-sp-' . $slide['number'] . '.webp'); ?>" width="750" height="600">
                  <img class="c-salon-swiper__img" src="<?php echo esc_url($salon_image_dir . 'fl-slide-' . $slide['number'] . '.webp'); ?>" alt="<?php echo esc_attr($slide['alt']); ?>" width="1510" height="1010" <?php echo 0 === $index ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
                </picture>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        <button type="button" class="c-salon-hero__toggle absolute right-8 bottom-8 z-10 min-h-28 px-12 rounded-full border border-black bg-white text-12 leading-none text-black" data-salon-swiper-toggle>スライドを停止</button>
      </div><!-- /.c-salon-hero -->

      <div class="underbar-ttl-wrap u-mt150">
        <h1 class="underbar-ttl u-block-center">flanella</h1>
      </div><!-- /.underbar-ttl-wrap -->

      <div class="c-salon-cat u-mt80">
        <div class="c-salon-cat__label bg-black w-60 pc:w-90 h-20 pc:h-24 flex justify-center items-center text-white font-josefin font-light">HAIR</div>
        <div class="c-salon-cat__label bg-black w-60 pc:w-90 h-20 pc:h-24 flex justify-center items-center text-white font-josefin font-light">SPA</div>
      </div>

      <p class="c-txt u-txt-center u-mt80">
        <span class="c-txt__line block">完全個室でマンツーマン施術を受けられる</span>
        <span class="c-txt__line block">白毛染めと髪質改善の専門店</span>
        <span class="c-txt__line block">お客様の髪質 / 頭皮 / 日常改善を叶え</span>
        <span class="c-txt__line block">美しい髪を地肌から育てます</span>
        <span class="c-txt__line block">お客様にとって特別な落ち着いた空間になるように</span>
        <span class="c-txt__line block">最善を尽くさせていただきます</span>
      </p>

      <dl class="c-salon-info u-mt150">
        <dt class="c-salon-info__term">住　　所</dt>
        <dd class="c-salon-info__desc">〒370-0828<span class="c-salon-info__space u-sp-none">　</span><br class="c-salon-info__break u-tb-none">高崎市宮元町270<span class="c-salon-info__space u-sp-none">　</span><br class="c-salon-info__break u-tb-none">MIYAMOTOCHO BUILDING 1F</dd>
        <dt class="c-salon-info__term">電　　話</dt>
        <dd class="c-salon-info__desc">027-386-9862</dd>
        <dt class="c-salon-info__term">営業時間</dt>
        <dd class="c-salon-info__desc">9:00～18:00 <br class="c-salon-info__break u-tb-none"><span class="c-salon-info__paren u-sp-none">（</span><span class="c-salon-info__line">カット受付 17:00</span><br class="c-salon-info__break u-tb-none"><span class="c-salon-info__separator u-sp-none"> / </span><span class="c-salon-info__line">パーマ・カラー受付 16:00</span><span class="c-salon-info__paren u-sp-none">）</span></dd>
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
