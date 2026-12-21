<?php
/**
 * Image beside content: service detail pages, Insurance and Schedule.
 */

defined( 'ABSPATH' ) || exit;

$mc_position = get_sub_field( 'image_position' );
$mc_img_attr = array( 'loading' => false );
if ( $mc_position ) {
	$mc_img_attr['style'] = 'object-position:' . preg_replace( '/[^a-z0-9%.\s-]/i', '', $mc_position ) . ';';
}
$mc_eyebrow = get_sub_field( 'eyebrow' );
// Not have_rows(): calling it here would enter the FAQ rows and blank the heading below.
$mc_has_faq = (bool) get_sub_field( 'faqs', false );
$mc_form    = get_sub_field( 'form' );
?>
<section class="section">
	<div class="wrap media-text">
		<div class="media-text__img<?php echo get_sub_field( 'portrait' ) ? ' media-text__img--portrait' : ''; ?>">
			<?php echo mc_img( get_sub_field( 'image' ), $mc_img_attr ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		</div>
		<div>
			<?php if ( $mc_eyebrow ) : ?>
				<span class="eyebrow"><?php echo esc_html( $mc_eyebrow ); ?></span>
			<?php endif; ?>
			<h1><?php echo esc_html( get_sub_field( 'heading' ) ); ?></h1>
			<?php mc_rule(); ?>
			<?php echo wp_kses_post( get_sub_field( 'content' ) ); ?>

			<?php if ( $mc_has_faq ) : ?>
				<ul class="faq" uk-accordion="multiple: false">
					<?php
					while ( have_rows( 'faqs' ) ) :
						the_row();
						$mc_logos = get_sub_field( 'logos' );
						$mc_check = mc_lines( get_sub_field( 'checklist' ) );
						$mc_note  = get_sub_field( 'note' );
						?>
						<li<?php echo get_sub_field( 'open' ) ? ' class="uk-open"' : ''; ?>>
							<a class="uk-accordion-title" href="#"><span class="num-circle" aria-hidden="true"></span><span><?php echo esc_html( get_sub_field( 'question' ) ); ?></span></a>
							<div class="uk-accordion-content">
								<?php if ( $mc_logos ) : ?>
									<div class="logo-grid">
										<?php foreach ( $mc_logos as $mc_logo ) : ?>
											<div><?php echo mc_img( $mc_logo, array(), 'medium' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>
								<?php echo wp_kses_post( get_sub_field( 'answer' ) ); ?>
								<?php if ( $mc_check ) : ?>
									<ul class="check-list" style="margin-top:18px;">
										<?php foreach ( $mc_check as $mc_line ) : ?>
											<li><?php echo esc_html( $mc_line ); ?></li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
								<?php if ( $mc_note ) : ?>
									<p class="form-note"><?php echo esc_html( $mc_note ); ?></p>
								<?php endif; ?>
							</div>
						</li>
					<?php endwhile; ?>
				</ul>
			<?php endif; ?>

			<?php get_template_part( 'template-parts/components/buttons', null, array( 'style' => $mc_has_faq ? 'margin-top:28px;' : '' ) ); ?>

			<?php if ( $mc_form && 'none' !== $mc_form ) : ?>
				<?php if ( get_sub_field( 'form_heading' ) ) : ?>
					<h3 style="margin-top:34px;"><?php echo esc_html( get_sub_field( 'form_heading' ) ); ?></h3>
				<?php endif; ?>
				<?php
				get_template_part( 'template-parts/components/form', null, array(
					'type'          => $mc_form,
					'select_label'  => get_sub_field( 'select_label' ),
					'choices'       => mc_form_choices( $mc_form, get_sub_field( 'select_options' ) ),
					'message_label' => get_sub_field( 'message_label' ),
				) );
				?>
			<?php endif; ?>
		</div>
	</div>
</section>
