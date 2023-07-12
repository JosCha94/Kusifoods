<?php
$subtitulo = get_field("subtitulo");
$texto_color_1 = get_field("texto_color_1");
$texto_color_2 = get_field("texto_color_2");
$texto_color_3 = get_field("texto_color_3");
$texto_color_4 = get_field("texto_color_4");
$texto_color_5 = get_field("texto_color_5");
?>
<section class="intro-products is-not-navbar-transparent">
    <p class="p-titulo_box color-negro"><?= $subtitulo; ?></p>
    <img class="img-intro-1 mov-hidden" src="<?php echo home_url(); ?>/wp-content/uploads/2023/05/Group-63.png" alt="">
    <img class="img-intro-2 mov-hidden" src="<?php echo home_url(); ?>/wp-content/uploads/2023/05/Group-63-2.png" alt="">
    <p class="text-color titulo-colors">
        <span class="color-1"><?= $texto_color_1; ?></span>
        <span class="color-2"><?= $texto_color_2; ?></span>
        <span class="color-3"><?= $texto_color_3; ?></span>
        <span class="color-4"><?= $texto_color_4; ?></span>
        <span class="color-5"><?= $texto_color_5; ?></span>
    </p>
    <a class="scroll-down" href="#lista-categorias"">
        <img src=" <?php echo home_url(); ?>/wp-content/uploads/2023/05/SCROLL.png" alt="">
    </a>
    <img class="desk-hidden" src="<?php echo home_url(); ?>/wp-content/uploads/2023/05/Group-63-1.png" alt="">
</section>

<section class="list-cat" id="lista-categorias">
    <img class="img-listcat-1 mov-hidden" src="<?php echo home_url(); ?>/wp-content/uploads/2023/05/Group-63-1.png" alt="">
    <img class="img-listcat-2 mov-hidden" src="<?php echo home_url(); ?>/wp-content/uploads/2023/05/Group-63-1.png" alt="">
    <h2 class="color-negro text-center mov-mrg-b-45">Sauces</h2>
    <div class="container-list-cat">
        <?php
        $args = array(
            'post_type' => 'product',
            'product_cat' => 'sauces',
            'posts_per_page' => -1,
        );
        $loop = new WP_Query($args);
        if ($loop->have_posts()) {
            while ($loop->have_posts()) : $loop->the_post();
                global $product;
        ?>
                <div class="card-list-cat">
                    <a href="<?php echo get_permalink($loop->post->ID) ?>">
                        <?= get_image(
                            get_post_thumbnail_id($product->ID),
                            'single-post-thumbnail',
                            [
                                'class' => 'img-more-products product-image mrg-b-39 pdt',
                                'data-id' => $loop->post->ID
                            ]
                        ) ?>
                    </a>
                    <a href="<?php echo get_permalink($loop->post->ID) ?>">
                        <p class="color-negro p-parraf_pdts mrg-b-44 pdt"><?php echo get_the_title() ?> - <?php echo $product->get_price_html(); ?></p>
                    </a>
                    <div class="col-links-prod d-flex">
                        <a class="btn-trans w-button btn-r" href="<?php echo get_permalink($loop->post->ID) ?>" tabindex="0">See detail</a>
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
    <div class="line-hr"></div>
    <h2 class="color-negro text-center">Seasonings</h2>
    <div class="container-list-cat-2">
        <?php
        $args = array(
            'post_type' => 'product',
            'product_cat' => 'seasonings',
            'posts_per_page' => -1,
        );
        $loop = new WP_Query($args);
        if ($loop->have_posts()) {
            while ($loop->have_posts()) : $loop->the_post();
                global $product;
        ?>
                <div class="card-list-cat">
                    <a href="<?php echo get_permalink($loop->post->ID) ?>">
                        <?= get_image(
                            get_post_thumbnail_id($product->ID),
                            'single-post-thumbnail',
                            [
                                'class' => 'img-more-products product-image mrg-b-39 pdt',
                                'data-id' => $loop->post->ID
                            ]
                        ) ?>
                    </a>
                    <a href="<?php echo get_permalink($loop->post->ID) ?>">
                        <p class="color-negro p-parraf_pdts mrg-b-44 pdt"><?php echo get_the_title() ?> - <?php echo $product->get_price_html(); ?></p>
                    </a>
                    <!-- <div class="mov-hidden color-negro p-parraf op-text pdt"><?php the_content() ?> </div> -->
                    <div class="col-links-prod d-flex">
                        <a class="btn-trans w-button btn-r" href="<?php echo get_permalink($loop->post->ID) ?>" tabindex="0">See detail</a>
                        <?php woocommerce_template_loop_add_to_cart($loop->post, $product); ?>
                    </div>

                    <!-- <img class="mov-hidden arrow-cat mrg-b-28" src="<?php echo home_url(); ?>/wp-content/uploads/2023/05/expand_circle_down-1.png" alt=""> -->
                </div>
        <?php
            endwhile;
        } else {
            echo __('No products found');
        }
        wp_reset_postdata();
        ?>
    </div>

    <img class="desk-hidden" src="<?php echo home_url(); ?>/wp-content/uploads/2023/05/Group-63-1.png" alt="">

</section>
<?php
$imagen_de_fondo = get_field("imagen_de_fondo");
$texto = get_field("texto");
$texto_movil = get_field("texto_movil");
?>
<section class="banner-products" style="background: url(<?php echo $imagen_de_fondo['url']; ?>)">
    <h2 class="color-beige w-1720 mov-hidden"><?= $texto; ?></h2>
    <h2 class="color-beige w-1720 desk-hidden"><?= $texto_movil; ?></h2>
</section>
<section class="recipes pdg-top-55">
    <div class="container-lg">
        <div class="column-recipes">
            <h2 class="color-negro">Recipes</h2>
            <a class="btn-dark pdt-btn mov-hidden w-button" href="<?php echo home_url(); ?>/recipes">Read more</a>
        </div>
        <?php
        $args_posts = array(
            'post_type' => 'recipes',
            'posts_per_page' => 4,
            'post_status' => 'publish',
            'order' => 'desc',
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
                        <div class="img-box-receta" style="background: url( <?php echo $image['url']; ?>);"></div>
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
        <a class="btn-dark pdt-btn desk-hidden mov-d-flex w-button" href="<?php echo home_url(); ?>/recipes">Read more</a>
    </div>
</section>