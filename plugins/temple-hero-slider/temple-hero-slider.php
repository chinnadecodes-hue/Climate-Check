<?php
/**
 * Plugin Name: Temple Hero Slider
 * Description: Dark hero slider (full photo background, upcoming slide cards, arrows, progress, auto slide). Edit slides under "Temple Hero Slider" in the admin menu, then add the shortcode [temple_hero_slider].
 * Version:     2.3.0
 * Requires at least: 5.0
 * Requires PHP: 7.0
 * Text Domain: temple-hero-slider
 */

defined( 'ABSPATH' ) || exit;

define( 'THSL_VERSION', '2.3.0' );
define( 'THSL_DIR', plugin_dir_path( __FILE__ ) );
define( 'THSL_URL', plugin_dir_url( __FILE__ ) );
define( 'THSL_OPTION', 'temple_hero_slider_options' );
define( 'THSL_SHORTCODE', 'temple_hero_slider' );
define( 'THSL_PAGE', 'temple-hero-slider' );
define( 'THSL_NAME', 'Temple Hero Slider' );
define( 'THSL_FONTS', 'https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600&family=Playfair+Display:ital,wght@0,400;1,400&family=Poppins:wght@400;500;600&display=swap' );

require_once THSL_DIR . 'includes/defaults.php';
require_once THSL_DIR . 'includes/common.php';
require_once THSL_DIR . 'includes/admin.php';

/**
 * Shortcode: [temple_hero_slider]. Options: id="..." (which slider), delay="8" (seconds), width="full" (full screen width).
 */
function thsl_shortcode( $atts = array() ) {
	$o     = thsl_get_options();
	$atts  = shortcode_atts( array( 'id' => 'default', 'delay' => '', 'width' => '' ), $atts, THSL_SHORTCODE );
	$full  = ( 'full' === strtolower( trim( (string) $atts['width'] ) ) );
	$delay = thsl_delay_ms( $atts['delay'], $o['delay'] );

	$slides = thsl_get_slides( $atts['id'] );
	if ( empty( $slides ) ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			return '';
		}
		$msg = null === $slides ? 'there is no slider with id "' . $atts['id'] . '".' : 'this slider has no slides yet.';
		return '<p><em>' . esc_html( THSL_NAME . ': ' . $msg . ' Check it in the admin menu.' ) . '</em></p>';
	}

	/* Slides go to the script as JSON data, not as HTML on the page, so theme
	   scripts that rewrite headings and paragraphs cannot change them. */
	$data = array();
	foreach ( $slides as $s ) {
		$data[] = array(
			'img'   => esc_url_raw( $s['image'] ),
			'kick'  => $s['subtitle'],
			'title' => $s['title'],
			'info'  => thsl_paragraphs( $s['description'], 'th-info' ),
			'cap'   => thsl_paragraphs( $s['caption'], 'th-cap' ),
		);
	}
	$first = $slides[0];

	ob_start();
	?>
<div class="thero-section<?php echo $full ? ' th-full' : ''; ?>">
	<section class="thero" data-delay="<?php echo (int) $delay; ?>" data-slides="<?php echo esc_attr( wp_json_encode( $data ) ); ?>" aria-roledescription="carousel" aria-label="Temple highlights">
		<div class="th-bgs"></div>
		<div class="th-shade"></div>
		<div class="th-content" aria-live="polite">
			<?php if ( '' !== $first['subtitle'] ) : ?><div class="th-kick"><?php echo esc_html( $first['subtitle'] ); ?></div><?php endif; ?>
			<?php if ( '' !== $first['title'] ) : ?><div class="th-title" role="heading" aria-level="2"><?php echo esc_html( $first['title'] ); ?></div><?php endif; ?>
			<?php echo $data[0]['info'] . $data[0]['cap']; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in thsl_paragraphs(). ?>
		</div>
		<div class="th-cards"></div>

		<div class="th-bar">
			<button class="th-arrow th-prev" type="button" aria-label="Previous slide">&#8592;</button>
			<button class="th-arrow th-next" type="button" aria-label="Next slide">&#8594;</button>
			<div class="th-progress"><span></span></div>
			<div class="th-num"></div>
		</div>
	</section>
</div>
	<?php
	$html = thsl_compact( ob_get_clean() );

	return thsl_assets_css( 'hero.css', 'thsl-css', ! empty( $o['fonts'] ) )
		. $html
		. thsl_assets_js( 'hero.js', 'thsl-js' );
}
add_shortcode( THSL_SHORTCODE, 'thsl_shortcode' );

/**
 * Load the CSS and JS on every front-end page from the start (small files: about 4 KB
 * CSS + 4 KB JS). This makes the slider work even when the theme loads pages without a
 * full reload (page transitions/AJAX), or strips scripts from page content.
 */
add_action( 'wp_enqueue_scripts', 'thsl_enqueue_assets' );
function thsl_enqueue_assets() {
	$o = thsl_get_options();
	if ( ! empty( $o['fonts'] ) ) {
		wp_enqueue_style( 'thsl-fonts', THSL_FONTS, array(), null );
	}
	wp_enqueue_style( 'thsl-style', THSL_URL . 'assets/hero.css', array(), THSL_VERSION );
	wp_enqueue_script( 'thsl-script', THSL_URL . 'assets/hero.js', array(), THSL_VERSION, true );
}

/* Tell caching/optimisation tools to leave the slider script alone. */
add_filter( 'script_loader_tag', 'thsl_script_tag', 10, 2 );
function thsl_script_tag( $tag, $handle ) {
	if ( 'thsl-script' === $handle && false === strpos( $tag, 'nowprocket' ) ) {
		$tag = str_replace( '<script ', '<script' . thsl_script_attrs() . ' ', $tag );
	}
	return $tag;
}

register_activation_hook( __FILE__, 'thsl_activate' );
function thsl_activate() {
	if ( false === get_option( THSL_OPTION ) ) {
		add_option( THSL_OPTION, thsl_default_options() );
	}
}

/* "Edit slides" link on the Plugins screen */
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), function ( $links ) {
	array_unshift( $links, '<a href="' . esc_url( admin_url( 'admin.php?page=' . THSL_PAGE ) ) . '">Edit slides</a>' );
	return $links;
} );
