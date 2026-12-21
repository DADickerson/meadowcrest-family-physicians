<?php
defined( 'ABSPATH' ) || exit;

$mc_wrapper = get_sub_field( 'wrapper' );
if ( 'flush' === $mc_wrapper ) {
	$mc_open = '<section class="section" style="padding-top:0;">';
} elseif ( 'none' === $mc_wrapper ) {
	$mc_open = '<section>';
} else {
	$mc_open = '<section class="section-tight">';
}

if ( ! get_sub_field( 'rows', false ) ) {
	return;
}

echo $mc_open; // phpcs:ignore WordPress.Security.EscapeOutput -- static markup.
while ( have_rows( 'rows' ) ) :
	the_row();
	$mc_text = get_sub_field( 'text' );
	?>
	<div class="split<?php echo get_sub_field( 'reverse' ) ? ' split--reverse' : ''; ?>">
		<div class="split__media"><?php echo mc_img( get_sub_field( 'image' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		<div class="split__text">
			<h2><?php echo esc_html( get_sub_field( 'heading' ) ); ?></h2>
			<?php mc_rule(); ?>
			<?php if ( $mc_text ) : ?>
				<p><?php echo esc_html( $mc_text ); ?></p>
			<?php endif; ?>
			<?php echo mc_link( get_sub_field( 'button' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
	</div>
	<?php
endwhile;
echo '</section>';
