<?php
/**
 * Registra todas las acciones y filtros del plugin.
 *
 * @package FingerSwap
 * @since   1.0.0
 */

// Si se accede directamente, salir.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Clase que registra las acciones y filtros del plugin.
 *
 * Mantiene una lista de todos los hooks registrados en el plugin,
 * y los registra con la API de WordPress. Llama a la función run para ejecutar
 * la lista de acciones y filtros.
 *
 * @since 1.0.0
 */
class FingerSwap_Loader {

    /**
     * Array de acciones registradas con WordPress.
     *
     * @since  1.0.0
     * @access protected
     * @var    array $actions Las acciones registradas.
     */
    protected $actions;

    /**
     * Array de filtros registrados con WordPress.
     *
     * @since  1.0.0
     * @access protected
     * @var    array $filters Los filtros registrados.
     */
    protected $filters;

    /**
     * Inicializa las colecciones de acciones y filtros.
     *
     * @since 1.0.0
     */
    public function __construct() {
        $this->actions = array();
        $this->filters = array();
    }

    /**
     * Añade una nueva acción a la colección para ser registrada con WordPress.
     *
     * @since 1.0.0
     * @param string $hook          El nombre del hook de WordPress.
     * @param object $component     Una referencia a la instancia del objeto.
     * @param string $callback      El nombre del método a ejecutar.
     * @param int    $priority      Prioridad del hook. Por defecto 10.
     * @param int    $accepted_args Número de argumentos aceptados. Por defecto 1.
     * @return void
     */
    public function add_action( $hook, $component, $callback, $priority = 10, $accepted_args = 1 ) {
        $this->actions = $this->add( $this->actions, $hook, $component, $callback, $priority, $accepted_args );
    }

    /**
     * Añade un nuevo filtro a la colección para ser registrado con WordPress.
     *
     * @since 1.0.0
     * @param string $hook          El nombre del hook de WordPress.
     * @param object $component     Una referencia a la instancia del objeto.
     * @param string $callback      El nombre del método a ejecutar.
     * @param int    $priority      Prioridad del hook. Por defecto 10.
     * @param int    $accepted_args Número de argumentos aceptados. Por defecto 1.
     * @return void
     */
    public function add_filter( $hook, $component, $callback, $priority = 10, $accepted_args = 1 ) {
        $this->filters = $this->add( $this->filters, $hook, $component, $callback, $priority, $accepted_args );
    }

    /**
     * Método utilitario para registrar acciones y filtros en una sola colección.
     *
     * @since  1.0.0
     * @access private
     * @param  array  $hooks         La colección de hooks.
     * @param  string $hook          El nombre del hook de WordPress.
     * @param  object $component     Una referencia a la instancia del objeto.
     * @param  string $callback      El nombre del método a ejecutar.
     * @param  int    $priority      Prioridad del hook.
     * @param  int    $accepted_args Número de argumentos aceptados.
     * @return array                 La colección de hooks actualizada.
     */
    private function add( $hooks, $hook, $component, $callback, $priority, $accepted_args ) {
        $hooks[] = array(
            'hook'          => $hook,
            'component'     => $component,
            'callback'      => $callback,
            'priority'      => $priority,
            'accepted_args' => $accepted_args,
        );

        return $hooks;
    }

    /**
     * Registra los filtros y acciones con WordPress.
     *
     * @since  1.0.0
     * @return void
     */
    public function run() {
        foreach ( $this->filters as $hook ) {
            add_filter(
                $hook['hook'],
                array( $hook['component'], $hook['callback'] ),
                $hook['priority'],
                $hook['accepted_args']
            );
        }

        foreach ( $this->actions as $hook ) {
            add_action(
                $hook['hook'],
                array( $hook['component'], $hook['callback'] ),
                $hook['priority'],
                $hook['accepted_args']
            );
        }
    }
}

