<?php

/**
 * Thankyou page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/thankyou.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.7.0
 */

defined('ABSPATH') || exit;
?>

<div class="woocommerce-order">

	<?php
	if ($order) :

		do_action('woocommerce_before_thankyou', $order->get_id());
	?>

		<?php if ($order->has_status('failed')) : ?>

			<p class="woocommerce-notice woocommerce-notice--error woocommerce-thankyou-order-failed"><?php esc_html_e('Unfortunately your order cannot be processed as the originating bank/merchant has declined your transaction. Please attempt your purchase again.', 'woocommerce'); ?></p>

			<p class="woocommerce-notice woocommerce-notice--error woocommerce-thankyou-order-failed-actions">
				<a href="<?php echo esc_url($order->get_checkout_payment_url()); ?>" class="button pay"><?php esc_html_e('Pay', 'woocommerce'); ?></a>
				<?php if (is_user_logged_in()) : ?>
					<a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>" class="button pay"><?php esc_html_e('My account', 'woocommerce'); ?></a>
				<?php endif; ?>
			</p>

		<?php else : ?>

			<p class="woocommerce-notice woocommerce-notice--success woocommerce-thankyou-order-received"><?php echo apply_filters('woocommerce_thankyou_order_received_text', esc_html__('Thank you. Your order has been received.', 'woocommerce'), $order); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped 
																											?></p>

			<ul class="woocommerce-order-overview woocommerce-thankyou-order-details order_details">

				<li class="woocommerce-order-overview__order order">
					<?php esc_html_e('Order number:', 'woocommerce'); ?>
					<strong><?php echo $order->get_order_number(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped 
							?></strong>
				</li>

				<li class="woocommerce-order-overview__date date">
					<?php esc_html_e('Date:', 'woocommerce'); ?>
					<strong><?php echo wc_format_datetime($order->get_date_created()); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped 
							?></strong>
				</li>

				<?php if (is_user_logged_in() && $order->get_user_id() === get_current_user_id() && $order->get_billing_email()) : ?>
					<li class="woocommerce-order-overview__email email">
						<?php esc_html_e('Email:', 'woocommerce'); ?>
						<strong><?php echo $order->get_billing_email(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped 
								?></strong>
					</li>
				<?php endif; ?>

				<li class="woocommerce-order-overview__total total">
					<?php esc_html_e('Total:', 'woocommerce'); ?>
					<strong><?php echo $order->get_formatted_order_total(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped 
							?></strong>
				</li>

				<?php if ($order->get_payment_method_title()) : ?>
					<li class="woocommerce-order-overview__payment-method method">
						<?php esc_html_e('Payment method:', 'woocommerce'); ?>
						<strong><?php echo wp_kses_post($order->get_payment_method_title()); ?></strong>
					</li>
				<?php endif; ?>

			</ul>
		<?php endif; ?>

		<?php do_action('woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id()); ?>
		<?php do_action('woocommerce_thankyou', $order->get_id()); ?>

		<div class="thankyou-2">
			<div class="w-50thanks">
				<!-- <?php
				// Obtiene la información del pedido actual
				$order_id = absint(get_query_var('order-received'));
				$order = wc_get_order($order_id);

				// Muestra la dirección de facturación si existe
				if ($order) {
					$billing_address = $order->get_formatted_billing_address();
					echo '<h2>' . __("Billing Address", "kusi") . '</h2>';
					echo '<p>' . $billing_address . '</p>';
				}
				?> -->
		<table class="default">
			<?php
			if ($order) {
				$billing_address = $order->get_formatted_billing_address();
				echo '<tr>';
				echo '<th><h2>' . __("Billing Address", "kusi") . '</h2></th>';
				echo '</tr>';
				echo '<tr>';
				echo '<td><p>' . $billing_address . '</p></td>';
				echo '</tr>';
			}
			?>
		</table>
			</div>
			<div class="w-50thanks">
				<!-- <?php
				// Obtiene la información del pedido actual
				$order_id = absint(get_query_var('order-received'));
				$order2 = wc_get_order($order_id);

				// Muestra la dirección de envío si existe
				if ($order2) {
					$shipping_address = $order->get_formatted_shipping_address();
					echo '<h2>' . __("Shipping Address", "kusi") . '</h2>';
					echo '<p>' . $shipping_address . '</p>';
				}
				?> -->
						<table class="default">
			<?php
			if ($order2) {
				$shipping_address = $order->get_formatted_shipping_address();
				echo '<tr>';
				echo '<th><h2>' . __("Shipping Address", "kusi") . '</th></h2>';
				echo '</tr>';
				echo '<tr>';
				echo '<td><p>' . $shipping_address . '</p></td>';
				echo '</tr>';
			}
			?>
		</table>
			</div>
		</div>



	<?php else : ?>

		<p class="woocommerce-notice woocommerce-notice--success woocommerce-thankyou-order-received"><?php echo apply_filters('woocommerce_thankyou_order_received_text', esc_html__('Thank you. Your order has been received.', 'woocommerce'), null); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped 
																										?></p>

	<?php endif; ?>

	<div class="div-btn-home">
		<a href="<?= home_url(); ?>" class="btn-trans"><?= __("Return to home", "kusi") ?></a>
	</div>
</div>