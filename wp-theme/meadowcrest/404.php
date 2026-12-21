<?php
defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="section thanks">
	<div class="wrap wrap-narrow">
		<span class="thanks__icon"><span uk-icon="icon: question; ratio: 2"></span></span>
		<h1><?php esc_html_e( 'Page Not Found', 'meadowcrest' ); ?></h1>
		<?php mc_rule( true ); ?>
		<p class="measure mx-auto"><?php esc_html_e( 'The page you were looking for has moved or no longer exists.', 'meadowcrest' ); ?></p>
		<div class="btn-row" style="justify-content:center; margin-top:20px;">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn"><?php esc_html_e( 'Return Home', 'meadowcrest' ); ?></a>
			<a href="<?php echo esc_url( mc_schedule_url() ); ?>" class="btn" style="background:var(--primary)"><?php esc_html_e( 'Schedule a Visit', 'meadowcrest' ); ?></a>
		</div>
	</div>
</section>
<?php
get_footer();
