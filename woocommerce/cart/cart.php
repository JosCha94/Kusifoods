<?php
<<<<<<< HEAD
=======
$ruta_actual = home_url();
$patron = "es/";
if (substr($ruta_actual, -strlen($patron)) === $patron) {
	$nuevaRuta = substr($ruta_actual, 0, -strlen($patron));
	$ruta = $nuevaRuta;
} else {
	$ruta = $ruta_actual;
}
?>
<?php
>>>>>>> devJose

/**
 * Cart Page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 7.4.0
 */

defined('ABSPATH') || exit;

do_action('woocommerce_before_cart'); ?>

<<<<<<< HEAD
<!-- <form class="woocommerce-cart-form" action="<?php echo esc_url(wc_get_cart_url()); ?>" method="post">
	<?php do_action('woocommerce_before_cart_table'); ?>

	<table class="shop_table shop_table_responsive cart woocommerce-cart-form__contents" cellspacing="0">
		<thead>
			<tr>
				<th class="product-remove"><span class="screen-reader-text"><?php esc_html_e('Remove item', 'woocommerce'); ?></span></th>
				<th class="product-thumbnail"><span class="screen-reader-text"><?php esc_html_e('Thumbnail image', 'woocommerce'); ?></span></th>
				<th class="product-name"><?php esc_html_e('Product', 'woocommerce'); ?></th>
				<th class="product-price"><?php esc_html_e('Price', 'woocommerce'); ?></th>
				<th class="product-quantity"><?php esc_html_e('Quantity', 'woocommerce'); ?></th>
				<th class="product-subtotal"><?php esc_html_e('Subtotal', 'woocommerce'); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php do_action('woocommerce_before_cart_contents'); ?>

			<?php
			foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
				$_product   = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
				$product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);

				if ($_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters('woocommerce_cart_item_visible', true, $cart_item, $cart_item_key)) {
					$product_permalink = apply_filters('woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink($cart_item) : '', $cart_item, $cart_item_key);
			?>
					<tr class="woocommerce-cart-form__cart-item <?php echo esc_attr(apply_filters('woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key)); ?>">

						<td class="product-remove">
							<?php
							echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								'woocommerce_cart_item_remove_link',
								sprintf(
									'<a href="%s" class="remove" aria-label="%s" data-product_id="%s" data-product_sku="%s">&times;</a>',
									esc_url(wc_get_cart_remove_url($cart_item_key)),
									esc_html__('Remove this item', 'woocommerce'),
									esc_attr($product_id),
									esc_attr($_product->get_sku())
								),
								$cart_item_key
							);
							?>
						</td>

						<td class="product-thumbnail">
						<?php
						$thumbnail = apply_filters('woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key);

						if (!$product_permalink) {
							echo $thumbnail; // PHPCS: XSS ok.
						} else {
							printf('<a href="%s">%s</a>', esc_url($product_permalink), $thumbnail); // PHPCS: XSS ok.
						}
						?>
						</td>

						<td class="product-name" data-title="<?php esc_attr_e('Product', 'woocommerce'); ?>">
						<?php
						if (!$product_permalink) {
							echo wp_kses_post(apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key) . '&nbsp;');
						} else {
							echo wp_kses_post(apply_filters('woocommerce_cart_item_name', sprintf('<a href="%s">%s</a>', esc_url($product_permalink), $_product->get_name()), $cart_item, $cart_item_key));
						}

						do_action('woocommerce_after_cart_item_name', $cart_item, $cart_item_key);

						// Meta data.
						echo wc_get_formatted_cart_item_data($cart_item); // PHPCS: XSS ok.

						// Backorder notification.
						if ($_product->backorders_require_notification() && $_product->is_on_backorder($cart_item['quantity'])) {
							echo wp_kses_post(apply_filters('woocommerce_cart_item_backorder_notification', '<p class="backorder_notification">' . esc_html__('Available on backorder', 'woocommerce') . '</p>', $product_id));
						}
						?>
						</td>

						<td class="product-price" data-title="<?php esc_attr_e('Price', 'woocommerce'); ?>">
							<?php
							echo apply_filters('woocommerce_cart_item_price', WC()->cart->get_product_price($_product), $cart_item, $cart_item_key); // PHPCS: XSS ok.
							?>
						</td>

						<td class="product-quantity" data-title="<?php esc_attr_e('Quantity', 'woocommerce'); ?>">
						<?php
						if ($_product->is_sold_individually()) {
							$min_quantity = 1;
							$max_quantity = 1;
						} else {
							$min_quantity = 0;
							$max_quantity = $_product->get_max_purchase_quantity();
						}

						$product_quantity = woocommerce_quantity_input(
							array(
								'input_name'   => "cart[{$cart_item_key}][qty]",
								'input_value'  => $cart_item['quantity'],
								'max_value'    => $max_quantity,
								'min_value'    => $min_quantity,
								'product_name' => $_product->get_name(),
							),
							$_product,
							false
						);

						echo apply_filters('woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item); // PHPCS: XSS ok.
						?>
						</td>

						<td class="product-subtotal" data-title="<?php esc_attr_e('Subtotal', 'woocommerce'); ?>">
							<?php
							echo apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']), $cart_item, $cart_item_key); // PHPCS: XSS ok.
							?>
						</td>
					</tr>
					<?php
				}
			}
					?>

			<?php do_action('woocommerce_cart_contents'); ?>

			<tr>
				<td colspan="6" class="actions">

					<?php if (wc_coupons_enabled()) { ?>
						<div class="coupon">
							<label for="coupon_code" class="screen-reader-text"><?php esc_html_e('Coupon:', 'woocommerce'); ?></label> <input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="<?php esc_attr_e('Coupon code', 'woocommerce'); ?>" /> <button type="submit" class="button<?php echo esc_attr(wc_wp_theme_get_element_class_name('button') ? ' ' . wc_wp_theme_get_element_class_name('button') : ''); ?>" name="apply_coupon" value="<?php esc_attr_e('Apply coupon', 'woocommerce'); ?>"><?php esc_attr_e('Apply coupon', 'woocommerce'); ?></button>
							<?php do_action('woocommerce_cart_coupon'); ?>
						</div>
					<?php } ?>

					<button type="submit" class="button<?php echo esc_attr(wc_wp_theme_get_element_class_name('button') ? ' ' . wc_wp_theme_get_element_class_name('button') : ''); ?>" name="update_cart" value="<?php esc_attr_e('Update cart', 'woocommerce'); ?>"><?php esc_html_e('Update cart', 'woocommerce'); ?></button>

					<?php do_action('woocommerce_cart_actions'); ?>

					<?php wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); ?>
				</td>
			</tr>

			<?php do_action('woocommerce_after_cart_contents'); ?>
		</tbody>
	</table>
	<?php do_action('woocommerce_after_cart_table'); ?>
</form> -->

<!-- CCCCCCCCCCCCCCCCAAAAAAAAAAAAAAAAARRRRRRRRRRRRRRRRRRRTTTTTTTTTTTTTTTTTTTTTTT -->
=======
<!-- ------------------------------- CART -------------------------------- -->
>>>>>>> devJose

<div class="div_inside-modalCar">

	<div id="your_cart">
<<<<<<< HEAD
		<h2>Your Cart</h2>
		<a class="btn-yellow" href="#" target="_blank">
			FREE SHIPPING on orders over $50!
=======
		<h2>
			<?= __("Your Cart", "kusi") ?>
		</h2>
		<a class="btn-yellow" href="#" target="_blank">
			<?= __("FREE SHIPPING on orders over $50!", "kusi") ?>
>>>>>>> devJose
			&nbsp;
			<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
				<mask id="mask0_255_1710" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="18" height="18">
					<rect x="18" y="18" width="18" height="18" transform="rotate(-180 18 18)" fill="#D9D9D9" />
				</mask>
				<g mask="url(#mask0_255_1710)">
<<<<<<< HEAD
					<path d="M9 5.25C8.7875 5.25 8.60925 5.322 8.46525 5.466C8.32175 5.6095 8.25 5.7875 8.25 6C8.25 6.2125 8.32175 6.39075 8.46525 6.53475C8.60925 6.67825 8.7875 6.75 9 6.75C9.2125 6.75 9.3905 6.67825 9.534 6.53475C9.678 6.39075 9.75 6.2125 9.75 6C9.75 5.7875 9.678 5.6095 9.534 5.466C9.3905 5.322 9.2125 5.25 9 5.25ZM9.75 8.25L8.25 8.25L8.25 12.75L9.75 12.75L9.75 8.25ZM9 1.5C10.0375 1.5 11.0125 1.697 11.925 2.091C12.8375 2.4845 13.6313 3.01875 14.3063 3.69375C14.9813 4.36875 15.5155 5.1625 15.909 6.075C16.303 6.9875 16.5 7.9625 16.5 9C16.5 10.0375 16.303 11.0125 15.909 11.925C15.5155 12.8375 14.9813 13.6313 14.3063 14.3062C13.6313 14.9812 12.8375 15.5157 11.925 15.9097C11.0125 16.3032 10.0375 16.5 9 16.5C7.9625 16.5 6.9875 16.3032 6.075 15.9097C5.1625 15.5157 4.36875 14.9812 3.69375 14.3062C3.01875 13.6312 2.4845 12.8375 2.091 11.925C1.697 11.0125 1.5 10.0375 1.5 9C1.5 7.9625 1.697 6.9875 2.091 6.075C2.4845 5.1625 3.01875 4.36875 3.69375 3.69375C4.36875 3.01875 5.1625 2.4845 6.075 2.091C6.9875 1.697 7.9625 1.5 9 1.5ZM9 3C7.325 3 5.90625 3.58125 4.74375 4.74375C3.58125 5.90625 3 7.325 3 9C3 10.675 3.58125 12.0937 4.74375 13.2562C5.90625 14.4187 7.325 15 9 15C10.675 15 12.0938 14.4187 13.2563 13.2563C14.4188 12.0938 15 10.675 15 9C15 7.325 14.4188 5.90625 13.2563 4.74375C12.0938 3.58125 10.675 3 9 3Z" fill="#262323" />
=======
					<path
						d="M9 5.25C8.7875 5.25 8.60925 5.322 8.46525 5.466C8.32175 5.6095 8.25 5.7875 8.25 6C8.25 6.2125 8.32175 6.39075 8.46525 6.53475C8.60925 6.67825 8.7875 6.75 9 6.75C9.2125 6.75 9.3905 6.67825 9.534 6.53475C9.678 6.39075 9.75 6.2125 9.75 6C9.75 5.7875 9.678 5.6095 9.534 5.466C9.3905 5.322 9.2125 5.25 9 5.25ZM9.75 8.25L8.25 8.25L8.25 12.75L9.75 12.75L9.75 8.25ZM9 1.5C10.0375 1.5 11.0125 1.697 11.925 2.091C12.8375 2.4845 13.6313 3.01875 14.3063 3.69375C14.9813 4.36875 15.5155 5.1625 15.909 6.075C16.303 6.9875 16.5 7.9625 16.5 9C16.5 10.0375 16.303 11.0125 15.909 11.925C15.5155 12.8375 14.9813 13.6313 14.3063 14.3062C13.6313 14.9812 12.8375 15.5157 11.925 15.9097C11.0125 16.3032 10.0375 16.5 9 16.5C7.9625 16.5 6.9875 16.3032 6.075 15.9097C5.1625 15.5157 4.36875 14.9812 3.69375 14.3062C3.01875 13.6312 2.4845 12.8375 2.091 11.925C1.697 11.0125 1.5 10.0375 1.5 9C1.5 7.9625 1.697 6.9875 2.091 6.075C2.4845 5.1625 3.01875 4.36875 3.69375 3.69375C4.36875 3.01875 5.1625 2.4845 6.075 2.091C6.9875 1.697 7.9625 1.5 9 1.5ZM9 3C7.325 3 5.90625 3.58125 4.74375 4.74375C3.58125 5.90625 3 7.325 3 9C3 10.675 3.58125 12.0937 4.74375 13.2562C5.90625 14.4187 7.325 15 9 15C10.675 15 12.0938 14.4187 13.2563 13.2563C14.4188 12.0938 15 10.675 15 9C15 7.325 14.4188 5.90625 13.2563 4.74375C12.0938 3.58125 10.675 3 9 3Z"
						fill="#262323" />
>>>>>>> devJose
				</g>
			</svg>

		</a>
	</div>
<<<<<<< HEAD
	<div class="divider-cart"></div>
	<form action="<?php esc_url(wc_get_cart_url()) ?>" method="post" class="w-100_mb-50 cart-form">
		<?php
		global $woocommerce;

		$carrito = $woocommerce->cart->get_cart();
		$total = 0;

		if (!empty($carrito)) {
			foreach ($carrito as $producto_carrito => $cart_item) {

				$product_id = $cart_item['product_id'];
				$quantity = $cart_item['quantity'];

				$product = wc_get_product($product_id);

				$subtotal = $product->price * $quantity;
				$descrip = $product->get_short_description();

				// $img_producto = get_the_post_thumbnail($product_id, 'thumbnail');
				$image_url = wp_get_attachment_image_src(get_post_thumbnail_id($product_id), 'full');
				$image_url = $image_url[0];

				$total = $total + $subtotal;

				echo '<div class="w-100_mb-50 d-flex">';
				echo '<div class="cart_product center">
				<img src="' . $image_url . '" alt="' . get_the_title($product_id) . '" width="100px">
				</div>';
				echo '<div class="cart_product">';

				echo '<p class="p-titulo_box">' . get_the_title($product_id) . '</p>';
				echo '<p class="p-parraf">TextoTextoTexto</p>';
				// echo '<p class="p-parraf">' . $descrip . '</p>';
				echo '<p class="p-titulo_box">' . wc_price($product->price) . '</p>';
				echo '<p id="precio' . $product_id . '" class="d-none">' . $product->price . '</p>';

				echo '<p id="p_subtotal' . $product_id . '" class="p-parraf d-none sub_t">Subtotal: S/<span id="subtotal' . $product_id . '" class="sub_c">' . $subtotal . '</span></p>';
=======
	<a href="#" onclick="return false" class="btn-slider-cart desk-hidden">
		<span class="ptitle-simple-5 btn-center">
			<?= __("Show order summary", "kusi") ?>
		</span>
		<div class="btn-center">
			<svg class="arrow-cart" width="18" height="15" viewBox="0 0 18 15" fill="none" xmlns="http://www.w3.org/2000/svg">
				<mask id="mask0_311_2672" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="18" height="15">
					<rect y="14.6641" width="14.6641" height="17.0044" transform="rotate(-90 0 14.6641)" fill="#D9D9D9" />
				</mask>
				<g mask="url(#mask0_311_2672)">
					<path
						d="M13.4622 6.72038L8.50258 13.4414L3.54297 6.72038L7.79407 8.81306L7.79407 1.22136L9.2111 1.22136L9.2111 8.81306L13.4622 6.72038Z"
						fill="#262323" />
				</g>
			</svg>
		</div>
		<div class="btn-center">
			<div class="divider_vertical"></div>
			<span class="p-titulo_box">
				<?php wc_cart_totals_order_total_html(); ?>
			</span>
		</div>
	</a>
	<div class="slider-cart">
		<div class="divider-cart"></div>
		<form action="<?php echo esc_url(home_url('checkout')) ?>" method="post" class="w-100_mb-50 cart-form">
			<?php
			global $woocommerce;

			$carrito = $woocommerce->cart->get_cart();
			$total = 0;

			if (!empty($carrito)) {
				foreach ($carrito as $producto_carrito => $cart_item) {

					$product_id = $cart_item['product_id'];
					$quantity = $cart_item['quantity'];

					$product = wc_get_product($product_id);

					$subtotal = $product->price * $quantity;
					$descrip = $product->get_short_description();

					// $img_producto = get_the_post_thumbnail($product_id, 'thumbnail');
					$image_url = wp_get_attachment_image_src(get_post_thumbnail_id($product_id), 'full');
					$image_url = $image_url[0];

					$total = $total + $subtotal;

					echo '<div class="w-100_mb-50 d-flex product-container">';
					echo '<div class="cart_product center">
				<img src="' . $image_url . '" alt="' . get_the_title($product_id) . '" width="100px">
				</div>';
					echo '<div class="cart_product">';

					echo '<p class="p-titulo_box">' . get_the_title($product_id) . '</p>';
					// echo '<p class="p-parraf">TextoTextoTexto</p>';
					// echo '<p class="p-parraf">' . $descrip . '</p>';
					echo '<p class="p-titulo_box">' . wc_price($product->price) . '</p>';
					echo '<p id="precio' . $product_id . '" class="d-none">' . $product->price . '</p>';

					echo '<p id="p_subtotal' . $product_id . '" class="p-parraf d-none sub_t">Subtotal: $<span id="subtotal' . $product_id . '" class="sub_c">' . $subtotal . '</span></p>';
>>>>>>> devJose




<<<<<<< HEAD
				echo '<div class="div_cantidad_dad" >';
				echo '<div class="div_cantidad_child">';
				echo '	<span class="p-parraf">Quantity</span>';
				echo '</div>';
				echo '<div class="divider_vertical"></div>';

				echo '<div class="div_cantidad_child2">';
				echo '	<button type="button" id="menos' . $product_id . '" name="btn_cantidad" class="btn_cantidad"><svg width="11" height="14" viewBox="0 0 11 14" fill="none" xmlns="http://www.w3.org/2000/svg">
=======
					echo '<div class="div_cantidad_dad" >';
					echo '<div class="div_cantidad_child">';
					echo '<span class="p-parraf">' . __("Quantity", "kusi") . '</span>';
					echo '</div>';
					echo '<div class="divider_vertical"></div>';

					echo '<div class="div_cantidad_child2">';
					echo '	<button type="button" id="menos' . $product_id . '" name="btn_cantidad" class="btn_cantidad"><svg width="11" height="14" viewBox="0 0 11 14" fill="none" xmlns="http://www.w3.org/2000/svg">
>>>>>>> devJose
          <path d="M10.1438 13.9157L0.714844 6.95786L10.1438 0L7.20797 5.96388L6.5 6.95786L7.20797 7.95184L10.1438 13.9157Z" fill="#262323"/>
          </svg>
          </button>';

<<<<<<< HEAD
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
=======
					echo '<input type="number" class="extra-padg input-text qty text ipt_cantidad" name="cart[' . $producto_carrito . '][qty]" id="quantity_' . $product_id . '" value="' . $quantity . '" data-product-id="' . $product_id . '" readonly>';

					echo '	<button type="button" id="mas' . $product_id . '"  name="btn_cantidad" class="btn_cantidad"><svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M0.000732685 0.000286232L9.42969 6.95815L0.000731468 13.916L2.93657 7.95213L3.64453 6.95815L2.93657 5.96417L0.000732685 0.000286232Z" fill="#262323"/>
          </svg>
          </button>';
					echo '</div>';
					echo '</div>';
					echo '</div>';



					echo '<div class="product-remove">
				<a href="' . esc_url(wc_get_cart_remove_url($producto_carrito)) . '" class="remove" aria-label="Borrar este artículo" data-product_id="' . $product_id . '" data-product_sku="">×</a>';
					echo '</div>';
					echo '</div>';

					echo "<script>
>>>>>>> devJose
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
<<<<<<< HEAD
=======
		if (iptCantidad" . $product_id . ".value < 999) {
>>>>>>> devJose
        iptCantidad" . $product_id . ".value++;
		let newSubTotal = parseFloat(precio" . $product_id . ".textContent) * parseFloat(iptCantidad" . $product_id . ".value);
		p_subtotal" . $product_id . ".style.display = 'block';
		subtotal" . $product_id . ".textContent = newSubTotal;
<<<<<<< HEAD

    });
</script>";
			}
		} else {
			echo 'No hay productos en el carrito.';
		}
		?>
		<div class="div_kep-chk">

			<button type="submit" class="btn-dark w-button btn_update-cart" name="update_cart" value="Update Cart" aria-disabled="false">Update Cart</button>
			<input type="hidden" id="woocommerce-cart-nonce" name="woocommerce-cart-nonce" value="<?php echo wp_create_nonce('woocommerce-cart'); ?>">
			<input type="hidden" name="_wp_http_referer" value="">
		</div>
	</form>
	<div class="div_kep-chk coupon">

		<input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="Gift card or discount code">
		<button type="submit" class="btn-dark w-button wp-element-button" name="apply_coupon" value="Apply">Apply</button>

	</div>
	<div id="divTotal-Subt" class="mb-60">

		<div>
			<p>Subtotal</p>
			<p><?php wc_cart_totals_subtotal_html(); ?></p>
		</div>
		<div class="divider_cart-2"></div>
		<div>
			<p>Total</p>
			<p><?php wc_cart_totals_order_total_html(); ?></p>
		</div>
	</div>
	<div>
		<p class="p-titulo_box">Products Recommended for you</p>
		<div class="divider_cart-3"></div>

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

				echo '<div class="w-100_mb-50 d-flex">';
				echo '<div class="cart_product center">
				<img src="' . $imagen_url . '" alt="' . get_the_title($product) . '" width="100px">
				</div>';
				echo '<div class="cart_product">';

				echo '<p class="p-titulo_box">' . $product->name . '</p>';
				echo '<p class="p-parraf">TextoTextoTexto</p>';
				// echo '<p class="p-parraf">' . $descrip . '</p>';
				echo '<p class="p-titulo_box">' . wc_price($price) . '</p>';
				echo '<a href="?add-to-cart=' . $product->id . '" data-quantity="1" class="btn-dark w-button wp-element-button product_type_simple add_to_cart_button" data-product_id="' . $product->id . '" data-product_sku="" aria-label="Add “' . $product->name . '” to cart" rel="nofollow">Add to cart</a>';


				echo '</div>';

				echo '</div>';
			}
			wp_reset_postdata();
		} else {
			echo 'No se encontraron productos.';
		}

		?>
=======
		}
    });
</script>";
				}
			} else {

				// echo 'No hay productos en el carrito.';
				__("There are no products in the cart.", "kusi");
			}
			?>
			<div class="div_kep-chk">

				<button type="submit" class="btn-dark w-button btn_update-cart w-extra save-data" name="update_cart"
					value="Update Cart" aria-disabled="false">
					<?= __("Update Cart", "kusi") ?>
				</button>
				<input type="hidden" id="woocommerce-cart-nonce" name="woocommerce-cart-nonce"
					value="<?php echo wp_create_nonce('woocommerce-cart'); ?>">
				<input type="hidden" name="_wp_http_referer" value="">
			</div>
			<!------------ CUPON --------------->
			<div class="div_kep-chk coupon">
				<input type="text" name="coupon_code" class="input-text" id="coupon_code_ipt" value=""
					placeholder="<?= __("Gift card or discount code", "kusi") ?>">
				<button type="submit" class="btn-dark w-button wp-element-button save-data" name="apply_coupon" value="Apply">
					<?= __("Apply", "kusi") ?>
				</button>
			</div>
			<!------------ END CUPON --------------->
		</form>


		<div id="divTotal-Subt" class="mb-60">
			<?php if (!wp_is_mobile()): ?>
			<div class="div-shipping-cart">
				<!------------ TABLA --------------->
				<form name="checkout" method="post" class="checkout woocommerce-checkout"
					action="<?php echo esc_url(wc_get_checkout_url()); ?>" enctype="multipart/form-data">

					<?php do_action('woocommerce_checkout_before_order_review_heading'); ?>

					<h3 id="order_review_heading">
						<?php esc_html_e('Your order', 'woocommerce'); ?>
					</h3>

					<?php do_action('woocommerce_checkout_before_order_review'); ?>

					<div id="order_review" class="woocommerce-checkout-review-order">
						<?php do_action('woocommerce_checkout_order_review'); ?>
					</div>

					<?php do_action('woocommerce_checkout_after_order_review'); ?>
				</form>
				<!--------- END TABLA ------------>
				</div>
			<?php endif; ?>
		</div>

		<!--------- PRODUCTOS ----------->
		<div class="mov-hidden">
			<p class="p-titulo_box">
				<?= __("Products Recommended for you", "kusi") ?>
			</p>
			<div class="divider_cart-3"></div>

			<?php

			$productos_en_carrito = array();
			foreach ($carrito as $item) {
				$productos_en_carrito[] = $item['product_id'];
			}

			$args = array(
				'post_type' => 'product',
				'posts_per_page' => 10,
				'post__not_in' => $productos_en_carrito,
			);


			$query = new WP_Query($args);

			if ($query->have_posts()) {
				foreach ($query->posts as $post) {
					setup_postdata($post);
					$imagen_url = get_the_post_thumbnail_url($post->ID, 'full');
					$product = wc_get_product($post->ID);
					$price = $product->get_price();
					$status = $product->get_stock_status();

					echo '<div class="w-100_mb-50 d-flex">';
					echo '<div class="cart_product center">
				<img src="' . $imagen_url . '" alt="' . get_the_title($product) . '" width="100px">
				</div>';
					echo '<div class="cart_product">';

					echo '<p class="p-titulo_box">' . $product->name . '</p>';
					// echo '<p class="p-parraf">TextoTextoTexto</p>';
					// echo '<p class="p-parraf">' . $descrip . '</p>';
					echo '<p class="p-titulo_box">' . wc_price($price) . '</p>';
					if ($status != 'outofstock') {
						echo '<a href="?add-to-cart=' . $product->id . '" data-quantity="1" class="btn-dark w-button wp-element-button product_type_simple add_to_cart_button" data-product_id="' . $product->id . '" data-product_sku="" aria-label="Add “' . $product->name . '” to cart" rel="nofollow">' . __("Add to cart", "kusi") . '</a>';
					} else {
						echo '<a class="btn-negro w-button btn-r" href="#" onclick="return false;" tabindex="0">' . __("Out of Stock", "kusi") . '</a>';
					}
					echo '</div>';

					echo '</div>';
				}
				wp_reset_postdata();
			} else {
				echo 'No se encontraron productos.';
			}

			?>

		</div>
		<div class="desk-hidden">
			<div class="btns-cart">
				<a href="<?= $ruta ?>/products/" class="btn-trans btn-keep-buy">
					<?= __("Keep buying", "kusi") ?>
				</a>
				<a href="#" onclick="return false" class="btn-dark btn-chk-cart">
					<?= __("Checkout", "kusi") ?>
				</a>
			</div>
		</div>
>>>>>>> devJose
	</div>
</div>


<?php do_action('woocommerce_before_cart_collaterals'); ?>

<div class="cart-collaterals">
	<?php
	/**
	 * Cart collaterals hook.
	 *
	 * @hooked woocommerce_cross_sell_display
	 * @hooked woocommerce_cart_totals - 10
	 */
	// do_action( 'woocommerce_cart_collaterals' );
	?>
</div>

<?php do_action('woocommerce_after_cart'); ?>