<?php
/**
 * Plugin Name:       FingerSwap
 * Plugin URI:        https://generacionweb.es/fingerswap
 * Description:       Replace your website cursor with fun custom hand/arm cursors. Configure when and where they appear with date scheduling.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Jose Hilario Cubel
 * Author URI:        https://generacionweb.es
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       fingerswap
 * Domain Path:       /languages
 *
 * @package FingerSwap
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Current plugin version.
 */
define( 'FINGERSWAP_VERSION', '1.0.0' );

/**
 * Plugin directory path.
 */
define( 'FINGERSWAP_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );

/**
 * Plugin directory URL.
 */
define( 'FINGERSWAP_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * Plugin basename.
 */
define( 'FINGERSWAP_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

/**
 * The code that runs during plugin activation.
 *
 * @since  1.0.0
 * @return void
 */
function fingerswap_activate() {
    require_once FINGERSWAP_PLUGIN_DIR . 'includes/class-fingerswap-activator.php';
    FingerSwap_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 *
 * @since  1.0.0
 * @return void
 */
function fingerswap_deactivate() {
    require_once FINGERSWAP_PLUGIN_DIR . 'includes/class-fingerswap-deactivator.php';
    FingerSwap_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'fingerswap_activate' );
register_deactivation_hook( __FILE__, 'fingerswap_deactivate' );

/**
 * The core plugin class.
 */
require FINGERSWAP_PLUGIN_DIR . 'includes/class-fingerswap.php';

/**
 * Begins execution of the plugin.
 *
 * @since  1.0.0
 * @return void
 */
function fingerswap_run() {
    $plugin = new FingerSwap();
    $plugin->run();
}

fingerswap_run();

