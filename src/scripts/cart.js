import $ from "jquery"
// style for cart view
$(document).ready(function () {
  if (window.location.pathname.indexOf("/cart/") > -1) {
    $(".div_inside-modalCar").css("background", "#FAF5E5");
    $(".div_inside-modalCar").css(
      "width",
      "calc(100vw * (857 / var(--width_base)))"
    );
    $(".div_inside-modalCar").css("padding", "10px 20px");
    $(".div_inside-modalCar").css("margin-top", "40px");
    $(".div_inside-modalCar").css("margin-left", "auto");
    $(".div_inside-modalCar").css("margin-right", "auto");
  }
});

$(document).ready(function () {
  let anchoVentana = $(window).width();

  if (anchoVentana < 768) {
    let altura = $('.div-shipping-cart').height();

    $('.chk-checkout-section').css('height', altura + 'px');
  }
});
