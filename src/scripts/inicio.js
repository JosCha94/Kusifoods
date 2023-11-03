import $ from "jquery"
jQuery(document).ready(function ($) {
    var ruta_actual = window.location.href;
    var patron = "es/";

    if (ruta_actual.endsWith(patron)) {
        // var nuevaRuta = ruta_actual.substring(0, ruta_actual.length - patron.length);
        var espanol = 1;
    } else {
        var espanol = 0;
    }

    if (espanol == 1) {
        $('.vi-wcaio-sidebar-cart-header-title-wrap').text('Tu carrito');
        $('.vi-wcaio-sidebar-cart-bt-nav-checkout').text('Comprar');
        $('.vi-wcaio-sidebar-cart-footer-pd-plus-title').text('PRODUCTOS RECOMENDADOS PARA TI');
        $('.woocommerce-order-overview__payment-method').html('Método de pago:<br><strong>Tarjetas de crédito/débito</strong>');
        $(".woocommerce-table--order-details tfoot tr:eq(1) td").text('Tarjetas de crédito/débito');

    }


    $('.slider-productos ul .slick-list .slick-track .slick-slide div li a img').each(function () {
        let misrc = $(this).attr('src');
        let actualsrc = '.png';
        let newsrc = ".webp";
    
        if (misrc.endsWith(actualsrc)) {
            let newSrc = misrc.replace(actualsrc, newsrc);
            $(this).attr('src', newSrc);
        }
    });

    // guion en nombre producto best sellers
    $('.slider-productos ul .slick-list .slick-track .slick-slide div li a .center-title-price').each(function () {
        let texto1 = $(this).text();
        let pp = texto1.indexOf('$')

        if(pp !== -1) {
            let pri = texto1.substring(0, pp);
            let seg = texto1.substring(pp);

            let nuevo = pri+' - '+seg;
            $(this).html('<p>'+nuevo+'</p>');
        }
        // console.log(texto1);
    })
});



