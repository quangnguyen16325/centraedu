@extends('admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
*{font-family:'Inter',sans-serif}
.udm-hero{background:linear-gradient(135deg,#1c1d1f 0%,#2d2f31 100%);color:#fff;padding:40px 0;margin:-20px -15px 0;position:relative}
.udm-hero-inner{max-width:900px;padding:0 40px}
.udm-breadcrumb{font-size:12px;color:#c0bcd0;margin-bottom:12px}
.udm-breadcrumb a{color:#c4b5fd;text-decoration:none}
.udm-title{font-size:28px;font-weight:800;margin:0 0 12px;line-height:1.25}
.udm-subtitle{font-size:15px;color:#d1d7dc;margin:0 0 14px;line-height:1.6}
.udm-meta{display:flex;flex-wrap:wrap;gap:16px;font-size:13px;color:#d1d7dc;align-items:center}
.udm-rating{color:#f3ca0f;font-weight:700;font-size:14px}
.udm-stars{color:#f3ca0f;font-size:12px}
.udm-badge{display:inline-block;padding:4px 12px;border-radius:4px;font-size:11px;font-weight:700;text-transform:uppercase}
.udm-badge-level{background:#6366f1;color:#fff}

.udm-body{max-width:900px;padding:24px 40px}
.udm-section{background:#fff;border:1px solid #e2e8f0;border-radius:8px;margin-bottom:20px;overflow:hidden}
.udm-section-title{font-size:18px;font-weight:700;color:#1c1d1f;margin:0 0 4px}
.udm-section-sub{font-size:13px;color:#6a6f73}

.udm-learn-grid{display:grid;grid-template-columns:1fr 1fr;gap:8px;padding:20px 24px}
.udm-learn-item{display:flex;gap:8px;font-size:13px;color:#1c1d1f;line-height:1.5}
.udm-learn-item::before{content:'✓';color:#6366f1;font-weight:700;flex-shrink:0}

.udm-accordion{border-top:1px solid #e2e8f0}
.udm-acc-header{padding:14px 20px;background:#f7f9fa;cursor:pointer;display:flex;justify-content:space-between;align-items:center;font-size:14px;font-weight:600;color:#1c1d1f;border-bottom:1px solid #e2e8f0;transition:background .15s}
.udm-acc-header:hover{background:#f0f2f5}
.udm-acc-meta{font-size:12px;color:#6a6f73;font-weight:400}
.udm-acc-body{display:none;border-bottom:1px solid #e2e8f0}
.udm-acc-body.open{display:block}
.udm-lecture{padding:10px 20px 10px 36px;font-size:13px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #f1f5f9;transition:background .1s}
.udm-lecture:last-child{border:none}
.udm-lecture:hover{background:#f8fafc}
.udm-lecture-icon{color:#6a6f73;margin-right:8px;font-size:11px}
.udm-lecture-preview{font-size:11px;color:#6366f1;font-weight:600;text-decoration:underline;cursor:pointer}
.udm-lecture-dur{color:#6a6f73;font-size:12px}

.udm-req-list{padding:20px 24px}
.udm-req-list li{font-size:13px;color:#1c1d1f;margin-bottom:6px;padding-left:8px}

.udm-instructor{display:flex;gap:16px;padding:20px 24px;align-items:flex-start}
.udm-inst-avatar{width:64px;height:64px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:24px;flex-shrink:0}
.udm-inst-name{font-size:16px;font-weight:700;color:#6366f1;margin-bottom:4px}
.udm-inst-bio{font-size:13px;color:#6a6f73;line-height:1.6}

.udm-sidebar{position:sticky;top:20px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;overflow:hidden;box-shadow:0 4px 16px rgba(0,0,0,.08)}
.udm-price{font-size:28px;font-weight:800;color:#1c1d1f;padding:20px 24px 0}
.udm-price-sub{font-size:13px;color:#6a6f73;padding:0 24px 16px}
.udm-enroll-btn{display:block;width:calc(100% - 48px);margin:0 24px 12px;padding:14px;border:none;border-radius:6px;font-size:14px;font-weight:700;cursor:pointer;text-align:center;text-decoration:none}
.udm-btn-primary{background:#6366f1;color:#fff}
.udm-btn-primary:hover{background:#4f46e5;color:#fff;text-decoration:none}
.udm-sidebar-info{padding:16px 24px;border-top:1px solid #e2e8f0;font-size:12px;color:#6a6f73}
.udm-sidebar-info div{margin-bottom:8px;display:flex;align-items:center;gap:8px}
.udm-sidebar-info i{width:16px;text-align:center;color:#1c1d1f}
</style>

<div class="center-management-responsive">
<div class="udm-hero">
<div class="udm-hero-inner">
    <div class="udm-breadcrumb"><a href="/admincp/center/khoa-hoc">Khóa học</a> › {{ $course->ten }}</div>
    <h1 class="udm-title">{{ $course->ten }}</h1>
    <p class="udm-subtitle">{{ $course->mo_ta ?? '' }}</p>
    <div class="udm-meta">
        @if($course->rating ?? 0)
        <span><span class="udm-rating">{{ number_format($course->rating, 1) }}</span>
        <span class="udm-stars">@for($i=1;$i<=5;$i++){{ $i <= round($course->rating) ? '★' : '☆' }}@endfor</span></span>
        @endif
        @if($course->enrolled_count ?? 0)<span>👥 {{ number_format($course->enrolled_count) }} học viên</span>@endif
        @if($course->instructor_name ?? '')<span>📚 {{ $course->instructor_name }}</span>@endif
        <span class="udm-badge udm-badge-level">{{ ['beginner'=>'Cơ bản','intermediate'=>'Trung cấp','advanced'=>'Nâng cao','all'=>'Tất cả'][$course->level ?? 'all'] }}</span>
        @if($course->language ?? '')<span>🌐 {{ $course->language }}</span>@endif
    </div>
</div>
</div>

<div class="udm-content-layout" style="display:flex;gap:24px;padding:24px 40px;max-width:1200px">

<div class="udm-main" style="flex:1;min-width:0">

    @if(!empty($whatLearn))
    <div class="udm-section">
        <div style="padding:20px 24px 4px"><h2 class="udm-section-title">Bạn sẽ học được gì</h2></div>
        <div class="udm-learn-grid">
            @foreach($whatLearn as $item)
            <div class="udm-learn-item">{{ $item }}</div>
            @endforeach
        </div>
    </div>
    @endif

    <div class="udm-section">
        <div style="padding:20px 24px 12px">
            <h2 class="udm-section-title">Nội dung khóa học</h2>
            <p class="udm-section-sub">{{ count($sections) }} phần · {{ $totalLectures }} bài giảng · {{ $totalDuration }} phút</p>
        </div>
        <div class="udm-accordion">
            @foreach($sections as $s)
            <div>
                <div class="udm-acc-header" onclick="this.nextElementSibling.classList.toggle('open')">
                    <span><i class="fa fa-chevron-right" style="font-size:10px;margin-right:8px"></i>{{ $s->ten }}</span>
                    <span class="udm-acc-meta">{{ count($s->lectures ?? []) }} bài · @php $totalSec = collect($s->lectures ?? [])->sum('duration_seconds'); @endphp{{ floor($totalSec/60) }}:{{ str_pad($totalSec%60,2,'0',STR_PAD_LEFT) }}</span>
                </div>
                <div class="udm-acc-body{{ $loop->first ? ' open' : '' }}">
                    @foreach($s->lectures ?? [] as $lec)
                    <div class="udm-lecture">
                        <span>
                            <span class="udm-lecture-icon">
                                @if($lec->loai == 'video')<i class="fa fa-play-circle"></i>
                                @elseif($lec->loai == 'article')<i class="fa fa-file-text-o"></i>
                                @elseif($lec->loai == 'quiz')<i class="fa fa-question-circle"></i>
                                @elseif($lec->loai == 'assignment')<i class="fa fa-pencil-square-o"></i>
                                @else<i class="fa fa-download"></i>@endif
                            </span>
                            {{ $lec->ten }}
                            @if($lec->is_preview) <span class="udm-lecture-preview">Xem trước</span> @endif
                        </span>
                        <span class="udm-lecture-dur">{{ $lec->duration_seconds ? floor($lec->duration_seconds/60).':'.str_pad($lec->duration_seconds%60,2,'0',STR_PAD_LEFT) : '' }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>

    @if(!empty($requirements))
    <div class="udm-section">
        <div style="padding:20px 24px 4px"><h2 class="udm-section-title">Yêu cầu</h2></div>
        <ul class="udm-req-list">@foreach($requirements as $r)<li>{{ $r }}</li>@endforeach</ul>
    </div>
    @endif

    @if($course->mo_ta)
    <div class="udm-section" style="padding:20px 24px">
        <h2 class="udm-section-title" style="margin-bottom:12px">Mô tả</h2>
        <div style="font-size:14px;color:#1c1d1f;line-height:1.7">{!! nl2br(e($course->mo_ta)) !!}</div>
    </div>
    @endif

    @if(!empty($targetAudience))
    <div class="udm-section">
        <div style="padding:20px 24px 4px"><h2 class="udm-section-title">Khóa học này dành cho ai</h2></div>
        <ul class="udm-req-list">@foreach($targetAudience as $t)<li>{{ $t }}</li>@endforeach</ul>
    </div>
    @endif

    @if($course->instructor_name ?? '')
    <div class="udm-section">
        <div style="padding:20px 24px 4px"><h2 class="udm-section-title">Giảng viên</h2></div>
        <div class="udm-instructor">
            <div class="udm-inst-avatar">{{ mb_strtoupper(mb_substr($course->instructor_name, 0, 1, 'UTF-8')) }}</div>
            <div>
                <div class="udm-inst-name">{{ $course->instructor_name }}</div>
                <div class="udm-inst-bio">{{ $course->instructor_bio ?? '' }}</div>
            </div>
        </div>
    </div>
    @endif
</div>

<div class="udm-sidebar-column" style="width:340px;flex-shrink:0">
<div class="udm-sidebar">
    @if($course->thumbnail ?? false)
    <img src="{{ $course->thumbnail }}" alt="{{ $course->ten }}" style="width:100%;height:auto;display:block">
    @else
    <div style="width:100%;height:180px;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.3);font-size:48px"><i class="fa fa-play-circle"></i></div>
    @endif

    @if($course->hoc_phi > 0)
    <div class="udm-price">{{ number_format($course->hoc_phi) }}đ</div>
    @else
    <div class="udm-price" style="color:#10b981">Miễn phí</div>
    @endif
    <div class="udm-price-sub">{{ $course->trang_thai == 'dang_dien_ra' ? '🟢 Đang diễn ra' : ($course->trang_thai == 'sap_mo' ? '🔵 Sắp mở' : '🔴 Đã kết thúc') }}</div>

    <a href="#" class="udm-enroll-btn udm-btn-primary"><i class="fa fa-graduation-cap"></i> Đăng ký ngay</a>

    <div class="udm-sidebar-info">
        <div><i class="fa fa-clock-o"></i> {{ $totalDuration }} phút nội dung</div>
        <div><i class="fa fa-film"></i> {{ $totalLectures }} bài giảng</div>
        <div><i class="fa fa-folder-o"></i> {{ count($sections) }} phần</div>
        @if($course->ngay_bat_dau)<div><i class="fa fa-calendar"></i> Bắt đầu: {{ \Carbon\Carbon::parse($course->ngay_bat_dau)->format('d/m/Y') }}</div>@endif
        @if($course->ngay_ket_thuc)<div><i class="fa fa-calendar-check-o"></i> Kết thúc: {{ \Carbon\Carbon::parse($course->ngay_ket_thuc)->format('d/m/Y') }}</div>@endif
        <div><i class="fa fa-globe"></i> {{ $course->language ?? 'Tiếng Việt' }}</div>
        <div><i class="fa fa-certificate"></i> Chứng chỉ hoàn thành</div>
    </div>
</div>
</div>

</div>
</div>
@stop
