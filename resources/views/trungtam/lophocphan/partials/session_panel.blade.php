<div class="cd-session-panel-content" data-session-count="{{ $allSessions->count() }}">
<div class="cd-panel-toolbar" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px">
    <div style="display:flex;align-items:center;gap:8px">
        <span class="cd-panel-toolbar-label">
            @if($showAllSessions)
                <i class="fa fa-calendar"></i> Tất cả các buổi ({{ $allSessions->count() }})
            @else
                <i class="fa fa-calendar"></i> Hôm nay ({{ $todayDisplay }})
            @endif
        </span>
        <a
            href="{{ $showAllSessions ? request()->url() : request()->fullUrlWithQuery(['all_sessions' => 1]) }}"
            class="btn btn-xs {{ $showAllSessions ? 'btn-default' : 'btn-info' }} js-class-session-view"
            style="border-radius:6px"
        >
            {{ $showAllSessions ? 'Xem hôm nay' : 'Xem tất cả' }}
        </a>
    </div>
    <div>
        <button type="button" class="btn btn-xs btn-primary js-open-create-session" onclick="openCreateSessionModal()" style="border-radius:6px;background:#1E3A8A;border-color:#1E3A8A;color:#fff;font-weight:600">
            <i class="fa fa-plus-circle"></i> Thêm buổi học
        </button>
    </div>
</div>

@if($sessions->isEmpty())
    <div class="cd-table-empty"><i class="fa fa-calendar" aria-hidden="true"></i>Chưa có buổi học nào.</div>
@else
<div class="cd-mini-table-wrap cd-session-table-wrap">
<table class="cd-mini-table">
    <thead>
        <tr>
            <th></th>
            <th>Ngày</th>
            <th>Giờ học</th>
            <th>Trạng thái</th>
            <th>Nền tảng</th>
            <th>Nội dung</th>
            <th style="text-align:right">Thao tác</th>
        </tr>
    </thead>
    <tbody>
        @foreach($sessions as $s)
        <tr data-id="{{ $s->id }}" data-mode="{{ $s->learning_mode }}" data-date="{{ $s->ngay_hoc }}" data-start="{{ $s->edit_start_time ?: $s->gio_bat_dau }}" data-end="{{ $s->edit_end_time ?: $s->gio_ket_thuc }}" data-is-bu="{{ !empty($s->is_bu) ? '1' : '0' }}" data-email-gv="{{ $s->email_gv ?: $defaultTeacherEmail }}">
            <td><span class="st-dot {{ $s->dot_class }}" style="display:inline-block"></span></td>
            <td>
                <strong style="color:#1e293b">{{ $s->display_date }}</strong>
                <div style="font-size:10px;color:#94a3b8;font-weight:600">{{ $s->display_day }}{{ $s->is_today ? ' · HÔM NAY' : '' }}</div>
                @if(!empty($s->is_bu))
                    <div style="margin-top:3px">
                        <span class="cd-badge" style="background:#fef3c7;color:#92400e;border:1px solid #fde68a;font-size:10px;padding:1px 6px">
                            <i class="fa fa-refresh"></i> Phát sinh / Bù
                        </span>
                    </div>
                @endif
            </td>
            <td style="color:#3b82f6;font-weight:600;white-space:nowrap">{{ $s->display_start_time }} – {{ $s->display_end_time }}</td>
            <td><span class="cd-badge {{ $s->status_class }}">{{ $s->status_label }}</span></td>
            <td>
                <span class="cd-badge" style="background:{{ $s->meeting_view['platform_info']['bg'] }};color:{{ $s->meeting_view['platform_info']['color'] }}"><i class="fa {{ $s->meeting_view['platform_info']['icon'] }}"></i> {{ $s->meeting_view['platform_info']['label'] }}</span>
                @if($s->meeting_view['has_meeting_link'])
                    <a href="{{ $s->meeting_view['join_url'] }}" target="_blank" style="display:inline-block;margin-left:6px;color:#3b82f6;text-decoration:none;font-size:11px;font-weight:600"><i class="fa fa-link"></i> Vào lớp</a>
                @endif
            </td>
            <td style="max-width:220px">
                @if($s->noi_dung_giang)
                    <span style="font-size:11px;color:#475569"><i class="fa fa-book"></i> {{ $s->content_summary }}</span>
                @else
                    <span class="cd-score-empty">—</span>
                @endif
            </td>
            <td style="text-align:right">
                <div class="st-session-actions" style="justify-content:flex-end">
                    @if($s->can_share_zoom)
                        <button type="button" class="js-copy-zoom-public cd-session-action" data-public-link-url="{{ route('ad.center.online.zoom_public_link', $s->id) }}"><i class="fa fa-copy" aria-hidden="true"></i> Link khách</button>
                    @endif
                    @if($s->can_share_bbb)
                        <button type="button" class="js-bbb-public-access cd-session-action" data-settings-url="{{ route('ad.center.bbb.public_settings', $s->id) }}"><i class="fa fa-link" aria-hidden="true"></i> Link khách</button>
                    @endif
                    @if($s->can_manage_manual)
                        <button type="button" class="btn-edit-manual-session cd-session-action" data-id="{{ $s->id }}" data-mode="{{ $s->learning_mode }}" data-date="{{ $s->ngay_hoc }}" data-start="{{ $s->edit_start_time }}" data-end="{{ $s->edit_end_time }}" data-room="{{ $s->room ?? '' }}" data-meeting-url="{{ $s->meeting_url ?? '' }}" data-meeting-platform="{{ $s->meeting_platform ?? '' }}" data-email-gv="{{ $s->email_gv ?: $defaultTeacherEmail }}" data-noi-dung="{{ $s->noi_dung_giang ?? '' }}" data-is-bu="{{ !empty($s->is_bu) ? '1' : '0' }}">Sửa</button>
                    @endif

                    @if($s->can_delete ?? $s->can_manage_manual)
                        <form method="POST" action="{{ route('ad.center.lhp.sessions.destroy', [$lhp->id, $s->learning_mode, $s->id]) }}" data-class-confirm="Xóa buổi học" data-class-confirm-message="Bạn có chắc chắn muốn xóa buổi học này?">
                            @csrf
                            @method('DELETE')
                            @if(!empty($s->is_bu) || !empty($s->is_phat_sinh))
                                <input type="hidden" name="force_delete" value="1">
                            @endif
                            <button type="submit" class="cd-session-cancel" style="color:#ef4444;background:#fef2f2;border-color:#fecaca" title="Xóa buổi học">Xóa</button>
                        </form>
                    @endif

                    @if($s->can_edit_content)
                        <button type="button" class="btn-edit-session cd-session-action" data-id="{{ $s->id }}" data-mode="{{ $s->learning_mode }}" data-date="{{ $s->ngay_hoc }}" data-start="{{ $s->gio_bat_dau }}" data-end="{{ $s->gio_ket_thuc }}" data-content="{{ $s->noi_dung_giang ?? '' }}" data-status="{{ $s->trang_thai ?? 'chua_hoc' }}" data-present="{{ $s->so_sv_co_mat ?? '' }}" data-absent="{{ $s->so_sv_vang ?? '' }}" data-note="{{ $s->ghi_chu ?? '' }}">Nhập ND</button>
                    @elseif(!$s->can_manage_manual)
                        <span style="font-size:10px;color:#10b981;font-weight:600;white-space:nowrap"><i class="fa fa-lock"></i> Đã nhập</span>
                    @endif
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div>
@endif
</div>
