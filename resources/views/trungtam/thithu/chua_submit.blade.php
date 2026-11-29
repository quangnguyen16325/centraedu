@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('content')
<link rel="stylesheet" href="{{ asset('css/center-action-buttons.css') }}">
<style>
.pending-wrap {
    display: flex;
    flex-direction: column;
    gap: 20px;
    color: #0f172a;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
    padding-bottom: 40px;
}

.pending-card {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
    overflow: hidden;
}

.pending-toolbar {
    padding: 16px 20px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    background: #fafbfc;
}

.pending-send {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin: 0;
    color: #334155;
    font-size: 13.5px;
    font-weight: 600;
    cursor: pointer;
    user-select: none;
}
.pending-send input[type="checkbox"] {
    width: 16px;
    height: 16px;
    accent-color: var(--primary-color, #1E3A8A);
    cursor: pointer;
}

.pending-actions {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
}

.pending-btn-action {
    border: none;
    border-radius: 10px;
    padding: 9px 18px;
    font-weight: 700;
    font-size: 13px;
    color: #ffffff;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    transition: all 0.2s ease;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
}
.pending-btn-action.all {
    background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 100%);
}
.pending-btn-action.all:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(30, 58, 138, 0.3);
}
.pending-btn-action.selected {
    background: #0284c7;
}
.pending-btn-action.selected:hover:not(:disabled) {
    background: #0369a1;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(2, 132, 199, 0.3);
}
.pending-btn-action:disabled {
    background: #cbd5e1 !important;
    cursor: not-allowed;
    box-shadow: none !important;
    transform: none !important;
}

.pending-table-wrap {
    overflow-x: auto;
    width: 100%;
}

.pending-table {
    width: 100%;
    min-width: 1050px;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 13px;
}

.pending-table th {
    background: #f8fafc;
    color: #475569;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 1.5px solid #e2e8f0;
    padding: 14px 16px;
    white-space: nowrap;
}

.pending-table td {
    border-bottom: 1px solid #f1f5f9;
    padding: 14px 16px;
    color: #334155;
    vertical-align: middle;
    transition: background 0.15s ease;
}

.pending-table tr:hover td {
    background: #f8fafc;
}

.pending-student-name {
    font-size: 14px;
    font-weight: 800;
    color: #0f172a;
}

.pending-muted {
    color: #64748b;
    font-size: 12px;
}

.pending-code-chip {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 12px;
    font-weight: 600;
    color: #475569;
    background: #f1f5f9;
    padding: 3px 9px;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
    white-space: nowrap;
}

.pending-exam-title {
    font-weight: 700;
    color: var(--primary-color, #1E3A8A);
    line-height: 1.4;
}

.pending-pill-answers {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    border-radius: 999px;
    padding: 4px 12px;
    font-size: 12px;
    font-weight: 800;
    background: #fff7ed;
    color: #c2410c;
    border: 1px solid #fed7aa;
    white-space: nowrap;
}

.pending-empty {
    text-align: center;
    padding: 56px 20px;
    color: #64748b;
}
</style>

<div class="pending-wrap">
    @if(session('flash_message') || session('success'))
        <div style="background:#ecfdf5;color:#047857;padding:14px 20px;border-radius:12px;font-size:14px;font-weight:600;border:1px solid #a7f3d0;display:flex;align-items:center;gap:10px">
            <i class="fa fa-check-circle" style="font-size:16px"></i>
            <span>{{ session('flash_message') ?: session('success') }}</span>
        </div>
    @endif

    <x-center.page-header
        title="Bài thi thử chưa nộp · {{ $scopeLabel }}"
        description="Danh sách các lượt thi thử đã quá thời gian làm bài nhưng chưa được học viên nộp bài chính thức."
        icon="fa-clock-o"
    />

    <x-center.stat-cards :items="[
        ['icon' => 'fa-clock-o', 'count' => $stats['total'] ?? 0, 'label' => 'Bài quá hạn chưa submit', 'type' => 'danger'],
        ['icon' => 'fa-file-text-o', 'count' => $stats['with_answers'] ?? 0, 'label' => 'Có đáp án tạm lưu', 'type' => 'warning'],
        ['icon' => 'fa-envelope-o', 'count' => $stats['with_email'] ?? 0, 'label' => 'Có email nhận báo cáo', 'type' => 'info'],
    ]" />

    <form method="post" action="{{ route('ad.center.thithu.chua_submit.grade') }}" id="pending-grade-form">
        @csrf
        @if($participantType)
            <input type="hidden" name="participant_type" value="{{ $participantType }}">
        @endif
        <div class="pending-card">
            <div class="pending-toolbar">
                <label class="pending-send">
                    <input type="checkbox" name="send_email" value="1">
                    <i class="fa fa-paper-plane" style="color:var(--primary-color, #1E3A8A)"></i>
                    <span>Tự động gửi email thông báo kết quả sau khi chấm</span>
                </label>
                <div class="pending-actions">
                    <button type="submit" name="action_type" value="all" class="pending-btn-action all" {{ $attempts->isEmpty() ? 'disabled' : '' }}>
                        <i class="fa fa-check-square-o"></i> Chấm bài tất cả
                    </button>
                    <button type="submit" name="action_type" value="selected" class="pending-btn-action selected" {{ $attempts->isEmpty() ? 'disabled' : '' }}>
                        <i class="fa fa-check"></i> Chấm bài theo lựa chọn
                    </button>
                </div>
            </div>

            @if($attempts->isEmpty())
                <div class="pending-empty">
                    <i class="fa fa-inbox" style="font-size:42px;color:#cbd5e1;display:block;margin-bottom:12px"></i>
                    <div style="font-weight:700;font-size:16px;color:#334155">Không có bài thi thử quá hạn chưa submit</div>
                    <div style="font-size:13px;margin-top:4px">Tất cả các bài thi thử đã được nộp hoặc xử lý hoàn tất.</div>
                </div>
            @else
                <div class="pending-table-wrap">
                    <table class="pending-table">
                        <thead>
                            <tr>
                                <th style="width:46px;text-align:center">
                                    <input type="checkbox" id="check-all-pending" style="accent-color:var(--primary-color, #1E3A8A);width:16px;height:16px;cursor:pointer">
                                </th>
                                <th style="min-width:190px">Học viên</th>
                                <th style="min-width:130px">MSSV / SĐT</th>
                                <th style="min-width:240px">Đề thi</th>
                                <th style="min-width:140px">Lớp học</th>
                                <th style="min-width:120px;text-align:center">Đáp án tạm</th>
                                <th style="min-width:140px;text-align:center">Bắt đầu</th>
                                <th style="min-width:140px;text-align:center">Hạn nộp</th>
                                <th style="min-width:110px;text-align:center">Quá hạn</th>
                                <th style="min-width:90px;text-align:center">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($attempts as $attempt)
                                <tr>
                                    <td style="text-align:center">
                                        <input type="checkbox" name="attempt_ids[]" value="{{ $attempt->id }}" class="pending-check" style="accent-color:var(--primary-color, #1E3A8A);width:16px;height:16px;cursor:pointer">
                                    </td>
                                    <td>
                                        <div class="pending-student-name">{{ $attempt->participant_name ?: 'Học viên' }}</div>
                                        <div class="pending-muted">{{ $attempt->participant_email ?: 'Chưa có email' }}</div>
                                    </td>
                                    <td style="white-space:nowrap">
                                        <span class="pending-code-chip"><i class="fa fa-id-card-o"></i> {{ $attempt->masv ?: ($attempt->lead_phone ?: '—') }}</span>
                                    </td>
                                    <td>
                                        <div class="pending-exam-title">{{ $attempt->exam_title }}</div>
                                    </td>
                                    <td style="white-space:nowrap;color:#475569;font-weight:600">
                                        {{ $attempt->ten_lop ?: 'Lớp độc lập' }}
                                    </td>
                                    <td style="text-align:center;white-space:nowrap">
                                        <span class="pending-pill-answers"><i class="fa fa-pencil-square-o"></i> {{ (int)($attempt->answer_count ?? 0) }} câu</span>
                                    </td>
                                    <td style="text-align:center;white-space:nowrap;font-size:12.5px;color:#475569">
                                        {{ $attempt->started_at ? \Carbon\Carbon::parse($attempt->started_at)->format('H:i · d/m/Y') : '—' }}
                                    </td>
                                    <td style="text-align:center;white-space:nowrap;font-size:12.5px;color:#475569">
                                        {{ $attempt->deadline_at ? \Carbon\Carbon::parse($attempt->deadline_at)->format('H:i · d/m/Y') : '—' }}
                                    </td>
                                    <td style="text-align:center;white-space:nowrap">
                                        <span style="font-weight:800;color:#b91c1c;background:#fef2f2;border:1px solid #fecaca;padding:3px 9px;border-radius:6px;font-size:12px">
                                            +{{ (int)($attempt->expired_minutes ?? 0) }} phút
                                        </span>
                                    </td>
                                    <td style="text-align:center;white-space:nowrap">
                                        <a href="{{ $attempt->export_pdf_url }}" class="center-act-btn center-act-btn-view" style="color:#b91c1c;border-color:#fca5a5" title="Xuất PDF bài làm" target="_blank">
                                            <i class="fa fa-file-pdf-o"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            @if(!$attempts->isEmpty())
                <div style="padding:16px 20px;border-top:1px solid #e2e8f0;background:#fafbfc">
                    @include('center.partials.center_pagination', ['paginator' => $attempts, 'itemLabel' => 'bài thi'])
                </div>
            @endif
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var checkAll = document.getElementById('check-all-pending');
    var checks = Array.prototype.slice.call(document.querySelectorAll('.pending-check'));
    var form = document.getElementById('pending-grade-form');

    if (checkAll) {
        checkAll.addEventListener('change', function () {
            checks.forEach(function (check) {
                check.checked = checkAll.checked;
            });
        });
    }

    if (form) {
        form.addEventListener('submit', function (event) {
            var submitter = event.submitter;

            if (!submitter || submitter.value !== 'selected') {
                return;
            }

            var hasChecked = checks.some(function (check) {
                return check.checked;
            });

            if (!hasChecked) {
                event.preventDefault();
                alert('Vui lòng chọn ít nhất một bài thi cần chấm.');
            }
        });
    }
});
</script>
@endsection
