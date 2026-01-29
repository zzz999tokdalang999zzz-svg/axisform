/**
 * Review Images Lightbox Gallery
 * Hiển thị ảnh review trong lightbox với prev/next navigation
 */

class ReviewGallery {
    constructor() {
        this.currentIndex = 0;
        this.images = [];
        this.lightbox = null;
        this.init();
    }

    init() {
        // Create lightbox HTML
        this.createLightbox();
        
        // Attach click events to review images
        document.addEventListener('click', (e) => {
            if (e.target.closest('.review-image-thumb')) {
                const thumb = e.target.closest('.review-image-thumb');
                const reviewImages = thumb.closest('.review-images').querySelectorAll('.review-image-thumb');
                
                // Get all images from this review
                this.images = Array.from(reviewImages).map(img => ({
                    src: img.querySelector('img').dataset.full || img.querySelector('img').src,
                    alt: img.querySelector('img').alt
                }));
                
                // Get clicked image index
                this.currentIndex = Array.from(reviewImages).indexOf(thumb);
                
                this.open();
            }
        });

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (!this.lightbox.classList.contains('active')) return;
            
            if (e.key === 'Escape') this.close();
            if (e.key === 'ArrowLeft') this.prev();
            if (e.key === 'ArrowRight') this.next();
        });
    }

    createLightbox() {
        const lightboxHTML = `
            <div class="lightbox-overlay" id="reviewLightbox">
                <div class="lightbox-container">
                    <button class="lightbox-close" onclick="reviewGallery.close()" title="Đóng (ESC)">
                        ×
                    </button>
                    
                    <div class="lightbox-image-wrapper">
                        <button class="lightbox-prev" onclick="reviewGallery.prev()" title="Ảnh trước (←)">
                            ‹
                        </button>
                        
                        <img src="" alt="" class="lightbox-image" id="lightboxImage">
                        
                        <button class="lightbox-next" onclick="reviewGallery.next()" title="Ảnh tiếp (→)">
                            ›
                        </button>
                        
                        <div class="lightbox-counter" id="lightboxCounter">
                            <span id="currentImageNumber">1</span> / <span id="totalImages">1</span>
                        </div>
                    </div>
                    
                    <div class="lightbox-thumbnails" id="lightboxThumbnails"></div>
                </div>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', lightboxHTML);
        this.lightbox = document.getElementById('reviewLightbox');

        // Close on overlay click
        this.lightbox.addEventListener('click', (e) => {
            if (e.target === this.lightbox) {
                this.close();
            }
        });
    }

    open() {
        this.lightbox.classList.add('active');
        document.body.style.overflow = 'hidden'; // Prevent body scroll
        this.showImage();
        this.renderThumbnails();
    }

    close() {
        this.lightbox.classList.remove('active');
        document.body.style.overflow = ''; // Restore body scroll
    }

    showImage() {
        const img = document.getElementById('lightboxImage');
        const current = this.images[this.currentIndex];
        
        img.src = current.src;
        img.alt = current.alt;

        // Update counter
        document.getElementById('currentImageNumber').textContent = this.currentIndex + 1;
        document.getElementById('totalImages').textContent = this.images.length;

        // Update prev/next buttons
        const prevBtn = this.lightbox.querySelector('.lightbox-prev');
        const nextBtn = this.lightbox.querySelector('.lightbox-next');
        
        prevBtn.disabled = this.currentIndex === 0;
        nextBtn.disabled = this.currentIndex === this.images.length - 1;

        // Update active thumbnail
        this.updateActiveThumbnail();
    }

    prev() {
        if (this.currentIndex > 0) {
            this.currentIndex--;
            this.showImage();
        }
    }

    next() {
        if (this.currentIndex < this.images.length - 1) {
            this.currentIndex++;
            this.showImage();
        }
    }

    goTo(index) {
        this.currentIndex = index;
        this.showImage();
    }

    renderThumbnails() {
        const container = document.getElementById('lightboxThumbnails');
        container.innerHTML = '';

        this.images.forEach((img, index) => {
            const thumb = document.createElement('div');
            thumb.className = 'lightbox-thumb';
            if (index === this.currentIndex) {
                thumb.classList.add('active');
            }
            
            thumb.innerHTML = `<img src="${img.src}" alt="${img.alt}">`;
            thumb.addEventListener('click', () => this.goTo(index));
            
            container.appendChild(thumb);
        });
    }

    updateActiveThumbnail() {
        const thumbs = document.querySelectorAll('.lightbox-thumb');
        thumbs.forEach((thumb, index) => {
            thumb.classList.toggle('active', index === this.currentIndex);
        });
    }
}

// Initialize gallery
let reviewGallery;
document.addEventListener('DOMContentLoaded', () => {
    reviewGallery = new ReviewGallery();
});

/**
 * Filter reviews by images
 */
function filterReviews(filter) {
    const reviews = document.querySelectorAll('.review-item');
    const filterBtns = document.querySelectorAll('.filter-btn');

    // Update active button
    filterBtns.forEach(btn => {
        btn.classList.toggle('active', btn.dataset.filter === filter);
    });

    // Filter reviews
    reviews.forEach(review => {
        const hasImages = review.querySelector('.review-images');
        
        if (filter === 'all') {
            review.style.display = '';
        } else if (filter === 'with-images') {
            review.style.display = hasImages ? '' : 'none';
        }
    });

    // Update count
    const visibleCount = document.querySelectorAll('.review-item:not([style*="display: none"])').length;
    const countDisplay = document.getElementById('reviewCount');
    if (countDisplay) {
        countDisplay.textContent = `${visibleCount} đánh giá`;
    }
}
