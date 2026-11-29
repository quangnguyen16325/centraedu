@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-action-buttons.css') }}">
<style>
.kq-section-toggle{border:0;background:transparent;padding:0;margin:0;font:inherit;color:#7f1d1d;cursor:pointer}
.kq-section-toggle .kq-result-score{gap:8px}
.kq-section-toggle .fa-angle-down{font-size:13px;color:#8b1e28;transition:transform .15s ease}
.kq-section-toggle:hover .kq-result-score,.kq-section-toggle[aria-expanded="true"] .kq-result-score{border-color:#e8bfc2;background:#fff5f5;color:#8b1e28}
.kq-section-toggle[aria-expanded="true"] .fa-angle-down{transform:rotate(180deg)}
.kq-section-toggle:focus-visible{outline:2px solid #a33b43;outline-offset:4px;border-radius:8px}
.kq-section-detail-row[hidden]{display:none}
.center-data-table .kq-section-detail-row>td{padding:16px;background:#fafbfd;text-align:left;white-space:normal}
.kq-result-table-wrap{container-type:inline-size}
.kq-section-detail-panel{position:sticky;right:0;width:560px;max-width:calc(100cqw - 32px);margin-left:auto;padding:14px 16px;border:1px solid #e2e8f0;border-radius:12px;background:#fff}
.kq-section-detail-heading{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:12px;flex-wrap:wrap}
.kq-section-detail-heading strong{font-size:13px;color:#18243b}
.kq-section-detail-heading strong i{margin-right:6px}
@media(max-width:1024px){.kq-section-detail-panel{right:0;max-width:calc(100vw - 80px);padding:12px}.kq-section-detail-heading{align-items:flex-start;flex-direction:column;gap:4px}}


.center-data-cell-main.kq-contact-full{white-space:normal;overflow:visible;text-overflow:clip;overflow-wrap:anywhere}
.kq-class-meta{display:block;margin-top:4px;color:#94a3b8;font-size:11px;font-weight:500;line-height:16px}
.kq-student-code{font-size:12px;font-weight:600;color:#475569;background:#f1f5f9;padding:2px 8px;border-radius:6px}
.kq-score{font-size:16px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;min-width:88px;padding:0 10px;height:40px;border-radius:10px;white-space:nowrap;border:1px solid transparent}
.kq-result-score{display:inline-flex;align-items:center;justify-content:center;min-width:88px;padding:6px 10px;border:1px solid #e2e8f0;border-radius:8px;background:#f8fafc;color:#0f172a;font-weight:800;white-space:nowrap}
.kq-pass{background:#ecfdf5;color:#059669;border-color:#a7f3d0}
.kq-fail{background:#fef2f2;color:#b91c1c;border-color:#fecaca}
.kq-absent{background:#f8fafc;color:#64748b;border-color:#e2e8f0}
.kq-need-grading{background:#fff7ed;color:#c2410c;border-color:#fed7aa}
.kq-status-passed,.kq-status-failed,.kq-status-absent,.kq-status-need-grading{display:inline-block;line-height:20px;padding:0 8px;border-radius:6px;font-size:12px;font-weight:700;white-space:nowrap}
.kq-score-cell{display:flex;flex-direction:column;align-items:flex-start;gap:3px}
.kq-score-cell .kq-score{height:30px;min-width:72px;font-size:14px;border-radius:8px}
.kq-score-meta{font-size:12px;line-height:1.35;color:#475569;white-space:nowrap}
.kq-score-meta.is-muted{color:#94a3b8;font-size:11px}
.kq-status-passed{background:#ecfdf5;color:#059669;border:1px solid #a7f3d0}
.kq-status-failed{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca}
.kq-status-absent{background:#f8fafc;color:#64748b;border:1px solid #e2e8f0}
.kq-status-need-grading{background:#fff7ed;color:#c2410c;border:1px solid #fed7aa}
.kq-email-sent,.kq-email-pending{display:inline-block;line-height:20px;padding:0 8px;border-radius:6px;font-size:12px;font-weight:700}
.kq-email-sent{background:#ecfdf5;color:#059669;border:1px solid #a7f3d0}
.kq-email-pending{background:#f8fafc;color:#64748b;border:1px solid #e2e8f0}
.kq-btn{height:40px;border:0;border-radius:10px;padding:0 14px;font-weight:700;font-size:13px;display:inline-flex;align-items:center;justify-content:center;gap:6px;text-decoration:none;cursor:pointer;white-space:nowrap}
.kq-btn-primary{background:var(--primary-color,#1E3A8A);color:#fff}
.kq-btn-outline{background:#fff;color:#334155;border:1px solid #e2e8f0}
.kq-empty{text-align:center;padding:60px 24px;color:#94a3b8}
.kq-empty i{font-size:48px;display:block;margin-bottom:12px;color:#93c5fd}
.kq-filter-date-error{display:block;margin:6px 0 0;color:#b91c1c;font-size:11px;line-height:16px;font-weight:600}
.kq-filter-date-error[hidden]{display:none}

.kq-modal-overlay{position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(15,23,42,.6);backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px);z-index:99999;display:none;align-items:center;justify-content:center;padding:16px;opacity:0;visibility:hidden;transition:opacity .25s cubic-bezier(.16,1,.3,1),visibility .25s cubic-bezier(.16,1,.3,1)}
.kq-modal-overlay.active{opacity:1;visibility:visible}
.kq-modal-card{position:relative;background:#fff;border-radius:20px;box-shadow:0 25px 50px -12px rgba(15,23,42,.25),0 0 0 1px rgba(226,232,240,.8);max-width:440px;width:100%;padding:28px 24px 24px;text-align:center;transform:scale(.92) translateY(10px);transition:transform .25s cubic-bezier(.16,1,.3,1)}
.kq-modal-overlay.active .kq-modal-card{transform:scale(1) translateY(0)}
.kq-modal-close-btn{position:absolute;top:16px;right:16px;width:32px;height:32px;border-radius:50%;border:none;background:#f1f5f9;color:#64748b;font-size:20px;line-height:1;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .2s ease;outline:none}
.kq-modal-close-btn:hover{background:#fee2e2;color:#dc2626;transform:rotate(90deg)}
.kq-modal-icon{width:60px;height:60px;border-radius:50%;margin:0 auto 16px;display:flex;align-items:center;justify-content:center;font-size:24px;transition:all .2s ease}
.kq-modal-icon.icon-delete{background:#fee2e2;color:#dc2626;box-shadow:0 0 0 8px #fef2f2}
.kq-modal-icon.icon-info{background:#e0f2fe;color:#0284c7;box-shadow:0 0 0 8px #f0f9ff}
.kq-modal-title{margin:0 0 8px;font-size:19px;font-weight:700;color:#0f172a;line-height:1.3}
.kq-modal-body{font-size:14px;color:#475569;line-height:1.6;margin-bottom:24px;padding:0 8px}
.kq-modal-footer{display:flex;gap:12px;justify-content:center}
.kq-modal-footer .kq-btn{flex:1;height:44px;border-radius:12px;font-size:14px}

</style>

<div class="col-md-12">
    <x-center.page-header
        title="{{ $pageTitle }}"
        description="{{ $pageSubtitle }}"
        icon="fa-bar-chart"
    >
        <x-slot:actions>
            @unless(session('is_trial_report_viewer'))
            <a href="{{ route($pendingSubmitRoute, $pendingSubmitQuery) }}" class="center-page-header-btn">
                <i class="fa fa-clock-o"></i> <span>{{ $pendingSubmitLabel }}</span>
            </a>
            @endunless
        </x-slot:actions>
    </x-center.page-header>

    @isset($learningScope)
        @include('trungtam.kqhocvien._scope_tabs')
    @endisset

    <x-center.filter-bar
        id="kqFilterForm"
        class="kq-filter-bar"
        layout="spacious"
        method="GET"
        :action="$indexPath"
        title="Bộ lọc"
        search-name="search"
        :search-label="$searchLabel"
        :search-value="$filters['search'] ?? ''"
        :search-placeholder="$searchPlaceholder"
        :reset-url="$indexPath"
    >
        <x-slot:fields>
            <x-center.form-select
                id="kqFilterSite"
                name="site_code"
                label="Site"
                placeholder="Tất cả site"
                :options="$siteFilterOptions"
                :selected="$filters['site_code'] ?? ''"
            />
            @if($showClassFilter)
            <x-center.searchable-select
                id="kqFilterClass"
                :name="$classFilterParam"
                :label="$classFilterLabel"
                :placeholder="$classFilterAll"
                :options="$classOptions"
                :selected="$filters[$classFilterParam] ?? ''"
                search-placeholder="Tìm lớp học..."
            />
            @endif
            <x-center.form-select
                id="kqFilterResultStatus"
                :name="$resultStatusFilterParam"
                :label="$resultStatusFilterLabel"
                :placeholder="$resultStatusFilterAll"
                :options="$resultStatusOptions"
                :selected="$currentResultStatus"
            />
            <x-center.form-select
                id="kqFilterSort"
                :name="$sortFilterParam"
                :label="$sortLabel"
                :options="$sortOptions"
                :selected="$currentSort"
                :show-placeholder="false"
            />
            <div class="kq-filter-date-field">
                <label class="center-filter-label" for="kqFilterFrom_visible">Từ ngày</label>
                <x-center.form-date id="kqFilterFrom" name="from" label="Từ ngày" :value="$filters['from'] ?? ''" />
                <p id="kqFilterFromError" class="kq-filter-date-error" role="alert" @if(!$errors->has('from')) hidden @endif>{{ $errors->first('from') }}</p>
            </div>
            <div class="kq-filter-date-field">
                <label class="center-filter-label" for="kqFilterTo_visible">Đến ngày</label>
                <x-center.form-date id="kqFilterTo" name="to" label="Đến ngày" :value="$filters['to'] ?? ''" />
                <p id="kqFilterToError" class="kq-filter-date-error" role="alert" @if(!$errors->has('to')) hidden @endif>{{ $errors->first('to') }}</p>
            </div>
            <x-center.form-select
                id="kqFilterLevel"
                name="level_code"
                label="Level"
                placeholder="Tất cả level"
                :options="$levelFilterOptions"
                :selected="$filters['level_code'] ?? ''"
            />
            @if($showRoundFilter)
                <div>
                    <x-center.searchable-select
                        id="kqFilterRound"
                        name="round_id"
                        label="Đợt thi"
                        placeholder="Tất cả đợt thi"
                        search-placeholder="Tìm đợt thi..."
                        :options="$roundOptions"
                        :selected="$filters['round_id'] ?? ''"
                    />
                    <p id="kqFilterRoundError" class="kq-filter-date-error" role="alert" @if(!$errors->has('round_id')) hidden @endif>{{ $errors->first('round_id') }}</p>
                </div>
            @else
            <x-center.form-select
                id="kqFilterExamKind"
                name="exam_kind"
                :label="$examKindFilterLabel"
                :placeholder="$filterAllExamKind"
                :options="$examKindOptions"
                :selected="$filters['exam_kind'] ?? ''"
            />
            @endif
            <x-center.form-select
                id="kqFilterEmailStatus"
                name="email_status"
                :label="$emailStatusFilterLabel"
                :placeholder="$filterAllEmailStatus"
                :options="$emailStatusOptions"
                :selected="$filters['email_status'] ?? ''"
            />
        </x-slot:fields>
    </x-center.filter-bar>

    <div class="center-data-table-panel">
        <div class="center-data-table-panel-head">
            <span class="center-data-table-panel-title">{{ $listTitle }}</span>
            <span class="center-data-table-panel-meta">{{ $listMeta }}</span>
        </div>

        @if(!$isEmptyFilteredList && !$isEmptyDefaultList)
            <div class="center-data-table-scroll-hint">
                <i class="fa fa-arrows-h"></i> Cuộn ngang để xem toàn bộ thông tin bảng
            </div>
        @endif

        @if($isEmptyFilteredList)
            <div class="kq-empty"><i class="fa fa-inbox"></i>{{ $emptyMessage }}</div>
        @elseif($isEmptyDefaultList)
            <div class="kq-empty"><i class="fa fa-bar-chart"></i>{{ $emptyDefaultMessage }}</div>
        @else
            <x-center.data-table :min-width="$tableMinWidth" :layout="$tableLayout" :label="$listTitle" wrapper-class="kq-result-table-wrap">
                <x-slot:head>
                    <tr>
                        @if($isGuestList)
                            <th style="width:60px;text-align:center">STT</th>
                            <th style="width:180px">Họ và tên</th>
                            <th style="width:220px">Email</th>
                            <th style="width:130px">SĐT</th>
                            <th style="width:250px">Đề thi</th>
                            <th style="width:170px">Thời gian thi</th>
                            <th style="width:130px;text-align:center">Điểm thi</th>
                            <th style="width:160px;text-align:center">Thao tác</th>
                        @else
                            <th>{{ $columnStt }}</th>
                            <th>{{ $columnStudent }}</th>
                            <th>{{ $columnStudentEmail }}</th>
                            <th>{{ $columnCourse }}</th>
                            <th>{{ $columnExam }}</th>
                            <th style="text-align:center">{{ $columnQuestionCount }}</th>
                            <th>{{ $columnExamTime }}</th>
                            <th>{{ $columnScore }}</th>
                            <th>{{ $columnStatus }}</th>
                            <th style="text-align:center">{{ $columnAttemptCount }}</th>
                            <th>{{ $columnEmailStatus }}</th>
                            <th>{{ $columnActions }}</th>
                        @endif
                    </tr>
                </x-slot:head>
                    @foreach($attempts as $attempt)
                        <tr>
                            @if($isGuestList)
                                <td style="text-align:center;color:#64748b;font-weight:700">{{ $attempt->stt }}</td>
                                <td>
                                    <span class="center-data-cell-main kq-contact-full" title="{{ $attempt->student_name_display }}">{{ $attempt->student_name_display }}</span>
                                    <span class="center-data-cell-sub">Khách vãng lai</span>
                                </td>
                                <td>
                                    <span class="center-data-cell-main kq-contact-full" title="{{ $attempt->email_display }}">{{ $attempt->email_display }}</span>
                                    <span class="center-data-cell-sub">
                                        <span class="{{ $attempt->email_sent ? 'kq-email-sent' : 'kq-email-pending' }}" title="{{ $attempt->email_status_display }}">{{ $attempt->email_status_short }}</span>
                                    </span>
                                </td>
                                <td title="{{ $attempt->phone_display }}">{{ $attempt->phone_display }}</td>
                                <td>
                                    <span class="center-data-cell-main kq-contact-full" title="{{ $attempt->exam_title_display }}">{{ $attempt->exam_title_display }}</span>
                                </td>
                                <td>
                                    <span class="center-data-cell-main">{{ $attempt->duration_display }}</span>
                                    <span class="center-data-cell-sub">{{ $attempt->timeline_display }}</span>
                                </td>
                                <td style="text-align:center">
                                    @if(!empty($attempt->section_rows))
                                        <button type="button" class="kq-section-toggle" data-section-toggle="kqSectionScores{{ $attempt->id }}" aria-expanded="false" aria-controls="kqSectionScores{{ $attempt->id }}" title="Xem điểm từng phần" aria-label="Xem điểm từng phần của {{ $attempt->student_name_display }}">
                                            <span class="kq-result-score">{{ $attempt->score_display }} <i class="fa fa-angle-down" aria-hidden="true"></i></span>
                                        </button>
                                    @else
                                        <span class="kq-result-score">{{ $attempt->score_display }}</span>
                                    @endif
                                    <span class="center-data-cell-sub">
                                        <span class="{{ $attempt->result_status_class }}">{{ $attempt->result_status_label }}</span>
                                    </span>
                                </td>
                            @else
                                <td>{{ $attempt->stt }}</td>
                                <td style="font-weight:600;color:#1e293b">{{ $attempt->student_label_display }}</td>
                                <td style="font-size:12px;color:#475569">{{ $attempt->student_email_display }}</td>
                                <td style="font-size:12px;color:#475569">{{ $attempt->course_name_display }}</td>
                                <td style="font-weight:600;color:#334155">
                                    {{ $attempt->exam_title_display }}
                                    @if($attempt->class_name_display)
                                        <span class="kq-class-meta">
                                            <i class="fa fa-users"></i>
                                            {{ $attempt->class_name_display }}
                                            @if($attempt->class_code_display)
                                                ({{ $attempt->class_code_display }})
                                            @endif
                                        </span>
                                    @endif
                                </td>
                                <td style="text-align:center">{{ $attempt->question_count_display }}</td>
                                <td style="font-size:12px;color:#64748b;white-space:nowrap">{{ $attempt->time_display }}</td>
                                <td>
                                    <div class="kq-score-cell">
                                        <span class="kq-score {{ $attempt->score_class }}">{{ $attempt->score_display }}</span>
                                        @if($attempt->correct_display)
                                            <span class="kq-score-meta">{{ $attempt->correct_display }}</span>
                                        @endif
                                        @if($attempt->pass_rule_display)
                                            <span class="kq-score-meta is-muted">{{ $attempt->pass_rule_display }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <span class="{{ $attempt->result_status_class }}">{{ $attempt->result_status_label }}</span>
                                </td>
                                <td style="text-align:center">{{ $attempt->attempt_count_display }}</td>
                                <td>
                                    <span class="{{ $attempt->email_sent ? 'kq-email-sent' : 'kq-email-pending' }}">{{ $attempt->email_status_display }}</span>
                                </td>
                            @endif
                            <td>
                                <div style="display:flex;gap:4px;align-items:center;justify-content:center;">
                                    @if($attempt->can_view_detail)
                                    <a href="{{ route($detailRoute, ['id' => $attempt->id] + $navigationQuery) }}" class="center-act-btn center-act-btn-view" title="Xem chi tiết lượt làm bài"><i class="fa fa-eye"></i></a>
                                    @else
                                        <button type="button" class="center-act-btn is-disabled" title="Lượt bỏ thi không có chi tiết bài làm" aria-label="Lượt bỏ thi không có chi tiết bài làm" disabled><i class="fa fa-eye" aria-hidden="true"></i></button>
                                    @endif
                                    @if($attempt->can_view_detail)
                                    <a href="{{ route($exportPdfRoute, ['attemptId' => $attempt->id] + $navigationQuery) }}" class="center-act-btn center-act-btn-info" title="{{ $labelExportPdf }}" aria-label="{{ $labelExportPdf }}"><i class="fa fa-file-pdf-o" aria-hidden="true"></i></a>
                                    @else
                                        <button type="button" class="center-act-btn is-disabled" title="Lượt bỏ thi không có kết quả để xuất PDF" aria-label="Lượt bỏ thi không có kết quả để xuất PDF" disabled><i class="fa fa-file-pdf-o" aria-hidden="true"></i></button>
                                    @endif
                                    @unless(session('is_trial_report_viewer'))
                                    @if($attempt->can_send_email)
                                        <form method="post" action="{{ route($sendEmailRoute, ['attemptId' => $attempt->id] + $navigationQuery) }}" style="margin:0" class="js-confirm-form" data-confirm-title="Xác nhận gửi email" data-confirm-message="{{ $confirmSendEmail }}" data-confirm-btn="Gửi mail" data-confirm-type="info">
                                            @csrf
                                            <button type="submit" class="center-act-btn center-act-btn-success" title="{{ $labelSendEmail }}"><i class="fa fa-paper-plane"></i></button>
                                        </form>
                                    @elseif($attempt->show_disabled_email_button)
                                        <button type="button" class="center-act-btn is-disabled" style="background:#f1f5f9;border-color:#e2e8f0;color:#94a3b8" title="{{ $labelSendEmailDisabled }}" disabled><i class="fa fa-paper-plane"></i></button>
                                    @endif
                                    <form method="post" action="{{ route($destroyRoute, ['attemptId' => $attempt->id] + $navigationQuery) }}" style="margin:0" class="js-confirm-form" data-confirm-title="Xác nhận xóa lượt thi" data-confirm-message="Bạn có chắc chắn muốn xóa lượt làm bài thi này của học viên {{ $attempt->student_name_display }}?" data-confirm-btn="Xóa lượt thi" data-confirm-type="delete">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="center-act-btn center-act-btn-danger" title="Xóa lượt thi">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                        @if($isGuestList && !empty($attempt->section_rows))
                            <tr id="kqSectionScores{{ $attempt->id }}" class="kq-section-detail-row" hidden>
                                <td colspan="8">
                                    <div class="kq-section-detail-panel">
                                        <div class="kq-section-detail-heading">
                                            <strong><i class="fa fa-bar-chart" aria-hidden="true"></i> Điểm từng phần thi</strong>
                                            </div>
                                        @include('trungtam.kqthi._section_scores', ['sectionRows' => $attempt->section_rows])
                                    </div>
                                </td>
                            </tr>
                        @endif
                    @endforeach
            </x-center.data-table>
        @endif

        @if($attempts->hasPages())
            @include('center.partials.center_pagination', ['paginator' => $attempts, 'itemLabel' => 'lượt thi'])
        @endif
    </div>
</div>

<div id="kqConfirmModal" class="kq-modal-overlay">
    <div class="kq-modal-card">
        <button type="button" class="kq-modal-close-btn" id="kqModalCloseX" aria-label="Đóng">&times;</button>
        <div class="kq-modal-icon" id="kqModalIcon"><i class="fa fa-exclamation-triangle"></i></div>
        <h4 class="kq-modal-title" id="kqModalTitle">Xác nhận</h4>
        <div class="kq-modal-body" id="kqModalMessage">
            Bạn có chắc chắn muốn thực hiện thao tác này?
        </div>
        <div class="kq-modal-footer">
            <button type="button" class="kq-btn kq-btn-outline" id="kqModalCancelBtn">Hủy bỏ</button>
            <button type="button" class="kq-btn kq-btn-primary" id="kqModalConfirmBtn">Xác nhận</button>
        </div>
    </div>
</div>

<script>
(function () {
    const rootContainer = document.querySelector('.col-md-12');
    const supportsAjax = !!(rootContainer && window.fetch && window.DOMParser && window.AbortController);
    let pendingForm = null;
    let activeRequest = null;

    function buildFilterUrl(form) {
        const params = new URLSearchParams(new FormData(form));

        return form.getAttribute('action') + '?' + params.toString();
    }

    function setDateFilterError(field, message) {
        const errorElement = document.getElementById('kqFilter' + ('from' === field ? 'From' : 'To') + 'Error');

        if (!errorElement) {
            return;
        }

        errorElement.textContent = message || '';
        errorElement.hidden = !message;
    }

    function clearDateFilterErrors() {
        setDateFilterError('from', '');
        setDateFilterError('to', '');
        const roundError = document.getElementById('kqFilterRoundError');

        if (roundError) {
            roundError.textContent = '';
            roundError.hidden = true;
        }
    }

    function validateDateRange(form) {
        clearDateFilterErrors();

        const fromInput = form.elements.namedItem('from');
        const toInput = form.elements.namedItem('to');
        const from = fromInput ? fromInput.value.trim() : '';
        const to = toInput ? toInput.value.trim() : '';
        const datePattern = /^\d{4}-\d{2}-\d{2}$/;
        let isValid = true;

        if (from && !datePattern.test(from)) {
            setDateFilterError('from', 'Từ ngày không hợp lệ.');
            isValid = false;
        }

        if (to && !datePattern.test(to)) {
            setDateFilterError('to', 'Đến ngày không hợp lệ.');
            isValid = false;
        }

        if (isValid && from && to && to < from) {
            setDateFilterError('to', 'Đến ngày phải bằng hoặc sau Từ ngày.');
            isValid = false;
        }

        return isValid;
    }

    function renderValidationErrors(errors) {
        clearDateFilterErrors();
        setDateFilterError('from', errors.from && errors.from[0] ? errors.from[0] : '');
        setDateFilterError('to', errors.to && errors.to[0] ? errors.to[0] : '');
        const roundError = document.getElementById('kqFilterRoundError');

        if (roundError && errors.round_id && errors.round_id[0]) {
            roundError.textContent = errors.round_id[0];
            roundError.hidden = false;
        }
    }

    function loadKqPage(url, updateHistory) {
        if (!supportsAjax) {
            window.location.href = url;

            return;
        }

        if (activeRequest) {
            activeRequest.abort();
        }

        const requestController = new AbortController();

        activeRequest = requestController;
        rootContainer.setAttribute('aria-busy', 'true');

        fetch(url, {
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            signal: requestController.signal
        })
            .then(function (response) {
                if (422 === response.status) {
                    return response.json().then(function (payload) {
                        renderValidationErrors(payload.errors || {});

                        return null;
                    });
                }

                if (!response.ok) {
                    throw new Error('Unable to load exam results.');
                }

                return response.text();
            })
            .then(function (html) {
                if (null === html) {
                    return;
                }

                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newContainer = doc.querySelector('.col-md-12');

                if (!newContainer) {
                    window.location.href = url;

                    return;
                }

                rootContainer.innerHTML = newContainer.innerHTML;

                if (updateHistory) {
                    window.history.pushState({}, '', url);
                }

                if (window.CenterFormSelect) {
                    window.CenterFormSelect.initialize(rootContainer);
                }

                if (window.CenterSearchableSelect) {
                    window.CenterSearchableSelect.initialize(rootContainer);
                }

                if (window.CenterFormDate) {
                    window.CenterFormDate.initialize(rootContainer);
                }

                window.dispatchEvent(new Event('resize'));
            })
            .catch(function (error) {
                if ('AbortError' === error.name) {
                    return;
                }

                window.location.href = url;
            })
            .finally(function () {
                if (activeRequest === requestController) {
                    activeRequest = null;
                    rootContainer.removeAttribute('aria-busy');
                }
            });
    }

    function openConfirm(form) {
        const modalOverlay = document.getElementById('kqConfirmModal');
        const modalTitle = document.getElementById('kqModalTitle');
        const modalMessage = document.getElementById('kqModalMessage');
        const modalIcon = document.getElementById('kqModalIcon');
        const confirmBtn = document.getElementById('kqModalConfirmBtn');

        pendingForm = form;
        const title = form.getAttribute('data-confirm-title') || 'Xác nhận';
        const message = form.getAttribute('data-confirm-message') || '';
        const btnText = form.getAttribute('data-confirm-btn') || 'Xác nhận';
        const type = form.getAttribute('data-confirm-type') || 'info';

        if (!modalOverlay || !modalTitle || !modalMessage || !modalIcon || !confirmBtn) {
            form.submit();

            return;
        }

        modalTitle.textContent = title;
        modalMessage.textContent = message;
        confirmBtn.textContent = btnText;

        if (type === 'delete') {
            modalIcon.className = 'kq-modal-icon icon-delete';
            modalIcon.innerHTML = '<i class="fa fa-trash"></i>';
            confirmBtn.className = 'kq-btn';
            confirmBtn.style.background = '#dc2626';
            confirmBtn.style.color = '#fff';
        } else {
            modalIcon.className = 'kq-modal-icon icon-info';
            modalIcon.innerHTML = '<i class="fa fa-paper-plane"></i>';
            confirmBtn.className = 'kq-btn kq-btn-primary';
            confirmBtn.style.background = '';
            confirmBtn.style.color = '';
        }

        modalOverlay.style.display = 'flex';
        requestAnimationFrame(function () {
            modalOverlay.classList.add('active');
        });
    }

    function closeModal() {
        const modalOverlay = document.getElementById('kqConfirmModal');

        if (!modalOverlay) return;

        modalOverlay.classList.remove('active');
        setTimeout(function () {
            modalOverlay.style.display = 'none';
            pendingForm = null;
        }, 200);
    }

    document.addEventListener('submit', function (event) {
        const form = event.target instanceof HTMLFormElement ? event.target : null;

        if (!form) {
            return;
        }

        if (form.matches('#kqFilterForm')) {
            event.preventDefault();

            if (!validateDateRange(form)) {
                return;
            }

            loadKqPage(buildFilterUrl(form), true);

            return;
        }

        if (form.matches('.js-confirm-form')) {
            event.preventDefault();
            openConfirm(form);
        }
    });

    document.addEventListener('click', function (event) {
        const target = event.target instanceof Element ? event.target : null;

        if (!target) {
            return;
        }

        const sectionToggle = target.closest('[data-section-toggle]');

        if (sectionToggle && rootContainer.contains(sectionToggle)) {
            const detailRow = document.getElementById(sectionToggle.dataset.sectionToggle);

            if (detailRow) {
                const expanded = sectionToggle.getAttribute('aria-expanded') !== 'true';
                sectionToggle.setAttribute('aria-expanded', String(expanded));
                detailRow.hidden = !expanded;
            }

            return;
        }

        const resetLink = target.closest('#kqFilterForm .center-filter-btn-reset');

        if (resetLink && rootContainer.contains(resetLink)) {
            event.preventDefault();
            loadKqPage(resetLink.href, true);

            return;
        }

        const paginationLink = target.closest('.center-pagination a');

        if (paginationLink && rootContainer.contains(paginationLink)) {
            event.preventDefault();
            loadKqPage(paginationLink.href, true);

            return;
        }

        if (target.closest('#kqModalConfirmBtn') && pendingForm) {
            const targetForm = pendingForm;

            closeModal();
            targetForm.submit();

            return;
        }

        if (target.closest('#kqModalCancelBtn, #kqModalCloseX')) {
            closeModal();

            return;
        }

        const modalOverlay = document.getElementById('kqConfirmModal');

        if (modalOverlay && target === modalOverlay) {
            closeModal();
        }
    });

    window.addEventListener('popstate', function () {
        loadKqPage(window.location.href, false);
    });

    document.addEventListener('keydown', function (event) {
        const modalOverlay = document.getElementById('kqConfirmModal');

        if (event.key === 'Escape' && modalOverlay && modalOverlay.classList.contains('active')) {
            closeModal();
        }
    });
})();
</script>
@endsection
