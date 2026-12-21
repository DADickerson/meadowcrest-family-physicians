<?php
/**
 * Providers as a grid, slider or blue band.
 *
 * Args: style (grid|slider|band), anchor, heading, text, filter (bool), credential (md|pa-c|aprn|''),
 *       limit (int, 0 = all), button (ACF link), exclude (post ID).
 */

defined( 'ABSPATH' ) || exit;

$mc_a = wp_parse_args( $args, array(
	'style'      => 'grid',
	'anchor'     => '',
	'heading'    => '',
	'text'       => '',
	'filter'     => true,
	'credential' => '',
	'limit'      => 0,
	'button'     => array(),
	'exclude'    => 0,
) );

$mc_query = array(
	'post_type'   => 'provider',
	'numberposts' => $mc_a['limit'] > 0 ? $mc_a['limit'] : -1,
	'orderby'     => 'menu_order title',
	'order'       => 'ASC',
);
if ( $mc_a['credential'] ) {
	$mc_query['meta_key']   = 'credential'; // phpcs:ignore WordPress.DB.SlowDBQuery
	$mc_query['meta_value'] = $mc_a['credential']; // phpcs:ignore WordPress.DB.SlowDBQuery
}
if ( $mc_a['exclude'] ) {
	$mc_query['exclude'] = array( (int) $mc_a['exclude'] );
}
$mc_people = get_posts( $mc_query );
if ( ! $mc_people ) {
	return;
}

// Only offer filters for credential groups that are actually present.
$mc_filters = array();
if ( $mc_a['filter'] && 'band' !== $mc_a['style'] ) {
	$mc_present = array();
	foreach ( $mc_people as $mc_p ) {
		$mc_present[ get_post_meta( $mc_p->ID, 'credential', true ) ] = true;
	}
	$mc_filters = array_intersect_key( mc_credentials(), $mc_present );
}

$mc_anchor = sanitize_title( $mc_a['anchor'] );
$mc_id     = wp_unique_id( 'providers-' );

if ( 'band' === $mc_a['style'] ) : ?>
	<section class="section band-blue"<?php echo $mc_anchor ? ' id="' . esc_attr( $mc_anchor ) . '"' : ''; ?>>
		<div class="wrap">
			<?php mc_section_head( $mc_a['heading'], $mc_a['text'], 'on-dark' ); ?>
			<div class="card-grid card-grid--4">
				<?php foreach ( $mc_people as $mc_p ) : ?>
					<?php get_template_part( 'template-parts/components/person-card', null, array( 'post' => $mc_p, 'light' => true ) ); ?>
				<?php endforeach; ?>
			</div>
			<?php if ( ! empty( $mc_a['button']['url'] ) ) : ?>
				<div class="center" style="margin-top:36px;"><?php echo mc_link( $mc_a['button'], 'btn btn--on-blue' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<?php endif; ?>
		</div>
	</section>

<?php elseif ( 'slider' === $mc_a['style'] ) : ?>
	<section class="section band-muted"<?php echo $mc_anchor ? ' id="' . esc_attr( $mc_anchor ) . '"' : ''; ?>>
		<div class="wrap">
			<?php mc_section_head( $mc_a['heading'], $mc_a['text'] ); ?>
			<?php mc_filter_bar( $mc_id, $mc_filters ); ?>
			<div class="slider-shell" uk-slider="finite: true">
				<div class="uk-slider-container">
					<ul class="uk-slider-items uk-grid uk-grid-small" id="<?php echo esc_attr( $mc_id ); ?>">
						<?php foreach ( $mc_people as $mc_p ) : ?>
							<?php get_template_part( 'template-parts/components/person-card', null, array( 'post' => $mc_p, 'tag' => 'li', 'class' => 'uk-width-1-2 uk-width-1-4@m' ) ); ?>
						<?php endforeach; ?>
					</ul>
				</div>
				<div class="slider-controls">
					<ul class="uk-slider-nav dotnav"></ul>
					<div class="arrow-row">
						<a class="arrow-btn" href="#" uk-slider-item="previous" aria-label="<?php esc_attr_e( 'Previous', 'meadowcrest' ); ?>"><span uk-icon="icon: chevron-left"></span></a>
						<a class="arrow-btn" href="#" uk-slider-item="next" aria-label="<?php esc_attr_e( 'Next', 'meadowcrest' ); ?>"><span uk-icon="icon: chevron-right"></span></a>
					</div>
				</div>
			</div>
		</div>
	</section>

<?php else : ?>
	<section class="section"<?php echo $mc_anchor ? ' id="' . esc_attr( $mc_anchor ) . '"' : ''; ?>>
		<div class="wrap">
			<?php mc_section_head( $mc_a['heading'], $mc_a['text'] ); ?>
			<?php mc_filter_bar( $mc_id, $mc_filters ); ?>
			<div class="card-grid card-grid--4" id="<?php echo esc_attr( $mc_id ); ?>">
				<?php foreach ( $mc_people as $mc_p ) : ?>
					<?php get_template_part( 'template-parts/components/person-card', null, array( 'post' => $mc_p ) ); ?>
				<?php endforeach; ?>
			</div>
			<?php if ( ! empty( $mc_a['button']['url'] ) ) : ?>
				<div class="center" style="margin-top:36px;"><?php echo mc_link( $mc_a['button'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>
