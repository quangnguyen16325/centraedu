<div id="referralDetailContent" data-total="{{ number_format($details->total()) }}">
        <x-center.filter-bar
            id="referralDetailSearch"
            :action="$detailSearchUrl"
            :collapsible="false"
            search-name="detail_search"
            search-label="Tìm học viên trong danh sách"
            search-placeholder="Nhập tên, email hoặc số điện thoại..."
            :search-value="$filters['detail_search']"
        >
            <x-slot:fields>
                @foreach ($detailSearchFilters as $name => $value)
                    @if (is_array($value))
                        @foreach ($value as $item)
                            <input type="hidden" name="{{ $name }}[]" value="{{ $item }}">
                        @endforeach
                    @else
                        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                    @endif
                @endforeach
                <input type="hidden" name="detail_page" value="1">
            </x-slot:fields>
            <x-slot:actions>
                <button type="submit" class="center-filter-btn-submit"><i class="fa fa-search" aria-hidden="true"></i> Tìm kiếm</button>
                @if ($filters['detail_search'] !== '')
                    <a class="center-filter-btn-reset" href="{{ $detailSearchResetUrl }}">Xóa tìm kiếm</a>
                @endif
                <details class="referral-column-picker" data-referral-columns data-table="referralDetailTable" data-storage-key="edura.referral.detail.hiddenColumns.v1" hidden>
                    <summary><i class="fa fa-columns" aria-hidden="true"></i> Ẩn cột <span data-hidden-count></span><i class="fa fa-chevron-down" aria-hidden="true"></i></summary>
                    <div class="referral-column-menu">
                        <strong>Chọn cột muốn ẩn</strong>
                        <div data-column-options></div>
                        <button type="button" class="center-filter-btn-reset" data-show-columns>Hiện tất cả cột</button>
                        <small>Luôn giữ ít nhất một cột. Excel vẫn xuất đầy đủ.</small>
                    </div>
                </details>
            </x-slot:actions>
        </x-center.filter-bar>
        <p class="center-data-cell-sub">Điểm lấy từ lượt hoàn thành đầu tiên trong bộ lọc, bỏ qua lượt 0 điểm nếu có lượt hoàn thành tiếp theo. Nếu tất cả đều 0 điểm, vẫn hiển thị 0 điểm.</p>
        <x-center.data-table table-id="referralDetailTable" min-width="2320" layout="auto" label="Danh sách tham gia thi theo bộ lọc">
            <x-slot:head><tr><th data-column="student" style="width:240px">Học viên</th><th data-column="phone" style="width:130px">Số điện thoại</th><th data-column="started" style="width:165px">Bắt đầu gần nhất</th><th data-column="attempt_number">Lần thi thử</th><th data-column="completion">Hoàn thành</th><th data-column="first_completed_score" style="width:240px">Điểm lần đầu hoàn thành</th><th data-column="attempts">Lượt trong bộ lọc</th><th data-column="exam" style="width:270px">Đề thi gần nhất</th><th data-column="utm_source">UTM Source</th><th data-column="utm_medium">UTM Medium</th><th data-column="utm_campaign">Mã khóa</th><th data-column="device" style="width:180px">Thiết bị</th></tr></x-slot:head>
            @forelse ($details as $detail)
                <tr>
                    <td><span class="referral-learner-name">{{ $detail['name'] ?: '—' }}</span><span class="referral-learner-email">{{ $detail['email'] ?: '—' }}</span></td>
                    <td>{{ $detail['phone'] ?: '—' }}</td>
                    <td class="referral-date-value">{{ $detail['started_at_label'] }}</td>
                    <td><span class="center-data-cell-main">Lần {{ $detail['attempt_number'] }}</span><span class="center-data-cell-sub">{{ $detail['registration_label'] }}</span></td>
                    <td>{{ $detail['outcome_label'] }}</td>
                    <td>
                        <span class="center-data-cell-main">{{ $detail['first_completed_score_label'] }}</span>
                        @if ($detail['first_completed_exam'] !== '')
                            <span class="center-data-cell-sub">{{ $detail['first_completed_exam'] }}</span>
                            <span class="center-data-cell-sub">{{ $detail['first_completed_started_at_label'] }}</span>
                        @endif
                    </td>
                    <td>{{ $detail['selected_attempts'] }}</td>
                    <td><span class="referral-exam-name">{{ $detail['exam'] }}</span><span class="center-data-cell-sub">{{ $detail['level'] }}</span></td>
                    <td>{{ $detail['utm_source'] ?: '—' }}</td>
                    <td>{{ $detail['utm_medium'] ?: '—' }}</td>
                    <td>{{ $detail['utm_campaign'] ?: '—' }}</td>
                    <td>{{ $detail['device'] ?: '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="12" class="referral-report-empty">Chưa có dữ liệu phù hợp.</td></tr>
            @endforelse
        </x-center.data-table>
        @if ($details->hasPages())
            <x-center.pagination :paginator="$details" :query="$filters" item-label="chi tiết" />
        @endif
</div>
