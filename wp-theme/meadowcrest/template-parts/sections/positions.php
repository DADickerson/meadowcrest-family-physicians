<?php
defined( 'ABSPATH' ) || exit;

$mc_jobs = get_posts( array(
	'post_type'   => 'position',
	'numberposts' => -1,
	'orderby'     => 'menu_order title',
	'order'       => 'ASC',
) );
$mc_cats   = mc_position_categories();
$mc_anchor = sanitize_title( get_sub_field( 'apply_anchor' ) );
$mc_anchor = $mc_anchor ? $mc_anchor : 'apply';
$mc_id     = wp_unique_id( 'jobs-' );

// Filters only for categories that have openings.
$mc_present = array();
foreach ( $mc_jobs as $mc_job ) {
	$mc_present[ get_post_meta( $mc_job->ID, 'category', true ) ] = true;
}
?>
<section class="section">
	<div class="wrap">
		<?php mc_section_head( get_sub_field( 'heading' ), get_sub_field( 'text' ) ); ?>
		<?php if ( $mc_jobs ) : ?>
			<?php mc_filter_bar( $mc_id, array_intersect_key( $mc_cats, $mc_present ) ); ?>
			<div class="card-grid card-grid--3" id="<?php echo esc_attr( $mc_id ); ?>" style="max-width:none;">
				<?php
				foreach ( $mc_jobs as $mc_job ) :
					$mc_cat      = get_post_meta( $mc_job->ID, 'category', true );
					$mc_location = get_post_meta( $mc_job->ID, 'location', true );
					$mc_meta     = array_filter( array( isset( $mc_cats[ $mc_cat ] ) ? $mc_cats[ $mc_cat ] : '', $mc_location ) );
					?>
					<div data-tags="<?php echo esc_attr( $mc_cat ); ?>">
						<div class="position-card">
							<?php if ( $mc_meta ) : ?>
								<p class="meta"><?php echo esc_html( implode( ' · ', $mc_meta ) ); ?></p>
							<?php endif; ?>
							<h3><?php echo esc_html( get_the_title( $mc_job ) ); ?></h3>
							<?php mc_rule(); ?>
							<p><?php echo esc_html( get_post_meta( $mc_job->ID, 'summary', true ) ); ?></p>
							<div><a href="#<?php echo esc_attr( $mc_anchor ); ?>" class="btn"><?php esc_html_e( 'Apply Now', 'meadowcrest' ); ?></a></div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p class="center"><?php esc_html_e( 'There are no openings right now, but we’re always glad to hear from caring people. Send us a general application below.', 'meadowcrest' ); ?></p>
		<?php endif; ?>
	</div>
</section>
