<?php

/**
 * Checkout Form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-checkout.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.5.0
 */

if (!defined('ABSPATH')) {
	exit;
}

do_action('woocommerce_before_checkout_form', $checkout);

// If checkout registration is disabled and not logged in, the user cannot checkout.
if (!$checkout->is_registration_enabled() && $checkout->is_registration_required() && !is_user_logged_in()) {
	echo esc_html(apply_filters('woocommerce_checkout_must_be_logged_in_message', __('You must be logged in to checkout.', 'woocommerce')));
	return;
}

?>
<div class="div_checkout-dad is-not-navbar-transparent">
	<div class="div_checkout-child-1">
		<form name="checkout" method="post" class="checkout woocommerce-checkout" action="<?php echo esc_url(wc_get_checkout_url()); ?>" enctype="multipart/form-data" onsubmit="cleanFormChk()">

			<h2 class="color-beige"><?= __("¡Pay your","kusi")?> <br /> <?= __("product and","kusi")?> <br /> <?= __("enjoy!","kusi")?></h2>
			<div class="divider-checkout"></div>
			<div class="div-contact mb-60 ">
				<p class="p-titulo_box color-beige"><?= __("Contact Information","kusi")?></p>
				<!-- <input type="text" id="ipt-mailphone" class="p-parraf" placeholder="<?= __("Email or mobile phone number","kusi")?>"> -->
				<div class="div-checkbox">
					<input type="checkbox" checked> <span class="p-parraf color-beige"><?= __("Email me with news and offers","kusi")?></span>
				</div>

				<!-- BTNS PARA COMPRA RAPIDA 
				<p class="p-parraf color-beige mt-60">Express checkout</p>-->
				<!-- <div class="div-express">
					<input type="radio" name="opcion" id="4" value="PayPal"><label for="4" class="ptext-simple color-beige-web pir">PayPal</label>
					<input type="radio" name="opcion" id="3" value="AmazonPay"><label for="3" class="ptext-simple color-beige-web pir">AmazonPay</label>
					<input type="radio" name="opcion" id="2" value="GPay"><label for="2" class="ptext-simple color-beige-web pir">GPay</label>
					<input type="radio" name="opcion" id="1" value="ApplePay"><label for="1" class="ptext-simple color-beige-web pir">ApplePay</label>
				</div> -->

			</div>

			<?php if ($checkout->get_checkout_fields()) : ?>

				<?php do_action('woocommerce_checkout_before_customer_details'); ?>


				<!-- <div class="col2-set" id="customer_details"> -->
				<!-- <div class="col-1"> -->
				<?php do_action('woocommerce_checkout_billing'); ?>
				<!-- </div> -->

				<!-- <div class="col-2"> -->
				<!-- <?php do_action('woocommerce_checkout_shipping'); ?> -->
				<!-- </div> -->
				<!-- </div> -->

				<!-- ERRORES DEL FORM -->
				<div id="div_errores_chk">
					<p class="ptext-simple red"><?= __("Mistakes","kusi")?></p>
					<p id="p_errores" class="p-parraf red"></p>
				</div>

				<!-- BTN PARA VER FORM PAGO Y OTRO BTN -->
				<div class="div-btn-chk" style="margin-bottom:30px">
					<button class="btn-trans w-100 btn-rtnCart-chk"><?= __("Return to cart","kusi")?></button>
					<a href="#" class="btn-beige w-100 btn-pay-chk" onclick="return false;"><?= __("Pay","kusi")?></a>
				</div>
<div>
	<button id="fresh">Refresh</button>
</div>
				<?php do_action('woocommerce_checkout_after_customer_details'); ?>

			<?php endif; ?>

			<?php do_action('woocommerce_checkout_before_order_review_heading'); ?>

			<!-- <h3 id="order_review_heading"><?php esc_html_e('Your order', 'woocommerce'); ?></h3> -->

			<?php do_action('woocommerce_checkout_before_order_review'); ?>

			<div id="order_review" class="woocommerce-checkout-review-order">
				<?php do_action('woocommerce_checkout_order_review'); ?>
			</div>

			<?php do_action('woocommerce_checkout_after_order_review'); ?>

		</form>

		<?php do_action('woocommerce_after_checkout_form', $checkout); ?>
	</div>
	<div class="div_checkout-child-2">
		<?php
		echo do_shortcode('[woocommerce_cart]');
		?>
	</div>
</div>