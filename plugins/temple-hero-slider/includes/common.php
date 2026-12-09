<?php
/**
 * Helpers shared by the shortcode and the admin screen.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Saved settings, merged with safe defaults.
 *
 * Structure: delay, fonts and 'sets' (one entry per slider):
 *   'sets' => array( 'default' => array( 'name' => 'Default slider', 'slides' => array( ... ) ), ... )
 * Version 2.2 and earlier stored a single 'slides' list: it becomes the "default" slider.
 */
function thsl_get_options() {
	$o = get_option( THSL_OPTION );
	if ( ! is_array( $o ) ) {
		$o = thsl_default_options();
	}
	return thsl_normalize( $o );
}

function thsl_normalize( $o ) {
	$o = wp_parse_args( (array) $o, array( 'delay' => 6, 'fonts' => 1, 'sets' => array() ) );

	if ( empty( $o['sets'] ) && isset( $o['slides'] ) ) {
		$o['sets'] = array( 'default' => array( 'name' => 'Default slider', 'slides' => $o['slides'] ) );
	}
	unset( $o['slides'] );

	$sets = array();
	foreach ( (array) $o['sets'] as $key => $set ) {
		$key = sanitize_key( $key );
		if ( '' === $key || ! is_array( $set ) ) {
			continue;
		}
		$slides = array();
		foreach ( (array) ( isset( $set['slides'] ) ? $set['slides'] : array() ) as $sl ) {
			if ( is_array( $sl ) ) {
				$slides[] = wp_parse_args( $sl, thsl_empty_slide() );
			}
		}
		$name         = isset( $set['name'] ) ? trim( (string) $set['name'] ) : '';
		$sets[ $key ] = array( 'name' => '' !== $name ? $name : $key, 'slides' => $slides );
	}
	if ( ! isset( $sets['default'] ) ) {
		$sets = array( 'default' => array( 'name' => 'Default slider', 'slides' => array() ) ) + $sets;
	}
	$o['sets'] = $sets;
	return $o;
}

/**
 * Slides of one slider, or null when there is no slider with that id.
 */
function thsl_get_slides( $id ) {
	$o  = thsl_get_options();
	$id = sanitize_key( (string) $id );
	if ( '' === $id ) {
		$id = 'default';
	}
	return isset( $o['sets'][ $id ] ) ? $o['sets'][ $id ]['slides'] : null;
}

function thsl_empty_slide() {
	return array( 'image' => '', 'alt' => '', 'title' => '', 'subtitle' => '', 'description' => '', 'caption' => '' );
}

/**
 * Delay in milliseconds. The shortcode value wins over the saved one.
 * Numbers under 100 are read as seconds, larger ones as milliseconds.
 */
function thsl_delay_ms( $attr, $saved_seconds ) {
	$v = ( '' !== (string) $attr ) ? (float) $attr : (float) $saved_seconds;
	if ( $v > 0 && $v < 100 ) {
		$v *= 1000;
	}
	return (int) max( 1500, $v ? $v : 6000 );
}

/**
 * Escape text, then turn [t]..[/t] into teal and [o]..[/o] into orange highlights.
 */
function thsl_format_text( $text ) {
	$html = esc_html( $text );
	$html = preg_replace( '#\[t\](.*?)\[/t\]#s', '<span class="t">$1</span>', $html );
	$html = preg_replace( '#\[o\](.*?)\[/o\]#s', '<span class="o">$1</span>', $html );
	return $html;
}

/**
 * Text split into paragraphs on blank lines. Single line breaks become spaces.
 * Uses <div> rather than <p> so theme text effects that rewrite paragraphs leave it alone.
 */
function thsl_paragraphs( $text, $class ) {
	$text = trim( str_replace( "\r", '', (string) $text ) );
	if ( '' === $text ) {
		return '';
	}
	$out = '';
	foreach ( preg_split( "/\n\s*\n/", $text ) as $para ) {
		$para = trim( preg_replace( '/\s+/', ' ', $para ) );
		if ( '' !== $para ) {
			$out .= '<div class="' . esc_attr( $class ) . '">' . thsl_format_text( $para ) . '</div>';
		}
	}
	return $out;
}

/**
 * Remove line breaks between tags so editors and wpautop cannot add <p> or <br>.
 */
function thsl_compact( $html ) {
	return trim( preg_replace( '/>\s*\n\s*</', '><', $html ) );
}

/**
 * Load the plugin's CSS and JS together with the first slider on the page, as normal
 * <link> and <script src> tags pointing at the plugin's files. Loading them with the
 * slider means the effects work everywhere the shortcode works: pages, posts, theme
 * templates, widgets, Elementor and other builders. Because they are separate files,
 * WordPress text filters (curly quotes, &#038; and so on) can never change them.
 */
function thsl_assets_css( $file, $id, $fonts ) {
	static $done = false;
	if ( $done || ! thsl_print_assets_inline() ) {
		return '';
	}
	$done = true;

	$out = '';
	if ( $fonts ) {
		$out .= '<link rel="stylesheet" id="' . esc_attr( $id ) . '-fonts" href="' . esc_url( THSL_FONTS ) . '" media="all">';
	}
	$out .= '<link rel="stylesheet" id="' . esc_attr( $id ) . '" href="' . esc_url( THSL_URL . 'assets/' . $file . '?ver=' . THSL_VERSION ) . '" media="all">';
	return $out;
}

/**
 * Attributes that tell speed/caching tools to leave the slider script alone:
 * Cloudflare Rocket Loader, LiteSpeed Cache, WP Rocket (Delay JS), Autoptimize,
 * WP Fastest Cache, PageSpeed. Without them, these tools often delay or bundle the
 * script for logged-out visitors, and the slider stays on its first slide.
 */
function thsl_script_attrs() {
	return ' data-cfasync="false" data-no-optimize="1" data-no-defer="1" data-no-minify="1" data-noptimize="1" data-pagespeed-no-defer data-wpfc-render="false" nowprocket';
}

function thsl_assets_js( $file, $id ) {
	static $done = false;
	if ( $done || ! thsl_print_assets_inline() ) {
		return '';
	}
	$done = true;
	return '<script id="' . esc_attr( $id ) . '" src="' . esc_url( THSL_URL . 'assets/' . $file . '?ver=' . THSL_VERSION ) . '"' . thsl_script_attrs() . '></script>';
}

/**
 * The CSS/JS are normally loaded by WordPress for every page (thsl_enqueue_assets).
 * The shortcode prints them itself only when that is too late or not available:
 * after the page footer was already sent, or in AJAX/REST previews of page builders.
 */
function thsl_print_assets_inline() {
	return did_action( 'wp_footer' ) || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST );
}
