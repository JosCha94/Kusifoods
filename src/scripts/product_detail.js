import $ from "jquery"

// only can write words on inputs in modal reviews
$(document).ready(function () {

    $('.campoName').keypress(function (tecla) {
  
      if ((tecla.charCode < 65 || tecla.charCode > 90) && (tecla.charCode < 97 || tecla.charCode > 122) && (tecla.charCode <= 131 || tecla.charCode >= 132) && (tecla.charCode < 160 || tecla.charCode > 165)) {
          return false;
      }
    });
  });
  
  // show more reviews on mobile
  $(".btn-see-more").click(function () {
    $(".list-comments .card-comment:nth-child(n + 2)").slideToggle();
  });
  
  // ----- validation form reviews----
jQuery(".btn_send").on("click", function () {
  let radioButtons = $('[name="rating"]');
  let comment = $("#comment");
  let author = $("#author");
  let email = $("#email");

  let msj_stars = $("#msj_stars");
  let msj_comment = $("#msj_comment");
  let msj_author = $("#msj_author");
  let msj_email = $("#msj_email");

  let seleccionado = false;
  radioButtons.each(function () {
    if ($(this).is(":checked")) {
      seleccionado = true;
      return false;
    }
  });

  if (!seleccionado) {
    msj_stars.css("display", "block").text("Please select a score.");
    return false;
  } else {
    radioButtons.eq(0).parent().css("border", "none");
    msj_stars.css("display", "none");
  }

  if ($.trim(comment.val()).length === 0) {
    comment.css("border", "1px solid #A52312");
    msj_comment.css("display", "block").text("Please write a comment.");
    return false;
  } else {
    comment.css("border", "none");
    msj_comment.css("display", "none");
  }

  if ($.trim(author.val()).length === 0) {
    author.css("border", "1px solid #A52312");
    msj_author.css("display", "block").text("Please enter your name.");
    return false;
  } else {
    author.css("border", "none");
    msj_author.css("display", "none");
  }

  if ($.trim(email.val()).length === 0 || !EmailValido(email.val())) {
    email.css("border", "1px solid #A52312");
    msj_email.css("display", "block").text("Please enter a valid email.");
    return false;
  } else {
    email.css("border", "none");
    msj_email.css("display", "none");
  }

  return true;
});

function EmailValido(email) {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return emailRegex.test(email);
}
// -----end validation form reviews-------------