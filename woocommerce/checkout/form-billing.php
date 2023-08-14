<?php

/**
 * Checkout billing information form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-billing.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.6.0
 * @global WC_Checkout $checkout
 */

defined('ABSPATH') || exit;
?>
<section>
	<div class="woocommerce-billing-fields">
		<?php if (wc_ship_to_billing_address_only() && WC()->cart->needs_shipping()) : ?>

			<!-- <h3><?php esc_html_e('Billing &amp; Shipping', 'woocommerce'); ?></h3> -->

		<?php else : ?>

			<!-- <h3><?php esc_html_e('Billing details', 'woocommerce'); ?></h3> -->
			<h2 class="color-beige"><?= __("¡Pay your", "kusi") ?> <br /> <?= __("product and", "kusi") ?> <br /> <?= __("enjoy!", "kusi") ?></h2>
			<div class="divider-checkout"></div>
			<div class="div-contact mb-60 ">
				<p class="p-titulo_box color-beige"><?= __("Contact Information", "kusi") ?></p>
				<div class="div-checkbox">
					<input type="checkbox" checked> <span class="p-parraf color-beige"><?= __("Email me with news and offers", "kusi") ?></span>
				</div>
			</div>
		<?php endif; ?>

		<?php do_action('woocommerce_before_checkout_billing_form', $checkout); ?>

		<div class="woocommerce-billing-fields__field-wrapper">
			<!-- <?php
					$fields = $checkout->get_checkout_fields('billing');

					foreach ($fields as $key => $field) {
						woocommerce_form_field($key, $field, $checkout->get_value($key));
					}
					?> -->
			<!-- FORM -->
			<?php
			$fields = $checkout->get_checkout_fields('billing');

			echo '<div class="custom-form-wrapper">';
			echo '<p class="p-titulo_box color-beige">' . __("Shipping address", "kusi") . '</p>';
			// Primera fila
			echo '<div class="row">';
			echo '<div class="column">';
			$field = $fields['billing_country'];
			$field['placeholder'] = $field['label']; // Utilizar el label como placeholder
			$field['label'] = false; // Eliminar el label
			woocommerce_form_field('billing_country', $field, $checkout->get_value('billing_country'));
			echo '</div>';
			echo '</div>';

			// Segunda fila
			echo '<div class="row" id="name">';
			echo '<div class="column">';
			$field = $fields['billing_first_name'];
			// $field['placeholder'] = $field['label'];
			$field['placeholder'] = __("First name", "kusi");
			$field['label'] = false;
			woocommerce_form_field('billing_first_name', $field, $checkout->get_value('billing_first_name'));
			echo '</div>';
			echo '<div class="column">';
			$field = $fields['billing_last_name'];
			// $field['placeholder'] = $field['label'];
			$field['placeholder'] = __("Last name", "kusi");
			$field['label'] = false;
			woocommerce_form_field('billing_last_name', $field, $checkout->get_value('billing_last_name'));
			echo '</div>';
			echo '</div>';


			// Tercera fila
			echo '<div class="row addressphone">';
			echo '<div class="column">';
			$field = $fields['billing_address_1'];
			// $field['placeholder'] = $field['label'];
			$field['placeholder'] = __("Address", "kusi");
			$field['label'] = false;
			woocommerce_form_field('billing_address_1', $field, $checkout->get_value('billing_address_1'));
			echo '</div>';
			echo '</div>';

			// Cuarta fila
			echo '<div class="row addressphone">';
			echo '<div class="column">';
			$field = $fields['billing_address_2'];
			// $field['placeholder'] = $field['label'];
			$field['placeholder'] = __("Appartment, suite, unit, etc. (optional)", "kusi");
			$field['label'] = false;
			woocommerce_form_field('billing_address_2', $fields, $checkout->get_value('billing_address_2'));
			echo '</div>';
			echo '</div>';

			// Quinta fila
			echo '<div class="row div-city">';
			echo '<div class="column">';
			$field = $fields['billing_city'];
			// $field['placeholder'] = $field['label'];
			$field['placeholder'] = __("City", "kusi");
			$field['label'] = false;
			woocommerce_form_field('billing_city', $fields, $checkout->get_value('billing_city'));
			echo '</div>';
			echo '<div class="column">';
			$field = $fields['billing_state'];
			$field['placeholder'] = $field['label'];
			$field['label'] = false;
			woocommerce_form_field('billing_state', $fields, $checkout->get_value('billing_state'));
			echo '</div>';
			echo '<div class="column">';
			$field = $fields['billing_postcode'];
			// $field['placeholder'] = $field['label'];
			$field['placeholder'] = __("Zip code", "kusi");
			$field['label'] = false;
			woocommerce_form_field('billing_postcode', $fields, $checkout->get_value('billing_postcode'));
			echo '</div>';
			echo '</div>';


			// Sexta fila

			echo '<div class="row addressphone">';
			echo '<div class="column">';
			$field = $fields['billing_phone'];
			// $field['placeholder'] = $field['label'];
			$field['placeholder'] = __("Phone", "kusi");
			$field['label'] = false;
			woocommerce_form_field('billing_phone', $field, $checkout->get_value('billing_phone'));
			echo '</div>';
			echo '</div>';

			// Septima fila

			echo '<div class="row addressphone">';
			echo '<div class="column">';
			$field = $fields['billing_email'];
			// $field['placeholder'] = $field['label'];
			$field['placeholder'] = __("Email address", "kusi");
			$field['label'] = false;
			woocommerce_form_field('billing_email', $field, $checkout->get_value('billing_email'));
			echo '</div>';
			echo '</div>';

			echo '</div>';

			?>
			<!-- END FORM -->
		</div>
		<!-- ERRORES DEL FORM -->
		<div id="div_errores_chk">
			<p class="ptext-simple red"><?= __("Mistakes", "kusi") ?></p>
			<p id="p_errores" class="p-parraf red"></p>
		</div>

		<!-- BTN PARA VER FORM PAGO Y OTRO BTN -->
		<div class="div-btn-chk" style="margin-bottom:30px">
			<button class="btn-trans w-100 btn-rtnCart-chk"><?= __("Return to cart", "kusi") ?></button>
			<a href="#" class="btn-beige w-100 btn-pay-chk" onclick="return false;"><?= __("Pay", "kusi") ?></a>
		</div>
		<?php do_action('woocommerce_after_checkout_billing_form', $checkout); ?>
	</div>
	<!-- END ERRORES -->
</section>
<?php if (!is_user_logged_in() && $checkout->is_registration_enabled()) : ?>
	<div class="woocommerce-account-fields">
		<?php if (!$checkout->is_registration_required()) : ?>

			<p class="form-row form-row-wide create-account">
				<label class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox">
					<input class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox" id="createaccount" <?php checked((true === $checkout->get_value('createaccount') || (true === apply_filters('woocommerce_create_account_default_checked', false))), true); ?> type="checkbox" name="createaccount" value="1" /> <span><?php esc_html_e('Create an account?', 'woocommerce'); ?></span>
				</label>
			</p>

		<?php endif; ?>

		<?php do_action('woocommerce_before_checkout_registration_form', $checkout); ?>

		<?php if ($checkout->get_checkout_fields('account')) : ?>

			<div class="create-account">
				<?php foreach ($checkout->get_checkout_fields('account') as $key => $field) : ?>
					<?php woocommerce_form_field($key, $field, $checkout->get_value($key)); ?>
				<?php endforeach; ?>
				<div class="clear"></div>
			</div>

		<?php endif; ?>

		<?php do_action('woocommerce_after_checkout_registration_form', $checkout); ?>
	</div>
<?php endif; ?>