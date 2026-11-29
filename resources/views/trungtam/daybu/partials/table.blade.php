<div class="dn-panel">
    <div class="dn-panel-header">
        <div class="dn-panel-title">
            <i class="fa fa-list-ul"></i>
            <span>Danh Sách Lịch Dạy Bù & Học Bù</span>
        </div>
        <span class="dn-count-badge">{{ number_format($sessions->total()) }} buổi</span>
    </div>

    @if($sessions->isEmpty())
        <div class="dn-empty">
            <i class="fa fa-calendar-times-o" style="font-size:48px;display:block;margin-bottom:12px;color:var(--primary-color);opacity:.4"></i>
            <div style="font-size:16px;font-weight:700;color:#334155">Chưa có lịch dạy bù nào</div>
            <p style="font-size:13px;margin-top:4px">
                Nhấn nút <strong>"Tạo Lịch Dạy Bù Mới"</strong> để lập lịch học bù cho các lớp.
            </p>
        </div>
    @else
        <div class="dn-table-wrap">
            <table class="dn-table">
                <thead>
                    <tr>
                        <th style="width: 50px; text-align: center">STT</th>
                        <th>Lớp học phần</th>
                        <th>Giảng viên dạy bù</th>
                        <th>Ngày & Khung giờ bù</th>
                        <th>Đơn nghỉ liên quan</th>
                        <th>Hình thức & Vị trí</th>
                        <th>Ghi chú</th>
                        <th style="text-align: center; width: 100px">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sessions as $index => $s)
                        <tr @if((string)request()->query('focus') === ($s->source . ':' . $s->id)) class="db-focus-row" @endif>
                            <td style="text-align: center; font-weight: 600; color: #64748b">
                                {{ $sessions->firstItem() + $index }}
                            </td>
                            <td>
                                <div style="font-weight: 700; color: #0f172a">{{ $s->ten_lop }}</div>
                                <div style="font-size: 12px; color: #64748b"><i class="fa fa-tag"></i> {{ $s->ma_lop }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 600; color: #1e293b"><i class="fa fa-user"></i> {{ $s->ma_gv ? $s->ma_gv . ' - ' : '' }}{{ trim($s->ten_gv) ?: $s->email_gv }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 700; color: #0f172a">{{ \Carbon\Carbon::parse($s->ngay)->format('d/m/Y') }}</div>
                                <div style="font-size: 12.5px; color: #2563eb; font-weight: 600">
                                    <i class="fa fa-clock-o"></i> {{ substr($s->gio_bat_dau, 0, 5) }} - {{ substr($s->gio_ket_thuc, 0, 5) }}
                                </div>
                            </td>
                            <td>
                                @if($s->original_leave_date)
                                    <div style="font-size: 12.5px; color: #d97706; font-weight: 600">
                                        <i class="fa fa-calendar-minus-o"></i> Nghỉ ngày {{ \Carbon\Carbon::parse($s->original_leave_date)->format('d/m/Y') }}
                                    </div>
                                @else
                                    <span style="font-size: 12px; color: #94a3b8; font-style: italic">Bù đột xuất / Nghỉ chung</span>
                                @endif
                            </td>
                            <td>
                                @if($s->phong_hoc === 'Zoom' || str_contains(strtolower($s->link_meeting ?? ''), 'zoom'))
                                    <span class="dn-badge" style="background:#e8f4ff;color:#2d8cff;border:1px solid #b8dcff" title="{{ $s->link_meeting ?: 'Tự động tạo Zoom' }}">
                                        <i class="fa fa-video-camera"></i> Zoom
                                    </span>
                                @elseif($s->phong_hoc === 'BigBlueButton' || str_contains(strtolower($s->link_meeting ?? ''), 'bbb'))
                                    <span class="dn-badge" style="background:#f0f4ff;color:#1e3a8a;border:1px solid #c7d2fe" title="{{ $s->link_meeting ?: 'Tự động khởi tạo BBB' }}">
                                        <i class="fa fa-building"></i> BBB (BigBlueButton)
                                    </span>
                                @elseif($s->link_meeting || $s->phong_hoc === 'Online')
                                    <span class="dn-badge" style="background:#eff6ff;color:#2563eb;border:1px solid #bfdbfe" title="{{ $s->link_meeting }}">
                                        <i class="fa fa-globe"></i> Trực tuyến
                                    </span>
                                @else
                                    <span class="dn-badge" style="background:#ecfdf5;color:#047857;border:1px solid #bbf7d0">
                                        <i class="fa fa-building"></i> {{ $s->phong_hoc ? 'Phòng ' . $s->phong_hoc : 'Tại lớp' }}
                                    </span>
                                @endif
                            </td>
                            <td style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap" title="{{ $s->noi_dung }}">
                                {{ $s->noi_dung ?: '—' }}
                            </td>
                            <td style="text-align: center">
                                <button type="button" class="dn-btn-action dn-btn-reject" title="Hủy lịch bù" onclick="confirmDeleteDayBu({{ $s->id }}, '{{ $s->source }}', '{{ addslashes($s->ten_lop) }}', '{{ \Carbon\Carbon::parse($s->ngay)->format('d/m/Y') }}')">
                                    <i class="fa fa-ban" style="margin-right: 5px;"></i> Hủy
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@if(!$sessions->isEmpty())
    <div style="margin-top: 20px;">
        <x-center.pagination :paginator="$sessions" :query="request()->query()" item-label="buổi học" />
    </div>
@endif
