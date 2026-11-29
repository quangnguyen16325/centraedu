@props([
    'items' => [],
])

<style>
    .center-quick-links {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 24px;
    }

    .center-quick-link {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        padding: 15px 17px;
        background: #fff;
        border: 1px solid var(--border, #e2e8f0);
        border-radius: 14px;
        color: var(--text, #0f172a);
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: border-color .2s, box-shadow .2s, transform .2s;
    }

    .center-quick-link:hover,
    .center-quick-link:focus {
        border-color: var(--accent-color, #E60012);
        color: var(--text, #0f172a);
        box-shadow: 0 6px 18px rgba(15, 23, 42, .06);
        text-decoration: none;
        transform: translateY(-2px);
    }

    .center-quick-link:focus-visible {
        outline: 2px solid var(--accent-color, #E60012);
        outline-offset: 2px;
    }

    .center-quick-link-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 36px;
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: rgba(var(--primary-rgb, 13, 24, 48), .08);
        color: var(--primary-color, #0D1830);
        font-size: 16px;
    }

    .center-quick-link--accent .center-quick-link-icon {
        background: #fff1f2;
        color: var(--accent-color, #E60012);
    }

    .center-quick-link--secondary .center-quick-link-icon {
        background: #edf2f7;
        color: var(--secondary-color, #55708F);
    }

    @media (max-width: 900px) {
        .center-quick-links { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 480px) {
        .center-quick-link { padding: 12px; font-size: 12px; gap: 8px; }
        .center-quick-link-icon { flex-basis: 32px; width: 32px; height: 32px; }
    }
</style>

<nav {{ $attributes->merge(['class' => 'center-quick-links']) }} aria-label="Truy cập nhanh">
    @foreach($items as $item)
        <a href="{{ $item['url'] }}" class="center-quick-link center-quick-link--{{ $item['tone'] ?? 'primary' }}">
            <span class="center-quick-link-icon"><i class="fa {{ $item['icon'] }}" aria-hidden="true"></i></span>
            <span>{{ $item['label'] }}</span>
        </a>
    @endforeach
</nav>
