import $ from "jquery"

// change Placeholder from form chk inputs
jQuery(document).ready(function () {
  let shop_table = $(".shop_table");
  let city = $("#billing_city");
  let address = $("#billing_address_1");
  let zip = $("#billing_postcode");

  city.attr("placeholder", "City");
  address.attr("placeholder", "Address");
  zip.attr("placeholder", "Zip code");

  if (window.location.pathname.indexOf("/order-received/") > -1) {
    shop_table.css("display", "block");
  }
});


// Validation of form checkout errors
let country = $("#billing_country");
let f_name = $("#billing_first_name");
let l_name = $("#billing_last_name");
let address = $("#billing_address_1");
let address2 = $("#billing_address_2");
let city = $("#billing_city");
let state = $("#billing_state");
let zip = $("#billing_postcode");
let phone = $("#billing_phone");
let mail = $("#billing_email");


let ruta_actual = window.location.href;
let patron = "es/confirmar/";



jQuery(".btn-pay-chk").on("click", function () {
  let p_errores = $("#p_errores");

  let fild_state = $("#billing_state_field");
  let fild_zip = $("#billing_postcode_field");

  let errores = [];

  if (ruta_actual.substr(-patron.length) === patron) {

    if (country.val() === "") {
      country.css("border", "1px solid #A52312");
      errores.push("* Por favor, seleccione un estado.");
    } else {
      country.css("border", "none");
    }

    if ($.trim(f_name.val()).length === 0) {
      f_name.css("border", "1px solid #A52312");
      errores.push("* Por favor, escribe un nombre.");
    } else {
      f_name.css("border", "none");
    }

    if ($.trim(l_name.val()).length === 0) {
      l_name.css("border", "1px solid #A52312");
      errores.push("* Por favor, escribe un apellido.");
    } else {
      l_name.css("border", "none");
    }

    if ($.trim(address.val()).length === 0) {
      address.css("border", "1px solid #A52312");
      errores.push("* Por favor, escribe una dirección.");
    } else {
      address.css("border", "none");
    }

    if ($.trim(city.val()).length === 0) {
      city.css("border", "1px solid #A52312");
      errores.push("* Por favor, escribe una ciudad.");
    } else {
      city.css("border", "none");
    }

    if (fild_state.css("display") != "none") {
      if ($.trim(state.val()).length === 0 || state.val() === "") {
        state.css("border", "1px solid #A52312");
        errores.push("* Por favor, seleccione un estado.");
      } else {
        state.css("border", "none");
      }
    }

    if (fild_zip.css("display") != "none") {
      if ($.trim(zip.val()).length === 0) {
        zip.css("border", "1px solid #A52312");
        errores.push("* Por favor, escriba un código postal.");
      } else {
        zip.css("border", "none");
      }
    }

    if ($.trim(phone.val()).length === 0) {
      phone.css("border", "1px solid #A52312");
      errores.push("* Por favor, escriba un número de teléfono.");
    } else {
      phone.css("border", "none");
    }

    if ($.trim(mail.val()).length === 0) {
      mail.css("border", "1px solid #A52312");
      errores.push("* Por favor, escribe un correo electrónico.");
    } else {
      phone.css("border", "none");
    }
  } else {

    if (country.val() === "") {
      country.css("border", "1px solid #A52312");
      errores.push("* Please, select a state.");
    } else {
      country.css("border", "none");
    }

    if ($.trim(f_name.val()).length === 0) {
      f_name.css("border", "1px solid #A52312");
      errores.push("* Please, write a name.");
    } else {
      f_name.css("border", "none");
    }

    if ($.trim(l_name.val()).length === 0) {
      l_name.css("border", "1px solid #A52312");
      errores.push("* Please, write a last name.");
    } else {
      l_name.css("border", "none");
    }

    if ($.trim(address.val()).length === 0) {
      address.css("border", "1px solid #A52312");
      errores.push("* Please, write an address.");
    } else {
      address.css("border", "none");
    }

    if ($.trim(city.val()).length === 0) {
      city.css("border", "1px solid #A52312");
      errores.push("* Please, write a city.");
    } else {
      city.css("border", "none");
    }

    if (fild_state.css("display") != "none") {
      if ($.trim(state.val()).length === 0 || state.val() === "") {
        state.css("border", "1px solid #A52312");
        errores.push("* Please, select a state.");
      } else {
        state.css("border", "none");
      }
    }

    if (fild_zip.css("display") != "none") {
      if ($.trim(zip.val()).length === 0) {
        zip.css("border", "1px solid #A52312");
        errores.push("* Please, write a Zip Code.");
      } else {
        zip.css("border", "none");
      }
    }

    if ($.trim(phone.val()).length === 0) {
      phone.css("border", "1px solid #A52312");
      errores.push("* Please, write a phone number.");
    } else {
      phone.css("border", "none");
    }

    if ($.trim(mail.val()).length === 0) {
      mail.css("border", "1px solid #A52312");
      errores.push("* Please, write an email.");
    } else {
      phone.css("border", "none");
    }

  }
  if (errores != "") {
    jQuery("#div_errores_chk").css("display", "block");
    jQuery("#payment").css("display", "none");
    p_errores.css("white-space", "pre-wrap").html(errores.join("<br/>"));
    return false;
  } else {
    jQuery("#payment").css("display", "block");
    jQuery("#div_errores_chk").css("display", "none");
    return true;
  }
});

// Clean form checkout
jQuery(document).ready(function () {
  f_name.val("");
  l_name.val("");
  address.val("");
  address2.val("");
  city.val("");
  zip.val("");
  phone.val("");
  mail.val("");
});

// change name of inputs
jQuery(document).ready(function ($) {
  if (ruta_actual.substr(-patron.length) === patron) {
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
})

