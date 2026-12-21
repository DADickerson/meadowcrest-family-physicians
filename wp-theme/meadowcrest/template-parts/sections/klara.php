<?php
defined( 'ABSPATH' ) || exit;

$mc_intro = get_sub_field( 'card_intro' );
$mc_text  = get_sub_field( 'card_text' );
$mc_btn   = mc_link( get_sub_field( 'button' ) );
?>
<section class="section band-blue">
	<div class="wrap klara">
		<p class="klara__quote"><?php echo esc_html( get_sub_field( 'quote' ) ); ?></p>
		<div class="white-card">
			<?php if ( $mc_intro ) : ?>
				<p style="margin-bottom:.3em;"><?php echo esc_html( $mc_intro ); ?></p>
			<?php endif; ?>
			<h2><?php echo esc_html( get_sub_field( 'card_title' ) ); ?></h2>
			<?php if ( $mc_text ) : ?>
				<p><?php echo esc_html( $mc_text ); ?></p>
			<?php endif; ?>
			<?php if ( $mc_btn ) : ?>
				<div class="btn-row"><?php echo $mc_btn; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<?php endif; ?>
		</div>
	</div>
</section>
