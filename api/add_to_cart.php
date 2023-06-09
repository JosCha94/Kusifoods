<?php
function add_to_cart_handler()
{
  try {
    if (isset($_POST['product_id'])) {
      $product_id = intval($_POST['product_id']);
      $quantity = 1; // Cantidad del producto

      // Añadir el producto al carrito
      WC()->cart->add_to_cart($product_id, $quantity);

      // Devolver los fragmentos del carrito actualizados
      wc_clear_notices();
      $response = ['count' => WC()->cart->get_cart_contents_count()];

      // Devolver la respuesta como JSON
      wp_send_json_success($response);
    } else {
      wp_send_json_error('Not product Provider.', 400);
    }
  } catch (\Throwable $th) {
    return wp_send_json_error($th->getMessage(), 500);
  }
}
