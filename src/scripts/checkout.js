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

let box = $("#ship-to-different-address-checkbox");

let sf_name = $("#shipping_first_name");
let sl_name = $("#shipping_last_name");
let s_company = $("#shipping_company");
let s_country = $("#shipping_country");
let s_address = $("#shipping_address_1");
let s_address2 = $("#shipping_address_2");
let s_city = $("#shipping_city");
let s_state = $("#shipping_state");
let s_zip = $("#shipping_postcode");


let ruta_actual = window.location.href;
let patron = "es/confirmar/";


jQuery(".btn-pay-chk").on("click", function () {
  let p_errores = $("#p_errores");

  let fild_state = $("#billing_state_field");
  let fild_zip = $("#billing_postcode_field");

  let s_fild_state = $("#shipping_state_field");
  let s_fild_zip = $("#shipping_postcode_field");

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

    // if (fild_state.css("display") != "none") {
    //   if ($.trim(state.val()).length === 0 || state.val() === "") {
    //     state.css("border", "1px solid #A52312");
    //     errores.push("* Por favor, seleccione un estado.");
    //   } else {
    //     state.css("border", "none");
    //   }
    // }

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

    if (box.is(':checked')) {

      if ($.trim(sf_name.val()).length === 0) {
        sf_name.css("border", "1px solid #A52312");
        errores.push("* Por favor, escribe un nombre.");
      } else {
        sf_name.css("border", "none");
      }

      if ($.trim(sl_name.val()).length === 0) {
        sl_name.css("border", "1px solid #A52312");
        errores.push("* Por favor, escribe un apellido.");
      } else {
        sl_name.css("border", "none");
      }

      if (s_country.val() === "") {
        s_country.css("border", "1px solid #A52312");
        errores.push("* Por favor, seleccione un pais.");
      } else {
        s_country.css("border", "none");
      }

      if ($.trim(s_address.val()).length === 0) {
        s_address.css("border", "1px solid #A52312");
        errores.push("* Por favor, escribe una dirección.");
      } else {
        s_address.css("border", "none");
      }

      if ($.trim(s_city.val()).length === 0) {
        s_city.css("border", "1px solid #A52312");
        errores.push("* Por favor, escribe una ciudad.");
      } else {
        s_city.css("border", "none");
      }

      // if (s_fild_state.css("display") != "none") {
      //   if ($.trim(s_state.val()).length === 0 || s_state.val() === "") {
      //     s_state.css("border", "1px solid #A52312");
      //     errores.push("* Por favor, seleccione un estado.");
      //   } else {
      //     s_state.css("border", "none");
      //   }
      // }

      if (s_fild_zip.css("display") != "none") {
        if ($.trim(s_zip.val()).length === 0) {
          s_zip.css("border", "1px solid #A52312");
          errores.push("* Por favor, escriba un código postal.");
        } else {
          s_zip.css("border", "none");
        }
      }
    }

  } else {

    if (country.val() === "") {
      country.css("border", "1px solid #A52312");
      errores.push("* Please, select a country.");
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

    // if (fild_state.css("display") != "none") {
    //   if ($.trim(state.val()).length === 0 || state.val() === "") {
    //     state.css("border", "1px solid #A52312");
    //     errores.push("* Please, select a state.");
    //   } else {
    //     state.css("border", "none");
    //   }
    // }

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

    if (box.is(':checked')) {

      if ($.trim(sf_name.val()).length === 0) {
        sf_name.css("border", "1px solid #A52312");
        errores.push("* Please, write a name.");
      } else {
        sf_name.css("border", "none");
      }

      if ($.trim(sl_name.val()).length === 0) {
        sl_name.css("border", "1px solid #A52312");
        errores.push("* Please, write a last name.");
      } else {
        sl_name.css("border", "none");
      }

      if (s_country.val() === "") {
        s_country.css("border", "1px solid #A52312");
        errores.push("* Please, select a country.");
      } else {
        s_country.css("border", "none");
      }

      if ($.trim(s_address.val()).length === 0) {
        s_address.css("border", "1px solid #A52312");
        errores.push("* Please, write an address.");
      } else {
        s_address.css("border", "none");
      }

      if ($.trim(s_city.val()).length === 0) {
        s_city.css("border", "1px solid #A52312");
        errores.push("* Please, write a city.");
      } else {
        s_city.css("border", "none");
      }

      // if (s_fild_state.css("display") != "none") {
      //   if ($.trim(s_state.val()).length === 0 || s_state.val() === "") {
      //     s_state.css("border", "1px solid #A52312");
      //     errores.push("* Please, select a state.");
      //   } else {
      //     s_state.css("border", "none");
      //   }
      // }

      if (s_fild_zip.css("display") != "none") {
        if ($.trim(s_zip.val()).length === 0) {
          s_zip.css("border", "1px solid #A52312");
          errores.push("* Please, write a Zip Code.");
        } else {
          s_zip.css("border", "none");
        }
      }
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

// // Clean form checkout
// jQuery(document).ready(function () {
//   f_name.val("");
//   l_name.val("");
//   address.val("");
//   address2.val("");
//   city.val("");
//   zip.val("");
//   phone.val("");
//   mail.val("");

//   sf_name.val("");
//   sl_name.val("");
//   s_company.val("");
//   s_address.val("");
//   s_address2.val("");
//   s_city.val("");
//   s_zip.val("");
// });


$('.save-data').on('click', function () {
  let datos = {

    b_name: f_name.val(),
    b_lname: l_name.val(),
    b_address: address.val(),
    b_address2: address2.val(),
    b_city: city.val(),
    b_zip: zip.val(),
    b_phone: phone.val(),
    b_mail: mail.val(),

    ss_name: sf_name.val(),
    ss_lname: sl_name.val(),
    ss_company: s_company.val(),
    ss_address: s_address.val(),
    ss_address2: s_address2.val(),
    ss_city: s_city.val(),
    ss_zip: s_zip.val(),

  };

  // Convertir el objeto a una cadena de texto JSON
  let datosString = JSON.stringify(datos);

  // Guardar los datos en el almacenamiento local
  sessionStorage.setItem('datosGuardados', datosString);
})

jQuery(document).ready(function () {
  // Limpiar los campos
  f_name.val("");
  l_name.val("");
  address.val("");
  address2.val("");
  city.val("");
  zip.val("");
  phone.val("");
  mail.val("");

  sf_name.val("");
  sl_name.val("");
  s_company.val("");
  s_address.val("");
  s_address2.val("");
  s_city.val("");
  s_zip.val("");


  // Recuperar los datos guardados del almacenamiento local
  let datosGuardados = sessionStorage.getItem('datosGuardados');

  // Verificar si hay datos guardados y asignarlos a los campos correspondientes
  if (datosGuardados) {
    // Convertir la cadena JSON a un objeto
    let datos = JSON.parse(datosGuardados);

    // Asignar los valores a los campos

    f_name.val(datos.b_name);
    l_name.val(datos.b_lname);
    address.val(datos.b_address);
    address2.val(datos.b_address2);
    city.val(datos.b_city);
    zip.val(datos.b_zip);
    phone.val(datos.b_phone);
    mail.val(datos.b_mail);

    sf_name.val(datos.ss_name);
    sl_name.val(datos.ss_lname);
    s_company.val(datos.ss_company);
    s_address.val(datos.ss_address);
    s_address2.val(datos.ss_address2);
    s_city.val(datos.ss_city);
    s_zip.val(datos.ss_zip);
  }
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

    var input = $("#shipping_address_1");
    var Placeholder = "Dirección";
    input.attr("placeholder", Placeholder);

    var input = $("#shipping_city");
    var Placeholder = "Ciudad";
    input.attr("placeholder", Placeholder);

    var input = $("#shipping_postcode");
    var Placeholder = "Código postal";
    input.attr("placeholder", Placeholder);
  }
})


jQuery(document).ready(function ($) {

  $(document.body).on('updated_checkout', function () {
    // alert("actualizado checkout");
    let total = $('#order_review > table > tfoot > tr.order-total > td > strong > span > bdi').text();
    $('#post-11 > div > div > div > div.div_checkout-dad > section.section-chk-2 > div > div.div_inside-modalCar > a > div:nth-child(3) > span > strong > span > bdi').text(total);
  });

});

