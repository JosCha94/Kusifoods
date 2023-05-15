<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.css" />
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
do_action('woocommerce_before_single_product');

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
		<div class="slider-productos-2">
			<?php
			$product = new WC_product($id);
			$attachment_ids = $product->get_gallery_image_ids();

			foreach ($attachment_ids as $attachment_id) {
				// Display the image URL
				$Original_image_url = wp_get_attachment_url($attachment_id);
			?>
				<div class="slide-product" style="background: url(<?php echo $Original_image_url ?>)">

				</div>
			<?php
			}
			?>

		</div>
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
			do_action('woocommerce_single_product_summary');
			?>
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
		<p class="color-negro p-titulo_box"><?= $subtitulo_caracteristicas; ?></p>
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
				<div style="display:flex; justify-content: space-between;">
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

					<h2>ALL REVIEWS</h2>
					<a href="#" rel="modal:close" style="text-decoration:none; color:#000;">&times;</a>
				</div>
				<div style="display:flex; justify-content: space-between;">
					<div style="display: flex;">
						<?php
						echo '<div class="list-starts mrg-40">';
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
						<span style="margin-left:5px;" class="mrg-l-17 p-parraf color-negro"><?php echo $comentarios; ?> reviews</span>
					</div>

					<p class="mrg-l-17 p-parraf" style="color:red;">*Indicates a required field</p>
				</div>
			</div>

			<div style="background:#000; padding:0.5px; width:100%;  margin-bottom: 25px;"></div>
			<span id="reply-title" class="comment-reply-title p-titulo_box">Write a review <small><a rel="nofollow" id="cancel-comment-reply-link" href="/WORDPRESS/peruvian_furikake/producto/torta-1/#respond" style="display:none;">Cancelar la respuesta</a></small></span>
			<form action="http://localhost/WORDPRESS/apros/wp-comments-post.php" method="post" id="commentform" class="comment-form" novalidate="">
				<div id="respond" class="comment-respond" style="display:flex; flex-wrap: wrap;">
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
						<div class="comment-form-rating" style="margin-top: 20px;">
							<p class="stars">
								<label for="rating"><span class="required" style="color:red;">*</span>&nbsp;Score</label><br />
								<span class="star-rating">
									<input type="radio" id="radio5" name="rating" value="5" /><label for="radio5">★</label>
									<input type="radio" id="radio4" name="rating" value="4" /><label for="radio4">★</label>
									<input type="radio" id="radio3" name="rating" value="3" /><label for="radio3">★</label>
									<input type="radio" id="radio2" name="rating" value="2" /><label for="radio2">★</label>
									<input type="radio" id="radio1" name="rating" value="1" /><label for="radio1">★</label>
								</span>
							</p>
						</div>
					</div>

					<div class="form_modal_div">
						<div>
							<div>
								<div class="floating-label">
									<textarea id="comment" name="comment" cols="45" rows="8" required=""></textarea>
									<label for="comment"><span class="required" style="color:red;">*</span>&nbsp;Review</label>

								</div>
							</div>
							<div style="display:flex;">
								<div style="padding:10px 10px 10px 0px">
									<div class="floating-label">
										<input id="author" name="author" type="text" value="" size="30" required="">
										<label for="author"><span class="required" style="color:red;">*</span>&nbsp;Your Name</label>
									</div>
								</div>
								<div style="padding:10px 0px 10px 10px">
									<div class="floating-label">
										<input id="email" name="email" type="email" value="" size="30" required="" style="width:230px;">
										<label for="email"><span class="required" style="color:red;">*</span>&nbsp;Email</label>
									</div>
								</div>
							</div>
							<!-- <p class="comment-form-cookies-consent"><input id="wp-comment-cookies-consent" name="wp-comment-cookies-consent" type="checkbox" value="yes"> <label for="wp-comment-cookies-consent">Guarda mi nombre, correo electrónico y web en este navegador para la próxima vez que comente.</label></p> -->

							<div style="display:flex; justify-content:end;">
								<input type="hidden" name="comment_post_ID" value="<?php echo $id_producto ?>" id="comment_post_ID">
								<input type="hidden" name="comment_parent" id="comment_parent" value="0">
								<input name="submit" type="submit" id="submit" class="submit" value="Send" style="background:#262323; color:#EAD2AA;">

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
			<div style="background:#000; padding:0.5px; width:100%; margin-top: 25px; margin-bottom: 25px;"></div>
			<!-- COMENTARIOS -->
			<div style="display:flex; flex-wrap: wrap;">
				<?php
				$comments = get_comments(array(
					'post_id' => $product->get_id(),
					'status' => 'approve',
					'orderby' => 'comment_date_gmt',
					'order' => 'DESC'
				));
				foreach ($comments as $comment) {
					echo '<div class="card-comment" style="margin-bottom: 30px; margin-left: 30px;">';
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
					echo '<p class="p-parraf color-negro mrg-40" mrg-40>' . get_comment_text($comment) . '</p>';
					echo '<p class="p-parraf color-negro">' . get_comment_author($comment) . ' - ' . get_comment_date('', $comment->comment_ID) . '</p>';
					echo '</div>';
				}
				?>
			</div>
		</div>
	</div>
</section>
<div style="display:flex; justify-content:end; background:#FAF5E5;">
	<a href="#modal_review" rel="modal:open"><button>Reviews</button></a>
</div>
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
<section class="our-customers">
	<div class="container-lg">
		<div class="column-recipes">
			<h2 class="color-negro"><?= $titulo_happy; ?></h2>
			<a class="btn-dark pdt-btn" href="<?php echo home_url(); ?>/recipes"><?= $titulo_leave_a_comment; ?></a>
		</div>
		<div class="column-review">
			<div class="list-starts">
				<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#262323" />
				</svg>
				<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#262323" />
				</svg>
				<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#262323" />
				</svg>
				<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#262323" />
				</svg>
				<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#262323" />
				</svg>
			</div>
			<p class="mrg-l-17 p-parraf color-negro">77 reviews</p>
		</div>
		<div class="column-comments">
			<img src="<? echo $imagen_['url']; ?>" alt="Imagen happy customers">
			<div class="list-comments">
				<div class="card-comment">
					<div class="list-starts mrg-40">
						<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#262323" />
						</svg>
						<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#262323" />
						</svg>
						<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#262323" />
						</svg>
						<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#262323" />
						</svg>
						<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#262323" />
						</svg>
					</div>
					<p class="p-parraf color-negro mrg-40" mrg-40>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua consectetur adipiscing elit, sed do eiusmod tempor incididunt.</p>
					<p class="p-parraf color-negro">Alice DeeJay - 00/00/2023</p>
				</div>
				<div class="card-comment">
					<div class="list-starts mrg-40">
						<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#262323" />
						</svg>
						<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#262323" />
						</svg>
						<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#262323" />
						</svg>
						<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#262323" />
						</svg>
						<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#262323" />
						</svg>
					</div>
					<p class="p-parraf color-negro mrg-40">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua consectetur adipiscing elit, sed do eiusmod tempor incididunt.</p>
					<p class="p-parraf color-negro">Alice DeeJay - 00/00/2023</p>
				</div>
				<div class="card-comment">
					<div class="list-starts mrg-40">
						<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#262323" />
						</svg>
						<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#262323" />
						</svg>
						<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#262323" />
						</svg>
						<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#262323" />
						</svg>
						<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M7.875 0.75L9.69918 6.36424H15.6023L10.8266 9.83403L12.6508 15.4483L7.875 11.9785L3.09924 15.4483L4.92342 9.83403L0.147666 6.36424H6.05082L7.875 0.75Z" fill="#262323" />
						</svg>
					</div>
					<p class="p-parraf color-negro mrg-40">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua consectetur adipiscing elit, sed do eiusmod tempor incididunt.</p>
					<p class="p-parraf color-negro">Alice DeeJay - 00/00/2023</p>
				</div>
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

	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-modal/0.9.1/jquery.modal.min.js"></script>

</section>
<?php do_action('woocommerce_after_single_product'); ?>