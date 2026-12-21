<?php
/**
 * Meadowcrest Family Physicians theme bootstrap.
 *
 * inc/setup.php       theme supports, menus, scripts and styles
 * inc/helpers.php     small output helpers used by the templates
 * inc/post-types.php  Providers and Open Positions
 * inc/acf.php         ACF Pro checks and the Site Settings options page
 * inc/acf-fields.php  every field group, registered in code
 * inc/forms.php       appointment, careers and insurance form handling
 * inc/seed.php        Tools > Meadowcrest Setup (imports the approved content)
 */

defined( 'ABSPATH' ) || exit;

define( 'MC_VERSION', '1.0.0' );
define( 'MC_DIR', get_template_directory() );
define( 'MC_URI', get_template_directory_uri() );

require MC_DIR . '/inc/setup.php';
require MC_DIR . '/inc/helpers.php';
require MC_DIR . '/inc/post-types.php';
require MC_DIR . '/inc/acf.php';
require MC_DIR . '/inc/acf-fields.php';
require MC_DIR . '/inc/forms.php';
require MC_DIR . '/inc/seed.php';

require get_template_directory() . '/inc/meta-description.php';
