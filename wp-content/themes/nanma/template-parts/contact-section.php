<section class="contact-section" id="contact">

    <div class="contact-glow-a" aria-hidden="true"></div>
    <div class="contact-glow-b" aria-hidden="true"></div>

    <div class="contact-grain" aria-hidden="true"></div>

    <div class="container">

        <div class="contact-header anim-el">
            <div class="section-tag">
                <span class="line"></span>
                GET IN TOUCH
            </div>
            <h2 class="contact-title">
                Let's Start a <span class="highlight">Conversation</span>
            </h2>
        </div>

        <div class="contact-grid">

            <div class="contact-left anim-el">

                <div class="contact-map">
                    <div class="map-frame">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3934.079459716255!2d76.5561649250258!3d9.58841924049698!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3b062c7cfb84376b%3A0x7fb785d87472a77a!2sNanma%20Branding!5e0!3m2!1sen!2sin!4v1773992118129!5m2!1sen!2sin"
                            width="100%"
                            height="100%"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Our Location"></iframe>
                    </div>
                    <div class="map-badge">
                        <span class="map-badge__dot"></span>
                        We're Here
                    </div>
                </div>

                <div class="contact-details">

                    <div class="contact-detail-item anim-el" style="--delay:0.05s">
                        <div class="detail-icon">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z" fill="currentColor" />
                            </svg>
                        </div>
                        <div class="detail-content">
                            <span class="detail-label">Our Location</span>
                            <p class="detail-value">
                                Nanma Branding <br/>
                                Thannickalpadi, Vadavathoor, <br/>
                                Kottayam, Kerala
                                686010</p>
                        </div>
                    </div>

                    <div class="contact-detail-item anim-el" style="--delay:0.12s">
                        <div class="detail-icon">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C9.61 21 3 14.39 3 6a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z" fill="currentColor" />
                            </svg>
                        </div>
                        <div class="detail-content">
                            <span class="detail-label">Phone Number</span>
                            <p class="detail-value">
                                <a href="tel:+61312345678">+91 97450 05300</a><br>
                            </p>
                        </div>
                    </div>

                    <div class="contact-detail-item anim-el" style="--delay:0.19s">
                        <div class="detail-icon">
                            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z" fill="currentColor" />
                            </svg>
                        </div>
                        <div class="detail-content">
                            <span class="detail-label">Email Address</span>
                            <p class="detail-value">
                                <a href="mailto:info@nanmabranding.com">info@nanmabranding.com</a><br>
                                <a href="mailto:support@nanmabranding.com">support@nanmabranding.com</a>
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            <div class="contact-right anim-el">

                <div class="contact-form-wrap">

                    <div class="form-header">
                        <h3 class="form-title">Send Us a Message</h3>
                        <p class="form-subtitle">Fill in the form below and we'll get back to you within 24 hours.</p>
                    </div>

                    <?php
                    echo do_shortcode('[contact-form-7 id="1407679" title="Main Contact Form"]');
                    ?>

                    <!-- Fallback HTML form (remove if CF7 is active) -->

                    <!-- <form class="wpcf7-form" novalidate>
                        <div class="cf7-row cf7-row--2col">
                            <div class="cf7-field">
                                <label>Your Name <span class="req">*</span></label>
                                <input type="text" name="your-name" placeholder="John Doe" required>
                            </div>
                            <div class="cf7-field">
                                <label>Your Email <span class="req">*</span></label>
                                <input type="email" name="your-email" placeholder="john@example.com" required>
                            </div>
                        </div>
                        <div class="cf7-row cf7-row--2col">
                            <div class="cf7-field">
                                <label>Phone Number</label>
                                <input type="tel" name="your-phone" placeholder="+1 (555) 000-0000">
                            </div>
                            <div class="cf7-field">
                                <label>Subject <span class="req">*</span></label>
                                <input type="text" name="your-subject" placeholder="How can we help?" required>
                            </div>
                        </div>
                        <div class="cf7-field">
                            <label>Your Message <span class="req">*</span></label>
                            <textarea name="your-message" rows="5" placeholder="Tell us about your project..." required></textarea>
                        </div>
                        <div class="cf7-field cf7-field--checkbox">
                            <label class="checkbox-label">
                                <input type="checkbox" name="acceptance" required>
                                <span class="checkbox-custom"></span>
                                I agree to the <a href="<?php echo esc_url(get_home_url() . '/privacy-policy'); ?>">Privacy Policy</a>
                            </label>
                        </div>
                        <button type="submit" class="btn-submit">
                            <span>Send Message</span>
                            <svg class="btn-icon" viewBox="0 0 24 24" fill="none">
                                <path d="M22 2L11 13M22 2L15 22l-4-9-9-4 20-7z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    </form> -->


                </div>
            </div>

        </div>
    </div>
</section>