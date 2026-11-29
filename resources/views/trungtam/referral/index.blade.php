@extends('trungtam.center_admin_master')

@section('title', 'Nguồn học viên')

@section('content')
@foreach ($referralStylesheets as $stylesheetUrl)
    <link rel="stylesheet" href="{{ $stylesheetUrl }}">
@endforeach

<style>
.referral-page { color: #0f172a; font-family: Inter, system-ui, -apple-system, sans-serif; }
.referral-page .referral-medium-input { padding-left: 14px !important; }
.referral-page .referral-empty { padding: 44px 20px; color: #64748b; text-align: center; }
.referral-page .referral-tracking-code { display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.referral-page .referral-landing-link { display: inline-flex; align-items: center; gap: 5px; color: #2563eb; font-weight: 600; text-decoration: none; white-space: nowrap; }
.referral-page .referral-landing-link:hover { color: #1d4ed8; text-decoration: underline; }
.referral-list-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
</style>

<div class="col-md-12 center-management-responsive referral-page">
    <x-center.page-header
        title="Nguồn học viên"
        description="Theo dõi nguồn ban đầu và các lần học viên quay lại đăng ký thi."
        icon="fa-link"
    >
        <x-slot:actions>
            <a class="center-page-header-btn" href="{{ $exportUrl }}">
                <i class="fa fa-download" aria-hidden="true"></i>
                <span>Xuất CSV</span>
            </a>
        </x-slot:actions>
    </x-center.page-header>

    <nav class="referral-tabs" aria-label="Quản lý nguồn học viên">
        <a class="referral-tab is-active" href="{{ route('ad.center.referral.index') }}" aria-current="page"><i class="fa fa-list" aria-hidden="true"></i> Danh sách đăng ký</a>
        <a class="referral-tab" href="{{ $reportTabUrl }}"><i class="fa fa-bar-chart" aria-hidden="true"></i> Báo cáo thi theo nguồn</a>
        <a class="referral-tab" href="{{ route('ad.center.referral.index', ['tab' => 'links']) }}"><i class="fa fa-link" aria-hidden="true"></i> Quản lý link tracking</a>
    </nav>

    <x-center.filter-bar
        id="referralFilterForm"
        :action="route('ad.center.referral.index')"
        title="Bộ lọc nguồn học viên"
        layout="spacious"
        search-name="q"
        search-label="Tìm kiếm"
        :search-value="$filters['q']"
        search-placeholder="Tìm theo họ tên, email hoặc SĐT"
        :reset-url="$resetUrl"
    >
        <x-slot:fields>
            <x-center.form-select
                id="referralAttribution"
                name="attribution"
                label="Phân loại nguồn"
                :options="$attributionOptions"
                :selected="$filters['attribution']"
                :show-placeholder="false"
            />

            <div>
                <label class="center-filter-label" for="referralDateFrom_visible">Từ ngày</label>
                <x-center.form-date id="referralDateFrom" name="date_from" :value="$filters['date_from']" label="Từ ngày" />
            </div>

            <div>
                <label class="center-filter-label" for="referralDateTo_visible">Đến ngày</label>
                <x-center.form-date id="referralDateTo" name="date_to" :value="$filters['date_to']" label="Đến ngày" />
            </div>

            <x-center.searchable-select
                id="referralUtmSource"
                name="utm_source"
                label="UTM Source"
                placeholder="Tất cả"
                search-placeholder="Tìm UTM Source..."
                :options="$sourceOptions"
                :selected="$filters['utm_source']"
            />

            <div>
                <label class="center-filter-label" for="referralUtmMedium">UTM Medium chứa</label>
                <input
                    id="referralUtmMedium"
                    class="center-filter-search-input referral-medium-input"
                    type="text"
                    name="utm_medium"
                    value="{{ $filters['utm_medium'] }}"
                    placeholder="Ví dụ: Tiktok_JLPT"
                >
            </div>

            <x-center.searchable-select
                id="referralUtmCampaign"
                name="utm_campaign"
                label="Mã khóa"
                placeholder="Tất cả"
                search-placeholder="Tìm mã khóa..."
                :options="$campaignOptions"
                :selected="$filters['utm_campaign']"
            />

            <x-center.form-select id="referralCompletion" name="completion" label="Hoàn thành bài thi" :options="$completionOptions" :selected="$filters['completion']" :show-placeholder="false" />

            <x-center.form-select
                id="referralPerPage"
                name="per_page"
                label="Số dòng / trang"
                :options="$perPageOptions"
                :selected="(string)$filters['per_page']"
                :show-placeholder="false"
            />
        </x-slot:fields>
    </x-center.filter-bar>

    <div class="center-data-table-panel">
        <div class="center-data-table-panel-head referral-list-heading">
            <div>
                <span class="center-data-table-panel-title">Danh sách đăng ký</span>
                <span class="center-data-table-panel-meta">Hiển thị {{ number_format($leads->total()) }} học viên phù hợp</span>
            </div>
            <div class="referral-list-actions">
                <details class="referral-column-picker" id="referralColumnPicker" data-referral-columns data-table="referralLeadTable" data-storage-key="edura.referral.lead.hiddenColumns.v1" hidden>
                    <summary><i class="fa fa-columns" aria-hidden="true"></i> Ẩn cột <span data-hidden-count></span><i class="fa fa-chevron-down" aria-hidden="true"></i></summary>
                    <div class="referral-column-menu">
                        <strong>Chọn cột muốn ẩn</strong>
                        <div data-column-options></div>
                        <button type="button" class="center-filter-btn-reset" data-show-columns>Hiện tất cả cột</button>
                        <small>Luôn giữ ít nhất một cột. CSV vẫn xuất đầy đủ.</small>
                    </div>
                </details>
            </div>
        </div>

        <div class="center-data-table-scroll-hint">
            <i class="fa fa-arrows-h" aria-hidden="true"></i> Cuộn ngang để xem toàn bộ thông tin bảng
        </div>

        <x-center.data-table table-id="referralLeadTable" min-width="1760" label="Danh sách học viên theo nguồn UTM">
            <x-slot:head>
                <tr>
                    <th data-column="registered" style="width:205px">Đăng ký gần nhất</th>
                    <th data-column="student" style="width:240px">Học viên</th>
                    <th data-column="phone" style="width:130px">Số điện thoại</th>
                    <th data-column="utm_source" style="width:130px">UTM Source</th>
                    <th data-column="utm_medium" style="width:280px">UTM Medium</th>
                    <th data-column="utm_campaign" style="width:150px">Mã khóa</th>
                    <th data-column="system_source" style="width:130px">Nguồn hệ thống</th>
                    <th data-column="attempts" style="width:140px">Lần thi thử</th>
                    <th data-column="device" style="width:180px">Thiết bị</th>
                    <th data-column="status" style="width:130px">Trạng thái lead</th>
                    <th data-column="landing" style="width:160px">Link trang đích</th>
                    <th data-column="actions" style="width:100px; text-align:center">Thao tác</th>
                </tr>
            </x-slot:head>

            @forelse ($leads as $lead)
                <tr>
                    <td>
                        <span class="referral-learner-name referral-date-value">{{ $lead['last_registered_at_label'] ?: '—' }}</span>
                        @if ($lead['show_first_registration'])
                            <span class="referral-registration-date">Lần đầu: {{ $lead['created_at_label'] }}</span>
                        @endif
                    </td>
                    <td>
                        <span class="referral-learner-name">{{ $lead['ho_ten'] ?: '—' }}</span>
                        <span class="referral-learner-email">{{ $lead['email'] ?: '—' }}</span>
                    </td>
                    <td>{{ $lead['phone'] ?: '—' }}</td>
                    <td>
                        @if ($lead['utm_source'])
                            <x-center.badge tone="red" title="{{ $lead['utm_source'] }}">{{ $lead['utm_source'] }}</x-center.badge>
                        @else
                            <span class="center-data-cell-sub center-data-cell-sub--compact">—</span>
                        @endif
                    </td>
                    <td>
                        @if ($lead['utm_medium'])
                            <span class="referral-tracking-code" title="{{ $lead['utm_medium'] }}">{{ $lead['utm_medium'] }}</span>
                        @else
                            <span class="center-data-cell-sub center-data-cell-sub--compact">—</span>
                        @endif
                    </td>
                    <td>
                        @if ($lead['utm_campaign'])
                            <x-center.badge tone="red" title="{{ $lead['utm_campaign'] }}">{{ $lead['utm_campaign'] }}</x-center.badge>
                        @else
                            <span class="center-data-cell-sub center-data-cell-sub--compact">—</span>
                        @endif
                    </td>
                    <td>{{ $lead['nguon'] ?: '—' }}</td>
                    <td>
                        @if ($lead['attempt_count'] > 0)
                            <span class="center-data-cell-main">Lần {{ $lead['attempt_count'] }}</span>
                            <span class="center-data-cell-sub">{{ $lead['registration_label'] }}</span>
                        @else
                            <span class="center-data-cell-sub">Chưa bắt đầu thi</span>
                        @endif
                    </td>
                    <td>
                        @if ($lead['device'])
                            <span title="Thiết bị của lượt thi gần nhất">{{ $lead['device'] }}</span>
                        @else
                            <span class="center-data-cell-sub center-data-cell-sub--compact">—</span>
                        @endif
                    </td>
                    <td><x-center.badge tone="green">{{ $lead['status_label'] }}</x-center.badge></td>
                    <td>
                        @if ($lead['utm_landing_url'])
                            <a
                                href="{{ $lead['utm_landing_url'] }}"
                                class="referral-landing-link"
                                title="{{ $lead['utm_landing_url'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <i class="fa fa-external-link" aria-hidden="true"></i>
                                <span>Mở trang đích</span>
                            </a>
                        @else
                            <span class="center-data-cell-sub center-data-cell-sub--compact">—</span>
                        @endif
                    </td>
                    <td style="text-align:center">
                        <div style="display:inline-flex; align-items:center; gap:6px">
                            @unless(session('is_trial_report_viewer'))
                            <a
                                href="{{ route('center.leads.show', ['id' => $lead['id'], 'return_to' => $listUrl]) }}"
                                class="center-act-btn center-act-btn-view"
                                title="Xem chi tiết lead"
                                aria-label="Xem chi tiết {{ $lead['ho_ten'] }}"
                            >
                                <i class="fa fa-eye" aria-hidden="true"></i>
                            </a>

                            @if ('converted' !== $lead['trang_thai'])
                                <form
                                    method="POST"
                                    action="{{ route('center.leads.convert', ['id' => $lead['id']]) }}"
                                    class="referral-convert-form"
                                    data-lead-name="{{ $lead['ho_ten'] }}"
                                >
                                    @csrf
                                    <button
                                        type="submit"
                                        class="center-act-btn center-act-btn-success"
                                        title="Chuyển thành học viên"
                                        aria-label="Chuyển {{ $lead['ho_ten'] }} thành học viên"
                                    >
                                        <i class="fa fa-exchange" aria-hidden="true"></i>
                                    </button>
                                </form>
                            @endif
                            @endunless
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="referral-empty" colspan="12">Không có học viên phù hợp với bộ lọc.</td>
                </tr>
            @endforelse
        </x-center.data-table>
    </div>

    @if ($leads->hasPages())
        <x-center.pagination :paginator="$leads" :query="$filters" item-label="học viên" />
    @endif
</div>

<x-center.confirm-modal
    id="referralConvertModal"
    title="Xác nhận chuyển đổi thành học viên"
    message="Bạn có chắc chắn muốn chuyển đổi lead này thành học viên chính thức?"
    confirm-text="Chuyển đổi"
    cancel-text="Hủy"
    type="success"
/>

@include('trungtam.referral.column-visibility-script')

<script>
document.querySelectorAll('.referral-convert-form').forEach(function (form) {
    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        const leadName = form.dataset.leadName || 'lead này';
        const confirmed = await window.centerConfirmModal('referralConvertModal', {
            message: 'Chuyển "' + leadName + '" thành học viên chính thức? Hành động này không thể hoàn tác.',
        });

        if (confirmed) {
            form.submit();
        }
    });
});
</script>
@endsection
