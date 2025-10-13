<?php
$imagen_de_fondo = get_field("imagen_de_fondo");
$imagen_de_fondo_movil = get_field("imagen_de_fondo_movil");
$titulo = get_field("titulo");
?>

<section class="story-banner" style="--bg-image: url(<?php echo to_webp_image($imagen_de_fondo['url']) ?>);--bg-mobile-image: url(<?php echo to_webp_image($imagen_de_fondo_movil['url']) ?>)">
    <?php if ($titulo) : ?>
        <h1 class="h1-other mt-5em"><?= $titulo; ?></h1>
        <a class="mov-hidden mt-3em " href="#our-chef">
            <img class="mrg-btn-123 img-scroll-down" src="<?= $ruta ?>/wp-content/uploads/2023/04/expand_circle_down.webp" alt="Icono scroll down">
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
    <img class="tribal-recipes mrg-top-73 mov-mrg-top-63" src="<?= $ruta ?>/wp-content/uploads/2023/08/deco-bottom.webp" alt="Decoration">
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

<a href="#" target="_blank">
<button class="btn-wsp">
<?xml version="1.0" encoding="iso-8859-1"?>
<svg fill="#001F5B" height="800px" width="800px" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" 
	 viewBox="0 0 308 308" xml:space="preserve">
<g id="XMLID_468_">
	<path id="XMLID_469_" d="M227.904,176.981c-0.6-0.288-23.054-11.345-27.044-12.781c-1.629-0.585-3.374-1.156-5.23-1.156
		c-3.032,0-5.579,1.511-7.563,4.479c-2.243,3.334-9.033,11.271-11.131,13.642c-0.274,0.313-0.648,0.687-0.872,0.687
		c-0.201,0-3.676-1.431-4.728-1.888c-24.087-10.463-42.37-35.624-44.877-39.867c-0.358-0.61-0.373-0.887-0.376-0.887
		c0.088-0.323,0.898-1.135,1.316-1.554c1.223-1.21,2.548-2.805,3.83-4.348c0.607-0.731,1.215-1.463,1.812-2.153
		c1.86-2.164,2.688-3.844,3.648-5.79l0.503-1.011c2.344-4.657,0.342-8.587-0.305-9.856c-0.531-1.062-10.012-23.944-11.02-26.348
		c-2.424-5.801-5.627-8.502-10.078-8.502c-0.413,0,0,0-1.732,0.073c-2.109,0.089-13.594,1.601-18.672,4.802
		c-5.385,3.395-14.495,14.217-14.495,33.249c0,17.129,10.87,33.302,15.537,39.453c0.116,0.155,0.329,0.47,0.638,0.922
		c17.873,26.102,40.154,45.446,62.741,54.469c21.745,8.686,32.042,9.69,37.896,9.69c0.001,0,0.001,0,0.001,0
		c2.46,0,4.429-0.193,6.166-0.364l1.102-0.105c7.512-0.666,24.02-9.22,27.775-19.655c2.958-8.219,3.738-17.199,1.77-20.458
		C233.168,179.508,230.845,178.393,227.904,176.981z"/>
	<path id="XMLID_470_" d="M156.734,0C73.318,0,5.454,67.354,5.454,150.143c0,26.777,7.166,52.988,20.741,75.928L0.212,302.716
		c-0.484,1.429-0.124,3.009,0.933,4.085C1.908,307.58,2.943,308,4,308c0.405,0,0.813-0.061,1.211-0.188l79.92-25.396
		c21.87,11.685,46.588,17.853,71.604,17.853C240.143,300.27,308,232.923,308,150.143C308,67.354,240.143,0,156.734,0z
		 M156.734,268.994c-23.539,0-46.338-6.797-65.936-19.657c-0.659-0.433-1.424-0.655-2.194-0.655c-0.407,0-0.815,0.062-1.212,0.188
		l-40.035,12.726l12.924-38.129c0.418-1.234,0.209-2.595-0.561-3.647c-14.924-20.392-22.813-44.485-22.813-69.677
		c0-65.543,53.754-118.867,119.826-118.867c66.064,0,119.812,53.324,119.812,118.867
		C276.546,215.678,222.799,268.994,156.734,268.994z"/>
</g>
</svg>CONVERSEMOS</button></a>