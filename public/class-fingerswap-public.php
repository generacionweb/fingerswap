<?php
/**
 * Funcionalidad del frontend del plugin.
 *
 * @package FingerSwap
 * @since   1.0.0
 */

// Si se accede directamente, salir.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Clase que define toda la funcionalidad del frontend.
 *
 * @since 1.0.0
 */
class FingerSwap_Public {

    /**
     * El identificador único del plugin.
     *
     * @since  1.0.0
     * @access private
     * @var    string $plugin_name El identificador del plugin.
     */
    private $plugin_name;

    /**
     * La versión actual del plugin.
     *
     * @since  1.0.0
     * @access private
     * @var    string $version La versión actual del plugin.
     */
    private $version;

    /**
     * Configuración del plugin.
     *
     * @since  1.0.0
     * @access private
     * @var    array $settings Configuración del plugin.
     */
    private $settings;

    /**
     * Inicializa la clase y establece sus propiedades.
     *
     * @since 1.0.0
     * @param string $plugin_name El nombre del plugin.
     * @param string $version     La versión del plugin.
     */
    public function __construct( $plugin_name, $version ) {
        $this->plugin_name = $plugin_name;
        $this->version     = $version;
        $this->settings    = $this->get_settings();
    }

    /**
     * Obtiene la configuración del plugin.
     *
     * @since  1.0.0
     * @return array La configuración del plugin.
     */
    private function get_settings() {
        $defaults = array(
            'enabled'           => true,
            'active_cursor'     => 'frankenstein',
            'cursor_size'       => 100,
            'apply_to'          => 'all',
            'specific_pages'    => array(),
            'specific_elements' => '',
            'hover_elements'    => 'a, button, input[type="submit"], input[type="button"], .fingerswap-hover',
            'schedule_enabled'  => false,
            'cursors'           => array(),
        );

        $settings = get_option( 'fingerswap_settings', $defaults );

        return wp_parse_args( $settings, $defaults );
    }

    /**
     * Verifica si el plugin debe estar activo en la página actual.
     *
     * @since  1.0.0
     * @return bool True si debe estar activo.
     */
    private function should_be_active() {
        // Si es el admin, no mostrar.
        if ( is_admin() ) {
            return false;
        }

        // Verificar si hay un cursor programado activo (siempre tiene prioridad).
        $cursors = isset( $this->settings['cursors'] ) ? $this->settings['cursors'] : array();
        $scheduled_cursor = $this->get_scheduled_cursor( $cursors );
        
        // Si hay un cursor programado, activar aunque el plugin esté desactivado.
        if ( $scheduled_cursor ) {
            return true;
        }

        // Si no está habilitado y no hay programación activa, no mostrar.
        if ( empty( $this->settings['enabled'] ) ) {
            return false;
        }

        // Verificar configuración de páginas.
        $apply_to = isset( $this->settings['apply_to'] ) ? $this->settings['apply_to'] : 'all';

        if ( 'specific_pages' === $apply_to ) {
            $specific_pages = isset( $this->settings['specific_pages'] ) ? $this->settings['specific_pages'] : array();
            
            if ( empty( $specific_pages ) ) {
                return false;
            }

            // Verificar si estamos en una página específica.
            if ( is_page() || is_single() ) {
                $current_id = get_the_ID();
                if ( ! in_array( $current_id, array_map( 'intval', $specific_pages ), true ) ) {
                    return false;
                }
            } else {
                return false;
            }
        }

        return true;
    }

    /**
     * Obtiene el cursor activo considerando la programación.
     *
     * @since  1.0.0
     * @return array|false El cursor activo o false si no hay ninguno.
     */
    private function get_active_cursor() {
        $cursors       = isset( $this->settings['cursors'] ) ? $this->settings['cursors'] : array();
        $active_cursor = isset( $this->settings['active_cursor'] ) ? $this->settings['active_cursor'] : 'frankenstein';

        // Siempre verificar cursores programados (tienen prioridad).
        $scheduled_cursor = $this->get_scheduled_cursor( $cursors );
        if ( $scheduled_cursor ) {
            return $scheduled_cursor;
        }

        // Devolver cursor activo por defecto.
        if ( isset( $cursors[ $active_cursor ] ) ) {
            return $cursors[ $active_cursor ];
        }

        // Si no existe, devolver el primer cursor disponible.
        if ( ! empty( $cursors ) ) {
            return reset( $cursors );
        }

        return false;
    }

    /**
     * Obtiene el cursor programado para la fecha actual.
     *
     * @since  1.0.0
     * @param  array $cursors Array de cursores.
     * @return array|false    El cursor programado o false.
     */
    private function get_scheduled_cursor( $cursors ) {
        $current_date = gmdate( 'm-d' );

        foreach ( $cursors as $cursor ) {
            if ( empty( $cursor['schedule']['enabled'] ) ) {
                continue;
            }

            $start_date = isset( $cursor['schedule']['start_date'] ) ? $cursor['schedule']['start_date'] : '';
            $end_date   = isset( $cursor['schedule']['end_date'] ) ? $cursor['schedule']['end_date'] : '';

            if ( empty( $start_date ) || empty( $end_date ) ) {
                continue;
            }

            // Verificar si la fecha actual está en el rango.
            if ( $this->is_date_in_range( $current_date, $start_date, $end_date ) ) {
                return $cursor;
            }
        }

        return false;
    }

    /**
     * Verifica si una fecha está dentro de un rango.
     *
     * @since  1.0.0
     * @param  string $date       Fecha a verificar (MM-DD).
     * @param  string $start_date Fecha de inicio (MM-DD).
     * @param  string $end_date   Fecha de fin (MM-DD).
     * @return bool               True si está en el rango.
     */
    private function is_date_in_range( $date, $start_date, $end_date ) {
        // Convertir a números para comparar.
        $date_num  = intval( str_replace( '-', '', $date ) );
        $start_num = intval( str_replace( '-', '', $start_date ) );
        $end_num   = intval( str_replace( '-', '', $end_date ) );

        // Si el rango cruza el año (ej: 12-15 a 01-15).
        if ( $start_num > $end_num ) {
            return ( $date_num >= $start_num || $date_num <= $end_num );
        }

        return ( $date_num >= $start_num && $date_num <= $end_num );
    }

    /**
     * Registra los estilos del frontend.
     *
     * @since  1.0.0
     * @return void
     */
    public function enqueue_styles() {
        if ( ! $this->should_be_active() ) {
            return;
        }

        wp_enqueue_style(
            $this->plugin_name,
            FINGERSWAP_PLUGIN_URL . 'public/css/fingerswap-public.css',
            array(),
            $this->version,
            'all'
        );
    }

    /**
     * Registra los scripts del frontend.
     *
     * @since  1.0.0
     * @return void
     */
    public function enqueue_scripts() {
        if ( ! $this->should_be_active() ) {
            return;
        }

        $cursor = $this->get_active_cursor();
        if ( ! $cursor ) {
            return;
        }

        wp_enqueue_script(
            $this->plugin_name,
            FINGERSWAP_PLUGIN_URL . 'public/js/fingerswap-public.js',
            array( 'jquery' ),
            $this->version,
            true
        );

        // Construir URLs de cursor.
        $cursor_default_url = $this->get_cursor_url( $cursor, 'default' );
        $cursor_pointer_url = $this->get_cursor_url( $cursor, 'pointer' );

        wp_localize_script(
            $this->plugin_name,
            'fingerswapPublic',
            array(
                'cursorDefault'   => $cursor_default_url,
                'cursorPointer'   => $cursor_pointer_url,
                'hotspotX'        => isset( $cursor['hotspot_x'] ) ? intval( $cursor['hotspot_x'] ) : 140,
                'hotspotY'        => isset( $cursor['hotspot_y'] ) ? intval( $cursor['hotspot_y'] ) : 10,
                'cursorSize'      => isset( $this->settings['cursor_size'] ) ? intval( $this->settings['cursor_size'] ) : 100,
                'applyTo'         => isset( $this->settings['apply_to'] ) ? $this->settings['apply_to'] : 'all',
                'specificElements' => isset( $this->settings['specific_elements'] ) ? $this->settings['specific_elements'] : '',
                'hoverElements'   => isset( $this->settings['hover_elements'] ) ? $this->settings['hover_elements'] : 'a, button',
            )
        );
    }

    /**
     * Construye la URL de un cursor.
     *
     * @since  1.0.0
     * @param  array  $cursor El cursor.
     * @param  string $type   Tipo de cursor: 'default' o 'pointer'.
     * @return string         La URL del cursor.
     */
    private function get_cursor_url( $cursor, $type = 'default' ) {
        $file = isset( $cursor[ $type ] ) ? $cursor[ $type ] : '';

        if ( empty( $file ) ) {
            return '';
        }

        // Si es un cursor builtin, construir URL relativa al plugin.
        if ( ! empty( $cursor['builtin'] ) ) {
            return FINGERSWAP_PLUGIN_URL . 'assets/cursors/' . $file;
        }

        // Si es una URL completa (cursor personalizado).
        return $file;
    }

    /**
     * Genera los estilos CSS para ocultar el cursor nativo.
     * El cursor personalizado se renderiza via JavaScript como elemento HTML.
     *
     * @since  1.0.0
     * @return void
     */
    public function output_cursor_styles() {
        if ( ! $this->should_be_active() ) {
            return;
        }

        $cursor = $this->get_active_cursor();
        if ( ! $cursor ) {
            return;
        }

        $apply_to          = isset( $this->settings['apply_to'] ) ? $this->settings['apply_to'] : 'all';
        $specific_elements = isset( $this->settings['specific_elements'] ) ? $this->settings['specific_elements'] : '';

        // Determinar selector base.
        $base_selector = 'html, body, body *';
        if ( 'specific_elements' === $apply_to && ! empty( $specific_elements ) ) {
            $base_selector = esc_attr( $specific_elements ) . ', ' . esc_attr( $specific_elements ) . ' *';
        }

        ?>
        <style id="fingerswap-cursor-styles">
            /* Hide native cursor - custom cursor rendered via JS */
            <?php echo esc_html( $base_selector ); ?> {
                cursor: none !important;
            }
            #fingerswap-cursor {
                will-change: transform;
            }
        </style>
        <?php
    }
}

