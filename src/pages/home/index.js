import Splide from "@splidejs/splide";
import { AutoScroll } from "@splidejs/splide-extension-auto-scroll";

export function initHomeSlider() {
	const banner = document.querySelector(".main-banner");
	if (!banner) return;
	const slides = banner.querySelectorAll(".splide__slide");
    const cantSlides = slides.length;
	// console.log(cantSlides);
	const splide = new Splide(banner, {
		type: "slide",
		speed: 2000,
		autoplay: true,
		interval: 6000,
		pauseOnHover: false,
		pagination: false,
		arrows: (cantSlides > 1)? true : false,
		isNavigation: true,
		perPage: 1,
		perMove: 1,
		drag:(cantSlides > 1)? true : false,
		// padding: 'calc(100vw * 190 / var(--width-base))',
		focus: "center",
		updateOnMove: true,
		throttle: 300,
		// flickMaxPages: 3,
		breakpoints: {
			767: {
				perPage: 1,
				padding: "0",
				arrows: false,
			},
		},
	});
	
	splide.mount();
}

export function initOurStorySlide() {
	const ourStory = document.querySelector(".our-story-slide");

	if (!ourStory) return;

	const splide = new Splide(ourStory, {
		type: "loop",
		drag: "free",
		focus: "center",
		perPage: 1,
		pagination: false,
		arrows: false,
		direction: "ttb",
		height: "calc(100vw * 900 / var(--width_base))",
		autoHeight: true,
		wheel: false,
		gap: "1rem",
		autoScroll: {
			speed: 1,
		},
    drag: false,
		breakpoints: {
			767: {
				direction: "ltr",
				height: "calc(100vw * 316 / var(--width_base))",
				gap: "0rem",
			},
		},
	});
	splide.mount({ AutoScroll });
}
