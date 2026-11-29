@foreach($orderedGroupMedia as $mediaIndex => $media)
    @php
        $mediaPath = (string) ($media['path'] ?? '');
        $mediaExt = strtolower(pathinfo(parse_url($mediaPath, PHP_URL_PATH) ?: $mediaPath, PATHINFO_EXTENSION));
        $mediaUrl = str_starts_with($mediaPath, 'http') || str_starts_with($mediaPath, '/storage/')
            ? $mediaPath
            : '/storage/' . ltrim($mediaPath, '/');
    @endphp
    @if($mediaPath !== '')
        <div style="margin:12px 0;padding:12px;border:1px solid #e2e8f0;border-radius:12px">
            <div style="font-weight:600;margin-bottom:8px">{{ $mediaIndex + 1 }}. {{ $media['name'] ?? basename($mediaPath) }}</div>
            @if(in_array($mediaExt, ['jpg', 'jpeg', 'png'], true))
                <img src="{{ $mediaUrl }}" alt="Tệp minh họa {{ $mediaIndex + 1 }}" style="max-width:100%;max-height:260px">
            @elseif($mediaExt === 'mp3')
                <audio controls src="{{ $mediaUrl }}" style="width:100%"></audio>
            @elseif($mediaExt === 'mp4')
                <video controls src="{{ $mediaUrl }}" style="max-width:100%;max-height:320px"></video>
            @endif
        </div>
    @endif
@endforeach
