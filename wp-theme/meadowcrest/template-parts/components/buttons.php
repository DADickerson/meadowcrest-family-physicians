<?php
/**
 * The "buttons" repeater of the current ACF row. Args: style (inline CSS for the row).
 */

defined( 'ABSPATH' ) || exit;

$mc_a = wp_parse_args( $args, array( 'style' => '' ) );

if ( ! have_rows( 'buttons' ) ) {
	return;
}

$mc_out = '';
while ( have_rows( 'buttons' ) ) {
	the_row();
	$mc_extra = 'alt' === get_sub_field( 'style' ) ? ' style="background:var(--primary)"' : '';
	$mc_out  .= mc_link( get_sub_field( 'link' ), 'btn', $mc_extra );
}

if ( $mc_out ) {
	echo '<div class="btn-row"' . ( $mc_a['style'] ? ' style="' . esc_attr( $mc_a['style'] ) . '"' : '' ) . '>' . $mc_out . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in mc_link().
}
