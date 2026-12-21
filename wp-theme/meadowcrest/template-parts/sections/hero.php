<?php
defined( 'ABSPATH' ) || exit;

$mc_heading = get_sub_field( 'heading' );
$mc_text    = get_sub_field( 'text' );
$mc_classes = array( 'hero' );
if ( 'short' === get_sub_field( 'size' ) ) {
	$mc_classes[] = 'hero--short';
}
$mc_tint = get_sub_field( 'tint' );
if ( 'left' === $mc_tint ) {
	$mc_classes[] = 'hero--tint';
} elseif ( 'center' === $mc_tint ) {
	$mc_classes[] = 'hero--tint-center';
}
$mc_align = 'center' === get_sub_field( 'align' ) ? 'center' : 'left';
?>
<section class="<?php echo esc_attr( implode( ' ', $mc_classes ) ); ?>">
	<?php echo mc_img( get_sub_field( 'image' ), array( 'class' => 'hero__bg', 'loading' => false, 'fetchpriority' => 'high' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	<?php if ( $mc_heading ) : ?>
		<div class="hero__content hero__content--<?php echo esc_attr( $mc_align ); ?>">
			<h1<?php echo get_sub_field( 'spaced' ) ? ' class="spaced"' : ''; ?>><?php echo wp_kses_post( $mc_heading ); ?></h1>
			<?php mc_rule(); ?>
			<?php if ( $mc_text ) : ?>
				<p><?php echo esc_html( $mc_text ); ?></p>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<?php mc_wave( 'bottom', get_sub_field( 'wave' ) ); ?>
</section>
