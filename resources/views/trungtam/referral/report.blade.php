@extends('trungtam.center_admin_master')

@section('title', 'Báo cáo thi theo nguồn')

@section('content')
@foreach ($referralStylesheets as $stylesheetUrl)
    <link rel="stylesheet" href="{{ $stylesheetUrl }}">
@endforeach
<style>
    .referral-heading-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 16px; }
    .referral-attempt-total { display: flex; flex-direction: column; gap: 2px; padding-right: 20px; border-right: 1px solid #e2e8f0; }
    .referral-report-heading .referral-attempt-total strong { color: var(--primary-color, #1E3A8A); font-size: 32px; font-weight: 800; line-height: 1.1; font-variant-numeric: tabular-nums; }
    .referral-attempt-total span { color: #64748b; font-size: 12px; }
</style>

<div class="col-md-12 center-management-responsive referral-page">
    <x-center.page-header
        title="Nguồn học viên"
        description="Thống kê tham gia và kết quả các đợt thi thử theo nguồn học viên."
        icon="fa-bar-chart"
    >
        <x-slot:actions>
            <a class="center-page-header-btn" href="{{ $exportUrl }}" data-referral-export>
                <i class="fa fa-file-excel-o" aria-hidden="true"></i><span>Xuất Excel</span>
            </a>
        </x-slot:actions>
    </x-center.page-header>

    <nav class="referral-tabs" aria-label="Quản lý nguồn học viên">
        <a class="referral-tab" href="{{ $leadTabUrl }}"><i class="fa fa-list" aria-hidden="true"></i> Danh sách đăng ký</a>
        <a class="referral-tab is-active" href="{{ $resetUrl }}" aria-current="page"><i class="fa fa-bar-chart" aria-hidden="true"></i> Báo cáo thi theo nguồn</a>
        <a class="referral-tab" href="{{ route('ad.center.referral.index', ['tab' => 'links']) }}"><i class="fa fa-link" aria-hidden="true"></i> Quản lý link tracking</a>
    </nav>

    <x-center.filter-bar
        id="referralReportFilters"
        :action="route('ad.center.referral.index')"
        title="Bộ lọc báo cáo"
        layout="spacious"
        :search-name="false"
        :reset-url="$resetUrl"
    >
        <x-slot:fields>
            <input type="hidden" name="tab" value="report">
            @foreach ($filters['tracking_code'] as $trackingCode)
                <input type="hidden" name="tracking_code[]" value="{{ $trackingCode }}">
            @endforeach
            <x-center.form-select id="referralCountMode" name="count_mode" label="Thống kê theo" :options="$countModeOptions" :selected="$filters['count_mode']" :show-placeholder="false" />
            <x-center.form-select id="referralCompletion" name="completion" label="Hoàn thành bài thi" :options="$completionOptions" :selected="$filters['completion']" :show-placeholder="false" />
            <x-center.searchable-select id="reportRound" name="round_id" label="Đợt thi" placeholder="Tất cả đợt thi" search-placeholder="Tìm đợt thi..." :options="$roundOptions" :selected="$filters['round_id']" />
            <div>
                <label class="center-filter-label" for="reportDateFrom_visible">Bắt đầu thi từ ngày</label>
                <x-center.form-date id="reportDateFrom" name="date_from" :value="$filters['date_from']" label="Bắt đầu thi từ ngày" />
            </div>
            <div>
                <label class="center-filter-label" for="reportDateTo_visible">Đến ngày</label>
                <x-center.form-date id="reportDateTo" name="date_to" :value="$filters['date_to']" label="Đến ngày" />
            </div>
            <x-center.form-select id="reportGroup" name="group_by" label="Phân bổ theo" :options="$dimensionOptions" :selected="$filters['group_by']" :show-placeholder="false" />
            <x-center.form-select id="reportAttribution" name="attribution" label="Phân loại nguồn" :options="$attributionOptions" :selected="$filters['attribution']" :show-placeholder="false" />
            <x-center.searchable-select id="reportSource" name="utm_source" label="UTM Source" placeholder="Tất cả" search-placeholder="Tìm UTM Source..." :options="$sourceOptions" :selected="$filters['utm_source']" />
            <div>
                <label class="center-filter-label" for="reportMedium">UTM Medium chứa</label>
                <input id="reportMedium" class="center-filter-search-input referral-report-medium" name="utm_medium" value="{{ $filters['utm_medium'] }}" placeholder="Ví dụ: Tiktok_JLPT">
            </div>
            <x-center.searchable-select id="reportCampaign" name="utm_campaign" label="Mã khóa (UTM Campaign)" placeholder="Tất cả" search-placeholder="Tìm mã khóa..." :options="$campaignOptions" :selected="$filters['utm_campaign']" />
            <x-center.form-select id="reportPerPage" name="per_page" label="Số dòng / trang" :options="$perPageOptions" :selected="(string)$filters['per_page']" :show-placeholder="false" />
        </x-slot:fields>
    </x-center.filter-bar>

    <div class="center-data-table-panel referral-report-heading">
        <div>
            <h2>Kết quả thi · {{ $roundLabel }}</h2>
            <p><strong>{{ number_format($totals['participants']) }} {{ $unitLabel }} tham gia</strong> · {{ number_format($totals['attempts']) }} lượt làm bài</p>
            <p class="referral-report-count-note">{{ $countModeLabel }} · {{ $countModeDescription }}</p>
        </div>
        <div class="referral-heading-actions">
            <div class="referral-attempt-total" role="group" aria-label="Tổng lượt thi theo bộ lọc">
                <strong>{{ number_format($totals['attempts']) }}</strong>
                <span>Tổng lượt thi</span>
            </div>
            <span class="referral-report-chip"><i class="fa fa-filter" aria-hidden="true"></i> {{ $dimensionLabel }}</span>
        </div>
    </div>

    <div class="referral-summary-groups">
        <section aria-labelledby="referralProgressTitle">
            <h3 id="referralProgressTitle" class="referral-summary-title"><i class="fa fa-tasks" aria-hidden="true"></i> Tiến độ làm bài</h3>
            <x-center.stat-cards :items="$progressCards" />
        </section>
        <section aria-labelledby="referralOutcomeTitle">
            <h3 id="referralOutcomeTitle" class="referral-summary-title"><i class="fa fa-bar-chart" aria-hidden="true"></i> Kết quả bài đã nộp</h3>
            <x-center.stat-cards :items="$outcomeCards" />
        </section>
    </div>

    @if ($unidentifiedAttempts > 0)
        <p class="referral-report-help">{{ number_format($unidentifiedAttempts) }} lượt thi cũ thiếu định danh học viên chưa được tính vào tổng người để tránh đếm trùng.</p>
    @endif

    <div class="referral-report-rates" aria-label="Các tỷ lệ chuyển đổi">
        <div class="referral-rate-completed"><span>Tỷ lệ hoàn thành</span><strong>{{ $totals['completion_rate_label'] }}</strong><small>Hoàn thành / Tham gia</small></div>
        <div class="referral-rate-passed"><span>Tỷ lệ đỗ</span><strong>{{ $totals['pass_rate_label'] }}</strong><small>Đỗ / Đã có kết quả</small></div>
        <div class="referral-rate-failed"><span>Tỷ lệ chưa đỗ</span><strong>{{ $totals['fail_rate_label'] }}</strong><small>Chưa đỗ / Đã có kết quả</small></div>
    </div>

    <div class="center-data-table-panel">
        <div class="center-data-table-panel-head referral-distribution-head">
            <div>
                <span class="center-data-table-panel-title">Phân bổ theo {{ $dimensionLabel }}</span>
                <span class="center-data-table-panel-meta">{{ number_format($rows->total()) }} nhóm · Tỷ trọng tính trên {{ number_format($totals['participants']) }} {{ $unitLabel }} tham gia</span>
            </div>
            <div class="referral-view-switch" role="group" aria-label="Cách xem báo cáo">
                <button type="button" data-report-view="table" aria-pressed="true" aria-controls="referralTableView"><i class="fa fa-table" aria-hidden="true"></i> Bảng</button>
                <button type="button" data-report-view="chart" aria-pressed="false" aria-controls="referralChartView"><i class="fa fa-bar-chart" aria-hidden="true"></i> Biểu đồ</button>
            </div>
        </div>
        <p id="referralChartStatus" class="referral-chart-status" role="status" hidden></p>
        <div id="referralChartView" hidden>
            <div class="referral-chart-controls">
                <x-center.form-select id="referralChartMetric" name="chart_metric" label="Chỉ số so sánh" :options="$chartMetricOptions" selected="participants" :show-placeholder="false" />
                <span>Hiển thị {{ number_format($rows->count()) }} nhóm trên trang này · Đơn vị: {{ $unitLabel }}</span>
            </div>
            <div class="referral-chart-heading">
                <div><h3 id="referralChartTitle" data-dimension="{{ $dimensionLabel }}">Tham gia thi theo {{ $dimensionLabel }}</h3><span>Số {{ $unitLabel }} trong từng nhóm</span></div>
                <button type="button" id="referralDownloadChart" class="center-act-btn center-act-btn-view" title="Lưu biểu đồ thành ảnh PNG" aria-label="Lưu biểu đồ thành ảnh PNG" disabled><i class="fa fa-camera" aria-hidden="true"></i></button>
            </div>
            @if ($rows->count() > 0)
                <div class="referral-chart-scroll"><div id="referralChartCanvasWrap"><canvas id="referralReportChart" role="img" aria-label="Biểu đồ so sánh theo nhóm">Trở về chế độ Bảng để xem đầy đủ số liệu.</canvas></div></div>
            @else
                <p class="referral-report-empty">Chưa có lượt thi phù hợp với bộ lọc.</p>
            @endif
        </div>
        <div id="referralTableView">
        <div class="center-data-table-scroll-hint"><i class="fa fa-arrows-h" aria-hidden="true"></i> Cuộn ngang để xem toàn bộ báo cáo</div>
        <p class="referral-report-round-help"><i class="fa fa-angle-down" aria-hidden="true"></i> Bấm vào một dòng để xem kết quả từng cấp độ.</p>
        <x-center.data-table min-width="1280" label="Báo cáo thi theo nguồn học viên">
            <x-slot:head>
                <tr>
                    <th style="width:280px">{{ $dimensionLabel }}</th>
                    <th style="width:130px">Tham gia</th>
                    <th style="width:145px">Hoàn thành</th>
                    <th style="width:130px">Đỗ</th>
                    <th style="width:130px">Chưa đỗ</th>
                    <th style="width:130px">Chờ kết quả</th>
                    <th style="width:145px">Chưa hoàn thành</th>
                    <th style="width:110px">Lượt thi</th>
                </tr>
            </x-slot:head>
            @forelse ($rows as $row)
                <tr class="referral-round-row" data-round-id="{{ $row['expand_id'] }}">
                    <td>
                        <button type="button" class="referral-round-toggle" aria-expanded="false" aria-controls="{{ $row['controls'] }}" aria-label="Xem cấp độ của {{ $row['label'] }}">
                            <i class="fa fa-chevron-right" aria-hidden="true"></i>
                            <span><span class="referral-report-source" title="{{ $row['label'] }}">{{ $row['label'] }}</span><span class="center-data-cell-sub">{{ $row['summary_label'] }} · Xem cấp độ</span></span>
                        </button>
                    </td>
                    <td><a href="{{ $row['detail_url'] }}" title="Xem danh sách {{ $row['label'] }}"><strong>{{ number_format($row['participants']) }}</strong></a><span class="center-data-cell-sub">{{ $row['share_label'] }} tổng số</span></td>
                    <td><strong>{{ number_format($row['completed']) }}</strong><span class="center-data-cell-sub">{{ $row['completion_rate_label'] }} tham gia</span></td>
                    <td><x-center.badge tone="green">{{ number_format($row['passed']) }}</x-center.badge><span class="center-data-cell-sub">{{ $row['pass_rate_label'] }} có kết quả</span></td>
                    <td><x-center.badge tone="red">{{ number_format($row['failed']) }}</x-center.badge><span class="center-data-cell-sub">{{ $row['fail_rate_label'] }} có kết quả</span></td>
                    <td>{{ number_format($row['pending']) }}</td>
                    <td>{{ number_format($row['incomplete']) }}</td>
                    <td>{{ number_format($row['attempts']) }}</td>
                </tr>
                <tr id="{{ $row['expand_id'] }}" class="referral-level-note" data-round-parent="{{ $row['expand_id'] }}" hidden>
                    <td colspan="8">@if (empty($row['levels']))Chưa có cấp độ phù hợp.@else Kết quả theo cấp độ · {{ number_format($row['participants']) }} {{ $unitLabel }} tham gia trong nhóm.@endif</td>
                </tr>
                @foreach ($row['levels'] as $level)
                    <tr id="{{ $level['id'] }}" class="referral-level-row" data-round-parent="{{ $row['expand_id'] }}" hidden>
                        <td><span class="referral-level-label"><i class="fa fa-level-up fa-rotate-90" aria-hidden="true"></i> {{ $level['label'] }}</span>@if ($level['attempts'] === 0)<span class="center-data-cell-sub">Chưa có lượt thi phù hợp</span>@endif</td>
                        <td><strong>{{ number_format($level['participants']) }}</strong><span class="center-data-cell-sub">{{ $level['share_label'] }} {{ $row['share_caption'] }}</span></td>
                        <td><strong>{{ number_format($level['completed']) }}</strong><span class="center-data-cell-sub">{{ $level['completion_rate_label'] }} tham gia</span></td>
                        <td><x-center.badge tone="green">{{ number_format($level['passed']) }}</x-center.badge><span class="center-data-cell-sub">{{ $level['pass_rate_label'] }} có kết quả</span></td>
                        <td><x-center.badge tone="red">{{ number_format($level['failed']) }}</x-center.badge><span class="center-data-cell-sub">{{ $level['fail_rate_label'] }} có kết quả</span></td>
                        <td>{{ number_format($level['pending']) }}</td>
                        <td>{{ number_format($level['incomplete']) }}</td>
                        <td>{{ number_format($level['attempts']) }}</td>
                    </tr>
                @endforeach
            @empty
                <tr><td colspan="8" class="referral-report-empty"><i class="fa fa-bar-chart" aria-hidden="true"></i><strong>Chưa có lượt thi phù hợp</strong><span>Thử chọn đợt thi khác, mở rộng khoảng ngày hoặc đặt lại bộ lọc.</span></td></tr>
            @endforelse
        </x-center.data-table>
        </div>
        @if ($rows->hasPages())
            <x-center.pagination :paginator="$rows" :query="$filters" :item-label="$dimensionLabel" />
        @endif
    </div>

    <nav id="referralQuickTracking" class="referral-quick-tracking" aria-label="Xem nhanh theo mã tracking">
        <div class="referral-quick-tracking-heading">
            <strong><i class="fa fa-bolt" aria-hidden="true"></i> Xem theo mã tracking</strong>
            <span>Chọn nhiều mã · Bấm lại để bỏ chọn · Cập nhật toàn bộ báo cáo</span>
        </div>
        <div class="referral-quick-tracking-options">
            <a href="{{ $trackingPicker['reset_url'] }}" class="referral-quick-tracking-chip {{ empty($trackingPicker['selected']) ? 'is-active' : '' }}">Tất cả</a>
            @foreach ($trackingPicker['quick'] as $code)
                <a @if (!$code['disabled']) href="{{ $code['url'] }}" @else aria-disabled="true" @endif class="referral-quick-tracking-chip {{ $code['active'] ? 'is-active' : '' }}" @if ($code['active']) aria-current="true" @endif>{{ $code['label'] }}</a>
            @endforeach
            <details class="referral-tracking-menu">
                <summary>Tất cả mã <span>({{ count($trackingPicker['all']) }})</span> <i class="fa fa-chevron-down" aria-hidden="true"></i></summary>
                <div class="referral-tracking-menu-panel">
                    <input type="search" class="center-filter-search-input" placeholder="Tìm mã tracking..." aria-label="Tìm mã tracking" autocomplete="off" data-tracking-search>
                    <div class="referral-tracking-menu-list">
                        @foreach ($trackingPicker['all'] as $code)
                            <a @if (!$code['disabled']) href="{{ $code['url'] }}" @else aria-disabled="true" @endif class="referral-tracking-entry {{ $code['active'] ? 'is-active' : '' }}" data-code-keywords="{{ $code['keywords'] }}" @if ($code['active']) aria-current="true" @endif><span>{{ $code['label'] }}</span><i class="fa {{ $code['active'] ? 'fa-check-square' : 'fa-square-o' }}" aria-hidden="true"></i></a>
                        @endforeach
                        <span class="referral-tracking-empty" hidden>Không tìm thấy mã phù hợp.</span>
                    </div>
                </div>
            </details>
        </div>
        @if (!empty($trackingPicker['selected']))
            <div class="referral-tracking-selected" aria-label="Mã tracking đang chọn">
                <span>Đang chọn {{ count($trackingPicker['selected']) }} mã:</span>
                @foreach ($trackingPicker['selected'] as $code)
                    <a href="{{ $code['url'] }}" class="referral-quick-tracking-chip is-active" aria-label="Bỏ chọn {{ $code['label'] }}">{{ $code['label'] }} <i class="fa fa-times" aria-hidden="true"></i></a>
                @endforeach
                <a href="{{ $trackingPicker['reset_url'] }}" class="referral-tracking-clear">Bỏ chọn tất cả</a>
            </div>
        @endif
    </nav>

    <details class="center-data-table-panel referral-participants" id="referralParticipants" @if ($detailsOpen) open @endif>
        <summary class="referral-participants-summary">
            <span>
                <span class="center-data-table-panel-title"><i class="fa fa-users" aria-hidden="true"></i> Danh sách chi tiết</span>
                <span class="center-data-table-panel-meta">{{ $countModeLabel }} · {{ $detailLabel }} · <span data-detail-total>{{ number_format($details->total()) }}</span> {{ $unitLabel }}</span>
            </span>
            <span class="referral-participants-action">
                <span class="referral-participants-show">Mở danh sách</span>
                <span class="referral-participants-hide">Thu gọn</span>
                <i class="fa fa-chevron-down" aria-hidden="true"></i>
            </span>
        </summary>
        @include('trungtam.referral.report-details')
    </details>

    <details class="referral-report-help">
        <summary><i class="fa fa-info-circle" aria-hidden="true"></i> Hướng dẫn lọc &amp; cách tính số liệu</summary>
        <div class="referral-guide-grid">
            <section class="referral-guide-section" aria-labelledby="referralGuideFilters">
                <h3 id="referralGuideFilters"><i class="fa fa-filter" aria-hidden="true"></i> Lọc &amp; xem chi tiết</h3>
                <ol class="referral-guide-steps">
                    <li><strong>Chọn đợt thi</strong><p>Chọn một đợt hoặc Tất cả đợt thi để xem tổng các đợt thi thử.</p></li>
                    <li><strong>Thu hẹp dữ liệu</strong><p>Lọc theo ngày bắt đầu thi hoặc UTM. Các điều kiện áp dụng cùng lúc; khoảng ngày bao gồm cả ngày đầu và ngày cuối.</p></li>
            <li><strong>Chọn cách phân bổ, nhấn Lọc</strong><p>Đợt thi để so sánh các đợt; UTM Source / Medium / Mã khóa để so sánh nguồn, nội dung hoặc chiến dịch; Thiết bị / Hệ điều hành / Trình duyệt để xem học viên thi bằng máy gì (ghi nhận từ 09/11/2026, lượt cũ hiện Chưa ghi nhận). Chuyển Bảng / Biểu đồ để đổi cách xem; biểu đồ dùng các nhóm trên trang hiện tại. Ô Medium chứa tìm được một phần mã, ví dụ Livestream.</p></li>
                    <li><strong>Bấm một dòng để xem cấp độ</strong><p>Mở kết quả N5–N1 ngay dưới dòng đợt hoặc nguồn. Bấm lại để thu gọn.</p></li>
                </ol>
                <div class="referral-guide-actions"><p><strong>Đặt lại</strong> Xóa toàn bộ bộ lọc.</p><p><strong>Xuất Excel</strong> Lấy bộ lọc đã áp dụng, gồm tất cả các trang và cấp độ đang thu gọn. Số dòng / trang chỉ đổi cách hiển thị trên web.</p></div>
            </section>
            <section class="referral-guide-section" aria-labelledby="referralGuideResults">
                <h3 id="referralGuideResults"><i class="fa fa-bar-chart" aria-hidden="true"></i> Hiểu các chỉ số</h3>
                <dl class="referral-guide-definitions">
                    <div><dt>Tham gia / Lượt thi</dt><dd>Chỉ tính khi đã bắt đầu làm bài. Chọn Người tham gia để mỗi người tính một lần; chọn Lượt thi để tính từng lần thi, kể cả thi lại. Số lần thi trong danh sách tính theo toàn bộ lịch sử, không đặt lại theo bộ lọc.</dd></div>
                    <div><dt>Hoàn thành</dt><dd>Đã nộp ít nhất một bài trong phạm vi lọc, kể cả tự nộp khi hết giờ hoặc đang chờ chấm.</dd></div>
                    <div><dt>Chưa hoàn thành</dt><dd>Đã bắt đầu nhưng chưa nộp bài nào trong phạm vi lọc.</dd></div>
                    <div><dt>Đỗ</dt><dd>Có ít nhất một lượt đạt trong phạm vi đang xem.</dd></div>
                    <div><dt>Chưa đỗ</dt><dd>Đã nộp, chưa có lượt đạt và không còn bài chờ kết quả.</dd></div>
                    <div><dt>Chờ kết quả</dt><dd>Chưa có lượt đạt và còn bài chờ chấm hoặc thiếu dữ liệu xác định kết quả.</dd></div>
                </dl>
                <p class="referral-guide-example"><strong>Ví dụ cấp độ:</strong> Đỗ N5, trượt N4 → tổng nhóm là Đỗ; dòng N4 vẫn là Chưa đỗ.</p>
            </section>
            <section class="referral-guide-section referral-guide-ratios" aria-labelledby="referralGuideRatios">
                <h3 id="referralGuideRatios"><i class="fa fa-percent" aria-hidden="true"></i> Cách đọc tỷ lệ</h3>
                <div class="referral-guide-formulas">
                    <div><strong>Hoàn thành</strong><p>Hoàn thành / Tham gia</p><small>Tính theo chế độ Người tham gia hoặc Lượt thi đang chọn.</small></div>
                    <div><strong>Đỗ / Chưa đỗ</strong><p>Đỗ / (Đỗ + Chưa đỗ)</p><p>Chưa đỗ / (Đỗ + Chưa đỗ)</p><small>Không tính chờ kết quả hoặc chưa hoàn thành.</small></div>
                    <div><strong>Tỷ trọng</strong><p>Tham gia của nhóm / Tổng tham gia</p><small>Dòng cấp độ dùng số tham gia của nhóm cha làm mẫu số.</small></div>
                </div>
                <p class="referral-guide-example"><strong>Ví dụ:</strong> 5 đỗ, 3 chưa đỗ, 2 chờ kết quả → tỷ lệ đỗ = 5 / (5 + 3) = <strong>62,5%</strong>.</p>
                <p class="referral-guide-footnote">Chọn Phân loại nguồn → Có UTM để chỉ thống kê học viên có đủ Source, Medium và Campaign; Không có UTM chỉ gồm người có cả ba trường đều trống. Mặc định Tất cả nguồn giữ toàn bộ học viên. Ở chế độ Người tham gia, tổng người không đếm trùng. Bộ lọc hoàn thành xét trong đợt và khoảng ngày đang chọn; ở chế độ Lượt thi xét riêng từng lượt. Nguồn UTM đã có được giữ nguyên; chỉ bổ sung khi chưa có UTM. Một người có thể thi nhiều đợt/cấp độ nên không cộng các dòng để suy ra tổng người. Dấu — là chưa có mẫu số để tính tỷ lệ; đợt chưa có lượt thi phù hợp vẫn hiện 0.</p>
            </section>
        </div>
    </details>
</div>
@endsection

@section('scripts')
<script>
const trackingMenu = document.querySelector('.referral-tracking-menu');
const trackingSearch = trackingMenu.querySelector('[data-tracking-search]');
trackingSearch.addEventListener('input', () => {
    const keyword = trackingSearch.value.trim().toLocaleLowerCase('vi-VN');
    const entries = Array.from(trackingMenu.querySelectorAll('[data-code-keywords]'));
    entries.forEach((entry) => { entry.hidden = !entry.dataset.codeKeywords.includes(keyword); });
    trackingMenu.querySelector('.referral-tracking-empty').hidden = entries.some((entry) => !entry.hidden);
});
document.addEventListener('click', (event) => {
    if (!trackingMenu.contains(event.target)) trackingMenu.open = false;
});
trackingMenu.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        trackingMenu.open = false;
        trackingMenu.querySelector('summary').focus();
    }
});
</script>

@include('trungtam.referral.column-visibility-script')

<script>
const participantPanel = document.getElementById('referralParticipants');
let detailRequest;
const loadReferralDetails = async (url) => {
    if (detailRequest) detailRequest.abort();
    const controller = new AbortController();
    detailRequest = controller;
    participantPanel.setAttribute('aria-busy', 'true');
    const submit = participantPanel.querySelector('[type="submit"]');
    submit.disabled = true;
    try {
        const response = await fetch(url, {
            headers: { 'X-Referral-Details': '1', 'X-Requested-With': 'XMLHttpRequest' },
            signal: controller.signal,
            cache: 'no-store',
        });
        if (!response.ok || response.redirected) throw new Error('Detail request failed');
        const documentFragment = new DOMParser().parseFromString(await response.text(), 'text/html');
        if (controller.signal.aborted) return;
        const content = documentFragment.getElementById('referralDetailContent');
        if (!content) throw new Error('Detail content missing');
        participantPanel.querySelector('#referralDetailContent').replaceWith(content);
        participantPanel.querySelector('[data-detail-total]').textContent = content.dataset.total;
        participantPanel.open = true;
        document.dispatchEvent(new Event('referral:details-updated'));
        history.replaceState(null, '', url);
        const exportLink = document.querySelector('[data-referral-export]');
        const exportUrl = new URL(exportLink.href);
        exportUrl.search = url.search;
        exportLink.href = exportUrl.href;
    } catch (error) {
        if (error.name !== 'AbortError') window.location.assign(url.href);
    } finally {
        if (detailRequest === controller) {
            participantPanel.removeAttribute('aria-busy');
            participantPanel.querySelector('[type="submit"]').disabled = false;
        }
    }
};
participantPanel.addEventListener('submit', (event) => {
    if (event.target.id !== 'referralDetailSearch') return;
    event.preventDefault();
    const url = new URL(event.target.action);
    url.search = new URLSearchParams(new FormData(event.target)).toString();
    loadReferralDetails(url);
});
participantPanel.addEventListener('click', (event) => {
    const link = event.target.closest('.center-pagination a, a.center-filter-btn-reset');
    if (!link || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
    event.preventDefault();
    loadReferralDetails(new URL(link.href));
});
</script>


<script src="{{ $chartScriptUrl }}"></script>
<script>
document.querySelectorAll('.referral-round-row').forEach((row) => {
    const button = row.querySelector('.referral-round-toggle');
    const details = document.querySelectorAll('[data-round-parent="' + row.dataset.roundId + '"]');

    row.addEventListener('click', (event) => {
        if (event.target.closest('a')) return;

        const expanded = button.getAttribute('aria-expanded') !== 'true';
        button.setAttribute('aria-expanded', String(expanded));
        row.classList.toggle('is-expanded', expanded);
        details.forEach((detail) => { detail.hidden = !expanded; });
    });
});

const reportChartData = @json($chartData);
const reportUnitLabel = @json($unitLabel);
const reportChartExportContext = @json($chartExportContext);
const reportViewButtons = document.querySelectorAll('[data-report-view]');
const reportChartMetric = document.getElementById('referralChartMetric');
const reportCanvas = document.getElementById('referralReportChart');
const reportDownloadButton = document.getElementById('referralDownloadChart');
const reportChartColors = {participants: '#3b82f6', completed: '#9333ea', incomplete: '#64748b', passed: '#15803d', failed: '#b91c1c', pending: '#d97706'};
let reportChart = null;

function referralChartLabelLines(context, text, maxWidth) {
    const lines = [];
    let line = '';
    for (const character of text) {
        if (context.measureText(line + character).width > maxWidth && line) {
            lines.push(line);
            line = '';
        }
        line += character;
    }
    if (line) lines.push(line);
    if (lines.length > 2) {
        lines[1] = lines[1].slice(0, -2) + '…';
    }
    return lines.slice(0, 2);
}

if (typeof Chart !== 'undefined') {
    Chart.pluginService.register({
        afterDraw: (chart) => {
            if (!chart.config.options.referralReport) return;
            const context = chart.chart.ctx;
            context.save();
            chart.getDatasetMeta(0).data.forEach((bar, index) => {
                const position = bar._view || bar._model;
                context.font = '12px Arial, sans-serif';
                context.fillStyle = '#475569';
                context.textAlign = 'right';
                context.textBaseline = 'middle';
                const lines = referralChartLabelLines(context, reportChartData[index].label, chart.chartArea.left - 24);
                lines.forEach((line, lineIndex) => context.fillText(line, chart.chartArea.left - 14, position.y + (lineIndex - (lines.length - 1) / 2) * 15));
                context.font = 'bold 13px Arial, sans-serif';
                context.fillStyle = '#1e293b';
                context.textAlign = 'left';
                const value = Number(chart.data.datasets[0].data[index]).toLocaleString('vi-VN');
                context.fillText(value, Math.min(position.x + 10, chart.chart.width - context.measureText(value).width - 8), position.y);
            });
            context.restore();
        }
    });
}

function renderReferralChart() {
    const metric = reportChartMetric.value;
    const metricLabel = reportChartMetric.options[reportChartMetric.selectedIndex].text;
    const title = document.getElementById('referralChartTitle');
    title.textContent = metricLabel + ' theo ' + title.dataset.dimension;

    if (!reportCanvas) return true;

    if (typeof Chart === 'undefined') {
        const status = document.getElementById('referralChartStatus');
        status.textContent = 'Chưa tải được biểu đồ. Bạn vẫn có thể xem đầy đủ số liệu ở chế độ Bảng.';
        status.hidden = false;
        return false;
    }

    const labelWidth = window.innerWidth < 768 ? 125 : 260;
    const maxValue = Math.max(0, ...reportChartData.map((row) => row[metric]));
    document.getElementById('referralChartCanvasWrap').style.height = Math.max(220, reportChartData.length * 58 + 50) + 'px';
    reportCanvas.setAttribute('aria-label', metricLabel + ' theo nhóm. Số liệu chi tiết có trong chế độ Bảng.');

    if (reportChart) reportChart.destroy();

    reportChart = new Chart(reportCanvas.getContext('2d'), {
        type: 'horizontalBar',
        data: {
            labels: reportChartData.map((row) => row.label),
            datasets: [{label: metricLabel, data: reportChartData.map((row) => row[metric]), backgroundColor: reportChartColors[metric], borderWidth: 0}]
        },
        options: {
            referralReport: true,
            responsive: true,
            maintainAspectRatio: false,
            animation: {duration: 0},
            legend: {display: false},
            scales: {
                xAxes: [{ticks: {beginAtZero: true, min: 0, suggestedMax: Math.max(1, Math.ceil(maxValue * 1.2)), maxTicksLimit: 6, fontColor: '#94a3b8', callback: (value) => Number.isInteger(Number(value)) ? value : null}, gridLines: {color: '#f1f5f9', drawBorder: false, drawTicks: false}}],
                yAxes: [{afterFit: (scale) => { scale.width = labelWidth; }, categoryPercentage: 0.6, barPercentage: 0.65, gridLines: {display: false, drawBorder: false}, ticks: {display: false}}]
            },
            tooltips: {callbacks: {
                title: (items) => reportChartData[items[0].index].label.match(/.{1,32}/gu) || [],
                label: (item) => metricLabel + ': ' + Number(item.xLabel).toLocaleString('vi-VN') + ' ' + reportUnitLabel
            }}
        }
    });
    reportDownloadButton.disabled = false;
    return true;
}

reportDownloadButton.addEventListener('click', () => {
    if (!reportChart || !reportCanvas) return;

    reportDownloadButton.disabled = true;
    const exportMetric = reportChartMetric.value;
    const image = document.createElement('canvas');
    const context = image.getContext('2d');
    const width = reportChart.chart.width;
    const ratio = reportCanvas.width / width;
    const lines = [];
    context.font = '12px Arial, sans-serif';
    reportChartExportContext.forEach((text) => {
        let line = '';
        for (const character of text) {
            if (context.measureText(line + character).width > width - 40 && line) {
                lines.push(line);
                line = '';
            }
            line += character;
        }
        lines.push(line);
    });
    const headerHeight = 60 + lines.length * 19;
    image.width = reportCanvas.width;
    image.height = reportCanvas.height + Math.ceil(headerHeight * ratio);
    context.scale(ratio, ratio);
    context.fillStyle = '#ffffff';
    context.fillRect(0, 0, width, image.height / ratio);
    context.font = 'bold 16px Arial, sans-serif';
    context.fillStyle = '#1e293b';
    context.fillText(document.getElementById('referralChartTitle').textContent, 20, 28, width - 40);
    context.font = '12px Arial, sans-serif';
    context.fillStyle = '#64748b';
    lines.forEach((line, index) => context.fillText(line, 20, 51 + index * 19));
    context.drawImage(reportCanvas, 0, headerHeight, width, reportChart.chart.height);
    image.toBlob((blob) => {
        reportDownloadButton.disabled = false;
        if (!blob) {
            const status = document.getElementById('referralChartStatus');
            status.textContent = 'Chưa lưu được ảnh. Vui lòng thử lại.';
            status.hidden = false;
            return;
        }

        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'bieu-do-nguon-hoc-vien-' + exportMetric + '.png';
        document.body.appendChild(link);
        link.click();
        link.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1000);
    }, 'image/png');
});

reportViewButtons.forEach((button) => button.addEventListener('click', () => {
    const showChart = button.dataset.reportView === 'chart';
    document.getElementById('referralChartView').hidden = !showChart;

    if (showChart && !renderReferralChart()) {
        document.getElementById('referralChartView').hidden = true;
        return;
    }

    document.getElementById('referralTableView').hidden = showChart;
    reportViewButtons.forEach((item) => item.setAttribute('aria-pressed', String(item === button)));
}));
reportChartMetric.addEventListener('change', () => {
    if (!document.getElementById('referralChartView').hidden) renderReferralChart();
});
</script>
@endsection
