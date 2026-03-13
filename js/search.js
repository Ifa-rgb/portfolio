/**
 * Advanced Search & Filter System
 * IFA Sanbato Portfolio
 */

class AdvancedSearch {
    constructor() {
        this.searchInput = document.getElementById('searchInput');
        this.filterButtons = document.querySelectorAll('.filter-btn');
        this.sortSelect = document.getElementById('sortSelect');
        this.resultsContainer = document.getElementById('resultsContainer');
        this.loadingIndicator = document.getElementById('loadingIndicator');
        
        this.currentFilters = {
            query: '',
            category: 'all',
            sort: 'newest'
        };
        
        this.init();
    }
    
    init() {
        // Search input with debounce
        if (this.searchInput) {
            this.searchInput.addEventListener('input', this.debounce((e) => {
                this.currentFilters.query = e.target.value;
                this.performSearch();
            }, 300));
        }
        
        // Filter buttons
        this.filterButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                this.setActiveFilter(btn);
                this.currentFilters.category = btn.dataset.filter;
                this.performSearch();
            });
        });
        
        // Sort dropdown
        if (this.sortSelect) {
            this.sortSelect.addEventListener('change', (e) => {
                this.currentFilters.sort = e.target.value;
                this.performSearch();
            });
        }
        
        // Initialize with default search
        this.performSearch();
    }
    
    setActiveFilter(activeBtn) {
        this.filterButtons.forEach(btn => btn.classList.remove('active'));
        activeBtn.classList.add('active');
    }
    
    async performSearch() {
        this.showLoading(true);
        
        try {
            const response = await fetch('php/search.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(this.currentFilters)
            });
            
            const data = await response.json();
            
            if (data.success) {
                this.displayResults(data.results);
                this.updateResultsCount(data.total);
            } else {
                this.displayError(data.message);
            }
        } catch (error) {
            console.error('Search error:', error);
            this.displayError('Search failed. Please try again.');
        } finally {
            this.showLoading(false);
        }
    }
    
    displayResults(results) {
        if (!this.resultsContainer) return;
        
        if (results.length === 0) {
            this.resultsContainer.innerHTML = `
                <div class="no-results">
                    <i class="fas fa-search"></i>
                    <h3>No results found</h3>
                    <p>Try adjusting your search terms or filters</p>
                </div>
            `;
            return;
        }
        
        const html = results.map(item => this.createResultCard(item)).join('');
        this.resultsContainer.innerHTML = html;
        
        // Animate results
        this.animateResults();
    }
    
    createResultCard(item) {
        const type = item.type || 'project';
        const date = new Date(item.created_at).toLocaleDateString();
        
        return `
            <div class="result-card" data-aos="fade-up">
                <div class="result-image">
                    <img src="images/${item.image}" alt="${item.title}" loading="lazy">
                    <div class="result-type">${type}</div>
                </div>
                <div class="result-content">
                    <h3><a href="${this.getItemUrl(item, type)}">${item.title}</a></h3>
                    <p>${this.truncateText(item.description || item.excerpt, 120)}</p>
                    <div class="result-meta">
                        <span class="result-date">
                            <i class="far fa-calendar"></i> ${date}
                        </span>
                        ${item.technologies ? `
                            <div class="result-tech">
                                ${item.technologies.split(',').slice(0, 3).map(tech => 
                                    `<span class="tech-tag">${tech.trim()}</span>`
                                ).join('')}
                            </div>
                        ` : ''}
                    </div>
                </div>
            </div>
        `;
    }
    
    getItemUrl(item, type) {
        switch(type) {
            case 'blog':
                return `blog_single.php?slug=${item.slug}`;
            case 'project':
                return `#project-${item.id}`;
            default:
                return '#';
        }
    }
    
    truncateText(text, length) {
        if (!text || text.length <= length) return text;
        return text.substring(0, length).trim() + '...';
    }
    
    updateResultsCount(total) {
        const countElement = document.getElementById('resultsCount');
        if (countElement) {
            countElement.textContent = `${total} result${total !== 1 ? 's' : ''} found`;
        }
    }
    
    showLoading(show) {
        if (this.loadingIndicator) {
            this.loadingIndicator.style.display = show ? 'block' : 'none';
        }
        
        if (this.resultsContainer) {
            this.resultsContainer.style.opacity = show ? '0.5' : '1';
        }
    }
    
    displayError(message) {
        if (this.resultsContainer) {
            this.resultsContainer.innerHTML = `
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle"></i>
                    <p>${message}</p>
                </div>
            `;
        }
    }
    
    animateResults() {
        const cards = document.querySelectorAll('.result-card');
        cards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
        });
    }
    
    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new AdvancedSearch();
});

// Export for use in other modules
if (typeof module !== 'undefined' && module.exports) {
    module.exports = AdvancedSearch;
}