<?php
/**
 * Site header, slide-out menu and the opening of <main>.
 */

defined( 'ABSPATH' ) || exit;

$mc_solid   = mc_header_solid();
$mc_phone   = mc_opt( 'phone', '(352) 795-0644' );
$mc_address = mc_opt( 'address', "1250 N Vantage Point Dr\nCrystal River, FL 34429" );
$mc_hours   = mc_opt( 'hours', 'Mon–Fri, 8am–5pm' );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'meadowcrest' ); ?></a>

<header class="site-header<?php echo $mc_solid ? ' site-header--solid' : ''; ?>">
	<div class="header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo mc_logo( $mc_solid ? 'dark' : 'light', '', false ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
		<nav class="main-nav" aria-label="<?php esc_attr_e( 'Primary', 'meadowcrest' ); ?>">
			<?php foreach ( mc_menu_items( 'utility' ) as $mc_item ) : ?>
				<?php echo mc_menu_link( $mc_item, 'nav-link' . ( mc_menu_item_is_current( $mc_item ) ? ' is-current' : '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<?php endforeach; ?>
			<button class="menu-btn" type="button" uk-toggle="target: #offcanvas-nav" aria-label="<?php esc_attr_e( 'Open menu', 'meadowcrest' ); ?>">
				<span class="menu-btn__label"><?php esc_html_e( 'Menu', 'meadowcrest' ); ?></span>
				<span class="menu-btn__icon"><span uk-icon="icon: menu"></span></span>
			</button>
		</nav>
	</div>
</header>

<div id="offcanvas-nav" uk-offcanvas="overlay: true; flip: true">
	<div class="uk-offcanvas-bar">
		<button class="uk-offcanvas-close" type="button" uk-close aria-label="<?php esc_attr_e( 'Close menu', 'meadowcrest' ); ?>"></button>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo mc_logo( 'light', 'offcanvas-logo' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
		<?php
		wp_nav_menu( array(
			'theme_location' => 'offcanvas',
			'container'      => false,
			'menu_class'     => 'offcanvas-nav',
			'depth'          => 2,
			'fallback_cb'    => false,
		) );
		?>
		<p class="offcanvas-contact">
			<?php echo nl2br( esc_html( $mc_address ) ); ?><br>
			<a href="<?php echo esc_attr( mc_phone_href( $mc_phone ) ); ?>"><?php echo esc_html( $mc_phone ); ?></a><br>
			<?php echo esc_html( $mc_hours ); ?>
		</p>
	</div>
</div>

<main id="main">
