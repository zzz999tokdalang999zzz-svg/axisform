// ========================================
// PRODUCT COMPARISON FEATURE
// ========================================

const CompareManager = {
    storageKey: 'productCompare',
    maxProducts: 4,
    
    // Initialize
    init() {
        this.renderFloatButton();
        this.loadCompareState();
        this.attachEventListeners();
    },
    
    // Get compare list from localStorage
    getCompareList() {
        const stored = localStorage.getItem(this.storageKey);
        return stored ? JSON.parse(stored) : [];
    },
    
    // Save compare list to localStorage
    saveCompareList(list) {
        localStorage.setItem(this.storageKey, JSON.stringify(list));
    },
    
    // Add product to compare
    addToCompare(productId) {
        let compareList = this.getCompareList();
        
        // Check if already in list
        if (compareList.includes(productId)) {
            return false;
        }
        
        // Check max limit
        if (compareList.length >= this.maxProducts) {
            if (typeof window.toast !== 'undefined') {
                window.toast.warning(`Chỉ có thể so sánh tối đa ${this.maxProducts} sản phẩm`);
            } else {
                alert(`Chỉ có thể so sánh tối đa ${this.maxProducts} sản phẩm`);
            }
            return false;
        }
        
        compareList.push(productId);
        this.saveCompareList(compareList);
        this.updateUI();
        
        if (typeof window.toast !== 'undefined') {
            window.toast.success('Đã thêm vào danh sách so sánh');
        }
        
        return true;
    },
    
    // Remove product from compare
    removeFromCompare(productId) {
        let compareList = this.getCompareList();
        compareList = compareList.filter(id => id !== productId);
        this.saveCompareList(compareList);
        this.updateUI();
        
        if (typeof window.toast !== 'undefined') {
            window.toast.info('Đã xóa khỏi danh sách so sánh');
        }
    },
    
    // Clear all
    clearCompare() {
        localStorage.removeItem(this.storageKey);
        this.updateUI();
        this.closeComparisonModal();
        
        if (typeof window.toast !== 'undefined') {
            window.toast.success('Đã xóa tất cả sản phẩm so sánh');
        }
    },
    
    // Check if product is in compare list
    isInCompare(productId) {
        return this.getCompareList().includes(productId);
    },
    
    // Render floating button
    renderFloatButton() {
        const existing = document.getElementById('compareFloatBtn');
        if (existing) {
            console.log('Float button already exists in DOM');
            return;
        }
        
        console.log('Creating new float button');
        const btn = document.createElement('button');
        btn.id = 'compareFloatBtn';
        btn.className = 'compare-float-btn';
        btn.style.display = 'none'; // Hidden by default
        btn.innerHTML = `
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
            </svg>
            <span>So sánh</span>
            <span class="compare-count-badge">0</span>
        `;
        btn.onclick = () => this.openComparisonModal();
        document.body.appendChild(btn);
        console.log('Float button created successfully');
    },
    
    // Update UI
    updateUI() {
        const compareList = this.getCompareList();
        const count = compareList.length;
        
        console.log(`Updating UI: ${count} products in compare list`);
        
        // Update float button
        const floatBtn = document.getElementById('compareFloatBtn');
        if (floatBtn) {
            const badge = floatBtn.querySelector('.compare-count-badge') || floatBtn.querySelector('#compareCountBadge');
            if (badge) {
                badge.textContent = count;
            }
            
            if (count > 0) {
                floatBtn.style.display = 'flex'; // Show button
                floatBtn.classList.remove('hidden');
                console.log('Float button shown');
            } else {
                floatBtn.style.display = 'none'; // Hide button
                floatBtn.classList.add('hidden');
                console.log('Float button hidden');
            }
        } else {
            console.error('Float button not found in DOM');
        }
        
        // Update checkboxes on page
        document.querySelectorAll('.compare-checkbox-input').forEach(checkbox => {
            const productId = parseInt(checkbox.dataset.productId);
            checkbox.checked = this.isInCompare(productId);
            
            const wrapper = checkbox.closest('.compare-checkbox');
            if (checkbox.checked) {
                wrapper.classList.add('checked');
            } else {
                wrapper.classList.remove('checked');
            }
        });
    },
    
    // Load compare state on page load
    loadCompareState() {
        this.updateUI();
    },
    
    // Attach event listeners
    attachEventListeners() {
        console.log('Setting up event listeners...');
        
        // Use event delegation for dynamically loaded checkboxes
        document.addEventListener('change', (e) => {
            if (e.target.classList.contains('compare-checkbox-input')) {
                const productId = parseInt(e.target.dataset.productId);
                console.log(`Checkbox event detected for product ${productId}: ${e.target.checked ? 'CHECKED' : 'UNCHECKED'}`);
                
                if (e.target.checked) {
                    if (!this.addToCompare(productId)) {
                        e.target.checked = false;
                    }
                } else {
                    this.removeFromCompare(productId);
                }
            }
        });
        
        console.log('Event listeners attached successfully');
    },
    
    // Open comparison modal
    async openComparisonModal() {
        const compareList = this.getCompareList();
        
        if (compareList.length === 0) {
            if (typeof window.toast !== 'undefined') {
                window.toast.warning('Vui lòng chọn ít nhất 1 sản phẩm để so sánh');
            }
            return;
        }
        
        // Show modal
        let modal = document.getElementById('comparisonModal');
        if (!modal) {
            modal = this.createModal();
            document.body.appendChild(modal);
        }
        
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
        
        // Load products
        await this.loadComparisonData(compareList);
    },
    
    // Close comparison modal
    closeComparisonModal() {
        const modal = document.getElementById('comparisonModal');
        if (modal) {
            modal.classList.remove('active');
            document.body.style.overflow = '';
        }
    },
    
    // Create modal HTML
    createModal() {
        const modal = document.createElement('div');
        modal.id = 'comparisonModal';
        modal.className = 'comparison-modal';
        modal.innerHTML = `
            <div class="comparison-content">
                <div class="comparison-header">
                    <h2>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                        </svg>
                        So sánh sản phẩm
                    </h2>
                    <div class="comparison-actions">
                        <button class="comparison-clear" onclick="CompareManager.clearCompare()">Xóa tất cả</button>
                        <button class="comparison-close" onclick="CompareManager.closeComparisonModal()">×</button>
                    </div>
                </div>
                <div class="comparison-body" id="comparisonBody">
                    <div style="text-align: center; padding: 60px; color: #999;">
                        <p>Đang tải...</p>
                    </div>
                </div>
            </div>
        `;
        
        // Close on overlay click
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                this.closeComparisonModal();
            }
        });
        
        return modal;
    },
    
    // Load comparison data
    async loadComparisonData(productIds) {
        const container = document.getElementById('comparisonTableContainer');
        
        if (!container) {
            console.error('comparisonTableContainer not found in DOM');
            return;
        }
        
        console.log(`Loading comparison data for products: ${productIds.join(', ')}`);
        
        try {
            // Show loading state
            container.innerHTML = '<div style="text-align: center; padding: 60px; color: #999;"><p>Đang tải dữ liệu...</p></div>';
            
            // Fetch all products
            const responses = await Promise.all(
                productIds.map(async id => {
                    try {
                        console.log(`Fetching product ${id} from API...`);
                        const response = await fetch(`/api/products/${id}/quick-view`);
                        const data = await response.json();
                        console.log(`Product ${id} response:`, data);
                        return data;
                    } catch (err) {
                        console.error(`Error fetching product ${id}:`, err);
                        return { success: false, error: err.message };
                    }
                })
            );
            
            console.log('API responses:', responses);
            
            const products = responses
                .filter(r => r && r.success)
                .map(r => r.product);
            
            console.log(`Successfully loaded ${products.length} products`);
            
            if (products.length === 0) {
                container.innerHTML = this.renderEmptyState();
                return;
            }
            
            container.innerHTML = this.renderComparisonTable(products);
            console.log('Comparison table rendered successfully');
            
        } catch (error) {
            console.error('Error loading comparison:', error);
            container.innerHTML = '<div style="text-align: center; padding: 60px; color: #e74c3c;"><p>❌ Không thể tải dữ liệu so sánh</p></div>';
        }
    },
    
    // Render empty state
    renderEmptyState() {
        return `
            <div class="comparison-empty">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                </svg>
                <h3>Chưa có sản phẩm nào để so sánh</h3>
                <p>Hãy chọn các sản phẩm bạn muốn so sánh</p>
                <button class="comparison-empty-btn" onclick="CompareManager.closeComparisonModal()">Đóng</button>
            </div>
        `;
    },
    
    // Render comparison table
    renderComparisonTable(products) {
        console.log('Rendering comparison table for products:', products);
        
        const formatPrice = (price) => new Intl.NumberFormat('vi-VN').format(price);
        
        const renderStars = (rating) => {
            const fullStars = Math.floor(rating);
            const hasHalfStar = rating % 1 >= 0.5;
            const emptyStars = 5 - fullStars - (hasHalfStar ? 1 : 0);
            
            let stars = '';
            for (let i = 0; i < fullStars; i++) stars += '★';
            if (hasHalfStar) stars += '½';
            for (let i = 0; i < emptyStars; i++) stars += '☆';
            
            return stars;
        };
        
        // Find best/worst values for highlighting
        const prices = products.map(p => p.gia);
        const ratings = products.map(p => p.rating_avg || 0);
        const minPrice = Math.min(...prices);
        const maxRating = Math.max(...ratings);
        
        let html = '<table class="comparison-table"><tbody>';
        
        // Row 1: Product Images & Names
        html += '<tr><th class="compare-row-label">Sản phẩm</th>';
        products.forEach(product => {
            html += `
                <td class="comparison-product-col">
                    <div class="compare-product-card">
                        <button class="compare-remove-btn" onclick="CompareManager.removeFromCompare(${product.id})" title="Xóa">×</button>
                        <img src="/img/products/${product.anh_sanpham}" 
                             alt="${product.ten_sanpham}" 
                             class="compare-product-image"
                             onerror="this.src='/img/image-1.jpg'">
                        <div class="compare-product-name">${product.ten_sanpham}</div>
                    </div>
                </td>
            `;
        });
        html += '</tr>';
        
        // Row 2: Price
        html += '<tr><th class="compare-row-label">Giá</th>';
        products.forEach(product => {
            const isBest = product.gia === minPrice;
            html += `
                <td class="${isBest ? 'compare-row-value highlight-best' : 'compare-row-value'}">
                    <div class="compare-product-price">${formatPrice(product.gia)} ₫</div>
                    ${product.gia_goc && product.gia_goc > product.gia ? `
                        <div class="compare-product-original">${formatPrice(product.gia_goc)} ₫</div>
                    ` : ''}
                </td>
            `;
        });
        html += '</tr>';
        
        // Row 3: Rating
        if (products.some(p => p.rating_count > 0)) {
            html += '<tr><th class="compare-row-label">Đánh giá</th>';
            products.forEach(product => {
                const isBest = product.rating_avg === maxRating && maxRating > 0;
                html += `
                    <td class="${isBest ? 'compare-row-value highlight-best' : 'compare-row-value'}">
                        ${product.rating_count > 0 ? `
                            <div class="compare-product-rating">
                                <span class="compare-stars">${renderStars(product.rating_avg)}</span>
                                <span>${product.rating_avg.toFixed(1)}</span>
                            </div>
                            <div style="font-size: 13px; color: #666;">(${product.rating_count} đánh giá)</div>
                        ` : '<span style="color: #999;">Chưa có đánh giá</span>'}
                    </td>
                `;
            });
            html += '</tr>';
        }
        
        // Row 4: Category
        html += '<tr><th class="compare-row-label">Loại sản phẩm</th>';
        products.forEach(product => {
            html += `
                <td class="compare-row-value">
                    <div class="compare-spec">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                        </svg>
                        ${product.loai_sanpham || 'N/A'}
                    </div>
                </td>
            `;
        });
        html += '</tr>';
        
        // Row 5: Size
        if (products.some(p => p.kich_thuoc)) {
            html += '<tr><th class="compare-row-label">Kích thước</th>';
            products.forEach(product => {
                html += `
                    <td class="compare-row-value">
                        <div class="compare-spec">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="3" y1="9" x2="21" y2="9"></line>
                                <line x1="9" y1="21" x2="9" y2="9"></line>
                            </svg>
                            ${product.kich_thuoc || 'N/A'}
                        </div>
                    </td>
                `;
            });
            html += '</tr>';
        }
        
        // Row 6: Material
        if (products.some(p => p.chat_lieu)) {
            html += '<tr><th class="compare-row-label">Chất liệu</th>';
            products.forEach(product => {
                html += `
                    <td class="compare-row-value">
                        <div class="compare-spec">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                            </svg>
                            ${product.chat_lieu || 'N/A'}
                        </div>
                    </td>
                `;
            });
            html += '</tr>';
        }
        
        // Row 7: Stock
        html += '<tr><th class="compare-row-label">Tình trạng</th>';
        products.forEach(product => {
            let stockClass = 'out-stock';
            let stockText = 'Hết hàng';
            
            if (product.so_luong > 20) {
                stockClass = 'in-stock';
                stockText = 'Còn hàng';
            } else if (product.so_luong > 0) {
                stockClass = 'low-stock';
                stockText = `Còn ${product.so_luong} sản phẩm`;
            }
            
            html += `
                <td class="compare-row-value">
                    <div class="compare-stock ${stockClass}">${stockText}</div>
                </td>
            `;
        });
        html += '</tr>';
        
        // Row 8: Actions
        html += '<tr><th class="compare-row-label">Hành động</th>';
        products.forEach(product => {
            html += `
                <td class="compare-row-value">
                    ${product.so_luong > 0 ? `
                        <button class="compare-action-btn compare-add-cart" onclick="addToCart(${product.id}, 1)">
                            Thêm vào giỏ
                        </button>
                    ` : ''}
                    <button class="compare-action-btn compare-view-detail" onclick="window.location.href='/products/${product.id}'">
                        Xem chi tiết
                    </button>
                </td>
            `;
        });
        html += '</tr>';
        
        html += '</tbody></table>';
        return html;
    }
};

// Initialize on DOM ready
document.addEventListener('DOMContentLoaded', () => {
    console.log('DOM loaded, initializing CompareManager...');
    CompareManager.init();
    console.log('CompareManager initialized');
});

// Close on ESC key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        CompareManager.closeComparisonModal();
    }
});

// Expose to global scope
window.CompareManager = CompareManager;
