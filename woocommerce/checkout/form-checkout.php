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
<<<<<<< HEAD
<div class="div_checkout-dad">
	<div class="div_checkout-child-1">
		<form name="checkout" method="post" class="checkout woocommerce-checkout" action="<?php echo esc_url(wc_get_checkout_url()); ?>" enctype="multipart/form-data">

			<?php if ($checkout->get_checkout_fields()) : ?>

				<?php do_action('woocommerce_checkout_before_customer_details'); ?>

				<div class="col2-set" id="customer_details">
					<!-- <div class="col-1"> -->
					<?php do_action('woocommerce_checkout_billing'); ?>
					<!-- </div> -->

					<!-- <div class="col-2" style="padding:30px 30px; background:#FAF5E5;"> -->
					<!-- <?php do_action('woocommerce_checkout_shipping'); ?> -->

					<!-- </div> -->
				</div>

				<?php do_action('woocommerce_checkout_after_customer_details'); ?>

			<?php endif; ?>

			<?php do_action('woocommerce_checkout_before_order_review_heading'); ?>

			<!-- <h3 id="order_review_heading"><?php esc_html_e('Your order', 'woocommerce'); ?></h3> -->

			<?php do_action('woocommerce_checkout_before_order_review'); ?>

			<div id="order_review" class="woocommerce-checkout-review-order">
				<!-- <?php do_action('woocommerce_checkout_order_review'); ?> -->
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
=======
<div class="div_checkout-dad ">
	<section class="section-chk-1">
		<form name="checkout" method="post" class="checkout woocommerce-checkout"
			action="<?php echo esc_url(wc_get_checkout_url()); ?>" enctype="multipart/form-data">

			<?php if ($checkout->get_checkout_fields()): ?>

				<?php do_action('woocommerce_checkout_before_customer_details'); ?>

				<div class="col2-set flex-col" id="customer_details">
					<div class="col-1 w-100ext">
						<h2 class="color-beige">Checkout</h2>
						<div class="divider-checkout"></div>
						<div class="div-contact mb-60 ">
							<p class="p-titulo_box color-beige">
								<?= __("Contact Information", "kusi") ?>
							</p>
							<div class="div-checkbox">
								<input type="checkbox" checked> <span class="p-parraf color-beige">
									<?= __("Email me with news and offers", "kusi") ?>
								</span>
							</div>
						</div>
						<?php do_action('woocommerce_checkout_billing'); ?>
					</div>

					<div class="col-2 w-100ext">
						<?php do_action('woocommerce_checkout_shipping'); ?>

					</div>
					<div class="col-3 w-100ext">
						<!-- ERRORES DEL FORM -->
						<div id="div_errores_chk">
							<p class="ptext-simple red">
								<?= __("Mistakes", "kusi") ?>
							</p>
							<p id="p_errores" class="p-parraf red"></p>
						</div>
						<!-- BTN PARA VER FORM PAGO Y OTRO BTN -->
						<div class="div-btn-chk" style="margin-bottom:30px">
							<button class="btn-trans w-100 btn-rtnCart-chk">
								<?= __("Return to cart", "kusi") ?>
							</button>
							<a href="#" class="btn-beige w-100 btn-pay-chk save-data" onclick="return false;">
								<?= __("Pay", "kusi") ?>
							</a>
						</div>
						<div class="chk-checkout-section">

							<?php do_action('woocommerce_checkout_before_order_review_heading'); ?>

							<h3 id="order_review_heading">
								<?php esc_html_e('Your order', 'woocommerce'); ?>
							</h3>

							<?php do_action('woocommerce_checkout_before_order_review'); ?>

							<div id="order_review" class="woocommerce-checkout-review-order">
								<?php do_action('woocommerce_checkout_order_review'); ?>
							</div>

							<?php do_action('woocommerce_checkout_after_order_review'); ?>

						</div>
						<div class="chk-checkout-section 2">
						</div>
					</div>
				</div>
				<?php do_action('woocommerce_checkout_after_customer_details'); ?>

			<?php endif; ?>
		</form>

		<?php do_action('woocommerce_after_checkout_form', $checkout); ?>
	</section>
	<section class="section-chk-2">
		<?php
		echo do_shortcode('[woocommerce_cart]');
		?>
	</section>
>>>>>>> devJose
</div>