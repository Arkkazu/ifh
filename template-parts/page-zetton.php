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
  <section class="salon-section mt-80 md:mt-150">
    <div class="salon-section__inner mx-auto px-20 md:px-30 lg:px-50 pc:px-0 max-w-756">
        <div class="salon-hero max-md:-mx-20 swiper" data-salon-swiper>
          <div class="salon-hero__wrapper swiper-wrapper">
            <?php foreach ($salon_slides as $index => $slide) : ?>
              <div class="salon-hero__slide swiper-slide">
                <picture class="salon-hero__picture">
                  <source class="salon-hero__source" media="(max-width: 767px)" srcset="<?php echo esc_url($salon_image_dir . 'zt-slide-sp-' . $slide['number'] . '.webp'); ?>" width="750" height="600">
                  <img class="salon-hero__img" src="<?php echo esc_url($salon_image_dir . 'zt-slide-' . $slide['number'] . '.webp'); ?>" alt="<?php echo esc_attr($slide['alt']); ?>" width="1510" height="1010" <?php echo 0 === $index ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
                </picture>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

      <div class="salon-title text-center mt-80 md:mt-150">
        <h1 class="salon-title__heading relative inline-block font-josefin text-16 md:text-18 font-extralight text-[#000] before:absolute before:bottom-0 before:left-1/2 before:h-px before:w-50 before:-translate-x-1/2 before:bg-gray before:content-[''] mx-auto">ZettoN</h1>
      </div><!-- /.salon-title -->

      <div class="salon-category flex justify-center gap-18 md:gap-24 mt-40 md:mt-80">
        <div class="salon-category__label bg-black w-60 pc:w-90 h-20 pc:h-24 flex justify-center items-center text-white font-josefin font-light">HAIR</div>
        <div class="salon-category__label bg-black w-90 h-20 pc:h-24 flex justify-center items-center text-white font-josefin font-light">EYEBROW</div>
      </div>

      <p class="salon-lead text-12 md:text-14 leading-[2.4] text-center mt-40 md:mt-80">
        <span class="salon-lead__line block">ZettoN は完全マンツーマンの落ち着いた空間で</span>
        <span class="salon-lead__line block">大人の男性の魅力を引き出す</span>
        <span class="salon-lead__line block">新しいメンズトータルビューティーサロンです。</span>
        <span class="salon-lead__line block">髪を整えるだけでなく、眉毛メンテナンスや</span>
        <span class="salon-lead__line block">お肌のケアまでこだわることで、</span>
        <span class="salon-lead__line block">いつもの自分をワンランク上の印象へ。</span>
      </p>

      <dl class="salon-info relative mx-auto flex max-w-335 flex-wrap gap-y-8 md:max-w-640 before:absolute before:top-0 before:left-68 before:h-full before:w-px before:bg-[#9e9e9e] before:content-[''] md:before:left-72 mt-80 md:mt-150">
        <dt class="salon-info__term w-68 md:w-72">住　　所</dt>
        <dd class="salon-info__desc relative w-[calc(100%-68rem)] pl-16 md:w-[calc(100%-72rem)]">〒370-0828<span class="salon-info__space max-md:hidden">　</span><br class="salon-info__break md:hidden">高崎市宮元町270<span class="salon-info__space max-md:hidden">　</span><br class="salon-info__break md:hidden">MIYAMOTOCHO BUILDING 1F</dd>
        <dt class="salon-info__term w-68 md:w-72">電　　話</dt>
        <dd class="salon-info__desc relative w-[calc(100%-68rem)] pl-16 md:w-[calc(100%-72rem)]">027-386-2461</dd>
        <dt class="salon-info__term w-68 md:w-72">営業時間</dt>
        <dd class="salon-info__desc relative w-[calc(100%-68rem)] pl-16 md:w-[calc(100%-72rem)]">平　日 …&nbsp;12:00～21:00 <br class="salon-info__break md:hidden"><span class="salon-info__paren max-md:hidden">（</span><span class="salon-info__indent max-md:inline-block max-md:ml-[4.8em]">カット受付 20:00</span><br class="salon-info__break md:hidden"><span class="salon-info__separator max-md:hidden"> / </span><span class="salon-info__indent max-md:inline-block max-md:ml-[4.8em]">パーマ・カラー受付 19:00</span><span class="salon-info__paren max-md:hidden">）</span><br class="salon-info__break">土・日 …&emsp;9:00～19:00<br class="salon-info__break md:hidden"><span class="salon-info__paren max-md:hidden">（</span><span class="salon-info__indent max-md:inline-block max-md:ml-[4.8em]">カット受付 18:00</span><br class="salon-info__break md:hidden"><span class="salon-info__separator max-md:hidden"> / </span><span class="salon-info__indent max-md:inline-block max-md:ml-[4.8em]">パーマ・カラー受付 17:00</span><span class="salon-info__paren max-md:hidden">）</span></dd>
        <dt class="salon-info__term w-68 md:w-72">定 休 日</dt>
        <dd class="salon-info__desc relative w-[calc(100%-68rem)] pl-16 md:w-[calc(100%-72rem)]">月曜日</dd>
        <dt class="salon-info__term w-68 md:w-72">駐 車 場</dt>
        <dd class="salon-info__desc relative w-[calc(100%-68rem)] pl-16 md:w-[calc(100%-72rem)]">あらまちパーク（¥5,000で60分無料）</dd>
      </dl><!-- /.salon-info -->

      <div class="salon-links flex flex-col items-center justify-center gap-20 md:gap-40 mt-80 md:mt-150">
        <a href="<?php echo esc_url($salon_map_url); ?>" target="_blank" rel="noopener" class="salon-links__button flex min-h-32 w-full max-w-580 items-center justify-center rounded-16 border border-black bg-white transition-all duration-500 hoverable:hover:border-[#9e9e9e] hoverable:hover:bg-[#9e9e9e] hoverable:hover:text-white">MAP<span class="salon-links__note sr-only">（Googleマップを新しいタブで開きます）</span></a>
        <a href="<?php echo esc_url($salon_booking_url); ?>" target="_blank" rel="noopener" class="salon-links__button flex min-h-32 w-full max-w-580 items-center justify-center rounded-16 border border-black bg-white transition-all duration-500 hoverable:hover:border-[#9e9e9e] hoverable:hover:bg-[#9e9e9e] hoverable:hover:text-white">WEB 予約／クーポン<span class="salon-links__note sr-only">（ホットペッパービューティーを新しいタブで開きます）</span></a>
      </div><!-- /.salon-links -->

    </div><!-- /.salon-section__inner -->
  </section><!-- /.salon-section -->

  <section class="salon-section mt-80 md:mt-150">
    <div class="salon-section__inner mx-auto px-20 md:px-30 lg:px-50 pc:px-0 max-w-1200">
      <?php get_template_part('inc', 'hairsalon_list'); ?>
    </div>
  </section><!-- /.salon-section -->
</main>

<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
