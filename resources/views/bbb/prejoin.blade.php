<!doctype html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="referrer" content="no-referrer">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $copy['title'] }}</title>
    <link rel="shortcut icon" href="{{ asset('images/favicon_kotora.png') }}?v=2" type="image/png">
    <link rel="icon" href="{{ asset('images/favicon_kotora.png') }}?v=2" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .guest-identity { grid-column: 1 / -1; margin-bottom: 14px; }
        .guest-identity label { display: block; margin-bottom: 7px; font-weight: 700; }
        .guest-identity input { width: 100%; box-sizing: border-box; padding: 12px; border: 1px solid #cbd5e1; border-radius: 10px; font: inherit; }
        .guest-identity p { margin: 8px 0 0; color: #64748b; font-size: 12px; }
        :root {
            color-scheme: light;
            --brand: #1E3A8A;
            --brand-dark: #172554;
            --danger: #c73737;
            --ink: #1e293b;
            --muted: #64748b;
            --line: #e2e8f0;
            --panel: #ffffff;
            --page: #f7f8fa;
            --shadow: 0 4px 20px rgba(15, 23, 42, .035);
        }

        * { box-sizing: border-box; }

        [hidden] { display: none !important; }

        html, body { min-height: 100%; }

        body {
            margin: 0;
            background: var(--page);
            color: var(--ink);
            font: 14px/1.471 Inter, system-ui, -apple-system, sans-serif;
        }

        button, select { font: inherit; }

        button { cursor: pointer; }

        .page {
            width: min(1240px, calc(100% - 40px));
            min-height: 100vh;
            margin: 0 auto;
            padding: 36px 0 max(32px, env(safe-area-inset-bottom));
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }

        .heading {
            margin-bottom: 28px;
            padding: 0 2px;
        }

        .heading-copy { position: relative; z-index: 1; max-width: 780px; }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin: 0 0 10px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
        }

        h1 {
            margin: 0;
            font-size: clamp(23px, 2.3vw, 29px);
            font-weight: 700;
            letter-spacing: -.6px;
            line-height: 1.35;
        }

        .heading .subtitle { margin: 8px 0 0; color: var(--muted); font-size: 13px; line-height: 1.6; }
        .subtitle { margin: 8px 0 0; color: var(--muted); }

        .layout {
            display: grid;
            grid-template-columns: minmax(0, 1.45fr) minmax(350px, .75fr);
            gap: 24px;
            align-items: start;
        }

        .card {
            background: var(--panel);
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: var(--shadow);
        }

        .preview-card { min-width: 0; padding: 16px; }

        .section-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 3px 3px 13px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 0;
            font-size: 14px;
            font-weight: 700;
        }

        .section-title-icon, .meta-icon {
            display: grid;
            flex: 0 0 auto;
            width: 34px;
            height: 34px;
            place-items: center;
            border-radius: 8px;
            color: var(--brand);
            background: rgba(30, 58, 138, .08);
        }

        .section-title-icon svg, .meta-icon svg { width: 17px; height: 17px; }

        .device-health {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 500;
        }

        .device-health::before {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #94a3b8;
            content: '';
        }

        .preview {
            position: relative;
            width: 100%;
            min-width: 0;
            aspect-ratio: 16 / 10;
            min-height: 380px;
            overflow: hidden;
            border-radius: 12px;
            background: #20252d;
        }

        video {
            display: block;
            width: 100%;
            height: 100%;
            position: absolute;
            inset: 0;
            object-fit: cover;
            transform: scaleX(-1);
        }

        .preview-empty {
            position: absolute;
            inset: 0;
            display: grid;
            place-content: center;
            gap: 10px;
            padding: 64px 24px 100px;
            color: #d8e0ea;
            text-align: center;
            background: #20252d;
        }

        .preview-empty-icon {
            display: grid;
            width: 64px;
            height: 64px;
            margin: 0 auto 5px;
            place-items: center;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 50%;
            background: rgba(255, 255, 255, .07);
        }

        .preview-empty-icon svg { width: 29px; height: 29px; }

        .preview-status {
            position: absolute;
            top: 14px;
            left: 14px;
            padding: 7px 11px;
            border-radius: 8px;
            color: #fff;
            background: rgba(15, 23, 42, .72);
            backdrop-filter: blur(8px);
            font-size: 13px;
            font-weight: 500;
        }

        .controls {
            position: absolute;
            left: 50%;
            bottom: 18px;
            display: flex;
            gap: 12px;
            transform: translateX(-50%);
        }

        .device-toggle {
            min-width: 132px;
            min-height: 46px;
            padding: 10px 15px;
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 999px;
            color: #fff;
            background: rgba(15, 23, 42, .82);
            font-size: 13px;
            font-weight: 600;
            backdrop-filter: blur(8px);
        }

        .device-toggle:hover { border-color: rgba(255, 255, 255, .4); background: rgba(30, 41, 59, .95); }
        .device-toggle.is-off { border-color: rgba(254, 202, 202, .25); background: #9f2929; }

        button:focus-visible, select:focus-visible, summary:focus-visible {
            outline: 3px solid rgba(30, 58, 138, .35);
            outline-offset: 3px;
        }

        .side-card {
            min-width: 0;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .class-summary {
            padding-bottom: 15px;
            border-bottom: 1px solid #edf2f5;
        }

        .class-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 8px;
            padding: 0;
            color: var(--brand);
            background: transparent;
            font-size: 13px;
            font-weight: 700;
        }

        .class-name { margin: 0; font-size: 20px; font-weight: 700; line-height: 1.45; letter-spacing: -.3px; overflow-wrap: anywhere; }

        .meta-list { display: grid; gap: 14px; }

        .meta-row {
            display: grid;
            grid-template-columns: 34px 1fr;
            gap: 10px;
            align-items: start;
            color: var(--muted);
        }

        .meta-row strong { display: block; margin-top: 2px; color: var(--ink); font-weight: 600; overflow-wrap: anywhere; }

        .check-panel {
            padding: 14px;
            border-radius: 10px;
            border: 1px solid var(--line);
            background: #f8fafc;
        }

        .check-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .volume {
            height: 6px;
            overflow: hidden;
            border-radius: 999px;
            background: #e2e8f0;
        }

        .volume > span {
            display: block;
            width: 0;
            height: 100%;
            border-radius: inherit;
            background: linear-gradient(90deg, #18a77d, #83cf41, #f5b942);
            transition: width 80ms linear;
        }

        .permission-note {
            display: none;
            margin: 0;
            padding: 12px;
            border: 1px solid var(--line);
            border-radius: 10px;
            color: #526176;
            background: #f8fafc;
            font-size: 13px;
            line-height: 1.6;
        }

        .permission-note.is-visible { display: block; }

        .secondary-action, .help-link {
            border: 0;
            color: var(--brand);
            background: transparent;
            font-weight: 600;
            text-decoration: none;
            text-underline-offset: 3px;
        }

        .secondary-action {
            display: none;
            width: 100%;
            padding: 10px;
            border: 1px solid #e2e8f0;
            border-radius: 11px;
            text-decoration: none;
            background: #fff;
        }

        .secondary-action.is-visible { display: block; }
        .secondary-action:hover { border-color: var(--brand); background: #fdf8f8; }
        .help-link { align-self: center; padding: 4px; font-size: 13px; }
        .help-link:hover { text-decoration: underline; }

        details {
            border: 1px solid var(--line);
            border-radius: 10px;
            background: #fff;
        }

        summary {
            padding: 13px 14px;
            cursor: pointer;
            font-weight: 600;
        }

        .settings { padding: 0 14px 14px; display: grid; gap: 11px; }

        label { display: grid; gap: 5px; color: #344054; font-size: 13px; font-weight: 700; }

        select {
            width: 100%;
            min-height: 42px;
            padding: 8px 34px 8px 10px;
            border: 1px solid #cdd7df;
            border-radius: 10px;
            color: var(--ink);
            background: #fff;
        }

        .join-button {
            width: 100%;
            min-height: 48px;
            margin-top: auto;
            padding: 12px 18px;
            border: 0;
            border-radius: 12px;
            color: #fff;
            background: var(--brand);
            box-shadow: none;
            font-size: 14px;
            font-weight: 700;
        }

        .join-button:disabled { cursor: wait; opacity: .65; }

        .join-button:not(:disabled):hover { background: var(--brand-dark); }

        .privacy-note {
            display: flex;
            align-items: flex-start;
            gap: 7px;
            margin: -4px 0 0;
            color: #7b8798;
            font-size: 11px;
            line-height: 1.4;
        }

        .privacy-note svg { flex: 0 0 auto; width: 14px; height: 14px; margin-top: 1px; }

        .join-error { margin: 0; color: var(--danger); font-size: 13px; }
        .join-error:empty { display: none; }

        .error-card {
            width: min(620px, 100%);
            margin: auto;
            padding: clamp(26px, 5vw, 46px);
            text-align: center;
        }

        .error-icon { font-size: 48px; }

        .back-button {
            display: inline-flex;
            margin-top: 18px;
            padding: 11px 18px;
            border: 1px solid #e2e8f0;
            border-radius: 11px;
            color: var(--brand);
            background: #fff;
            font-weight: 800;
        }

        dialog {
            width: min(900px, calc(100% - 28px));
            padding: 0;
            border: 0;
            border-radius: 12px;
            box-shadow: 0 18px 48px rgba(15, 23, 42, .24);
        }

        dialog::backdrop { background: rgba(15, 23, 42, .62); }

        .dialog-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 18px 20px;
            border-bottom: 1px solid var(--line);
        }

        .dialog-head h2 { margin: 0; font-size: 19px; }

        .dialog-close {
            width: 36px;
            height: 36px;
            border: 0;
            border-radius: 9px;
            color: var(--ink);
            background: #eef2f5;
            font-size: 22px;
        }

        .dialog-body { max-height: min(76vh, 940px); overflow: auto; padding: 16px; color: var(--muted); }

        .guide-mobile { display: none; margin: 0 0 14px; padding-left: 20px; }
        .guide-mobile li + li { margin-top: 8px; }
        .mobile-session-summary { display: none; }

        .guide-image {
            width: 100%;
            height: auto;
            display: block;
            border-radius: 8px;
        }

        @media (max-width: 820px) {
            body {
                padding-top: max(12px, env(safe-area-inset-top, 0px));
                padding-right: env(safe-area-inset-right, 0px);
                padding-left: env(safe-area-inset-left, 0px);
            }
            .mobile-session-summary { display: grid; gap: 3px; margin: 7px 0 0; padding: 8px 10px; border: 1px solid var(--line); border-radius: 10px; background: rgba(255,255,255,.85); }
            .mobile-session-title { display: -webkit-box; -webkit-box-orient: vertical; -webkit-line-clamp: 2; overflow: hidden; margin: 0; font-size: 13px; font-weight: 700; line-height: 1.4; overflow-wrap: anywhere; }
            .mobile-session-time { color: var(--ink); font-size: 12px; font-weight: 600; }
            .mobile-session-teacher { margin: 0; color: var(--muted); font-size: 12px; overflow-wrap: anywhere; }
            .mobile-session-footer { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 5px 8px; color: var(--muted); font-size: 11px; }
            .mobile-session-status { display: inline-flex; align-items: center; gap: 5px; font-weight: 600; }
            .mobile-session-status::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: #94a3b8; }
            .mobile-session-status.is-due, .mobile-session-status.is-started { color: #15803d; }
            .mobile-session-status.is-due::before, .mobile-session-status.is-started::before { background: #16a34a; }
            .guide-desktop { display: none; }
            .guide-mobile { display: block; }
            .class-summary, .meta-list, .heading .eyebrow, .heading .subtitle,
            .preview-empty > span:last-child, .privacy-note, .permission-note.is-hint { display: none; }
        }

        @media (max-width: 820px) and (orientation: portrait) {
            .page { width: min(100% - 24px, 680px); padding-top: 18px; justify-content: flex-start; }
            .heading { margin-bottom: 22px; }
            .layout { grid-template-columns: 1fr; }
            .preview { min-height: 300px; }
            .side-card { padding: 18px; }
            .join-button { position: static; }
        }

        @media (max-height: 600px) and (orientation: landscape) {
            .page { width: calc(100% - 24px); padding: 12px 0; justify-content: flex-start; }
            .heading { margin-bottom: 10px; }
            .subtitle, .eyebrow { display: none; }
            h1 { font-size: 23px; }
            .layout { grid-template-columns: minmax(0, 1.25fr) minmax(320px, .75fr); gap: 12px; }
            .preview { min-height: 330px; }
            .side-card { padding: 15px; gap: 11px; }
        }

        @media (max-width: 480px) {
            body { background: linear-gradient(155deg, #f3edf1 0%, #f4f6f9 48%, #edf2f7 100%); }
            .page { width: calc(100% - 24px); min-height: 0; margin: 0 auto; padding: 0 0 max(20px, env(safe-area-inset-bottom)); background: transparent; }
            .page:has(.error-card) { padding: 16px; }
            .heading { position: relative; margin: 0 0 12px; padding: 18px; overflow: hidden; border: 1px solid rgba(226, 232, 240, .9); border-radius: 22px; background: rgba(255, 255, 255, .96); box-shadow: 0 10px 28px rgba(51, 40, 58, .07); }
            .heading::before { position: absolute; top: 0; left: 18px; width: 44px; height: 3px; border-radius: 0 0 4px 4px; background: linear-gradient(90deg, var(--brand), #bd5b69); content: ''; }
            h1 { padding: 0; color: #111827; font-size: 20px; font-weight: 700; letter-spacing: -.65px; line-height: 1.35; text-wrap: balance; }
            .mobile-session-summary { gap: 7px; margin-top: 14px; padding: 12px; border: 1px solid #edf0f4; border-radius: 14px; background: linear-gradient(145deg, #fbfcfd, #f6f8fa); box-shadow: inset 0 1px 0 #fff; }
            .mobile-session-title { font-size: 13px; font-weight: 700; line-height: 1.45; color: #273449; }
            .mobile-session-time { display: flex; align-items: center; gap: 6px; color: var(--brand-dark); font-size: 12px; }
            .mobile-session-time svg { flex: 0 0 14px; width: 14px; height: 14px; color: var(--brand); }
            .mobile-session-teacher { color: #526176; line-height: 1.5; }
            .mobile-session-footer { padding-top: 7px; margin-top: 1px; border-top: 1px solid #e9edf2; font-size: 11px; }
            .mobile-session-status { padding: 4px 8px; border-radius: 999px; color: #526176; background: #edf1f5; }
            .mobile-session-status.is-due, .mobile-session-status.is-started { color: #166534; background: #effaf3; }
            .layout { gap: 0; grid-template-columns: minmax(0, 1fr); overflow: hidden; border: 1px solid rgba(226, 232, 240, .92); border-radius: 20px; background: rgba(255, 255, 255, .97); box-shadow: 0 10px 28px rgba(51, 40, 58, .065); }
            .preview-card, .side-card { border: 0; border-radius: 0; background: transparent; box-shadow: none; }
            .preview-card { position: relative; padding: 12px 12px 0; }
            .section-head { position: absolute; width: 1px; height: 1px; padding: 0; overflow: hidden; clip-path: inset(50%); white-space: nowrap; }
            .section-title { gap: 8px; font-size: 13px; font-weight: 600; }
            .section-title-icon { width: 28px; height: 28px; border-radius: 9px; }
            .device-health { display: none; }
            .preview { aspect-ratio: 16 / 10; border-radius: 15px; min-height: 195px; border: 1px solid #29364a; box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .03); }
            .preview-empty { gap: 7px; padding: 32px 12px 62px; background: radial-gradient(ellipse at 50% 25%, #364259, #1b2333 85%); }
            .preview-empty strong { font-size: 12px; font-weight: 500; color: #d3dce9; }
            .preview-empty-icon { width: 40px; height: 40px; margin-bottom: 0; border-radius: 13px; background: rgba(255, 255, 255, .06); box-shadow: 0 0 0 5px rgba(255, 255, 255, .025); }
            .preview-empty-icon svg { width: 23px; height: 23px; }
            .preview-status { top: 10px; left: 10px; padding: 5px 9px; border: 1px solid rgba(255, 255, 255, .1); border-radius: 999px; background: rgba(15, 23, 42, .42); color: #cbd5e1; font-size: 10px; }
            .controls { bottom: 10px; width: calc(100% - 20px); gap: 8px; }
            .device-toggle { display: inline-flex; align-items: center; justify-content: center; gap: 7px; flex: 1; min-width: 0; min-height: 44px; padding: 8px; border-radius: 999px; font-size: 12px; font-weight: 500; }
            .device-toggle.is-off { border-color: rgba(255, 255, 255, .16); background: rgba(255, 255, 255, .09); color: #e2e8f0; }
            .device-toggle::before, .secondary-action::before {
                content: '';
                display: inline-block;
                flex: 0 0 16px;
                width: 16px;
                height: 16px;
                background: currentColor;
                -webkit-mask: var(--control-icon) center / contain no-repeat;
                mask: var(--control-icon) center / contain no-repeat;
            }
            #microphoneToggle, #startCheck { --control-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='1.8' stroke-linecap='round'%3E%3Crect x='9' y='2' width='6' height='12' rx='3'/%3E%3Cpath d='M5 10v2a7 7 0 0 0 14 0v-2M12 19v3M8 22h8'/%3E%3C/svg%3E"); }
            #cameraToggle { --control-icon: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='1.8' stroke-linejoin='round'%3E%3Crect x='3' y='5' width='13' height='14' rx='3'/%3E%3Cpath d='m16 10 5-3v10l-5-3'/%3E%3C/svg%3E"); }
            .device-toggle.is-off::before { color: #fda4af; }
            .side-card { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 8px 10px; padding: 14px 16px 16px; }
            .check-panel, .permission-note, .secondary-action, .join-error, .join-button { grid-column: 1 / -1; }
            .check-panel { padding: 0 0 4px; border: 0; background: transparent; }
            .check-title { margin-bottom: 9px; font-size: 12px; font-weight: 600; }
            #micState { padding: 3px 7px; border-radius: 6px; background: #f1f5f9; color: #526176; font-size: 11px; font-weight: 500; }
            .volume { height: 5px; background: #edf1f6; }
            .secondary-action.is-visible { display: flex; align-items: center; justify-content: center; gap: 8px; }
            .secondary-action { min-height: 44px; padding: 10px; border-color: #ecd5d8; border-radius: 11px; background: #fbf2f3; color: var(--brand-dark); font-size: 12px; font-weight: 600; }
            details { border-color: #e6eaf1; background: #fff; border-radius: 11px; }
            .side-card details[open], .side-card details[open] + .help-link { grid-column: 1 / -1; }
            summary { min-height: 44px; padding: 13px 9px; font-size: 12px; font-weight: 500; }
            .settings { padding: 0 9px 10px; }
            .help-link { align-self: stretch; min-height: 44px; padding: 7px; border: 1px solid #e6eaf1; border-radius: 11px; color: #526176; background: #fff; font-size: 12px; line-height: 1.4; font-weight: 500; text-align: center; }
            .join-button { min-height: 50px; padding: 12px; margin-top: 2px; border: 1px solid rgba(255, 255, 255, .12); border-radius: 12px; background: linear-gradient(110deg, #922535, #701424); box-shadow: 0 8px 18px rgba(30, 58, 138, .2); font-size: 13px; font-weight: 600; }
            .guest-identity { margin-bottom: 4px; }
            .guest-identity input, .settings select { font-size: 16px; }
            .device-toggle:active, .secondary-action:active, .join-button:active { filter: brightness(.94); }
        }
    </style>
</head>
<body>
<main class="page">
    @if($error)
        <section class="card error-card" role="alert">
            <div class="error-icon" aria-hidden="true">⚠️</div>
            <h1>{{ $copy['error_title'] }}</h1>
            <p>{{ $error }}</p>
            <button class="back-button" type="button" onclick="history.back()">{{ $copy['back'] }}</button>
        </section>
    @else
        <header class="heading">
            <div class="heading-copy">
                <p class="eyebrow">{{ $copy['eyebrow'] }} · {{ $serverLabel ?? $copy['server_unknown'] }}</p>
                <h1>{{ $copy['title'] }}</h1>
                <p class="subtitle">{{ $copy['subtitle'] }}</p>
                <section class="mobile-session-summary" aria-label="{{ $copy['session_info'] }}">
                    <h2 class="mobile-session-title" title="{{ $className }}">{{ $className }}</h2>
                    <div class="mobile-session-time">
                        <svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 11h18"/></svg>
                        <span>{{ $sessionTime }}</span>
                    </div>
                    <p class="mobile-session-teacher">{{ $copy['teacher'] }}: {{ $teacherName ?: $copy['unassigned'] }}</p>
                    <div class="mobile-session-footer">
                        <span>{{ $serverLabel ?? $copy['server_unknown'] }}</span>
                        @if (!empty($sessionStatus))
                            <span class="mobile-session-status is-{{ $sessionStatusKind }}">{{ $sessionStatus }}</span>
                        @endif
                    </div>
                </section>
            </div>
        </header>

        <div class="layout">
            <section class="card preview-card" aria-label="{{ $copy['preview'] }}">
                <div class="section-head">
                    <h2 class="section-title">
                        <span class="section-title-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="15" height="14" rx="3"/><path d="m18 10 3-2v8l-3-2"/></svg>
                        </span>
                        {{ $copy['preview'] }}
                    </h2>
                    <span class="device-health">{{ $copy['local_preview'] }}</span>
                </div>
                <div class="preview">
                    <video id="cameraPreview" muted autoplay playsinline></video>
                    <div class="preview-empty" id="previewEmpty">
                        <span class="preview-empty-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="6" width="14" height="12" rx="3"/><path d="m17 10 4-2v8l-4-2"/><path d="m4 4 16 16"/></svg>
                        </span>
                        <strong>{{ $copy['camera_off'] }}</strong>
                        <span>{{ $copy['camera_optional'] }}</span>
                    </div>
                    <span class="preview-status" id="previewStatus">{{ $copy['ready_check'] }}</span>
                    <div class="controls">
                        <button class="device-toggle" id="microphoneToggle" type="button" aria-pressed="true">{{ $copy['mic_on'] }}</button>
                        <button class="device-toggle" id="cameraToggle" type="button" aria-pressed="true">{{ $copy['camera_on'] }}</button>
                    </div>
                </div>
            </section>

            <section class="card side-card">
                @if($publicGuest)
                    <div class="guest-identity">
                        <label for="guestName">{{ $copy['guest_name'] }}</label>
                        <input id="guestName" type="text" autocomplete="name" maxlength="{{ $guestNameMaxLength }}" required placeholder="{{ $copy['guest_name_placeholder'] }}">
                        <p>{{ $copy[$guestApproval ? 'guest_approval' : 'guest_direct'] }}</p>
                    </div>
                @endif
                <div class="class-summary">
                    <span class="class-badge">{{ $copy['session_info'] }}</span>
                    <h2 class="class-name">{{ $className }}</h2>
                    @if($alreadyJoined)
                        <p class="subtitle">{{ $copy['rejoin'] }}</p>
                    @endif
                </div>

                <div class="meta-list">
                    <div class="meta-row">
                        <span class="meta-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M5 21a7 7 0 0 1 14 0"/></svg></span>
                        <span>{{ $copy['participant'] }}<strong>{{ $publicGuest ? $copy['guest'] : $participantName . ' · ' . $participantRole }}</strong></span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 10 9-5 9 5-9 5-9-5Z"/><path d="M7 13v4c3 2 7 2 10 0v-4"/></svg></span>
                        <span>{{ $copy['teacher'] }}<strong>{{ $teacherName }}</strong></span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M16 3v4M8 3v4M3 10h18"/></svg></span>
                        <span>{{ $copy['time'] }}<strong>{{ $sessionTime }}</strong></span>
                    </div>
                </div>

                <div class="check-panel">
                    <div class="check-title"><span>{{ $copy['mic_level'] }}</span><span id="micState">{{ $copy['off'] }}</span></div>
                    <div class="volume" role="meter" aria-label="{{ $copy['mic_level'] }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                        <span id="volumeLevel"></span>
                    </div>
                </div>

                <p class="permission-note is-visible is-hint" id="permissionNote" role="status">{{ $copy['permission_hint'] }}</p>
                <button class="secondary-action is-visible" id="startCheck" type="button">{{ $copy['start_check'] }}</button>

                <details>
                    <summary>{{ $copy['settings'] }}</summary>
                    <div class="settings">
                        <label>{{ $copy['microphone'] }}<select id="microphoneSelect"><option value="">{{ $copy['system_default'] }}</option></select></label>
                        <label>{{ $copy['camera'] }}<select id="cameraSelect"><option value="">{{ $copy['system_default'] }}</option></select></label>
                        <label>{{ $copy['speaker'] }}<select id="speakerSelect"><option value="">{{ $copy['system_default'] }}</option></select></label>
                    </div>
                </details>

                <button class="help-link" id="openHelp" type="button">{{ $copy['help'] }}</button>
                <p class="join-error" id="joinError" role="alert"></p>
                <button class="join-button" id="joinButton" type="button">{{ $copy['join'] }}</button>
                <p class="privacy-note">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                    {{ $copy['privacy'] }}
                </p>
            </section>
        </div>

        <dialog id="helpDialog" aria-labelledby="helpTitle">
            <div class="dialog-head">
                <h2 id="helpTitle">{{ $copy['help_title'] }}</h2>
                <button class="dialog-close" id="closeHelp" type="button" aria-label="{{ $copy['close'] }}">×</button>
            </div>
            <div class="dialog-body">
                <p class="guide-desktop">{{ $copy['guide_steps'] }}</p>
                <ol class="guide-mobile">
                    <li>{{ $copy['guide_browser_mobile'] }}</li>
                    <li>{{ $copy['guide_app_mobile'] }}</li>
                </ol>
                @if($locale === 'vi')
                <picture>
                    <source
                        media="(max-width: 820px)"
                        srcset="{{ rtrim((string) config('filesystems.disks.r2.url'), '/') }}/prejoin/assets/huong-dan-mic-cam-mobile.png"
                    >
                    <img
                        class="guide-image"
                        src="{{ config('site_assets.public_prejoin_assets_huong_dan_mic_cam') }}"
                        alt="{{ $copy['guide_alt'] }}"
                    >
                </picture>
                @endif
            </div>
        </dialog>

        <script>
            (() => {
                'use strict';

                const copy = @json($copy);
                const locale = @json($locale);
                const storageKeys = {
                    microphone: 'bbb.prejoin.microphone',
                    camera: 'bbb.prejoin.camera',
                    speaker: 'bbb.prejoin.speaker',
                    microphoneEnabled: 'bbb.prejoin.microphone.enabled',
                    cameraEnabled: 'bbb.prejoin.camera.enabled',
                    pending: 'bbb.prejoin.pending'
                };
                const elements = {
                    video: document.getElementById('cameraPreview'),
                    empty: document.getElementById('previewEmpty'),
                    status: document.getElementById('previewStatus'),
                    microphoneToggle: document.getElementById('microphoneToggle'),
                    cameraToggle: document.getElementById('cameraToggle'),
                    microphoneSelect: document.getElementById('microphoneSelect'),
                    cameraSelect: document.getElementById('cameraSelect'),
                    speakerSelect: document.getElementById('speakerSelect'),
                    volume: document.getElementById('volumeLevel'),
                    volumeMeter: document.querySelector('.volume'),
                    micState: document.getElementById('micState'),
                    permissionNote: document.getElementById('permissionNote'),
                    startCheck: document.getElementById('startCheck'),
                    joinButton: document.getElementById('joinButton'),
                    joinError: document.getElementById('joinError'),
                    helpDialog: document.getElementById('helpDialog')
                };
                const storage = {
                    get(key) {
                        try { return localStorage.getItem(key); } catch (error) { return null; }
                    },
                    set(key, value) {
                        try { localStorage.setItem(key, value); } catch (error) {}
                    }
                };
                const readEnabled = (key) => storage.get(key) !== 'false';
                let microphoneEnabled = readEnabled(storageKeys.microphoneEnabled);
                let cameraEnabled = readEnabled(storageKeys.cameraEnabled);
                let mediaStream = null;
                let audioContext = null;
                let analyserFrame = null;
                let joining = false;
                let checking = false;
                let checkState = 'idle';

                const stopMedia = async () => {
                    if (analyserFrame) {
                        cancelAnimationFrame(analyserFrame);
                        analyserFrame = null;
                    }

                    if (mediaStream) {
                        mediaStream.getTracks().forEach((track) => track.stop());
                        mediaStream = null;
                    }

                    elements.video.pause();
                    elements.video.srcObject = null;

                    if (audioContext) {
                        const context = audioContext;
                        audioContext = null;
                        await context.close().catch(() => {});
                    }

                    elements.volume.style.width = '0%';
                    elements.volumeMeter.setAttribute('aria-valuenow', '0');
                };

                const waitForDeviceRelease = () => new Promise((resolve) => {
                    requestAnimationFrame(() => setTimeout(resolve, 400));
                });

                const selectedConstraint = (select, storageKey) => {
                    const deviceId = select.value || storage.get(storageKey);

                    return deviceId ? {deviceId: {ideal: deviceId}} : true;
                };

                const requestStream = async () => {
                    const constraints = {
                        audio: microphoneEnabled ? selectedConstraint(elements.microphoneSelect, storageKeys.microphone) : false,
                        video: cameraEnabled ? selectedConstraint(elements.cameraSelect, storageKeys.camera) : false
                    };

                    if (!constraints.audio && !constraints.video) {
                        return new MediaStream();
                    }

                    try {
                        return await navigator.mediaDevices.getUserMedia(constraints);
                    } catch (error) {
                        if (error.name === 'NotAllowedError' || error.name === 'SecurityError') {
                            throw error;
                        }

                        const tracks = [];
                        const requests = [];

                        if (constraints.audio) {
                            requests.push(navigator.mediaDevices.getUserMedia({audio: constraints.audio}).then((stream) => tracks.push(...stream.getTracks())));
                        }

                        if (constraints.video) {
                            requests.push(navigator.mediaDevices.getUserMedia({video: constraints.video}).then((stream) => tracks.push(...stream.getTracks())));
                        }

                        await Promise.allSettled(requests);

                        if (!tracks.length) {
                            throw error;
                        }

                        return new MediaStream(tracks);
                    }
                };

                const fillDevices = async () => {
                    if (!navigator.mediaDevices?.enumerateDevices) return;

                    const devices = await navigator.mediaDevices.enumerateDevices();
                    const groups = {
                        audioinput: [elements.microphoneSelect, storageKeys.microphone, copy.microphone],
                        videoinput: [elements.cameraSelect, storageKeys.camera, copy.camera],
                        audiooutput: [elements.speakerSelect, storageKeys.speaker, copy.speaker]
                    };

                    Object.values(groups).forEach(([select]) => {
                        while (select.options.length > 1) select.remove(1);
                    });

                    devices.forEach((device, index) => {
                        if (!groups[device.kind]) return;
                        const [select, , fallback] = groups[device.kind];
                        const option = document.createElement('option');
                        option.value = device.deviceId;
                        option.textContent = device.label || `${fallback} ${index + 1}`;
                        select.appendChild(option);
                    });

                    Object.values(groups).forEach(([select, key]) => {
                        const remembered = storage.get(key);
                        if (remembered && Array.from(select.options).some((option) => option.value === remembered)) {
                            select.value = remembered;
                        }
                    });
                };

                const startMeter = (stream) => {
                    const audioTrack = stream.getAudioTracks()[0];
                    if (!audioTrack || !microphoneEnabled) return;

                    const AudioContextClass = window.AudioContext || window.webkitAudioContext;
                    if (!AudioContextClass) return;

                    audioContext = new AudioContextClass();
                    const source = audioContext.createMediaStreamSource(new MediaStream([audioTrack]));
                    const analyser = audioContext.createAnalyser();
                    const data = new Uint8Array(analyser.frequencyBinCount);
                    analyser.fftSize = 256;
                    source.connect(analyser);

                    const update = () => {
                        analyser.getByteFrequencyData(data);
                        const average = data.reduce((sum, value) => sum + value, 0) / data.length;
                        const level = Math.min(100, Math.round(average * 1.35));
                        elements.volume.style.width = `${level}%`;
                        elements.volumeMeter.setAttribute('aria-valuenow', String(level));
                        analyserFrame = requestAnimationFrame(update);
                    };

                    update();
                };

                const updateUi = () => {
                    const hasMicrophone = Boolean(mediaStream?.getAudioTracks().length);
                    const hasCamera = Boolean(mediaStream?.getVideoTracks().length);
                    const microphoneActive = microphoneEnabled && hasMicrophone;
                    const cameraActive = cameraEnabled && hasCamera;

                    elements.microphoneToggle.classList.toggle('is-off', !microphoneActive);
                    elements.microphoneToggle.setAttribute('aria-pressed', String(microphoneActive));
                    elements.microphoneToggle.textContent = microphoneActive ? copy.mic_on : copy.mic_off;
                    elements.cameraToggle.classList.toggle('is-off', !cameraActive);
                    elements.cameraToggle.setAttribute('aria-pressed', String(cameraActive));
                    elements.cameraToggle.textContent = cameraActive ? copy.camera_on : copy.camera_off;
                    elements.empty.hidden = cameraActive;
                    elements.video.hidden = !cameraActive;
                    elements.micState.textContent = microphoneActive ? copy.receiving : copy.off;
                    elements.status.textContent = cameraActive || microphoneActive
                        ? copy.ready
                        : (checking
                            ? copy.waiting_permission
                            : (checkState === 'error' ? copy.check_failed : copy.ready_check));
                    elements.joinButton.textContent = microphoneActive && cameraActive
                        ? copy.join
                        : copy.join_off;

                    if (!microphoneActive) {
                        elements.volume.style.width = '0%';
                        elements.volumeMeter.setAttribute('aria-valuenow', '0');
                    }
                };

                const startMedia = async () => {
                    if (checking) return;

                    const requestedMicrophone = microphoneEnabled;
                    const requestedCamera = cameraEnabled;

                    checking = true;
                    checkState = 'checking';
                    await stopMedia();
                    elements.permissionNote.classList.remove('is-visible', 'is-hint');
                    elements.startCheck.classList.remove('is-visible');
                    elements.startCheck.disabled = true;
                    elements.status.textContent = copy.checking;

                    if (!navigator.mediaDevices?.getUserMedia) {
                        elements.permissionNote.textContent = copy.unsupported;
                        elements.permissionNote.classList.add('is-visible');
                        microphoneEnabled = false;
                        cameraEnabled = false;
                        checkState = 'error';
                        checking = false;
                        elements.startCheck.disabled = false;
                        elements.startCheck.textContent = checkState === 'error' ? copy.retry : copy.start_check;
                        elements.startCheck.classList.add('is-visible');
                        updateUi();
                        return;
                    }

                    try {
                        mediaStream = await requestStream();
                        mediaStream.getAudioTracks().forEach((track) => { track.enabled = microphoneEnabled; });
                        mediaStream.getVideoTracks().forEach((track) => { track.enabled = cameraEnabled; });
                        elements.video.srcObject = mediaStream;
                        await elements.video.play().catch(() => {});
                        await fillDevices();
                        startMeter(mediaStream);
                        checkState = 'ready';
                    } catch (error) {
                        microphoneEnabled = requestedMicrophone;
                        cameraEnabled = requestedCamera;
                        elements.permissionNote.textContent = error.name === 'NotAllowedError'
                            ? copy.permission_denied
                            : copy.missing_device;
                        elements.permissionNote.classList.add('is-visible');
                        checkState = 'error';
                        await fillDevices().catch(() => {});
                    } finally {
                        checking = false;
                        elements.startCheck.disabled = false;
                        elements.startCheck.textContent = checkState === 'error' ? copy.retry : copy.start_check;
                    }

                    if (!mediaStream?.getTracks().length) {
                        elements.startCheck.classList.add('is-visible');
                    }
                    updateUi();
                };

                const toggleMicrophone = async () => {
                    microphoneEnabled = !microphoneEnabled;
                    storage.set(storageKeys.microphoneEnabled, String(microphoneEnabled));

                    if (microphoneEnabled && !mediaStream?.getAudioTracks().length) {
                        await startMedia();
                        return;
                    }

                    mediaStream?.getAudioTracks().forEach((track) => { track.enabled = microphoneEnabled; });
                    updateUi();
                };

                const toggleCamera = async () => {
                    cameraEnabled = !cameraEnabled;
                    storage.set(storageKeys.cameraEnabled, String(cameraEnabled));

                    if (cameraEnabled && !mediaStream?.getVideoTracks().length) {
                        await startMedia();
                        return;
                    }

                    mediaStream?.getVideoTracks().forEach((track) => { track.enabled = cameraEnabled; });
                    updateUi();
                };

                const postJoin = async (media, attempt = 0) => {
                    const joinUrl = new URL(`${window.location.pathname.replace(/\/$/, '')}/join`, window.location.origin);
                    joinUrl.searchParams.set('lang', locale);
                    const response = await fetch(joinUrl, {
                        method: 'POST',
                        headers: {'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content},
                        credentials: @json($publicGuest ? 'same-origin' : 'omit'),
                        cache: 'no-store',
                        body: JSON.stringify(media)
                    });
                    const payload = await response.json().catch(() => ({}));

                    if (response.status === 409 && payload.code === 'join_in_progress' && attempt < 3) {
                        await new Promise((resolve) => setTimeout(resolve, 800));
                        return postJoin(media, attempt + 1);
                    }

                    if (!response.ok || !payload.join_url) {
                        throw new Error(response.status === 429 ? copy.rate_limit : (payload.errors?.name ? copy.guest_name_required : (payload.message || copy.join_failed)));
                    }

                    storage.set(storageKeys.pending, String(Date.now()));
                    window.location.assign(payload.join_url);
                };

                elements.microphoneToggle.addEventListener('click', toggleMicrophone);
                elements.cameraToggle.addEventListener('click', toggleCamera);
                elements.startCheck.addEventListener('click', startMedia);
                elements.microphoneSelect.addEventListener('change', () => {
                    storage.set(storageKeys.microphone, elements.microphoneSelect.value);
                    startMedia();
                });
                elements.cameraSelect.addEventListener('change', () => {
                    storage.set(storageKeys.camera, elements.cameraSelect.value);
                    startMedia();
                });
                elements.speakerSelect.addEventListener('change', async () => {
                    storage.set(storageKeys.speaker, elements.speakerSelect.value);
                    if (typeof elements.video.setSinkId === 'function') {
                        await elements.video.setSinkId(elements.speakerSelect.value).catch(() => {});
                    }
                });
                elements.joinButton.addEventListener('click', async () => {
                    if (joining) return;
                    const guestName = document.getElementById('guestName');
                    if (guestName && (!guestName.value.trim() || !guestName.reportValidity())) {
                        guestName.focus();
                        elements.joinError.textContent = copy.guest_name_required;
                        return;
                    }
                    joining = true;
                    elements.joinButton.disabled = true;
                    elements.joinButton.textContent = copy.joining;
                    elements.joinError.textContent = '';
                    const isActive = (tracks) => tracks?.some((track) => track.readyState === 'live' && track.enabled) || false;
                    const media = {
                        microphone_enabled: microphoneEnabled && isActive(mediaStream?.getAudioTracks()),
                        camera_enabled: cameraEnabled && isActive(mediaStream?.getVideoTracks())
                    };
                    if (guestName) media.name = guestName.value.trim();
                    await stopMedia();
                    await waitForDeviceRelease();

                    try {
                        await postJoin(media);
                    } catch (error) {
                        joining = false;
                        elements.joinButton.disabled = false;
                        elements.joinError.textContent = error instanceof TypeError ? copy.network_error : (error.message || copy.join_failed);
                        microphoneEnabled = false;
                        cameraEnabled = false;
                        updateUi();
                    }
                });
                document.getElementById('openHelp').addEventListener('click', () => elements.helpDialog.showModal());
                document.getElementById('closeHelp').addEventListener('click', () => elements.helpDialog.close());
                elements.helpDialog.addEventListener('click', (event) => {
                    if (event.target === elements.helpDialog) elements.helpDialog.close();
                });
                window.addEventListener('pagehide', () => { void stopMedia(); });
                window.addEventListener('beforeunload', () => { void stopMedia(); });

                if (navigator.mediaDevices?.addEventListener) {
                    navigator.mediaDevices.addEventListener('devicechange', () => fillDevices().catch(() => {}));
                }

                updateUi();
                fillDevices().catch(() => {});
            })();
        </script>
    @endif
</main>
</body>
</html>
