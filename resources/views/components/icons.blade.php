{{-- SVG Icon Helper Component --}}
{{-- Usage: @include('components.icons', ['icon' => 'search']) --}}

@switch($icon ?? '')
    @case('search')
        <svg width="{{ $width ?? 20 }}" height="{{ $height ?? 20 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" {{ $class ?? '' }}>
            <circle cx="11" cy="11" r="8"></circle>
            <path d="M21 21l-4.35-4.35"></path>
        </svg>
        @break
    @case('heart')
        <svg width="{{ $width ?? 24 }}" height="{{ $height ?? 24 }}" viewBox="0 0 24 24" fill="currentColor" {{ $class ?? '' }}>
            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
        </svg>
        @break
    @case('cart')
        <svg width="{{ $width ?? 24 }}" height="{{ $height ?? 24 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" {{ $class ?? '' }}>
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
        </svg>
        @break
    @case('user')
        <svg width="{{ $width ?? 24 }}" height="{{ $height ?? 24 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" {{ $class ?? '' }}>
            <circle cx="12" cy="12" r="10"></circle>
            <circle cx="12" cy="10" r="3"></circle>
            <path d="M6.168 18.849A4 4 0 0 1 10 16h4a4 4 0 0 1 3.834 2.855"></path>
        </svg>
        @break
    @case('dashboard')
        <svg width="{{ $width ?? 20 }}" height="{{ $height ?? 20 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" {{ $class ?? '' }}>
            <rect x="3" y="3" width="7" height="7"></rect>
            <rect x="14" y="3" width="7" height="7"></rect>
            <rect x="14" y="14" width="7" height="7"></rect>
            <rect x="3" y="14" width="7" height="7"></rect>
        </svg>
        @break
    @case('package')
        <svg width="{{ $width ?? 20 }}" height="{{ $height ?? 20 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" {{ $class ?? '' }}>
            <line x1="16.5" y1="9.4" x2="7.5" y2="4.21"></line>
            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
            <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
            <line x1="12" y1="22.08" x2="12" y2="12"></line>
        </svg>
        @break
    @case('boxes')
        <svg width="{{ $width ?? 20 }}" height="{{ $height ?? 20 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" {{ $class ?? '' }}>
            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
            <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
            <line x1="12" y1="22.08" x2="12" y2="12"></line>
        </svg>
        @break
    @case('people')
        <svg width="{{ $width ?? 20 }}" height="{{ $height ?? 20 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" {{ $class ?? '' }}>
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
            <circle cx="9" cy="7" r="4"></circle>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
        </svg>
        @break
    @case('logout')
        <svg width="{{ $width ?? 20 }}" height="{{ $height ?? 20 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" {{ $class ?? '' }}>
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
            <polyline points="16 17 21 12 16 7"></polyline>
            <line x1="21" y1="12" x2="9" y2="12"></line>
        </svg>
        @break
    @case('login')
        <svg width="{{ $width ?? 20 }}" height="{{ $height ?? 20 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" {{ $class ?? '' }}>
            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
            <polyline points="10 17 15 12 10 7"></polyline>
            <line x1="15" y1="12" x2="3" y2="12"></line>
        </svg>
        @break
    @case('register')
        <svg width="{{ $width ?? 20 }}" height="{{ $height ?? 20 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" {{ $class ?? '' }}>
            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
            <circle cx="8.5" cy="7" r="4"></circle>
            <line x1="20" y1="8" x2="20" y2="14"></line>
            <line x1="23" y1="11" x2="17" y2="11"></line>
        </svg>
        @break
    @case('wishlist')
        <svg width="{{ $width ?? 20 }}" height="{{ $height ?? 20 }}" viewBox="0 0 24 24" fill="currentColor" {{ $class ?? '' }}>
            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
        </svg>
        @break
    @case('file-check')
        <svg width="{{ $width ?? 20 }}" height="{{ $height ?? 20 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" {{ $class ?? '' }}>
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
            <polyline points="14 2 14 8 20 8"></polyline>
            <polyline points="10 19 13 22 20 15"></polyline>
        </svg>
        @break
    @case('upgrade')
        <svg width="{{ $width ?? 20 }}" height="{{ $height ?? 20 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" {{ $class ?? '' }}>
            <circle cx="12" cy="12" r="10"></circle>
            <path d="M12 8v8m-4-4h8"></path>
        </svg>
        @break
    @default
        <svg width="{{ $width ?? 20 }}" height="{{ $height ?? 20 }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" {{ $class ?? '' }}>
            <circle cx="12" cy="12" r="10"></circle>
        </svg>
@endswitch
