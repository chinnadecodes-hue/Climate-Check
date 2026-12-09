<?php
/**
 * Admin screen: edit slides (image, text), autoplay speed and fonts.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', 'thsl_admin_menu' );
function thsl_admin_menu() {
	add_menu_page( THSL_NAME, THSL_NAME, 'manage_options', THSL_PAGE, 'thsl_admin_page', 'dashicons-images-alt2', 59 );
}

add_action( 'admin_init', 'thsl_admin_init' );
function thsl_admin_init() {
	register_setting( 'thsl_group', THSL_OPTION, array( 'sanitize_callback' => 'thsl_sanitize' ) );
}

add_action( 'admin_enqueue_scripts', 'thsl_admin_assets' );
function thsl_admin_assets( $hook ) {
	if ( 'toplevel_page_' . THSL_PAGE !== $hook ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'thsl-admin', THSL_URL . 'assets/admin.css', array(), THSL_VERSION );
	wp_enqueue_script( 'thsl-admin', THSL_URL . 'assets/admin.js', array( 'jquery', 'jquery-ui-sortable' ), THSL_VERSION, true );
}

/**
 * Clean everything that is saved.
 */
function thsl_sanitize( $in ) {
	$out = array( 'delay' => 6, 'fonts' => 0, 'slides' => array() );
	if ( ! is_array( $in ) ) {
		return $out;
	}
	$out['delay'] = isset( $in['delay'] ) ? min( 60, max( 2, absint( $in['delay'] ) ) ) : 6;
	$out['fonts'] = empty( $in['fonts'] ) ? 0 : 1;

	if ( ! empty( $in['slides'] ) && is_array( $in['slides'] ) ) {
		foreach ( $in['slides'] as $s ) {
			if ( ! is_array( $s ) ) {
				continue;
			}
			$slide = array(
				'image'       => esc_url_raw( trim( isset( $s['image'] ) ? $s['image'] : '' ) ),
				'alt'         => sanitize_text_field( isset( $s['alt'] ) ? $s['alt'] : '' ),
				'title'       => sanitize_text_field( isset( $s['title'] ) ? $s['title'] : '' ),
				'subtitle'    => sanitize_text_field( isset( $s['subtitle'] ) ? $s['subtitle'] : '' ),
				'description' => sanitize_textarea_field( isset( $s['description'] ) ? $s['description'] : '' ),
				'caption'     => sanitize_textarea_field( isset( $s['caption'] ) ? $s['caption'] : '' ),
			);
			if ( '' === implode( '', $slide ) ) {
				continue; // skip completely empty slides
			}
			$out['slides'][] = $slide;
		}
	}
	if ( ! get_settings_errors( THSL_OPTION ) ) {
		add_settings_error( THSL_OPTION, 'thsl-saved', 'Slides saved.', 'updated' );
	}
	return $out;
}

/**
 * One slide box. $i is the array key ('__i__' in the "new slide" template).
 */
function thsl_admin_slide( $i, $s ) {
	$s    = wp_parse_args( $s, thsl_empty_slide() );
	$name = THSL_OPTION . '[slides][' . $i . ']';
	?>
	<div class="thsl-slide">
		<div class="thsl-slide-head">
			<span class="thsl-handle dashicons dashicons-move" title="Drag to reorder"></span>
			<strong class="thsl-slide-label">Slide</strong>
			<span class="thsl-slide-name"><?php echo esc_html( $s['title'] ); ?></span>
			<button type="button" class="button-link thsl-up" title="Move up">&#8593;</button>
			<button type="button" class="button-link thsl-down" title="Move down">&#8595;</button>
			<button type="button" class="button-link button-link-delete thsl-remove">Remove</button>
		</div>
		<div class="thsl-slide-body">
			<div class="thsl-image-col">
				<div class="thsl-preview"><?php if ( $s['image'] ) : ?><img src="<?php echo esc_url( $s['image'] ); ?>" alt=""><?php endif; ?></div>
				<button type="button" class="button thsl-pick">Choose image</button>
				<label>Image URL
					<input type="url" class="widefat thsl-image" name="<?php echo esc_attr( $name ); ?>[image]" value="<?php echo esc_attr( $s['image'] ); ?>" placeholder="https://">
				</label>
			</div>
			<div class="thsl-text-col">
				<label>Title
					<input type="text" class="widefat thsl-title" name="<?php echo esc_attr( $name ); ?>[title]" value="<?php echo esc_attr( $s['title'] ); ?>">
				</label>
				<label>Sub-title
					<input type="text" class="widefat" name="<?php echo esc_attr( $name ); ?>[subtitle]" value="<?php echo esc_attr( $s['subtitle'] ); ?>">
				</label>
				<label>Description
					<textarea class="widefat" rows="6" name="<?php echo esc_attr( $name ); ?>[description]"><?php echo esc_textarea( $s['description'] ); ?></textarea>
				</label>
				<label>Caption (italic, optional)
					<textarea class="widefat" rows="3" name="<?php echo esc_attr( $name ); ?>[caption]"><?php echo esc_textarea( $s['caption'] ); ?></textarea>
				</label>
			</div>
		</div>
	</div>
	<?php
}

function thsl_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$o = thsl_get_options();
	?>
	<div class="wrap thsl-admin">
		<h1><?php echo esc_html( THSL_NAME ); ?></h1>
		<?php settings_errors( THSL_OPTION ); ?>

		<div class="thsl-help">
			<p><strong>Shortcode:</strong> <code>[<?php echo esc_html( THSL_SHORTCODE ); ?>]</code>.
			In a theme file: <code>&lt;?php echo do_shortcode( '[<?php echo esc_html( THSL_SHORTCODE ); ?>]' ); ?&gt;</code></p>
			<p><strong>Coloured words:</strong> wrap words in <code>[t]teal words[/t]</code> or <code>[o]orange words[/o]</code>.
			Leave an empty line in a description to start a new paragraph.</p>
		</div>

		<form method="post" action="options.php">
			<?php settings_fields( 'thsl_group' ); ?>

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="thsl-delay">Auto slide every</label></th>
					<td><input id="thsl-delay" type="number" min="2" max="60" step="1" name="<?php echo esc_attr( THSL_OPTION ); ?>[delay]" value="<?php echo esc_attr( $o['delay'] ); ?>" class="small-text"> seconds</td>
				</tr>
				<tr>
					<th scope="row">Fonts</th>
					<td><label><input type="checkbox" name="<?php echo esc_attr( THSL_OPTION ); ?>[fonts]" value="1" <?php checked( ! empty( $o['fonts'] ) ); ?>>
					Load Cinzel, Playfair Display and Poppins from Google Fonts</label>
					<p class="description">Untick if your theme already loads these fonts, or if you don't want to use Google Fonts.</p></td>
				</tr>
			</table>

			<h2>Slides</h2>
			<div class="thsl-slides">
				<?php foreach ( $o['slides'] as $i => $s ) { thsl_admin_slide( $i, $s ); } ?>
			</div>
			<p><button type="button" class="button thsl-add">+ Add slide</button></p>

			<script type="text/html" class="thsl-template"><?php thsl_admin_slide( '__i__', array() ); ?></script>

			<?php submit_button( 'Save slides' ); ?>
		</form>
	</div>
	<?php
}
