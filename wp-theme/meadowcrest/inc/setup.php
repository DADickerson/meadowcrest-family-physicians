<?php
/**
 * Theme supports, menus, assets.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus( array(
		'utility'   => __( 'Header links (Insurance, Portal, Schedule)', 'meadowcrest' ),
		'offcanvas' => __( 'Slide-out menu', 'meadowcrest' ),
		'footer'    => __( 'Footer columns (top level = column heading)', 'meadowcrest' ),
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'mc-uikit', mc_asset( 'css/uikit.min.css' ), array(), MC_VERSION );
	wp_enqueue_style( 'mc-layout', mc_asset( 'css/layout.css' ), array( 'mc-uikit' ), MC_VERSION );

	// UIkit runs in the head (as in the static build) so components initialise before paint.
	wp_enqueue_script( 'mc-uikit', mc_asset( 'js/uikit.min.js' ), array(), MC_VERSION, false );
	wp_enqueue_script( 'mc-uikit-icons', mc_asset( 'js/uikit-icons.min.js' ), array( 'mc-uikit' ), MC_VERSION, false );
	wp_enqueue_script( 'mc-scripts', mc_asset( 'js/scripts.js' ), array( 'mc-uikit' ), MC_VERSION, array( 'strategy' => 'defer', 'in_footer' => false ) );
} );

// Favicons from the theme until a Site Icon is set in the Customizer.
add_action( 'wp_head', function () {
	if ( has_site_icon() ) {
		return;
	}
	printf( '<link rel="icon" type="image/png" href="%s">' . "\n", esc_url( mc_asset( 'images/favicon.png' ) ) );
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( mc_asset( 'images/apple-touch-icon.png' ) ) );
}, 5 );

// Meta description from the page's SEO field, unless an SEO plugin handles it.
add_action( 'wp_head', function () {
	if ( defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'AIOSEO_VERSION' ) || ! is_singular() ) {
		return;
	}
	$desc = mc_acf_active() ? get_field( 'meta_description' ) : '';
	if ( ! $desc && has_excerpt() ) {
		$desc = get_the_excerpt();
	}
	if ( $desc ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( wp_strip_all_tags( $desc ) ) );
	}
}, 2 );

// Pages, providers and positions are edited through ACF, so they use the classic screen.
add_filter( 'use_block_editor_for_post_type', function ( $use, $post_type ) {
	return in_array( $post_type, array( 'page', 'provider', 'position' ), true ) ? false : $use;
}, 10, 2 );

// Tidy the head.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
