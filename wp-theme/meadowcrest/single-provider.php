<?php
/**
 * A provider's bio page (about-team.html), followed by the rest of the team.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$mc_cred     = get_post_meta( get_the_ID(), 'credential_label', true );
	$mc_eyebrow  = get_post_meta( get_the_ID(), 'eyebrow', true );
	$mc_schedule = get_post_meta( get_the_ID(), 'schedule_label', true );
	$mc_name     = get_the_title() . ( $mc_cred ? ', ' . $mc_cred : '' );
	?>
	<section class="section">
		<div class="wrap media-text">
			<div class="media-text__img media-text__img--portrait">
				<?php the_post_thumbnail( 'large', array( 'alt' => $mc_name, 'loading' => false ) ); ?>
			</div>
			<div>
				<?php if ( $mc_eyebrow ) : ?>
					<span class="eyebrow"><?php echo esc_html( $mc_eyebrow ); ?></span>
				<?php endif; ?>
				<h1><?php echo esc_html( $mc_name ); ?></h1>
				<?php mc_rule(); ?>
				<?php the_content(); ?>
				<div class="btn-row"><a href="<?php echo esc_url( mc_schedule_url() ); ?>" class="btn"><?php echo esc_html( $mc_schedule ? $mc_schedule : __( 'Schedule a Visit', 'meadowcrest' ) ); ?></a></div>
			</div>
		</div>
	</section>
	<?php
	get_template_part( 'template-parts/components/team-list', null, array(
		'style'   => 'slider',
		'heading' => __( 'Meet the Rest of Our Team', 'meadowcrest' ),
		'text'    => __( 'Physicians, physician assistants and nurse practitioners who bring decades of combined experience to every visit.', 'meadowcrest' ),
		'exclude' => get_the_ID(),
	) );
endwhile;

get_template_part( 'template-parts/components/cta-band' );

get_footer();
