/**
 * Advanced Search
 * Real-time search with filters and autocomplete
 */

class AdvancedSearch {
    constructor(options = {}) {
        this.options = {
            searchInput: options.searchInput || '#global-search',
            resultsContainer: options.resultsContainer || '#search-results',
            autocompleteContainer: options.autocompleteContainer || '#search-autocomplete',
            filtersContainer: options.filtersContainer || '#search-filters',
            minChars: options.minChars || 2,
            debounceDelay: options.debounceDelay || 300,
            ...options
        };

        this.searchInput = document.querySelector(this.options.searchInput);
        this.debounceTimer = null;
        this.currentQuery = '';
        this.basePath = this.getBasePath();

        if (this.searchInput) {
            this.init();
        }
    }

    /**
     * Initialize search
     */
    init() {
        this.attachListeners();
        this.loadCategories();
    }

    /**
     * Attach event listeners
     */
    attachListeners() {
        // Search input
        this.searchInput.addEventListener('input', (e) => {
            this.handleInput(e.target.value);
        });

        // Focus - show autocomplete
        this.searchInput.addEventListener('focus', () => {
            if (this.currentQuery.length >= this.options.minChars) {
                this.showAutocomplete();
            }
        });

        // Blur - hide autocomplete (with delay for click)
        this.searchInput.addEventListener('blur', () => {
            setTimeout(() => this.hideAutocomplete(), 200);
        });

        // Enter key - perform search
        this.searchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.performSearch(this.searchInput.value);
            }
        });

        // Click outside to close
        document.addEventListener('click', (e) => {
            if (!this.searchInput.contains(e.target)) {
                this.hideAutocomplete();
            }
        });
    }

    /**
     * Handle input with debounce
     */
    handleInput(value) {
        this.currentQuery = value;

        clearTimeout(this.debounceTimer);

        if (value.length < this.options.minChars) {
            this.hideAutocomplete();
            return;
        }

        this.debounceTimer = setTimeout(() => {
            this.getAutocomplete(value);
        }, this.options.debounceDelay);
    }

    /**
     * Get autocomplete suggestions
     */
    async getAutocomplete(query) {
        try {
            const response = await fetch(`${this.basePath}api/search.php?action=autocomplete&q=${encodeURIComponent(query)}`);
            const data = await response.json();

            if (data.success && data.suggestions.length > 0) {
                this.showAutocompleteSuggestions(data.suggestions);
            } else {
                this.hideAutocomplete();
            }
        } catch (error) {
            console.error('Autocomplete error:', error);
        }
    }

    /**
     * Show autocomplete suggestions
     */
    showAutocompleteSuggestions(suggestions) {
        let container = document.querySelector(this.options.autocompleteContainer);

        if (!container) {
            container = document.createElement('div');
            container.id = this.options.autocompleteContainer.replace('#', '');
            container.className = 'absolute top-full left-0 right-0 bg-white border border-gray-300 rounded-lg shadow-lg mt-1 z-50 max-h-60 overflow-y-auto';
            this.searchInput.parentElement.style.position = 'relative';
            this.searchInput.parentElement.appendChild(container);
        }

        container.innerHTML = suggestions.map(suggestion => `
            <div class="px-4 py-2 hover:bg-gray-100 cursor-pointer autocomplete-item" data-value="${this.escapeHtml(String(suggestion))}">
                <i class="fas fa-search text-gray-400 mr-2"></i>
                ${this.highlightMatch(String(suggestion), String(this.currentQuery))}
            </div>
        `).join('');

        // Add click listeners
        container.querySelectorAll('.autocomplete-item').forEach(item => {
            item.addEventListener('click', () => {
                this.searchInput.value = item.dataset.value;
                this.performSearch(item.dataset.value);
                this.hideAutocomplete();
            });
        });

        container.style.display = 'block';
    }

    /**
     * Highlight matching text
     */
    highlightMatch(text, query) {
        text = String(text ?? '');
        query = String(query ?? '');
        if (!query) return this.escapeHtml(text);

        const safeQuery = this.escapeRegExp(query);
        let regex;
        try {
            regex = new RegExp(safeQuery, 'gi');
        } catch (_) {
            return this.escapeHtml(text);
        }

        let out = '';
        let lastIndex = 0;
        text.replace(regex, (match, offset) => {
            out += this.escapeHtml(text.slice(lastIndex, offset));
            out += '<strong>' + this.escapeHtml(match) + '</strong>';
            lastIndex = offset + match.length;
            return match;
        });
        out += this.escapeHtml(text.slice(lastIndex));
        return out;
    }

    escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, (ch) => {
            switch (ch) {
                case '&': return '&amp;';
                case '<': return '&lt;';
                case '>': return '&gt;';
                case '"': return '&quot;';
                case "'": return '&#39;';
                default: return ch;
            }
        });
    }

    escapeRegExp(value) {
        return String(value ?? '').replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }

    sanitizeUrl(url, fallback) {
        url = String(url ?? '').trim();
        if (!url) return fallback;
        if (/^(javascript|data):/i.test(url)) return fallback;
        return url;
    }

    /**
     * Hide autocomplete
     */
    hideAutocomplete() {
        const container = document.querySelector(this.options.autocompleteContainer);
        if (container) {
            container.style.display = 'none';
        }
    }

    /**
     * Show autocomplete
     */
    showAutocomplete() {
        const container = document.querySelector(this.options.autocompleteContainer);
        if (container && container.children.length > 0) {
            container.style.display = 'block';
        }
    }

    /**
     * Perform search
     */
    async performSearch(query, filters = {}) {
        this.hideAutocomplete();

        // Build query string
        const params = new URLSearchParams({
            action: 'search',
            q: query
        });

        if (filters.category) params.append('category', filters.category);
        if (filters.difficulty) params.append('difficulty', filters.difficulty);

        try {
            const response = await fetch(`${this.basePath}api/search.php?${params}`);
            const data = await response.json();

            if (data.success) {
                this.displayResults(data.results, query);
            } else {
                this.displayError('Search failed. Please try again.');
            }
        } catch (error) {
            console.error('Search error:', error);
            this.displayError('An error occurred while searching.');
        }
    }

    /**
     * Display search results
     */
    displayResults(results, query) {
        const container = document.querySelector(this.options.resultsContainer);
        if (!container) return;

        const safeQuery = this.escapeHtml(query);

        if (results.length === 0) {
            container.innerHTML = `
                <div class="text-center py-12">
                    <i class="fas fa-search text-gray-300 text-5xl mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">No results found</h3>
                    <p class="text-gray-500">Try different keywords or filters</p>
                </div>
            `;
            return;
        }

        container.innerHTML = `
            <div class="mb-4">
                <p class="text-gray-600">Found <strong>${results.length}</strong> courses for "<strong>${safeQuery}</strong>"</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                ${results.map(course => this.renderCourseCard(course)).join('')}
            </div>
        `;
    }

    /**
     * Render course card
     */
    renderCourseCard(course) {
        const fallbackThumb = `${this.basePath}assets/images/default-course.jpg`;
        const thumbnail = this.sanitizeUrl(course.thumbnail || fallbackThumb, fallbackThumb);
        const instructor = `${course.first_name || ''} ${course.last_name || ''}`.trim() || 'Unknown';
        const courseId = Number.isFinite(Number(course.id)) ? parseInt(course.id, 10) : 0;
        // Clean URL (rewritten to .php by .htaccess). Keep query string for the course id.
        const courseUrl = `${this.basePath}student/view_course?id=${courseId}`;

        return `
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                <img data-src="${this.escapeHtml(thumbnail)}" alt="${this.escapeHtml(course.title || '')}" class="w-full h-48 object-cover lazy">
                <div class="p-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-semibold text-blue-600 uppercase">${this.escapeHtml(course.category || 'General')}</span>
                        <span class="text-xs text-gray-500">${this.escapeHtml(course.difficulty_level || 'All Levels')}</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2">${this.escapeHtml(course.title || '')}</h3>
                    <p class="text-sm text-gray-600 mb-4 line-clamp-2">${this.escapeHtml(course.description || '')}</p>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-user mr-1"></i>
                            ${this.escapeHtml(instructor)}
                        </div>
                        <div class="flex items-center text-sm text-gray-500">
                            <i class="fas fa-users mr-1"></i>
                            ${Number.isFinite(Number(course.enrollment_count)) ? parseInt(course.enrollment_count, 10) : 0}
                        </div>
                    </div>
                    <a href="${this.escapeHtml(courseUrl)}" 
                       class="mt-4 block w-full text-center bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition-colors">
                        View Course
                    </a>
                </div>
            </div>
        `;
    }

    /**
     * Display error
     */
    displayError(message) {
        const container = document.querySelector(this.options.resultsContainer);
        if (!container) return;

        container.innerHTML = `
            <div class="text-center py-12">
                <i class="fas fa-exclamation-circle text-red-500 text-5xl mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">Error</h3>
                <p class="text-gray-500">${this.escapeHtml(message)}</p>
            </div>
        `;
    }

    /**
     * Load categories for filters
     */
    async loadCategories() {
        try {
            const response = await fetch(`${this.basePath}api/search.php?action=categories`);
            const data = await response.json();

            if (data.success && data.categories.length > 0) {
                this.renderFilters(data.categories);
            }
        } catch (error) {
            console.error('Categories error:', error);
        }
    }

    /**
     * Render filter options
     */
    renderFilters(categories) {
        const container = document.querySelector(this.options.filtersContainer);
        if (!container) return;

        container.innerHTML = `
            <div class="flex gap-4 mb-6">
                <select id="category-filter" class="px-4 py-2 border border-gray-300 rounded-lg">
                    <option value="">All Categories</option>
                    ${categories.map(cat => {
                        const value = cat && typeof cat === 'object' ? String(cat.id ?? '') : String(cat);
                        const label = cat && typeof cat === 'object' ? String(cat.name ?? '') : String(cat);
                        return `<option value="${this.escapeHtml(value)}">${this.escapeHtml(label)}</option>`;
                    }).join('')}
                </select>
                <select id="difficulty-filter" class="px-4 py-2 border border-gray-300 rounded-lg">
                    <option value="">All Levels</option>
                    <option value="Beginner">Beginner</option>
                    <option value="Intermediate">Intermediate</option>
                    <option value="Advanced">Advanced</option>
                </select>
            </div>
        `;

        // Add change listeners
        container.querySelectorAll('select').forEach(select => {
            select.addEventListener('change', () => {
                const filters = {
                    category: document.getElementById('category-filter').value,
                    difficulty: document.getElementById('difficulty-filter').value
                };
                this.performSearch(this.searchInput.value, filters);
            });
        });
    }

    getBasePath() {
        const metaBase = document.querySelector('meta[name="base-path"]');
        const raw = metaBase ? (metaBase.getAttribute('content') || '/') : '/';
        return raw.endsWith('/') ? raw : (raw + '/');
    }
}

// Auto-initialize if search input exists
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.querySelector('#global-search');
    if (searchInput) {
        window.advancedSearch = new AdvancedSearch();
    }
});

// Export
if (typeof module !== 'undefined' && module.exports) {
    module.exports = AdvancedSearch;
}
