import $ from "jquery"
jQuery(document).ready(function ($) {
    // var ruta_actual = window.location.href;
    var ruta_actual = 'https://apros-qa.net.pe/kusi-foods/es/';
    var patron = "es/";

    if (ruta_actual.endsWith(patron)) {
        // var nuevaRuta = ruta_actual.substring(0, ruta_actual.length - patron.length);
        var espanol = 1;
    } else {
        var espanol = 0;
    }

    if (espanol == 1) {
        $('.vi-wcaio-sidebar-cart-header-title-wrap').text('Tu carrito');
        $('.vi-wcaio-sidebar-cart-bt-nav-checkout').text('Pagar');
        $('.vi-wcaio-sidebar-cart-footer-pd-plus-title').text('PRODUCTOS MÁS VENDIDOS')
    }
});