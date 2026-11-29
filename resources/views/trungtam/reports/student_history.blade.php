@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('content')
@include('trungtam.reports._layout')
<style>
    .student-history {
        font-family: Inter, system-ui, sans-serif;
    }

    .student-history .center-page-header-btn:disabled {
        cursor: not-allowed;
        background: rgba(255, 255, 255, .20) !important;
        color: #ffffff !important;
        opacity: .82 !important;
    }

    .student-history-table-card,
    .student-history-selection,
    .student-history-stat {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
    }

    .student-history-field label {
        display: block;
        margin-bottom: 6px;
        color: #475569;
        font-size: 12px;
        font-weight: 600;
    }

    .student-history-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 18px;
    }

    .student-history-stat {
        display: flex;
        flex-direction: column;
        padding: 16px 18px;
    }

    .student-history-stat p {
        margin: 0 0 8px;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
    }

    .student-history-stat strong {
        margin-top: auto;
        color: #0f172a;
        font-size: 26px;
    }

    .student-history-stat--brand strong {
        color: var(--primary-color, #1E3A8A);
    }

    .student-history-stat--success strong {
        color: #059669;
    }

    .student-history-stat--info strong {
        color: #2563eb;
    }

    .student-history-table-card {
        overflow-x: auto;
        padding: 0 18px;
    }

    .student-history-class-group + .student-history-class-group {
        border-top: 1px solid #e2e8f0;
    }

    .student-history-class-toggle {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        width: 100%;
        padding: 16px;
        background: #fff;
        color: inherit;
        text-decoration: none;
        transition: background .2s ease;
    }

    .student-history-class-toggle:hover,
    .student-history-class-toggle.is-expanded {
        background: #f8fafc;
        color: inherit;
        text-decoration: none;
    }

    .student-history-class-toggle-meta {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .student-history-class-toggle-meta > i {
        color: #94a3b8;
        transition: transform .2s ease;
    }

    .student-history-class-toggle.is-expanded .student-history-class-toggle-meta > i {
        transform: rotate(180deg);
    }

    .student-history-class-content {
        padding: 0 12px 14px;
        border-top: 1px solid #e2e8f0;
        background: #fff;
    }

    .student-history-child-pagination {
        padding: 0 12px 14px;
    }

    .student-history .scroll-hint-mobile {
        display: none;
        align-items: center;
        gap: 8px;
        width: 100%;
        margin-bottom: 12px;
        padding: 10px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
        color: #64748b;
        font-size: 13px;
        font-weight: 400;
        box-sizing: border-box;
    }

    .student-history .rpt-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 100px;
        height: 28px;
        padding: 0 10px;
        border-radius: 7px;
        box-sizing: border-box;
        font-size: 11px;
        font-weight: 600;
        line-height: 1;
        text-align: center;
    }

    .student-history-table {
        width: 100%;
        min-width: 960px;
        border-collapse: collapse;
    }

    .student-history-table th {
        padding: 14px 12px;
        border-bottom: 2px solid #e2e8f0;
        color: #64748b;
        font-size: 11px;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .student-history-table td {
        padding: 14px 12px;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
        font-size: 13px;
    }

    .student-history-table tr:last-child td {
        border-bottom: 0;
    }

    .student-history-table tr:hover td {
        background: #f8fafc;
    }

    .student-history-class-row td {
        padding: 13px 16px;
        border-top: 1px solid #dbe4ee;
        border-bottom: 1px solid #dbe4ee;
        background: #f8fafc;
    }

    .student-history-class-row:first-child td {
        border-top: 0;
    }

    .student-history-class-row:hover td {
        background: #f8fafc !important;
    }

    .student-history-class-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .student-history-class-title {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: #0f172a;
        font-size: 14px;
        font-weight: 800;
    }

    .student-history-class-title i {
        color: #64748b;
    }

    .student-history-class-title small {
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
    }

    .student-history-class-count {
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
    }

    .student-history-teacher-row td {
        background: #fff;
        color: #475569;
    }

    .student-history-child-cell {
        padding-left: 28px !important;
    }

    .student-history-role {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-width: 82px;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
    }

    .student-history-role i {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #e2e8f0;
        color: #475569;
        font-size: 9px;
        line-height: 18px;
        text-align: center;
    }

    .student-history-name {
        color: #0f172a;
        font-weight: 700;
    }

    .student-history .ch-col-nowrap {
        white-space: nowrap;
    }

    .student-history-progress {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .student-history-progress i {
        width: 76px;
        height: 7px;
        border-radius: 99px;
        background: #dc2626;
    }

    .student-history-progress--medium i {
        background: #f59e0b;
    }

    .student-history-progress--high i {
        background: #059669;
    }

    .student-history-empty {
        padding: 54px 20px;
        color: #64748b;
        text-align: center;
    }

    .student-history-empty i {
        display: block;
        margin-bottom: 10px;
        color: #94a3b8;
        font-size: 30px;
    }

    .student-history-error {
        display: none;
        margin: 10px;
        padding: 10px 12px;
        border: 1px solid #fecaca;
        border-radius: 10px;
        background: #fef2f2;
        color: #b91c1c;
    }

    .student-history-loading {
        opacity: .58;
        pointer-events: none;
    }

    .student-history > .ctr-empty-state {
        display: block !important;
    }

    .student-history-list-primary,
    .student-history-list-secondary {
        display: block;
    }

    .student-history-list-primary {
        color: #0f172a;
        font-weight: 500;
    }

    .student-history-list-secondary {
        margin-top: 3px;
        color: #64748b;
        font-size: 11px;
    }

    .student-history-list-number {
        color: #0f172a;
        font-weight: 400;
        white-space: nowrap;
    }

    .student-history-list-emphasis {
        font-weight: 700;
    }

    .student-history-list-progress {
        display: inline-flex;
        align-items: center;
        min-width: 58px;
        padding: 5px 9px;
        border-radius: 7px;
        background: #f1f5f9;
        color: #334155;
        font-size: 11px;
        font-weight: 700;
    }

    .student-history-list-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 34px;
        padding: 0 12px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        background: #fff;
        color: #475569;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }

    .student-history-list-action:hover {
        border-color: #94a3b8;
        background: #f8fafc;
        color: #0f172a;
        text-decoration: none;
    }

    .student-history .center-data-table-wrap,
    .student-history .student-history-class-table,
    .student-history .student-history-class-table tbody,
    .student-history .student-history-class-table tbody tr,
    .student-history .student-history-class-table tbody td {
        background: #fff !important;
    }

    .student-history .student-history-class-table tbody tr:hover td {
        background: #f8fafc !important;
    }

    .student-history .student-history-class-table tbody td {
        color: #334155;
        font-weight: 400;
    }

    @media (min-width: 1500px) {
        #studentHistoryForm.center-filter-bar--spacious:not(.is-collapsed) .center-filter-content {
            grid-template-columns:
                minmax(145px, 1.25fr)
                minmax(135px, 1.1fr)
                minmax(112px, .8fr)
                minmax(112px, .8fr)
                minmax(125px, .95fr)
                auto;
            gap: 10px;
            padding: 16px;
        }

        #studentHistoryForm .center-filter-actions {
            align-self: end;
            grid-column: auto;
            justify-content: flex-end;
            white-space: nowrap;
        }

        #studentHistoryForm .center-filter-btn-submit {
            padding: 0 14px;
        }

        #studentHistoryForm .center-filter-btn-reset {
            padding: 0 12px;
        }

        #studentHistoryError {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 991px) {
        .student-history-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

    }

    @media (max-width: 767px) {
        .student-history .scroll-hint-mobile {
            display: flex;
        }

        .student-history-selection {
            flex-direction: column;
            gap: 7px;
        }
    }
</style>
<div id="studentHistoryReport" class="student-history">
    @php
        $studentOptions = collect($students ?? [])->map(function ($studentOption): array {
            return [
                'value' => (string)$studentOption->masv,
                'label' => $studentOption->masv . ' - ' . trim((string)$studentOption->ho_ten),
            ];
        });

        if ($student && !$studentOptions->contains('value', (string)$student->masv)) {
            $studentOptions->prepend([
                'value' => (string)$student->masv,
                'label' => $student->masv . ' - ' . $student->ho_ten,
            ]);
        }

        $studentOptions = $studentOptions->values()->all();
        $classOptions = $class ? [[
            'value' => (string)$class->id,
            'label' => $class->ten_lop,
        ]] : [];
        $teacherOptions = collect($teachers ?? [])->map(function ($teacherOption): array {
            $teacherName = trim((string)$teacherOption->hodem . ' ' . (string)$teacherOption->ten);

            return [
                'value' => (string)$teacherOption->id,
                'label' => $teacherName ?: (string)$teacherOption->email,
            ];
        })->all();
    @endphp
    <x-center.page-header title="Lịch sử học tập học viên" description="Theo dõi bài học, buổi học trực tuyến và thời lượng tham gia thực tế theo lớp" icon="fa-history">
        <x-slot:actions>
            <button class="center-page-header-btn" type="submit" form="studentHistoryForm" name="export" value="xlsx" title="Xuất dữ liệu báo cáo ra Excel">
                <i class="fa fa-file-excel-o"></i><span>Xuất Excel</span>
            </button>
        </x-slot:actions>
    </x-center.page-header>

    <div class="student-history-stats">
        <div class="student-history-stat student-history-stat--brand">
            <p>Bản ghi học tập</p>
            <strong>{{ number_format($stats['total']) }}</strong>
        </div>
        <div class="student-history-stat student-history-stat--success">
            <p>Tiến độ trung bình</p>
            <strong>{{ number_format($stats['avg_progress']) }}%</strong>
        </div>
        <div class="student-history-stat student-history-stat--info">
            <p>Buổi tham gia</p>
            <strong>{{ number_format($stats['participation_sessions']) }}</strong>
        </div>
        <div class="student-history-stat">
            <p>Giờ tham gia thực tế</p>
            <strong>{{ number_format($stats['participation_hours'], 2) }}</strong>
        </div>
    </div>

    <x-center.filter-bar
        id="studentHistoryForm"
        action="{{ route('ad.center.report.studentHistory') }}"
        title="Bộ lọc"
        search-name=""
        :reset-url="route('ad.center.report.studentHistory')"
        layout="spacious"
    >
        <x-slot:fields>
            <div class="student-history-field">
                <label for="studentHistoryStudent">Học viên</label>
                <x-center.searchable-select
                    id="studentHistoryStudent"
                    name="masv"
                    :options="$studentOptions"
                    :selected="(string)($filters['masv'] ?? '')"
                    placeholder="Tìm mã hoặc tên học viên"
                    search-placeholder="Nhập mã hoặc tên học viên..."
                />
            </div>
            <div class="student-history-field">
                <label for="studentHistoryClass">Lớp học</label>
                <x-center.searchable-select
                    id="studentHistoryClass"
                    name="lhp_id"
                    :options="$classOptions"
                    :selected="(string)($filters['lhp_id'] ?? '')"
                    placeholder="Tất cả lớp học"
                    search-placeholder="Tìm lớp học..."
                />
            </div>
            <div class="student-history-field">
                <label for="studentHistoryFrom">Từ ngày</label>
                <x-center.form-date id="studentHistoryFrom" name="from" :value="$filters['from'] ?? null" />
            </div>
            <div class="student-history-field">
                <label for="studentHistoryTo">Đến ngày</label>
                <x-center.form-date id="studentHistoryTo" name="to" :value="$filters['to'] ?? null" />
            </div>
            <div class="student-history-field">
                <label for="studentHistoryTeacher">Giảng viên</label>
                <x-center.searchable-select
                    id="studentHistoryTeacher"
                    name="gv_id"
                    :options="$teacherOptions"
                    :selected="(string)($filters['gv_id'] ?? '')"
                    placeholder="Tất cả giảng viên"
                    search-placeholder="Nhập tên giảng viên..."
                />
            </div>
            <div id="studentHistoryError" class="student-history-error"></div>
        </x-slot:fields>
        <x-slot:actions>
            <button class="center-filter-btn-submit" type="submit"><i class="fa fa-filter"></i>Lọc</button>
            <a class="center-filter-btn-reset" href="{{ route('ad.center.report.studentHistory') }}"><i class="fa fa-refresh"></i>Đặt lại</a>
        </x-slot:actions>
    </x-center.filter-bar>

    <style>
        .student-history-stats {
            align-items: stretch;
        }

        .student-history-stat {
            display: flex;
            flex-direction: column;
        }

        .student-history-stat strong {
            margin-top: auto;
        }

        #studentHistoryForm .center-ss__button,
        #studentHistoryForm .center-form-select__button,
        #studentHistoryForm .student-history-field input:not(.center-ss__search-input),
        #studentHistoryForm .center-filter-actions > * {
            height: 42px !important;
            min-height: 42px !important;
            max-height: 42px !important;
        }

        #studentHistoryForm .student-history-field {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        #studentHistoryForm .student-history-field > label {
            display: block;
            height: 14px;
            margin: 0 0 6px !important;
            overflow: hidden;
            color: #475569;
            font-size: 12px;
            font-weight: 600;
            line-height: 14px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        #studentHistoryForm .center-filter-actions {
            align-self: start !important;
            align-items: center !important;
            height: 42px;
            margin-top: 20px !important;
            padding: 0 !important;
        }

        #studentHistoryForm .center-ss__button:focus,
        #studentHistoryForm .center-ss.is-open .center-ss__button,
        #studentHistoryForm .center-form-select__button:focus,
        #studentHistoryForm .center-form-select.is-open .center-form-select__button,
        #studentHistoryForm .center-form-date-visible:focus,
        #studentHistoryForm input:focus {
            border-color: #94a3b8 !important;
            box-shadow: 0 0 0 3px rgba(148, 163, 184, .15) !important;
            background-color: #fff !important;
            outline: none !important;
        }

        @media (min-width: 768px) and (max-width: 1499px) {
            #studentHistoryForm .center-filter-actions {
                grid-column: auto !important;
                justify-self: end !important;
                justify-content: flex-end !important;
                width: auto !important;
                height: 42px !important;
                margin-top: 20px !important;
            }
        }
    </style>

    <div class="scroll-hint-mobile">
        <span aria-hidden="true">↔</span> Cuộn ngang để xem toàn bộ thông tin bảng
    </div>

    @if($classGroups->isEmpty())
        <x-center.empty-state
            icon="fa-inbox"
            title="Không có dữ liệu trong khoảng thời gian đã chọn."
            description="Thử thay đổi điều kiện lọc để xem dữ liệu lịch sử học tập."
        />
    @else
        <x-center.data-table
            min-width="1050"
            layout="auto"
            label="Danh sách lớp có lịch sử học tập"
            table-class="student-history-class-table"
        >
            <x-slot:head>
                <tr>
                    <th>#</th>
                    <th>Lớp học</th>
                    <th>Giảng viên</th>
                    <th>Số học viên</th>
                    <th>Tiến độ TB</th>
                    <th>Số lượng bản ghi</th>
                    <th>Thao tác</th>
                </tr>
            </x-slot:head>
            @foreach($classGroups as $classGroup)
                @php
                    $teacherName = trim((string)($classGroup->teacher_name ?? ''));
                    $detailUrl = route('ad.center.report.studentHistory.class', ['classId' => $classGroup->class_id]);
                @endphp
                <tr>
                    <td>{{ $classGroups->firstItem() + $loop->index }}</td>
                    <td>
                        <span class="student-history-list-primary student-history-list-emphasis">{{ $classGroup->class_name }}</span>
                        <span class="student-history-list-secondary">{{ $classGroup->class_code ?: 'Chưa có mã lớp' }}</span>
                    </td>
                    <td>
                        <span class="student-history-list-primary student-history-list-emphasis">{{ $teacherName ?: 'Chưa phân công' }}</span>
                    </td>
                    <td><span class="student-history-list-number">{{ number_format((int)$classGroup->student_count) }}</span></td>
                    <td><span class="student-history-list-progress">{{ number_format((int)$classGroup->avg_progress) }}%</span></td>
                    <td><span class="student-history-list-number">{{ number_format((int)$classGroup->history_count) }}</span></td>
                    <td>
                        <a class="student-history-list-action" href="{{ $detailUrl }}">
                            <i class="fa fa-eye"></i>Xem lịch sử
                        </a>
                    </td>
                </tr>
            @endforeach
        </x-center.data-table>
    @endif

    @if($classGroups->hasPages())
        <x-center.pagination
            :paginator="$classGroups"
            :query="request()->query()"
            item-label="lớp học"
        />
    @endif
</div>

@section('scripts')
@parent
<script>
    const initializeStudentHistorySelectors = function () {
        const form = document.getElementById('studentHistoryForm');
        const studentSelect = document.getElementById('studentHistoryStudent');
        const classSelect = document.getElementById('studentHistoryClass');
        const error = document.getElementById('studentHistoryError');
        const studentPicker = studentSelect.closest('[data-center-searchable-select]');
        const studentButton = studentPicker.querySelector('.center-ss__button');
        const studentSearch = studentPicker.querySelector('.center-ss__search-input');
        let studentTimer;
        let studentRequest;

        const syncSelect = function (select) {
            if (select.closest('[data-center-searchable-select]')) {
                window.CenterSearchableSelect.sync(select);

                return;
            }

            window.CenterFormSelect.sync(select);
        };

        const setPickerDisabled = function (select, disabled) {
            const picker = select.closest('[data-center-searchable-select], [data-center-form-select]');
            const button = picker.querySelector('.center-ss__button, .center-form-select__button');

            select.disabled = disabled;
            button.disabled = disabled;
            button.setAttribute('aria-disabled', String(disabled));
        };

        const setOptions = function (select, options, placeholder, selectedValue) {
            select.innerHTML = '';
            select.appendChild(new Option(placeholder, ''));

            options.forEach(function (option) {
                select.appendChild(new Option(option.text, option.id, false, String(option.id) === String(selectedValue || '')));
            });

            syncSelect(select);
        };

        const showError = function (message) {
            error.textContent = message;
            error.style.display = 'block';
        };

        const loadClasses = function (studentCode) {
            fetch('{{ route('ad.center.report.studentHistory.classes') }}?masv=' + encodeURIComponent(studentCode), {
                headers: {'X-Requested-With': 'XMLHttpRequest'}
            })
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error();
                    }

                    return response.json();
                })
                .then(function (response) {
                    setOptions(classSelect, response.data || [], 'Tất cả lớp học', classSelect.value);
                    setPickerDisabled(classSelect, false);
                })
                .catch(function () {
                    showError('Không thể tải danh sách lớp. Vui lòng thử lại.');
                });
        };

        const loadStudents = function (keyword) {
            if (studentRequest) {
                studentRequest.abort();
            }

            studentRequest = new AbortController();
            fetch('{{ route('ad.center.report.studentHistory.students') }}?q=' + encodeURIComponent(keyword), {
                headers: {'X-Requested-With': 'XMLHttpRequest'},
                signal: studentRequest.signal
            })
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error();
                    }

                    return response.json();
                })
                .then(function (response) {
                    setOptions(studentSelect, response.data || [], 'Tìm mã hoặc tên học viên');
                })
                .catch(function (requestError) {
                    if ('AbortError' !== requestError.name) {
                        showError('Không thể tải danh sách học viên. Vui lòng thử lại.');
                    }
                });
        };

        studentButton.addEventListener('click', function () {
            if (studentSelect.options.length <= 1) {
                loadStudents('');
            }
        });

        studentSearch.addEventListener('input', function () {
            const keyword = studentSearch.value.trim();
            clearTimeout(studentTimer);

            if (!keyword) {
                loadStudents('');

                return;
            }

            studentTimer = setTimeout(function () {
                loadStudents(keyword);
            }, 350);
        });

        studentSelect.addEventListener('change', function () {
            error.style.display = 'none';
            loadClasses(studentSelect.value);
        });

        form.addEventListener('submit', function (event) {
            if ('xlsx' === event.submitter?.value) {
                return;
            }

            form.classList.add('student-history-loading');
            form.setAttribute('aria-busy', 'true');
        });

        setPickerDisabled(classSelect, false);
        loadClasses(studentSelect.value);
    };

    if ('loading' === document.readyState) {
        document.addEventListener('DOMContentLoaded', initializeStudentHistorySelectors);
    } else {
        initializeStudentHistorySelectors();
    }
</script>
@endsection
@stop
