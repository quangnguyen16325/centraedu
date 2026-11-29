@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('content')
<style>
    .setup-result-page {
        --setup-primary: var(--primary-color, #1E3A8A);
        --setup-primary-dark: var(--primary-dark, #172554);
        --setup-primary-light: var(--primary-light, #3B82F6);
        --setup-text: #1e293b;
        --setup-muted: #64748b;
        --setup-border: #e2e8f0;
        --setup-surface: #fff;
        max-width: 1180px;
        margin: 0 auto;
        padding-bottom: 24px;
    }

    .setup-result-alert {
        position: relative !important;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        min-height: 0;
        margin: 0 0 18px !important;
        padding: 14px 16px !important;
        border: 1px solid transparent !important;
        border-radius: 8px !important;
        box-shadow: none !important;
        line-height: 1.5;
    }

    .setup-result-alert.alert-info {
        color: #1e40af;
        background: #eff6ff;
        border-color: #bfdbfe !important;
    }

    .setup-result-alert.alert-success {
        color: #166534;
        background: #f0fdf4;
        border-color: #bbf7d0 !important;
    }

    .setup-result-alert.alert-danger {
        color: #991b1b;
        background: #fef2f2;
        border-color: #fecaca !important;
    }

    .setup-result-alert-icon {
        width: 20px;
        flex: 0 0 20px;
        margin-top: 2px;
        text-align: center;
    }

    .setup-result-alert-content strong {
        display: block;
        margin-bottom: 2px;
        font-size: 14px;
    }

    .setup-result-alert-content div {
        font-size: 13px;
    }

    .setup-result-card {
        padding: 20px;
        margin-bottom: 16px;
        background: var(--setup-surface);
        border: 1px solid var(--setup-border);
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
    }

    .setup-result-card-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        padding-bottom: 14px;
        margin-bottom: 16px;
        border-bottom: 1px solid #f1f5f9;
    }

    .setup-result-class-title {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 0;
        margin: 0;
        color: var(--setup-text);
        font-size: 17px;
        font-weight: 800;
        line-height: 1.35;
    }

    .setup-result-class-title i {
        color: var(--setup-primary);
    }

    .setup-result-class-code {
        display: inline-flex;
        align-items: center;
        min-height: 25px;
        padding: 3px 8px;
        color: var(--setup-primary-dark);
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .setup-result-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex: 0 0 auto;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .setup-result-status-success {
        color: #166534;
        background: #dcfce7;
    }

    .setup-result-status-processing {
        color: #1d4ed8;
        background: #dbeafe;
    }

    .setup-result-status-failed {
        color: #991b1b;
        background: #fee2e2;
    }

    .setup-result-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px 28px;
    }

    .setup-result-field {
        min-width: 0;
        margin: 0;
        color: var(--setup-muted);
        font-size: 13px;
        line-height: 1.55;
    }

    .setup-result-field strong {
        color: var(--setup-text);
        font-weight: 700;
    }

    .setup-result-field-label {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-right: 4px;
        color: var(--setup-text);
        font-weight: 700;
    }

    .setup-result-field-label i {
        width: 14px;
        color: var(--setup-primary);
        text-align: center;
    }

    .setup-result-student-list {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        margin-top: 6px;
    }

    .setup-result-student {
        display: inline-flex;
        align-items: center;
        max-width: 100%;
        padding: 4px 8px;
        color: #334155;
        background: #f8fafc;
        border: 1px solid var(--setup-border);
        border-radius: 5px;
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .setup-result-warning {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        padding: 10px 12px;
        margin-top: 16px;
        color: #92400e;
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 7px;
        font-size: 12px;
        line-height: 1.5;
    }

    .setup-result-warning i {
        margin-top: 2px;
    }

    .setup-result-sessions {
        padding-top: 18px;
        margin-top: 18px;
        border-top: 1px solid #f1f5f9;
    }

    .setup-result-section-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 10px;
        color: var(--setup-text);
        font-size: 13px;
        font-weight: 800;
    }

    .setup-result-section-title i {
        margin-right: 6px;
        color: var(--setup-primary);
    }

    .setup-result-section-count {
        color: var(--setup-muted);
        font-size: 11px;
        font-weight: 600;
    }

    .setup-result-session-list {
        overflow: hidden;
        border: 1px solid var(--setup-border);
        border-radius: 7px;
    }

    .setup-result-session-row {
        display: grid;
        grid-template-columns: 46px minmax(150px, 1.1fr) minmax(110px, .9fr) minmax(150px, 1.2fr) minmax(105px, .8fr);
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        color: var(--setup-text);
        background: #fff;
        border-bottom: 1px solid #f1f5f9;
        font-size: 12px;
    }

    .setup-result-session-row:last-child {
        border-bottom: 0;
    }

    .setup-result-session-row.is-header {
        color: var(--setup-muted);
        background: #f8fafc;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .25px;
    }

    .setup-result-session-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        color: #fff;
        background: var(--setup-primary);
        border-radius: 50%;
        font-size: 11px;
        font-weight: 800;
    }

    .setup-result-session-main {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .setup-result-session-main strong {
        color: var(--setup-text);
    }

    .setup-result-session-main span,
    .setup-result-session-location {
        color: var(--setup-muted);
    }

    .setup-result-session-status {
        color: var(--setup-primary-dark);
        font-weight: 700;
    }

    .setup-result-card-actions,
    .setup-result-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .setup-result-card-actions {
        padding-top: 16px;
        margin-top: 16px;
        border-top: 1px solid #f1f5f9;
    }

    .setup-result-actions {
        justify-content: flex-end;
        padding: 4px 0;
    }

    .setup-result-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 36px;
        padding: 8px 14px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.2;
        text-decoration: none !important;
        transition: background .15s ease, border-color .15s ease, color .15s ease, transform .15s ease;
    }

    .setup-result-btn:hover {
        transform: translateY(-1px);
    }

    .setup-result-btn-primary {
        color: #fff !important;
        background: linear-gradient(135deg, var(--setup-primary), var(--setup-primary-light));
        box-shadow: 0 3px 8px rgba(var(--primary-rgb, 30, 58, 138), .2);
    }

    .setup-result-btn-secondary {
        color: var(--setup-text) !important;
        background: #fff;
        border-color: #cbd5e1;
    }

    .setup-result-btn-secondary:hover {
        color: var(--setup-primary) !important;
        border-color: var(--setup-primary-light);
    }

    .setup-result-btn-success {
        color: #fff !important;
        background: #059669;
        box-shadow: 0 3px 8px rgba(5, 150, 105, .18);
    }

    .setup-result-empty {
        padding: 24px;
        color: var(--setup-muted);
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 8px;
        text-align: center;
        font-size: 13px;
    }

    @media (max-width: 767px) {
        .setup-result-page {
            padding: 0 8px 20px;
        }

        .setup-result-card {
            padding: 16px;
        }

        .setup-result-card-header {
            flex-direction: column;
            gap: 10px;
        }

        .setup-result-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .setup-result-session-row {
            grid-template-columns: 34px minmax(0, 1fr);
        }

        .setup-result-session-row.is-header {
            display: none;
        }

        .setup-result-session-row > :not(:first-child) {
            grid-column: 2;
        }

        .setup-result-actions,
        .setup-result-btn {
            width: 100%;
        }
    }
</style>

<div class="col-md-12">
    <div class="setup-result-page">
        <x-center.page-header
            title="Kết quả xếp lớp"
            description="Thông tin xác nhận của lần tạo lớp vừa thực hiện."
            icon="fa-check-circle"
            action-url="/admincp/center/lop-hoc"
            action-label="Danh sách lớp"
            action-icon="fa-arrow-left"
        />

        <div class="setup-result-alert alert {{ $statusClass }}" role="status">
            <span class="setup-result-alert-icon" aria-hidden="true">
                <i class="fa fa-info-circle"></i>
            </span>
            <div class="setup-result-alert-content">
                <strong>{{ $statusLabel }}</strong>

                @if($errorMessage)
                    <div>{{ $errorMessage }}</div>
                @endif
            </div>
        </div>

        <div class="setup-result-section-title">
            <span><i class="fa fa-list-alt" aria-hidden="true"></i> Danh sách lớp đã xếp</span>
            <span class="setup-result-section-count">{{ $resultCount }} lớp</span>
        </div>

        @forelse($results as $result)
            <div class="setup-result-card">
                <div class="setup-result-card-header">
                    <h2 class="setup-result-class-title">
                        <i class="fa fa-graduation-cap" aria-hidden="true"></i>
                        <span>{{ $result['class_name'] }}</span>
                        <span class="setup-result-class-code">{{ $result['class_code'] }}</span>
                    </h2>

                    <span class="setup-result-status setup-result-status-{{ $result['show_class_link'] ? 'success' : 'failed' }}">
                        <i class="fa fa-circle" aria-hidden="true"></i>
                        {{ $result['class_status_label'] }}
                    </span>
                </div>

                <div class="setup-result-grid">
                    <p class="setup-result-field">
                        <span class="setup-result-field-label">
                            <i class="fa fa-users" aria-hidden="true"></i> Học viên
                        </span>
                        <span class="setup-result-student-list">
                            @forelse($result['students'] as $student)
                                <span class="setup-result-student">
                                    {{ $student['masv'] }}{{ $student['name'] ? ' - ' . $student['name'] : '' }}
                                </span>
                            @empty
                                Chưa xếp học viên
                            @endforelse
                        </span>
                    </p>

                    <p class="setup-result-field">
                        <span class="setup-result-field-label">
                            <i class="fa fa-calendar" aria-hidden="true"></i> Thời gian
                        </span>
                        {{ $result['date_label'] }}
                    </p>

                    <p class="setup-result-field">
                        <span class="setup-result-field-label">
                            <i class="fa fa-user" aria-hidden="true"></i> Giáo viên chính
                        </span>
                        {{ $result['primary_teacher_label'] ?: 'Chưa có' }}
                    </p>

                    <p class="setup-result-field">
                        <span class="setup-result-field-label">
                            <i class="fa fa-clock-o" aria-hidden="true"></i> Lịch học
                        </span>
                        {{ $result['schedule_label'] ?: 'Chưa cấu hình' }}
                    </p>

                    <p class="setup-result-field">
                        <span class="setup-result-field-label">
                            <i class="fa fa-user-plus" aria-hidden="true"></i> Giáo viên phụ
                        </span>
                        {{ $result['secondary_teacher_label'] ?: 'Không có' }}
                    </p>

                    <p class="setup-result-field">
                        <span class="setup-result-field-label">
                            <i class="fa fa-list-ol" aria-hidden="true"></i> Buổi học đã tạo
                        </span>
                        <strong>{{ $result['session_count'] }}</strong>
                    </p>
                </div>

                @if(!empty($result['sessions']))
                    <div class="setup-result-sessions">
                        <div class="setup-result-section-title">
                            <span><i class="fa fa-calendar-check-o" aria-hidden="true"></i> Buổi đã xếp</span>
                            <span class="setup-result-section-count">{{ $result['session_count'] }} buổi</span>
                        </div>

                        <div class="setup-result-session-list">
                            <div class="setup-result-session-row is-header">
                                <span>#</span>
                                <span>Ngày và giờ</span>
                                <span>Loại buổi</span>
                                <span>Nền tảng/Phòng</span>
                                <span>Trạng thái</span>
                            </div>

                            @foreach($result['sessions'] as $session)
                                <div class="setup-result-session-row">
                                    <span class="setup-result-session-number">{{ $session['number'] }}</span>
                                    <span class="setup-result-session-main">
                                        <strong>{{ $session['date'] }}</strong>
                                        <span>{{ $session['start_time'] }} - {{ $session['end_time'] }}</span>
                                    </span>
                                    <span>{{ $session['learning_mode'] }}</span>
                                    <span class="setup-result-session-location">
                                        {{ $session['platform'] }}{{ $session['room'] ? ' - ' . $session['room'] : '' }}
                                    </span>
                                    <span class="setup-result-session-status">{{ $session['status'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($result['warning'])
                    <div class="setup-result-warning" role="alert">
                        <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
                        <span>{{ $result['warning'] }}</span>
                    </div>
                @endif

                @if($result['show_class_link'])
                    <div class="setup-result-card-actions">
                        <a class="setup-result-btn setup-result-btn-primary" href="{{ route('ad.center.lhp.show', $result['class_id']) }}">
                            <i class="fa fa-eye" aria-hidden="true"></i> Xem chi tiết lớp
                        </a>
                    </div>
                @endif
            </div>
        @empty
            <div class="setup-result-card">
                <div class="setup-result-empty">Chưa có dữ liệu kết quả để hiển thị.</div>
            </div>
        @endforelse

        <div class="setup-result-actions">
            <a class="setup-result-btn setup-result-btn-success" href="{{ route('ad.center.lhp.setup_result.export', $token) }}">
                <i class="fa fa-file-excel-o" aria-hidden="true"></i> Xuất Excel
            </a>
            <a class="setup-result-btn setup-result-btn-secondary" href="{{ route('ad.center.lhp.index') }}">
                <i class="fa fa-list" aria-hidden="true"></i> Danh sách lớp
            </a>
        </div>
    </div>
</div>
@endsection
