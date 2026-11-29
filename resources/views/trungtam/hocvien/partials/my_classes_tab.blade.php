@php
    $colorPalettes = [
        ['#4f46e5', '#818cf8'],
        ['#10b981', '#34d399'],
        ['#f59e0b', '#fbbf24'],
        ['#8b5cf6', '#a78bfa'],
        ['#ec4899', '#f472b6'],
        ['#06b6d4', '#22d3ee']
    ];

    $subjects         = $classes->pluck('tenhocphan')->filter()->unique()->sort()->values();
    $programs         = $classes->pluck('ten_chuong_trinh')->filter()->unique()->sort()->values();
    $classCourseNames = $classes->pluck('ten_khoa_hoc')->filter()->unique()->sort()->values();
    $lecturers        = $classes->pluck('ten_gv')->map(fn($g) => trim(preg_replace('/^Đại học\s*/ui', '', $g)))->filter()->unique()->sort()->values();

    $subjectSelectOptions = $subjects->map(fn($v) => ['value' => $v, 'label' => $v, 'title' => $v, 'keywords' => $v, 'attributes' => []])->all();
    $programSelectOptions = $programs->map(fn($v) => ['value' => $v, 'label' => $v, 'title' => $v, 'keywords' => $v, 'attributes' => []])->all();
    $courseSelectOptions  = $classCourseNames->map(fn($v) => ['value' => $v, 'label' => $v, 'title' => $v, 'keywords' => $v, 'attributes' => []])->all();
    $teacherSelectOptions = $lecturers->map(fn($v) => ['value' => $v, 'label' => $v, 'title' => $v, 'keywords' => $v, 'attributes' => []])->all();

    $statusSelectOptions = [
        ['value' => 'chua_dien_ra', 'label' => 'Chưa diễn ra', 'title' => 'Chưa diễn ra', 'attributes' => []],
        ['value' => 'da_dien_ra', 'label' => 'Đang diễn ra', 'title' => 'Đang diễn ra', 'attributes' => []],
        ['value' => 'hoan_thanh', 'label' => 'Kết thúc', 'title' => 'Kết thúc', 'attributes' => []],
        ['value' => 'da_huy', 'label' => 'Đã hủy', 'title' => 'Đã hủy', 'attributes' => []],
    ];
@endphp

<style>
/* ── Kéo rộng dropdown bộ lọc ── */
@media (min-width: 768px) {
    #lh-filter-form .center-filter-content {
        gap: 12px 14px !important;
        align-items: flex-end !important;
    }

    #lh-filter-form .center-filter-fields > * {
        flex: 1 1 200px !important;
        min-width: 180px !important;
        max-width: 260px !important;
    }

    #lh-filter-form .center-filter-fields > [id*="course"],
    #lh-filter-form .center-filter-fields > [id*="program"],
    #lh-filter-form .center-filter-fields > [id*="subject"] {
        flex: 1.25 1 220px !important;
        min-width: 195px !important;
        max-width: 285px !important;
    }

    #lh-filter-form .center-filter-search-box {
        flex: 1.4 1 230px !important;
        min-width: 200px !important;
        max-width: 340px !important;
    }
}

#lh-filter-form .center-ss__button span,
#lh-filter-form .center-form-select__button span {
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
}

#lh-filter-form .center-ss__menu,
#lh-filter-form .center-form-select__menu {
    min-width: 100% !important;
    max-width: 380px !important;
}
</style>

<x-center.filter-bar
    action=""
    id="lh-filter-form"
    title="Bộ lọc nâng cao"
    :collapsible="true"
    :default-collapsed="false"
    search-name="search"
    search-label="Tìm kiếm"
    search-placeholder="Tìm kiếm theo tên lớp..."
    :search-value="request('search', '')"
    reset-url="javascript:resetFilters()"
    onsubmit="event.preventDefault(); applyFilters();"
>
    <x-slot name="fields">
        <x-center.searchable-select
            id="filter-program"
            name="program"
            label="Chương trình"
            :options="$programSelectOptions"
            selected=""
            placeholder="Chương trình"
            search-placeholder="Tìm chương trình..."
        />
        <x-center.searchable-select
            id="filter-course"
            name="course"
            label="Khóa học"
            :options="$courseSelectOptions"
            selected=""
            placeholder="Khóa học"
            search-placeholder="Tìm khóa học..."
        />
        <x-center.searchable-select
            id="filter-teacher"
            name="teacher"
            label="Giảng viên"
            :options="$teacherSelectOptions"
            selected=""
            placeholder="Giảng viên"
            search-placeholder="Tìm giảng viên..."
        />
        <x-center.form-select
            id="filter-status"
            name="status"
            label="Trạng thái"
            :options="$statusSelectOptions"
            selected=""
            placeholder="Trạng thái"
        />
    </x-slot>

    <x-slot name="actions">
        <button type="button" class="center-filter-btn-submit" onclick="applyFilters()">
            <i class="fa fa-filter"></i> Lọc
        </button>
        <button type="button" class="center-filter-btn-reset" onclick="resetFilters()">
            <i class="fa fa-refresh"></i> Đặt lại
        </button>
    </x-slot>
</x-center.filter-bar>

<div class="lh-section-bar">
    <div class="lh-section-title-wrap">
        <h3 class="lh-section-title">Danh sách lớp học</h3>
        <span class="lh-count-badge" id="lhCountBadge">{{ $classes->count() }}</span>
    </div>

</div>

@if($classes->isEmpty())
    <div class="lh-empty-state">
        <i class="fa fa-graduation-cap"></i>
        <div style="font-weight: 700; font-size: 16px; color: var(--lh-slate-700); margin-bottom: 6px;">Bạn chưa tham gia lớp học nào</div>
        <div style="font-size: 13px; color: var(--lh-slate-500);">Vui lòng đăng ký khóa học để bắt đầu tham gia lớp học.</div>
    </div>
@else
    <div class="lh-class-list lh-grid-mode" id="lhClassContainer">
        @foreach($classes as $c)
            @php
                $tenGV = $c->ten_gv ? trim(preg_replace('/^Đại học\s*/ui', '', $c->ten_gv)) : 'Chưa phân công';
                $ngayBDVal = $c->ngay_bat_dau ?? null;
                $ngayKTVal = $c->ngay_ket_thuc ?? null;

                $ngayBDView = $ngayBDVal ? \Carbon\Carbon::parse($ngayBDVal)->format('d/m/Y') : '—';
                $ngayKTView = $ngayKTVal ? \Carbon\Carbon::parse($ngayKTVal)->format('d/m/Y') : '—';

                $isCancelled = ($c->trang_thai ?? '') === 'da_huy' || ($c->trang_thai ?? '') === 'cancelled';
                $isExplicitEnded = ($c->trang_thai ?? '') === 'hoan_thanh' || ($c->trang_thai ?? '') === 'ended';
                $isNotStarted = !empty($c->ngay_bat_dau) && \Carbon\Carbon::parse($c->ngay_bat_dau)->toDateString() > \Carbon\Carbon::today()->toDateString() && !in_array($c->trang_thai ?? '', ['active', 'dang_day', 'dang_dien_ra'], true);
                $hasSession = !empty($c->next_session);
                $isResolvedEnded = !empty($c->resolved_status['is_ended']);

                if ($isCancelled) {
                    $statusCode = 'da_huy';
                } elseif ($isExplicitEnded || $isResolvedEnded) {
                    $statusCode = 'hoan_thanh';
                } elseif ($isNotStarted || ($c->resolved_status['status'] ?? '') === 'sap_mo') {
                    $statusCode = 'chua_dien_ra';
                } elseif ($hasSession || ($c->trang_thai ?? '') === 'active' || ($c->trang_thai ?? '') === 'dang_day') {
                    $statusCode = 'da_dien_ra';
                } else {
                    $statusCode = 'chua_dien_ra';
                }

                $progressPct = $c->progress ?? 0;
                $clColors = $colorPalettes[$c->id % count($colorPalettes)];
                $classInitial = strtoupper(mb_substr($c->ten_lop ?? 'L', 0, 1));
                $thumbnail = $c->thumbnail ?: ($c->program_thumbnail ?: $c->course_thumbnail);
                $thumbnailUrl = $thumbnail
                    ? (str_starts_with($thumbnail, 'http') || str_starts_with($thumbnail, '/')
                        ? $thumbnail
                        : (str_starts_with($thumbnail, 'storage/') ? asset($thumbnail) : asset('storage/' . ltrim($thumbnail, '/'))))
                    : null;
                $nextSessionLabel = !empty($c->next_session)
                    ? $c->next_session['ngay_hoc'] . ($c->next_session['gio_bat_dau'] ? ' · ' . $c->next_session['gio_bat_dau'] : '')
                    : null;
            @endphp

            <div class="lh-class-card" 
                 data-classname="{{ mb_strtolower($c->ten_lop . ' ' . ($c->ma_lop ?? '')) }}"
                 data-subject="{{ mb_strtolower($c->tenhocphan ?? '') }}"
                 data-program="{{ mb_strtolower($c->ten_chuong_trinh ?? '') }}"
                 data-course="{{ mb_strtolower($c->ten_khoa_hoc ?? '') }}"
                 data-teacher="{{ mb_strtolower($tenGV) }}"
                 data-status="{{ $statusCode }}"
                 onclick="window.location.href='{{ $hvBase }}/lop-hoc/{{ $c->id }}'">

                <div class="lh-grid-head">
                    @if($thumbnailUrl)
                        <img class="lh-program-thumbnail" src="{{ $thumbnailUrl }}" alt="{{ $c->ten_chuong_trinh ?: $c->ten_lop }}">
                    @else
                        <div class="lh-card-icon-box" style="background: linear-gradient(135deg, {{ $clColors[0] }}, {{ $clColors[1] }});">
                            {{ $classInitial }}
                        </div>
                    @endif
                    <span class="lh-card-title">{{ $c->ten_lop }}</span>
                </div>

                <div class="lh-card-icon-box lh-list-only-icon" style="background: linear-gradient(135deg, {{ $clColors[0] }}, {{ $clColors[1] }});">
                    {{ $classInitial }}
                </div>

                <div class="lh-card-content">
                    <div class="lh-card-header-row lh-list-only-header">
                        <span class="lh-card-title">{{ $c->ten_lop }}</span>
                        @if(!empty($c->tenhocphan))
                            <span class="lh-chip-subject"><i class="fa fa-bookmark-o"></i> {{ $c->tenhocphan }}</span>
                        @endif
                    </div>

                    @if(!empty($c->tenhocphan))
                        <div class="lh-grid-subject-box">
                            <span class="lh-chip-subject"><i class="fa fa-bookmark-o"></i> {{ $c->tenhocphan }}</span>
                        </div>
                    @endif

                    <div class="lh-meta-row">
                        @if(!empty($c->ten_khoa_hoc) || !empty($c->ten_chuong_trinh))
                            <div class="lh-meta-item">
                            <span class="lh-meta-course-tag" title="Chương trình">
                                    <i class="fa fa-book"></i> {{ $c->ten_chuong_trinh ?: $c->ten_khoa_hoc }}
                                </span>
                            </div>
                        @endif

                        <div class="lh-meta-item">
                            <i class="fa fa-user-circle-o"></i>
                            Giáo viên: <strong>{{ $tenGV }}</strong>
                        </div>

                        <div class="lh-meta-item">
                            <i class="fa fa-calendar"></i>
                            Thời gian: {{ $ngayBDView }} - {{ $ngayKTView }}
                        </div>
                        @if($nextSessionLabel)
                            <div class="lh-meta-item">
                                <i class="fa fa-clock-o"></i>
                                Buổi học kế tiếp: <strong>{{ $nextSessionLabel }}</strong>
                            </div>
                        @endif
                        @if($c->active_reservation)
                            <div class="lh-meta-item lh-reservation-note">
                                <i class="fa fa-pause-circle-o" aria-hidden="true"></i>
                                Đang bảo lưu{{ $c->active_reservation->ngay_ket_thuc ? ' đến ' . \Carbon\Carbon::parse($c->active_reservation->ngay_ket_thuc)->format('d/m/Y') : '' }} · Không cần tham gia buổi học trong thời gian này
                            </div>
                        @endif
                    </div>

                    <div class="lh-progress-box lh-grid-only-progress" style="display: none;">
                        <div class="lh-progress-header">
                            <span class="lh-progress-label">Tiến độ</span>
                            <span class="lh-progress-val">{{ $progressPct }}%</span>
                        </div>
                        <div class="lh-progress-bar">
                            <div class="lh-progress-fill" style="width: {{ $progressPct }}%"></div>
                        </div>
                    </div>
                </div>

                <div class="lh-card-right">
                    <div class="lh-progress-box lh-list-only-progress">
                        <div class="lh-progress-header">
                            <span class="lh-progress-label">Tiến độ</span>
                            <span class="lh-progress-val">{{ $progressPct }}%</span>
                        </div>
                        <div class="lh-progress-bar">
                            <div class="lh-progress-fill" style="width: {{ $progressPct }}%"></div>
                        </div>
                    </div>

                    <div class="lh-badge-col">
                        @if($c->active_reservation)
                            <div class="lh-badge-status lh-badge-upcoming">Đang bảo lưu</div>
                        @elseif($statusCode === 'da_huy')
                            <div class="lh-badge-status lh-badge-cancelled">
                                <i class="fa fa-times-circle"></i> Đã hủy
                            </div>
                        @elseif($statusCode === 'hoan_thanh')
                            <div class="lh-badge-status lh-badge-ended">
                                <i class="fa fa-check-circle"></i> Kết thúc
                            </div>
                        @elseif($statusCode === 'da_dien_ra')
                            @if(!empty($c->next_session['is_live']))
                                <div class="lh-badge-status lh-badge-live">
                                    <i class="fa fa-circle blink"></i> Đang diễn ra
                                </div>
                            @elseif(!empty($c->next_session['countdown']))
                                <div class="lh-badge-status lh-badge-upcoming">
                                    <i class="fa fa-clock-o"></i> {{ $c->next_session['countdown'] }}
                                </div>
                            @else
                                <div class="lh-badge-status lh-badge-active">
                                    <i class="fa fa-play-circle"></i> Đang diễn ra
                                </div>
                            @endif
                        @else
                            <div class="lh-badge-status lh-badge-pending">
                                <i class="fa fa-clock-o"></i> Chưa diễn ra
                            </div>
                        @endif
                    </div>

                    @if(!empty($c->live_session['join_url']))
                        <a href="{{ $c->live_session['join_url'] }}" class="lh-btn-detail lh-btn-join-live" onclick="event.stopPropagation();">
                            <i class="fa fa-sign-in"></i> Vào lớp
                        </a>
                    @else
                        <a href="{{ $hvBase }}/lop-hoc/{{ $c->id }}/hoc" class="lh-btn-detail" onclick="event.stopPropagation();">
                            <i class="fa fa-play-circle"></i> Vào học
                        </a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div id="lhEmptyFilter" class="lh-empty-state" style="display: none;">
        <i class="fa fa-search"></i>
        <div style="font-weight: 700; font-size: 16px; color: var(--lh-slate-700); margin-bottom: 6px;">Không tìm thấy lớp học nào</div>
        <div style="font-size: 13px; color: var(--lh-slate-500);">Rất tiếc, không có lớp học nào phù hợp với các tiêu chí lọc đã chọn.</div>
    </div>

    <div class="lh-pagination-wrap" id="lhPaginationWrap"></div>
@endif
