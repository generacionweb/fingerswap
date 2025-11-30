/**
 * FingerSwap Admin JavaScript
 *
 * Handles all admin panel interactivity,
 * including the Cursor Playground for testing and calibrating the hotspot.
 *
 * @package FingerSwap
 * @since   1.0.0
 */

(function($) {
    'use strict';

    /**
     * FingerSwap Admin Module
     */
    const FingerSwapAdmin = {
        /**
         * Current settings
         */
        settings: {},

        /**
         * Available cursors
         */
        cursors: {},

        /**
         * Current playground cursor
         */
        playgroundCursor: null,

        /**
         * Initialization
         */
        init: function() {
            this.settings = fingerswapAdmin.settings || {};
            this.cursors = this.settings.cursors || {};

            this.bindEvents();
            this.initTabs();
            this.initConditionalFields();
            this.initRangeSliders();
            this.initPlayground();

            // Initialize hotspot markers after images are rendered
            setTimeout(this.initHotspotMarkers.bind(this), 300);
        },

        /**
         * Bind events
         */
        bindEvents: function() {
            // Tab navigation
            $(document).on('click', '.fingerswap-nav-item', this.handleTabClick.bind(this));

            // Save settings (supports both old ID and new class)
            $(document).on('click', '#fingerswap-save-settings, .fingerswap-save-settings', this.saveSettings.bind(this));

            // Radio button changes for conditional fields
            $(document).on('change', 'input[name="apply_to"]', this.toggleConditionalFields.bind(this));

            // Hotspot changes from Cursors tab
            $(document).on('change', '.fingerswap-hotspot-x, .fingerswap-hotspot-y', this.updateCursorHotspot.bind(this));

            // Click on cursor preview to set hotspot (old system)
            $(document).on('click', '.fingerswap-cursor-preview', this.setHotspotByClick.bind(this));

            // Click on cursor option to select it (new system)
            $(document).on('click', '.fingerswap-cursor-option', this.selectCursor.bind(this));

            // Schedule changes (old format)
            $(document).on('change', '.fingerswap-cursor-schedule-enabled, .fingerswap-cursor-start-date, .fingerswap-cursor-end-date', this.updateCursorSchedule.bind(this));

            // Schedule changes (new datetime format)
            $(document).on('change', '.fingerswap-cursor-start-datetime, .fingerswap-cursor-end-datetime', this.updateCursorScheduleDatetime.bind(this));

            // Update toggle state when dates change
            $(document).on('change', '.fingerswap-cursor-start-datetime, .fingerswap-cursor-end-datetime', this.updateScheduleToggleState.bind(this));

            // Toggle schedule card visual state (with validation)
            $(document).on('change', '.fingerswap-cursor-schedule-enabled', this.handleScheduleToggle.bind(this));

            // Initialize schedule toggle states on load
            this.initScheduleToggles();

            // Playground: cursor change
            $(document).on('change', '#fingerswap-playground-cursor', this.updatePlaygroundCursor.bind(this));

            // Playground: live hotspot change
            $(document).on('input change', '#fingerswap-playground-hotspot-x, #fingerswap-playground-hotspot-y', this.updatePlaygroundHotspot.bind(this));

            // Playground: target click test
            $(document).on('click', '#fingerswap-target', this.handleTargetClick.bind(this));

            // Playground: show click ripple
            $(document).on('click', '#fingerswap-playground', this.showClickRipple.bind(this));

            // Cursor size range
            $(document).on('input', '#fingerswap-cursor-size', this.updateRangeValue.bind(this));

            // Playground: size slider
            $(document).on('input', '#fingerswap-playground-size', this.updatePlaygroundSize.bind(this));

            // Send cursor suggestion
            $(document).on('click', '#fingerswap-send-request', this.sendCursorRequest.bind(this));
        },

        /**
         * Initialize tab navigation
         */
        initTabs: function() {
            // First tab is already active by default in HTML
        },

        /**
         * Handle tab click
         */
        handleTabClick: function(e) {
            const $tab = $(e.currentTarget);
            const tabId = $tab.data('tab');

            // Update navigation
            $('.fingerswap-nav-item').removeClass('active');
            $tab.addClass('active');

            // Show content
            $('.fingerswap-tab').removeClass('active');
            $('#tab-' + tabId).addClass('active');

            // If cursors tab, initialize cursor immediately (playground is now integrated)
            if (tabId === 'cursors') {
                // Small delay to ensure DOM is ready
                setTimeout(() => {
                    this.initPlaygroundCursor();
                }, 100);
            }
        },

        /**
         * Initialize conditional fields
         */
        initConditionalFields: function() {
            this.toggleConditionalFields();
        },

        /**
         * Show/hide conditional fields
         */
        toggleConditionalFields: function() {
            const selectedValue = $('input[name="apply_to"]:checked').val();

            $('.fingerswap-conditional').removeClass('visible');
            $('.fingerswap-conditional[data-show-when="' + selectedValue + '"]').addClass('visible');
        },

        /**
         * Initialize range sliders
         */
        initRangeSliders: function() {
            $('#fingerswap-cursor-size').trigger('input');
        },

        /**
         * Update displayed range value
         */
        updateRangeValue: function(e) {
            const $range = $(e.target);
            const value = $range.val();
            $range.siblings('.fingerswap-range-value').text(value + '%');
        },

        /**
         * Select cursor from new cursor selector
         */
        selectCursor: function(e) {
            const $option = $(e.currentTarget);
            const cursorKey = $option.data('cursor');
            const self = this;

            // Don't do anything if already active
            if ($option.hasClass('active')) {
                return;
            }

            // Update UI immediately
            $('.fingerswap-cursor-option').removeClass('active');
            $('.fingerswap-cursor-option > .fingerswap-cursor-check').remove();
            
            $option.addClass('active');
            $option.prepend(
                '<div class="fingerswap-cursor-check"><span class="dashicons dashicons-yes"></span></div>'
            );

            // Update hidden select and settings
            $('#fingerswap-active-cursor').val(cursorKey);
            this.settings.active_cursor = cursorKey;

            // Also update Playground selector
            $('#fingerswap-playground-cursor').val(cursorKey);

            // Reload cursor in integrated playground
            this.loadPlaygroundCursor(cursorKey);

            // Auto-save
            this.autoSaveCursor(cursorKey);
        },

        /**
         * Auto-save selected cursor
         */
        autoSaveCursor: function(cursorKey) {
            const self = this;

            $.ajax({
                url: fingerswapAdmin.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'fingerswap_save_settings',
                    nonce: fingerswapAdmin.nonce,
                    settings: JSON.stringify({
                        ...this.settings,
                        active_cursor: cursorKey
                    })
                },
                success: function(response) {
                    if (response.success) {
                        self.showToast('success', fingerswapAdmin.strings.cursorSelected || 'Cursor selected!');
                    } else {
                        self.showToast('error', response.data.message || fingerswapAdmin.strings.error);
                    }
                },
                error: function() {
                    self.showToast('error', fingerswapAdmin.strings.error);
                }
            });
        },

        /**
         * Set hotspot by clicking on cursor preview image
         */
        setHotspotByClick: function(e) {
            const $preview = $(e.currentTarget);
            const $card = $preview.closest('.fingerswap-cursor-card');
            const cursorKey = $card.data('cursor');
            const $imgWrap = $preview.find('.fingerswap-cursor-img-wrap');
            const $img = $preview.find('img');
            const $marker = $preview.find('.fingerswap-hotspot-marker');
            
            if (!$img.length) return;
            
            // Get image rectangle
            const imgRect = $img[0].getBoundingClientRect();
            
            // Click position relative to image
            const clickXInImg = e.clientX - imgRect.left;
            const clickYInImg = e.clientY - imgRect.top;
            
            // Get displayed image size
            const displayedWidth = $img[0].offsetWidth;
            const displayedHeight = $img[0].offsetHeight;
            
            // Check if click is inside the image
            if (clickXInImg < 0 || clickXInImg > displayedWidth || 
                clickYInImg < 0 || clickYInImg > displayedHeight) {
                return; // Click was outside the image
            }
            
            // For SVG images, we assume a standard aspect ratio
            // All cursors should have similar proportions (155x300 was the original)
            // Use the same reference dimensions for all cursors for consistency
            const originalWidth = 155;
            const originalHeight = 300;
            
            // Calculate scale factor from displayed to original
            const scaleX = originalWidth / displayedWidth;
            const scaleY = originalHeight / displayedHeight;
            
            // Calculate original coordinates
            const originalX = Math.round(clickXInImg * scaleX);
            const originalY = Math.round(clickYInImg * scaleY);
            
            // Clamp values to valid range
            const hotspotX = Math.max(0, Math.min(originalWidth, originalX));
            const hotspotY = Math.max(0, Math.min(originalHeight, originalY));
            
            // Update cursor data
            if (this.cursors[cursorKey]) {
                this.cursors[cursorKey].hotspot_x = hotspotX;
                this.cursors[cursorKey].hotspot_y = hotspotY;
            }
            
            // Update input fields
            $card.find('.fingerswap-hotspot-x').val(hotspotX);
            $card.find('.fingerswap-hotspot-y').val(hotspotY);
            
            // Marker is now inside img-wrap (relative to image), so position directly
            $marker.css({
                left: clickXInImg + 'px',
                top: clickYInImg + 'px'
            });
            
            // Add visual feedback
            $marker.addClass('fingerswap-hotspot-pulse');
            setTimeout(function() {
                $marker.removeClass('fingerswap-hotspot-pulse');
            }, 500);
            
            // Also update Playground if same cursor is selected
            if ($('#fingerswap-playground-cursor').val() === cursorKey) {
                $('#fingerswap-playground-hotspot-x').val(hotspotX);
                $('#fingerswap-playground-hotspot-y').val(hotspotY);
                
                // Update custom cursor hotspot
                if (this.customCursor) {
                    this.customCursor.originalHotspotX = hotspotX;
                    this.customCursor.originalHotspotY = hotspotY;
                    this.customCursor.hotspotX = hotspotX * this.customCursor.scaleFactor;
                    this.customCursor.hotspotY = hotspotY * this.customCursor.scaleFactor;
                }
            }
        },

        /**
         * Update cursor hotspot
         */
        updateCursorHotspot: function(e) {
            const $input = $(e.target);
            const cursorKey = $input.data('cursor');
            const isX = $input.hasClass('fingerswap-hotspot-x');
            const value = parseInt($input.val(), 10);
            
            // Get card and image to calculate actual scale
            const $card = $input.closest('.fingerswap-cursor-card');
            const $img = $card.find('.fingerswap-cursor-preview img');
            
            // Calculate actual scale based on displayed image size
            const displayedHeight = $img.length ? $img[0].offsetHeight : 100;
            const originalHeight = 300;
            const previewScale = displayedHeight / originalHeight;

            if (this.cursors[cursorKey]) {
                if (isX) {
                    this.cursors[cursorKey].hotspot_x = value;
                } else {
                    this.cursors[cursorKey].hotspot_y = value;
                }

                // Update visual marker with scaled value
                const $marker = $card.find('.fingerswap-hotspot-marker');
                
                if (isX) {
                    $marker.css('left', (value * previewScale) + 'px');
                } else {
                    $marker.css('top', (value * previewScale) + 'px');
                }
            }
        },

        /**
         * Initialize hotspot markers in Settings > Hotspot calibration
         */
        initHotspotMarkers: function() {
            const self = this;

            $('.fingerswap-cursor-card').each(function() {
                const $card = $(this);
                const cursorKey = $card.data('cursor');
                const cursor = self.cursors[cursorKey];
                if (!cursor) {
                    return;
                }

                const hotspotX = cursor.hotspot_x || 0;
                const hotspotY = cursor.hotspot_y || 0;

                const $img = $card.find('.fingerswap-cursor-preview img');
                if (!$img.length) {
                    return;
                }

                const displayedHeight = $img[0].offsetHeight || 100;
                const originalHeight = 300;
                const previewScale = displayedHeight / originalHeight;

                const $marker = $card.find('.fingerswap-hotspot-marker');
                $marker.css({
                    left: (hotspotX * previewScale) + 'px',
                    top: (hotspotY * previewScale) + 'px'
                });

                // Sync inputs with stored values
                $card.find('.fingerswap-hotspot-x').val(hotspotX);
                $card.find('.fingerswap-hotspot-y').val(hotspotY);
            });
        },

        /**
         * Update cursor schedule
         */
        updateCursorSchedule: function(e) {
            const $input = $(e.target);
            const cursorKey = $input.data('cursor');

            if (this.cursors[cursorKey]) {
                if ($input.hasClass('fingerswap-cursor-schedule-enabled')) {
                    this.cursors[cursorKey].schedule.enabled = $input.is(':checked');
                } else if ($input.hasClass('fingerswap-cursor-start-date')) {
                    this.cursors[cursorKey].schedule.start_date = $input.val();
                } else if ($input.hasClass('fingerswap-cursor-end-date')) {
                    this.cursors[cursorKey].schedule.end_date = $input.val();
                }
            }
        },

        /**
         * Update cursor schedule from datetime input
         */
        updateCursorScheduleDatetime: function(e) {
            const $input = $(e.target);
            const cursorKey = $input.data('cursor');
            const datetimeValue = $input.val(); // Format: YYYY-MM-DDTHH:MM

            if (this.cursors[cursorKey] && datetimeValue) {
                // Extract MM-DD from datetime
                const datePart = datetimeValue.split('T')[0]; // YYYY-MM-DD
                const parts = datePart.split('-'); // [YYYY, MM, DD]
                const mmdd = parts[1] + '-' + parts[2]; // MM-DD

                if ($input.hasClass('fingerswap-cursor-start-datetime')) {
                    this.cursors[cursorKey].schedule.start_date = mmdd;
                } else if ($input.hasClass('fingerswap-cursor-end-datetime')) {
                    this.cursors[cursorKey].schedule.end_date = mmdd;
                }
            }
        },

        /**
         * Initialize schedule toggles on page load
         */
        initScheduleToggles: function() {
            const self = this;
            $('.fingerswap-schedule-row').each(function() {
                self.updateRowToggleState($(this));
            });
        },

        /**
         * Update toggle state when dates change
         */
        updateScheduleToggleState: function(e) {
            const $input = $(e.target);
            const $row = $input.closest('.fingerswap-schedule-row');
            this.updateRowToggleState($row);
        },

        /**
         * Update a single row's toggle state based on dates
         */
        updateRowToggleState: function($row) {
            const $startDate = $row.find('.fingerswap-cursor-start-datetime');
            const $endDate = $row.find('.fingerswap-cursor-end-datetime');
            const $toggle = $row.find('.fingerswap-toggle');
            const $checkbox = $row.find('.fingerswap-cursor-schedule-enabled');
            
            const hasStart = $startDate.val() && $startDate.val().trim() !== '';
            const hasEnd = $endDate.val() && $endDate.val().trim() !== '';
            const hasBothDates = hasStart && hasEnd;
            
            if (hasBothDates) {
                $toggle.removeClass('disabled');
            } else {
                $toggle.addClass('disabled');
                // If no dates, uncheck the toggle
                if ($checkbox.is(':checked')) {
                    $checkbox.prop('checked', false).trigger('change');
                }
            }
        },

        /**
         * Handle schedule toggle with validation
         */
        handleScheduleToggle: function(e) {
            const $input = $(e.target);
            const $row = $input.closest('.fingerswap-schedule-row');
            const $startDate = $row.find('.fingerswap-cursor-start-datetime');
            const $endDate = $row.find('.fingerswap-cursor-end-datetime');
            
            const hasStart = $startDate.val() && $startDate.val().trim() !== '';
            const hasEnd = $endDate.val() && $endDate.val().trim() !== '';
            
            // If trying to enable but no dates, prevent it
            if ($input.is(':checked') && (!hasStart || !hasEnd)) {
                e.preventDefault();
                $input.prop('checked', false);
                this.showToast(fingerswapAdmin.strings.needDates || 'Please set both start and end dates first', 'error');
                return;
            }
            
            // Update visual state
            this.updateScheduleCardState($row, $input.is(':checked'));
        },

        /**
         * Update schedule card visual state
         */
        updateScheduleCardState: function($row, isEnabled) {
            const $status = $row.find('.fingerswap-schedule-badge');

            if (isEnabled) {
                $row.addClass('scheduled');
                $status.addClass('active').text(fingerswapAdmin.strings.scheduled || 'Scheduled');
            } else {
                $row.removeClass('scheduled');
                $status.removeClass('active').text(fingerswapAdmin.strings.notScheduled || 'Not scheduled');
            }
        },

        /**
         * Initialize Playground
         */
        initPlayground: function() {
            // Set initial cursor value
            const activeCursor = this.settings.active_cursor || 'frankenstein';
            $('#fingerswap-playground-cursor').val(activeCursor);
            
            // Initialize cursor immediately since cursors tab is active by default
            setTimeout(() => {
                this.initPlaygroundCursor();
            }, 200);
        },

        /**
         * Initialize cursor in Playground
         */
        initPlaygroundCursor: function() {
            const cursorKey = $('#fingerswap-playground-cursor').val();
            this.loadPlaygroundCursor(cursorKey);
        },

        /**
         * Update Playground cursor
         */
        updatePlaygroundCursor: function(e) {
            const cursorKey = $(e.target).val();
            this.loadPlaygroundCursor(cursorKey);
        },

        /**
         * Load cursor in Playground
         */
        loadPlaygroundCursor: function(cursorKey) {
            const cursor = this.cursors[cursorKey];
            if (!cursor) {
                console.log('Cursor not found:', cursorKey);
                return;
            }

            console.log('Loading cursor:', cursorKey, cursor);

            // Update hotspot controls
            $('#fingerswap-playground-hotspot-x').val(cursor.hotspot_x);
            $('#fingerswap-playground-hotspot-y').val(cursor.hotspot_y);

            // Apply cursor to playground
            this.applyPlaygroundCursor(cursor);

            // Save reference
            this.playgroundCursor = cursorKey;
        },

        /**
         * Update hotspot in Playground
         */
        updatePlaygroundHotspot: function() {
            const cursorKey = $('#fingerswap-playground-cursor').val();
            const cursor = this.cursors[cursorKey];
            if (!cursor) return;

            const hotspotX = parseInt($('#fingerswap-playground-hotspot-x').val(), 10);
            const hotspotY = parseInt($('#fingerswap-playground-hotspot-y').val(), 10);

            // Update in object
            cursor.hotspot_x = hotspotX;
            cursor.hotspot_y = hotspotY;

            // Also update in cursors tab
            $(`.fingerswap-hotspot-x[data-cursor="${cursorKey}"]`).val(hotspotX);
            $(`.fingerswap-hotspot-y[data-cursor="${cursorKey}"]`).val(hotspotY);

            // Update visual marker in cursor card (needs scaling for preview)
            const $card = $(`.fingerswap-cursor-card[data-cursor="${cursorKey}"]`);
            const $img = $card.find('.fingerswap-cursor-preview img');
            const displayedHeight = $img.length ? $img[0].offsetHeight : 100;
            const originalHeight = 300;
            const previewScale = displayedHeight / originalHeight;
            
            $card.find('.fingerswap-hotspot-marker').css({
                left: (hotspotX * previewScale) + 'px',
                top: (hotspotY * previewScale) + 'px'
            });

            // Update custom cursor hotspot with current scale factor
            if (this.customCursor) {
                this.customCursor.originalHotspotX = hotspotX;
                this.customCursor.originalHotspotY = hotspotY;
                this.customCursor.hotspotX = hotspotX * this.customCursor.scaleFactor;
                this.customCursor.hotspotY = hotspotY * this.customCursor.scaleFactor;
            }
        },

        /**
         * Update cursor size in Playground
         */
        updatePlaygroundSize: function(e) {
            const size = parseInt($(e.target).val(), 10);
            
            // Update label
            $('.fingerswap-size-value').text(size + '%');

            // Update cursor size and recalculate hotspot
            if (this.customCursor && this.customCursor.$el) {
                const baseSize = 200;
                const originalHeight = 300;
                const newSize = (baseSize * size) / 100;
                const newScaleFactor = newSize / originalHeight;
                
                // Recalculate scaled hotspot
                this.customCursor.hotspotX = this.customCursor.originalHotspotX * newScaleFactor;
                this.customCursor.hotspotY = this.customCursor.originalHotspotY * newScaleFactor;
                this.customCursor.size = newSize;
                this.customCursor.scaleFactor = newScaleFactor;
                
                this.customCursor.$el.css('height', newSize + 'px');
            }

            // Also sync with General tab slider
            $('#fingerswap-cursor-size').val(size);
            $('#fingerswap-cursor-size').siblings('.fingerswap-range-value').text(size + '%');

            // Update cursor selector previews and circles
            this.updateSelectorCursorSizes(size);
        },

        /**
         * Update cursor sizes in the selector (including circles)
         */
        updateSelectorCursorSizes: function(sizePercent) {
            // Base sizes at 100%
            const baseHandHeight = 140;
            const baseCircleSize = 160;
            
            // Calculate new sizes
            const newHandHeight = (baseHandHeight * sizePercent) / 100;
            const newCircleSize = (baseCircleSize * sizePercent) / 100;
            
            // Apply to all cursor hands in selector
            $('.fingerswap-cursor-hand img').css({
                'height': newHandHeight + 'px',
                'transition': 'all 0.3s ease'
            });
            
            // Apply to all circles
            $('.fingerswap-cursor-circle').css({
                'width': newCircleSize + 'px',
                'height': newCircleSize + 'px',
                'transition': 'all 0.3s ease'
            });
        },

        /**
         * Get cursor URL
         */
        getCursorUrl: function(cursor, type) {
            const file = type === 'pointer' ? cursor.pointer : cursor.default;
            
            // If file is empty, return empty
            if (!file) return '';
            
            // If it's already a full URL, return it
            if (file.indexOf('http://') === 0 || file.indexOf('https://') === 0) {
                return file;
            }
            
            // For builtin cursors, prepend the base URL
            return fingerswapAdmin.cursorsUrl + file;
        },

        /**
         * Apply cursor to Playground area (using HTML element for large cursors)
         */
        applyPlaygroundCursor: function(cursor) {
            const $playground = $('#fingerswap-playground');
            const self = this;
            
            // Build cursor URLs
            const cursorDefaultUrl = this.getCursorUrl(cursor, 'default');
            const cursorPointerUrl = this.getCursorUrl(cursor, 'pointer');

            console.log('=== FINGERSWAP CURSOR ===');
            console.log('Default URL:', cursorDefaultUrl);

            if (!cursorDefaultUrl) {
                console.error('No cursor URL found!');
                return;
            }

            // Remove existing custom cursor
            $('#fingerswap-custom-cursor').remove();
            $playground.off('.fingerswap');

            // Get cursor size from Playground slider
            const cursorSize = parseInt($('#fingerswap-playground-size').val(), 10) || 100;
            const baseSize = 200;
            const displaySize = (baseSize * cursorSize) / 100;

            // Original image dimensions (all cursors use the same reference dimensions)
            const originalHeight = 300;
            const originalWidth = 155;

            // Calculate scale factor: how much the cursor is scaled compared to original
            const scaleFactor = displaySize / originalHeight;

            // Scale hotspot coordinates proportionally
            const scaledHotspotX = (cursor.hotspot_x || 0) * scaleFactor;
            const scaledHotspotY = (cursor.hotspot_y || 0) * scaleFactor;

            // Create custom cursor element
            const $cursor = $('<img>', {
                id: 'fingerswap-custom-cursor',
                src: cursorDefaultUrl,
                css: {
                    position: 'absolute',
                    height: displaySize + 'px',
                    width: 'auto',
                    pointerEvents: 'none',
                    zIndex: 99999,
                    display: 'none'
                }
            });

            // Store cursor data with scaled hotspot
            this.customCursor = {
                $el: $cursor,
                defaultUrl: cursorDefaultUrl,
                pointerUrl: cursorPointerUrl,
                hotspotX: scaledHotspotX,
                hotspotY: scaledHotspotY,
                size: displaySize,
                scaleFactor: scaleFactor,
                originalHotspotX: cursor.hotspot_x || 0,
                originalHotspotY: cursor.hotspot_y || 0
            };

            // Append to playground
            $playground.css({
                position: 'relative'
            }).append($cursor);

            // Hide native cursor
            $playground.css('cursor', 'none');
            $playground.find('*').css('cursor', 'none');

            // Mouse enter
            $playground.on('mouseenter.fingerswap', function() {
                self.customCursor.$el.show();
            });

            // Mouse leave
            $playground.on('mouseleave.fingerswap', function() {
                self.customCursor.$el.hide();
            });

            // Mouse move - store last position for ripple
            $playground.on('mousemove.fingerswap', function(e) {
                const rect = $playground[0].getBoundingClientRect();
                
                // Calculate position relative to playground's padding box
                const mouseX = e.clientX - rect.left;
                const mouseY = e.clientY - rect.top;
                
                // Position cursor with hotspot offset
                const cursorX = mouseX - self.customCursor.hotspotX;
                const cursorY = mouseY - self.customCursor.hotspotY;
                
                self.customCursor.$el.css({
                    left: cursorX + 'px',
                    top: cursorY + 'px'
                });
                
                // Store actual click position (where hotspot would be)
                $playground.data('lastMouseX', mouseX);
                $playground.data('lastMouseY', mouseY);
            });

            // Click to show pointer briefly (0.5 seconds)
            $playground.on('mousedown.fingerswap', function() {
                if (self.customCursor && self.customCursor.pointerUrl) {
                    self.customCursor.$el.attr('src', self.customCursor.pointerUrl);
                }
            });

            $playground.on('mouseup.fingerswap', function() {
                if (self.customCursor) {
                    setTimeout(function() {
                        self.customCursor.$el.attr('src', self.customCursor.defaultUrl);
                    }, 500);
                }
            });

            console.log('Custom cursor applied! Size:', displaySize);

        },

        /**
         * Get cursor color based on cursor key
         */
        getCursorColor: function(cursorKey) {
            const colors = {
                'frankenstein': { main: '#cbd169', light: 'rgba(203, 209, 105, 0.6)', lighter: 'rgba(203, 209, 105, 0.4)' },
                'santa': { main: '#ef4444', light: 'rgba(239, 68, 68, 0.6)', lighter: 'rgba(239, 68, 68, 0.4)' },
                'robot': { main: '#eab308', light: 'rgba(234, 179, 8, 0.6)', lighter: 'rgba(234, 179, 8, 0.4)' }
            };
            return colors[cursorKey] || { main: '#ff0000', light: 'rgba(255, 0, 0, 0.6)', lighter: 'rgba(255, 0, 0, 0.4)' };
        },

        /**
         * Show click ripple effect
         */
        showClickRipple: function(e) {
            const $playground = $('#fingerswap-playground');
            const rect = $playground[0].getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            // Get active cursor color
            const activeCursor = this.settings.active_cursor || 'frankenstein';
            const colors = this.getCursorColor(activeCursor);

            // Create ripple element and position it
            const $ripple = $('<div class="fingerswap-click-ripple"></div>');
            const $dot = $('<div class="fingerswap-click-ripple-dot"></div>');

            // Apply cursor-specific colors
            $ripple.css({
                '--ripple-color': colors.light,
                '--ripple-color-light': colors.lighter
            });
            $dot.css({
                'background': colors.main,
                'box-shadow': '0 0 0 2px white, 0 0 10px ' + colors.light
            });

            $ripple.append($dot);
            $ripple.css({
                position: 'absolute',
                left: x + 'px',
                top: y + 'px',
                pointerEvents: 'none',
                zIndex: 5 // Below cursor (cursor is z-index 10000)
            });

            $playground.append($ripple);

            // Remove after animation
            setTimeout(function() {
                $ripple.remove();
            }, 800);
        },

        /**
         * Handle target click
         */
        handleTargetClick: function(e) {
            const $target = $(e.currentTarget);
            const $result = $('#fingerswap-test-result');

            // Get click position relative to center
            const rect = $target[0].getBoundingClientRect();
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;

            const clickX = e.clientX - rect.left;
            const clickY = e.clientY - rect.top;

            // Calculate distance to center
            const distance = Math.sqrt(Math.pow(clickX - centerX, 2) + Math.pow(clickY - centerY, 2));

            // If within 15px of center, success
            const isSuccess = distance <= 15;

            // Show result
            $result.removeClass('success fail');
            
            if (isSuccess) {
                $result.addClass('success');
                $result.find('.fingerswap-result-text').text(fingerswapAdmin.strings.hotspotSuccess);
            } else {
                $result.addClass('fail');
                $result.find('.fingerswap-result-text').text(fingerswapAdmin.strings.hotspotFail);
            }

            // Hide after 3 seconds
            setTimeout(function() {
                $result.removeClass('success fail');
            }, 3000);
        },

        /**
         * Collect all form data
         */
        collectFormData: function() {
            const data = {
                enabled: $('#fingerswap-enabled').is(':checked'),
                active_cursor: $('#fingerswap-active-cursor').val(),
                cursor_size: parseInt($('#fingerswap-cursor-size').val(), 10),
                apply_to: $('input[name="apply_to"]:checked').val(),
                specific_pages: $('#fingerswap-specific-pages').val() || [],
                specific_elements: $('#fingerswap-specific-elements').val(),
                hover_elements: $('#fingerswap-hover-elements').val(),
                schedule_enabled: $('#fingerswap-schedule-enabled').is(':checked'),
                cursors: this.cursors
            };

            return data;
        },

        /**
         * Save settings
         */
        saveSettings: function(e) {
            e.preventDefault();

            const self = this;
            const $btn = $(e.currentTarget);
            const originalText = $btn.html();

            // Disable button
            $btn.prop('disabled', true).html('<span class="dashicons dashicons-update-alt spin"></span> Saving...');

            // Collect data
            const formData = this.collectFormData();

            // Send AJAX
            $.ajax({
                url: fingerswapAdmin.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'fingerswap_save_settings',
                    nonce: fingerswapAdmin.nonce,
                    settings: JSON.stringify(formData)
                },
                success: function(response) {
                    if (response.success) {
                        self.showToast('success', response.data.message);
                        // Update local settings
                        self.settings = formData;
                    } else {
                        self.showToast('error', response.data.message || fingerswapAdmin.strings.error);
                    }
                },
                error: function() {
                    self.showToast('error', fingerswapAdmin.strings.error);
                },
                complete: function() {
                    // Restore button
                    $btn.prop('disabled', false).html(originalText);
                }
            });
        },

        /**
         * Show toast notification
         */
        showToast: function(type, message) {
            const $toast = $('#fingerswap-toast');
            
            $toast.removeClass('show success error')
                .addClass(type)
                .find('.fingerswap-toast-message').text(message);

            $toast.addClass('show');

            // Hide after 3 seconds
            setTimeout(function() {
                $toast.removeClass('show');
            }, 3000);
        },

        /**
         * Send cursor suggestion
         */
        sendCursorRequest: function(e) {
            e.preventDefault();

            const self = this;
            const $btn = $(e.currentTarget);
            const originalText = $btn.html();

            // Get values
            const name = $('#fingerswap-cursor-request-name').val().trim();
            const email = $('#fingerswap-cursor-request-email').val().trim();
            const message = $('#fingerswap-cursor-request-message').val().trim();

            // Validation
            if (!name) {
                self.showToast('error', fingerswapAdmin.strings.nameRequired || 'Please enter your name');
                $('#fingerswap-cursor-request-name').focus();
                return;
            }

            if (!message) {
                self.showToast('error', fingerswapAdmin.strings.messageRequired || 'Please describe what cursor you would like');
                $('#fingerswap-cursor-request-message').focus();
                return;
            }

            // Disable button
            $btn.prop('disabled', true).html('<span class="dashicons dashicons-update-alt spin"></span> Sending...');

            // Send AJAX
            $.ajax({
                url: fingerswapAdmin.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'fingerswap_send_cursor_request',
                    nonce: fingerswapAdmin.nonce,
                    name: name,
                    email: email,
                    message: message
                },
                success: function(response) {
                    if (response.success) {
                        self.showToast('success', response.data.message);
                        // Clear form
                        $('#fingerswap-cursor-request-name').val('');
                        $('#fingerswap-cursor-request-email').val('');
                        $('#fingerswap-cursor-request-message').val('');
                    } else {
                        self.showToast('error', response.data.message || fingerswapAdmin.strings.error);
                    }
                },
                error: function() {
                    self.showToast('error', fingerswapAdmin.strings.error);
                },
                complete: function() {
                    // Restore button
                    $btn.prop('disabled', false).html(originalText);
                }
            });
        }
    };

    /**
     * Initialize when DOM is ready
     */
    $(document).ready(function() {
        FingerSwapAdmin.init();
    });

    // CSS for spinner
    $('<style>')
        .text('.dashicons.spin { animation: fingerswap-spin 1s linear infinite; } @keyframes fingerswap-spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }')
        .appendTo('head');

})(jQuery);
