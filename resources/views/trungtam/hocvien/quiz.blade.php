@extends("trungtam.center_sv_master")
@section("page_title", "Quiz & Ôn tập")
@section("content")
@php $hvBase = config('app.is_center') ? '/hoc-vien' : '/sv/center'; @endphp
<style>
:root {--primary: #4f46e5;--primary-light: #818cf8;--primary-dark: #4338ca;--success: #10b981;--warning: #f59e0b;--danger: #ef4444;--text-main: #1e293b;--text-muted: #64748b;--bg-main: #f8fafc;}
.qz-container { max-width: 1200px; margin: 0 auto; }
.hero-banner {background: linear-gradient(135deg, var(--primary), #4338ca);border-radius: 20px;padding: 32px;color: #fff;margin-bottom: 30px;display: flex;justify-content: space-between;align-items: center;box-shadow: 0 10px 25px rgba(79, 70, 229, 0.2);position: relative;overflow: hidden;}
.hero-banner::after {content: ''; position: absolute; right: -50px; bottom: -50px;width: 200px; height: 200px; background: rgba(255,255,255,0.05);border-radius: 50%;}
.hero-title { font-size: 26px; font-weight: 800; margin: 0 0 8px; letter-spacing: -0.5px; }
.hero-subtitle { font-size: 14px; opacity: 0.85; margin: 0; display: flex; align-items: center; gap: 8px; }
.stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 32px; }
.stat-card {background: #fff; border-radius: 16px; padding: 20px;display: flex; align-items: center; gap: 16px;border: 1px solid #e2e8f0; transition: all 0.3s;}
.stat-card:hover { transform: translateY(-4px); box-shadow: 0 12px 20px -5px rgba(0,0,0,0.1); }
.stat-icon {width: 48px; height: 48px; border-radius: 12px;display: flex; align-items: center; justify-content: center; font-size: 20px;}
.stat-info { display: flex; flex-direction: column; }
.stat-val { font-size: 22px; font-weight: 800; color: var(--text-main); line-height: 1.2; }
.stat-label { font-size: 12px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
.section-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.section-title { font-size: 18px; font-weight: 700; color: var(--text-main); display: flex; align-items: center; gap: 10px; }
.section-title .dot { width: 8px; height: 8px; border-radius: 50%; background: var(--primary); }
.qz-card {background: #fff; border-radius: 18px; border: 1px solid #e2e8f0;padding: 24px; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);display: flex; flex-direction: column; height: 100%;}
.qz-card:hover {border-color: var(--primary-light);box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05), 0 10px 10px -5px rgba(0,0,0,0.02);transform: translateY(-4px);}
.qz-card-title { font-size: 16px; font-weight: 700; color: var(--text-main); margin-bottom: 12px; line-height: 1.4; }
.qz-card-meta { display: flex; flex-direction: column; gap: 8px; margin-bottom: 16px; flex: 1; }
.qz-card-item { font-size: 13px; color: var(--text-muted); display: flex; align-items: center; gap: 10px; }
.qz-card-item i { color: var(--primary); width: 14px; text-align: center; }

.status-badge {padding: 4px 12px; border-radius: 8px; font-size: 12px; font-weight: 700;display: inline-flex; align-items: center; gap: 6px;}
.status-pass { background: #dcfce7; color: #15803d; }
.status-fail { background: #fee2e2; color: #b91c1c; }
.status-new { background: #eff6ff; color: #1d4ed8; }

.btn-start {background: var(--primary); color: #fff; border: none; border-radius: 12px;padding: 10px 20px; font-weight: 700; font-size: 14px;display: flex; align-items: center; justify-content: center; gap: 8px;transition: all 0.2s; text-decoration: none; width: 100%; margin-top: 16px;}
.btn-start:hover { background: #4338ca; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3); color: #fff; text-decoration: none; }
.btn-disabled { background: #f1f5f9; color: #94a3b8; cursor: not-allowed; border: 1px solid #e2e8f0; pointer-events: none; }
.class-group { margin-bottom: 40px; }
.group-header {display: flex; align-items: center; gap: 12px; margin-bottom: 16px;padding: 10px 16px; background: #f1f5f9; border-radius: 12px; font-weight: 700;color: var(--text-main); font-size: 15px; border-left: 4px solid var(--primary);}
.view-toggle { background: #f1f5f9; padding: 4px; border-radius: 10px; display: flex; gap: 2px; }
.view-btn { padding: 6px 12px; border-radius: 8px; border: none; font-size: 12px; font-weight: 600; cursor: pointer; background: transparent; color: var(--text-muted); transition: all 0.2s; }
.view-btn.active { background: #fff; color: var(--primary); box-shadow: 0 2px 4px rgba(0,0,0,0.05); }

/* Table Style */
.table-wrap { background: #fff; border-radius: 18px; border: 1px solid #e2e8f0; overflow: hidden; }
.custom-table { width: 100%; border-collapse: collapse; }
.custom-table th { padding: 14px 20px; text-align: left; font-size: 12px; font-weight: 700; color: var(--text-muted); border-bottom: 2px solid #f1f5f9; background: #f8fafc; text-transform: uppercase; }
.custom-table td { padding: 16px 20px; border-bottom: 1px solid #f1f5f9; font-size: 14px; vertical-align: middle; }
.custom-table tr:hover td { background: #f8fafc; }
</style>

<div class="qz-container">
    <div class="hero-banner">
        <div>
            <h1 class="hero-title">Ôn tập & Quiz ngắn</h1>
            <p class="hero-subtitle"><i class="fa fa-question-circle"></i> Kiểm tra kiến thức sau mỗi bài học để củng cố kỹ năng</p>
        </div>
        <div style="text-align:right">
            <div style="font-size:32px; font-weight:900; line-height:1">{{ count($quizzes) }}</div>
            <div style="font-size:12px; opacity:0.8; font-weight:600">QUIZ HIỆN CÓ</div>
        </div>
    </div>

    @if(session('error'))
        <div style="background:#fee2e2; color:#b91c1c; border-radius:12px; padding:12px 20px; margin-bottom:24px; font-size:14px; border:1px solid #fecaca">
            <i class="fa fa-exclamation-triangle"></i> {{ session('error') }}
        </div>
    @endif

    @if($quizzes->isNotEmpty())
        @php
            $totalQ = $quizzes->count();
            $attemptedQ = $quizzes->where('best_score', '!=', null)->count();
            $avgScore = $quizzes->where('best_score', '!=', null)->avg(function($q) {
                $p = ($q->best_score / ($q->total_score ?: 10)) * 100;

                return $p > 100 ? 100 : $p;
            });
        @endphp

        <div class="stat-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background:#e0e7ff; color:var(--primary)"><i class="fa fa-list-ul"></i></div>
                <div class="stat-info">
                    <span class="stat-val">{{ $totalQ }}</span>
                    <span class="stat-label">Tổng Quiz</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#fef3c7; color:#d97706"><i class="fa fa-pencil"></i></div>
                <div class="stat-info">
                    <span class="stat-val">{{ $attemptedQ }}</span>
                    <span class="stat-label">Đã hoàn thành</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#dcfce7; color:#059669"><i class="fa fa-check-circle"></i></div>
                <div class="stat-info">
                    <span class="stat-val">{{ $avgScore !== null ? round($avgScore) : '—' }}%</span>
                    <span class="stat-label">Tỷ lệ chính xác</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#ede9fe; color:#7c3aed"><i class="fa fa-star"></i></div>
                <div class="stat-info">
                    <span class="stat-val">{{ $attemptedQ }} / {{ $totalQ }}</span>
                    <span class="stat-label">Tiến độ</span>
                </div>
            </div>
        </div>
    @endif

    <div class="section-head">
        <h3 class="section-title"><span class="dot"></span> Danh mục Quiz</h3>
        <div class="view-toggle">
            <button class="view-btn active" onclick="qzToggle('card',this)"><i class="fa fa-th-large"></i> Lưới</button>
            <button class="view-btn" onclick="qzToggle('table',this)"><i class="fa fa-list"></i> Bảng</button>
        </div>
    </div>

    @if($quizzes->isEmpty())
        <div style="background:#fff; border-radius:20px; padding:80px; text-align:center; border:1px solid #e2e8f0">
            <div style="width:80px; height:80px; background:#f8fafc; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; margin-bottom:20px">
                <i class="fa fa-folder-open-o" style="font-size:32px; color:#cbd5e1"></i>
            </div>
            <h4 style="color:#1e293b; font-weight:700">Chưa có bài Quiz nào</h4>
            <p style="color:#64748b; font-size:14px">Thử chọn lớp học khác hoặc quay lại sau nhé.</p>
        </div>
    @else
        <div id="qzCard">
            @foreach($grouped as $khoaHocName => $items)
                <div class="class-group">
                    <div class="group-header">
                        <i class="fa fa-graduation-cap"></i> {{ $khoaHocName ?: 'Khác' }}
                        <span style="font-size:11px; padding:2px 8px; background:rgba(0,0,0,0.05); border-radius:6px; margin-left:8px">{{ count($items) }} bài</span>
                    </div>
                    <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(320px, 1fr)); gap:20px">
                        @foreach($items as $q)
                            <div class="qz-card">
                                <h4 class="qz-card-title">{{ $q->title }}</h4>
                                <div class="qz-card-meta">
                                    <div class="qz-card-item"><i class="fa fa-book"></i> <strong>Lớp:</strong> {{ $q->ten_lop }}</div>
                                    <div style="display:flex; justify-content:space-between; margin-top:4px">
                                        <div class="qz-card-item"><i class="fa fa-list-check"></i> {{ $q->so_cau ?? '?' }} câu</div>
                                        <div class="qz-card-item"><i class="fa fa-clock"></i> {{ $q->duration_minutes }} phút</div>
                                    </div>
                                    <div class="qz-card-item"><i class="fa fa-rotate-right"></i> {{ $q->my_attempts ?? 0 }}/{{ $q->max_attempts }} lần làm bài</div>
                                    <div class="qz-card-item"><i class="fa fa-bullseye"></i> Cần đạt: ≥{{ $q->pass_score }}%</div>

                                    @if($q->start_time)
                                        <div class="qz-card-item"><i class="fa fa-calendar-check-o" style="color:var(--success)"></i> <strong>Mở:</strong> {{ date('H:i d/m/Y', strtotime($q->start_time)) }}</div>
                                    @endif

                                    @if($q->end_time)
                                        <div class="qz-card-item"><i class="fa fa-calendar-times-o" style="color:var(--danger)"></i> <strong>Đóng:</strong> {{ date('H:i d/m/Y', strtotime($q->end_time)) }}</div>
                                    @endif
                                </div>
                                <div style="border-top:1px solid #f1f5f9; padding-top:16px; display:flex; justify-content:space-between; align-items:center">
                                    @php
                                        $totalScore = $q->total_score ?: 10;
                                        $percent = $q->best_score !== null ? (($q->best_score / $totalScore) * 100) : 0;
                                        if ($percent > 100) $percent = 100;
                                        $passed = $percent >= $q->pass_score;
                                    @endphp

                                    @if($q->best_score !== null && (int)$q->publish_grade === 1)
                                        <span class="status-badge {{ $passed ? 'status-pass' : 'status-fail' }}">
                                            <i class="fa {{ $passed ? 'fa-check' : 'fa-times' }}"></i> {{ round($percent) }}% ({{ number_format($q->best_score, 1) }}đ)
                                        </span>
                                    @elseif($q->best_score !== null && (int)$q->publish_grade === 0)
                                        <span class="status-badge status-new" style="background:#fef3c7;color:#92400e"><i class="fa fa-clock"></i> Chờ công bố</span>
                                    @else
                                        <span class="status-badge status-new">🆕 Chưa làm</span>
                                    @endif

                                    @if(($q->my_attempts ?? 0) < $q->max_attempts)
                                        <a href="{{ $hvBase }}/quiz/{{ $q->id }}" class="btn-start" style="width: auto; margin-top:0">
                                            {{ $q->best_score !== null ? 'Làm lại' : 'Bắt đầu' }}
                                        </a>
                                    @else
                                        <span class="btn-start btn-disabled" style="width: auto; margin-top:0">Hết lượt</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <div id="qzTable" style="display:none">
            <div class="table-wrap">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Tên Quiz</th>
                            <th>Lớp học</th>
                            <th style="text-align:center">Thông tin</th>
                            <th style="text-align:center">Lượt</th>
                            <th style="text-align:center">Điểm cao nhất</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($quizzes as $q)
                            @php
                                $totalScore = $q->total_score ?: 10;
                                $percent = $q->best_score !== null ? (($q->best_score / $totalScore) * 100) : 0;
                                if ($percent > 100) $percent = 100;
                            @endphp

                            <tr>
                                <td><div style="font-weight:700; color:var(--text-main)">{{ $q->title }}</div></td>
                                <td>{{ $q->ten_lop }}</td>
                                <td style="text-align:center; color:var(--text-muted); font-size:13px">
                                    {{ $q->so_cau }} câu · {{ $q->duration_minutes }}p
                                </td>
                                <td style="text-align:center">
                                    <span style="font-weight:600">{{ $q->my_attempts ?? 0 }}</span>/{{ $q->max_attempts }}
                                </td>
                                <td style="text-align:center">
                                    @if($q->best_score !== null)

                                        @if((int)$q->publish_grade === 1)
                                            <span class="status-badge {{ $percent >= $q->pass_score ? 'status-pass' : 'status-fail' }}">
                                                {{ number_format($q->best_score, 1) }} ({{ round($percent) }}%)
                                            </span>
                                        @else
                                            <span style="font-size:11px;color:#92400e;background:#fef3c7;padding:4px 8px;border-radius:6px;font-weight:600">Chờ công bố</span>
                                        @endif

                                    @else
                                        <span style="color:#cbd5e1">—</span>
                                    @endif

                                </td>
                                <td style="text-align:right">
                                    @if(($q->my_attempts ?? 0) < $q->max_attempts)
                                        <a href="{{ $hvBase }}/quiz/{{ $q->id }}" class="btn-start" style="padding: 6px 16px; font-size:12px; display:inline-flex; width:auto; margin-top:0">
                                            Làm bài
                                        </a>
                                    @else
                                        <span class="btn-start btn-disabled" style="padding: 6px 16px; font-size:12px; display:inline-flex; width:auto; margin-top:0">Hết lượt</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

<script>
function qzToggle(mode, el) {
    document.querySelectorAll('.view-btn').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('qzCard').style.display = mode === 'card' ? '' : 'none';
    document.getElementById('qzTable').style.display = mode === 'table' ? '' : 'none';
}
</script>
@endsection
