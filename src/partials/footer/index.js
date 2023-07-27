import $ from "jquery"

$(document).ready(function () {
    // changeArrows();
    if (window.location.pathname.indexOf("/contact/") > -1) {
      $('footer').css('display', 'none');
    }
  })