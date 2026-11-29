@props([
    'card',
    'variant' => 'hero',
])

@php
    $status = $card['status'];
    $label = $card['status_label'];
    $isFinal = $card['is_final'];
    $dataAttributes = 'data-live-session'
        . ' data-status="' . e($status) . '"'
        . ' data-open-at="' . e($card['open_at']) . '"'
        . ' data-start-at="' . e($card['start_at']) . '"'
        . ' data-end-at="' . e($card['end_at']) . '"'
        . ' data-open-label="' . e($card['open_time_label']) . '"'
        . ($isFinal ? ' data-final="1"' : '');
@endphp

@if ('button' === $variant)
    @if ($card['join_url'])
        <a href="{{ $card['join_url'] }}" target="_blank" rel="noopener"
           class="tls-join tls-join--block tls--{{ $status }}" {!! $dataAttributes !!} data-tls-join>
            <span class="tls-join__dot" aria-hidden="true"></span>
            <span data-tls-join-text>Vào lớp</span>
        </a>
    @endif
@else
    <article class="tls tls--{{ $variant }} tls--{{ $status }}" {!! $dataAttributes !!}>
        <div class="tls__main">
            <div class="tls__top">
                <span class="tls__badge">
                    <span class="tls__dot" aria-hidden="true"></span>
                    <span data-tls-label>{{ $label }}</span>
                </span>
                <span class="tls__countdown" data-tls-countdown></span>
            </div>
            <h3 class="tls__class">
                <a href="{{ $card['class_url'] }}">{{ $card['class_name'] }}</a>
            </h3>
            <div class="tls__meta">
                <span><i class="fa fa-clock-o" aria-hidden="true"></i>{{ $card['time_label'] }}</span>
                <span>
                    <i class="fa {{ $card['is_online'] ? 'fa-video-camera' : 'fa-map-marker' }}" aria-hidden="true"></i>
                    {{ $card['is_online'] ? $card['platform_label'] : ('Phòng ' . ($card['room'] ?: 'chưa cập nhật')) }}
                </span>
                <span class="tls__title" title="{{ $card['title'] }}">{{ $card['title'] }}</span>
            </div>
            @if ('row' !== $variant)
                <div class="tls__progress" aria-hidden="true"><span data-tls-progress></span></div>
            @endif
        </div>
        <div class="tls__actions">
            @if ('hero' === $variant)
                <a href="{{ $card['class_url'] }}" class="tls__secondary">
                    <i class="fa fa-info-circle" aria-hidden="true"></i> Chi tiết lớp
                </a>
            @endif
            @if ($card['join_url'])
                <a href="{{ $card['join_url'] }}" target="_blank" rel="noopener" class="tls-join" data-tls-join>
                    <span class="tls-join__dot" aria-hidden="true"></span>
                    <span data-tls-join-text>Vào lớp</span>
                </a>
            @endif
        </div>
    </article>
@endif
