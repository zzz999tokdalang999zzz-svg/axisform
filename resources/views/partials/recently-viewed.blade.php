<!-- Recently Viewed Products -->
<div id="recentlyViewedSection" style="display: none; max-width: 1400px; margin: 40px auto; padding: 0 20px;">
    <div style="border-top: 1px solid #e0e0e0; padding-top: 30px;">
        <h2 style="font-size: 24px; font-weight: 700; color: #0F1111; margin-bottom: 20px;">
            Sản phẩm đã xem gần đây
        </h2>
        
        <div id="recentlyViewedProducts" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 20px;">
            <!-- Products will be loaded here via JavaScript -->
        </div>
    </div>
</div>

<style>
.recently-viewed-item {
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    overflow: hidden;
    transition: all 0.3s;
    text-decoration: none;
    display: block;
}

.recently-viewed-item:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.recently-viewed-image {
    width: 100%;
    aspect-ratio: 1;
    object-fit: cover;
    background: #f5f5f5;
}

.recently-viewed-info {
    padding: 12px;
}

.recently-viewed-name {
    font-size: 14px;
    color: #0F1111;
    margin-bottom: 8px;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    line-height: 1.4;
}

.recently-viewed-price {
    font-size: 16px;
    font-weight: 700;
    color: #B12704;
}

@media (max-width: 768px) {
    #recentlyViewedProducts {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 15px;
    }
}
</style>

<script>
// Load and display recently viewed products
function loadRecentlyViewed() {
    try {
        let recentlyViewed = JSON.parse(localStorage.getItem('recentlyViewed') || '[]');
        
        // ✅ AUTO-CLEAN: Remove products older than 24 hours
        const now = Date.now();
        const twentyFourHours = 24 * 60 * 60 * 1000; // 24 hours in milliseconds
        recentlyViewed = recentlyViewed.filter(product => {
            const age = now - (product.timestamp || 0);
            return age < twentyFourHours;
        });
        
        // Save cleaned list back to localStorage
        localStorage.setItem('recentlyViewed', JSON.stringify(recentlyViewed));
        
        console.log('📦 Recently Viewed Products (after 24h cleanup):', recentlyViewed);
        
        // Get current product ID from URL (e.g., /products/123)
        const urlParts = window.location.pathname.split('/');
        const currentProductId = urlParts[1] === 'products' && urlParts[2] ? parseInt(urlParts[2]) : null;
        
        console.log('🔍 Current Product ID:', currentProductId);
        
        // Filter out current product if on detail page
        const products = currentProductId ? recentlyViewed.filter(p => p.id !== currentProductId) : recentlyViewed;
        
        console.log('✅ Products to show:', products.length);
        
        if (products.length === 0) {
            console.log('⚠️ No products to show');
            return; // Don't show section if no products
        }
        
        const section = document.getElementById('recentlyViewedSection');
        const container = document.getElementById('recentlyViewedProducts');
        
        if (!section || !container) {
            console.error('❌ Section elements not found');
            return;
        }
        
        let html = '';
        products.slice(0, 6).forEach(product => {
            // Format price
            const price = new Intl.NumberFormat('vi-VN').format(product.price);
            
            // Use the same image URL logic as product cards
            const imageUrl = product.image;
            
            console.log('🖼️ Product:', product.name, 'Image:', imageUrl);
            
            html += `
                <a href="${product.url}" class="recently-viewed-item">
                    <img src="${imageUrl}" 
                         alt="${product.name}" 
                         class="recently-viewed-image"
                         loading="lazy"
                         onerror="this.onerror=null; this.src='{{ asset('img/placeholder.png') }}';">
                    <div class="recently-viewed-info">
                        <div class="recently-viewed-name">${product.name}</div>
                        <div class="recently-viewed-price">${price} ₫</div>
                    </div>
                </a>
            `;
        });
        
        container.innerHTML = html;
        section.style.display = 'block';
        console.log('✅ Recently viewed section displayed');
    } catch (error) {
        console.error('❌ Error loading recently viewed:', error);
    }
}

// Load on page load
document.addEventListener('DOMContentLoaded', loadRecentlyViewed);
</script>
