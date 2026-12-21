<?php
/**
 * Pages (including the static front page): rendered from ACF flexible-content sections.
 * Falls back to the editor content when a page has no sections yet.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	if ( ! mc_render_sections() ) :
		?>
		<section class="section">
			<div class="wrap wrap-narrow">
				<h1><?php the_title(); ?></h1>
				<?php mc_rule(); ?>
				<?php the_content(); ?>
			</div>
		</section>
		<?php
	endif;
endwhile;

get_footer();
