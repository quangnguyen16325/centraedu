@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('content')
@php
    $stateTones = ['enabled' => 'green', 'cordoned' => 'amber', 'disabled' => 'neutral'];
    $stateLabels = ['enabled' => 'Đang nhận lớp', 'cordoned' => 'Xả tải', 'disabled' => 'Đã tắt'];
    $checkTones = ['ok' => 'green', 'fail' => 'red', 'skipped' => 'neutral'];
    $checkLabels = ['ok' => 'Ổn', 'fail' => 'Lỗi', 'skipped' => 'Bỏ qua'];
    $actions = [
        'enable' => ['label' => 'Nhận lớp', 'icon' => 'fa-play-circle', 'state' => 'enabled'],
        'cordon' => ['label' => 'Xả tải', 'icon' => 'fa-pause-circle', 'state' => 'cordoned'],
        'disable' => ['label' => 'Tắt', 'icon' => 'fa-power-off', 'state' => 'disabled'],
    ];
@endphp

<style>
    .bbb-ops-page .bbb-ops-meta { display: flex; flex-wrap: wrap; gap: 8px 20px; margin: 0 0 16px; color: #475569; font-size: 13px; }
    .bbb-ops-page .bbb-ops-meta strong { color: #0f172a; }
    .bbb-ops-page .bbb-ops-panel { margin-bottom: 20px; }
    .bbb-ops-page .bbb-ops-actions { display: flex; flex-wrap: wrap; gap: 6px; }
    .bbb-ops-page .bbb-ops-actions form { margin: 0; }
    .bbb-ops-page .bbb-ops-btn { display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px; border: 1px solid #cbd5e1; border-radius: 6px; background: #fff; color: #334155; font-size: 12px; font-weight: 600; cursor: pointer; }
    .bbb-ops-page .bbb-ops-btn:hover { background: #f1f5f9; }
    .bbb-ops-page .bbb-ops-btn.is-danger { border-color: #fecaca; color: #b91c1c; }
    .bbb-ops-page .bbb-ops-btn[disabled] { opacity: .45; cursor: not-allowed; }
    .bbb-ops-page .bbb-ops-code { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 12px; color: #475569; }
    .bbb-ops-page .bbb-load-meter { display: flex; flex-direction: column; gap: 5px; min-width: 140px; }
    .bbb-ops-page .bbb-load-bar-wrap { width: 100%; height: 6px; background: #e2e8f0; border-radius: 999px; overflow: hidden; }
    .bbb-ops-page .bbb-load-bar { height: 100%; border-radius: 999px; transition: width .3s ease; }
    .bbb-ops-page .bbb-load-bar.is-green { background: #10b981; }
    .bbb-ops-page .bbb-load-bar.is-amber { background: #f59e0b; }
    .bbb-ops-page .bbb-load-bar.is-red { background: #ef4444; }
    .bbb-ops-page .bbb-load-bar.is-neutral { background: #94a3b8; }
    .bbb-ops-page .bbb-ops-guide { margin: 0 0 20px; padding: 12px 16px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc; color: #475569; font-size: 13px; line-height: 1.6; }
    .bbb-ops-page .bbb-ops-guide ul { margin: 6px 0 0; padding-left: 18px; }
</style>

<div class="col-md-12 bbb-ops-page">
    <x-center.page-header
        title="Máy chủ BBB"
        description="Trạng thái Scalelite và các máy BigBlueButton. Hệ thống tự kiểm tra mỗi phút và gửi email khi có sự cố."
        icon="fa-server"
        action-url="{{ route('ad.center.bbb_servers.refresh') }}"
        action-label="Kiểm tra ngay"
        action-icon="fa-refresh"
    />

    <x-center.stat-cards :items="[
        ['count' => $stats['servers'], 'label' => 'Máy chủ', 'icon' => 'fa-server', 'type' => 'primary'],
        ['count' => $stats['online'], 'label' => 'Đang online', 'icon' => 'fa-check', 'type' => 'success'],
        ['count' => $stats['meetings'], 'label' => 'Lớp đang chạy', 'icon' => 'fa-video-camera', 'type' => 'info'],
        ['count' => $stats['participants'], 'label' => 'Người đang trong lớp', 'icon' => 'fa-users', 'type' => 'muted'],
    ]" />

    <div class="bbb-ops-meta" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
        <div style="display:flex; flex-wrap:wrap; gap:8px 20px;">
            <span>BBB_URL: <strong>{{ $bbbHost ?: 'chưa cấu hình' }}</strong></span>
            <span>Email cảnh báo: <strong>{{ $alertRecipients ? implode(', ', $alertRecipients) : 'chưa cấu hình MAIL_ADMIN_ADDRESS' }}</strong></span>
            <span>Kiểm tra gần nhất: <strong class="text-primary">{{ $lastCheckedAt ?? 'chưa chạy' }}</strong></span>
        </div>
        <div style="display:flex; align-items:center; gap:10px; background:#f1f5f9; padding:5px 12px; border-radius:8px; border:1px solid #e2e8f0; font-size:12px;">
            <label style="margin:0; font-weight:600; cursor:pointer; display:inline-flex; align-items:center; gap:6px; color:#334155;">
                <input type="checkbox" id="bbb-auto-refresh-toggle" checked style="margin:0; cursor:pointer;">
                <span>Tự động làm mới:</span>
            </label>
            <span id="bbb-countdown-badge" style="display:inline-block; min-width:32px; text-align:center; font-weight:700; color:#2563eb; background:#dbeafe; padding:2px 8px; border-radius:999px;">60s</span>
            <a href="{{ route('ad.center.bbb_servers.refresh') }}" id="btn-bbb-refresh-manual" class="bbb-ops-btn" style="padding:3px 8px; font-size:11px; text-decoration:none;">
                <i class="fa fa-refresh" id="bbb-refresh-icon"></i> Chạy kiểm tra
            </a>
        </div>
    </div>

    <section class="center-data-table-panel bbb-ops-panel">
        <div class="center-data-table-panel-head">
            <div>
                <strong class="center-data-table-panel-title">Máy chủ trong Scalelite</strong>
                <span class="center-data-table-panel-meta">Số liệu trực tiếp từ API quản trị Scalelite</span>
            </div>
        </div>

        @if ($serverError)
            <x-center.alert type="warning" :dismissible="false" :message="'Không đọc được danh sách máy chủ: ' . $serverError" />
        @elseif (empty($servers))
            <x-center.empty-state icon="fa-server" title="Chưa có máy chủ nào trong Scalelite" description="Thêm máy BBB trên máy Scalelite rồi tải lại trang." style="display:block; margin:0;" />
        @else
            <x-center.data-table min-width="980" layout="auto" label="Máy chủ trong Scalelite">
                <x-slot name="head">
                    <tr>
                        <th>Máy chủ</th>
                        <th>Trạng thái</th>
                        <th>Kết nối</th>
                        <th>Tải</th>
                        <th>Hệ số tải</th>
                        <th>Phiên bản</th>
                        <th>Thao tác</th>
                    </tr>
                </x-slot>
                @foreach ($servers as $server)
                    @php
                        $state = $server['state'] ?? '';
                        $isOnline = 'online' === ($server['online'] ?? null);
                        $hasLoad = $isOnline && (float)($server['load'] ?? 0) > 0;
                    @endphp
                    <tr>
                        <td>
                            <span class="center-data-cell-main">{{ $server['host'] }}</span>
                            <span class="center-data-cell-sub">{{ $server['tag'] ?: 'không có tag' }}</span>
                        </td>
                        <td><x-center.badge :tone="$stateTones[$state] ?? 'neutral'">{{ $stateLabels[$state] ?? $state }}</x-center.badge></td>
                        <td><x-center.badge :tone="$isOnline ? 'green' : 'red'">{{ $isOnline ? 'Online' : 'Offline' }}</x-center.badge></td>
                        <td>
                            <div class="bbb-load-meter">
                                <div style="display: flex; justify-content: space-between; align-items: center; gap: 6px;">
                                    <x-center.badge :tone="$server['load_tone'] ?? 'green'">
                                        {{ $server['load_label'] ?? 'Tải nhẹ' }} ({{ $server['load'] ?? '0' }})
                                    </x-center.badge>
                                </div>
                                <div class="bbb-load-bar-wrap">
                                    <div class="bbb-load-bar is-{{ $server['load_tone'] ?? 'green' }}" style="width: {{ $server['load_percent'] ?? 5 }}%;"></div>
                                </div>
                            </div>
                        </td>

                        <td>{{ $server['load_multiplier'] ?? '1.0' }}</td>
                        <td><span class="bbb-ops-code">{{ $server['bbb_version'] ?: '—' }}</span></td>
                        <td>
                            <div class="bbb-ops-actions">
                                @foreach ($actions as $action => $meta)
                                    @continue($state === $meta['state'])
                                    @php
                                        $blocked = 'disable' === $action && $hasLoad;
                                        $confirm = 'disable' === $action
                                            ? 'Tắt ' . $server['host'] . ' khỏi Scalelite? Máy này sẽ không nhận lớp nào nữa.'
                                            : 'Chuyển ' . $server['host'] . ' sang trạng thái "' . $meta['label'] . '"?';
                                    @endphp
                                    <form method="POST" action="{{ route('ad.center.bbb_servers.update_state', $server['id']) }}" onsubmit="return confirm(@js($confirm));">
                                        @csrf
                                        <input type="hidden" name="action" value="{{ $action }}">
                                        <button type="submit" class="bbb-ops-btn {{ 'disable' === $action ? 'is-danger' : '' }}" @disabled($blocked) @if($blocked) title="Máy đang có lớp, hãy xả tải và chờ lớp kết thúc" @endif>
                                            <i class="fa {{ $meta['icon'] }}" aria-hidden="true"></i>
                                            {{ $meta['label'] }}
                                        </button>
                                    </form>
                                @endforeach
                            </div>
                        </td>
                    </tr>
                @endforeach
            </x-center.data-table>
        @endif
    </section>

    <div class="bbb-ops-guide">
        <strong>Ý nghĩa trạng thái</strong>
        <ul>
            <li><strong>Nhận lớp</strong>: Scalelite có thể xếp lớp mới vào máy này.</li>
            <li><strong>Xả tải</strong>: không nhận lớp mới, lớp đang học vẫn tiếp tục. Dùng trước khi tắt máy.</li>
            <li><strong>Tắt</strong>: chỉ bấm được khi máy không còn người học. Sau đó mới tắt VPS.</li>
        </ul>
    </div>

    <section class="center-data-table-panel bbb-ops-panel">
        <div class="center-data-table-panel-head">
            <div>
                <strong class="center-data-table-panel-title">Kết quả kiểm tra tự động</strong>
                <span class="center-data-table-panel-meta">Lệnh bbb:ops-check chạy mỗi phút, lỗi 2 lần liên tiếp thì gửi email</span>
            </div>
        </div>

        @if ($checks->isEmpty())
            <x-center.empty-state icon="fa-heartbeat" title="Chưa có kết quả kiểm tra" description="Lệnh bbb:ops-check chưa chạy lần nào. Kiểm tra scheduler trên máy chủ Laravel." style="display:block; margin:0;" />
        @else
            <x-center.data-table min-width="900" layout="auto" label="Kết quả kiểm tra tự động">
                <x-slot name="head">
                    <tr>
                        <th>Mục kiểm tra</th>
                        <th>Kết quả</th>
                        <th>Chi tiết</th>
                        <th>Độ trễ</th>
                        <th>Lỗi từ</th>
                        <th>Kiểm tra lúc</th>
                    </tr>
                </x-slot>
                @foreach ($checks as $check)
                    <tr>
                        <td><span class="center-data-cell-main">{{ $check->label }}</span></td>
                        <td><x-center.badge :tone="$checkTones[$check->status] ?? 'neutral'">{{ $checkLabels[$check->status] ?? $check->status }}</x-center.badge></td>
                        <td>{{ $check->message ?: '—' }}</td>
                        <td>{{ null !== $check->latency_ms ? $check->latency_ms . ' ms' : '—' }}</td>
                        <td>{{ $check->failing_since_label ?? '—' }}</td>
                        <td>{{ $check->checked_at_label ?? '—' }}</td>
                    </tr>
                @endforeach
            </x-center.data-table>
        @endif
    </section>

    <section class="center-data-table-panel bbb-ops-panel">
        <div class="center-data-table-panel-head">
            <div>
                <strong class="center-data-table-panel-title">Lớp đang chạy</strong>
                <span class="center-data-table-panel-meta">Tổng hợp từ tất cả máy BBB qua {{ $bbbHost ?: 'BBB_URL' }}</span>
            </div>
        </div>

        @if ($meetingError)
            <x-center.alert type="warning" :dismissible="false" :message="'Không đọc được danh sách lớp: ' . $meetingError" />
        @elseif (empty($meetings))
            <x-center.empty-state icon="fa-video-camera" title="Không có lớp nào đang chạy" description="Danh sách sẽ hiện khi có lớp BBB đang diễn ra." style="display:block; margin:0;" />
        @else
            <x-center.data-table min-width="900" layout="auto" label="Lớp đang chạy">
                <x-slot name="head">
                    <tr>
                        <th>Tên lớp</th>
                        <th>Meeting ID</th>
                        <th>Người tham gia</th>
                        <th>Người điều hành</th>
                        <th>Bắt đầu</th>
                    </tr>
                </x-slot>
                @foreach ($meetings as $meeting)
                    <tr>
                        <td><span class="center-data-cell-main">{{ $meeting['meetingName'] ?? '—' }}</span></td>
                        <td><span class="bbb-ops-code">{{ $meeting['meetingID'] ?? '—' }}</span></td>
                        <td>{{ (int)($meeting['participantCount'] ?? 0) }}</td>
                        <td>{{ (int)($meeting['moderatorCount'] ?? 0) }}</td>
                        <td>{{ $meeting['started_at_label'] ?? '—' }}</td>
                    </tr>
                @endforeach
            </x-center.data-table>
        @endif
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var countdownSec = 60;
    var currentCount = countdownSec;
    var badge = document.getElementById('bbb-countdown-badge');
    var toggle = document.getElementById('bbb-auto-refresh-toggle');
    var refreshBtn = document.getElementById('btn-bbb-refresh-manual');
    var refreshIcon = document.getElementById('bbb-refresh-icon');

    function triggerRefresh() {
        if (refreshIcon) refreshIcon.classList.add('fa-spin');
        if (badge) badge.textContent = '...';
        window.location.href = "{{ route('ad.center.bbb_servers.refresh') }}";
    }

    if (refreshBtn) {
        refreshBtn.addEventListener('click', function () {
            if (refreshIcon) refreshIcon.classList.add('fa-spin');
        });
    }

    setInterval(function () {
        if (!toggle || !toggle.checked) {
            if (badge) badge.textContent = 'Tạm dừng';
            return;
        }

        currentCount--;
        if (badge) badge.textContent = currentCount + 's';

        if (currentCount <= 0) {
            currentCount = countdownSec;
            triggerRefresh();
        }
    }, 1000);
});
</script>
@endsection
