<!DOCTYPE html>
<html lang="vi">
<head>
    @include('partials.sentry_browser')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@hasSection('title')@yield('title') - @endif {{ (config('center_brand.hosts', [])[strtolower(request()->getHost())] ?? [])['name'] ?? 'Edura' }} - Làm bài thi</title>
    @php
        $centerFavicon = setting('center.favicon_url') ?: '/images/logo_site.png';
        $faviconUrl = filter_var($centerFavicon, FILTER_VALIDATE_URL) ? $centerFavicon : asset(ltrim($centerFavicon, '/')) . '?v=2';
    @endphp
    <link rel="shortcut icon" id="center-favicon" href="{{ $faviconUrl }}" type="image/png">
    <link rel="icon" id="center-favicon-png" href="{{ $faviconUrl }}" type="image/png">
    <script>
        (function() {
            const fav = document.getElementById('center-favicon');
            const favPng = document.getElementById('center-favicon-png');

            @if(!filter_var($centerFavicon, FILTER_VALIDATE_URL))
                const fallbackUrl = "{{ asset('public/' . ltrim($centerFavicon, '/')) }}?v=2";
                const img = new Image();

                img.onerror = function() {
                    if (fav) {
                        fav.href = fallbackUrl;
                    }

                    if (favPng) {
                        favPng.href = fallbackUrl;
                    }
                };

                img.src = "{{ $faviconUrl }}";
            @endif
        })();
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; }
        html,
        body {
            margin: 0;
            min-height: 100%;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: #f8fafc;
            color: #1e293b;
        }
        a { color: inherit; }
        img { max-width: 100%; }
        .container-ud,
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
        }
        @media (max-width: 768px) {
            .container-ud,
            .container {
                padding: 0 16px;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    @yield('content')
    @yield('scripts')
</body>
</html>
