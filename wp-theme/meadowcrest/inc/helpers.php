<?php
/**
 * Output helpers shared by the templates.
 */

defined( 'ABSPATH' ) || exit;

function mc_acf_active() {
	return function_exists( 'get_field' );
}

/** Value from Site Settings (ACF options page), or $default when empty. */
function mc_opt( $name, $default = '' ) {
	if ( ! mc_acf_active() ) {
		return $default;
	}
	$value = get_field( $name, 'option' );
	return ( null === $value || false === $value || '' === $value || array() === $value ) ? $default : $value;
}

function mc_asset( $path ) {
	return MC_URI . '/assets/' . ltrim( $path, '/' );
}

/** Attachment ID from an ACF image array or an ID. */
function mc_img_id( $image ) {
	if ( is_array( $image ) ) {
		return (int) ( isset( $image['ID'] ) ? $image['ID'] : ( isset( $image['id'] ) ? $image['id'] : 0 ) );
	}
	return (int) $image;
}

/**
 * <img> for an ACF image (array or ID). Lazy by default; pass 'loading' => false for
 * above-the-fold images. Falls back to a plain tag for files WordPress can't size (SVG).
 */
function mc_img( $image, $attrs = array(), $size = 'full' ) {
	$id = mc_img_id( $image );
	if ( ! $id ) {
		return '';
	}
	$attrs = array_merge( array( 'loading' => 'lazy' ), $attrs );
	$html  = wp_get_attachment_image( $id, $size, false, $attrs );
	if ( $html ) {
		return $html;
	}
	$url = wp_get_attachment_url( $id );
	if ( ! $url ) {
		return '';
	}
	if ( ! isset( $attrs['alt'] ) ) {
		$attrs['alt'] = get_post_meta( $id, '_wp_attachment_image_alt', true );
	}
	$out = '<img src="' . esc_url( $url ) . '"';
	foreach ( $attrs as $key => $value ) {
		if ( false === $value || null === $value ) {
			continue;
		}
		$out .= ' ' . esc_attr( $key ) . '="' . esc_attr( $value ) . '"';
	}
	return $out . '>';
}

function mc_img_url( $image, $size = 'full' ) {
	$id = mc_img_id( $image );
	return $id ? (string) wp_get_attachment_image_url( $id, $size ) : '';
}

/** Inline background-image style for an ACF image. */
function mc_bg( $image ) {
	$url = mc_img_url( $image );
	return $url ? ' style="background-image:url(\'' . esc_url( $url ) . '\');"' : '';
}

/** Anchor for an ACF link array. */
function mc_link( $link, $class = 'btn', $extra = '' ) {
	if ( empty( $link['url'] ) ) {
		return '';
	}
	$title  = ! empty( $link['title'] ) ? $link['title'] : __( 'Learn More', 'meadowcrest' );
	$target = ! empty( $link['target'] ) ? ' target="' . esc_attr( $link['target'] ) . '" rel="noopener"' : '';
	return sprintf( '<a href="%s" class="%s"%s%s>%s</a>', esc_url( $link['url'] ), esc_attr( $class ), $target, $extra, esc_html( $title ) );
}

/** The decorative wave that edges heroes and bands. */
function mc_wave( $position = 'bottom', $direction = 'left', $fill = '#fff' ) {
	$d = 'right' === $direction
		? 'M500,101.16 C379.8,-38.97 288.94,259.05 0,27.14 L0,150 L500,150 Z'
		: 'M0,101.16 C120.2,-38.97 211.06,259.05 500,27.14 L500,150 L0,150 Z';
	$flip = 'top' === $position ? ' style="transform:scaleY(-1)"' : '';
	printf(
		'<div class="wave wave--%1$s" aria-hidden="true"><svg viewBox="0 0 500 150" preserveAspectRatio="none"%2$s><path d="%3$s" fill="#A3E0EB"/><path d="%3$s" fill="%4$s" transform="translate(0 11)"/></svg></div>',
		esc_attr( $position ),
		$flip, // phpcs:ignore WordPress.Security.EscapeOutput -- static string.
		$d, // phpcs:ignore WordPress.Security.EscapeOutput -- static string.
		esc_attr( $fill )
	);
}

function mc_rule( $center = false ) {
	echo '<span class="rule' . ( $center ? ' center' : '' ) . '"></span>';
}

function mc_section_head( $heading, $text = '', $class = '', $style = '' ) {
	if ( ! $heading && ! $text ) {
		return;
	}
	echo '<div class="section-head' . ( $class ? ' ' . esc_attr( $class ) : '' ) . '"' . ( $style ? ' style="' . esc_attr( $style ) . '"' : '' ) . '>';
	if ( $heading ) {
		echo '<h2>' . wp_kses_post( $heading ) . '</h2>';
	}
	mc_rule( true );
	if ( $text ) {
		echo '<p>' . wp_kses_post( $text ) . '</p>';
	}
	echo '</div>';
}

/** Filter buttons wired to js/scripts.js. $filters = key => label. */
function mc_filter_bar( $target_id, $filters ) {
	if ( count( $filters ) < 2 ) {
		return;
	}
	echo '<ul class="filter-bar" data-filter-target="#' . esc_attr( $target_id ) . '">';
	echo '<li><button type="button" data-filter="all" class="is-active">' . esc_html__( 'All', 'meadowcrest' ) . '</button></li>';
	foreach ( $filters as $key => $label ) {
		echo '<li><button type="button" data-filter="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</button></li>';
	}
	echo '</ul>';
}

/** Non-empty trimmed lines of a textarea value. */
function mc_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ), 'strlen' ) );
}

function mc_credentials() {
	return array(
		'md'   => 'MD / DO',
		'pa-c' => 'PA-C',
		'aprn' => 'APRN',
	);
}

function mc_position_categories() {
	return array(
		'clinical' => __( 'Clinical', 'meadowcrest' ),
		'nursing'  => __( 'Nursing', 'meadowcrest' ),
		'admin'    => __( 'Administrative', 'meadowcrest' ),
	);
}

function mc_page_link( $path ) {
	$page = get_page_by_path( $path );
	return $page ? get_permalink( $page ) : home_url( '/' . trim( $path, '/' ) . '/' );
}

function mc_schedule_url() {
	return mc_page_link( 'schedule' );
}

function mc_phone_href( $phone ) {
	$digits = preg_replace( '/\D+/', '', (string) $phone );
	if ( 10 === strlen( $digits ) ) {
		$digits = '1' . $digits;
	}
	return 'tel:+' . $digits;
}

/** Practice logo: 'light' (white, for dark backgrounds) or 'dark' (blue). */
function mc_logo( $variant = 'light', $class = '', $lazy = true ) {
	$image = mc_opt( 'dark' === $variant ? 'logo_dark' : 'logo_light' );
	$alt   = get_bloginfo( 'name' );
	$attrs = array( 'alt' => $alt, 'loading' => $lazy ? 'lazy' : false );
	if ( $class ) {
		$attrs['class'] = $class;
	}
	if ( $image ) {
		return mc_img( $image, $attrs );
	}
	$file = 'dark' === $variant ? 'meadow-blue-logo.png' : 'meadow-logo.png';
	return sprintf(
		'<img src="%s" alt="%s"%s%s width="340" height="79">',
		esc_url( mc_asset( 'images/' . $file ) ),
		esc_attr( $alt ),
		$class ? ' class="' . esc_attr( $class ) . '"' : '',
		$lazy ? ' loading="lazy"' : ''
	);
}

/** Items of the menu assigned to a location. */
function mc_menu_items( $location ) {
	$locations = get_nav_menu_locations();
	if ( empty( $locations[ $location ] ) ) {
		return array();
	}
	$items = wp_get_nav_menu_items( $locations[ $location ] );
	return $items ? $items : array();
}

function mc_menu_item_is_current( $item ) {
	return 'post_type' === $item->type && (int) $item->object_id === (int) get_queried_object_id();
}

/** Top-level items with their children attached as ->children. */
function mc_menu_tree( $location ) {
	$items = mc_menu_items( $location );
	$tree  = array();
	foreach ( $items as $item ) {
		if ( ! $item->menu_item_parent ) {
			$item->children       = array();
			$tree[ $item->ID ] = $item;
		}
	}
	foreach ( $items as $item ) {
		if ( $item->menu_item_parent && isset( $tree[ $item->menu_item_parent ] ) ) {
			$tree[ $item->menu_item_parent ]->children[] = $item;
		}
	}
	return $tree;
}

function mc_menu_link( $item, $class = '' ) {
	$target = $item->target ? ' target="' . esc_attr( $item->target ) . '" rel="noopener"' : '';
	return sprintf( '<a href="%s"%s%s>%s</a>', esc_url( $item->url ), $class ? ' class="' . esc_attr( $class ) . '"' : '', $target, esc_html( $item->title ) );
}

/** Layout name of the first flexible-content section on a post ('' if none). */
function mc_first_layout( $post_id ) {
	$layouts = get_post_meta( $post_id, 'sections', true );
	return is_array( $layouts ) && $layouts ? (string) reset( $layouts ) : '';
}

/** Pages that open with a hero get the transparent header; everything else is solid. */
function mc_header_solid() {
	if ( is_home() || is_singular( 'post' ) ) {
		$solid = false;
	} elseif ( is_page() ) {
		$solid = 'hero' !== mc_first_layout( get_queried_object_id() );
	} else {
		$solid = true;
	}
	return (bool) apply_filters( 'mc_header_solid', $solid );
}

/** Renders the page's flexible-content sections. Returns false when there are none. */
function mc_render_sections( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( ! mc_acf_active() || ! have_rows( 'sections', $post_id ) ) {
		return false;
	}
	while ( have_rows( 'sections', $post_id ) ) {
		the_row();
		get_template_part( 'template-parts/sections/' . str_replace( '_', '-', get_row_layout() ) );
	}
	return true;
}

/** Choices for a form's dropdown: the editor's own list, else a sensible default per form. */
function mc_form_choices( $type, $custom = '' ) {
	$lines = mc_lines( $custom );
	if ( $lines ) {
		return $lines;
	}
	$choices = array();
	if ( 'appointment' === $type ) {
		foreach ( (array) mc_opt( 'locations', array() ) as $loc ) {
			$label = ! empty( $loc['form_label'] ) ? $loc['form_label'] : ( isset( $loc['name'] ) ? $loc['name'] : '' );
			if ( $label ) {
				$choices[] = $label;
			}
		}
		$choices[] = __( 'No preference', 'meadowcrest' );
	} elseif ( 'careers' === $type ) {
		$choices   = get_posts( array( 'post_type' => 'position', 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC', 'fields' => 'ids' ) );
		$choices   = array_map( 'get_the_title', $choices );
		$choices[] = __( 'General application', 'meadowcrest' );
	}
	return $choices;
}

/** Primary category of a post as [slug, name]. */
function mc_post_category( $post_id = null ) {
	$cats = get_the_category( $post_id );
	foreach ( $cats as $cat ) {
		if ( 'uncategorized' !== $cat->slug ) {
			return array( $cat->slug, $cat->name );
		}
	}
	return array( '', '' );
}

/** Categories that have posts, as slug => name (for filter bars). */
function mc_post_filters() {
	$filters = array();
	foreach ( get_categories( array( 'hide_empty' => true ) ) as $cat ) {
		if ( 'uncategorized' !== $cat->slug ) {
			$filters[ $cat->slug ] = $cat->name;
		}
	}
	return $filters;
}

function mc_read_time( $post_id = null ) {
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

function mc_byline( $post_id = null ) {
	$byline = mc_acf_active() ? get_field( 'byline', $post_id ) : '';
	return $byline ? $byline : __( 'Meadowcrest Staff', 'meadowcrest' );
}
