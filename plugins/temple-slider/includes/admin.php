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

function tsl_sanitize_slides( $list ) {
	$out = array();
	foreach ( (array) $list as $s ) {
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
		if ( '' !== implode( '', $slide ) ) {
			$out[] = $slide; // skip completely empty slides
		}
	}
	return $out;
}

/**
 * Clean everything that is saved. Two kinds of input arrive here:
 * - the admin form, which edits one slider ('current') and the shared settings;
 * - a whole settings array (plugin activation, adding or deleting a slider).
 */
function tsl_sanitize( $in ) {
	$existing = tsl_get_options();
	if ( ! is_array( $in ) ) {
		return $existing;
	}
	$out = array(
		'delay' => isset( $in['delay'] ) ? min( 60, max( 2, absint( $in['delay'] ) ) ) : $existing['delay'],
		'fonts' => $existing['fonts'],
		'sets'  => array(),
	);

	if ( ! isset( $in['current'] ) ) {
		/* Whole settings array */
		$out['fonts'] = isset( $in['fonts'] ) ? ( empty( $in['fonts'] ) ? 0 : 1 ) : $existing['fonts'];
		foreach ( tsl_normalize( $in )['sets'] as $key => $set ) {
			$out['sets'][ $key ] = array(
				'name'   => sanitize_text_field( $set['name'] ),
				'slides' => tsl_sanitize_slides( $set['slides'] ),
			);
		}
		return $out;
	}

	/* Admin form: replace only the slider being edited, keep all others */
	$out['fonts'] = empty( $in['fonts'] ) ? 0 : 1;
	$out['sets']  = $existing['sets'];
	$key          = sanitize_key( $in['current'] );
	if ( '' === $key ) {
		$key = 'default';
	}
	$name                = sanitize_text_field( isset( $in['name'] ) ? $in['name'] : '' );
	$out['sets'][ $key ] = array(
		'name'   => '' !== $name ? $name : $key,
		'slides' => tsl_sanitize_slides( isset( $in['slides'] ) ? $in['slides'] : array() ),
	);

	if ( ! get_settings_errors( TSL_OPTION ) ) {
		add_settings_error( TSL_OPTION, 'tsl-saved', 'Slider saved.', 'updated' );
	}
	return $out;
}

/**
 * Add a new slider (optionally a copy of the one being edited).
 */
add_action( 'admin_post_tsl_new_set', 'tsl_new_set' );
function tsl_new_set() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Not allowed.' );
	}
	check_admin_referer( 'tsl_new_set' );

	$o    = tsl_get_options();
	$name = sanitize_text_field( wp_unslash( isset( $_POST['name'] ) ? $_POST['name'] : '' ) );
	if ( '' === $name ) {
		$name = 'New slider';
	}
	$base = sanitize_key( sanitize_title( $name ) );
	if ( '' === $base ) {
		$base = 'slider';
	}
	$key = $base;
	for ( $n = 2; isset( $o['sets'][ $key ] ); $n++ ) {
		$key = $base . '-' . $n;
	}

	$slides = array();
	$from   = sanitize_key( wp_unslash( isset( $_POST['copy_from'] ) ? $_POST['copy_from'] : '' ) );
	if ( ! empty( $_POST['copy'] ) && isset( $o['sets'][ $from ] ) ) {
		$slides = $o['sets'][ $from ]['slides'];
	}
	$o['sets'][ $key ] = array( 'name' => $name, 'slides' => $slides );
	update_option( TSL_OPTION, $o );

	wp_safe_redirect( admin_url( 'admin.php?page=' . TSL_PAGE . '&set=' . $key . '&created=1' ) );
	exit;
}

/**
 * Delete a slider (the default slider cannot be deleted).
 */
add_action( 'admin_post_tsl_delete_set', 'tsl_delete_set' );
function tsl_delete_set() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Not allowed.' );
	}
	$key = sanitize_key( wp_unslash( isset( $_GET['set'] ) ? $_GET['set'] : '' ) );
	check_admin_referer( 'tsl_delete_set_' . $key );

	$o = tsl_get_options();
	if ( 'default' !== $key && isset( $o['sets'][ $key ] ) ) {
		unset( $o['sets'][ $key ] );
		update_option( TSL_OPTION, $o );
	}
	wp_safe_redirect( admin_url( 'admin.php?page=' . TSL_PAGE . '&deleted=1' ) );
	exit;
}

/**
 * The shortcode for a slider id.
 */
function tsl_shortcode_for( $key ) {
	return 'default' === $key ? '[' . TSL_SHORTCODE . ']' : '[' . TSL_SHORTCODE . ' id="' . $key . '"]';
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
	$o       = tsl_get_options();
	$current = sanitize_key( wp_unslash( isset( $_GET['set'] ) ? $_GET['set'] : 'default' ) ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! isset( $o['sets'][ $current ] ) ) {
		$current = 'default';
	}
	$set  = $o['sets'][ $current ];
	$code = tsl_shortcode_for( $current );
	$base = admin_url( 'admin.php?page=' . TSL_PAGE );
	?>
	<div class="wrap tsl-admin">
		<h1><?php echo esc_html( TSL_NAME ); ?></h1>
		<?php settings_errors( TSL_OPTION ); ?>
		<?php if ( isset( $_GET['created'] ) ) : // phpcs:ignore ?>
			<div class="notice notice-success is-dismissible"><p>New slider created. Add its slides below, then click <strong>Save slider</strong>.</p></div>
		<?php elseif ( isset( $_GET['deleted'] ) ) : // phpcs:ignore ?>
			<div class="notice notice-success is-dismissible"><p>Slider deleted.</p></div>
		<?php endif; ?>

		<nav class="nav-tab-wrapper tsl-tabs" aria-label="Sliders">
			<?php foreach ( $o['sets'] as $key => $s ) : ?>
				<a href="<?php echo esc_url( add_query_arg( 'set', $key, $base ) ); ?>" class="nav-tab<?php echo $key === $current ? ' nav-tab-active' : ''; ?>"><?php echo esc_html( $s['name'] ); ?> <span class="tsl-count"><?php echo (int) count( $s['slides'] ); ?></span></a>
			<?php endforeach; ?>
		</nav>

		<details class="tsl-new">
			<summary class="button">+ New slider</summary>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="tsl_new_set">
				<input type="hidden" name="copy_from" value="<?php echo esc_attr( $current ); ?>">
				<?php wp_nonce_field( 'tsl_new_set' ); ?>
				<label>Name <input type="text" name="name" class="regular-text" placeholder="e.g. Hampi temple" required></label>
				<label><input type="checkbox" name="copy" value="1"> Start with a copy of the slides of "<?php echo esc_html( $set['name'] ); ?>"</label>
				<?php submit_button( 'Create slider', 'primary', 'submit', false ); ?>
			</form>
		</details>

		<div class="tsl-help">
			<p><strong>Shortcode for this slider:</strong> <code class="tsl-code"><?php echo esc_html( $code ); ?></code>
			<button type="button" class="button button-small tsl-copy" data-copy="<?php echo esc_attr( $code ); ?>">Copy</button></p>
			<p>In a theme file: <code>&lt;?php echo do_shortcode( '<?php echo esc_html( $code ); ?>' ); ?&gt;</code>.
			Options: <code>delay="8"</code> (seconds), <code>width="full"</code>.</p>
			<p><strong>Coloured words:</strong> wrap words in <code>[t]teal words[/t]</code> or <code>[o]orange words[/o]</code>.
			Leave an empty line in a description to start a new paragraph.</p>
		</div>

		<form method="post" action="options.php">
			<?php settings_fields( 'tsl_group' ); ?>
			<input type="hidden" name="<?php echo esc_attr( TSL_OPTION ); ?>[current]" value="<?php echo esc_attr( $current ); ?>">
			<input type="hidden" name="_wp_http_referer" value="<?php echo esc_attr( add_query_arg( 'set', $current, $base ) ); ?>">

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="tsl-name">Slider name</label></th>
					<td><input id="tsl-name" type="text" class="regular-text" name="<?php echo esc_attr( TSL_OPTION ); ?>[name]" value="<?php echo esc_attr( $set['name'] ); ?>">
					<p class="description">Only for you, to find it here. Slider id: <code><?php echo esc_html( $current ); ?></code></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="tsl-delay">Auto slide every</label></th>
					<td><input id="tsl-delay" type="number" min="2" max="60" step="1" name="<?php echo esc_attr( TSL_OPTION ); ?>[delay]" value="<?php echo esc_attr( $o['delay'] ); ?>" class="small-text"> seconds
					<p class="description">Applies to all sliders. Use <code>delay="8"</code> in a shortcode to change one placement.</p></td>
				</tr>
				<tr>
					<th scope="row">Fonts</th>
					<td><label><input type="checkbox" name="<?php echo esc_attr( TSL_OPTION ); ?>[fonts]" value="1" <?php checked( ! empty( $o['fonts'] ) ); ?>>
					Load Cinzel, Playfair Display and Poppins from Google Fonts</label>
					<p class="description">Applies to all sliders. Untick if your theme already loads these fonts, or if you don't want to use Google Fonts.</p></td>
				</tr>
			</table>

			<h2>Slides of "<?php echo esc_html( $set['name'] ); ?>"</h2>
			<div class="tsl-slides">
				<?php foreach ( $set['slides'] as $i => $s ) { tsl_admin_slide( $i, $s ); } ?>
			</div>
			<p><button type="button" class="button tsl-add">+ Add slide</button></p>

			<script type="text/html" class="tsl-template"><?php tsl_admin_slide( '__i__', array() ); ?></script>

			<?php submit_button( 'Save slider' ); ?>
		</form>

		<?php if ( 'default' !== $current ) : ?>
			<p class="tsl-delete"><a class="button-link-delete" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=tsl_delete_set&set=' . $current ), 'tsl_delete_set_' . $current ) ); ?>" onclick="return confirm('Delete this slider and all its slides? Pages using its shortcode will show nothing.');">Delete this slider</a></p>
		<?php endif; ?>
	</div>
	<?php
}
