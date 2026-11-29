@extends("trungtam.center_sv_master")
@section("page_title", "Thời khóa biểu")
@section("content")
<style>
.cal-header{margin-bottom:16px;display:flex;justify-content:space-between;align-items:center}
.cal-header h3{margin:0;font-weight:700;font-size:18px;color:#1e293b}
.cal-nav{display:flex;align-items:center;gap:8px}
.cal-nav-btn{width:32px;height:32px;border-radius:8px;border:1px solid #e2e8f0;background:#fff;display:flex;align-items:center;justify-content:center;cursor:pointer;color:#64748b;transition:all .15s}
.cal-nav-btn:hover{background:#eff6ff;border-color:#93c5fd;color:#2563eb}
.cal-month{font-size:15px;font-weight:700;color:#1e293b;min-width:160px;text-align:center}

.cal-wrap{background:#fff;border-radius:16px;border:1px solid #e2e8f0;overflow:hidden;margin-bottom:16px}
.cal-grid{display:grid;grid-template-columns:repeat(7,1fr)}
.cal-dow{padding:10px 4px;text-align:center;font-size:10px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:.5px;background:#f8fafc;border-bottom:1px solid #e2e8f0}
.cal-day{padding:6px;min-height:80px;border-right:1px solid #f1f5f9;border-bottom:1px solid #f1f5f9;cursor:pointer;transition:all .1s;position:relative}
.cal-day:nth-child(7n){border-right:none}
.cal-day:hover{background:#eff6ff}
.cal-day.today{background:#eff6ff}
.cal-day.today .cal-day-num{background:#2563eb;color:#fff}
.cal-day.selected{background:#dbeafe}
.cal-day.other-month{opacity:.3}
.cal-day-num{width:26px;height:26px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:600;color:#1e293b;margin-bottom:3px}
.cal-dots{display:flex;flex-wrap:wrap;gap:2px}
.cal-dot{width:6px;height:6px;border-radius:50%}
.cal-dot.scheduled{background:#3b82f6}
.cal-dot.completed{background:#10b981}
.cal-dot.live{background:#ef4444;animation:cal-pulse 1.5s infinite}
.cal-dot.teacher-leave{background:#dc2626}
.cal-dot.reserved{background:#f59e0b}
@keyframes cal-pulse{0%,100%{opacity:1}50%{opacity:.4}}

.cal-detail{background:#fff;border-radius:16px;border:1px solid #e2e8f0;overflow:hidden}
.cal-detail-head{padding:14px 20px;border-bottom:1px solid #f1f5f9;font-size:14px;font-weight:700;color:#1e293b;display:flex;align-items:center;gap:8px}
.cal-detail-empty{padding:40px;text-align:center;color:#94a3b8;font-size:13px}



.cal-session{display:flex;gap:14px;padding:14px 20px;border-bottom:1px solid #f8fafc;transition:all .15s;align-items:center}
.cal-session.teacher-leave{margin:8px 10px;border:1px solid #fecaca;border-left:4px solid #dc2626;border-radius:12px;background:#fff7f7}
.cal-session.teacher-leave:hover{background:#fff1f2}
.cal-session.teacher-leave .cal-session-time{background:#fee2e2}
.cal-session.teacher-leave .cal-session-time .hour,.cal-session.teacher-leave .cal-session-title{color:#991b1b}
.cal-session:last-child{border-bottom:none}
.cal-session:hover{background:#f8fafc}
.cal-session-time{min-width:100px;text-align:center;padding:8px 10px;background:#eff6ff;border-radius:10px;flex-shrink:0}
.cal-session-time .hour{font-size:14px;font-weight:700;color:#2563eb;line-height:1}
.cal-session-time .range{font-size:9px;color:#64748b;margin-top:2px}
.cal-session-info{flex:1;min-width:0}
.cal-session-title{font-size:14px;font-weight:600;color:#1e293b}
.cal-session-sub{font-size:11px;color:#94a3b8;margin-top:2px}

.cal-badge{padding:3px 8px;border-radius:12px;font-size:10px;font-weight:600}
.cal-badge-completed{background:#d1fae5;color:#059669}
.cal-badge-scheduled{background:#dbeafe;color:#2563eb}
.cal-badge-live{background:#fee2e2;color:#ef4444}
.cal-badge-cancelled{background:#f1f5f9;color:#64748b}
.cal-badge-teacher-leave{background:#fee2e2;color:#991b1b;border:1px solid #fca5a5}
.cal-badge-reserved{background:#fffbeb;color:#92400e;border:1px solid #fde68a}

.cal-join{display:inline-flex;align-items:center;gap:4px;padding:5px 12px;border-radius:8px;font-size:11px;font-weight:600;text-decoration:none;transition:all .15s;border:none}
.cal-join.meet{background:linear-gradient(135deg,#059669,#047857);color:#fff}
.cal-join.meet:hover{box-shadow:0 2px 8px rgba(5,150,105,.3);color:#fff;text-decoration:none}
.cal-join.zoom{background:linear-gradient(135deg,#2563eb,#1d4ed8);color:#fff}
.cal-join.zoom:hover{box-shadow:0 2px 8px rgba(37,99,235,.3);color:#fff;text-decoration:none}
.cal-join.bbb{background:linear-gradient(135deg,#1e3a8a,#2563eb);color:#fff}
.cal-join.bbb:hover{box-shadow:0 2px 8px rgba(30,64,175,.3);color:#fff;text-decoration:none}
.cal-join.other{background:#f1f5f9;color:#475569}

.cal-today-strip{background:linear-gradient(135deg,#fef2f2,#fff);border:1px solid #fecaca;border-radius:14px;padding:14px 20px;margin-bottom:16px;display:flex;align-items:center;gap:12px}
.cal-today-strip .live-dot{width:10px;height:10px;border-radius:50%;background:#ef4444;animation:cal-pulse 1.5s infinite;flex-shrink:0}
</style>

@php
    $isThang = request()->is('*/tkb-thang*');
    $hvBaseStr = $hvBase;
@endphp

<div style="display:flex;gap:0;background:#f1f5f9;border-radius:10px;padding:4px;width:fit-content;margin-bottom:16px">
    <a href="{{ $hvBaseStr }}/tkb-tuan"
       style="padding:7px 18px;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;transition:all .2s;
              {{ !$isThang ? 'background:#fff;color:#1e293b;box-shadow:0 1px 4px rgba(0,0,0,.08)' : 'color:#64748b' }}">
        <i class="fa fa-th-list" style="margin-right:5px"></i> Theo tuần
    </a>
    <a href="{{ $hvBaseStr }}/tkb-thang"
       style="padding:7px 18px;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;transition:all .2s;
              {{ $isThang ? 'background:#fff;color:#1e293b;box-shadow:0 1px 4px rgba(0,0,0,.08)' : 'color:#64748b' }}">
        <i class="fa fa-calendar" style="margin-right:5px"></i> Theo tháng
    </a>
</div>

<div class="cal-header">
    <h3>{{ $isThang ? '📅 TKB theo tháng' : '📅 Lịch học' }}</h3>
    <div style="font-size:12px;color:#94a3b8">{{ $sessions->count() }} buổi trong lịch</div>
</div>

@if($todaySessions->isNotEmpty())
<div class="cal-today-strip">
    <div class="live-dot"></div>
    <div style="flex:1">
        <div style="font-size:13px;font-weight:700;color:#dc2626">Hôm nay có {{ $todaySessions->count() }} buổi học</div>
        <div style="font-size:11px;color:#94a3b8">{{ now()->format('d/m/Y') }}</div>
    </div>
    @foreach($todaySessions->take(2) as $ts)
    <div style="font-size:12px;color:#1e293b;font-weight:600">{{ $ts->ten_lop }} · {{ substr($ts->gio_bat_dau ?? '', 0, 5) }}</div>
    @endforeach
</div>
@endif

<div class="cal-wrap">
    <div style="padding:12px 16px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #e2e8f0">
        <a class="cal-nav-btn" href="{{ $previousMonthUrl }}" aria-label="Tháng trước"><i class="fa fa-chevron-left"></i></a>
        <div class="cal-month" id="calMonth"></div>
        <a class="cal-nav-btn" href="{{ $nextMonthUrl }}" aria-label="Tháng sau"><i class="fa fa-chevron-right"></i></a>
    </div>
    <div class="cal-grid" id="calGrid"></div>
</div>

<div class="cal-detail" id="calDetail">
    <div class="cal-detail-head">
        <i class="fa fa-calendar"></i> <span id="calDetailDate">Chọn một ngày</span>
    </div>
    <div id="calDetailBody">
        <div class="cal-detail-empty">Nhấn vào ngày trên lịch để xem các buổi học</div>
    </div>
</div>

<script>
(function(){
    const sessions = @json($sessionsJson);
    const currentDate = new Date(@json($monthValue . '-01T00:00:00'));
    let selectedDate = null;
    const daysVN = ['CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'];
    const monthsVN = ['Tháng 1','Tháng 2','Tháng 3','Tháng 4','Tháng 5','Tháng 6','Tháng 7','Tháng 8','Tháng 9','Tháng 10','Tháng 11','Tháng 12'];

    function escapeHtml(value) {
        return String(value ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    function safeMeetingUrl(value) {
        if (!value) {
            return '';
        }

        try {
            const url = new URL(value, window.location.origin);
            return ['http:', 'https:'].includes(url.protocol) ? escapeHtml(url.href) : '';
        } catch (error) {
            return '';
        }
    }

    function render() {
        const y = currentDate.getFullYear();
        const m = currentDate.getMonth();
        document.getElementById('calMonth').textContent = monthsVN[m] + ' ' + y;

        const first = new Date(y, m, 1);
        const startDay = first.getDay();
        const daysInMonth = new Date(y, m + 1, 0).getDate();
        const prevDays = new Date(y, m, 0).getDate();

        let html = '';
        for (let d = 0; d < 7; d++) html += '<div class="cal-dow">' + daysVN[d] + '</div>';

        const today = new Date();
        today.setHours(0,0,0,0);
        let dayNum = 1;
        let nextDay = 1;
        const totalCells = Math.ceil((startDay + daysInMonth) / 7) * 7;

        for (let i = 0; i < totalCells; i++) {
            let isOther = false;
            let num;
            let dateStr;
            if (i < startDay) {
                num = prevDays - startDay + i + 1;
                const pm = m === 0 ? 11 : m - 1;
                const py = m === 0 ? y - 1 : y;
                dateStr = py + '-' + String(pm + 1).padStart(2,'0') + '-' + String(num).padStart(2,'0');
                isOther = true;
            } else if (dayNum > daysInMonth) {
                num = nextDay++;
                const nm = m === 11 ? 0 : m + 1;
                const ny = m === 11 ? y + 1 : y;
                dateStr = ny + '-' + String(nm + 1).padStart(2,'0') + '-' + String(num).padStart(2,'0');
                isOther = true;
            } else {
                num = dayNum++;
                dateStr = y + '-' + String(m + 1).padStart(2,'0') + '-' + String(num).padStart(2,'0');
            }

            const isToday = !isOther && (new Date(y, m, num).getTime() === today.getTime());
            const isSelected = selectedDate === dateStr;
            const daySessions = sessions.filter((s) => s.date === dateStr);

            const cls = 'cal-day' + (isOther ? ' other-month' : '') + (isToday ? ' today' : '') + (isSelected ? ' selected' : '');
            html += '<div class="' + cls + '" onclick="selectDay(\'' + dateStr + '\')">';
            html += '<div class="cal-day-num">' + num + '</div>';

            if (daySessions.length > 0) {
                html += '<div class="cal-dots">';
                for (let si = 0; si < Math.min(daySessions.length, 4); si++) {
                    const st = daySessions[si].trang_thai;
                    const dotCls = daySessions[si].is_teacher_leave ? 'teacher-leave' : (daySessions[si].is_reserved ? 'reserved' : (st === 'completed' ? 'completed' : (st === 'live' ? 'live' : 'scheduled')));
                    html += '<div class="cal-dot ' + dotCls + '"></div>';
                }
                if (daySessions.length > 4) {
                    html += '<span style="font-size:8px;color:#94a3b8">+' + (daySessions.length - 4) + '</span>';
                }
                html += '</div>';
            }
            html += '</div>';
        }
        document.getElementById('calGrid').innerHTML = html;
    }

    window.selectDay = function(dateStr) {
        selectedDate = dateStr;
        render();
        showDayDetail(dateStr);
    };

    function showDayDetail(dateStr) {
        const parts = dateStr.split('-');
        const d = new Date(parseInt(parts[0]), parseInt(parts[1]) - 1, parseInt(parts[2]));
        const label = daysVN[d.getDay()] + ', ' + parts[2] + '/' + parts[1] + '/' + parts[0];
        document.getElementById('calDetailDate').textContent = label;

        const daySessions = sessions.filter((s) => s.date === dateStr);
        if (daySessions.length === 0) {
            document.getElementById('calDetailBody').innerHTML = '<div class="cal-detail-empty"><i class="fa fa-calendar-o" style="font-size:24px;display:block;margin-bottom:8px"></i>Không có buổi học nào</div>';
            return;
        }

        let html = '';
        for (let i = 0; i < daySessions.length; i++) {
            const s = daySessions[i];
            const startTime = (s.gio_bat_dau || '').substring(0, 5);
            const endTime = (s.gio_ket_thuc || '').substring(0, 5);
            const badgeCls = s.trang_thai === 'completed' ? 'cal-badge-completed' : (s.trang_thai === 'live' ? 'cal-badge-live' : 'cal-badge-scheduled');
            const badgeLabel = s.is_teacher_leave ? '🚫 Giảng viên báo nghỉ' : s.is_student_leave ? '🚫 ' + escapeHtml(s.student_leave_label || 'Bạn đã báo nghỉ') : (s.trang_thai === 'completed' ? 'Hoàn thành' : (s.trang_thai === 'live' ? '🔴 Đang học' : (s.trang_thai === 'cancelled' ? 'Đã hủy' : 'Sắp diễn ra')));
            const normalizedBadgeCls = (s.is_teacher_leave || s.is_student_leave) ? 'cal-badge-teacher-leave' : (s.is_reserved ? 'cal-badge-reserved' : (s.trang_thai === 'cancelled' ? 'cal-badge-cancelled' : badgeCls));
            const isZoom = s.meeting_platform === 'zoom';
            const isMeet = s.meeting_platform === 'google_meet';
            const isBbb = s.meeting_platform === 'bbb';
            const platformLabel = escapeHtml(s.platform_label || '');
            const meetingUrl = s.is_teacher_leave ? '' : safeMeetingUrl(s.meeting_url);
            const joinCls = isZoom ? 'zoom' : (isMeet ? 'meet' : (isBbb ? 'bbb' : 'other'));
            const joinLabel = isZoom ? '🎥 Zoom' : (isMeet ? '📹 Meet' : (isBbb ? '🏫 BBB' : (platformLabel ? '🔗 ' + platformLabel : '🔗 Link')));

            html += '<div class="cal-session' + (s.is_teacher_leave ? ' teacher-leave' : '') + '">';
            html += '<div class="cal-session-time"><div class="hour">' + (startTime || '—') + '</div>';
            if (endTime) {
                html += '<div class="range">→ ' + endTime + '</div>';
            }
            html += '</div>';
            html += '<div class="cal-session-info"><div class="cal-session-title">' + escapeHtml(s.ten_lop) + '</div>';
            if (s.phong_hoc) {
                html += '<div class="cal-session-sub"><i class="fa fa-map-marker"></i> ' + escapeHtml(s.phong_hoc) + '</div>';
            }
            if (s.ghi_chu) {
                html += '<div class="cal-session-sub">' + escapeHtml(s.ghi_chu) + '</div>';
            }
            if (s.is_teacher_leave && s.teacher_leave_reason) {
                html += '<div class="cal-session-sub">' + escapeHtml(s.teacher_leave_reason) + '</div>';
            }
            html += '</div>';
            html += '<span class="cal-badge ' + normalizedBadgeCls + '">' + (s.is_reserved ? 'Đang bảo lưu' : badgeLabel) + '</span>';
            if (s.is_reserved) {
                html += '<span class="cal-session-sub">Không cần tham gia</span>';
            } else if (meetingUrl) {
                html += ' <a href="' + meetingUrl + '" target="_blank" rel="noopener" class="cal-join ' + joinCls + '">' + joinLabel + ' <i class="fa fa-external-link"></i></a>';
            }
            html += '</div>';
        }
        document.getElementById('calDetailBody').innerHTML = html;
    }

    render();
    const today = new Date();
    const isCurrentMonth = today.getFullYear() === currentDate.getFullYear()
        && today.getMonth() === currentDate.getMonth();
    const initialDate = isCurrentMonth
        ? today.toISOString().slice(0, 10)
        : @json($monthValue . '-01');
    selectDay(initialDate);
})();
</script>
@endsection
