//@ts-nocheck
import $ from "jquery";
import "slick-carousel";
import "slick-carousel/slick/slick.css";
import "slick-carousel/slick/slick-theme.css";
import "./style.scss";
import "jquery-modal/jquery.modal.min.css";
import "jquery-modal/jquery.modal.min.js";
import "@splidejs/splide/css";
import "./scripts/index.js";

//@ts-ignore

//utils
import { handleButtonAddToCart } from "./utils/addToCart";
import { handleAjaxAddtoCartButton } from "./utils/getCartProductCounter";
import { handleDeleteProductInCart } from "./utils/deleteProductInCart";
import { handleUpdateCart } from "./utils/updateCart";

//pages
import "./pages";
import { initMenu } from "./partials";

$(document).ready(function () {
  // console.log('asdasdsa');
  // changeArrows();
  if (window.location.pathname.indexOf("/order-received/") > -1) {
    bloquearNavegacion();
  }
  // Readonly ipt modal cart
  $(".vi_wcaio_qty").prop("readonly", true);
});

// function changeArrows() {
//   $(".vi_wcaio_minus").html(
//     '<svg width="11" height="14" viewBox="0 0 11 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.1438 13.9157L0.714844 6.95786L10.1438 0L7.20797 5.96388L6.5 6.95786L7.20797 7.95184L10.1438 13.9157Z" fill="#262323"></path></svg>'
//   );
//   $(".vi_wcaio_plus").html(
//     '<svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.000732685 0.000286232L9.42969 6.95815L0.000731468 13.916L2.93657 7.95213L3.64453 6.95815L2.93657 5.96417L0.000732685 0.000286232Z" fill="#262323"></path></svg>'
//   );
// }

function bloquearNavegacion() {
  // Reemplazar la entrada actual en el historial
  history.replaceState(null, null, location.href);
  $(window).on("popstate", function () {
    history.go(1);
  });
}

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
    '<div class="slick-prev size-svg"><svg width="43" height="22" viewBox="0 0 43 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path id="line_start_arrow_notch" d="M15.4 22L0 11L15.4 0L10.605 9.42857L42.6095 9.42855V12.5714L10.605 12.5714L15.4 22Z" fill="#262323"/></svg></div>',
  nextArrow:
    '<div class="slick-next size-svg"><svg width="43" height="22" viewBox="0 0 43 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path id="line_start_arrow_notch" d="M27.2094 -1.34631e-06L42.6094 11L27.2094 22L32.0044 12.5714L-9.07285e-05 12.5714L-9.04537e-05 9.42858L32.0044 9.42857L27.2094 -1.34631e-06Z" fill="#262323"/></svg></div>',
});

//@ts-ignore
$(".slider-market").slick({
  infinite: true,
  slidesToShow: 4,
  slidesToScroll: 1,
  autoplay: true,
  autoplaySpeed: 1,
  speed: 4000,
  pauseOnHover: false,
  pauseOnFocus: false,
  arrows: true,
  dots: false,
  variableWidth: true,
  centerMode: false,
  // prevArrow:
  //   '<div class="slick-prev size-svg"><svg width="125" height="22" viewBox="0 0 125 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15.4 22L0 11L15.4 0L10.605 9.42857L124.5 9.42857V12.5714L10.605 12.5714L15.4 22Z" fill="#262323"/></svg></div>',
  // nextArrow:
  //   '<div class="slick-next size-svg"><svg width="125" height="22" viewBox="0 0 125 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M109.1 -1.34631e-06L124.5 11L109.1 22L113.895 12.5714L8.24272e-07 12.5714L1.09903e-06 9.42856L113.895 9.42857L109.1 -1.34631e-06Z" fill="#262323"/></svg></div>',
  afterChange: function (slick, currentSlide) {
    if (currentSlide.currentSlide === currentSlide.slideCount - 1) {
      $(".slider-market").slick("slickGoTo", 0);
    }
  },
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
    '<div class="slick-prev size-svg"><svg width="43" height="22" viewBox="0 0 43 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path id="line_start_arrow_notch" d="M15.4 22L0 11L15.4 0L10.605 9.42857L42.6095 9.42855V12.5714L10.605 12.5714L15.4 22Z" fill="#262323"/></svg></div>',
  nextArrow:
    '<div class="slick-next size-svg"><svg width="43" height="22" viewBox="0 0 43 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path id="line_start_arrow_notch" d="M27.2094 -1.34631e-06L42.6094 11L27.2094 22L32.0044 12.5714L-9.07285e-05 12.5714L-9.04537e-05 9.42858L32.0044 9.42857L27.2094 -1.34631e-06Z" fill="#262323"/></svg></div>',
  variableWidth: true,
  centerMode: false,
  infinity: true,
  responsive: [
    {
      breakpoint: 767,
      settings: {
        slidesToShow: 1,
        variableWidth: false,
        dots: true,
      },
    },
  ],
});
//@ts-ignore
$(".slider-steps").slick({
  slidesToShow: 2,
  slidesToScroll: 1,
  autoplay: false,
  autoplaySpeed: 2000,
  arrows: true,
  dots: false,
  variableWidth: true,
  centerMode: false,
  infinity: true,
  prevArrow:
    '<div class="slick-prev size-svg"><svg width="43" height="22" viewBox="0 0 43 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path id="line_start_arrow_notch" d="M15.4 22L0 11L15.4 0L10.605 9.42857L42.6095 9.42855V12.5714L10.605 12.5714L15.4 22Z" fill="#262323"/></svg></div>',
  nextArrow:
    '<div class="slick-next size-svg"><svg width="43" height="22" viewBox="0 0 43 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path id="line_start_arrow_notch" d="M27.2094 -1.34631e-06L42.6094 11L27.2094 22L32.0044 12.5714L-9.07285e-05 12.5714L-9.04537e-05 9.42858L32.0044 9.42857L27.2094 -1.34631e-06Z" fill="#262323"/></svg></div>',
  responsive: [
    {
      breakpoint: 767,
      settings: "unslick",
    },
  ],
});

//@ts-ignore
jQuery(document).ready(function () {
  /**
   * Inicializamos el menu del header
   */
  initMenu();

  /**
   * Inicializamos esuchas de los botones
   * para añadir al carrito por FETCH
   */
  //handleButtonAddToCart()

  /**
   * Inicializamos los eventos click de los botones ajax_add_to_cart
   * para luego actular el carrito
   */
  handleAjaxAddtoCartButton();

  /**
   * Inicializamos los eventos click de los botones
   * de eliminacion de pructos en carrito
   * para luego actualizar el carrito
   */
  handleDeleteProductInCart();

  /**
   *
   */
  handleUpdateCart();

  $(".close-btn").click(function () {
    $("#slideoutmenu").toggleClass("active-menu");
  });
});

//@ts-ignore
jQuery(".combo-products").on("change", function () {
  let url_jump = jQuery(".combo-products option:selected").attr("data-href");
  $(location).attr("href", url_jump);
});


//@ts-ignore
jQuery(".changeRecipe").on("change", function () {
  let class_select_r = jQuery(this).val();
  let clase_ = "." + class_select_r;
  jQuery(".link-receta").css("display", "none");
  jQuery(".link-receta").filter(clase_).css("display", "flex");
  jQuery(".changeProduct option:first").prop("selected", true);
});

//@ts-ignore
jQuery(".changeProduct").on("change", function () {
  let class_select_p = jQuery(this).val();
  let clase_ = "." + class_select_p;
  jQuery(".link-receta").css("display", "none");
  jQuery(".link-receta").filter(clase_).css("display", "flex");
  jQuery(".changeRecipe option:first").prop("selected", true);
});

const btnCantidad = $('[name="btn_cantidad"]');
const btnActualizar = $('[name="update_cart"]');

btnCantidad.each(function () {
  $(this).click(function () {
    btnActualizar.css("display", "block");
    btnActualizar.css("display", "flex");
  });
});

const cartForm = $("#cart-form");
const sub_t = $(".sub_t");
// const total = $('#total');
const sub_c = $(".sub_c");

cartForm.submit(function (event) {
  event.preventDefault();
  btnActualizar.css("display", "none");

  // let totalValue = 0;
  // sub_c.each(function() {
  //   totalValue += parseFloat($(this).text());
  // });
  // total.text('Total: ' + totalValue.toFixed(2));

  sub_t.each(function () {
    $(this).css("display", "none");
  });
});
//@ts-ignore
jQuery(".carro-icon").on("click", function () {
  jQuery(".vi-wcaio-sidebar-cart-icon-wrap").click();
});


<<<<<<< HEAD
  const btnCantidad = $('[name="btn_cantidad"]');
  const btnActualizar = $('[name="update_cart"]');

  btnCantidad.each(function() {
    $(this).click(function() {
      btnActualizar.css('display', 'block');
      btnActualizar.css('display', 'flex');
    });
  });

  const cartForm = $('#cart-form');
  const sub_t = $('.sub_t');
  // const total = $('#total');
  const sub_c = $('.sub_c');

  cartForm.submit(function(event) {
    event.preventDefault();
    btnActualizar.css('display', 'none');

    // let totalValue = 0;
    // sub_c.each(function() {
    //   totalValue += parseFloat($(this).text());
    // });
    // total.text('Total: ' + totalValue.toFixed(2));

    sub_t.each(function() {
      $(this).css('display', 'none');
    });
  });
//@ts-ignore
jQuery( ".carro-icon" ).on( "click", function() {
  jQuery('.vi-wcaio-sidebar-cart-icon-wrap').click();
});
=======

// change address link on btn see all
jQuery(document).ready(function () {
  jQuery(
    ".slider-productos .slick-slider .slick-list .slick-track .slick-slide div .product .col-links-prod .btn-trans"
  ).attr("href", window.location.href + "/products/");

  jQuery(
    ".slider-productos .slick-slider .slick-list .slick-track .slick-slide div .product a img"
  ).attr("alt", "best selling product in kusi foods");

});



>>>>>>> devJose
