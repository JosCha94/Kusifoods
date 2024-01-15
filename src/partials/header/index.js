import $ from "jquery"

let patron, patron2;
let ruta_nueva = "";
let ruta_actual = window.location.href;

// Detectar el entorno basándose en la URL actual
if (ruta_actual.includes("kusifoods.com")) {
  patron = "https://kusifoods.com";
  patron2 = "https://kusifoods.com/es";
} else if (ruta_actual.includes("apros-qa")) {
  patron = "https://apros-qa.net.pe/kusi-foods/";
  patron2 = "https://apros-qa.net.pe/kusi-foods/es/";
} else if (ruta_actual.includes("kusifoods.local")) {
  patron = "http://kusifoods.local";
  patron2 = "http://kusifoods.local/es";
}

// Cambiar ruta btn ingles
$('.btn-en').on('click', function () {
  if (ruta_actual.startsWith(patron2)) {
    let nuevo_valor = patron;
    ruta_nueva = nuevo_valor + ruta_actual.substring(patron2.length);
  }
  window.location.href = ruta_nueva;
});

// Cambiar ruta btn español
$('.btn-es').on('click', function () {
  if (ruta_actual.startsWith(patron2)) {
  } else if (ruta_actual.startsWith(patron)) {
    let nuevo_valor = patron2;
    ruta_nueva = nuevo_valor + ruta_actual.substring(patron.length);
  }
  window.location.href = ruta_nueva;
});


// -------------------------------------


// // ------------ PRODUCCION --------------

// let patron = "https://kusifoods.com";
// let patron2 = "https://kusifoods.com/es";
// // cambiar ruta btn ingles
// $('.btn-en').on('click', function () {
//   if (ruta_actual.startsWith(patron2)) {
//     let nuevo_valor = "https://kusifoods.com";
//     ruta_nueva = nuevo_valor + ruta_actual.substring(patron2.length);
//   }
//   window.location.href = ruta_nueva;
// });
// // cambiar ruta btn español
// $('.btn-es').on('click', function () {
//   if (ruta_actual.startsWith(patron2)) {
//   } else
//     if (ruta_actual.startsWith(patron)) {
//       let nuevo_valor = "https://kusifoods.com/es";
//       ruta_nueva = nuevo_valor + ruta_actual.substring(patron.length);
//     }
//   window.location.href = ruta_nueva;
// });


// // ---------- APROS -------------

// let patron = "https://apros-qa.net.pe/kusi-foods/";
// let patron2 = "https://apros-qa.net.pe/kusi-foods/es/";
// // cambiar ruta btn ingles
// $('.btn-en').on('click', function () {
//   if (ruta_actual.startsWith(patron2)) {
//     let nuevo_valor = "https://apros-qa.net.pe/kusi-foods/";
//     ruta_nueva = nuevo_valor + ruta_actual.substring(patron2.length);
//   }
//   window.location.href = ruta_nueva;
// })

// // cambiar ruta btn español
// $('.btn-es').on('click', function () {
//   if (ruta_actual.startsWith(patron2)) {
//   } else
//     if (ruta_actual.startsWith(patron)) {
//       let nuevo_valor = "https://apros-qa.net.pe/kusi-foods/es/";
//       ruta_nueva = nuevo_valor + ruta_actual.substring(patron.length);
//     }
//   window.location.href = ruta_nueva;
// })


// // ----------- LOCAL ---------------

// let patron = "http://kusifoods.local";
// let patron2 = "http://kusifoods.local/es";
// // cambiar ruta btn ingles
// $('.btn-en').on('click', function () {
//   if (ruta_actual.startsWith(patron2)) {
//     let nuevo_valor = "http://kusifoods.local"; // Reemplaza esto con el valor que deseas  
//     ruta_nueva = nuevo_valor + ruta_actual.substring(patron2.length);
//   }
//   window.location.href = ruta_nueva;
// });
// // cambiar ruta btn español
// $('.btn-es').on('click', function () {
//   if (ruta_actual.startsWith(patron2)) {
//   } else
//     if (ruta_actual.startsWith(patron)) {
//       let nuevo_valor = "http://kusifoods.local/es";
//       ruta_nueva = nuevo_valor + ruta_actual.substring(patron.length);
//     }
//   window.location.href = ruta_nueva;
// });

// -------------------------------------

export function initMenu() {

  $(".toggle-menu").click(function () {
    $("#slideoutmenu").toggleClass("active-menu")
    $('.navbar').toggleClass('is-open')
    $(this).toggleClass("active-svg")
    $(".estilo-idiomas").css("color", "#FAF5E5");
    $(".estilo-idiomas a").css("color", "#FAF5E5");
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
  if (window.location.href.indexOf("/checkout/") > -1 || window.location.href.indexOf("es/confirmar/") > -1) {
    $('.navbar').addClass('is-not-transparent');
  }
})

// cambiar colores btns ES / ES
jQuery(document).ready(function () {
  if (
    window.location.pathname.indexOf("/products/") > -1 ||
    window.location.pathname.indexOf("/checkout/") > -1 ||
    window.location.pathname.indexOf("/recipes/") > -1 ||
    window.location.pathname.indexOf("/legales/") > -1 ||
    window.location.pathname.indexOf("/confirmar/") > -1
  ) {
    $(".estilo-idiomas").css("color", "var(--color-negro)");
    $(".estilo-idiomas a").css("color", "var(--color-negro)");
  }

  $(window).scroll(scrollFunction);
  function scrollFunction() {
    if ($(document).scrollTop() > 80) {
      $(".estilo-idiomas").css("color", "var(--color-negro)");
      $(".estilo-idiomas a").css("color", "var(--color-negro)");

    } else {
      if (
        window.location.pathname.indexOf("/products/") > -1 ||
        window.location.pathname.indexOf("/checkout/") > -1 ||
        window.location.pathname.indexOf("/recipes/") > -1 ||
        window.location.pathname.indexOf("/legales/") > -1 ||
        window.location.pathname.indexOf("/confirmar/") > -1
      ) {
        $(".estilo-idiomas").css("color", "var(--color-negro)");
        $(".estilo-idiomas a").css("color", "var(--color-negro)");
      } else {
        $(".estilo-idiomas").css("color", "var(--color-beige)");
        $(".estilo-idiomas a").css("color", "var(--color-beige)");
      }
    }
  }
});


// borde botones idiomas
jQuery(document).ready(function () {
  if (ruta_actual.startsWith(patron2)) {
    if (
      window.location.pathname.indexOf("/products/") > -1 ||
      window.location.pathname.indexOf("/checkout/") > -1 ||
      window.location.pathname.indexOf("/recipes/") > -1 ||
      window.location.pathname.indexOf("/legales/") > -1 ||
      window.location.pathname.indexOf("/confirmar/") > -1
    ) {
      $('.btn-es').css("border-bottom", "1px solid var(--color-negro)")
    } else {
      $('.btn-es').css("border-bottom", "1px solid var(--color-beige)")
    }

  } else
    if (ruta_actual.startsWith(patron)) {
      if (
        window.location.pathname.indexOf("/products/") > -1 ||
        window.location.pathname.indexOf("/checkout/") > -1 ||
        window.location.pathname.indexOf("/recipes/") > -1 ||
        window.location.pathname.indexOf("/legales/") > -1 ||
        window.location.pathname.indexOf("/confirmar/") > -1
      ) {
        $('.btn-en').css("border-bottom", "1px solid var(--color-negro)")
      } else {
        $('.btn-en').css("border-bottom", "1px solid var(--color-beige)")
      }
    }

})

// cambiar color de borde botons idiomas al hacer scroll
$(window).on('scroll', _ => {
  if ($(document).scrollTop() > 80) {
    if (ruta_actual.startsWith(patron2)) {
      if (
        window.location.pathname.indexOf("/products/") > -1 ||
        window.location.pathname.indexOf("/checkout/") > -1 ||
        window.location.pathname.indexOf("/recipes/") > -1 ||
        window.location.pathname.indexOf("/legales/") > -1 ||
        window.location.pathname.indexOf("/confirmar/") > -1
      ) {
        $('.btn-es').css("border-bottom", "1px solid var(--color-negro)")
      }
      else {
        $('.btn-es').css("border-bottom", "1px solid var(--color-negro)")
      }
    } else
      if (ruta_actual.startsWith(patron)) {
        if (
          window.location.pathname.indexOf("/products/") > -1 ||
          window.location.pathname.indexOf("/checkout/") > -1 ||
          window.location.pathname.indexOf("/recipes/") > -1 ||
          window.location.pathname.indexOf("/legales/") > -1 ||
          window.location.pathname.indexOf("/confirmar/") > -1
        ) {
          $('.btn-en').css("border-bottom", "1px solid var(--color-negro)")
        }
        else {
          $('.btn-en').css("border-bottom", "1px solid var(--color-negro)")
        }
      }

  }
  else {
    if (ruta_actual.startsWith(patron2)) {
      if (
        window.location.pathname.indexOf("/products/") > -1 ||
        window.location.pathname.indexOf("/checkout/") > -1 ||
        window.location.pathname.indexOf("/recipes/") > -1 ||
        window.location.pathname.indexOf("/legales/") > -1 ||
        window.location.pathname.indexOf("/confirmar/") > -1
      ) {
        $('.btn-es').css("border-bottom", "1px solid var(--color-negro)")
      }
      else {
        $('.btn-es').css("border-bottom", "1px solid var(--color-beige)")
      }
    } else
      if (ruta_actual.startsWith(patron)) {
        if (
          window.location.pathname.indexOf("/products/") > -1 ||
          window.location.pathname.indexOf("/checkout/") > -1 ||
          window.location.pathname.indexOf("/recipes/") > -1 ||
          window.location.pathname.indexOf("/legales/") > -1 ||
          window.location.pathname.indexOf("/confirmar/") > -1
        ) {
          $('.btn-en').css("border-bottom", "1px solid var(--color-negro)")
        }
        else {
          $('.btn-en').css("border-bottom", "1px solid var(--color-beige)")
        }
      }
  }
})

// Borde de btn idiomas con hover
$(document).ready(function () {
  if (
    window.location.pathname.indexOf("/products/") > -1 ||
    window.location.pathname.indexOf("/checkout/") > -1 ||
    window.location.pathname.indexOf("/recipes/") > -1 ||
    window.location.pathname.indexOf("/legales/") > -1 ||
    window.location.pathname.indexOf("/confirmar/") > -1
  ) {
    $(".estilo-idiomas a").hover(function () {
      $(this).css("border-bottom", "1px solid var(--color-negro)");
    }, function () {
      $(this).css("border-bottom", "none");
    });
  } else {
    $(window).scroll(scrollFunction);
    function scrollFunction() {

      if ($(document).scrollTop() > 80) {
        $(".estilo-idiomas a").hover(function () {
          $(this).css("border-bottom", "1px solid var(--color-negro)");
        }, function () {
          $(this).css("border-bottom", "none");
        });
      } else {
        $(".estilo-idiomas a").hover(function () {
          $(this).css("border-bottom", "1px solid var(--color-beige)");
        }, function () {
          $(this).css("border-bottom", "none");
        });
      }
    }
  }
});
