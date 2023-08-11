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

        // Change inpts placeholder
        var input = $("#billing_address_1");
        var Placeholder = "Dirección";
        input.attr("placeholder", Placeholder);

        var input = $("#billing_city");
        var Placeholder = "Ciudad";
        input.attr("placeholder", Placeholder);

        var input = $("#billing_postcode");
        var Placeholder = "Código postal";
        input.attr("placeholder", Placeholder);

    }
});
$('#billing_state').on('change', function() {
    location.reload();
})
