@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('title', 'Chi tiết học viên - Edura')
@section('hide_top_errors', true)
@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
.sd-wrap .center-page-header{margin-bottom:24px!important}
.sd-stat-cards,.sd-wrap .center-stat-cards{grid-template-columns:repeat(6,minmax(0,1fr))!important}
@media(max-width:1399.98px){
.sd-stat-cards,.sd-wrap .center-stat-cards{grid-template-columns:repeat(3,minmax(0,1fr))!important;gap:10px!important}
}
@media(max-width:768px){
.sd-stat-cards,.sd-wrap .center-stat-cards{grid-template-columns:repeat(3,minmax(0,1fr))!important;gap:8px!important}
.sd-stat-cards .center-stat-card,.sd-wrap .center-stat-cards .center-stat-card{padding:10px 4px!important;min-height:90px!important}
.sd-stat-cards .center-stat-label,.sd-wrap .center-stat-cards .center-stat-label{font-size:9.5px!important;line-height:1.25!important}
}
.sd-wrap{font-family:'Inter',system-ui,-apple-system,sans-serif;color:#1e293b}
.sd-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px}
.sd-section{background:#fff;border-radius:18px;padding:22px 24px;border:1px solid #e2e8f0;transition:all .2s ease;box-shadow:0 4px 20px rgba(0,0,0,.03);display:flex;flex-direction:column;height:480px}
.sd-section:hover{border-color:#cbd5e1;box-shadow:0 6px 24px rgba(0,0,0,.05)}
.sd-section-title{font-weight:700;margin:0 0 14px;font-size:14px;color:#0f172a;display:flex;align-items:center;justify-content:space-between;gap:10px;flex-shrink:0}
.sd-section-title-text{display:flex;align-items:center;gap:10px}
.sd-section-title i{width:30px;height:30px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;font-size:13px}
.sd-count-badge{font-size:11px;font-weight:700;background:#f1f5f9;color:#64748b;padding:3px 10px;border-radius:999px;margin-left:auto}
.sd-section-body{flex:1;overflow-y:auto;padding-right:6px;margin-right:-6px}
.sd-section-body::-webkit-scrollbar{width:5px}
.sd-section-body::-webkit-scrollbar-track{background:transparent}
.sd-section-body::-webkit-scrollbar-thumb{background:#e2e8f0;border-radius:999px}
.sd-section-body::-webkit-scrollbar-thumb:hover{background:#cbd5e1}
.sd-item{display:flex;gap:12px;padding:12px 0;border-bottom:1px solid #f1f5f9;font-size:13px;align-items:center;transition:background .15s}
.sd-item:last-child{border:none}
.sd-item:hover{background:#f8fafc;border-radius:10px;padding-left:8px;padding-right:8px;margin:0 -8px}
.sd-badge{display:inline-block;padding:3px 10px;border-radius:8px;font-size:11px;font-weight:700;letter-spacing:.3px}
.sd-badge-status{display:inline-flex;align-items:center;justify-content:center;width:76px;padding:4px 0;border-radius:8px;font-size:11px;font-weight:700;letter-spacing:.2px;text-align:center;flex-shrink:0}
.sd-score{font-weight:700;font-size:14px;color:var(--primary-color,#8b1e1e)}
.sd-student-tags{display:flex;flex-wrap:wrap;gap:4px;margin-top:8px}
.sd-student-tag{border:1px solid #e2e8f0;background:#fff;color:#64748b;border-radius:999px;font-size:10px;font-weight:700;padding:3px 8px;line-height:1.3;cursor:pointer}
.sd-student-tag.is-active{background:var(--tag-bg,#f1f5f9);color:var(--tag-color,#475569);border-color:transparent}
.sd-student-tag:disabled{opacity:.55;cursor:not-allowed}
.sd-empty{display:flex;flex-direction:column;align-items:center;justify-content:center;height:100%;color:#94a3b8;padding:30px;font-size:13px;gap:8px}
.sd-empty i{font-size:24px;color:#cbd5e1}
.sd-lop-icon{width:34px;height:34px;border-radius:10px;background:linear-gradient(135deg,#ffe4e6,#fecdd3);display:flex;align-items:center;justify-content:center;color:#8b1e1e;font-size:13px;flex-shrink:0}
@media(max-width:768px){.sd-grid{grid-template-columns:1fr}.sd-section{height:auto;max-height:500px}}
</style>

<div class="col-md-12 sd-wrap">

@php
    $studentDisplayName = $sv->ten_hien_thi ?? trim(($sv->hodem ?? '') . ' ' . ($sv->ten ?? ''));
@endphp

<x-center.page-header :title="$studentDisplayName" description="Chi tiết hồ sơ, lớp học và tiến độ học tập của học viên" icon="user" :badge="$sv->masv">
    <x-slot:actions>
        <a href="{{ route('ad.center.student.course_registration', ['masv' => $sv->masv]) }}" class="center-page-header-btn">
            <i class="fa fa-book"></i><span>Đăng ký khóa học</span>
        </a>
        <a href="{{ route('ad.center.student.edit', ['masv' => $sv->masv]) }}" class="center-page-header-btn">
            <i class="fa fa-pencil"></i><span>Chỉnh sửa</span>
        </a>
        <a href="{{ route('ad.center.student.index') }}" class="center-page-header-btn">
            <i class="fa fa-arrow-left"></i><span>Quay lại</span>
        </a>
    </x-slot:actions>
</x-center.page-header>

<x-center.stat-cards class="sd-stat-cards" :items="[
    [
        'count' => $coursesCount ?? count($registeredCourses ?? []),
        'label' => 'Khóa học đăng ký',
        'icon'  => 'fa-book',
        'type'  => 'primary',
    ],
    [
        'count' => count($enrollments ?? []),
        'label' => 'Lớp đã đăng ký',
        'icon'  => 'fa-graduation-cap',
        'type'  => 'info',
    ],
    [
        'count' => ($progressStats['completed'] ?? 0) . '/' . ($progressStats['total_items'] ?? 0),
        'label' => 'Hoàn thành',
        'icon'  => 'fa-check-circle',
        'type'  => 'success',
    ],
    [
        'count' => $progressStats['quiz_taken'] ?? 0,
        'label' => 'Quiz đã làm',
        'icon'  => 'fa-question-circle',
        'type'  => 'purple',
    ],
    [
        'count' => $progressStats['exam_taken'] ?? 0,
        'label' => 'Thi đã làm',
        'icon'  => 'fa-pencil-square-o',
        'type'  => 'warning',
    ],
    [
        'count' => $progressStats['hw_submitted'] ?? 0,
        'label' => 'Bài tập nộp',
        'icon'  => 'fa-tasks',
        'type'  => 'info',
    ],
]" />

<style>
.sc-section{background:#fff;border:1px solid #e2e8f0;border-radius:18px;padding:24px;margin-bottom:22px}
.sc-intro{color:#64748b;font-size:12px;margin:-4px 0 18px}
.sc-card{border:1px solid #e2e8f0;border-radius:14px;margin-bottom:12px;overflow:hidden;background:#fff}
.sc-card:last-child{margin-bottom:0}.sc-card[open]{border-color:#d6b7b7;box-shadow:0 3px 14px #8b1e1e09}
.sc-summary{display:flex;align-items:center;gap:16px;padding:18px 20px;cursor:pointer;list-style:none;background:#fff}
.sc-summary::-webkit-details-marker{display:none}.sc-summary:hover{background:#fafbfc}.sc-card[open] .sc-summary{background:#fdfafa}
.sc-summary:focus-visible,.sc-tab:focus-visible{outline:2px solid #8b1e1e;outline-offset:-3px}
.sc-identity{flex:1;min-width:0}.sc-name{font-size:14px;font-weight:700;color:#0f172a;overflow-wrap:anywhere}
.sc-meta{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-top:7px;font-size:11px;color:#64748b}
.sc-code{color:#475569;background:#f1f5f9;padding:3px 7px;border-radius:5px;font-weight:600}
.sc-status{font-size:10px;font-weight:700;padding:3px 9px;border-radius:20px;background:#f1f5f9;color:#64748b}
.sc-status.active{background:#ecfdf5;color:#047857}.sc-status.completed{background:#eff6ff;color:#2563eb}.sc-status.upcoming{background:#fffbeb;color:#b45309}
.sc-program{font-size:11px;color:#94a3b8;margin-top:7px}.sc-ring-block{text-align:center;min-width:82px}.sc-ring{width:52px;height:52px;border-radius:50%;background:conic-gradient(#059669 calc(var(--progress)*1%),#e9eef4 0);display:grid;place-items:center;margin:0 auto 5px}
.sc-ring span{height:42px;width:42px;display:grid;place-items:center;border-radius:50%;background:#fff;color:#047857;font-weight:700;font-size:12px}.sc-caption{font-size:10px;color:#64748b}
.sc-score{text-align:right;min-width:84px;font-size:10px;color:#94a3b8}.sc-score strong{display:block;font-size:17px;color:#8b1e1e;margin-top:4px}
.sc-chevron{color:#94a3b8;font-size:12px;transition:transform .2s}.sc-card[open] .sc-chevron{transform:rotate(180deg)}
.sc-detail{border-top:1px solid #eee5e5;padding:18px 20px;background:#fff}.sc-tabs{display:flex;gap:4px;border-bottom:1px solid #e2e8f0;margin-bottom:18px;overflow-x:auto}
.sc-tab{border:0;border-bottom:2px solid transparent;background:none;padding:10px 14px;color:#64748b;font-size:12px;font-weight:600;white-space:nowrap;cursor:pointer}.sc-tab[aria-selected=true]{color:#8b1e1e;border-bottom-color:#8b1e1e}
.sc-panel[hidden]{display:none!important}.sc-metrics{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:12px;margin-bottom:20px}
.sc-metric{padding:14px;border:1px solid #e8edf2;border-radius:10px;background:#f8fafc}.sc-metric-label{font-size:11px;color:#64748b}.sc-metric-value{font-size:21px;font-weight:700;color:#0f172a;margin:8px 0 4px}.sc-metric-note{font-size:10px;color:#94a3b8;line-height:1.5}
.sc-rule{font-size:11px;color:#64748b;margin:0 0 16px}.sc-rule strong{color:#334155}.sc-detail-note{display:block;color:#94a3b8;font-size:10px;margin-top:3px}
.sc-table-wrap{overflow-x:auto}.sc-table{width:100%;border-collapse:collapse;font-size:12px}.sc-table th{text-align:left;padding:10px 12px;background:#f8fafc;color:#64748b;font-size:10px;white-space:nowrap}.sc-table td{padding:12px;border-bottom:1px solid #f1f5f9;color:#475569}.sc-empty{color:#94a3b8;text-align:center;padding:24px;font-size:12px}.sc-subtitle{font-size:12px;font-weight:700;color:#334155;margin:0 0 12px}.sc-done{color:#047857!important;font-weight:600}
.sc-tags{padding:0 20px 14px}.sc-pages{display:flex;align-items:center;justify-content:flex-end;gap:10px;margin-top:12px;font-size:11px;color:#64748b}.sc-pages button{padding:5px 10px;border:1px solid #e2e8f0;background:#fff;border-radius:6px;color:#475569;cursor:pointer}.sc-pages button:disabled{opacity:.4;cursor:default}
.sc-course-card{border:1px solid #e2e8f0;border-radius:14px;margin-bottom:12px;background:#fff;padding:16px 20px;transition:all .15s ease}
.sc-course-card:last-child{margin-bottom:0}
.sc-course-card:hover{border-color:#cbd5e1;box-shadow:0 3px 12px rgba(15,23,42,.04)}
.sc-course-header{display:flex;align-items:flex-start;gap:14px}
.sc-course-icon{width:42px;height:42px;border-radius:10px;background:rgba(var(--primary-rgb,30, 58, 138),.08);color:var(--primary-color,#1E3A8A);display:inline-flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
.sc-course-thumb{width:42px;height:42px;border-radius:10px;object-fit:cover;border:1px solid #e2e8f0;flex-shrink:0;box-shadow:0 2px 6px rgba(0,0,0,.05)}
.sc-course-info{flex:1;min-width:0}
.sc-course-title-row{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap}
.sc-course-name{font-size:14px;font-weight:700;color:#0f172a;overflow-wrap:anywhere}
.sc-course-program,.sc-course-date{display:inline-flex;align-items:center;gap:4px;color:#64748b;font-size:11px}
.sc-course-body{margin-top:12px;padding-top:12px;border-top:1px solid #f1f5f9}
.sc-course-classes-list{display:flex;align-items:center;gap:8px;flex-wrap:wrap;font-size:12px}
.sc-course-classes-title{font-weight:600;color:#64748b;font-size:11px}
.sc-course-classes-chips{display:flex;flex-wrap:wrap;gap:6px}
.sc-course-class-chip{display:inline-flex;align-items:center;gap:5px;padding:3px 8px;border-radius:6px;background:#f8fafc;border:1px solid #e2e8f0;font-size:11px;color:#334155}
.sc-course-class-chip i{color:#2563eb;font-size:11px}
.sc-course-pending-box{display:flex;align-items:flex-start;gap:8px;padding:8px 12px;border-radius:8px;background:#fffbeb;border:1px solid #fde68a;color:#92400e;font-size:11px;line-height:1.45}
.sc-course-pending-box i{font-size:12px;margin-top:2px;flex-shrink:0}
.sc-course-pending-box--info{background:#f0f9ff;border-color:#bae6fd;color:#0369a1}
@media(max-width:1100px){.sc-metrics{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:768px){.sc-section{padding:16px}.sc-summary{padding:14px;gap:10px;flex-wrap:wrap}.sc-identity{flex-basis:calc(100% - 54px)}.sc-ring-block{margin-left:44px}.sc-score{margin-left:auto}.sc-detail{padding:14px}.sc-metrics{grid-template-columns:1fr 1fr}}
</style>
@php
    $classStatuses = ['active'=>['Đang diễn ra','active'],'dang_dien_ra'=>['Đang diễn ra','active'],'1'=>['Đang diễn ra','active'],'completed'=>['Đã kết thúc','completed'],'da_ket_thuc'=>['Đã kết thúc','completed'],'sap_mo'=>['Sắp mở','upcoming'],'draft'=>['Chưa diễn ra','upcoming'],'cancelled'=>['Đã hủy',''],'da_huy'=>['Đã hủy',''],'locked'=>['Đã hoàn thành','completed']];
    $attendanceLabels = ['present'=>'Có mặt','1'=>'Có mặt','late'=>'Đi muộn','absent'=>'Vắng','excused'=>'Có phép'];
    $itemTypes = ['homework'=>'Bài tập','quiz'=>'Quiz','center_exam'=>'Bài thi','video'=>'Video','document'=>'Tài liệu'];
@endphp
<section class="sc-section">
    <h5 class="sd-section-title"><span class="sd-section-title-text"><i class="fa fa-book" style="background:#eff6ff;color:#2563eb"></i> Khóa học đã đăng ký</span><span class="sd-count-badge">{{ count($registeredCourses ?? []) }} khóa</span></h5>
    <p class="sc-intro">Danh sách khóa học học viên đã đăng ký quyền học và trạng thái xếp lớp tương ứng.</p>

    <div data-sc-courses>
    @forelse($registeredCourses ?? [] as $course)
        @php
            $course = (object) $course;
            $badgeTone = $course->status_badge_tone ?? 'blue';
        @endphp
        <div class="sc-course-card">
            <div class="sc-course-header">
                @if(!empty($course->thumbnail_url))
                    <img src="{{ $course->thumbnail_url }}" alt="{{ $course->course_name ?? 'Khóa học' }}" class="sc-course-thumb" loading="lazy" onerror="this.onerror=null;this.style.display='none';if(this.nextElementSibling)this.nextElementSibling.style.display='inline-flex';">
                    <span class="sc-course-icon" style="display:none;"><i class="fa fa-book"></i></span>
                @else
                    <span class="sc-course-icon"><i class="fa fa-book"></i></span>
                @endif
                <div class="sc-course-info">
                    <div class="sc-course-title-row">
                        <span class="sc-course-name">{{ $course->course_name ?? 'Khóa học' }}</span>
                        <x-center.badge :tone="$badgeTone">{{ $course->status_label ?? 'Đã đăng ký' }}</x-center.badge>
                    </div>
                    <div class="sc-meta" style="margin-top:5px">
                        <span class="sc-code">{{ $course->course_code ?? 'Chưa có mã' }}</span>
                        @if(!empty($course->program_name))
                            <span class="sc-course-program"><i class="fa fa-graduation-cap"></i> {{ $course->program_name }}</span>
                        @endif
                        @if(!empty($course->formatted_granted_at))
                            <span class="sc-course-date"><i class="fa fa-calendar-check-o"></i> Ngày đăng ký: {{ $course->formatted_granted_at }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="sc-course-body">
                @if(!empty($course->assigned_classes) && count($course->assigned_classes) > 0)
                    <div class="sc-course-classes-list">
                        <span class="sc-course-classes-title">Lớp đã xếp:</span>
                        <div class="sc-course-classes-chips">
                            @foreach($course->assigned_classes as $cls)
                                @php $cls = (object) $cls; @endphp
                                <span class="sc-course-class-chip" title="Mã lớp: {{ $cls->class_code ?? '' }}">
                                    <i class="fa fa-users"></i>
                                    <strong>{{ $cls->class_code ?? 'Lớp học' }}</strong>
                                    @if(!empty($cls->class_name))
                                        <span>- {{ $cls->class_name }}</span>
                                    @endif
                                </span>
                            @endforeach
                        </div>
                    </div>
                @elseif($course->has_pending_request)
                    <div class="sc-course-pending-box">
                        <i class="fa fa-clock-o"></i>
                        <span>Đã có yêu cầu xếp lớp cho khóa này ({{ $course->request_status_label ?? 'Chờ xử lý' }}{{ $course->request_date ? ', gửi ngày ' . $course->request_date : '' }}). Quản trị viên đang chuẩn bị mở hoặc xếp vào lớp thích hợp.</span>
                    </div>
                @else
                    <div class="sc-course-pending-box sc-course-pending-box--info">
                        <i class="fa fa-info-circle"></i>
                        <span>Khóa học đã sẵn sàng. Học viên có thể được xếp vào lớp học tương ứng bất kỳ lúc nào.</span>
                    </div>
                @endif
            </div>
        </div>
    @empty
        <div class="sc-empty" style="padding:28px 16px">
            <i class="fa fa-book" style="font-size:26px;color:#cbd5e1;margin-bottom:6px;display:block"></i>
            <div>Học viên chưa đăng ký khóa học nào.</div>
        </div>
    @endforelse
    </div>
</section>

<section class="sc-section">
    <h5 class="sd-section-title"><span class="sd-section-title-text"><i class="fa fa-graduation-cap" style="background:#dbeafe;color:#2563eb"></i> Lớp đã đăng ký</span><span class="sd-count-badge">{{ count($enrollments ?? []) }} lớp</span></h5>
    <p class="sc-intro">Chọn một lớp để xem thời gian tham gia, tiến độ và kết quả học tập.</p>
    <div data-sc-classes>
    @forelse($enrollments ?? [] as $e)
        @php $e=(object)$e; $status=$classStatuses[(string)($e->class_status ?? '')] ?? ['Chưa xác định','']; $cardId='student-class-' . $e->center_lhp_id . '-' . $loop->index; @endphp
        <details class="sc-card">
            <summary class="sc-summary">
                <span class="sd-lop-icon"><i class="fa fa-book"></i></span>
                <div class="sc-identity">
                    <div class="sc-name">{{ $e->ten_lop ?? $e->ma_lop ?? 'Lớp học' }}</div>
                    <div class="sc-meta">
                        <span class="sc-code">{{ $e->ma_lop ?? 'Chưa có mã lớp' }}</span>
                        <span class="sc-status {{ $status[1] }}">{{ $status[0] }}</span>
                        @if((string)($e->trang_thai ?? '') === '2')
                            <span class="sc-status">Đã rút khỏi lớp</span>
                        @endif
                    </div>
                    <div class="sc-program">{{ $e->program_name ?? '' }}</div>
                </div>
                <div class="sc-ring-block"><div class="sc-ring" style="--progress:{{ $e->overall_progress_percent ?? 0 }}" role="progressbar" aria-label="Tiến độ học tập tổng" aria-valuenow="{{ $e->overall_progress_percent ?? 0 }}" aria-valuemin="0" aria-valuemax="100"><span>{{ $e->overall_progress_percent ?? 0 }}%</span></div><div class="sc-caption">Tiến độ tổng</div></div>
                <div class="sc-score">Điểm cuối kỳ<strong>{{ $e->diem_cuoi_ky ?? '—' }}</strong></div><i class="fa fa-chevron-down sc-chevron" aria-hidden="true"></i>
            </summary>
            <div class="sc-detail">
                <div class="sc-tabs" role="tablist" aria-label="Chi tiết lớp {{ $e->ma_lop }}">
                    @foreach(['overview'=>'Tổng quan','attendance'=>'Buổi học & điểm danh','results'=>'Bài tập & kết quả'] as $key=>$label)
                        <button type="button" class="sc-tab" id="{{ $cardId }}-tab-{{ $key }}" role="tab" aria-controls="{{ $cardId }}-{{ $key }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" tabindex="{{ $loop->first ? '0' : '-1' }}" data-sc-tab="{{ $key }}">{{ $label }}</button>
                    @endforeach
                </div>
                <div class="sc-panel" role="tabpanel" id="{{ $cardId }}-overview" aria-labelledby="{{ $cardId }}-tab-overview" data-sc-panel="overview">
                    <div class="sc-metrics">
                        <div class="sc-metric"><div class="sc-metric-label">Tiến độ học tập</div><div class="sc-metric-value">{{ $e->overall_progress_percent }}%</div><div class="sc-metric-note">{{ $e->attended_sessions }}/{{ $e->total_sessions }} buổi · {{ $e->completed_items }}/{{ $e->total_items }} nội dung</div></div>
                        <div class="sc-metric"><div class="sc-metric-label">Giờ tham gia</div><div class="sc-metric-value">{{ $e->participation_hours }} <small style="font-size:12px">giờ</small></div><div class="sc-metric-note">{{ $e->incomplete_hours ? 'Chưa đủ dữ liệu ở một số buổi' : 'Tổng thời gian đã ghi nhận' }}</div></div>
                        <div class="sc-metric"><div class="sc-metric-label">Nội dung hoàn thành</div><div class="sc-metric-value">{{ $e->completed_items }}/{{ $e->total_items }}</div><div class="sc-metric-note">Bài học trong chương trình lớp</div></div>
                        <div class="sc-metric"><div class="sc-metric-label">Tiến độ chương trình</div><div class="sc-metric-value">{{ $e->content_percent }}%</div><div class="sc-metric-note">Tính theo nội dung hoàn thành</div></div>
                        <div class="sc-metric"><div class="sc-metric-label">Bài tập đã nộp</div><div class="sc-metric-value">{{ $e->homework_done }}/{{ $e->homework_total }}</div><div class="sc-metric-note">Bài tập thuộc lớp này</div></div>
                    </div>
                    @if($e->offline_attendance_rule)<p class="sc-rule">Quy chế điểm danh trực tiếp của lớp: <strong>{{ $e->offline_attendance_rule }}</strong></p>@endif
                    <h6 class="sc-subtitle">Nội dung học tập</h6>
                    <div class="sc-table-wrap"><table class="sc-table"><thead><tr><th>Bài học</th><th>Loại</th><th>Tiến độ</th></tr></thead><tbody data-sc-rows>
                        @forelse($e->learning_items as $item)<tr><td>{{ $item['title'] }}</td><td>{{ $itemTypes[$item['type']] ?? 'Bài học' }}</td><td class="{{ $item['done'] ? 'sc-done' : '' }}">{{ $item['done'] ? 'Đã hoàn thành' : 'Chưa hoàn thành' }}</td></tr>@empty<tr><td colspan="3" class="sc-empty">Chưa có nội dung chương trình</td></tr>@endforelse
                    </tbody></table></div>
                </div>
                <div class="sc-panel" role="tabpanel" id="{{ $cardId }}-attendance" aria-labelledby="{{ $cardId }}-tab-attendance" data-sc-panel="attendance" hidden>
                    <div class="sc-table-wrap"><table class="sc-table"><thead><tr><th>Ngày học</th><th>Hình thức</th><th>Giờ theo lịch</th><th>Giờ vào / ra thực tế</th><th>Thời lượng</th><th>Trạng thái</th></tr></thead><tbody data-sc-rows>
                        @forelse($e->session_details as $session)
                            @php
                                $sessionTypeTone = $session['type'] === 'Trực tuyến' ? 'blue' : 'green';
                                $sessionStatusTone = ['present' => 'green', '1' => 'green', 'late' => 'amber', 'absent' => 'red', 'excused' => 'sky'][(string) $session['status']] ?? 'neutral';
                            @endphp
                            <tr>
                                <td style="white-space:nowrap">{{ date('d/m/Y', strtotime($session['date'])) }}</td>
                                <td><x-center.badge :tone="$sessionTypeTone">{{ $session['type'] }}{{ $session['platform'] ? ' · ' . $session['platform'] : '' }}</x-center.badge></td>
                                <td style="white-space:nowrap">{{ $session['start'] ?? '—' }} – {{ $session['end'] ?? '—' }}</td>
                                <td>{{ $session['joined'] ?? '—' }} / {{ $session['left'] ?? '—' }}</td>
                                <td>{{ $session['known'] ? round($session['seconds']/60,1) . ' phút' : $session['duration_label'] }}<span class="sc-detail-note">{{ $session['basis'] }}</span></td>
                                <td><x-center.badge :tone="$sessionStatusTone">{{ $attendanceLabels[(string) $session['status']] ?? $session['status'] }}</x-center.badge></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="sc-empty">Chưa có buổi học</td></tr>
                        @endforelse
                    </tbody></table></div>
                </div>
                <div class="sc-panel" role="tabpanel" id="{{ $cardId }}-results" aria-labelledby="{{ $cardId }}-tab-results" data-sc-panel="results" hidden>
                    <div class="sc-table-wrap"><table class="sc-table"><thead><tr><th>Bài tập / bài kiểm tra</th><th>Loại</th><th>Ngày nộp</th><th>Điểm</th><th>Trạng thái</th></tr></thead><tbody data-sc-rows>
                        @forelse($e->learning_results as $result)<tr><td>{{ $result['title'] }}</td><td>{{ $itemTypes[$result['type']] ?? 'Bài học' }}</td><td>{{ $result['date'] ? date('d/m/Y H:i', strtotime($result['date'])) : '—' }}</td><td>{{ $result['score'] ?? '—' }}</td><td>{{ $result['status'] }}</td></tr>@empty<tr><td colspan="5" class="sc-empty">Chưa có kết quả ghi nhận riêng cho lớp này</td></tr>@endforelse
                    </tbody></table></div>
                </div>
            </div>
            @if(!empty($studentTagCatalog))
                <div class="sc-tags sd-student-tags" data-lhp-id="{{ $e->center_lhp_id }}">
                    @foreach($studentTagCatalog as $tag)<button type="button" class="sd-student-tag{{ in_array($tag->key,$e->attention_tag_keys ?? [],true) ? ' is-active' : '' }}" data-tag-key="{{ $tag->key }}" style="--tag-bg:{{ $tag->bg }};--tag-color:{{ $tag->color }}">{{ $tag->label }}</button>@endforeach
                </div>
            @endif
        </details>
    @empty
        <div class="sc-empty" style="padding:28px 16px">
            <i class="fa fa-graduation-cap" style="font-size:26px;color:#cbd5e1;margin-bottom:6px;display:block"></i>
            @if(!empty($registeredCourses) && count($registeredCourses) > 0)
                <div>Học viên chưa được xếp vào lớp học phần nào.</div>
                <div style="font-size:11px;color:#94a3b8;margin-top:4px">Học viên đã đăng ký <strong>{{ count($registeredCourses) }}</strong> khóa học ở danh sách phía trên và đang chờ phân lớp.</div>
            @else
                <div>Học viên chưa đăng ký lớp nào.</div>
            @endif
        </div>
    @endforelse
    </div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
    function activate(tab) {
        const card = tab.closest('.sc-card');
        card.querySelectorAll('[data-sc-tab]').forEach(function (button) {
            button.setAttribute('aria-selected', String(button === tab));
            button.tabIndex = button === tab ? 0 : -1;
        });
        card.querySelectorAll('[data-sc-panel]').forEach(function (panel) { panel.hidden = panel.dataset.scPanel !== tab.dataset.scTab; });
    }
    document.querySelectorAll('[data-sc-tab]').forEach(function (tab) {
        tab.addEventListener('click', function () { activate(tab); });
        tab.addEventListener('keydown', function (event) {
            const tabs = Array.from(tab.parentElement.querySelectorAll('[data-sc-tab]'));
            let index = tabs.indexOf(tab);
            if (event.key === 'ArrowRight') index = (index + 1) % tabs.length;
            else if (event.key === 'ArrowLeft') index = (index + tabs.length - 1) % tabs.length;
            else if (event.key === 'Home') index = 0;
            else if (event.key === 'End') index = tabs.length - 1;
            else return;
            event.preventDefault(); activate(tabs[index]); tabs[index].focus();
        });
    });
    function paginate(container, rows, size) {
        if (rows.length <= size) return;
        let page = 0;
        const controls = document.createElement('div'); controls.className = 'sc-pages';
        const previous = document.createElement('button'); const next = document.createElement('button'); const label = document.createElement('span');
        previous.type = next.type = 'button'; previous.textContent = 'Trước'; next.textContent = 'Sau';
        controls.append(previous, label, next); container.after(controls);
        function render() {
            rows.forEach(function (row, index) { row.hidden = index < page * size || index >= (page + 1) * size; });
            label.textContent = (page + 1) + ' / ' + Math.ceil(rows.length / size);
            previous.disabled = page === 0; next.disabled = (page + 1) * size >= rows.length;
        }
        previous.addEventListener('click', function () { page--; render(); }); next.addEventListener('click', function () { page++; render(); }); render();
    }
    const courses = document.querySelector('[data-sc-courses]');
    if (courses) paginate(courses, Array.from(courses.children), 10);
    const classes = document.querySelector('[data-sc-classes]');
    if (classes) paginate(classes, Array.from(classes.children), 10);
    document.querySelectorAll('[data-sc-rows]').forEach(function (body) { paginate(body.closest('.sc-table-wrap'), Array.from(body.children), 10); });
});
</script>

<section class="sa-activity" aria-label="Hoạt động gần đây">
    <h5 class="sd-section-title"><span class="sd-section-title-text"><i class="fa fa-history" style="background:#eff6ff;color:#2563eb"></i> Hoạt động gần đây</span></h5>
    <div class="sa-tabs" role="tablist" aria-label="Loại hoạt động">
        @foreach(['quiz' => ['Quiz', count($quizAttempts ?? []), 'fa-question-circle'], 'exam' => ['Bài thi', count($examAttempts ?? []), 'fa-pencil-square-o'], 'attendance' => ['Điểm danh', count($attendance ?? []), 'fa-calendar-check-o']] as $key => $tab)
            <button type="button" class="sa-tab" id="recent-tab-{{ $key }}" role="tab" aria-controls="recent-{{ $key }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}" tabindex="{{ $loop->first ? '0' : '-1' }}" data-sa-tab="{{ $key }}"><i class="fa {{ $tab[2] }}" aria-hidden="true"></i> {{ $tab[0] }} <span>{{ $tab[1] }}</span></button>
        @endforeach
    </div>
    <div class="sa-panel" id="recent-quiz" role="tabpanel" aria-labelledby="recent-tab-quiz" data-sa-panel="quiz">
        <div class="sa-list">
            @forelse($quizAttempts ?? [] as $q)
            @php $q = (object)$q; @endphp
            <div class="sd-item">
                <span class="sd-lop-icon" style="background:#fce7f3;color:#db2777"><i class="fa fa-check-circle"></i></span>
                <div style="flex:1">
                    <div style="font-weight:600;color:#1e293b">{{ $q->ten_quiz ?? ('Quiz #'.($q->quiz_id ?? '')) }}</div>
                    <div style="color:#94a3b8;font-size:11px">{{ ($q->submitted_at ?? false) ? date('d/m/Y H:i', strtotime($q->submitted_at)) : '' }}</div>
                </div>
                <div style="text-align:right">
                    <span class="sd-score">{{ $q->score ?? 0 }}</span><span style="color:#94a3b8;font-size:11px">/{{ $q->total_questions ?? 0 }}</span>
                </div>
            </div>
            @empty<div class="sd-empty"><i class="fa fa-inbox"></i> Chưa làm quiz nào</div>@endforelse
        </div>
    </div>
    <div class="sa-panel" id="recent-exam" role="tabpanel" aria-labelledby="recent-tab-exam" data-sa-panel="exam" hidden>
        <div class="sa-list">
            @forelse($examAttempts ?? [] as $ex)
            @php $ex = (object)$ex; @endphp
            <div class="sd-item">
                <span class="sd-lop-icon" style="background:#fef3c7;color:#d97706"><i class="fa fa-file-text"></i></span>
                <div style="flex:1">
                    <div style="font-weight:600;color:#1e293b">{{ $ex->ten_exam ?? ('Đề thi #'.($ex->exam_id ?? '')) }}</div>
                    <div style="color:#94a3b8;font-size:11px">{{ ($ex->submitted_at ?? false) ? date('d/m/Y H:i', strtotime($ex->submitted_at)) : '' }}</div>
                </div>
                <div style="text-align:right">
                    <span class="sd-score">{{ $ex->score ?? 0 }}</span><span style="color:#94a3b8;font-size:11px">/{{ $ex->total_questions ?? 0 }}</span>
                </div>
            </div>
            @empty<div class="sd-empty"><i class="fa fa-inbox"></i> Chưa thi bài nào</div>@endforelse
        </div>
    </div>
    <div class="sa-panel" id="recent-attendance" role="tabpanel" aria-labelledby="recent-tab-attendance" data-sa-panel="attendance" hidden>
        <div class="sa-list">
            @forelse($attendance ?? [] as $a)
            @php $a = (object)$a; @endphp
            <div class="sd-item">
                <span class="sd-lop-icon" style="background:#d1fae5;color:#059669"><i class="fa fa-calendar"></i></span>
                <div style="flex:1;min-width:0">
                    <div style="font-weight:600;color:#1e293b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis" title="{{ $a->ten_lop ?? $a->ma_lop ?? 'Lớp học' }}">
                        {{ $a->ten_lop ?? $a->ma_lop ?? ('Lớp #'.($a->center_lhp_id ?? '')) }}
                    </div>
                    <div style="color:#94a3b8;font-size:11px;margin-top:2px">
                        {{ date('d/m/Y', strtotime($a->ngay)) }}
                        @if(!empty($a->ghi_chu)) · {{ $a->ghi_chu }} @endif
                    </div>
                </div>
                <div style="text-align:right">
                    @php
                        $tt = $a->trang_thai ?? '';
                        $statusMap = [
                            'present' => ['text' => 'Có mặt', 'bg' => '#d1fae5', 'color' => '#065f46'],
                            'late' => ['text' => 'Muộn', 'bg' => '#fef3c7', 'color' => '#92400e'],
                            'excused' => ['text' => 'Có phép', 'bg' => '#e0f2fe', 'color' => '#0369a1'],
                            'absent' => ['text' => 'Vắng', 'bg' => '#fee2e2', 'color' => '#991b1b'],
                        ];
                        $st = $statusMap[$tt] ?? ['text' => $tt ?: '—', 'bg' => '#f1f5f9', 'color' => '#64748b'];
                    @endphp
                    <span class="sd-badge-status" style="background:{{ $st['bg'] }};color:{{ $st['color'] }}">
                        {{ $st['text'] }}
                    </span>
                </div>
            </div>
            @empty<div class="sd-empty"><i class="fa fa-inbox"></i> Chưa có dữ liệu điểm danh</div>@endforelse
        </div>
    </div>
</section>
<style>
.sa-activity{background:#fff;border:1px solid #e2e8f0;border-radius:18px;padding:24px;margin-bottom:24px}
.sa-tabs{display:flex;gap:6px;border-bottom:1px solid #e2e8f0;margin-bottom:8px;overflow-x:auto}
.sa-tab{display:flex;align-items:center;gap:8px;background:none;border:0;border-bottom:2px solid transparent;padding:12px 16px;font-size:12px;font-weight:600;color:#64748b;white-space:nowrap;cursor:pointer}
.sa-tab[aria-selected=true]{color:#8b1e1e;border-bottom-color:#8b1e1e}.sa-tab span{background:#f1f5f9;color:#64748b;padding:2px 7px;border-radius:20px;font-size:10px}.sa-tab[aria-selected=true] span{background:#fce7e7;color:#8b1e1e}
.sa-tab:focus-visible{outline:2px solid #8b1e1e;outline-offset:-3px}.sa-panel[hidden],.sa-list .sd-item[hidden]{display:none!important}
.sa-list .sd-item{padding:14px 4px;margin:0}.sa-list .sd-item:hover{padding:14px 4px;margin:0}.sa-list .sd-empty{height:auto;min-height:130px;padding:24px}
.sa-pagination{display:flex;align-items:center;justify-content:flex-end;gap:10px;margin-top:14px;color:#64748b;font-size:11px}.sa-pagination button{padding:6px 12px;border:1px solid #e2e8f0;background:#fff;border-radius:7px;color:#475569;cursor:pointer}.sa-pagination button:disabled{opacity:.4;cursor:default}
@media(max-width:768px){.sa-activity{padding:16px}.sa-tab{padding:10px 12px}}
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const activity = document.querySelector('.sa-activity');
    if (!activity) return;
    const tabs = Array.from(activity.querySelectorAll('[data-sa-tab]'));
    function activate(tab) {
        tabs.forEach(function (button) {
            button.setAttribute('aria-selected', String(button === tab));
            button.tabIndex = button === tab ? 0 : -1;
        });
        activity.querySelectorAll('[data-sa-panel]').forEach(function (panel) { panel.hidden = panel.dataset.saPanel !== tab.dataset.saTab; });
    }
    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () { activate(tab); });
        tab.addEventListener('keydown', function (event) {
            let index = tabs.indexOf(tab);
            if (event.key === 'ArrowRight') index = (index + 1) % tabs.length;
            else if (event.key === 'ArrowLeft') index = (index + tabs.length - 1) % tabs.length;
            else if (event.key === 'Home') index = 0;
            else if (event.key === 'End') index = tabs.length - 1;
            else return;
            event.preventDefault(); activate(tabs[index]); tabs[index].focus();
        });
    });
    activity.querySelectorAll('.sa-list').forEach(function (list) {
        const rows = Array.from(list.querySelectorAll('.sd-item'));
        if (rows.length <= 10) return;
        let page = 0;
        const controls = document.createElement('div'); controls.className = 'sa-pagination';
        const previous = document.createElement('button'); const next = document.createElement('button'); const label = document.createElement('span');
        previous.type = next.type = 'button'; previous.textContent = 'Trước'; next.textContent = 'Sau';
        controls.append(previous, label, next); list.after(controls);
        function render() {
            rows.forEach(function (row, index) { row.hidden = index < page * 10 || index >= (page + 1) * 10; });
            label.textContent = (page + 1) + ' / ' + Math.ceil(rows.length / 10);
            previous.disabled = page === 0; next.disabled = (page + 1) * 10 >= rows.length;
        }
        previous.addEventListener('click', function () { page--; render(); }); next.addEventListener('click', function () { page++; render(); }); render();
    });
});
</script>

@if(!empty($certs) || (isset($certs) && count($certs) > 0))
<div class="sd-section" style="margin-bottom:24px;height:auto">
    <h5 class="sd-section-title">
        <span class="sd-section-title-text"><i style="background:#fef3c7;color:#d97706" class="fa fa-certificate"></i> Chứng chỉ</span>
        <span class="sd-count-badge">{{ count($certs) }}</span>
    </h5>
    <div class="sd-section-body" style="overflow:visible">
        @foreach($certs as $c)
        @php $c = (object)$c; @endphp
        <div class="sd-item">
            <span class="sd-lop-icon" style="background:#fef3c7;color:#d97706"><i class="fa fa-trophy"></i></span>
            <div style="flex:1">
                <div style="font-weight:600;color:#1e293b">{{ $c->title ?? $c->certificate_no ?? '' }}</div>
                <div style="color:#94a3b8;font-size:11px">{{ $c->certificate_no ?? '' }} · {{ ($c->issue_date ?? false) ? date('d/m/Y', strtotime($c->issue_date)) : '' }}</div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

</div>
<script>

$(document).on('click', '.sd-student-tag', function () {
    const button = $(this);

    if (button.prop('disabled')) {
        return;
    }

    const wrap = button.closest('.sd-student-tags');
    button.prop('disabled', true);
    $.post('{{ $studentTagToggleUrl ?? '' }}', {
        _token: '{{ csrf_token() }}',
        masv: '{{ $sv->masv ?? '' }}',
        center_lhp_id: wrap.data('lhp-id'),
        tag_key: button.data('tag-key')
    }, function (res) {
        if (!res || !res.success) {
            alert((res && res.message) ? res.message : 'Không thể cập nhật tag học viên.');

            return;
        }

        const keys = res.active_keys || [];
        wrap.find('.sd-student-tag').each(function () {
            $(this).toggleClass('is-active', keys.indexOf($(this).data('tag-key')) !== -1);
        });
    }).fail(function (xhr) {
        let message = 'Không thể cập nhật tag học viên.';

        if (xhr.responseJSON) {
            message = xhr.responseJSON.message || message;

            if (xhr.responseJSON.errors) {
                const firstKey = Object.keys(xhr.responseJSON.errors)[0];

                if (firstKey && xhr.responseJSON.errors[firstKey][0]) {
                    message = xhr.responseJSON.errors[firstKey][0];
                }
            }
        }
        alert(message);
    }).always(function () {
        button.prop('disabled', false);
    });
});
</script>
@stop
