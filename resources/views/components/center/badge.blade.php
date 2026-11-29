@props(['tone' => 'neutral'])

@php
    $palettes = [
        'blue' => ['#EFF6FF', '#1D4ED8', '#BFDBFE'],
        'green' => ['#ECFDF5', '#047857', '#A7F3D0'],
        'indigo' => ['#EEF2FF', '#3730A3', '#C7D2FE'],
        'purple' => ['#F5F3FF', '#6D28D9', '#DDD6FE'],
        'teal' => ['#F0FDFA', '#0F766E', '#99F6E4'],
        'amber' => ['#FFFBEB', '#B45309', '#FDE68A'],
        'red' => ['#FEF2F2', '#B91C1C', '#FECACA'],
        'sky' => ['#F0F9FF', '#0369A1', '#BAE6FD'],
        'neutral' => ['#F8FAFC', '#475569', '#E2E8F0'],
    ];
    [$background, $color, $border] = $palettes[$tone] ?? $palettes['neutral'];
@endphp

<span {{ $attributes->class(['center-label-badge'])->merge(['style' => "display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border:1px solid {$border};border-radius:999px;background:{$background};color:{$color};font-size:11.5px;font-weight:600;line-height:1.35;white-space:nowrap"]) }}>{{ $slot }}</span>
