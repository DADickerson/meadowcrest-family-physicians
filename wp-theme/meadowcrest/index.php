<?php
/**
 * Fallback for archives and search: a grid of post cards.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="section">
	<div class="wrap">
		<?php mc_section_head( wp_strip_all_tags( get_the_archive_title() ? get_the_archive_title() : __( 'News & Stories', 'meadowcrest' ) ) ); ?>
		<?php if ( have_posts() ) : ?>
			<div class="card-grid card-grid--3">
				<?php
				while ( have_posts() ) :
					the_post();
					echo '<div>';
					get_template_part( 'template-parts/components/post-card' );
					echo '</div>';
				endwhile;
				?>
			</div>
			<div class="center" style="margin-top:36px;"><?php the_posts_pagination(); ?></div>
		<?php else : ?>
			<p class="center"><?php esc_html_e( 'Nothing to show here yet.', 'meadowcrest' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
