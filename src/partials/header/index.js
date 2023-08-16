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

// jQuery(document).ready(function ($) {
//   let ruta_nueva ="";
//   let ruta_actual = window.location.href;
//   let patron = "http://kusifoods.local/es";
//   if (ruta_actual.startsWith(patron)) {
//     let nuevo_valor = "http://kusifoods.local"; // Reemplaza esto con el valor que deseas
//     ruta_nueva = nuevo_valor + ruta_actual.substring(patron.length);
//   }
// // console.log(ruta_nueva);
//   window.location.href = ruta_nueva;
// })

$('.btn-en').on('click', function() {
  let ruta_nueva ="";
  let ruta_actual = window.location.href;
  // let patron = "https://kusifoods.com/es";
  // let patron = "https://apros-qa.net.pe/kusi-foods/es/";
  let patron = "http://kusifoods.local/es";
  if (ruta_actual.startsWith(patron)) {
      // let nuevo_valor = "https://kusifoods.com";
      // let nuevo_valor = "https://apros-qa.net.pe/kusi-foods/"; 
    let nuevo_valor = "http://kusifoods.local"; // Reemplaza esto con el valor que deseas
    
  
    ruta_nueva = nuevo_valor + ruta_actual.substring(patron.length);
  }
  // console.log(ruta_nueva);
  window.location.href = ruta_nueva;
})

$('.btn-es').on('click', function() {
  let ruta_nueva ="";
  let ruta_actual = window.location.href;
  // let patron = "https://kusifoods.com";
  // let patron = "https://apros-qa.net.pe/kusi-foods/";
  let patron = "http://kusifoods.local";
  if (ruta_actual.startsWith(patron)) {
    // let nuevo_valor = "https://kusifoods.com/es";
    // let nuevo_valor = "https://apros-qa.net.pe/kusi-foods/es/"; // Reemplaza esto con el valor que deseas
    let nuevo_valor = "http://kusifoods.local/es";
    ruta_nueva = nuevo_valor + ruta_actual.substring(patron.length);
  }
  // console.log(ruta_nueva);
  window.location.href = ruta_nueva;
})