@php
    $pct = $c->progress ?? 0;
    $colors = [['#3b82f6','#60a5fa'],['#10b981','#34d399'],['#f59e0b','#fbbf24'],['#8b5cf6','#a78bfa'],['#ec4899','#f472b6'],['#06b6d4','#22d3ee'],['#ef4444','#f87171'],['#14b8a6','#2dd4bf']];
    $ci = $c->id % count($colors);
    $emojis = ['🎓','📚','💻','🔬','📐','🧪','📊','🌐'];
    $emoji = $emojis[$c->id % count($emojis)];
    $hasImg = !empty($c->hinh_anh ?? $c->image ?? null);
@endphp
<a href="{{ $hvBase }}/khoa-hoc/{{ $c->id }}" class="kh-course {{ $isCompleted ? 'completed-card' : '' }}">
    <div class="kh-course-img">
        @if($hasImg)
        <img src="/storage/{{ $c->hinh_anh ?? $c->image }}" alt="{{ $c->ten_lop }}" style="width:100%;height:100%;object-fit:cover">
        @else
        <div class="kh-placeholder" style="--bg1:{{ $colors[$ci][0] }};--bg2:{{ $colors[$ci][1] }}">{{ $emoji }}</div>
        @endif
        <div class="kh-overlay"></div>
        @if($isCompleted)
        <span class="kh-badge-top kh-badge-done">✓ Đã hoàn thành</span>
        @else
        <span class="kh-badge-top kh-badge-active">● Đang học</span>
        @endif
        <span class="kh-pct-badge" style="color:{{ $colors[$ci][0] }}">{{ $pct }}%</span>
    </div>
    <div class="kh-course-body">
        <div class="kh-course-title">{{ $c->ten_lop }}</div>
        <div class="kh-course-sub">{{ $c->ten_khoa_hoc ?? $c->ten_chuong_trinh ?? $c->tenhocphan ?? 'Chương trình đào tạo' }}</div>
        <div class="kh-course-meta">
            @if($c->ten_gv)<span><i class="fa fa-user"></i> {{ $c->ten_gv }}</span>@endif
            @if($c->ten_chuong_trinh)<span><i class="fa fa-graduation-cap"></i> {{ $c->ten_chuong_trinh }}</span>@endif
        </div>
        <div style="display:flex;align-items:center;gap:8px">
            <div class="kh-progress-bar" style="flex:1">
                <div class="kh-progress-fill" style="width:{{ $pct }}%;background:linear-gradient(90deg,{{ $colors[$ci][0] }},{{ $colors[$ci][1] }})"></div>
            </div>
            <span style="font-size:11px;font-weight:600;color:{{ $colors[$ci][0] }}">{{ $pct }}%</span>
        </div>
    </div>
    <div class="kh-course-footer">
        @if($c->mahocphan)<span style="color:#94a3b8;font-family:monospace;font-size:11px">{{ $c->mahocphan }}</span>@else<span></span>@endif
        <span class="kh-btn-enter"><i class="fa fa-play"></i> Vào học</span>
    </div>
</a>
