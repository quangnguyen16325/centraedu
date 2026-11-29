@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
.cd-header{background:linear-gradient(135deg,#7c3aed,#6d28d9);border-radius:18px;padding:28px 32px;color:#fff;margin-bottom:24px;box-shadow:0 8px 24px rgba(124,58,237,.25)}
.cd-header h3,.cd-header p{color:inherit}
.cd-kpi-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:14px;margin-bottom:24px}
.cd-kpi{background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:20px;transition:all .2s;box-shadow:0 1px 3px rgba(0,0,0,.04)}
.cd-kpi:hover{transform:translateY(-2px);box-shadow:0 4px 12px rgba(0,0,0,.08)}
.cd-kpi-num{font-size:32px;font-weight:800;line-height:1}
.cd-kpi-label{font-size:11px;color:#64748b;text-transform:uppercase;letter-spacing:.5px;margin-top:6px}
.cd-kpi-sub{font-size:11px;color:#94a3b8;margin-top:2px}
.cd-card{background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:24px;margin-bottom:16px;box-shadow:0 1px 3px rgba(0,0,0,.04)}
.cd-card-title{font-size:16px;font-weight:600;color:#1e293b;margin:0 0 16px;padding-bottom:10px;border-bottom:2px solid #f1f5f9;display:flex;align-items:center;gap:8px}
.cd-table{width:100%;border-collapse:collapse;font-size:13px}
.cd-table th{text-align:left;padding:8px 12px;font-size:11px;color:#64748b;text-transform:uppercase;letter-spacing:.5px;border-bottom:2px solid #f1f5f9;font-weight:600}
.cd-table td{padding:10px 12px;border-bottom:1px solid #f1f5f9;color:#334155}
.cd-table tr:hover td{background:#f8fafc}
.cd-table tr:last-child td{border-bottom:none}
.cd-badge{padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600}
.cd-badge-pass{background:#d1fae5;color:#065f46}.cd-badge-fail{background:#fee2e2;color:#991b1b}
.cd-progress{background:#e2e8f0;border-radius:20px;height:8px;overflow:hidden;width:100%}
.cd-progress-bar{height:100%;border-radius:20px;transition:width .5s}
.cd-quick-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:10px;margin-top:20px}
.cd-quick-link{background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:12px;padding:16px;text-align:center;text-decoration:none;color:#475569;transition:all .15s;font-size:13px;font-weight:500}
.cd-quick-link:hover{border-color:#8b5cf6;background:#f5f3ff;color:#7c3aed;text-decoration:none;transform:translateY(-2px)}
.cd-quick-link i{display:block;font-size:22px;margin-bottom:6px;color:#a78bfa}
</style>

<div class="col-md-12">
    <div class="cd-header">
        <div style="display:flex;justify-content:space-between;align-items:center">
            <div>
                <h3 style="margin:0 0 4px;font-weight:700"><i class="fa fa-dashboard"></i> Tổng quan Trung tâm đào tạo</h3>
                <p style="margin:0;opacity:.75;font-size:13px">Dashboard quản trị · Cập nhật {{ now()->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>

    {{-- KPI Cards --}}
    <div class="cd-kpi-grid">
        <div class="cd-kpi">
            <div class="cd-kpi-num" style="color:#7c3aed">{{ $stats['programs'] }}</div>
            <div class="cd-kpi-label">Chương trình</div>
        </div>
        <div class="cd-kpi">
            <div class="cd-kpi-num" style="color:#0284c7">{{ $stats['classes'] }}</div>
            <div class="cd-kpi-label">Lớp học</div>
            <div class="cd-kpi-sub">{{ $stats['classes_active'] }} đang hoạt động</div>
        </div>
        <div class="cd-kpi">
            <div class="cd-kpi-num" style="color:#059669">{{ $stats['students'] }}</div>
            <div class="cd-kpi-label">Học viên</div>
            <div class="cd-kpi-sub">Đang theo học</div>
        </div>
        <div class="cd-kpi">
            <div class="cd-kpi-num" style="color:#8b5cf6">{{ $stats['quizzes'] }}</div>
            <div class="cd-kpi-label">Quiz</div>
            <div class="cd-kpi-sub">{{ $stats['quiz_attempts'] }} lượt làm</div>
        </div>
        <div class="cd-kpi">
            <div class="cd-kpi-num" style="color:#dc2626">{{ $stats['exams'] }}</div>
            <div class="cd-kpi-label">Bài thi</div>
            <div class="cd-kpi-sub">{{ $stats['exam_attempts'] }} lượt thi</div>
        </div>
        <div class="cd-kpi">
            <div class="cd-kpi-num" style="color:#0891b2">{{ $stats['homework'] }}</div>
            <div class="cd-kpi-label">Bài tập</div>
            <div class="cd-kpi-sub">{{ $stats['hw_submissions'] }} bài nộp</div>
        </div>
    </div>

    <div class="row">
        {{-- Quiz Pass Rate --}}
        <div class="col-md-6">
            <div class="cd-card">
                <div class="cd-card-title"><i class="fa fa-pie-chart" style="color:#8b5cf6"></i> Hiệu suất kiểm tra</div>
                <div style="display:flex;gap:20px;align-items:center;margin-bottom:16px">
                    <div style="width:90px;height:90px;border-radius:50%;border:6px solid {{ $stats['quiz_pass_rate'] >= 60 ? '#10b981' : '#f59e0b' }};display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <span style="font-size:24px;font-weight:800;color:{{ $stats['quiz_pass_rate'] >= 60 ? '#059669' : '#d97706' }}">{{ $stats['quiz_pass_rate'] }}%</span>
                    </div>
                    <div>
                        <div style="font-size:14px;font-weight:600;color:#1e293b;margin-bottom:4px">Tỷ lệ đạt quiz</div>
                        <div style="font-size:12px;color:#64748b">{{ $stats['quiz_attempts'] }} lượt làm bài</div>
                        <div class="cd-progress" style="margin-top:8px">
                            <div class="cd-progress-bar" style="width:{{ $stats['quiz_pass_rate'] }}%;background:{{ $stats['quiz_pass_rate'] >= 60 ? 'linear-gradient(90deg,#10b981,#34d399)' : 'linear-gradient(90deg,#f59e0b,#fbbf24)' }}"></div>
                        </div>
                    </div>
                </div>
                <div style="display:flex;gap:12px">
                    <div style="flex:1;background:#f0fdf4;border-radius:10px;padding:12px;text-align:center">
                        <div style="font-size:20px;font-weight:700;color:#059669">{{ $stats['hw_graded'] }}</div>
                        <div style="font-size:11px;color:#64748b">BT đã chấm</div>
                    </div>
                    <div style="flex:1;background:#fef3c7;border-radius:10px;padding:12px;text-align:center">
                        <div style="font-size:20px;font-weight:700;color:#d97706">{{ $stats['hw_submissions'] - $stats['hw_graded'] }}</div>
                        <div style="font-size:11px;color:#64748b">Chờ chấm</div>
                    </div>
                    <div style="flex:1;background:#f0f9ff;border-radius:10px;padding:12px;text-align:center">
                        <div style="font-size:20px;font-weight:700;color:#0284c7">{{ $stats['entrance'] }}</div>
                        <div style="font-size:11px;color:#64748b">KT đầu vào</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Top Students --}}
        <div class="col-md-6">
            <div class="cd-card">
                <div class="cd-card-title"><i class="fa fa-trophy" style="color:#f59e0b"></i> Top học viên</div>
                @if($topStudents->isEmpty())
                <p style="color:#94a3b8;font-size:13px;text-align:center;padding:20px">Chưa có dữ liệu</p>
                @else
                <table class="cd-table">
                    <thead><tr><th>#</th><th>Học viên</th><th>Điểm TB</th><th>Lượt</th></tr></thead>
                    <tbody>
                    @foreach($topStudents as $i => $s)
                    <tr>
                        <td>
                            @if($i === 0) 🥇
                            @elseif($i === 1) 🥈
                            @elseif($i === 2) 🥉
                            @else {{ $i + 1 }}
                            @endif
                        </td>
                        <td><strong>{{ $s->hoten }}</strong><br><span style="font-size:11px;color:#94a3b8">{{ $s->masv }}</span></td>
                        <td>
                            <span class="cd-badge {{ $s->avg_score >= 60 ? 'cd-badge-pass' : 'cd-badge-fail' }}">{{ $s->avg_score }}%</span>
                        </td>
                        <td>{{ $s->total_attempts }}</td>
                    </tr>
                    @endforeach
                    </tbody>
                </table>
                @endif
            </div>
        </div>
    </div>

    {{-- Recent Activity --}}
    <div class="cd-card">
        <div class="cd-card-title"><i class="fa fa-clock-o" style="color:#06b6d4"></i> Hoạt động gần đây</div>
        @if($recentActivity->isEmpty())
        <p style="color:#94a3b8;font-size:13px;text-align:center;padding:20px">Chưa có hoạt động</p>
        @else
        <table class="cd-table">
            <thead><tr><th>Học viên</th><th>Quiz/Bài thi</th><th>Điểm</th><th>Thời gian</th></tr></thead>
            <tbody>
            @foreach($recentActivity as $a)
            <tr>
                <td><strong>{{ $a->hoten }}</strong><br><span style="font-size:11px;color:#94a3b8">{{ $a->masv }}</span></td>
                <td>{{ $a->title }}</td>
                <td><span class="cd-badge {{ $a->score >= 60 ? 'cd-badge-pass' : 'cd-badge-fail' }}">{{ $a->score }}%</span></td>
                <td style="font-size:12px;color:#64748b">{{ $a->submitted_at ? \Carbon\Carbon::parse($a->submitted_at)->diffForHumans() : '—' }}</td>
            </tr>
            @endforeach
            </tbody>
        </table>
        @endif
    </div>

    {{-- Quick Links --}}
    <div class="cd-card">
        <div class="cd-card-title"><i class="fa fa-th-large" style="color:#7c3aed"></i> Truy cập nhanh</div>
        <div class="cd-quick-grid">
            <a href="/admincp/center/chuong-trinh" class="cd-quick-link"><i class="fa fa-graduation-cap"></i> Chương trình</a>
            <a href="/admincp/center/lop-hoc" class="cd-quick-link"><i class="fa fa-users"></i> Lớp học</a>
            <a href="/admincp/center/quiz" class="cd-quick-link"><i class="fa fa-question-circle"></i> Quiz</a>
            <a href="/admincp/center/thi" class="cd-quick-link"><i class="fa fa-pencil-square-o"></i> Bài thi</a>
            <a href="/admincp/center/bai-tap" class="cd-quick-link"><i class="fa fa-tasks"></i> Bài tập</a>
            <a href="/admincp/center/hoc-vien" class="cd-quick-link"><i class="fa fa-user"></i> Học viên</a>
            <a href="/admincp/center/leaderboard" class="cd-quick-link"><i class="fa fa-trophy"></i> Xếp hạng</a>
            <a href="/admincp/center/import" class="cd-quick-link"><i class="fa fa-cloud-upload"></i> Import</a>
            <a href="/admincp/center/lich-day" class="cd-quick-link"><i class="fa fa-calendar"></i> Lịch dạy</a>
        </div>
    </div>
</div>
@endsection
