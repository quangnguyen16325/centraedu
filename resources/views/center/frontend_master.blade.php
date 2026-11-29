<!DOCTYPE html>
<html lang="vi">

<head>
    @include('partials.sentry_browser')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $configuredCenterName = setting('center.name', 'Centra Edu');
        $configuredCenterTagline = setting('center.tagline', 'Nền tảng đào tạo thông minh & Tiếng Nhật ứng dụng');
        $defaultPageTitle = $websiteMeta['title'] ?? ($centerName . ' — ' . $centerTagline);
        $pageTitle = trim($__env->yieldContent('title', $defaultPageTitle));

        if ($configuredCenterName !== $centerName || $configuredCenterTagline !== $centerTagline) {
            $pageTitle = str_replace(
                [$configuredCenterName, $configuredCenterTagline],
                [$centerName, $centerTagline],
                $pageTitle
            );
        }
    @endphp
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="@yield('meta_desc', $websiteMeta['description'] ?? setting('center.tagline', 'Nền tảng đào tạo trực tuyến'))">
    @if(!empty($websiteMeta['keywords']))
        <meta name="keywords" content="{{ $websiteMeta['keywords'] }}">
    @endif
    <meta property="og:type" content="{{ $websiteMeta['ogType'] ?? 'website' }}">
    <meta property="og:site_name" content="{{ $centerName }}">
    <meta property="og:title" content="@yield('og_title', $pageTitle)">
    <meta property="og:description" content="@yield('og_description', $websiteMeta['description'] ?? setting('center.tagline', 'Nền tảng đào tạo trực tuyến'))">
    @if(!empty($websiteMeta['hasImage']))
        <meta property="og:image" content="{{ $websiteMeta['imageUrl'] }}">
        <meta name="twitter:card" content="{{ $websiteMeta['twitterCard'] }}">
        <meta name="twitter:image" content="{{ $websiteMeta['imageUrl'] }}">
    @else
        <meta name="twitter:card" content="{{ $websiteMeta['twitterCard'] ?? 'summary' }}">
    @endif
    <meta name="twitter:title" content="@yield('og_title', $pageTitle)">
    <meta name="twitter:description" content="@yield('og_description', $websiteMeta['description'] ?? setting('center.tagline', 'Nền tảng đào tạo trực tuyến'))">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @php
        $centerBase = ($is_center_domain ?? false) ? '' : '/center';
        $leadId = $leadId ?? null;
        $cartCount = $cartCount ?? 0;
        $centerLead = $centerLead ?? null;
        // Unified login: detect if user is a converted student
        $isConvertedStudent = session('is_center_sv') && session('masv');
        $hvBase = config('app.is_center') ? '/hoc-vien' : '/sv/center';
        $currentPath = trim(request()->path(), '/');
        $isCenterHomePage = $currentPath === '' || $currentPath === 'center';
        $hideGlobalNav = in_array($currentPath, ['center/test-online', 'test-online'], true)
            || str_starts_with($currentPath, 'center/test-online/')
            || (!empty($is_exam_domain) && ($currentPath === '' || $currentPath === 'center'));
        $hideExamFooter = str_starts_with($currentPath, 'center/test-online/')
            && !preg_match('#/nop$#', $currentPath);
    @endphp
    <link rel="shortcut icon" id="center-favicon" href="{{ $centerFaviconUrl }}" type="image/png">
    <link rel="icon" id="center-favicon-png" href="{{ $centerFaviconUrl }}" type="image/png">
    <script>
        (function () {
            const fav = document.getElementById('center-favicon');
            const favPng = document.getElementById('center-favicon-png');

            @if($centerFaviconFallbackUrl)
                const fallbackUrl = "{{ $centerFaviconFallbackUrl }}";
                const img = new Image();

                img.onerror = function () {
                    if (fav) {
                        fav.href = fallbackUrl;
                    }

                    if (favPng) {
                        favPng.href = fallbackUrl;
                    }
                };

                img.src = "{{ $centerFaviconUrl }}";
            @endif
        })();
    </script>
    <style>
        /* ─── DESIGN TOKENS ─── */
        :root {
            --footer-bg:
                {{ $centerThemeColors['footer_bg'] }}
            ;
            --primary:
                {{ $centerThemeColors['primary'] }}
            ;
            --primary-rgb: {{ $centerThemeRgb['primary'] }};
            --primary-dark:
                {{ $centerThemeColors['primary_dark'] }}
            ;
            --primary-light:
                {{ $centerThemeColors['primary_light'] }}
            ;
            --secondary:
                {{ $centerThemeColors['secondary'] }}
            ;
            --secondary-rgb: {{ $centerThemeRgb['secondary'] }};
            --accent:
                {{ $centerThemeColors['accent'] }}
            ;
            --accent-rgb: {{ $centerThemeRgb['accent'] }};
            --bg:
                {{ $centerThemeColors['bg'] }}
            ;
            --text:
                {{ $centerThemeColors['text'] }}
            ;
            --text-muted: var(--secondary);
            --text-light: rgba(var(--secondary-rgb), .75);
            --border: rgba(var(--secondary-rgb), .22);
            --card: #ffffff;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, .06);
            --shadow: 0 4px 12px rgba(0, 0, 0, .08);
            --shadow-lg: 0 20px 40px rgba(0, 0, 0, .12);
            --shadow-xl: 0 25px 50px rgba(0, 0, 0, .15);
            --radius: 12px;
            --radius-sm: 8px;
            --radius-lg: 16px;
            --transition: .25s cubic-bezier(.4, 0, .2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            max-width: 100%;
            overflow-x: hidden;
        }

        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        a {
            text-decoration: none;
            color: inherit;
            transition: var(--transition);
        }

        img {
            max-width: 100%;
        }

        /* ─── NAVBAR ─── */
        .ud-nav {
            background: rgba(255, 255, 255, 0.92);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
            height: 80px;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .ud-nav.scrolled {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
            background: rgba(255, 255, 255, 0.96);
            height: 72px;
        }

        .ud-nav-inner {
            width: 100%;
            min-width: 0;
            display: flex;
            align-items: center;
            height: 100%;
            padding: 0 24px;
            gap: 20px;
            position: relative;
        }

        .ud-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .ud-logo img {
            height: 52px;
            width: auto;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        .ud-logo:hover img {
            transform: scale(1.03);
        }

        .ud-logo-text {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
            font-size: 26px;
            font-weight: 800;
            line-height: 1;
        }

        /* Center Title (Logo-only/Exam mode) */
        .ud-center-title {
            display: none;
        }

        .ud-nav.is-logo-only .ud-center-title {
            display: block;
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 0.03em;
            white-space: nowrap;
            text-transform: uppercase;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: fadeIn 0.4s ease;
        }

        /* Modernized Contact Block */
        .ud-header-contact {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .ud-nav.is-logo-only .ud-header-contact {
            margin-left: auto;
        }

        .ud-contact-phone-block {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            justify-content: center;
            margin-right: 4px;
        }

        .ud-contact-phone-label {
            font-size: 10px;
            font-weight: 700;
            color: var(--text-muted);
            letter-spacing: 0.05em;
            line-height: 1.2;
            margin-bottom: 2px;
        }

        .ud-contact-phone-number {
            font-size: 16px;
            font-weight: 800;
            color: var(--primary);
            line-height: 1.2;
            transition: color 0.2s ease;
        }

        .ud-contact-phone-number:hover {
            color: var(--primary-dark);
        }

        .ud-contact-social-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(0, 0, 0, 0.04);
            box-shadow: var(--shadow-sm);
        }

        .ud-contact-social-btn.is-messenger {
            background: rgba(24, 119, 242, 0.07);
            color: #1877f2;
        }

        .ud-contact-social-btn.is-messenger:hover {
            background: #1877f2;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(24, 119, 242, 0.2);
        }

        .ud-nav-links {
            display: flex;
            gap: 4px;
            margin-left: 12px;
        }

        .ud-nav-links a {
            padding: 8px 16px;
            font-size: 14px;
            font-weight: 500;
            color: var(--text-muted);
            border-radius: var(--radius-sm);
            transition: var(--transition);
            white-space: nowrap;
            position: relative;
        }

        .ud-nav-links a:hover {
            color: var(--text);
            background: rgba(0, 0, 0, .04);
        }

        .ud-nav-links a.active {
            color: var(--primary);
            font-weight: 600;
        }

        .ud-nav-links a.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 16px;
            right: 16px;
            height: 2px;
            background: var(--primary);
            border-radius: 2px;
        }

        .ud-search {
            flex: 1;
            max-width: 440px;
            margin: 0 16px;
            position: relative;
        }

        .ud-search input {
            width: 100%;
            height: 42px;
            border: 2px solid var(--border);
            border-radius: 999px;
            padding: 0 16px 0 42px;
            font-size: 14px;
            background: #f9fafb;
            transition: var(--transition);
            outline: none;
            font-family: inherit;
        }

        .ud-search input:focus {
            border-color: var(--primary);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(var(--primary-rgb), .12);
        }

        .ud-search i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            font-size: 14px;
        }

        .ud-nav-right {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
            min-width: 0;
            margin-left: auto;
        }

        .ud-desktop-only {
            display: inline-flex;
        }

        .ud-cart {
            position: relative;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: var(--radius-sm);
            transition: var(--transition);
            color: var(--text-muted);
            font-size: 18px;
        }

        .ud-cart:hover {
            background: rgba(0, 0, 0, .04);
            color: var(--text);
        }

        .ud-cart-badge {
            position: absolute;
            top: 2px;
            right: 2px;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: var(--primary);
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-ud-outline {
            padding: 8px 18px;
            border: 2px solid var(--primary);
            color: var(--primary);
            font-size: 14px;
            font-weight: 600;
            border-radius: var(--radius-sm);
            transition: var(--transition);
            cursor: pointer;
            background: transparent;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .btn-ud-outline:hover {
            background: var(--primary);
            color: #fff;
        }

        .btn-ud-primary {
            padding: 8px 18px;
            background: var(--primary);
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            border: none;
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .btn-ud-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(var(--primary-rgb), .3);
        }

        .btn-ud-test-online {
            background: linear-gradient(135deg, #E60012, #C40010);
        }

        .btn-ud-test-online:hover {
            background: linear-gradient(135deg, #C40010, #8A000C);
            box-shadow: 0 4px 12px rgba(230, 0, 18, .3);
        }

        .btn-ud-test-online i {
            font-size: 14px;
        }

        /* ─── MOBILE MENU ─── */
        .ud-mobile-toggle {
            display: none;
            width: 40px;
            height: 40px;
            border: none;
            background: none;
            cursor: pointer;
            font-size: 20px;
            color: var(--text);
            border-radius: var(--radius-sm);
            transition: var(--transition);
        }

        .ud-mobile-toggle:hover {
            background: rgba(0, 0, 0, .04);
        }

        .ud-mobile-menu {
            display: none;
            position: fixed;
            top: 88px;
            left: 0;
            right: 0;
            background: #fff;
            border-bottom: 1px solid var(--border);
            box-shadow: var(--shadow-lg);
            z-index: 999;
            padding: 16px;
        }

        .ud-mobile-menu.show {
            display: block;
            animation: slideDown .3s ease;
        }

        .ud-mobile-menu a {
            display: block;
            padding: 12px 16px;
            font-size: 15px;
            font-weight: 500;
            color: var(--text);
            border-radius: var(--radius-sm);
        }

        .ud-mobile-menu a:hover {
            background: rgba(0, 0, 0, .04);
        }

        .ud-mobile-menu a.active {
            color: var(--primary);
            font-weight: 600;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ─── USER DROPDOWN ─── */
        .ud-user-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            border: none;
            transition: var(--transition);
        }

        .ud-user-btn:hover {
            opacity: .9;
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(var(--primary-rgb), .3);
        }

        .ud-dropdown {
            position: relative;
        }

        .ud-dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-xl);
            min-width: 240px;
            z-index: 999;
            overflow: hidden;
        }

        .ud-dropdown-menu.show {
            display: block;
            animation: fadeIn .2s ease;
        }

        .ud-dropdown-menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            font-size: 14px;
            color: var(--text);
            transition: var(--transition);
        }

        .ud-dropdown-menu a:hover {
            background: #f9fafb;
        }

        .ud-dropdown-menu a i {
            width: 16px;
            color: var(--text-muted);
        }

        .ud-dropdown-sep {
            border-top: 1px solid var(--border);
            margin: 4px 0;
        }

        /* ─── LAYOUT ─── */
        .container-ud,
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .section-ud,
        .section {
            padding: 56px 0;
        }

        .grid-4 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }

        @media(max-width:1024px) {
            .grid-4 {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media(max-width:1180px) {
            .ud-contact-phone-label {
                display: none;
            }

            .ud-contact-phone-number {
                font-size: 14px;
            }

            .ud-contact-social-btn {
                width: 32px;
                height: 32px;
                font-size: 14px;
            }
        }

        @media(max-width:992px) {
            .ud-contact-social-btn {
                display: none;
            }
        }

        @media(max-width:768px) {

            .grid-4,
            .grid-3 {
                grid-template-columns: repeat(2, 1fr);
            }

            .ud-search,
            .ud-nav-links,
            .ud-header-contact {
                display: none !important;
            }

            .ud-desktop-only {
                display: none !important;
            }

            .ud-mobile-toggle {
                display: flex !important;
                align-items: center;
                justify-content: center;
            }

            .ud-nav {
                height: 72px;
            }

            .ud-nav-inner {
                padding: 0 12px;
                gap: 10px;
            }

            .ud-logo {
                min-width: 0;
                margin-right: auto;
            }

            .ud-logo img {
                max-width: 180px;
                height: 48px;
            }

            .ud-logo-text {
                display: block;
                max-width: 180px;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
                font-size: 24px;
            }

            .ud-nav-right {
                gap: 6px;
            }

            .container-ud,
            .container {
                padding: 0 16px;
            }

            .section-ud,
            .section {
                padding: 36px 0;
            }
        }

        @media(max-width:480px) {

            .grid-4,
            .grid-3,
            .grid-2 {
                grid-template-columns: 1fr;
            }
        }

        .ud-nav.is-logo-only {
            height: 72px;
        }

        .ud-nav.is-logo-only .ud-nav-links,
        .ud-nav.is-logo-only .ud-search,
        .ud-nav.is-logo-only .ud-nav-right,
        .ud-nav.is-logo-only .ud-mobile-menu {
            display: none !important;
        }

        .ud-nav.is-logo-only .ud-nav-inner {
            justify-content: flex-start;
        }

        @media(max-width: 768px) {
            .ud-nav.is-logo-only .ud-center-title {
                display: none !important;
            }
        }

        /* ─── COURSE CARD (Udemy-style) ─── */
        .course-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
            transition: var(--transition);
            cursor: pointer;
            position: relative;
        }

        .course-card:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-4px);
            border-color: transparent;
        }

        .course-card-img {
            width: 100%;
            aspect-ratio: 16/9;
            object-fit: cover;
            background: linear-gradient(135deg, rgba(var(--primary-rgb), .06), rgba(var(--primary-rgb), .12));
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .course-card-img i {
            font-size: 36px;
            color: var(--primary-light);
            opacity: .6;
        }

        .course-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .course-card-body {
            padding: 16px 18px 20px;
        }

        .course-card-title {
            font-size: 15px;
            font-weight: 700;
            line-height: 1.4;
            margin-bottom: 6px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            color: var(--text);
        }

        .course-card-instructor {
            font-size: 12px;
            color: var(--text-light);
            margin-bottom: 6px;
        }

        .course-card-rating {
            display: flex;
            align-items: center;
            gap: 4px;
            margin-bottom: 8px;
        }

        .course-card-rating .score {
            font-size: 14px;
            font-weight: 700;
            color: #b45309;
        }

        .course-card-rating .stars {
            color: var(--accent);
            font-size: 12px;
        }

        .course-card-rating .count {
            font-size: 12px;
            color: var(--text-light);
        }

        .course-card-price {
            font-size: 17px;
            font-weight: 800;
            color: var(--text);
        }

        .course-card-price .old {
            font-size: 13px;
            font-weight: 400;
            color: var(--text-light);
            text-decoration: line-through;
            margin-left: 6px;
        }

        .course-card-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            z-index: 2;
        }

        .badge-bestseller {
            background: #ecfdf5;
            color: #065f46;
        }

        .badge-free {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-new {
            background: #dbeafe;
            color: #1e40af;
        }

        /* ─── GENERIC CARD (used by courses, programs, etc.) ─── */
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
            transition: var(--transition);
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .card:hover {
            box-shadow: var(--shadow-lg);
            transform: translateY(-3px);
            border-color: transparent;
        }

        a.card {
            cursor: pointer;
        }

        .card-img {
            width: 100%;
            aspect-ratio: 16/9;
            background: linear-gradient(135deg, rgba(var(--primary-rgb), .06), rgba(var(--primary-rgb), .12));
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .card-img i {
            font-size: 32px;
            color: var(--primary-light);
            opacity: .5;
        }

        .card-body {
            padding: 18px 20px;
        }

        .card-title {
            font-size: 16px;
            font-weight: 700;
            line-height: 1.4;
            margin-bottom: 6px;
            color: var(--text);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .card-meta {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        .card-meta i {
            margin-right: 3px;
            color: var(--primary-light);
        }

        /* ─── BADGES ─── */
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-success {
            background: #ecfdf5;
            color: #059669;
        }

        .badge-warning {
            background: #fef3c7;
            color: #d97706;
        }

        .badge-muted {
            background: #f3f4f6;
            color: #6b7280;
        }

        .badge-primary {
            background: rgba(var(--primary-rgb), .1);
            color: var(--primary);
        }

        .badge-danger {
            background: #fef2f2;
            color: #dc2626;
        }

        /* ─── BUTTONS ─── */
        .btn-solid {
            padding: 10px 22px;
            background: var(--primary);
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            border: none;
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-family: inherit;
        }

        .btn-solid:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(var(--primary-rgb), .3);
            color: #fff;
        }

        .btn-ghost {
            padding: 10px 22px;
            background: transparent;
            color: var(--primary);
            font-size: 14px;
            font-weight: 600;
            border: 2px solid var(--primary);
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-family: inherit;
        }

        .btn-ghost:hover {
            background: var(--primary);
            color: #fff;
        }

        /* ─── SECTION HEADER ─── */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .section-header h2 {
            font-size: 24px;
            font-weight: 800;
            color: var(--text);
            letter-spacing: -0.3px;
        }

        .section-header a {
            font-size: 14px;
            font-weight: 600;
            color: var(--primary);
        }

        .section-header a:hover {
            text-decoration: underline;
        }

        /* ─── CATEGORY PILLS ─── */
        .cat-pills {
            display: flex;
            gap: 8px;
            overflow-x: auto;
            padding-bottom: 8px;
            scrollbar-width: none;
        }

        .cat-pills::-webkit-scrollbar {
            display: none;
        }

        .cat-pill {
            padding: 8px 20px;
            border: 1px solid var(--border);
            border-radius: 999px;
            font-size: 14px;
            font-weight: 500;
            color: var(--text-muted);
            white-space: nowrap;
            transition: var(--transition);
            cursor: pointer;
            background: #fff;
        }

        .cat-pill:hover,
        .cat-pill.active {
            border-color: var(--primary);
            color: var(--primary);
            background: rgba(var(--primary-rgb), .06);
        }

        /* ─── STARS ─── */
        .stars {
            color: var(--accent);
            font-size: 14px;
            letter-spacing: 1px;
        }

        .stars .fa-star {
            color: var(--accent);
        }

        .stars .fa-star-o {
            color: #d1d5db;
        }

        /* ─── FLEX UTILITIES ─── */
        .flex {
            display: flex;
        }

        .arena-materials-float {
            position: fixed;
            max-width: calc(100vw - 32px);
            right: 24px;
            bottom: calc(24px + env(safe-area-inset-bottom, 0px));
            z-index: 900;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            min-height: 52px;
            padding: 12px 20px;
            border: 1px solid rgba(255, 255, 255, .3);
            border-radius: 99px;
            background: linear-gradient(120deg, var(--primary), var(--primary-dark));
            box-shadow: 0 8px 24px rgba(var(--primary-rgb), .25);
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: transform .2s ease, box-shadow .2s ease;
            animation: arenaMaterialsNudge 6s ease-in-out .6s infinite;
        }
        .arena-materials-float:hover, .arena-materials-float:focus-visible {
            animation: none;
        }
        @keyframes arenaMaterialsNudge {
            0%, 18%, 100% {
                transform: translateY(0) rotate(0);
            }
            3%, 9% {
                transform: translateY(-2px) rotate(-3deg);
            }
            6%, 12% {
                transform: translateY(-2px) rotate(3deg);
            }
            15% {
                transform: translateY(-1px) rotate(-1deg);
            }
        }
        .arena-materials-float__compact {
            display: none;
        }
        .arena-materials-float__label {
            white-space: nowrap;
        }
        .arena-materials-float > i {
            font-size: 23px;
        }
        .arena-materials-float:hover {
            color: #fff;
            text-decoration: none;
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(var(--primary-rgb), .3);
        }
        .arena-materials-float:focus-visible {
            outline: 3px solid var(--primary);
            outline-offset: 5px;
        }
        .arena-materials-float.arena-materials-float--compact {
            min-height: 48px;
            font-size: 13px;
            gap: 8px;
            padding: 8px 12px;
        }
        .arena-materials-float--compact > i {
            font-size: 20px;
        }
        .arena-materials-float__compact small {
            font-size: 11px;
            font-weight: 500;
            opacity: .9;
        }
        @media (max-width: 767px) {
            .arena-materials-float {
                right: 16px;
                bottom: calc(16px + env(safe-area-inset-bottom, 0px));
                min-height: 48px;
                padding: 10px 16px;
                font-size: 13px;
            }
            .arena-materials-float--compact .arena-materials-float__label {
                display: none;
            }
            .arena-materials-float--compact .arena-materials-float__compact {
                display: flex;
                flex-direction: column;
                gap: 2px;
                line-height: 1.2;
                text-align: left;
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .arena-materials-float {
                animation: none;
                transition: none;
            }
            .arena-materials-float:hover {
                transform: none;
            }
        }
        @media print {
            .arena-materials-float {
                display: none;
            }
        }

        .ud-footer {
            background: var(--footer-bg, var(--primary));
            color: var(--footer-text, #fecdd3);
            padding: 48px 24px 0;
            margin-top: 48px;
            border-top: 1px solid var(--footer-line, rgba(255, 255, 255, 0.15));
            position: relative;
            overflow: hidden;
        }

        .ud-footer::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(255, 255, 255, .01) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, .01) 1px, transparent 1px);
            background-size: 42px 42px;
            opacity: .3;
            pointer-events: none;
        }

        .ud-footer>* {
            position: relative;
            z-index: 1;
        }

        .ud-footer h4 {
            color: var(--footer-heading, #ffffff);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 16px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .ud-footer a {
            color: var(--footer-link, #ffe4e6);
            font-size: 13px;
            display: block;
            margin-bottom: 8px;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .ud-footer a:hover {
            color: var(--footer-link-hover, #fff);
            text-decoration: none;
        }

        .footer-top {
            max-width: 1280px;
            margin: 0 auto;
            padding-bottom: 28px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-top-inner {
            display: flex;
            flex-wrap: wrap;
            gap: 24px;
            align-items: center;
            justify-content: space-between;
        }

        .footer-newsletter {
            flex: 1;
            min-width: 280px;
        }

        .footer-newsletter h3 {
            color: #fff;
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 6px;
            letter-spacing: -0.02em;
        }

        .footer-newsletter p {
            font-size: 13px;
            color: #fca5a5;
            margin-bottom: 12px;
        }

        .footer-newsletter-form {
            display: flex;
            gap: 8px;
            max-width: 480px;
        }

        .footer-newsletter-form input {
            flex: 1;
            padding: 10px 14px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
            font-size: 13.5px;
            outline: none;
            font-family: inherit;
            transition: all 0.3s ease;
        }

        .footer-newsletter-form input::placeholder {
            color: #fca5a5;
        }

        .footer-newsletter-form input:focus {
            border-color: rgba(255, 255, 255, 0.5);
            background: rgba(255, 255, 255, 0.12);
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
        }

        .footer-newsletter-form button {
            padding: 10px 18px;
            background: #ffffff;
            color: var(--primary);
            border: none;
            border-radius: 8px;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            font-family: inherit;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .footer-newsletter-form button:hover {
            transform: translateY(-1px);
            background: #ffe4e6;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
        }

        .footer-apps {
            flex-shrink: 0;
        }

        .footer-apps-label {
            font-size: 11px;
            font-weight: 700;
            color: #fda4af;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .footer-apps-grid {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .footer-app-card {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 10px;
            padding: 8px 12px;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .footer-app-card:hover {
            transform: translateY(-1px);
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.25);
        }

        .footer-app-card__meta {
            text-align: left;
        }

        .footer-app-card__small {
            font-size: 8px;
            color: #fca5a5;
            line-height: 1;
            font-weight: 700;
        }

        .footer-app-card__title {
            font-size: 12px;
            font-weight: 700;
            color: #fff;
            line-height: 1.2;
        }

        .footer-grid {
            max-width: 1280px;
            margin: 0 auto;
            padding: var(--footer-grid-padding, 40px 0);
            display: grid;
            grid-template-columns: 1fr 1.6fr;
            gap: 60px;
            align-items: start;
        }

        .footer-brand-side {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .footer-brand__logo {
            display: inline-flex;
            align-items: center;
            background: var(--footer-logo-bg, #ffffff);
            padding: var(--footer-logo-padding, 10px 24px);
            border-radius: 12px;
            margin-bottom: 16px;
            transition: transform 0.2s ease;
            text-decoration: none;
        }

        .footer-brand__logo:hover {
            transform: translateY(-2px);
        }

        .footer-brand__logo img {
            height: 52px;
            object-fit: contain;
        }

        .footer-brand__logo span {
            font-size: 24px;
            font-weight: 900;
            color: var(--primary);
            letter-spacing: -0.5px;
        }

        .footer-company-title {
            font-size: 15px;
            font-weight: 800;
            color: var(--footer-heading, #fff);
            margin-bottom: 8px;
            letter-spacing: 0.03em;
            line-height: 1.4;
        }

        .footer-mst {
            font-size: 13px;
            color: var(--footer-muted, #fca5a5);
            line-height: 1.5;
            margin-bottom: 24px;
        }

        .footer-contact-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: var(--footer-contact-gap, 24px);
            width: 100%;
        }

        .footer-contact-card {
            background: var(--footer-card-bg, rgba(255, 255, 255, 0.04));
            border: 1px solid var(--footer-line, rgba(255, 255, 255, 0.08));
            border-radius: 12px;
            padding: 20px;
            display: flex;
            gap: 16px;
            align-items: flex-start;
            transition: background 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
        }

        .footer-contact-card:hover {
            background: var(--footer-card-hover, rgba(255, 255, 255, 0.07));
            border-color: var(--footer-card-border-hover, rgba(255, 255, 255, 0.15));
            transform: translateY(-2px);
        }

        .footer-contact-card.is-wide {
            grid-column: var(--footer-wide-column, span 2);
        }

        .footer-contact-icon {
            font-size: 20px;
            color: var(--footer-icon, #fca5a5);
            margin-top: 2px;
            flex-shrink: 0;
        }

        .footer-contact-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
            min-width: 0;
        }

        .footer-contact-label {
            font-size: 11px;
            text-transform: uppercase;
            font-weight: 800;
            letter-spacing: 0.05em;
            color: var(--footer-muted, rgba(255, 255, 255, 0.6));
        }

        .footer-contact-value {
            font-size: 13.5px;
            color: var(--footer-heading, #fff);
            line-height: 1.5;
            word-break: break-word;
        }

        .footer-contact-value a {
            color: var(--footer-link, #fff);
            text-decoration: none;
            transition: color 0.2s;
        }

        .footer-contact-value a:hover {
            color: var(--footer-link-hover, #fca5a5);
        }

        .footer-link-panel {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .footer-link-group h4,
        .footer-connect h4 {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 14px;
            letter-spacing: 0.02em;
            text-transform: uppercase;
        }

        .footer-link-group h4 i,
        .footer-connect h4 i {
            color: #ffffff;
            font-size: 13px;
        }

        .footer-link {
            display: flex !important;
            align-items: center;
            gap: 6px;
            color: #ffe4e6 !important;
            margin-bottom: 8px !important;
            font-size: 13px;
        }

        .footer-link i {
            width: 10px;
            color: #ffffff;
            font-size: 10px;
            opacity: 0.8;
            transition: transform 0.2s ease;
        }

        .footer-link:hover {
            color: #fff !important;
        }

        .footer-link:hover i {
            color: #fff;
            transform: translateX(2px);
        }

        .footer-socials {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .f-social {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            background: var(--footer-social-bg, transparent) !important;
            border: var(--footer-social-border, none) !important;
            width: 32px;
            height: 32px;
        }

        .f-social i {
            font-size: 22px;
            transition: transform 0.2s ease;
        }

        .f-social:hover i {
            transform: scale(1.2);
        }

        .f-social.is-facebook i {
            color: #1877f2 !important;
        }

        .f-social.is-youtube i {
            color: var(--footer-youtube, #ffffff) !important;
        }

        .f-social.is-instagram i {
            color: #e4405f !important;
        }

        .footer-cert-label {
            font-size: 11px;
            color: #fda4af;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            font-weight: 700;
        }

        .footer-cert-stack {
            display: flex;
            flex-direction: row;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .footer-cert-card,
        .footer-cert-card--dmca {
            display: flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 6px;
            padding: 6px 10px;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .footer-cert-card:hover,
        .footer-cert-card--dmca:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.25);
            transform: translateY(-1px);
        }

        .footer-cert-card__small {
            font-size: 8px;
            color: #fca5a5;
            font-weight: 700;
            line-height: 1.1;
        }

        .footer-cert-card__title {
            font-size: 11px;
            font-weight: 700;
            color: #fff;
            line-height: 1.2;
        }

        .footer-cert-card__text {
            font-size: 11px;
            font-weight: 700;
            color: #ffe4e6;
        }

        .footer-bottom {
            max-width: 1280px;
            margin: 0 auto;
            border-top: 1px solid var(--footer-line, rgba(255, 255, 255, 0.1));
            padding: 20px 0;
            text-align: center;
        }

        .footer-bottom p {
            color: var(--footer-muted, #fca5a5);
            font-size: 13px;
        }

        @media(max-width:1180px) {
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
        }

        @media(max-width:768px) {
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .footer-contact-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .footer-contact-card.is-wide {
                grid-column: span 1;
            }
        }

        .ud-footer--light {
            --footer-text: #475569;
            --footer-heading: #1e293b;
            --footer-muted: #64748b;
            --footer-link: var(--primary);
            --footer-link-hover: var(--primary-dark);
            --footer-line: #f0e2e5;
            --footer-card-bg: #fff;
            --footer-card-hover: #fff8f8;
            --footer-card-border-hover: rgba(var(--primary-rgb), .25);
            --footer-icon: var(--primary);
            --footer-logo-bg: transparent;
            --footer-logo-padding: 0;
            --footer-contact-gap: 14px;
            --footer-grid-padding: 8px 0 32px;
            --footer-wide-column: auto;
            --footer-social-bg: #fff;
            --footer-social-border: 1px solid #f0e2e5;
            --footer-youtube: #e60012;
            padding-top: 36px;
            margin-top: 0;
        }

        .ud-footer--light .footer-grid {
            grid-template-columns: minmax(220px, .85fr) minmax(0, 1.6fr);
            gap: 40px;
        }

        .ud-footer--light .footer-company-title {
            font-size: 13px;
            letter-spacing: 0;
        }

        .ud-footer--light .footer-mst {
            font-size: 12px;
            line-height: 1.8;
        }

        .ud-footer--light .footer-contact-icon {
            display: grid;
            place-items: center;
            width: 36px;
            height: 36px;
            margin: 0;
            border-radius: 10px;
            background: rgba(var(--primary-rgb), .06);
            font-size: 16px;
        }

        .ud-footer--light .footer-contact-value {
            font-size: 13px;
            line-height: 1.7;
        }

        .ud-footer--light .f-social {
            display: inline-flex;
            width: 38px;
            height: 38px;
            margin: 0;
            border-radius: 10px;
        }

        .ud-footer--light .f-social i {
            font-size: 18px;
        }

        .ud-footer--light a:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 4px;
        }

        @media(max-width:900px) {
            .ud-footer--light .footer-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 24px;
            }
        }

        @media(max-width:768px) {
            .ud-footer--light {
                padding: 28px 20px 0;
            }
            .ud-footer--light .footer-contact-card {
                padding: 16px;
                gap: 12px;
            }
            .ud-footer--light .footer-bottom {
                padding-bottom: 88px;
            }
        }

        /* ─── ANIMATIONS ─── */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(16px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-in {
            animation: fadeIn .5s cubic-bezier(.4, 0, .2, 1) both;
        }

        .animate-in:nth-child(2) {
            animation-delay: .06s;
        }

        .animate-in:nth-child(3) {
            animation-delay: .12s;
        }

        .animate-in:nth-child(4) {
            animation-delay: .18s;
        }

        .animate-in:nth-child(5) {
            animation-delay: .24s;
        }

        .animate-in:nth-child(6) {
            animation-delay: .30s;
        }

        /* ─── TEST ONLINE POPUP ─── */
        .ud-test-popup {
            position: fixed;
            right: 24px;
            bottom: 24px;
            width: min(380px, calc(100vw - 32px));
            z-index: 1200;
            border-radius: 22px;
            background: linear-gradient(145deg, #3D0007 0%, #8A000C 55%, #E60012 100%);
            color: #fff;
            box-shadow: 0 28px 60px rgba(5, 46, 22, .34);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, .16);
            opacity: 0;
            transform: translateY(18px) scale(.96);
            pointer-events: none;
            transition: opacity .28s ease, transform .28s ease;
        }

        .ud-test-popup.show {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }

        .ud-test-popup__inner {
            position: relative;
            padding: 24px 22px 22px;
        }

        .ud-test-popup__glow {
            position: absolute;
            top: -48px;
            right: -32px;
            width: 160px;
            height: 160px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .14);
            filter: blur(4px);
        }

        .ud-test-popup__close {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 34px;
            height: 34px;
            border: none;
            border-radius: 999px;
            background: rgba(255, 255, 255, .14);
            color: #fff;
            cursor: pointer;
            font-size: 14px;
            transition: var(--transition);
        }

        .ud-test-popup__close:hover {
            background: rgba(255, 255, 255, .24);
            transform: rotate(90deg);
        }

        .ud-test-popup__badge {
            position: relative;
            z-index: 1;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .14);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .ud-test-popup__badge-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #facc15;
            box-shadow: 0 0 0 0 rgba(250, 204, 21, .55);
            animation: ud-test-pulse 1.8s infinite;
        }

        @keyframes ud-test-pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(250, 204, 21, .55);
            }

            70% {
                box-shadow: 0 0 0 12px rgba(250, 204, 21, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(250, 204, 21, 0);
            }
        }

        .ud-test-popup__title {
            position: relative;
            z-index: 1;
            margin: 14px 0 8px;
            font-size: 28px;
            line-height: 1.1;
            font-weight: 900;
            letter-spacing: -.03em;
        }

        .ud-test-popup__desc {
            position: relative;
            z-index: 1;
            font-size: 14px;
            line-height: 1.65;
            color: rgba(255, 255, 255, .84);
            margin-bottom: 18px;
            max-width: 300px;
        }

        .ud-test-popup__actions {
            position: relative;
            z-index: 1;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .ud-test-popup__cta {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 48px;
            padding: 0 18px;
            border-radius: 14px;
            background: #fff;
            color: #8A000C;
            font-size: 15px;
            font-weight: 900;
            box-shadow: 0 10px 24px rgba(0, 0, 0, .14);
        }

        .ud-test-popup__cta:hover {
            color: #14532d;
            transform: translateY(-1px);
        }

        .ud-test-popup__secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 48px;
            padding: 0 16px;
            border-radius: 14px;
            background: rgba(255, 255, 255, .12);
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            font-family: inherit;
        }

        .ud-test-popup__secondary:hover {
            background: rgba(255, 255, 255, .2);
        }

        @media(max-width:768px) {
            .btn-ud-test-online {
                padding: 10px 16px;
                font-size: 14px;
            }

            .ud-test-popup {
                right: 16px;
                bottom: 16px;
                width: calc(100vw - 24px);
            }

            .ud-test-popup__inner {
                padding: 20px 18px 18px;
            }

            .ud-test-popup__title {
                font-size: 24px;
                padding-right: 28px;
            }

            .ud-test-popup__desc {
                max-width: none;
            }

            .ud-test-popup__actions {
                flex-direction: column;
            }

            .ud-test-popup__cta,
            .ud-test-popup__secondary {
                width: 100%;
            }
        }

        /* ─── UTILITY ─── */
        .text-primary {
            color: var(--primary) !important;
        }

        .fw-700 {
            font-weight: 700;
        }

        .fw-800 {
            font-weight: 800;
        }

        .mb-0 {
            margin-bottom: 0;
        }

        /* ─── SELECTION COLOR ─── */
        ::selection {
            background: rgba(var(--accent-rgb), .15);
            color: var(--text);
        }
    </style>
    @yield('styles')
</head>

<body>
    {{-- ═══ NAVBAR ═══ --}}
    <nav class="ud-nav {{ $hideGlobalNav ? 'is-logo-only' : '' }}" id="udNav">
        <div class="ud-nav-inner">
            <a href="{{ $centerBase ?: '/' }}" class="ud-logo">
                @if($centerLogo)
                    <img src="{{ $centerLogo }}" alt="{{ $centerName }}" data-fallback-src="{{ $centerLogoFallback }}"
                        onerror="
                                if (!this.dataset.fallbackTried && this.dataset.fallbackSrc) {
                                    this.dataset.fallbackTried = '1';
                                    this.src = this.dataset.fallbackSrc;
                                    return;
                                }
                                this.style.display='none';
                                this.nextElementSibling.style.display='inline-block';
                            ">
                    <span class="ud-logo-text" style="display:none">{{ $centerName }}</span>
                @else
                    <span class="ud-logo-text">{{ $centerName }}</span>
                @endif
            </a>

            <div class="ud-center-title">
                {{ $centerName }}
            </div>

            <div class="ud-header-contact" aria-label="Thông tin liên hệ">
                <div class="ud-contact-phone-block">
                    <span class="ud-contact-phone-label">TƯ VẤN MIỄN PHÍ</span>
                    <a href="tel:19006868" class="ud-contact-phone-number">1900.6868</a>
                </div>
                <a href="{{ config('center_brand.exam_materials_url') }}"
                    class="ud-contact-social-btn is-messenger" title="Hỗ trợ trực tuyến Centra Edu">
                    <i class="fa-brands fa-facebook-messenger"></i>
                </a>
            </div>

            <div class="ud-nav-links">
                <a href="{{ $centerBase }}/khoa-hoc"
                    class="{{ request()->is(($centerBase ? 'center/' : '') . 'khoa-hoc*') ? 'active' : '' }}">Khóa học</a>
                <a href="{{ $centerBase }}/khoa-hoc-mien-phi"
                    class="{{ request()->is('*mien-phi*') ? 'active' : '' }}">Miễn phí</a>
            </div>

            <div class="ud-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Tìm kiếm khóa học..." id="udSearchInput" data-course-search
                    onkeydown="if(event.key==='Enter')window.location='{{ $centerBase }}/khoa-hoc?search='+this.value">
            </div>

            <div class="ud-nav-right">
                {{-- Cart --}}
                <a href="{{ $centerBase }}/gio-hang" class="ud-cart" title="Giỏ hàng">
                    <i class="fa-solid fa-cart-shopping"></i>
                    @if($cartCount > 0)
                        <span class="ud-cart-badge">{{ $cartCount }}</span>
                    @endif
                </a>

                @if($leadId || $isConvertedStudent)
                    {{-- Logged in (lead and/or student) --}}
                    @php
                        $lead = $centerLead;
                        $displayName = $lead->ho_ten ?? (session('hodem_sv', '') . ' ' . session('ten_sv', '')) ?? 'User';
                        $displayEmail = $lead->email ?? session('email', '');
                        $displayAvatar = $lead->avatar_url ?? null;
                    @endphp
                    @if($isConvertedStudent)
                        <a href="{{ $hvBase }}" class="btn-ud-primary ud-desktop-only"
                            style="padding:7px 14px;font-size:13px;gap:5px" title="Vào portal học tập">
                            <i class="fa-solid fa-graduation-cap"></i> Vào học
                        </a>
                    @endif
                    <a href="{{ $centerBase }}/test-online" class="btn-ud-primary btn-ud-test-online ud-desktop-only"
                        title="Vào khu vực kiểm tra trực tuyến">
                        <i class="fa-solid fa-laptop-file"></i> Kiểm tra trực tuyến
                    </a>
                    <div class="ud-dropdown">
                        <button class="ud-user-btn" onclick="this.nextElementSibling.classList.toggle('show')" {{ $displayAvatar ? 'style=padding:0;overflow:hidden' : '' }}>
                            @if($displayAvatar)
                                <img src="{{ $displayAvatar }}"
                                    style="width:100%;height:100%;object-fit:cover;border-radius:50%">
                            @else
                                {{ strtoupper(mb_substr(trim($displayName) ?: 'U', 0, 1)) }}
                            @endif
                        </button>
                        <div class="ud-dropdown-menu" id="udUserMenu">
                            <div style="padding:14px 18px;border-bottom:1px solid var(--border)">
                                <div style="font-weight:600;font-size:14px">{{ $displayName }}</div>
                                <div style="font-size:12px;color:var(--text-light)">{{ $displayEmail }}</div>
                                @if($isConvertedStudent)
                                    <div style="margin-top:6px"><span
                                            style="display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:20px;background:#ecfdf5;color:#059669;font-size:11px;font-weight:600"><i
                                                class="fa-solid fa-check-circle"></i> Học viên — {{ session('masv') }}</span>
                                    </div>
                                @endif
                            </div>
                            @if($isConvertedStudent)
                                <a href="{{ $hvBase }}" style="color:var(--primary);font-weight:600"><i
                                        class="fa-solid fa-graduation-cap"></i> Portal học tập</a>
                            @endif
                            <a href="{{ $centerBase }}/ho-so?tab=learning"><i class="fa-solid fa-book-open"></i> Học tập của
                                tôi</a>
                            <a href="{{ $centerBase }}/ho-so?tab=profile"><i class="fa-solid fa-user"></i> Hồ sơ</a>
                            <a href="{{ $centerBase }}/don-hang"><i class="fa-solid fa-receipt"></i> Đơn hàng</a>
                            <div class="ud-dropdown-sep"></div>
                            <a href="{{ $centerBase }}/dang-xuat" style="color:#ef4444"><i
                                    class="fa-solid fa-right-from-bracket"></i> Đăng xuất</a>
                        </div>
                    </div>
                @else
                    <a href="{{ $centerBase }}/dang-nhap" class="btn-ud-outline ud-desktop-only"
                        style="padding:7px 16px;font-size:13px">Đăng nhập</a>
                    <a href="{{ $centerBase }}/dang-ky" class="btn-ud-primary ud-desktop-only"
                        style="padding:7px 16px;font-size:13px">Đăng ký</a>
                    <a href="{{ $centerBase }}/test-online" class="btn-ud-primary btn-ud-test-online ud-desktop-only"
                        title="Vào khu vực kiểm tra trực tuyến">
                        <i class="fa-solid fa-laptop-file"></i> Kiểm tra trực tuyến
                    </a>
                @endif

                {{-- Mobile toggle --}}
                <button class="ud-mobile-toggle"
                    onclick="document.getElementById('udMobileMenu').classList.toggle('show'); this.querySelector('i').classList.toggle('fa-bars'); this.querySelector('i').classList.toggle('fa-xmark');">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>

    @unless($hideGlobalNav)
        {{-- Mobile menu --}}
        <div class="ud-mobile-menu" id="udMobileMenu">
            <a href="tel:19006868"><i class="fa-solid fa-phone" style="margin-right:8px;color:var(--primary)"></i>
                Hotline: 1900 6868</a>
            <a href="{{ config('center_brand.exam_materials_url') }}" target="_blank" rel="noopener"><i
                    class="fa-brands fa-facebook-messenger" style="margin-right:8px;color:#1877f2"></i> Nhắn tin
                Facebook</a>
            <a href="{{ $centerBase }}/khoa-hoc" class="{{ request()->is('*khoa-hoc*') ? 'active' : '' }}"><i
                    class="fa-solid fa-play-circle" style="margin-right:8px;color:var(--primary)"></i> Khóa học</a>
            <a href="{{ $centerBase }}/khoa-hoc-mien-phi"><i class="fa-solid fa-gift"
                    style="margin-right:8px;color:var(--primary)"></i> Miễn phí</a>
            <a href="{{ $centerBase }}/test-online"
                style="background:linear-gradient(135deg,#E60012,#C40010);color:#fff;font-weight:800;font-size:16px;padding-top:14px;padding-bottom:14px"><i
                    class="fa-solid fa-laptop-file" style="margin-right:8px;color:#fff"></i> Kiểm tra trực tuyến</a>
            @if($leadId || $isConvertedStudent)
                @if($isConvertedStudent)
                    <a href="{{ $hvBase }}"><i class="fa-solid fa-graduation-cap" style="margin-right:8px;color:var(--primary)"></i>
                        Vào học</a>
                @endif
                <a href="{{ $centerBase }}/ho-so?tab=learning"><i class="fa-solid fa-book-open"
                        style="margin-right:8px;color:var(--primary)"></i> Học tập của tôi</a>
                <a href="{{ $centerBase }}/ho-so?tab=profile"><i class="fa-solid fa-user"
                        style="margin-right:8px;color:var(--primary)"></i> Hồ sơ</a>
                <a href="{{ $centerBase }}/don-hang"><i class="fa-solid fa-receipt"
                        style="margin-right:8px;color:var(--primary)"></i> Đơn hàng</a>
                <a href="{{ $centerBase }}/dang-xuat" style="color:#dc2626;font-weight:700"><i
                        class="fa-solid fa-right-from-bracket" style="margin-right:8px;color:#dc2626"></i> Đăng xuất</a>
            @else
                <a href="{{ $centerBase }}/dang-nhap"><i class="fa-solid fa-right-to-bracket"
                        style="margin-right:8px;color:var(--primary)"></i> Đăng nhập</a>
                <a href="{{ $centerBase }}/dang-ky"><i class="fa-solid fa-user-plus"
                        style="margin-right:8px;color:var(--primary)"></i> Đăng ký</a>
            @endif
            <div style="padding:8px 16px;margin-top:8px;border-top:1px solid var(--border)">
                <input type="text" placeholder="Tìm kiếm khóa học..." data-course-search
                    style="width:100%;padding:10px 14px;border:1px solid var(--border);border-radius:var(--radius-sm);font-size:14px;outline:none"
                    onkeydown="if(event.key==='Enter')window.location='{{ $centerBase }}/khoa-hoc?search='+this.value">
            </div>
        </div>
    @endunless

    {{-- ═══ CONTENT ═══ --}}
    @yield('content')

    @hasSection('exam_materials_floating')
        <a class="arena-materials-float @hasSection('exam_materials_mobile_caption') arena-materials-float--compact @endif" href="{{ config('center_brand.exam_materials_url') }}" target="_blank" rel="noopener noreferrer" aria-label="@yield('exam_materials_label', 'Nhận tài liệu') qua Messenger (mở tab mới)">
            <i class="fa-brands fa-facebook-messenger" aria-hidden="true"></i>
            <span class="arena-materials-float__label">@yield('exam_materials_label', 'Nhận tài liệu')</span>
            @hasSection('exam_materials_mobile_caption')
                <span class="arena-materials-float__compact" aria-hidden="true">
                    <span>Nhận tài liệu</span>
                    <small>@yield('exam_materials_mobile_caption')</small>
                </span>
            @endif
        </a>
    @endif

    @if($isCenterHomePage && !isset($arenaRounds))
        <div id="udTestOnlinePopup" class="ud-test-popup" aria-live="polite">
            <div class="ud-test-popup__inner">
                <div class="ud-test-popup__glow"></div>
                <button type="button" class="ud-test-popup__close" aria-label="Đóng gợi ý kiểm tra trực tuyến"
                    onclick="closeTestOnlinePopup(true)">
                    <i class="fa-solid fa-xmark"></i>
                </button>
                <div class="ud-test-popup__badge">
                    <span class="ud-test-popup__badge-dot"></span>
                    Bài kiểm tra
                </div>
                <div class="ud-test-popup__title">Kiểm tra trực tuyến</div>
                <div class="ud-test-popup__desc">Mở nhanh khu vực làm bài kiểm tra để bạn nhìn rõ hơn và vào đề ngay khi
                    cần.</div>
                <div class="ud-test-popup__actions">
                    <a href="{{ $centerBase }}/test-online" class="ud-test-popup__cta">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        Vào bài kiểm tra
                    </a>
                    <button type="button" class="ud-test-popup__secondary" onclick="closeTestOnlinePopup(true)">Để
                        sau</button>
                </div>
            </div>
        </div>
    @endif

    {{-- ═══ FOOTER ═══ --}}
    @unless($hideExamFooter)
        <footer class="ud-footer{{ 'light' === $centerFooterVariant ? ' ud-footer--light' : '' }}">
            {{-- ── MAIN FOOTER GRID ── --}}
            <div class="footer-grid">
                {{-- Brand info side --}}
                <div class="footer-brand-side">
                    <a href="{{ $centerBase ?: '/' }}" class="footer-brand__logo">
                        @if($centerLogo)
                            <img src="{{ $centerLogo }}" alt="{{ $centerName }}" data-fallback-src="{{ $centerLogoFallback }}"
                                onerror="
                                        if (!this.dataset.fallbackTried && this.dataset.fallbackSrc) {
                                            this.dataset.fallbackTried = '1';
                                            this.src = this.dataset.fallbackSrc;
                                            return;
                                        }
                                        this.style.display='none';
                                        this.nextElementSibling.style.display='inline-block';
                                    ">
                            <span style="display:none">{{ $centerName }}</span>
                        @else
                            <span>{{ $centerName }}</span>
                        @endif
                    </a>
                    <div class="footer-company-title">HỌC VIỆN ĐÀO TẠO THÔNG MINH CENTRA EDU</div>
                    <div class="footer-mst">
                        Hệ thống quản lý học tập & luyện thi tích hợp trợ lý AI cá nhân hóa — Phiên bản học thuật & triển khai thực tế.
                    </div>
                    <div class="footer-socials">
                        <a href="#centra-edu-facebook"
                            class="f-social is-facebook" aria-label="Facebook Centra Edu"><i
                                class="fa-brands fa-facebook-f"></i></a>
                        <a href="#centra-edu-youtube"
                            class="f-social is-youtube" aria-label="YouTube Centra Edu"><i
                                class="fa-brands fa-youtube"></i></a>
                        <a href="#centra-edu-instagram" class="f-social is-instagram"
                            aria-label="Instagram Centra Edu"><i class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>

                {{-- Contact card grid side --}}
                <div class="footer-contact-grid">
                    <div class="footer-contact-card is-wide">
                        <i class="fa-solid fa-building footer-contact-icon"></i>
                        <div class="footer-contact-info">
                            <span class="footer-contact-label">Cơ sở Đào tạo Chính</span>
                            <span class="footer-contact-value">Khu Đô thị Công nghệ & Giáo dục Centra, Đường Trần Đại Nghĩa, Quận Ngũ Hành Sơn, Đà Nẵng</span>
                        </div>
                    </div>
                    <div class="footer-contact-card">
                        <i class="fa-solid fa-location-dot footer-contact-icon"></i>
                        <div class="footer-contact-info">
                            <span class="footer-contact-label">Email hỗ trợ</span>
                            <span class="footer-contact-value">support@centra-edu.vn</span>
                        </div>
                    </div>
                    <div class="footer-contact-card">
                        <i class="fa-solid fa-phone footer-contact-icon"></i>
                        <div class="footer-contact-info">
                            <span class="footer-contact-label">Hotline</span>
                            <span class="footer-contact-value"><a href="tel:19006868">1900 6868</a></span>
                        </div>
                    </div>
                    <div class="footer-contact-card">
                        <i class="fa-solid fa-clock footer-contact-icon"></i>
                        <div class="footer-contact-info">
                            <span class="footer-contact-label">Giờ làm việc</span>
                            <span class="footer-contact-value">Thứ 2 – thứ 7: 8h00 – 20h30</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── BOTTOM BAR ── --}}
            <div class="footer-bottom">
                <p>{{ $centerFooterText }}</p>
            </div>
        </footer>
    @endunless

    <script>
        // Close dropdown on outside click
        document.addEventListener('click', function (e) {
            if (!e.target.closest('.ud-dropdown')) {
                document.querySelectorAll('.ud-dropdown-menu').forEach(m => m.classList.remove('show'));
            }
            if (!e.target.closest('.ud-mobile-toggle') && !e.target.closest('.ud-mobile-menu')) {
                var mm = document.getElementById('udMobileMenu');
                if (mm) mm.classList.remove('show');
            }
        });
        // Navbar scroll shadow
        window.addEventListener('scroll', function () {
            var nav = document.getElementById('udNav');
            if (nav) nav.classList.toggle('scrolled', window.scrollY > 10);
        });

        // Handle bfcache to ensure UI updates after login/logout when navigating back
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });

        document.querySelectorAll('[data-course-search]').forEach(function (input) {
            let timer = null;

            input.addEventListener('input', function () {
                clearTimeout(timer);
                const keyword = this.value.trim();

                timer = setTimeout(function () {
                    if (keyword.length < 2) return;

                    window.location.href = '{{ $centerBase }}/khoa-hoc?search=' + encodeURIComponent(keyword);
                }, 500);
            });
        });

        (function () {
            const storageKey = 'centerPreservedScroll';
            const trackedActions = [
                '/gio-hang/them/',
                '/gio-hang/xoa/',
                '/khoa-hoc/',
                '/wishlist/toggle',
                '/reviews'
            ];

            function currentUrlKey() {
                return window.location.pathname + window.location.search;
            }

            function shouldPreserve(form) {
                const method = (form.getAttribute('method') || 'GET').toUpperCase();
                const action = form.getAttribute('action') || '';

                return method === 'POST' && trackedActions.some(function (pattern) {
                    return action.indexOf(pattern) !== -1;
                });
            }

            function saveScroll() {
                sessionStorage.setItem(storageKey, JSON.stringify({
                    url: currentUrlKey(),
                    y: window.scrollY || window.pageYOffset || 0
                }));
            }

            document.addEventListener('submit', function (event) {
                if (event.target && shouldPreserve(event.target)) {
                    saveScroll();
                }
            }, true);

            const saved = sessionStorage.getItem(storageKey);
            if (!saved) return;

            try {
                const state = JSON.parse(saved);
                if (state.url !== currentUrlKey()) return;

                sessionStorage.removeItem(storageKey);
                requestAnimationFrame(function () {
                    window.scrollTo({ top: state.y, left: 0, behavior: 'auto' });
                    setTimeout(function () {
                        window.scrollTo({ top: state.y, left: 0, behavior: 'auto' });
                    }, 80);
                });
            } catch (error) {
                sessionStorage.removeItem(storageKey);
            }
        })();

        @if($isCenterHomePage && !isset($arenaRounds))
            (function () {
                const popup = document.getElementById('udTestOnlinePopup');
                const storageKey = 'centerTestOnlinePopupDismissedAt';

                if (!popup) {
                    return;
                }

                window.closeTestOnlinePopup = function (remember) {
                    popup.classList.remove('show');

                    if (!remember) {
                        return;
                    }

                    try {
                        localStorage.setItem(storageKey, String(Date.now()));
                    } catch (error) {
                    }
                };

                try {
                    const dismissedAt = parseInt(localStorage.getItem(storageKey) || '0', 10);
                    const twelveHours = 12 * 60 * 60 * 1000;

                    if (dismissedAt && (Date.now() - dismissedAt) < twelveHours) {
                        return;
                    }
                } catch (error) {
                }

                setTimeout(function () {
                    popup.classList.add('show');
                }, 900);
            })();
        @endif
    </script>
    @yield('scripts')
</body>

</html>
