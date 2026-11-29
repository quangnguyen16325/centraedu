<section class="center-data-table-panel zoom-account-list-panel">
    <div class="center-data-table-panel-head zoom-account-list-head">
        <div>
            <strong class="center-data-table-panel-title">Danh sách phòng Zoom</strong>
            <span class="center-data-table-panel-meta">
                Hiển thị {{ number_format($accounts->total()) }} kết quả theo bộ lọc
            </span>
        </div>
    </div>

    @if($accounts->isEmpty())
        <x-center.empty-state
            id="zoomAccountEmptyState"
            icon="fa-video-camera"
            title="Chưa có phòng Zoom phù hợp"
            description="Thử thay đổi từ khóa hoặc điều kiện lọc, hoặc thêm một phòng Zoom mới."
            style="display:block; margin:0;"
        />
    @else
        <div class="center-data-table-scroll-hint">
            <i class="fa fa-arrows-h" aria-hidden="true"></i>
            Cuộn ngang để xem toàn bộ thông tin bảng
        </div>

        <x-center.data-table min-width="1120" layout="auto" label="Danh sách phòng Zoom" table-class="zoom-account-table">
            <x-slot name="head">
                <tr>
                    <th class="zoom-account-col-index">#</th>
                    <th class="zoom-account-col-room">Tên phòng</th>
                    <th>Account ID</th>
                    <th>Client ID</th>
                    <th>Chế độ lưu trữ</th>
                    <th class="zoom-account-col-meetings">Meetings</th>
                    <th>Trạng thái</th>
                    <th class="zoom-account-col-actions">Hành động</th>
                </tr>
            </x-slot>

            @foreach($accounts as $account)
                <tr data-zoom-row="{{ $account->id }}" data-active="{{ $account->is_active ? 1 : 0 }}">
                    <td>{{ ($accounts->firstItem() ?? 1) + $loop->index }}</td>
                    <td>
                        <span class="center-data-cell-main" title="{{ $account->ten }}">{{ $account->ten }}</span>
                        <span class="center-data-cell-sub" title="{{ $account->email ?: 'Chưa có email' }}">
                            {{ $account->email ?: 'Chưa có email' }}
                        </span>
                        <span
                            class="zoom-account-license {{ $account->user_type_class }}"
                            title="Kiểm tra lần cuối: {{ $account->license_checked_label }}"
                        >
                            <i class="fa fa-id-badge" aria-hidden="true"></i>
                            {{ $account->user_type_label }}
                        </span>
                    </td>
                    <td><span class="zoom-account-code" title="{{ $account->account_id }}">{{ $account->account_id_short }}</span></td>
                    <td><span class="zoom-account-code" title="{{ $account->client_id }}">{{ $account->client_id_short }}</span></td>
                    <td><span class="zoom-recording-mode">{{ $account->recording_mode_label }}</span></td>
                    <td class="zoom-account-meeting-count">{{ $account->meeting_count }}</td>
                    <td>
                        <span class="zoom-account-status {{ $account->is_active ? 'is-active' : 'is-inactive' }}">
                            <i class="fa fa-circle" aria-hidden="true"></i>
                            {{ $account->is_active ? 'Đang bật' : 'Tạm tắt' }}
                        </span>
                    </td>
                    <td>
                        <div class="zoom-account-actions">
                            <form method="POST" action="/admincp/center/zoom-accounts/{{ $account->id }}/toggle">
                                @csrf
                                <button class="zoom-account-action {{ $account->is_active ? 'is-disable' : 'is-enable' }}" type="submit">
                                    <i class="fa {{ $account->is_active ? 'fa-power-off' : 'fa-play-circle' }}" aria-hidden="true"></i>
                                    {{ $account->is_active ? 'Tắt' : 'Bật' }}
                                </button>
                            </form>
                            <button class="zoom-account-action is-test" type="button" onclick="testZoom({{ $account->id }})">
                                <i class="fa fa-bolt" aria-hidden="true"></i>
                                Kiểm tra
                            </button>
                            <button class="zoom-account-action is-edit" type="button" onclick="editZoomAccount({{ $account->id }})">
                                <i class="fa fa-pencil" aria-hidden="true"></i>
                                Sửa
                            </button>
                            <button class="zoom-account-action is-delete" type="button" onclick="deleteZoomAccount({{ $account->id }})">
                                <i class="fa fa-trash" aria-hidden="true"></i>
                                Xóa
                            </button>
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-center.data-table>
    @endif
</section>

<x-center.pagination
    :paginator="$accounts"
    :query="request()->except('page')"
    item-label="phòng Zoom"
/>

<script id="zoomAccountsPayload" type="application/json">@json($zoomAccountsPayload)</script>
