<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm sản phẩm mới</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }

        .container {
            max-width: 700px;
            margin: 0 auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #eee;
        }

        h1 {
            color: #333;
            font-size: 24px;
            margin-bottom: 10px;
        }

        .back-link {
            color: #007bff;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }

        .required {
            color: #dc3545;
        }

        input[type="text"],
        input[type="number"],
        input[type="file"],
        select,
        textarea {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: inherit;
        }

        input[type="file"] {
            padding: 6px;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #007bff;
        }

        .error {
            color: #dc3545;
            font-size: 13px;
            margin-top: 5px;
        }

        .btn {
            padding: 10px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: #007bff;
            color: white;
        }

        .btn-primary:hover {
            background: #0056b3;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
            margin-left: 10px;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .form-actions {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }

        .alert {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
            font-size: 14px;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert ul {
            margin-left: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Thêm sản phẩm mới</h1>
            <a href="{{ route('products.index') }}" class="back-link">← Quay lại danh sách</a>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Có lỗi xảy ra:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="anh_sanpham">Hình ảnh sản phẩm <span class="required">*</span></label>
                <input type="file" name="anh_sanpham" id="anh_sanpham" accept="image/*" required onchange="previewImage(event)">
                <div class="image-preview" id="imagePreview" style="display: none; margin-top: 10px;">
                    <p style="font-size: 13px; color: #666; margin-bottom: 5px;">Xem trước:</p>
                    <img id="preview" src="" alt="Preview" style="max-width: 300px; max-height: 300px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                </div>
                @error('anh_sanpham')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="ten_sanpham">Tên sản phẩm <span class="required">*</span></label>
                <input type="text" name="ten_sanpham" id="ten_sanpham" value="{{ old('ten_sanpham') }}" required>
                @error('ten_sanpham')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="loai_sanpham">Loại sản phẩm <span class="required">*</span></label>
                <input type="text" name="loai_sanpham" id="loai_sanpham" value="{{ old('loai_sanpham') }}" placeholder="Ví dụ: Giày thể thao, Giày da, Dép..." required>
                @error('loai_sanpham')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="thuong_hieu">Thương hiệu <span class="required">*</span></label>
                <input type="text" name="thuong_hieu" id="thuong_hieu" value="{{ old('thuong_hieu') }}" placeholder="Ví dụ: Nike, Adidas, Puma..." required>
                @error('thuong_hieu')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="kich_thuoc">Kích thước <span class="required">*</span></label>
                <input type="text" name="kich_thuoc" id="kich_thuoc" value="{{ old('kich_thuoc') }}" placeholder="Ví dụ: 38, 39, 40..." required>
                @error('kich_thuoc')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="chat_lieu">Chất liệu <span class="required">*</span></label>
                <input type="text" name="chat_lieu" id="chat_lieu" value="{{ old('chat_lieu') }}" placeholder="Ví dụ: Da thật, Da PU, Vải..." required>
                @error('chat_lieu')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="gia">Giá (VNĐ) <span class="required">*</span></label>
                <input type="number" name="gia" id="gia" value="{{ old('gia') }}" min="0" step="1000" placeholder="500000" required>
                @error('gia')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="so_luong">Số lượng <span class="required">*</span></label>
                <input type="number" name="so_luong" id="so_luong" value="{{ old('so_luong', 0) }}" min="0" required>
                @error('so_luong')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="loai_hien_thi">Hiển thị ở <span class="required">*</span></label>
                <select name="loai_hien_thi" id="loai_hien_thi" required>
                    <option value="ban_chay" {{ old('loai_hien_thi') == 'ban_chay' ? 'selected' : '' }}>Sản phẩm bán chạy</option>
                    <option value="goi_y" {{ old('loai_hien_thi') == 'goi_y' ? 'selected' : '' }}>Gợi ý cho bạn</option>
                    <option value="ca_hai" {{ old('loai_hien_thi') == 'ca_hai' ? 'selected' : '' }}>Cả hai (Bán chạy + Gợi ý)</option>
                    <option value="san_pham_thuong" {{ old('loai_hien_thi') == 'san_pham_thuong' ? 'selected' : '' }}>Sản phẩm thường (không hiện trang chủ)</option>
                </select>
                @error('loai_hien_thi')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="mo_ta">Mô tả</label>
                <textarea name="mo_ta" id="mo_ta" placeholder="Nhập mô tả chi tiết về sản phẩm...">{{ old('mo_ta') }}</textarea>
                @error('mo_ta')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Thêm sản phẩm</button>
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Hủy</a>
            </div>
        </form>
    </div>
    <script>
        function previewImage(event) {
            const preview = document.getElementById('preview');
            const previewContainer = document.getElementById('imagePreview');
            const file = event.target.files[0];
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>
</html>
