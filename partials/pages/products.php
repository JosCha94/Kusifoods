<?php
$subtitulo = get_field("subtitulo");
$texto_color_1 = get_field("texto_color_1");
$texto_color_2 = get_field("texto_color_2");
$texto_color_3 = get_field("texto_color_3");
$texto_color_4 = get_field("texto_color_4");
$texto_color_5 = get_field("texto_color_5");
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
<section class="intro-products is-not-navbar-transparent">
    <p class="p-titulo_box color-negro"><?= $subtitulo; ?></p>
    <img class="img-intro-1 mov-hidden" src="<?= get_public_asset('/img/products/banner-deco-left.svg') ?>" alt="Banner deco left">
    <img class="img-intro-2 mov-hidden" src="<?= get_public_asset('/img/products/banner-deco-right.svg') ?>" alt="Banner deco right">
    <p class="text-color titulo-colors">
        <span class="color-1"><?= $texto_color_1; ?></span>
        <span class="color-2"><?= $texto_color_2; ?></span>
        <span class="color-3"><?= $texto_color_3; ?></span>
        <span class="color-4"><?= $texto_color_4; ?></span>
        <span class="color-5"><?= $texto_color_5; ?></span>
    </p>
    <a class="scroll-down" href="#lista-categorias">
        <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12.0833 16.3125L17.5208 10.875L15.799 9.18333L12.0833 12.899L8.36771 9.18333L6.64583 10.875L12.0833 16.3125ZM12.0833 24.1667C10.4118 24.1667 8.84097 23.8493 7.37083 23.2145C5.9007 22.5805 4.62188 21.7198 3.53438 20.6323C2.44688 19.5448 1.58614 18.266 0.952167 16.7958C0.317389 15.3257 0 13.7549 0 12.0833C0 10.4118 0.317389 8.84097 0.952167 7.37083C1.58614 5.9007 2.44688 4.62188 3.53438 3.53438C4.62188 2.44688 5.9007 1.58574 7.37083 0.950958C8.84097 0.316986 10.4118 0 12.0833 0C13.7549 0 15.3257 0.316986 16.7958 0.950958C18.266 1.58574 19.5448 2.44688 20.6323 3.53438C21.7198 4.62188 22.5805 5.9007 23.2145 7.37083C23.8493 8.84097 24.1667 10.4118 24.1667 12.0833C24.1667 13.7549 23.8493 15.3257 23.2145 16.7958C22.5805 18.266 21.7198 19.5448 20.6323 20.6323C19.5448 21.7198 18.266 22.5805 16.7958 23.2145C15.3257 23.8493 13.7549 24.1667 12.0833 24.1667ZM12.0833 21.75C14.7819 21.75 17.0677 20.8135 18.9406 18.9406C20.8135 17.0677 21.75 14.7819 21.75 12.0833C21.75 9.38472 20.8135 7.09896 18.9406 5.22604C17.0677 3.35313 14.7819 2.41667 12.0833 2.41667C9.38472 2.41667 7.09896 3.35313 5.22604 5.22604C3.35313 7.09896 2.41667 9.38472 2.41667 12.0833C2.41667 14.7819 3.35313 17.0677 5.22604 18.9406C7.09896 20.8135 9.38472 21.75 12.0833 21.75Z" fill="#262323" />
        </svg>
    </a>
    <img class="desk-hidden" src="<?php echo to_webp_image($ruta.'/wp-content/uploads/2023/05/Group-63-1.png')?>" alt="adorno">
</section>

<section class="list-cat" id="lista-categorias">
    <img class="img-listcat-1 mov-hidden" src="<?= get_public_asset('/img/products/categories-deco-bottom.svg') ?>" alt="decoracion categories">
    <img class="img-listcat-2 mov-hidden" src="<?= get_public_asset('/img/products/categories-deco-bottom.svg') ?>" alt="decoracion categories">

    <?php
    $categories = get_terms(array(
        'taxonomy' => 'product_cat', // Taxonomía de las categorías de productos
        // 'hide_empty' => false, // Mostrar categorías incluso si no tienen productos asociados
    ));
    $categorias = wp_list_pluck($categories, 'name');
    $total = count($categorias);
    $cuenta = 0;
    ?>

    <?php foreach ($categorias as $category) { ?>
        <h2 class="color-negro text-center mov-mrg-b-45"><?= $category ?></h2>
        <div class="container-list-cat">
            <?php
            $cuenta++;
            $args = array(
                'post_type' => 'product',
                'product_cat' =>  $category,
                'posts_per_page' => -1,
                'suppress_filters' => 0,
                'lang' => apply_filters('wpml_current_language', NULL)
            );
            $loop = new WP_Query($args);
            if ($loop->have_posts()) {
                while ($loop->have_posts()) : $loop->the_post();
                    global $product;
            ?>
                    <div class="card-list-cat">
                        <a class="img-container" href="<?php echo get_permalink($loop->post->ID) ?>">
                            <?= get_image(
                                get_post_thumbnail_id($product->ID),
                                'single-post-thumbnail',
                                [
                                    'class' => 'img-more-products product-image mrg-b-39 pdt',
                                    'data-id' => $loop->post->ID,
                                    'alt' => get_the_title($loop->post->ID)
                                ]
                            ) ?>
                        </a>
                        <a href="<?php echo get_permalink($loop->post->ID) ?>">
                            <p class="color-negro p-parraf_pdts mrg-b-44 pdt"><?php echo get_the_title() ?> - <?php echo $product->get_price_html(); ?></p>
                        </a>
                        <div class="col-links-prod d-flex">
                            <a class="btn-trans w-button btn-r" href="<?php echo get_permalink($loop->post->ID) ?>" tabindex="0"><?= __("See detail", "kusi") ?></a>
                            <?php if ($product->get_stock_status() != 'outofstock') {
                                woocommerce_template_loop_add_to_cart($loop->post, $product);
                            } else {
                            ?>
                                <a class="btn-negro w-button btn-r" href="#" onclick="return false;" tabindex="0"><?= __("Out of Stock", "kusi") ?></a>
                            <?php
                            }; ?>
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
        <?php if ($cuenta != $total) { ?>
            <div class="line-hr"></div>
        <?php } ?>
    <?php } ?>

    <img class="desk-hidden" src="<?php echo to_webp_image($ruta.'/wp-content/uploads/2023/05/Group-63-1.png')?>" alt="decoracion">

</section>
<?php
$imagen_de_fondo = get_field("imagen_de_fondo");
$texto = get_field("texto");
$texto_movil = get_field("texto_movil");
?>
<section class="banner-products" style="background: url(<?php echo to_webp_image($imagen_de_fondo['url']) ?>)">
    <h2 class="color-beige w-1720 mov-hidden"><?= $texto; ?></h2>
    <h2 class="color-beige w-1720 desk-hidden"><?= $texto_movil; ?></h2>
</section>
<section class="recipes pdg-top-55">
    <div class="container-lg">
        <div class="column-recipes">
            <h2 class="color-negro"><?= __("Recipes", "kusi") ?></h2>
            <a class="btn-dark pdt-btn mov-hidden w-button" href="<?php echo home_url(); ?>/recipes"><?= __("Read more", "kusi") ?></a>
        </div>
        <?php
        $args_posts = array(
            'post_type' => 'recipes',
            'posts_per_page' => 4,
            'post_status' => 'publish',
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
        <a class="btn-dark pdt-btn desk-hidden mov-d-flex w-button" href="<?php echo home_url(); ?>/recipes"><?= __("Read more", "kusi") ?></a>
    </div>
</section>