<?php
/**
 * WooCommerce workspace settings and guided setup.
 *
 * @package CROBuddy
 * @since 0.10.0
 */

defined( 'ABSPATH' ) || exit;

/** Stable section keys are also the save allowlist. */
function crobuddy_settings_sections(): array {
	return array(
		'overview'   => __( 'Overview', 'cro-buddy' ),
		'storefront' => __( 'Storefront', 'cro-buddy' ),
		'products'   => __( 'Product pages', 'cro-buddy' ),
		'checkout'   => __( 'Cart & checkout', 'cro-buddy' ),
		'offers'     => __( 'Offers', 'cro-buddy' ),
		'privacy'    => __( 'Social proof', 'cro-buddy' ),
	);
}

/** Return settings owned by one section; absent controls in other sections must survive. */
function crobuddy_settings_section_keys( string $section ): array {
	$keys = array(
		'storefront' => array( 'promo_enabled', 'promo_text', 'promo_code', 'promo_background', 'instant_search', 'category_navigation', 'footer_policies', 'wishlist' ),
		'products'   => array( 'product_guidance', 'sticky_cart', 'sale_percentage', 'stock_threshold', 'reassurance_one', 'reassurance_two', 'reassurance_three' ),
		'checkout'   => array( 'checkout_labels', 'checkout_trust', 'post_purchase_account', 'mobile_sticky_checkout', 'free_shipping_threshold' ),
		'offers'     => array( 'offer_funnel', 'offer_placement', 'upsell_product_id', 'upsell_discount', 'upsell_countdown', 'downsell_product_id', 'downsell_discount', 'downsell_countdown' ),
		'privacy'    => array( 'recent_sales', 'social_proof_show_names', 'social_proof_days' ),
	);
	return $keys[ $section ] ?? array();
}

/** Scope only authenticated Settings API submissions; normal programmatic updates stay unchanged. */
function crobuddy_scope_settings_input( array $input ): array {
	if ( ! isset( $_POST['crobuddy_settings_section'] ) ) {
		return $input;
	}
	$section = is_string( $_POST['crobuddy_settings_section'] ) ? sanitize_key( wp_unslash( $_POST['crobuddy_settings_section'] ) ) : '';
	$nonce   = isset( $_POST['_wpnonce'] ) && is_string( $_POST['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ) : '';
	$keys    = crobuddy_settings_section_keys( $section );
	if ( ! $keys || ! current_user_can( 'manage_woocommerce' ) || ! wp_verify_nonce( $nonce, 'crobuddy_settings_group-options' ) ) {
		add_settings_error( 'crobuddy_settings', 'invalid_section', __( 'Settings were not saved. Reload the section and try again.', 'cro-buddy' ) );
		return crobuddy_settings();
	}
	$current = crobuddy_settings();
	foreach ( $keys as $key ) {
		// Each key is rendered by this section; a missing checkbox means off.
		$current[ $key ] = $input[ $key ] ?? 0;
	}
	return $current;
}

/** Current, local requirements; never present a version check as a full compatibility certification. */
function crobuddy_environment_checks(): array {
	$checks = array(
		'wordpress' => array( 'label' => __( 'WordPress', 'cro-buddy' ), 'version' => get_bloginfo( 'version' ), 'minimum' => '7.1' ),
		'php'       => array( 'label' => __( 'PHP', 'cro-buddy' ), 'version' => PHP_VERSION, 'minimum' => '7.4' ),
		'woo'       => array( 'label' => __( 'WooCommerce', 'cro-buddy' ), 'version' => defined( 'WC_VERSION' ) ? WC_VERSION : '', 'minimum' => '11.1' ),
	);
	foreach ( $checks as &$check ) {
		$check['ok'] = '' !== $check['version'] && version_compare( $check['version'], $check['minimum'], '>=' );
	}
	unset( $check );
	return $checks;
}

/** Build a bookmarkable section link. */
function crobuddy_section_url( string $section ): string {
	return add_query_arg( array( 'page' => 'cro-buddy', 'section' => $section ), admin_url( 'admin.php' ) );
}

/** Render checks and setup actions using observed site state. */
function crobuddy_render_overview(): void {
	$settings = crobuddy_settings();
	?>
	<section class="crobuddy-settings-card"><h2><?php esc_html_e( 'Compatibility checks', 'cro-buddy' ); ?></h2>
	<p><?php esc_html_e( 'Version checks inspect installed requirements locally. Test storefront behavior with your active theme and extensions before deployment.', 'cro-buddy' ); ?></p>
	<table class="widefat striped"><thead><tr><th><?php esc_html_e( 'Component', 'cro-buddy' ); ?></th><th><?php esc_html_e( 'Installed', 'cro-buddy' ); ?></th><th><?php esc_html_e( 'Required / recommended', 'cro-buddy' ); ?></th><th><?php esc_html_e( 'Status', 'cro-buddy' ); ?></th></tr></thead><tbody>
	<?php foreach ( crobuddy_environment_checks() as $check ) : ?>
	<tr><th scope="row"><?php echo esc_html( $check['label'] ); ?></th><td><?php echo esc_html( $check['version'] ?: __( 'Not active', 'cro-buddy' ) ); ?></td><td><?php echo esc_html( $check['minimum'] . ( false === ( $check['required'] ?? true ) ? __( ' (recommended)', 'cro-buddy' ) : '' ) ); ?></td><td><?php echo esc_html( $check['ok'] ? __( 'Meets minimum', 'cro-buddy' ) : ( false === ( $check['required'] ?? true ) ? __( 'Older parent — testing allowed', 'cro-buddy' ) : __( 'Needs attention', 'cro-buddy' ) ) ); ?></td></tr>
	<?php endforeach; ?>
	</tbody></table><p><a class="button" href="<?php echo esc_url( crobuddy_section_url( 'overview' ) ); ?>"><?php esc_html_e( 'Run checks again', 'cro-buddy' ); ?></a></p>
	</section>
	<section class="crobuddy-settings-card"><h2><?php esc_html_e( 'Your setup', 'cro-buddy' ); ?></h2><p><?php esc_html_e( 'Review the essentials first. Offers and recent-purchase proof are optional.', 'cro-buddy' ); ?></p>
	<?php foreach ( array( 'storefront' => __( 'Review promotion, search and policy links', 'cro-buddy' ), 'products' => __( 'Review product guidance and purchase controls', 'cro-buddy' ), 'checkout' => __( 'Review cart and checkout features', 'cro-buddy' ), 'offers' => __( 'Configure optional upsell and downsell offers', 'cro-buddy' ), 'privacy' => __( 'Configure recent purchases and review testimonials', 'cro-buddy' ) ) as $key => $label ) : ?>
	<div class="crobuddy-setup-row"><span><?php echo esc_html( $label ); ?></span><a class="button" href="<?php echo esc_url( crobuddy_section_url( $key ) ); ?>"><?php esc_html_e( 'Review settings', 'cro-buddy' ); ?></a></div>
	<?php endforeach; ?>
	<p class="description"><?php echo esc_html( ! empty( $settings['offer_funnel'] ) ? __( 'Offers are enabled. Review product availability before sharing your store.', 'cro-buddy' ) : __( 'Offers are off. Enabling them is a separate choice.', 'cro-buddy' ) ); ?></p></section>
	<?php
}

/** Render a standard labeled text or number field with native browser validation. */
function crobuddy_workspace_field( string $key, string $label, array $settings, string $type = 'text', string $help = '', string $max = '' ): void {
	?>
	<tr><th scope="row"><label for="crobuddy-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th><td><input class="regular-text" type="<?php echo esc_attr( $type ); ?>" id="crobuddy-<?php echo esc_attr( $key ); ?>" name="crobuddy_settings[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( (string) $settings[ $key ] ); ?>" <?php if ( 'number' === $type ) : ?>min="0" step="<?php echo 'free_shipping_threshold' === $key ? '0.01' : '1'; ?>"<?php endif; ?> <?php if ( '' !== $max ) : ?>max="<?php echo esc_attr( $max ); ?>"<?php endif; ?> aria-describedby="crobuddy-<?php echo esc_attr( $key ); ?>-help"><p class="description" id="crobuddy-<?php echo esc_attr( $key ); ?>-help"><?php echo esc_html( $help ); ?></p></td></tr>
	<?php
}

/** Render the persistent sidebar and only the selected section's settings. */
function crobuddy_render_workspace(): void {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	$sections = crobuddy_settings_sections();
	// Read-only, allowlisted navigation; Settings API saves enforce capability and nonce.
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$section  = isset( $_GET['section'] ) && is_string( $_GET['section'] ) ? sanitize_key( wp_unslash( $_GET['section'] ) ) : 'overview';
	$section  = isset( $sections[ $section ] ) ? $section : 'overview';
	$settings = crobuddy_settings();
	?>
	<div class="wrap crobuddy-admin-workspace"><header class="crobuddy-workspace-header"><h1><?php esc_html_e( 'CRO Buddy', 'cro-buddy' ); ?></h1><p><?php esc_html_e( 'Conversion features for your WooCommerce store.', 'cro-buddy' ); ?></p></header>
	<?php settings_errors(); ?>
	<div class="crobuddy-workspace-layout"><nav class="crobuddy-workspace-nav" aria-label="<?php esc_attr_e( 'CRO Buddy settings', 'cro-buddy' ); ?>">
	<?php foreach ( $sections as $key => $label ) : ?><a href="<?php echo esc_url( crobuddy_section_url( $key ) ); ?>" <?php if ( $section === $key ) : ?>aria-current="page"<?php endif; ?>><?php echo esc_html( $label ); ?></a><?php endforeach; ?>
	<?php if ( current_user_can( 'edit_theme_options' ) ) : ?><a href="<?php echo esc_url( admin_url( 'site-editor.php' ) ); ?>"><?php esc_html_e( 'Edit store design ↗', 'cro-buddy' ); ?></a><?php endif; ?></nav>
	<main class="crobuddy-workspace-main" id="crobuddy-workspace-main"><h2 class="crobuddy-section-title"><?php echo esc_html( $sections[ $section ] ); ?></h2>
	<?php if ( 'overview' === $section ) : crobuddy_render_overview(); ?>
	<?php elseif ( ! function_exists( 'wc_get_product' ) ) : ?><div class="notice notice-warning inline"><p><?php esc_html_e( 'Activate WooCommerce to configure storefront features. Your saved settings have been kept.', 'cro-buddy' ); ?></p></div>
	<?php else : ?>
	<div class="crobuddy-editor-layout<?php echo 'offers' === $section ? ' crobuddy-has-preview' : ''; ?>"><div>
	<form method="post" action="options.php" id="crobuddy-section-settings" data-crobuddy-dirty-form>
	<?php settings_fields( 'crobuddy_settings_group' ); ?>
	<input type="hidden" name="crobuddy_settings_section" value="<?php echo esc_attr( $section ); ?>">
	<section class="crobuddy-settings-card"><h3><?php echo esc_html( 'privacy' === $section ? __( 'Recent purchases', 'cro-buddy' ) : $sections[ $section ] ); ?></h3><table class="form-table" role="presentation">
	<?php
	switch ( $section ) {
		case 'storefront':
			foreach ( array( 'promo_enabled' => __( 'Promotion strip', 'cro-buddy' ), 'instant_search' => __( 'Instant product search', 'cro-buddy' ), 'category_navigation' => __( 'Shop category navigation', 'cro-buddy' ), 'footer_policies' => __( 'Footer policy links', 'cro-buddy' ), 'wishlist' => __( 'Browser wishlist', 'cro-buddy' ) ) as $key => $label ) { crobuddy_checkbox_row( $key, $label, $settings ); }
			echo '<p class="description">' . esc_html__( 'Promotion strip adds a highlighted store notice. Browser wishlist adds a link beside the native header cart controls. Enabling wishlist creates or reuses a published page; saved items stay in the visitor’s browser.', 'cro-buddy' ) . '</p>';
			?>
			<tr><th scope="row"><label for="crobuddy-promo-background"><?php esc_html_e( 'Promotion background', 'cro-buddy' ); ?></label></th><td>
			<input type="text" id="crobuddy-promo-background" class="crobuddy-color-picker" name="crobuddy_settings[promo_background]" value="<?php echo esc_attr( $settings['promo_background'] ); ?>">
			<p class="description"><?php esc_html_e( 'Choose a custom background, or clear it to follow the parent theme accent. Text color adjusts automatically for contrast.', 'cro-buddy' ); ?></p>
			</td></tr>
			<?php
			crobuddy_workspace_field( 'promo_text', __( 'Promotion text', 'cro-buddy' ), $settings );
			crobuddy_workspace_field( 'promo_code', __( 'Coupon code', 'cro-buddy' ), $settings, 'text', __( 'Optional. Use a real coupon configured in WooCommerce.', 'cro-buddy' ) );
			break;
		case 'products':
			crobuddy_checkbox_row( 'product_guidance', __( 'Product guidance: stock, countdown, reassurance and reviews', 'cro-buddy' ), $settings );
			crobuddy_checkbox_row( 'sticky_cart', __( 'Sticky add to cart', 'cro-buddy' ), $settings );
			crobuddy_checkbox_row( 'sale_percentage', __( 'Percentage sale badge', 'cro-buddy' ), $settings );
			crobuddy_workspace_field( 'stock_threshold', __( 'Low-stock threshold', 'cro-buddy' ), $settings, 'number', __( 'Uses real managed stock. Set to 0 to hide low-stock guidance.', 'cro-buddy' ), '100' );
			foreach ( array( 'reassurance_one', 'reassurance_two', 'reassurance_three' ) as $index => $key ) { crobuddy_workspace_field( $key, sprintf( /* translators: %d: reassurance point number. */ __( 'Reassurance point %d', 'cro-buddy' ), $index + 1 ), $settings, 'text', __( 'Use accurate delivery, returns or support information.', 'cro-buddy' ) ); }
			break;
		case 'checkout':
			crobuddy_checkbox_row( 'checkout_labels', __( 'Required and optional checkout field labels', 'cro-buddy' ), $settings );
			foreach ( array( 'checkout_trust' => __( 'Cart pre-checkout guidance', 'cro-buddy' ), 'post_purchase_account' => __( 'Post-purchase account invitation', 'cro-buddy' ), 'mobile_sticky_checkout' => __( 'Sticky native checkout actions on mobile', 'cro-buddy' ) ) as $key => $label ) { crobuddy_checkbox_row( $key, $label, $settings ); }
			crobuddy_workspace_field( 'free_shipping_threshold', __( 'Free-shipping threshold', 'cro-buddy' ), $settings, 'number', __( 'Match an actual shipping method. Set to 0 to hide progress; this does not configure shipping rates.', 'cro-buddy' ) );
			break;
		case 'offers':
			require CROBUDDY_PATH . 'includes/admin-offers.php';
			break;
		case 'privacy':
			crobuddy_checkbox_row( 'recent_sales', __( 'Recent-purchase social proof', 'cro-buddy' ), $settings );
			crobuddy_checkbox_row( 'social_proof_show_names', __( 'Show customer first names', 'cro-buddy' ), $settings );
			crobuddy_workspace_field( 'social_proof_days', __( 'Recent-purchase window (days)', 'cro-buddy' ), $settings, 'number', __( 'Uses processing and completed orders only. Keep names off unless your privacy policy and consent basis permit them.', 'cro-buddy' ), '365' );
			break;
	}
	?>
	</table></section>
	<?php submit_button( __( 'Save changes', 'cro-buddy' ) ); ?><p class="crobuddy-save-status" role="status" aria-live="polite"></p>
	</form>
	<?php if ( 'privacy' === $section ) : require CROBUDDY_PATH . 'includes/admin-reviews.php'; endif; ?>
	<?php if ( 'checkout' === $section ) : ?><section class="crobuddy-settings-card"><?php crobuddy_render_checkout_settings(); ?></section><?php endif; ?>
	</div>
	<?php if ( 'offers' === $section ) : crobuddy_render_offer_preview( $settings ); endif; ?>
	</div>
	<?php endif; ?>
	</main></div></div>
	<?php
}

/** Catalog-backed preview, explicitly based on saved settings. */
function crobuddy_render_offer_preview( array $settings ): void {
	$id      = absint( $settings['upsell_product_id'] );
	$product = $id ? wc_get_product( $id ) : false;
	$issue   = crobuddy_offer_product_issue( $id, true );
	?>
	<aside class="crobuddy-settings-card crobuddy-offer-preview" aria-label="<?php esc_attr_e( 'Saved offer preview', 'cro-buddy' ); ?>"><h3><?php esc_html_e( 'Saved offer preview', 'cro-buddy' ); ?></h3><p class="description"><?php esc_html_e( 'Save changes to refresh this preview. Storefront layout follows your active theme.', 'cro-buddy' ); ?></p>
	<?php if ( $issue ) : ?><p><?php echo esc_html( crobuddy_offer_product_issue_message( $issue ) ); ?></p>
	<?php elseif ( $product ) : ?>
	<?php echo wp_kses_post( $product->get_image( 'woocommerce_thumbnail' ) ); ?><h4><?php echo esc_html( $product->get_name() ); ?></h4>
	<p><?php echo wp_kses_post( wc_price( wc_get_price_to_display( $product, array( 'price' => (float) $product->get_price() * ( 1 - (float) $settings['upsell_discount'] / 100 ) ) ) ) ); ?></p>
	<p><?php echo esc_html( ! empty( $settings['offer_funnel'] ) ? __( 'Offers enabled', 'cro-buddy' ) : __( 'Offers off', 'cro-buddy' ) ); ?></p>
	<?php endif; ?></aside>
	<?php
}
