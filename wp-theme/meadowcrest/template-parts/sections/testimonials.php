<?php
defined( 'ABSPATH' ) || exit;

$mc_image = get_sub_field( 'image' );
if ( ! get_sub_field( 'quotes', false ) ) {
	return;
}
?>
<section class="testimonial-band"<?php echo mc_bg( $mc_image ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<?php mc_wave( 'top', 'left' ); ?>
	<div class="wrap">
		<div class="quote-card" uk-slideshow="animation: fade; autoplay: true; autoplay-interval: 6000; pause-on-hover: true; ratio: false">
			<img src="<?php echo esc_url( mc_asset( 'images/quote-marks.png' ) ); ?>" alt="" class="quote-card__mark">
			<ul class="uk-slideshow-items">
				<?php
				while ( have_rows( 'quotes' ) ) :
					the_row();
					$mc_name = get_sub_field( 'name' );
					?>
					<li>
						<blockquote><?php echo esc_html( get_sub_field( 'quote' ) ); ?></blockquote>
						<?php if ( $mc_name ) : ?>
							<cite>&ndash; <?php echo esc_html( $mc_name ); ?></cite>
						<?php endif; ?>
					</li>
				<?php endwhile; ?>
			</ul>
			<ul class="uk-slideshow-nav dotnav"></ul>
		</div>
	</div>
</section>
