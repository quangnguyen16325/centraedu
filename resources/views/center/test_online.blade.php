@extends('center.frontend_master')

@section('title', 'Đấu trường thi thử ' . ($arenaExamLabel ?? 'JLPT') . ' — ' . setting('center.name', 'Centra Edu'))

@section('exam_materials_floating', '1')

@section('styles')
    <style>
        :root {
            --arena-bg: #fff7f7;
            --arena-bg-dark: #f1f5f9;
            --arena-panel: rgba(255, 255, 255, 0.75);
            --arena-panel-border: rgba(15, 23, 42, 0.08);
            --arena-red: #dc2626;
            --arena-red-dark: #991b1b;
            --arena-red-soft: rgba(220, 38, 38, 0.08);
            --arena-coral: #e11d48;
            --arena-ink: #0f172a;
            --arena-mute: #475569;
            --arena-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
            --arena-radius-xl: 30px;
            --arena-radius-lg: 20px;
            --arena-radius-md: 14px;
        }

        .arena-page {
            min-height: 100vh;
            background: var(--arena-bg);
            color: var(--arena-ink);
        }

        .arena-hero {
            position: relative;
            padding: 0;
        }

        .arena-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top center, rgba(220, 38, 38, 0.08), transparent 60%);
            pointer-events: none;
        }

        .arena-hero .container-ud {
            max-width: 100%;
            width: 100%;
            padding: 0;
        }

        .arena-hero__banner-wrap {
            position: relative;
            z-index: 1;
            display: block;
            width: 100%;
            margin-left: auto;
            margin-right: auto;
            padding: 0;
            overflow: hidden;
            background: transparent;
            border: none;
            box-shadow: none;
        }

        .arena-hero__banner-wrap::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 140px;
            background: linear-gradient(to bottom, rgba(248, 250, 252, 0) 0%, var(--arena-bg) 100%);
            pointer-events: none;
            z-index: 2;
        }

        .arena-hero__banner {
            position: relative;
            display: block;
            width: 100%;
            height: auto;
            border-radius: 0;
            transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .arena-hero__banner-wrap:hover .arena-hero__banner {
            transform: scale(1.01);
        }

        @keyframes arenaBannerFloat {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-4px);
            }
        }

        .arena-main {
            position: relative;
            z-index: 3;
            margin-top: -60px;
            padding: 24px 0 90px;
            background: transparent;
        }

        .arena-empty {
            padding: 60px 24px;
            border-radius: var(--arena-radius-xl);
            text-align: center;
            background: #ffffff;
            border: 1px solid rgba(15, 23, 42, 0.08);
            box-shadow: var(--arena-shadow);
        }

        .arena-empty i {
            font-size: 48px;
            color: #64748b;
            margin-bottom: 16px;
        }

        .arena-empty h2 {
            margin: 0 0 8px;
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
        }

        .arena-empty p {
            margin: 0;
            color: var(--arena-mute);
            font-size: 14px;
        }

        .arena-section {
            margin-top: 40px;
        }

        .arena-section__head {
            margin-bottom: 24px;
        }

        .arena-section__head h2 {
            margin: 0;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.02em;
            background: linear-gradient(135deg, #7f1d1d, #dc2626);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .arena-section__head p {
            margin: 6px 0 0;
            color: var(--arena-mute);
            font-size: 15px;
        }

        .arena-section__head.is-hero-style {
            text-align: center;
            margin-bottom: 36px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .arena-section__head.is-hero-style .arena-section__tag {
            display: inline-block;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: #b91c1c;
            background: rgba(220, 38, 38, 0.09);
            padding: 6px 16px;
            border-radius: 99px;
            margin-bottom: 12px;
        }

        .arena-section__head.is-hero-style h2 {
            font-size: 34px;
            font-weight: 900;
            letter-spacing: -0.01em;
            background: linear-gradient(135deg, #7f1d1d 0%, #dc2626 55%, #fb7185 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 0;
            text-transform: uppercase;
        }

        .arena-section__head.is-hero-style .arena-section__divider {
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #dc2626, #fb7185);
            border-radius: 99px;
            margin: 14px 0;
        }

        .arena-section__head.is-hero-style p {
            font-size: 16px;
            color: #475569;
            font-weight: 500;
            margin: 0;
            letter-spacing: 0.01em;
        }

        .arena-round-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 24px;
        }

        .arena-round-card {
            --round-accent: #dc2626;
            --round-soft: rgba(220, 38, 38, 0.05);
            --round-border: rgba(220, 38, 38, 0.12);
            --round-glow: rgba(220, 38, 38, 0.04);
            position: relative;
            display: flex;
            flex-direction: column;
            min-height: 480px;
            padding: 24px;
            border-radius: var(--arena-radius-xl);
            background-color: #ffffff;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='40' viewBox='0 0 80 40'%3E%3Cpath d='M0 40c0-11.046 8.954-20 20-20s20 8.954 20 20H0zm20-2c9.941 0 18-8.059 18-18S30.041 2 20 2 2 10.059 2 20s8.059 18 18 18zm0-4c7.732 0 14-6.268 14-14S27.732 6 20 6 6 12.268 6 20s6.268 14 14 14zm0-4c5.523 0 10-4.477 10-10S25.523 10 20 10s-10 4.477-10 10 4.477 10 10 10zm0-4c3.314 0 6-2.686 6-6s-2.686-6-6-6-6 2.686-6 6 2.686 6 6 6zm40 16c0-11.046 8.954-20 20-20s20 8.954 20 20H40zm20-2c9.941 0 18-8.059 18-18S70.041 2 60 2 42 10.059 42 20s8.059 18 18 18zm0-4c7.732 0 14-6.268 14-14S67.732 6 60 6s-14 6.268-14 14 6.268 14 14 14zm0-4c5.523 0 10-4.477 10-10S65.523 10 60 10s-10 4.477-10 10 4.477 10 10 10zm0-4c3.314 0 6-2.686 6-6s-2.686-6-6-6-6 2.686-6 6 2.686 6 6 6z' fill='%2364748b' fill-opacity='0.03'/%3E%3C/svg%3E");
            border: 1px solid rgba(15, 23, 42, 0.08);
            box-shadow: var(--arena-shadow);
            color: #0f172a;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            overflow: hidden;
        }

        .arena-round-card:hover {
            transform: translateY(-6px);
            border-color: var(--round-accent);
            box-shadow: 0 20px 40px var(--round-glow);
            color: #0f172a;
            text-decoration: none;
        }

        .arena-round-card.is-active {
            border-color: var(--round-accent);
            box-shadow: 0 15px 35px var(--round-glow);
            border-width: 2px;
            background: #ffffff;
        }

        .arena-round-card__wave {
            position: absolute;
            top: 0;
            right: 0;
            width: 80px;
            height: 80px;
            pointer-events: none;
            overflow: hidden;
        }

        .arena-round-card__top {
            display: flex;
            justify-content: flex-start;
            margin-bottom: 16px;
        }

        .arena-round-card__badge {
            display: inline-flex;
            align-items: center;
            padding: 5px 14px;
            border-radius: 99px;
            background: var(--round-accent);
            color: #fff;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.02em;
        }

        .arena-round-card__icon-circle {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: var(--round-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 10px auto 20px;
            border: 4px solid #fff;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
            position: relative;
            transition: transform 0.3s ease;
        }

        .arena-round-card:hover .arena-round-card__icon-circle {
            transform: scale(1.08);
        }

        .arena-round-card__icon-circle i {
            font-size: 36px;
            color: var(--round-accent);
        }

        /* Rotate rocket icon to match user screenshot */
        .arena-round-card__icon-circle .fa-rocket {
            transform: rotate(-15deg);
        }

        .arena-round-card__title-row {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 18px;
            font-weight: 800;
            color: #0f172a;
            margin-top: 12px;
            text-transform: uppercase;
        }

        .arena-round-card__separator {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 16px 0;
        }

        .arena-round-card__separator::before,
        .arena-round-card__separator::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(0, 0, 0, 0.06);
        }

        .arena-round-card__separator::before {
            margin-right: 10px;
        }

        .arena-round-card__separator::after {
            margin-left: 10px;
        }

        .arena-round-card__separator span {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--round-accent);
        }

        .arena-round-card__countdown-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin: 20px auto 16px;
            padding: 8px 20px;
            border-radius: 99px;
            background: var(--round-soft);
            border: 1px solid var(--round-border);
            color: var(--round-accent);
            font-size: 13px;
            font-weight: 700;
            width: fit-content;
        }

        .arena-round-card__cta {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: auto;
            padding: 12px 20px;
            border-radius: 12px;
            border: 1px solid var(--round-accent);
            color: var(--round-accent);
            font-size: 14px;
            font-weight: 700;
            background: transparent;
            transition: all 0.2s;
        }

        .arena-round-card:hover .arena-round-card__cta {
            background: var(--round-accent);
            color: #fff;
            border-color: transparent;
        }

        .arena-round-card.is-active .arena-round-card__cta {
            background: var(--round-accent);
            color: #fff;
            border-color: transparent;
        }

        /* Arena Modal Styles */
        .arena-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(8px);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            animation: arenaFadeIn 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .arena-modal-content {
            position: relative;
            background: #ffffff;
            border-radius: 24px;
            width: 100%;
            max-width: 1200px;
            max-height: 90vh;
            overflow-y: auto;
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            animation: arenaSlideUp 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .arena-modal-close {
            position: absolute;
            top: 24px;
            right: 24px;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #f1f5f9;
            border: none;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            cursor: pointer;
            z-index: 10000;
            transition: all 0.2s;
        }

        .arena-modal-close:hover {
            background: #e2e8f0;
            color: #0f172a;
            transform: rotate(90deg);
        }

        .arena-modal-content .arena-spotlight {
            border: none;
            box-shadow: none;
            padding: 32px;
            background: transparent;
            backdrop-filter: none;
        }

        .arena-modal-content--jft {
            width: min(100%, 900px);
        }

        @media (min-width: 761px) {
            .arena-modal-content--jft .arena-spotlight {
                grid-template-columns: 264px minmax(0, 1fr);
                gap: 24px;
            }
        }

        .arena-modal-content--jft .arena-banner {
            min-height: 0;
            align-self: start;
            justify-content: flex-start;
            padding: 20px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: none;
            color: var(--arena-ink);
        }

        .arena-modal-content--jft .arena-banner__header {
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .arena-modal-content--jft .arena-banner__round-title {
            font-size: 22px;
            color: var(--arena-ink);
            text-transform: none;
        }

        .arena-jft-timezone {
            margin: 6px 0 0;
            color: var(--arena-mute);
            font-size: 13px;
        }

        .arena-modal-content--jft .arena-banner__status-badge {
            padding: 5px 10px;
            background: #f1f5f9;
            color: var(--arena-mute);
            box-shadow: none;
            font-size: 12px;
            letter-spacing: normal;
        }

        .arena-modal-content--jft .arena-banner__status-badge.active {
            background: #ecfdf5;
            color: #166534;
            box-shadow: none;
        }

        .arena-modal-content--jft .arena-banner__status-badge.upcoming {
            background: #fffbeb;
            color: #92400e;
            box-shadow: none;
        }

        .arena-modal-content--jft .arena-banner__schedule {
            gap: 0;
            margin-top: 16px;
            padding-top: 0;
            border-top: 1px solid #e2e8f0;
        }

        .arena-modal-content--jft .schedule-item {
            gap: 12px;
            padding: 15px 0;
        }

        .arena-modal-content--jft .schedule-item + .schedule-item {
            border-top: 1px solid #f1f5f9;
            padding-bottom: 0;
        }

        .arena-modal-content--jft .schedule-icon {
            flex: 0 0 38px;
            width: 38px;
            height: 38px;
            border: 0;
            background: rgba(var(--primary-rgb), .07);
            color: var(--primary-dark);
        }

        .arena-modal-content--jft .schedule-label,
        .arena-modal-content--jft .schedule-value {
            letter-spacing: normal;
            text-transform: none;
        }

        .arena-modal-content--jft .schedule-label {
            color: var(--arena-mute);
            font-size: 13px;
        }

        .arena-modal-content--jft .schedule-value {
            color: var(--arena-ink);
            font-size: 15px;
            line-height: 1.4;
            font-variant-numeric: tabular-nums;
        }

        @media (prefers-reduced-motion: reduce) {
            .arena-modal-overlay,
            .arena-modal-content {
                animation: none;
            }
        }

        @keyframes arenaFadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes arenaSlideUp {
            from {
                opacity: 0;
                transform: translateY(40px) scale(0.96);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .arena-spotlight {
            position: relative;
            display: grid;
            grid-template-columns: 280px minmax(0, 1fr);
            gap: 28px;
            padding: 32px;
            border-radius: var(--arena-radius-xl);
            background: #ffffff;
            overflow: hidden;
            align-items: stretch;
        }

        .arena-banner {
            position: relative;
            z-index: 1;
            padding: 24px;
            border-radius: 20px;
            background: linear-gradient(155deg, var(--primary-dark) 22%, var(--primary) 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 480px;
            color: #ffffff;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        .arena-banner__header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            z-index: 2;
        }

        .arena-banner__status-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 14px;
            border-radius: 99px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.03em;
            color: #ffffff;
        }

        .arena-banner__status-badge.active {
            background: #10b981;
            box-shadow: 0 0 10px rgba(16, 185, 129, 0.4);
        }

        .arena-banner__status-badge.upcoming {
            background: #f59e0b;
            box-shadow: 0 0 10px rgba(245, 158, 11, 0.4);
        }

        .arena-banner__status-badge.closed {
            background: #64748b;
        }

        .calendar-leaf {
            width: 56px;
            height: 56px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.12);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .calendar-leaf__header {
            height: 14px;
            background: var(--primary);
            display: flex;
            justify-content: space-around;
            align-items: center;
            padding: 0 6px;
        }

        .calendar-leaf__header span {
            width: 3px;
            height: 3px;
            background: var(--primary-dark);
            border-radius: 50%;
        }

        .calendar-leaf__body {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 800;
            color: var(--primary-dark);
            letter-spacing: -0.02em;
        }

        .arena-banner__main {
            margin-top: 40px;
            margin-bottom: auto;
            display: flex;
            flex-direction: column;
            justify-content: center;
            z-index: 2;
        }

        .arena-banner__round-title {
            font-size: 48px;
            font-weight: 900;
            color: #ffffff;
            margin: 0;
            line-height: 1.1;
            letter-spacing: -0.01em;
            text-transform: uppercase;
            overflow-wrap: anywhere;
        }

        .arena-banner__theme-subtitle {
            font-size: 14px;
            font-weight: 800;
            color: rgba(255, 255, 255, .9);
            margin-top: 8px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .arena-banner__schedule {
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-top: 40px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 20px;
            z-index: 2;
        }

        .schedule-item {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .schedule-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: #ffffff;
        }

        .schedule-content {
            display: flex;
            flex-direction: column;
        }

        .schedule-label {
            font-size: 10px;
            color: rgba(255, 255, 255, 0.6);
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .schedule-value {
            font-size: 14px;
            font-weight: 700;
            color: #ffffff;
            margin-top: 2px;
        }

        .arena-banner__mascot {
            position: absolute;
            right: -20px;
            bottom: -20px;
            width: 160px;
            height: 160px;
            opacity: 0.06;
            font-size: 140px;
            color: #ffffff;
            pointer-events: none;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1;
        }

        .arena-detail {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .arena-detail__chips {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
            padding-right: 60px;
        }

        .arena-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 99px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            font-size: 12px;
            color: #475569;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .arena-chip strong {
            color: #0f172a;
            font-weight: 800;
        }

        .arena-detail h3 {
            margin: 0 0 10px;
            font-size: 28px;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: -0.02em;
        }

        .arena-detail p {
            margin: 0;
            color: #475569;
            font-size: 14px;
            line-height: 1.6;
        }

        .arena-level-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 12px;
            margin-top: 24px;
        }

        .arena-modal-content--jft .arena-level-grid {
            grid-template-columns: minmax(0, 1fr);
            margin-top: 18px;
        }

        .arena-modal-content--jft .arena-detail {
            justify-content: flex-start;
        }

        .arena-modal-close:focus-visible,
        .arena-level-card:focus-visible {
            outline: 2px solid var(--primary-dark);
            outline-offset: 3px;
        }

        @media (min-width: 1181px) {
            .arena-level-grid.has-six-levels {
                grid-template-columns: repeat(6, 1fr);
            }
        }

        .arena-level-card {
            background: #ffffff;
            border: 1px solid #f1f5f9;
            border-radius: 16px;
            padding: 24px 8px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            text-align: center;
            min-height: 240px;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.01), 0 2px 4px -2px rgba(0, 0, 0, 0.01);
            text-decoration: none;
            color: inherit;
        }

        .arena-level-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.04);
            text-decoration: none;
            color: inherit;
        }

        .arena-level-card__orb {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            border: 2px solid rgba(var(--primary-rgb), .16);
            font-size: 20px;
            font-weight: 800;
            color: var(--primary-dark);
            transition: all 0.3s ease;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.02);
        }

        .arena-level-card__meta {
            margin-top: 14px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
        }

        .arena-level-card__meta strong {
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
        }

        .arena-level-card__meta span {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .arena-level-card.is-ready .arena-level-card__meta span {
            color: var(--primary-dark);
        }

        .arena-level-card.is-missing .arena-level-card__meta span,
        .arena-level-card.is-upcoming .arena-level-card__meta span,
        .arena-level-card.is-closed .arena-level-card__meta span {
            color: #64748b;
        }

        .arena-level-card__info-badge {
            margin: 12px 0;
            padding: 6px 12px;
            border-radius: 99px;
            font-size: 11px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            white-space: nowrap;
        }

        .arena-level-card__window {
            color: #64748b;
            font-size: 11px;
            line-height: 1.4;
            margin: 0 4px 12px;
        }

        .arena-level-card.is-ready .arena-level-card__info-badge {
            background: rgba(var(--primary-rgb), .08);
            color: var(--primary-dark);
        }

        .arena-level-card.is-missing .arena-level-card__info-badge,
        .arena-level-card.is-upcoming .arena-level-card__info-badge,
        .arena-level-card.is-closed .arena-level-card__info-badge {
            background: #f1f5f9;
            color: #64748b;
        }

        .arena-level-card__action-btn {
            width: 100%;
            padding: 8px 12px;
            border-radius: 99px;
            font-size: 12px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            text-transform: uppercase;
            letter-spacing: 0.02em;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        .arena-level-card.is-ready .arena-level-card__action-btn {
            background: transparent;
            border: 1px solid rgba(var(--primary-rgb), .2);
            color: var(--primary-dark);
        }

        .arena-level-card.is-ready:hover .arena-level-card__action-btn,
        .arena-level-card.is-ready:focus-visible .arena-level-card__action-btn {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(var(--primary-rgb), .2);
        }

        .arena-level-card.is-missing .arena-level-card__action-btn,
        .arena-level-card.is-upcoming .arena-level-card__action-btn,
        .arena-level-card.is-closed .arena-level-card__action-btn {
            background: #e2e8f0;
            color: #64748b;
            border: none;
            cursor: not-allowed;
            pointer-events: none;
        }

        .arena-modal-content--jft .arena-detail__chips {
            margin-bottom: 10px;
        }

        .arena-modal-content--jft .arena-level-card {
            display: grid;
            grid-template-columns: auto minmax(0, 1fr) auto;
            grid-template-areas: "orb name action" "orb info action";
            gap: 4px 12px;
            min-height: 0;
            padding: 16px;
            text-align: left;
        }

        .arena-modal-content--jft .arena-level-card__orb {
            grid-area: orb;
        }

        .arena-modal-content--jft .arena-level-card__meta {
            grid-area: name;
            align-items: flex-start;
            margin: 0;
        }

        .arena-modal-content--jft .arena-level-card__info-badge {
            grid-area: info;
            justify-self: start;
            margin: 0;
            white-space: normal;
        }

        .arena-modal-content--jft .arena-level-card__action-btn {
            grid-area: action;
            min-height: 44px;
            padding-inline: 16px;
            white-space: nowrap;
        }

        .arena-modal-content--jft .arena-level-card.is-ready .arena-level-card__action-btn {
            background: var(--primary-dark);
            color: #fff;
        }

        @media (max-width: 480px) {
            .arena-modal-content--jft .arena-level-card {
                grid-template-columns: auto minmax(0, 1fr);
                grid-template-areas: "orb name" "orb info" "action action";
            }

            .arena-modal-content--jft .arena-level-card__action-btn {
                margin-top: 8px;
            }
        }

        .filter-tab-btn {
            background: transparent;
            border: 1px solid rgba(0, 0, 0, 0.08);
            color: #475569;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }

        .filter-tab-btn:hover {
            background: rgba(0, 0, 0, 0.02);
            color: #0f172a;
        }

        .filter-tab-btn.active {
            background: #0f172a;
            color: #fff;
            border-color: transparent;
        }

        @media (max-width: 1180px) {
            .arena-level-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 960px) {
            .arena-spotlight {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (max-width: 760px) {
            .arena-modal-overlay {
                height: 100dvh;
                padding: 12px;
                box-sizing: border-box;
            }

            .arena-modal-content {
                min-width: 0;
                max-width: 100%;
                max-height: calc(100vh - 24px);
                max-height: calc(100dvh - 24px);
                overflow-x: hidden;
                box-sizing: border-box;
            }

            .arena-modal-content .arena-spotlight {
                min-width: 0;
                gap: 16px;
                padding: 54px 14px 14px;
            }

            .arena-modal-close {
                top: 10px;
                right: 14px;
                width: 36px;
                height: 36px;
            }

            .arena-banner {
                min-width: 0;
                min-height: 0;
                padding: 20px;
            }

            .arena-banner__header {
                align-items: center;
                gap: 10px;
            }

            .arena-banner__status-badge {
                flex: 0 1 auto;
                padding: 6px 10px;
                font-size: 10px;
                white-space: nowrap;
            }

            .arena-banner__calendar {
                flex: 0 0 auto;
            }

            .calendar-leaf {
                width: 48px;
                height: 48px;
            }

            .arena-banner__main {
                margin: 24px 0 28px;
            }

            .arena-banner__round-title {
                font-size: clamp(26px, 7vw, 34px);
                overflow-wrap: anywhere;
            }

            .arena-banner__schedule {
                gap: 10px;
                margin-top: 0;
                padding-top: 16px;
            }

            .schedule-content {
                min-width: 0;
            }

            .schedule-value {
                font-size: 13px;
                overflow-wrap: anywhere;
            }

            .arena-detail__chips {
                padding-right: 0;
            }

            .arena-detail h3 {
                overflow-wrap: anywhere;
            }

            .arena-hero {
                padding-top: 16px;
            }

            .arena-hero .container-ud {
                padding: 0 16px;
            }

            .arena-main {
                margin-top: -15px;
            }

            .arena-round-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .arena-level-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .arena-level-card {
                min-width: 0;
            }

            .arena-level-card__info-badge {
                max-width: 100%;
                white-space: normal;
            }

            .arena-section__head {
                margin-bottom: 16px;
            }
        }
        .arena-community { padding: 24px 0 64px; }
        .arena-community__panel { position: relative; display: grid; grid-template-columns: 1.1fr .9fr; gap: 40px; align-items: center; padding: 48px; border: 1px solid rgba(var(--primary-rgb), .12); border-radius: var(--arena-radius-xl); background: radial-gradient(ellipse at 90% 15%, rgba(var(--primary-rgb), .12), transparent 55%), linear-gradient(120deg, #fff, rgba(var(--primary-rgb), .04)); box-shadow: var(--arena-shadow); }
        .arena-community__hearts { position: absolute; inset: 0; z-index: 2; overflow: hidden; border-radius: inherit; pointer-events: none; }
        .arena-community__heart { position: absolute; color: var(--primary); line-height: 1; pointer-events: none; animation: arenaHeartFall 1s ease-out forwards; }
        @keyframes arenaHeartFall {
            from { opacity: .7; transform: translate(-50%, -50%) scale(.8); }
            to { opacity: 0; transform: translate(calc(-50% + var(--heart-drift)), 72px) scale(.4) rotate(var(--heart-rotation)); }
        }
        @media (prefers-reduced-motion: reduce), (hover: none), (pointer: coarse) {
            .arena-community__hearts { display: none; }
        }
        .arena-community__copy { min-width: 0; }
        .arena-community__eyebrow { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 18px; color: var(--primary); font-size: 12px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .arena-community__copy h2 { margin: 0 0 16px; color: var(--arena-ink); font-size: clamp(28px, 3vw, 40px); line-height: 1.25; font-weight: 800; letter-spacing: -.03em; }
        .arena-community__copy h2 span { color: var(--primary); }
        .arena-community__copy p { margin: 0; max-width: 510px; color: var(--arena-mute); font-size: 15px; line-height: 1.8; }
        .arena-community__actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 26px; }
        .arena-community__actions a { min-height: 48px; text-decoration: none; }
        .arena-community__visual { position: relative; min-width: 0; padding: 12px 24px 32px 0; }
        .arena-community__page { display: block; position: relative; padding: 30px 28px 100px; border: 1px solid rgba(var(--primary-rgb), .12); border-radius: 22px; background: #fff; box-shadow: 0 18px 40px rgba(var(--primary-rgb), .08); color: var(--arena-ink); text-decoration: none; transform: rotate(-3deg); transition: transform .2s ease; }
        .arena-community__page:hover { color: var(--arena-ink); text-decoration: none; transform: rotate(0); }
        .arena-community__brand { display: flex; justify-content: space-between; align-items: center; gap: 20px; margin-bottom: 28px; }
        .arena-community__brand img { width: 130px; height: auto; max-width: 70%; }
        .arena-community__brand > i { color: #1877f2; font-size: 28px; }
        .arena-community__page strong { display: block; font-size: 26px; font-weight: 800; line-height: 1.35; }
        .arena-community__page > span { display: block; margin-top: 12px; color: #64748b; font-size: 13px; }
        .arena-community__topics { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 22px; }
        .arena-community__topics span { display: inline-flex; align-items: center; gap: 6px; padding: 7px 10px; border-radius: 8px; background: rgba(var(--primary-rgb), .06); color: var(--primary); font-size: 11px; font-weight: 600; }
        .arena-community__mascot { position: absolute; right: -8px; bottom: -10px; width: 170px; height: 170px; object-fit: contain; pointer-events: none; filter: drop-shadow(0 8px 12px rgba(var(--primary-rgb), .1)); }
        .arena-community a:focus-visible { outline: 3px solid var(--primary); outline-offset: 5px; }
        @media (max-width: 1024px) {
            .arena-community__panel { gap: 24px; padding: 32px; }
            .arena-community__page { padding: 24px 20px 100px; }
            .arena-community__page strong { font-size: 22px; }
            .arena-community__mascot { width: 140px; height: 140px; }
        }
        @media (max-width: 767px) {
            .arena-community { padding: 16px 0 40px; }
            .arena-community__panel { grid-template-columns: minmax(0, 1fr); padding: 28px 22px; gap: 24px; border-radius: 24px; }
            .arena-community__copy p { font-size: 14px; }
            .arena-community__actions { gap: 10px; margin-top: 22px; }
            .arena-community__actions a { width: 100%; }
            .arena-community__visual { padding: 12px 12px 24px 4px; }
            .arena-community__page { transform: rotate(-2deg); }
        }
        @media (prefers-reduced-motion: reduce) {
            .arena-community__page { transition: none; }
            .arena-community__page, .arena-community__page:hover { transform: none; }
        }
    </style>
@endsection

@section('content')
    @php
        use Illuminate\Support\Carbon;

        $cardThemes = [
            [
                'color' => '#2563eb',
                'soft' => 'rgba(37, 99, 235, 0.05)',
                'border' => 'rgba(37, 99, 235, 0.12)',
                'glow' => 'rgba(37, 99, 235, 0.04)',
                'icon' => 'fa-solid fa-rocket',
                'title' => '🚀 Tăng tốc bứt phá',
                'theme_label' => 'TĂNG TỐC BỨT PHÁ',
                'desc' => 'Kiểm tra khả năng xử lý đề và củng cố kiến thức còn yếu.',
            ],
            [
                'color' => '#16a34a',
                'soft' => 'rgba(22, 163, 74, 0.05)',
                'border' => 'rgba(22, 163, 74, 0.12)',
                'glow' => 'rgba(22, 163, 74, 0.04)',
                'icon' => 'fa-solid fa-trophy',
                'title' => '🏆 Về đích thành công',
                'theme_label' => 'VỀ ĐÍCH THÀNH CÔNG',
                'desc' => 'Tổng duyệt trước kỳ thi chính thức.',
            ],
            [
                'color' => '#f97316',
                'soft' => 'rgba(249, 115, 22, 0.05)',
                'border' => 'rgba(249, 115, 22, 0.12)',
                'glow' => 'rgba(249, 115, 22, 0.04)',
                'icon' => 'fa-solid fa-bullseye',
                'title' => '🎯 Khởi động mục tiêu',
                'theme_label' => 'KHỞI ĐỘNG MỤC TIÊU',
                'desc' => 'Đánh giá năng lực hiện tại và xác định mục tiêu trước kỳ thi.',
            ],
            [
                'color' => '#7c3aed',
                'soft' => 'rgba(124, 58, 237, 0.05)',
                'border' => 'rgba(124, 58, 237, 0.12)',
                'glow' => 'rgba(124, 58, 237, 0.04)',
                'icon' => 'fa-solid fa-bolt',
                'title' => '⚡ Chinh phục đỉnh cao',
                'theme_label' => 'CHINH PHỤC ĐỈNH CAO',
                'desc' => 'Thử thách bản thân với các bộ đề nâng cao để đạt điểm số tối đa.',
            ],
            [
                'color' => '#0d9488',
                'soft' => 'rgba(13, 148, 136, 0.05)',
                'border' => 'rgba(13, 148, 136, 0.12)',
                'glow' => 'rgba(13, 148, 136, 0.04)',
                'icon' => 'fa-solid fa-square-check',
                'title' => '🔍 Rà soát kiến thức',
                'theme_label' => 'RÀ SOÁT KIẾN THỨC',
                'desc' => 'Hệ thống hóa lại toàn bộ kiến thức trọng tâm trước khi bước vào phòng thi.',
            ],
            [
                'color' => '#db2777',
                'soft' => 'rgba(219, 39, 119, 0.05)',
                'border' => 'rgba(219, 39, 119, 0.12)',
                'glow' => 'rgba(219, 39, 119, 0.04)',
                'icon' => 'fa-solid fa-fire',
                'title' => '🔥 Rèn luyện phản xạ',
                'theme_label' => 'RÈN LUYỆN PHẢN XẠ',
                'desc' => 'Tối ưu hóa thời gian làm bài và nâng cao tốc độ phản xạ chọn đáp án.',
            ],
        ];

        if (isset($arenaRounds)) {
            $cardThemePool = $cardThemes;
            shuffle($cardThemePool);

            $arenaRounds = $arenaRounds->values()->map(function ($round, $index) use ($cardThemePool) {
                $round->theme = $cardThemePool[$index % count($cardThemePool)];

                $roundExams = collect($round->levels)->pluck('exam')->filter();
                $roundStart = $roundExams->pluck('start_time')->filter()->map(fn($value) => Carbon::parse((string) $value))->min();
                $roundEnd = $roundExams->pluck('end_time')->filter()->map(fn($value) => Carbon::parse((string) $value))->max();

                $round->start_time_parsed = $roundStart;
                $round->end_time_parsed = $roundEnd;

                $round->calendar_date = $roundStart ? $roundStart->format('d/m') : '--/--';
                $round->date_label = $roundStart ? $roundStart->format('d/m/Y') : 'Sắp cập nhật';
                $round->start_date_full = $roundStart ? $roundStart->format('d/m/Y') : 'Chưa đặt lịch';
                $scheduleFormat = $round->is_jft_only ? 'H:i · d/m/Y' : 'H:i (\\V\\N) | d/m/Y';
                $round->start_time_full = $roundStart?->format($scheduleFormat) ?? 'Không giới hạn';
                $round->end_time_full = $roundEnd?->format($scheduleFormat) ?? 'Không giới hạn';

                // Countdown info for the grid card
                $countdownIcon = 'fa-regular fa-clock';
                $countdownLabel = 'Xem lịch thi';

                if ('active' === $round->status) {
                    $countdownIcon = 'fa-solid fa-circle-play';
                    $countdownLabel = $roundEnd && $roundEnd->isFuture()
                        ? 'Đang mở (Còn ' . max(1, (int) ceil(now()->diffInDays($roundEnd))) . ' ngày)'
                        : 'Đang mở';
                } elseif ($roundStart && $roundStart->isFuture()) {
                    $countdownIcon = 'fa-solid fa-calendar-days';
                    $countdownLabel = 'Sắp mở (Còn ' . max(1, (int) ceil(now()->diffInDays($roundStart))) . ' ngày)';
                } elseif ('planned' === $round->status || 'upcoming' === $round->status) {
                    $countdownIcon = 'fa-solid fa-calendar-days';
                    $countdownLabel = 'Sắp mở';
                } elseif ('closed' === $round->status) {
                    $countdownIcon = 'fa-solid fa-lock';
                    $countdownLabel = 'Đã kết thúc';
                }

                $round->countdown_icon = $countdownIcon;
                $round->countdown_label = $countdownLabel;

                return $round;
            });
        }

        $activeRoundKey = request('round');

        if (!$activeRoundKey && $arenaRounds->isNotEmpty()) {
            $activeRoundKey = optional($arenaRounds->firstWhere('status', 'active'))->key
                ?: optional($arenaRounds->first())->key;
        }

        $activeRound = $arenaRounds->isNotEmpty()
            ? ($arenaRounds->firstWhere('key', $activeRoundKey) ?: $arenaRounds->first())
            : null;
    @endphp

    <div class="arena-page">
        <section class="arena-hero">
            <div class="container-ud">
                <div class="arena-hero__banner-wrap">
                    @php
                        $examHostBrand = config('center_brand.hosts', [])[strtolower(request()->getHost())] ?? [];
                        $examBanner = $examHostBrand['exam_banner'] ?? config('site_assets.edura_exam_banner');
                        $examBannerMobile = $examHostBrand['exam_banner_mobile'] ?? config('site_assets.edura_exam_banner_mobile');
                    @endphp
                    <img src="{{ $examBanner }}"
                        srcset="{{ $examBannerMobile }} 960w, {{ $examBanner }} 1717w" sizes="(max-width: 960px) 100vw, 1717px" fetchpriority="high"
                        alt="Tiếp sức thi thử — Về đích JLPT 12/2026 cùng {{ $examHostBrand['name'] ?? 'Edura' }}" width="1717" height="916" class="arena-hero__banner">
                </div>
            </div>
        </section>

        <section class="arena-main">
            <div class="container-ud">
                @if($arenaRounds->isEmpty() && $testGroups->isEmpty())
                    <div class="arena-empty">
                        <i class="fa-solid fa-folder-open"></i>
                        <h2>Chưa có đề thi công khai</h2>
                        <p>Hiện tại hệ thống chưa cập nhật round thi hoặc kho đề mở công khai.</p>
                    </div>
                @endif

                @if($arenaRounds->isNotEmpty())
                    <div class="arena-section" id="arena-round-map">
                        <div class="arena-section__head is-hero-style">
                            <span class="arena-section__tag">CHINH PHỤC {{ $arenaExamLabel }}</span>
                            <h2>CÁC ĐỢT THI THỬ {{ $arenaExamLabel }}</h2>
                            <div class="arena-section__divider"></div>
                            <p>Luyện thi đúng hướng — Nắm chắc kiến thức — Tự tin chinh phục {{ $arenaExamLabel }}</p>
                        </div>

                        @php
                            $cardThemePool = $cardThemes;
                            shuffle($cardThemePool);
                        @endphp
                        <div class="arena-round-grid">
                            @foreach($arenaRounds as $roundIndex => $round)
                                @php
                                    $roundExams = collect($round->levels)->pluck('exam')->filter();
                                    $roundStart = $roundExams->pluck('start_time')->filter()->map(fn($value) => Carbon::parse((string) $value))->min();
                                    $roundEnd = $roundExams->pluck('end_time')->filter()->map(fn($value) => Carbon::parse((string) $value))->max();

                                    if (!$roundStart && !empty($round->label)) {
                                        if (preg_match('/(\d{1,2})\/(\d{1,2})/', $round->label, $matches)) {
                                            $day = (int) $matches[1];
                                            $month = (int) $matches[2];
                                            $year = Carbon::now()->year;
                                            $roundStart = Carbon::createFromDate($year, $month, $day)->startOfDay();
                                        }
                                    }

                                    $dateLabel = $roundStart ? $roundStart->format('d/m/Y') : 'Sắp cập nhật';
                                    $countdownLabel = 'Xem lịch thi';
                                    $countdownIcon = 'fa-regular fa-clock';

                                    if ('active' === $round->status) {
                                        $countdownIcon = 'fa-solid fa-circle-play';
                                        $countdownLabel = $roundEnd && $roundEnd->isFuture()
                                            ? 'Đang mở (Còn ' . max(1, (int) ceil(now()->diffInDays($roundEnd))) . ' ngày)'
                                            : 'Đang mở';
                                    } elseif ($roundStart && $roundStart->isFuture()) {
                                        $countdownIcon = 'fa-solid fa-calendar-days';
                                        $countdownLabel = 'Sắp mở (Còn ' . max(1, (int) ceil(now()->diffInDays($roundStart))) . ' ngày)';
                                    } elseif ('planned' === $round->status || 'upcoming' === $round->status) {
                                        $countdownIcon = 'fa-solid fa-calendar-days';
                                        $countdownLabel = 'Sắp mở';
                                    } elseif ('closed' === $round->status) {
                                        $countdownIcon = 'fa-solid fa-lock';
                                        $countdownLabel = 'Đã kết thúc';
                                    }

                                    $themeColor = $round->theme['color'];
                                    $themeSoft = $round->theme['soft'];
                                    $themeBorder = $round->theme['border'];
                                    $themeGlow = $round->theme['glow'];
                                    $cardIcon = $round->theme['icon'];
                                    $cardTitle = $round->label;
                                    $cardDesc = $round->theme['desc'];
                                    $dateLabel = $round->date_label;
                                    $countdownIcon = $round->countdown_icon;
                                    $countdownLabel = $round->countdown_label;
                                @endphp
                                <a href="{{ $centerBase }}/test-online?round={{ $round->key }}"
                                    onclick="openArenaModal('{{ $round->key }}', event)"
                                    class="arena-round-card {{ $activeRound && $activeRound->key === $round->key ? 'is-active' : '' }}"
                                    style="--round-accent: {{ $themeColor }}; --round-soft: {{ $themeSoft }}; --round-border: {{ $themeBorder }}; --round-glow: {{ $themeGlow }};">

                                    <!-- Wave Corner Decoration -->
                                    <div class="arena-round-card__wave">
                                        <svg viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg"
                                            style="position: absolute; top: 0; right: 0; width: 80px; height: 80px; pointer-events: none;">
                                            <path d="M120 0H40C40 0 70 30 70 70C70 110 120 120 120 120V0Z"
                                                fill="var(--round-accent)" opacity="0.15" />
                                        </svg>
                                    </div>

                                    <div class="arena-round-card__top">
                                        <div class="arena-round-card__badge">{{ $round->label }}</div>
                                    </div>

                                    <!-- Circular Icon Circle -->
                                    <div class="arena-round-card__icon-circle">
                                        <i class="{{ $cardIcon }}"></i>
                                    </div>

                                    <!-- Date label -->
                                    <div style="color: var(--round-accent); font-size: 20px; font-weight: 800; text-align: center;">
                                        {{ $dateLabel }}</div>

                                    <!-- Title Row -->
                                    <div class="arena-round-card__title-row">{{ $cardTitle }}</div>

                                    <!-- Separator line -->
                                    <div class="arena-round-card__separator">
                                        <span></span>
                                    </div>

                                    <!-- Details summary text -->
                                    <div
                                        style="font-weight: 700; font-size: 14px; color: #0f172a; text-align: center; margin-bottom: 6px;">
                                        {{ $round->is_jft_only ? 'Thi thử JFT-Basic' : ($round->has_jft_level ? 'Thi thử JLPT và JFT-Basic' : 'Thi thử JLPT N5 - N1') }}</div>
                                    <div
                                        style="font-size: 13px; color: #64748b; line-height: 1.5; text-align: center; padding: 0 10px; min-height: 40px;">
                                        {{ $cardDesc }}</div>

                                    <!-- Status countdown pill -->
                                    <div class="arena-round-card__countdown-pill">
                                        <i class="{{ $countdownIcon }}"></i>
                                        <span>{{ $countdownLabel }}</span>
                                    </div>

                                    <!-- CTA Button -->
                                    <div class="arena-round-card__cta">
                                        <span>{{ 'active' === $round->status ? 'VÀO THI' : 'XEM CHI TIẾT' }}</span>
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    @foreach($arenaRounds as $round)
                        <!-- Modal Overlay for {{ $round->label }} -->
                        <div class="arena-modal-overlay" id="arenaLevelModal-{{ $round->key }}" data-round-key="{{ $round->key }}" style="display: none;"
                            onclick="closeArenaModal('{{ $round->key }}', event)">
                            <div class="arena-modal-content{{ $round->is_jft_only ? ' arena-modal-content--jft' : '' }}"
                                role="dialog" aria-modal="true" aria-labelledby="arena-modal-title-{{ $round->key }}"
                                onclick="event.stopPropagation()">
                                <button type="button" class="arena-modal-close" aria-label="Đóng chi tiết đợt thi"
                                    onclick="closeArenaModal('{{ $round->key }}', event)">
                                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                                </button>

                                <div class="arena-spotlight">
                                    <div class="arena-banner">
                                        <div class="arena-banner__header">
                                            @if($round->is_jft_only)
                                                <h2 class="arena-banner__round-title">Lịch thi</h2>
                                            @endif
                                            <div class="arena-banner__status-badge {{ $round->status }}">
                                                @php
                                                    $statusText = match($round->status) {
                                                        'active' => '⚡ ĐANG MỞ',
                                                        'upcoming' => '📅 SẮP MỞ',
                                                        'closed' => '🔒 ĐÃ ĐÓNG',
                                                        default => '⚡ ĐANG MỞ',
                                                    };
                                                @endphp
                                                <span>{{ $round->is_jft_only ? $round->status_label : $statusText }}</span>
                                            </div>
                                            @unless($round->is_jft_only)
                                                <div class="arena-banner__calendar">
                                                    <div class="calendar-leaf">
                                                        <div class="calendar-leaf__header">
                                                            <span></span><span></span><span></span><span></span>
                                                        </div>
                                                        <div class="calendar-leaf__body">
                                                            {{ $round->calendar_date }}
                                                        </div>
                                                    </div>
                                                </div>
                                            @endunless
                                        </div>

                                        @if($round->is_jft_only)
                                            <p class="arena-jft-timezone">Giờ Việt Nam</p>
                                        @else
                                            <div class="arena-banner__main">
                                                <h2 class="arena-banner__round-title">{{ $round->label }}</h2>
                                                <div class="arena-banner__theme-subtitle">{{ $round->theme['theme_label'] ?? '' }}</div>
                                            </div>
                                        @endif

                                        <div class="arena-banner__schedule">
                                            @unless($round->is_jft_only)
                                                <div class="schedule-item">
                                                    <div class="schedule-icon">
                                                        <i class="fa-regular fa-calendar-days"></i>
                                                    </div>
                                                    <div class="schedule-content">
                                                        <span class="schedule-label">NGÀY MỞ SỚM NHẤT</span>
                                                        <span class="schedule-value">{{ $round->start_date_full }}</span>
                                                    </div>
                                                </div>
                                            @endunless
                                            <div class="schedule-item">
                                                <div class="schedule-icon">
                                                    <i class="fa-regular fa-clock"></i>
                                                </div>
                                                <div class="schedule-content">
                                                    <span class="schedule-label">{{ $round->is_jft_only ? 'Mở từ' : 'Mở sớm nhất' }}</span>
                                                    <span class="schedule-value">{{ $round->start_time_full }}</span>
                                                </div>
                                            </div>
                                            <div class="schedule-item">
                                                <div class="schedule-icon">
                                                    <i class="fa-solid fa-lock"></i>
                                                </div>
                                                <div class="schedule-content">
                                                    <span class="schedule-label">{{ $round->is_jft_only ? 'Đóng lúc' : 'Kết thúc muộn nhất' }}</span>
                                                    <span class="schedule-value">{{ $round->end_time_full }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        @unless($round->is_jft_only)
                                            <div class="arena-banner__mascot">
                                                <i class="fa-solid fa-torii-gate"></i>
                                            </div>
                                        @endunless
                                    </div>

                                    <div class="arena-detail">
                                        <div class="arena-detail__chips">
                                            @if($round->is_jft_only)
                                                <span class="arena-chip">Thi thử JFT-Basic</span>
                                            @else
                                                <span class="arena-chip"><strong>{{ $round->available_levels }}/{{ $round->levels->count() }}</strong> level có đề</span>
                                                <span class="arena-chip"><strong>{{ $round->missing_levels }}</strong> level chưa có đề</span>
                                            @endif
                                        </div>

                                        <h3 id="arena-modal-title-{{ $round->key }}">{{ $round->title }}</h3>
                                        @if($round->summary)
                                            <p>{{ $round->summary }}</p>
                                        @endif

                                        <div class="arena-level-grid{{ $round->levels->count() > 5 ? ' has-six-levels' : '' }}">
                                            @foreach($round->levels as $level)
                                                @php
                                                    $tag = 'ready' === $level->state && $level->url ? 'a' : 'div';
                                                    
                                                    $btnText = match($level->state) {
                                                        'ready' => 'Vào thi',
                                                        'upcoming' => 'Sắp mở',
                                                        'closed' => 'Đã đóng',
                                                        default => 'Chưa mở',
                                                    };
                                                @endphp
                                                <{{ $tag }}
                                                    @if('a' === $tag) href="{{ $level->url }}" @endif
                                                    class="arena-level-card is-{{ $level->state }}">
                                                    
                                                    <div class="arena-level-card__orb">{{ $level->label }}</div>
                                                    
                                                    <div class="arena-level-card__meta">
                                                        <strong>{{ $round->is_jft_only ? 'Đề thi JFT-Basic' : $level->label }}</strong>
                                                        @unless($round->is_jft_only)
                                                            <span>{{ $level->state_label }}</span>
                                                        @endunless
                                                    </div>
                                                    
                                                    <div class="arena-level-card__info-badge">
                                                        @if($level->exam_id)
                                                            {{ $level->question_count > 0 ? $level->question_count . ' câu' : 'Đang cập nhật' }}
                                                            •
                                                            {{ $level->duration_minutes > 0 ? $level->duration_minutes . ' phút' : 'Chưa rõ' }}
                                                        @else
                                                            Đề đang cập nhật
                                                        @endif
                                                    </div>
                                                    @if(!$round->is_jft_only && $level->exam && ($level->exam->start_time || $level->exam->end_time))
                                                        <small class="arena-level-card__window">
                                                            {{ $level->exam->start_time ? Carbon::parse((string) $level->exam->start_time)->format('d/m/Y H:i') : 'Không giới hạn' }}
                                                            –
                                                            {{ $level->exam->end_time ? Carbon::parse((string) $level->exam->end_time)->format('d/m/Y H:i') : 'Không giới hạn' }}
                                                        </small>
                                                    @endif
                                                    
                                                    <div class="arena-level-card__action-btn">
                                                        @if('ready' === $level->state)
                                                            <span>Vào thi &rarr;</span>
                                                        @else
                                                            <i class="fa-solid fa-lock" style="font-size: 10px;"></i>
                                                            <span>{{ $btnText }}</span>
                                                        @endif
                                                    </div>
                                                    
                                                </{{ $tag }}>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif

            </div>
        </section>

        <section class="arena-community" aria-labelledby="arenaCommunityTitle">
            <div class="container-ud">
                <div class="arena-community__panel">
                    <div class="arena-community__hearts" aria-hidden="true"></div>
                    <div class="arena-community__copy">
                        <span class="arena-community__eyebrow"><i class="fa-solid fa-heart" aria-hidden="true"></i> Đồng hành cùng bạn</span>
                        <h2 id="arenaCommunityTitle">Tiếp sức ôn luyện.<br><span>Tự tin về đích JLPT.</span></h2>
                        <p>Kết nối cùng <strong>Cộng đồng Luyện thi JLPT Centra Edu</strong> để nhận tài liệu ôn tập và cập nhật các đợt thi thử.</p>
                        <div class="arena-community__actions">
                            <a class="btn-solid" href="{{ $examCommunity['messenger_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Nhận tài liệu qua Messenger (mở tab mới)"><i class="fa-brands fa-facebook-messenger" aria-hidden="true"></i> Nhận tài liệu <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
                            <a class="btn-ghost" href="{{ $examCommunity['facebook_url'] }}" target="_blank" rel="noopener noreferrer">Ghé thăm fanpage <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="arena-community__visual">
                        <a class="arena-community__page" href="{{ $examCommunity['facebook_url'] }}" aria-label="Ghé thăm cộng đồng luyện thi Centra Edu">
                            <div class="arena-community__brand"><img src="{{ $examCommunity['logo_url'] }}" alt="Centra Edu" width="130" height="50" loading="lazy"><i class="fa-brands fa-facebook" aria-hidden="true"></i></div>
                            <strong>Tiếp sức thi thử<br>Về đích JLPT</strong>
                            <span>Cùng Centra Edu sẵn sàng cho kỳ thi.</span>
                            <div class="arena-community__topics"><span><i class="fa-solid fa-book-open" aria-hidden="true"></i> Tài liệu ôn tập</span><span><i class="fa-regular fa-calendar" aria-hidden="true"></i> Lịch thi thử</span></div>
                        </a>
                        <img class="arena-community__mascot" src="{{ $examCommunity['mascot_url'] }}" srcset="{{ $examCommunity['mascot_srcset'] }}" sizes="(max-width: 767px) 140px, 170px" alt="" width="170" height="170" loading="lazy" aria-hidden="true">
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const urlParams = new URLSearchParams(window.location.search);
            const communityPanel = document.querySelector('.arena-community__panel');
            const heartsLayer = communityPanel?.querySelector('.arena-community__hearts');

            if (communityPanel && heartsLayer) {
                const disableHearts = window.matchMedia('(prefers-reduced-motion: reduce), (hover: none), (pointer: coarse)');
                let lastHeartAt = 0;

                communityPanel.addEventListener('pointermove', (event) => {
                    if (disableHearts.matches || event.pointerType !== 'mouse' || heartsLayer.childElementCount >= 12) {
                        return;
                    }

                    const now = performance.now();

                    if (now - lastHeartAt < 90) {
                        return;
                    }

                    lastHeartAt = now;
                    const bounds = communityPanel.getBoundingClientRect();
                    const heart = document.createElement('span');
                    heart.className = 'arena-community__heart';
                    heart.textContent = '♥';
                    heart.style.left = `${event.clientX - bounds.left}px`;
                    heart.style.top = `${event.clientY - bounds.top}px`;
                    heart.style.fontSize = `${9 + Math.random() * 5}px`;
                    heart.style.setProperty('--heart-drift', `${Math.random() * 40 - 20}px`);
                    heart.style.setProperty('--heart-rotation', `${Math.random() * 36 - 18}deg`);
                    heartsLayer.appendChild(heart);
                    window.setTimeout(() => heart.remove(), 1100);
                }, { passive: true });
            }

            const roundKey = urlParams.get('round');
            if (roundKey) {
                openArenaModal(roundKey);
            }
        });

        let activeArenaModal = null;
        let arenaModalTrigger = null;

        document.addEventListener('keydown', (event) => {
            if (!activeArenaModal) {
                return;
            }

            if (event.key === 'Escape') {
                closeArenaModal(activeArenaModal.dataset.roundKey, event);
            } else if (event.key === 'Tab') {
                const controls = activeArenaModal.querySelectorAll('button, a[href]');
                const first = controls[0];
                const last = controls[controls.length - 1];
                if (event.shiftKey && document.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            }
        });

        function openArenaModal(roundKey, event) {
            if (event) {
                event.preventDefault();
            }
            const modal = document.getElementById('arenaLevelModal-' + roundKey);
            if (modal) {
                activeArenaModal = modal;
                arenaModalTrigger = event?.currentTarget ?? null;
                if (modal.parentElement !== document.body) {
                    document.body.appendChild(modal);
                }

                modal.style.display = 'flex';
                modal.querySelector('.arena-modal-content').scrollTop = 0;
                document.body.style.overflow = 'hidden';
                modal.querySelector('.arena-modal-close').focus();
            }

            const url = new URL(window.location);
            url.searchParams.set('round', roundKey);
            window.history.replaceState({}, document.title, url.pathname + url.search);
        }

        function closeArenaModal(roundKey, event) {
            if (event) {
                event.stopPropagation();
            }
            const modal = document.getElementById('arenaLevelModal-' + roundKey);
            if (modal) {
                modal.style.display = 'none';
                activeArenaModal = null;
                document.body.style.overflow = '';
                arenaModalTrigger?.focus();
                arenaModalTrigger = null;
            }

            const url = new URL(window.location);
            url.searchParams.delete('round');
            window.history.replaceState({}, document.title, url.pathname + url.search + url.hash);
        }
    </script>
@endsection
