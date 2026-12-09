<?php
/**
 * Runs only when the plugin is deleted from the Plugins screen: removes its saved slides.
 */
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;
delete_option( 'temple_slider_options' );
