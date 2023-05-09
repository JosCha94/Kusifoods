<div class="bg-beige">

    <div class="container-legales">
        <?php
            $titulo = get_field("titulo_legal");
            $contenido = get_field("contenido_legal");
            ?>

            <h1 class="color-negro"><?php echo $titulo ?></h1>
            <?php echo $contenido ?>


    </div>
</div>