<?php
/**
 * Admin area functionality of the plugin.
 *
 * @package FingerSwap
 * @since   1.0.0
 */

// If accessed directly, exit.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class that defines all admin area functionality.
 *
 * @since 1.0.0
 */
class FingerSwap_Admin {

    /**
     * The unique identifier of the plugin.
     *
     * @since  1.0.0
     * @access private
     * @var    string $plugin_name The plugin identifier.
     */
    private $plugin_name;

    /**
     * The current version of the plugin.
     *
     * @since  1.0.0
     * @access private
     * @var    string $version The current version of the plugin.
     */
    private $version;

    /**
     * Initialize the class and set its properties.
     *
     * @since 1.0.0
     * @param string $plugin_name The name of the plugin.
     * @param string $version     The version of the plugin.
     */
    public function __construct( $plugin_name, $version ) {
        $this->plugin_name = $plugin_name;
        $this->version     = $version;
    }

    /**
     * Register the stylesheets for the admin area.
     *
     * @since 1.0.0
     * @param string $hook The hook of the current page.
     * @return void
     */
    public function enqueue_styles( $hook ) {
        // Only load on our page.
        if ( 'toplevel_page_fingerswap' !== $hook ) {
            return;
        }

        wp_enqueue_style(
            $this->plugin_name,
            FINGERSWAP_PLUGIN_URL . 'admin/css/fingerswap-admin.css',
            array(),
            $this->version,
            'all'
        );
    }

    /**
     * Register the scripts for the admin area.
     *
     * @since 1.0.0
     * @param string $hook The hook of the current page.
     * @return void
     */
    public function enqueue_scripts( $hook ) {
        // Only load on our page.
        if ( 'toplevel_page_fingerswap' !== $hook ) {
            return;
        }

        wp_enqueue_media();

        wp_enqueue_script(
            $this->plugin_name,
            FINGERSWAP_PLUGIN_URL . 'admin/js/fingerswap-admin.js',
            array( 'jquery' ),
            $this->version,
            true
        );

        // Pass data to JavaScript.
        wp_localize_script(
            $this->plugin_name,
            'fingerswapAdmin',
            array(
                'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
                'nonce'       => wp_create_nonce( 'fingerswap_admin_nonce' ),
                'cursorsUrl'  => FINGERSWAP_PLUGIN_URL . 'assets/cursors/',
                'settings'    => $this->get_settings(),
                'strings'     => array(
                    'saved'           => __( 'Settings saved!', 'fingerswap' ),
                    'error'           => __( 'Error saving', 'fingerswap' ),
                    'selectCursor'    => __( 'Select cursor', 'fingerswap' ),
                    'cursorSelected'  => __( 'Cursor selected!', 'fingerswap' ),
                    'hotspotTest'     => __( 'Click on the target!', 'fingerswap' ),
                    'hotspotSuccess'  => __( 'Perfect! The hotspot is well calibrated', 'fingerswap' ),
                    'hotspotFail'     => __( 'The click fell outside. Adjust the hotspot.', 'fingerswap' ),
                    'nameRequired'    => __( 'Please enter your name', 'fingerswap' ),
                    'messageRequired' => __( 'Please describe what cursor you would like', 'fingerswap' ),
                    'requestSent'     => __( 'Suggestion sent! Thanks for your idea.', 'fingerswap' ),
                    'scheduled'       => __( 'Scheduled', 'fingerswap' ),
                    'notScheduled'    => __( 'Not scheduled', 'fingerswap' ),
                    'needDates'       => __( 'Please set both start and end dates first', 'fingerswap' ),
                ),
            )
        );
    }

    /**
     * Add menu icon styles.
     *
     * @since  1.0.0
     * @return void
     */
    public function add_menu_icon_styles() {
        ?>
        <style>
            #adminmenu .toplevel_page_fingerswap .wp-menu-image img {
                width: 20px;
                height: 20px;
                padding: 6px 0 0 0;
                opacity: 0.7;
            }
            #adminmenu .toplevel_page_fingerswap:hover .wp-menu-image img,
            #adminmenu .toplevel_page_fingerswap.wp-has-current-submenu .wp-menu-image img,
            #adminmenu .toplevel_page_fingerswap.current .wp-menu-image img {
                opacity: 1;
            }
        </style>
        <?php
    }

    /**
     * Add admin menu.
     *
     * @since  1.0.0
     * @return void
     */
    public function add_admin_menu() {
        // Usar icono SVG personalizado para el menú (20px optimizado).
        $icon_url = FINGERSWAP_PLUGIN_URL . 'assets/images/fingerswap.svg';

        add_menu_page(
            __( 'FingerSwap', 'fingerswap' ),
            __( 'FingerSwap', 'fingerswap' ),
            'manage_options',
            'fingerswap',
            array( $this, 'display_admin_page' ),
            $icon_url,
            80
        );
    }

    /**
     * Register plugin options.
     *
     * @since  1.0.0
     * @return void
     */
    public function register_settings() {
        register_setting(
            'fingerswap_settings_group',
            'fingerswap_settings',
            array(
                'type'              => 'array',
                'sanitize_callback' => array( $this, 'sanitize_settings' ),
            )
        );
    }

    /**
     * Sanitize options before saving.
     *
     * @since  1.0.0
     * @param  array $input The input values.
     * @return array        The sanitized values.
     */
    public function sanitize_settings( $input ) {
        $sanitized = array();

        // Enabled.
        $sanitized['enabled'] = isset( $input['enabled'] ) ? (bool) $input['enabled'] : false;

        // Active cursor.
        $sanitized['active_cursor'] = isset( $input['active_cursor'] )
            ? sanitize_key( $input['active_cursor'] )
            : 'frankenstein';

        // Cursor size.
        $sanitized['cursor_size'] = isset( $input['cursor_size'] )
            ? absint( $input['cursor_size'] )
            : 100;

        // Apply to.
        $valid_apply_to = array( 'all', 'specific_pages', 'specific_elements' );
        $sanitized['apply_to'] = isset( $input['apply_to'] ) && in_array( $input['apply_to'], $valid_apply_to, true )
            ? $input['apply_to']
            : 'all';

        // Specific pages.
        $sanitized['specific_pages'] = array();
        if ( isset( $input['specific_pages'] ) && is_array( $input['specific_pages'] ) ) {
            $sanitized['specific_pages'] = array_map( 'absint', $input['specific_pages'] );
        }

        // Specific elements (CSS selector).
        $sanitized['specific_elements'] = isset( $input['specific_elements'] )
            ? sanitize_text_field( $input['specific_elements'] )
            : '';

        // Hover elements.
        $sanitized['hover_elements'] = isset( $input['hover_elements'] )
            ? sanitize_text_field( $input['hover_elements'] )
            : 'a, button, input[type="submit"]';

        // Schedule enabled.
        $sanitized['schedule_enabled'] = isset( $input['schedule_enabled'] ) ? (bool) $input['schedule_enabled'] : false;

        // Cursors config.
        $sanitized['cursors'] = array();
        if ( isset( $input['cursors'] ) && is_array( $input['cursors'] ) ) {
            foreach ( $input['cursors'] as $key => $cursor ) {
                $cursor_key = sanitize_key( $key );
                $sanitized['cursors'][ $cursor_key ] = array(
                    'name'        => isset( $cursor['name'] ) ? sanitize_text_field( $cursor['name'] ) : '',
                    'slug'        => $cursor_key,
                    'description' => isset( $cursor['description'] ) ? sanitize_text_field( $cursor['description'] ) : '',
                    'default'     => isset( $cursor['default'] ) ? sanitize_text_field( $cursor['default'] ) : '',
                    'pointer'     => isset( $cursor['pointer'] ) ? sanitize_text_field( $cursor['pointer'] ) : '',
                    'hotspot_x'   => isset( $cursor['hotspot_x'] ) ? absint( $cursor['hotspot_x'] ) : 0,
                    'hotspot_y'   => isset( $cursor['hotspot_y'] ) ? absint( $cursor['hotspot_y'] ) : 0,
                    'builtin'     => isset( $cursor['builtin'] ) ? (bool) $cursor['builtin'] : false,
                    'schedule'    => array(
                        'enabled'    => isset( $cursor['schedule']['enabled'] ) ? (bool) $cursor['schedule']['enabled'] : false,
                        'start_date' => isset( $cursor['schedule']['start_date'] ) ? sanitize_text_field( $cursor['schedule']['start_date'] ) : '',
                        'end_date'   => isset( $cursor['schedule']['end_date'] ) ? sanitize_text_field( $cursor['schedule']['end_date'] ) : '',
                    ),
                );
            }
        }

        return $sanitized;
    }

    /**
     * Display the admin page.
     *
     * @since  1.0.0
     * @return void
     */
    public function display_admin_page() {
        // Verify permissions.
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }

        require_once FINGERSWAP_PLUGIN_DIR . 'admin/partials/fingerswap-admin-display.php';
    }

    /**
     * Save settings via AJAX.
     *
     * @since  1.0.0
     * @return void
     */
    public function ajax_save_settings() {
        // Verify nonce.
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'fingerswap_admin_nonce' ) ) {
            wp_send_json_error( array( 'message' => __( 'Security error', 'fingerswap' ) ) );
        }

        // Verify permissions.
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array( 'message' => __( 'No permissions', 'fingerswap' ) ) );
        }

        // Get and sanitize data.
        $settings = isset( $_POST['settings'] ) ? $this->sanitize_settings( json_decode( sanitize_text_field( wp_unslash( $_POST['settings'] ) ), true ) ) : array();

        // Save.
        update_option( 'fingerswap_settings', $settings );

        wp_send_json_success( array( 'message' => __( 'Settings saved!', 'fingerswap' ) ) );
    }

    /**
     * Get available cursors via AJAX.
     *
     * @since  1.0.0
     * @return void
     */
    public function ajax_get_cursors() {
        // Verify nonce.
        if ( ! isset( $_GET['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['nonce'] ) ), 'fingerswap_admin_nonce' ) ) {
            wp_send_json_error( array( 'message' => __( 'Security error', 'fingerswap' ) ) );
        }

        $settings = $this->get_settings();
        wp_send_json_success( $settings['cursors'] );
    }

    /**
     * Send cursor suggestion via email to admin.
     *
     * @since  1.0.0
     * @return void
     */
    public function ajax_send_cursor_request() {
        // Verify nonce.
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'fingerswap_admin_nonce' ) ) {
            wp_send_json_error( array( 'message' => __( 'Security error', 'fingerswap' ) ) );
        }

        // Verify permissions.
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array( 'message' => __( 'No permissions', 'fingerswap' ) ) );
        }

        // Get and sanitize data.
        $name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
        $email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
        $message = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

        // Validation.
        if ( empty( $name ) ) {
            wp_send_json_error( array( 'message' => __( 'Please enter your name', 'fingerswap' ) ) );
        }

        if ( empty( $message ) ) {
            wp_send_json_error( array( 'message' => __( 'Please describe what cursor you would like', 'fingerswap' ) ) );
        }

        // Get admin email.
        $admin_email = get_option( 'admin_email' );
        $site_name   = get_bloginfo( 'name' );
        $site_url    = get_bloginfo( 'url' );

        // Prepare subject.
        $subject = sprintf(
            /* translators: %s: site name */
            __( '[FingerSwap] New cursor suggestion on %s', 'fingerswap' ),
            $site_name
        );

        // Prepare email body.
        $body = sprintf(
            /* translators: %s: site name */
            __( 'Hello! You have received a new cursor suggestion on %s.', 'fingerswap' ),
            $site_name
        ) . "\n\n";

        $body .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

        $body .= sprintf(
            /* translators: %s: user name */
            __( 'Name: %s', 'fingerswap' ),
            $name
        ) . "\n\n";

        if ( ! empty( $email ) ) {
            $body .= sprintf(
                /* translators: %s: user email */
                __( 'Email: %s', 'fingerswap' ),
                $email
            ) . "\n\n";
        }

        $body .= __( 'Cursor suggestion:', 'fingerswap' ) . "\n";
        $body .= $message . "\n\n";

        $body .= "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

        $body .= sprintf(
            /* translators: %s: site URL */
            __( 'Sent from: %s', 'fingerswap' ),
            $site_url
        ) . "\n";

        $body .= __( 'Plugin: FingerSwap', 'fingerswap' ) . "\n";

        // Email headers.
        $headers = array( 'Content-Type: text/plain; charset=UTF-8' );

        if ( ! empty( $email ) ) {
            $headers[] = sprintf( 'Reply-To: %s <%s>', $name, $email );
        }

        // Send email.
        $sent = wp_mail( $admin_email, $subject, $body, $headers );

        if ( $sent ) {
            wp_send_json_success( array( 'message' => __( 'Suggestion sent! Thanks for your idea.', 'fingerswap' ) ) );
        } else {
            wp_send_json_error( array( 'message' => __( 'Error sending email. Please try again.', 'fingerswap' ) ) );
        }
    }

    /**
     * Get plugin settings.
     *
     * @since  1.0.0
     * @return array The plugin settings.
     */
    public function get_settings() {
        $defaults = array(
            'enabled'           => true,
            'active_cursor'     => 'frankenstein',
            'cursor_size'       => 100,
            'apply_to'          => 'all',
            'specific_pages'    => array(),
            'specific_elements' => '',
            'hover_elements'    => 'a, button, input[type="submit"], input[type="button"], .fingerswap-hover',
            'schedule_enabled'  => false,
            'cursors'           => $this->get_default_cursors(),
        );

        $settings = get_option( 'fingerswap_settings', $defaults );

        return wp_parse_args( $settings, $defaults );
    }

    /**
     * Get default cursors configuration.
     *
     * @since  1.0.0
     * @return array Array with cursor configuration.
     */
    private function get_default_cursors() {
        return array(
            'frankenstein' => array(
                'name'        => 'Frankenstein',
                'slug'        => 'frankenstein',
                'description' => __( 'Frankenstein hand with stitches', 'fingerswap' ),
                'default'     => 'frankenstein/default.svg',
                'pointer'     => 'frankenstein/pointer.svg',
                'hotspot_x'   => 125,
                'hotspot_y'   => 15,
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
                'hotspot_x'   => 125,
                'hotspot_y'   => 15,
                'builtin'     => true,
                'schedule'    => array(
                    'enabled'    => false,
                    'start_date' => '',
                    'end_date'   => '',
                ),
            ),
        );
    }

    /**
     * Add settings link in plugins list.
     *
     * @since  1.0.0
     * @param  array $links Existing links.
     * @return array        Modified links.
     */
    public function add_settings_link( $links ) {
        $settings_link = sprintf(
            '<a href="%s">%s</a>',
            esc_url( admin_url( 'admin.php?page=fingerswap' ) ),
            esc_html__( 'Settings', 'fingerswap' )
        );

        array_unshift( $links, $settings_link );

        return $links;
    }
}
