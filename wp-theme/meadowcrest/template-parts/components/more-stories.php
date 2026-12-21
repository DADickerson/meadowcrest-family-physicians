<?php
/**
 * "More Stories" slider with category filters. Args: count (int).
 */

defined( 'ABSPATH' ) || exit;

$mc_a     = wp_parse_args( $args, array( 'count' => 12 ) );
$mc_query = new WP_Query( array(
	'post_type'           => 'post',
	'posts_per_page'      => (int) $mc_a['count'],
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
) );
if ( ! $mc_query->have_posts() ) {
	return;
}
$mc_id = wp_unique_id( 'stories-' );
?>
<section class="section">
	<div class="wrap">
		<?php mc_section_head( __( 'More Stories', 'meadowcrest' ) ); ?>
		<?php mc_filter_bar( $mc_id, mc_post_filters() ); ?>
		<div class="slider-shell" uk-slider="finite: true">
			<div class="uk-slider-container">
				<ul class="uk-slider-items uk-grid uk-grid-small" id="<?php echo esc_attr( $mc_id ); ?>">
					<?php
					while ( $mc_query->have_posts() ) :
						$mc_query->the_post();
						get_template_part( 'template-parts/components/post-card', null, array( 'tag' => 'li', 'class' => 'uk-width-1-2 uk-width-1-4@m' ) );
					endwhile;
					wp_reset_postdata();
					?>
				</ul>
			</div>
			<div class="slider-controls">
				<ul class="uk-slider-nav dotnav"></ul>
				<div class="arrow-row">
					<a class="arrow-btn" href="#" uk-slider-item="previous" aria-label="<?php esc_attr_e( 'Previous stories', 'meadowcrest' ); ?>"><span uk-icon="icon: chevron-left"></span></a>
					<a class="arrow-btn" href="#" uk-slider-item="next" aria-label="<?php esc_attr_e( 'Next stories', 'meadowcrest' ); ?>"><span uk-icon="icon: chevron-right"></span></a>
				</div>
			</div>
		</div>
	</div>
</section>
