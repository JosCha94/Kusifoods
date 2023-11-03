<?php
$titulo = get_field("titulo");
$descripcion = get_field("descripcion");
$imagen = get_field("imagen");
?>
<section class="intro-recipes recipes-archive is-not-navbar-transparent">
    <div class="container-lg d-flex mov-flex-wrap">
        <div class="box-1-recipes">
            <?php if ($titulo) : ?>
                <h1 class="title-extra"><?= $titulo; ?></h1>
            <?php endif; ?>
            <?php if ($descripcion) : ?>
                <div class="ptext-simple-2 color-negro w-715 mov-w-100 justificar"><?= $descripcion; ?></div>
            <?php endif; ?>
        </div>
        <?php if ($imagen) : ?>
            <div class="box-2-recipes" style="background: url(<?php echo to_webp_image($imagen['url']) ?>)">
            </div>
        <?php endif; ?>
    </div>
</section>
<?php
$listado_de_tips = get_field("listado_de_tips");
?>
<section class="chef-tips bg-beige">
    <div class="container-lg">
        <p class="color-negro p-titulo_box"><?= __("Chef's tips", "kusi") ?>:</p>
    </div>
    <div class="container-lg">
        <div class="row-caract mrg-top-55">
            <?php foreach ($listado_de_tips as $item) : ?>
                <?php
                $titulo = $item["titulo"];
                $descripcion = $item["descripcion"];
                ?>
                <div class="col-caract">
                    <div class="parent-tit">
                        <svg width="92" height="62" viewBox="0 0 92 62" fill="none" class="mov-hidden" xmlns="http://www.w3.org/2000/svg">
                            <path d="M31.3319 53.3525C33.9313 54.0357 70.0926 64.5902 77.7622 60.9765C85.3018 57.424 91.7716 53.4949 91.7716 53.4949L77.9762 44.1438C73.9072 42.9788 64.0007 35.3178 64.0007 35.3178L45.6181 17.4137L32.5227 7.29242L16.8338 13.9509L16.7137 14.301L5.86883 0.477406L0.138769 4.79179L13.3921 23.3514L14.1319 23.7367L10.9095 35.6757C10.9095 35.6757 28.9325 52.7218 31.3319 53.3525Z" fill="#262323" />
                        </svg>

                        <svg width="184px" height="124px" viewBox="0 0 184 124" fill="none" class="desk-hidden" xmlns="http://www.w3.org/2000/svg">
                            <path d="M 62.664062 106.703125 C 67.863281 108.070312 140.183594 129.179688 155.523438 121.953125 C 170.605469 114.847656 183.542969 106.988281 183.542969 106.988281 L 155.953125 88.289062 C 147.8125 85.957031 128 70.636719 128 70.636719 L 91.234375 34.828125 L 65.046875 14.585938 L 33.667969 27.902344 L 33.425781 28.601562 L 11.738281 0.953125 L 0.277344 9.582031 L 26.785156 46.703125 L 28.265625 47.472656 L 21.820312 71.351562 C 21.820312 71.351562 57.863281 105.445312 62.664062 106.703125 Z M 62.664062 106.703125 " fill="#262323" />
                        </svg>

                        <!-- 
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="184px" height="124px" viewBox="0 0 184 124" version="1.1" class="desk-hidden">
                            <g id="surface1">
                                <path style=" stroke:none;fill-rule:nonzero;fill:rgb(14.901961%,13.72549%,13.72549%);fill-opacity:1;" d="M 62.664062 106.703125 C 67.863281 108.070312 140.183594 129.179688 155.523438 121.953125 C 170.605469 114.847656 183.542969 106.988281 183.542969 106.988281 L 155.953125 88.289062 C 147.8125 85.957031 128 70.636719 128 70.636719 L 91.234375 34.828125 L 65.046875 14.585938 L 33.667969 27.902344 L 33.425781 28.601562 L 11.738281 0.953125 L 0.277344 9.582031 L 26.785156 46.703125 L 28.265625 47.472656 L 21.820312 71.351562 C 21.820312 71.351562 57.863281 105.445312 62.664062 106.703125 Z M 62.664062 106.703125 " />
                            </g>
                        </svg> -->


                        <p class="p-titulo_box color-negro"><?= $titulo; ?></p>
                    </div>
                    <div class="p-parraf color-negro justificar"><?= $descripcion; ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<section class="finder-recipes bg-beige">
    <div class="container-lg d-flex-space-b mov-flex-wrap">
        <select class="input-b changeRecipe" type="text">
            <option selected="selected" value="all"><?= __("All recipes", "kusi") ?></option>
            <?php
            $args_posts = array(
                'post_type' => 'recipes',
                'posts_per_page' => -1,
                'post_status' => 'publish',
                'order' => 'desc',
                'suppress_filters' => 0,
                'lang' => apply_filters('wpml_current_language', NULL)
            );
            $posts_recetas = get_posts($args_posts);
            ?>
            <?php foreach ($posts_recetas as $item) : ?>
                <?php
                $item_id = $item->ID;
                $clase = 'id-' . $item_id;
                $item_title = $item->post_title;
                ?>
                <option value="<?= $clase; ?>"><?= $item_title; ?></option>
            <?php endforeach; ?>
        </select>
        <select class="input-b changeProduct" type="text">
            <option selected="selected" value="all"><?= __("All products", "kusi") ?></option>
            <?php

            $args_posts = array(
                'post_type' => 'product',
                'posts_per_page' => -1,
                'post_status' => 'publish',
                'order' => 'desc',
                'suppress_filters' => 0,
                'lang' => apply_filters('wpml_current_language', NULL)
            );
            $posts_productos = get_posts($args_posts);
            ?>
            <?php foreach ($posts_productos as $item) : ?>
                <?php
                $item_id = $item->ID;
                $clase = 'filter-' . $item_id;
                $item_title = $item->post_title;
                ?>
                <option value="<?= $clase; ?>"><?= $item_title; ?></option>
            <?php endforeach; ?>
        </select>

    </div>
    <div class="container-lg">
        <?php
        $args_posts = array(
            'post_type' => 'recipes',
            'posts_per_page' => -1,
            'post_status' => 'publish',
            'order' => 'desc',
            'suppress_filters' => 0,
            'lang' => apply_filters('wpml_current_language', NULL)
        );

        $posts = get_posts($args_posts);
        ?>
        <div class="container-recetas-2">
            <?php foreach ($posts as $item) : ?>
                <?php
                $item_id = $item->ID;
                $item_title = $item->post_title;
                $item_image_id = get_post_thumbnail_id($item_id);
                $item_url = get_permalink($item_id);
                $attachment_image = wp_get_attachment_url(get_post_thumbnail_id($item_id));
                $image = get_field("imagen_principal", $item_id);
                $chef = get_field("nombre_chef", $item_id);
                $featured_posts = get_field('select_related_product', $item_id);
                $clase = '';
                if ($featured_posts) :
                    $tamano = sizeof($featured_posts);
                    for ($i = 0; $i < sizeof($featured_posts); $i++) {

                        if ($i < $tamano) {
                            $clase = $clase . ' ' . 'filter-' . $featured_posts[$i];
                        } else {
                            $clase = $clase . $featured_posts[$i];
                        }
                    }
                endif;

                ?>
                <a class="all link-receta <?= $clase ?> id-<?= $item_id ?>" href="<?= $item_url; ?>">
                    <div class="card-receta-2">
                        <div class="img-box-receta-2" style="background: url( <?php echo to_webp_image($image['url']) ?>);"></div>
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
    </div>
</section>