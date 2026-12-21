<?php
/**
 * "Need to See a Medical Provider?" band. Any empty value falls back to Site Settings.
 *
 * Args: image, heading, text, button (ACF link), wave (top|bottom|none),
 *       wave_direction (left|right), wave_fill (white|navy).
 */

defined( 'ABSPATH' ) || exit;

$mc_a = wp_parse_args( $args, array(
	'image'          => '',
	'heading'        => '',
	'text'           => '',
	'button'         => array(),
	'wave'           => 'top',
	'wave_direction' => 'left',
	'wave_fill'      => 'white',
) );

$mc_image   = $mc_a['image'] ? $mc_a['image'] : mc_opt( 'cta_image' );
$mc_heading = $mc_a['heading'] ? $mc_a['heading'] : mc_opt( 'cta_heading', __( 'Need to See a Medical Provider?', 'meadowcrest' ) );
$mc_text    = $mc_a['text'] ? $mc_a['text'] : mc_opt( 'cta_text' );
$mc_button  = ! empty( $mc_a['button']['url'] ) ? $mc_a['button'] : mc_opt( 'cta_button', array( 'url' => mc_schedule_url(), 'title' => __( 'Schedule', 'meadowcrest' ) ) );
$mc_fill    = 'navy' === $mc_a['wave_fill'] ? '#143975' : '#fff';
$mc_dir     = $mc_a['wave_direction'] ? $mc_a['wave_direction'] : 'left';
?>
<section class="cta-band"<?php echo mc_bg( $mc_image ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php if ( 'top' === $mc_a['wave'] ) : ?>
		<?php mc_wave( 'top', $mc_dir, $mc_fill ); ?>
	<?php endif; ?>
	<div class="wrap cta-band__inner">
		<div class="blue-card">
			<h2><?php echo esc_html( $mc_heading ); ?></h2>
			<?php mc_rule( true ); ?>
			<?php if ( $mc_text ) : ?>
				<p><?php echo esc_html( $mc_text ); ?></p>
			<?php endif; ?>
			<?php echo mc_link( $mc_button, 'btn btn--on-blue' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
	</div>
	<?php if ( 'bottom' === $mc_a['wave'] ) : ?>
		<?php mc_wave( 'bottom', $mc_dir, $mc_fill ); ?>
	<?php endif; ?>
</section>
