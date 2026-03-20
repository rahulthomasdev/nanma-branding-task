<?php

/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package Nanma
 */

get_header();
?>

<main id="primary" class="site-main">


	<div class="page-404">

		<div class="err-glow-a" aria-hidden="true"></div>
		<div class="err-glow-b" aria-hidden="true"></div>
		<div class="err-glow-c" aria-hidden="true"></div>

		<div class="err-grain" aria-hidden="true"></div>

		<div class="err-grid" aria-hidden="true"></div>

		<div class="err-content">

			<div class="err-number" aria-hidden="true">
				<span class="err-number__main" data-text="404">404</span>
			</div>

			<div class="err-icon">
				<svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
					<circle cx="40" cy="40" r="36" stroke="currentColor" stroke-width="2" stroke-dasharray="6 4" />
					<path d="M28 28l24 24M52 28L28 52" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" />
				</svg>
			</div>

			<div class="section-tag">
				<span class="line"></span>
				PAGE NOT FOUND
				<span class="line"></span>
			</div>

			<h1 class="err-title">
				Oops! You've wandered<br>
				into the <span class="highlight">unknown</span>
			</h1>

			<p class="err-description">
				The page you're looking for doesn't exist, may have been moved,<br class="br-desk">
				or the URL might be incorrect. Let's get you back on track.
			</p>
			<div class="err-search">
				<form role="search" method="get" class="search-wrap" action="<?php echo esc_url(home_url('/')); ?>">

					<svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<circle cx="11" cy="11" r="8" />
						<path d="m21 21-4.35-4.35" />
					</svg>

					<input
						type="search"
						name="s"
						id="errSearch"
						placeholder="Search for something…"
						value="<?php echo get_search_query(); ?>"
						autocomplete="off">

					<button type="submit" class="search-btn" id="errSearchBtn" aria-label="Search">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
							<path d="M5 12h14M12 5l7 7-7 7" />
						</svg>
					</button>

				</form>
			</div>

			<div class="err-actions">
				<a href="<?php echo esc_url(home_url('/')); ?>" class="btn-home">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
						<polyline points="9 22 9 12 15 12 15 22" />
					</svg>
					Back to Home
				</a>
				<a href="<?php echo esc_url(home_url('/contact')); ?>" class="btn-contact">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
						<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
					</svg>
					Contact Support
				</a>
			</div>

			<div class="err-nav">
				<span class="err-nav__label">Or try:</span>
				<a href="<?php echo esc_url(home_url('/#about')); ?>">About</a>
				<span class="dot">·</span>
				<a href="<?php echo esc_url(home_url('/#services')); ?>">Services</a>
				<span class="dot">·</span>
				<a href="<?php echo esc_url(home_url('/#contact')); ?>">Contact</a>
			</div>

		</div>

		<canvas id="particleCanvas" class="err-particles" aria-hidden="true"></canvas>

	</div>

</main><!-- #main -->

<?php
get_footer();
