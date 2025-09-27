<?php
/*
Plugin Name: BookMeNow
Plugin URI:  https://example.com/
Description: Simple appointment booking plugin.
Version:     0.1
Author:      Seweryn
Text Domain: bookmenow
Domain Path: /languages
*/

if ( ! defined( 'ABSPATH' ) ) exit;

// === Autoloader ===
spl_autoload_register( function( $class ) {
    if ( strpos( $class, 'BMN_' ) === 0 ) {
        $file = plugin_dir_path( __FILE__ ) . 'includes/class-' . strtolower( str_replace( '_', '-', $class ) ) . '.php';
        if ( file_exists( $file ) ) {
            include $file;
        }
    }
});

// === Activation / Deactivation ===
register_activation_hook( __FILE__, [ 'BMN_Activator', 'activate' ] );
register_deactivation_hook( __FILE__, [ 'BMN_Deactivator', 'deactivate' ] );

// === Load translations ===
function bmn_load_textdomain() {
    load_plugin_textdomain( 'bookmenow', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}
add_action( 'plugins_loaded', 'bmn_load_textdomain' );

// === Plugin bootstrap ===
function bmn_run() {
     $plugin = new BMN_Plugin();
     $plugin->run();
}
add_action( 'plugins_loaded', 'bmn_run' );
