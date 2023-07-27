import $ from "jquery"

$(document).ready(function () {

    $('.campoName').keypress(function (tecla) {
  
      if ((tecla.charCode < 65 || tecla.charCode > 90) && (tecla.charCode < 97 || tecla.charCode > 122) && (tecla.charCode <= 131 || tecla.charCode >= 132) && (tecla.charCode < 160 || tecla.charCode > 165)) {
          return false;
      }
    });
  });
  