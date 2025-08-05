/**
 * Scroll Buttons JavaScript untuk Kedai Paparipi - SAFE VERSION
 * File: public/js/page/scroll-buttons.js
 * 
 * Menggunakan namespace khusus untuk menghindari konflik dengan JS lain
 * 
 * Fungsi:
 * - Scroll ke atas/bawah dengan smooth animation
 * - Auto show/hide berdasarkan posisi scroll
 * - Responsive dan accessible
 * - Performance optimized dengan throttling
 */

(function () {
    'use strict';

    // Namespace khusus untuk menghindari konflik
    const PAPARIPI_SCROLL = {
        // Konfigurasi
        CONFIG: {
            scrollThreshold: 300,
            animationDuration: 800,
            throttleDelay: 100,
            pulseDelay: 3000,
            showDelay: 300
        },

        // State management
        scrollTimeout: null,
        isScrolling: false,
        lastScrollTop: 0,

        // Element references dengan ID baru
        scrollToTopBtn: null,
        scrollToBottomBtn: null,

        /**
         * Initialize scroll buttons functionality
         */
        init: function () {
            // Wait for DOM to be fully loaded
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', this.setupScrollButtons.bind(this));
            } else {
                this.setupScrollButtons();
            }
        },

        /**
         * Setup scroll buttons after DOM is ready
         */
        setupScrollButtons: function () {
            try {
                // Get button elements dengan ID baru
                this.scrollToTopBtn = document.getElementById('papapiScrollToTop');
                this.scrollToBottomBtn = document.getElementById('papapiScrollToBottom');

                // Check if elements exist
                if (!this.scrollToTopBtn || !this.scrollToBottomBtn) {
                    console.warn('Paparipi scroll buttons not found in DOM');
                    return;
                }

                // Setup event listeners
                this.setupEventListeners();

                // Initial visibility check
                this.updateButtonVisibility();

                console.log('Paparipi scroll buttons initialized successfully');

            } catch (error) {
                console.error('Error initializing Paparipi scroll buttons:', error);
            }
        },

        /**
         * Setup all event listeners
         */
        setupEventListeners: function () {
            // Button click events
            this.scrollToTopBtn.addEventListener('click', this.handleScrollToTop.bind(this));
            this.scrollToBottomBtn.addEventListener('click', this.handleScrollToBottom.bind(this));

            // Scroll event with throttling
            window.addEventListener('scroll', this.throttledScrollHandler.bind(this));

            // Resize event
            window.addEventListener('resize', this.debounce(this.updateButtonVisibility.bind(this), 250));

            // Keyboard support
            document.addEventListener('keydown', this.handleKeyboardNavigation.bind(this));

            // Focus events for accessibility
            this.scrollToTopBtn.addEventListener('focus', this.handleButtonFocus.bind(this));
            this.scrollToBottomBtn.addEventListener('focus', this.handleButtonFocus.bind(this));

            // Touch events for mobile
            if ('ontouchstart' in window) {
                this.setupTouchEvents();
            }
        },

        /**
         * Handle scroll to top button click
         */
        handleScrollToTop: function (e) {
            e.preventDefault();
            e.stopPropagation();

            if (this.isScrolling) return;

            this.removePulseEffect(this.scrollToTopBtn);
            this.addLoadingState(this.scrollToTopBtn);
            this.smoothScrollTo('top');

            // Analytics tracking (jika tersedia)
            this.trackEvent('paparipi_scroll_to_top');
        },

        /**
         * Handle scroll to bottom button click
         */
        handleScrollToBottom: function (e) {
            e.preventDefault();
            e.stopPropagation();

            if (this.isScrolling) return;

            this.removePulseEffect(this.scrollToBottomBtn);
            this.addLoadingState(this.scrollToBottomBtn);
            this.smoothScrollTo('bottom');

            // Analytics tracking (jika tersedia)
            this.trackEvent('paparipi_scroll_to_bottom');
        },

        /**
         * Smooth scroll to target position
         */
        smoothScrollTo: function (target, duration) {
            const self = this;
            duration = duration || this.CONFIG.animationDuration;

            if (this.isScrolling) return;

            this.isScrolling = true;

            const targetPosition = target === 'top' ? 0 :
                document.documentElement.scrollHeight - window.innerHeight;
            const startPosition = window.pageYOffset;
            const distance = targetPosition - startPosition;

            // If already at target, exit early
            if (Math.abs(distance) < 10) {
                this.isScrolling = false;
                this.removeLoadingStates();
                return;
            }

            let startTime = null;

            function animation(currentTime) {
                if (startTime === null) startTime = currentTime;
                const timeElapsed = currentTime - startTime;
                const run = self.easeInOutCubic(timeElapsed, startPosition, distance, duration);

                window.scrollTo(0, run);

                if (timeElapsed < duration) {
                    requestAnimationFrame(animation);
                } else {
                    // Animation complete
                    window.scrollTo(0, targetPosition);
                    self.isScrolling = false;
                    self.removeLoadingStates();
                    self.updateButtonVisibility();
                }
            }

            requestAnimationFrame(animation);
        },

        /**
         * Easing function for smooth animation
         */
        easeInOutCubic: function (t, b, c, d) {
            t /= d / 2;
            if (t < 1) return c / 2 * t * t * t + b;
            t -= 2;
            return c / 2 * (t * t * t + 2) + b;
        },

        /**
         * Throttled scroll handler for performance
         */
        throttledScrollHandler: function () {
            const self = this;

            if (this.scrollTimeout) {
                clearTimeout(this.scrollTimeout);
            }

            this.scrollTimeout = setTimeout(function () {
                if (!self.isScrolling) {
                    self.updateButtonVisibility();
                }
            }, this.CONFIG.throttleDelay);
        },

        /**
         * Update button visibility based on scroll position and custom sections
         */
        updateButtonVisibility: function () {
            try {
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                const windowHeight = window.innerHeight;
                const documentHeight = document.documentElement.scrollHeight;
                const scrollableHeight = documentHeight - windowHeight;

                // Scroll direction detection
                const scrollDirection = scrollTop > this.lastScrollTop ? 'down' : 'up';
                this.lastScrollTop = scrollTop;

                // Check if page is scrollable
                const isScrollable = documentHeight > windowHeight + 100;

                if (!isScrollable) {
                    this.hideButton(this.scrollToTopBtn);
                    this.hideButton(this.scrollToBottomBtn);
                    return;
                }

                // Cari section dengan ID khusus untuk memunculkan scroll button ke bawah
                const triggerSection = document.getElementById('sbpaparipimunculuntukkebawah');

                // Cari footer element
                const footer = document.querySelector('footer, .footer, .ftco-footer');

                let showDownButton = false;
                let showUpButton = false;

                // Logic untuk menampilkan button berdasarkan section dan footer
                if (triggerSection) {
                    const triggerSectionTop = triggerSection.offsetTop;
                    const triggerSectionHeight = triggerSection.offsetHeight;
                    const triggerSectionBottom = triggerSectionTop + triggerSectionHeight;

                    // Posisi user sudah melewati section trigger
                    const passedTriggerSection = scrollTop >= (triggerSectionTop - windowHeight / 2);

                    if (footer) {
                        const footerTop = footer.offsetTop;
                        const beforeFooter = scrollTop < (footerTop - windowHeight / 3);

                        // Logic baru:
                        // 1. Setelah melewati trigger section = tampilkan button ke bawah
                        // 2. Sampai sebelum footer = tetap tampilkan button ke bawah
                        // 3. Di area footer = tampilkan button ke atas

                        if (passedTriggerSection && beforeFooter) {
                            // Area antara trigger section dan footer - tampilkan button ke bawah
                            showDownButton = true;
                            showUpButton = false;
                        } else if (!beforeFooter) {
                            // Area footer atau dekat footer - tampilkan button ke atas
                            showDownButton = false;
                            showUpButton = true;
                        } else {
                            // Sebelum trigger section - sembunyikan semua
                            showDownButton = false;
                            showUpButton = false;
                        }
                    } else {
                        // Jika tidak ada footer, gunakan logic sederhana
                        if (passedTriggerSection) {
                            const nearBottom = scrollTop >= (scrollableHeight - this.CONFIG.scrollThreshold);

                            if (nearBottom) {
                                showDownButton = false;
                                showUpButton = true;
                            } else {
                                showDownButton = true;
                                showUpButton = false;
                            }
                        }
                    }
                } else {
                    // Fallback ke logic lama jika section tidak ditemukan
                    console.warn('Section dengan ID "sbpaparipimunculuntukkebawah" tidak ditemukan');

                    const isAtTop = scrollTop <= this.CONFIG.scrollThreshold;
                    const isAtBottom = scrollTop >= (scrollableHeight - this.CONFIG.scrollThreshold);

                    if (isAtTop && !isAtBottom) {
                        showDownButton = true;
                        showUpButton = false;
                    } else if (isAtBottom || scrollTop > this.CONFIG.scrollThreshold) {
                        showDownButton = false;
                        showUpButton = true;
                    }
                }

                // Apply visibility changes
                if (showDownButton) {
                    this.showButton(this.scrollToBottomBtn);
                    this.hideButton(this.scrollToTopBtn);
                } else if (showUpButton) {
                    this.showButton(this.scrollToTopBtn);
                    this.hideButton(this.scrollToBottomBtn);
                } else {
                    this.hideButton(this.scrollToTopBtn);
                    this.hideButton(this.scrollToBottomBtn);
                }

            } catch (error) {
                console.error('Error updating Paparipi button visibility:', error);
            }
        },

        /**
         * Show button with animation
         */
        showButton: function (button) {
            const self = this;

            if (!button || button.classList.contains('paparipi-show')) return;

            button.classList.remove('paparipi-hide');
            button.classList.add('paparipi-show');
            button.style.display = 'flex';

            // Add pulse effect after delay
            setTimeout(function () {
                if (button.classList.contains('paparipi-show') && !self.isScrolling) {
                    button.classList.add('paparipi-pulse');
                }
            }, this.CONFIG.pulseDelay);
        },

        /**
         * Hide button with animation
         */
        hideButton: function (button) {
            const self = this;

            if (!button || !button.classList.contains('paparipi-show')) return;

            button.classList.remove('paparipi-show', 'paparipi-pulse');
            button.classList.add('paparipi-hide');

            setTimeout(function () {
                if (button.classList.contains('paparipi-hide')) {
                    button.style.display = 'none';
                    button.classList.remove('paparipi-hide');
                }
            }, this.CONFIG.showDelay);
        },

        /**
         * Add loading state to button
         */
        addLoadingState: function (button) {
            if (button) {
                button.classList.add('paparipi-loading');
            }
        },

        /**
         * Remove loading state from all buttons
         */
        removeLoadingStates: function () {
            if (this.scrollToTopBtn) this.scrollToTopBtn.classList.remove('paparipi-loading');
            if (this.scrollToBottomBtn) this.scrollToBottomBtn.classList.remove('paparipi-loading');
        },

        /**
         * Remove pulse effect from button
         */
        removePulseEffect: function (button) {
            if (button) {
                button.classList.remove('paparipi-pulse');
            }
        },

        /**
         * Handle keyboard navigation
         */
        handleKeyboardNavigation: function (e) {
            // Ctrl + Home - scroll to top
            if (e.ctrlKey && e.key === 'Home') {
                e.preventDefault();
                this.smoothScrollTo('top');
            }
            // Ctrl + End - scroll to bottom
            else if (e.ctrlKey && e.key === 'End') {
                e.preventDefault();
                this.smoothScrollTo('bottom');
            }
            // Escape - remove focus from buttons
            else if (e.key === 'Escape') {
                if (document.activeElement === this.scrollToTopBtn || document.activeElement === this.scrollToBottomBtn) {
                    document.activeElement.blur();
                }
            }
        },

        /**
         * Handle button focus for accessibility
         */
        handleButtonFocus: function (e) {
            e.target.classList.add('paparipi-glow');

            // Remove glow on blur
            const removeGlow = function () {
                e.target.classList.remove('paparipi-glow');
                e.target.removeEventListener('blur', removeGlow);
            };

            e.target.addEventListener('blur', removeGlow);
        },

        /**
         * Setup touch events for mobile devices
         */
        setupTouchEvents: function () {
            const self = this;
            let touchStartY = 0;
            let touchEndY = 0;

            document.addEventListener('touchstart', function (e) {
                touchStartY = e.changedTouches[0].screenY;
            }, { passive: true });

            document.addEventListener('touchend', function (e) {
                touchEndY = e.changedTouches[0].screenY;
                handleSwipeGesture();
            }, { passive: true });

            function handleSwipeGesture() {
                const swipeThreshold = 50;
                const swipeDistance = touchStartY - touchEndY;

                // Swipe up - scroll to top
                if (swipeDistance > swipeThreshold && self.scrollToTopBtn.classList.contains('paparipi-show')) {
                    self.smoothScrollTo('top');
                }
                // Swipe down - scroll to bottom
                else if (swipeDistance < -swipeThreshold && self.scrollToBottomBtn.classList.contains('paparipi-show')) {
                    self.smoothScrollTo('bottom');
                }
            }
        },

        /**
         * Debounce function for performance optimization
         */
        debounce: function (func, wait, immediate) {
            let timeout;
            return function executedFunction() {
                const context = this;
                const args = arguments;
                const later = function () {
                    timeout = null;
                    if (!immediate) func.apply(context, args);
                };
                const callNow = immediate && !timeout;
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
                if (callNow) func.apply(context, args);
            };
        },

        /**
         * Track events for analytics (optional)
         */
        trackEvent: function (action) {
            try {
                // Google Analytics
                if (typeof gtag !== 'undefined') {
                    gtag('event', action, {
                        event_category: 'paparipi_navigation',
                        event_label: 'scroll_button'
                    });
                }

                // Facebook Pixel
                if (typeof fbq !== 'undefined') {
                    fbq('track', 'ViewContent', {
                        content_name: action
                    });
                }

            } catch (error) {
                // Fail silently for analytics
                console.debug('Paparipi analytics tracking error:', error);
            }
        }
    };

    /**
     * Public API untuk external access dengan namespace
     */
    window.PapapiScrollButtons = {
        scrollTo: function (direction, duration) {
            if (direction === 'top' || direction === 'bottom') {
                PAPARIPI_SCROLL.smoothScrollTo(direction, duration);
            }
        },

        show: function () {
            PAPARIPI_SCROLL.updateButtonVisibility();
        },

        hide: function () {
            PAPARIPI_SCROLL.hideButton(PAPARIPI_SCROLL.scrollToTopBtn);
            PAPARIPI_SCROLL.hideButton(PAPARIPI_SCROLL.scrollToBottomBtn);
        },

        isScrolling: function () {
            return PAPARIPI_SCROLL.isScrolling;
        }
    };

    // Initialize when script loads
    PAPARIPI_SCROLL.init();

})();