<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Nanma
 */

get_header();
?>

	<main id="primary" class="site-main">

		<?php get_template_part( 'template-parts/hero-section' ); ?>
		<?php get_template_part( 'template-parts/about-section' ); ?>
		<?php get_template_part( 'template-parts/services-section' ); ?>
		<?php get_template_part( 'template-parts/contact-section' ); ?>
	</main><!-- #main -->

<?php
get_footer();
