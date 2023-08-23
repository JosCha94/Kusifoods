<?php
$imagen_de_fondo = get_field("imagen_de_fondo");
$imagen_de_fondo_movil = get_field("imagen_de_fondo_movil");
$titulo = get_field("titulo");
?>

<section class="story-banner" style="--bg-image: url(<?php echo to_webp_image($imagen_de_fondo['url']) ?>);--bg-mobile-image: url(<?php echo to_webp_image($imagen_de_fondo_movil['url']) ?>)">
    <?php if ($titulo) : ?>
        <h1 class="h1-other mt-5em"><?= $titulo; ?></h1>
        <a class="mov-hidden mt-3em " href="#our-chef">
            <img class="mrg-btn-123 img-scroll-down" src="<?= to_webp_image(get_public_asset('/icons/expand_circle_down.png')) ?>" alt="Icono scroll down">
        </a>
    <?php endif; ?>
</section>

<?php
$titulo_story = get_field("titulo_story");
$descripcion_story = get_field("descripcion_story");
$titulo_ourStory = get_field("titulo_ourstory");
?>
<section class="our-story-2">
    <img class="img-der" src="<?= to_webp_image(get_public_asset('/img/story/our-story.svg')) ?>" alt="story decoration rigth">
    <img class="img-izq mov-hidden" src="<?= to_webp_image(get_public_asset('/img/story/our-story.svg')) ?>" alt="story decoration left">


    <p class="p-titulo_box color-negro mrg-top-20 mov-mrg-top-0 mov-mrg-b-33"><?= $titulo_ourStory; ?></p>
    <?php if ($titulo_story) : ?>
        <h2 class="color-negro p-w-1285"><?= $titulo_story; ?></h2>
    <?php endif; ?>
    <?php if ($descripcion_story) : ?>
        <div class="color-negro p-parraf p-w-705 mov-w-100 fw-400 fz-19"><?= $descripcion_story; ?></div>
    <?php endif; ?>
    <img class="tribal-recipes mrg-top-73 mov-mrg-top-63" src="<?= to_webp_image(get_public_asset('/img/story/deco-bottom.png')) ?>" alt="Decoration">
</section>
<?php
$titulo_chef = get_field("titulo_chef");
$texto_chef = get_field("texto_chef");
$imagen_1 = get_field("imagen_1");
$imagen_2 = get_field("imagen_2");
$parrafo = get_field("parrafo");
$parrafo_2 = get_field("parrafo_2");
$red_1 = get_field("network_name_1");
$url_red_1 = get_field("network_url_1");
$red_2 = get_field("network_name_2");
$url_red_2 = get_field("network_url_2");
?>
<section class="our-chef" id="our-chef">
    <div class="container-lg content-our-chef">
        <div class="part-one">
            <p class="color-negro p-titulo_box mrg-b-35-2 mov-mrg-b-30"><?= __("Our chef", "kusi") ?></p>
            <?php if ($titulo_chef) : ?>
                <h2 class="color-negro title-p mrg-b-35-2 mov-mrg-b-30"><?= $titulo_chef; ?></h2>
            <?php endif; ?>
            <?php if ($imagen_1) : ?>
                <div class="img-part-one desk-hidden" style="background-image: url(<?= to_webp_image($imagen_1['url']) ?>)"></div>
            <?php endif; ?>
            <?php if ($texto_chef) : ?>
                <div class="color-negro ptext-simple mrg-b-77 mov-mrg-b-60 mov-fw-500 justificar"><?= $texto_chef; ?></div>
            <?php endif; ?>
            <?php if ($imagen_2) : ?>
                <div class="img-part-one mov-hidden" style="background-image: url(<?= to_webp_image($imagen_2['url']) ?>)"></div>
            <?php endif; ?>
        </div>
        <div class="part-two">
            <?php if ($imagen_1) : ?>
                <div class="img-part-one mov-hidden" style="background-image: url(<?= to_webp_image($imagen_1['url']) ?>)"></div>
            <?php endif; ?>
            <div class="columns-text">
                <?php if ($parrafo) : ?>
                    <div class="color-negro justificar"><?= $parrafo; ?></div>
                <?php endif; ?>
                <?php if ($imagen_2) : ?>
                    <div class="img-part-one desk-hidden" style="background-image: url(<?= to_webp_image($imagen_2['url']) ?>)"></div>
                <?php endif; ?>
                <?php if ($parrafo_2) : ?>
                    <div class="color-negro justificar"><?= $parrafo_2; ?></div>
                <?php endif; ?>
            </div>
            <div class="columns-text-2">
                <?php if ($red_1) : ?>
                    <a class="links" target="_blank" href="<?= $url_red_1; ?>"><?= $red_1; ?></a>
                <?php endif; ?>
                <?php if ($red_2) : ?>
                    <a class="links" target="_blank" href="<?= $url_red_2; ?>"><?= $red_2; ?></a>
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
<section class="secondary-banner" style="background-image: url(<?= to_webp_image($imagen_de_fondo_2['url']) ?>);">
    <div class="content-text-exp">
        <?php if ($titulo_banner_parte_1) : ?>
            <p class="text-one-exp p-titulo_producto_2 color-beige text-right mov-text-center mov-p-titulo_producto-3 "><?= $titulo_banner_parte_1; ?></p>
        <?php endif; ?>
        <img class="img-exp" src="<?= to_webp_image(get_public_asset('/img/story/circle.svg')) ?>" alt="Imagen cetrada">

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
$red_3 = get_field("network_name_3");
$url_red_3 = get_field("network_url_3");
$red_4 = get_field("network_name_4");
$url_red_4 = get_field("network_url_4");
?>
<section class="our-chef">
    <div class="container-lg content-our-chef">
        <div class="part-one">
            <p class="color-negro p-titulo_box mrg-b-35-2 mov-mrg-b-30"><?= __("Our chef", "kusi") ?></p>
            <?php if ($titulo_chef) : ?>
                <h2 class="w-h2 color-negro title-p mrg-b-35-2 mov-mrg-b-30"><?= $titulo_chef; ?></h2>
            <?php endif; ?>
            <?php if ($imagen_1) : ?>
                <div class="img-part-one desk-hidden" style="background-image: url(<?= to_webp_image($imagen_1['url']) ?>)"></div>
            <?php endif; ?>
            <?php if ($texto_chef) : ?>
                <div class="color-negro ptext-simple mrg-b-77 mov-mrg-b-60 mov-fw-500 justificar"><?= $texto_chef; ?></div>
            <?php endif; ?>
            <?php if ($imagen_2) : ?>
                <div class="img-part-one mov-hidden" style="background-image: url(<?= to_webp_image($imagen_2['url']) ?>)"></div>
            <?php endif; ?>
        </div>
        <div class="part-two">
            <?php if ($imagen_1) : ?>
                <div class="img-part-one mov-hidden" style="background-image: url(<?= to_webp_image($imagen_1['url']) ?>)"></div>
            <?php endif; ?>
            <div class="columns-text">
                <?php if ($parrafo) : ?>
                    <div class="color-negro justificar"><?= $parrafo; ?></div>
                <?php endif; ?>
                <?php if ($imagen_2) : ?>
                    <div class="img-part-one desk-hidden" style="background-image: url(<?= to_webp_image($imagen_2['url']) ?>)"></div>
                <?php endif; ?>
                <?php if ($parrafo_2) : ?>
                    <div class="color-negro justificar"><?= $parrafo_2; ?></div>
                <?php endif; ?>
            </div>
            <div class="columns-text-2">
                <?php if ($red_3) : ?>
                    <a class="links" target="_blank" href="<?= $url_red_3; ?>"><?= $red_3; ?></a>
                <?php endif; ?>
                <?php if ($red_4) : ?>
                    <a class="links" target="_blank" href="<?= $url_red_4; ?>"><?= $red_4; ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Begind: More products section -->
<?php get_template_part('partials/more-products'); ?>
<!-- End: More products section -->