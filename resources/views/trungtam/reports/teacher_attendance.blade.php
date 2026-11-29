@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('title', $teacherAttendanceTitle)
@section('content')
<div id="teacherAttendanceReport" class="teacher-attendance-page col-md-12" aria-busy="false">
    <style>
        .teacher-attendance-page { color: #0f172a; font-family: Inter, system-ui, -apple-system, sans-serif; max-width: 100%; padding-bottom: 36px; }
        .teacher-attendance-page .ta-panel { overflow: hidden; position: relative; }
        .teacher-attendance-page .ta-scroll-hint { margin: 0 0 12px; }
        .teacher-attendance-page .ta-scroll-hint.is-visible { display: flex; }
        .teacher-attendance-page .ta-table { min-width: 2180px; }
        .teacher-attendance-page .ta-table th { text-align: center; white-space: normal; line-height: 1.35; overflow-wrap: normal; }
        .teacher-attendance-page .ta-table th:nth-child(2), .teacher-attendance-page .ta-table th:nth-child(3) { text-align: left; }
        .teacher-attendance-page .ta-table td { text-align: center; white-space: nowrap; }
        .teacher-attendance-page .ta-table th + th, .teacher-attendance-page .ta-table td + td { border-left: 1px solid #eef2f7; }
        .teacher-attendance-page .ta-table tbody tr:hover td { background: #fafafa; }
        .teacher-attendance-page .ta-table td:nth-child(2), .teacher-attendance-page .ta-table td:nth-child(3) { text-align: left; }
        .teacher-attendance-page .ta-table th:nth-child(1) { width: 60px; }
        .teacher-attendance-page .ta-table th:nth-child(2) { width: 250px; }
        .teacher-attendance-page .ta-table th:nth-child(3) { width: 340px; }
        .teacher-attendance-page .ta-table th:nth-child(4) { width: 150px; }
        .teacher-attendance-page .ta-table th:nth-child(5) { width: 175px; }
        .teacher-attendance-page .ta-table th:nth-child(n+6) { width: 145px; }
        .teacher-attendance-page .ta-table th:nth-child(n+8) { width: 155px; padding-left: 16px; padding-right: 16px; }
        .teacher-attendance-page .ta-table th:last-child { width: 130px; }
        .teacher-attendance-page .ta-primary-text { color: #0f172a; font-weight: 700; }
        .teacher-attendance-page .ta-secondary-text { color: #64748b; font-size: 11.5px; margin-top: 3px; }
        .teacher-attendance-page .ta-truncate { display: block; max-width: 100%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .teacher-attendance-page .ta-duration { color: #0f766e; font-weight: 700; }
        .teacher-attendance-page .ta-source { color: #64748b; font-size: 10.5px; margin-top: 3px; }
        .teacher-attendance-page .ta-badge { align-items: center; border-radius: 999px; display: inline-flex; font-size: 11.5px; font-weight: 700; justify-content: center; min-width: 30px; padding: 4px 9px; }
        .teacher-attendance-page .ta-badge--success { background: #dcfce7; color: #166534; }
        .teacher-attendance-page .ta-badge--danger { background: #fee2e2; color: #991b1b; }
        .teacher-attendance-page .ta-badge--muted { background: #f1f5f9; color: #475569; }
        .teacher-attendance-page .center-stat-number { white-space: nowrap; font-variant-numeric: tabular-nums; }
        .teacher-attendance-page .ta-error { align-items: center; background: #fef2f2; border: 1px solid #fecaca; border-radius: 12px; color: #b91c1c; display: flex; font-size: 13px; font-weight: 600; gap: 9px; margin-bottom: 16px; padding: 12px 14px; }
        .teacher-attendance-page .ta-error[hidden] { display: none; }
        .teacher-attendance-page .ta-loading { align-items: center; background: rgba(255, 255, 255, .82); color: var(--primary-color, #1E3A8A); display: none; font-size: 14px; font-weight: 700; inset: 0; justify-content: center; position: absolute; z-index: 20; }
        .teacher-attendance-page[aria-busy="true"] .ta-loading { display: flex; }
        .teacher-attendance-page .ctr-empty-state { border: 0 !important; margin: 0 !important; }
        .teacher-attendance-page .ta-date-filter-field { position: relative; }
        .teacher-attendance-page .ta-date-error { color: #b91c1c; display: none; font-size: 11px; line-height: 1.3; margin-top: 4px; }
        .teacher-attendance-page .ta-date-error.is-visible { display: block; }
        .teacher-attendance-page .ta-date-filter-field.has-error .center-form-date-visible { border-color: #ef4444 !important; box-shadow: 0 0 0 3px rgba(239, 68, 68, .12) !important; }
        .teacher-attendance-page #teacher-attendance-filter.has-date-error { margin-bottom: 38px; }
        .teacher-attendance-page .ta-request-error { margin: 0 0 16px; }
        .teacher-attendance-page .center-filter-fields > .ta-filter-field { flex: 1 1 180px !important; max-width: 250px !important; min-width: 150px !important; }
        .teacher-attendance-page .center-filter-fields > .ta-filter-field--wide { flex-basis: 230px !important; max-width: 300px !important; }
        .global-rate-modal-dialog { max-width: 780px !important; width: calc(100% - 30px) !important; margin: 1.75rem auto !important; }
        .global-rate-cards-grid { display: grid !important; grid-template-columns: 1fr 1fr !important; gap: 16px !important; margin-bottom: 20px !important; }
        @media (max-width: 680px) {
            .global-rate-cards-grid { grid-template-columns: 1fr !important; }
        }
        .rate-input-group {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            align-items: stretch !important;
            height: 42px !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px !important;
            background: #fff !important;
            overflow: hidden !important;
            box-shadow: 0 1px 2px rgba(0,0,0,0.04) !important;
            transition: border-color 0.15s ease, box-shadow 0.15s ease !important;
        }
        .rate-input-group:focus-within {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15) !important;
        }
        .rate-input-control {
            flex: 1 1 auto !important;
            width: 100% !important;
            min-width: 0 !important;
            height: 100% !important;
            border: none !important;
            outline: none !important;
            background: #fff !important;
            padding: 0 14px !important;
            font-size: 15px !important;
            font-weight: 800 !important;
            color: #0f172a !important;
            box-shadow: none !important;
            margin: 0 !important;
            -moz-appearance: textfield !important;
        }
        .rate-input-control::-webkit-outer-spin-button,
        .rate-input-control::-webkit-inner-spin-button {
            -webkit-appearance: none !important;
            margin: 0 !important;
        }
        .rate-spin-buttons {
            display: flex !important;
            flex-direction: column !important;
            width: 26px !important;
            flex-shrink: 0 !important;
            border-left: 1px solid #e2e8f0 !important;
            background: #f8fafc !important;
        }
        .btn-rate-spin {
            flex: 1 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            border: none !important;
            background: transparent !important;
            padding: 0 !important;
            margin: 0 !important;
            color: #64748b !important;
            font-size: 9px !important;
            cursor: pointer !important;
            line-height: 1 !important;
            transition: background-color 0.1s ease, color 0.1s ease !important;
        }
        .btn-rate-spin:hover {
            background: #e2e8f0 !important;
            color: #0f172a !important;
        }
        .btn-rate-spin:active {
            background: #cbd5e1 !important;
        }
        .btn-rate-spin-up {
            border-bottom: 1px solid #e2e8f0 !important;
        }
        .rate-input-suffix {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            background: #f1f5f9 !important;
            border-left: 1px solid #e2e8f0 !important;
            padding: 0 14px !important;
            font-size: 12.5px !important;
            font-weight: 600 !important;
            color: #475569 !important;
            white-space: nowrap !important;
            flex-shrink: 0 !important;
            user-select: none !important;
        }
        @media (max-width: 767.98px) {
            .teacher-attendance-page { padding-left: 0; padding-right: 0; }
            .teacher-attendance-page .center-stat-number { font-size: clamp(15px, 4.8vw, 18px) !important; letter-spacing: -.2px; }
            .teacher-attendance-page .center-filter-fields > .ta-filter-field { flex: 0 0 auto !important; }
            .teacher-attendance-page .center-filter-fields > .ta-filter-field, .teacher-attendance-page .center-filter-fields > .ta-filter-field--wide { max-width: 100% !important; width: 100% !important; }
        }
    </style>

    <x-center.page-header :title="$teacherAttendanceTitle" :description="$teacherAttendanceSubtitle" icon="calendar-check-o" :badge="$rows->total()">
        <x-slot:actions>
            <button type="button" class="center-page-header-btn" id="btnOpenGlobalRateModal" style="background:#1E3A8A;color:#fff;border-color:#1E3A8A;cursor:pointer">
                <i class="fa fa-sliders" aria-hidden="true"></i><span>Điều chỉnh chung</span>
            </button>
            <a id="teacherAttendanceExport" class="center-page-header-btn" href="{{ request()->fullUrlWithQuery(['export' => $teacherAttendanceExportType, 'page' => null]) }}">
                <i class="fa fa-download" aria-hidden="true"></i><span>{{ $teacherAttendanceExportLabel }}</span>
            </a>
        </x-slot:actions>
    </x-center.page-header>


    @if($loadError)
        <div class="ta-error" role="alert"><i class="fa fa-exclamation-triangle" aria-hidden="true"></i><span>{{ $loadError }}</span></div>
    @endif

    <x-center.stat-cards :items="[
        ['label' => 'Phân công lớp', 'count' => $summary['total_classes'], 'icon' => 'fa-users', 'type' => 'primary'],
        ['label' => 'Buổi hoàn thành', 'count' => $summary['total_completed'], 'icon' => 'fa-check-circle', 'type' => 'success'],
        ['label' => 'Buổi thất bại', 'count' => $summary['total_failed'], 'icon' => 'fa-exclamation-circle', 'type' => 'danger'],
        ['label' => 'Thời lượng theo lịch', 'count' => $summary['scheduled_duration'], 'icon' => 'fa-calendar', 'type' => 'info'],
        ['label' => 'Thời lượng thực tế', 'count' => $summary['actual_duration'], 'icon' => 'fa-clock-o', 'type' => 'purple'],
    ]" />

    <x-center.filter-bar id="teacher-attendance-filter" :action="route('ad.center.report.teacherAttendance')" method="GET" title="Bộ lọc báo cáo" :search-name="'search'" search-label="Tìm kiếm" :search-value="$filters['search'] ?? ''" :search-placeholder="$teacherAttendanceSearchPlaceholder" :reset-url="route('ad.center.report.teacherAttendance')">
        <x-slot:fields>
            <div class="ta-filter-field ta-filter-field--wide">
                <label class="center-filter-label">Giảng viên</label>
                <x-center.searchable-select id="teacher-attendance-gv" name="gv_id" :options="$teacherOptions" :selected="(string)($filters['gv_id'] ?? '')" placeholder="Tất cả giảng viên" search-placeholder="Tìm tên, email hoặc mã GV..." />
            </div>
            <div class="ta-filter-field ta-filter-field--wide">
                <label class="center-filter-label">Lớp học</label>
                <x-center.searchable-select id="teacher-attendance-class" name="lhp_id" :options="$classOptions" :selected="(string)($filters['lhp_id'] ?? '')" placeholder="Tất cả lớp học" search-placeholder="Tìm mã hoặc tên lớp..." />
            </div>
            <div class="ta-filter-field ta-date-filter-field" data-date-field="from">
                <label class="center-filter-label">Từ ngày</label>
                <x-center.form-date id="teacher-attendance-from" name="from" :value="$filters['from'] ?? ''" :max="$filters['to'] ?? null" />
                <div class="ta-date-error" data-date-error-for="from" role="alert"></div>
            </div>
            <div class="ta-filter-field ta-date-filter-field" data-date-field="to">
                <label class="center-filter-label">Đến ngày</label>
                <x-center.form-date id="teacher-attendance-to" name="to" :value="$filters['to'] ?? ''" :min="$filters['from'] ?? null" />
                <div class="ta-date-error" data-date-error-for="to" role="alert"></div>
            </div>
        </x-slot:fields>
    </x-center.filter-bar>

    <div class="ta-error ta-request-error" data-teacher-attendance-request-error role="alert" hidden>
        <i class="fa fa-exclamation-triangle" aria-hidden="true"></i><span></span>
    </div>

    <section class="center-data-table-panel ta-panel" aria-live="polite">
        <div class="ta-loading"><i class="fa fa-spinner fa-spin" aria-hidden="true"></i>&nbsp; Đang tải dữ liệu...</div>
        <div class="center-data-table-panel-head">
            <div><strong class="center-data-table-panel-title">Chi tiết chấm công giảng viên</strong><span class="center-data-table-panel-meta">Thời lượng lịch và thực tế được tách riêng, tổng hợp trên toàn bộ kết quả lọc.</span></div>
        </div>

        @if($rows->isEmpty())
            <x-center.empty-state id="teacherAttendanceEmpty" icon="fa-calendar-times-o" :title="$teacherAttendanceEmptyMessage" description="Thử thay đổi khoảng ngày hoặc điều kiện lọc để xem dữ liệu." style="display: block;" />
        @else
            <div class="center-data-table-scroll-hint ta-scroll-hint" data-teacher-attendance-scroll-hint role="status"><i class="fa fa-arrows-h" aria-hidden="true"></i><span>Cuộn ngang để xem toàn bộ thông tin bảng</span></div>
            <x-center.data-table min-width="2180" layout="fixed" label="Danh sách chấm công giảng viên" table-class="ta-table" wrapper-class="ta-table-wrap" data-teacher-attendance-table-scroll>
                <x-slot:head><tr>@foreach($teacherAttendanceTableColumns as $column)<th>{{ $column }}</th>@endforeach</tr></x-slot:head>
                @foreach($rows as $index => $row)
                    <tr>
                        <td>{{ $rows->firstItem() + $index }}</td>
                        <td><div class="ta-primary-text ta-truncate" title="{{ $row->teacher_name }}">{{ $row->teacher_name }}</div><div class="ta-secondary-text ta-truncate" title="{{ $row->teacher_code }} · {{ $row->email_gv ?: 'Chưa có email' }}">{{ $row->teacher_code }} · {{ $row->email_gv ?: 'Chưa có email' }}</div></td>
                        <td><div class="ta-primary-text ta-truncate" title="{{ $row->ten_lop }}">{{ $row->ten_lop }}</div><div class="ta-secondary-text ta-truncate" title="{{ $row->class_code }} · {{ number_format($row->tong_buoi) }} buổi lịch">{{ $row->class_code }} · {{ number_format($row->tong_buoi) }} buổi lịch</div></td>
                        <td><span class="ta-duration">{{ $row->scheduled_duration_label }}</span></td>
                        <td><span class="ta-duration">{{ $row->actual_duration_label }}</span><div class="ta-source">{{ $row->actual_duration_source }}</div></td>
                        <td><span class="ta-badge ta-badge--success">{{ (float)$row->so_buoi_hoan_thanh == (int)$row->so_buoi_hoan_thanh ? number_format($row->so_buoi_hoan_thanh) : number_format($row->so_buoi_hoan_thanh, 1) }}</span></td>
                        <td><span class="ta-badge {{ $row->so_buoi_that_bai > 0 ? 'ta-badge--danger' : 'ta-badge--muted' }}">{{ number_format($row->so_buoi_that_bai) }}</span></td>
                        <td>{{ number_format($row->gv_vao_hv_khong_vao) }}</td>
                        <td>{{ number_format($row->gv_khong_vao) }}</td>
                        <td>{{ number_format($row->hv_nghi_dung) }}</td>
                        <td>{{ number_format($row->hv_nghi_sai) }}</td>
                        <td>{{ number_format($row->gv_nghi_dung) }}</td>
                        <td>{{ number_format($row->gv_nghi_sai) }}</td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-primary btn-adjust-attendance"
                                data-gv-id="{{ $row->gv_id }}"
                                data-lhp-id="{{ $row->center_lhp_id }}"
                                data-teacher-name="{{ $row->teacher_name }}"
                                data-class-name="{{ $row->ten_lop }}"
                                style="font-size:11.5px;padding:3px 9px;border-radius:6px;border:1px solid #0284c7;color:#0284c7;background:#f0f9ff;cursor:pointer;font-weight:600;display:inline-flex;align-items:center;gap:4px">
                                <i class="fa fa-sliders" aria-hidden="true"></i> Điều chỉnh
                            </button>
                        </td>
                    </tr>
                @endforeach
            </x-center.data-table>
        @endif
    </section>
    @if(!$rows->isEmpty())
        <x-center.pagination :paginator="$rows" :query="request()->query()" :item-label="$teacherAttendancePaginationLabel" />
    @endif

    <div class="modal fade" id="adjustAttendanceModal" tabindex="-1" role="dialog" aria-labelledby="adjustAttendanceModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document" style="max-width:850px">
            <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 20px 40px rgba(0,0,0,.15);overflow:hidden">
                <div class="modal-header" style="position:relative;background:linear-gradient(135deg,#0284c7,#0369a1);color:#fff;padding:16px 56px 16px 22px;display:block;text-align:left">
                    <div style="text-align:left">
                        <h5 class="modal-title" id="adjustAttendanceModalTitle" style="font-weight:800;font-size:16px;margin:0;text-align:left">
                            <i class="fa fa-sliders" aria-hidden="true"></i> Điều chỉnh số buổi tính công
                        </h5>
                        <div id="adjustModalSubtitle" style="font-size:12px;opacity:.9;margin-top:3px;text-align:left"></div>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position:absolute;top:14px;right:18px;margin:0;padding:0;color:#fff;opacity:.9;font-size:24px;line-height:1;border:none;background:none;cursor:pointer;text-shadow:none">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" style="padding:20px 24px;background:#f8fafc">
                    <div style="background:#e0f2fe;border:1px solid #bae6fd;border-radius:10px;padding:12px 14px;color:#0369a1;font-size:12.5px;margin-bottom:16px;display:flex;align-items:flex-start;gap:10px">
                        <i class="fa fa-info-circle" style="font-size:16px;margin-top:2px;flex-shrink:0"></i>
                        <div>
                            <strong>Quy tắc điều chỉnh:</strong> Dùng khi giáo viên dạy gộp 2 ca vào 1 buổi hoặc dạy lố giờ. 
                            Số buổi tính công mặc định là <strong>1.00</strong>. Bạn có thể nhập số lẻ (ví dụ: <strong>1.5</strong>, <strong>2.0</strong>) và nhập lý do điều chỉnh để lưu vết.
                        </div>
                    </div>

                    <div id="adjustModalAlert" style="display:none;padding:10px 14px;border-radius:8px;font-size:13px;font-weight:600;margin-bottom:14px"></div>

                    <div id="adjustModalLoading" style="text-align:center;padding:40px 0;color:#0284c7;font-weight:600">
                        <i class="fa fa-spinner fa-spin fa-2x"></i>
                        <div style="margin-top:8px">Đang tải danh sách buổi học...</div>
                    </div>

                    <div id="adjustModalEmpty" style="display:none;text-align:center;padding:36px;color:#64748b;background:#fff;border-radius:12px;border:1px dashed #cbd5e1">
                        <i class="fa fa-calendar-times-o fa-2x" style="color:#94a3b8;margin-bottom:8px"></i>
                        <div>Không tìm thấy buổi học nào trong khoảng thời gian đã lọc.</div>
                    </div>

                    <div id="adjustModalTableWrap" style="display:none;background:#fff;border-radius:12px;border:1px solid #e2e8f0;overflow:hidden">
                        <table class="table" style="margin:0;font-size:12.5px;vertical-align:middle">
                            <thead style="background:#f1f5f9;color:#475569;font-weight:700">
                                <tr>
                                    <th style="width:110px">Ngày học</th>
                                    <th style="width:110px">Giờ học</th>
                                    <th style="width:105px">Trạng thái</th>
                                    <th style="width:130px">Số buổi tính công</th>
                                    <th>Lý do / Ghi chú</th>
                                    <th style="width:85px;text-align:center">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody id="adjustModalTableBody">
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer" style="background:#fff;border-top:1px solid #e2e8f0;padding:12px 24px;display:flex;justify-content:space-between;align-items:center;gap:14px">
                    <span style="font-size:11.5px;color:#64748b;text-align:left;margin-right:auto"><i class="fa fa-clock-o"></i> Lịch sử điều chỉnh được ghi nhận tự động vào hệ thống.</span>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" style="padding:6px 18px;border-radius:8px;font-size:12.5px;font-weight:600">Đóng</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Điều chỉnh chung (Đơn giá JLPT & Kaiwa) -->
    <div class="modal fade" id="globalSalaryRateModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered global-rate-modal-dialog" role="document">
            <div class="modal-content" style="border-radius:20px;border:none;box-shadow:0 24px 54px rgba(0,0,0,0.22);overflow:hidden">
                <!-- Header with Kotora dark red styling -->
                <div class="modal-header" style="background:#1E3A8A;color:#fff;padding:20px 24px 18px;border-bottom:none;position:relative;display:flex;align-items:flex-start">
                    <div style="display:flex;align-items:center;gap:14px;flex:1">
                        <div style="width:38px;height:38px;border-radius:10px;background:rgba(255,255,255,0.14);display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;flex-shrink:0">
                            <i class="fa fa-sliders"></i>
                        </div>
                        <div>
                            <h5 class="modal-title" style="font-weight:700;font-size:18px;margin:0;color:#fff;letter-spacing:-0.2px;line-height:1.25">
                                Cấu hình đơn giá chung (JLPT & Kaiwa)
                            </h5>
                            <div style="font-size:12.5px;color:rgba(255,255,255,0.88);margin-top:4px">
                                Áp dụng tính thù lao dạy lớp JLPT và Kaiwa trên toàn trung tâm
                            </div>
                        </div>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color:#fff;opacity:0.85;font-size:26px;font-weight:300;padding:0;margin:-4px 0 0;line-height:1;text-shadow:none;outline:none">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body" style="padding:22px 24px 12px;background:#fff">
                    <div id="globalRateAlert" style="display:none;padding:11px 16px;border-radius:12px;font-size:13px;font-weight:600;margin-bottom:18px"></div>
                    
                    <div id="globalRateLoading" style="text-align:center;padding:40px 0;color:#1E3A8A">
                        <i class="fa fa-spinner fa-spin fa-2x"></i>
                        <p style="margin-top:10px;font-size:13px;color:#64748b;font-weight:500">Đang tải cấu hình đơn giá...</p>
                    </div>

                    <form id="globalRateForm" style="display:none">
                        <!-- Top Info Banner -->
                        <div style="background:#fef2f2;border-radius:12px;padding:12px 16px;display:flex;align-items:center;gap:12px;margin-bottom:20px">
                            <div style="width:24px;height:24px;border-radius:50%;background:#e11d48;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px;font-family:serif;flex-shrink:0">i</div>
                            <div style="color:#9f1239;font-size:12.5px;line-height:1.45;font-weight:500">
                                Các mức đơn giá này sẽ được sử dụng làm đơn giá mặc định cho toàn trung tâm.<br>
                                Bạn có thể gán riêng cho từng giảng viên tại trang Quản lý Giảng viên.
                            </div>
                        </div>

                        <!-- Two Cards: JLPT & Kaiwa Side by Side in 1 row -->
                        <div class="global-rate-cards-grid">
                            <!-- Card JLPT -->
                            <div style="background:#fff8f8;border:1px solid #fecdd3;border-radius:16px;padding:18px;display:flex;flex-direction:column;gap:12px">
                                <div style="display:flex;align-items:center;gap:12px">
                                    <div style="width:44px;height:44px;border-radius:50%;background:#ffe4e6;display:flex;align-items:center;justify-content:center;font-size:20px;color:#9f1239;flex-shrink:0">
                                        <i class="fa fa-graduation-cap"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight:800;font-size:18px;color:#0f172a;line-height:1.2">JLPT</div>
                                        <div style="font-size:12px;color:#64748b;margin-top:2px">Đơn giá dạy lớp JLPT (VNĐ/giờ)</div>
                                    </div>
                                </div>

                                <div>
                                    <label style="font-size:12px;font-weight:700;color:#1e293b;margin-bottom:6px;display:block">Đơn giá</label>
                                    <div class="rate-input-group">
                                        <input type="text" class="rate-input-control global-rate-formatted-input" id="globalSalaryRateJlptDisplay" value="150,000" autocomplete="off" required>
                                        <input type="hidden" id="globalSalaryRateJlpt" name="salary_rate_jlpt" value="150000">
                                        <div class="rate-spin-buttons">
                                            <button type="button" class="btn-rate-spin btn-rate-spin-up" data-target="#globalSalaryRateJlptDisplay" data-hidden="#globalSalaryRateJlpt" data-step="5000" tabindex="-1" title="Tăng 5.000 VNĐ">
                                                <i class="fa fa-chevron-up"></i>
                                            </button>
                                            <button type="button" class="btn-rate-spin btn-rate-spin-down" data-target="#globalSalaryRateJlptDisplay" data-hidden="#globalSalaryRateJlpt" data-step="-5000" tabindex="-1" title="Giảm 5.000 VNĐ">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </div>
                                        <div class="rate-input-suffix">
                                            VNĐ/giờ
                                        </div>
                                    </div>
                                </div>

                                <div style="background:#fff1f2;border-radius:8px;padding:9px 12px;display:flex;align-items:center;gap:8px">
                                    <i class="fa fa-book" style="color:#be123c;font-size:14px"></i>
                                    <span style="font-size:12px;color:#9f1239;font-weight:500">Áp dụng cho các khóa luyện thi JLPT N5 – N1.</span>
                                </div>

                                <div style="font-size:12px;color:#94a3b8;padding-left:2px">
                                    Ví dụ: Lớp N5, N3, N1,...
                                </div>
                            </div>

                            <!-- Card Kaiwa -->
                            <div style="background:#fffdf5;border:1px solid #fef08a;border-radius:16px;padding:18px;display:flex;flex-direction:column;gap:12px">
                                <div style="display:flex;align-items:center;gap:12px">
                                    <div style="width:44px;height:44px;border-radius:50%;background:#fef9c3;display:flex;align-items:center;justify-content:center;font-size:18px;color:#b45309;flex-shrink:0">
                                        <i class="fa fa-commenting-o"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight:800;font-size:18px;color:#0f172a;line-height:1.2">Kaiwa</div>
                                        <div style="font-size:12px;color:#64748b;margin-top:2px">Đơn giá dạy lớp Kaiwa (VNĐ/giờ)</div>
                                    </div>
                                </div>

                                <div>
                                    <label style="font-size:12px;font-weight:700;color:#1e293b;margin-bottom:6px;display:block">Đơn giá</label>
                                    <div class="rate-input-group">
                                        <input type="text" class="rate-input-control global-rate-formatted-input" id="globalSalaryRateKaiwaDisplay" value="180,000" autocomplete="off" required>
                                        <input type="hidden" id="globalSalaryRateKaiwa" name="salary_rate_kaiwa" value="180000">
                                        <div class="rate-spin-buttons">
                                            <button type="button" class="btn-rate-spin btn-rate-spin-up" data-target="#globalSalaryRateKaiwaDisplay" data-hidden="#globalSalaryRateKaiwa" data-step="5000" tabindex="-1" title="Tăng 5.000 VNĐ">
                                                <i class="fa fa-chevron-up"></i>
                                            </button>
                                            <button type="button" class="btn-rate-spin btn-rate-spin-down" data-target="#globalSalaryRateKaiwaDisplay" data-hidden="#globalSalaryRateKaiwa" data-step="-5000" tabindex="-1" title="Giảm 5.000 VNĐ">
                                                <i class="fa fa-chevron-down"></i>
                                            </button>
                                        </div>
                                        <div class="rate-input-suffix">
                                            VNĐ/giờ
                                        </div>
                                    </div>
                                </div>

                                <div style="background:#fef9c3;border-radius:8px;padding:9px 12px;display:flex;align-items:center;gap:8px">
                                    <i class="fa fa-comment" style="color:#b45309;font-size:13px"></i>
                                    <span style="font-size:12px;color:#92400e;font-weight:500">Áp dụng cho các khóa giao tiếp Kaiwa.</span>
                                </div>

                                <div style="font-size:12px;color:#94a3b8;padding-left:2px">
                                    Ví dụ: Lớp Kaiwa 1:1, Kaiwa nhóm,...
                                </div>
                            </div>
                        </div>

                        <!-- Sync All Teachers Card -->
                        <div style="background:#f0f7ff;border:1px solid #dbeafe;border-radius:16px;padding:18px 20px;margin-bottom:14px">
                            <div style="display:flex;align-items:flex-start;gap:12px">
                                <input type="checkbox" id="syncAllTeachersCheck" name="sync_all_teachers" value="1" style="width:19px;height:19px;accent-color:#2563eb;cursor:pointer;margin-top:1px">
                                <label for="syncAllTeachersCheck" style="font-weight:700;font-size:14px;color:#0f172a;cursor:pointer;margin:0">
                                    Đồng bộ áp dụng cho tất cả giảng viên hiện tại
                                </label>
                            </div>
                            <div style="font-size:12.5px;color:#475569;margin:4px 0 12px 31px">
                                Nếu chọn, toàn bộ giảng viên trong trung tâm sẽ được gán lại 2 mức đơn giá JLPT và Kaiwa này.
                            </div>

                            <div style="background:#dbeafe;border-radius:10px;padding:10px 14px;display:flex;gap:10px;align-items:flex-start">
                                <div style="width:20px;height:20px;border-radius:50%;background:#2563eb;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:11px;font-family:serif;flex-shrink:0;margin-top:1px">i</div>
                                <div style="font-size:12px;color:#1e40af;line-height:1.5">
                                    <div>• Việc đồng bộ sẽ ghi đè đơn giá JLPT và Kaiwa hiện tại của tất cả giảng viên.</div>
                                    <div style="margin-top:2px">• Bạn có thể xem và chỉnh sửa đơn giá riêng cho từng giảng viên tại trang Quản lý Giảng viên.</div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer" style="background:#fff;border-top:none;padding:12px 24px 22px;display:flex;justify-content:flex-end;gap:12px">
                    <button type="button" class="btn" data-dismiss="modal" style="background:#f1f5f9;color:#334155;font-weight:600;font-size:13.5px;padding:8px 24px;border-radius:8px;border:none">
                        Hủy
                    </button>
                    <button type="button" class="btn" id="btnSaveGlobalSalaryRate" style="background:#1E3A8A;color:#fff;font-weight:700;font-size:13.5px;padding:8px 24px;border-radius:8px;border:none;display:inline-flex;align-items:center;gap:6px">
                        <i class="fa fa-check"></i> <span>Lưu cấu hình</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    (function () {
        const sessionsUrl = '{{ route("ad.center.report.teacherAttendance.sessions") }}';
        const adjustUrl = '{{ route("ad.center.report.teacherAttendance.adjust") }}';
        const globalRateGetUrl = '{{ route("ad.center.report.teacherAttendance.globalRate.get") }}';
        const globalRatePostUrl = '{{ route("ad.center.report.teacherAttendance.globalRate.post") }}';

        const csrfToken = '{{ csrf_token() }}';
        let hasAdjusted = false;

        $(document).on('click', '.btn-adjust-attendance', function () {
            const btn = $(this);
            const gvId = btn.data('gv-id');
            const lhpId = btn.data('lhp-id');
            const teacherName = btn.data('teacher-name');
            const className = btn.data('class-name');

            const fromVal = $('#teacher-attendance-from').val() || '';
            const toVal = $('#teacher-attendance-to').val() || '';

            $('#adjustModalSubtitle').text(teacherName + ' · ' + className);
            $('#adjustModalAlert').hide();
            $('#adjustModalLoading').show();
            $('#adjustModalEmpty').hide();
            $('#adjustModalTableWrap').hide();
            $('#adjustModalTableBody').empty();

            $('#adjustAttendanceModal').modal('show');

            $.ajax({
                url: sessionsUrl,
                type: 'GET',
                data: { gv_id: gvId, center_lhp_id: lhpId, from: fromVal, to: toVal },
                success: function (res) {
                    $('#adjustModalLoading').hide();
                    if (!res.sessions || res.sessions.length === 0) {
                        $('#adjustModalEmpty').show();
                        return;
                    }

                    res.sessions.forEach(function (s) {
                        const doneStatuses = ['da_hoc', 'completed', 'da_ket_thuc'];
                        const cancelledStatuses = ['huy', 'da_huy'];
                        const badgeColor = doneStatuses.includes(s.trang_thai) ? 'success' : (cancelledStatuses.includes(s.trang_thai) ? 'danger' : 'warning');
                        const rowHtml = `
                            <tr data-session-id="${s.id}" data-gv-id="${gvId}" data-lhp-id="${lhpId}">
                                <td><strong>${s.ngay_hoc_formatted || s.ngay_hoc}</strong></td>
                                <td>${s.gio_bat_dau && s.gio_ket_thuc ? s.gio_bat_dau + ' - ' + s.gio_ket_thuc : 'Chưa xếp'}</td>
                                <td><span class="badge badge-${badgeColor}">${s.trang_thai_label}</span></td>
                                <td>
                                    <input type="number" class="form-control form-control-sm adjust-so-buoi-input"
                                        value="${s.so_buoi_tinh_cong}" min="0" max="10" step="0.1"
                                        style="width:90px;font-weight:700;text-align:center;border-radius:6px">
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm adjust-ly-do-input"
                                        value="${s.ghi_chu_cham_cong || ''}" placeholder="VD: Gộp 2 ca, dạy bù..."
                                        style="border-radius:6px" maxlength="255">
                                    ${s.dieu_chinh_at ? `<div style="font-size:10px;color:#64748b;margin-top:2px"><i class="fa fa-history"></i> Đã chỉnh: ${s.dieu_chinh_at}</div>` : ''}
                                </td>
                                <td style="text-align:center">
                                    <button type="button" class="btn btn-sm btn-save-session-adjust"
                                        style="font-size:11px;padding:4px 10px;border-radius:6px;font-weight:600;background:var(--primary-color, #1E3A8A);border:1px solid var(--primary-color, #1E3A8A);color:#fff">
                                        <i class="fa fa-check"></i> Lưu
                                    </button>
                                </td>
                            </tr>
                        `;
                        $('#adjustModalTableBody').append(rowHtml);
                    });
                    $('#adjustModalTableWrap').show();
                },
                error: function () {
                    $('#adjustModalLoading').hide();
                    $('#adjustModalAlert').removeClass().addClass('alert alert-danger').text('Không thể tải danh sách buổi học. Vui lòng thử lại.').show();
                }
            });
        });

        $(document).on('click', '.btn-save-session-adjust', function () {
            const btn = $(this);
            const tr = btn.closest('tr');
            const sessionId = tr.data('session-id');
            const gvId = tr.data('gv-id');
            const lhpId = tr.data('lhp-id');
            const soBuoi = tr.find('.adjust-so-buoi-input').val();
            const lyDo = tr.find('.adjust-ly-do-input').val();

            if (soBuoi === '' || isNaN(soBuoi) || parseFloat(soBuoi) < 0) {
                alert('Vui lòng nhập số buổi tính công hợp lệ (>= 0)');
                return;
            }

            btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i>');

            $.ajax({
                url: adjustUrl,
                type: 'POST',
                data: {
                    _token: csrfToken,
                    session_id: sessionId,
                    gv_id: gvId,
                    center_lhp_id: lhpId,
                    so_buoi_dieu_chinh: soBuoi,
                    ly_do: lyDo
                },
                success: function (res) {
                    btn.prop('disabled', false).html('<i class="fa fa-check"></i> Đã lưu');
                    setTimeout(function () {
                        btn.html('<i class="fa fa-check"></i> Lưu');
                    }, 2000);

                    hasAdjusted = true;
                    $('#adjustModalAlert').removeClass().addClass('alert alert-success')
                        .text(res.message || 'Cập nhật thành công!').fadeIn().delay(3000).fadeOut();
                },
                error: function (xhr) {
                    btn.prop('disabled', false).html('<i class="fa fa-check"></i> Lưu');
                    const err = xhr.responseJSON ? xhr.responseJSON.message : 'Có lỗi xảy ra khi lưu.';
                    alert(err);
                }
            });
        });

        $('#adjustAttendanceModal').on('hidden.bs.modal', function () {
            if (hasAdjusted) {
                window.location.reload();
            }
        });

        function parseRawNumber(val) {
            if (!val) return 0;
            const cleaned = String(val).replace(/[^\d.]/g, '');
            return parseFloat(cleaned) || 0;
        }

        $(document).on('click', '.btn-rate-spin', function (e) {
            e.preventDefault();
            const targetDisplay = $($(this).data('target'));
            const targetHidden = $($(this).data('hidden'));
            const step = parseFloat($(this).data('step')) || 5000;
            if (!targetDisplay.length) return;

            let current = parseRawNumber(targetHidden.length && targetHidden.val() ? targetHidden.val() : targetDisplay.val());
            let updated = Math.max(0, current + step);
            if (targetHidden.length) {
                targetHidden.val(updated);
            }
            targetDisplay.val(updated > 0 ? updated.toLocaleString('en-US') : '0');
        });

        $(document).on('keydown', '.rate-input-control', function (e) {
            if (e.key === 'ArrowUp') {
                e.preventDefault();
                $(this).closest('.rate-input-group').find('.btn-rate-spin-up').trigger('click');
            } else if (e.key === 'ArrowDown') {
                e.preventDefault();
                $(this).closest('.rate-input-group').find('.btn-rate-spin-down').trigger('click');
            }
        });

        $(document).on('input', '#globalSalaryRateJlptDisplay', function () {
            const raw = parseRawNumber($(this).val());
            $('#globalSalaryRateJlpt').val(raw);
            $(this).val(raw > 0 ? raw.toLocaleString('en-US') : '');
        });

        $(document).on('input', '#globalSalaryRateKaiwaDisplay', function () {
            const raw = parseRawNumber($(this).val());
            $('#globalSalaryRateKaiwa').val(raw);
            $(this).val(raw > 0 ? raw.toLocaleString('en-US') : '');
        });

        $('#btnOpenGlobalRateModal').on('click', function () {
            $('#globalRateAlert').hide();
            $('#globalRateLoading').show();
            $('#globalRateForm').hide();
            $('#syncAllTeachersCheck').prop('checked', false);
            $('#globalSalaryRateModal').modal('show');

            $.ajax({
                url: globalRateGetUrl,
                type: 'GET',
                success: function (res) {
                    $('#globalRateLoading').hide();
                    if (res && res.rates) {
                        const jlpt = parseFloat(res.rates.salary_rate_jlpt) || 150000;
                        const kaiwa = parseFloat(res.rates.salary_rate_kaiwa) || 180000;
                        $('#globalSalaryRateJlpt').val(jlpt);
                        $('#globalSalaryRateJlptDisplay').val(Math.round(jlpt).toLocaleString('en-US'));
                        $('#globalSalaryRateKaiwa').val(kaiwa);
                        $('#globalSalaryRateKaiwaDisplay').val(Math.round(kaiwa).toLocaleString('en-US'));
                    }
                    $('#globalRateForm').show();
                },
                error: function () {
                    $('#globalRateLoading').hide();
                    $('#globalRateAlert').removeClass().addClass('alert alert-danger').text('Không thể tải cấu hình đơn giá.').show();
                }
            });
        });

        $('#btnSaveGlobalSalaryRate').on('click', function () {
            const btn = $(this);
            const jlptRate = parseRawNumber($('#globalSalaryRateJlptDisplay').val());
            const kaiwaRate = parseRawNumber($('#globalSalaryRateKaiwaDisplay').val());
            const syncAll = $('#syncAllTeachersCheck').is(':checked') ? 1 : 0;

            if (jlptRate <= 0) {
                alert('Vui lòng nhập đơn giá JLPT hợp lệ (> 0)');
                return;
            }
            if (kaiwaRate <= 0) {
                alert('Vui lòng nhập đơn giá Kaiwa hợp lệ (> 0)');
                return;
            }

            btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> <span>Đang lưu...</span>');

            $.ajax({
                url: globalRatePostUrl,
                type: 'POST',
                data: {
                    _token: csrfToken,
                    salary_rate_jlpt: jlptRate,
                    salary_rate_kaiwa: kaiwaRate,
                    sync_all_teachers: syncAll
                },
                success: function (res) {
                    btn.prop('disabled', false).html('<i class="fa fa-check"></i> <span>Lưu cấu hình</span>');
                    $('#globalRateAlert').removeClass().addClass('alert alert-success').text(res.message || 'Đã lưu cấu hình thành công!').show();
                    setTimeout(function () {
                        $('#globalSalaryRateModal').modal('hide');
                        if (syncAll) {
                            window.location.reload();
                        }
                    }, 1200);
                },
                error: function (xhr) {
                    btn.prop('disabled', false).html('<i class="fa fa-check"></i> <span>Lưu cấu hình</span>');
                    const err = xhr.responseJSON ? xhr.responseJSON.message : 'Có lỗi xảy ra khi lưu.';
                    $('#globalRateAlert').removeClass().addClass('alert alert-danger').text(err).show();
                }
            });
        });


        const reportSelector = '#teacherAttendanceReport';
        const formSelector = '#teacher-attendance-filter';
        let activeRequest = null;
        let searchTimer = null;

        function reportElement() { return document.querySelector(reportSelector); }

        function updateScrollHint() {
            const report = reportElement();
            if (!report) return;
            const scroller = report.querySelector('[data-teacher-attendance-table-scroll]');
            const hint = report.querySelector('[data-teacher-attendance-scroll-hint]');
            if (scroller && hint) hint.classList.toggle('is-visible', scroller.scrollWidth > scroller.clientWidth + 1);
        }

        function buildTargetUrl(form) {
            const query = new URLSearchParams(new FormData(form));
            query.delete('page');
            return form.action + (query.toString() ? '?' + query.toString() : '');
        }

        function setDateError(form, field, message) {
            const fieldElement = form.querySelector('[data-date-field="' + field + '"]');
            const errorElement = form.querySelector('[data-date-error-for="' + field + '"]');

            if (!fieldElement || !errorElement) return;

            errorElement.textContent = message || '';
            errorElement.classList.toggle('is-visible', Boolean(message));
            fieldElement.classList.toggle('has-error', Boolean(message));
        }

        function clearDateErrors(form) {
            setDateError(form, 'from', '');
            setDateError(form, 'to', '');
            form.classList.remove('has-date-error');
        }

        function validateDateRange(form) {
            clearDateErrors(form);

            const from = (form.querySelector('[name="from"]')?.value || '').trim();
            const to = (form.querySelector('[name="to"]')?.value || '').trim();

            if (!from || !to || from <= to) return true;

            const message = 'Ngày bắt đầu không được sau ngày kết thúc.';
            setDateError(form, 'from', message);
            setDateError(form, 'to', 'Ngày kết thúc không được trước ngày bắt đầu.');
            form.classList.add('has-date-error');
            return false;
        }

        function showServerValidationErrors(form, errors) {
            clearDateErrors(form);

            ['from', 'to'].forEach(function (field) {
                const messages = errors && errors[field];
                if (Array.isArray(messages) && messages.length) setDateError(form, field, messages[0]);
            });

            if (form.querySelector('.ta-date-error.is-visible')) form.classList.add('has-date-error');
        }

        function showRequestError(message) {
            const report = reportElement();
            const errorElement = report ? report.querySelector('[data-teacher-attendance-request-error]') : null;

            if (!errorElement) return;

            errorElement.querySelector('span').textContent = message;
            errorElement.hidden = false;
        }

        async function loadReport(targetUrl, historyMode) {
            const report = reportElement();
            if (!report) return;
            const form = report.querySelector(formSelector);
            if (activeRequest) activeRequest.abort();
            activeRequest = new AbortController();
            report.setAttribute('aria-busy', 'true');

            try {
                const response = await fetch(targetUrl, {credentials: 'same-origin', headers: {'X-Requested-With': 'XMLHttpRequest'}, signal: activeRequest.signal});
                if (!response.ok) {
                    let message = @json($teacherAttendanceErrorMessage);
                    let payload = null;
                    const contentType = response.headers.get('content-type') || '';

                    if (contentType.includes('application/json')) {
                        payload = await response.json();
                        message = payload.message || message;
                    }

                    const error = new Error(message);
                    error.validationErrors = payload ? payload.errors : null;
                    throw error;
                }

                const nextDocument = new DOMParser().parseFromString(await response.text(), 'text/html');
                const nextReport = nextDocument.querySelector(reportSelector);
                if (!nextReport) throw new Error('Invalid teacher attendance response');

                report.replaceWith(nextReport);
                if ('push' === historyMode) window.history.pushState({teacherAttendance: true}, '', targetUrl);
                if ('replace' === historyMode) window.history.replaceState({teacherAttendance: true}, '', targetUrl);
                initializeReport();
            } catch (error) {
                if ('AbortError' !== error.name) {
                    if (form && error.validationErrors) showServerValidationErrors(form, error.validationErrors);
                    else showRequestError(error.message || @json($teacherAttendanceErrorMessage));
                }
            } finally {
                const currentReport = reportElement();
                if (currentReport) currentReport.setAttribute('aria-busy', 'false');
            }
        }

        function initializeReport() {
            const report = reportElement();
            const form = report ? report.querySelector(formSelector) : null;
            if (!report || !form || 'true' === report.dataset.initialized) return;
            report.dataset.initialized = 'true';

            if (window.CenterSearchableSelect) window.CenterSearchableSelect.initialize(report);
            if (window.CenterFormDate) window.CenterFormDate.initialize(report);

            form.addEventListener('submit', function (event) {
                event.preventDefault();
                if (validateDateRange(form)) loadReport(buildTargetUrl(form), 'push');
            });

            form.querySelectorAll('[name="from"], [name="to"]').forEach(function (input) {
                input.addEventListener('change', function () { validateDateRange(form); });
            });

            const search = form.querySelector('input[name="search"]');
            if (search) {
                search.addEventListener('input', function () {
                    window.clearTimeout(searchTimer);
                    searchTimer = window.setTimeout(function () { loadReport(buildTargetUrl(form), 'replace'); }, 500);
                });
            }

            const reset = form.querySelector('.center-filter-btn-reset');
            if (reset) reset.addEventListener('click', function (event) { event.preventDefault(); loadReport(reset.href, 'push'); });

            report.addEventListener('click', function (event) {
                const paginationLink = event.target.closest('.center-pagination a');
                if (!paginationLink) return;
                event.preventDefault();
                loadReport(paginationLink.href, 'push');
            });

            updateScrollHint();
            window.requestAnimationFrame(updateScrollHint);
        }

        window.addEventListener('resize', updateScrollHint);
        window.addEventListener('popstate', function () { loadReport(window.location.href, null); });
        if ('loading' === document.readyState) document.addEventListener('DOMContentLoaded', initializeReport);
        else initializeReport();
    })();
</script>
@stop
