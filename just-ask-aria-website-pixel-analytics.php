<?php
/**
 * Plugin Name:       Just Ask Aria Website Pixel Analytics
 * Plugin URI:        https://justaskaria.com/threads
 * Description:       Add your Thread Lytics pixel to WordPress in one paste. Count page views, button taps and downloads, and get a push in the Thread Lytics app when someone visits your site.
 * Version:           1.0.0
 * Author:            Just Ask Aria LLC
 * Author URI:        https://justaskaria.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       just-ask-aria-website-pixel-analytics
 * Domain Path:       /languages
 * Requires at least: 6.0
 * Requires PHP:      7.4
 *
 * @package Thread_Lytics
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'THREAD_LYTICS_VERSION', '1.0.0' );
define( 'THREAD_LYTICS_OPTION', 'thread_lytics_pixel_id' );
define( 'THREAD_LYTICS_SCRIPT_URL', 'https://rqesrbingluxyludjtrh.supabase.co/functions/v1/site-track' );

/**
 * Validate a Thread Lytics pixel ID.
 *
 * Pixel IDs are issued by the Thread Lytics app in the form
 * "tl_" followed by 20 alphanumeric characters.
 *
 * @param string $pixel_id Candidate pixel ID.
 * @return bool True when the ID matches the issued format.
 */
function thread_lytics_is_valid_pixel_id( $pixel_id ) {
	return is_string( $pixel_id ) && 1 === preg_match( '/\Atl_[A-Za-z0-9]{20}\z/', $pixel_id );
}

/**
 * Sanitize the pixel ID setting before it is stored.
 *
 * An empty value is allowed so the pixel can be switched off by
 * clearing the field. Anything that is not a well-formed pixel ID
 * is rejected and the previously stored value is kept.
 *
 * @param mixed $value Submitted value.
 * @return string Sanitized pixel ID, or an empty string.
 */
function thread_lytics_sanitize_pixel_id( $value ) {
	$value = is_string( $value ) ? trim( $value ) : '';

	if ( '' === $value ) {
		return '';
	}

	if ( ! thread_lytics_is_valid_pixel_id( $value ) ) {
		add_settings_error(
			THREAD_LYTICS_OPTION,
			'thread_lytics_invalid_pixel_id',
			__( 'That does not look like a Thread Lytics pixel ID. It should start with "tl_" followed by 20 letters or numbers — copy it exactly from the Thread Lytics app.', 'just-ask-aria-website-pixel-analytics' )
		);
		return (string) get_option( THREAD_LYTICS_OPTION, '' );
	}

	return $value;
}

/**
 * Register the plugin setting.
 */
function thread_lytics_register_settings() {
	register_setting(
		'thread_lytics_settings',
		THREAD_LYTICS_OPTION,
		array(
			'type'              => 'string',
			'sanitize_callback' => 'thread_lytics_sanitize_pixel_id',
			'default'           => '',
		)
	);

	add_settings_section(
		'thread_lytics_main',
		__( 'Your pixel', 'just-ask-aria-website-pixel-analytics' ),
		'thread_lytics_settings_section_intro',
		'just-ask-aria-website-pixel-analytics'
	);

	add_settings_field(
		THREAD_LYTICS_OPTION,
		__( 'Pixel ID', 'just-ask-aria-website-pixel-analytics' ),
		'thread_lytics_pixel_id_field',
		'just-ask-aria-website-pixel-analytics',
		'thread_lytics_main',
		array( 'label_for' => THREAD_LYTICS_OPTION )
	);
}
add_action( 'admin_init', 'thread_lytics_register_settings' );

/**
 * Print the intro text above the settings field.
 */
function thread_lytics_settings_section_intro() {
	echo '<p>' . esc_html__( 'Paste the pixel ID from the Thread Lytics app (Settings → Tracking Pixel). Once saved, the pixel is added to every page of your site — no code to paste and no theme files to edit.', 'just-ask-aria-website-pixel-analytics' ) . '</p>';
	echo '<p>' . esc_html__( 'Also add this site\'s domain to your pixel in the app. The pixel only counts visits from domains registered to it, so nobody else can paste your snippet somewhere and pollute your numbers.', 'just-ask-aria-website-pixel-analytics' ) . '</p>';
}

/**
 * Render the pixel ID input.
 */
function thread_lytics_pixel_id_field() {
	$pixel_id = (string) get_option( THREAD_LYTICS_OPTION, '' );
	?>
	<input
		type="text"
		id="<?php echo esc_attr( THREAD_LYTICS_OPTION ); ?>"
		name="<?php echo esc_attr( THREAD_LYTICS_OPTION ); ?>"
		value="<?php echo esc_attr( $pixel_id ); ?>"
		class="regular-text code"
		placeholder="tl_xxxxxxxxxxxxxxxxxxxx"
		autocomplete="off"
		spellcheck="false"
	/>
	<p class="description">
		<?php esc_html_e( 'Example: tl_AbCdEfGhIjKlMnOpQrSt — your own ID is in the Thread Lytics app. Leave this blank to switch the pixel off.', 'just-ask-aria-website-pixel-analytics' ); ?>
	</p>
	<?php
	if ( '' !== $pixel_id && thread_lytics_is_valid_pixel_id( $pixel_id ) ) {
		echo '<p><strong>' . esc_html__( 'Pixel active.', 'just-ask-aria-website-pixel-analytics' ) . '</strong> ';
		echo esc_html__( 'Visit your site and watch for the push notification in the Thread Lytics app: "Someone just visited your Home page."', 'just-ask-aria-website-pixel-analytics' ) . '</p>';
	}
}

/**
 * Add the settings page under Settings → Thread Lytics.
 */
function thread_lytics_add_settings_page() {
	add_options_page(
		__( 'Thread Lytics', 'just-ask-aria-website-pixel-analytics' ),
		__( 'Thread Lytics', 'just-ask-aria-website-pixel-analytics' ),
		'manage_options',
		'just-ask-aria-website-pixel-analytics',
		'thread_lytics_render_settings_page'
	);
}
add_action( 'admin_menu', 'thread_lytics_add_settings_page' );

/**
 * Render the settings page.
 *
 * The form posts to options.php, which verifies the settings nonce
 * (settings_fields) and the manage_options capability before saving.
 */
function thread_lytics_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html__( 'Thread Lytics', 'just-ask-aria-website-pixel-analytics' ); ?></h1>
		<p>
			<?php
			echo esc_html__( 'Thread Lytics shows home business owners their Threads numbers and their website visits in one place. This plugin installs your Thread Lytics pixel on this WordPress site.', 'just-ask-aria-website-pixel-analytics' );
			?>
		</p>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'thread_lytics_settings' );
			do_settings_sections( 'just-ask-aria-website-pixel-analytics' );
			submit_button( __( 'Save pixel ID', 'just-ask-aria-website-pixel-analytics' ) );
			?>
		</form>
		<h2><?php esc_html_e( 'What gets counted', 'just-ask-aria-website-pixel-analytics' ); ?></h2>
		<p>
			<?php esc_html_e( 'Page views, button taps and file downloads on this site. When a visitor fills in a form on your site, the name they typed can be attached to their later visits, so you can see when a known person comes back. Nothing is counted until you save a pixel ID above, and clearing the field switches the pixel off.', 'just-ask-aria-website-pixel-analytics' ); ?>
		</p>
		<p>
			<?php
			printf(
				/* translators: 1: opening link tag to the Thread Lytics docs, 2: closing link tag. */
				esc_html__( 'Full install and verification steps are in the %1$sThread Lytics docs%2$s.', 'just-ask-aria-website-pixel-analytics' ),
				'<a href="https://community.justaskaria.com/thread-lytics/pixel-install" target="_blank" rel="noopener noreferrer">',
				'</a>'
			);
			?>
		</p>
	</div>
	<?php
}

/**
 * Add a Settings link on the Plugins screen.
 *
 * @param array $links Existing plugin action links.
 * @return array Links with the settings link first.
 */
function thread_lytics_plugin_action_links( $links ) {
	$settings_link = sprintf(
		'<a href="%s">%s</a>',
		esc_url( admin_url( 'options-general.php?page=just-ask-aria-website-pixel-analytics' ) ),
		esc_html__( 'Settings', 'just-ask-aria-website-pixel-analytics' )
	);
	array_unshift( $links, $settings_link );
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'thread_lytics_plugin_action_links' );

/**
 * Load the Thread Lytics pixel on the front end.
 *
 * This enqueues the exact hosted loader the Thread Lytics app and
 * docs hand out:
 *
 *   <!-- Thread Lytics pixel -->
 *   <script async src="https://rqesrbingluxyludjtrh.supabase.co/functions/v1/site-track?js=1&p=YOUR_PIXEL_ID"></script>
 *
 * The script is registered with the async loading strategy so it
 * never blocks rendering, and it is skipped in the admin, in feeds
 * and on previews of unpublished content.
 */
function thread_lytics_enqueue_pixel() {
	if ( is_admin() || is_feed() || is_preview() ) {
		return;
	}

	$pixel_id = (string) get_option( THREAD_LYTICS_OPTION, '' );
	if ( ! thread_lytics_is_valid_pixel_id( $pixel_id ) ) {
		return;
	}

	$src = add_query_arg(
		array(
			'js' => '1',
			'p'  => $pixel_id,
		),
		THREAD_LYTICS_SCRIPT_URL
	);

	// Null version: no &ver= is appended, so the rendered URL matches
	// the handed-out snippet exactly. The hosted loader is already
	// short-cached server-side, so updates reach sites on their own.
	wp_enqueue_script(
		'thread-lytics-pixel',
		$src,
		array(),
		null,
		array(
			'in_footer' => false,
			'strategy'  => 'async',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'thread_lytics_enqueue_pixel' );
