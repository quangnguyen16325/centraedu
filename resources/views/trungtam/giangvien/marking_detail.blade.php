@extends("trungtam.center_gv_master")
@section("page_title", "Chi tiết bài nộp - " . $quiz->title)
@section("content")
<style>
    .center-filter-bar .center-filter-fields > .marking-filter-status {
        flex: 1.5 1 280px !important;
        min-width: 240px !important;
        max-width: 380px !important;
    }
    .center-data-table th.col-status,
    .center-data-table td.col-status,
    .col-status .center-badge {
        white-space: nowrap !important;
    }

    .md-top-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 20px;
        margin-bottom: 20px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.03);
    }
    .md-status-indicator {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
    }
    .md-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
    }
    .md-dot-green {
        background: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
    }
    .md-dot-gray {
        background: #94a3b8;
    }
    .md-action-group {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-left: auto;
    }

    .table-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-dark, #071026), var(--primary-color, #1E3A8A));
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 12px;
        flex-shrink: 0;
    }

    .score-badge {
        font-family: monospace;
        font-weight: 700;
        font-size: 13px;
    }

    .center-form-button {
        box-sizing: border-box;
        min-height: 40px;
        padding: 0 18px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border-radius: 12px;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
        text-decoration: none !important;
        cursor: pointer;
        line-height: 1.2;
        transition: background .2s, border-color .2s, box-shadow .2s, transform .2s;
    }
    .center-form-button--secondary {
        background: #ffffff !important;
        color: #475569 !important;
        border: 1.5px solid #cbd5e1 !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, .03);
    }
    .center-form-button--secondary:hover,
    .center-form-button--secondary:focus,
    .center-form-button--secondary:active {
        background: #f8fafc !important;
        color: #1e293b !important;
        border-color: #94a3b8 !important;
        text-decoration: none !important;
    }
    .center-form-button--primary {
        background: linear-gradient(135deg, var(--primary-dark, #172554), var(--primary-color, #1E3A8A)) !important;
        color: #ffffff !important;
        border: 0 !important;
        box-shadow: 0 3px 10px rgba(30, 58, 138, .2);
    }
    .center-form-button--primary:hover,
    .center-form-button--primary:focus,
    .center-form-button--primary:active {
        background: linear-gradient(135deg, var(--primary-color, #1E3A8A), var(--primary-dark, #172554)) !important;
        color: #ffffff !important;
        box-shadow: 0 6px 16px rgba(30, 58, 138, .3);
        transform: translateY(-1px);
        text-decoration: none !important;
    }
</style>

    <x-center.page-header
        :title="'Bài nộp: ' . $quiz->title"
        :description="($quiz->ten_lop ?? '') . ' (' . ($quiz->ma_lop ?? '') . ') · Thang điểm: ' . number_format($quiz->total_score, 1) . 'đ (Trắc nghiệm: ' . number_format($quiz->multiple_choice_score, 1) . 'đ, Tự luận: ' . number_format($quiz->essay_score, 1) . 'đ)'"
        icon="fa-inbox"
        :action-url="route('center.gv.marking_chapter_list')"
        action-label="Quay lại danh sách bài"
        action-icon="fa-arrow-left"
    />

    <div class="md-top-actions">
        <div class="md-status-indicator">
            <span class="md-dot {{ $quiz->publish_grade ? 'md-dot-green' : 'md-dot-gray' }}"></span>
            @if($quiz->publish_grade)
                <span style="color:#059669;font-weight:700">Học viên ĐANG xem được điểm bài thi</span>
            @else
                <span style="color:#64748b">Điểm đang được ẨN đối với học viên</span>
            @endif
        </div>

        <div class="md-action-group">
            @if(!empty($stats['first_pending_attempt_id']))
                <x-center.form-button
                    :href="route('center.gv.marking_chapter_attempt', $stats['first_pending_attempt_id'])"
                    variant="primary"
                    style="min-height:38px;padding:0 16px;font-size:13px">
                    <i class="fa fa-pencil"></i> Chấm bài tiếp theo (Còn {{ $stats['pending_count'] }} bài)
                </x-center.form-button>
            @endif

            <form id="toggle-publish-form" action="{{ route('center.gv.marking_chapter_toggle_publish', $quiz->id) }}" method="POST" style="margin:0;display:inline-block">
                @csrf
                <input type="hidden" name="publish" value="{{ $quiz->publish_grade ? 0 : 1 }}">
                <x-center.form-button
                    type="button"
                    id="btn-toggle-publish"
                    :variant="$quiz->publish_grade ? 'secondary' : 'primary'"
                    style="min-height:38px;padding:0 16px;font-size:13px">
                    <i class="fa {{ $quiz->publish_grade ? 'fa-eye-slash' : 'fa-bullhorn' }}"></i>
                    {{ $quiz->publish_grade ? 'Ẩn điểm học viên' : 'Công bố điểm' }}
                </x-center.form-button>
            </form>

            <x-center.form-button
                :href="route('center.gv.marking_chapter_export_excel', $quiz->id)"
                variant="secondary"
                style="min-height:38px;padding:0 16px;font-size:13px">
                <i class="fa fa-file-excel-o" style="color:#10b981"></i> Xuất Excel
            </x-center.form-button>
        </div>
    </div>

    @php
        $statItems = [
            [
                'label' => 'Tổng số bài nộp',
                'count' => $stats['total_submissions'],
                'type' => 'primary',
                'icon' => 'fa-inbox',
                'numberColor' => 'var(--primary-color, #1E3A8A)',
            ],
            [
                'label' => 'Chờ chấm tự luận',
                'count' => $stats['pending_count'],
                'type' => 'warning',
                'icon' => 'fa-clock-o',
                'numberColor' => '#d97706',
            ],
            [
                'label' => 'Đã chấm hoàn thành',
                'count' => $stats['graded_count'],
                'type' => 'success',
                'icon' => 'fa-check-circle',
                'numberColor' => '#16a34a',
            ],
            [
                'label' => 'Điểm trung bình',
                'count' => number_format($stats['avg_score'], 1) . 'đ',
                'type' => 'info',
                'icon' => 'fa-line-chart',
                'numberColor' => '#2563eb',
            ],
        ];
    @endphp

    <x-center.stat-cards :items="$statItems" />

    <x-center.filter-bar
        :action="route('center.gv.marking_chapter_detail', $quiz->id)"
        title="Tìm kiếm & Bộ lọc bài nộp"
        search-name="student_search"
        search-label="Học viên hoặc Mã sinh viên"
        :search-value="$studentSearch"
        search-placeholder="Nhập tên học viên hoặc MSV..."
        :reset-url="route('center.gv.marking_chapter_detail', $quiz->id)"
    >
        <x-slot:fields>
            <div class="marking-filter-status">
                <x-center.form-select
                    id="grading_status"
                    name="grading_status"
                    label="Trạng thái bài nộp"
                    :options="$gradingStatusSelectOptions"
                    :selected="$gradingStatus"
                    :show-placeholder="false"
                />
            </div>
        </x-slot:fields>
    </x-center.filter-bar>

    <!-- Thống kê kết quả & Tỷ lệ hoàn thành -->
    <div style="background:#ffffff;border:1px solid #e2e8f0;border-radius:14px;padding:12px 18px;margin-bottom:18px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;box-shadow:0 1px 3px rgba(15,23,42,0.03)">
        <div style="display:flex;align-items:center;gap:18px;flex-wrap:wrap;font-size:13px;color:#475569">
            <span style="font-weight:700;color:#1e293b"><i class="fa fa-bar-chart" style="color:var(--primary-color, #1E3A8A)"></i> Thống kê:</span>
            <span>Điểm cao nhất: <strong style="color:#0f172a">{{ number_format($stats['max_score'], 1) }}đ</strong></span>
            <span>Điểm thấp nhất: <strong style="color:#0f172a">{{ number_format($stats['min_score'], 1) }}đ</strong></span>
            <span>Điểm trung bình: <strong style="color:#0f172a">{{ number_format($stats['avg_score'], 1) }}đ</strong></span>
            <span>Tỷ lệ đạt (≥{{ number_format($quiz->pass_score, 1) }}đ): <strong style="color:#0f172a">{{ $stats['pass_rate'] }}%</strong> ({{ $stats['pass_count'] }}/{{ $stats['graded_count'] }})</span>
        </div>
        <div style="font-size:12px;color:#64748b;font-weight:600">
            Tỷ lệ nộp bài: <strong>{{ round(($stats['total_submissions'] / max($stats['total_students'], 1)) * 100) }}%</strong> ({{ $stats['total_submissions'] }}/{{ $stats['total_students'] }} học viên)
        </div>
    </div>

    @if('unsubmitted' === $gradingStatus)
        @if($unsubmittedStudents->count() > 0)
            <div style="display:flex;justify-content:space-between;align-items:center;background:#fffaf0;border:1px solid #fed7aa;border-radius:12px;padding:12px 18px;margin-bottom:16px;flex-wrap:wrap;gap:10px">
                <div style="font-size:13px;color:#9a3412">
                    <i class="fa fa-info-circle"></i> Có <strong>{{ $unsubmittedStudents->count() }}</strong> học viên trong lớp chưa làm bài kiểm tra này.
                </div>
                <form method="POST" action="{{ route('center.gv.marking_chapter_remind_submission', $quiz->id) }}">
                    @csrf
                    <x-center.form-button
                        type="submit"
                        variant="secondary"
                        style="min-height:34px;padding:0 14px;font-size:12px">
                        <i class="fa fa-bell" style="color:#f59e0b"></i> Nhắc nhở tất cả ({{ $unsubmittedStudents->count() }})
                    </x-center.form-button>
                </form>
            </div>
        @endif
        <x-center.data-table min-width="750" layout="auto" label="Danh sách học viên chưa nộp bài">
            <x-slot:head>
                <tr>
                    <th class="text-center" style="width:50px">STT</th>
                    <th style="width:130px">Mã SV</th>
                    <th>Họ và tên học viên</th>
                    <th style="width:220px">Email</th>
                    <th class="text-center" style="width:140px">Số điện thoại</th>
                    <th class="text-center" style="width:130px">Trạng thái</th>
                    <th class="text-right" style="width:140px;padding-right:20px">Hành động</th>
                </tr>
            </x-slot:head>

            @forelse($unsubmittedStudents as $index => $s)
                <tr>
                    <td class="text-center" style="color:#94a3b8;font-weight:600">{{ $index + 1 }}</td>
                    <td style="font-family:monospace;font-weight:700;color:#1e293b">{{ $s->masv }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px">
                            <div class="table-avatar" style="background:#64748b">
                                {{ mb_substr($s->ten ?: 'S', 0, 1) }}
                            </div>
                            <div style="font-weight:700;color:#1e293b;font-size:14px">
                                {{ $s->ten_sinhvien }}
                            </div>
                        </div>
                    </td>
                    <td style="color:#64748b;font-size:13px">{{ $s->email ?: '—' }}</td>
                    <td class="text-center" style="color:#64748b;font-size:13px">{{ $s->dienthoai ?: '—' }}</td>
                    <td class="text-center">
                        <x-center.badge tone="neutral">Chưa nộp bài</x-center.badge>
                    </td>
                    <td class="text-right" style="padding-right:20px">
                        <form method="POST" action="{{ route('center.gv.marking_chapter_remind_submission', $quiz->id) }}">
                            @csrf
                            <input type="hidden" name="masv" value="{{ $s->masv }}">
                            <x-center.form-button
                                type="submit"
                                variant="secondary"
                                style="min-height:30px;padding:0 10px;font-size:12px">
                                <i class="fa fa-bell-o" style="color:#f59e0b"></i> Nhắc nhở
                            </x-center.form-button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:40px;color:#10b981">
                        <i class="fa fa-check-circle" style="font-size:36px;display:block;margin-bottom:8px"></i>
                        <strong style="font-size:15px">Tuyệt vời! Tất cả học viên trong lớp đều đã nộp bài thi.</strong>
                    </td>
                </tr>
            @endforelse
        </x-center.data-table>
    @else
        <x-center.data-table min-width="850" layout="auto" label="Danh sách bài nộp">
            <x-slot:head>
                <tr>
                    <th class="text-center" style="width:50px">STT</th>
                    <th style="width:120px">Mã SV</th>
                    <th style="min-width:200px">Học viên</th>
                    <th class="text-center" style="width:160px">Thời gian nộp</th>
                    <th class="text-center" style="width:110px">Trắc nghiệm</th>
                    <th class="text-center" style="width:110px">Tự luận</th>
                    <th class="text-center" style="width:120px">Tổng điểm</th>
                    <th class="text-center col-status" style="width:140px;white-space:nowrap">Trạng thái</th>
                    <th class="text-right" style="width:130px;padding-right:20px">Thao tác</th>
                </tr>
            </x-slot:head>

            @forelse($attempts as $index => $a)
                @php
                    $isPending = 'pending_essay' === $a->grading_status;
                @endphp
                <tr>
                    <td class="text-center" style="color:#94a3b8;font-weight:600">
                        {{ $attempts->firstItem() + $index }}
                    </td>
                    <td style="font-family:monospace;font-weight:700;color:#1e293b">
                        {{ $a->masv }}
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px">
                            <div class="table-avatar">
                                {{ mb_substr($a->ten ?: ($a->ten_sinhvien ?: 'S'), 0, 1) }}
                            </div>
                            <div>
                                <div style="font-weight:700;color:#1e293b;font-size:14px;overflow-wrap:normal">
                                    {{ $a->ten_sinhvien }}
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="text-center" style="color:#64748b;font-size:13px">
                        {{ !empty($a->submitted_at) ? date('H:i d/m/Y', strtotime($a->submitted_at)) : '—' }}
                    </td>
                    <td class="text-center">
                        <span style="font-weight:600;color:#334155;font-size:13px">
                            {{ number_format((float)$a->mc_score_earned, 1) }}đ
                        </span>
                    </td>
                    <td class="text-center">
                        @if($isPending)
                            <span style="color:#64748b;font-size:12px;font-style:italic">Chưa chấm</span>
                        @else
                            <span style="font-weight:600;color:#334155;font-size:13px">
                                {{ number_format((float)$a->essay_score_earned, 1) }}đ
                            </span>
                        @endif
                    </td>
                    <td class="text-center">
                        <span style="font-weight:800;font-size:14px;color:#1e293b">
                            {{ number_format((float)$a->score, 1) }}
                        </span>
                        <span style="font-size:11px;color:#94a3b8">/{{ number_format((float)$quiz->total_score, 1) }}đ</span>
                    </td>
                    <td class="text-center col-status" style="white-space:nowrap">
                        @if($isPending)
                            <x-center.badge tone="amber" style="white-space:nowrap;display:inline-flex;align-items:center">
                                <i class="fa fa-clock-o" style="margin-right:5px"></i>Chờ chấm
                            </x-center.badge>
                        @else
                            <x-center.badge tone="green" style="white-space:nowrap;display:inline-flex;align-items:center">
                                <i class="fa fa-check-circle" style="margin-right:5px"></i>Đã có điểm
                            </x-center.badge>
                        @endif
                    </td>
                    <td class="text-right" style="padding-right:20px">
                        <x-center.form-button
                            :href="route('center.gv.marking_chapter_attempt', $a->id)"
                            :variant="$isPending ? 'primary' : 'secondary'"
                            style="min-height:30px;padding:0 12px;font-size:12px">
                            <i class="fa {{ $isPending ? 'fa-pencil' : 'fa-eye' }}"></i>
                            {{ $isPending ? 'Chấm bài' : 'Xem lại' }}
                        </x-center.form-button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align:center;padding:50px 20px;color:#94a3b8">
                        <i class="fa fa-inbox" style="font-size:36px;display:block;margin-bottom:10px;color:#cbd5e1"></i>
                        <div style="font-size:15px;font-weight:600;color:#64748b">
                            {{ $studentSearch ? 'Không tìm thấy học viên phù hợp.' : 'Chưa có sinh viên nào nộp bài.' }}
                        </div>
                    </td>
                </tr>
            @endforelse
        </x-center.data-table>

        @if($attempts->lastPage() > 1)
            <x-center.pagination :paginator="$attempts" item-label="bài làm" />
        @endif
    @endif

<x-center.confirm-modal
    id="togglePublishModal"
    :title="$quiz->publish_grade ? 'Xác nhận ẩn điểm bài thi' : 'Xác nhận công bố điểm bài thi'"
    :message="$quiz->publish_grade ? 'Bạn có chắc chắn muốn ẩn điểm với học viên? Học viên sẽ tạm thời không thể xem điểm số và kết quả bài làm cho đến khi được công bố lại.' : 'Bạn có chắc chắn muốn công bố điểm bài thi này? Tất cả học viên trong lớp sẽ có thể xem điểm và kết quả bài làm ngay lập tức.'"
    :confirm-text="$quiz->publish_grade ? 'Đồng ý ẩn điểm' : 'Công bố điểm ngay'"
    :type="$quiz->publish_grade ? 'warning' : 'success'"
/>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('btn-toggle-publish');
    const toggleForm = document.getElementById('toggle-publish-form');
    if (toggleBtn && toggleForm) {
        toggleBtn.addEventListener('click', function (e) {
            e.preventDefault();
            if (typeof window.centerConfirmModal === 'function') {
                window.centerConfirmModal('togglePublishModal').then(function (confirmed) {
                    if (confirmed) {
                        toggleForm.submit();
                    }
                });
            } else {
                toggleForm.submit();
            }
        });
    }
});
</script>
@endsection
