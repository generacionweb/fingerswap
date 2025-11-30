<?php
/**
 * Fired during plugin activation.
 *
 * @package FingerSwap
 * @since   1.0.0
 */

// If accessed directly, exit.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class fired during plugin activation.
 *
 * @since 1.0.0
 */
class FingerSwap_Activator {

    /**
     * Run activation tasks.
     *
     * Sets the default plugin options.
     *
     * @since  1.0.0
     * @return void
     */
    public static function activate() {
        // Default plugin options.
        $default_options = array(
            'enabled'           => true,
            'active_cursor'     => 'frankenstein',
            'cursor_size'       => 100,
            'apply_to'          => 'all', // all, specific_pages, specific_elements.
            'specific_pages'    => array(),
            'specific_elements' => '',
            'hover_elements'    => 'a, button, input[type="submit"], input[type="button"], .fingerswap-hover',
            'schedule_enabled'  => false,
            'schedules'         => array(),
            'cursors'           => self::get_default_cursors(),
        );

        // Always update default cursors to ensure correct paths.
        $existing = get_option( 'fingerswap_settings' );
        if ( false === $existing ) {
            add_option( 'fingerswap_settings', $default_options );
        } else {
            // Migrate from 'ironman' to 'robot' if needed.
            if ( isset( $existing['active_cursor'] ) && 'ironman' === $existing['active_cursor'] ) {
                $existing['active_cursor'] = 'robot';
            }
            
            // Update only builtin cursors with correct paths.
            $existing['cursors'] = self::get_default_cursors();
            update_option( 'fingerswap_settings', $existing );
        }

        // Flush rewrite rules cache.
        flush_rewrite_rules();
    }

    /**
     * Get default cursors configuration.
     *
     * @since  1.0.0
     * @return array Array with cursor configuration.
     */
    private static function get_default_cursors() {
        return array(
            'frankenstein' => array(
                'name'        => 'Frankenstein',
                'slug'        => 'frankenstein',
                'description' => __( 'Frankenstein hand with stitches', 'fingerswap' ),
                'default'     => 'frankenstein/default.svg',
                'pointer'     => 'frankenstein/pointer.svg',
                'hotspot_x'   => 140,
                'hotspot_y'   => 10,
                'builtin'     => true,
                'schedule'    => array(
                    'enabled'    => false,
                    'start_date' => '',
                    'end_date'   => '',
                ),
            ),
            'santa'        => array(
                'name'        => 'Santa Claus',
                'slug'        => 'santa',
                'description' => __( 'Santa Claus hand with red glove', 'fingerswap' ),
                'default'     => 'santa/default.svg',
                'pointer'     => 'santa/pointer.svg',
                'hotspot_x'   => 125,
                'hotspot_y'   => 15,
                'builtin'     => true,
                'schedule'    => array(
                    'enabled'    => true,
                    'start_date' => '12-01',
                    'end_date'   => '12-31',
                ),
            ),
            'robot'      => array(
                'name'        => 'Robot Hand',
                'slug'        => 'robot',
                'description' => __( 'Futuristic robotic hand', 'fingerswap' ),
                'default'     => 'robot/default.svg',
                'pointer'     => 'robot/pointer.svg',
                'hotspot_x'   => 140,
                'hotspot_y'   => 10,
                'builtin'     => true,
                'schedule'    => array(
                    'enabled'    => false,
                    'start_date' => '',
                    'end_date'   => '',
                ),
            ),
        );
    }
}
