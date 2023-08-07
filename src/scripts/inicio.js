import $ from "jquery"

$('.btn-supermarkets').click(function() {
    $('.supermarkets').slideToggle();
    $(this).text(function(i, text) {
        return text === "Mostrar Supermercados" ? "Ocultar Supermercados" : "Mostrar Supermercados";
    });
})