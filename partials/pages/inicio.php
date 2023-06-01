<?php
$slider_banner = get_field("imagenes_slider");
?>
<?php if ($slider_banner) : ?>
    <section class="main-banner img-banner-othe">

        <?php foreach ($slider_banner as $item) : ?>
            <?php
            $item_image = $item["imagen_banner"];
            $item_image_url = $item_image ? $item_image["url"] : null;
            $item_title = $item["titulo"];
            $item_text = $item["descripcion"];
            $item_button_text = $item["texto_boton"];
            $item_button_url = $item["link_boton"];
            ?>
            <div class="container-main bg-main-banner" style="background-image:linear-gradient(0deg, rgb(2 2 2 / 0.60), rgb(2 2 2 / 0.85)),url(<?= $item_image_url; ?>)">
                <?php if ($item_title) : ?>
                    <h1 class="title-banner color-beige"><?= $item_title; ?></h1>
                <?php endif; ?>

                <?php if ($item_text) : ?>
                    <p class="description-banner p-parraf color-beige"><?= $item_text; ?></p>
                <?php endif; ?>
                <a class="mov-hidden" href="#best-sellers">
                    <img class="mrg-btn-123 img-scroll-down" src="<?php echo home_url(); ?>/wp-content/uploads/2023/04/expand_circle_down.png" alt="Icono scroll down">
                </a>


                <?php if ($item_button_text) : ?>
                    <a class="btn-yellow" href="<?= $item_button_url; ?>" target="_blank" id="btn-slide-home">
                        <?= $item_button_text; ?>
                        &nbsp;
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <mask id="mask0_255_1710" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="18" height="18">
                                <rect x="18" y="18" width="18" height="18" transform="rotate(-180 18 18)" fill="#D9D9D9" />
                            </mask>
                            <g mask="url(#mask0_255_1710)">
                                <path d="M9 5.25C8.7875 5.25 8.60925 5.322 8.46525 5.466C8.32175 5.6095 8.25 5.7875 8.25 6C8.25 6.2125 8.32175 6.39075 8.46525 6.53475C8.60925 6.67825 8.7875 6.75 9 6.75C9.2125 6.75 9.3905 6.67825 9.534 6.53475C9.678 6.39075 9.75 6.2125 9.75 6C9.75 5.7875 9.678 5.6095 9.534 5.466C9.3905 5.322 9.2125 5.25 9 5.25ZM9.75 8.25L8.25 8.25L8.25 12.75L9.75 12.75L9.75 8.25ZM9 1.5C10.0375 1.5 11.0125 1.697 11.925 2.091C12.8375 2.4845 13.6313 3.01875 14.3063 3.69375C14.9813 4.36875 15.5155 5.1625 15.909 6.075C16.303 6.9875 16.5 7.9625 16.5 9C16.5 10.0375 16.303 11.0125 15.909 11.925C15.5155 12.8375 14.9813 13.6313 14.3063 14.3062C13.6313 14.9812 12.8375 15.5157 11.925 15.9097C11.0125 16.3032 10.0375 16.5 9 16.5C7.9625 16.5 6.9875 16.3032 6.075 15.9097C5.1625 15.5157 4.36875 14.9812 3.69375 14.3062C3.01875 13.6312 2.4845 12.8375 2.091 11.925C1.697 11.0125 1.5 10.0375 1.5 9C1.5 7.9625 1.697 6.9875 2.091 6.075C2.4845 5.1625 3.01875 4.36875 3.69375 3.69375C4.36875 3.01875 5.1625 2.4845 6.075 2.091C6.9875 1.697 7.9625 1.5 9 1.5ZM9 3C7.325 3 5.90625 3.58125 4.74375 4.74375C3.58125 5.90625 3 7.325 3 9C3 10.675 3.58125 12.0937 4.74375 13.2562C5.90625 14.4187 7.325 15 9 15C10.675 15 12.0938 14.4187 13.2563 13.2563C14.4188 12.0938 15 10.675 15 9C15 7.325 14.4188 5.90625 13.2563 4.74375C12.0938 3.58125 10.675 3 9 3Z" fill="#262323" />
                            </g>
                        </svg>

                    </a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<?php
$titulo_best = get_field("titulo_best");
$descripcion_best = get_field("descripcion_best");
?>
<section class="best-sellers" id="best-sellers">
    <div>
        <?php if ($titulo_best) : ?>
            <h2 class="color-negro mov-mb-11"><?= $titulo_best; ?></h2>
        <?php endif; ?>
        <?php if ($descripcion_best) : ?>
            <p class="p-titulo_box text-center"><?= $descripcion_best; ?></p>
        <?php endif; ?>
    </div>
    <?php
    echo do_shortcode('[products class="slider-productos"]');
    ?>
</section>
<?php
$subtitulo_story = get_field("subtitulo_story");
$titulo_story = get_field("titulo_story");
$descripcion_story = get_field("descripcion_story");
$texto_boton_story = get_field('texto_boton_story');
$url_boton_story = get_field('url_boton_story');
$slider_vertical = get_field('slider_vertical');
?>
<section class="our-story inicio-our-story">
    <img class="img-ornament" src="<?php echo home_url(); ?>/wp-content/uploads/2023/05/recursos-02.png" alt="tribal adorno">
    <div class="container-lg d-flex h-100-complete mov-flex-wrap">
        <div class="part-text">
            <?php if ($subtitulo_story) : ?>
                <p class="p-titulo_box color-beige mrg-b-40 mov-mrg-b-22"><?= $subtitulo_story; ?></p>
            <?php endif; ?>
            <?php if ($titulo_story) : ?>
                <h2 class="color-beige w-846 mrg-b-40 mov-w-100 mov-mrg-b-57"><?= $titulo_story; ?></h2>
            <?php endif; ?>
            <?php if ($descripcion_story) : ?>
                <p class="p-parraf color-beige-web w-415 mrg-b-40 mov-w-100 mov-mrg-b-87"><?= $descripcion_story; ?></p>
            <?php endif; ?>
            <?php if ($texto_boton_story) : ?>
                <a class="btn-beige" href="<?= $url_boton_story; ?>"><?= $texto_boton_story; ?></a>
            <?php endif; ?>
        </div>
        <div class="part-slider">
            <?php if (have_rows('slider_vertical')) : ?>
                <div class="slider-chefs">
                    <?php while (have_rows('slider_vertical')) : the_row();
                        $image = get_sub_field('imagen_vertical');
                    ?>
                        <img src="<?php echo $image['url'] ?>" alt="Imagen chefs">
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<section class="recipes pdg-top-55">
    <div class="container-lg">
        <div class="column-recipes">
            <h2 class="color-negro">Recipes</h2>
            <a class="btn-dark large-bottom-dark btn-desk" href="<?php echo home_url(); ?>/recipes" >Read more</a>	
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
                                <p class="p-titulo_box color-negro mrg-top-18 mov-mrg-t-12 "><?= $item_title; ?></p>
                                <p class="p-parraf color-negro mrg-top-13 mov-mrg-b-9"><?= $chef; ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
        <a class="btn-dark pdt-btn desk-hidden mov-d-flex" href="<?php echo home_url(); ?>/recipes">Read more</a>
    </div>
</section>
<section class="supermarkets">
    <div class="container-lg">
        <div class="column-recipes">
            <h2 class="color-negro p-titulo_producto">Find us in all supermarkets</h2>
            <img class="tribal-recipes" src="<?php echo home_url(); ?>/wp-content/uploads/2023/05/VECTOR-03.png" alt="">
        </div>
        <?php
        $slider_markets = get_field("lista");
        ?>
        <div class="slider-market">
            <?php foreach ($slider_markets as $item) : ?>
                <?php
                $item_image = $item["logo"];
                $item_direccion = $item["direccion"];
                $item_image_url = $item_image ? $item["url"] : null;
                ?>
                <?php if ($item_image) : ?>
                <div class="card-maket">
                    <a <?= $item_image_url? 'href="' . $item_image_url . '"' : '' ?>  target="_blank" rel="noopener noreferrer">
                        <img src="<?php echo $item_image['url']?>" alt="">
                        <p class="p-parraf color-negro mrg-top-26"><?php echo $item_direccion; ?></p>
                    </a>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
