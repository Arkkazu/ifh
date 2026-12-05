const salonSwiperElement = document.querySelector("[data-salon-swiper]");

if (salonSwiperElement) {
  const salonSwiper = new Swiper(salonSwiperElement, {
    loop: true,
    effect: "fade",

    autoplay: {
      delay: 4000,
      disableOnInteraction: false,
    },

    speed: 2000,
  });

  // 自動切替の停止・再生（5秒を超えて動く内容に停止手段を設ける）
  const salonSwiperToggle = document.querySelector("[data-salon-swiper-toggle]");

  if (salonSwiperToggle) {
    salonSwiperToggle.addEventListener("click", () => {
      if (salonSwiper.autoplay.running) {
        salonSwiper.autoplay.stop();
        salonSwiperToggle.textContent = "スライドを再生";
      } else {
        salonSwiper.autoplay.start();
        salonSwiperToggle.textContent = "スライドを停止";
      }
    });
  }
}
