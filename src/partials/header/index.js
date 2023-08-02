import $ from "jquery"

export function initMenu() {

  $(".toggle-menu").click(function () {
    $("#slideoutmenu").toggleClass("active-menu")
    $('.navbar').toggleClass('is-open')
    $(this).toggleClass("active-svg")
  })

  const isNotNavbarTranparent = $(document).find('.is-not-navbar-transparent')
  if (isNotNavbarTranparent.length > 0) $('.navbar').addClass('is-not-transparent')

  if (window.location.href.indexOf("/order-received/") > -1 ||
    window.location.href.indexOf("/recipes/") > -1) {
    $('.navbar').addClass('is-not-transparent');
  }


  $(window).on('scroll', _ => {
    if ($(document).scrollTop() > 80) {
      $('.navbar').addClass('scrolled')
    } else {
      $('.navbar').removeClass('scrolled')
    }
  })
}

jQuery(document).ready(function () {
  if (
    window.location.pathname.indexOf("/products/") > -1 ||
    window.location.pathname.indexOf("/checkout/") > -1 ||
    window.location.pathname.indexOf("/recipes/") > -1 ||
    window.location.pathname.indexOf("/legales/") > -1
  ) {
    $(".estilo-idiomas").css("color", "#262323");
    $(".estilo-idiomas a").css("color", "#262323");
  }

  $(window).scroll(scrollFunction);
  function scrollFunction() {
    if ($(document).scrollTop() > 80) {
      $(".estilo-idiomas").css("color", "#262323");
      $(".estilo-idiomas a").css("color", "#262323");
    } else {
      if (
        window.location.pathname.indexOf("/products/") > -1 ||
        window.location.pathname.indexOf("/checkout/") > -1 ||
        window.location.pathname.indexOf("/recipes/") > -1 ||
        window.location.pathname.indexOf("/legales/") > -1
      ) {
        $(".estilo-idiomas").css("color", "#262323");
        $(".estilo-idiomas a").css("color", "#262323");
      } else {
        $(".estilo-idiomas").css("color", "#EAD2AA");
        $(".estilo-idiomas a").css("color", "#EAD2AA");
      }
    }
  }
});

