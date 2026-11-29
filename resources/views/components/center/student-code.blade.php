@props([
    'code' => null,
])

<code {{ $attributes->merge(['class' => 'center-student-code']) }} style="font-family: Menlo, Monaco, Consolas, 'Courier New', monospace; background-color: #f1f5f9; color: #475569; font-size: 12px; font-weight: 600; padding: 2px 6px; border-radius: 4px; border: 1px solid #cbd5e1; line-height: 1.4; display: inline-block; white-space: nowrap;">{{ $code ?? $slot }}</code>
