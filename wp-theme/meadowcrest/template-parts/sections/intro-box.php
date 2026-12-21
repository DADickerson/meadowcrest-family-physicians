<?php
defined( 'ABSPATH' ) || exit;

$mc_text = get_sub_field( 'text' );
?>
<div class="intro-wrap">
	<div class="intro-box">
		<h1><?php echo wp_kses_post( get_sub_field( 'heading' ) ); ?></h1>
		<?php mc_rule( true ); ?>
		<?php if ( $mc_text ) : ?>
			<p><?php echo esc_html( $mc_text ); ?></p>
		<?php endif; ?>
		<?php echo mc_link( get_sub_field( 'button' ), 'btn btn--on-blue' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	</div>
</div>
