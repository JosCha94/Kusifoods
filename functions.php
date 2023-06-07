<?php

if (!defined('ABSPATH')) {
  exit; // Exit if accessed directly.
}

require(__DIR__ . "/core/core.php");
require(__DIR__ . "/core/utils.php");

WpDevKit::load_env();

new WpDevKit();
