<?php
defined( 'ABSPATH' ) || exit;
?>
<section class="section thanks">
	<div class="wrap wrap-narrow">
		<span class="thanks__icon"><span uk-icon="icon: check; ratio: 2"></span></span>
		<h1><?php echo esc_html( get_sub_field( 'heading' ) ); ?></h1>
		<?php mc_rule( true ); ?>
		<div class="measure mx-auto"><?php echo wp_kses_post( get_sub_field( 'text' ) ); ?></div>
		<?php get_template_part( 'template-parts/components/buttons', null, array( 'style' => 'justify-content:center; margin-top:20px;' ) ); ?>
	</div>
</section>
