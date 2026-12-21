<?php
/**
 * One provider card. Args: post (WP_Post), light (bool), tag (div|li), class.
 */

defined( 'ABSPATH' ) || exit;

$mc_a = wp_parse_args( $args, array( 'post' => null, 'light' => false, 'tag' => 'div', 'class' => '' ) );
$mc_p = get_post( $mc_a['post'] );
if ( ! $mc_p ) {
	return;
}

$mc_name  = get_the_title( $mc_p );
$mc_cred  = get_post_meta( $mc_p->ID, 'credential_label', true );
$mc_group = get_post_meta( $mc_p->ID, 'credential', true );
$mc_tag   = 'li' === $mc_a['tag'] ? 'li' : 'div';
$mc_alt   = $mc_cred ? $mc_name . ', ' . $mc_cred : $mc_name;
?>
<<?php echo $mc_tag; // phpcs:ignore WordPress.Security.EscapeOutput -- whitelisted. ?><?php echo $mc_a['class'] ? ' class="' . esc_attr( $mc_a['class'] ) . '"' : ''; ?> data-tags="<?php echo esc_attr( $mc_group ); ?>">
	<a class="person-card<?php echo $mc_a['light'] ? ' person-card--light' : ''; ?>" href="<?php echo esc_url( get_permalink( $mc_p ) ); ?>">
		<?php echo get_the_post_thumbnail( $mc_p, 'medium_large', array( 'alt' => $mc_alt, 'loading' => 'lazy' ) ); ?>
		<div class="person-card__name"><?php echo esc_html( $mc_name ); ?><?php if ( $mc_cred ) : ?><small><?php echo esc_html( $mc_cred ); ?></small><?php endif; ?></div>
	</a>
</<?php echo $mc_tag; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
