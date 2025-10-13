<div class="bg-beige contenedor_legales_principal is-not-navbar-transparent">
<?php
            $titulo = get_field("titulo_legal");

            ?>

            <h1 class="title-extra" style="margin-left: 9%;"><?php echo $titulo ?></h1>
   
    <div class="container-legales">
        <?php
  
            $contenido = get_field("contenido_legal");
            ?>


            <?php echo $contenido ?>


    </div>
</div>