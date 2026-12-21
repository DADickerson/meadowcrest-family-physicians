<?php
/**
 * A single story (blog-story.html).
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$mc_hero = mc_acf_active() ? get_field( 'hero_image' ) : 0;
	$mc_hero = $mc_hero ? $mc_hero : get_post_thumbnail_id();
	list( , $mc_cat ) = mc_post_category();
	?>
	<section class="hero hero--short article-hero hero--tint-center">
		<?php echo mc_img( $mc_hero, array( 'class' => 'hero__bg', 'alt' => '', 'loading' => false, 'fetchpriority' => 'high' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php mc_wave( 'bottom', 'left' ); ?>
	</section>

	<div class="article-wrap">
		<article <?php post_class( 'article' ); ?>>
			<header class="article__head">
				<?php if ( $mc_cat ) : ?>
					<span class="eyebrow"><?php echo esc_html( $mc_cat ); ?></span>
				<?php endif; ?>
				<h1><?php the_title(); ?></h1>
				<?php mc_rule( true ); ?>
				<p class="article__meta"><?php echo esc_html( sprintf( '%s · %s', mc_byline(), sprintf( _n( '%d min read', '%d min read', mc_read_time(), 'meadowcrest' ), mc_read_time() ) ) ); ?></p>
			</header>
			<?php the_content(); ?>
		</article>
	</div>
	<?php
endwhile;

get_template_part( 'template-parts/components/more-stories' );

get_footer();
