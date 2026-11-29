@extends('center.frontend_master')
@section('title', ($pageTitle ?? 'Khóa học') . ' — ' . setting('center.name', 'Centra Edu'))
@section('content')
@php
    $cp = [
        'primary' => setting('center.primary_color', '#0D1B3D'),
        'primary_dark' => setting('center.primary_dark', '#991b1b'),
    ];
    $statusLabels = [
        'active' => 'Đang diễn ra', 'dang_dien_ra' => 'Đang diễn ra',
        'draft' => 'Sắp mở', 'sap_mo' => 'Sắp mở',
        'closed' => 'Đã kết thúc', 'da_ket_thuc' => 'Đã kết thúc',
    ];
    $inCart = $cartIds ?? session('center_cart', []);
    $wishlistIds = $wishlistIds ?? [];
@endphp

{{-- ═══ HERO BANNER ═══ --}}
<section style="background:linear-gradient(135deg, {{ $cp['primary'] }}, {{ $cp['primary_dark'] }});padding:56px 24px;color:#fff;position:relative;overflow:hidden">
    <div style="position:absolute;top:-80px;right:-80px;width:300px;height:300px;border-radius:50%;background:rgba(255,255,255,.04)"></div>
    <div style="position:absolute;bottom:-60px;left:20%;width:180px;height:180px;border-radius:50%;background:rgba(255,255,255,.03)"></div>
    <div class="container-ud" style="position:relative;z-index:1">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:20px">
            <div>
                <h1 style="font-size:34px;font-weight:800;margin-bottom:8px;letter-spacing:-0.5px">{{ $pageTitle ?? 'Khóa học' }}</h1>
                <p style="opacity:.75;font-size:15px">{{ $courses->count() }} khóa học — Tìm khóa phù hợp với bạn</p>
                @if($search)
                <p style="opacity:.6;font-size:13px;margin-top:4px">Kết quả tìm kiếm cho: <strong>"{{ $search }}"</strong></p>
                @endif
            </div>
            <div style="display:flex;gap:12px;align-items:center">
                <div style="background:rgba(255,255,255,.12);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,.15);border-radius:12px;padding:14px 22px;display:flex;align-items:center;gap:10px">
                    <div style="font-size:28px;font-weight:900">{{ $courses->count() }}</div>
                    <div style="font-size:12px;opacity:.8;line-height:1.3">Khóa học<br>hiện có</div>
                </div>
                <div style="background:rgba(255,255,255,.12);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,.15);border-radius:12px;padding:14px 22px;display:flex;align-items:center;gap:10px">
                    <div style="font-size:28px;font-weight:900">{{ $courses->sum('student_count') }}</div>
                    <div style="font-size:12px;opacity:.8;line-height:1.3">Học viên<br>đang học</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══ MATCHED PROGRAMS (when searching) ═══ --}}
@if(false && $search && isset($matchedPrograms) && $matchedPrograms->isNotEmpty())
<section style="background:linear-gradient(180deg,#f0f4ff,var(--bg));padding:28px 0">
    <div class="container-ud">
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:16px">
            <i class="fa-solid fa-book-open" style="color:var(--primary);font-size:16px"></i>
            <h2 style="font-size:18px;font-weight:700">Chương trình đào tạo liên quan</h2>
            <span style="background:var(--primary);color:#fff;font-size:11px;font-weight:700;padding:3px 10px;border-radius:12px">{{ $matchedPrograms->count() }}</span>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(340px,1fr));gap:16px">
            @foreach($matchedPrograms as $mp)
            <div style="background:#fff;border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;transition:var(--transition);display:flex;flex-direction:column" onmouseover="this.style.boxShadow='var(--shadow-lg)';this.style.transform='translateY(-2px)'" onmouseout="this.style.boxShadow='none';this.style.transform=''">
                <div style="display:flex;gap:16px;padding:20px">
                    {{-- Thumbnail --}}
                    <div style="width:100px;height:80px;border-radius:var(--radius-sm);overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,{{ $cp['primary'] }}15,{{ $cp['primary'] }}30);display:flex;align-items:center;justify-content:center">
                        @if(!empty($mp->thumbnail_url))
                        <img src="{{ $mp->thumbnail_url }}" style="width:100%;height:100%;object-fit:cover">
                        @else
                        <i class="fa-solid fa-book" style="font-size:28px;color:var(--primary-light);opacity:.5"></i>
                        @endif
                    </div>
                    <div style="flex:1;min-width:0">
                        <a href="{{ $centerBase }}/chuong-trinh/{{ $mp->id }}" style="font-size:16px;font-weight:700;color:var(--text);display:block;margin-bottom:4px;line-height:1.3" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='var(--text)'">{{ $mp->ten }}</a>
                        @if($mp->mota)
                        <p style="font-size:12px;color:var(--text-muted);line-height:1.5;margin-bottom:6px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">{{ \Illuminate\Support\Str::limit(strip_tags($mp->mota), 120) }}</p>
                        @endif
                        <div style="display:flex;gap:12px;font-size:12px;color:var(--text-light)">
                            <span><i class="fa-solid fa-graduation-cap" style="color:var(--primary-light);margin-right:2px"></i> {{ $mp->course_count ?? 0 }} khóa học</span>
                            <span><i class="fa-solid fa-users" style="color:var(--primary-light);margin-right:2px"></i> {{ $mp->student_count ?? 0 }} học viên</span>
                        </div>
                    </div>
                </div>
                <div style="padding:0 20px 16px;display:flex;gap:8px;margin-top:auto">
                    <a href="{{ $centerBase }}/chuong-trinh/{{ $mp->id }}" class="btn-ghost" style="flex:1;justify-content:center;padding:9px;font-size:12px;border-radius:var(--radius-sm)">
                        <i class="fa-solid fa-eye"></i> Xem chương trình
                    </a>
                    <a href="{{ $centerBase }}/chuong-trinh/{{ $mp->id }}#tab-noi-dung" class="btn-solid" style="flex:1;justify-content:center;padding:9px;font-size:12px;border-radius:var(--radius-sm)">
                        <i class="fa-solid fa-book-open"></i> Tài liệu học
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ═══ MAIN CONTENT: SIDEBAR + GRID ═══ --}}
<section class="section-ud" style="padding-top:28px">
    <div class="container-ud" style="display:grid;grid-template-columns:260px 1fr;gap:28px">

        {{-- ═══ SIDEBAR FILTERS ═══ --}}
        <aside id="filterSidebar" style="position:sticky;top:80px;align-self:start">
            <form method="GET" id="filterForm">
                {{-- Search --}}
                <div style="margin-bottom:20px">
                    <label style="font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px;display:block">🔍 Tìm kiếm</label>
                    <div style="position:relative">
                        <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text-light);font-size:12px"></i>
                        <input type="text" name="search" value="{{ $search }}" placeholder="Tên khóa học..." data-course-filter-search
                               style="width:100%;padding:10px 12px 10px 34px;border:2px solid var(--border);border-radius:var(--radius-sm);font-size:13px;outline:none;font-family:inherit;transition:var(--transition);box-sizing:border-box"
                               onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='var(--border)'">
                    </div>
                </div>

                {{-- Course filter --}}
                <div style="margin-bottom:20px">
                    <label style="font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px;display:block">📚 Khóa học</label>
                    <select name="course_id" onchange="document.getElementById('filterForm').submit()"
                            style="width:100%;padding:10px 12px;border:2px solid var(--border);border-radius:var(--radius-sm);font-size:13px;outline:none;font-family:inherit;background:#fff;cursor:pointer;box-sizing:border-box">
                        <option value="">Tất cả khóa học</option>
                        @foreach($courseOptions ?? collect() as $courseOption)
                        <option value="{{ $courseOption->id }}" {{ ($courseId ?? null)==$courseOption->id?'selected':'' }}>{{ $courseOption->ten }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Status filter --}}
                <div style="margin-bottom:20px">
                    <label style="font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px;display:block">📋 Trạng thái</label>
                    <div style="display:flex;flex-direction:column;gap:6px">
                        @php $statusOpts = ['' => 'Tất cả', 'dang_dien_ra' => '🟢 Đang diễn ra', 'sap_mo' => '🟡 Sắp mở', 'closed' => '⚪ Đã kết thúc']; @endphp
                        @foreach($statusOpts as $val => $label)
                        <label style="display:flex;align-items:center;gap:8px;padding:8px 12px;border-radius:var(--radius-sm);cursor:pointer;font-size:13px;transition:var(--transition);background:{{ $status==$val ? 'var(--primary)' : 'transparent' }};color:{{ $status==$val ? '#fff' : 'var(--text)' }}"
                               onmouseover="if(!this.querySelector('input').checked)this.style.background='var(--bg)'" onmouseout="if(!this.querySelector('input').checked)this.style.background='transparent'">
                            <input type="radio" name="status" value="{{ $val }}" {{ $status==$val?'checked':'' }} style="display:none" onchange="document.getElementById('filterForm').submit()">
                            {{ $label }}
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- Sort --}}
                <div style="margin-bottom:20px">
                    <label style="font-size:12px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px;display:block">↕️ Sắp xếp</label>
                    <select name="sort_by" onchange="document.getElementById('filterForm').submit()"
                            style="width:100%;padding:10px 12px;border:2px solid var(--border);border-radius:var(--radius-sm);font-size:13px;outline:none;font-family:inherit;background:#fff;cursor:pointer;box-sizing:border-box">
                        @php $sortOpts = ['newest' => '🕐 Mới nhất', 'popular' => '🔥 Phổ biến nhất', 'price_asc' => '💰 Giá thấp → cao', 'price_desc' => '💰 Giá cao → thấp', 'rating' => '⭐ Rating cao nhất']; @endphp
                        @foreach($sortOpts as $val => $label)
                        <option value="{{ $val }}" {{ ($sortBy ?? 'newest')==$val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Actions --}}
                <button type="submit" class="btn-solid" style="width:100%;padding:10px;font-size:13px;border-radius:var(--radius-sm);margin-bottom:8px">
                    <i class="fa-solid fa-filter"></i> Áp dụng bộ lọc
                </button>
                @if($search || $status || ($programId ?? null) || ($courseId ?? null))
                <a href="{{ request()->url() }}" style="display:block;text-align:center;font-size:12px;color:var(--text-muted);padding:8px">
                    <i class="fa-solid fa-times"></i> Xóa bộ lọc
                </a>
                @endif
            </form>

            {{-- Promo box --}}
            <div style="margin-top:20px;background:linear-gradient(135deg,{{ $cp['primary'] }}15,{{ $cp['primary'] }}08);border:1px solid {{ $cp['primary'] }}25;border-radius:var(--radius);padding:20px;text-align:center">
                <div style="font-size:24px;margin-bottom:8px">🎓</div>
                <div style="font-size:14px;font-weight:700;margin-bottom:6px">Bạn chưa biết bắt đầu từ đâu?</div>
                <p style="font-size:12px;color:var(--text-muted);margin-bottom:12px;line-height:1.6">Liên hệ tư vấn miễn phí để chúng tôi giúp bạn chọn khóa học phù hợp nhất.</p>
                <a href="{{ $centerBase }}/dang-ky" class="btn-ud-primary" style="padding:10px 20px;font-size:12px;border-radius:var(--radius-sm);display:inline-block;background:{{ $cp['primary'] }}">Tư vấn miễn phí</a>
            </div>
        </aside>

        {{-- ═══ COURSE LIST ═══ --}}
        <div>
            @if($courses->isEmpty())
            <div style="text-align:center;padding:80px 0;color:var(--text-muted)">
                <i class="fa-solid fa-search" style="font-size:48px;display:block;margin-bottom:16px;opacity:.25"></i>
                <p style="font-size:16px;font-weight:500">Không tìm thấy khóa học phù hợp</p>
                <p style="font-size:14px;margin-top:4px">Thử thay đổi bộ lọc hoặc từ khóa tìm kiếm</p>
            </div>
            @else
            <div style="display:flex;flex-direction:column;gap:20px">
                @foreach($courses as $c)
                @php
                    $st = $c->trang_thai ?? 'closed';
                    $isActive = in_array($st, ['active', 'dang_dien_ra']);
                    $isDraft = in_array($st, ['draft', 'sap_mo']);
                    $isFree = (($c->hoc_phi ?? 0) == 0) || (($c->access_type ?? '') === 'free');
                    $alreadyInCart = in_array((int) $c->id, array_map('intval', $inCart), true);
                    $hasOwnedCourse = (bool) data_get($c->owned_action ?? [], 'has_owned', false);
                    $courseWorkspaceUrl = data_get($c->owned_action ?? [], 'workspace_url');
                    $ownedCourseStatus = data_get($c->owned_action ?? [], 'status');
                    $ownedCourseMessage = data_get($c->owned_action ?? [], 'message');
                @endphp

                <div class="animate-in" style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;transition:var(--transition)" onmouseover="this.style.boxShadow='var(--shadow-lg)';this.style.borderColor='var(--primary-light)'" onmouseout="this.style.boxShadow='none';this.style.borderColor='var(--border)'">
                    {{-- Course header --}}
                    <div style="display:flex;gap:18px;padding:20px">
                        {{-- Thumbnail --}}
                        <a href="{{ $centerBase }}/khoa-hoc/{{ $c->id }}" style="width:180px;height:110px;border-radius:var(--radius-sm);overflow:hidden;flex-shrink:0;background:linear-gradient(135deg,{{ $cp['primary'] }}10,{{ $cp['primary'] }}20);display:flex;align-items:center;justify-content:center;position:relative">
                            @if(!empty($c->thumbnail_url))
                            <img src="{{ $c->thumbnail_url }}" style="width:100%;height:100%;object-fit:cover">
                            @else
                            <i class="fa-solid fa-graduation-cap" style="font-size:32px;color:var(--primary-light);opacity:.4"></i>
                            @endif
                            {{-- Status badge --}}
                            <span style="position:absolute;top:6px;left:6px;font-size:10px;font-weight:700;padding:3px 8px;border-radius:4px;{{ $isActive ? 'background:#ecfdf5;color:#059669' : ($isDraft ? 'background:#dbeafe;color:#1e40af' : 'background:#f3f4f6;color:#6b7280') }}">{{ $isActive ? 'Đang diễn ra' : ($isDraft ? 'Sắp mở' : 'Kết thúc') }}</span>
                            @if($isFree)
                            <span style="position:absolute;top:6px;right:6px;background:linear-gradient(135deg,#059669,#10b981);color:#fff;font-size:9px;font-weight:700;padding:3px 8px;border-radius:4px">MIỄN PHÍ</span>
                            @endif
                        </a>

                        {{-- Info --}}
                        <div style="flex:1;min-width:0;display:flex;flex-direction:column">
                            <div style="display:flex;justify-content:space-between;align-items:start;gap:12px">
                                <a href="{{ $centerBase }}/khoa-hoc/{{ $c->id }}" style="font-size:17px;font-weight:700;color:var(--text);line-height:1.3;margin-bottom:4px" onmouseover="this.style.color='var(--primary)'" onmouseout="this.style.color='var(--text)'">{{ $c->ten }}</a>
                                <div style="display:flex;align-items:center;gap:8px;flex-shrink:0">
                                    <button onclick="toggleWishlist({{ $c->id }}, this)" class="wl-btn" title="Yêu thích"
                                        style="width:32px;height:32px;border-radius:8px;border:1px solid {{ in_array($c->id, $wishlistIds) ? '#ef4444' : 'var(--border)' }};background:{{ in_array($c->id, $wishlistIds) ? '#fef2f2' : '#fff' }};cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .2s;font-size:14px;color:{{ in_array($c->id, $wishlistIds) ? '#ef4444' : '#d1d5db' }}">
                                        <i class="fa{{ in_array($c->id, $wishlistIds) ? 's' : 'r' }} fa-heart"></i>
                                    </button>
                                    @if($hasOwnedCourse)
                                    <div style="font-size:13px;font-weight:800;color:#059669;white-space:nowrap;background:#ecfdf5;border:1px solid #a7f3d0;border-radius:999px;padding:5px 10px">
                                        <i class="fa-solid fa-circle-check"></i> Đã sở hữu
                                    </div>
                                    @else
                                    <div style="font-size:18px;font-weight:800;color:{{ $isFree ? '#059669' : 'var(--primary)' }};white-space:nowrap">{{ $isFree ? 'Miễn phí' : ($c->hoc_phi ? number_format($c->hoc_phi).'₫' : 'Liên hệ') }}</div>
                                    @endif
                                </div>
                            </div>

                            @if(!empty($c->program_name))
                            <div style="font-size:12px;color:var(--text-light);margin-bottom:6px"><i class="fa-solid fa-bookmark" style="margin-right:3px;color:var(--primary-light)"></i> {{ $c->program_name }}</div>
                            @endif

                            <div style="display:flex;gap:14px;flex-wrap:wrap;font-size:12px;color:var(--text-muted);margin:auto 0">
                                <span><i class="fa-solid fa-star" style="color:var(--accent)"></i> {{ $c->rating > 0 ? $c->rating : 'Mới' }}</span>
                                <span><i class="fa-regular fa-calendar" style="color:var(--primary-light)"></i> {{ !empty($c->ngay_bat_dau) ? \Carbon\Carbon::parse($c->ngay_bat_dau)->format('d/m/Y') : 'TBD' }} → {{ !empty($c->ngay_ket_thuc) ? \Carbon\Carbon::parse($c->ngay_ket_thuc)->format('d/m/Y') : 'TBD' }}</span>
                                <span><i class="fa-solid fa-cubes" style="color:var(--primary-light)"></i> {{ $c->class_count }} lớp</span>
                                <span><i class="fa-solid fa-users" style="color:var(--primary-light)"></i> {{ $c->student_count }} HV</span>
                            </div>

                            {{-- CTA buttons --}}
                            <div style="display:flex;gap:8px;margin-top:8px;align-items:center">
                                @if($hasOwnedCourse && $ownedCourseStatus === 'pending_assignment')
                                <span class="course-action-btn" style="color:#92400e;background:#fff8e6;border-color:#fde68a">
                                    <i class="fa-solid fa-clock"></i> {{ $ownedCourseMessage ?: 'Chờ xếp lớp' }}
                                </span>
                                @elseif($hasOwnedCourse)
                                <a href="{{ $courseWorkspaceUrl }}" class="course-action-btn course-action-primary" style="background:#059669;border-color:#059669">
                                    <i class="fa-solid fa-play-circle"></i> Vào học
                                </a>
                                @elseif($isFree)
                                <form method="POST" action="{{ $centerBase }}/khoa-hoc/{{ $c->id }}/dang-ky-mien-phi" style="display:inline-flex;margin:0">
                                    @csrf
                                    <button type="submit" class="course-action-btn course-action-primary" onmouseover="this.style.background='var(--primary-dark)'" onmouseout="this.style.background='var(--primary)'">
                                        <i class="fa-solid fa-gift"></i> Đăng ký miễn phí
                                    </button>
                                </form>
                                @elseif($alreadyInCart)
                                <a href="{{ $centerBase }}/gio-hang" class="course-action-btn" style="color:#059669;background:#ecfdf5;border-color:#a7f3d0">
                                    <i class="fa-solid fa-credit-card"></i> Thanh toán ở giỏ
                                </a>
                                @else
                                <form method="POST" action="{{ $centerBase }}/gio-hang/them/{{ $c->id }}" style="display:inline-flex;margin:0">
                                    @csrf
                                    <button type="submit" class="course-action-btn course-action-primary" onmouseover="this.style.background='var(--primary-dark)'" onmouseout="this.style.background='var(--primary)'">
                                        <i class="fa-solid fa-plus-circle"></i> Đăng ký học
                                    </button>
                                </form>
                                @endif
                                <a href="{{ $centerBase }}/khoa-hoc/{{ $c->id }}" class="course-action-btn course-action-secondary" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border)'">
                                    <i class="fa-solid fa-eye"></i> Xem chi tiết
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Active classes (expandable) --}}
                    @if($c->class_count > 0)
                    <div style="border-top:1px solid var(--border);padding:0;background:#f9fafb">
                        <button onclick="var el=this.nextElementSibling;el.style.display=el.style.display==='none'?'block':'none';this.querySelector('.chevron').classList.toggle('fa-chevron-down');this.querySelector('.chevron').classList.toggle('fa-chevron-up')"
                            style="width:100%;padding:10px 20px;border:none;background:none;cursor:pointer;display:flex;align-items:center;gap:6px;font-size:12px;font-weight:600;color:var(--text-muted);font-family:inherit;text-align:left">
                            <i class="fa-solid fa-chalkboard" style="color:var(--primary-light)"></i>
                            {{ $c->class_count }} lớp đang tổ chức
                            <i class="fa-solid fa-chevron-down chevron" style="margin-left:auto;font-size:10px;transition:.2s"></i>
                        </button>
                        <div style="display:none;padding:0 20px 14px">
                            @foreach($c->classes as $cl)
                            <div style="display:flex;align-items:center;gap:12px;padding:8px 12px;border-radius:var(--radius-sm);margin-bottom:4px;background:#fff;border:1px solid #e5e7eb;font-size:12px;transition:.2s" onmouseover="this.style.borderColor='var(--primary-light)'" onmouseout="this.style.borderColor='#e5e7eb'">
                                <div style="flex:1;min-width:0">
                                    <span style="font-weight:600;color:var(--text)">{{ $cl->ten_lop }}</span>
                                    @if($cl->gv_name)
                                    <span style="color:var(--text-light);margin-left:8px"><i class="fa-solid fa-user" style="color:var(--primary-light);margin-right:2px"></i>{{ $cl->gv_name }}</span>
                                    @endif
                                    @if($cl->phong)
                                    <span style="color:var(--text-light);margin-left:8px"><i class="fa-solid fa-location-dot" style="color:var(--primary-light);margin-right:2px"></i>{{ $cl->phong }}</span>
                                    @endif
                                </div>
                                <div style="display:flex;align-items:center;gap:6px;flex-shrink:0">
                                    @if($cl->lich_hoc)
                                    @php $lich = json_decode($cl->lich_hoc, true) ?: []; @endphp
                                    @foreach(array_slice($lich, 0, 2) as $l)
                                    <span class="badge badge-primary" style="font-size:10px;padding:2px 8px">{{ $l['thu'] ?? '' }} {{ $l['gio_bat_dau'] ?? '' }}</span>
                                    @endforeach
                                    @endif
                                    <span style="color:var(--text-light)"><i class="fa-solid fa-users" style="color:var(--primary-light)"></i> {{ $cl->student_count }}{{ $cl->so_luong_toi_da ? '/'.$cl->so_luong_toi_da : '' }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</section>

{{-- Flash message --}}
@if(session('flash_message'))
<div id="flashMsg" style="position:fixed;bottom:24px;right:24px;background:#059669;color:#fff;padding:14px 24px;border-radius:var(--radius);box-shadow:var(--shadow-lg);font-size:14px;font-weight:600;z-index:9999;animation:fadeIn .3s ease;display:flex;align-items:center;gap:8px">
    <i class="fa-solid fa-check-circle"></i> {{ session('flash_message') }}
</div>
<script>setTimeout(()=>document.getElementById('flashMsg').style.display='none',4000)</script>
@endif

@section('styles')
<style>
.course-action-btn {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:5px;
    min-height:32px;
    padding:0 14px;
    border:1px solid var(--border);
    border-radius:var(--radius-sm);
    font-family:inherit;
    font-size:12px;
    font-weight:600;
    line-height:1;
    white-space:nowrap;
    text-decoration:none;
    cursor:pointer;
    transition:.2s;
}

.course-action-primary {
    color:#fff;
    background:var(--primary);
    border-color:var(--primary);
}

.course-action-secondary {
    color:var(--primary);
    background:#fff;
}

@media(max-width:768px) {
    div[style*="grid-template-columns:260px 1fr"] { grid-template-columns:1fr !important; }
    div[style*="grid-template-columns:260px 1fr"] > * { min-width:0; }
    #filterSidebar { position:static !important; }
    #filterSidebar select, #filterSidebar input { min-width:0; }
    .animate-in { min-width:0; }
}
@media(max-width:480px) {
    div[style*="display:flex;gap:18px;padding:20px"] { flex-direction:column; }
    div[style*="display:flex;gap:18px;padding:20px"] > a[style*="width:180px;height:110px"] { width:100% !important; height:180px !important; }
}
@media(max-width:640px) {
    div[style*="grid-template-columns:repeat(auto-fill"] { grid-template-columns:1fr !important; }
}
</style>
<script>
function showWishlistToast(message){
    let toast = document.getElementById('wishlistToast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'wishlistToast';
        toast.style.cssText = 'position:fixed;right:24px;bottom:24px;z-index:99999;background:#059669;color:#fff;padding:12px 18px;border-radius:10px;box-shadow:0 14px 30px rgba(0,0,0,.18);font-size:13px;font-weight:700;display:flex;align-items:center;gap:8px;opacity:0;transform:translateY(10px);transition:all .2s ease';
        document.body.appendChild(toast);
    }

    toast.innerHTML = '<i class="fa-solid fa-circle-check"></i> ' + message;
    toast.style.opacity = '1';
    toast.style.transform = 'translateY(0)';
    clearTimeout(window.wishlistToastTimer);
    window.wishlistToastTimer = setTimeout(function(){
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(10px)';
    }, 3000);
}

function toggleWishlist(id, btn){
    fetch('{{ $centerBase }}/wishlist/toggle', {
        method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'},
        body:JSON.stringify({khoa_hoc_id: id})
    }).then(r=>r.json()).then(d=>{
        if(!d.ok){ alert(d.msg || 'Vui lòng đăng nhập'); return; }
        const added = d.action === 'added';
        btn.style.borderColor = added ? '#ef4444' : 'var(--border)';
        btn.style.background = added ? '#fef2f2' : '#fff';
        btn.style.color = added ? '#ef4444' : '#d1d5db';
        btn.querySelector('i').className = (added ? 'fas' : 'far') + ' fa-heart';
        if (added) {
            showWishlistToast('Khóa học đã thêm vào danh sách yêu thích');
        }
    }).catch(()=> alert('Lỗi kết nối'));
}
document.querySelectorAll('[data-course-filter-search]').forEach(function(input) {
    let timer = null;
    input.addEventListener('input', function() {
        clearTimeout(timer);
        timer = setTimeout(function() {
            document.getElementById('filterForm')?.submit();
        }, 500);
    });
});
</script>
@endsection
@stop
