<?php
/**
 * Define la funcionalidad de internacionalización.
 *
 * @package FingerSwap
 * @since   1.0.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Internationalization class for the plugin.
 *
 * Since WordPress 4.6, translations are loaded automatically from WordPress.org
 * for plugins hosted there. This class is kept for backwards compatibility
 * and local development with custom translation files.
 *
 * @since 1.0.0
 */
class FingerSwap_i18n {

    /**
     * Set the domain for translations.
     *
     * Note: For plugins hosted on WordPress.org, translations are loaded
     * automatically. This method is kept for local development only.
     *
     * @since  1.0.0
     * @return void
     */
    public function load_plugin_textdomain() {
        // Translations are loaded automatically by WordPress for plugins on WordPress.org.
        // This is intentionally empty.
    }
}

