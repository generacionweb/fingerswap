<?php
/**
 * Main admin area view.
 *
 * @package FingerSwap
 * @since   1.0.0
 */

// If accessed directly, exit.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$fingerswap_settings = get_option( 'fingerswap_settings', array() );
$fingerswap_cursors  = isset( $fingerswap_settings['cursors'] ) ? $fingerswap_settings['cursors'] : array();
$fingerswap_pages    = get_pages();
?>

<div class="fingerswap-admin-wrap fingerswap-admin-wrap-no-header">
    <!-- Main Content -->
    <div class="fingerswap-content">
        <!-- Sidebar Navigation -->
        <nav class="fingerswap-sidebar">
            <!-- Logo and branding -->
            <div class="fingerswap-sidebar-brand">
                <div class="fingerswap-sidebar-logo">
                    <img src="<?php echo esc_url( FINGERSWAP_PLUGIN_URL . 'assets/images/icono_negro.svg' ); ?>" alt="FingerSwap">
                </div>
                <div class="fingerswap-sidebar-title">
                    <span class="fingerswap-sidebar-name">FingerSwap</span>
                    <span class="fingerswap-sidebar-version">v<?php echo esc_html( FINGERSWAP_VERSION ); ?></span>
                </div>
            </div>
            
            <ul class="fingerswap-nav">
                <li class="fingerswap-nav-item active" data-tab="cursors">
                    <span class="dashicons dashicons-admin-appearance"></span>
                    <?php esc_html_e( 'Cursors', 'fingerswap' ); ?>
                </li>
                <li class="fingerswap-nav-item" data-tab="settings">
                    <span class="dashicons dashicons-admin-generic"></span>
                    <?php esc_html_e( 'Settings', 'fingerswap' ); ?>
                </li>
                <li class="fingerswap-nav-item" data-tab="schedule">
                    <span class="dashicons dashicons-calendar-alt"></span>
                    <?php esc_html_e( 'Schedule', 'fingerswap' ); ?>
                </li>
            </ul>
        </nav>

        <!-- Tab Contents -->
        <div class="fingerswap-tabs-content">
            
            <!-- Tab: Cursors (PRIMERA PESTAÑA - ACTIVA) -->
            <div class="fingerswap-tab active" id="tab-cursors">
                <div class="fingerswap-card">
                    <div class="fingerswap-card-header fingerswap-card-header-with-control">
                        <div class="fingerswap-card-header-left">
                            <h2><span class="dashicons dashicons-admin-appearance"></span><?php esc_html_e( 'Choose your cursor', 'fingerswap' ); ?></h2>
                            <p><?php esc_html_e( 'Click on a cursor to select it. Your choice will be saved automatically.', 'fingerswap' ); ?></p>
                        </div>
                        <div class="fingerswap-card-header-right">
                            <div class="fingerswap-size-control-inline">
                                <label><?php esc_html_e( 'Size:', 'fingerswap' ); ?></label>
                                <input type="range" id="fingerswap-playground-size" min="30" max="100" value="<?php echo esc_attr( isset( $fingerswap_settings['cursor_size'] ) ? $fingerswap_settings['cursor_size'] : 100 ); ?>">
                                <span class="fingerswap-size-value"><?php echo esc_html( isset( $fingerswap_settings['cursor_size'] ) ? $fingerswap_settings['cursor_size'] : 100 ); ?>%</span>
                            </div>
                        </div>
                    </div>
                    <div class="fingerswap-card-body">
                        <?php 
                        $fingerswap_active_cursor = isset( $fingerswap_settings['active_cursor'] ) ? $fingerswap_settings['active_cursor'] : 'frankenstein';
                        ?>
                        <div class="fingerswap-cursor-selector" id="fingerswap-cursor-selector">
                            <?php foreach ( $fingerswap_cursors as $fingerswap_key => $fingerswap_cursor ) : 
                                $fingerswap_cursor_url = isset( $fingerswap_cursor['builtin'] ) && $fingerswap_cursor['builtin']
                                    ? FINGERSWAP_PLUGIN_URL . 'assets/cursors/' . $fingerswap_cursor['default']
                                    : $fingerswap_cursor['default'];
                                $fingerswap_is_active = ( $fingerswap_key === $fingerswap_active_cursor );
                            ?>
                                <div class="fingerswap-cursor-option <?php echo $fingerswap_is_active ? 'active' : ''; ?>" data-cursor="<?php echo esc_attr( $fingerswap_key ); ?>">
                                    <?php if ( $fingerswap_is_active ) : ?>
                                        <div class="fingerswap-cursor-check">
                                            <span class="dashicons dashicons-yes"></span>
                                        </div>
                                    <?php endif; ?>
                                    <div class="fingerswap-cursor-circle">
                                        <div class="fingerswap-cursor-circle-bg"></div>
                                        <div class="fingerswap-cursor-hand">
                                            <img src="<?php echo esc_url( $fingerswap_cursor_url ); ?>" alt="<?php echo esc_attr( $fingerswap_cursor['name'] ); ?>">
                                        </div>
                                    </div>
                                    <div class="fingerswap-cursor-label">
                                        <h3><?php echo esc_html( $fingerswap_cursor['name'] ); ?></h3>
                                        <?php if ( isset( $fingerswap_cursor['schedule'] ) && $fingerswap_cursor['schedule']['enabled'] ) : 
                                            // Convertir formato MM-DD a DD/MM/YY
                                            $fingerswap_start = $fingerswap_cursor['schedule']['start_date'];
                                            $fingerswap_end = $fingerswap_cursor['schedule']['end_date'];
                                            $fingerswap_year_short = gmdate( 'y' );
                                            $fingerswap_start_formatted = '';
                                            $fingerswap_end_formatted = '';
                                            if ( ! empty( $fingerswap_start ) ) {
                                                $fingerswap_parts = explode( '-', $fingerswap_start );
                                                if ( count( $fingerswap_parts ) === 2 ) {
                                                    $fingerswap_start_formatted = $fingerswap_parts[1] . '/' . $fingerswap_parts[0] . '/' . $fingerswap_year_short;
                                                }
                                            }
                                            if ( ! empty( $fingerswap_end ) ) {
                                                $fingerswap_parts = explode( '-', $fingerswap_end );
                                                if ( count( $fingerswap_parts ) === 2 ) {
                                                    $fingerswap_end_formatted = $fingerswap_parts[1] . '/' . $fingerswap_parts[0] . '/' . $fingerswap_year_short;
                                                }
                                            }
                                        ?>
                                            <span class="fingerswap-cursor-schedule-tag">
                                                <span class="dashicons dashicons-calendar-alt"></span>
                                                <?php echo esc_html( $fingerswap_start_formatted . ' al ' . $fingerswap_end_formatted ); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Playground Screen (integrated) -->
                        <div class="fingerswap-playground-integrated">
                            <div class="fingerswap-playground-browser fingerswap-playground-browser-compact">
                                <div class="fingerswap-browser-header">
                                    <div class="fingerswap-browser-dots">
                                        <span class="dot red"></span>
                                        <span class="dot yellow"></span>
                                        <span class="dot green"></span>
                                    </div>
                                    <div class="fingerswap-browser-address">
                                        <span class="dashicons dashicons-lock"></span>
                                        <span><?php esc_html_e( 'yoursite.com', 'fingerswap' ); ?></span>
                                    </div>
                                </div>
                                <div class="fingerswap-playground-screen fingerswap-playground-screen-tall" id="fingerswap-playground">
                                    <div class="fingerswap-playground-content fingerswap-playground-centered">
                                        <div class="fingerswap-playground-logo">
                                            <img src="<?php echo esc_url( FINGERSWAP_PLUGIN_URL . 'assets/images/icono_negro.svg' ); ?>" alt="FingerSwap">
                                        </div>
                                        <h3><?php esc_html_e( 'Test your cursor', 'fingerswap' ); ?></h3>
                                        <p><?php esc_html_e( 'Move around and click to see the effect', 'fingerswap' ); ?></p>
                                        <div class="fingerswap-playground-buttons">
                                            <button type="button" class="fingerswap-demo-btn fingerswap-demo-btn-primary">
                                                <?php esc_html_e( 'Primary', 'fingerswap' ); ?>
                                            </button>
                                            <button type="button" class="fingerswap-demo-btn fingerswap-demo-btn-secondary">
                                                <?php esc_html_e( 'Secondary', 'fingerswap' ); ?>
                                            </button>
                                            <a href="#" class="fingerswap-demo-link" onclick="return false;">
                                                <?php esc_html_e( 'Example link', 'fingerswap' ); ?>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Hidden fields (used by JS) -->
                        <input type="hidden" id="fingerswap-playground-hotspot-x" value="136">
                        <input type="hidden" id="fingerswap-playground-hotspot-y" value="10">
                        <input type="hidden" id="fingerswap-playground-cursor" value="<?php echo esc_attr( $fingerswap_active_cursor ); ?>">
                        <input type="hidden" id="fingerswap-active-cursor" value="<?php echo esc_attr( $fingerswap_active_cursor ); ?>">
                        <input type="hidden" id="fingerswap-cursor-size" value="<?php echo esc_attr( isset( $fingerswap_settings['cursor_size'] ) ? $fingerswap_settings['cursor_size'] : 100 ); ?>">
                    </div>
                </div>
            </div>

            <!-- Tab: Settings -->
            <div class="fingerswap-tab" id="tab-settings">
                <div class="fingerswap-card">
                    <div class="fingerswap-card-header">
                        <h2><span class="dashicons dashicons-admin-generic"></span><?php esc_html_e( 'Settings', 'fingerswap' ); ?></h2>
                        <p><?php esc_html_e( 'Configure where and when the custom cursor is displayed.', 'fingerswap' ); ?></p>
                    </div>
                    <div class="fingerswap-card-body">
                        <!-- Enable/Disable -->
                        <div class="fingerswap-field">
                            <div class="fingerswap-field-header">
                                <label for="fingerswap-enabled"><?php esc_html_e( 'Enable FingerSwap', 'fingerswap' ); ?></label>
                                <p class="fingerswap-field-desc"><?php esc_html_e( 'Enable custom cursors on your site.', 'fingerswap' ); ?></p>
                            </div>
                            <div class="fingerswap-field-input">
                                <label class="fingerswap-toggle">
                                    <input type="checkbox" id="fingerswap-enabled" name="enabled" <?php checked( isset( $fingerswap_settings['enabled'] ) ? $fingerswap_settings['enabled'] : true ); ?>>
                                    <span class="fingerswap-toggle-slider"></span>
                                </label>
                            </div>
                        </div>

                        <!-- Apply To -->
                        <div class="fingerswap-field">
                            <div class="fingerswap-field-header">
                                <label><?php esc_html_e( 'Apply To', 'fingerswap' ); ?></label>
                                <p class="fingerswap-field-desc"><?php esc_html_e( 'Select where the custom cursor will be applied.', 'fingerswap' ); ?></p>
                            </div>
                            <div class="fingerswap-field-input">
                                <div class="fingerswap-radio-group">
                                    <label class="fingerswap-radio">
                                        <input type="radio" name="apply_to" value="all" <?php checked( isset( $fingerswap_settings['apply_to'] ) ? $fingerswap_settings['apply_to'] : 'all', 'all' ); ?>>
                                        <span class="fingerswap-radio-mark"></span>
                                        <?php esc_html_e( 'Entire website', 'fingerswap' ); ?>
                                    </label>
                                    <label class="fingerswap-radio">
                                        <input type="radio" name="apply_to" value="specific_pages" <?php checked( isset( $fingerswap_settings['apply_to'] ) ? $fingerswap_settings['apply_to'] : 'all', 'specific_pages' ); ?>>
                                        <span class="fingerswap-radio-mark"></span>
                                        <?php esc_html_e( 'Specific pages', 'fingerswap' ); ?>
                                    </label>
                                    <label class="fingerswap-radio">
                                        <input type="radio" name="apply_to" value="specific_elements" <?php checked( isset( $fingerswap_settings['apply_to'] ) ? $fingerswap_settings['apply_to'] : 'all', 'specific_elements' ); ?>>
                                        <span class="fingerswap-radio-mark"></span>
                                        <?php esc_html_e( 'Specific elements (CSS selector)', 'fingerswap' ); ?>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Specific Pages -->
                        <div class="fingerswap-field fingerswap-conditional" data-show-when="specific_pages">
                            <div class="fingerswap-field-header">
                                <label for="fingerswap-specific-pages"><?php esc_html_e( 'Select Pages', 'fingerswap' ); ?></label>
                                <p class="fingerswap-field-desc"><?php esc_html_e( 'Choose on which pages the cursor will be displayed.', 'fingerswap' ); ?></p>
                            </div>
                            <div class="fingerswap-field-input">
                                <select id="fingerswap-specific-pages" name="specific_pages[]" class="fingerswap-select fingerswap-select-multiple" multiple>
                                    <?php foreach ( $pages as $page ) : ?>
                                        <option value="<?php echo esc_attr( $page->ID ); ?>" <?php echo in_array( $page->ID, isset( $fingerswap_settings['specific_pages'] ) ? $fingerswap_settings['specific_pages'] : array(), true ) ? 'selected' : ''; ?>>
                                            <?php echo esc_html( $page->post_title ); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Specific Elements -->
                        <div class="fingerswap-field fingerswap-conditional" data-show-when="specific_elements">
                            <div class="fingerswap-field-header">
                                <label for="fingerswap-specific-elements"><?php esc_html_e( 'CSS Selector', 'fingerswap' ); ?></label>
                                <p class="fingerswap-field-desc"><?php esc_html_e( 'Enter CSS selectors separated by commas. E.g.: .my-class, #my-id, button', 'fingerswap' ); ?></p>
                            </div>
                            <div class="fingerswap-field-input">
                                <input type="text" id="fingerswap-specific-elements" name="specific_elements" class="fingerswap-input" value="<?php echo esc_attr( isset( $fingerswap_settings['specific_elements'] ) ? $fingerswap_settings['specific_elements'] : '' ); ?>" placeholder=".class, #id, element">
                            </div>
                        </div>

                        <!-- Hover Elements -->
                        <div class="fingerswap-field">
                            <div class="fingerswap-field-header">
                                <label for="fingerswap-hover-elements"><?php esc_html_e( 'Pointer Cursor Elements', 'fingerswap' ); ?></label>
                                <p class="fingerswap-field-desc"><?php esc_html_e( 'CSS selectors where the cursor will change to pointer mode (pointing hand).', 'fingerswap' ); ?></p>
                            </div>
                            <div class="fingerswap-field-input">
                                <input type="text" id="fingerswap-hover-elements" name="hover_elements" class="fingerswap-input" value="<?php echo esc_attr( isset( $fingerswap_settings['hover_elements'] ) ? $fingerswap_settings['hover_elements'] : 'a, button, input[type="submit"]' ); ?>">
                            </div>
                        </div>

                        <!-- Hotspot Calibration (Advanced) -->
                        <div class="fingerswap-field">
                            <div class="fingerswap-field-header">
                                <label><?php esc_html_e( 'Hotspot calibration (advanced)', 'fingerswap' ); ?></label>
                                <p class="fingerswap-field-desc">
                                    <?php esc_html_e( 'Click on the tip of the finger for each cursor to set the exact click point. The X and Y values will update automatically.', 'fingerswap' ); ?>
                                </p>
                            </div>
                            <div class="fingerswap-field-input">
                                <div class="fingerswap-cursors-grid fingerswap-hotspot-grid">
                                    <?php foreach ( $fingerswap_cursors as $fingerswap_key => $fingerswap_cursor ) : 
                                        $fingerswap_cursor_url = isset( $fingerswap_cursor['builtin'] ) && $fingerswap_cursor['builtin']
                                            ? FINGERSWAP_PLUGIN_URL . 'assets/cursors/' . $fingerswap_cursor['default']
                                            : $fingerswap_cursor['default'];
                                        $fingerswap_hotspot_x = isset( $fingerswap_cursor['hotspot_x'] ) ? intval( $fingerswap_cursor['hotspot_x'] ) : 140;
                                        $fingerswap_hotspot_y = isset( $fingerswap_cursor['hotspot_y'] ) ? intval( $fingerswap_cursor['hotspot_y'] ) : 10;
                                    ?>
                                        <div class="fingerswap-cursor-card" data-cursor="<?php echo esc_attr( $fingerswap_key ); ?>">
                                            <div class="fingerswap-cursor-preview">
                                                <div class="fingerswap-cursor-img-wrap">
                                                    <img src="<?php echo esc_url( $fingerswap_cursor_url ); ?>" alt="<?php echo esc_attr( $fingerswap_cursor['name'] ); ?>">
                                                    <span class="fingerswap-hotspot-marker"></span>
                                                </div>
                                            </div>
                                            <div class="fingerswap-hotspot-controls">
                                                <div class="fingerswap-hotspot-field">
                                                    <label for="fingerswap-hotspot-x-<?php echo esc_attr( $fingerswap_key ); ?>">X</label>
                                                    <input
                                                        id="fingerswap-hotspot-x-<?php echo esc_attr( $fingerswap_key ); ?>"
                                                        type="number"
                                                        class="fingerswap-hotspot-x"
                                                        data-cursor="<?php echo esc_attr( $fingerswap_key ); ?>"
                                                        value="<?php echo esc_attr( $fingerswap_hotspot_x ); ?>"
                                                        min="0"
                                                        max="155"
                                                    />
                                                </div>
                                                <div class="fingerswap-hotspot-field">
                                                    <label for="fingerswap-hotspot-y-<?php echo esc_attr( $fingerswap_key ); ?>">Y</label>
                                                    <input
                                                        id="fingerswap-hotspot-y-<?php echo esc_attr( $fingerswap_key ); ?>"
                                                        type="number"
                                                        class="fingerswap-hotspot-y"
                                                        data-cursor="<?php echo esc_attr( $fingerswap_key ); ?>"
                                                        value="<?php echo esc_attr( $fingerswap_hotspot_y ); ?>"
                                                        min="0"
                                                        max="300"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Save Button -->
                        <div class="fingerswap-save-wrap">
                            <button type="button" class="fingerswap-btn fingerswap-btn-primary fingerswap-save-settings">
                                <span class="dashicons dashicons-saved"></span>
                                <?php esc_html_e( 'Save Changes', 'fingerswap' ); ?>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab: Schedule -->
            <div class="fingerswap-tab" id="tab-schedule">
                <div class="fingerswap-card">
                    <div class="fingerswap-card-header">
                        <h2><span class="dashicons dashicons-calendar-alt"></span><?php esc_html_e( 'Date Scheduling', 'fingerswap' ); ?></h2>
                        <p><?php esc_html_e( 'Schedule cursors to appear automatically on specific dates.', 'fingerswap' ); ?></p>
                    </div>
                    <div class="fingerswap-card-body">
                        <!-- Info notice -->
                        <div class="fingerswap-info-box fingerswap-info-box-tip">
                            <span class="dashicons dashicons-info"></span>
                            <p><?php esc_html_e( 'Scheduled cursors will activate automatically on their dates, even if FingerSwap is disabled in Settings.', 'fingerswap' ); ?></p>
                        </div>

                        <!-- Schedule Cards -->
                        <div class="fingerswap-schedule-list">
                            <?php foreach ( $fingerswap_cursors as $fingerswap_key => $fingerswap_cursor ) : 
                                $fingerswap_cursor_url = isset( $fingerswap_cursor['builtin'] ) && $fingerswap_cursor['builtin']
                                    ? FINGERSWAP_PLUGIN_URL . 'assets/cursors/' . $fingerswap_cursor['default']
                                    : $fingerswap_cursor['default'];
                                $fingerswap_is_scheduled = isset( $fingerswap_cursor['schedule']['enabled'] ) && $fingerswap_cursor['schedule']['enabled'];
                                
                                // Convertir MM-DD a datetime-local format (año actual)
                                $fingerswap_current_year = gmdate( 'Y' );
                                $fingerswap_start_date = isset( $fingerswap_cursor['schedule']['start_date'] ) ? $fingerswap_cursor['schedule']['start_date'] : '';
                                $fingerswap_end_date = isset( $fingerswap_cursor['schedule']['end_date'] ) ? $fingerswap_cursor['schedule']['end_date'] : '';
                                
                                $fingerswap_start_datetime = '';
                                $fingerswap_end_datetime = '';
                                if ( ! empty( $fingerswap_start_date ) ) {
                                    $fingerswap_parts = explode( '-', $fingerswap_start_date );
                                    if ( count( $fingerswap_parts ) === 2 ) {
                                        $fingerswap_start_datetime = $fingerswap_current_year . '-' . $fingerswap_parts[0] . '-' . $fingerswap_parts[1] . 'T00:00';
                                    }
                                }
                                if ( ! empty( $fingerswap_end_date ) ) {
                                    $fingerswap_parts = explode( '-', $fingerswap_end_date );
                                    if ( count( $fingerswap_parts ) === 2 ) {
                                        $fingerswap_end_datetime = $fingerswap_current_year . '-' . $fingerswap_parts[0] . '-' . $fingerswap_parts[1] . 'T23:59';
                                    }
                                }
                            ?>
                                <div class="fingerswap-schedule-row <?php echo $fingerswap_is_scheduled ? 'scheduled' : ''; ?>" data-cursor="<?php echo esc_attr( $fingerswap_key ); ?>">
                                    <!-- Cursor Preview (destacado) -->
                                    <div class="fingerswap-schedule-cursor">
                                        <div class="fingerswap-schedule-cursor-img">
                                            <img src="<?php echo esc_url( $fingerswap_cursor_url ); ?>" alt="<?php echo esc_attr( $fingerswap_cursor['name'] ); ?>">
                                        </div>
                                        <div class="fingerswap-schedule-cursor-name">
                                            <h4><?php echo esc_html( $fingerswap_cursor['name'] ); ?></h4>
                                            <span class="fingerswap-schedule-badge <?php echo $fingerswap_is_scheduled ? 'active' : ''; ?>">
                                                <?php echo $fingerswap_is_scheduled ? esc_html__( 'Scheduled', 'fingerswap' ) : esc_html__( 'Not scheduled', 'fingerswap' ); ?>
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <!-- Toggle -->
                                    <div class="fingerswap-schedule-toggle">
                                        <span class="fingerswap-schedule-toggle-label"><?php esc_html_e( 'Activate', 'fingerswap' ); ?></span>
                                        <label class="fingerswap-toggle">
                                            <input type="checkbox" class="fingerswap-cursor-schedule-enabled" data-cursor="<?php echo esc_attr( $fingerswap_key ); ?>" <?php checked( $fingerswap_is_scheduled ); ?>>
                                            <span class="fingerswap-toggle-slider"></span>
                                        </label>
                                    </div>
                                    
                                    <!-- Start Date -->
                                    <div class="fingerswap-schedule-date">
                                        <span class="fingerswap-schedule-date-label"><?php esc_html_e( 'Start', 'fingerswap' ); ?></span>
                                        <input type="datetime-local" 
                                            class="fingerswap-datetime-compact fingerswap-cursor-start-datetime" 
                                            data-cursor="<?php echo esc_attr( $fingerswap_key ); ?>" 
                                            value="<?php echo esc_attr( $fingerswap_start_datetime ); ?>">
                                    </div>
                                    
                                    <!-- Arrow -->
                                    <div class="fingerswap-schedule-arrow">
                                        <span class="dashicons dashicons-arrow-right-alt"></span>
                                    </div>
                                    
                                    <!-- End Date -->
                                    <div class="fingerswap-schedule-date">
                                        <span class="fingerswap-schedule-date-label"><?php esc_html_e( 'End', 'fingerswap' ); ?></span>
                                        <input type="datetime-local" 
                                            class="fingerswap-datetime-compact fingerswap-cursor-end-datetime" 
                                            data-cursor="<?php echo esc_attr( $fingerswap_key ); ?>" 
                                            value="<?php echo esc_attr( $fingerswap_end_datetime ); ?>">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <!-- Save Button -->
                        <div class="fingerswap-save-wrap">
                            <button type="button" class="fingerswap-btn fingerswap-btn-primary fingerswap-save-settings">
                                <span class="dashicons dashicons-saved"></span>
                                <?php esc_html_e( 'Save Changes', 'fingerswap' ); ?>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Toast Notification -->
    <div class="fingerswap-toast" id="fingerswap-toast">
        <span class="fingerswap-toast-icon"></span>
        <span class="fingerswap-toast-message"></span>
    </div>
</div>
