<?php
/**
 * Admin screen: edit slides (image, text), autoplay speed and fonts.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', 'tsl_admin_menu' );
function tsl_admin_menu() {
	add_menu_page( TSL_NAME, TSL_NAME, 'manage_options', TSL_PAGE, 'tsl_admin_page', 'dashicons-images-alt2', 58 );
}

add_action( 'admin_init', 'tsl_admin_init' );
function tsl_admin_init() {
	register_setting( 'tsl_group', TSL_OPTION, array( 'sanitize_callback' => 'tsl_sanitize' ) );
}

add_action( 'admin_enqueue_scripts', 'tsl_admin_assets' );
function tsl_admin_assets( $hook ) {
	if ( 'toplevel_page_' . TSL_PAGE !== $hook ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'tsl-admin', TSL_URL . 'assets/admin.css', array(), TSL_VERSION );
	wp_enqueue_script( 'tsl-admin', TSL_URL . 'assets/admin.js', array( 'jquery', 'jquery-ui-sortable' ), TSL_VERSION, true );
}

/**
 * Clean everything that is saved.
 */
function tsl_sanitize( $in ) {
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
	if ( ! get_settings_errors( TSL_OPTION ) ) {
		add_settings_error( TSL_OPTION, 'tsl-saved', 'Slides saved.', 'updated' );
	}
	return $out;
}

/**
 * One slide box. $i is the array key ('__i__' in the "new slide" template).
 */
function tsl_admin_slide( $i, $s ) {
	$s    = wp_parse_args( $s, tsl_empty_slide() );
	$name = TSL_OPTION . '[slides][' . $i . ']';
	?>
	<div class="tsl-slide">
		<div class="tsl-slide-head">
			<span class="tsl-handle dashicons dashicons-move" title="Drag to reorder"></span>
			<strong class="tsl-slide-label">Slide</strong>
			<span class="tsl-slide-name"><?php echo esc_html( $s['title'] ); ?></span>
			<button type="button" class="button-link tsl-up" title="Move up">&#8593;</button>
			<button type="button" class="button-link tsl-down" title="Move down">&#8595;</button>
			<button type="button" class="button-link button-link-delete tsl-remove">Remove</button>
		</div>
		<div class="tsl-slide-body">
			<div class="tsl-image-col">
				<div class="tsl-preview"><?php if ( $s['image'] ) : ?><img src="<?php echo esc_url( $s['image'] ); ?>" alt=""><?php endif; ?></div>
				<button type="button" class="button tsl-pick">Choose image</button>
				<label>Image URL
					<input type="url" class="widefat tsl-image" name="<?php echo esc_attr( $name ); ?>[image]" value="<?php echo esc_attr( $s['image'] ); ?>" placeholder="https://">
				</label>
				<label>Image description (alt text)
					<input type="text" class="widefat tsl-alt" name="<?php echo esc_attr( $name ); ?>[alt]" value="<?php echo esc_attr( $s['alt'] ); ?>">
				</label>
			</div>
			<div class="tsl-text-col">
				<label>Title
					<input type="text" class="widefat tsl-title" name="<?php echo esc_attr( $name ); ?>[title]" value="<?php echo esc_attr( $s['title'] ); ?>">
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

function tsl_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$o = tsl_get_options();
	?>
	<div class="wrap tsl-admin">
		<h1><?php echo esc_html( TSL_NAME ); ?></h1>
		<?php settings_errors( TSL_OPTION ); ?>

		<div class="tsl-help">
			<p><strong>Shortcode:</strong> <code>[<?php echo esc_html( TSL_SHORTCODE ); ?>]</code>.
			In a theme file: <code>&lt;?php echo do_shortcode( '[<?php echo esc_html( TSL_SHORTCODE ); ?>]' ); ?&gt;</code></p>
			<p><strong>Coloured words:</strong> wrap words in <code>[t]teal words[/t]</code> or <code>[o]orange words[/o]</code>.
			Leave an empty line in a description to start a new paragraph.</p>
		</div>

		<form method="post" action="options.php">
			<?php settings_fields( 'tsl_group' ); ?>

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="tsl-delay">Auto slide every</label></th>
					<td><input id="tsl-delay" type="number" min="2" max="60" step="1" name="<?php echo esc_attr( TSL_OPTION ); ?>[delay]" value="<?php echo esc_attr( $o['delay'] ); ?>" class="small-text"> seconds</td>
				</tr>
				<tr>
					<th scope="row">Fonts</th>
					<td><label><input type="checkbox" name="<?php echo esc_attr( TSL_OPTION ); ?>[fonts]" value="1" <?php checked( ! empty( $o['fonts'] ) ); ?>>
					Load Cinzel, Playfair Display and Poppins from Google Fonts</label>
					<p class="description">Untick if your theme already loads these fonts, or if you don't want to use Google Fonts.</p></td>
				</tr>
			</table>

			<h2>Slides</h2>
			<div class="tsl-slides">
				<?php foreach ( $o['slides'] as $i => $s ) { tsl_admin_slide( $i, $s ); } ?>
			</div>
			<p><button type="button" class="button tsl-add">+ Add slide</button></p>

			<script type="text/html" class="tsl-template"><?php tsl_admin_slide( '__i__', array() ); ?></script>

			<?php submit_button( 'Save slides' ); ?>
		</form>
	</div>
	<?php
}
