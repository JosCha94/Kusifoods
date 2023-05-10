<?php
$texto_color_1 = get_field("texto_color_1");
$texto_color_2 = get_field("texto_color_2");
$texto_color_3 = get_field("texto_color_3");
$texto_color_4 = get_field("texto_color_4");
$texto_color_5 = get_field("texto_color_5");
?>
<section class="intro-products">
    <p class="p-titulo_box color-negro">All products</p>
    <img class="img-intro-1" src="<?php echo home_url(); ?>/wp-content/uploads/2023/05/Group-63.png" alt="">
    <img class="img-intro-2" src="<?php echo home_url(); ?>/wp-content/uploads/2023/05/Group-63-2.png" alt="">
    <p class="text-color titulo-colors">
        <span class="color-1"><?= $texto_color_1; ?></span>
        <span class="color-2"><?= $texto_color_2; ?></span>
        <span class="color-3"><?= $texto_color_3; ?></span>
        <span class="color-4"><?= $texto_color_4; ?></span>
        <span class="color-5"><?= $texto_color_5; ?></span>
    </p>
    <a class="scroll-down" href="#lista-categorias"">
        <img src="<?php echo home_url(); ?>/wp-content/uploads/2023/05/SCROLL.png" alt="">
    </a>

</section>

<section class="list-cat" id="lista-categorias">
    <h2 class="color-negro text-center">Sauces</h2>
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
                    <?php $image = wp_get_attachment_image_src(get_post_thumbnail_id($product->ID), 'single-post-thumbnail'); ?>
                    <img class="img-more-products mrg-b-39" src="<?php echo $image[0]; ?>" data-id="<?php echo $loop->post->ID; ?>">
                    <p class="color-negro p-parraf mrg-b-44"><?php echo get_the_title() ?> - <?php echo $product->get_price_html(); ?></p>
                    <div class="color-negro p-parraf op-text"><?php the_content() ?> </div>
                    <div class="col-links-prod d-flex mrg-b-35">
                        <a class="btn-trans w-button btn-r" href="http://localhost:10043/shop" tabindex="0">See all</a>
                        <a class="btn-dark w-button" href="http://localhost:10043/product/yellow-chili-hot-sauce/" tabindex="0">See detail</a>
                    </div>
                    <img class="arrow-cat mrg-b-28" src="<?php echo home_url(); ?>/wp-content/uploads/2023/05/expand_circle_down-1.png" alt="">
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
    <div class="container-list-cat">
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
                    <?php $image = wp_get_attachment_image_src(get_post_thumbnail_id($product->ID), 'single-post-thumbnail'); ?>
                    <img class="img-more-products mrg-b-39" src="<?php echo $image[0]; ?>" data-id="<?php echo $loop->post->ID; ?>">
                    <p class="color-negro p-parraf mrg-b-44"><?php echo get_the_title() ?> - <?php echo $product->get_price_html(); ?></p>
                    <div class="color-negro p-parraf op-text"><?php the_content() ?> </div>
                    <div class="col-links-prod d-flex mrg-b-35">
                        <a class="btn-trans w-button btn-r" href="http://localhost:10043/shop" tabindex="0">See all</a>
                        <a class="btn-dark w-button" href="http://localhost:10043/product/yellow-chili-hot-sauce/" tabindex="0">See detail</a>
                    </div>
                    <img class="arrow-cat mrg-b-28" src="<?php echo home_url(); ?>/wp-content/uploads/2023/05/expand_circle_down-1.png" alt="">
                </div>
        <?php
            endwhile;
        } else {
            echo __('No products found');
        }
        wp_reset_postdata();
        ?>
    </div>
</section>