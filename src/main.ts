//@ts-nocheck
import $ from "jquery";
import "slick-carousel";
import "slick-carousel/slick/slick.css";
import "slick-carousel/slick/slick-theme.css";
import "./style.scss";
import "jquery-modal/jquery.modal.min.css";
import "jquery-modal/jquery.modal.min.js";
//@ts-ignore

//utils
import { handleButtonAddToCart } from "./utils/addToCart";
import { handleAjaxAddtoCartButton } from "./utils/getCartProductCounter";
import { handleDeleteProductInCart } from "./utils/deleteProductInCart";
import { handleUpdateCart } from "./utils/updateCart";

//pages
import "./pages/product";
import { initMenu } from "./partials";

$(".main-banner").not(".img-banner-other").slick({
  slidesToShow: 1,
  slidesToScroll: 1,
  autoplay: false,
  autoplaySpeed: 2000,
  arrows: true,
  prevArrow:
    '<div class="slick-prev size-svg"><svg width="125" height="22" viewBox="0 0 125 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15.4 22L0 11L15.4 0L10.605 9.42857L124.5 9.42857V12.5714L10.605 12.5714L15.4 22Z" fill="#EAD2AA"/></svg></div>',
  nextArrow:
    '<div class="slick-next size-svg"><svg width="125" height="22" viewBox="0 0 125 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M109.1 -1.34631e-06L124.5 11L109.1 22L113.895 12.5714L8.24272e-07 12.5714L1.09903e-06 9.42856L113.895 9.42857L109.1 -1.34631e-06Z" fill="#EAD2AA"/></svg></div>',
  dots: false,
  fade: false,
  cssEase: "linear",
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
  autoplay: true,
  autoplaySpeed: 200,
  speed: 4000,
  pauseOnHover: false,
  pauseOnFocus: false,
  arrows: false,
  dots: false,
  variableWidth: false,
  centerMode: true,
  vertical: true,
  verticalSwiping: true,
  afterChange: function (slick, currentSlide) {
    if (currentSlide.currentSlide === currentSlide.slideCount - 1) {
      $(".slider-market").slick("slickGoTo", 0);
    }
  },
  responsive: [
    {
      breakpoint: 767,
      settings: {
        dots: false,
        arrows: false,
        slidesToShow: 1,
        vertical: false,
        centerMode: false,
        verticalSwiping: false,
        variableWidth: true,
      },
    },
  ],
});
//@ts-ignore
$(".slider-market").slick({
  slidesToShow: 4,
  slidesToScroll: 1,
  autoplay: true,
  autoplaySpeed: 200,
  speed: 4000,
  pauseOnHover: false,
  pauseOnFocus: false,
  arrows: true,
  dots: false,
  variableWidth: true,
  centerMode: false,
  prevArrow:
    '<div class="slick-prev size-svg"><svg width="125" height="22" viewBox="0 0 125 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15.4 22L0 11L15.4 0L10.605 9.42857L124.5 9.42857V12.5714L10.605 12.5714L15.4 22Z" fill="#262323"/></svg></div>',
  nextArrow:
    '<div class="slick-next size-svg"><svg width="125" height="22" viewBox="0 0 125 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M109.1 -1.34631e-06L124.5 11L109.1 22L113.895 12.5714L8.24272e-07 12.5714L1.09903e-06 9.42856L113.895 9.42857L109.1 -1.34631e-06Z" fill="#262323"/></svg></div>',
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
    '<div class="slick-prev size-svg"><svg width="125" height="22" viewBox="0 0 125 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15.4 22L0 11L15.4 0L10.605 9.42857L124.5 9.42857V12.5714L10.605 12.5714L15.4 22Z" fill="#EAD2AA"/></svg></div>',
  nextArrow:
    '<div class="slick-next size-svg"><svg width="125" height="22" viewBox="0 0 125 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M109.1 -1.34631e-06L124.5 11L109.1 22L113.895 12.5714L8.24272e-07 12.5714L1.09903e-06 9.42856L113.895 9.42857L109.1 -1.34631e-06Z" fill="#EAD2AA"/></svg></div>',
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
    '<div class="slick-prev size-svg"><svg width="125" height="22" viewBox="0 0 125 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15.4 22L0 11L15.4 0L10.605 9.42857L124.5 9.42857V12.5714L10.605 12.5714L15.4 22Z" fill="#EAD2AA"/></svg></div>',
  nextArrow:
    '<div class="slick-next size-svg"><svg width="125" height="22" viewBox="0 0 125 22" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M109.1 -1.34631e-06L124.5 11L109.1 22L113.895 12.5714L8.24272e-07 12.5714L1.09903e-06 9.42856L113.895 9.42857L109.1 -1.34631e-06Z" fill="#EAD2AA"/></svg></div>',
  responsive: [
    {
      breakpoint: 767,
      settings: "unslick",
    },
  ],
});
//@ts-ignore

jQuery(document).ready(function () {
  if ($(window).width() > 768) {
    if (
      window.location.href.indexOf("/products/") > -1 ||
      window.location.href.indexOf("/recipes/") > -1 ||
      window.location.href.indexOf("/legales/") > -1 ||
      window.location.href.indexOf("/checkout/") > -1
    ) {
      $(".navbar").addClass("scrolled");
      $(".menu li a").addClass("scrolled");
      $(".logo path").css("fill", "#262323");
      $(".icon-cart path").css("fill", "#262323");
    }

    $(window).scroll(scrollFunction);
    function scrollFunction(urlActual) {
      if ($(document).scrollTop() > 80) {
        $(".navbar").addClass("scrolled");
        $(".menu li a").addClass("scrolled");
        $(".logo path").css("fill", "#262323");

        $(".icon-cart path").css("fill", "#262323");
      } else {
        if (
          window.location.href.indexOf("/products/") > -1 ||
          window.location.href.indexOf("/recipes/") > -1 ||
          window.location.href.indexOf("/legales/") > -1 ||
          window.location.href.indexOf("/checkout/") > -1
        ) {
        } else {
          $(".navbar").removeClass("scrolled");
          $(".menu li a").removeClass("scrolled");
          $(".logo path").css("fill", "#EAD2AA");
          $(".icon-cart path").css("fill", "#EAD2AA");
        }
      }
    }
  }

  if ($(window).width() <= 768) {
    if (
      window.location.href.indexOf("/products/") > -1 ||
      window.location.href.indexOf("/recipes/") > -1 ||
      window.location.href.indexOf("/legales/") > -1 ||
      window.location.href.indexOf("/checkout/") > -1
    ) {
      $(".navbar").css("background", "#FAF5E5");
      $(".logo path").css("fill", "#262323");
      $(".icon-cart path").css("fill", "#262323");
      $(".toggle-menu svg path").css("fill", "#262323");
    }

    $(window).scroll(scrollFunction);
    function scrollFunction(urlActual) {
      if ($(document).scrollTop() > 80) {
        if (
          window.location.href.indexOf("/products/") > -1 ||
          window.location.href.indexOf("/recipes/") > -1 ||
          window.location.href.indexOf("/legales/") > -1 ||
          window.location.href.indexOf("/checkout/") > -1
        ) {
          $(".navbar").addClass("scrolledMB");
          $(".logo path").css("fill", "#262323");
          $(".icon-cart path").css("fill", "#262323");
          $(".toggle-menu svg path").css("fill", "#262323");
        } else {
          $(".navbar").addClass("scrolledMB");
          $(".logo path").css("fill", "#EAD2AA");
          $(".icon-cart path").css("fill", "#EAD2AA");
          $(".toggle-menu svg path").css("fill", "#EAD2AA");
        }
      } else {
        if (
          window.location.href.indexOf("/products/") > -1 ||
          window.location.href.indexOf("/recipes/") > -1 ||
          window.location.href.indexOf("/legales/") > -1 ||
          window.location.href.indexOf("/checkout/") > -1
        ) {
        } else {
          $(".navbar").removeClass("scrolledMB");
          $(".logo path").css("fill", "#EAD2AA");
          $(".icon-cart path").css("fill", "#EAD2AA");
          $(".toggle-menu svg path").css("fill", "#EAD2AA");
        }
      }
    }
  }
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
jQuery(".arrow-cat").on("mouseover", function () {
  jQuery(".col-links-prod").css("display", "none");
  jQuery(".col-links-prod").css("visibility", "hidden");
  jQuery(".op-text").css("opacity", "0.25");
  jQuery(".op-text p").css("display", "-webkit-box");
  jQuery(".op-text p").css("-webkit-line-clamp", "3");
  jQuery(".arrow-cat").css("display", "flex");
  jQuery(this).parent().find(".col-links-prod").css("display", "flex");
  jQuery(this).parent().find(".col-links-prod").css("visibility", "visible");
  jQuery(this).parent().find(".op-text p").css("-webkit-line-clamp", "100");
  jQuery(this).parent().find(".op-text p").css("cursor", "pointer");
  jQuery(this).parent().find(".op-text").css("opacity", "1");
  jQuery(this).parent().find(".op-text p").slideDown("slow");
  jQuery(this).css("display", "none");
});

jQuery(".pdt").on("mouseover", function () {
  jQuery(".col-links-prod").css("display", "none");
  jQuery(".col-links-prod").css("visibility", "hidden");
  jQuery(".op-text").css("opacity", "0.25");
  jQuery(".op-text p").css("display", "-webkit-box");
  jQuery(".op-text p").css("-webkit-line-clamp", "3");
  jQuery(".pdt").css("display", "flex");
  jQuery(this).parent().find(".col-links-prod").css("display", "flex");
  jQuery(this).parent().find(".col-links-prod").css("visibility", "visible");
  jQuery(this).parent().find(".op-text p").css("-webkit-line-clamp", "100");
  jQuery(this).parent().find(".op-text p").css("cursor", "pointer");
  jQuery(this).parent().find(".op-text").css("opacity", "1");
  jQuery(this).parent().find(".op-text p").slideDown("slow");
});
//@ts-ignore
jQuery(".combo-products").on("change", function () {
  let url_jump = jQuery(".combo-products option:selected").attr("data-href");
  $(location).attr("href", url_jump);
});

//@ts-ignore
jQuery(".btn_send").on("click", function () {
  let radioButtons = $('[name="rating"]');
  let comment = $("#comment");
  let author = $("#author");
  let email = $("#email");

  let msj_stars = $("#msj_stars");
  let msj_comment = $("#msj_comment");
  let msj_author = $("#msj_author");
  let msj_email = $("#msj_email");

  let seleccionado = false;
  radioButtons.each(function () {
    if ($(this).is(":checked")) {
      seleccionado = true;
      return false;
    }
  });

  if (!seleccionado) {
    msj_stars.css("display", "block").text("Please select a score.");
    return false;
  } else {
    radioButtons.eq(0).parent().css("border", "none");
    msj_stars.css("display", "none");
  }

  if ($.trim(comment.val()).length === 0) {
    comment.css("border", "1px solid #A52312");
    msj_comment.css("display", "block").text("Please write a comment.");
    return false;
  } else {
    comment.css("border", "none");
    msj_comment.css("display", "none");
  }

  if ($.trim(author.val()).length === 0) {
    author.css("border", "1px solid #A52312");
    msj_author.css("display", "block").text("Please enter your name.");
    return false;
  } else {
    author.css("border", "none");
    msj_author.css("display", "none");
  }

  if ($.trim(email.val()).length === 0 || !EmailValido(email.val())) {
    email.css("border", "1px solid #A52312");
    msj_email.css("display", "block").text("Please enter a valid email.");
    return false;
  } else {
    email.css("border", "none");
    msj_email.css("display", "none");
  }

  return true;
});

function EmailValido(email) {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return emailRegex.test(email);
}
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

jQuery(document).ready(function () {
  let shop_table = $(".shop_table");
  let city = $("#billing_city");
  let address = $("#billing_address_1");
  let zip = $("#billing_postcode");

  city.attr("placeholder", "City");
  address.attr("placeholder", "Address");
  zip.attr("placeholder", "Zip code");

  if (window.location.pathname.indexOf("/order-received/") > -1) {
    shop_table.css("display", "block");
  }
});

jQuery(".btn-pay-chk").on("click", function () {
  let p_errores = $("#p_errores");

  let country = $("#billing_country");
  let f_name = $("#billing_first_name");
  let l_name = $("#billing_last_name");
  let address = $("#billing_address_1");
  let city = $("#billing_city");
  let state = $("#billing_state");
  let zip = $("#billing_postcode");
  let phone = $("#billing_phone");
  let mail = $("#billing_email");

  let fild_state = $("#billing_state_field");
  let fild_zip = $("#billing_postcode_field");

  let errores = [];

  if (country.val() === "") {
    country.css("border", "1px solid #A52312");
    errores.push("* Please, select a state.");
  } else {
    country.css("border", "none");
  }

  if ($.trim(f_name.val()).length === 0) {
    f_name.css("border", "1px solid #A52312");
    errores.push("* Please, write a name.");
  } else {
    f_name.css("border", "none");
  }

  if ($.trim(l_name.val()).length === 0) {
    l_name.css("border", "1px solid #A52312");
    errores.push("* Please, write a last name.");
  } else {
    l_name.css("border", "none");
  }

  if ($.trim(address.val()).length === 0) {
    address.css("border", "1px solid #A52312");
    errores.push("* Please, write an address.");
  } else {
    address.css("border", "none");
  }

  if ($.trim(city.val()).length === 0) {
    city.css("border", "1px solid #A52312");
    errores.push("* Please, write a city.");
  } else {
    city.css("border", "none");
  }

  if (fild_state.css("display") != "none") {
    if ($.trim(state.val()).length === 0 || state.val() === "") {
      state.css("border", "1px solid #A52312");
      errores.push("* Please, select a state.");
    } else {
      state.css("border", "none");
    }
  }

  if (fild_zip.css("display") != "none") {
    if ($.trim(zip.val()).length === 0) {
      zip.css("border", "1px solid #A52312");
      errores.push("* Please, write a Zip Code.");
    } else {
      zip.css("border", "none");
    }
  }

  if ($.trim(phone.val()).length === 0) {
    phone.css("border", "1px solid #A52312");
    errores.push("* Please, write a phone number.");
  } else {
    phone.css("border", "none");
  }

  if ($.trim(mail.val()).length === 0) {
    mail.css("border", "1px solid #A52312");
    errores.push("* Please, write an email.");
  } else {
    phone.css("border", "none");
  }

  if (errores != "") {
    jQuery("#div_errores_chk").css("display", "block");
    jQuery("#payment").css("display", "none");
    p_errores.css("white-space", "pre-wrap").html(errores.join("<br/>"));
    return false;
  } else {
    jQuery("#payment").css("display", "block");
    jQuery("#div_errores_chk").css("display", "none");
    return true;
  }
});

// jQuery(".add_to_cart_button").on("click", function () {
//   jQuery(".add_to_cart_button").removeClass("ajax_add_to_cart")

// })

jQuery(document).ready(function () {
  if (window.location.pathname.indexOf("/cart/") > -1) {
    jQuery(".div_inside-modalCar").css("background", "#FAF5E5");
    jQuery(".div_inside-modalCar").css(
      "width",
      "calc(100vw * (857 / var(--width_base)))"
    );
    jQuery(".div_inside-modalCar").css("padding", "10px 20px");
    jQuery(".div_inside-modalCar").css("margin-top", "40px");
    jQuery(".div_inside-modalCar").css("margin-left", "auto");
    jQuery(".div_inside-modalCar").css("margin-right", "auto");
  }
});

jQuery(".icon-cart").on("click", function () {
  if (jQuery(".cart-counter").text() == "0") {
    jQuery(".vi-wcaio-sidebar-cart-footer-action").css("display", "none ");
  } else {
    jQuery(".vi-wcaio-sidebar-cart-footer-action").css("display", "block ");
  }
});

jQuery(".remove").on("click", function () {
  // if (jQuery(".cart-counter").text() == "0") {
    window.location.href = window.location.pathname+"/products/";
  // }
});

