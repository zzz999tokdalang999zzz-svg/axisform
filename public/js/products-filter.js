// AJAX Products Filter - No Page Reload
(function() {
    'use strict';
    
    let isLoading = false;
    let currentRequest = null;
    
    // Get filter form and products grid
    const filterForm = document.getElementById('filterForm');
    const productsGrid = document.querySelector('.products-grid');
    const paginationWrapper = document.querySelector('.pagination-wrapper');
    const resultsInfo = document.querySelector('.results-info');
    
    // Initialize AJAX filtering
    function initAjaxFilter() {
        if (!filterForm) return;
        
        // Prevent default form submission
        filterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            applyFilters();
        });
        
        // Handle browser back/forward buttons
        window.addEventListener('popstate', function(e) {
            if (e.state && e.state.filters) {
                loadProducts(e.state.url, false);
            }
        });
        
        // Initial state
        const initialUrl = window.location.href;
        history.replaceState({ filters: getFormData(), url: initialUrl }, '', initialUrl);
    }
    
    // Apply filters with AJAX
    function applyFilters() {
        if (isLoading) return;
        
        const formData = getFormData();
        const queryString = new URLSearchParams(formData).toString();
        const url = `${filterForm.action}?${queryString}`;
        
        loadProducts(url, true);
    }
    
    // Get form data as object
    function getFormData() {
        const formData = new FormData(filterForm);
        const data = {};
        
        for (let [key, value] of formData.entries()) {
            if (key.endsWith('[]')) {
                // Handle array inputs (like brand[])
                const arrayKey = key.slice(0, -2);
                if (!data[arrayKey]) {
                    data[arrayKey] = [];
                }
                data[arrayKey].push(value);
            } else {
                data[key] = value;
            }
        }
        
        return data;
    }
    
    // Load products via AJAX
    function loadProducts(url, updateHistory = true) {
        if (isLoading) {
            // Cancel previous request
            if (currentRequest) {
                currentRequest.abort();
            }
        }
        
        isLoading = true;
        showLoadingState();
        
        // Create XMLHttpRequest
        currentRequest = new XMLHttpRequest();
        currentRequest.open('GET', url, true);
        currentRequest.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        
        currentRequest.onload = function() {
            if (currentRequest.status >= 200 && currentRequest.status < 400) {
                const response = currentRequest.responseText;
                updateProducts(response);
                
                // Update URL without reload
                if (updateHistory) {
                    const formData = getFormData();
                    history.pushState({ filters: formData, url: url }, '', url);
                }
                
                // Scroll to top of products
                window.scrollTo({
                    top: document.querySelector('.products-page').offsetTop - 100,
                    behavior: 'smooth'
                });
            } else {
                showError('Không thể tải sản phẩm. Vui lòng thử lại!');
            }
            
            isLoading = false;
            hideLoadingState();
            currentRequest = null;
        };
        
        currentRequest.onerror = function() {
            showError('Lỗi kết nối. Vui lòng kiểm tra mạng và thử lại!');
            isLoading = false;
            hideLoadingState();
            currentRequest = null;
        };
        
        currentRequest.send();
    }
    
    // Update products grid with new HTML
    function updateProducts(html) {
        // Parse HTML response
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        
        // Get new products grid
        const newProductsGrid = doc.querySelector('.products-grid');
        const newPagination = doc.querySelector('.pagination-wrapper');
        const newResultsInfo = doc.querySelector('.results-info');
        
        // Update with fade animation
        if (productsGrid && newProductsGrid) {
            productsGrid.style.opacity = '0';
            setTimeout(() => {
                productsGrid.innerHTML = newProductsGrid.innerHTML;
                productsGrid.style.opacity = '1';
            }, 200);
        }
        
        if (paginationWrapper && newPagination) {
            paginationWrapper.innerHTML = newPagination.innerHTML;
            attachPaginationListeners();
        }
        
        if (resultsInfo && newResultsInfo) {
            resultsInfo.innerHTML = newResultsInfo.innerHTML;
        }
    }
    
    // Show loading state
    function showLoadingState() {
        if (productsGrid) {
            productsGrid.classList.add('loading');
            productsGrid.style.opacity = '0.5';
            productsGrid.style.pointerEvents = 'none';
        }
        
        // Show loading spinner overlay
        const loadingOverlay = document.createElement('div');
        loadingOverlay.className = 'products-loading-overlay';
        loadingOverlay.innerHTML = `
            <div class="loading-spinner">
                <svg width="50" height="50" viewBox="0 0 50 50">
                    <circle cx="25" cy="25" r="20" fill="none" stroke="#ff6b6b" stroke-width="4" stroke-dasharray="31.4 31.4" transform="rotate(-90 25 25)">
                        <animateTransform attributeName="transform" type="rotate" from="0 25 25" to="360 25 25" dur="1s" repeatCount="indefinite"/>
                    </circle>
                </svg>
                <p>Đang tải sản phẩm...</p>
            </div>
        `;
        document.querySelector('.products-main').appendChild(loadingOverlay);
    }
    
    // Hide loading state
    function hideLoadingState() {
        if (productsGrid) {
            productsGrid.classList.remove('loading');
            productsGrid.style.opacity = '1';
            productsGrid.style.pointerEvents = 'auto';
        }
        
        const loadingOverlay = document.querySelector('.products-loading-overlay');
        if (loadingOverlay) {
            loadingOverlay.remove();
        }
    }
    
    // Show error message
    function showError(message) {
        const errorDiv = document.createElement('div');
        errorDiv.className = 'filter-error-message';
        errorDiv.innerHTML = `
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <span>${message}</span>
        `;
        
        document.querySelector('.products-main').insertBefore(errorDiv, productsGrid);
        
        setTimeout(() => {
            errorDiv.remove();
        }, 5000);
    }
    
    // Attach listeners to pagination links
    function attachPaginationListeners() {
        const paginationLinks = document.querySelectorAll('.pagination a');
        paginationLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const url = this.getAttribute('href');
                if (url) {
                    loadProducts(url, true);
                }
            });
        });
    }
    
    // Public functions for inline event handlers
    window.submitFiltersAjax = function() {
        applyFilters();
    };
    
    window.changeSortAjax = function() {
        const sortValue = document.getElementById('sortSelect').value;
        document.getElementById('sortInput').value = sortValue;
        applyFilters();
    };
    
    window.applyPriceFilterAjax = function() {
        const minPrice = document.getElementById('minPrice').value;
        const maxPrice = document.getElementById('maxPrice').value;
        
        if (minPrice && maxPrice && parseInt(minPrice) > parseInt(maxPrice)) {
            alert('Giá tối thiểu phải nhỏ hơn giá tối đa!');
            return;
        }
        
        applyFilters();
    };
    
    window.setQuickPriceAjax = function(min, max) {
        document.getElementById('minPrice').value = min;
        document.getElementById('maxPrice').value = max;
        applyFilters();
    };
    
    window.clearFiltersAjax = function() {
        filterForm.reset();
        document.getElementById('sortInput').value = 'latest';
        applyFilters();
    };
    
    // Initialize when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        initAjaxFilter();
        attachPaginationListeners();
        
        // Enter key to apply price filter
        const priceInputs = document.querySelectorAll('.price-input');
        priceInputs.forEach(input => {
            input.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    window.applyPriceFilterAjax();
                }
            });
        });
    });
})();
