import { html, body } from "./domRefs.js";

window.addEventListener("load", () => {
  html.classList.add("is-loaded");
});

const menuToggle = document.querySelector("[data-site-menu-toggle]");
const menu = document.querySelector("[data-site-menu]");
if (menuToggle && menu) {
  const siteHeader = menuToggle.closest("[data-site-header]");

  const setMenuOpen = (open, restoreFocus = false) => {
    if (open) {
      menu.style.setProperty("--site-header-height", siteHeader.offsetHeight + "px");
    }
    menuToggle.setAttribute("aria-expanded", String(open));
    menu.hidden = !open;
    menu.inert = !open;
    body.classList.toggle("is-sp-menu-opened", open);

    if (open) {
      menu.querySelector("a")?.focus();
    } else if (restoreFocus) {
      menuToggle.focus();
    }
  };

  menuToggle.addEventListener("click", () => setMenuOpen(menu.hidden, true));
  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && !menu.hidden) {
      event.preventDefault();
      setMenuOpen(false, true);
    }
  });
  document.addEventListener("focusin", (event) => {
    if (!menu.hidden && event.target !== menuToggle && !menu.contains(event.target)) {
      setMenuOpen(false);
    }
  });
  window.addEventListener("resize", () => {
    if (!menu.hidden) {
      if (menuToggle.getClientRects().length === 0) {
        setMenuOpen(false);
      } else {
        menu.style.setProperty("--site-header-height", siteHeader.offsetHeight + "px");
      }
    }
  });
}

const pagetopLink = document.querySelector("[data-page-top], #pagetop a");
if (pagetopLink) {
  pagetopLink.addEventListener("click", (event) => {
    event.preventDefault();
    const behavior = matchMedia("(prefers-reduced-motion: reduce)").matches ? "instant" : "smooth";
    const scrollContainer = document.querySelector("[data-page-scroll-container], .js-scroll-container");
    (scrollContainer ?? window).scrollTo({ top: 0, behavior });
  });
}

// 内部スクロール領域のバーを採用固定ボタンで覆わないようにする。
const recruitBanner = document.querySelector("[data-recruit-banner]");
const pageScrollContainer = document.querySelector("[data-page-scroll-container]");
if (recruitBanner && pageScrollContainer) {
  const alignRecruitBanner = () => {
    const { left } = pageScrollContainer.getBoundingClientRect();
    const contentRight = left + pageScrollContainer.clientLeft + pageScrollContainer.clientWidth;
    const offset = Math.max(0, window.innerWidth - contentRight);
    recruitBanner.style.setProperty("--recruit-scrollbar-offset", `${offset}px`);
  };

  alignRecruitBanner();
  window.addEventListener("resize", alignRecruitBanner);
  if (typeof ResizeObserver !== "undefined") {
    new ResizeObserver(alignRecruitBanner).observe(pageScrollContainer);
  }
}
