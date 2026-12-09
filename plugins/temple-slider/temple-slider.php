<?php
/**
 * Plugin Name: Temple Slider
 * Description: Light temple slider (text left, framed image right, dots, auto slide, image hover zoom). Edit slides under "Temple Slider" in the admin menu, then add the shortcode [temple_slider].
 * Version:     2.3.0
 * Requires at least: 5.0
 * Requires PHP: 7.0
 * Text Domain: temple-slider
 */

defined( 'ABSPATH' ) || exit;

define( 'TSL_VERSION', '2.3.0' );
define( 'TSL_DIR', plugin_dir_path( __FILE__ ) );
define( 'TSL_URL', plugin_dir_url( __FILE__ ) );
define( 'TSL_OPTION', 'temple_slider_options' );
define( 'TSL_SHORTCODE', 'temple_slider' );
define( 'TSL_PAGE', 'temple-slider' );
define( 'TSL_NAME', 'Temple Slider' );
define( 'TSL_FONTS', 'https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600&family=Playfair+Display:ital,wght@0,400;1,400&family=Poppins:wght@400;500;600&display=swap' );

require_once TSL_DIR . 'includes/defaults.php';
require_once TSL_DIR . 'includes/common.php';
require_once TSL_DIR . 'includes/admin.php';

/**
 * Shortcode: [temple_slider]. Options: id="..." (which slider), delay="8" (seconds), width="full" (full screen width).
 */
function tsl_shortcode( $atts = array() ) {
	$o     = tsl_get_options();
	$atts  = shortcode_atts( array( 'id' => 'default', 'delay' => '', 'width' => '' ), $atts, TSL_SHORTCODE );
	$full  = ( 'full' === strtolower( trim( (string) $atts['width'] ) ) );
	$delay = tsl_delay_ms( $atts['delay'], $o['delay'] );

	$slides = tsl_get_slides( $atts['id'] );
	if ( empty( $slides ) ) {
		if ( ! current_user_can( 'manage_options' ) ) {
			return '';
		}
		$msg = null === $slides ? 'there is no slider with id "' . $atts['id'] . '".' : 'this slider has no slides yet.';
		return '<p><em>' . esc_html( TSL_NAME . ': ' . $msg . ' Check it in the admin menu.' ) . '</em></p>';
	}

	$n = count( $slides );
	ob_start();
	?>
<section class="tslider<?php echo $full ? ' ts-full' : ''; ?>" data-delay="<?php echo (int) $delay; ?>" aria-roledescription="carousel" aria-label="Temple highlights">
	<div class="ts-wrap">
		<div class="ts-viewport">
			<div class="ts-track">
				<?php foreach ( $slides as $i => $s ) : ?>
				<article class="ts-slide" aria-roledescription="slide" aria-label="<?php echo esc_attr( ( $i + 1 ) . ' of ' . $n ); ?>">
					<div class="ts-text">
						<?php if ( '' !== $s['title'] ) : ?><div class="ts-title" role="heading" aria-level="2"><?php echo esc_html( $s['title'] ); ?></div><?php endif; ?>
						<?php if ( '' !== $s['subtitle'] ) : ?><div class="ts-sub"><?php echo esc_html( $s['subtitle'] ); ?></div><?php endif; ?>
						<span class="ts-rule"></span>
						<?php echo tsl_paragraphs( $s['description'], 'ts-info' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?>
						<?php echo tsl_paragraphs( $s['caption'], 'ts-cap' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?>
					</div>
					<?php if ( '' !== $s['image'] ) : ?>
					<figure class="ts-frame">
						<div class="ts-img"><img src="<?php echo esc_url( $s['image'] ); ?>" alt="<?php echo esc_attr( $s['alt'] ); ?>" decoding="async"></div>
					</figure>
					<?php endif; ?>
				</article>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="ts-nav"><div class="ts-dots"><?php for ( $k = 0; $k < $n; $k++ ) : ?><button type="button" class="ts-dot<?php echo 0 === $k ? ' is-active' : ''; ?>" aria-label="Go to slide <?php echo (int) ( $k + 1 ); ?>"></button><?php endfor; ?></div></div>
	</div>
</section>
	<?php
	$html = tsl_compact( ob_get_clean() );

	return tsl_assets_css( 'slider.css', 'tsl-css', ! empty( $o['fonts'] ) )
		. $html
		. tsl_assets_js( 'slider.js', 'tsl-js' );
}
add_shortcode( TSL_SHORTCODE, 'tsl_shortcode' );

/**
 * Load the CSS and JS on every front-end page from the start (small files: about 4 KB
 * CSS + 4 KB JS). This makes the slider work even when the theme loads pages without a
 * full reload (page transitions/AJAX), or strips scripts from page content.
 */
add_action( 'wp_enqueue_scripts', 'tsl_enqueue_assets' );
function tsl_enqueue_assets() {
	$o = tsl_get_options();
	if ( ! empty( $o['fonts'] ) ) {
		wp_enqueue_style( 'tsl-fonts', TSL_FONTS, array(), null );
	}
	wp_enqueue_style( 'tsl-style', TSL_URL . 'assets/slider.css', array(), TSL_VERSION );
	wp_enqueue_script( 'tsl-script', TSL_URL . 'assets/slider.js', array(), TSL_VERSION, true );
}

/* Tell caching/optimisation tools to leave the slider script alone. */
add_filter( 'script_loader_tag', 'tsl_script_tag', 10, 2 );
function tsl_script_tag( $tag, $handle ) {
	if ( 'tsl-script' === $handle && false === strpos( $tag, 'nowprocket' ) ) {
		$tag = str_replace( '<script ', '<script' . tsl_script_attrs() . ' ', $tag );
	}
	return $tag;
}

register_activation_hook( __FILE__, 'tsl_activate' );
function tsl_activate() {
	if ( false === get_option( TSL_OPTION ) ) {
		add_option( TSL_OPTION, tsl_default_options() );
	}
}

/* "Edit slides" link on the Plugins screen */
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), function ( $links ) {
	array_unshift( $links, '<a href="' . esc_url( admin_url( 'admin.php?page=' . TSL_PAGE ) ) . '">Edit slides</a>' );
	return $links;
} );
