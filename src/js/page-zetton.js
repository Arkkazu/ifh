const salonSwiperElement = document.querySelector("[data-salon-swiper]");

if (salonSwiperElement) {
  new Swiper(salonSwiperElement, {
    loop: true,
    effect: "fade",

    autoplay: {
      delay: 4000,
      disableOnInteraction: false,
    },

    speed: 2000,
  });
}
