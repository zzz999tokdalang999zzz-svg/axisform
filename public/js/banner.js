// Banner Slider
let currentBannerSlide = 0;
let bannerAutoSlide;

function showBannerSlide(index, direction = 1) {
    const slides = document.querySelectorAll('.hero-banner .banner-slide');
    const oldIndex = currentBannerSlide;
    
    // Tính toán index mới
    if (index >= slides.length) {
        currentBannerSlide = 0;
    } else if (index < 0) {
        currentBannerSlide = slides.length - 1;
    } else {
        currentBannerSlide = index;
    }
    
    const currentSlide = slides[oldIndex];
    const nextSlide = slides[currentBannerSlide];
    
    if (currentSlide !== nextSlide) {
        // Xác định hướng di chuyển
        // direction = 1: next (sang phải), direction = -1: prev (sang trái)
        const isNext = direction > 0;
        
        // Slide hiện tại di chuyển ra
        currentSlide.style.transform = isNext ? 'translateX(-100%)' : 'translateX(100%)';
        currentSlide.style.opacity = '0';
        
        // Slide mới bắt đầu từ phía đối diện
        nextSlide.style.transform = isNext ? 'translateX(100%)' : 'translateX(-100%)';
        nextSlide.style.opacity = '1';
        nextSlide.classList.add('active');
        
        // Trigger reflow
        nextSlide.offsetHeight;
        
        // Di chuyển slide mới vào giữa
        setTimeout(() => {
            nextSlide.style.transform = 'translateX(0)';
        }, 10);
        
        // Sau khi animation xong, cleanup
        setTimeout(() => {
            currentSlide.classList.remove('active');
            currentSlide.style.transform = '';
            currentSlide.style.opacity = '';
        }, 800);
    }
}

function changeBannerSlide(direction) {
    showBannerSlide(currentBannerSlide + direction, direction);
    resetBannerAutoSlide();
}

function resetBannerAutoSlide() {
    clearInterval(bannerAutoSlide);
    bannerAutoSlide = setInterval(() => {
        showBannerSlide(currentBannerSlide + 1, 1);
    }, 10000);
}

// Khởi động auto slide khi tải trang
document.addEventListener('DOMContentLoaded', function() {
    showBannerSlide(0, 1);
    bannerAutoSlide = setInterval(() => {
        showBannerSlide(currentBannerSlide + 1, 1);
    }, 10000);
});

// Products Slider
let currentProductPosition = 0;
const productsPerView = 6; // Thay đổi từ 10 thành 6

function changeProductSlide(direction) {
    const track = document.querySelector('.products-track');
    const products = document.querySelectorAll('.product-card');
    const totalProducts = products.length;
    const currentPerView = updateProductsPerView();
    const maxPosition = Math.max(0, totalProducts - currentPerView);
    
    currentProductPosition += direction;
    
    if (currentProductPosition < 0) {
        currentProductPosition = 0;
    } else if (currentProductPosition > maxPosition) {
        currentProductPosition = maxPosition;
    }
    
    const productWidth = products[0].offsetWidth;
    const gap = 20;
    const translateX = -(currentProductPosition * (productWidth + gap));
    
    track.style.transform = `translateX(${translateX}px)`;
}

// Responsive products slider
function updateProductsPerView() {
    const width = window.innerWidth;
    if (width <= 576) {
        return 2;
    } else if (width <= 768) {
        return 2;
    } else if (width <= 992) {
        return 3;
    } else if (width <= 1200) {
        return 4;
    } else if (width <= 1400) {
        return 5;
    } else {
        return 6;
    }
}

window.addEventListener('resize', function() {
    currentProductPosition = 0;
    const track = document.querySelector('.products-track');
    if (track) {
        track.style.transform = 'translateX(0)';
    }
});

