<?php

/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Nanma
 */

?>

<footer class="site-footer">

	<div class="footer-glow-a" aria-hidden="true"></div>
	<div class="footer-glow-b" aria-hidden="true"></div>

	<div class="footer-grain" aria-hidden="true"></div>

	<div class="footer-divider-top" aria-hidden="true"></div>

	<div class="footer-main">
		<div class="container">
			<div class="footer-grid">

				<div class="footer-col footer-col--brand">
					<a href="<?php echo esc_url(home_url('/')); ?>" class="footer-logo">
						<?php
						if (has_custom_logo()) {
							the_custom_logo();
						} else {
						?>
							<span class="footer-logo__text"><?php bloginfo('name'); ?></span>
						<?php } ?>
					</a>
					<p class="footer-about">
						We provide modern IT, web, and Agritech solutions that help businesses and farms transform digitally. Our mission is to deliver reliable technology that drives growth, efficiency, and innovation.
					</p>
					<div class="footer-socials">
						<a href="https://www.facebook.com/nanmabranding/?profile_tab_item_selected=mentions&_rdr" class="social-btn" aria-label="Facebook">
							<svg viewBox="0 0 24 24" fill="currentColor">
								<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
							</svg>
						</a>
						<a href="https://x.com/nanmabranding" class="social-btn" aria-label="Twitter / X">
							<svg viewBox="0 0 24 24" fill="currentColor">
								<path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.744l7.73-8.835L2.25 2.25h6.921l4.255 5.623 5.818-5.623zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
							</svg>
						</a>
						<a href="https://in.linkedin.com/company/nanmabrandingsolutions" class="social-btn" aria-label="LinkedIn">
							<svg viewBox="0 0 24 24" fill="currentColor">
								<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z" />
								<circle cx="4" cy="4" r="2" />
							</svg>
						</a>
						<a href="https://www.instagram.com/nanmabranding/?hl=en" class="social-btn" aria-label="Instagram">
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<rect x="2" y="2" width="20" height="20" rx="5" />
								<circle cx="12" cy="12" r="4" />
								<circle cx="17.5" cy="6.5" r="0.5" fill="currentColor" stroke="none" />
							</svg>
						</a>
					</div>
				</div>

				<div class="footer-col footer-col--links">
					<h4 class="footer-col__title">Quick Links</h4>
					<?php
					wp_nav_menu(array(
						'theme_location' => 'primary',
						'container'      => false,
						'items_wrap'     => '<ul class="footer-nav">%3$s</ul>',
						'fallback_cb'    => false,
					));
					?>
				</div>

				<div class="footer-col footer-col--explore">
					<h4 class="footer-col__title">Explore</h4>
					<ul class="footer-nav">
						<li><a href="<?php echo esc_url(home_url('/faq')); ?>">FAQ</a></li>
						<li><a href="<?php echo esc_url(home_url('/testimonial')); ?>">Testimonial</a></li>
						<li><a href="<?php echo esc_url(home_url('/clients')); ?>">Clients</a></li>
						<li><a href="<?php echo esc_url(home_url('/privacy-policy')); ?>">Privacy Policy</a></li>
						<li><a href="<?php echo esc_url(home_url('/terms')); ?>">Terms of Use</a></li>
					</ul>
				</div>

				<div class="footer-col footer-col--hours">
					<h4 class="footer-col__title">Business Hours</h4>
					<ul class="hours-list">
						<li class="hours-item">
							<span class="hours-day">Monday – Friday</span>
							<span class="hours-time">9:00 AM – 6:00 PM</span>
						</li>
						<li class="hours-item">
							<span class="hours-day">Saturday</span>
							<span class="hours-time">10:00 AM – 2:00 PM</span>
						</li>
						<li class="hours-item hours-item--closed">
							<span class="hours-day">Sunday</span>
							<span class="hours-time">Closed</span>
						</li>

						<?php
						$today = date('l'); 

						if (in_array($today, ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'])) {
							$today_hours = '9:00 AM – 6:00 PM';
						} elseif ($today === 'Saturday') {
							$today_hours = '10:00 AM – 2:00 PM';
						} else {
							$today_hours = 'Closed';
						}
						?>

						<li class="hours-item <?php echo ($today_hours === 'Closed') ? 'hours-item--closed' : ''; ?>">
							<span class="hours-day">Today (<?php echo esc_html($today); ?>)</span>
							<span class="hours-time"><?php echo esc_html($today_hours); ?></span>
						</li>
					</ul>
					<div class="footer-contact-snippet">
						<a href="tel:+61312345678" class="snippet-item">
							<svg viewBox="0 0 24 24" fill="currentColor">
								<path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C9.61 21 3 14.39 3 6a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z" />
							</svg>
							+91 97450 05300
						</a>
						<a href="mailto:info@nanmabranding.com" class="snippet-item">
							<svg viewBox="0 0 24 24" fill="currentColor">
								<path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z" />
							</svg>
							info@nanmabranding.com
						</a>
					</div>
				</div>

			</div>
		</div>
	</div>

	<div class="footer-bottom">
		<div class="container">
			<div class="footer-bottom__inner">
				<p class="footer-copy">
					Copyright &copy; <?php echo date('Y'); ?>
					<a href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>.
					All rights reserved.
				</p>
				<p class="footer-credit">
					Developed by <a href="#" target="_blank" rel="noopener">Nanma Branding</a>
				</p>
			</div>
		</div>
	</div>

	<button class="back-to-top" id="backToTop" aria-label="Back to top">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
			<path d="M18 15l-6-6-6 6" />
		</svg>
	</button>

</footer>
<script>
	(function() {
		'use strict';

		const btn = document.getElementById('backToTop');
		if (!btn) return;

		// Show button after scrolling 400px
		window.addEventListener('scroll', () => {
			btn.classList.toggle('is-visible', window.scrollY > 400);
		}, {
			passive: true
		});

		btn.addEventListener('click', () => {
			window.scrollTo({
				top: 0,
				behavior: 'smooth'
			});
		});

	})();
</script>
</div><!-- #page -->

<?php wp_footer(); ?>

</body>

</html>