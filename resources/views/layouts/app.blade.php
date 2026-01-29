

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Preconnect to external domains -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://res.cloudinary.com">
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="https://res.cloudinary.com">
    
    <link rel="icon" type="image/png" href="{{ asset('img/logoweb011.png') }}">
    <title>@yield('title', 'Axis & Form')</title>
    
    <!-- Preload critical CSS -->
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></noscript>
    
    <!-- Bootstrap Icons - deferred -->
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css"></noscript>
    
    <style>
        /* Critical CSS - Inline for fast render */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        }
        html {
            margin: 0;
            padding: 0;
        }
        /* Force sticky header */
        .header {
            position: sticky !important;
            top: 0 !important;
            z-index: 9999 !important;
        }
        /* Quick View button optimization */
        .btn-quick-view {
            opacity: 1 !important;
            visibility: visible !important;
            transform: translateX(-50%) translateY(0) !important;
            background: rgba(0, 113, 133, 0.9) !important;
            color: white !important;
            will-change: transform, opacity;
        }
        /* Image lazy loading placeholder */
        img[loading="lazy"] {
            background: #f0f0f0;
        }
        /* Prevent layout shift */
        img {
            max-width: 100%;
            height: auto;
        }
    </style>
    
    @stack('styles')
    
    @php
        $publicPath = public_path();
        $viteHot = file_exists($publicPath . DIRECTORY_SEPARATOR . 'hot');
        $viteManifest = file_exists($publicPath . DIRECTORY_SEPARATOR . 'build' . DIRECTORY_SEPARATOR . 'manifest.json');
    @endphp
    @if($viteHot || $viteManifest)
        @vite(['resources/js/app.js'])
    @endif

</head>
<body>
    @include('header')
    @yield('content')
    @include('footer')
    @include('components.role-request-float-button')
    
    <!-- Bootstrap 5 JS Bundle - Deferred for better performance -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
    
    @stack('scripts')
</body>
</html>