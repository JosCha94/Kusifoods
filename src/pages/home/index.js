import Splide from '@splidejs/splide'
import { AutoScroll } from '@splidejs/splide-extension-auto-scroll'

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

export function initOurStorySlide() {
  const ourStory = document.querySelector('.our-story-slide')

  if (!ourStory) return

  const splide = new Splide(ourStory, {
    type: 'loop',
    drag: 'free',
    focus: 'center',
    perPage: 1,
    pagination: false,
    arrows: false,
    direction: 'ttb',
    height: 'calc(100vw * 900 / var(--width_base))',
    autoHeight: true,
    wheel: true,
    gap: '1rem',
    autoScroll: {
      speed: 1,
    },
    breakpoints: {
      767: {
        direction: 'ltr',
        height: 'calc(100vw * 316 / var(--width_base))',
        gap: '0rem',
      }
    }
  })
  splide.mount({ AutoScroll })


}