@extends('layouts.admin')

@section('title', 'Chỉnh sửa hình ảnh')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="bi bi-pencil"></i> Chỉnh sửa hình ảnh</h4>
                </div>
                <div class="card-body">
                    @if(!isset($image))
                        <div class="alert alert-danger">
                            <strong>Lỗi:</strong> Biến $image không tồn tại! 
                            <a href="{{ route('admin.images.index') }}" class="btn btn-sm btn-danger">Quay lại</a>
                        </div>
                    @endif
                    
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(isset($image))
                    <form action="{{ route('admin.images.update', $image->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Loại hình ảnh <span class="text-danger">*</span></label>
                            <select name="type" class="form-select" required>
                                <option value="">-- Chọn loại --</option>
                                <option value="banner" {{ old('type', $image->type) == 'banner' ? 'selected' : '' }}>Banner trang chủ</option>
                                <option value="popup" {{ old('type', $image->type) == 'popup' ? 'selected' : '' }}>Popup quảng cáo</option>
                                <option value="flash_sale" {{ old('type', $image->type) == 'flash_sale' ? 'selected' : '' }}>Banner Flash Sale</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Key (mã định danh) <span class="text-danger">*</span></label>
                            <input type="text" name="key" class="form-control" value="{{ old('key', $image->key) }}" required>
                            <small class="text-muted">Key phải là duy nhất</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tiêu đề</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $image->title) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Hình ảnh hiện tại</label>
                            <div class="mb-2">
                                <img src="{{ $image->image_path }}" style="max-width: 100%; max-height: 300px;" class="rounded">
                            </div>
                            <label class="form-label">Tải hình mới (để trống nếu không đổi)</label>
                            <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(event)">
                            <small class="text-muted">Định dạng: JPG, PNG, GIF, WEBP. Tối đa 5MB</small>
                            <div class="mt-2">
                                <img id="preview" src="" style="max-width: 100%; max-height: 300px; display: none;" class="rounded">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Link (khi click vào hình)</label>
                            <input type="text" name="link" class="form-control" value="{{ old('link', $image->link) }}" placeholder="/products hoặc https://example.com">
                            <small class="text-muted">Có thể nhập URL nội bộ (/products) hoặc URL đầy đủ</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Thứ tự hiển thị</label>
                            <input type="number" name="order" class="form-control" value="{{ old('order', $image->order) }}" min="0">
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" name="is_active" class="form-check-input" id="isActive" {{ old('is_active', $image->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="isActive">
                                Hiển thị
                            </label>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Cập nhật
                            </button>
                            <a href="{{ route('admin.images.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle"></i> Hủy
                            </a>
                        </div>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function previewImage(event) {
        const preview = document.getElementById('preview');
        const file = event.target.files[0];
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endsection
