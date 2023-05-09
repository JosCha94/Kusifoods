<?php
$texto_color_1= get_field("texto_color_1");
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
    <a  class="scroll-down" href="">
    <img src="<?php echo home_url(); ?>/wp-content/uploads/2023/05/SCROLL.png" alt="">
    </a>

</section>