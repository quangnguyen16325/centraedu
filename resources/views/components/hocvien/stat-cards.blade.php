@props([
    'items' => [],
])

<style>
    .hv-stat-cards {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 20px;
    }

    .hv-stat-card {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
        min-height: 72px;
        padding: 12px 14px;
        background: #fff;
        border: 1px solid var(--border, #e2e8f0);
        border-radius: 14px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, .03);
    }

    .hv-stat-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 38px;
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: rgba(var(--primary-rgb, 13, 24, 48), .08);
        color: var(--primary-color, #0D1830);
        font-size: 16px;
    }

    .hv-stat-card--accent .hv-stat-icon { background: #fff1f2; color: var(--accent-color, #E60012); }
    .hv-stat-card--secondary .hv-stat-icon { background: #edf2f7; color: var(--secondary-color, #55708F); }
    .hv-stat-content { min-width: 0; }
    .hv-stat-number { display: block; color: var(--primary-color, #0D1830); font-size: 20px; font-weight: 800; line-height: 1.15; }
    .hv-stat-card--accent .hv-stat-number { color: var(--accent-color, #E60012); }
    .hv-stat-card--secondary .hv-stat-number { color: var(--secondary-color, #55708F); }
    .hv-stat-label { display: block; margin-top: 2px; color: #64748b; font-size: 10.5px; font-weight: 700; line-height: 1.4; letter-spacing: .2px; text-transform: uppercase; }

    @media (max-width: 1024px) {
        .hv-stat-cards { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .hv-stat-card { flex-direction: column; justify-content: center; gap: 6px; min-height: 96px; padding: 10px 6px; text-align: center; }
        .hv-stat-card:last-child { grid-column: 1 / -1; }
        .hv-stat-icon { flex-basis: 34px; width: 34px; height: 34px; font-size: 14px; }
        .hv-stat-number { font-size: 16px; }
        .hv-stat-label { font-size: 10px; line-height: 1.25; }
    }

    @media (max-width: 480px) {
        .hv-stat-cards { grid-template-columns: 1fr; }
        .hv-stat-card:last-child { grid-column: auto; }
    }
</style>

<div {{ $attributes->merge(['class' => 'hv-stat-cards']) }}>
    @foreach($items as $item)
        <div class="hv-stat-card hv-stat-card--{{ $item['type'] ?? 'primary' }}">
            <span class="hv-stat-icon"><i class="fa {{ $item['icon'] }}" aria-hidden="true"></i></span>
            <span class="hv-stat-content">
                <span class="hv-stat-number">{{ number_format($item['count'] ?? 0) }}</span>
                <span class="hv-stat-label">{{ $item['label'] }}</span>
            </span>
        </div>
    @endforeach
</div>
