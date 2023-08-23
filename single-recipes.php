<?php

/**
 * The template for displaying single posts.
 *
 * @package GeneratePress
 */
get_header();
?>


<?php
$color = get_field("color_principal_receta");
$imagen_principal = get_field("imagen_principal");
$titulo = get_field("titulo");
$mensaje = get_field("mensaje");
$descripcion = get_field("descripcion");
?>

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

<section class="intro-recipes">
	<div class="container-lg d-flex d-space-b mov-flex-wrap">
		<div class="img-receta-p" style="background: url('<?php echo to_webp_image($imagen_principal['url']) ?>')">
			<svg class="position-b-down" width="191" height="171" viewBox="0 0 191 171" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path d="M134.009 139.616C128.456 141.935 51.4767 176.847 33.6112 169.509C16.0486 162.295 0.746264 153.886 0.746264 153.886L28.7137 127.154C37.3817 123.282 57.2165 101.703 57.2165 101.703L93.0523 52.3677L119.273 23.856L155.626 37.0187L155.983 37.8731L176.267 0.55264L190.039 10.1024L165.688 59.9081L164.158 61.049L174.404 90.3839C174.404 90.3839 139.136 137.475 134.009 139.616Z" fill="<?= $color; ?>" />
			</svg>

		</div>
		<div class="box-text-851 mov-w-100">
			<h1 class="title-extra"><?php the_title(); ?></h1>
			<p class="w-561 ptext-simple-2 color-negro mov-w-100 justificar"><?= $descripcion; ?></p>
		</div>
	</div>
</section>
<section class="message-text">
	<img src="<?= to_webp_image($ruta.'/wp-content/uploads/2023/05/Group-101-1.png')?>" alt="adorno">
	<div class="container-lg">
		<p class="ptext-simple-3 color-negro w-1140 mov-w-100"><?= $mensaje; ?></p>
	</div>
</section>
<?php
$titulo_2 = get_field("titulo_2");
$subtitulo_2 = get_field("subtitulo_2");
$titulo_ingredientes = get_field("titulo_ingredientes");
$ingredientes = get_field("ingredientes");
$imagen_ingredientes = get_field("imagen_ingredientes");

?>
<section class="enjoy-meals-2">
	<div class="container-lg d-flex d-space-b mov-flex-wrap">
		<div class="w-645 mov-w-100 mov-mrg-b-62">
			<h2 class="color-negro"><?= $titulo_2; ?></h2>
			<p class="color-negro ptext-simple-4"><?= $subtitulo_2; ?></p>
			<p class="color-negro ptitle-simple-4"><?= $titulo_ingredientes; ?></p>
			<div class="color-negro ptitle-simple-5"><?= $ingredientes; ?></div>
		</div>
		<div class="img-enjoy-meals" style="background: url('<?php echo to_webp_image($imagen_ingredientes['url']) ?>')">
			<svg class="position-b-down-1" width="190" height="171" viewBox="0 0 190 171" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path d="M56.2406 139.616C61.794 141.935 138.773 176.847 156.639 169.509C174.201 162.295 189.504 153.886 189.504 153.886L161.536 127.154C152.868 123.282 133.034 101.703 133.034 101.703L97.1977 52.3677L70.9767 23.856L34.624 37.0187L34.2671 37.8731L13.9831 0.55264L0.21107 10.1024L24.5619 59.9081L26.0921 61.049L15.8463 90.3839C15.8463 90.3839 51.1144 137.475 56.2406 139.616Z" fill="<?= $color; ?>" />
			</svg>

		</div>
	</div>
</section>
<?php
$lista_de_pasos = get_field('lista_de_pasos');
$color = get_field("color_principal_receta");
?>
<section class="steps">

	<div class="container-lg_2">
		<h2 class="color-negro"><?= __("Steps","kusi")?>.</h2>
		<?php if (have_rows('lista_de_pasos')) : ?>
			<div class="slider-steps">
				<?php while (have_rows('lista_de_pasos')) : the_row();
					$image = get_sub_field('imagen');
					$titulo = get_sub_field('titulo');
					$descripcion = get_sub_field('descripcion');
				?>
					<div class="card-step d-flex d-flex-space-b mov-flex-wrap">
						<div class="img-step" style="background: url('<?php echo to_webp_image($image['url']) ?>')"></div>
						<div class="text-step">
							<div class="parent-tit">
								<svg width="92" height="62" viewBox="0 0 92 62" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M31.3319 53.3525C33.9313 54.0357 70.0926 64.5902 77.7622 60.9765C85.3018 57.424 91.7716 53.4949 91.7716 53.4949L77.9762 44.1438C73.9072 42.9788 64.0007 35.3178 64.0007 35.3178L45.6181 17.4137L32.5227 7.29242L16.8338 13.9509L16.7137 14.301L5.86883 0.477406L0.138769 4.79179L13.3921 23.3514L14.1319 23.7367L10.9095 35.6757C10.9095 35.6757 28.9325 52.7218 31.3319 53.3525Z" fill="<?= $color; ?>"></path>
								</svg>
								<p class="p-titulo_box color-negro"><?= $titulo; ?></p>
							</div>
							<div class="p-parraf-2 color-negro"><?= $descripcion; ?></div>
						</div>
					</div>
				<?php endwhile; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php
$lista_de_pasos = get_field('lista_de_pasos');
$color = get_field("color_principal_receta");
$imagen_relacionada = get_field('imagen_relacionada');
?>


<?php
$featured_posts = get_field('select_related_product');
if ($featured_posts) :
	$featured_post = $featured_posts[0];

	$product = new WC_Product($featured_post);
	$product_ = wc_get_product($featured_post);
	$status = $product->get_stock_status();
	$color_principal = get_field('color_principal', $product->id);
	$imagen_relacionada = get_field('imagen_relacionada');
	$image_url = $imagen_relacionada ? $imagen_relacionada['url'] : 'null';
	$size = 'large';
?>
	<section class="best-sellers-2" style="background:#EAD2AA !important;">
		<div class="container-lg d-flex d-flex-space-b mov-flex-wrap">
			<div class="img-presentation mov-hidden" style="background: url('<?php echo to_webp_image($image_url) ?>')"></div>
			<!--<?php echo wp_get_attachment_url( $imagen_relacionada, $size ); ?> -->

			<div class="part-presentation mov-flex-wrap">
				<div class="w-415 mov-w-100 bt-best">
					<h2 class="colo-negro"><?= __("Best Sellers","kusi")?></h2>
					<svg class="mrg-b-152 mov-mrg-b-26" width="109" height="30" viewBox="0 0 109 30" fill="none" xmlns="http://www.w3.org/2000/svg">
						<rect x="0.5" y="0.5" width="108" height="29" rx="14.5" stroke="#262323" />
						<path d="M24.5 9L25.9593 13.4914L30.6819 13.4914L26.8613 16.2672L28.3206 20.7586L24.5 17.9828L20.6794 20.7586L22.1387 16.2672L18.3181 13.4914H23.0407L24.5 9Z" fill="#262323" />
						<path d="M39.5 9L40.9593 13.4914L45.6819 13.4914L41.8613 16.2672L43.3206 20.7586L39.5 17.9828L35.6794 20.7586L37.1387 16.2672L33.3181 13.4914H38.0407L39.5 9Z" fill="#262323" />
						<path d="M54.5 9L55.9593 13.4914L60.6819 13.4914L56.8613 16.2672L58.3206 20.7586L54.5 17.9828L50.6794 20.7586L52.1387 16.2672L48.3181 13.4914H53.0407L54.5 9Z" fill="#262323" />
						<path d="M69.5 9L70.9593 13.4914L75.6819 13.4914L71.8613 16.2672L73.3206 20.7586L69.5 17.9828L65.6794 20.7586L67.1387 16.2672L63.3181 13.4914H68.0407L69.5 9Z" fill="#262323" />
						<path d="M84.5 9L85.9593 13.4914L90.6819 13.4914L86.8613 16.2672L88.3206 20.7586L84.5 17.9828L80.6794 20.7586L82.1387 16.2672L78.3181 13.4914H83.0407L84.5 9Z" fill="#262323" />
					</svg>
					<div class="img-presentation desk-hidden" style="background: url('<?php echo to_webp_image(wp_get_attachment_url( $imagen_relacionada, $size )) ?>')"></div>
					<div class="w-322 mov-w-100 flex-row">

						<!--	<img class="img-more-products mrg-b-39" src="<?php echo $image[0]; ?>">-->
						<div class="w-50 desk-hidden">
							<div class="flex-center">
								<?php $imgBest = get_field("img_best_sellers", $product->id); ?>
								<a href="<?= get_permalink($product->id) ?>">
									<img class="img-product mrg-b-39" src="<?= to_webp_image($imgBest['url']) ?>" alt="<?= $imgBest['title']; ?>">
								</a>
							</div>
						</div>
						<div class="w-50 desk-hidden">

							<a class="btn-trans w-button btn-r mt-70" href="<?php the_permalink($product->id); ?>">See detail</a>
							<div id="row-cart-response">								
								<?php if ($status != 'outofstock') : ?>
									<a href="<?php echo esc_url($product_->add_to_cart_url()); ?>" data-quantity="1" data-product_id="<?php echo $product->get_id(); ?>" data-product_sku="<?php echo $product->get_sku(); ?>" rel="nofollow" class="button wp-element-button product_type_simple add_to_cart_button ajax_add_to_cart mt-10">
										<?php echo "Add to cart"; ?>
									</a>
								<?php else : ?>
									<a class="btn-negro w-button btn-r mt-10" href="#" onclick="return false;" tabindex="0"><?= __("Out of Stock","kusi")?></a>
								<?php endif ?>
							</div>
						</div>
					</div>
					<p class="p-titulo_box mrg-b-21"><?php echo get_the_title($product->id) ?> </p>
					<p class="p-parraf mrg-b-37 justificar"><?php echo $product->description ?></p>
					<p class="p-titulo_box mov-hidden"><?php echo $product->get_price_html(); ?></p>
					<div class="d-flex mrg-b-35 mov-hidden">
						<a class="btn-trans w-button btn-r" href="<?php the_permalink($product->id); ?>"><?= __("See detail","kusi")?></a>
						<?php if ($status != 'outofstock') : ?>
							<div id="row-cart-response">
								<a href="<?php echo esc_url($product_->add_to_cart_url()); ?>" data-quantity="1" data-product_id="<?php echo $product->get_id(); ?>" data-product_sku="<?php echo $product->get_sku(); ?>" rel="nofollow" class="button wp-element-button product_type_simple add_to_cart_button ajax_add_to_cart">
									<?php echo "Add to cart"; ?>
								</a>
							</div>
						<?php else : ?>
							<a class="btn-negro w-button btn-r" href="#" onclick="return false;" tabindex="0"><?= __("Out of Stock","kusi")?></a>
						<?php endif ?>

					</div>
				</div>
				<div class="w-322 mov-w-100 mov-hidden ml-best">

					<a href="<?= get_permalink($product->id) ?>">
						<img class="mrg-b-39" src="<?= to_webp_image($imgBest['url']) ?>" alt="<?= $imgBest['title']; ?>">
					</a>
					
					<!-- <?php $image = wp_get_attachment_image_src(get_post_thumbnail_id($product->id), 'single-post-thumbnail'); ?>
					<img class="img-more-products mrg-b-39" src="<?php echo $image[0]; ?>"> -->
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>


<section class="recipes pdg-top-55">
	<div class="container-lg">
		<div class="column-recipes">
			<h2 class="color-negro"><?= __("More recipes","kusi")?></h2>
			<a class="btn-dark large-bottom-dark btn-desk mov-hidden" href="<?= $ruta ?>/recipes"><?= __("Read more","kusi")?></a>
		</div>
		<?php
		$id = get_the_ID();
		$args_posts = array(
			'post_type' => 'recipes',
			'posts_per_page' => 4,
			'post_status' => 'publish',
			'post__not_in' => array($id),
			'order' => 'desc',
			'suppress_filters' => 0,
            'lang' => apply_filters('wpml_current_language', NULL)
		);

		$posts = get_posts($args_posts);
		?>
		<div class="container-recetas">
			<?php foreach ($posts as $item) : ?>
				<?php
				$item_id = $item->ID;
				$item_title = $item->post_title;
				$item_image_id = get_post_thumbnail_id($item_id);
				$item_url = get_permalink($item_id);
				$attachment_image = wp_get_attachment_url(get_post_thumbnail_id($item_id));
				$image = get_field("imagen_principal", $item_id);
				$chef = get_field("nombre_chef", $item_id);

				?>
				<a class="link-receta" href="<?= $item_url; ?>">
					<div class="card-receta">
						<div class="img-box-receta" style="background: url( <?php echo to_webp_image($image['url']) ?>);"></div>
						<div class="card-receta-text">
							<?php if ($item_title) : ?>
								<p class="p-titulo_box color-negro mrg-top-18"><?= $item_title; ?></p>
								<p class="p-parraf color-negro mrg-top-13"><?= $chef; ?></p>
							<?php endif; ?>
						</div>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
		<a class="btn-dark pdt-btn desk-hidden mov-d-flex" href="<?= $ruta ?>/recipes"><?= __("Read more","kusi")?></a>
	</div>
</section>

<!--
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> <?php generate_do_microdata('article'); ?>>
	<div class="inside-article claseeeee">
		<?php
		/**
		 * generate_before_content hook.
		 *
		 * @since 0.1
		 *
		 * @hooked generate_featured_page_header_inside_single - 10
		 */
		do_action('generate_before_content');

		if (generate_show_entry_header()) :
		?>
			<header <?php generate_do_attr('entry-header'); ?>>
				<?php
				/**
				 * generate_before_entry_title hook.
				 *
				 * @since 0.1
				 */
				do_action('generate_before_entry_title');

				if (generate_show_title()) {
					$params = generate_get_the_title_parameters();

					the_title($params['before'], $params['after']);
				}

				/**
				 * generate_after_entry_title hook.
				 *
				 * @since 0.1
				 *
				 * @hooked generate_post_meta - 10
				 */
				do_action('generate_after_entry_title');
				?>
			</header>
			<?php
		endif;

		/**
		 * generate_after_entry_header hook.
		 *
		 * @since 0.1
		 *
		 * @hooked generate_post_image - 10
		 */
		do_action('generate_after_entry_header');

		$itemprop = '';

		if ('microdata' === generate_get_schema_type()) {
			$itemprop = ' itemprop="text"';
		}
			?>

		<div class="entry-content"<?php echo $itemprop; // phpcs:ignore -- No escaping needed. 
									?>>
			<?php
			the_content();

			wp_link_pages(
				array(
					'before' => '<div class="page-links">' . __('Pages:', 'generatepress'),
					'after'  => '</div>',
				)
			);
			?>
		</div>

		<?php
		/**
		 * generate_after_entry_content hook.
		 *
		 * @since 0.1
		 *
		 * @hooked generate_footer_meta - 10
		 */
		do_action('generate_after_entry_content');

		/**
		 * generate_after_content hook.
		 *
		 * @since 0.1
		 */
		do_action('generate_after_content');
		?>
	</div>
</article>
		-->
<?php
get_footer();
?>