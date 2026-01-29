// ========================================
// QUICK VIEW MODAL FUNCTIONALITY
// ========================================

function openQuickView(productId) {
    const modal = document.getElementById('quickViewModal');
    const body = document.getElementById('quickViewBody');
    
    // Show modal
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
    
    // Load product data
    fetch(`/api/products/${productId}/quick-view`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderQuickView(data.product);
            } else {
                body.innerHTML = '<div style="text-align: center; padding: 60px; color: #e74c3c;"><p>Không thể tải thông tin sản phẩm</p></div>';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            body.innerHTML = '<div style="text-align: center; padding: 60px; color: #e74c3c;"><p>Đã xảy ra lỗi. Vui lòng thử lại</p></div>';
        });
}

function closeQuickView() {
    const modal = document.getElementById('quickViewModal');
    modal.classList.remove('active');
    document.body.style.overflow = '';
}

function renderQuickView(product) {
    const body = document.getElementById('quickViewBody');
    
    // Format price
    const formatPrice = (price) => new Intl.NumberFormat('vi-VN').format(price);
    
    // Calculate stars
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
    
    // Render badges
    let badges = '';
    if (product.is_new) {
        badges += '<span class="qv-badge qv-badge-new">MỚI</span>';
    }
    if (product.gia_goc && product.gia_goc > product.gia) {
        const discount = Math.round(((product.gia_goc - product.gia) / product.gia_goc) * 100);
        badges += `<span class="qv-badge qv-badge-sale">-${discount}%</span>`;
    }
    if (product.free_ship) {
        badges += '<span class="qv-badge qv-badge-free-ship">FREESHIP</span>';
    }
    
    // Stock status
    let stockHTML = '';
    if (product.so_luong > 20) {
        stockHTML = '<div class="qv-stock in-stock">✓ Còn hàng</div>';
    } else if (product.so_luong > 0) {
        stockHTML = `<div class="qv-stock low-stock">⚠ Chỉ còn ${product.so_luong} sản phẩm</div>`;
    } else {
        stockHTML = '<div class="qv-stock out-stock">✕ Hết hàng</div>';
    }
    
    // Specs
    let specsHTML = '';
    if (product.loai_sanpham || product.kich_thuoc || product.chat_lieu) {
        specsHTML = '<div class="qv-specs">';
        if (product.loai_sanpham) {
            specsHTML += `
                <div class="qv-spec-row">
                    <span class="qv-spec-label">Loại:</span>
                    <span class="qv-spec-value">${product.loai_sanpham}</span>
                </div>
            `;
        }
        if (product.kich_thuoc) {
            specsHTML += `
                <div class="qv-spec-row">
                    <span class="qv-spec-label">Kích thước:</span>
                    <span class="qv-spec-value">${product.kich_thuoc}</span>
                </div>
            `;
        }
        if (product.chat_lieu) {
            specsHTML += `
                <div class="qv-spec-row">
                    <span class="qv-spec-label">Chất liệu:</span>
                    <span class="qv-spec-value">${product.chat_lieu}</span>
                </div>
            `;
        }
        specsHTML += '</div>';
    }
    
    // Build HTML
    const html = `
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
            <!-- Left: Image -->
            <div class="quick-view-images">
                <img src="/img/products/${product.anh_sanpham}" alt="${product.ten_sanpham}" class="quick-view-main-image" onerror="this.src='/img/image-1.jpg'">
                ${badges ? `<div class="quick-view-badges">${badges}</div>` : ''}
            </div>
            
            <!-- Right: Details -->
            <div class="quick-view-info">
                <h2 class="qv-title">${product.ten_sanpham}</h2>
                
                ${product.rating_count > 0 ? `
                    <div class="qv-rating">
                        <span class="qv-stars">${renderStars(product.rating_avg)}</span>
                        <span class="qv-rating-text">${product.rating_avg.toFixed(1)} (${product.rating_count} đánh giá)</span>
                    </div>
                ` : ''}
                
                <div class="qv-price-section">
                    <div class="qv-price-wrapper">
                        <span class="qv-price">${formatPrice(product.gia)} ₫</span>
                        ${product.gia_goc && product.gia_goc > product.gia ? `
                            <span class="qv-original-price">${formatPrice(product.gia_goc)} ₫</span>
                            <span class="qv-discount">-${Math.round(((product.gia_goc - product.gia) / product.gia_goc) * 100)}%</span>
                        ` : ''}
                    </div>
                </div>
                
                ${specsHTML}
                
                ${product.mo_ta ? `
                    <div class="qv-description">
                        ${product.mo_ta}
                    </div>
                ` : ''}
                
                ${stockHTML}
                
                <div class="qv-quantity">
                    <span class="qv-qty-label">Số lượng:</span>
                    <div class="qv-qty-control">
                        <button class="qv-qty-btn" onclick="decreaseQty()">−</button>
                        <input type="number" id="qvQuantity" class="qv-qty-input" value="1" min="1" max="${product.so_luong}" readonly>
                        <button class="qv-qty-btn" onclick="increaseQty(${product.so_luong})">+</button>
                    </div>
                </div>
                
                <div class="qv-actions">
                    ${product.so_luong > 0 ? `
                        <button class="qv-btn qv-btn-primary" onclick="addToCartFromQV(${product.id})">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="9" cy="21" r="1"></circle>
                                <circle cx="20" cy="21" r="1"></circle>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                            </svg>
                            Thêm vào giỏ
                        </button>
                        <button class="qv-btn qv-btn-secondary" onclick="buyNowFromQV(${product.id})">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="7 10 12 15 17 10"></polyline>
                                <line x1="12" y1="15" x2="12" y2="3"></line>
                            </svg>
                            Mua ngay
                        </button>
                    ` : '<p style="color: #B12704; font-weight: 600; text-align: center; width: 100%;">Sản phẩm tạm hết hàng</p>'}
                </div>
                
                <button class="qv-btn qv-btn-view" onclick="viewProductDetail(${product.id})">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                        <polyline points="15 3 21 3 21 9"></polyline>
                        <line x1="10" y1="14" x2="21" y2="3"></line>
                    </svg>
                    Xem chi tiết đầy đủ
                </button>
            </div>
        </div>
    `;
    
    body.innerHTML = html;
}

// Quantity controls
function increaseQty(max) {
    const input = document.getElementById('qvQuantity');
    let value = parseInt(input.value);
    if (value < max) {
        input.value = value + 1;
    }
}

function decreaseQty() {
    const input = document.getElementById('qvQuantity');
    let value = parseInt(input.value);
    if (value > 1) {
        input.value = value - 1;
    }
}

// Add to cart from quick view
function addToCartFromQV(productId) {
    const quantity = parseInt(document.getElementById('qvQuantity').value);
    if (typeof addToCart === 'function') {
        addToCart(productId, quantity);
        closeQuickView();
    } else {
        alert('Có lỗi xảy ra. Vui lòng thử lại!');
    }
}

// Buy now from quick view
function buyNowFromQV(productId) {
    const quantity = parseInt(document.getElementById('qvQuantity').value);
    if (typeof buyNow === 'function') {
        buyNow(productId, quantity);
        closeQuickView();
    } else if (typeof addToCart === 'function') {
        addToCart(productId, quantity);
        setTimeout(() => {
            window.location.href = '/checkout';
        }, 500);
    } else {
        alert('Có lỗi xảy ra. Vui lòng thử lại!');
    }
}

// View full product detail
function viewProductDetail(productId) {
    window.location.href = `/products/${productId}`;
}

// Close on overlay click
document.addEventListener('click', function(e) {
    const modal = document.getElementById('quickViewModal');
    if (e.target === modal) {
        closeQuickView();
    }
});

// Close on ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('quickViewModal');
        if (modal.classList.contains('active')) {
            closeQuickView();
        }
    }
});
