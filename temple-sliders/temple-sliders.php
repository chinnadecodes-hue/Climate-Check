<?php
/**
 * Plugin Name: Temple Sliders
 * Description: Two temple sliders as shortcodes: [temple_slider] and [temple_hero_slider].
 * Version:     1.0.1
 * Requires at least: 5.0
 * Requires PHP: 7.0
 */

defined( 'ABSPATH' ) || exit;

define( 'TEMPLE_SLIDERS_VERSION', '1.0.1' );
define( 'TEMPLE_SLIDERS_URL', plugin_dir_url( __FILE__ ) );
define( 'TEMPLE_SLIDERS_DIR', plugin_dir_path( __FILE__ ) );

/**
 * Register the CSS, JS and fonts. They are only loaded on pages that use a shortcode.
 */
function temple_sliders_register_assets() {
	wp_register_style(
		'temple-sliders-fonts',
		'https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600&family=Playfair+Display:ital,wght@0,400;1,400&family=Poppins:wght@400;500;600&display=swap',
		array(),
		null
	);
	wp_register_style(
		'temple-sliders',
		TEMPLE_SLIDERS_URL . 'assets/temple-sliders.css',
		array( 'temple-sliders-fonts' ),
		TEMPLE_SLIDERS_VERSION
	);
	wp_register_script(
		'temple-sliders',
		TEMPLE_SLIDERS_URL . 'assets/temple-sliders.js',
		array(),
		TEMPLE_SLIDERS_VERSION,
		true // load in footer
	);

	// If the page content contains a shortcode, load the CSS in <head> (no flash of unstyled content).
	if ( is_singular() ) {
		$post = get_post();
		if ( $post && ( has_shortcode( $post->post_content, 'temple_slider' ) || has_shortcode( $post->post_content, 'temple_hero_slider' ) ) ) {
			temple_sliders_enqueue();
		}
	}
}
add_action( 'wp_enqueue_scripts', 'temple_sliders_register_assets' );

function temple_sliders_enqueue() {
	wp_enqueue_style( 'temple-sliders' );
	wp_enqueue_script( 'temple-sliders' );
}

/**
 * Render a template file and return its HTML.
 */
function temple_sliders_render( $file, $atts, $tag ) {
	$atts  = shortcode_atts( array( 'delay' => 6000 ), $atts, $tag );
	$delay = max( 1500, absint( $atts['delay'] ) );

	// Fallback for templates, widgets and page builders: enqueue when the shortcode runs.
	temple_sliders_enqueue();

	ob_start();
	include TEMPLE_SLIDERS_DIR . 'templates/' . $file;
	// Strip new lines between tags so wpautop/editors cannot inject <p> or <br>.
	return preg_replace( '/>\s+</', '> <', trim( ob_get_clean() ) );
}

function temple_sliders_shortcode_slider( $atts = array(), $content = null, $tag = 'temple_slider' ) {
	return temple_sliders_render( 'slider.php', $atts, $tag );
}
add_shortcode( 'temple_slider', 'temple_sliders_shortcode_slider' );

function temple_sliders_shortcode_hero( $atts = array(), $content = null, $tag = 'temple_hero_slider' ) {
	return temple_sliders_render( 'hero.php', $atts, $tag );
}
add_shortcode( 'temple_hero_slider', 'temple_sliders_shortcode_hero' );
