<?php
$imagen_de_fondo = get_field("imagen_de_fondo");
$imagen_de_fondo_movil = get_field("imagen_de_fondo_movil");
$titulo = get_field("titulo");
?>

<section class="story-banner" style="--bg-image: url(<?php echo $imagen_de_fondo['url']; ?>);--bg-mobile-image: url(<?php echo $imagen_de_fondo_movil['url'] ?>)">
    <?php if ($titulo) : ?>
        <h1 class="h1-other mt-5em"><?= $titulo; ?></h1>
        <a class="mov-hidden mt-3em " href="#our-chef">
            <img class="mrg-btn-123 img-scroll-down" src="<?php echo home_url(); ?>/wp-content/uploads/2023/04/expand_circle_down.png" alt="Icono scroll down">
        </a>
    <?php endif; ?>
</section>

<?php
$titulo_story = get_field("titulo_story");
$descripcion_story = get_field("descripcion_story");
?>
<section class="our-story-2">
    <img class="img-der" src="<?php echo home_url(); ?>/wp-content/uploads/2023/05/bottom-left.png" alt="Logo banner">
    <img class="img-izq mov-hidden" src="<?php echo home_url(); ?>/wp-content/uploads/2023/05/bottom-right.png" alt="Logo banner">
    <p class="p-titulo_box color-negro mrg-top-20 mov-mrg-top-0 mov-mrg-b-33">Our story</p>
    <?php if ($titulo_story) : ?>
        <h2 class="color-negro p-w-1285"><?= $titulo_story; ?></h2>
    <?php endif; ?>
    <?php if ($descripcion_story) : ?>
        <p class="color-negro p-parraf p-w-705 mov-w-100 fw-400 fz-19"><?= $descripcion_story; ?></p>
    <?php endif; ?>
    <img class="tribal-recipes mrg-top-73 mov-mrg-top-63" src="<?php echo home_url(); ?>/wp-content/uploads/2023/05/VECTOR-03.png" alt="">
</section>
<?php
$titulo_chef = get_field("titulo_chef");
$texto_chef = get_field("texto_chef");
$imagen_1 = get_field("imagen_1");
$imagen_2 = get_field("imagen_2");
$parrafo = get_field("parrafo");
$parrafo_2 = get_field("parrafo_2");
$link_correo = get_field("link_correo");
$url_link_correo = get_field("url_link_correo");
$link_tree = get_field("link_tree");
$url_link_tree = get_field("url_link_tree");
?>
<section class="our-chef" id="our-chef">
    <div class="container-lg content-our-chef">
        <div class="part-one">
            <p class="color-negro p-titulo_box mrg-b-35-2 mov-mrg-b-30">Our chef</p>
            <?php if ($titulo_chef) : ?>
                <h2 class="color-negro title-p mrg-b-35-2 mov-mrg-b-30"><?= $titulo_chef; ?></h2>
            <?php endif; ?>
            <?php if ($imagen_1) : ?>
                <div class="img-part-one desk-hidden" style="background-image: url(<?= $imagen_1['url']; ?>)"></div>
            <?php endif; ?>
            <?php if ($texto_chef) : ?>
                <P class="color-negro ptext-simple mrg-b-77 mov-mrg-b-60 mov-fw-500"><?= $texto_chef; ?></P>
            <?php endif; ?>
            <?php if ($imagen_2) : ?>
                <div class="img-part-one mov-hidden" style="background-image: url(<?= $imagen_2['url']; ?>)"></div>
            <?php endif; ?>
        </div>
        <div class="part-two">
            <?php if ($imagen_1) : ?>
                <div class="img-part-one mov-hidden" style="background-image: url(<?= $imagen_1['url']; ?>)"></div>
            <?php endif; ?>
            <div class="columns-text">
                <?php if ($parrafo) : ?>
                    <p class="color-negro"><?= $parrafo; ?></p>
                <?php endif; ?>
                <?php if ($imagen_2) : ?>
                    <div class="img-part-one desk-hidden" style="background-image: url(<?= $imagen_2['url']; ?>)"></div>
                <?php endif; ?>
                <?php if ($parrafo_2) : ?>
                    <p class="color-negro"><?= $parrafo_2; ?></p>
                <?php endif; ?>
            </div>
            <div class="columns-text-2">
                <?php if ($link_correo) : ?>
                    <a class="links" href="mailto:<?= $url_link_correo; ?>"><?= $link_correo; ?></a>
                <?php endif; ?>
                <?php if ($link_tree) : ?>
                    <a class="links" target="_blank" href="<?= $url_link_tree; ?>"><?= $link_tree; ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php
$imagen_de_fondo_2 = get_field("imagen_de_fondo_2");
$titulo_banner_parte_1 = get_field("titulo_banner_parte_1");
$titulo_banner_parte_2 = get_field("titulo_banner_parte_2");
?>
<section class="secondary-banner" style="background-image: url(<?= $imagen_de_fondo_2['url']; ?>);">
    <div class="content-text-exp">
        <?php if ($titulo_banner_parte_1) : ?>
            <p class="text-one-exp p-titulo_producto_2 color-beige text-right mov-text-center mov-p-titulo_producto-3"><?= $titulo_banner_parte_1; ?></p>
        <?php endif; ?>
        <img class="img-exp" src="<?php echo home_url(); ?>/wp-content/uploads/2023/05/Group-119.png" alt="Imagen cetrada">
        <?php if ($titulo_banner_parte_2) : ?>
            <p class="text-one-exp p-titulo_producto_2 color-beige mov-p-titulo_producto-3"><?= $titulo_banner_parte_2; ?></p>
        <?php endif; ?>
    </div>
</section>
<?php
$titulo_chef = get_field("titulo_chef2");
$texto_chef = get_field("texto_chef2");
$imagen_1 = get_field("imagen_12");
$imagen_2 = get_field("imagen_22");
$parrafo = get_field("parrafo_12");
$parrafo_2 = get_field("parrafo_22");
$link_correo = get_field("link_correo2");
$url_link_correo = get_field("url_link_correo2");
$link_tree = get_field("link_tree2");
$url_link_tree = get_field("url_link_tree2");
?>
<section class="our-chef">
    <div class="container-lg content-our-chef">
        <div class="part-one">
            <p class="color-negro p-titulo_box mrg-b-35-2 mov-mrg-b-30">Our chef</p>
            <?php if ($titulo_chef) : ?>
                <h2 class="w-h2 color-negro title-p mrg-b-35-2 mov-mrg-b-30"><?= $titulo_chef; ?></h2>
            <?php endif; ?>
            <?php if ($imagen_1) : ?>
                <div class="img-part-one desk-hidden" style="background-image: url(<?= $imagen_1['url']; ?>)"></div>
            <?php endif; ?>
            <?php if ($texto_chef) : ?>
                <P class="color-negro ptext-simple mrg-b-77 mov-mrg-b-60 mov-fw-500"><?= $texto_chef; ?></P>
            <?php endif; ?>
            <?php if ($imagen_2) : ?>
                <div class="img-part-one mov-hidden" style="background-image: url(<?= $imagen_2['url']; ?>)"></div>
            <?php endif; ?>
        </div>
        <div class="part-two">
            <?php if ($imagen_1) : ?>
                <div class="img-part-one mov-hidden" style="background-image: url(<?= $imagen_1['url']; ?>)"></div>
            <?php endif; ?>
            <div class="columns-text">
                <?php if ($parrafo) : ?>
                    <p class="color-negro"><?= $parrafo; ?></p>
                <?php endif; ?>
                <?php if ($imagen_2) : ?>
                    <div class="img-part-one desk-hidden" style="background-image: url(<?= $imagen_2['url']; ?>)"></div>
                <?php endif; ?>
                <?php if ($parrafo_2) : ?>
                    <p class="color-negro"><?= $parrafo_2; ?></p>
                <?php endif; ?>
            </div>
            <div class="columns-text-2">
                <?php if ($link_correo) : ?>
                    <a class="links" href="mailto:<?= $url_link_correo; ?>"><?= $link_correo; ?></a>
                <?php endif; ?>
                <?php if ($link_tree) : ?>
                    <a class="links" target="_blank" href="<?= $url_link_tree; ?>"><?= $link_tree; ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<section class="more-products more-story" style="background-color:#EAD2AA">
    <div class="container-lg">
        <h2 class="color-negro">More Products</h2>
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

                        <?php echo wp_get_attachment_image(get_post_thumbnail_id($product->ID), 'single-post-thumbnail', false, [
                            'class' => 'img-more-products',
                            'data-id' => $loop->post->ID
                        ]);
                        ?>

                        <div class="part-desc">
                            <p class="title_more mrg-b-13"><?php echo get_the_title() ?></p>
                            <p class="price_more mrg-b-30"><?php echo $product->get_price_html(); ?></p>
                            <?php woocommerce_template_loop_add_to_cart($loop->post, $product);
                            ?>
                            <!-- IMPORTANTE es para ajax -->
                            <!-- <button class="add_to_cart_button btn-dark w-button" value="<?= $loop->post->ID ?>">Add to Cart</button> -->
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