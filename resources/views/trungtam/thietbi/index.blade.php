@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
.tb-card {
    background: #fff;
    border-radius: 20px;
    border: 1px solid #cbd5e1;
    padding: 0;
    overflow-x: auto;
    margin-bottom: 20px;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.02);
}

.tb-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 13px;
    min-width: 860px;
}
.tb-table th {
    padding: 14px 16px;
    font-size: 11px;
    color: #475569;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 0.05em;
    background: linear-gradient(to right, #f8fafc, #f1f5f9);
    border-bottom: 2px solid #e2e8f0;
}
.tb-table td {
    padding: 14px 16px;
    border-bottom: 1px solid #e2e8f0;
    color: #1e293b;
    font-weight: 500;
}
.tb-table tr:hover td {
    background: rgba(var(--primary-rgb, 30, 58, 138), 0.04) !important;
}
.tb-table tr:last-child td {
    border-bottom: none;
}

.tb-net {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    width: 105px;
    min-width: 105px;
    padding: 5px 8px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.3;
    white-space: nowrap;
    text-align: center;
    box-sizing: border-box;
}
.tb-net::before {
    content: '';
    display: inline-block;
    width: 6px;
    height: 6px;
    border-radius: 50%;
    flex-shrink: 0;
}
.tb-tot {
    background: #dcfce7;
    color: #15803d !important;
    border: 1px solid #bbf7d0;
}
.tb-tot::before {
    background: #16a34a;
}
.tb-trung_binh {
    background: #fef3c7;
    color: #b45309 !important;
    border: 1px solid #fde68a;
}
.tb-trung_binh::before {
    background: #d97706;
}
.tb-yeu {
    background: #fee2e2;
    color: #b91c1c !important;
    border: 1px solid #fca5a5;
}
.tb-yeu::before {
    background: #dc2626;
}

.tb-check {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 700;
}
.tb-yes { background: #d1fae5; color: #065f46; }
.tb-no { background: #fee2e2; color: #991b1b; }
@media (max-width: 768px) {
    .tb-card {
        border-radius: 12px;
    }
}
</style>

<div class="col-md-12">
    <x-center.page-header
        title="Quản lý chất lượng thiết bị của người học"
        description="Khảo sát chất lượng kết nối và phần cứng học online"
        icon="fa-laptop"
    />

    <x-center.stat-cards :items="[
        ['count' => $statMangTot, 'label' => 'MẠNG TỐT', 'icon' => 'fa-signal', 'type' => 'success', 'numberColor' => '#22c55e'],
        ['count' => $statMangTb, 'label' => 'MẠNG TB', 'icon' => 'fa-tachometer', 'type' => 'warning', 'numberColor' => '#f59e0b'],
        ['count' => $statMangYeu, 'label' => 'MẠNG YẾU', 'icon' => 'fa-exclamation-triangle', 'type' => 'danger', 'numberColor' => '#ef4444'],
        ['count' => $statCoCam, 'label' => 'CÓ CAMERA', 'icon' => 'fa-video-camera', 'type' => 'info', 'numberColor' => '#2563eb'],
        ['count' => $statCoMic, 'label' => 'CÓ MIC', 'icon' => 'fa-microphone', 'type' => 'purple', 'numberColor' => '#8b5cf6'],
    ]" />

    <x-center.filter-bar
        id="thietBiFilter"
        layout="spacious"
        action="/admincp/center/thiet-bi"
        title="Bộ lọc"
        search-name="q"
        search-label="Tìm kiếm"
        :search-value="request('q')"
        search-placeholder="Học viên, mã SV, thiết bị..."
        reset-url="/admincp/center/thiet-bi"
    >
        <x-slot:fields>
            <x-center.form-select
                id="thietbi-class-filter"
                name="lhp_id"
                label="Lớp học"
                :options="$classOptions"
                :selected="request('lhp_id')"
                placeholder="-- Tất cả lớp học --"
            />
            <x-center.form-select
                id="thietbi-network-filter"
                name="chat_luong_mang"
                label="Chất lượng mạng"
                :options="$networkOptions"
                :selected="request('chat_luong_mang')"
                placeholder="-- Chất lượng mạng --"
            />
            <x-center.form-select
                id="thietbi-camera-filter"
                name="co_camera"
                label="Camera"
                :options="$cameraOptions"
                :selected="request('co_camera')"
                placeholder="-- Camera --"
            />
            <x-center.form-select
                id="thietbi-mic-filter"
                name="co_mic"
                label="Microphone"
                :options="$micOptions"
                :selected="request('co_mic')"
                placeholder="-- Microphone --"
            />
            <div class="center-filter-field">
                <label class="center-filter-label" for="thietbi-date-from_visible">Từ ngày</label>
                <x-center.form-date id="thietbi-date-from" name="date_from" :value="request('date_from')" label="Từ ngày" />
            </div>
            <div class="center-filter-field">
                <label class="center-filter-label" for="thietbi-date-to_visible">Đến ngày</label>
                <x-center.form-date id="thietbi-date-to" name="date_to" :value="request('date_to')" label="Đến ngày" />
            </div>
        </x-slot:fields>
    </x-center.filter-bar>

    <div class="tb-card">
        @if($devices->isEmpty())
            <div style="text-align:center;padding:80px 0;color:#94a3b8">
                <i class="fa fa-laptop" style="font-size:48px;display:block;margin-bottom:12px;color:#cbd5e1"></i>
                Chưa có dữ liệu khảo sát thiết bị nào phù hợp
            </div>
        @else
            <table class="tb-table">
                <thead>
                    <tr>
                        <th>MSSV</th>
                        <th>Họ và tên</th>
                        <th>Lớp học</th>
                        <th>Thiết bị</th>
                        <th>Hệ điều hành</th>
                        <th style="text-align:center">Cam</th>
                        <th style="text-align:center">Mic</th>
                        <th style="text-align:center">Chất lượng mạng</th>
                        <th style="text-align:center">Thời gian</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($devices as $d)
                        <tr>
                            <td><code style="font-size:12px">{{ $d->masv }}</code></td>
                            <td><strong>{{ $d->hoten ?: '—' }}</strong></td>
                            <td>{{ $d->ten_lop ?? '—' }}</td>
                            <td>{{ $d->loai_thiet_bi ?? '—' }}</td>
                            <td>{{ $d->he_dieu_hanh ?? '—' }}</td>
                            <td style="text-align:center">
                                <span class="tb-check {{ $d->co_camera ? 'tb-yes' : 'tb-no' }}">{{ $d->co_camera ? '✓' : '✗' }}</span>
                            </td>
                            <td style="text-align:center">
                                <span class="tb-check {{ $d->co_mic ? 'tb-yes' : 'tb-no' }}">{{ $d->co_mic ? '✓' : '✗' }}</span>
                            </td>
                            <td style="text-align:center">
                                <span class="tb-net tb-{{ $d->chat_luong_mang }}">
                                    {{ $d->chat_luong_mang === 'tot' ? 'Tốt' : ($d->chat_luong_mang === 'trung_binh' ? 'Trung bình' : 'Yếu') }}
                                </span>
                            </td>
                            <td style="text-align:center;white-space:nowrap;font-size:12px;color:#64748b">
                                {{ $d->created_at ? date('d/m/Y H:i', strtotime($d->created_at)) : '—' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    @if(!$devices->isEmpty())
        @include('center.partials.center_pagination', ['paginator' => $devices, 'itemLabel' => 'bản ghi'])
    @endif
</div>
@endsection
