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

			// echo $product_id;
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
					echo '<p class="price"><span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol">$</span>' . $product_price . '</bdi></span></p>';

					echo '<div class="woocommerce-product-details__short-description">
					<p>' . $product_desrip . '</p></div>';

					echo '<select class="combo-products">
					<option data-href="http://localhost/WORDPRESS/apros/product/yellow-chili-hot-sauce/">Yellow Chili Hot Sauce</option>
					<option data-href="http://localhost/WORDPRESS/apros/product/limo-chili-hot-sauce/">Limo Chili Hot Sauce</option>
					<option data-href="http://localhost/WORDPRESS/apros/product/peruvian-marinade/">Peruvian Marinade</option>
					<option data-href="http://localhost/WORDPRESS/apros/product/peruvian-bbq-rub/">Peruvian BBQ Rub</option>
					<option data-href="http://localhost/WORDPRESS/apros/product/peruvian-furikake/">Peruvian Furikake</option>
				</select>';

					echo '<form class="cart" action="' . $product_link . '" method="post" enctype="multipart/form-data">

					<div class="quantity">
						<label class="screen-reader-text" for="quantity_64828fc54a924">' . $product_name . '</label>
						<input type="number" id="quantity_64828fc54a924" class="input-text qty text" name="quantity" value="1" title="Qty" size="4" min="1" max="" step="1" placeholder="" inputmode="numeric" autocomplete="off">
					</div>

					<button type="submit" name="add-to-cart" value="' . $product_id . '" class="single_add_to_cart_button button alt wp-element-button">Add to cart</button>

				</form>';

					echo '<div class="product_meta">';

					if (!empty($product_categories)) {
						foreach ($product_categories as $category) {
							$Categoria = $category->name . ', ';
							$category_url = get_term_link($category);
							echo '<span class="posted_in">Category: <a href="' . $category_url . '" rel="tag">' . $Categoria . '</a></span>';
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
			<!-- <div class="summary entry-summary card-detail-product" style="background-color:#edab35 "> -->
			<!-- <h1 class=" p-titulo_producto color-beige-web product_title entry-title mrg-b-29"><?php $product_name ?></h1> -->
			<!-- <div class="woocommerce-product-rating">
				<div class="star-rating" role="img" aria-label="Rated 3.00 out of 5"><span style="width:60%">Rated <strong class="rating">3.00</strong> out of 5 based on <span class="rating">4</span> customer ratings</span></div> <a href="#reviews" class="woocommerce-review-link" rel="nofollow">(<span class="count">4</span> customer reviews)</a>
			</div> -->

			<!-- <p class="price"><span class="woocommerce-Price-amount amount"><bdi><span class="woocommerce-Price-currencySymbol">$</span><?php $product_price ?></bdi></span></p> -->
			<!-- <div class="woocommerce-product-details__short-description">
					<p>Like magic powders just drop it in your pokes, rice dishes, mashed potatoes, cooked vegetables, salads, any meat, and the list goes on. You will get an amazing flavor boost.</p>
				</div> -->

			<!-- <select class="combo-products">
					<option data-href="http://localhost/WORDPRESS/apros/product/yellow-chili-hot-sauce/">Yellow Chili Hot Sauce</option>
					<option data-href="http://localhost/WORDPRESS/apros/product/limo-chili-hot-sauce/">Limo Chili Hot Sauce</option>
					<option data-href="http://localhost/WORDPRESS/apros/product/peruvian-marinade/">Peruvian Marinade</option>
					<option data-href="http://localhost/WORDPRESS/apros/product/peruvian-bbq-rub/">Peruvian BBQ Rub</option>
					<option data-href="http://localhost/WORDPRESS/apros/product/peruvian-furikake/">Peruvian Furikake</option>
				</select> -->
			<!-- <form class="cart" action="http://localhost/WORDPRESS/apros/product/yellow-chili-hot-sauce/" method="post" enctype="multipart/form-data">

					<div class="quantity">
						<label class="screen-reader-text" for="quantity_64828fc54a924">Yellow Chili Hot Sauce quantity</label>
						<input type="number" id="quantity_64828fc54a924" class="input-text qty text" name="quantity" value="1" title="Qty" size="4" min="1" max="" step="1" placeholder="" inputmode="numeric" autocomplete="off">
					</div>

					<button type="submit" name="add-to-cart" value="173" class="single_add_to_cart_button button alt wp-element-button">Add to cart</button>

				</form> -->


			<!-- <div class="product_meta">



					<span class="posted_in">Category: <a href="http://localhost/WORDPRESS/apros/product-category/sauces/" rel="tag">Sauces</a></span>


				</div> -->

			<!-- </div> -->
		</div>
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
			<img class="tribal-recipes" src="<?php echo home_url(); ?>/wp-content/uploads/2023/05/VECTOR-03.png" alt="">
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
?>
<section class="best-premium">
	<?php if ($titulo_slider) : ?>
		<h2 class="color-negro w-1281"><?= $titulo_slider; ?></h2>
	<?php endif; ?>

	<?php if (have_rows('galeria_de_imagenes')) : ?>
		<div class="galeria-de-img">
			<?php while (have_rows('galeria_de_imagenes')) : the_row();
				$image = get_sub_field('imagen');
			?>
				<div class="box-gallery" style="background: url(<?php echo $image['url']; ?>)">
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

					<h2 class="title-coments">All reviews</h2>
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

					<p class="mrg-l-17 p-parraf red">*Indicates a required field</p>
				</div>
			</div>

			<div class="divider"></div>
			<span id="reply-title" class="comment-reply-title p-titulo_box">Write a review</span>
			<form action="<?php echo home_url(); ?>/wp-comments-post.php" method="post" id="commentform" class="comment-form" novalidate="">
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
								<img src="<?php echo esc_url($img_producto); ?>" alt="Imagen del producto" class="img_modal">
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
									<label for="comment" class="p-parraf"><span class="required red">*</span>&nbsp;Review</label>
									<p class="p-parraf red" style="display:none;" id="msj_comment"></p>
								</div>

							</div>
							<div class="caja_flex">
								<div class="div_name">
									<div class="floating-label">
										<input id="author" name="author" type="text" value="" size="30" required="">
										<label for="author" class="p-parraf"><span class="required red">*</span>&nbsp;Your Name</label>
										<p class="p-parraf red" style="display:none;" id="msj_author"></p>
									</div>
								</div>
								<div class="div_email">
									<div class="floating-label">
										<input id="email" name="email" type="email" value="" size="30" required="">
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
</section>

<section class="supermarkets">
	<div class="container-lg">
		<div class="column-recipes">
			<h2 class="color-negro p-titulo_producto">Find us in all supermarkets</h2>
			<img class="tribal-recipes" src="<?php echo home_url(); ?>/wp-content/uploads/2023/05/VECTOR-03.png" alt="">
		</div>
		<?php
		$slider_markets = get_field("lista", 5);
		?>
		<div class="slider-market">
			<?php foreach ($slider_markets as $item) : ?>
				<?php
				$item_image = $item["logo"];
				$item_direccion = $item["direccion"];
				$item_image_url = $item_image ? $item_image["url"] : null;
				?>
				<?php if ($item_image) : ?>
					<div class="card-maket">
						<img src="<?php echo $item_image['url'] ?>" alt="">
						<p class="p-parraf color-negro mrg-top-26"><?php echo $item_direccion; ?></p>
					</div>
				<?php endif; ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<section class="banner-logo">
	<img src="<?php echo home_url(); ?>/wp-content/uploads/2023/05/LOGO-KUSIFOODS.png" alt="">
</section>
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

			<p class="mrg-l-17 p-parraf color-negro"><?php echo $comentarios; ?> reviews</p>
			<img class="desk-hidden" src="<? echo $imagen_['url']; ?>" alt="Imagen happy customers">
			<a class="desk-hidden mov-d-flex btn-dark pdt-btn" href="#modal_review" rel="modal:open"><?= $titulo_leave_a_comment; ?></a>

		</div>
		<div class="column-comments">
			<img class="mov-hidden" src="<? echo $imagen_['url']; ?>" alt="Imagen happy customers">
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
		</div>
</section>

<?php
$id = get_the_ID();
$color = get_field("color_principal", $id);
?>
<section class="more-products" style="background-color:<?php echo $color; ?>">
	<div class="container-lg">
		<h2 class="color-beige">More Products</h2>
		<div class="row-more-products">
			<?php
			$args = array(
				'post_type' => 'product',
				'posts_per_page' => 10,
			);
			$loop = new WP_Query($args);
			if ($loop->have_posts()) {
				while ($loop->have_posts()) : $loop->the_post();
					global $product;
			?>
					<div class="card-more-products">

						<?php $image = wp_get_attachment_image_src(get_post_thumbnail_id($product->ID), 'single-post-thumbnail'); ?>

						<img class="img-more-products" src="<?php echo $image[0]; ?>" data-id="<?php echo $loop->post->ID; ?>">
						<div class="part-desc">
							<p class="title_more mrg-b-13"><?php echo get_the_title() ?></p>
							<p class="price_more mrg-b-30"><?php echo $product->get_price_html(); ?></p>
							<?php woocommerce_template_loop_add_to_cart($loop->post, $product); ?>
						</div>
					</div>
			<?php
				endwhile;
			} else {
				echo __('No products found');
			}
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
<?php do_action('woocommerce_after_single_product'); ?>