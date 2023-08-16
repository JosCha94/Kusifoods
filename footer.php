<?php
wp_footer();
?>
<?php
$id_actual = null;
if(function_exists('icl_object_id')){
    $default_home_id =get_option('page_on_front');
    $id_actual=icl_object_id($default_home_id, 'page', true);
}


$red_1 = get_field("red_1", 5);
$link_red_1 = get_field("link_red_1", 5);
$red_2 = get_field("red_2", 5);
$link_red_2 = get_field("link_red_2", 5);
$red_3 = get_field("red_3", 5);
$link_red_3 = get_field("link_red_3", 5);
$link_direccion = get_field("link_direccion", 5);
$title_suscribite = get_field("title_suscribite", $id_actual);
$text_suscribite = get_field("text_suscribite", $id_actual);
$copyright = get_field("copyright", $id_actual);
$email = get_field("email", 5);
$telefonos = get_field("telefonos", 5);
$tamanio= count($telefonos);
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
<footer>
    <div class="container-lg">
        <div class="head-footer">
            <a href="<?= home_url(); ?>" title="Logo KusiFoods">
            <img src="<?= $ruta ?>/wp-content/uploads/2023/05/Group-13.png" alt="Logo Kussi Food"></a>
            <div class="sub-footer">
                <p class="p-titulo_producto p-titulo_producto-2 color-beige mrg-b-18 mov-mrg-b-20"><?= $title_suscribite; ?></p>
                <p class="p-parraf color-beige"><?= $text_suscribite; ?></p>
                <?php echo do_shortcode('[contact-form-7 id="7" title="Contacto"]'); ?>
            </div>
        </div>
        <div class="body-redes" >
            <?php if ($link_red_1) : ?>
                <a class="p-redes" target="_blank" href="<?= $link_red_1; ?>"><?= $red_1; ?></a>
            <?php endif; ?>
            <?php if ($link_red_2) : ?>
                <a class="p-redes" target="_blank" href="<?= $link_red_2; ?>"><?= $red_2; ?></a>
            <?php endif; ?>
            <?php if ($link_red_3) : ?>
                <a class="p-redes" target="_blank" href="<?= $link_red_3; ?>"><?= $red_3; ?></a>
            <?php endif; ?>
        </div>
        <div class="body-address">
             <div class="box-a">
               <!-- <div>
                    <p class="p-dir mrg-b-10 mov-mrg-b-0">To get in touch, visit our contact page or call</p>
                    <div class="mov-mrg-b-35" id="tel_footer">
                        <?php
                            $counter = 1;
                                foreach($telefonos as $key => $telefono):
                                    $sub_value = get_sub_field("telefono");
                                
                                    if ($tamanio > 1 && $counter!=$tamanio) {
                        ?>
                                    <a class="p-dir p-dir-bold" href=""><?= $telefono['telefono']; ?> - </a>
                                <?php
                                } else {
                                ?>
                                    <a class="p-dir p-dir-bold" href=""><?= $telefono['telefono']; ?></a>
                        <?php
                                }
                                $counter = $counter + 1;
                            endforeach;
                        ?>
                    </div>
                </div>
                <div class="mov-mrg-b-40">
                    <?php if ($direccion) : ?>
                        <p class="p-dir mrg-b-10 mov-mrg-b-0">Adress</p>
                        <a target="_blank" class="p-dir p-dir-bold" href="<?= $link_direccion; ?>"><?= $direccion; ?></a>
                    <?php endif; ?>
                </div>-->
                <div class="mov-mrg-b-49">
                    <?php if ($email) : ?>
                        <p class="p-dir mrg-b-10 mov-mrg-b-0">Email</p>
                        <a class="p-dir p-dir-bold" href="mailto:<?= $email; ?>"><?= $email; ?></a>
                    <?php endif; ?>
                </div>
            </div> 
            <div class="box-b">
                <!-- <div class="mov-mrg-b-49">
                    <?php if ($email) : ?>
                        <p class="p-dir mrg-b-10 mov-mrg-b-0">Email</p>
                        <a class="p-dir p-dir-bold" href="mailto:<?= $email; ?>"><?= $email; ?></a>
                    <?php endif; ?>
                </div> -->
                <?php if ($copyright) : ?>
                <p class="p-parraf color-beige-web"><?= $copyright; ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</footer>
