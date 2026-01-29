@extends('layouts.admin')

@section('title', 'Sửa Flash Sale')

@section('content')
<div class="admin-header">
    <div>
        <h1 class="admin-title">✏️ Sửa Flash Sale</h1>
        <p class="admin-subtitle">{{ $flashSale->product->ten_sanpham }}</p>
    </div>
    <a href="{{ route('admin.flash-sales.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Quay lại
    </a>
</div>

@if($errors->any())
<div class="alert alert-danger">
    <ul style="margin: 0; padding-left: 20px;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('admin.flash-sales.update', $flashSale->id) }}" method="POST">
    @csrf
    @method('PUT')
    
    <div class="admin-card" style="margin-bottom: 24px;">
        <h3 style="margin-bottom: 20px; color: #1a202c;">
            <i class="bi bi-box-seam"></i> Sản phẩm
        </h3>
        
        <div style="display: flex; align-items: center; gap: 16px; padding: 16px; background: #f7fafc; border-radius: 8px;">
            <img src="{{ $flashSale->product->anh_sanpham }}" 
                 alt="{{ $flashSale->product->ten_sanpham }}"
                 style="width: 80px; height: 80px; object-fit: cover; border-radius: 12px;">
            <div>
                <div style="font-weight: 700; font-size: 16px; color: #1a202c; margin-bottom: 4px;">
                    {{ $flashSale->product->ten_sanpham }}
                </div>
                <div style="color: #667eea; font-weight: 600; font-size: 15px;">
                    {{ number_format($flashSale->product->gia) }}₫
                </div>
            </div>
        </div>
    </div>
    
    <div class="admin-card" style="margin-bottom: 24px;">
        <h3 style="margin-bottom: 20px; color: #1a202c;">
            <i class="bi bi-percent"></i> Thiết lập giảm giá
        </h3>
        
        <div class="form-group">
            <label class="form-label">Phần trăm giảm giá *</label>
            <div style="position: relative;">
                <input type="number" 
                       name="discount_percentage" 
                       class="form-control" 
                       min="1" 
                       max="99" 
                       step="0.01"
                       value="{{ old('discount_percentage', $flashSale->discount_percentage) }}"
                       required
                       style="padding-right: 40px;">
                <span style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #718096; font-weight: 600;">%</span>
            </div>
            
            @php
                $originalPrice = $flashSale->product->gia;
                $discountedPrice = $flashSale->calculateDiscountedPrice($originalPrice);
            @endphp
            
            <div style="margin-top: 12px; padding: 12px; background: #f0fdf4; border-radius: 8px; border-left: 4px solid #10b981;">
                <div style="font-size: 13px; color: #065f46; margin-bottom: 4px;">Xem trước giá:</div>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <span style="text-decoration: line-through; color: #9ca3af; font-size: 15px;">
                        {{ number_format($originalPrice) }}₫
                    </span>
                    <span style="font-size: 20px; font-weight: 700; color: #10b981;">
                        {{ number_format($discountedPrice) }}₫
                    </span>
                    <span style="background: #10b981; color: white; padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: 600;">
                        -{{ number_format($flashSale->discount_percentage, 0) }}%
                    </span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="admin-card" style="margin-bottom: 24px;">
        <h3 style="margin-bottom: 20px; color: #1a202c;">
            <i class="bi bi-calendar-event"></i> Thời gian Flash Sale
        </h3>
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Thời gian bắt đầu *</label>
                    <input type="datetime-local" 
                           name="start_time" 
                           class="form-control" 
                           value="{{ old('start_time', $flashSale->start_time->format('Y-m-d\TH:i')) }}"
                           required>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="form-group">
                    <label class="form-label">Thời gian kết thúc *</label>
                    <input type="datetime-local" 
                           name="end_time" 
                           class="form-control" 
                           value="{{ old('end_time', $flashSale->end_time->format('Y-m-d\TH:i')) }}"
                           required>
                </div>
            </div>
        </div>
    </div>
    
    <div class="admin-card" style="margin-bottom: 24px;">
        <h3 style="margin-bottom: 20px; color: #1a202c;">
            <i class="bi bi-toggle-on"></i> Trạng thái
        </h3>
        
        <label class="checkbox-label">
            <input type="checkbox" name="is_active" {{ $flashSale->is_active ? 'checked' : '' }}>
            <span>Kích hoạt Flash Sale</span>
        </label>
    </div>
    
    <div class="form-actions">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-circle"></i> Cập nhật
        </button>
        <a href="{{ route('admin.flash-sales.index') }}" class="btn btn-secondary">Hủy</a>
    </div>
</form>

<style>
.row {
    display: flex;
    gap: 20px;
    margin: 0 -10px;
}

.col-md-6 {
    flex: 1;
    padding: 0 10px;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    font-weight: 500;
    color: #2d3748;
}

.checkbox-label input[type="checkbox"] {
    width: 20px;
    height: 20px;
    cursor: pointer;
}
</style>
@endsection
