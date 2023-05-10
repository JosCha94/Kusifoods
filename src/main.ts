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
window.onscroll = function () {
  scrollFunction();
};
//@ts-ignore
var pathname = window.location.pathname;
const myArray = pathname.split("/");
console.log(myArray);

function scrollFunction() {
  if (document.body.scrollTop > 80 || document.documentElement.scrollTop > 80) {
    if(myArray[1]=='products'){
    document.querySelector(".navbar").classList.add("scrolled");
    document.querySelectorAll(".menu li a").forEach(function (element) {
      element.classList.add("scrolled");
    });
    document.querySelectorAll(".logo path").forEach(function (element) {
      element.style.fill = "#262323";
    });
  }
  else{
    document.querySelector(".navbar").classList.add("scrolled");
    document.querySelectorAll(".menu li a").forEach(function (element) {
      element.classList.add("scrolled");
    });
    document.querySelectorAll(".logo path").forEach(function (element) {
      element.style.fill = "#262323";
    });
  }
  } else {
    if(myArray[1]!='products'){
    document.querySelector(".navbar").classList.remove("scrolled");
    document.querySelectorAll(".menu li a").forEach(function (element) {
      element.classList.remove("scrolled");
    });
    document.querySelectorAll(".logo path").forEach(function (element) {
      element.style.fill = "#EAD2AA";
    });
    }
  }
}
//@ts-ignore
jQuery( document ).ready(function() {
var pathname = window.location.pathname;
const myArray = pathname.split("/");
console.log(myArray[1]);
if(myArray[1]=='products'){
  jQuery(".menu li a").addClass("scrolled");
  document.querySelectorAll(".logo path").forEach(function (element) {
    element.style.fill = "#262323";
  });
}
});