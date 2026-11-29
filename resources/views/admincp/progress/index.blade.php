@extends('admincp.ad_master')
@section('content')
<style>
.pg-header { background: linear-gradient(135deg, #0ea5e9 0%, #0369a1 100%); border-radius: 14px; padding: 24px 28px; margin-bottom: 20px; color: #fff; }
.stat-row { display: flex; gap: 16px; margin-bottom: 20px; flex-wrap: wrap; }
.stat-card { flex: 1; min-width: 180px; background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 18px 20px; }
.stat-card .stat-value { font-size: 28px; font-weight: 700; line-height: 1.1; }
.stat-card .stat-label { font-size: 12px; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-top: 4px; }
.stat-card.blue .stat-value { color: #0369a1; }
.stat-card.green .stat-value { color: #059669; }
.stat-card.amber .stat-value { color: #d97706; }
.stat-card.purple .stat-value { color: #7c3aed; }

.pg-filter { background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 14px 20px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
.pg-filter select, .pg-filter input { border-radius: 8px; border: 1px solid #cbd5e1; padding: 7px 12px; font-size: 13px; }
.pg-filter .btn { border-radius: 8px; }

.pg-table { background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; overflow: hidden; }
.pg-table table { width: 100%; border-collapse: collapse; }
.pg-table th { background: #f8fafc; padding: 10px 14px; font-size: 11px; color: #64748b; text-transform: uppercase; letter-spacing: 0.3px; border-bottom: 2px solid #e2e8f0; white-space: nowrap; }
.pg-table td { padding: 10px 14px; border-bottom: 1px solid #f1f5f9; font-size: 13px; vertical-align: middle; }
.pg-table tr:hover { background: #f8fafc; }

.progress-mini { height: 6px; border-radius: 3px; background: #e2e8f0; overflow: hidden; display: inline-block; width: 70px; vertical-align: middle; margin-left: 6px; }
.progress-mini-fill { height: 100%; border-radius: 3px; transition: width 0.4s ease; }

.badge-pass { background: #d1fae5; color: #065f46; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
.badge-fail { background: #fee2e2; color: #991b1b; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
.badge-none { background: #f1f5f9; color: #94a3b8; padding: 3px 10px; border-radius: 20px; font-size: 11px; }
</style>

<div class="col-md-12">
    {{-- Header --}}
    <div class="pg-header">
        <h2 style="margin:0 0 6px; font-size:20px; font-weight:700">
            <i class="fa fa-line-chart"></i> Quản lý tiến độ học tập
        </h2>
        <p style="margin:0; opacity:0.85; font-size:13px">
            Theo dõi tiến độ giảng dạy, chuyên cần và kết quả theo lớp học phần
        </p>
    </div>

    {{-- Stat Cards --}}
    <div class="stat-row">
        <div class="stat-card blue">
            <div class="stat-value">{{ $totalClasses }}</div>
            <div class="stat-label">Tổng lớp HP</div>
        </div>
        <div class="stat-card green">
            <div class="stat-value">{{ $avgTeaching }}%</div>
            <div class="stat-label">Tiến độ giảng dạy TB</div>
        </div>
        <div class="stat-card amber">
            <div class="stat-value">{{ $avgAttendance }}%</div>
            <div class="stat-label">Chuyên cần TB</div>
        </div>
        <div class="stat-card purple">
            <div class="stat-value">{{ $examCoverage }}%</div>
            <div class="stat-label">Đã có điểm CK</div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="pg-filter">
        <form method="GET" class="form-inline" style="display:flex; align-items:center; gap:10px; flex-wrap:wrap; width:100%">
            <select name="namhoc" class="form-control" style="width:200px">
                <option value="">-- Tất cả kỳ --</option>
                @foreach($namhocList as $nh)
                <option value="{{ $nh->id }}" {{ $selectedNamhoc == $nh->id ? 'selected' : '' }}>
                    {{ $nh->nambatdau ?? '' }}-{{ $nh->namketthuc ?? '' }} / HK{{ $nh->hocky ?? '' }}
                </option>
                @endforeach
            </select>
            <select name="mode" class="form-control" style="width:160px">
                <option value="lhp" {{ $mode === 'lhp' ? 'selected' : '' }}>Theo lớp HP</option>
                <option value="student" {{ $mode === 'student' ? 'selected' : '' }}>Theo mã SV</option>
            </select>
            <input type="text" name="search" class="form-control" value="{{ $search }}"
                   placeholder="Tìm lớp HP, học phần hoặc mã SV..." style="width:280px">
            <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Tìm</button>
        </form>
    </div>

    @if($errors->any())
        <div class="alert alert-danger" style="border-radius:10px">{{ $errors->first() }}</div>
    @endif

    {{-- Table --}}
    <div class="pg-table">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Lớp HP</th>
                    <th>Học phần</th>
                    <th>Giảng viên</th>
                    <th style="text-align:center">SV</th>
                    <th>Tiến độ dạy</th>
                    <th>Chuyên cần</th>
                    <th style="text-align:center">Điểm CK</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($classes as $i => $c)
            @php
                $totalS = ($syllabusCountByLhp[$c->id] ?? 0) ?: ($syllabusCountByHp[$c->id_hocphan] ?? 0);
                $taught = $taughtCounts[$c->id] ?? 0;
                $teachPct = $totalS > 0 ? min(100, round(($taught / $totalS) * 100)) : 0;

                $svCount = $studentCounts[$c->id] ?? 0;
                $absData = $attendanceStats[$c->id] ?? null;
                $totalAbsences = $absData ? $absData->total_absences : 0;
                $attendPct = ($totalS > 0 && $svCount > 0) ? round(100 - (($totalAbsences / ($svCount * $totalS)) * 100)) : 100;
                $attendPct = max(0, $attendPct);

                $graded = $hasGrades[$c->id] ?? 0;
            @endphp
            <tr>
                <td>{{ $classes->firstItem() + $i }}</td>
                <td><strong>{{ $c->tenlop }}</strong></td>
                <td>{{ $c->tenhocphan ?? $c->mahocphan ?? '-' }}</td>
                <td style="font-size:12px; color:#475569">{{ trim($c->ten_gv) ?: '-' }}</td>
                <td style="text-align:center">{{ $svCount }}</td>
                <td>
                    <a href="javascript:void(0)" class="session-detail-link" data-lhp-id="{{ $c->id }}"
                       style="cursor:pointer; text-decoration:none;">
                        @if($totalS > 0)
                            <span style="font-weight:600; color:{{ $teachPct >= 80 ? '#059669' : ($teachPct >= 50 ? '#d97706' : '#dc2626') }}">
                                {{ $taught }}/{{ $totalS }}
                            </span>
                            <div class="progress-mini">
                                <div class="progress-mini-fill" style="width:{{ $teachPct }}%; background:{{ $teachPct >= 80 ? '#059669' : ($teachPct >= 50 ? '#d97706' : '#dc2626') }}"></div>
                            </div>
                        @elseif($taught > 0)
                            <span style="font-weight:600; color:#0369a1">
                                {{ $taught }} buổi
                            </span>
                        @else
                            <span style="color:#94a3b8">—</span>
                        @endif
                    </a>
                </td>
                <td>
                    <span style="font-weight:600; color:{{ $attendPct >= 80 ? '#059669' : ($attendPct >= 60 ? '#d97706' : '#dc2626') }}">
                        {{ $attendPct }}%
                    </span>
                    <div class="progress-mini">
                        <div class="progress-mini-fill" style="width:{{ $attendPct }}%; background:{{ $attendPct >= 80 ? '#059669' : ($attendPct >= 60 ? '#d97706' : '#dc2626') }}"></div>
                    </div>
                </td>
                <td style="text-align:center">
                    @if($graded > 0)
                        <span class="badge-pass">{{ $graded }}/{{ $svCount }}</span>
                    @else
                        <span class="badge-none">Chưa có</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('ad.progress.detail', $c->id) }}" class="btn btn-info btn-xs" style="border-radius:6px">
                        <i class="fa fa-eye"></i> Chi tiết
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" style="text-align:center; color:#94a3b8; padding:40px">
                    <i class="fa fa-inbox" style="font-size:24px; display:block; margin-bottom:8px"></i>
                    Không tìm thấy lớp nào
                </td>
            </tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:14px">{{ $classes->appends(request()->query())->links() }}</div>
</div>

{{-- Session Detail Modal --}}
<div id="sessionModal" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; z-index:9999; background:rgba(0,0,0,0.5); backdrop-filter:blur(2px);">
    <div style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); background:#fff; border-radius:16px; width:90%; max-width:780px; max-height:85vh; overflow:hidden; box-shadow:0 20px 60px rgba(0,0,0,0.3);">
        <div id="sessionModalHeader" style="padding:18px 24px; background:linear-gradient(135deg,#0ea5e9,#0369a1); color:#fff; display:flex; justify-content:space-between; align-items:center;">
            <div>
                <h4 id="modalTitle" style="margin:0; font-size:16px; font-weight:700;">Lịch trình giảng dạy</h4>
                <small id="modalSubtitle" style="opacity:0.85;"></small>
            </div>
            <button onclick="closeSessionModal()" style="background:none; border:none; color:#fff; font-size:22px; cursor:pointer; padding:4px 8px;">&times;</button>
        </div>
        <div id="sessionModalInfo" style="padding:10px 24px; background:#f0f9ff; display:flex; gap:24px; font-size:13px; border-bottom:1px solid #e2e8f0;">
            <span><strong id="infoTaught">0</strong> buổi đã dạy</span>
            <span>/ <strong id="infoTotal">0</strong> buổi đề cương</span>
            <span>• <strong id="infoStudents">0</strong> sinh viên</span>
        </div>
        <div id="sessionModalBody" style="padding:16px 24px; overflow-y:auto; max-height:55vh;">
            <div id="sessionLoading" style="text-align:center; padding:40px; color:#94a3b8;">
                <i class="fa fa-spinner fa-spin" style="font-size:24px;"></i>
                <div style="margin-top:8px;">Đang tải...</div>
            </div>
            <table id="sessionTable" style="width:100%; border-collapse:collapse; display:none;">
                <thead>
                    <tr style="background:#f8fafc;">
                        <th style="padding:8px 10px; text-align:center; font-size:11px; color:#64748b; border-bottom:2px solid #e2e8f0; width:35px;">#</th>
                        <th style="padding:8px 10px; font-size:11px; color:#64748b; border-bottom:2px solid #e2e8f0; width:85px;">Ngày</th>
                        <th style="padding:8px 10px; font-size:11px; color:#64748b; border-bottom:2px solid #e2e8f0;">Bài học (Đề cương)</th>
                        <th style="padding:8px 10px; text-align:center; font-size:11px; color:#64748b; border-bottom:2px solid #e2e8f0; width:55px;">Vắng</th>
                        <th style="padding:8px 10px; text-align:center; font-size:11px; color:#64748b; border-bottom:2px solid #e2e8f0; width:50px;">Quiz</th>
                    </tr>
                </thead>
                <tbody id="sessionTableBody"></tbody>
            </table>
            <div id="sessionEmpty" style="display:none; text-align:center; padding:40px; color:#94a3b8;">
                <i class="fa fa-calendar-o" style="font-size:24px; display:block; margin-bottom:8px;"></i>
                Chưa có dữ liệu
            </div>
        </div>
    </div>
</div>

<script>
function openSessionModal(lhpId) {
    var modal = document.getElementById('sessionModal');
    modal.style.display = 'block';
    document.getElementById('sessionLoading').style.display = 'block';
    document.getElementById('sessionTable').style.display = 'none';
    document.getElementById('sessionEmpty').style.display = 'none';

    var xhr = new XMLHttpRequest();
    xhr.open('GET', '/admincp/progress/' + lhpId + '/sessions-json');
    xhr.onload = function() {
        document.getElementById('sessionLoading').style.display = 'none';
        if (xhr.status === 200) {
            var data = JSON.parse(xhr.responseText);
            document.getElementById('modalTitle').textContent = data.lhp.tenlop;
            document.getElementById('modalSubtitle').textContent = data.lhp.tenhocphan || '';
            document.getElementById('infoTaught').textContent = data.taught_total;
            document.getElementById('infoTotal').textContent = data.syllabus_total;
            document.getElementById('infoStudents').textContent = data.student_count;

            if (data.sessions.length === 0) {
                document.getElementById('sessionEmpty').style.display = 'block';
            } else {
                var tbody = document.getElementById('sessionTableBody');
                tbody.innerHTML = '';
                data.sessions.forEach(function(s) {
                    var isDone = s.status === 'done' || s.status === 'extra';
                    var isPending = s.status === 'pending';
                    var rowBg = isPending ? 'background:#fafafa;' : '';
                    var rowOpacity = isPending ? 'opacity:0.6;' : '';

                    // Date column
                    var dateHtml = s.date
                        ? '<span style="font-weight:600; color:#0369a1;">' + s.date + '</span>'
                        : '<span style="color:#cbd5e1;">—</span>';

                    // Content: show syllabus title, if taught content differs show below
                    var contentHtml = '';
                    if (s.syllabus_title) {
                        contentHtml = '<div style="font-size:13px;">' + s.syllabus_title.replace(/\n/g, '<br>') + '</div>';
                        if (isDone && s.taught_content && s.taught_content !== s.syllabus_title) {
                            contentHtml += '<div style="font-size:11px; color:#64748b; margin-top:2px;"><i class="fa fa-pencil" style="margin-right:3px;"></i>' + s.taught_content + '</div>';
                        }
                    } else if (s.taught_content) {
                        contentHtml = '<div style="font-size:13px;">' + s.taught_content + '</div>';
                    } else {
                        contentHtml = '<em style="color:#cbd5e1;">—</em>';
                    }

                    // Status icon
                    if (isDone) {
                        contentHtml = '<i class="fa fa-check-circle" style="color:#059669; margin-right:4px;"></i>' + contentHtml;
                    } else if (isPending) {
                        contentHtml = '<i class="fa fa-clock-o" style="color:#94a3b8; margin-right:4px;"></i>' + contentHtml;
                    }

                    // Absent
                    var absentHtml = '';
                    if (!isDone) {
                        absentHtml = '<span style="color:#cbd5e1;">—</span>';
                    } else if (s.absent_count > 0) {
                        absentHtml = '<span style="color:#dc2626; font-weight:600; cursor:pointer;" title="Click để xem" onclick="this.nextElementSibling.style.display = this.nextElementSibling.style.display===\'none\' ? \'block\' : \'none\'">' +
                            '<i class="fa fa-user-times"></i> ' + s.absent_count +
                            '</span>' +
                            '<div style="display:none; margin-top:4px; font-size:11px; color:#64748b; max-height:80px; overflow-y:auto;">' +
                            s.absent_students.join(', ') + '</div>';
                    } else {
                        absentHtml = '<span style="color:#059669;"><i class="fa fa-check"></i></span>';
                    }

                    // Quiz
                    var quizHtml = '';
                    if (!isDone) {
                        quizHtml = '<span style="color:#cbd5e1;">—</span>';
                    } else if (s.quiz_count > 0) {
                        quizHtml = '<span style="color:#7c3aed; font-weight:600;"><i class="fa fa-pencil-square-o"></i> ' + s.quiz_count + '</span>';
                    } else {
                        quizHtml = '<span style="color:#94a3b8;">—</span>';
                    }

                    tbody.innerHTML += '<tr style="border-bottom:1px solid #f1f5f9;' + rowBg + rowOpacity + '">' +
                        '<td style="padding:8px 10px; text-align:center; color:#64748b; font-size:12px;">' + s.stt + '</td>' +
                        '<td style="padding:8px 10px;">' + dateHtml + '</td>' +
                        '<td style="padding:8px 10px;">' + contentHtml + '</td>' +
                        '<td style="padding:8px 10px; text-align:center;">' + absentHtml + '</td>' +
                        '<td style="padding:8px 10px; text-align:center;">' + quizHtml + '</td>' +
                        '</tr>';
                });
                document.getElementById('sessionTable').style.display = 'table';
            }
        }
    };
    xhr.send();
}

function closeSessionModal() {
    document.getElementById('sessionModal').style.display = 'none';
}

document.getElementById('sessionModal').addEventListener('click', function(e) {
    if (e.target === this) closeSessionModal();
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeSessionModal();
});

document.querySelectorAll('.session-detail-link').forEach(function(el) {
    el.addEventListener('click', function() {
        openSessionModal(this.getAttribute('data-lhp-id'));
    });
});
</script>
@stop
