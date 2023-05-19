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
    </ul>
    <a href="#" class="btn_menu" style="text-decoration: none;">
      <h2>Menu</h2>
    </a>
    <div class="mobile-navs">

      <div class="carro-icon">
        <a href="<?php echo home_url(); ?>/cart/">
          <svg width="23" height="24" viewBox="0 0 23 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <mask id="mask0_340_3476" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="23" height="24">
              <rect y="0.638672" width="22.6436" height="22.6436" fill="#EAD2AA" />
            </mask>
            <g mask="url(#mask0_340_3476)">
              <path d="M6.60427 21.3961C6.08535 21.3961 5.64113 21.2113 5.2716 20.8418C4.90206 20.4722 4.7173 20.028 4.7173 19.5091C4.7173 18.9902 4.90206 18.5459 5.2716 18.1764C5.64113 17.8069 6.08535 17.6221 6.60427 17.6221C7.12318 17.6221 7.56741 17.8069 7.93694 18.1764C8.30647 18.5459 8.49124 18.9902 8.49124 19.5091C8.49124 20.028 8.30647 20.4722 7.93694 20.8418C7.56741 21.2113 7.12318 21.3961 6.60427 21.3961ZM16.0391 21.3961C15.5202 21.3961 15.076 21.2113 14.7064 20.8418C14.3369 20.4722 14.1521 20.028 14.1521 19.5091C14.1521 18.9902 14.3369 18.5459 14.7064 18.1764C15.076 17.8069 15.5202 17.6221 16.0391 17.6221C16.558 17.6221 17.0023 17.8069 17.3718 18.1764C17.7413 18.5459 17.9261 18.9902 17.9261 19.5091C17.9261 20.028 17.7413 20.4722 17.3718 20.8418C17.0023 21.2113 16.558 21.3961 16.0391 21.3961ZM5.80231 6.30031L8.06667 11.0177H14.6711L17.2656 6.30031H5.80231ZM4.906 4.41334H18.8224C19.1841 4.41334 19.4592 4.57452 19.6479 4.89687C19.8366 5.21923 19.8445 5.54552 19.6715 5.87574L16.3222 11.914C16.1492 12.2285 15.9172 12.4723 15.6263 12.6452C15.3354 12.8182 15.017 12.9047 14.6711 12.9047H7.6421L6.60427 14.7917H17.9261V16.6786H6.60427C5.89665 16.6786 5.36201 16.3681 5.00034 15.7469C4.63867 15.1258 4.62295 14.5086 4.95317 13.8954L6.22687 11.5838L2.83033 4.41334H0.943359V2.52637H4.00968L4.906 4.41334Z" fill="#EAD2AA" />
            </g>
          </svg>
        </a>
      </div>
      <div class="toggle-menu  block md:hidden">
        <svg width="29" height="21" viewBox="0 0 29 21" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path class="top" d="M26.7588 8.75H2.25879C1.2923 8.75 0.508789 9.53351 0.508789 10.5C0.508789 11.4665 1.2923 12.25 2.25879 12.25H26.7588C27.7253 12.25 28.5088 11.4665 28.5088 10.5C28.5088 9.53351 27.7253 8.75 26.7588 8.75Z" fill="#EAD2AA" />
          <path class="middle" d="M2.25879 4.08301H26.7588C27.7253 4.08301 28.5088 3.2995 28.5088 2.33301C28.5088 1.36652 27.7253 0.583008 26.7588 0.583008H2.25879C1.2923 0.583008 0.508789 1.36652 0.508789 2.33301C0.508789 3.2995 1.2923 4.08301 2.25879 4.08301Z" fill="#EAD2AA" />
          <path class="bottom" d="M26.7588 16.916H2.25879C1.2923 16.916 0.508789 17.6995 0.508789 18.666C0.508789 19.6325 1.2923 20.416 2.25879 20.416H26.7588C27.7253 20.416 28.5088 19.6325 28.5088 18.666C28.5088 17.6995 27.7253 16.916 26.7588 16.916Z" fill="#EAD2AA" />
        </svg>
      </div>
    </div>
  </header>

  <div id="slideoutmenu">
    <nav class="navigation">
      <ul class="">
        <li><a href="<?php echo home_url(); ?>/story/">Story</a></li>
        <li><a href="<?php echo home_url(); ?>/products/">Products</a></li>
        <li><a href="<?php echo home_url(); ?>/recipes/">Recipes</a></li>
        <li><a href="<?php echo home_url(); ?>/contact">Contact</a></li>
        <li><a href="<?php echo home_url(); ?>/cart/">Carrito</a></li>
      </ul>
    </nav>
    <div class="">
      <div class="redes">
        <a href="#" target="_blank">Instagram</a>
        <a href="#" target="_blank">Facebook</a>
        <a href="#" target="_blank">Whatsapp</a>
      </div>
      <div class="copyright">
        <p>
          Copyright © 2023 - Kusi Foods. All rights reserved.
        </p>
      </div>
    </div>
  </div>
</body>
<!-- MODAL CART -->
<div id="modal_cart" class="modal">
  <div class="div_inside-modalCar">
    <div class="div_closeModal">
      <a href="#" rel="modal:close">&times;</a>
    </div>
    <div style="display: flex; justify-content:space-between;">
      <h2>Your Cart</h2>
      <a class="btn-yellow" href="#" target="_blank">
        FREE SHIPPING on orders over $50!
        &nbsp;
        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
          <mask id="mask0_255_1710" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="18" height="18">
            <rect x="18" y="18" width="18" height="18" transform="rotate(-180 18 18)" fill="#D9D9D9" />
          </mask>
          <g mask="url(#mask0_255_1710)">
            <path d="M9 5.25C8.7875 5.25 8.60925 5.322 8.46525 5.466C8.32175 5.6095 8.25 5.7875 8.25 6C8.25 6.2125 8.32175 6.39075 8.46525 6.53475C8.60925 6.67825 8.7875 6.75 9 6.75C9.2125 6.75 9.3905 6.67825 9.534 6.53475C9.678 6.39075 9.75 6.2125 9.75 6C9.75 5.7875 9.678 5.6095 9.534 5.466C9.3905 5.322 9.2125 5.25 9 5.25ZM9.75 8.25L8.25 8.25L8.25 12.75L9.75 12.75L9.75 8.25ZM9 1.5C10.0375 1.5 11.0125 1.697 11.925 2.091C12.8375 2.4845 13.6313 3.01875 14.3063 3.69375C14.9813 4.36875 15.5155 5.1625 15.909 6.075C16.303 6.9875 16.5 7.9625 16.5 9C16.5 10.0375 16.303 11.0125 15.909 11.925C15.5155 12.8375 14.9813 13.6313 14.3063 14.3062C13.6313 14.9812 12.8375 15.5157 11.925 15.9097C11.0125 16.3032 10.0375 16.5 9 16.5C7.9625 16.5 6.9875 16.3032 6.075 15.9097C5.1625 15.5157 4.36875 14.9812 3.69375 14.3062C3.01875 13.6312 2.4845 12.8375 2.091 11.925C1.697 11.0125 1.5 10.0375 1.5 9C1.5 7.9625 1.697 6.9875 2.091 6.075C2.4845 5.1625 3.01875 4.36875 3.69375 3.69375C4.36875 3.01875 5.1625 2.4845 6.075 2.091C6.9875 1.697 7.9625 1.5 9 1.5ZM9 3C7.325 3 5.90625 3.58125 4.74375 4.74375C3.58125 5.90625 3 7.325 3 9C3 10.675 3.58125 12.0937 4.74375 13.2562C5.90625 14.4187 7.325 15 9 15C10.675 15 12.0938 14.4187 13.2563 13.2563C14.4188 12.0938 15 10.675 15 9C15 7.325 14.4188 5.90625 13.2563 4.74375C12.0938 3.58125 10.675 3 9 3Z" fill="#262323" />
          </g>
        </svg>

      </a>
    </div>
    <div class="divider"></div>
    <form action="<?php esc_url(wc_get_cart_url()) ?>" method="post" class="w-100_mb-15 cart-form">
      <?php
      global $woocommerce;

      $carrito = $woocommerce->cart->get_cart();
      $total = 0;

      if (!empty($carrito)) {
        foreach ($carrito as $producto_carrito => $cart_item) {

          $product_id = $cart_item['product_id'];
          $quantity = $cart_item['quantity'];

          $product = wc_get_product($product_id);

          $price = $product->get_price();
          $subtotal = $product->get_price() * $quantity;
          $descrip = $product->get_short_description();

          // $img_producto = get_the_post_thumbnail($product_id, 'thumbnail');
          $image_url = wp_get_attachment_image_src(get_post_thumbnail_id($product_id), 'thumbnail');
          $image_url = $image_url[0];

          $total = $total + $subtotal;

          echo '<div class="w-100_mb-15 d-flex">';
          echo '<div class="cart_product">
				<img src="' . $image_url . '" alt="' . get_the_title($product_id) . '" width="100px">
				</div>';
          echo '<div class="cart_product">';

          echo '<p class="p-titulo_box">' . get_the_title($product_id) . '</p>';
          echo '<p class="p-parraf">TextoTextoTexto</p>';
          // echo '<p class="p-parraf">' . $descrip . '</p>';
          echo '<p class="p-titulo_box">' . wc_price($price) . '</p>';
          echo '<p id="precio' . $product_id . '" class="d-none">' . $price . '</p>';

          echo '<p id="p_subtotal' . $product_id . '" class="p-parraf d-none sub_t">Subtotal: S/<span id="subtotal' . $product_id . '" class="sub_c">' . $subtotal . '</span></p>';




          echo '<div class="div_cantidad_dad" >';
          echo '<div class="div_cantidad_child2">';
          echo '	<span class="p-parraf">Quantity</span>';
          echo '</div>';
          echo '<div class="divider_vertical"></div>';

          echo '<div class="div_cantidad_child">';
          echo '	<button type="button" id="menos' . $product_id . '" name="btn_cantidad" class="btn_cantidad"><svg width="11" height="14" viewBox="0 0 11 14" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M10.1438 13.9157L0.714844 6.95786L10.1438 0L7.20797 5.96388L6.5 6.95786L7.20797 7.95184L10.1438 13.9157Z" fill="#262323"/>
          </svg>
          </button>';

          echo '<input type="number" class="input-text qty text ipt_cantidad" name="cart[' . $producto_carrito . '][qty]" id="quantity_' . $product_id . '" value="' . $quantity . '" data-product-id="' . $product_id . '">';

          echo '	<button type="button" id="mas' . $product_id . '"  name="btn_cantidad" class="btn_cantidad"><svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M0.000732685 0.000286232L9.42969 6.95815L0.000731468 13.916L2.93657 7.95213L3.64453 6.95815L2.93657 5.96417L0.000732685 0.000286232Z" fill="#262323"/>
          </svg>
          </button>';
          echo '</div>';
          echo '</div>';
          echo '</div>';



          echo '<div class="product-remove">
				<a href="' . esc_url(wc_get_cart_remove_url($producto_carrito)) . '" class="remove" aria-label="Borrar este artículo" data-product_id="' . $product_id . '" data-product_sku="">×</a>						</div>';

          echo '</div>';

          echo "<script>
    const iptCantidad" . $product_id . " = document.querySelector('#quantity_" . $product_id . "');
    const menosBtn" . $product_id . " = document.querySelector('#menos" . $product_id . "');
    const masBtn" . $product_id . " = document.querySelector('#mas" . $product_id . "');
	const subtotal" . $product_id . " = document.querySelector('#subtotal" . $product_id . "');
	const precio" . $product_id . " = document.querySelector('#precio" . $product_id . "');
	const p_subtotal" . $product_id . " = document.querySelector('#p_subtotal" . $product_id . "');



    menosBtn" . $product_id . ".addEventListener('click', () => {
        if (iptCantidad" . $product_id . ".value > 0) {
            iptCantidad" . $product_id . ".value--;
			let newSubTotal = parseFloat(precio" . $product_id . ".textContent) * parseFloat(iptCantidad" . $product_id . ".value);
			p_subtotal" . $product_id . ".style.display = 'block';
			subtotal" . $product_id . ".textContent = newSubTotal;
			}
    });

    masBtn" . $product_id . ".addEventListener('click', () => {
        iptCantidad" . $product_id . ".value++;
		let newSubTotal = parseFloat(precio" . $product_id . ".textContent) * parseFloat(iptCantidad" . $product_id . ".value);
		p_subtotal" . $product_id . ".style.display = 'block';
		subtotal" . $product_id . ".textContent = newSubTotal;

    });
</script>";
        }
      } else {
        echo 'No hay productos en el carrito.';
      }
      ?>
      <div class="div_kep-chk">
        <p class="p-titulo_box total">Total: <?php echo $total ?></p>

        <button type="submit" class="btn-dark w-button" name="update_cart" value="Update Cart" aria-disabled="false" style="display:none;">Update Cart</button>
        <input type="hidden" id="woocommerce-cart-nonce" name="woocommerce-cart-nonce" value="<?php echo wp_create_nonce('woocommerce-cart'); ?>">
        <input type="hidden" name="_wp_http_referer" value="">
      </div>
    </form>
    <div class="div_kep-chk">

      <a class="btn-trans w-button btn-r" href="#" rel="modal:close" tabindex="0">Keep buying</a>
      <a class="btn-dark w-button" href="#" tabindex="0">CheckOut</a>
    </div>

    <p class="p-titulo_box">Products Recommended for you</p>
    <div class="divider_m-cart_2"></div>

    <?php

    $productos_en_carrito = array();
    foreach ($carrito as $item) {
      $productos_en_carrito[] = $item['product_id'];
    }

    $args = array(
      'post_type'      => 'product',
      'posts_per_page' => 10,
      'post__not_in'   => $productos_en_carrito,
    );


    $query = new WP_Query($args);

    if ($query->have_posts()) {
      foreach ($query->posts as $post) {
        setup_postdata($post);
        $imagen_url = get_the_post_thumbnail_url($post->ID, 'full');
        $product = wc_get_product($post->ID);
        $price = $product->get_price();



        echo '<div class="w-100_mb-15 d-flex">';
        echo '<div class="cart_product">
				<img src="' . $imagen_url . '" alt="' . get_the_title($product) . '" width="100px">
				</div>';
        echo '<div class="cart_product">';

        echo '<p class="p-titulo_box">' . the_title() . '</p>';
        echo '<p class="p-parraf">TextoTextoTexto</p>';
        // echo '<p class="p-parraf">' . $descrip . '</p>';
        echo '<p class="p-titulo_box">' . wc_price($price) . '</p>';


        echo '</div>';

        echo '</div>';
      }
      wp_reset_postdata();
    } else {
      echo 'No se encontraron productos.';
    }

    ?>
  </div>
</div>
<!-- <script>
        const btnCantidad = document.querySelectorAll('[name="btn_cantidad"]');
  const btnActualizar = document.querySelector('[name="update_cart"]');

  btnCantidad.forEach(function(element) {
    element.addEventListener('click', function() {
      btnActualizar.style.display = 'block';
    });
  });

  const cartForm = document.querySelector('#cart-form');
  const sub_t = document.querySelectorAll('.sub_t');
  const total = document.querySelector('#total');
  const sub_c = document.querySelectorAll('.sub_c');

  cartForm.addEventListener('submit', function(event) {
    // event.preventDefault();
    btnActualizar.style.display = 'none';

    let totalValue = 0;
      sub_c.forEach(function(element) {
        totalValue += parseFloat(element.textContent);
      });
      total.textContent = 'Total: ' + totalValue.toFixed(2);

      sub_t.forEach(function(element) {
        element.style.display = 'none';
      });
  });
</script> -->
</div>
</div>