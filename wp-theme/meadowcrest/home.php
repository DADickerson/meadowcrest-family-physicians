<?php
/**
 * News & Stories: the page set as "Posts page" (blog-news.html).
 */

defined( 'ABSPATH' ) || exit;

get_header();

$mc_blog_id  = (int) get_option( 'page_for_posts' );
$mc_featured = ( mc_acf_active() && $mc_blog_id ) ? get_field( 'featured_posts', $mc_blog_id ) : array();
if ( ! $mc_featured ) {
	$mc_featured = get_posts( array( 'numberposts' => 3, 'fields' => 'ids' ) );
}

$mc_latest  = get_posts( array( 'numberposts' => 6, 'ignore_sticky_posts' => true ) );
$mc_feature = array_shift( $mc_latest );
$mc_list_id = wp_unique_id( 'news-list-' );
?>

<?php if ( $mc_featured ) : ?>
	<section class="hero-slideshow" uk-slideshow="animation: fade; autoplay: true; autoplay-interval: 7000; ratio: 1440:680; min-height: 540; max-height: 760">
		<ul class="uk-slideshow-items hero-slides">
			<?php
			foreach ( $mc_featured as $mc_i => $mc_post_id ) :
				$mc_image = mc_acf_active() ? get_field( 'hero_image', $mc_post_id ) : 0;
				$mc_image = $mc_image ? $mc_image : get_post_thumbnail_id( $mc_post_id );
				?>
				<li>
					<?php echo mc_img( $mc_image, array( 'alt' => '', 'uk-cover' => '', 'loading' => $mc_i ? 'lazy' : false ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
					<div class="hero__content hero__content--center uk-position-center" style="z-index:2;">
						<h1 class="spaced"><?php echo esc_html( get_the_title( $mc_post_id ) ); ?></h1>
						<?php mc_rule(); ?>
						<?php if ( has_excerpt( $mc_post_id ) ) : ?>
							<p><?php echo esc_html( get_the_excerpt( $mc_post_id ) ); ?></p>
						<?php endif; ?>
						<a href="<?php echo esc_url( get_permalink( $mc_post_id ) ); ?>" class="btn"><?php esc_html_e( 'Read More', 'meadowcrest' ); ?></a>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php if ( count( $mc_featured ) > 1 ) : ?>
			<a class="arrow-btn uk-position-center-left uk-position-small uk-visible@s" style="z-index:3;" href="#" uk-slideshow-item="previous" aria-label="<?php esc_attr_e( 'Previous story', 'meadowcrest' ); ?>"><span uk-icon="icon: chevron-left"></span></a>
			<a class="arrow-btn uk-position-center-right uk-position-small uk-visible@s" style="z-index:3;" href="#" uk-slideshow-item="next" aria-label="<?php esc_attr_e( 'Next story', 'meadowcrest' ); ?>"><span uk-icon="icon: chevron-right"></span></a>
			<ul class="uk-slideshow-nav dotnav on-dark uk-position-bottom-center" style="bottom:clamp(80px, 10vw, 150px); z-index:3;"></ul>
		<?php endif; ?>
		<?php mc_wave( 'bottom', 'left' ); ?>
	</section>
<?php endif; ?>

<?php if ( $mc_feature ) : ?>
	<section class="section">
		<div class="wrap">
			<?php mc_section_head( __( 'Latest News', 'meadowcrest' ) ); ?>
			<div class="news-layout">
				<?php list( , $mc_cat ) = mc_post_category( $mc_feature->ID ); ?>
				<a class="news-feature" href="<?php echo esc_url( get_permalink( $mc_feature ) ); ?>">
					<?php echo get_the_post_thumbnail( $mc_feature, 'large', array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
					<div class="news-feature__label"><h3><?php echo esc_html( get_the_title( $mc_feature ) ); ?></h3><p><?php echo esc_html( implode( ' · ', array_filter( array( $mc_cat, mc_byline( $mc_feature->ID ) ) ) ) ); ?></p></div>
				</a>
				<div>
					<?php if ( $mc_latest ) : ?>
						<?php mc_filter_bar( $mc_list_id, mc_post_filters() ); ?>
						<ul class="news-list" id="<?php echo esc_attr( $mc_list_id ); ?>">
							<?php
							foreach ( $mc_latest as $mc_post ) :
								list( $mc_slug, $mc_cat ) = mc_post_category( $mc_post->ID );
								?>
								<li data-tags="<?php echo esc_attr( $mc_slug ); ?>">
									<a class="news-link" href="<?php echo esc_url( get_permalink( $mc_post ) ); ?>">
										<span class="num-circle"><span uk-icon="icon: arrow-right"></span></span>
										<span><h3><?php echo esc_html( get_the_title( $mc_post ) ); ?></h3><p><?php echo esc_html( implode( ' · ', array_filter( array( $mc_cat, mc_byline( $mc_post->ID ) ) ) ) ); ?></p></span>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
get_template_part( 'template-parts/components/more-stories' );

get_footer();
