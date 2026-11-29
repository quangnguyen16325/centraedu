@props([
    'action' => '',
    'method' => 'GET',
    'title' => 'Bộ lọc',
    'collapsible' => true,
    'defaultCollapsed' => false,
    'searchName' => 'search',
    'searchLabel' => 'Tìm kiếm',
    'searchValue' => '',
    'searchPlaceholder' => 'Tìm kiếm tên hoặc mã...',
    'resetUrl' => '',
    'id' => 'center-filter-form',
    'layout' => 'default',
])

<style>
    .center-filter-bar {
        background: #FFFFFF !important;
        border: 1px solid #E2E8F0 !important;
        border-radius: 14px !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04) !important;
        overflow: visible !important;
        position: relative !important;
        z-index: 10 !important;
        margin-top: 0 !important;
        margin-bottom: 18px !important;
        width: 100% !important;
        box-sizing: border-box !important;
        font-family: 'Be Vietnam Pro', 'Inter', system-ui, -apple-system, sans-serif !important;
    }

    .center-filter-header {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        padding: 12px 18px !important;
        background: #FFFFFF !important;
        border: none !important;
        width: 100% !important;
        cursor: pointer !important;
        user-select: none !important;
        text-align: left !important;
        border-radius: 13px 13px 0 0 !important;
    }

    .center-filter-title {
        display: inline-flex !important;
        align-items: center !important;
        gap: 9px !important;
        font-size: 13.5px !important;
        font-weight: 600 !important;
        color: #0F172A !important;
    }

    .center-filter-title-icon {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 28px !important;
        height: 28px !important;
        border-radius: 8px !important;
        background: rgba(var(--primary-rgb, 30, 58, 138), 0.08) !important;
        color: var(--primary-color, #1E3A8A) !important;
        font-size: 12.5px !important;
    }

    .center-filter-chevron {
        color: #94a3b8 !important;
        font-size: 13px !important;
        transition: transform 0.2s ease !important;
    }

    .center-filter-bar.is-collapsed .center-filter-content {
        display: none !important;
    }

    .center-filter-bar.is-collapsed .center-filter-header {
        border-radius: 15px !important;
    }

    .center-filter-bar.is-collapsed .center-filter-chevron {
        transform: rotate(-90deg) !important;
    }

    .center-filter-content {
        padding: 16px 20px !important;
        display: flex !important;
        flex-wrap: wrap !important;
        align-items: flex-end !important;
        gap: 12px !important;
        border-radius: 0 0 15px 15px !important;
    }

    .center-filter-bar--has-header .center-filter-content {
        border-top: 1px solid #f1f5f9 !important;
    }

    .center-filter-fields {
        display: contents !important;
    }

    .center-filter-fields > * {
        flex: 0 1 150px !important;
        min-width: 100px !important;
        max-width: 175px !important;
    }

    .center-filter-fields > .center-filter-error {
        flex: 1 0 100% !important;
        min-width: 100% !important;
        max-width: 100% !important;
    }

    .center-filter-label {
        display: block !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        color: #475569 !important;
        margin-bottom: 6px !important;
        line-height: 1.2 !important;
    }

    .center-filter-bar .center-form-select.is-open,
    .center-filter-bar .center-ss.is-open {
        z-index: 100 !important;
        position: relative !important;
    }

    .center-filter-bar .center-form-select__button,
    .center-filter-bar .center-ss__button,
    .center-filter-bar .center-form-date-visible,
    .center-filter-search-input,
    .center-filter-btn-submit,
    .center-filter-btn-reset,
    .center-filter-btn-export {
        height: 38px !important;
        min-height: 38px !important;
        max-height: 38px !important;
        box-sizing: border-box !important;
        margin: 0 !important;
    }

    .center-filter-search-box {
        flex: 1.2 1 180px !important;
        min-width: 140px !important;
        max-width: 320px !important;
        position: relative !important;
    }

    .center-filter-search-input {
        width: 100% !important;
        border: 1px solid #CBD5E1 !important;
        border-radius: 9px !important;
        padding: 0 14px 0 36px !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        color: #0F172A !important;
        background: #F8FAFC !important;
        outline: none !important;
        transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease !important;
    }

    .center-filter-search-input:focus {
        background: #FFFFFF !important;
        border-color: #2563EB !important;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12) !important;
    }

    .center-filter-search-icon {
        position: absolute !important;
        left: 14px !important;
        bottom: 12px !important;
        color: #94a3b8 !important;
        font-size: 14px !important;
        pointer-events: none !important;
    }

    .center-filter-actions {
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        margin: 0 !important;
        flex-shrink: 0 !important;
    }

    .center-filter-btn-submit {
        padding: 0 20px !important;
        background: var(--primary-color, #1E3A8A) !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 10px !important;
        font-weight: 700 !important;
        font-size: 13px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        box-shadow: 0 3px 10px rgba(30, 58, 138, 0.15) !important;
        line-height: 1 !important;
    }

    .center-filter-btn-submit:hover {
        background: var(--primary-dark, #172554) !important;
        transform: translateY(-1px) !important;
    }

    .center-filter-btn-reset {
        padding: 0 16px !important;
        background: #ffffff !important;
        color: #475569 !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 10px !important;
        font-weight: 700 !important;
        font-size: 13px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        text-decoration: none !important;
        transition: all 0.2s ease !important;
        line-height: 1 !important;
    }

    .center-filter-btn-reset:hover {
        background: #f8fafc !important;
        color: #0f172a !important;
        text-decoration: none !important;
    }

    .center-filter-btn-export {
        padding: 0 16px !important;
        background: #ffffff !important;
        color: #047857 !important;
        border: 1px solid #a7f3d0 !important;
        border-radius: 10px !important;
        font-weight: 700 !important;
        font-size: 13px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        cursor: pointer !important;
        transition: all 0.2s ease !important;
        line-height: 1 !important;
    }

    .center-filter-btn-export:hover {
        background: #ecfdf5 !important;
        color: #065f46 !important;
    }

    @media (max-width: 767.98px) {
        .center-filter-bar--has-header:not(.is-mobile-open) .center-filter-content {
            display: none !important;
        }

        .center-filter-bar--has-header:not(.is-mobile-open) .center-filter-header {
            border-radius: 15px !important;
        }

        .center-filter-bar--has-header:not(.is-mobile-open) .center-filter-chevron {
            transform: rotate(-90deg) !important;
        }

        .center-filter-bar.is-mobile-open .center-filter-content {
            display: flex !important;
        }

        .center-filter-bar.is-mobile-open .center-filter-header {
            border-radius: 15px 15px 0 0 !important;
        }

        .center-filter-bar.is-mobile-open .center-filter-chevron {
            transform: rotate(0deg) !important;
        }

        .center-filter-content {
            padding: 14px 14px !important;
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 10px !important;
        }

        .center-filter-fields > *,
        .center-filter-search-box {
            width: 100% !important;
            max-width: 100% !important;
            flex: 1 1 100% !important;
        }

        .center-filter-actions {
            width: 100% !important;
            margin-top: 4px !important;
        }

        .center-filter-btn-submit,
        .center-filter-btn-reset,
        .center-filter-btn-export {
            flex: 1 !important;
            width: 100% !important;
        }
    }
    .center-filter-bar--spacious .center-filter-fields > *,
    .center-filter-bar--spacious .center-filter-search-box {
        min-width: 0 !important;
        max-width: none !important;
        width: 100% !important;
    }

    .center-filter-bar--spacious .center-filter-fields > .center-filter-error {
        grid-column: 1 / -1;
    }

    .center-filter-bar--spacious .center-filter-actions {
        flex-wrap: wrap;
    }

    @media (min-width: 768px) {
        .center-filter-bar--spacious:not(.is-collapsed) .center-filter-content {
            display: grid !important;
            align-items: start !important;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .center-filter-bar--spacious .center-filter-actions {
            grid-column: 1 / -1;
            justify-content: flex-end;
        }
    }

    @media (min-width: 1200px) {
        .center-filter-bar--spacious:not(.is-collapsed) .center-filter-content {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }
</style>

<form method="{{ $method }}" action="{{ $action }}" id="{{ $id }}" {{ $attributes->merge(['class' => 'center-filter-bar ' . ($title && $collapsible ? 'center-filter-bar--has-header ' : '') . ($defaultCollapsed ? 'is-collapsed' : '') . ($layout === 'spacious' ? ' center-filter-bar--spacious' : '')]) }}>
    @if($title && $collapsible)
        <button type="button" class="center-filter-header" onclick="const bar = this.closest('.center-filter-bar'); if (window.innerWidth < 768) { bar.classList.toggle('is-mobile-open'); } else { bar.classList.toggle('is-collapsed'); }">
            <span class="center-filter-title">
                <span class="center-filter-title-icon"><i class="fa fa-sliders"></i></span>
                <span>{{ $title }}</span>
            </span>
            <i class="fa fa-chevron-down center-filter-chevron"></i>
        </button>
    @endif

    <div class="center-filter-content">
        @if(isset($fields) && (is_object($fields) && method_exists($fields, 'isNotEmpty') ? $fields->isNotEmpty() : !empty(trim((string)$fields))))
            <div class="center-filter-fields">
                {{ $fields }}
            </div>
        @endif

        @if($searchName)
            <div class="center-filter-search-box">
                @if(!empty($searchLabel))
                    <label class="center-filter-label">{{ $searchLabel }}</label>
                @endif
                <i class="fa fa-search center-filter-search-icon"></i>
                <input type="text" name="{{ $searchName }}" value="{{ $searchValue }}" placeholder="{{ $searchPlaceholder }}" class="center-filter-search-input">
            </div>
        @endif

        <div class="center-filter-actions">
            @if(isset($actions) && (is_object($actions) && method_exists($actions, 'isNotEmpty') ? $actions->isNotEmpty() : !empty(trim((string)$actions))))
                {{ $actions }}
            @else
                <button type="submit" class="center-filter-btn-submit">
                    <i class="fa fa-filter"></i> Lọc
                </button>
                @if($resetUrl)
                    <a href="{{ $resetUrl }}" class="center-filter-btn-reset">
                        <i class="fa fa-refresh"></i> Đặt lại
                    </a>
                @endif
                @if($attributes->has('export-url'))
                    <a href="{{ $attributes->get('export-url') }}" class="center-filter-btn-export">
                        <i class="fa fa-file-excel-o"></i> Xuất CSV
                    </a>
                @endif
            @endif
        </div>
    </div>
</form>
