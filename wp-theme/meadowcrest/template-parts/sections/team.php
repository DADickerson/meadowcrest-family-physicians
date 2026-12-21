<?php
defined( 'ABSPATH' ) || exit;

get_template_part( 'template-parts/components/team-list', null, array(
	'style'      => get_sub_field( 'style' ),
	'anchor'     => get_sub_field( 'anchor' ),
	'heading'    => get_sub_field( 'heading' ),
	'text'       => get_sub_field( 'text' ),
	'filter'     => (bool) get_sub_field( 'filter' ),
	'credential' => get_sub_field( 'credential' ),
	'limit'      => (int) get_sub_field( 'limit' ),
	'button'     => get_sub_field( 'button' ),
) );
