@extends('center.frontend_master')
@section('title', 'Chương trình đào tạo — ' . setting('center.name', 'Centra Edu'))
@section('content')
@php
    $cp = [
        'primary' => setting('center.primary_color', '#0D1B3D'),
        'primary_dark' => setting('center.primary_dark', '#C43730'),
    ];
@endphp

{{-- ═══ PAGE HEADER ═══ --}}
<section style="background:linear-gradient(135deg, {{ $cp['primary'] }}ee, {{ $cp['primary_dark'] }});padding:44px 24px;color:#fff;position:relative;overflow:hidden">
    <div style="position:absolute;top:-60px;right:-60px;width:200px;height:200px;border-radius:50%;background:rgba(255,255,255,.05)"></div>
    <div style="position:absolute;bottom:-40px;left:20%;width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,.03)"></div>
    <div class="container-ud" style="position:relative;z-index:1">
        <h1 style="font-size:30px;font-weight:800;margin-bottom:6px;letter-spacing:-0.5px">📚 Chương trình đào tạo</h1>
        <p style="opacity:.8;font-size:15px">Khám phá {{ $programs->total() }} chương trình chất lượng cao</p>
    </div>
</section>

{{-- ═══ FILTER ═══ --}}
<section style="background:#fff;border-bottom:1px solid var(--border);padding:20px 0">
    <div class="container-ud">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap">
            <div style="flex:1;min-width:240px;position:relative">
                <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-light);font-size:13px"></i>
                <input type="text" name="search" value="{{ $search }}" placeholder="Tìm chương trình..."
                       style="width:100%;padding:10px 14px 10px 38px;border:2px solid var(--border);border-radius:var(--radius-sm);font-size:14px;outline:none;font-family:inherit;transition:var(--transition)"
                       onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='var(--border)'" />
            </div>
            <button type="submit" class="btn-solid"><i class="fa-solid fa-search"></i> Tìm</button>
            @if($search)<a href="{{ $centerBase }}/chuong-trinh" style="padding:10px 16px;color:var(--text-muted);font-size:13px;align-self:center">✕ Xóa bộ lọc</a>@endif
        </form>
    </div>
</section>

{{-- ═══ PROGRAM GRID ═══ --}}
<section class="section-ud">
    <div class="container-ud">
        @if($programs->isEmpty())
        <div style="text-align:center;padding:80px 0;color:var(--text-muted)">
            <i class="fa-solid fa-search" style="font-size:48px;display:block;margin-bottom:16px;opacity:.25"></i>
            <p style="font-size:16px;font-weight:500">Không tìm thấy chương trình phù hợp</p>
        </div>
        @else
        <div class="grid-3">
            @foreach($programs as $p)
            <a href="{{ $centerBase }}/chuong-trinh/{{ $p->id }}" class="course-card animate-in">
                <div class="course-card-img">
                    @if(!empty($p->thumbnail))
                        <img src="{{ $p->thumbnail }}" alt="{{ $p->ten }}">
                    @else
                        <img src="{{ config('site_assets.public_images_default2') }}" alt="{{ $p->ten }}">
                    @endif
                </div>
                <div class="course-card-body">
                    <div class="course-card-title">{{ $p->ten }}</div>
                    <div class="course-card-instructor">{{ $p->course_count }} khóa học · {{ $p->student_count }} học viên</div>

                    @if($p->rating > 0)
                    <div class="course-card-rating">
                        <span class="score">{{ $p->rating }}</span>
                        <span class="stars">
                            @for($i=1;$i<=5;$i++)
                            <i class="fa-{{ $i <= round($p->rating) ? 'solid' : 'regular' }} fa-star"></i>
                            @endfor
                        </span>
                    </div>
                    @endif

                    {{-- Description --}}
                    <p style="font-size:13px;color:var(--text-muted);line-height:1.5;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;margin-bottom:10px">{{ $p->mota ?: 'Chương trình đào tạo chuyên nghiệp, thiết kế cho người đi làm.' }}</p>

                    <div style="font-size:13px;font-weight:600;color:var(--primary)">Xem chi tiết <i class="fa-solid fa-arrow-right" style="font-size:11px"></i></div>
                </div>
            </a>
            @endforeach
        </div>

        @include('center.partials.center_pagination', [
            'paginator' => $programs,
            'itemLabel' => 'chương trình',
        ])
        @endif
    </div>
</section>
@stop
