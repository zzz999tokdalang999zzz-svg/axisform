@extends('layouts.main')

@section('title', 'Đăng nhập')

@section('content')
<div class="container" style="padding: 60px 20px; text-align: center;">
    <div style="max-width: 500px; margin: 0 auto;">
        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="opacity: 0.3; margin-bottom: 20px;">
            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
            <polyline points="10 17 15 12 10 7"></polyline>
            <line x1="15" y1="12" x2="3" y2="12"></line>
        </svg>
        <h2 style="margin-bottom: 10px;">Đăng nhập</h2>
        <p style="color: #666; margin-bottom: 30px;">Vui lòng đăng nhập để tiếp tục</p>
        <button onclick="showAuthModal()" class="btn btn-primary" style="padding: 12px 40px; background: #1a1a1a; color: white; border: none; border-radius: 8px; font-size: 16px; cursor: pointer;">
            Mở form đăng nhập
        </button>
    </div>
</div>

<script>
    // Auto open modal on page load
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            if (typeof showAuthModal === 'function') {
                showAuthModal();
            }
        }, 300);
    });
</script>
@endsection
