<?php
defined( 'ABSPATH' ) || exit;

$mc_intro = get_sub_field( 'intro' );
if ( ! get_sub_field( 'slides', false ) ) {
	return;
}
?>
<section class="section" style="padding-bottom:clamp(40px, 6vw, 80px);">
	<?php if ( $mc_intro ) : ?>
		<div class="svc-intro">
			<p class="lead"><?php echo esc_html( $mc_intro ); ?></p>
			<?php mc_rule(); ?>
		</div>
	<?php endif; ?>
	<div class="svc-slider" uk-slider="finite: false; draggable: true">
		<div class="uk-slider-container">
			<ul class="uk-slider-items">
				<?php
				while ( have_rows( 'slides' ) ) :
					the_row();
					$mc_heading  = get_sub_field( 'heading' );
					$mc_text     = get_sub_field( 'text' );
					$mc_schedule = get_sub_field( 'schedule' );
					if ( empty( $mc_schedule['url'] ) ) {
						$mc_schedule = array( 'url' => mc_schedule_url(), 'title' => __( 'Schedule', 'meadowcrest' ) );
					}
					?>
					<li>
						<div class="split split--reverse">
							<div class="split__media"><?php echo mc_img( get_sub_field( 'image' ), array( 'alt' => $mc_heading ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
							<div class="split__text">
								<div class="svc-slider__nav">
									<a class="arrow-btn" href="#" uk-slider-item="previous" aria-label="<?php esc_attr_e( 'Previous service', 'meadowcrest' ); ?>"><span uk-icon="icon: chevron-left"></span></a>
									<a class="arrow-btn" href="#" uk-slider-item="next" aria-label="<?php esc_attr_e( 'Next service', 'meadowcrest' ); ?>"><span uk-icon="icon: chevron-right"></span></a>
								</div>
								<h2><?php echo esc_html( $mc_heading ); ?></h2>
								<?php mc_rule(); ?>
								<?php if ( $mc_text ) : ?>
									<p><?php echo esc_html( $mc_text ); ?></p>
								<?php endif; ?>
								<div class="btn-row">
									<?php echo mc_link( get_sub_field( 'link' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
									<?php echo mc_link( $mc_schedule, 'btn', ' style="background:var(--primary)"' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
								</div>
							</div>
						</div>
					</li>
				<?php endwhile; ?>
			</ul>
		</div>
	</div>
</section>
