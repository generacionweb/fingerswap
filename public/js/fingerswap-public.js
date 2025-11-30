/**
 * FingerSwap Public JavaScript
 *
 * Cursor personalizado grande usando elemento HTML.
 *
 * @package FingerSwap
 * @since   1.0.0
 */

(function($) {
    'use strict';

    /**
     * FingerSwap Public Module
     */
    const FingerSwapPublic = {
        cursor: null,
        isVisible: false,
        currentType: 'default',

        /**
         * Inicialización
         */
        init: function() {
            if (typeof fingerswapPublic === 'undefined') {
                return;
            }

            this.createCursor();
            this.bindEvents();
            
            $('body').addClass('fingerswap-active');
        },

        /**
         * Crear elemento cursor
         */
        createCursor: function() {
            // Original image dimensions
            const originalHeight = 300;
            
            // Calculate display size (base 200px at 100%)
            const baseSize = 200;
            const displaySize = (baseSize * fingerswapPublic.cursorSize) / 100;
            
            // Calculate scale factor for hotspot
            const scaleFactor = displaySize / originalHeight;

            this.cursor = $('<img>', {
                id: 'fingerswap-cursor',
                src: fingerswapPublic.cursorDefault,
                css: {
                    position: 'fixed',
                    height: displaySize + 'px',
                    width: 'auto',
                    pointerEvents: 'none',
                    zIndex: 999999,
                    display: 'none',
                    top: 0,
                    left: 0
                }
            });

            // Scale hotspot coordinates
            this.hotspotX = (fingerswapPublic.hotspotX || 0) * scaleFactor;
            this.hotspotY = (fingerswapPublic.hotspotY || 0) * scaleFactor;

            $('body').append(this.cursor);
        },

        /**
         * Vincular eventos
         */
        bindEvents: function() {
            const self = this;
            const $target = this.getTargetElement();

            // Ocultar cursor nativo
            if (fingerswapPublic.applyTo === 'all') {
                $('html').css('cursor', 'none');
                $('body, body *').css('cursor', 'none');
            } else {
                $target.css('cursor', 'none');
                $target.find('*').css('cursor', 'none');
            }

            // Mouse move global
            $(document).on('mousemove.fingerswap', function(e) {
                if (!self.shouldShowCursor(e.target)) {
                    self.hideCursor();
                    return;
                }

                self.showCursor();
                self.moveCursor(e.clientX, e.clientY);
            });

            // Mouse leave window
            $(document).on('mouseleave.fingerswap', function() {
                self.hideCursor();
            });

            // Click - flash pointer briefly then return to default
            $(document).on('mousedown.fingerswap', function() {
                if (self.isVisible && fingerswapPublic.cursorPointer) {
                    self.cursor.attr('src', fingerswapPublic.cursorPointer);
                }
            });

            $(document).on('mouseup.fingerswap', function() {
                if (self.isVisible) {
                    // Small delay for visual feedback
                    setTimeout(function() {
                        self.cursor.attr('src', fingerswapPublic.cursorDefault);
                    }, 100);
                }
            });
        },

        /**
         * Obtener elemento objetivo
         */
        getTargetElement: function() {
            if (fingerswapPublic.applyTo === 'specific_elements') {
                return $(fingerswapPublic.specificElements);
            }
            return $('body');
        },

        /**
         * Verificar si debe mostrar cursor
         */
        shouldShowCursor: function(target) {
            if (fingerswapPublic.applyTo === 'all') {
                return true;
            }

            if (fingerswapPublic.applyTo === 'specific_elements') {
                const $target = $(target);
                const selector = fingerswapPublic.specificElements;
                return $target.is(selector) || $target.closest(selector).length > 0;
            }

            return true;
        },

        /**
         * Mostrar cursor
         */
        showCursor: function() {
            if (!this.isVisible) {
                this.cursor.show();
                this.isVisible = true;
            }
        },

        /**
         * Ocultar cursor
         */
        hideCursor: function() {
            if (this.isVisible) {
                this.cursor.hide();
                this.isVisible = false;
            }
        },

        /**
         * Mover cursor
         */
        moveCursor: function(x, y) {
            this.cursor.css({
                left: (x - this.hotspotX) + 'px',
                top: (y - this.hotspotY) + 'px'
            });
        }
    };

    /**
     * Inicializar cuando el DOM esté listo
     */
    $(document).ready(function() {
        FingerSwapPublic.init();
    });

})(jQuery);
