@extends('center.frontend_master')
@section('title', $course->ten . ' — Xem trước')
@section('content')
<div style="background:#1e293b;padding:32px 24px;color:#fff">
    <div class="container-ud" style="display:flex;gap:32px;align-items:start;flex-wrap:wrap">
        <div style="flex:1;min-width:300px">
            <nav style="font-size:13px;color:#94a3b8;margin-bottom:12px">
                <a href="{{ $centerBase }}/khoa-hoc" style="color:#94a3b8">Khóa học</a>
                @if($course->program_name) <span style="margin:0 6px">›</span> <a href="{{ $centerBase }}/chuong-trinh" style="color:#94a3b8">{{ $course->program_name }}</a> @endif
            </nav>
            <h1 style="font-size:28px;font-weight:800;line-height:1.25;margin-bottom:12px">{{ $course->ten }}</h1>
            <p style="font-size:15px;color:#cbd5e1;line-height:1.6;margin-bottom:16px">{{ $course->mo_ta_ngan ?: ($course->mota ?? 'Khóa học chất lượng cao với giảng viên kinh nghiệm.') }}</p>
            <div style="display:flex;gap:16px;font-size:13px;color:#94a3b8;flex-wrap:wrap">
                <span><i class="fa-solid fa-users"></i> {{ $course->total_students }} học viên</span>
                <span><i class="fa-solid fa-clock"></i> {{ $course->thoi_luong_gio ?? 0 }} giờ</span>
                <span><i class="fa-solid fa-layer-group"></i> {{ $course->so_bai_hoc ?? count($lessons) }} bài</span>
                <span><i class="fa-solid fa-signal"></i> {{ ['beginner'=>'Cơ bản','intermediate'=>'Trung cấp','advanced'=>'Nâng cao'][$course->level ?? ''] ?? 'Tất cả cấp độ' }}</span>
            </div>
        </div>
    </div>
</div>

<div class="container-ud" style="padding-top:32px;padding-bottom:48px">
    <div style="display:grid;grid-template-columns:1fr 340px;gap:32px">
        {{-- Course Content --}}
        <div>
            <h2 style="font-size:20px;font-weight:800;margin-bottom:16px">Nội dung khóa học</h2>
            <div style="background:#fff;border:1px solid var(--border);border-radius:12px;overflow:hidden">
                @if(count($lessons) > 0)
                    @foreach($lessons as $i => $lesson)
                    @php
                        $isUnlocked = $isFree || $hasAccess || !empty($lesson->cho_phep_xem_truoc);
                        $num = $i + 1;
                    @endphp
                    <div style="display:flex;align-items:center;gap:14px;padding:14px 20px;border-bottom:1px solid #f1f5f9;{{ !$isUnlocked ? 'opacity:.6;' : '' }}">
                        <div style="width:36px;height:36px;border-radius:50%;background:{{ $isUnlocked ? 'var(--primary)' : '#e5e7eb' }};color:{{ $isUnlocked ? '#fff' : '#9ca3af' }};display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;flex-shrink:0">
                            {{ $num }}
                        </div>
                        <div style="flex:1;min-width:0">
                            <div style="font-size:14px;font-weight:600;color:var(--text)">{{ $lesson->title ?? $lesson->tieu_de ?? "Bài $num" }}</div>
                            @if(isset($lesson->duration_minutes))
                            <div style="font-size:12px;color:var(--text-light)">{{ $lesson->duration_minutes }} phút</div>
                            @endif
                        </div>
                        <div style="flex-shrink:0">
                            @if($isUnlocked)
                                <span style="font-size:12px;color:#059669;font-weight:600"><i class="fa-solid fa-play-circle"></i> Xem</span>
                            @else
                                <i class="fa-solid fa-lock" style="color:#9ca3af"></i>
                            @endif
                        </div>
                    </div>
                    @endforeach
                @else
                    {{-- No lessons yet, show placeholder --}}
                    @for($i = 1; $i <= ($course->so_bai_hoc ?: 8); $i++)
                    @php $isUnlocked = $isFree || $hasAccess; @endphp
                    <div style="display:flex;align-items:center;gap:14px;padding:14px 20px;border-bottom:1px solid #f1f5f9;{{ !$isUnlocked ? 'opacity:.6;' : '' }}">
                        <div style="width:36px;height:36px;border-radius:50%;background:{{ $isUnlocked ? 'var(--primary)' : '#e5e7eb' }};color:{{ $isUnlocked ? '#fff' : '#9ca3af' }};display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;flex-shrink:0">
                            {{ $i }}
                        </div>
                        <div style="flex:1">
                            <div style="font-size:14px;font-weight:600;color:var(--text)">Bài {{ $i }}</div>
                        </div>
                        <div>
                            @if($isUnlocked)
                                <span style="font-size:12px;color:#059669;font-weight:600"><i class="fa-solid fa-play-circle"></i> Xem miễn phí</span>
                            @else
                                <i class="fa-solid fa-lock" style="color:#9ca3af"></i>
                            @endif
                        </div>
                    </div>
                    @endfor
                @endif
            </div>

            @if(!$isFree && !$hasAccess)
            <div style="background:#fef3c7;border:1px solid #fde68a;border-radius:12px;padding:20px;margin-top:16px;display:flex;align-items:center;gap:14px">
                <i class="fa-solid fa-lock" style="font-size:24px;color:#d97706"></i>
                <div>
                    <div style="font-weight:700;color:#92400e;font-size:14px">Nội dung bị giới hạn</div>
                    <div style="font-size:13px;color:#a16207">Đăng ký khóa học để xem toàn bộ {{ ($course->so_bai_hoc ?: count($lessons)) }} bài giảng.</div>
                </div>
            </div>
            @endif
        </div>

        {{-- Sidebar — Course Info & Purchase --}}
        <div>
            <div style="position:sticky;top:80px;background:#fff;border:1px solid var(--border);border-radius:12px;overflow:hidden">
                {{-- Course thumbnail --}}
                <div style="aspect-ratio:16/9;background:linear-gradient(135deg,#dbeafe,#bfdbfe);display:flex;align-items:center;justify-content:center">
                    @if(!empty($course->thumbnail_url))
                        <img src="{{ $course->thumbnail_url }}" style="width:100%;height:100%;object-fit:cover">
                    @else
                        <i class="fa-solid fa-graduation-cap" style="font-size:48px;color:var(--primary-light)"></i>
                    @endif
                </div>

                <div style="padding:20px">
                    @if($isFree)
                        <div style="font-size:28px;font-weight:900;color:#059669;margin-bottom:16px">Miễn phí</div>
                    @else
                        <div style="font-size:28px;font-weight:900;color:var(--text);margin-bottom:16px">{{ number_format($course->hoc_phi ?? 0) }}₫</div>
                    @endif

                    @if($hasAccess)
                        <div style="background:#ecfdf5;border:1px solid #a7f3d0;border-radius:var(--radius);padding:12px;text-align:center;font-weight:700;color:#065f46;margin-bottom:12px">
                            <i class="fa-solid fa-check-circle"></i> Bạn đã có quyền truy cập
                        </div>
                    @elseif($isFree)
                        @if(session('center_lead_id'))
                        <form method="POST" action="{{ $centerBase }}/khoa-hoc/{{ $course->id }}/dang-ky-mien-phi">
                            @csrf
                            <button type="submit" class="btn-ud-primary" style="width:100%;height:48px;font-size:15px;border-radius:var(--radius);margin-bottom:12px;background:linear-gradient(135deg,#059669,#10b981);border:none">
                                <i class="fa-solid fa-gift"></i> Đăng ký miễn phí
                            </button>
                        </form>
                        @else
                        <a href="{{ $centerBase }}/dang-nhap" class="btn-ud-primary" style="width:100%;height:48px;display:flex;align-items:center;justify-content:center;font-size:15px;border-radius:var(--radius);margin-bottom:12px">
                            Đăng nhập để đăng ký miễn phí
                        </a>
                        @endif
                    @else
                        <form method="POST" action="{{ $centerBase }}/gio-hang/them/{{ $course->id }}">
                            @csrf
                            <button type="submit" class="btn-ud-primary" style="width:100%;height:48px;font-size:15px;border-radius:var(--radius);margin-bottom:12px">
                                <i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ hàng
                            </button>
                        </form>
                    @endif

                    <div style="font-size:13px;color:var(--text-muted);line-height:2">
                        <div><i class="fa-solid fa-clock" style="width:16px;color:var(--text-light)"></i> {{ $course->thoi_luong_gio ?? 0 }} giờ học</div>
                        <div><i class="fa-solid fa-file" style="width:16px;color:var(--text-light)"></i> {{ $course->so_bai_hoc ?: count($lessons) }} bài giảng</div>
                        <div><i class="fa-solid fa-users" style="width:16px;color:var(--text-light)"></i> {{ $course->total_students }} học viên</div>
                        <div><i class="fa-solid fa-infinity" style="width:16px;color:var(--text-light)"></i> Truy cập trọn đời</div>
                        <div><i class="fa-solid fa-certificate" style="width:16px;color:var(--text-light)"></i> Chứng chỉ hoàn thành</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('styles')
<style>
@media(max-width:768px) {
    div[style*="grid-template-columns:1fr 340px"] { grid-template-columns:1fr !important; }
    div[style*="position:sticky;top:80px"] { position:static !important; }
}
</style>
@endsection
@stop
