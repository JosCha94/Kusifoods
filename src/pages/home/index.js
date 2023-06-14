import Splide from '@splidejs/splide'

export function initHomeSlider() {
  const banner = document.querySelector('.main-banner')
  if (!banner) return

  const splide = new Splide(banner, {
    type: 'loop',
    speed: 2000,
    autoplay: true,
    interval: 3000,
    pauseOnHover: false,
    pagination: false,
    arrows: true,
    isNavigation: true,
    perPage: 1,
    perMove: 1,
    // padding: 'calc(100vw * 190 / var(--width-base))',
    focus: 'center',
    updateOnMove: true,
    throttle: 300,
    // flickMaxPages: 3,
    breakpoints: {
      767: {
        perPage: 1,
        padding: '0',
        arrows: false
      }
    }
  })
  splide.mount()
}