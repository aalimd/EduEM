/**
 * Standardized Course Navigation System
 * Provides consistent Next/Previous slide navigation and keyboard support
 * 
 * Usage:
 * 1. Include this file: <script src="../../assets/course_navigation.js"></script>
 * 2. Initialize: CourseNavigation.init(totalSlides, options)
 * 
 * Example:
 * <script>
 *     CourseNavigation.init(24, {
 *         enableKeyboard: true,
 *         enableProgressBar: true
 *     });
 * </script>
 */

(function() {
    'use strict';

    /**
     * Course Navigation Module
     * Provides standardized navigation functions for course slides
     */
    window.CourseNavigation = {
        currentSlide: 1,
        totalSlides: 0,
        initialized: false,
        options: {
            enableKeyboard: true,
            enableProgressBar: true,
            slideSelector: '.slide',
            progressBarSelector: '.progress-fill'
        },

        /**
         * Initialize the navigation system
         * @param {number} totalSlides - Total number of slides in the course
         * @param {object} options - Configuration options
         */
        init: function(totalSlides, options) {
            if (this.initialized) {
                console.warn('CourseNavigation already initialized');
                return;
            }

            this.totalSlides = totalSlides || this.countSlides();
            this.options = Object.assign({}, this.options, options || {});
            
            // Set initial slide
            this.currentSlide = 1;
            
            // Initialize if not already set by course
            if (typeof window.currentSlide === 'undefined') {
                window.currentSlide = 1;
            } else {
                this.currentSlide = window.currentSlide;
            }

            // Set up keyboard navigation if enabled
            if (this.options.enableKeyboard) {
                this.setupKeyboardNavigation();
            }

            // Initialize progress bar if enabled
            if (this.options.enableProgressBar) {
                this.updateProgress();
            }

            // Show first slide on load
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', () => {
                    this.showSlide(1);
                });
            } else {
                this.showSlide(1);
            }

            this.initialized = true;
            console.log('CourseNavigation initialized:', {
                totalSlides: this.totalSlides,
                currentSlide: this.currentSlide
            });
        },

        /**
         * Count slides automatically if not provided
         */
        countSlides: function() {
            const slides = document.querySelectorAll(this.options.slideSelector);
            return slides.length || 1;
        },

        /**
         * Show a specific slide
         * @param {number} slideNumber - Slide number to show (1-based)
         */
        showSlide: function(slideNumber) {
            // Validate slide number
            if (slideNumber < 1 || slideNumber > this.totalSlides) {
                console.warn('Invalid slide number:', slideNumber);
                return;
            }

            try {
                // Hide all slides
                const slides = document.querySelectorAll(this.options.slideSelector);
                slides.forEach(slide => slide.classList.remove('active'));

                // Show target slide
                const targetSlide = document.getElementById(`slide${slideNumber}`);
                if (targetSlide) {
                    targetSlide.classList.add('active');
                    this.currentSlide = slideNumber;
                    
                    // Update global variable if it exists
                    if (typeof window.currentSlide !== 'undefined') {
                        window.currentSlide = slideNumber;
                    }

                    // Update progress bar
                    if (this.options.enableProgressBar) {
                        this.updateProgress();
                    }

                    // Scroll to top
                    window.scrollTo({ top: 0, behavior: 'smooth' });

                    // Dispatch custom event
                    window.dispatchEvent(new CustomEvent('slideChanged', {
                        detail: { slideNumber: slideNumber, totalSlides: this.totalSlides }
                    }));
                } else {
                    console.error('Slide not found: slide' + slideNumber);
                }
            } catch (error) {
                console.error('Error showing slide:', error);
                alert('Navigation error. Please refresh the page.');
            }
        },

        /**
         * Navigate to next slide
         */
        nextSlide: function() {
            if (this.currentSlide < this.totalSlides) {
                this.showSlide(this.currentSlide + 1);
            } else {
                // Already on last slide
                console.log('Already on last slide');
            }
        },

        /**
         * Navigate to previous slide
         */
        prevSlide: function() {
            if (this.currentSlide > 1) {
                this.showSlide(this.currentSlide - 1);
            } else {
                // Already on first slide
                console.log('Already on first slide');
            }
        },

        /**
         * Update progress bar
         */
        updateProgress: function() {
            const progressBar = document.querySelector(this.options.progressBarSelector);
            if (progressBar && this.totalSlides > 0) {
                const percentage = ((this.currentSlide - 1) / (this.totalSlides - 1)) * 100;
                progressBar.style.width = `${Math.min(100, Math.max(0, percentage))}%`;
            }
        },

        /**
         * Set up keyboard navigation
         */
        setupKeyboardNavigation: function() {
            // Remove existing listener if any
            if (this.keyboardHandler) {
                document.removeEventListener('keydown', this.keyboardHandler);
            }

            // Create handler function
            this.keyboardHandler = (e) => {
                // Don't interfere with input fields or textareas
                if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA' || e.target.isContentEditable) {
                    return;
                }

                // Arrow keys for navigation
                switch (e.key) {
                    case 'ArrowRight':
                    case 'ArrowDown':
                        e.preventDefault();
                        this.nextSlide();
                        break;
                    case 'ArrowLeft':
                    case 'ArrowUp':
                        e.preventDefault();
                        this.prevSlide();
                        break;
                    case 'Home':
                        e.preventDefault();
                        this.showSlide(1);
                        break;
                    case 'End':
                        e.preventDefault();
                        this.showSlide(this.totalSlides);
                        break;
                }
            };

            // Add event listener
            document.addEventListener('keydown', this.keyboardHandler);
        },

        /**
         * Clean up navigation system
         */
        destroy: function() {
            if (this.keyboardHandler) {
                document.removeEventListener('keydown', this.keyboardHandler);
                this.keyboardHandler = null;
            }
            this.initialized = false;
        }
    };

    // Expose global navigation functions for backward compatibility
    window.nextSlide = function() {
        if (window.CourseNavigation.initialized) {
            window.CourseNavigation.nextSlide();
        } else if (typeof window.currentSlide !== 'undefined' && typeof window.totalSlides !== 'undefined') {
            // Fallback for courses that haven't migrated yet
            if (window.currentSlide < window.totalSlides) {
                const slideNumber = window.currentSlide + 1;
                const slides = document.querySelectorAll('.slide');
                slides.forEach(slide => slide.classList.remove('active'));
                const targetSlide = document.getElementById(`slide${slideNumber}`);
                if (targetSlide) {
                    targetSlide.classList.add('active');
                    window.currentSlide = slideNumber;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            }
        }
    };

    window.prevSlide = function() {
        if (window.CourseNavigation.initialized) {
            window.CourseNavigation.prevSlide();
        } else if (typeof window.currentSlide !== 'undefined' && typeof window.totalSlides !== 'undefined') {
            // Fallback for courses that haven't migrated yet
            if (window.currentSlide > 1) {
                const slideNumber = window.currentSlide - 1;
                const slides = document.querySelectorAll('.slide');
                slides.forEach(slide => slide.classList.remove('active'));
                const targetSlide = document.getElementById(`slide${slideNumber}`);
                if (targetSlide) {
                    targetSlide.classList.add('active');
                    window.currentSlide = slideNumber;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            }
        }
    };

    window.showSlide = function(slideNumber) {
        if (window.CourseNavigation.initialized) {
            window.CourseNavigation.showSlide(slideNumber);
        } else {
            // Fallback for courses that haven't migrated yet
            const slides = document.querySelectorAll('.slide');
            slides.forEach(slide => slide.classList.remove('active'));
            const targetSlide = document.getElementById(`slide${slideNumber}`);
            if (targetSlide) {
                targetSlide.classList.add('active');
                if (typeof window.currentSlide !== 'undefined') {
                    window.currentSlide = slideNumber;
                }
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }
    };

    console.log('CourseNavigation module loaded');
})();

