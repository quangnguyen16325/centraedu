<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        @hasSection('title')
            @yield('title') -
        @endif {{ setting('center.name', 'Centra Edu') }} - Trung tâm đào tạo
    </title>
    <?php
    $centerFavicon = setting('center.favicon_url') ?: '/images/centra/favicon-centra-edu.png';
    $faviconUrl = filter_var($centerFavicon, FILTER_VALIDATE_URL) ? $centerFavicon : asset(ltrim($centerFavicon, '/')) . '?v=3';
    $primaryColor = setting('center.primary_color', '#1E3A8A');
    $primaryDark = setting('center.primary_dark', '#172554');
    $primaryLight = setting('center.primary_light', '#3B82F6');
    $assetBase = (env('APP_ENV') === 'local' || empty(env('CDN_URL')))
        ? rtrim(asset(''), '/')
        : rtrim(env('CDN_URL'), '/') . '/public';

    $hex = str_replace('#', '', $primaryColor);

    if (3 == strlen($hex)) {
        $r = hexdec(substr($hex, 0, 1) . substr($hex, 0, 1));
        $g = hexdec(substr($hex, 1, 1) . substr($hex, 1, 1));
        $b = hexdec(substr($hex, 2, 1) . substr($hex, 2, 1));
    } else {
        $r = hexdec(substr($hex, 0, 2) ?: '0');
        $g = hexdec(substr($hex, 2, 2) ?: '0');
        $b = hexdec(substr($hex, 4, 2) ?: '0');
    }
    ?>
    <link rel="shortcut icon" id="center-favicon" href="{{ $faviconUrl }}" type="image/png">
    <link rel="icon" id="center-favicon-png" href="{{ $faviconUrl }}" type="image/png">
    <script>
        (function() {
            const fav = document.getElementById('center-favicon');
            const favPng = document.getElementById('center-favicon-png');
            <?php if (!filter_var($centerFavicon, FILTER_VALIDATE_URL)) { ?>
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
            <?php } ?>
        })();
    </script>
    @hasSection('disable_auto_refresh')
    @else
        <meta http-equiv="refresh" content="3600">
    @endif
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/v4-shims.min.css" rel="stylesheet">
    <link href="<?php echo env('CDN_URL'); ?>/public/vendor/nprogress/nprogress.css" rel="stylesheet">
    <link href="<?php echo env('CDN_URL'); ?>/public/vendor/iCheck/skins/flat/green.css" rel="stylesheet">
    <link href="<?php echo env('CDN_URL'); ?>/public/vendor/bootstrap-progressbar/css/bootstrap-progressbar-3.3.4.min.css"
        rel="stylesheet">
    <link href="<?php echo env('CDN_URL'); ?>/public/vendor/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
    <link href="<?php echo env('CDN_URL'); ?>/public/vendor/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo env('CDN_URL'); ?>/public/vendor/datatables.net-buttons-bs/css/buttons.bootstrap.min.css"
        rel="stylesheet">
    <link href="<?php echo env('CDN_URL'); ?>/public/vendor/datatables.net-fixedheader-bs/css/fixedHeader.bootstrap.min.css"
        rel="stylesheet">
    <link href="<?php echo env('CDN_URL'); ?>/public/vendor/datatables.net-responsive-bs/css/responsive.bootstrap.min.css"
        rel="stylesheet">
    <link href="<?php echo env('CDN_URL'); ?>/public/vendor/datatables.net-scroller-bs/css/scroller.bootstrap.min.css"
        rel="stylesheet">
    @if(View::hasSection('class_setup_asset_fix'))
        <script src="{{ in_array(request()->getHost(), ['kotora.edu.vn', 'www.kotora.edu.vn'], true) ? '/public/vendor' : '/vendor' }}/jquery/dist/jquery.min.js"></script>
    @else
        <script src="//ajax.aspnetcdn.com/ajax/jQuery/jquery-3.2.1.min.js"></script>
        <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
    @endif
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link href="<?php echo env('CDN_URL'); ?>/public/gv/build/css/custom.min.css" rel="stylesheet">
    <link href="<?php echo env('CDN_URL'); ?>/public/css/custom.css" rel="stylesheet">
    <link href="/css/modern-overlay.css" rel="stylesheet">
    <link rel="stylesheet" href="/css/center-form-button.css?v=2">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        (function() {
            try {
                if (localStorage.getItem('center_sidebar_legacy') === 'true') {
                    document.documentElement.classList.add('center-sidebar-legacy-active');
                }
            } catch {
                document.documentElement.classList.remove('center-sidebar-legacy-active');
            }
        })();
    </script>
    <style>
        html.center-sidebar-legacy-active #sidebar-menu-v2 { display: none !important; }
        html:not(.center-sidebar-legacy-active) #sidebar-menu-v1 { display: none !important; }

        .left_col #sidebar-menu {
            margin-top: 64px !important;
        }

        .top_nav .nav.toggle {
            display: flex;
            align-items: center;
            height: 100%;
            margin: 0;
            padding: 0;
            width: auto;
        }

        .center-header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0;
            border: 0;
            background: transparent;
            box-shadow: none;
        }

        .center-header-notification {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-sizing: border-box;
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            border-radius: 12px;
            background: rgba(var(--primary-rgb), 0.07);
            color: var(--primary-color);
            font-size: 16px;
            text-decoration: none;
            transition: background .15s ease, transform .15s ease;
        }

        .center-header-notification:hover,
        .center-header-notification:focus-visible {
            background: rgba(var(--primary-rgb), 0.14);
            color: var(--primary-dark);
            outline: 0;
            text-decoration: none;
        }

        .center-header-notification:active {
            transform: scale(.94);
        }

        .center-header-actions::after {
            content: none;
        }

        .center-toggle-switch {
            position: relative;
            display: inline-block;
            width: 36px;
            height: 20px;
            margin: 0;
            cursor: pointer;
        }
        .center-toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        .center-toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: #cbd5e1;
            transition: .2s;
            border-radius: 20px;
        }
        .center-toggle-slider:before {
            position: absolute;
            content: "";
            height: 14px;
            width: 14px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .2s;
            border-radius: 50%;
        }
        .center-toggle-switch input:checked + .center-toggle-slider {
            background-color: var(--primary-color, #1E3A8A);
        }
        .center-toggle-switch input:checked + .center-toggle-slider:before {
            transform: translateX(16px);
        }
    </style>
</head>

@php
    $centerRole = session('center_user_role');
    $centerUserName = $centerRole
        ? (session('center_user_name') ?: session('email') ?: session('emailtrungtam', 'Admin'))
        : (session('emailtrungtam') ?: 'admin');
    $centerRoleLabel = $centerRole
        ? (session('center_user_role_label') ?: \App\Constants\CenterUserRoleConstants::getLabel($centerRole))
        : 'CENTER';
    $centerAccessSummary = session('center_user_access_summary') ?: \App\Constants\CenterUserRoleConstants::getAccessSummary($centerRole);
    $isCenterAdminRole = !$centerRole || $centerRole === \App\Constants\CenterUserRoleConstants::ROLE_ADMIN;
    $isCenterCtvRole = $centerRole === \App\Constants\CenterUserRoleConstants::ROLE_CTV;
    $isCenterMentorRole = $centerRole === \App\Constants\CenterUserRoleConstants::ROLE_COVAN;
@endphp
<body class="nav-md {{ $centerRole ? 'center-role-' . $centerRole : 'center-role-system-admin' }}">
    <style>
        :root {
            --primary-color: {{ $primaryColor }};
            --primary-dark: {{ $primaryDark }};
            --primary-light: {{ $primaryLight }};
            --primary-rgb: {{ $r }}, {{ $g }}, {{ $b }};
            --center-sidebar-width: 250px;
        }

        body,
        .container-fluid.body,
        .container.body {
            background: #f4f7fe !important;
            font-family: 'Inter', sans-serif !important;
        }

        .left_col,
        .left_col.scroll-view {
            overflow-x: hidden !important;
        }

        .left_col.scroll-view {
            overflow-y: auto !important;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .left_col.scroll-view::-webkit-scrollbar {
            display: none;
        }

        .menu_section {
            margin-bottom: 6px;
        }

        .menu_section h3 {
            font-size: 10px !important;
            letter-spacing: 1.2px !important;
            text-transform: uppercase !important;
            font-weight: 700 !important;
            padding: 10px 15px 6px !important;
            margin: 0 !important;
            color: rgba(255, 255, 255, 0.5) !important;
        }

        .main_menu_side {
            padding: 0 8px 0 8px !important;
        }

        .nav.side-menu>li>a {
            font-size: 13px !important;
            padding: 8px 24px 8px 18px !important;
            transition: all .15s ease !important;
            margin: 2px 0 !important;
            border-radius: 5px !important;
            color: #334155 !important;
        }

        .nav.side-menu>li>a>i {
            width: 18px !important;
            text-align: center;
            margin-right: 4px;
            font-size: 13px;
            color: inherit;
        }

        .nav.side-menu>li>a.sidebar-dropdown-toggle {
            display: flex !important;
            align-items: center !important;
            position: relative !important;
            width: 100% !important;
            padding-right: 35px !important;
        }

        .nav.side-menu>li>a.sidebar-dropdown-toggle .fa-chevron-down,
        .nav.side-menu>li>a.sidebar-dropdown-toggle .fa-chevron-up {
            font-size: 8px !important;
            width: 8px !important;
            height: 8px !important;
            line-height: 8px !important;
            text-align: center !important;
            position: absolute !important;
            right: 15px !important;
            top: calc(50% - 4px) !important;
            transform: none !important;
            transform-origin: center center !important;
            float: none !important;
            margin: 0 !important;
            transition: transform 200ms cubic-bezier(0.22, 1, 0.36, 1) !important;
        }

        .nav.side-menu>li.active>a.sidebar-dropdown-toggle .fa-chevron-down,
        .nav.side-menu>li.active>a.sidebar-dropdown-toggle .fa-chevron-up {
            transform: rotate(180deg) !important;
            transition: transform 240ms cubic-bezier(0.22, 1, 0.36, 1) !important;
        }

        .nav.child_menu>li>a {
            font-size: 12.5px !important;
            padding: 8px 10px 8px 42px !important;
            color: #1e293b !important;
            font-weight: normal !important;
            border-radius: 5px !important;
            margin: 2px 0 !important;
            transition: all 0.2s;
        }

        .nav.child_menu>li>a:hover,
        .nav.child_menu>li.active>a {
            background: #f1f5f9 !important;
            color: #1e293b !important;
            font-weight: normal !important;
        }

        .nav.side-menu>li.active>a {
            text-shadow: none !important;
            box-shadow: none !important;
        }

        .nav.side-menu>li.current-page,
        .nav.side-menu>li.active,
        .nav.child_menu>li.current-page,
        .nav.child_menu>li.active {
            border-right: none !important;
        }

        .nav.child_menu li {
            padding-left: 0px !important;
        }

        .profile.clearfix {
            display: flex !important;
            align-items: flex-start !important;
            gap: 12px !important;
            padding: 10px 15px 12px !important;
            margin: 56px 0 0 0 !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
        }

        .profile .profile_pic {
            width: 36px !important;
            height: 36px !important;
            flex-shrink: 0 !important;
            float: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .profile .profile_pic .profile_img {
            width: 36px !important;
            height: 36px !important;
            border-radius: 50% !important;
            background: linear-gradient(135deg, var(--primary-dark), var(--primary-color)) !important;
            color: #fff !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-weight: 600 !important;
            font-size: 15px !important;
            border: none !important;
            margin: 0 !important;
            padding: 0 !important;
            float: none !important;
        }

        .profile .profile_info {
            margin-left: 0 !important;
            padding: 0 !important;
            float: none !important;
            flex: 1 !important;
            min-width: 0 !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: center !important;
            text-align: left !important;
            min-height: 36px !important;
            height: auto !important;
        }

        .profile .profile_info span {
            display: block !important;
            font-size: 11px !important;
            line-height: 1.1 !important;
            color: rgba(255, 255, 255, 0.45) !important;
            font-weight: 500 !important;
            margin: 0 !important;
            padding: 0 !important;
            text-align: left !important;
        }

        .profile .profile_info h2 {
            font-size: 13px !important;
            line-height: 1.2 !important;
            color: #fff !important;
            margin: 2px 0 0 0 !important;
            padding: 0 !important;
            font-weight: 600 !important;
            text-align: left !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            white-space: nowrap !important;
        }

        .profile .profile_info a {
            font-size: 13px !important;
            text-decoration: none !important;
            color: #fff !important;
            text-align: left !important;
        }

        .profile.clearfix+br {
            display: none;
        }

        .col-md-3.left_col {
            background: #ffffff !important;
            border-right: 1px solid #e2e8f0 !important;
        }

        .left_col.scroll-view {
            background: #ffffff !important;
        }

        .nav_title {
            background: #ffffff !important;
            border-bottom: none !important;
            border-right: 1px solid #e2e8f0 !important;
        }

        .site_title,
        .site_title span,
        .site_title i {
            color: #1e293b !important;
        }

        .profile.clearfix {
            border-bottom: 1px solid #e2e8f0 !important;
        }

        .profile .profile_info span {
            color: #64748b !important;
        }

        .profile .profile_info h2 {
            color: #0f172a !important;
        }

        .menu_section h3 {
            color: #94a3b8 !important;
            text-shadow: none !important;
        }

        .nav.side-menu>li>a {
            color: #334155 !important;
        }

        .nav.side-menu>li>a i {
            color: #64748b !important;
        }

        .nav.side-menu>li>a:hover {
            background: #f1f5f9 !important;
            color: #0f172a !important;
        }

        .nav.side-menu>li.active>a {
            background: rgba(var(--primary-rgb, 30, 58, 138), 0.08) !important;
            color: var(--primary-color, #1E3A8A) !important;
            font-weight: 700 !important;
        }

        .nav.side-menu>li.active>a i {
            color: var(--primary-color, #1E3A8A) !important;
        }

        .nav.side-menu>li.current-page>a {
            background: rgba(var(--primary-rgb, 30, 58, 138), 0.08) !important;
            color: var(--primary-color, #1E3A8A) !important;
            font-weight: 700 !important;
        }

        .nav.side-menu>li.current-page>a i {
            color: var(--primary-color, #1E3A8A) !important;
        }

        .nav.child_menu {
            background: #ffffff !important;
        }

        .nav.child_menu>li>a {
            color: #334155 !important;
            padding-left: 42px !important;
            font-weight: 500 !important;
            transition: all 0.15s ease !important;
        }

        .nav.child_menu>li>a:hover,
        .nav.child_menu>li.active>a {
            background: rgba(var(--primary-rgb, 30, 58, 138), 0.04) !important;
            color: var(--primary-color, #1E3A8A) !important;
            font-weight: 600 !important;
        }

        .nav-md ul.nav.child_menu li.current-page a,
        .nav.child_menu>li.current-page>a {
            background: rgba(var(--primary-rgb, 30, 58, 138), 0.08) !important;
            color: var(--primary-color, #1E3A8A) !important;
            font-weight: 700 !important;
            text-shadow: none !important;
        }

        .nav.child_menu>li.current-page {
            background: none !important;
        }

        .nav-md ul.nav.child_menu li:before {
            top: 50% !important;
            transform: translateY(-50%) !important;
            margin-top: 0 !important;
            left: 23px !important;
            background: #94a3b8 !important;
        }

        .nav-md ul.nav.child_menu li.current-page:before {
            background: var(--primary-color, #1E3A8A) !important;
        }

        /* Center admin brand badge */
        .center-badge {
            display: inline-block;
            padding: 2px 8px;
            background: linear-gradient(135deg, #172554, #1E3A8A);
            border-radius: 6px;
            font-size: 10px;
            font-weight: 600;
            color: #fff;
            margin-left: 8px;
            letter-spacing: 0.5px;
        }

        .profile .profile_info .center-profile-role{display:block!important;max-width:100%;margin-top:3px!important;padding:0!important;background:transparent!important;color:#64748b!important;font-size:10px!important;font-weight:600!important;line-height:1.3!important;white-space:normal!important;overflow:visible!important;text-overflow:clip!important}
        .main_menu_side a.center-menu-disabled{opacity:.42!important;cursor:not-allowed!important;filter:grayscale(1)}
        .main_menu_side a.center-menu-disabled:hover{background:transparent!important;color:inherit!important;transform:none!important;box-shadow:none!important}
        .main_menu_side li.center-menu-group-disabled>a.sidebar-dropdown-toggle,
        .main_menu_side li.center-menu-group-disabled.active>a.sidebar-dropdown-toggle,
        .main_menu_side li.center-menu-group-disabled.current-page>a.sidebar-dropdown-toggle{background:#f8fafc!important;color:#94a3b8!important;text-shadow:none!important;box-shadow:none!important;opacity:.72!important;filter:grayscale(1)}
        .main_menu_side li.center-menu-group-disabled>a.sidebar-dropdown-toggle:hover{background:#f8fafc!important;color:#94a3b8!important;transform:none!important;box-shadow:none!important}
        .main_menu_side li.center-menu-group-disabled>.child_menu>li,
        .main_menu_side li.center-menu-group-disabled>.child_menu>li.current-page,
        .main_menu_side li.center-menu-group-disabled>.child_menu>li.active{background:transparent!important;border:0!important}
        .main_menu_side li.center-menu-group-disabled>.child_menu a{background:transparent!important;color:#94a3b8!important;font-weight:400!important}
        body.center-role-trungtam_ctv a.center-access-disabled{opacity:.46!important;cursor:not-allowed!important;filter:grayscale(1);transform:none!important;box-shadow:none!important}
        body.center-role-trungtam_ctv form.center-access-disabled button[type="submit"]{opacity:.46!important;cursor:not-allowed!important;filter:grayscale(1)}
        body.center-role-trungtam_covan a.center-access-disabled{opacity:.46!important;cursor:not-allowed!important;filter:grayscale(1);transform:none!important;box-shadow:none!important}
        body.center-role-trungtam_covan form.center-access-disabled button[type="submit"]{opacity:.46!important;cursor:not-allowed!important;filter:grayscale(1)}
        .center-account-role{display:flex;align-items:flex-start;gap:10px;padding:10px 16px;background:#f8fafc;border-top:1px solid #eef2f7;border-bottom:1px solid #eef2f7}
        .center-account-role>i{margin-top:2px;color:var(--primary-color)}
        .center-account-role strong{display:block;color:#1e293b;font-size:12px}.center-account-role span{display:block;margin-top:2px;color:#64748b;font-size:11px}
        .center-access-summary{margin:0;padding:10px 16px 10px 34px;color:#475569;font-size:11px;line-height:1.45}.center-access-summary li+li{margin-top:4px}
        .center-mentor-scope-note{display:flex;gap:8px;margin:12px 10px;padding:10px;border:1px solid rgba(var(--primary-rgb),.16);border-radius:8px;background:rgba(var(--primary-rgb),.06);color:#475569;font-size:11px;line-height:1.45}.center-mentor-scope-note i{margin-top:2px;color:var(--primary-color)}
        .right_col h1,
        .right_col h2,
        .right_col h3,
        .right_col h4,
        .right_col h5,
        .right_col h6,
        .modal h1,
        .modal h2,
        .modal h3,
        .modal h4,
        .modal h5,
        .modal h6 {
            color: inherit;
        }

        .modal-content {
            border-radius: 16px !important;
            border: none !important;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3) !important;
        }

        .modal-header {
            border-radius: 16px 16px 0 0 !important;
            padding: 16px 20px !important;
            background: #f8fafc;
            color: #1e293b;
            border-bottom: 1px solid #e2e8f0 !important;
        }

        .modal-header .modal-title {
            font-weight: 600 !important;
            font-size: 16px !important;
        }

        .modal-header .modal-title,
        .modal-header h4,
        .modal-header h5,
        .modal-header .close,
        .modal-header .close span {
            color: inherit;
            opacity: 1;
            text-shadow: none;
        }

        .modal-body {
            padding: 20px !important;
        }

        .modal-footer {
            border-top: 1px solid #e2e8f0 !important;
            padding: 12px 20px !important;
        }

        .nav.side-menu>li>a {
            margin: 2px 0px !important;
        }

        /* Fix select/dropdown text clipping */
        select.form-control {
            -webkit-appearance: menulist !important;
            -moz-appearance: menulist !important;
            appearance: menulist !important;
            height: auto !important;
            min-height: 38px;
            padding: 6px 28px 6px 12px !important;
            line-height: 1.4 !important;
            white-space: normal !important;
            text-overflow: ellipsis;
            overflow: visible !important;
        }

        select.form-control option {
            padding: 4px 8px;
            white-space: normal !important;
            word-wrap: break-word;
        }

        .right_col {
            background: #f4f7fe !important;
            min-height: calc(100vh - 52px) !important;
            padding: 75px 20px 20px !important;
            margin-left: var(--center-sidebar-width) !important;
            width: auto !important;
            position: relative;
            display: flow-root !important;
        }

        .col-md-3.left_col {
            width: var(--center-sidebar-width) !important;
            position: fixed !important;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 100;
            background: #ffffff !important;
            padding: 0 !important;
            border-right: 1px solid #e2e8f0 !important;
        }

        .left_col.scroll-view {
            position: absolute !important;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100% !important;
            height: 100% !important;
            background: #ffffff !important;
        }

        .nav_title {
            width: var(--center-sidebar-width) !important;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 101;
            background: #ffffff !important;
            border-bottom: none !important;
            border-right: 1px solid #e2e8f0 !important;
        }

        .top_nav {
            margin-left: var(--center-sidebar-width) !important;
            width: auto !important;
            position: fixed;
            top: 0;
            right: 0;
            left: 0;
            z-index: 99;
        }

        footer {
            background: #f4f7fe !important;
            padding: 15px 20px !important;
            margin-left: var(--center-sidebar-width) !important;
            border-top: none !important;
            height: 52px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
        }

        footer .pull-right {
            float: none !important;
            color: #64748b !important;
            font-size: 13px !important;
            font-weight: 500 !important;
            margin: 0 !important;
        }

        @media (max-width: 991px) {
            .right_col {
                margin-left: 0 !important;
                width: 100% !important;
                padding-top: 72px !important;
            }

            .top_nav {
                margin-left: 0 !important;
            }

            footer {
                margin-left: 0 !important;
                justify-content: center !important;
            }
        }

        .site_title {
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
            height: 64px !important;
            padding-left: 15px !important;
            color: #fff !important;
            text-decoration: none !important;
        }

        .site_title i {
            border: none !important;
            border-radius: 0 !important;
            padding: 0 !important;
            margin: 0 !important;
            font-size: 20px !important;
            color: #fff !important;
            background: none !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            height: 100% !important;
        }

        .site_title span {
            color: #fff !important;
            font-weight: 600 !important;
            font-size: 18px !important;
            display: inline-flex !important;
            align-items: center !important;
            height: 100% !important;
            line-height: 1 !important;
        }

        .nav-sm .site_title {
            padding-left: 0 !important;
            justify-content: center !important;
        }

        .nav-sm .site_title i {
            font-size: 24px !important;
        }

        .nav-sm .site_title span {
            display: none !important;
        }

        .pg-btn-primary,
        .vl-btn-add,
        .vl-btn-submit,
        .vl-confirm-btn.confirm,
        .mh-btn-red,
        .wz-btn-primary {
            background: linear-gradient(135deg, #172554, #1E3A8A) !important;
            box-shadow: 0 4px 12px rgba(30, 58, 138, 0.3) !important;
        }

        .wz-btn-primary:hover {
            box-shadow: 0 8px 24px rgba(var(--primary-rgb), 0.4) !important;
        }

        .pg-btn-success,
        .pg-btn-success:focus,
        .pg-btn-success:active {
            background: #ffffff !important;
            border: 1.5px solid #1E3A8A !important;
            color: #1E3A8A !important;
            box-shadow: none !important;
            text-shadow: none !important;
        }

        .pg-btn-success:hover {
            background: rgba(30, 58, 138, 0.05) !important;
            border-color: #1E3A8A !important;
            color: #1E3A8A !important;
        }

        .dtl-tab.active,
        .vl-tab-bar button.active,
        .vl-nav a.active,
        .vl-tab.active {
            color: var(--primary-color) !important;
            border-bottom-color: var(--primary-color) !important;
        }

        .dtl-tab:hover,
        .vl-tab-bar button:hover,
        .pg-name:hover,
        .cd-quick-link:hover,
        .bt-action-btn.view:hover,
        .mh-lectures i,
        .mh-stat i,
        .mh-comp-icon,
        .mh-card-actions button:hover,
        .mh-card-actions a:hover,
        .mh-session-head .title .idx {
            color: var(--primary-color) !important;
        }

        .cd-quick-link:hover {
            border-color: var(--primary-light) !important;
            background: rgba(var(--primary-rgb), 0.05) !important;
            color: var(--primary-color) !important;
        }

        .pg-btn-outline:hover {
            border-color: var(--primary-light) !important;
            color: var(--primary-color) !important;
        }

        .pg-icon {
            background: linear-gradient(135deg, rgba(var(--primary-rgb), 0.1), rgba(var(--primary-rgb), 0.2)) !important;
        }

        .pg-import-card,
        .mh-session,
        .mh-curriculum {
            border-color: var(--primary-light) !important;
        }

        .vl-confirm-dialog.info .vl-confirm-icon {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary-color)) !important;
        }

        .pg-form-group .form-control:focus,
        .pg-tag-wrap:focus-within,
        .vl-field input:focus,
        .vl-field textarea:focus,
        .vl-field select:focus,
        .vl-toolbar input[type=text]:focus,
        .vl-ver-item.current,
        .mh-fg .form-control:focus {
            border-color: var(--primary-color) !important;
            box-shadow: 0 0 0 3px rgba(var(--primary-rgb), 0.12) !important;
        }

        .pg-tag-pill,
        .vl-pick-card.pick-r2 .vl-pick-badge,
        .mh-usage {
            background: rgba(var(--primary-rgb), 0.1) !important;
            color: var(--primary-dark) !important;
        }

        .pg-tag-suggest-item:hover,
        .pg-tag-suggest-item.active {
            background: rgba(var(--primary-rgb), 0.08) !important;
            color: var(--primary-dark) !important;
        }

        .vl-progress-bar {
            background: linear-gradient(90deg, var(--primary-dark), var(--primary-color), var(--primary-light)) !important;
        }

        .vl-pick-card.pick-r2::before {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary-light)) !important;
        }

        .vl-pick-card.pick-r2 .pick-icon {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary-color)) !important;
            box-shadow: 0 8px 24px rgba(var(--primary-rgb), 0.3) !important;
        }

        .vl-pick-card.pick-r2 .pick-sub {
            color: var(--primary-color) !important;
        }

        .vl-thumb .play-icon {
            color: var(--primary-color) !important;
        }

        .vl-ver-item.current::before {
            background: var(--primary-color) !important;
        }

        .mh-card:hover {
            border-color: var(--primary-light) !important;
            box-shadow: 0 4px 12px rgba(var(--primary-rgb), 0.08) !important;
        }

        .mh-session-head {
            background: rgba(var(--primary-rgb), 0.05) !important;
        }

        .wz-btn-outline:hover,
        .type-card:hover,
        .source-btn:hover {
            border-color: var(--primary-light) !important;
            color: var(--primary-color) !important;
            background: rgba(var(--primary-rgb), 0.05) !important;
        }

        .type-card.selected,
        .source-btn.active {
            border-color: var(--primary-color) !important;
            background: linear-gradient(135deg, rgba(var(--primary-rgb), 0.08), rgba(var(--primary-rgb), 0.15)) !important;
            color: var(--primary-dark) !important;
        }

        .cnt-item:hover {
            border-color: var(--primary-light) !important;
            box-shadow: 0 2px 8px rgba(var(--primary-rgb), 0.06) !important;
        }

        .icon-content,
        .cnt-icon-hw {
            background: linear-gradient(135deg, rgba(var(--primary-rgb), 0.1), rgba(var(--primary-rgb), 0.2)) !important;
            color: var(--primary-color) !important;
        }

        .sidebar-footer {
            background: #ffffff !important;
            border-top: 1px solid #e2e8f0 !important;
            border-right: 1px solid #e2e8f0 !important;
        }

        .sidebar-footer a {
            background: #f8fafc !important;
            color: #64748b !important;
        }

        .sidebar-footer a:hover {
            background: #f1f5f9 !important;
            color: #0f172a !important;
        }

        body.nav-md .container.body .col-md-3.left_col,
        body.nav-sm .container.body .col-md-3.left_col,
        .col-md-3.left_col,
        .left_col,
        .left_col.scroll-view,
        .nav_title {
            background: #ffffff !important;
            background-color: #ffffff !important;
        }

        .nav_title a,
        .nav_title a span,
        .nav_title a i,
        .site_title,
        .site_title span,
        .site_title i {
            color: #1e293b !important;
        }

        #sidebar-menu .nav.child_menu li a {
            padding: 8px 10px 8px 42px !important;
            border-radius: 5px !important;
            margin: 2px 0 !important;
        }

        #sidebar-menu .nav.child_menu li a:hover,
        #sidebar-menu .nav.child_menu li.active a,
        #sidebar-menu .nav.child_menu li.current-page a {
            padding: 8px 10px 8px 42px !important;
            border-radius: 5px !important;
        }

        .nav.child_menu {
            display: none;
            overflow: hidden;
            opacity: 1 !important;
            height: 0;
        }

        .nav.child_menu.collapsing {
            display: block !important;
            overflow: hidden;
        }

        .nav.child_menu.collapsing.opening {
            transition: height 250ms cubic-bezier(0.22, 1, 0.36, 1) !important;
        }

        .nav.child_menu.collapsing.closing {
            transition: height 200ms cubic-bezier(0.22, 1, 0.36, 1) !important;
        }

        .nav.child_menu.expanded {
            display: block !important;
            height: auto !important;
            opacity: 1 !important;
            overflow: visible !important;
        }

        .nav.child_menu > li {
            opacity: 0;
            transform: translateY(-8px);
        }

        .nav.child_menu.collapsing.opening > li {
            transition: opacity 250ms cubic-bezier(0.22, 1, 0.36, 1), transform 250ms cubic-bezier(0.22, 1, 0.36, 1);
            opacity: 1;
            transform: translateY(0);
        }

        .nav.child_menu.collapsing.closing > li {
            transition: opacity 180ms cubic-bezier(0.22, 1, 0.36, 1), transform 180ms cubic-bezier(0.22, 1, 0.36, 1);
            opacity: 0;
            transform: translateY(-8px);
        }

        .nav.child_menu.expanded > li {
            opacity: 1;
            transform: translateY(0);
            transition: none;
        }

        .center-alert-modal-overlay {
            position: fixed !important;
            inset: 0 !important;
            background: rgba(15, 23, 42, 0.45) !important;
            backdrop-filter: blur(4px) !important;
            -webkit-backdrop-filter: blur(4px) !important;
            z-index: 999999 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 16px !important;
            box-sizing: border-box !important;
            animation: centerAlertFadeIn 0.15s ease !important;
        }

        @keyframes centerAlertFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .center-alert-modal-card {
            background: #ffffff !important;
            border-radius: 16px !important;
            max-width: 440px !important;
            width: 100% !important;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.22) !important;
            border: 1px solid #e2e8f0 !important;
            padding: 24px 24px 20px !important;
            box-sizing: border-box !important;
            animation: centerAlertCardPop 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
            font-family: 'Inter', system-ui, -apple-system, sans-serif !important;
        }

        @keyframes centerAlertCardPop {
            from { opacity: 0; transform: scale(0.94) translateY(6px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        .center-alert-modal-head {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            margin-bottom: 12px !important;
        }

        .center-alert-modal-badge {
            width: 28px !important;
            height: 28px !important;
            border-radius: 50% !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 13px !important;
            flex-shrink: 0 !important;
        }

        .center-alert-modal-badge--success {
            background: var(--primary-color, #1E3A8A) !important;
            color: #ffffff !important;
        }

        .center-alert-modal-badge--error {
            background: #dc2626 !important;
            color: #ffffff !important;
        }

        .center-alert-modal-badge--warning {
            background: #f59e0b !important;
            color: #ffffff !important;
        }

        .center-alert-modal-badge--info {
            background: #2563eb !important;
            color: #ffffff !important;
        }

        .center-alert-modal-title {
            font-size: 16.5px !important;
            font-weight: 800 !important;
            color: #0f172a !important;
            margin: 0 !important;
            line-height: 1.3 !important;
        }

        .center-alert-modal-body {
            font-size: 13.5px !important;
            color: #475569 !important;
            line-height: 1.5 !important;
            margin: 0 0 20px 0 !important;
            word-break: break-word !important;
        }

        .center-alert-modal-foot {
            display: flex !important;
            justify-content: flex-end !important;
        }

        .center-alert-modal-btn {
            background: var(--primary-color, #1E3A8A) !important;
            color: #ffffff !important;
            border: none !important;
            border-radius: 8px !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            height: 36px !important;
            min-width: 68px !important;
            padding: 0 22px !important;
            cursor: pointer !important;
            transition: all 0.15s ease !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            outline: none !important;
        }

        .center-alert-modal-btn:hover {
            background: var(--primary-dark, #172554) !important;
            color: #ffffff !important;
            transform: translateY(-1px) !important;
        }

        #sidebar-menu-v2 .center-menu-group {
            margin-bottom: 2px !important;
        }

        #sidebar-menu-v2 .center-menu-group > h3 {
            margin: 0 !important;
            padding: 0 !important;
            font-size: inherit !important;
            letter-spacing: normal !important;
            text-transform: none !important;
        }

        #sidebar-menu-v2 .center-menu-group-toggle {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            width: 100%;
            padding: 10px 12px;
            border: 0;
            border-radius: 6px;
            background: transparent;
            color: #1e293b;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.3;
            text-align: left;
            white-space: nowrap;
            cursor: pointer;
            transition: background-color .15s ease, color .15s ease;
        }

        #sidebar-menu-v2 .center-menu-group-toggle > span {
            overflow: hidden;
            text-overflow: ellipsis;
        }

        #sidebar-menu-v2 .center-menu-group-toggle > .fa {
            flex: 0 0 auto;
            font-size: 10px;
            color: #64748b;
            transition: transform .2s ease;
        }

        #sidebar-menu-v2 .center-menu-group-toggle:hover,
        #sidebar-menu-v2 .center-menu-group-toggle:focus-visible {
            background: #f1f5f9;
            outline: none;
        }

        #sidebar-menu-v2 .center-menu-group.is-open > h3 > .center-menu-group-toggle {
            background: rgba(var(--primary-rgb, 30, 58, 138), 0.06);
            color: var(--primary-color, #1E3A8A);
        }

        #sidebar-menu-v2 .center-menu-group.is-open > h3 > .center-menu-group-toggle > .fa {
            color: var(--primary-color, #1E3A8A);
            transform: rotate(180deg);
        }

        #sidebar-menu-v2 .center-menu-group:not(.is-open) > .nav.side-menu {
            display: none;
        }

        #sidebar-menu-v2 .nav.side-menu > li > a,
        #sidebar-menu-v2 .nav.child_menu > li > a {
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            white-space: nowrap !important;
        }

        #sidebar-menu-v2 .nav.side-menu > li > a {
            font-size: 14px !important;
            padding-left: 12px !important;
        }

        #sidebar-menu-v2 .nav.side-menu > li > a:not(.sidebar-dropdown-toggle) {
            padding-right: 10px !important;
        }

        #sidebar-menu-v2 .nav.child_menu > li > a,
        #sidebar-menu-v2 .nav.child_menu > li > a:hover,
        #sidebar-menu-v2 .nav.child_menu > li.active > a,
        #sidebar-menu-v2 .nav.child_menu > li.current-page > a {
            padding-left: 36px !important;
            padding-right: 6px !important;
        }

        .nav-md #sidebar-menu-v2 ul.nav.child_menu li:before {
            left: 19px !important;
        }

        #sidebar-menu-v2 .nav.side-menu > li > a > i {
            font-size: 14px !important;
        }

        #sidebar-menu-v2 .nav.child_menu > li > a {
            font-size: 13.5px !important;
        }

        @media (min-width: 992px) {
            body.nav-sm #sidebar-menu-v2 .center-menu-group > .nav.side-menu {
                display: block;
            }

            body.nav-sm #sidebar-menu-v2 .nav.side-menu > li > a {
                padding: 10px 4px !important;
                font-size: 10px !important;
                white-space: normal !important;
                overflow: visible !important;
                text-overflow: clip !important;
            }

            body.nav-sm #sidebar-menu-v2 .nav.side-menu > li > a > i {
                font-size: 18px !important;
            }
        }
    </style>
    <link rel="stylesheet" href="/css/centra-admin-ui.css?v=4">
    
    <div class="container-fluid body" style="padding:0">
        <div class="main_container">
            <div class="col-md-3 left_col">
                <div class="left_col scroll-view">
                    <div class="navbar nav_title" style="border: 0;">
                        <a href="{{ session('is_trial_report_viewer') ? route('ad.center.kqthithu.index') : '/admincp/center/chuong-trinh' }}" class="site_title">
                            <img src="{{ config('site_assets.public_images_logo_kotora_square_dark') }}" alt="Centra Edu" style="width:30px;height:30px;border-radius:8px;object-fit:cover;flex-shrink:0;">
                            <span>{{ setting('center.name', 'Centra Edu') }}</span>
                            <em class="ce-sidebar-brand-tag" style="font-style:normal;">Admin</em>
                        </a>
                    </div>
                    <div class="clearfix"></div>

                    <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
                        @if(session('is_trial_report_viewer'))
                            @include('trungtam.partials.trial_report_sidebar')
                        @else
                            @include('trungtam.partials.center_admin_sidebar_v1')
                            @include('trungtam.partials.center_admin_sidebar_v2')
                        @endif
                    </div>
                </div>
            </div>
            <div class="top_nav">
                <div class="nav_menu"
                    style="position:relative;display:flex;align-items:center;justify-content:space-between;background:#fff;border-bottom:1px solid #e2e8f0;padding:0 15px;height:64px;min-height:64px;box-sizing:border-box;">
                    <div class="nav toggle">
                        <button id="menu_toggle" type="button" aria-controls="sidebar-menu" aria-expanded="false"
                            aria-label="Mở menu điều hướng"><i class="fa fa-bars" aria-hidden="true"></i></button>
                    </div>
                    <nav class="center-header-actions" style="margin:0;padding:0;position:relative;height:38px;">
                        <div class="center-notify-menu" style="display:flex;align-items:center;height:38px;margin:0;">
                            <button type="button" class="center-header-notification" data-center-notify-toggle style="margin:0;"
                                aria-controls="centerNotifyPanel" aria-expanded="false" aria-label="Thông báo" title="Thông báo">
                                <i class="fa fa-bell-o" aria-hidden="true"></i>
                                <span class="center-notify-dot" aria-hidden="true" hidden></span>
                            </button>
                            <div id="centerNotifyPanel" class="center-notify-panel" hidden>
                                <div class="center-notify-head">
                                    <span class="center-notify-title">Thông báo</span>
                                    <button type="button" class="center-notify-markall" data-center-notify-readall>Đánh dấu đã đọc</button>
                                </div>
                                <div class="center-notify-list" id="centerNotifyList" data-url="{{ route('ad.center.header_notification.index') }}" data-read-url="{{ route('ad.center.header_notification.read') }}" data-read-all-url="{{ route('ad.center.header_notification.read_all') }}" data-target-url="{{ route('ad.center.donnghi.index') }}" data-makeup-url="{{ route('ad.center.daybu.index') }}">
                                    <div class="center-notify-empty">Đang tải...</div>
                                </div>
                                <a href="{{ route('ad.center.donnghi.index') }}" class="center-notify-foot">Xem tất cả</a>
                            </div>
                        </div>
                        <div class="center-account-menu" style="display:flex;align-items:center;height:38px;margin:0;">
                            <button type="button" class="center-account-toggle" data-center-account-toggle
                                aria-controls="centerDropMenu" aria-expanded="false">
                                <span class="center-account-avatar">{{ mb_strtoupper(mb_substr($centerUserName, 0, 1)) }}</span>
                                <span class="center-account-name">{{ $centerUserName }}</span>
                                <i class="fa fa-angle-down center-account-caret" aria-hidden="true"></i>
                            </button>
                            <div id="centerDropMenu" class="center-account-dropdown" hidden>
                                <div class="center-account-heading">Tài khoản</div>
                                @unless(session('is_trial_report_viewer'))
                                <a href="{{ $isCenterMentorRole ? route('ad.center.student.index') : '/admincp/center' }}"
                                    class="center-account-link"><i class="fa fa-dashboard" aria-hidden="true"></i> {{ $isCenterMentorRole ? 'Học viên phụ trách' : 'Dashboard' }}</a>
                                @endunless
                                @if($isCenterAdminRole)
                                    <a href="/admincp/center/phan-quyen"
                                        class="center-account-link"><i class="fa fa-cog" aria-hidden="true"></i> Phân quyền</a>
                                @endif
                                @if($centerRole)
                                    <div class="center-account-role">
                                        <i class="fa fa-shield" aria-hidden="true"></i>
                                        <div><strong>{{ $centerRoleLabel }}</strong>
                                            @if($isCenterMentorRole)
                                                <span>Đang phụ trách {{ number_format((int)session('center_mentor_student_count', 0)) }} học viên</span>
                                            @endif
                                        </div>
                                    </div>
                                    <ul class="center-access-summary">
                                        @foreach($centerAccessSummary as $accessItem)
                                            <li>{{ $accessItem }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                                <div class="center-account-divider"></div>
                                @unless($isCenterMentorRole || session('is_trial_report_viewer'))
                                    <div style="padding:8px 16px;display:flex;align-items:center;justify-content:space-between;font-size:12.5px;color:#334155;font-weight:500;">
                                        <label for="centerSidebarLegacyToggle" style="display:inline-flex;align-items:center;gap:6px;margin:0;cursor:pointer;font-weight:500;"><i class="fa fa-columns" style="color:#64748b;"></i> Sidebar Cũ</label>
                                        <label class="center-toggle-switch">
                                            <input type="checkbox" id="centerSidebarLegacyToggle" aria-label="Dùng sidebar cũ" onchange="toggleCenterLegacySidebar(this.checked)">
                                            <span class="center-toggle-slider"></span>
                                        </label>
                                    </div>
                                    <div class="center-account-divider"></div>
                                @endunless
                                <a href="/admincp/dang-xuat" class="center-account-link center-account-link--danger"><i
                                        class="fa fa-sign-out" aria-hidden="true"></i> Đăng xuất</a>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>

            <button type="button" class="center-admin-sidebar-backdrop" aria-label="Đóng menu điều hướng"></button>

            <!-- page content -->
            <div class="right_col" role="main">
                @if ((session('flash_message') || session('success') || session('flash_success')) && empty($suppressGlobalFlashModal))
                    @php
                        $msgText = session('flash_message') ?: (session('flash_success') ?: session('success'));
                        $isErrorMessage = str_starts_with(mb_strtolower(trim((string)$msgText)), 'lỗi');
                        $msgLevel = session('flash_level', $isErrorMessage ? 'error' : 'success');
                        $isDanger = in_array($msgLevel, ['danger', 'error']) || $isErrorMessage;
                    @endphp
                    @include('center.partials.center_confirm_modal', [
                        'modalId' => 'centerGlobalFlashModal',
                        'type' => $isDanger ? 'danger' : 'success',
                        'icon' => $isDanger ? 'fa-exclamation-triangle' : 'fa-check-circle',
                        'title' => $isDanger ? 'Thất bại' : 'Thành công',
                        'message' => $msgText,
                        'showCancel' => false,
                        'confirmId' => 'centerGlobalFlashOkBtn',
                        'confirmText' => 'OK'
                    ])
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const modal = document.getElementById('centerGlobalFlashModal');
                            if (modal) {
                                modal.classList.add('is-visible');
                            }
                            const btn = document.getElementById('centerGlobalFlashOkBtn');
                            if (btn && modal) {
                                btn.addEventListener('click', function() {
                                    modal.classList.remove('is-visible');
                                });
                            }
                        });
                    </script>
                @endif
                @if ((session('flash_error') || session('error')) && empty($suppressGlobalFlashModal))
                    @include('center.partials.center_confirm_modal', [
                        'modalId' => 'centerGlobalFlashErrorModal',
                        'type' => 'danger',
                        'icon' => 'fa-exclamation-triangle',
                        'title' => 'Thất bại',
                        'message' => session('flash_error') ?: session('error'),
                        'showCancel' => false,
                        'confirmId' => 'centerGlobalFlashErrorOkBtn',
                        'confirmText' => 'OK'
                    ])
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const modal = document.getElementById('centerGlobalFlashErrorModal');
                            if (modal) {
                                modal.classList.add('is-visible');
                            }
                            const btn = document.getElementById('centerGlobalFlashErrorOkBtn');
                            if (btn && modal) {
                                btn.addEventListener('click', function() {
                                    modal.classList.remove('is-visible');
                                });
                            }
                        });
                    </script>
                @endif

                @if (!View::hasSection('hide_top_errors') && $errors->any())
                    <div class="alert alert-danger alert-dismissible" style="border-radius:10px">
                        <button type="button" class="close" data-dismiss="alert" onclick="this.closest('.alert').remove()" style="right: 8px !important">&times;</button>
                        @foreach ($errors->all() as $e)
                            <div>{{ $e }}</div>
                        @endforeach
                    </div>
                @endif

                @yield('content')
            </div>
            <!-- /page content -->

            <!-- footer content -->
            <footer style="display:flex;justify-content:flex-end;flex-wrap:wrap;gap:4px;padding:8px 0">
                <div style="font-size:12px;color:#94a3b8;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:100%">Trung tâm đào tạo — {{ now()->isoFormat('DD/MM/YYYY') }}</div>
            </footer>
            <!-- /footer content -->
        </div>
    </div>

    @if($isCenterCtvRole || $isCenterMentorRole)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const rootPath = 'admincp/center';
                const isMentor = @json($isCenterMentorRole);
                const allowedPrefixes = isMentor
                    ? @json(\App\Constants\CenterUserRoleConstants::MENTOR_ALLOWED_PATH_PREFIXES)
                    : @json(\App\Constants\CenterUserRoleConstants::CTV_ALLOWED_PATH_PREFIXES);
                const deniedPaths = isMentor
                    ? @json(\App\Constants\CenterUserRoleConstants::MENTOR_DENIED_PATHS)
                    : @json(\App\Constants\CenterUserRoleConstants::CTV_DENIED_PATHS);
                const sidebar = document.getElementById('sidebar-menu');
                const resolveCenterPath = function (rawUrl) {
                    if (!rawUrl || rawUrl === '#' || rawUrl.startsWith('javascript:')) return null;
                    let path;
                    try {
                        const url = new URL(rawUrl, window.location.origin);
                        if (url.origin !== window.location.origin) return null;
                        path = url.pathname.replace(/^\/+|\/+$/g, '');
                    } catch (error) {
                        return null;
                    }

                    return path === rootPath || path.startsWith(rootPath + '/') ? path : null;
                };
                const canAccess = function (path) {
                    if (!path) return true;

                    const denied = deniedPaths.includes(path)
                        || (isMentor && /^admincp\/center\/hoc-vien\/[^/]+\/xoa$/.test(path));
                    const allowed = (!isMentor && path === rootPath) || allowedPrefixes.some(function (prefix) {
                        return path === prefix || path.startsWith(prefix + '/');
                    });

                    return !denied && allowed;
                };

                document.querySelectorAll('a[href]').forEach(function (link) {
                    const path = resolveCenterPath(link.getAttribute('href'));

                    if (!path || canAccess(path)) return;

                    link.classList.add('center-access-disabled');
                    link.setAttribute('aria-disabled', 'true');
                    link.setAttribute('tabindex', '-1');
                    link.setAttribute('title', isMentor
                        ? 'Cố vấn học tập chỉ được truy cập dữ liệu học viên được phân công'
                        : 'CTV Vận hành không có quyền truy cập chức năng này');
                    link.addEventListener('click', function (event) {
                        event.preventDefault();
                        event.stopPropagation();
                    });

                    if (sidebar && sidebar.contains(link)) {
                        link.classList.add('center-menu-disabled');
                    }
                });

                if (sidebar) {
                    sidebar.querySelectorAll('.nav.side-menu > li').forEach(function (group) {
                        const childLinks = Array.from(group.querySelectorAll('.nav.child_menu a[href]'));
                        if (!childLinks.length || !childLinks.every(function (link) {
                            return link.classList.contains('center-menu-disabled');
                        })) return;

                        group.classList.add('center-menu-group-disabled');
                        group.classList.remove('active', 'current-page');
                        group.querySelectorAll('.nav.child_menu > li').forEach(function (item) {
                            item.classList.remove('active', 'current-page');
                        });
                    });
                }

                document.querySelectorAll('form[action]').forEach(function (form) {
                    const path = resolveCenterPath(form.getAttribute('action'));
                    if (!path || canAccess(path)) return;

                    form.classList.add('center-access-disabled');
                    form.setAttribute('title', isMentor
                        ? 'Cố vấn học tập không có quyền thực hiện chức năng này'
                        : 'CTV Vận hành không có quyền thực hiện chức năng này');
                    form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (control) {
                        control.disabled = true;
                        control.setAttribute('aria-disabled', 'true');
                    });
                    form.addEventListener('submit', function (event) {
                        event.preventDefault();
                        event.stopPropagation();
                    });
                });
            });
        </script>
    @endif

    <link href="/css/center-admin-responsive.css?v=23" rel="stylesheet">
    <link href="/css/center-catalog-responsive.css?v=1" rel="stylesheet">
    <link href="/css/center-dashboard.css?v=2" rel="stylesheet">
    <link href="/css/center-program-responsive.css?v={{ file_exists(public_path('css/center-program-responsive.css')) ? filemtime(public_path('css/center-program-responsive.css')) : 1 }}" rel="stylesheet">
    <link href="/css/center-admin-sidebar.css?v={{ file_exists(public_path('css/center-admin-sidebar.css')) ? filemtime(public_path('css/center-admin-sidebar.css')) : 1 }}" rel="stylesheet">
    
    <!-- jQuery -->
    @if(View::hasSection('class_setup_asset_fix'))
        <script src="{{ in_array(request()->getHost(), ['kotora.edu.vn', 'www.kotora.edu.vn'], true) ? '/public/vendor' : '/vendor' }}/bootstrap/dist/js/bootstrap.min.js"></script>
    @else
        <script src="{{ $assetBase }}/vendor/jquery/dist/jquery.min.js"></script>
        <script src="{{ $assetBase }}/vendor/bootstrap/dist/js/bootstrap.min.js"></script>
    @endif
    <!-- FastClick -->
    <script src="<?php echo env('CDN_URL'); ?>/public/vendor/fastclick/lib/fastclick.js"></script>
    <!-- NProgress -->
    <script src="<?php echo env('CDN_URL'); ?>/public/vendor/nprogress/nprogress.js"></script>
    <!-- iCheck -->
    <script src="<?php echo env('CDN_URL'); ?>/public/vendor/iCheck/icheck.min.js"></script>
    <!-- Datatables -->
    <script src="<?php echo env('CDN_URL'); ?>/public/vendor/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="<?php echo env('CDN_URL'); ?>/public/vendor/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
    <!-- Custom Theme Scripts -->
    <script src="<?php echo env('CDN_URL'); ?>/public/gv/build/js/custom.min.js"></script>
    @yield('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (window.location.search.indexOf('import=1') !== -1) {
                const section = document.getElementById('importSection');

                if (section) {
                    section.style.display = 'block';
                }
            }

            const currentUrl = window.location.pathname + window.location.search;
            const pathName = window.location.pathname;
            
            function openMenu($menu) {
                if ($menu.length === 0) return;
                
                if ($menu.data('animTimeout')) {
                    clearTimeout($menu.data('animTimeout'));
                }
                
                $menu.css({
                    'display': 'block',
                    'height': '0px'
                });
                
                const $items = $menu.find('> li');
                $items.css({
                    'opacity': '0',
                    'transform': 'translateY(-8px)'
                });
                
                $items.each(function(index) {
                    this.style.setProperty('transition-delay', (index * 25) + 'ms');
                });
                
                const scrollHeight = $menu[0].scrollHeight;
                
                $menu.removeClass('expanded closing').addClass('collapsing opening');
                
                $menu[0].offsetHeight;
                
                $menu.css({
                    'height': scrollHeight + 'px'
                });
                
                $items.css({
                    'opacity': '1',
                    'transform': 'translateY(0)'
                });
                
                const duration = 250 + ($items.length > 0 ? ($items.length - 1) * 25 : 0);
                const timeout = setTimeout(function() {
                    $menu.removeClass('collapsing opening').addClass('expanded');
                    $menu.css({
                        'height': ''
                    });
                    $items.css({
                        'transition-delay': '',
                        'opacity': '',
                        'transform': ''
                    });
                    $(window).trigger('resize');
                }, duration);
                
                $menu.data('animTimeout', timeout);
            }

            function closeMenu($menu) {
                if ($menu.length === 0) return;
                
                if ($menu.data('animTimeout')) {
                    clearTimeout($menu.data('animTimeout'));
                }
                
                const currentHeight = $menu.outerHeight();
                $menu.css({
                    'height': currentHeight + 'px'
                });
                
                const $items = $menu.find('> li');
                $items.css({
                    'opacity': '1',
                    'transform': 'translateY(0)',
                    'transition-delay': '0ms'
                });
                
                $menu.removeClass('expanded opening').addClass('collapsing closing');
                
                $menu[0].offsetHeight;
                
                $menu.css({
                    'height': '0px'
                });
                
                $items.css({
                    'opacity': '0',
                    'transform': 'translateY(-8px)'
                });
                
                const timeout = setTimeout(function() {
                    $menu.removeClass('collapsing closing');
                    $menu.css({
                        'display': 'none',
                        'height': ''
                    });
                    $items.css({
                        'transition-delay': '',
                        'opacity': '',
                        'transform': ''
                    });
                    $(window).trigger('resize');
                }, 200);
                
                $menu.data('animTimeout', timeout);
            }

            $('.nav.side-menu > li.active > .child_menu').addClass('expanded').css('display', 'block');
            $('.nav.side-menu > li.active > .child_menu > li').css({
                'opacity': '1',
                'transform': 'translateY(0)'
            });
            
            if (pathName.indexOf('/admincp/center/lop-hoc') === 0) {
                const $lopHocLi = $('.child_menu a[href^="/admincp/center/lop-hoc"]').first().closest('.nav.child_menu').parent('li');
                
                if ($lopHocLi.length > 0) {
                    $lopHocLi.addClass('active');
                    const $childMenu = $lopHocLi.find('.child_menu');
                    $childMenu.addClass('expanded').css('display', 'block');
                    $childMenu.find('> li').css({
                        'opacity': '1',
                        'transform': 'translateY(0)'
                    });
                    
                    $childMenu.find('a').each(function() {
                        const href = $(this).attr('href');
                        
                        if (currentUrl === href || pathName === href) {
                            $(this).parent('li').addClass('current-page active');
                        }
                    });
                }
            }

            $('.sidebar-dropdown-toggle').off('click').on('click', function(e) {
                const $li = $(this).parent('li');
                const $childMenu = $li.find('.child_menu');
                
                if ($childMenu.length > 0) {
                    e.preventDefault();
                    
                    if ($li.hasClass('active')) {
                        $li.removeClass('active');
                        closeMenu($childMenu);
                    } else {
                        $li.siblings('.active').each(function() {
                            $(this).removeClass('active');
                            closeMenu($(this).find('.child_menu'));
                        });
                        $li.addClass('active');
                        openMenu($childMenu);
                    }
                }
            });

            window.toggleCenterLegacySidebar = function(isLegacy) {
                document.documentElement.classList.toggle('center-sidebar-legacy-active', isLegacy);

                try {
                    localStorage.setItem('center_sidebar_legacy', isLegacy ? 'true' : 'false');
                } catch {
                    return;
                }
            };

            const toggleBtn = document.getElementById('centerSidebarLegacyToggle');

            if (toggleBtn) {
                toggleBtn.checked = document.documentElement.classList.contains('center-sidebar-legacy-active');
            }
        });

        window.CenterValidation = window.CenterValidation || {
            showError: function(element, message) {
                if (!element) return;
                const target = typeof element === 'string' ? document.getElementById(element) : element;
                if (!target) return;

                target.classList.add('is-invalid');
                target.style.borderColor = '#ef4444';
                target.style.boxShadow = '0 0 0 3px rgba(239, 68, 68, 0.15)';
                try { target.focus({ preventScroll: true }); } catch(e) {}

                const parent = target.closest('.vl-field, .al-field, .sl-field, .xl-field, .form-group, .center-field-wrap') || target.parentElement;
                if (parent) {
                    let errorEl = parent.querySelector('.center-field-error-msg');
                    if (!errorEl) {
                        errorEl = document.createElement('div');
                        errorEl.className = 'center-field-error-msg';
                        errorEl.style.cssText = 'color:#ef4444;font-size:12px;font-weight:600;margin-top:6px;display:flex;align-items:center;gap:5px;';
                        parent.appendChild(errorEl);
                    }
                    errorEl.innerHTML = '<i class="fa fa-exclamation-circle"></i> ' + message;
                    errorEl.style.display = 'flex';
                }

                try {
                    target.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'nearest' });
                } catch(e) {}

                const clearFn = function() {
                    target.classList.remove('is-invalid');
                    target.style.borderColor = '';
                    target.style.boxShadow = '';
                    if (parent) {
                        let errorEl = parent.querySelector('.center-field-error-msg');
                        if (errorEl) errorEl.style.display = 'none';
                    }
                    target.removeEventListener('input', clearFn);
                    target.removeEventListener('change', clearFn);
                };
                target.addEventListener('input', clearFn);
                target.addEventListener('change', clearFn);
            },
            clearError: function(element) {
                const target = typeof element === 'string' ? document.getElementById(element) : element;
                if (!target) return;
                target.classList.remove('is-invalid');
                target.style.borderColor = '';
                target.style.boxShadow = '';
                const parent = target.closest('.vl-field, .al-field, .sl-field, .xl-field, .form-group, .center-field-wrap') || target.parentElement;
                if (parent) {
                    let errorEl = parent.querySelector('.center-field-error-msg');
                    if (errorEl) errorEl.style.display = 'none';
                }
            }
        };

        window.showCenterAlertModal = function(options) {
            options = options || {};
            const type = options.type || 'success';
            const isError = type === 'error' || type === 'danger';
            const isWarning = type === 'warning';
            const isInfo = type === 'info';

            let title = options.title;
            
            if (!title) {
                title = isError ? 'Thất bại' : (isWarning ? 'Cảnh báo' : (isInfo ? 'Thông báo' : 'Thành công'));
            }

            let badgeClass = 'center-alert-modal-badge--success';
            let icon = 'fa-check';
            
            if (isError) {
                badgeClass = 'center-alert-modal-badge--error';
                icon = 'fa-times';
            } else if (isWarning) {
                badgeClass = 'center-alert-modal-badge--warning';
                icon = 'fa-exclamation';
            } else if (isInfo) {
                badgeClass = 'center-alert-modal-badge--info';
                icon = 'fa-info';
            }

            const message = options.message || '';
            const buttonText = options.buttonText || 'OK';

            const existing = document.getElementById('centerDynamicAlertModal');
            
            if (existing) existing.remove();

            const modalHtml = `
                <div class="center-alert-modal-overlay" id="centerDynamicAlertModal" onclick="if(event.target === this) this.remove()">
                    <div class="center-alert-modal-card" role="dialog" aria-modal="true">
                        <div class="center-alert-modal-head">
                            <span class="center-alert-modal-badge ${badgeClass}">
                                <i class="fa ${icon}" aria-hidden="true"></i>
                            </span>
                            <h4 class="center-alert-modal-title">${title}</h4>
                        </div>
                        <div class="center-alert-modal-body">
                            ${message}
                        </div>
                        <div class="center-alert-modal-foot">
                            <button type="button" class="center-alert-modal-btn" onclick="document.getElementById('centerDynamicAlertModal')?.remove()" autofocus>
                                ${buttonText}
                            </button>
                        </div>
                    </div>
                </div>
            `;

            document.body.insertAdjacentHTML('beforeend', modalHtml);

            const btn = document.querySelector('#centerDynamicAlertModal .center-alert-modal-btn');
            
            if (btn) btn.focus();

            const escHandler = function(e) {
                if (e.key === 'Escape' || e.key === 'Enter') {
                    const el = document.getElementById('centerDynamicAlertModal');
                    
                    if (el) el.remove();
                    
                    document.removeEventListener('keydown', escHandler);
                }
            };
            document.addEventListener('keydown', escHandler);
        };
    </script>
    <script src="/js/center-admin-layout.js?v=15"></script>
    <script src="/js/center-admin-sidebar-search.js?v={{ file_exists(public_path('js/center-admin-sidebar-search.js')) ? filemtime(public_path('js/center-admin-sidebar-search.js')) : 1 }}"></script>
    @include('trungtam.partials.system_popup')
</body>

</html>
