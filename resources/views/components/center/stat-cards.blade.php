@props([
    'items' => [],
])

<style>
    .center-stat-cards {
        display: grid !important;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)) !important;
        gap: 14px !important;
        margin-top: 0 !important;
        margin-bottom: 18px !important;
        width: 100% !important;
        box-sizing: border-box !important;
        font-family: 'Be Vietnam Pro', 'Inter', system-ui, sans-serif !important;
    }

    .center-stat-card {
        background: #FFFFFF !important;
        border: 1px solid #E2E8F0 !important;
        border-top: 3px solid var(--stat-accent, #1E3A8A) !important;
        border-radius: 14px !important;
        padding: 16px 18px !important;
        display: flex !important;
        flex-direction: row-reverse !important;
        align-items: center !important;
        justify-content: space-between !important;
        gap: 14px !important;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.05) !important;
        transition: border-color 0.16s ease, box-shadow 0.16s ease, transform 0.16s ease !important;
        width: 100% !important;
        box-sizing: border-box !important;
        text-decoration: none !important;
    }

    .center-stat-card--primary { --stat-accent: #1E3A8A; }
    .center-stat-card--success { --stat-accent: #10B981; }
    .center-stat-card--warning { --stat-accent: #F59E0B; }
    .center-stat-card--danger { --stat-accent: #EF4444; }
    .center-stat-card--info { --stat-accent: #2563EB; }
    .center-stat-card--purple { --stat-accent: #7C3AED; }
    .center-stat-card--muted { --stat-accent: #64748B; }

    .center-stat-card:hover {
        border-color: #CBD5E1 !important;
        box-shadow: 0 6px 18px -4px rgba(15, 23, 42, 0.08) !important;
        transform: translateY(-1px) !important;
        text-decoration: none !important;
    }

    .center-stat-icon {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex: 0 0 42px !important;
        width: 42px !important;
        height: 42px !important;
        border-radius: 11px !important;
        font-size: 16px !important;
        flex-shrink: 0 !important;
    }

    .center-stat-icon--primary {
        background: rgba(var(--primary-rgb, 30, 58, 138), 0.08) !important;
        color: var(--primary-color, #1E3A8A) !important;
    }

    .center-stat-icon--success {
        background: #ECFDF5 !important;
        color: #059669 !important;
    }

    .center-stat-icon--warning {
        background: #FFFBEB !important;
        color: #D97706 !important;
    }

    .center-stat-icon--danger {
        background: #FEF2F2 !important;
        color: #DC2626 !important;
    }

    .center-stat-icon--info {
        background: #EFF6FF !important;
        color: #2563EB !important;
    }

    .center-stat-icon--purple {
        background: #F5F3FF !important;
        color: #7C3AED !important;
    }

    .center-stat-icon--muted {
        background: #F1F5F9 !important;
        color: #475569 !important;
    }

    .center-stat-content {
        min-width: 0 !important;
        flex: 1 !important;
        display: flex !important;
        flex-direction: column-reverse !important;
        gap: 4px !important;
        overflow: hidden !important;
    }

    .center-stat-number {
        margin: 0 !important;
        font-size: 24px !important;
        font-weight: 700 !important;
        line-height: 1.2 !important;
        letter-spacing: -0.02em !important;
        font-variant-numeric: tabular-nums !important;
        color: #0F172A !important;
        word-break: break-word !important;
        overflow-wrap: anywhere !important;
    }

    .center-stat-label {
        margin: 0 !important;
        font-size: 12.5px !important;
        font-weight: 500 !important;
        color: #64748B !important;
        letter-spacing: 0 !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        line-height: 1.35 !important;
    }

    @media (max-width: 1024px) {
        .center-stat-cards {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 10px !important;
            margin-top: 12px !important;
            margin-bottom: 16px !important;
        }

        .center-stat-card {
            padding: 14px !important;
            gap: 10px !important;
            border-radius: 12px !important;
        }

        .center-stat-icon {
            width: 36px !important;
            height: 36px !important;
            flex: 0 0 36px !important;
            font-size: 14px !important;
            border-radius: 9px !important;
        }

        .center-stat-number {
            font-size: 20px !important;
        }

        .center-stat-label {
            font-size: 11.5px !important;
            white-space: normal !important;
        }
    }
</style>

<div {{ $attributes->merge(['class' => 'center-stat-cards']) }}>
    @foreach($items as $item)
        @php
            $type = $item['type'] ?? 'primary';
            $iconClass = isset($item['icon']) ? (str_starts_with($item['icon'], 'fa-') ? $item['icon'] : 'fa-' . $item['icon']) : 'fa-chart-bar';
            $url = $item['url'] ?? null;
        @endphp

        @if($url)
            <a href="{{ $url }}" class="center-stat-card center-stat-card--{{ $type }}">
                <div class="center-stat-icon center-stat-icon--{{ $type }}">
                    <i class="fa {{ $iconClass }}" aria-hidden="true"></i>
                </div>
                <div class="center-stat-content">
                    <h3 class="center-stat-number" @if(isset($item['numberColor'])) style="color: {{ $item['numberColor'] }}" @endif>
                        {{ is_numeric($item['count'] ?? 0) ? number_format($item['count'] ?? 0) : ($item['count'] ?? 0) }}
                    </h3>
                    <p class="center-stat-label">{{ $item['label'] ?? '' }}</p>
                </div>
            </a>
        @else
            <div class="center-stat-card center-stat-card--{{ $type }}">
                <div class="center-stat-icon center-stat-icon--{{ $type }}">
                    <i class="fa {{ $iconClass }}" aria-hidden="true"></i>
                </div>
                <div class="center-stat-content">
                    <h3 class="center-stat-number" @if(isset($item['numberColor'])) style="color: {{ $item['numberColor'] }}" @endif>
                        {{ is_numeric($item['count'] ?? 0) ? number_format($item['count'] ?? 0) : ($item['count'] ?? 0) }}
                    </h3>
                    <p class="center-stat-label">{{ $item['label'] ?? '' }}</p>
                </div>
            </div>
        @endif
    @endforeach
</div>
