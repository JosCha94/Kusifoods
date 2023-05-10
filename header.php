<!DOCTYPE html>
<html lang="es">

<head>
  <?php
  wp_head();
  ?>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">


</head>

<body>

  <!-- <header class="bg-green-300 text-white font-bold navbar"> -->
  <header class="navbar">
    <a href="<?php echo home_url(); ?>" style="text-decoration: none;">
      <svg class="logo" width="80" height="42" viewBox="0 0 80 42" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M17.3296 13.8663C17.3296 15.6231 18.0492 17.6269 18.0492 17.7257V17.8174H11.9961V17.7257C11.9961 17.634 12.7157 15.6231 12.7157 13.8663V5.13844C12.7157 3.38159 11.9961 1.37778 11.9961 1.279V1.19434H18.0492V1.28606C18.0492 1.37778 17.3296 3.38864 17.3296 5.1455V13.8663ZM28.8714 17.7257V17.8174H21.7601C21.7601 17.7257 21.6472 15.8771 20.6948 14.4025L17.6047 9.647C17.5342 9.53411 17.513 9.48472 17.6541 9.37183L21.8094 5.54061C23.7495 3.76259 22.9171 1.47656 22.9171 1.33545V1.19434H28.3917V1.30723C27.4251 1.95635 26.381 2.9018 25.09 4.08009L21.4214 7.49503L26.2964 14.466C27.277 15.8983 28.8714 17.634 28.8714 17.7257Z" fill="#EAD2AA" />
        <path d="M29.8602 10.7971V5.13844C29.8602 3.38159 29.1406 1.37778 29.1406 1.279V1.19434H35.1937V1.28606C35.1937 1.37778 34.4741 3.38864 34.4741 5.1455V11.3545C34.4741 14.7482 35.8569 16.2017 38.0721 16.2017C40.2873 16.2017 41.7689 14.7271 41.7689 11.5167V7.10697C41.7689 4.47521 40.3367 1.46951 40.3367 1.33545V1.19434H44.3792V1.33545C44.3792 1.47656 42.947 4.47521 42.947 7.10697V11.5167C42.947 16.2299 40.3367 18.0997 36.8305 18.0997C33.557 18.0926 29.8602 16.4063 29.8602 10.7971Z" fill="#EAD2AA" />
        <path d="M46.1845 16.822V12.3205H46.3679C48.1457 13.9151 50.7984 16.8714 53.1335 16.8714C54.0789 16.8714 55.1442 16.2929 55.1442 14.9311C55.1442 13.0614 53.1124 12.2782 50.6855 11.3045C48.308 10.3591 45.8105 9.13138 45.8105 6.29501C45.8105 3.61386 48.0752 0.960938 52.555 0.960938C54.6785 0.960938 57.056 1.63122 58.4882 2.08984V6.57018H58.3471C56.7527 5.25077 54.1706 2.13923 51.8566 2.13923C50.5373 2.13923 49.8953 3.06352 49.8953 3.91725C49.8953 5.60355 52.3645 6.22445 54.6715 7.26869C58.7774 9.11727 59.3348 11.4456 59.3348 12.8779C59.3348 16.434 55.9837 18.0991 52.548 18.0991C51.144 18.0921 48.7948 17.8169 46.1845 16.822Z" fill="#EAD2AA" />
        <path d="M61.8652 17.7257C61.8652 17.634 62.5848 15.6231 62.5848 13.8663V5.13844C62.5848 3.38159 61.8652 1.37778 61.8652 1.279V1.19434H67.9113V1.28606C67.9113 1.37778 67.1987 3.38864 67.1987 5.1455V13.8733C67.1987 15.6302 67.9113 17.634 67.9113 17.7328V17.8245H61.8652V17.7257Z" fill="#EAD2AA" />
        <path d="M12.2826 28.9286H12.1697C12.0568 28.9286 9.44649 25.3514 7.16071 25.3514H5.33349V31.8638C7.52756 31.7227 9.90506 30.4315 10.0179 30.4315H10.1308V34.2204H10.0179C9.90506 34.2204 7.52756 32.9292 5.33349 32.7881V40.895H0V40.8033C0 40.7116 0.719598 38.7007 0.719598 36.9439V28.209C0.719598 26.4521 0 24.4483 0 24.3495V24.2578H12.2826V28.9286Z" fill="#EAD2AA" />
        <path d="M13.1855 32.5756C13.1855 27.3827 16.72 24.0312 21.3339 24.0312C25.9267 24.0312 29.4823 27.4038 29.4823 32.5756C29.4823 37.7686 25.9267 41.1412 21.3339 41.1412C16.713 41.1412 13.1855 37.7686 13.1855 32.5756ZM24.3323 32.5262C24.3323 29.711 23.5492 25.0896 21.3339 25.0896C19.1187 25.0896 18.3356 29.8028 18.3356 32.618C18.3356 35.4614 19.1187 40.0758 21.3339 40.0758C23.5492 40.0758 24.3323 35.3697 24.3323 32.5262Z" fill="#EAD2AA" />
        <path d="M31.1211 32.5756C31.1211 27.3827 34.6556 24.0312 39.2695 24.0312C43.8622 24.0312 47.4179 27.4038 47.4179 32.5756C47.4179 37.7686 43.8622 41.1412 39.2695 41.1412C34.6556 41.1412 31.1211 37.7686 31.1211 32.5756ZM42.2749 32.5262C42.2749 29.711 41.4918 25.0896 39.2765 25.0896C37.0613 25.0896 36.2782 29.8028 36.2782 32.618C36.2782 35.4614 37.0613 40.0758 39.2765 40.0758C41.4918 40.0758 42.2749 35.3697 42.2749 32.5262Z" fill="#EAD2AA" />
        <path d="M64.6661 32.5553C64.6661 37.7482 61.0893 40.888 56.5177 40.888H49.2441V40.7962C49.2441 40.7045 49.9637 38.6937 49.9637 36.9368V28.209C49.9637 26.4521 49.2441 24.4483 49.2441 24.3495V24.2578H56.5177C61.0893 24.2649 64.6661 27.4964 64.6661 32.5553ZM59.5161 32.5553C59.5161 29.1615 58.479 25.302 55.1068 25.302H54.5776V39.8296H55.1068C58.479 39.8226 59.5161 36.0831 59.5161 32.5553Z" fill="#EAD2AA" />
        <path d="M66.7411 39.8923V35.3908H66.9245C68.7024 36.9854 71.355 39.9417 73.6902 39.9417C74.6355 39.9417 75.7008 39.3632 75.7008 38.0014C75.7008 36.1317 73.669 35.3485 71.2421 34.3748C68.8646 33.4294 66.3672 32.2017 66.3672 29.3653C66.3672 26.6842 68.6318 24.0312 73.1117 24.0312C75.2352 24.0312 77.6127 24.7015 79.0448 25.1602V29.6405H78.9037C77.3093 28.3211 74.7272 25.2095 72.4132 25.2095C71.094 25.2095 70.452 26.1338 70.452 26.9876C70.452 28.6739 72.9212 29.2948 75.2281 30.339C79.3341 32.1876 79.8914 34.5159 79.8914 35.9482C79.8914 39.5043 76.5403 41.1694 73.1046 41.1694C71.7077 41.1624 69.3514 40.8872 66.7411 39.8923Z" fill="#EAD2AA" />
      </svg>

    </a>

    <ul class="menu">
      <li><a href="<?php echo home_url(); ?>/story/">Story</a></li>
      <li><a href="<?php echo home_url(); ?>/products/">Products</a></li>
      <li><a href="<?php echo home_url(); ?>/recipes/">Recipes</a></li>
      <li><a href="<?php echo home_url(); ?>/contact">Contact</a></li>
      <li><a href="<?php echo home_url(); ?>/cart/">Carrito</a></li>
    </ul>
    <a href="#" class="btn_menu" style="text-decoration: none;">
      <h2>Menu</h2>
    </a>
  </header>

  <script>
        function cambiar_menu() {
          if (window.location.href.indexOf('<?php echo home_url(); ?>/products/') > -1 ||
            window.location.href.indexOf('<?php echo home_url(); ?>/recipes/') > -1 ||
            window.location.href.indexOf('<?php echo home_url(); ?>/legales/') > -1) {
            document.querySelector('.navbar').classList.add('scrolled');
            document.querySelectorAll('.menu li a').forEach(function(element) {
              element.classList.add('scrolled');
            });
            document.querySelectorAll('.logo path').forEach(function(element) {
              element.style.fill = '#262323';
            });
          }
        }
        cambiar_menu();

        window.onscroll = function () {
      scrollFunction();
    };

    // function scrollFunction() {
    //   if (document.body.scrollTop > 80 || document.documentElement.scrollTop > 80) {
    //     document.querySelector(".navbar").classList.add("scrolled");
    //     document.querySelectorAll(".menu li a").forEach(function (element) {
    //       element.classList.add("scrolled");
    //     });
    //     document.querySelectorAll(".logo path").forEach(function (element) {
    //       element.style.fill = "#262323";
    //     });
    //   } else {
    //     document.querySelector(".navbar").classList.remove("scrolled");
    //     document.querySelectorAll(".menu li a").forEach(function (element) {
    //       element.classList.remove("scrolled");
    //     });
    //     document.querySelectorAll(".logo path").forEach(function (element) {
    //       element.style.fill = "#EAD2AA";
    //     });
    //   }
    // }
    // function urlActual() {
    //   // let urlActual = window.location.href;
    //   let urlActual = 'a';
    //   scroll(urlActual);
    // }

    // urlActual();
  </script>