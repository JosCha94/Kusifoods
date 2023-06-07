<?php

if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

require(__DIR__ . "/core/core.php");
require(__DIR__ . "/core/utils.php");

WpDevKit::load_env();

new WpDevKit();

add_filter( 'woocommerce_get_image_size_gallery_thumbnail', function( $size ) {
	return array(
		'width'  => 400,
		'height' => 400,
		'crop'   => 0,
	);
} );