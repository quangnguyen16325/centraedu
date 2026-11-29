@extends("trungtam.center_sv_master")
@section("page_title", "Lịch học theo tuần")
@section("content")
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
*{font-family:'Inter',sans-serif}
.tkb-hero{background:linear-gradient(135deg,#0f172a,#1e3a5f,#2563eb);border-radius:16px;padding:24px 28px;color:#fff;margin-bottom:20px;position:relative;overflow:hidden}
.tkb-hero::before{content:'';position:absolute;top:-50px;right:-30px;width:300px;height:300px;background:radial-gradient(circle,rgba(96,165,250,.15),transparent 70%);border-radius:50%}
.tkb-hero h3{margin:0 0 4px;font-weight:800;font-size:20px;position:relative}
.tkb-hero p{margin:0;opacity:.55;font-size:12px;position:relative}
.tkb-nav{display:flex;align-items:center;gap:10px;margin-top:14px;position:relative}
.tkb-nav a{background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.2);color:#fff;padding:6px 16px;border-radius:10px;font-size:12px;font-weight:600;text-decoration:none;transition:all .15s}
.tkb-nav a:hover{background:rgba(255,255,255,.3)}
.tkb-nav .current{font-size:13px;font-weight:700;letter-spacing:.3px}

.tkb-daily{background:#fff;border-radius:14px;border:1px solid #e2e8f0;overflow:hidden}
.tkb-daily-item{display:flex;gap:14px;padding:14px 18px;border-bottom:1px solid #f1f5f9;transition:all .15s;align-items:flex-start}
.tkb-daily-item:hover{background:#f0f9ff}
.tkb-daily-item:last-child{border-bottom:none}
.tkb-daily-time{min-width:70px;text-align:center;font-size:12px;font-weight:700;color:#64748b;padding-top:2px}
.tkb-daily-content{flex:1}
.tkb-daily-content h6{margin:0 0 4px;font-weight:700;font-size:14px;color:#1e293b}
.tkb-daily-content .meta{font-size:11px;color:#94a3b8;display:flex;gap:12px;flex-wrap:wrap}
.tkb-empty{text-align:center;padding:40px;color:#94a3b8;font-size:13px}

.btn-join-sv{display:inline-flex;align-items:center;gap:5px;padding:6px 14px;border-radius:8px;font-size:11px;font-weight:700;text-decoration:none;transition:all .15s;border:none;cursor:pointer}
.btn-join-sv.primary{background:linear-gradient(135deg,#2563eb,#3b82f6);color:#fff;box-shadow:0 2px 6px rgba(37,99,235,.2)}
.btn-join-sv.primary:hover{transform:translateY(-1px);box-shadow:0 4px 10px rgba(37,99,235,.3)}
.btn-join-sv.disabled{background:#e2e8f0;color:#94a3b8;cursor:not-allowed;pointer-events:none}
.btn-join-sv.reserved{background:#fffbeb;color:#92400e;border:1px solid #fde68a;cursor:default}

.countdown{font-size:9px;font-weight:700;padding:2px 6px;border-radius:5px;margin-left:4px}
.countdown.soon{background:#fef3c7;color:#b45309}
.countdown.live{background:#d1fae5;color:#059669;animation:pulse 1.5s infinite}
@keyframes pulse{0%,100%{opacity:1}50%{opacity:.6}}
</style>

<div class="col-md-12">
<div style="display:flex;gap:0;background:#f1f5f9;border-radius:10px;padding:4px;width:fit-content;margin-bottom:16px">
    <a href="{{ $hvBaseStr }}/tkb-tuan"
       style="padding:7px 18px;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;background:#fff;color:#1e293b;box-shadow:0 1px 4px rgba(0,0,0,.08)">
        <i class="fa fa-th-list" style="margin-right:5px"></i> Theo tuần
    </a>
    <a href="{{ $hvBaseStr }}/tkb-thang"
       style="padding:7px 18px;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;color:#64748b">
        <i class="fa fa-calendar" style="margin-right:5px"></i> Theo tháng
    </a>
</div>

<div class="tkb-hero">
    <h3>📅 Lịch học theo tuần</h3>
    <p>Tuần {{ $weekStart->format('d/m') }} — {{ $weekEnd->format('d/m/Y') }} · {{ $sessions->count() }} buổi trong lịch</p>
    <div class="tkb-nav">
        <a href="?week={{ $prevWeek }}">‹‹ Tuần trước</a>
        <span class="current">📆 {{ $weekStart->format('d/m') }} – {{ $weekEnd->format('d/m') }}</span>
        <a href="?week={{ $nextWeek }}">Tuần sau ››</a>
        <a href="?" style="margin-left:auto">📍 Tuần hiện tại</a>
    </div>
</div>

@if((isset($teacherLeaves) && $teacherLeaves->isNotEmpty()) || (isset($dayBuSessions) && $dayBuSessions->isNotEmpty()))
    <div style="background:{{ isset($teacherLeaves) && $teacherLeaves->isNotEmpty() ? '#fff7f7' : '#ffffff' }};border-radius:14px;border:1px solid {{ isset($teacherLeaves) && $teacherLeaves->isNotEmpty() ? '#fecaca' : '#cbd5e1' }};{{ isset($teacherLeaves) && $teacherLeaves->isNotEmpty() ? 'border-left:4px solid #dc2626;' : '' }}padding:18px 24px;margin-bottom:20px;box-shadow:0 4px 6px -1px rgba(0,0,0,0.03)">
        @if(isset($teacherLeaves) && $teacherLeaves->isNotEmpty())
            <h4 style="margin:0 0 10px;font-size:16px;font-weight:700;color:#991b1b;display:flex;align-items:center;gap:8px">
                <i class="fa fa-bell-o" aria-hidden="true"></i> Báo nghỉ
            </h4>
            <ul style="margin:0 0 {{ (isset($dayBuSessions) && $dayBuSessions->isNotEmpty()) ? '14px' : '0' }};padding-left:22px;color:#991b1b;font-size:13.5px;line-height:1.8">
                @foreach($teacherLeaves as $leave)
                    @php
                        $dNgay = \Carbon\Carbon::parse($leave->ngay_nghi)->format('d/m/Y');
                        $gvName = $leave->ten_gv ?: 'Giảng viên';
                    @endphp
                    <li>
                        Nghỉ <strong>{{ $leave->ten_lop }}</strong>
                        @if($leave->so_tiet_nghi) ({{ $leave->so_tiet_nghi }}) @endif
                        - {{ $gvName }} - <strong>{{ $dNgay }}</strong>
                        @if($leave->gio_bat_dau && $leave->gio_ket_thuc)
                            <strong>{{ substr($leave->gio_bat_dau, 0, 5) }}–{{ substr($leave->gio_ket_thuc, 0, 5) }}</strong>
                        @endif
                        @if($leave->ly_do) <span style="color:#64748b">({{ $leave->ly_do }})</span> @endif
                    </li>
                @endforeach
            </ul>
        @endif

        @if(isset($dayBuSessions) && $dayBuSessions->isNotEmpty())
            <h4 style="margin:0 0 10px;font-size:16px;font-weight:700;color:#0284c7;display:flex;align-items:center;gap:8px">
                Lịch học bù
            </h4>
            <ul style="margin:0;padding-left:22px;color:#475569;font-size:13.5px;line-height:1.8">
                @foreach($dayBuSessions as $bu)
                    @php
                        $dNgay = \Carbon\Carbon::parse($bu->ngay)->format('d/m/Y');
                        $timeStr = \Carbon\Carbon::parse($bu->gio_bat_dau)->format('H:i') . ' - ' . \Carbon\Carbon::parse($bu->gio_ket_thuc)->format('H:i');
                        $gvName = $bu->ten_gv ?: 'Giảng viên';
                    @endphp
                    <li>
                        Học bù <strong>{{ $bu->ten_lop }}</strong> ({{ $timeStr }}) - {{ $gvName }} - <strong>{{ $dNgay }}</strong>
                        @if($bu->phong_hoc) <span style="color:#0284c7">({{ $bu->phong_hoc }})</span> @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endif


@if($sessions->isEmpty())
<div class="tkb-daily">
    <div class="tkb-empty">
        <div style="font-size:36px;margin-bottom:8px">🌤️</div>
        Không có buổi học nào trong tuần này
    </div>
</div>
@else
@foreach($sessions->groupBy('ngay_hoc') as $date => $daySessions)
@php
    $d = \Carbon\Carbon::parse($date);
    $isToday = $d->isToday();
    $dayLabel = $dayNames[$d->dayOfWeek] . ', ' . $d->format('d/m/Y');
@endphp
<div style="margin-bottom:16px">
    <div style="font-size:13px;font-weight:700;color:{{ $isToday ? '#2563eb' : '#64748b' }};margin-bottom:8px;display:flex;align-items:center;gap:6px">
        @if($isToday)<span style="width:8px;height:8px;background:#2563eb;border-radius:50%;display:inline-block"></span>@endif
        {{ $dayLabel }}
        @if($isToday)<span style="font-size:10px;background:#dbeafe;color:#1e40af;padding:2px 8px;border-radius:8px">Hôm nay</span>@endif
    </div>
    <div class="tkb-daily">
        @foreach($daySessions as $s)
        @php
            $meetingView = $s->meeting_view;
            $access = $meetingView['access'];
            $pInfo = $meetingView['platform_info'];
            $joinUrl = $meetingView['join_url'];
            $startDt = \Carbon\Carbon::parse($s->ngay_hoc . ' ' . $s->gio_bat_dau);
            $endDt = \Carbon\Carbon::parse($s->ngay_hoc . ' ' . $s->gio_ket_thuc);
            $minutesUntil = now()->diffInMinutes($startDt, false);
            $minutesUntilEnd = now()->diffInMinutes($endDt, false);

            $isSessionLeave = false;
            $leaveReason = null;
            if (isset($teacherLeaves) && $teacherLeaves->isNotEmpty()) {
                $leaveItem = $teacherLeaves->first(function($l) use ($s) {
                    if ((int)$l->center_lhp_id !== (int)$s->center_lhp_id) {
                        return false;
                    }

                    if ($l->session_id) {
                        $sessionType = $s->learning_mode === \App\Constants\CenterLearningModeConstants::ONLINE_MODE ? 'online' : 'offline';
                        return $l->session_type === $sessionType && (int)$l->session_id === (int)$s->id;
                    }

                    return \Carbon\Carbon::parse($l->ngay_nghi)->toDateString() === \Carbon\Carbon::parse($s->ngay_hoc)->toDateString();
                });
                if ($leaveItem) {
                    $isSessionLeave = true;
                    $leaveReason = $leaveItem->ly_do ?? null;
                }
            }
        @endphp
        <div class="tkb-daily-item" style="{{ $isSessionLeave ? 'background:#fff5f5;' : '' }}">
            <div class="tkb-daily-time">
                <div style="font-size:16px;color:{{ $isSessionLeave ? '#991b1b' : '#1e293b' }};font-weight:800">{{ substr($s->gio_bat_dau,0,5) }}</div>
                <div style="font-size:10px;color:#94a3b8">{{ substr($s->gio_ket_thuc,0,5) }}</div>
                @if(!$isSessionLeave && !$s->is_reserved)
                    @if($minutesUntil > 0 && $minutesUntil <= 60)
                    <span class="countdown soon">⏳ {{ $minutesUntil }}p</span>
                    @elseif($minutesUntil <= 0 && $minutesUntilEnd > 0)
                    <span class="countdown live">🔴 Live</span>
                    @endif
                @endif
            </div>
            <div class="tkb-daily-content">
                <h6>
                    {{ $s->ten_lop }} 
                    <span style="font-size:10px;font-weight:400;color:#64748b"><i class="fa {{ $pInfo['icon'] }}"></i> {{ $pInfo['label'] }}</span>
                    @if($isSessionLeave)
                    <span style="background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;padding:2px 8px;border-radius:6px;font-size:11px;font-weight:700;margin-left:6px">🚫 Giảng viên báo nghỉ</span>
                    @elseif(!empty($s->is_student_leave))
                    <span style="background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;padding:2px 8px;border-radius:6px;font-size:11px;font-weight:700;margin-left:6px">🚫 {{ $s->student_leave_label }}</span>
                    @elseif(!empty($s->is_bu))
                    <span style="background:#d97706;color:#ffffff;padding:2px 8px;border-radius:6px;font-size:11px;font-weight:700;margin-left:6px;display:inline-flex;align-items:center;gap:3px;"><i class="fa fa-refresh"></i> Học bù</span>
                    @endif
                    @if($s->is_reserved)
                    <span style="background:#fffbeb;color:#92400e;border:1px solid #fde68a;padding:2px 8px;border-radius:6px;font-size:11px;font-weight:700;margin-left:6px">Đang bảo lưu</span>
                    @endif
                </h6>
                <div class="meta" style="{{ $isSessionLeave ? 'text-decoration:line-through;color:#94a3b8' : '' }}">
                    @if($s->tenhocphan ?? null)<span>📚 {{ $s->tenhocphan }}</span>@endif
                    @if($s->phong_lop ?? null)<span>📍 {{ $s->phong_lop }}</span>@endif
                    <span>🕐 {{ substr($s->gio_bat_dau,0,5) }}–{{ substr($s->gio_ket_thuc,0,5) }}</span>
                    @if($s->noi_dung_giang ?? null)<span>📝 {{ \Illuminate\Support\Str::limit($s->noi_dung_giang, 50) }}</span>@endif
                </div>
            </div>
            <div style="display:flex;gap:6px;align-items:center">
                @if($s->is_reserved)
                <span class="btn-join-sv reserved">Không cần tham gia</span>
                @elseif($isSessionLeave)
                <span class="btn-join-sv" style="background:#fef2f2;color:#991b1b;border:1px solid #fca5a5;font-weight:700">🚫 Tạm nghỉ học</span>
                @elseif($joinUrl)
                <a href="{{ $joinUrl }}" target="_blank" class="btn-join-sv primary">▶ Vào học</a>
                @elseif(!$access['accessible'] && !empty($access['message']))
                <span class="btn-join-sv disabled">{{ $access['message'] ?? 'Chưa đến giờ' }}</span>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>
@endforeach
@endif
</div>
@endsection
