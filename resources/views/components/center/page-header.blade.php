@props([
    'title' => '',
    'description' => null,
    'icon' => 'fa-graduation-cap',
    'actionUrl' => null,
    'actionLabel' => null,
    'actionIcon' => null,
    'actionOnClick' => null,
    'badge' => null,
    'thumbnail' => null,
])

<style>
    .center-page-header {
        position: relative !important;
        overflow: hidden !important;
        background:
            radial-gradient(520px circle at 92% -20%, rgba(56, 189, 248, 0.22), transparent 62%),
            linear-gradient(115deg, #0F172A 0%, #1E3A8A 56%, #2563EB 100%) !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        border-radius: 16px !important;
        padding: 20px 26px !important;
        color: #FFFFFF !important;
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        gap: 20px !important;
        flex-wrap: wrap !important;
        box-shadow: 0 10px 28px -10px rgba(15, 23, 42, 0.34) !important;
        margin-bottom: 18px !important;
        font-family: 'Be Vietnam Pro', 'Inter', system-ui, -apple-system, sans-serif !important;
    }

    .center-page-header::after {
        display: none !important;
        content: none !important;
    }

    .center-page-header-content,
    .center-page-header-actions {
        position: relative !important;
        z-index: 1 !important;
    }

    .center-page-header-content {
        min-width: 0 !important;
        flex: 1 1 auto !important;
    }

    .center-page-header-copy {
        display: flex !important;
        align-items: center !important;
        gap: 14px !important;
        min-width: 0 !important;
    }

    .center-page-header-icon {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex: 0 0 44px !important;
        width: 44px !important;
        height: 44px !important;
        border: 1px solid rgba(255, 255, 255, 0.20) !important;
        border-radius: 12px !important;
        background: rgba(255, 255, 255, 0.12) !important;
        backdrop-filter: blur(8px) !important;
        font-size: 18px !important;
        color: #FFFFFF !important;
        box-shadow: none !important;
    }

    .center-page-header-thumb {
        display: block !important;
        flex: 0 0 84px !important;
        width: 84px !important;
        height: 62px !important;
        object-fit: cover !important;
        padding: 2px !important;
        border: 1px solid rgba(255, 255, 255, 0.25) !important;
        border-radius: 11px !important;
        background: #FFFFFF !important;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.22) !important;
    }

    .center-page-header-meta {
        display: flex !important;
        flex-wrap: wrap !important;
        align-items: center !important;
        gap: 8px !important;
        margin-top: 8px !important;
    }

    .center-page-header-chip {
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        max-width: 100% !important;
        padding: 4px 10px !important;
        border: 1px solid rgba(255, 255, 255, 0.24) !important;
        border-radius: 999px !important;
        background: rgba(255, 255, 255, 0.14) !important;
        color: #FFFFFF !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        overflow-wrap: anywhere !important;
    }

    .center-page-header-chip a {
        color: inherit !important;
        text-decoration: none !important;
    }

    .center-page-header-chip--accent {
        background: #FDE68A !important;
        border-color: #FCD34D !important;
        color: #92400E !important;
    }

    .center-page-header-title {
        margin: 0 !important;
        font-size: 20px !important;
        font-weight: 700 !important;
        color: #FFFFFF !important;
        letter-spacing: -0.015em !important;
        line-height: 1.3 !important;
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        flex-wrap: wrap !important;
    }

    .center-page-header-title > span {
        min-width: 0 !important;
        overflow-wrap: anywhere !important;
    }

    .center-page-header-desc {
        margin: 4px 0 0 !important;
        color: rgba(226, 232, 240, 0.90) !important;
        font-size: 13.5px !important;
        line-height: 1.5 !important;
        max-width: 740px !important;
        overflow-wrap: anywhere !important;
    }

    .center-page-header-badge {
        display: inline-flex !important;
        align-items: center !important;
        padding: 3px 10px !important;
        border-radius: 999px !important;
        background: rgba(255, 255, 255, 0.16) !important;
        border: 1px solid rgba(255, 255, 255, 0.26) !important;
        font-size: 11.5px !important;
        font-weight: 600 !important;
        color: #FFFFFF !important;
    }

    .center-page-header-actions {
        display: flex !important;
        align-items: center !important;
        gap: 9px !important;
        flex-wrap: wrap !important;
    }

    .center-page-header-btn {
        box-sizing: border-box !important;
        height: 38px !important;
        margin: 0 !important;
        padding: 0 16px !important;
        background: rgba(255, 255, 255, 0.12) !important;
        backdrop-filter: blur(8px) !important;
        -webkit-backdrop-filter: blur(8px) !important;
        border: 1px solid rgba(255, 255, 255, 0.24) !important;
        color: #FFFFFF !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        font-size: 13px !important;
        font-family: inherit !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 7px !important;
        cursor: pointer !important;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease, transform 0.12s ease !important;
        box-shadow: none !important;
        text-decoration: none !important;
        line-height: 1 !important;
        vertical-align: middle !important;
    }

    .center-page-header-btn i {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        line-height: 1 !important;
        font-size: 13.5px !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .center-page-header-btn span {
        display: inline-flex !important;
        align-items: center !important;
        line-height: 1 !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .center-page-header-btn:hover {
        background: rgba(255, 255, 255, 0.22) !important;
        border-color: rgba(255, 255, 255, 0.40) !important;
        color: #FFFFFF !important;
        text-decoration: none !important;
    }

    .center-page-header-btn--primary,
    .center-page-header-actions > .center-page-header-btn:only-child,
    .center-page-header-btn:has(.fa-plus, .fa-user-plus, .fa-plus-circle) {
        background: #FFFFFF !important;
        border-color: #FFFFFF !important;
        color: #1E3A8A !important;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.18) !important;
    }

    .center-page-header-btn--primary:hover,
    .center-page-header-btn--primary:focus-visible,
    .center-page-header-actions > .center-page-header-btn:only-child:hover,
    .center-page-header-btn:has(.fa-plus, .fa-user-plus, .fa-plus-circle):hover {
        background: #EFF6FF !important;
        border-color: #EFF6FF !important;
        color: #172554 !important;
        transform: translateY(-1px) !important;
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.24) !important;
    }

    .center-page-header-btn:focus-visible {
        outline: 2px solid #38BDF8 !important;
        outline-offset: 2px !important;
        text-decoration: none !important;
    }

    .center-page-header-btn:disabled,
    .center-page-header-btn[aria-disabled="true"] {
        opacity: 0.55 !important;
        cursor: not-allowed !important;
        pointer-events: none !important;
        transform: none !important;
        box-shadow: none !important;
    }

    .center-page-header-btn[aria-busy="true"] {
        cursor: progress !important;
        pointer-events: none !important;
    }

    @media (prefers-reduced-motion: reduce) {
        .center-page-header-btn {
            transition: none !important;
        }

        .center-page-header-btn:hover {
            transform: none !important;
        }
    }

    @media (max-width: 1024px) {
        .center-page-header {
            padding: 20px 22px !important;
            gap: 16px !important;
        }

        .center-page-header-title {
            font-size: 19px !important;
        }
    }

    @media (max-width: 767.98px) {
        .center-page-header {
            padding: 18px 16px !important;
            border-radius: 14px !important;
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 14px !important;
        }

        .center-page-header-content {
            flex: 0 1 auto !important;
            width: 100% !important;
        }

        .center-page-header-copy {
            gap: 10px !important;
        }

        .center-page-header-icon {
            width: 38px !important;
            height: 38px !important;
            flex: 0 0 38px !important;
            font-size: 16px !important;
            border-radius: 10px !important;
        }

        .center-page-header-thumb {
            width: 72px !important;
            height: 54px !important;
            flex: 0 0 72px !important;
        }

        .center-page-header-title {
            font-size: 18px !important;
        }

        .center-page-header-desc {
            font-size: 12px !important;
            line-height: 1.4 !important;
        }

        .center-page-header-actions {
            width: 100% !important;
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 8px !important;
            margin-top: 4px !important;
        }

        .center-page-header-actions > *:only-child {
            grid-column: 1 / -1 !important;
        }

        .center-page-header-btn {
            width: 100% !important;
            justify-content: center !important;
            padding: 9px 8px !important;
            font-size: 12px !important;
            box-sizing: border-box !important;
            min-height: 38px !important;
        }
    }

    @media (max-width: 479.98px) {
        .center-page-header {
            padding: 16px 14px !important;
            border-radius: 12px !important;
            gap: 12px !important;
        }

        .center-page-header-content {
            flex: 0 1 auto !important;
            width: 100% !important;
        }

        .center-page-header::after {
            position: absolute !important;
            top: -64px !important;
            right: -48px !important;
            width: 160px !important;
            height: 160px !important;
        }

        .center-page-header-title {
            font-size: 16px !important;
        }

        .center-page-header-actions {
            grid-template-columns: minmax(0, 1fr) !important;
        }
    }
</style>

<header {{ $attributes->merge(['class' => 'center-page-header']) }} aria-label="{{ $title }}">
    <div class="center-page-header-content">
        <div class="center-page-header-copy">
            @if(!empty($thumbnail))
                <img src="{{ $thumbnail }}" class="center-page-header-thumb" alt="">
            @elseif($icon)
                <div class="center-page-header-icon">
                    <i class="fa {{ substr($icon, 0, 3) === 'fa-' ? $icon : 'fa-' . $icon }}" aria-hidden="true"></i>
                </div>
            @endif
            <div>
                <h2 class="center-page-header-title">
                    <span>{{ $title }}</span>
                    @if($badge)
                        <span class="center-page-header-badge">{{ $badge }}</span>
                    @endif
                </h2>
                @if($description)
                    <p class="center-page-header-desc">{{ $description }}</p>
                @endif
                @if(isset($meta) && $meta->isNotEmpty())
                    <div class="center-page-header-meta">
                        {{ $meta }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if(isset($actions) && $actions->isNotEmpty())
        <div class="center-page-header-actions">
            {{ $actions }}
        </div>
    @elseif($actionLabel)
        <div class="center-page-header-actions">
            @if($actionUrl)
                <a href="{{ $actionUrl }}" class="center-page-header-btn" @if($actionOnClick) onclick="{{ $actionOnClick }}" @endif>
                    @if($actionIcon)
                        <i class="fa {{ substr($actionIcon, 0, 3) === 'fa-' ? $actionIcon : 'fa-' . $actionIcon }}" aria-hidden="true"></i>
                    @endif
                    <span>{{ $actionLabel }}</span>
                </a>
            @else
                <button type="button" class="center-page-header-btn" @if($actionOnClick) onclick="{{ $actionOnClick }}" @endif>
                    @if($actionIcon)
                        <i class="fa {{ substr($actionIcon, 0, 3) === 'fa-' ? $actionIcon : 'fa-' . $actionIcon }}" aria-hidden="true"></i>
                    @endif
                    <span>{{ $actionLabel }}</span>
                </button>
            @endif
        </div>
    @endif

    @if(isset($slot) && !empty(trim((string)$slot)))
        <div class="center-page-header-slot" style="flex:1 0 100%;width:100%;position:relative;z-index:1;margin-top:6px">
            {{ $slot }}
        </div>
    @endif
</header>
