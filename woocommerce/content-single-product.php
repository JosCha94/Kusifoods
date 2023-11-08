<?php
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

/**
 * The template for displaying product content in the single-product.php template
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-single-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.6.0
 */

defined('ABSPATH') || exit;

global $product;

/**
 * Hook: woocommerce_before_single_product.
 *
 * @hooked woocommerce_output_all_notices - 10
 */
do_action('woocommerce_before_single_product');  // MUESTRA ALERT Q SE AÑADIO PRODUCTO AL CARRITO

if (post_password_required()) {
	echo get_the_password_form(); // WPCS: XSS ok.
	return;
}
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class('', $product); ?>>
	<?php
	/**
	 * Hook: woocommerce_before_single_product_summary.
	 *
	 * @hooked woocommerce_show_product_sale_flash - 10
	 * @hooked woocommerce_show_product_images - 20
	 */
	// COMENTANDO ESTO NO SALE LA IMAGEN DE ARRIBA Y LA GALERIA DE IMAGENES
	//do_action('woocommerce_before_single_product_summary');
	?>
	<?php
	$id = get_the_ID();
	$color = get_field("color_principal", $id);
	?>
	<div class="parent-producto">
		<?php
		$product = new WC_product($id);
		$attachment_ids = $product->get_gallery_image_ids();
		$images = single_product_gallery($attachment_ids);
		?>

		<?php if (get_data('desktop_images', $images)) : ?>
			<div class="slider-productos-2 slider-productos-2-desktop">
				<?php

				foreach (get_data('desktop_images', $images, []) as $attachment_id) {
					// Display the image URL
					$Original_image_url = wp_get_attachment_url($attachment_id);
				?>
					<!-- <div class="slide-product" style="background: url(<?php echo $Original_image_url ?>)"> -->
					<picture class="slide-product">
						<?= wp_get_attachment_image($attachment_id, 'full') ?>
					</picture>
				<?php
				}
				?>

			</div>
		<?php endif ?>

		<?php if (get_data('mobile_images', $images)) : ?>
			<div class="slider-productos-2 slider-productos-2-mobile">
				<?php
				foreach (get_data('mobile_images', $images) as $attachment_id) {
				?>
					<picture class="slide-product">
						<?= wp_get_attachment_image($attachment_id, 'full') ?>
					</picture>
				<?php
				}
				?>

			</div>
		<?php endif ?>
		<!-- .............CARD PDT.............. -->
		<div class="summary entry-summary card-detail-product" style="background-color:<?php echo $color; ?> ">
			<?php
			/**
			 * Hook: woocommerce_single_product_summary.
			 *
			 * @hooked woocommerce_template_single_title - 5
			 * @hooked woocommerce_template_single_rating - 10
			 * @hooked woocommerce_template_single_price - 10
			 * @hooked woocommerce_template_single_excerpt - 20
			 * @hooked woocommerce_template_single_add_to_cart - 30
			 * @hooked woocommerce_template_single_meta - 40
			 * @hooked woocommerce_template_single_sharing - 50
			 * @hooked WC_Structured_Data::generate_product_data() - 60
			 */
			// do_action('woocommerce_single_product_summary');

			$pdts = wc_get_products(array(
				'limit' => -1,
			));

			$product_id = get_the_ID();
			$args = array(
				'post_type'      => 'product',
				'posts_per_page' => 1,
				'post_status'    => 'publish',
				'p'              => $product_id
			);

			$query = new WP_Query($args);

			if ($query->have_posts()) {
				while ($query->have_posts()) {
					$query->the_post();


					$product = wc_get_product(get_the_ID());

					// Acceder a los detalles del producto
					$product_name  = $product->get_name();
					$product_price = $product->get_price();
					$product_desrip  = $product->get_short_description();
					$product_link  = get_permalink();
					$product_categories = wp_get_post_terms(get_the_ID(), 'product_cat');


					echo '<h1 class=" p-titulo_producto color-beige-web product_title entry-title mrg-b-29">' . $product_name . '</h1>';
					echo '<div class="woocommerce-product-details__short-description justificar">
					<p>' . $product_desrip . '</p></div>';

					echo '<p class="price"><span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol">$</span>' . $product_price . '</bdi></span></p>';

					echo '<select class="combo-products">';
					foreach ($pdts as $producto) {
						$producto_name = $producto->get_name();
						$producto_url = $producto->get_permalink();

						echo '<option data-href="' . $producto_url . '"' . ($producto_name == $product_name ? ' selected' : '') . '>' . $producto_name . '</option>';
					}
					echo '</select>';

					echo '<form class="cart" action="' . $product_link . '" method="post" enctype="multipart/form-data">';

					// ------------------IPT NUMBER
					echo '<div class="div_cantidad_dad_pdt quantity" >';

					echo '<div class="div_cantidad_child_pdt mov-hidden ">';
					echo '<span class="p-parraf">' . __("Quantity", "kusi") . '</span>';
					echo '</div>';
					echo '<div class="divider_vertical mov-hidden "></div>';

					echo '<div class="div_cantidad_child2_pdt">';
					echo '<div class="div_cantidad_child2-1_pdt">';
					echo '	<button type="button" id="menos' . $product_id . '" name="btn_cantidad" class="btn_cantidad"><svg width="11" height="14" viewBox="0 0 11 14" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M10.1438 13.9157L0.714844 6.95786L10.1438 0L7.20797 5.96388L6.5 6.95786L7.20797 7.95184L10.1438 13.9157Z" fill="#262323"/>
  </svg>
  </button>';

					echo '<input type="number" id="quantity_' . $product_id . '" class="input-text qty text ipt_cantidad ipt_cantidad_pdt ptext-simple cero-padding" name="quantity"  value="1" min="1" max="999" step="1" readonly>';

					echo '	<button type="button" id="mas' . $product_id . '"  name="btn_cantidad" class="btn_cantidad"><svg width="10" height="14" viewBox="0 0 10 14" fill="none" xmlns="http://www.w3.org/2000/svg">
  <path d="M0.000732685 0.000286232L9.42969 6.95815L0.000731468 13.916L2.93657 7.95213L3.64453 6.95815L2.93657 5.96417L0.000732685 0.000286232Z" fill="#262323"/>
  </svg>
  </button>';
					echo '</div>';
					echo '</div>';
					echo '</div>';

					// echo '<button type="submit" name="add-to-cart" value="' . $product_id . '" class="single_add_to_cart_button button alt wp-element-button ajax_add_to_cart add_pdt">Add to cart</button>';
					// echo '<button type="submit" name="add-to-cart" value="' . $product_id . '" id="add-al-car' . $product_id . '">Add to cart2</button>';

					if ($product->get_stock_status() != 'outofstock') {
						echo '<button type="submit" name="add-to-cart" value="' . $product_id . '" class="single_add_to_cart_button button alt wp-element-button ajax_add_to_cart add_pdt">Add to cart</button>';
					} else {
						echo '
						<a class="single_add_to_cart_button w-button btn-r" href="#" onclick="return false;" tabindex="0">Out of Stock</a>';
					};
					echo '</form>';
					echo "<script>		

   							const iptCantidad" . $product_id . " = document.querySelector('#quantity_" . $product_id . "');
   							const menosBtn" . $product_id . " = document.querySelector('#menos" . $product_id . "');
   							const masBtn" . $product_id . " = document.querySelector('#mas" . $product_id . "');

    						menosBtn" . $product_id . ".addEventListener('click', () => {
    						    if (iptCantidad" . $product_id . ".value > 1) {
    						        iptCantidad" . $product_id . ".value--;
									}
    						});

						    masBtn" . $product_id . ".addEventListener('click', () => {
								if (iptCantidad" . $product_id . ".value < 999) {
						        iptCantidad" . $product_id . ".value++;
								}
						    });
						</script>";
					// ------------------
					echo '<div class="product_meta">';
					if (!empty($product_categories)) {
						foreach ($product_categories as $category) {
							$Categoria = $category->name;
							$category_url = get_term_link($category);
							echo '<span class="posted_in">' . __("Category", "kusi") . ': <a href="' . $category_url . '" rel="tag">' . $Categoria . '</a></span>';
							echo '<br>';
						}
						echo '<br>';
					}
					echo '</div>';
				}
			}

			// Restablecer la consulta original
			wp_reset_postdata();

			?>
		</div>
		<!-- ........................... -->
	</div>
	<?php
	/**
	 * Hook: woocommerce_after_single_product_summary.
	 *
	 * @hooked woocommerce_output_product_data_tabs - 10
	 * @hooked woocommerce_upsell_display - 15
	 * @hooked woocommerce_output_related_products - 20
	 */
	// do_action('woocommerce_after_single_product_summary');
	do_action('woocommerce_template_single_rating()');
	?>
</div>
<?php
$id = get_the_ID();
$titulo_caracteristicas = get_field("titulo_caracteristicas", $id);
$subtitulo_caracteristicas = get_field("subtitulo_caracteristicas", $id);
$color = get_field("color_principal", $id);
$ingredientes = get_field("detalle_ingredientes", $id);
$detalle_chef_tips = get_field("detalle_chef_tips", $id);
$detalle_presentaciones = get_field("detalle_presentaciones", $id);
$titulo_ingredientes = get_field("titulo_ingredientes", $id);
$titulo_chef_tips = get_field("titulo_chef_tips", $id);
$titulo_presentaciones = get_field("titulo_presentaciones", $id);
?>
<section class="enjoy-meals">
	<div class="container-lg">
		<div class="column-recipes">
			<?php if ($titulo_caracteristicas) : ?>
				<h2 class="color-negro w-645"><?= $titulo_caracteristicas; ?></h2>
			<?php endif; ?>
			<img class="tribal-recipes" src="<?= $ruta ?>/wp-content/uploads/2023/08/deco-bottom.webp" alt="adorno">
		</div>
		<p class="color-negro p-titulo_box mov-hidden"><?= $subtitulo_caracteristicas; ?></p>
		<div class="row-caract mrg-top-55">
			<?php if ($ingredientes) : ?>
				<div class="col-caract">
					<div class="parent-tit">
						<svg width="92" height="62" viewBox="0 0 92 62" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M31.3319 53.3525C33.9313 54.0357 70.0926 64.5902 77.7622 60.9765C85.3018 57.424 91.7716 53.4949 91.7716 53.4949L77.9762 44.1438C73.9072 42.9788 64.0007 35.3178 64.0007 35.3178L45.6181 17.4137L32.5227 7.29242L16.8338 13.9509L16.7137 14.301L5.86883 0.477406L0.138769 4.79179L13.3921 23.3514L14.1319 23.7367L10.9095 35.6757C10.9095 35.6757 28.9325 52.7218 31.3319 53.3525Z" fill="<?= $color; ?>" />
						</svg>
						<p class="p-titulo_box color-negro"><?= $titulo_ingredientes; ?></p>
					</div>
					<p class="p-parraf color-negro"><?= $ingredientes; ?></p>
				</div>
			<?php endif; ?>
			<?php if ($detalle_chef_tips) : ?>
				<div class="col-caract">
					<div class="parent-tit">
						<svg width="92" height="62" viewBox="0 0 92 62" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M31.3319 53.3525C33.9313 54.0357 70.0926 64.5902 77.7622 60.9765C85.3018 57.424 91.7716 53.4949 91.7716 53.4949L77.9762 44.1438C73.9072 42.9788 64.0007 35.3178 64.0007 35.3178L45.6181 17.4137L32.5227 7.29242L16.8338 13.9509L16.7137 14.301L5.86883 0.477406L0.138769 4.79179L13.3921 23.3514L14.1319 23.7367L10.9095 35.6757C10.9095 35.6757 28.9325 52.7218 31.3319 53.3525Z" fill="<?= $color; ?>" />
						</svg>
						<p class="p-titulo_box color-negro"><?= $titulo_chef_tips; ?></p>
					</div>
					<p class="p-parraf color-negro"><?= $detalle_chef_tips; ?></p>
				</div>
			<?php endif; ?>
			<?php if ($detalle_presentaciones) : ?>
				<div class="col-caract">
					<div class="parent-tit">
						<svg width="92" height="62" viewBox="0 0 92 62" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M31.3319 53.3525C33.9313 54.0357 70.0926 64.5902 77.7622 60.9765C85.3018 57.424 91.7716 53.4949 91.7716 53.4949L77.9762 44.1438C73.9072 42.9788 64.0007 35.3178 64.0007 35.3178L45.6181 17.4137L32.5227 7.29242L16.8338 13.9509L16.7137 14.301L5.86883 0.477406L0.138769 4.79179L13.3921 23.3514L14.1319 23.7367L10.9095 35.6757C10.9095 35.6757 28.9325 52.7218 31.3319 53.3525Z" fill="<?= $color; ?>" />
						</svg>
						<p class="p-titulo_box color-negro"><?= $titulo_presentaciones; ?></p>
					</div>
					<p class="p-parraf color-negro"><?= $detalle_presentaciones; ?></p>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php
$id = get_the_ID();
$titulo_slider = get_field('titulo_slider', $id);
$galeria_de_imagenes = get_field('galeria_de_imagenes', $id);
$ocultar = get_field('ocultar_slider', $id);
?>
<section class="best-premium" style="display:<?php echo ($ocultar == 1) ? 'none' : 'block'; ?>">
	<?php if ($titulo_slider) : ?>
		<h2 class="color-negro w-1281"><?= $titulo_slider; ?></h2>
	<?php endif; ?>

	<?php if (have_rows('galeria_de_imagenes')) : ?>
		<div class="galeria-de-img">
			<?php while (have_rows('galeria_de_imagenes')) : the_row();
				$image = get_sub_field('imagen');
			?>
				<div class="box-gallery" style="background: url(<?php echo to_webp_image($image['url']) ?>)">
				</div>
			<?php endwhile; ?>
		</div>
	<?php endif; ?>

	<div id="modal_review" class="modal">
		<div class="contenedor_insideModal">
			<div>
				<div class="header_modal">
					<?php
					$comments = get_comments(array(
						'post_id' => $product->get_id(),
						'status' => 'approve',
						'orderby' => 'comment_date_gmt',
						'order' => 'DESC'
					));

					$comentarios = 0;
					$one = 0;
					$two = 0;
					$three = 0;
					$four = 0;
					$five = 0;
					$star = 0;
					$max = 0;

					foreach ($comments as $comment) {
						$comentarios = $comentarios + 1;
						$calificacion = get_comment_meta($comment->comment_ID, 'rating', true);
						if ($calificacion == 5) {
							$five = $five + 1;
						} elseif ($calificacion == 4) {
							$four = $four + 1;
						} elseif ($calificacion == 3) {
							$three = $three + 1;
						} elseif ($calificacion == 2) {
							$two = $two + 1;
						} elseif ($calificacion == 1) {
							$one = $one + 1;
						}
					}
					$max = $five;
					$star = 5;
					if ($four > $max) {
						$max = $four;
						$star = 4;
					}
					if ($three > $max) {
						$max = $three;
						$star = 3;
					}
					if ($two > $max) {
						$max = $two;
						$star = 2;
					}
					if ($one > $max) {
						$max = $one;
						$star = 1;
					}

					?>

					<h2 class="title-coments"><?= __("All reviews", "kusi") ?></h2>
					<a href="#modal_review" rel="modal:close" class="cerrar_modal">&times;</a>
				</div>
				<div class="header_modal">
					<div class="caja_flex mrg-b-25">
						<?php
						echo '<div class="list-starts">';
						for ($i = 1; $i <= 5; $i++) {
							if ($star > 0) {
								echo '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#262323" />
								</svg>';
								$star = $star - 1;
							} else {
								echo '<svg width="16" height="16" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
									<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#CFC8C8" />
								  </svg>								  
								  ';
							}
						}
						echo '</div>';
						?>
						<span class="mrg-l-17 p-parraf color-negro"><?php echo $comentarios; ?> reviews</span>
					</div>

					<p class="mrg-l-17 p-parraf red"><?= __("*Indicates a required field", "kusi") ?></p>
				</div>
			</div>

			<div class="divider"></div>
			<span id="reply-title" class="comment-reply-title p-titulo_box"><?= __("Write a review", "kusi") ?></span>
			<form action="<?= $ruta ?>/wp-comments-post.php" method="post" id="commentform" class="comment-form" novalidate="">
				<div id="respond" class="comment-respond warp_modal">
					<div class="form_modal_div">
						<?php
						global $post;
						$id_producto = $post->ID;
						$query = new WP_Query(array(
							'post_type' => 'product',
							'posts_per_page' => 1,
							'post__in' => array($id_producto),
						));
						if ($query->have_posts()) {
							while ($query->have_posts()) {
								$query->the_post();
								$img_producto = get_the_post_thumbnail_url($id_producto, 'full');
						?>
								<img src="<?php echo to_webp_image(esc_url($img_producto)) ?>" alt="Imagen del producto" class="img_modal">
						<?php
							}
							wp_reset_postdata();
						}
						?>
						<!-- <div class="comment-form-rating mrg-t-20">
							<p class="stars">
								<label for="rating" class="p-parraf"><span class="required red">*</span>&nbsp;Score</label><br />
								<span class="star-rating">
									<input type="radio" id="radio5" name="rating" value="5" /><label for="radio5">★</label>
									<input type="radio" id="radio4" name="rating" value="4" /><label for="radio4">★</label>
									<input type="radio" id="radio3" name="rating" value="3" /><label for="radio3">★</label>
									<input type="radio" id="radio2" name="rating" value="2" /><label for="radio2">★</label>
									<input type="radio" id="radio1" name="rating" value="1" /><label for="radio1">★</label>
								</span>
							</p>
						</div>
						<p class="p-parraf red" style="display:none;" id="msj_stars"></p> -->
					</div>

					<div class="form_modal_div">
						<div>
							<div class="mrg-b-25 div_stars">
								<div class="comment-form-rating">
									<p class="stars">
										<label for="rating" class="p-parraf" style="margin-left:-6px"><span class="required red">*</span>&nbsp;Score</label><br />
										<span class="star-rating">
											<input type="radio" id="radio5" name="rating" value="5" /><label for="radio5">★</label>
											<input type="radio" id="radio4" name="rating" value="4" /><label for="radio4">★</label>
											<input type="radio" id="radio3" name="rating" value="3" /><label for="radio3">★</label>
											<input type="radio" id="radio2" name="rating" value="2" /><label for="radio2">★</label>
											<input type="radio" id="radio1" name="rating" value="1" /><label for="radio1">★</label>
										</span>
									</p>
									<p class="p-parraf red" style="display:none;" id="msj_stars"></p>
								</div>

							</div>
							<div>
								<div class="floating-label">
									<textarea id="comment" name="comment" cols="45" rows="8" required=""></textarea>
									<label for="comment" class="p-parraf"><span class="required red">*</span>&nbsp;<?= __("Review", "kusi") ?></label>
									<p class="p-parraf red" style="display:none;" id="msj_comment"></p>
								</div>

							</div>
							<div class="caja_flex">
								<div class="div_name">
									<div class="floating-label">
										<input id="author" name="author" type="text" value="" size="30" class="campoName" required="">
										<label for="author" class="p-parraf"><span class="required red">*</span>&nbsp;<?= __("Your Name", "kusi") ?></label>
										<p class="p-parraf red" style="display:none;" id="msj_author"></p>
									</div>
								</div>
								<div class="div_email">
									<div class="floating-label">
										<input id="email" name="email" type="text" value="" size="30" required="">
										<label for="email" class="p-parraf"><span class="required red">*</span>&nbsp;Email</label>
										<p class="p-parraf red" style="display:none;" id="msj_email"></p>
									</div>
								</div>
							</div>

							<div class="div_btn_send">
								<input type="hidden" name="comment_post_ID" value="<?php echo $id_producto ?>" id="comment_post_ID">
								<input type="hidden" name="comment_parent" id="comment_parent" value="0">
								<input name="submit" type="submit" id="submit" class="submit btn_send" value="Send">

							</div>
							<input type="hidden" id="_wp_unfiltered_html_comment_disabled" name="_wp_unfiltered_html_comment" value="c82f55258a">
							<script>
								(function() {
									if (window === window.parent) {
										document.getElementById('_wp_unfiltered_html_comment_disabled').name = '_wp_unfiltered_html_comment';
									}
								})();
							</script>
						</div>
					</div>
				</div>
			</form>
			<!-- -------------------------------- -->
			<div class="divider"></div>
			<!-- COMENTARIOS -->
			<div class="warp_modal-2">
				<?php
				$comments = get_comments(array(
					'post_id' => $product->get_id(),
					'status' => 'approve',
					'orderby' => 'comment_date_gmt',
					'order' => 'DESC'
				));
				foreach ($comments as $comment) {
					echo '<div class="card-comment comment_modal" >';
					$calificacion = get_comment_meta($comment->comment_ID, 'rating', true);

					$stars = 0;

					echo '<div class="list-starts mrg-40">';
					for ($i = 1; $i <= 5; $i++) {
						if ($calificacion > 0) {
							echo '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#262323" />
						</svg>';
							$calificacion = $calificacion - 1;
						} else {
							echo '<svg width="16" height="16" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
							<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#CFC8C8" />
						  </svg>
						  
						  ';
						}
					}
					echo '</div>';
					echo '<p class="p-parraf color-negro mrg-40 mov-mrg-b-30">' . get_comment_text($comment) . '</p>';
					echo '<p class="p-parraf color-negro">' . get_comment_author($comment) . ' - ' . get_comment_date('', $comment->comment_ID) . '</p>';
					echo '</div>';
				}
				?>
			</div>
		</div>
	</div>
	<!-- <div class="div-after_BP">
		<span class="p-parraf">#KUSIFOODS</span>
		<span class="p-parraf">@kusifoods</span>
	</div> -->
</section>

<section class="supermarkets supermarkets_pdt_detail">
	<div class="container-lg">
		<div class="column-recipes">
			<h2 class="color-negro p-titulo_producto"><?= __("Find us in all supermarkets", "kusi") ?></h2>
			<img class="tribal-recipes" src="<?= $ruta ?>/wp-content/uploads/2023/05/VECTOR-03.webp" alt="decoración">
		</div>
		<?php
		$slider_markets = get_field("lista", 5);
		?>
		<div class="slider-market">
			<?php if ($slider_markets) : ?>
				<?php foreach ($slider_markets as $item) : ?>
					<?php
					$item_image = $item["logo"];
					$item_direccion = $item["direccion"];
					$item_image_url = $item_image ? $item_image["url"] : null;
					?>
					<?php if ($item_image) : ?>
						<div class="card-maket">
							<img src="<?php echo to_webp_image($item_image['url']) ?>" alt="logo-spermarket">
							<p class="p-parraf color-negro mrg-top-26"><?php echo $item_direccion; ?></p>
						</div>
					<?php endif; ?>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>
</section>
<!-- <section class="banner-logo">
	<img src="<?= $ruta ?>/wp-content/uploads/2023/05/LOGO-KUSIFOODS.png" alt="">
</section> -->
<?php
$titulo_happy = get_field("titulo_happy");
$titulo_leave_a_comment = get_field("titulo_leave_a_comment");
$imagen_ = get_field('imagen_happy');

?>
<section class="our-customers" id="reviews">
	<div class="container-lg">
		<div class="column-recipes">
			<h2 class="color-negro"><?= $titulo_happy; ?></h2>
			<a class="mov-hidden btn-dark pdt-btn" href="#modal_review" rel="modal:open"><?= $titulo_leave_a_comment; ?></a>
		</div>
		<div class="column-review">
			<?php
			$comments = get_comments(array(
				'post_id' => $product->get_id(),
				'status' => 'approve',
				'orderby' => 'comment_date_gmt',
				'order' => 'DESC'
			));

			$comentarios = 0;
			$one = 0;
			$two = 0;
			$three = 0;
			$four = 0;
			$five = 0;
			$star = 0;
			$max = 0;

			foreach ($comments as $comment) {
				$comentarios = $comentarios + 1;
				$calificacion = get_comment_meta($comment->comment_ID, 'rating', true);
				if ($calificacion == 5) {
					$five = $five + 1;
				} elseif ($calificacion == 4) {
					$four = $four + 1;
				} elseif ($calificacion == 3) {
					$three = $three + 1;
				} elseif ($calificacion == 2) {
					$two = $two + 1;
				} elseif ($calificacion == 1) {
					$one = $one + 1;
				}
			}
			$max = $five;
			$star = 5;
			if ($four > $max) {
				$max = $four;
				$star = 4;
			}
			if ($three > $max) {
				$max = $three;
				$star = 3;
			}
			if ($two > $max) {
				$max = $two;
				$star = 2;
			}
			if ($one > $max) {
				$max = $one;
				$star = 1;
			}

			?>
			<?php
			echo '<div class="list-starts">';
			for ($i = 1; $i <= 5; $i++) {
				if ($star > 0) {
					echo '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#262323" />
								</svg>';
					$star = $star - 1;
				} else {
					echo '<svg width="16" height="16" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
									<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#CFC8C8" />
								  </svg>								  
								  ';
				}
			}
			echo '</div>';
			?>

			<p class="mrg-l-17 p-parraf color-negro"><?php echo $comentarios; ?> <?= __("reviews", "kusi") ?></p>
			<img class="desk-hidden" src="<?php echo to_webp_image($imagen_['url']) ?>" alt="Imagen happy customers">
			<a class="desk-hidden mov-d-flex btn-dark pdt-btn" href="#modal_review" rel="modal:open"><?= $titulo_leave_a_comment; ?></a>

		</div>
		<div class="column-comments">
			<img class="mov-hidden" src="<?php echo to_webp_image($imagen_['url']) ?>" alt="Imagen happy customers">
			<div class="list-comments">
				<?php
				$comments3 = get_comments(array(
					'post_id' => $product->get_id(),
					'status' => 'approve',
					'orderby' => 'comment_date_gmt',
					'order' => 'DESC',
					'number' => 3
				));
				foreach ($comments3 as $comment) {
					echo '<div class="card-comment" >';
					$calificacion = get_comment_meta($comment->comment_ID, 'rating', true);

					$stars = 0;

					echo '<div class="list-starts mrg-40">';
					for ($i = 1; $i <= 5; $i++) {
						if ($calificacion > 0) {
							echo '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#262323" />
						</svg>';
							$calificacion = $calificacion - 1;
						} else {
							echo '<svg width="16" height="16" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg">
							<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#CFC8C8" />
						  </svg>
						  
						  ';
						}
					}
					echo '</div>';
					echo '<p class="p-parraf color-negro mrg-40 mov-mrg-b-30">' . get_comment_text($comment) . '</p>';
					echo '<p class="p-parraf color-negro">' . get_comment_author($comment) . ' - ' . get_comment_date('', $comment->comment_ID) . '</p>';
					echo '</div>';
				}
				?>
			</div>
			<a href="#" onclick="return false" class="btn-see-more desk-hidden"><svg width="22" height="23" viewBox="0 0 22 23" fill="none" xmlns="http://www.w3.org/2000/svg">
					<g id="expand_circle_down">
						<mask id="mask0_305_2132" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="22" height="23">
							<rect id="Bounding box" y="0.946289" width="22" height="22" fill="#D9D9D9" />
						</mask>
						<g mask="url(#mask0_305_2132)">
							<path id="expand_circle_down_2" d="M10.9977 15.1543L15.1227 11.0293L13.8165 9.74596L10.9977 12.5647L8.17897 9.74596L6.87272 11.0293L10.9977 15.1543ZM10.9977 21.1126C9.72967 21.1126 8.538 20.8719 7.42272 20.3903C6.30744 19.9094 5.3373 19.2564 4.5123 18.4314C3.6873 17.6064 3.03433 16.6362 2.55339 15.521C2.07183 14.4057 1.83105 13.214 1.83105 11.946C1.83105 10.6779 2.07183 9.48624 2.55339 8.37096C3.03433 7.25569 3.6873 6.28555 4.5123 5.46055C5.3373 4.63555 6.30744 3.98227 7.42272 3.50071C8.538 3.01977 9.72967 2.7793 10.9977 2.7793C12.2658 2.7793 13.4574 3.01977 14.5727 3.50071C15.688 3.98227 16.6581 4.63555 17.4831 5.46055C18.3081 6.28555 18.9611 7.25569 19.4421 8.37096C19.9236 9.48624 20.1644 10.6779 20.1644 11.946C20.1644 13.214 19.9236 14.4057 19.4421 15.521C18.9611 16.6362 18.3081 17.6064 17.4831 18.4314C16.6581 19.2564 15.688 19.9094 14.5727 20.3903C13.4574 20.8719 12.2658 21.1126 10.9977 21.1126ZM10.9977 19.2793C13.0449 19.2793 14.779 18.5689 16.1998 17.148C17.6206 15.7272 18.3311 13.9932 18.3311 11.946C18.3311 9.89874 17.6206 8.16471 16.1998 6.74388C14.779 5.32305 13.0449 4.61263 10.9977 4.61263C8.9505 4.61263 7.21647 5.32305 5.79564 6.74388C4.3748 8.16471 3.66439 9.89874 3.66439 11.946C3.66439 13.9932 4.3748 15.7272 5.79564 17.148C7.21647 18.5689 8.9505 19.2793 10.9977 19.2793Z" fill="#262323" />
						</g>
					</g>
				</svg>
				<?= __("See More", "kusi") ?></a>
		</div>
</section>

<?php
$id = get_the_ID();
$color = get_field("color_principal", $id);
?>

<!-- Begind: More products section -->
<?php get_template_part('partials/more-products'); ?>
<!-- End: More products section -->

<?php do_action('woocommerce_after_single_product'); ?>