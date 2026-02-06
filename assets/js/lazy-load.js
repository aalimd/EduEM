/**
 * Lazy Loading Utility
 * Efficiently loads images and videos when they enter the viewport
 * Uses IntersectionObserver API for optimal performance
 */

class LazyLoader {
    constructor(options = {}) {
        this.options = {
            rootMargin: options.rootMargin || '50px',
            threshold: options.threshold || 0.01,
            loadingClass: options.loadingClass || 'lazy-loading',
            loadedClass: options.loadedClass || 'lazy-loaded',
            errorClass: options.errorClass || 'lazy-error',
            ...options
        };

        this.images = [];
        this.videos = [];
        this.observer = null;

        this.init();
    }

    /**
     * Initialize lazy loader
     */
    init() {
        // Find all lazy-loadable elements
        this.findElements();

        // Set up IntersectionObserver
        if ('IntersectionObserver' in window) {
            this.setupObserver();
            this.observeElements();
        } else {
            // Fallback for older browsers - load everything immediately
            console.warn('IntersectionObserver not supported, loading all media immediately');
            this.loadAllMedia();
        }
    }

    /**
     * Find all elements that should be lazy loaded
     */
    findElements() {
        // Images with data-src attribute
        this.images = Array.from(document.querySelectorAll('img[data-src]'));

        // Videos with data-src attribute
        this.videos = Array.from(document.querySelectorAll('video[data-src]'));

        // Also check for source elements within videos
        const videoSources = Array.from(document.querySelectorAll('video source[data-src]'));
        videoSources.forEach(source => {
            if (source.parentElement && !this.videos.includes(source.parentElement)) {
                this.videos.push(source.parentElement);
            }
        });
    }

    /**
     * Set up IntersectionObserver
     */
    setupObserver() {
        this.observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    this.loadElement(entry.target);
                    this.observer.unobserve(entry.target);
                }
            });
        }, {
            rootMargin: this.options.rootMargin,
            threshold: this.options.threshold
        });
    }

    /**
     * Start observing elements
     */
    observeElements() {
        this.images.forEach(img => this.observer.observe(img));
        this.videos.forEach(video => this.observer.observe(video));
    }

    /**
     * Load a specific element
     */
    loadElement(element) {
        if (element.tagName === 'IMG') {
            this.loadImage(element);
        } else if (element.tagName === 'VIDEO') {
            this.loadVideo(element);
        }
    }

    /**
     * Load an image
     */
    loadImage(img) {
        const src = img.getAttribute('data-src');
        const srcset = img.getAttribute('data-srcset');

        if (!src) return;

        // Add loading class
        img.classList.add(this.options.loadingClass);

        // Create new image to preload
        const tempImg = new Image();

        tempImg.onload = () => {
            // Set actual src
            img.src = src;
            if (srcset) {
                img.srcset = srcset;
            }

            // Remove data attributes
            img.removeAttribute('data-src');
            img.removeAttribute('data-srcset');

            // Update classes
            img.classList.remove(this.options.loadingClass);
            img.classList.add(this.options.loadedClass);

            // Dispatch custom event
            img.dispatchEvent(new CustomEvent('lazyloaded', { detail: { src } }));
        };

        tempImg.onerror = () => {
            img.classList.remove(this.options.loadingClass);
            img.classList.add(this.options.errorClass);

            // Set fallback image if specified
            const fallback = img.getAttribute('data-fallback');
            if (fallback) {
                img.src = fallback;
            }

            console.error('Failed to load image:', src);
        };

        // Start loading
        tempImg.src = src;
        if (srcset) {
            tempImg.srcset = srcset;
        }
    }

    /**
     * Load a video
     */
    loadVideo(video) {
        // Add loading class
        video.classList.add(this.options.loadingClass);

        // Load video source
        const src = video.getAttribute('data-src');
        if (src) {
            video.src = src;
            video.removeAttribute('data-src');
        }

        // Load source elements
        const sources = video.querySelectorAll('source[data-src]');
        sources.forEach(source => {
            const sourceSrc = source.getAttribute('data-src');
            if (sourceSrc) {
                source.src = sourceSrc;
                source.removeAttribute('data-src');
            }
        });

        // Load the video
        video.load();

        // Update classes
        video.classList.remove(this.options.loadingClass);
        video.classList.add(this.options.loadedClass);

        // Dispatch custom event
        video.dispatchEvent(new CustomEvent('lazyloaded'));
    }

    /**
     * Load all media immediately (fallback)
     */
    loadAllMedia() {
        this.images.forEach(img => this.loadImage(img));
        this.videos.forEach(video => this.loadVideo(video));
    }

    /**
     * Manually trigger loading of an element
     */
    load(element) {
        if (this.observer) {
            this.observer.unobserve(element);
        }
        this.loadElement(element);
    }

    /**
     * Refresh - find and observe new elements
     */
    refresh() {
        this.findElements();
        if (this.observer) {
            this.observeElements();
        }
    }

    /**
     * Destroy the lazy loader
     */
    destroy() {
        if (this.observer) {
            this.observer.disconnect();
        }
        this.images = [];
        this.videos = [];
    }
}

// Auto-initialize on page load
let lazyLoader;

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        lazyLoader = new LazyLoader();
        window.lazyLoader = lazyLoader;
    });
} else {
    lazyLoader = new LazyLoader();
    window.lazyLoader = lazyLoader;
}

// Refresh on dynamic content load
document.addEventListener('contentloaded', () => {
    if (window.lazyLoader) {
        window.lazyLoader.refresh();
    }
});

// Export for use in other scripts
if (typeof module !== 'undefined' && module.exports) {
    module.exports = LazyLoader;
}
