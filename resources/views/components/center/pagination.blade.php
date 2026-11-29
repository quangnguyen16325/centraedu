@props([
    'paginator',
    'query' => [],
    'itemLabel' => 'kết quả',
])

@php
    $firstItem = $paginator->firstItem();
    $lastItem = $paginator->lastItem();
@endphp

@if($paginator->total() > 0 && $paginator->hasPages())
    <style>
        .center-pagination-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 12px 18px;
            margin-top: 12px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            width: 100%;
            box-sizing: border-box;
            flex-wrap: nowrap;
            font-family: 'Be Vietnam Pro', 'Inter', system-ui, sans-serif;
        }

        .center-pagination-info {
            font-size: 13px;
            color: #64748B;
            font-weight: 500;
            min-width: 0;
        }

        .center-pagination {
            display: flex;
            align-items: center;
            gap: 5px;
            margin: 0;
            padding: 0;
            list-style: none;
            flex-wrap: nowrap;
            min-width: 0;
            max-width: 100%;
        }

        .center-pagination-arrow,
        .center-pagination-num {
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            border-radius: 9px;
            border: 1px solid #E2E8F0;
            background: #FFFFFF;
            color: #334155;
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 13px;
            text-decoration: none !important;
            transition: all .15s ease;
            cursor: pointer;
            user-select: none;
            box-sizing: border-box;
            flex-shrink: 0;
        }

        .center-pagination-arrow:hover,
        .center-pagination-num:hover {
            border-color: var(--primary-color, #1E3A8A);
            color: var(--primary-color, #1E3A8A);
            background-color: rgba(var(--primary-rgb, 30, 58, 138), 0.06);
            text-decoration: none;
        }

        .center-pagination-num.active {
            background: var(--primary-color, #1E3A8A);
            border-color: var(--primary-color, #1E3A8A);
            color: #FFFFFF !important;
        }

        .center-pagination-num-edge {
            min-width: 40px;
        }

        .center-pagination-ellipsis {
            width: 20px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-weight: 700;
            flex: 0 0 20px;
            flex-shrink: 0;
        }

        .center-pagination-arrow.disabled {
            color: #cbd5e1;
            background: #f8fafc;
            border-color: #f1f5f9;
            pointer-events: none;
            cursor: not-allowed;
        }

        @media (max-width: 700px) {
            .center-pagination-wrapper {
                align-items: center;
                flex-direction: column;
                gap: 10px;
                padding: 12px 14px;
            }

            .center-pagination-info {
                text-align: center;
            }

            .center-pagination {
                display: flex;
                justify-content: center;
                width: 100%;
                max-width: 100%;
                gap: 4px;
                overflow: hidden;
                flex-wrap: nowrap;
                scrollbar-width: none;
            }

            .center-pagination-arrow,
            .center-pagination-num {
                width: 30px;
                min-width: 30px;
                height: 30px;
                padding: 0;
                font-size: 12px;
                flex: 0 0 30px;
                border-radius: 8px;
            }

            .center-pagination-num-edge {
                min-width: 30px;
            }

            .center-pagination-ellipsis {
                width: 14px;
                height: 32px;
                flex-basis: 14px;
                font-size: 12px;
            }
        }

        @media (max-width: 420px) {
            .center-pagination-wrapper {
                gap: 8px;
                padding: 12px 10px;
            }

            .center-pagination-info {
                font-size: 11.5px;
            }

            .center-pagination {
                gap: 3px;
            }

            .center-pagination-arrow,
            .center-pagination-num {
                width: 28px;
                min-width: 28px;
                height: 28px;
                font-size: 11px;
                flex: 0 0 28px;
            }

            .center-pagination-num-edge {
                min-width: 28px;
            }

            .center-pagination-ellipsis {
                width: 12px;
                height: 28px;
                flex-basis: 12px;
                font-size: 11px;
            }
        }

        @media (max-width: 360px) {
            .center-pagination-wrapper {
                padding: 10px 8px;
            }

            .center-pagination-info {
                font-size: 10.5px;
            }

            .center-pagination {
                gap: 2px;
            }

            .center-pagination-arrow,
            .center-pagination-num {
                width: 26px;
                min-width: 26px;
                height: 26px;
                font-size: 9.5px;
                flex: 0 0 26px;
            }

            .center-pagination-num-edge {
                min-width: 26px;
            }

            .center-pagination-ellipsis {
                width: 10px;
                height: 26px;
                flex-basis: 10px;
                font-size: 9.5px;
            }
        }
    </style>

    <div {{ $attributes->merge(['class' => 'center-pagination-wrapper']) }}>
        <div class="center-pagination-info">
            Hiển thị {{ $firstItem }}-{{ $lastItem }} / {{ $paginator->total() }} {{ $itemLabel }}
        </div>
        <nav class="center-pagination" aria-label="Phân trang">
            @if($paginator->onFirstPage())
                <span class="center-pagination-arrow disabled" aria-hidden="true">&laquo;</span>
                <span class="center-pagination-arrow disabled" aria-hidden="true">&lsaquo;</span>
            @else
                <a href="{{ $paginator->appends($query)->url(1) }}" class="center-pagination-arrow" title="Trang đầu" aria-label="Trang đầu">&laquo;</a>
                <a href="{{ $paginator->appends($query)->previousPageUrl() }}" class="center-pagination-arrow" title="Trang trước" aria-label="Trang trước">&lsaquo;</a>
            @endif

            @foreach($pages as $page)
                @if('ellipsis' === $page['type'])
                    <span class="center-pagination-ellipsis" aria-hidden="true">…</span>
                @elseif($page['is_current'])
                    <span class="center-pagination-num active {{ $page['is_edge'] ? 'center-pagination-num-edge' : '' }}" aria-current="page">{{ $page['number'] }}</span>
                @else
                    <a href="{{ $paginator->appends($query)->url($page['number']) }}" class="center-pagination-num {{ $page['is_edge'] ? 'center-pagination-num-edge' : '' }}">{{ $page['number'] }}</a>
                @endif
            @endforeach

            @if($paginator->hasMorePages())
                <a href="{{ $paginator->appends($query)->nextPageUrl() }}" class="center-pagination-arrow" title="Trang sau" aria-label="Trang sau">&rsaquo;</a>
            @else
                <span class="center-pagination-arrow disabled" aria-hidden="true">&rsaquo;</span>
            @endif

            @if($paginator->currentPage() < $paginator->lastPage())
                <a href="{{ $paginator->appends($query)->url($paginator->lastPage()) }}" class="center-pagination-arrow" title="Trang cuối" aria-label="Trang cuối">&raquo;</a>
            @else
                <span class="center-pagination-arrow disabled" aria-hidden="true">&raquo;</span>
            @endif
        </nav>
    </div>
@endif
