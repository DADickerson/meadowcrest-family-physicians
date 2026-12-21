<?php
defined( 'ABSPATH' ) || exit;

$mc_anchor    = sanitize_title( get_sub_field( 'anchor' ) );
$mc_locations = (array) mc_opt( 'locations', array() );
?>
<section class="section band-deep on-dark"<?php echo $mc_anchor ? ' id="' . esc_attr( $mc_anchor ) . '"' : ''; ?> style="margin-top:clamp(48px, 6vw, 80px); padding-bottom:clamp(140px, 14vw, 200px);">
	<div class="wrap">
		<?php mc_section_head( get_sub_field( 'heading' ) ); ?>
		<div class="locations">
			<div class="locations__map"><?php echo mc_img( get_sub_field( 'map' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<?php if ( $mc_locations ) : ?>
				<ul class="location-list">
					<?php foreach ( array_values( $mc_locations ) as $mc_i => $mc_loc ) : ?>
						<li>
							<span class="num-circle"><?php echo esc_html( $mc_i + 1 ); ?></span>
							<div>
								<h3><?php echo esc_html( $mc_loc['name'] ); ?></h3>
								<p><span uk-icon="icon: location"></span><span><?php echo nl2br( esc_html( $mc_loc['address'] ) ); ?></span></p>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
	<?php mc_wave( 'bottom', 'right' ); ?>
</section>
