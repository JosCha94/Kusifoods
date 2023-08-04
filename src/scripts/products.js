import $ from "jquery"

// jQuery(".arrow-cat").on("mouseover", function () {
//   jQuery(".col-links-prod").css("display", "none");
//   jQuery(".col-links-prod").css("visibility", "hidden");
//   jQuery(".op-text").css("opacity", "0.25");
//   jQuery(".op-text p").css("display", "-webkit-box");
//   jQuery(".op-text p").css("-webkit-line-clamp", "3");
//   jQuery(".arrow-cat").css("display", "flex");
//   jQuery(this).parent().find(".col-links-prod").css("display", "flex");
//   jQuery(this).parent().find(".col-links-prod").css("visibility", "visible");
//   jQuery(this).parent().find(".op-text p").css("-webkit-line-clamp", "100");
//   jQuery(this).parent().find(".op-text p").css("cursor", "pointer");
//   jQuery(this).parent().find(".op-text").css("opacity", "1");
//   jQuery(this).parent().find(".op-text p").slideDown("slow");
//   jQuery(this).css("display", "none");
// });

// jQuery(".pdt").on("mouseover", function () {
//   jQuery(".col-links-prod").css("display", "none");
//   jQuery(".col-links-prod").css("visibility", "hidden");
//   jQuery(".op-text").css("opacity", "0.25");
//   jQuery(".op-text p").css("display", "-webkit-box");
//   jQuery(".op-text p").css("-webkit-line-clamp", "3");
//   jQuery(".arrow-cat").css("display", "block");
//   jQuery(".pdt").css("display", "flex");
//   jQuery(this).parent().find(".col-links-prod").css("display", "flex");
//   jQuery(this).parent().find(".col-links-prod").css("visibility", "visible");
//   jQuery(this).parent().find(".op-text p").css("-webkit-line-clamp", "100");
//   jQuery(this).parent().find(".op-text p").css("cursor", "pointer");
//   jQuery(this).parent().find(".op-text").css("opacity", "1");
//   jQuery(this).parent().find(".op-text p").slideDown("slow");
// });

$(".btn-chk-cart,.btn-slider-cart").click(function () {
    $(".slider-cart").slideToggle();
    $(".arrow-cart").toggleClass("arrow-btn-active");
    $(".div_checkout-child-2").toggleClass("height-100-bg");
  });
  