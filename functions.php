<?php

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

require(__DIR__ . "/core/core.php");

WpDevKit::load_env();

new WpDevKit();

add_filter('woocommerce_get_image_size_gallery_thumbnail', function ($size) {
	return array(
		'width'  => 400,
		'height' => 400,
		'crop'   => 0,
	);
});

// BORRAR CAMPOS DE FACTURACIÓN SIEMPRE
// add_filter('woocommerce_checkout_get_value','__return_empty_string',10);




// function custom_checkout_field_validation() {
//     if ( isset($_POST['custom_field']) && ! empty($_POST['custom_field']) ) {
//         wc_add_notice(__('Invalid <strong>Custom field</strong>, please check ...'), 'error');
//     }
// }
// add_action('woocommerce_checkout_process', 'custom_checkout_field_validation');


function disable_woocommerce_cart_page()
{

	// Verificar si la página actual es la página del carrito
	if (is_cart()) {
		wp_redirect(home_url()); // Redirigir a la página de inicio o a otra URL de tu elección
		exit();
	}
}
add_action('template_redirect', 'disable_woocommerce_cart_page');


/**
 * Change Add to Cart text from 'añadir carrito' to 'Add to Cart'
 */
function cambiar_texto_boton_add_to_cart()
{
	return 'Add to Cart';
}
add_filter('woocommerce_product_add_to_cart_text', 'cambiar_texto_boton_add_to_cart');


function to_webp_image($html)
{
//   $pattern = '/(.svg|.webp)/';
//   $svg_exist = preg_match($pattern, $html);
	
//   if (!$svg_exist) {
	$html = str_replace('.png', '.webp', $html);
    $html = str_replace('.jpg', '.webp', $html);
    $html = str_replace('.jpeg', '.webp', $html);
//   }

  return $html;
}

// /* Oculta pais y región por defecto en checkout */
// add_filter('default_checkout_billing_country', '__return_empty_string');
// add_filter('default_checkout_shipping_country', '__return_empty_string');
// add_filter('default_checkout_billing_state', '__return_empty_string');
// add_filter('default_checkout_shipping_state', '__return_empty_string');