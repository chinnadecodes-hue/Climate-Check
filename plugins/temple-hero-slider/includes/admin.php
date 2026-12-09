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

function thsl_sanitize_slides( $list ) {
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
function thsl_sanitize( $in ) {
	$existing = thsl_get_options();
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
		foreach ( thsl_normalize( $in )['sets'] as $key => $set ) {
			$out['sets'][ $key ] = array(
				'name'   => sanitize_text_field( $set['name'] ),
				'slides' => thsl_sanitize_slides( $set['slides'] ),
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
		'slides' => thsl_sanitize_slides( isset( $in['slides'] ) ? $in['slides'] : array() ),
	);

	if ( ! get_settings_errors( THSL_OPTION ) ) {
		add_settings_error( THSL_OPTION, 'thsl-saved', 'Slider saved.', 'updated' );
	}
	return $out;
}

/**
 * Add a new slider (optionally a copy of the one being edited).
 */
add_action( 'admin_post_thsl_new_set', 'thsl_new_set' );
function thsl_new_set() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Not allowed.' );
	}
	check_admin_referer( 'thsl_new_set' );

	$o    = thsl_get_options();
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
	update_option( THSL_OPTION, $o );

	wp_safe_redirect( admin_url( 'admin.php?page=' . THSL_PAGE . '&set=' . $key . '&created=1' ) );
	exit;
}

/**
 * Delete a slider (the default slider cannot be deleted).
 */
add_action( 'admin_post_thsl_delete_set', 'thsl_delete_set' );
function thsl_delete_set() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Not allowed.' );
	}
	$key = sanitize_key( wp_unslash( isset( $_GET['set'] ) ? $_GET['set'] : '' ) );
	check_admin_referer( 'thsl_delete_set_' . $key );

	$o = thsl_get_options();
	if ( 'default' !== $key && isset( $o['sets'][ $key ] ) ) {
		unset( $o['sets'][ $key ] );
		update_option( THSL_OPTION, $o );
	}
	wp_safe_redirect( admin_url( 'admin.php?page=' . THSL_PAGE . '&deleted=1' ) );
	exit;
}

/**
 * The shortcode for a slider id.
 */
function thsl_shortcode_for( $key ) {
	return 'default' === $key ? '[' . THSL_SHORTCODE . ']' : '[' . THSL_SHORTCODE . ' id="' . $key . '"]';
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
	$o       = thsl_get_options();
	$current = sanitize_key( wp_unslash( isset( $_GET['set'] ) ? $_GET['set'] : 'default' ) ); // phpcs:ignore WordPress.Security.NonceVerification
	if ( ! isset( $o['sets'][ $current ] ) ) {
		$current = 'default';
	}
	$set  = $o['sets'][ $current ];
	$code = thsl_shortcode_for( $current );
	$base = admin_url( 'admin.php?page=' . THSL_PAGE );
	?>
	<div class="wrap thsl-admin">
		<h1><?php echo esc_html( THSL_NAME ); ?></h1>
		<?php settings_errors( THSL_OPTION ); ?>
		<?php if ( isset( $_GET['created'] ) ) : // phpcs:ignore ?>
			<div class="notice notice-success is-dismissible"><p>New slider created. Add its slides below, then click <strong>Save slider</strong>.</p></div>
		<?php elseif ( isset( $_GET['deleted'] ) ) : // phpcs:ignore ?>
			<div class="notice notice-success is-dismissible"><p>Slider deleted.</p></div>
		<?php endif; ?>

		<nav class="nav-tab-wrapper thsl-tabs" aria-label="Sliders">
			<?php foreach ( $o['sets'] as $key => $s ) : ?>
				<a href="<?php echo esc_url( add_query_arg( 'set', $key, $base ) ); ?>" class="nav-tab<?php echo $key === $current ? ' nav-tab-active' : ''; ?>"><?php echo esc_html( $s['name'] ); ?> <span class="thsl-count"><?php echo (int) count( $s['slides'] ); ?></span></a>
			<?php endforeach; ?>
		</nav>

		<details class="thsl-new">
			<summary class="button">+ New slider</summary>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="thsl_new_set">
				<input type="hidden" name="copy_from" value="<?php echo esc_attr( $current ); ?>">
				<?php wp_nonce_field( 'thsl_new_set' ); ?>
				<label>Name <input type="text" name="name" class="regular-text" placeholder="e.g. Hampi temple" required></label>
				<label><input type="checkbox" name="copy" value="1"> Start with a copy of the slides of "<?php echo esc_html( $set['name'] ); ?>"</label>
				<?php submit_button( 'Create slider', 'primary', 'submit', false ); ?>
			</form>
		</details>

		<div class="thsl-help">
			<p><strong>Shortcode for this slider:</strong> <code class="thsl-code"><?php echo esc_html( $code ); ?></code>
			<button type="button" class="button button-small thsl-copy" data-copy="<?php echo esc_attr( $code ); ?>">Copy</button></p>
			<p>In a theme file: <code>&lt;?php echo do_shortcode( '<?php echo esc_html( $code ); ?>' ); ?&gt;</code>.
			Options: <code>delay="8"</code> (seconds), <code>width="full"</code>.</p>
			<p><strong>Coloured words:</strong> wrap words in <code>[t]teal words[/t]</code> or <code>[o]orange words[/o]</code>.
			Leave an empty line in a description to start a new paragraph.</p>
		</div>

		<form method="post" action="options.php">
			<?php settings_fields( 'thsl_group' ); ?>
			<input type="hidden" name="<?php echo esc_attr( THSL_OPTION ); ?>[current]" value="<?php echo esc_attr( $current ); ?>">
			<input type="hidden" name="_wp_http_referer" value="<?php echo esc_attr( add_query_arg( 'set', $current, $base ) ); ?>">

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="thsl-name">Slider name</label></th>
					<td><input id="thsl-name" type="text" class="regular-text" name="<?php echo esc_attr( THSL_OPTION ); ?>[name]" value="<?php echo esc_attr( $set['name'] ); ?>">
					<p class="description">Only for you, to find it here. Slider id: <code><?php echo esc_html( $current ); ?></code></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="thsl-delay">Auto slide every</label></th>
					<td><input id="thsl-delay" type="number" min="2" max="60" step="1" name="<?php echo esc_attr( THSL_OPTION ); ?>[delay]" value="<?php echo esc_attr( $o['delay'] ); ?>" class="small-text"> seconds
					<p class="description">Applies to all sliders. Use <code>delay="8"</code> in a shortcode to change one placement.</p></td>
				</tr>
				<tr>
					<th scope="row">Fonts</th>
					<td><label><input type="checkbox" name="<?php echo esc_attr( THSL_OPTION ); ?>[fonts]" value="1" <?php checked( ! empty( $o['fonts'] ) ); ?>>
					Load Cinzel, Playfair Display and Poppins from Google Fonts</label>
					<p class="description">Applies to all sliders. Untick if your theme already loads these fonts, or if you don't want to use Google Fonts.</p></td>
				</tr>
			</table>

			<h2>Slides of "<?php echo esc_html( $set['name'] ); ?>"</h2>
			<div class="thsl-slides">
				<?php foreach ( $set['slides'] as $i => $s ) { thsl_admin_slide( $i, $s ); } ?>
			</div>
			<p><button type="button" class="button thsl-add">+ Add slide</button></p>

			<script type="text/html" class="thsl-template"><?php thsl_admin_slide( '__i__', array() ); ?></script>

			<?php submit_button( 'Save slider' ); ?>
		</form>

		<?php if ( 'default' !== $current ) : ?>
			<p class="thsl-delete"><a class="button-link-delete" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=thsl_delete_set&set=' . $current ), 'thsl_delete_set_' . $current ) ); ?>" onclick="return confirm('Delete this slider and all its slides? Pages using its shortcode will show nothing.');">Delete this slider</a></p>
		<?php endif; ?>
	</div>
	<?php
}
