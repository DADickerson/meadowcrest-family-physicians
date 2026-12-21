<?php
/**
 * Closes <main>, prints the footer.
 */

defined( 'ABSPATH' ) || exit;

$mc_phone   = mc_opt( 'phone', '(352) 795-0644' );
$mc_address = mc_opt( 'address', "1250 N Vantage Point Dr\nCrystal River, FL 34429" );
$mc_hours   = mc_opt( 'hours', 'Mon–Fri, 8am–5pm' );
$mc_map     = mc_opt( 'map_image' );
$mc_map_url = mc_opt( 'map_link' );
?>
</main>

<footer class="site-footer">
	<div class="footer-grid">
		<?php if ( $mc_map ) : ?>
			<?php if ( $mc_map_url ) : ?>
				<a class="footer-map" href="<?php echo esc_url( $mc_map_url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( sprintf( __( 'Open map to %s', 'meadowcrest' ), get_bloginfo( 'name' ) ) ); ?>">
					<?php echo mc_img( $mc_map ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				</a>
			<?php else : ?>
				<div class="footer-map"><?php echo mc_img( $mc_map ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			<?php endif; ?>
		<?php endif; ?>
		<div>
			<?php echo mc_logo( 'light', 'footer-logo' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<p class="footer-contact">
				<?php echo nl2br( esc_html( $mc_address ) ); ?><br>
				<?php echo esc_html( sprintf( __( 'Hours: %s', 'meadowcrest' ), $mc_hours ) ); ?><br>
				<?php esc_html_e( 'Phone:', 'meadowcrest' ); ?> <a href="<?php echo esc_attr( mc_phone_href( $mc_phone ) ); ?>"><?php echo esc_html( $mc_phone ); ?></a>
			</p>
		</div>
		<div class="footer-links">
			<?php foreach ( mc_menu_tree( 'footer' ) as $mc_col ) : ?>
				<div>
					<h4><?php echo esc_html( $mc_col->title ); ?></h4>
					<?php if ( $mc_col->children ) : ?>
						<ul>
							<?php foreach ( $mc_col->children as $mc_link ) : ?>
								<li><?php echo mc_menu_link( $mc_link ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<div class="footer-bottom">
		<span>&copy; <span data-year><?php echo esc_html( gmdate( 'Y' ) ); ?></span> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. <?php esc_html_e( 'All rights reserved.', 'meadowcrest' ); ?></span>
		<span><?php echo esc_html( mc_opt( 'footer_note', __( 'In a medical emergency, call 911.', 'meadowcrest' ) ) ); ?></span>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
