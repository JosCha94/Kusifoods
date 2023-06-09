<?php

function get_cart_product_counter_handler()
{
  try {
    if (isset($_POST)) {
      $total = WC()->cart->get_cart_contents_count();
      return wp_send_json_success(['total' => $total]);
    } else {
      return  wp_send_json_error('Bad request', 400);
    }
  } catch (\Throwable $th) {
    return  wp_send_json_error($th->getMessage(), 500);
  }
}
