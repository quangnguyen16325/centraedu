@extends("trungtam.center_sv_master")
@section("page_title", "Lớp học của tôi")

@section("styles")
<link rel="stylesheet" href="/css/center-searchable-select.css">
<link rel="stylesheet" href="/css/center-form-select.css">
<link rel="stylesheet" href="/css/student-classes.css">
@endsection

@section("content")
@php
    $activeClassCount = $activeCount ?? $classes->count();
    $classHeaderDescription = 'Bạn đang tham gia ' . $activeClassCount . ' lớp học đang diễn ra';

    if (!empty($endedCount)) {
        $classHeaderDescription .= ' · ' . $endedCount . ' lớp đã kết thúc';
    }
@endphp
<div class="lh-container">
    <x-center.page-header
        title="Lớp học của tôi"
        :description="$classHeaderDescription"
        icon="fa-graduation-cap"
    >
        @if(isset($courses) && $courses->isNotEmpty())
            <x-slot:actions>
                <button type="button" id="btnToggleOverview" class="center-page-header-btn" data-count="{{ $courses->count() }}" onclick="toggleCourseOverview()">
                    <i class="fa fa-book"></i>
                    <span class="lh-toggle-text">Xem tổng quan khóa học ({{ $courses->count() }})</span>
                    <i class="fa fa-chevron-down lh-toggle-icon" id="iconToggleOverview"></i>
                </button>
            </x-slot:actions>
        @endif
    </x-center.page-header>

    @if(isset($courses) && $courses->isNotEmpty())
    <div id="courseOverviewSection" class="lh-course-overview-section" style="display: none;">
        <div class="lh-overview-header-bar">
            <div class="lh-overview-heading">
                <i class="fa fa-th-large"></i>
                <span>Tổng quan các khóa học đã đăng ký ({{ $courses->count() }})</span>
            </div>
            <div class="lh-overview-note">
                <i class="fa fa-mouse-pointer"></i> Nhấn vào thẻ khóa học để lọc các lớp học tương ứng bên dưới
            </div>
        </div>

        @php
        $gradients = [
            ['from'=>'#4f46e5','to'=>'#818cf8','emoji'=>'📘'],
            ['from'=>'#10b981','to'=>'#34d399','emoji'=>'🎓'],
            ['from'=>'#f59e0b','to'=>'#fbbf24','emoji'=>'📗'],
            ['from'=>'#ec4899','to'=>'#f472b6','emoji'=>'📙'],
            ['from'=>'#06b6d4','to'=>'#22d3ee','emoji'=>'📕'],
            ['from'=>'#8b5cf6','to'=>'#a78bfa','emoji'=>'📓'],
        ];
        @endphp

        <div class="mykh-grid">
            @foreach($courses as $i => $kh)
            @php
                $g = $gradients[$i % count($gradients)];
                $emoji = $kh->thumbnail ? '' : $g['emoji'];

                $enrolledClasses = $kh->enrolled_classes ?? collect();
                $enrolledCount = $enrolledClasses->count();
                $hasEnrolledClass = $enrolledCount > 0;
                $isCourseEnded = in_array($kh->trang_thai ?? '', ['da_ket_thuc', 'completed'], true);

                $cardUrl = $hvBase . '/lop-hoc?course=' . urlencode($kh->ten);
                $btnLabel = $enrolledCount > 1 ? ('Xem lớp học (' . $enrolledCount . ')') : 'Xem lớp học';

                $statusLabel = $isCourseEnded
                    ? 'Đã kết thúc'
                    : (!$hasEnrolledClass
                        ? (!empty($kh->has_pending_assignment) ? 'Chờ xếp lớp' : 'Chưa xếp lớp')
                        : match($kh->trang_thai ?? '') {
                            'dang_dien_ra','active' => 'Đang học',
                            'sap_mo' => 'Sắp mở',
                            default => 'Đang học'
                        });
                $statusClass = $isCourseEnded
                    ? 'is-ended'
                    : (!$hasEnrolledClass
                        ? (!empty($kh->has_pending_assignment) ? 'is-pending' : 'is-unassigned')
                        : '');
                $statusColor = match($kh->trang_thai ?? '') {
                    'sap_mo' => '#f59e0b',
                    default => '#4f46e5'
                };

                $blendedClasses = $enrolledClasses->filter(fn($c) => ($c->total_sessions ?? 0) > 0);
                $vodClasses     = $enrolledClasses->filter(fn($c) => ($c->total_sessions ?? 0) == 0);
                $has11  = $blendedClasses->where('so_luong_toi_da', 1)->count();
                $hasGrp = $blendedClasses->where('so_luong_toi_da', '>', 1)->count();
            @endphp

            @if($enrolledCount >= 1)
            <div class="mykh-card" onclick="window.location.href='{{ $cardUrl }}'" title="Nhấn để xem các lớp thuộc khóa: {{ $kh->ten }}">
            @else
            <div class="mykh-card" style="cursor:default">
            @endif
                {{-- Thumbnail / Color gradient block --}}
                <div class="mykh-card-thumb" style="background:linear-gradient(135deg,{{ $g['from'] }},{{ $g['to'] }})">
                    @if($kh->thumbnail)
                        <img src="{{ $kh->thumbnail }}" alt="{{ $kh->ten }}"
                             style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0">
                    @else
                        <div class="emoji-wrapper">{{ $g['emoji'] }}</div>
                    @endif

                    {{-- Status badge --}}
                    <span class="mykh-course-status {{ $statusClass }}" @if('' === $statusClass) style="background:{{ $statusColor }}" @endif>
                        {{ $statusLabel }}
                    </span>
                </div>

                {{-- Body --}}
                <div class="mykh-card-body">
                    <div class="mykh-card-title">{{ $kh->ten }}</div>

                    {{-- Blended / VOD Chips --}}
                    <div>
                        @if(!empty($kh->has_pending_assignment))
                            <span class="ct-chip ct-pending-assignment"><i class="fa fa-clock-o"></i> Chờ xếp lịch/lớp</span>
                        @endif
                        @if(!$hasEnrolledClass && empty($kh->has_pending_assignment) && !$isCourseEnded)
                            <span class="ct-chip ct-unassigned"><i class="fa fa-info-circle"></i> Chưa được xếp lớp</span>
                        @endif
                        @if($vodClasses->isNotEmpty())
                            <span class="ct-chip ct-vod"><i class="fa fa-video-camera"></i> Tự học</span>
                        @endif
                        @if($has11)
                            <span class="ct-chip ct-11"><i class="fa fa-user"></i> 1:1</span>
                        @endif
                        @if($hasGrp)
                            <span class="ct-chip ct-group"><i class="fa fa-users"></i> Nhóm</span>
                        @endif
                    </div>

                    @if($kh->mo_ta)
                        <div class="mykh-card-desc">{{ $kh->mo_ta }}</div>
                    @endif

                    {{-- Programs --}}
                    @if(!empty($kh->programs) && $kh->programs->isNotEmpty())
                        <div class="mykh-card-tags">
                            @foreach($kh->programs->take(2) as $prog)
                                <span class="mykh-tag mykh-tag-link" title="Xem chi tiết chương trình" onclick="event.preventDefault(); event.stopPropagation(); window.location.href='{{ url('/center/chuong-trinh/' . $prog->id) }}';"><i class="fa fa-sitemap"></i> {{ \Illuminate\Support\Str::limit($prog->ten, 20) }}</span>
                            @endforeach
                            @if($kh->programs->count() > 2)
                                <span class="mykh-tag" style="background:#f1f5f9;color:#64748b">+{{ $kh->programs->count() - 2 }}</span>
                            @endif
                        </div>
                    @endif

                    {{-- Progress bar --}}
                    @if($hasEnrolledClass)
                        <div class="mykh-progress-row">
                            <span><i class="fa fa-tasks"></i> Tiến độ học</span>
                            <span style="color:{{ $g['from'] }}">{{ $kh->done_lessons }}/{{ $kh->total_lessons }} bài ({{ $kh->progress }}%)</span>
                        </div>
                        <div class="mykh-pbar">
                            <div class="mykh-pfill" style="width:{{ $kh->progress }}%;background:linear-gradient(90deg,{{ $g['from'] }},{{ $g['to'] }})"></div>
                        </div>
                    @else
                        <div class="mykh-no-progress">
                            <i class="fa fa-info-circle"></i>
                            <span>Tiến độ học sẽ hiển thị sau khi bạn được xếp vào lớp.</span>
                        </div>
                    @endif
                </div>

                {{-- Footer --}}
                <div class="mykh-card-footer">
                    <span>
                        @if($hasEnrolledClass)
                            <i class="fa fa-book"></i> {{ $kh->total_lessons }} bài
                            &nbsp;·&nbsp;
                            <i class="fa fa-video-camera"></i> {{ $kh->total_sessions ?? 0 }} buổi
                        @else
                            <i class="fa fa-users"></i> Chưa có lớp tham gia
                        @endif
                    </span>

                    @if($enrolledCount >= 1)
                        <a href="{{ $cardUrl }}" class="mykh-enter-btn" onclick="event.stopPropagation();">
                            <i class="fa fa-graduation-cap"></i> {{ $btnLabel }} <i class="fa fa-chevron-right" style="font-size:9px"></i>
                        </a>
                    @elseif(!empty($kh->has_pending_assignment))
                        <span class="mykh-enter-btn mykh-pending-btn"><i class="fa fa-clock-o"></i> Chờ xếp lịch</span>
                    @else
                        <span class="mykh-enter-btn" style="background:#94a3b8;"><i class="fa fa-info-circle"></i> Chưa xếp lớp</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @include('trungtam.hocvien.partials.my_classes_tab')

</div>
@endsection

@section("scripts")
<script src="/js/center-searchable-select.js"></script>
<script src="/js/center-form-select.js"></script>

<script>
let currentViewMode = 'grid';
let currentPage = 1;
const pageSize = 8;

function switchViewMode(mode) {
    currentViewMode = mode;
    const container = document.getElementById('lhClassContainer');
    const listBtn = document.getElementById('lhViewListBtn');
    const gridBtn = document.getElementById('lhViewGridBtn');

    if (!container) return;

    if (mode === 'grid') {
        container.classList.add('lh-grid-mode');
        if (listBtn) listBtn.classList.remove('active');
        if (gridBtn) gridBtn.classList.add('active');
        document.querySelectorAll('.lh-grid-only-progress').forEach(el => el.style.display = 'block');
    } else {
        container.classList.remove('lh-grid-mode');
        if (gridBtn) gridBtn.classList.remove('active');
        if (listBtn) listBtn.classList.add('active');
        document.querySelectorAll('.lh-grid-only-progress').forEach(el => el.style.display = 'none');
    }
}

function resetFilters() {
    const searchInput = document.querySelector('#lh-filter-form input[name="search"]');
    if (searchInput) searchInput.value = '';

    document.querySelectorAll('#lh-filter-form select').forEach(select => {
        select.value = '';

        if (select.closest('[data-center-searchable-select]')) {
            window.CenterSearchableSelect?.sync(select);
        } else if (select.closest('[data-center-form-select]')) {
            window.CenterFormSelect?.sync(select);
        }
    });

    try {
        const url = new URL(window.location.href);
        url.search = '';
        window.history.replaceState({}, '', url.toString());
    } catch (e) {}

    currentPage = 1;
    applyFilters();
}

function applyFilters() {
    const qClassName = (document.querySelector('#lh-filter-form input[name="search"]')?.value || '').toLowerCase().trim();
    const subVal     = (document.querySelector('select[name="subject"]')?.value || '').toLowerCase().trim();
    const progVal    = (document.querySelector('select[name="program"]')?.value || '').toLowerCase().trim();
    const courseVal  = (document.querySelector('select[name="course"]')?.value || '').toLowerCase().trim();
    const teacherVal = (document.querySelector('select[name="teacher"]')?.value || '').toLowerCase().trim();
    const statusVal  = document.querySelector('select[name="status"]')?.value || '';

    const cards = Array.from(document.querySelectorAll('.lh-class-card'));
    let matchedCards = [];

    cards.forEach(card => {
        const classNameData = card.getAttribute('data-classname') || '';
        const subjectData   = card.getAttribute('data-subject') || '';
        const programData   = card.getAttribute('data-program') || '';
        const courseData    = card.getAttribute('data-course') || '';
        const teacherData   = card.getAttribute('data-teacher') || '';
        const statusData    = card.getAttribute('data-status') || '';

        let match = true;

        if (qClassName && !classNameData.includes(qClassName)) match = false;
        if (subVal && !subjectData.includes(subVal)) match = false;
        if (progVal && !programData.includes(progVal)) match = false;
        if (courseVal && !courseData.includes(courseVal)) match = false;
        if (teacherVal && !teacherData.includes(teacherVal)) match = false;
        if (statusVal && statusData !== statusVal) match = false;

        if (match) {
            matchedCards.push(card);
        } else {
            card.style.display = 'none';
        }
    });

    const totalMatched = matchedCards.length;
    const badge = document.getElementById('lhCountBadge');
    if (badge) badge.textContent = totalMatched;

    const emptyState = document.getElementById('lhEmptyFilter');
    if (emptyState) {
        emptyState.style.display = totalMatched === 0 ? 'block' : 'none';
    }

    const totalPages = Math.ceil(totalMatched / pageSize) || 1;
    if (currentPage > totalPages) currentPage = 1;

    const startIdx = (currentPage - 1) * pageSize;
    const endIdx   = startIdx + pageSize;

    matchedCards.forEach((card, idx) => {
        if (idx >= startIdx && idx < endIdx) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });

    renderPagination(totalPages);
}

function renderPagination(totalPages) {
    const wrap = document.getElementById('lhPaginationWrap');
    if (!wrap) return;

    if (totalPages <= 1) {
        wrap.innerHTML = '';
        return;
    }

    let html = '';
    html += `<button type="button" class="lh-page-btn" ${currentPage === 1 ? 'disabled' : ''} onclick="changePage(${currentPage - 1})">❮</button>`;
    for (let p = 1; p <= totalPages; p++) {
        html += `<button type="button" class="lh-page-btn ${p === currentPage ? 'active' : ''}" onclick="changePage(${p})">${p}</button>`;
    }
    html += `<button type="button" class="lh-page-btn ${currentPage === totalPages ? 'disabled' : ''} onclick="changePage(${currentPage + 1})">❯</button>`;
    wrap.innerHTML = html;
}

function changePage(page) {
    currentPage = page;
    applyFilters();
}

function toggleCourseOverview() {
    const section = document.getElementById('courseOverviewSection');
    const btn = document.getElementById('btnToggleOverview');
    if (!section || !btn) return;

    const isHidden = section.style.display === 'none' || getComputedStyle(section).display === 'none';
    const totalCount = btn.getAttribute('data-count') || '';

    if (isHidden) {
        section.style.display = 'block';
        btn.classList.add('is-open');
        const textSpan = btn.querySelector('.lh-toggle-text');
        if (textSpan) textSpan.textContent = 'Ẩn tổng quan khóa học';
        try { sessionStorage.setItem('lh_course_overview_open', '1'); } catch (e) {}
    } else {
        section.style.display = 'none';
        btn.classList.remove('is-open');
        const textSpan = btn.querySelector('.lh-toggle-text');
        if (textSpan) textSpan.textContent = 'Xem tổng quan khóa học (' + totalCount + ')';
        try { sessionStorage.setItem('lh_course_overview_open', '0'); } catch (e) {}
    }
}

function filterByCourse(courseTitle) {
    if (!courseTitle) return;
    window.location.href = '{{ $hvBase }}/lop-hoc?course=' + encodeURIComponent(courseTitle);
}

document.addEventListener('DOMContentLoaded', function() {
    switchViewMode('grid');
    if (sessionStorage.getItem('lh_course_overview_open') === '1') {
        const section = document.getElementById('courseOverviewSection');
        const btn = document.getElementById('btnToggleOverview');
        if (section && btn) {
            section.style.display = 'block';
            btn.classList.add('is-open');
            const textSpan = btn.querySelector('.lh-toggle-text');
            if (textSpan) textSpan.textContent = 'Ẩn tổng quan khóa học';
        }
    }

    const searchInput = document.querySelector('#lh-filter-form input[name="search"]');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            currentPage = 1;
            applyFilters();
        });
    }

    document.querySelectorAll('#lh-filter-form select').forEach(select => {
        select.addEventListener('change', function() {
            currentPage = 1;
            applyFilters();
        });
    });

    const params = new URLSearchParams(window.location.search);
    const courseParam = params.get('course');
    if (courseParam) {
        const select = document.querySelector('select[name="course"]');
        if (select) {
            select.value = courseParam;
            if (select.closest('[data-center-searchable-select]')) {
                window.CenterSearchableSelect?.sync(select);
            } else if (select.closest('[data-center-form-select]')) {
                window.CenterFormSelect?.sync(select);
            }
        }

        setTimeout(() => {
            const listEl = document.getElementById('lh-filter-form') || document.getElementById('lhClassContainer');
            if (listEl) {
                listEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }, 150);
    }

    applyFilters();
});
</script>
@endsection
