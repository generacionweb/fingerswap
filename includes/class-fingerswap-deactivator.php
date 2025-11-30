<?php
/**
 * Se ejecuta durante la desactivación del plugin.
 *
 * @package FingerSwap
 * @since   1.0.0
 */

// Si se accede directamente, salir.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Clase que se ejecuta durante la desactivación del plugin.
 *
 * @since 1.0.0
 */
class FingerSwap_Deactivator {

    /**
     * Ejecuta las tareas de desactivación.
     *
     * Limpia las rewrite rules.
     *
     * @since  1.0.0
     * @return void
     */
    public static function deactivate() {
        flush_rewrite_rules();
    }
}

