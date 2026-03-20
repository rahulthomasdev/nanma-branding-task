<?php

/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Nanma
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>
	<div id="page" class="site">
		<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'nanma'); ?></a>

		<header class="navbar">
			<?php
			$custom_logo_id = get_theme_mod('custom_logo');
			$logo = wp_get_attachment_image_src($custom_logo_id, 'full');

			if ($logo) {
				echo '<a class="logo-anchor" href="' . home_url() . '"><img class="logo" width="150" height="60" src="' . esc_url($logo[0]) . '" alt="Logo"></a>';
			} else {
				echo '<a class="logo-anchor" href="' . home_url() . '"><img class="logo" width="150" height="60" src="' . esc_url(get_template_directory_uri() . '/assets/images/logo.webp') . '" alt="Logo"></a>';
			}
			?>

			<input type="checkbox" id="menu-toggle">
			<label for="menu-toggle" class="hamburger">
				<span></span>
				<span></span>
				<span></span>
			</label>

			<nav class="nav-menu">
				<?php
				wp_nav_menu(array(
					'theme_location' => 'primary',
					'container'      => false,
					'items_wrap'     => '<ul>%3$s</ul>',
					'fallback_cb'    => false,
				));
				?>
			</nav>
		</header>