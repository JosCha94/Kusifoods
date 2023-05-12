//@ts-nocheck
import $ from "jquery";
import "slick-carousel";
import "slick-carousel/slick/slick.css";
import "slick-carousel/slick/slick-theme.css";
import "./style.scss";

//@ts-ignore
$(".main-banner").slick({
  slidesToShow: 1,
  slidesToScroll: 1,
  autoplay: true,
  autoplaySpeed: 2000,
  arrows: true,
  prevArrow:
    '<div class="slick-prev size-svg"><svg width="125" height="22" viewBox="0 0 125 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15.4 22L0 11L15.4 0L10.605 9.42857L124.5 9.42857V12.5714L10.605 12.5714L15.4 22Z" fill="#EAD2AA"/></svg></div>',
  nextArrow:
    '<div class="slick-next size-svg"><svg width="125" height="22" viewBox="0 0 125 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M109.1 -1.34631e-06L124.5 11L109.1 22L113.895 12.5714L8.24272e-07 12.5714L1.09903e-06 9.42856L113.895 9.42857L109.1 -1.34631e-06Z" fill="#EAD2AA"/></svg></div>',
  dots: false,
  fade: false,
  cssEase: "linear",
  responsive: [
    {
      breakpoint: 480,
      settings: {
        dots: true,
        arrows:false,
      },
    },
  ],
});

//@ts-ignore
$(".slider-productos ul").slick({
  slidesToShow: 3,
  slidesToScroll: 1,
  autoplay: false,
  autoplaySpeed: 2000,
  arrows: true,
  dots: false,
  variableWidth: true,
  centerMode: true,
  prevArrow:
    '<div class="slick-prev size-svg"><svg width="125" height="22" viewBox="0 0 125 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15.4 22L0 11L15.4 0L10.605 9.42857L124.5 9.42857V12.5714L10.605 12.5714L15.4 22Z" fill="#262323"/></svg></div>',
  nextArrow:
    '<div class="slick-next size-svg"><svg width="125" height="22" viewBox="0 0 125 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M109.1 -1.34631e-06L124.5 11L109.1 22L113.895 12.5714L8.24272e-07 12.5714L1.09903e-06 9.42856L113.895 9.42857L109.1 -1.34631e-06Z" fill="#262323"/></svg></div>',
});

//@ts-ignore
$(".slider-chefs").slick({
  slidesToShow: 3,
  slidesToScroll: 1,
  autoplay: false,
  autoplaySpeed: 2000,
  arrows: false,
  dots: false,
  variableWidth: false,
  centerMode: true,
  vertical: true,
  verticalSwiping: true,
});

//@ts-ignore
$(".slider-market").slick({
  slidesToShow: 4,
  slidesToScroll: 1,
  autoplay: false,
  autoplaySpeed: 2000,
  arrows: true,
  dots: false,
  variableWidth: true,
  centerMode: false,
  prevArrow:
    '<div class="slick-prev size-svg"><svg width="125" height="22" viewBox="0 0 125 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15.4 22L0 11L15.4 0L10.605 9.42857L124.5 9.42857V12.5714L10.605 12.5714L15.4 22Z" fill="#262323"/></svg></div>',
  nextArrow:
    '<div class="slick-next size-svg"><svg width="125" height="22" viewBox="0 0 125 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M109.1 -1.34631e-06L124.5 11L109.1 22L113.895 12.5714L8.24272e-07 12.5714L1.09903e-06 9.42856L113.895 9.42857L109.1 -1.34631e-06Z" fill="#262323"/></svg></div>',
});

//@ts-ignore
$(".slider-productos-2").slick({
  slidesToShow: 1,
  slidesToScroll: 1,
  autoplay: true,
  autoplaySpeed: 2000,
  arrows: true,
  prevArrow:
    '<div class="slick-prev size-svg"><svg width="125" height="22" viewBox="0 0 125 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15.4 22L0 11L15.4 0L10.605 9.42857L124.5 9.42857V12.5714L10.605 12.5714L15.4 22Z" fill="#EAD2AA"/></svg></div>',
  nextArrow:
    '<div class="slick-next size-svg"><svg width="125" height="22" viewBox="0 0 125 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M109.1 -1.34631e-06L124.5 11L109.1 22L113.895 12.5714L8.24272e-07 12.5714L1.09903e-06 9.42856L113.895 9.42857L109.1 -1.34631e-06Z" fill="#EAD2AA"/></svg></div>',
  dots: false,
  fade: false,
  cssEase: "linear",
  responsive: [
    {
      breakpoint: 480,
      settings: {
        dots: true,
      },
    },
  ],
});
//galeria-de-img
//@ts-ignore
$(".galeria-de-img").slick({
  slidesToShow: 2,
  slidesToScroll: 2,
  autoplay: true,
  autoplaySpeed: 2000,
  arrows: false,
  dots: false,
  variableWidth: true,
  centerMode: false,
  infinity: true,
});
//row-more-products
//@ts-ignore
$(".row-more-products").slick({
  slidesToShow: 4,
  slidesToScroll: 1,
  autoplay: false,
  autoplaySpeed: 2000,
  arrows: true,
  dots: false,
  prevArrow:
    '<div class="slick-prev size-svg"><svg width="125" height="22" viewBox="0 0 125 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15.4 22L0 11L15.4 0L10.605 9.42857L124.5 9.42857V12.5714L10.605 12.5714L15.4 22Z" fill="#EAD2AA"/></svg></div>',
  nextArrow:
    '<div class="slick-next size-svg"><svg width="125" height="22" viewBox="0 0 125 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M109.1 -1.34631e-06L124.5 11L109.1 22L113.895 12.5714L8.24272e-07 12.5714L1.09903e-06 9.42856L113.895 9.42857L109.1 -1.34631e-06Z" fill="#EAD2AA"/></svg></div>',
  variableWidth: true,
  centerMode: false,
  infinity: true,
});

//@ts-ignore
$(window).scroll(scrollFunction);
function scrollFunction(urlActual) {
  if ($(document).scrollTop() > 80) {
    $(".navbar").addClass("scrolled");
    $(".menu li a").addClass("scrolled");
    $(".logo path").css("fill", "#262323");
  } else {
    if (
      window.location.href.indexOf("/products/") > -1 ||
      window.location.href.indexOf("/recipes/") > -1 ||
      window.location.href.indexOf("/legales/") > -1
    ) {
    }else{
    $(".navbar").removeClass("scrolled");
    $(".menu li a").removeClass("scrolled");
    $(".logo path").css("fill", "#EAD2AA");
  }}
}

function cambiar_menu() {
  if (
    window.location.href.indexOf("/products/") > -1 ||
    window.location.href.indexOf("/recipes/") > -1 ||
    window.location.href.indexOf("/legales/") > -1
  ) {
    $(".navbar").addClass("scrolled");
    $(".menu li a").addClass("scrolled");
    $(".logo path").css("fill", "#262323");
  }
}

jQuery(document).ready(function () {
  cambiar_menu();
});

// MODAL REVIEWS
let autor = document.getElementById('author');
	let email = document.getElementById('email');
	let comentario = document.getElementById('comment');

	function paraFormModal(input) {
		input.addEventListener('input', function() {
			if (this.value.length > 0) {
				this.classList.add('filled');
			} else {
				this.classList.remove('filled');
			}
		});
	}

	paraFormModal(autor);
	paraFormModal(email);
	paraFormModal(comentario);
// END MODAL REVIEWS

// $("#ex1").modal({
//   escapeClose: false,
//   clickClose: false,
//   showClose: false
// });

// document.querySelector('.modal')({
//   escapeClose: false,
//   clickClose: false,
//   showClose: false
// })
