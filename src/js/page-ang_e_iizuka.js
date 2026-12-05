const salonSwiper = new Swiper("[data-salon-swiper]", {
  loop: true,
  effect: "fade", //slide,fade,cube,coverflow,flip

  autoplay: {
    delay: 4000,
    disableOnInteraction: false,
  },

  speed: 2000,
});
