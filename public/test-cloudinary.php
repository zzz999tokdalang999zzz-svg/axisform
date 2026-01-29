<!DOCTYPE html>
<html>
<head>
    <title>Test Cloudinary Images</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .test-box { 
            border: 2px solid #ddd; 
            padding: 20px; 
            margin: 20px 0; 
            border-radius: 8px;
        }
        .success { border-color: #22c55e; background: #f0fdf4; }
        .error { border-color: #ef4444; background: #fef2f2; }
        img { max-width: 300px; margin: 10px 0; display: block; border: 1px solid #ddd; }
        code { background: #f3f4f6; padding: 2px 6px; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>🎨 Cloudinary Image Test</h1>
    
    <?php
    require __DIR__ . '/../vendor/autoload.php';
    $app = require_once __DIR__ . '/../bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
    
    $product = App\Models\Product::whereNotNull('cloudinary_public_id')->first();
    
    if (!$product) {
        echo '<div class="test-box error">';
        echo '<h2>❌ No Cloudinary products found</h2>';
        echo '<p>Please upload a product first.</p>';
        echo '</div>';
        exit;
    }
    
    $imageUrl = get_product_image_url($product->anh_sanpham);
    $isCloudinary = str_contains($imageUrl, 'cloudinary.com');
    ?>
    
    <div class="test-box <?= $isCloudinary ? 'success' : 'error' ?>">
        <h2><?= $isCloudinary ? '✅' : '❌' ?> Image Source Test</h2>
        
        <p><strong>Product:</strong> <?= htmlspecialchars($product->ten_sanpham) ?> (ID: <?= $product->id ?>)</p>
        
        <p><strong>Stored in DB:</strong><br>
        <code><?= htmlspecialchars($product->anh_sanpham) ?></code></p>
        
        <p><strong>Display URL:</strong><br>
        <code><?= htmlspecialchars($imageUrl) ?></code></p>
        
        <p><strong>Source:</strong> 
        <?php if ($isCloudinary): ?>
            <span style="color: #22c55e; font-weight: bold;">🌐 CLOUDINARY</span>
        <?php else: ?>
            <span style="color: #ef4444; font-weight: bold;">💾 LOCAL</span>
        <?php endif; ?>
        </p>
        
        <p><strong>Preview:</strong></p>
        <img src="<?= $imageUrl ?>" alt="<?= htmlspecialchars($product->ten_sanpham) ?>" 
             onerror="this.style.border='3px solid red'; this.alt='❌ Failed to load'">
    </div>
    
    <div class="test-box">
        <h2>📊 Different Sizes</h2>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
            <div>
                <h3>Thumbnail (150x150)</h3>
                <img src="<?= get_product_image_url($product->anh_sanpham, 'thumbnail') ?>" alt="Thumbnail">
                <code style="font-size: 10px; word-break: break-all;">
                    <?= get_product_image_url($product->anh_sanpham, 'thumbnail') ?>
                </code>
            </div>
            
            <div>
                <h3>Medium (600x600)</h3>
                <img src="<?= get_product_image_url($product->anh_sanpham, 'medium') ?>" alt="Medium">
                <code style="font-size: 10px; word-break: break-all;">
                    <?= get_product_image_url($product->anh_sanpham, 'medium') ?>
                </code>
            </div>
            
            <div>
                <h3>Original</h3>
                <img src="<?= get_product_image_url($product->anh_sanpham) ?>" alt="Original">
                <code style="font-size: 10px; word-break: break-all;">
                    <?= get_product_image_url($product->anh_sanpham) ?>
                </code>
            </div>
        </div>
    </div>
    
    <div class="test-box">
        <h2>🔗 Quick Links</h2>
        <ul>
            <li><a href="/products" target="_blank">View All Products</a></li>
            <li><a href="/products/<?= $product->id ?>" target="_blank">View This Product</a></li>
            <li><a href="https://console.cloudinary.com/console/media_library/folders/products" target="_blank">Cloudinary Dashboard</a></li>
        </ul>
    </div>
</body>
</html>
