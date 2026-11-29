@extends("trungtam.center_gv_master")
@section("page_title", "Chấm bài Quiz & Tự luận")
@section("content")
<style>
    /* Tăng chiều dài các dropdown bộ lọc và cho phép co giãn linh hoạt */
    .center-filter-bar .center-filter-fields > .marking-filter-lhp {
        flex: 2 1 360px !important;
        min-width: 280px !important;
        max-width: 480px !important;
    }
    .center-filter-bar .center-filter-fields > .marking-filter-status {
        flex: 1.2 1 240px !important;
        min-width: 200px !important;
        max-width: 320px !important;
    }
    .center-filter-bar .center-filter-fields > .marking-filter-sort {
        flex: 1 1 200px !important;
        min-width: 170px !important;
        max-width: 260px !important;
    }

    /* Modal Xem đề & Barem chấm */
    #quizPreviewModal .modal-dialog {
        max-width: 900px;
        width: 95%;
        margin: 30px auto;
    }
    #quizPreviewModal .modal-content {
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.16);
        overflow: hidden;
    }
    #quizPreviewModal .modal-header:before,
    #quizPreviewModal .modal-header:after {
        display: none !important;
    }
    #quizPreviewModal .modal-header {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        padding: 16px 22px !important;
        background: #ffffff !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }
    #quizPreviewModal .modal-header .close {
        margin: 0 !important;
        float: none !important;
        order: 2 !important;
        opacity: 0.7;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #f1f5f9;
        color: #475569;
        font-size: 16px;
        border: none;
        transition: all 0.2s;
        cursor: pointer;
    }
    #quizPreviewModal .modal-header .close:hover {
        background: #fee2e2;
        color: #dc2626;
        opacity: 1;
    }
    #quizPreviewModal .modal-body {
        background: #f8fafc;
        padding: 20px 24px;
        max-height: 72vh;
        overflow-y: auto;
    }
    #quizPreviewModal .modal-footer {
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
        padding: 12px 24px;
        display: flex;
        justify-content: flex-end;
    }

    .marking-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
        gap: 20px;
        margin-bottom: 24px;
    }
    @media (max-width: 768px) {
        .marking-grid {
            grid-template-columns: 1fr;
        }
    }

    .marking-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.25s ease;
        position: relative;
        overflow: hidden;
    }
    .marking-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
        border-color: var(--primary-color, #1E3A8A);
    }

    .marking-card-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 12px;
    }
    .marking-card-title {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 8px;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .marking-card-meta {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 14px;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    .marking-card-meta span {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .marking-scores {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
        background: #f8fafc;
        border-radius: 10px;
        padding: 10px;
        margin-bottom: 16px;
        text-align: center;
        border: 1px solid #f1f5f9;
    }
    .marking-score-item .label {
        font-size: 10px;
        color: #64748b;
        text-transform: uppercase;
        font-weight: 700;
        display: block;
        margin-bottom: 2px;
    }
    .marking-score-item .val {
        font-size: 14px;
        font-weight: 800;
        color: #1e293b;
    }
    .marking-score-item .val.essay {
        color: #e11d48;
    }

    .marking-progress-wrap {
        margin-bottom: 16px;
    }
    .marking-progress-info {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        color: #64748b;
        margin-bottom: 6px;
        font-weight: 600;
    }
    .marking-progress-bar {
        height: 7px;
        background: #e2e8f0;
        border-radius: 999px;
        overflow: hidden;
    }
    .marking-progress-fill {
        height: 100%;
        border-radius: 999px;
        transition: width 0.3s ease;
    }

    .marking-card-footer {
        padding-top: 14px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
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

    .gv-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .gv-badge-orange {
        background: #fff7ed;
        color: #c2410c;
        border: 1px solid #fed7aa;
    }
    .gv-badge-green {
        background: #f0fdf4;
        color: #16a34a;
        border: 1px solid #bbf7d0;
    }
    .gv-badge-gray {
        background: #f1f5f9;
        color: #64748b;
        border: 1px solid #e2e8f0;
    }

    .marking-empty {
        background: #fff;
        border: 1.5px dashed #cbd5e1;
        border-radius: 16px;
        padding: 60px 20px;
        text-align: center;
        color: #64748b;
    }
    .marking-empty i {
        font-size: 48px;
        color: #94a3b8;
        display: block;
        margin-bottom: 14px;
    }
    .marking-empty h4 {
        margin: 0 0 6px;
        color: #1e293b;
        font-weight: 700;
    }
</style>

<x-center.page-header
    title="Chấm bài Quiz & Tự luận"
    description="Quản lý và chấm điểm các bài Quiz có phần câu hỏi tự luận của các lớp học phần được phân công."
    icon="fa-pencil-square-o"
/>

@php
    $statItems = [
        [
            'label' => 'Tổng bài Quiz tự luận',
            'count' => $stats['total_quizzes'],
            'type' => 'primary',
            'icon' => 'fa-book',
            'numberColor' => 'var(--primary-color, #1E3A8A)',
        ],
        [
            'label' => 'Bài cần chấm điểm',
            'count' => $stats['pending_quizzes'],
            'type' => 'warning',
            'icon' => 'fa-clock-o',
            'numberColor' => '#d97706',
        ],
        [
            'label' => 'Tổng lượt sinh viên nộp',
            'count' => $stats['total_submissions'],
            'type' => 'info',
            'icon' => 'fa-users',
            'numberColor' => '#2563eb',
        ],
        [
            'label' => 'Đã chấm hoàn thành',
            'count' => $stats['completed_quizzes'],
            'type' => 'success',
            'icon' => 'fa-check-circle',
            'numberColor' => '#16a34a',
        ],
    ];
@endphp

<x-center.stat-cards :items="$statItems" />

<x-center.filter-bar
    :action="route('center.gv.marking_chapter_list')"
    title="Tìm kiếm & Bộ lọc"
    search-name="search"
    search-label="Tìm bài quiz, lớp học, môn học"
    :search-value="$search"
    search-placeholder="Nhập tên bài quiz, mã lớp, tên lớp, tên môn..."
    :reset-url="route('center.gv.marking_chapter_list')"
>
    <x-slot:fields>
        <div class="marking-filter-lhp">
            <x-center.form-select
                id="lhp_id"
                name="lhp_id"
                label="Lớp học phần"
                placeholder="Tất cả lớp học phần"
                :options="$lhpSelectOptions"
                :selected="(string)$selectedLhpId"
            />
        </div>

        <div class="marking-filter-status">
            <x-center.form-select
                id="status"
                name="status"
                label="Trạng thái chấm"
                :options="$statusSelectOptions"
                :selected="$statusFilter"
                :show-placeholder="false"
            />
        </div>

        <div class="marking-filter-sort">
            <x-center.form-select
                id="sort"
                name="sort"
                label="Sắp xếp theo"
                :options="$sortSelectOptions"
                :selected="$sort"
                :show-placeholder="false"
            />
        </div>
    </x-slot:fields>
</x-center.filter-bar>

@if($quizzes->isNotEmpty())
    <div class="marking-grid">
        @foreach($quizzes as $q)
            @php
                $totalSub = (int)$q->total_submissions;
                $pendingSub = (int)$q->pending_submissions;
                $gradedSub = (int)$q->graded_submissions;
                $pct = $totalSub > 0 ? round(($gradedSub / $totalSub) * 100) : 0;
            @endphp
            <div class="marking-card">
                <div>
                    <div class="marking-card-top">
                        <span style="font-size:12px;color:#94a3b8;font-weight:600">
                            <i class="fa fa-calendar"></i> {{ !empty($q->created_at) ? date('d/m/Y', strtotime($q->created_at)) : 'Mới tạo' }}
                        </span>
                        @if($pendingSub > 0)
                            <x-center.badge tone="amber">
                                <i class="fa fa-clock-o" style="margin-right:4px"></i> Chờ chấm: {{ $pendingSub }}
                            </x-center.badge>
                        @elseif($totalSub > 0)
                            <x-center.badge tone="green">
                                <i class="fa fa-check-circle" style="margin-right:4px"></i> Đã chấm xong
                            </x-center.badge>
                        @else
                            <x-center.badge tone="neutral">
                                Chưa có nộp
                            </x-center.badge>
                        @endif
                    </div>

                    <h3 class="marking-card-title" title="{{ $q->title }}">{{ $q->title }}</h3>

                    <div class="marking-card-meta">
                        <span>
                            <i class="fa fa-university" style="color:#64748b"></i>
                            <strong>{{ $q->ten_lop }}</strong> ({{ $q->ma_lop }})
                        </span>
                        @if(!empty($q->ten_monhoc))
                            <span>
                                <i class="fa fa-book" style="color:#94a3b8"></i> {{ $q->ten_monhoc }}
                            </span>
                        @endif
                    </div>

                    <div class="marking-scores">
                        <div class="marking-score-item">
                            <span class="label">Trắc nghiệm</span>
                            <span class="val">{{ number_format($q->multiple_choice_score, 1) }}đ</span>
                        </div>
                        <div class="marking-score-item">
                            <span class="label">Tự luận</span>
                            <span class="val essay">{{ number_format($q->essay_score, 1) }}đ</span>
                        </div>
                        <div class="marking-score-item">
                            <span class="label">Tổng điểm</span>
                            <span class="val">{{ number_format($q->total_score, 1) }}đ</span>
                        </div>
                    </div>

                    <div class="marking-progress-wrap">
                        <div class="marking-progress-info">
                            <span>Tiến độ chấm:</span>
                            @if($totalSub > 0)
                                <span>{{ $gradedSub }}/{{ $totalSub }} bài ({{ $pct }}%)</span>
                            @else
                                <span style="color:#94a3b8">0 bài nộp</span>
                            @endif
                        </div>
                        <div class="marking-progress-bar">
                            <div class="marking-progress-fill" style="width: {{ $pct }}%; background: {{ $pct === 100 ? '#10b981' : 'var(--primary-color, #1E3A8A)' }};"></div>
                        </div>
                    </div>
                </div>

                <div class="marking-card-footer">
                    <x-center.form-button
                        type="button"
                        variant="secondary"
                        style="min-height:36px;padding:0 14px;font-size:12px"
                        onclick="openQuizPreviewModal({{ $q->id }}, '{{ e($q->title) }}')">
                        <i class="fa fa-eye"></i> Xem đề
                    </x-center.form-button>
                    @php
                        if ($pendingSub > 0) {
                            $detailUrl = route('center.gv.marking_chapter_detail', $q->id);
                            $detailLabel = 'Chấm bài (' . $pendingSub . ') →';
                            $detailVariant = 'primary';
                        } elseif ($totalSub > 0) {
                            $detailUrl = route('center.gv.marking_chapter_detail', $q->id);
                            $detailLabel = 'Xem bài nộp (' . $totalSub . ') →';
                            $detailVariant = 'secondary';
                        } else {
                            $detailUrl = route('center.gv.marking_chapter_detail', ['id' => $q->id, 'grading_status' => 'unsubmitted']);
                            $detailLabel = 'DS chưa nộp bài →';
                            $detailVariant = 'secondary';
                        }
                    @endphp
                    <x-center.form-button
                        :href="$detailUrl"
                        :variant="$detailVariant"
                        style="min-height:36px;padding:0 16px;font-size:12px">
                        {{ $detailLabel }}
                    </x-center.form-button>
                </div>
            </div>
        @endforeach
    </div>

    @if($quizzes->lastPage() > 1)
        <x-center.pagination :paginator="$quizzes" item-label="bài quiz" />
    @endif
@else
    <div class="marking-empty">
        <i class="fa fa-folder-open-o"></i>
        <h4>Không tìm thấy bài quiz nào phù hợp</h4>
        <p style="margin:0 0 16px;font-size:13px">Hãy thử thay đổi điều kiện lọc hoặc từ khóa tìm kiếm.</p>
        <x-center.form-button :href="route('center.gv.marking_chapter_list')" variant="secondary" style="margin-top:8px">
            <i class="fa fa-refresh"></i> Đặt lại bộ lọc
        </x-center.form-button>
    </div>
@endif

<!-- Modal Xem nhanh Đề bài & Đáp án mẫu -->
<div class="modal fade" id="quizPreviewModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div style="display:flex;align-items:center;gap:12px;flex:1;min-width:0;padding-right:16px">
                    <div style="width:38px;height:38px;border-radius:10px;background:#fef2f2;color:var(--primary-color, #1E3A8A);display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0">
                        <i class="fa fa-file-text-o"></i>
                    </div>
                    <div style="min-width:0;flex:1">
                        <h4 class="modal-title" id="quizPreviewTitle" style="font-weight:700;color:#0f172a;margin:0;font-size:16px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                            Đề bài &amp; Barem chấm
                        </h4>
                        <div style="font-size:12px;color:#64748b;margin-top:2px">Nội dung câu hỏi và hướng dẫn chấm điểm chi tiết</div>
                    </div>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" title="Đóng">
                    <i class="fa fa-times"></i>
                </button>
            </div>
            <div class="modal-body" id="quizPreviewBody">
                <div style="text-align:center;padding:40px 0;color:#94a3b8">
                    <i class="fa fa-circle-o-notch fa-spin fa-2x"></i>
                    <p style="margin-top:10px;font-size:13px">Đang tải nội dung đề bài...</p>
                </div>
            </div>
            <div class="modal-footer">
                <x-center.form-button type="button" variant="secondary" data-dismiss="modal">Đóng</x-center.form-button>
            </div>
        </div>
    </div>
</div>

<script>
function openQuizPreviewModal(quizId, quizTitle) {
    const titleEl = document.getElementById('quizPreviewTitle');
    const bodyEl = document.getElementById('quizPreviewBody');
    if (titleEl) {
        titleEl.textContent = quizTitle || 'Đề bài & Barem chấm';
    }
    if (bodyEl) {
        bodyEl.innerHTML = '<div style="text-align:center;padding:40px 0;color:#94a3b8"><i class="fa fa-circle-o-notch fa-spin fa-2x"></i><p style="margin-top:10px;font-size:13px">Đang tải nội dung đề bài...</p></div>';
    }
    $('#quizPreviewModal').modal('show');

    fetch('/gv/center/cham-bai-chapter/quiz/' + quizId + '/preview')
        .then(function(res) { return res.json(); })
        .then(function(data) {
            let html = '';
            if (!data || !data.questions || data.questions.length === 0) {
                bodyEl.innerHTML = '<div style="text-align:center;padding:30px;color:#94a3b8">Bài quiz này chưa có câu hỏi nào.</div>';
                return;
            }

            data.questions.forEach(function(q, i) {
                const isEssay = ['essay', 'long_answer', 'short_answer', 'GHI_AM', 'TAI_FILE'].includes(q.type);
                html += '<div style="background:#ffffff;border:1px solid #e2e8f0;border-left:4px solid ' + (isEssay ? '#e11d48' : '#3b82f6') + ';border-radius:12px;padding:18px;margin-bottom:14px;box-shadow:0 1px 3px rgba(15,23,42,0.03)">';
                html += '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">';
                html += '<div style="font-weight:700;color:#1e293b;font-size:14px;display:flex;align-items:center">Câu ' + (i + 1) + '<span style="font-size:11px;font-weight:700;padding:2px 8px;border-radius:6px;background:' + (isEssay ? '#fff1f2' : '#eff6ff') + ';color:' + (isEssay ? '#e11d48' : '#2563eb') + ';margin-left:8px">' + (isEssay ? 'TỰ LUẬN' : 'TRẮC NGHIỆM') + '</span></div>';
                html += '<span style="font-weight:700;color:#334155;background:#f1f5f9;padding:3px 10px;border-radius:8px;font-size:12.5px">' + q.points + 'đ</span>';
                html += '</div>';
                html += '<div style="font-size:14px;color:#1e293b;margin-bottom:12px;line-height:1.6">' + q.content + '</div>';

                if (q.answers && q.answers.length > 0) {
                    html += '<div style="display:grid;gap:6px;margin-top:8px">';
                    q.answers.forEach(function(ans) {
                        const isCorrect = ans.is_correct == 1;
                        html += '<div style="padding:9px 14px;border-radius:8px;font-size:13px;border:' + (isCorrect ? '1.5px solid #86efac' : '1px solid #e2e8f0') + ';background:' + (isCorrect ? '#f0fdf4' : '#fff') + ';color:' + (isCorrect ? '#166534' : '#475569') + ';font-weight:' + (isCorrect ? '700' : '500') + ';display:flex;align-items:center;gap:8px">';
                        html += (isCorrect ? '<i class="fa fa-check-circle" style="color:#16a34a;font-size:14px"></i>' : '<i class="fa fa-circle-o" style="color:#94a3b8;font-size:13px"></i>') + '<span>' + ans.content + '</span>';
                        html += '</div>';
                    });
                    html += '</div>';
                }

                if (q.explanation) {
                    html += '<div style="margin-top:12px;padding:12px 16px;border-radius:8px;background:#fffbeb;border:1px solid #fef3c7;font-size:13px;line-height:1.6">';
                    html += '<div style="font-weight:700;color:#92400e;margin-bottom:4px;display:flex;align-items:center;gap:6px"><i class="fa fa-lightbulb-o" style="color:#d97706;font-size:15px"></i> Hướng dẫn chấm / Barem gợi ý:</div>';
                    html += '<div style="white-space:pre-wrap;color:#78350f">' + q.explanation + '</div>';
                    html += '</div>';
                }
                html += '</div>';
            });

            bodyEl.innerHTML = html;
        })
        .catch(function(err) {
            bodyEl.innerHTML = '<div style="text-align:center;padding:30px;color:#ef4444"><i class="fa fa-exclamation-triangle"></i> Lỗi khi tải đề bài. Vui lòng thử lại.</div>';
        });
}
</script>
@endsection
