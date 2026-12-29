<?php
/**
 * Header: green top bar, logo left, menu right, mobile "Go to..." menu.
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#content"><?php esc_html_e( 'Skip to content', 'ybox' ); ?></a>

<?php if ( ybox_has_social() ) : ?>
<div class="topbar">
	<div class="yb-container"><?php ybox_social_links(); ?></div>
</div>
<?php else : ?>
<div class="topline" aria-hidden="true"></div>
<?php endif; ?>

<header class="site-header">
	<div class="yb-container header__inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<img src="<?php echo esc_url( ybox_logo_url() ); ?>" alt="yBox Logo" width="57" height="80">
		</a>

		<nav class="main-nav" aria-label="<?php esc_attr_e( 'Main Menu', 'ybox' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'main_navigation',
				'container'      => false,
				'menu_class'     => 'menu',
				'depth'          => 2,
				'fallback_cb'    => 'ybox_menu_fallback',
			) );
			?>
			<button class="search-toggle" type="button" aria-expanded="false" aria-controls="header-search">
				<?php echo ybox_icon( 'search' ); // phpcs:ignore ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Search', 'ybox' ); ?></span>
			</button>
		</nav>

		<div id="header-search" class="header-search" hidden><?php get_search_form(); ?></div>

		<nav class="mobile-nav" aria-label="<?php esc_attr_e( 'Main Menu Mobile', 'ybox' ); ?>">
			<button class="mobile-nav__toggle" type="button" aria-expanded="false">
				<span><?php esc_html_e( 'Go to...', 'ybox' ); ?></span>
				<span><?php echo ybox_icon( 'bars' ); // phpcs:ignore ?></span>
			</button>
			<?php
			wp_nav_menu( array(
				'theme_location' => 'main_navigation',
				'container'      => false,
				'menu_class'     => 'menu',
				'depth'          => 2,
				'fallback_cb'    => 'ybox_menu_fallback',
			) );
			?>
		</nav>
	</div>
</header>

<main id="content" class="site-main">
