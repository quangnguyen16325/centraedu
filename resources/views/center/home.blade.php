@extends('center.frontend_master')
@section('title', setting('center.name', 'Centra Edu') . ' — ' . setting('center.tagline', 'Nền tảng đào tạo thông minh & Tiếng Nhật ứng dụng'))
@section('content')

<section style="background:linear-gradient(135deg, {{ $themeColors['primary'] }} 0%, {{ $themeColors['primary_dark'] }} 100%);position:relative;overflow:hidden;min-height:420px;display:flex;align-items:center">
    <div style="position:absolute;inset:0;opacity:.07;background-image:radial-gradient(circle at 25% 25%,#fff 1px,transparent 1px),radial-gradient(circle at 75% 75%,#fff 1px,transparent 1px);background-size:50px 50px"></div>
    <div style="position:absolute;top:-120px;right:-60px;width:450px;height:450px;border-radius:50%;background:rgba(255,255,255,.04)"></div>
    <div style="position:absolute;bottom:-80px;left:-40px;width:300px;height:300px;border-radius:50%;background:rgba(255,255,255,.03)"></div>
    <div style="position:absolute;top:40%;right:15%;width:150px;height:150px;border-radius:50%;background:rgba(255,255,255,.02)"></div>

    <div class="container-ud" style="position:relative;z-index:1;padding:72px 24px">
        <div>
            <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.12);backdrop-filter:blur(10px);padding:8px 18px;border-radius:999px;margin-bottom:24px;font-size:13px;color:rgba(255,255,255,.9);border:1px solid rgba(255,255,255,.15)">
                <span style="width:8px;height:8px;border-radius:50%;background:#4ADE80;display:inline-block;animation:pulse 2s infinite"></span>
                {{ $homepage['banner']['badge_text'] }}
            </div>

            <h1 style="font-size:46px;font-weight:900;color:#fff;line-height:1.1;margin-bottom:20px;letter-spacing:-1px">{{ $homepage['banner']['title'] }}</h1>
            <p style="font-size:17px;color:rgba(255,255,255,.75);line-height:1.8;margin-bottom:32px;max-width:520px">{{ $homepage['banner']['description'] }}</p>

            <form action="{{ $centerBase }}/khoa-hoc" method="GET" style="display:flex;max-width:480px;margin-bottom:20px">
                <input type="text" name="search" placeholder="{{ $homepage['banner']['search_placeholder'] }}" data-course-search style="flex:1;padding:16px 20px;border:none;border-radius:12px 0 0 12px;font-size:15px;outline:none;font-family:inherit;background:#fff">
                <button type="submit" style="padding:16px 24px;background:{{ $themeColors['accent'] }};border:none;border-radius:0 12px 12px 0;color:#fff;font-size:16px;cursor:pointer;transition:.2s"><i class="fa-solid fa-search"></i></button>
            </form>

            <div style="display:flex;gap:14px;flex-wrap:wrap">
                <a href="{{ $centerBase }}/khoa-hoc" class="btn-ud-primary" style="padding:14px 28px;font-size:15px;border-radius:var(--radius);box-shadow:0 4px 14px rgba(0,0,0,.25);background:{{ $themeColors['accent'] }}">
                    {{ $homepage['banner']['primary_cta'] }} <i class="fa-solid fa-arrow-right" style="margin-left:6px"></i>
                </a>
                @if(!$isLeadLoggedIn)
                <a href="{{ $centerBase }}/dang-ky" style="padding:14px 28px;font-size:15px;border-radius:var(--radius);border:2px solid rgba(255,255,255,.35);color:#fff;font-weight:600;transition:var(--transition);backdrop-filter:blur(4px)">
                    {{ $homepage['banner']['secondary_cta'] }}
                </a>
                @endif
            </div>
        </div>
    </div>
</section>

<section style="background:#fff;border-bottom:1px solid var(--border);padding:0;position:relative;z-index:10">
    <div class="container-ud">
        <div style="display:flex;justify-content:center;margin-top:-30px">
            <div style="display:flex;gap:0;background:#fff;border-radius:16px;box-shadow:0 8px 30px rgba(0,0,0,.1);overflow:hidden;border:1px solid var(--border)">
                @foreach($statItems as $statIndex => $statItem)
                <div style="text-align:center;padding:28px 40px;{{ $statIndex > 0 ? 'border-left:1px solid var(--border);' : '' }}">
                    <div style="font-size:30px;font-weight:900;color:{{ $statItem['color'] }};line-height:1">{{ number_format($statItem['value']) }}</div>
                    <div style="font-size:12px;color:var(--text-muted);margin-top:6px;font-weight:500"><i class="fa-solid {{ $statItem['icon'] }}" style="margin-right:4px;color:{{ $statItem['color'] }};opacity:.6"></i>{{ $statItem['label'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="section-ud" style="padding-top:56px">
    <div class="container-ud">
        <div class="section-header" style="margin-bottom:28px">
            <div>
                <h2 style="font-size:26px;font-weight:800;letter-spacing:-0.5px">{{ $freeCoursesTitle }}</h2>
                <p style="font-size:14px;color:var(--text-muted);margin-top:4px">{{ $freeCoursesSubtitle }}</p>
            </div>
            <a href="{{ $centerBase }}/khoa-hoc-mien-phi" style="font-weight:600;color:var(--primary);font-size:14px">{{ $homepage['courses']['view_all_label'] }} <i class="fa-solid fa-arrow-right" style="font-size:11px"></i></a>
        </div>
        <div class="grid-4">
            @foreach($freeCourses as $freeCourse)
            <a href="{{ $centerBase }}/khoa-hoc/{{ $freeCourse->id }}" class="course-card animate-in" style="position:relative">
                <span class="course-card-badge badge-free" style="position:absolute;top:8px;left:8px;z-index:2">{{ $freeBadgeLabel }}</span>
                <div class="course-card-img">
                    @if(!empty($freeCourse->thumbnail_url))
                        <img src="{{ $freeCourse->thumbnail_url }}" style="width:100%;height:100%;object-fit:cover" alt="{{ $freeCourse->ten }}">
                    @else
                        <i class="fa-solid fa-graduation-cap"></i>
                    @endif
                </div>
                <div class="course-card-body">
                    <div class="course-card-title">{{ $freeCourse->ten }}</div>
                    @if(!empty($freeCourse->program_name))
                        <div class="course-card-instructor">{{ $freeCourse->program_name }}</div>
                    @endif
                    <div class="course-card-price" style="color:#059669;font-size:14px;margin-top:8px">{{ $freePriceLabel }} <i class="fa-solid fa-arrow-right" style="font-size:11px;margin-left:4px"></i></div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

<section style="background:linear-gradient(180deg,rgba(13,27,61,.05) 0%,#fff 100%);padding:64px 0">
    <div class="container-ud">
        <div style="text-align:center;margin-bottom:48px">
            <h2 style="font-size:28px;font-weight:800;letter-spacing:-0.5px;margin-bottom:8px">{{ $whyUsTitle }}</h2>
            <p style="font-size:15px;color:var(--text-muted)">{{ $whyUsSubtitle }}</p>
        </div>
        <div class="grid-3" style="gap:28px">
            @foreach($featureItems as $featureItem)
            <div style="background:#fff;border:1px solid var(--border);border-radius:var(--radius-lg);padding:36px 28px;text-align:center;transition:var(--transition);position:relative;overflow:hidden">
                <div style="width:72px;height:72px;border-radius:20px;background:{{ $featureItem['color'] }}12;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
                    <i class="fa-solid {{ $featureItem['icon'] }}" style="font-size:28px;color:{{ $featureItem['color'] }}"></i>
                </div>
                <h3 style="font-size:18px;font-weight:700;margin-bottom:10px">{{ $featureItem['title'] }}</h3>
                <p style="font-size:14px;color:var(--text-muted);line-height:1.7">{{ $featureItem['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section style="background:#fff;padding:64px 0">
    <div class="container-ud">
        <div class="section-header" style="margin-bottom:28px">
            <div>
                <h2 style="font-size:26px;font-weight:800;letter-spacing:-0.5px">{{ $homepage['courses']['title'] }}</h2>
                <p style="font-size:14px;color:var(--text-muted);margin-top:4px">{{ $homepage['courses']['subtitle'] }}</p>
            </div>
            <a href="{{ $centerBase }}/khoa-hoc" style="font-weight:600;color:var(--primary);font-size:14px">{{ $homepage['courses']['view_all_label'] }} <i class="fa-solid fa-arrow-right" style="font-size:11px"></i></a>
        </div>
        <div class="grid-4">
            @foreach($activeCourses as $activeCourse)
            <a href="{{ $centerBase }}/khoa-hoc/{{ $activeCourse->id }}" class="course-card animate-in" style="position:relative">
                @if($activeCourse->is_free)
                    <span class="course-card-badge badge-free" style="position:absolute;top:8px;left:8px;z-index:2">{{ $freeBadgeLabel }}</span>
                @endif
                <div class="course-card-img">
                    @if(!empty($activeCourse->thumbnail_url))
                        <img src="{{ $activeCourse->thumbnail_url }}" style="width:100%;height:100%;object-fit:cover" alt="{{ $activeCourse->ten }}">
                    @else
                        <i class="fa-solid fa-graduation-cap"></i>
                    @endif
                </div>
                <div class="course-card-body">
                    <div class="course-card-title">{{ $activeCourse->ten }}</div>
                    @if(!empty($activeCourse->program_name))
                        <div class="course-card-instructor">{{ $activeCourse->program_name }}</div>
                    @endif
                    <div style="display:flex;align-items:center;gap:8px;margin:6px 0;font-size:12px;color:var(--text-light)">
                        <span><i class="fa-regular fa-calendar"></i> {{ $activeCourse->start_date_label }}</span>
                        <span>·</span>
                        <span><i class="fa-solid fa-users"></i> {{ $activeCourse->student_count ?? 0 }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px">
                        <div class="course-card-price" style="{{ $activeCourse->is_free ? 'color:#059669;font-size:14px;' : '' }}margin-top:0">{{ $activeCourse->price_label }}</div>
                        <div style="color:#059669;font-size:13px;font-weight:700">{{ $registerNowLabel }} <i class="fa-solid fa-arrow-right" style="font-size:11px;margin-left:4px"></i></div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

@if($homepage['partners']['enabled'] && !empty($homepage['partners']['items']))
<style>
    .hp-partners{background:#fff;padding:64px 0}
    .hp-partners-head{text-align:center;margin-bottom:36px}
    .hp-partners-head h2{font-size:26px;font-weight:800;letter-spacing:-0.5px;margin:0 0 8px;color:#111}
    .hp-partners-head p{font-size:15px;color:#111;margin:0}
    .hp-partners-list{display:flex;flex-direction:column;gap:36px;max-width:920px;margin:0 auto}
    .hp-partner-row{display:flex;align-items:center;gap:40px;width:100%}
    .hp-partner-logo{flex:0 0 320px;display:flex;align-items:center;justify-content:center}
    .hp-partner-logo img{max-width:280px;max-height:180px;width:auto;height:auto;object-fit:contain}
    .hp-partner-info{flex:1;min-width:0}
    .hp-partner-name{font-size:22px;font-weight:800;color:#111;margin:0 0 10px;line-height:1.2}
    .hp-partner-desc{font-size:14px;color:#111;line-height:1.7;margin:0 0 10px}
    .hp-partner-url{font-size:14px;color:#2563eb;text-decoration:underline;word-break:break-all}
    .hp-partner-url:hover{color:#1d4ed8}
    @media(max-width:768px){
        .hp-partners{padding:40px 0}
        .hp-partners-list{gap:28px}
        .hp-partner-row{flex-direction:column;align-items:flex-start;gap:16px}
        .hp-partner-logo{flex:none;width:100%;justify-content:flex-start}
        .hp-partner-logo img{max-width:220px;max-height:140px}
        .hp-partner-name{font-size:18px}
    }
</style>
<section class="hp-partners">
    <div class="container-ud">
        <div class="hp-partners-head">
            <h2>{{ $homepage['partners']['title'] }}</h2>
            @if(!empty($homepage['partners']['subtitle']))
                <p>{{ $homepage['partners']['subtitle'] }}</p>
            @endif
        </div>
        <div class="hp-partners-list">
            @foreach($homepage['partners']['items'] as $partnerItem)
                <article class="hp-partner-row">
                    <div class="hp-partner-logo">
                        @if(!empty($partnerItem['logo']))
                            <img src="{{ $partnerItem['logo'] }}" alt="{{ $partnerItem['name'] }}">
                        @endif
                    </div>
                    <div class="hp-partner-info">
                        <h3 class="hp-partner-name">{{ $partnerItem['name'] }}</h3>
                        @if(!empty($partnerItem['description']))
                            <p class="hp-partner-desc">{{ $partnerItem['description'] }}</p>
                        @endif
                        @if(!empty($partnerItem['url']))
                            <a class="hp-partner-url" href="{{ $partnerItem['url'] }}" target="_blank" rel="noopener noreferrer">{{ $partnerItem['url'] }}</a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@if(!$isLeadLoggedIn && $homepage['free_register']['enabled'])
<section style="padding:64px 0;background:#fff">
    <div class="container-ud">
        <div style="background:linear-gradient(135deg,{{ $themeColors['primary'] }},{{ $themeColors['primary_dark'] }});border-radius:20px;padding:56px 48px;color:#fff;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:28px;position:relative;overflow:hidden">
            <div style="position:absolute;top:-60px;right:-60px;width:250px;height:250px;border-radius:50%;background:rgba(255,255,255,.05)"></div>
            <div style="position:absolute;bottom:-40px;left:30%;width:180px;height:180px;border-radius:50%;background:rgba(255,255,255,.03)"></div>
            <div style="position:relative;z-index:1;max-width:500px">
                <h2 style="font-size:28px;font-weight:800;margin-bottom:10px;letter-spacing:-0.3px">{{ $homepage['free_register']['title'] }}</h2>
                <p style="opacity:.8;font-size:15px;line-height:1.7">{{ $homepage['free_register']['description'] }}</p>
            </div>
            <a href="{{ $centerBase }}/dang-ky" style="padding:16px 36px;background:#fff;color:{{ $themeColors['primary'] }};font-weight:700;border-radius:var(--radius);font-size:15px;transition:var(--transition);flex-shrink:0;box-shadow:0 4px 20px rgba(0,0,0,.2)">
                {{ $homepage['free_register']['button_label'] }} <i class="fa-solid fa-arrow-right" style="margin-left:8px"></i>
            </a>
        </div>
    </div>
</section>
@endif

@endsection

@section('styles')
<style>
@keyframes pulse { 0%,100% { opacity:1; } 50% { opacity:.4; } }
.section-header { display:flex; justify-content:space-between; align-items:flex-end; }
@media(max-width:768px) {
    section:first-of-type h1 { font-size:30px !important; }
    section:first-of-type p { font-size:14px !important; }
    section:first-of-type form { flex-direction:column; }
    section:first-of-type form input { border-radius:12px !important; }
    section:first-of-type form button { border-radius:12px !important; width:100%; }
    div[style*="padding:28px 40px"] { padding:18px 24px !important; }
}
@media(max-width:480px) {
    div[style*="margin-top:-30px"] > div { flex-wrap:wrap; }
    div[style*="padding:28px 40px"] { width:50%; }
}
</style>
@endsection
