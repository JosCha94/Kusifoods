<?php

function get_image($id, $size = 'full', $attr = [])
{
  if (is_array($id)) {
    return wp_get_attachment_image($id['ID'], $size, false, $attr);
  } else {
    return wp_get_attachment_image($id, $size, false, $attr);
  }
}


function single_product_gallery($ids = [])
{
  $mobile_images = [];
  $desktop_images = [];

  // array_map(function ($id) use ($mobile_images, $desktop_images) {
  //   $is_mobile = wp_get_attachment_caption($id);
  //   if ($is_mobile && $is_mobile == 'movil') {
  //     array_push($mobile_images, $id);
  //   } else {
  //     array_push($desktop_images, $id);
  //   }
  // }, $ids);

  foreach ($ids as $id) {
    $is_mobile = wp_get_attachment_caption($id);
    if ($is_mobile && $is_mobile == 'movil') {
      array_push($mobile_images, $id);
    } else {
      array_push($desktop_images, $id);
    }
  }

  return [
    'mobile_images' => $mobile_images,
    'desktop_images' => $desktop_images
  ];
}


function get_data(string $key, array $data, $default = null)
{
  if (array_key_exists($key, $data)) return $data[$key];
  if ($default) return $default;
  return null;
}


function get_public_asset(string $path = '')
{
  return get_stylesheet_directory_uri() . '/public' . $path;
}
