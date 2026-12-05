 <main class="relative pb-80 pc:pb-160">
   <section class="salon-section mt-80 md:mt-150">
     <div class="salon-section__inner mx-auto px-20 md:px-30 lg:px-50 pc:px-0 max-w-756">
       <!-- スライダーのコンテナ -->
       <div class="salon-hero max-md:-mx-20 swiper" data-salon-swiper>
         <!-- 必要に応じたwrapper -->
         <div class="salon-hero__wrapper swiper-wrapper">
           <!-- スライド -->
           <div class="salon-hero__slide swiper-slide">
             <img class="salon-hero__img" src="/wp-content/themes/ifh_theme/assets/media/images/hair/g-slide-01.webp" alt="Gumi Gumi" width="756" height="506">
           </div>
           <div class="salon-hero__slide swiper-slide">
             <img class="salon-hero__img" src="/wp-content/themes/ifh_theme/assets/media/images/hair/g-slide-02.webp" alt="Gumi Gumi" width="756" height="506">
           </div>
           <div class="salon-hero__slide swiper-slide">
             <img class="salon-hero__img" src="/wp-content/themes/ifh_theme/assets/media/images/hair/g-slide-03.webp" alt="Gumi Gumi" width="756" height="506">
           </div>
         </div>
       </div>

       <div class="salon-title text-center mt-80 md:mt-150">
         <h1 class="salon-title__heading relative inline-block font-josefin text-16 md:text-18 font-extralight text-[#000] before:absolute before:bottom-0 before:left-1/2 before:h-px before:w-50 before:-translate-x-1/2 before:bg-gray before:content-[''] mx-auto">Gumi Gumi by Ifh</h1>
       </div><!-- /.salon-title -->

       <div class="salon-category flex justify-center gap-18 md:gap-24 mt-40 md:mt-80">
         <div class="salon-category__label bg-black w-60 pc:w-90 h-20 pc:h-24 flex justify-center items-center text-white font-josefin font-light">HAIR</div>
       </div>

       <p class="salon-lead text-12 md:text-14 leading-[2.4] text-center mt-40 md:mt-80">
         Gumi Gumi by Ifhはヘアメニューだけでなく
         <span class="salon-lead__phrase inline-block">エステメニューなども行うことのできるトータルビューティーサロンです。</span>
       </p>

       <dl class="salon-info relative mx-auto flex max-w-335 flex-wrap gap-y-8 md:max-w-640 before:absolute before:top-0 before:left-68 before:h-full before:w-px before:bg-[#9e9e9e] before:content-[''] md:before:left-72 mt-80 md:mt-150">
         <dt class="salon-info__term w-68 md:w-72">住　　所</dt>
         <dd class="salon-info__desc relative w-[calc(100%-68rem)] pl-16 md:w-[calc(100%-72rem)]">〒370-3521群馬県高崎市棟高町971-3</dd>
         <dt class="salon-info__term w-68 md:w-72">電　　話</dt>
         <dd class="salon-info__desc relative w-[calc(100%-68rem)] pl-16 md:w-[calc(100%-72rem)]">027-372-0304</dd>
         <dt class="salon-info__term w-68 md:w-72">営業時間</dt>
         <dd class="salon-info__desc relative w-[calc(100%-68rem)] pl-16 md:w-[calc(100%-72rem)]">9:00～19:00 <br class="md:hidden"><span class="max-md:hidden">（</span><span class="salon-info__indent max-md:inline-block max-md:ml-[4.8em]">カット受付 18:00</span><br class="md:hidden"><span class="max-md:hidden"> / </span><span class="salon-info__indent max-md:inline-block max-md:ml-[4.8em]">パーマ・カラ―受付 17:00</span><br class="md:hidden"><span class="max-md:hidden"> / </span><span class="salon-info__indent max-md:inline-block max-md:ml-[4.8em]">まつげパーマ受付 17:00</span><span class="max-md:hidden">）</span></dd>
         <dt class="salon-info__term w-68 md:w-72">定 休 日</dt>
         <dd class="salon-info__desc relative w-[calc(100%-68rem)] pl-16 md:w-[calc(100%-72rem)]">毎週月曜日、第1・第3日曜日</dd>
       </dl><!-- /.salon-info -->

       <div class="salon-links flex flex-col items-center justify-center gap-20 md:gap-40 mt-80 md:mt-150">
         <a href="https://maps.app.goo.gl/XNdy4vZW3By5Xf2B8" target='_blank' class="salon-links__button flex min-h-32 w-full max-w-580 items-center justify-center rounded-16 border border-black bg-white transition-all duration-500 hoverable:hover:border-[#9e9e9e] hoverable:hover:bg-[#9e9e9e] hoverable:hover:text-white">MAP</a>
         <a href="https://beauty.hotpepper.jp/slnH000368870/" target='_blank' class="salon-links__button flex min-h-32 w-full max-w-580 items-center justify-center rounded-16 border border-black bg-white transition-all duration-500 hoverable:hover:border-[#9e9e9e] hoverable:hover:bg-[#9e9e9e] hoverable:hover:text-white">WEB 予約／クーポン</a>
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