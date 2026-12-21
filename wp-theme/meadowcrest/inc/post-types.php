<?php
/**
 * Providers (each gets a bio page) and Open Positions (listed on Careers).
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'provider', array(
		'labels'       => array(
			'name'          => __( 'Providers', 'meadowcrest' ),
			'singular_name' => __( 'Provider', 'meadowcrest' ),
			'add_new_item'  => __( 'Add Provider', 'meadowcrest' ),
			'edit_item'     => __( 'Edit Provider', 'meadowcrest' ),
		),
		'public'       => true,
		'has_archive'  => false,
		'menu_icon'    => 'dashicons-id-alt',
		'menu_position'=> 21,
		'rewrite'      => array( 'slug' => 'our-team', 'with_front' => false ),
		'supports'     => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		'show_in_rest' => true,
	) );

	register_post_type( 'position', array(
		'labels'             => array(
			'name'          => __( 'Open Positions', 'meadowcrest' ),
			'singular_name' => __( 'Position', 'meadowcrest' ),
			'add_new_item'  => __( 'Add Position', 'meadowcrest' ),
			'edit_item'     => __( 'Edit Position', 'meadowcrest' ),
		),
		'public'             => false,
		'show_ui'            => true,
		'show_in_nav_menus'  => false,
		'menu_icon'          => 'dashicons-businessperson',
		'menu_position'      => 22,
		'supports'           => array( 'title', 'page-attributes' ),
	) );
} );

// Order providers and positions by their Order field in the admin list too.
add_action( 'pre_get_posts', function ( $query ) {
	if ( is_admin() && $query->is_main_query() && in_array( $query->get( 'post_type' ), array( 'provider', 'position' ), true ) && ! $query->get( 'orderby' ) ) {
		$query->set( 'orderby', 'menu_order' );
		$query->set( 'order', 'ASC' );
	}
} );

add_filter( 'enter_title_here', function ( $text, $post ) {
	return 'provider' === $post->post_type ? __( 'Full name, without credentials (e.g. Jimmy Dickert)', 'meadowcrest' ) : $text;
}, 10, 2 );
