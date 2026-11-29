@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('title', 'Đăng ký khóa học - Edura')
@section('hide_top_errors', true)

@section('content')
<style>
.scr-page{font-family:Inter,system-ui,-apple-system,sans-serif;color:#1e293b}
.scr-card{background:#fff;border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;box-shadow:0 4px 20px rgba(15,23,42,.04)}
.scr-list{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;padding:20px}
.scr-course{padding:16px;border:1px solid #e2e8f0;border-radius:12px;background:#fff;transition:.15s ease}
.scr-course:hover{border-color:#94a3b8;background:#f8fafc}
.scr-course.is-registered{background:#f8fafc;color:#64748b}
.scr-course-main{display:flex;align-items:flex-start;justify-content:space-between;gap:14px}
.scr-course-select{display:flex;align-items:flex-start;gap:12px;min-width:0;flex:1;cursor:pointer;margin:0}
.scr-course.is-registered .scr-course-select{cursor:not-allowed}
.scr-course input{width:18px;height:18px;margin:2px 0 0;accent-color:var(--primary-color,#8b1e1e);flex:0 0 auto}
.scr-course-name{font-size:14px;font-weight:700;color:#0f172a}
.scr-course-meta{font-size:12px;color:#64748b;margin-top:5px}
.scr-registered{display:inline-flex;margin-top:8px;padding:3px 8px;border-radius:6px;background:#dcfce7;color:#166534;font-size:11px;font-weight:700}
.scr-class-toggle{display:inline-flex;align-items:center;gap:7px;flex:0 0 auto;border:1px solid #cbd5e1;border-radius:9px;background:#fff;color:#334155;padding:7px 10px;font-size:11px;font-weight:700;cursor:pointer;transition:.15s ease}
.scr-class-toggle:hover{border-color:#94a3b8;background:#f1f5f9}
.scr-class-toggle i{transition:transform .2s ease}
.scr-class-toggle.is-open i{transform:rotate(180deg)}
.scr-class-panel{display:none;margin-top:14px;padding-top:14px;border-top:1px solid #e2e8f0}
.scr-class-panel.is-open{display:grid;gap:8px}
.scr-class-item{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:10px 12px;border-radius:10px;background:#f8fafc;border:1px solid #eef2f7}
.scr-class-info{min-width:0}
.scr-class-name{font-size:12px;font-weight:700;color:#1e293b}
.scr-class-meta{font-size:11px;color:#64748b;margin-top:3px;line-height:1.45}
.scr-class-status{flex:0 0 auto;padding:4px 8px;border-radius:999px;background:#dbeafe;color:#1d4ed8;font-size:10px;font-weight:700}
.scr-class-empty{padding:12px;text-align:center;border:1px dashed #cbd5e1;border-radius:10px;color:#64748b;font-size:12px}
.scr-empty{padding:48px 20px;text-align:center;color:#64748b}
.scr-footer{display:flex;justify-content:flex-end;gap:10px;padding:16px 20px;border-top:1px solid #e2e8f0;background:#f8fafc}
.scr-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:42px;padding:0 18px;border-radius:10px;border:1px solid #cbd5e1;font-size:13px;font-weight:700;text-decoration:none!important;background:#fff;color:#475569;cursor:pointer}
.scr-btn-primary{border-color:var(--primary-color,#8b1e1e);background:var(--primary-color,#8b1e1e);color:#fff!important}
.scr-error{margin:0 20px 16px;padding:12px 14px;border:1px solid #fecaca;border-radius:10px;background:#fef2f2;color:#b91c1c;font-size:13px;font-weight:600}
@media(max-width:768px){.scr-list{grid-template-columns:1fr}.scr-footer{flex-direction:column}.scr-btn{width:100%}.scr-course-main{flex-direction:column}.scr-class-toggle{width:100%;justify-content:center}.scr-class-item{align-items:flex-start;flex-direction:column}}
</style>

@php
    $studentName = $student->ten_hien_thi ?? trim(($student->hodem ?? '') . ' ' . ($student->ten ?? ''));
    $classStatusLabels = [
        'active' => 'Đang hoạt động',
        'dang_dien_ra' => 'Đang diễn ra',
        'sap_mo' => 'Sắp mở',
        'da_ket_thuc' => 'Đã kết thúc',
        'completed' => 'Đã kết thúc',
        'locked' => 'Đã khóa',
        'cancelled' => 'Đã hủy',
    ];
@endphp

<div class="col-md-12 scr-page">
    <x-center.page-header
        title="Đăng ký khóa học"
        :description="'Chọn khóa học cho ' . $studentName . ' (' . $student->masv . ')'"
        icon="book"
    >
        <x-slot:actions>
            <a href="{{ route('ad.center.student.show', ['masv' => $student->masv]) }}" class="center-page-header-btn">
                <i class="fa fa-arrow-left"></i><span>Quay lại</span>
            </a>
        </x-slot:actions>
    </x-center.page-header>

    <form method="POST" action="{{ route('ad.center.student.register_courses', ['masv' => $student->masv]) }}" class="scr-card">
        @csrf

        @error('course_ids')
            <div class="scr-error">{{ $message }}</div>
        @enderror

        @if($courses->isEmpty())
            <div class="scr-empty">
                <i class="fa fa-inbox" style="font-size:28px;margin-bottom:10px;display:block"></i>
                Không có khóa học đang hoạt động để đăng ký.
            </div>
        @else
            <div class="scr-list">
                @foreach($courses as $course)
                    @php
                        $isRegistered = in_array((int) $course->id, $registeredCourseIds, true);
                        $courseClasses = $classesByCourse->get($course->id, collect());
                    @endphp
                    <div class="scr-course{{ $isRegistered ? ' is-registered' : '' }}">
                        <div class="scr-course-main">
                            <label class="scr-course-select">
                                <input
                                    type="checkbox"
                                    name="course_ids[]"
                                    value="{{ $course->id }}"
                                    {{ in_array((int) $course->id, array_map('intval', old('course_ids', [])), true) ? 'checked' : '' }}
                                    {{ $isRegistered ? 'disabled' : '' }}
                                >
                                <span>
                                    <span class="scr-course-name">{{ $course->ten }}</span>
                                    <span class="scr-course-meta">
                                        {{ $course->ma_khoa_hoc ?: 'KH-' . $course->id }}
                                        @if(!empty($course->ngay_bat_dau)) · Từ {{ date('d/m/Y', strtotime($course->ngay_bat_dau)) }} @endif
                                        @if(!empty($course->ngay_ket_thuc)) đến {{ date('d/m/Y', strtotime($course->ngay_ket_thuc)) }} @endif
                                    </span>
                                    @if($isRegistered)<span class="scr-registered">Đã đăng ký</span>@endif
                                </span>
                            </label>
                            <button type="button" class="scr-class-toggle" data-class-toggle="course-classes-{{ $course->id }}" aria-expanded="false">
                                <span>Xem lớp học ({{ $courseClasses->count() }})</span>
                                <i class="fa fa-chevron-down" aria-hidden="true"></i>
                            </button>
                        </div>
                        <div class="scr-class-panel" id="course-classes-{{ $course->id }}">
                            @forelse($courseClasses as $class)
                                <div class="scr-class-item">
                                    <div class="scr-class-info">
                                        <div class="scr-class-name">{{ $class->ten_lop ?: $class->ma_lop }}</div>
                                        <div class="scr-class-meta">
                                            {{ $class->ma_lop ?: 'Lớp #' . $class->id }}
                                            @if(!empty($class->program_name)) · {{ $class->program_name }} @endif
                                            @if(!empty($class->ngay_bat_dau)) · {{ date('d/m/Y', strtotime($class->ngay_bat_dau)) }} @endif
                                            @if(!empty($class->ngay_ket_thuc)) – {{ date('d/m/Y', strtotime($class->ngay_ket_thuc)) }} @endif
                                        </div>
                                    </div>
                                    <span class="scr-class-status">{{ $classStatusLabels[$class->trang_thai] ?? 'Chưa xác định' }}</span>
                                </div>
                            @empty
                                <div class="scr-class-empty">Khóa học chưa có lớp học.</div>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="scr-footer">
            <a href="{{ route('ad.center.student.show', ['masv' => $student->masv]) }}" class="scr-btn">Hủy</a>
            <button type="submit" class="scr-btn scr-btn-primary" {{ $courses->isEmpty() ? 'disabled' : '' }}>
                <i class="fa fa-check"></i> Đăng ký
            </button>
        </div>
    </form>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-class-toggle]').forEach(function (button) {
        button.addEventListener('click', function () {
            let panel = document.getElementById(button.dataset.classToggle);

            if (!panel) {
                return;
            }

            let isOpen = panel.classList.toggle('is-open');
            button.classList.toggle('is-open', isOpen);
            button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            button.querySelector('span').textContent = (isOpen ? 'Ẩn lớp học' : 'Xem lớp học') + ' (' + panel.querySelectorAll('.scr-class-item').length + ')';
        });
    });
});
</script>
@endsection
