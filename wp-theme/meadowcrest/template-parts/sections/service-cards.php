<?php
defined( 'ABSPATH' ) || exit;

$mc_style = get_sub_field( 'tight_top' ) ? ' style="padding-top:clamp(24px, 4vw, 48px);"' : '';
?>
<section class="section"<?php echo $mc_style; // phpcs:ignore WordPress.Security.EscapeOutput -- static. ?>>
	<div class="wrap">
		<?php mc_section_head( get_sub_field( 'heading' ), get_sub_field( 'text' ) ); ?>
		<?php if ( have_rows( 'cards' ) ) : ?>
			<div class="card-grid card-grid--3">
				<?php
				while ( have_rows( 'cards' ) ) :
					the_row();
					$mc_title = get_sub_field( 'title' );
					$mc_items = mc_lines( get_sub_field( 'items' ) );
					?>
					<div class="svc-card">
						<?php echo mc_img( get_sub_field( 'image' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
						<div class="svc-card__overlay">
							<button class="svc-card__toggle" type="button" aria-expanded="false" aria-label="<?php echo esc_attr( sprintf( __( 'Show %s details', 'meadowcrest' ), $mc_title ) ); ?>"><span uk-icon="icon: plus; ratio: .8"></span></button>
							<h3 class="svc-card__title"><?php echo esc_html( $mc_title ); ?></h3>
							<div class="svc-card__body">
								<span class="rule center" style="margin:10px auto;"></span>
								<?php if ( $mc_items ) : ?>
									<ul>
										<?php foreach ( $mc_items as $mc_item ) : ?>
											<li><?php echo esc_html( $mc_item ); ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
								<?php echo mc_link( get_sub_field( 'link' ), 'btn btn--on-blue' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
							</div>
						</div>
					</div>
				<?php endwhile; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
