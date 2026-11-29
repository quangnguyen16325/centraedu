@props([
    'code' => null,
])

<x-center.student-code :code="$code" {{ $attributes }}>{{ $slot }}</x-center.student-code>
