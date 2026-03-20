<?php

/**
 * Nanma functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Nanma
 */

if (! defined('_S_VERSION')) {
	// Replace the version number of the theme on each release.
	define('_S_VERSION', '1.0.0');
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function nanma_setup()
{
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on Nanma, use a find and replace
		* to change 'nanma' to the name of your theme in all the template files.
		*/
	load_theme_textdomain('nanma', get_template_directory() . '/languages');

	// Add default posts and comments RSS feed links to head.
	add_theme_support('automatic-feed-links');

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support('title-tag');

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support('post-thumbnails');

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'primary' => esc_html__('Primary', 'nanma'),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'nanma_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support('customize-selective-refresh-widgets');

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action('after_setup_theme', 'nanma_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function nanma_content_width()
{
	$GLOBALS['content_width'] = apply_filters('nanma_content_width', 640);
}
add_action('after_setup_theme', 'nanma_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function nanma_widgets_init()
{
	register_sidebar(
		array(
			'name'          => esc_html__('Sidebar', 'nanma'),
			'id'            => 'sidebar-1',
			'description'   => esc_html__('Add widgets here.', 'nanma'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action('widgets_init', 'nanma_widgets_init');

/**
 * Enqueue scripts and styles.
 */
function nanma_scripts()
{
    // Load main theme styles
    wp_enqueue_style(
        'nanma-custom-style',
        get_template_directory_uri() . '/assets/css/styles.min.css',
        array(),
        wp_get_theme()->get('Version')
    );

    // Only load on search page - for performance
     if (is_search()) {
        wp_enqueue_style(
            'search-style',
            get_template_directory_uri() . '/assets/css/search-page.min.css',
            [],
            '1.0.0'
        );
    }

    wp_enqueue_script(
        'nanma-custom-script',
        get_template_directory_uri() . '/assets/js/main.min.js',
        array(),
        wp_get_theme()->get('Version'),
        array(
            'in_footer' => true,    // loads in footer
            'strategy'  => 'defer', // native WP defer (WP 6.3+)
        )
    );
}
add_action('wp_enqueue_scripts', 'nanma_scripts');

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if (defined('JETPACK__VERSION')) {
	require get_template_directory() . '/inc/jetpack.php';
}


// Register settings menu
add_action('admin_menu', function() {
    add_options_page(
        'CF7 Google Sheets',
        'CF7 → Google Sheets',
        'manage_options',
        'cf7-google-sheets',
        'cf7gs_settings_page'
    );
});

// Register settings fields
add_action('admin_init', function() {
    register_setting('cf7gs_settings', 'cf7gs_options', [
        'sanitize_callback' => 'cf7gs_sanitize_options'
    ]);

    add_settings_section('cf7gs_main', 'Google Sheets Configuration', null, 'cf7-google-sheets');

    $fields = [
        'spreadsheet_id'   => 'Spreadsheet ID',
        'sheet_name'       => 'Sheet / Tab Name',
        'service_json'     => 'Service Account JSON',
    ];

    foreach ($fields as $key => $label) {
        add_settings_field($key, $label, function() use ($key) {
            cf7gs_render_field($key);
        }, 'cf7-google-sheets', 'cf7gs_main');
    }
});

function cf7gs_sanitize_options($input) {
    return [
        'spreadsheet_id' => sanitize_text_field($input['spreadsheet_id'] ?? ''),
        'sheet_name'     => sanitize_text_field($input['sheet_name'] ?? 'Sheet1'),
        'service_json'   => wp_kses_post($input['service_json'] ?? ''),
    ];
}

function cf7gs_render_field($key) {
    $options = get_option('cf7gs_options', []);
    $value   = $options[$key] ?? '';

    if ($key === 'service_json') {
        echo '<textarea name="cf7gs_options[' . esc_attr($key) . ']" rows="8" cols="60" 
              style="font-family:monospace;font-size:12px">' . esc_textarea($value) . '</textarea>';
        echo '<p class="description">Paste the full JSON content of your Google Service Account key file.</p>';
    } else {
        echo '<input type="text" name="cf7gs_options[' . esc_attr($key) . ']" 
              value="' . esc_attr($value) . '" class="regular-text">';

        if ($key === 'spreadsheet_id') {
            echo '<p class="description">Found in the Google Sheet URL: 
                  <code>https://docs.google.com/spreadsheets/d/<strong>SPREADSHEET_ID</strong>/edit</code></p>';
        }
        if ($key === 'sheet_name') {
            echo '<p class="description">The tab name at the bottom of the sheet (default: Sheet1)</p>';
        }
    }
}

function cf7gs_settings_page() {
    ?>
    <div class="wrap">
        <h1>CF7 → Google Sheets</h1>

        <?php
        $options = get_option('cf7gs_options', []);
        if (!empty($options['spreadsheet_id']) && !empty($options['service_json'])) {
            echo '<div class="notice notice-success"><p>Configuration saved. 
                  Submissions will be sent to your Google Sheet.</p></div>';
        }
        ?>

        <form method="post" action="options.php">
            <?php
            settings_fields('cf7gs_settings');
            do_settings_sections('cf7-google-sheets');
            submit_button('Save Settings');
            ?>
        </form>

        <hr>
        <h2>Setup Instructions</h2>
        <ol>
            <li>Go to <a href="https://console.cloud.google.com/" target="_blank">Google Cloud Console</a></li>
            <li>Create a project → Enable <strong>Google Sheets API</strong></li>
            <li>Go to <strong>IAM & Admin → Service Accounts</strong> → Create a service account</li>
            <li>Create a JSON key and paste its contents in the field above</li>
            <li>Copy the service account email and <strong>share your Google Sheet</strong> with it (Editor access)</li>
            <li>Paste your Spreadsheet ID and Sheet name above</li>
        </ol>

        <h2>Column Mapping</h2>
        <p>Make sure the Google Sheet has these headers in <strong>Row 1</strong>:</p>
        <code>Timestamp | Name | Email | Phone | Subject | Message</code>
    </div>
    <?php
}

// google sheet api integration
function cf7gs_get_access_token() {
    $options      = get_option('cf7gs_options', []);
    $service_json = $options['service_json'] ?? '';

    if (empty($service_json)) return false;

    $credentials = json_decode($service_json, true);
    if (!$credentials) return false;

    $now    = time();
    $expiry = $now + 3600;
    $scope  = 'https://www.googleapis.com/auth/spreadsheets';

    // Build JWT
    $header  = base64_encode(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
    $payload = base64_encode(json_encode([
        'iss'   => $credentials['client_email'],
        'scope' => $scope,
        'aud'   => 'https://oauth2.googleapis.com/token',
        'exp'   => $expiry,
        'iat'   => $now,
    ]));

    $base       = $header . '.' . $payload;
    $private_key = openssl_pkey_get_private($credentials['private_key']);
    openssl_sign($base, $signature, $private_key, 'SHA256');
    $jwt = $base . '.' . base64_encode($signature);

    // Exchange JWT for access token
    $response = wp_remote_post('https://oauth2.googleapis.com/token', [
        'body' => [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion'  => $jwt,
        ],
    ]);

    if (is_wp_error($response)) return false;

    $body = json_decode(wp_remote_retrieve_body($response), true);
    return $body['access_token'] ?? false;
}

function cf7gs_append_row($row_data) {
    $options        = get_option('cf7gs_options', []);
    $spreadsheet_id = $options['spreadsheet_id'] ?? '';
    $sheet_name     = $options['sheet_name'] ?? 'Sheet1';

    if (empty($spreadsheet_id)) return false;

    $token = cf7gs_get_access_token();
    if (!$token) return false;

    $range = urlencode($sheet_name . '!A1');
    $url   = "https://sheets.googleapis.com/v4/spreadsheets/{$spreadsheet_id}/values/{$range}:append?valueInputOption=USER_ENTERED";

    $response = wp_remote_post($url, [
        'headers' => [
            'Authorization' => 'Bearer ' . $token,
            'Content-Type'  => 'application/json',
        ],
        'body' => json_encode([
            'values' => [$row_data],
        ]),
    ]);

    return !is_wp_error($response);
}

// hook into cf7
function nanma_cf7_to_sheets( $contact_form ) {
    $submission = WPCF7_Submission::get_instance();
    if ( ! $submission ) return;

    $data = $submission->get_posted_data();

    $row = [
        current_time( 'Y-m-d H:i:s' ),
        sanitize_text_field( $data['your-name']      ?? '' ),
        sanitize_email(      $data['your-email']     ?? '' ),
        sanitize_text_field( $data['your-phone']     ?? '' ),
        sanitize_text_field( $data['your-subject']   ?? '' ),
        sanitize_textarea_field( $data['your-message'] ?? '' ),
    ];

    cf7gs_append_row( $row );
}

add_action( 'wpcf7_mail_sent',   'nanma_cf7_to_sheets' );
add_action( 'wpcf7_mail_failed', 'nanma_cf7_to_sheets' );


add_action( 'pre_get_posts', function( $query ) {
    if ( $query->is_search() && ! is_admin() && $query->is_main_query() ) {
        $type = $_GET['post_type_filter'] ?? 'all';
        if ( in_array( $type, [ 'post', 'page' ], true ) ) {
            $query->set( 'post_type', $type );
        } else {
            $query->set( 'post_type', [ 'post', 'page' ] );
        }
    }
} );