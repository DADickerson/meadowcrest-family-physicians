<?php
/**
 * Story card for sliders and grids. Uses the current post. Args: tag ('' | li), class.
 */

defined( 'ABSPATH' ) || exit;

$mc_a           = wp_parse_args( $args, array( 'tag' => '', 'class' => '' ) );
list( $mc_slug, $mc_cat ) = mc_post_category();
$mc_card = sprintf(
	'<a class="post-card" href="%s">%s<div class="post-card__body"><p class="post-card__title">%s</p><p class="post-card__meta">%s</p></div></a>',
	esc_url( get_permalink() ),
	get_the_post_thumbnail( null, 'medium_large', array( 'alt' => '', 'loading' => 'lazy' ) ),
	esc_html( get_the_title() ),
	esc_html( $mc_cat )
);

if ( 'li' === $mc_a['tag'] ) {
	printf( '<li class="%s" data-tags="%s">%s</li>', esc_attr( $mc_a['class'] ), esc_attr( $mc_slug ), $mc_card ); // phpcs:ignore WordPress.Security.EscapeOutput
} else {
	echo $mc_card; // phpcs:ignore WordPress.Security.EscapeOutput
}
