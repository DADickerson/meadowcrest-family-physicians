<?php
/**
 * ACF Pro requirement and the Site Settings options page.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_notices', function () {
	if ( function_exists( 'acf_add_options_page' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	echo '<div class="notice notice-error"><p><strong>Meadowcrest theme:</strong> ' .
		esc_html__( 'Advanced Custom Fields PRO must be installed and active. Page sections, Site Settings and forms depend on it.', 'meadowcrest' ) .
		'</p></div>';
} );

add_action( 'acf/init', function () {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}
	acf_add_options_page( array(
		'page_title' => __( 'Site Settings', 'meadowcrest' ),
		'menu_title' => __( 'Site Settings', 'meadowcrest' ),
		'menu_slug'  => 'mc-settings',
		'capability' => 'edit_theme_options',
		'icon_url'   => 'dashicons-admin-generic',
		'position'   => 59,
		'redirect'   => false,
	) );
} );
