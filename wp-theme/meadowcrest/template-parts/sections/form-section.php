<?php
defined( 'ABSPATH' ) || exit;

$mc_anchor = sanitize_title( get_sub_field( 'anchor' ) );
$mc_form   = get_sub_field( 'form' );
if ( ! $mc_form || 'none' === $mc_form ) {
	$mc_form = 'contact';
}
?>
<section class="section band-muted"<?php echo $mc_anchor ? ' id="' . esc_attr( $mc_anchor ) . '"' : ''; ?>>
	<div class="wrap wrap-narrow">
		<?php mc_section_head( get_sub_field( 'heading' ), get_sub_field( 'text' ), '', 'margin-bottom:10px;' ); ?>
		<?php
		get_template_part( 'template-parts/components/form', null, array(
			'type'          => $mc_form,
			'select_label'  => get_sub_field( 'select_label' ),
			'choices'       => mc_form_choices( $mc_form, get_sub_field( 'select_options' ) ),
			'message_label' => get_sub_field( 'message_label' ),
		) );
		?>
	</div>
</section>
