<?php
/**
 * Site header.
 *
 * @package TaylorMade365
 */

$tm365_info = tm365_site_info();
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'taylormade365' ); ?></a>

<div class="tm-rainbow-bar" aria-hidden="true"></div>

<header class="tm-header<?php echo is_front_page() ? ' tm-header--overlay' : ''; ?>">
	<div class="tm-container tm-header__inner">
		<div class="tm-header__brand">
			<?php tm365_logo( 'stacked' ); ?>
		</div>

		<button class="tm-nav-toggle" type="button" aria-controls="site-navigation" aria-expanded="false">
			<?php tm365_the_icon( 'menu', array( 'class' => 'tm-nav-toggle__open' ) ); ?>
			<?php tm365_the_icon( 'close', array( 'class' => 'tm-nav-toggle__close' ) ); ?>
			<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'taylormade365' ); ?></span>
		</button>

		<nav id="site-navigation" class="tm-nav" aria-label="<?php esc_attr_e( 'Primary', 'taylormade365' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'primary-menu',
					'menu_class'     => 'tm-nav__list',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'tm365_primary_menu_fallback',
				)
			);
			?>
		</nav>

		<a class="tm-header__phone" href="<?php echo esc_attr( tm365_tel( $tm365_info['phone'] ) ); ?>">
			<span class="tm-header__phone-icon"><?php tm365_the_icon( 'phone' ); ?></span>
			<span class="tm-header__phone-text">
				<strong><?php echo esc_html( $tm365_info['phone'] ); ?></strong>
				<small><?php echo esc_html( $tm365_info['phone_tagline'] ); ?></small>
			</span>
		</a>
	</div>
</header>

<main id="content" class="tm-main">
