import $ from "jquery"
// diplay checkout button in cart modal
// jQuery(".icon-cart").on("click", function () {
//     if (jQuery(".cart-counter").text() == "0") {
//       jQuery(".vi-wcaio-sidebar-cart-footer-action").css("display", "none ");
//     } else {
//       jQuery(".vi-wcaio-sidebar-cart-footer-action").css("display", "block ");
//     }
//   });
  

  // open car modal after click bottom
function ShowCartModal() {
    vi_wcaio_sc_toggle("show");
  }
  $(".add_pdt, .add_to_cart_button").click(function () {
    ShowCartModal();
  });


