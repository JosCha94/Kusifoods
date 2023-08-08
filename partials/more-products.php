<section class="more-products more-story" style="background-color:#EAD2AA">
  <div class="container-lg">
    <h2 class="color-negro"><?= __("More Products","kusi")?></h2>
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
            <a href="<?= the_permalink($product->ID) ?>">
              <?php echo wp_get_attachment_image(get_post_thumbnail_id($product->ID), 'single-post-thumbnail', false, [
                'class' => 'img-more-products',
                'data-id' => $loop->post->ID
              ]); ?>
            </a>
            <div class="part-desc">
              <a href="<?= the_permalink($product->ID) ?>" class="title-pdct">
                <p class="title_more mrg-b-13"><?php echo get_the_title() ?></p>
              </a>
              <p class="price_more mrg-b-30"><?php echo $product->get_price_html(); ?></p>

              <?php if ($product->get_stock_status() != 'outofstock') {
                woocommerce_template_loop_add_to_cart($loop->post, $product);
              } else {
              ?>
                <a class="btn-negro w-button btn-r" href="#" onclick="return false;" tabindex="0"><?= __("Out of Stock","kusi")?></a>
              <?php
              }; ?>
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