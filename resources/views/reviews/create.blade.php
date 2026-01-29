<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đánh giá sản phẩm</title>
    <style>
        /* Force sticky header */
        .header {
            position: sticky !important;
            top: 0 !important;
            z-index: 9999 !important;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }

        .review-container {
            max-width: 700px;
            margin: 100px auto 50px;
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h1 {
            font-size: 28px;
            color: #333;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #666;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .product-info {
            display: flex;
            gap: 20px;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .product-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
        }

        .product-details h3 {
            color: #333;
            font-size: 18px;
            margin-bottom: 8px;
        }

        .product-details p {
            color: #666;
            font-size: 14px;
            margin: 5px 0;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            color: #333;
            font-weight: 500;
            margin-bottom: 10px;
            font-size: 15px;
        }

        .required {
            color: #d32f2f;
        }

        .rating-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .rating-input {
            display: flex;
            gap: 5px;
        }

        .rating-input input[type="radio"] {
            display: none;
        }

        .rating-input label {
            font-size: 32px;
            cursor: pointer;
            color: #ddd;
            transition: all 0.2s;
            margin: 0;
            user-select: none;
        }

        .rating-input label:hover {
            transform: scale(1.1);
        }

        .rating-input label.active {
            color: #ffa000;
        }

        .rating-text {
            font-size: 18px;
            color: #333;
            font-weight: 500;
            min-width: 120px;
        }

        .rating-text.empty {
            color: #999;
        }

        textarea {
            width: 100%;
            min-height: 120px;
            padding: 15px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-size: 15px;
            font-family: Arial, sans-serif;
            resize: vertical;
            transition: border-color 0.3s;
        }

        textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        .char-count {
            text-align: right;
            font-size: 12px;
            color: #999;
            margin-top: 5px;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            padding: 14px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
            font-weight: 500;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            flex: 1;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #e0e0e0;
            color: #333;
            padding: 14px 30px;
        }

        .btn-secondary:hover {
            background: #bdbdbd;
        }

        .info-box {
            background: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 25px;
            font-size: 14px;
            color: #1976d2;
        }

        @media (max-width: 768px) {
            .review-container {
                margin: 80px 20px 30px;
                padding: 25px;
            }

            .product-info {
                flex-direction: column;
            }

            .form-actions {
                flex-direction: column;
            }
        }

        /* Upload button & image preview */
        .btn-upload {
            background: #f5f5f5;
            border: 2px dashed #bdbdbd;
            color: #666;
            padding: 15px 25px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 15px;
            font-weight: 500;
        }

        .btn-upload:hover {
            background: #eeeeee;
            border-color: #667eea;
            color: #667eea;
        }

        .image-preview {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .preview-item {
            position: relative;
            width: 120px;
            height: 120px;
            border-radius: 8px;
            overflow: hidden;
            border: 2px solid #e0e0e0;
        }

        .preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .preview-item .remove-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            border: none;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 18px;
            line-height: 1;
            transition: background 0.2s;
        }

        .preview-item .remove-btn:hover {
            background: #d32f2f;
        }
    </style>
</head>
<body>
    @include('header')

    <div class="review-container">
        <h1>⭐ Đánh giá sản phẩm</h1>
        <p class="subtitle">Chia sẻ trải nghiệm của bạn để giúp người mua khác</p>

        @if(session('error'))
            <div style="background: #ffebee; color: #c62828; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                {{ session('error') }}
            </div>
        @endif

        <div class="product-info">
            @if($orderItem->product_image)
                <img src="{{ asset('img/products/' . $orderItem->product_image) }}" alt="{{ $orderItem->product_name }}" class="product-image">
            @else
                <img src="{{ asset('img/default-product.jpg') }}" alt="{{ $orderItem->product_name }}" class="product-image">
            @endif
            <div class="product-details">
                <h3>{{ $orderItem->product_name }}</h3>
                <p>Đơn hàng: <strong>{{ $order->order_number }}</strong></p>
                <p>Số lượng: {{ $orderItem->quantity }}</p>
                <p>Giá: {{ number_format($orderItem->unit_price, 0, ',', '.') }}đ</p>
            </div>
        </div>

        <div class="info-box">
            💡 <strong>Lưu ý:</strong> Đánh giá của bạn sẽ giúp người mua khác có cái nhìn khách quan hơn về sản phẩm.
        </div>

        <form action="{{ route('reviews.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="order_id" value="{{ $order->id }}">
            <input type="hidden" name="product_id" value="{{ $orderItem->product_id }}">

            <div class="form-group">
                <label>Đánh giá của bạn <span class="required">*</span></label>
                <div class="rating-container">
                    <div class="rating-input" id="ratingStars">
                        <input type="radio" id="star1" name="rating" value="1" required>
                        <label for="star1" data-value="1">⭐</label>
                        
                        <input type="radio" id="star2" name="rating" value="2">
                        <label for="star2" data-value="2">⭐</label>
                        
                        <input type="radio" id="star3" name="rating" value="3">
                        <label for="star3" data-value="3">⭐</label>
                        
                        <input type="radio" id="star4" name="rating" value="4">
                        <label for="star4" data-value="4">⭐</label>
                        
                        <input type="radio" id="star5" name="rating" value="5">
                        <label for="star5" data-value="5">⭐</label>
                    </div>
                    <div class="rating-text empty" id="ratingText">Chưa chọn</div>
                </div>
            </div>

            <div class="form-group">
                <label for="comment">Nhận xét của bạn</label>
                <textarea 
                    id="comment" 
                    name="comment" 
                    placeholder="Chia sẻ trải nghiệm của bạn về sản phẩm này (chất lượng, giao hàng, đóng gói...)"
                    maxlength="1000"
                    oninput="updateCharCount()"
                ></textarea>
                <div class="char-count">
                    <span id="charCount">0</span>/1000 ký tự
                </div>
            </div>

            <div class="form-group">
                <label for="images">📸 Thêm ảnh (Tùy chọn)</label>
                <p style="color: #666; font-size: 13px; margin-bottom: 10px;">Thêm tối đa 5 ảnh (JPG, PNG, GIF - mỗi ảnh max 2MB)</p>
                
                <input 
                    type="file" 
                    id="images" 
                    name="images[]" 
                    accept="image/jpeg,image/png,image/jpg,image/gif"
                    multiple
                    style="display: none;"
                    onchange="previewImages(event)"
                >
                
                <button type="button" class="btn-upload" onclick="document.getElementById('images').click()">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" style="vertical-align: middle;">
                        <rect x="3" y="3" width="18" height="18" rx="2" stroke="currentColor" stroke-width="2"/>
                        <circle cx="8.5" cy="8.5" r="1.5" fill="currentColor"/>
                        <path d="M3 16l4.5-4.5L10 14l3-3 8 8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    Chọn ảnh
                </button>
                
                <div id="imagePreview" class="image-preview"></div>
            </div>

            <div class="form-actions">
                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-secondary">← Quay lại</a>
                <button type="submit" class="btn btn-primary">Gửi đánh giá</button>
            </div>
        </form>
    </div>

    <script>
        // Rating functionality
        const ratingLabels = document.querySelectorAll('.rating-input label');
        const ratingText = document.getElementById('ratingText');
        const ratingTexts = {
            1: '⭐ Rất tệ',
            2: '⭐⭐ Tệ',
            3: '⭐⭐⭐ Trung bình',
            4: '⭐⭐⭐⭐ Tốt',
            5: '⭐⭐⭐⭐⭐ Rất tốt'
        };

        // Initialize rating
        let currentRating = 0;

        ratingLabels.forEach(label => {
            // Click to select rating
            label.addEventListener('click', function() {
                const value = parseInt(this.getAttribute('data-value'));
                currentRating = value;
                updateRatingDisplay(value);
                
                // Check the corresponding radio button
                document.getElementById('star' + value).checked = true;
            });

            // Hover effect
            label.addEventListener('mouseenter', function() {
                const value = parseInt(this.getAttribute('data-value'));
                highlightStars(value);
            });
        });

        // Reset to current rating when mouse leaves
        document.querySelector('.rating-input').addEventListener('mouseleave', function() {
            if (currentRating > 0) {
                highlightStars(currentRating);
            } else {
                clearStars();
            }
        });

        function updateRatingDisplay(rating) {
            highlightStars(rating);
            ratingText.textContent = ratingTexts[rating];
            ratingText.classList.remove('empty');
        }

        function highlightStars(count) {
            ratingLabels.forEach((label, index) => {
                if (index < count) {
                    label.classList.add('active');
                } else {
                    label.classList.remove('active');
                }
            });
        }

        function clearStars() {
            ratingLabels.forEach(label => {
                label.classList.remove('active');
            });
            ratingText.textContent = 'Chưa chọn';
            ratingText.classList.add('empty');
        }

        // Character count
        function updateCharCount() {
            const textarea = document.getElementById('comment');
            const charCount = document.getElementById('charCount');
            charCount.textContent = textarea.value.length;
        }

        // Image preview functionality
        let selectedFiles = [];
        const MAX_IMAGES = 5;

        function previewImages(event) {
            const files = Array.from(event.target.files);
            
            // Check total images
            if (selectedFiles.length + files.length > MAX_IMAGES) {
                alert(`Bạn chỉ có thể tải lên tối đa ${MAX_IMAGES} ảnh!`);
                event.target.value = ''; // Reset input
                return;
            }

            // Validate file size and type
            for (let file of files) {
                if (file.size > 2 * 1024 * 1024) { // 2MB
                    alert(`Ảnh "${file.name}" quá lớn! Vui lòng chọn ảnh dưới 2MB.`);
                    event.target.value = '';
                    return;
                }

                if (!file.type.match('image.*')) {
                    alert(`File "${file.name}" không phải là ảnh!`);
                    event.target.value = '';
                    return;
                }

                selectedFiles.push(file);
            }

            renderPreviews();
            event.target.value = ''; // Reset để có thể chọn lại
        }

        function renderPreviews() {
            const previewContainer = document.getElementById('imagePreview');
            previewContainer.innerHTML = '';

            selectedFiles.forEach((file, index) => {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'preview-item';
                    div.innerHTML = `
                        <img src="${e.target.result}" alt="Preview ${index + 1}">
                        <button type="button" class="remove-btn" onclick="removeImage(${index})" title="Xóa ảnh">×</button>
                    `;
                    previewContainer.appendChild(div);
                };
                
                reader.readAsDataURL(file);
            });

            // Update file input with selected files
            updateFileInput();
        }

        function removeImage(index) {
            selectedFiles.splice(index, 1);
            renderPreviews();
        }

        function updateFileInput() {
            const input = document.getElementById('images');
            const dataTransfer = new DataTransfer();
            
            selectedFiles.forEach(file => {
                dataTransfer.items.add(file);
            });
            
            input.files = dataTransfer.files;
        }
    </script>

    @include('footer')
</body>
</html>
