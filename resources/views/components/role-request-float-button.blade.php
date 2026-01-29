{{-- Floating Role Request Button - Only show for logged-in customers --}}
@auth
    @if(Auth::check() && Auth::user()->role === 'customer')
        <a href="{{ route('role-request.create') }}" class="role-request-float-btn" title="Nâng cấp tài khoản">
            <svg width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"/>
                <path d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 4.995z"/>
            </svg>
            <span class="float-btn-text">Nâng cấp</span>
        </a>
    @endif
@endauth

<style>
    .role-request-float-btn {
        position: fixed;
        bottom: 100px;
        right: 30px;
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #f57c00 0%, #ff9800 100%);
        color: white;
        border-radius: 50%;
        box-shadow: 0 6px 20px rgba(245, 124, 0, 0.4);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        z-index: 9998;
        transition: all 0.3s ease;
        cursor: pointer;
        overflow: hidden;
        gap: 2px;
    }

    .role-request-float-btn:hover {
        width: 140px;
        border-radius: 30px;
        background: linear-gradient(135deg, #ff9800 0%, #ffa726 100%);
        box-shadow: 0 8px 25px rgba(245, 124, 0, 0.6);
        transform: translateY(-3px);
    }

    .role-request-float-btn svg {
        width: 24px;
        height: 24px;
        transition: all 0.3s ease;
    }

    .role-request-float-btn:hover svg {
        animation: pulse 0.6s infinite;
    }

    .float-btn-text {
        font-size: 11px;
        font-weight: 700;
        opacity: 0;
        max-height: 0;
        transition: all 0.3s ease;
        white-space: nowrap;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .role-request-float-btn:hover .float-btn-text {
        opacity: 1;
        max-height: 20px;
        margin-top: 2px;
    }

    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.1);
        }
    }

    /* Animation on page load */
    @keyframes bounce-in {
        0% {
            opacity: 0;
            transform: scale(0) translateY(100px);
        }
        50% {
            transform: scale(1.1) translateY(0);
        }
        100% {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }

    .role-request-float-btn {
        animation: bounce-in 0.6s ease-out 0.5s both;
    }

    /* Mobile responsive */
    @media (max-width: 768px) {
        .role-request-float-btn {
            width: 50px;
            height: 50px;
            bottom: 80px;
            right: 20px;
        }

        .role-request-float-btn svg {
            width: 20px;
            height: 20px;
        }

        .role-request-float-btn:hover {
            width: 120px;
        }

        .float-btn-text {
            font-size: 10px;
        }
    }

    /* Tooltip on hover (desktop only) */
    .role-request-float-btn::before {
        content: "Trở thành Seller/Partner";
        position: absolute;
        right: 70px;
        background: rgba(0, 0, 0, 0.8);
        color: white;
        padding: 8px 15px;
        border-radius: 8px;
        font-size: 13px;
        white-space: nowrap;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s ease;
    }

    .role-request-float-btn::after {
        content: "";
        position: absolute;
        right: 60px;
        border: 6px solid transparent;
        border-left-color: rgba(0, 0, 0, 0.8);
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s ease;
    }

    @media (min-width: 769px) {
        .role-request-float-btn:hover::before,
        .role-request-float-btn:hover::after {
            opacity: 0; /* Hide tooltip when expanded */
        }

        .role-request-float-btn:not(:hover)::before,
        .role-request-float-btn:not(:hover)::after {
            opacity: 1;
        }
    }
</style>
