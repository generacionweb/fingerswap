<?php
/**
 * Clase principal del plugin FingerSwap.
 *
 * @package FingerSwap
 * @since   1.0.0
 */

// Si se accede directamente, salir.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Clase principal del plugin.
 *
 * Esta clase es responsable de cargar todas las dependencias,
 * definir la localización, y registrar los hooks del admin y del frontend.
 *
 * @since 1.0.0
 */
class FingerSwap {

    /**
     * El cargador de hooks del plugin.
     *
     * @since  1.0.0
     * @access protected
     * @var    FingerSwap_Loader $loader Mantiene y registra todos los hooks.
     */
    protected $loader;

    /**
     * El identificador único del plugin.
     *
     * @since  1.0.0
     * @access protected
     * @var    string $plugin_name El identificador único del plugin.
     */
    protected $plugin_name;

    /**
     * La versión actual del plugin.
     *
     * @since  1.0.0
     * @access protected
     * @var    string $version La versión actual del plugin.
     */
    protected $version;

    /**
     * Define la funcionalidad principal del plugin.
     *
     * @since 1.0.0
     */
    public function __construct() {
        $this->version     = FINGERSWAP_VERSION;
        $this->plugin_name = 'fingerswap';

        $this->load_dependencies();
        $this->set_locale();
        $this->define_admin_hooks();
        $this->define_public_hooks();
    }

    /**
     * Carga las dependencias requeridas por el plugin.
     *
     * @since  1.0.0
     * @access private
     * @return void
     */
    private function load_dependencies() {
        /**
         * Clase responsable de orquestar las acciones y filtros del plugin.
         */
        require_once FINGERSWAP_PLUGIN_DIR . 'includes/class-fingerswap-loader.php';

        /**
         * Clase responsable de definir la funcionalidad de internacionalización.
         */
        require_once FINGERSWAP_PLUGIN_DIR . 'includes/class-fingerswap-i18n.php';

        /**
         * Clase responsable de definir toda la funcionalidad del admin.
         */
        require_once FINGERSWAP_PLUGIN_DIR . 'admin/class-fingerswap-admin.php';

        /**
         * Clase responsable de definir toda la funcionalidad del frontend.
         */
        require_once FINGERSWAP_PLUGIN_DIR . 'public/class-fingerswap-public.php';

        $this->loader = new FingerSwap_Loader();
    }

    /**
     * Define la localización del plugin para internacionalización.
     *
     * @since  1.0.0
     * @access private
     * @return void
     */
    private function set_locale() {
        $plugin_i18n = new FingerSwap_i18n();
        $this->loader->add_action( 'plugins_loaded', $plugin_i18n, 'load_plugin_textdomain' );
    }

    /**
     * Registra todos los hooks relacionados con el área de administración.
     *
     * @since  1.0.0
     * @access private
     * @return void
     */
    private function define_admin_hooks() {
        $plugin_admin = new FingerSwap_Admin( $this->get_plugin_name(), $this->get_version() );

        // Estilos y scripts del admin.
        $this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
        $this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );

        // Menú del admin.
        $this->loader->add_action( 'admin_menu', $plugin_admin, 'add_admin_menu' );

        // CSS del icono del menú.
        $this->loader->add_action( 'admin_head', $plugin_admin, 'add_menu_icon_styles' );

        // Registrar settings.
        $this->loader->add_action( 'admin_init', $plugin_admin, 'register_settings' );

        // AJAX para guardar configuración.
        $this->loader->add_action( 'wp_ajax_fingerswap_save_settings', $plugin_admin, 'ajax_save_settings' );
        $this->loader->add_action( 'wp_ajax_fingerswap_get_cursors', $plugin_admin, 'ajax_get_cursors' );
        $this->loader->add_action( 'wp_ajax_fingerswap_send_cursor_request', $plugin_admin, 'ajax_send_cursor_request' );

        // Link de configuración en la lista de plugins.
        $this->loader->add_filter( 'plugin_action_links_' . FINGERSWAP_PLUGIN_BASENAME, $plugin_admin, 'add_settings_link' );
    }

    /**
     * Registra todos los hooks relacionados con el frontend.
     *
     * @since  1.0.0
     * @access private
     * @return void
     */
    private function define_public_hooks() {
        $plugin_public = new FingerSwap_Public( $this->get_plugin_name(), $this->get_version() );

        $this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
        $this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );
        $this->loader->add_action( 'wp_head', $plugin_public, 'output_cursor_styles', 100 );
    }

    /**
     * Ejecuta el cargador para registrar todos los hooks con WordPress.
     *
     * @since  1.0.0
     * @return void
     */
    public function run() {
        $this->loader->run();
    }

    /**
     * El nombre del plugin usado para identificarlo en WordPress.
     *
     * @since  1.0.0
     * @return string El nombre del plugin.
     */
    public function get_plugin_name() {
        return $this->plugin_name;
    }

    /**
     * Referencia a la clase que orquesta los hooks del plugin.
     *
     * @since  1.0.0
     * @return FingerSwap_Loader Orquestador de los hooks del plugin.
     */
    public function get_loader() {
        return $this->loader;
    }

    /**
     * Obtiene el número de versión del plugin.
     *
     * @since  1.0.0
     * @return string El número de versión del plugin.
     */
    public function get_version() {
        return $this->version;
    }
}

