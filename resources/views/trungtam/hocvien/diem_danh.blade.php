@extends('trungtam.center_sv_master')

@section('title', 'Điểm danh của tôi')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

    :root {
        --dd-present: #10b981;
        --dd-absent: #ef4444;
        --dd-late: #f59e0b;
        --dd-excused: #64748b;
        
        --dd-slate-50: #f8fafc;
        --dd-slate-100: #f1f5f9;
        --dd-slate-200: #e2e8f0;
        --dd-slate-500: #64748b;
        --dd-slate-700: #475569;
        --dd-slate-800: #1e293b;
        
        --dd-radius-lg: 16px;
        --dd-radius-md: 12px;
        --dd-radius-sm: 8px;
        --dd-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
        --dd-shadow-md: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -4px rgba(0, 0, 0, 0.05);
    }

    .dd-container {
        font-family: 'Inter', system-ui, sans-serif;
        -webkit-font-smoothing: antialiased;
    }

    /* ── Page Header ── */
    .dd-page-header {
        background: linear-gradient(135deg, #1e1b4b 0%, #111827 100%);
        border-radius: var(--dd-radius-lg);
        padding: 32px;
        margin-bottom: 28px;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: var(--dd-shadow-md);
        border: 1px solid rgba(255, 255, 255, 0.08);
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }

    .dd-page-header::after {
        content: '';
        position: absolute;
        right: -40px; 
        top: -40px;
        width: 180px; 
        height: 180px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(99, 102, 241, 0.15) 0%, rgba(99, 102, 241, 0) 70%);
        pointer-events: none;
    }

    .dd-page-header .icon-wrap {
        width: 60px; 
        height: 60px;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 14px;
        display: flex; 
        align-items: center; 
        justify-content: center;
        font-size: 28px;
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.12);
        z-index: 1;
    }

    .dd-page-header h1 { 
        font-size: 22px; 
        font-weight: 800; 
        color: #ffffff; 
        margin: 0; 
        letter-spacing: -0.5px;
    }
    
    .dd-page-header p { 
        color: #cbd5e1; 
        margin: 6px 0 0; 
        font-size: 13px; 
        font-weight: 500;
    }

    /* ── Class Card ── */
    .lop-card {
        background: #ffffff;
        border: 1px solid var(--dd-slate-200);
        border-radius: var(--dd-radius-lg);
        margin-bottom: 32px;
        overflow: hidden;
        box-shadow: var(--dd-shadow);
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .lop-card:hover {
        border-color: rgba(99, 102, 241, 0.3);
        box-shadow: 0 10px 25px rgba(99, 102, 241, 0.06);
    }

    .lop-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 20px 24px;
        border-bottom: 1px solid var(--dd-slate-100);
        background: var(--dd-slate-50);
        gap: 12px;
        flex-wrap: wrap;
    }

    .lop-card-header .lop-title {
        font-size: 16px;
        font-weight: 800;
        color: var(--dd-slate-800);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .chip-type {
        font-size: 10px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 99px;
        letter-spacing: 0.3px;
    }
    
    .chip-11 { 
        background: rgba(16, 185, 129, 0.12); 
        color: #10b981; 
        border: 1px solid rgba(16, 185, 129, 0.2); 
    }
    
    .chip-group { 
        background: rgba(79, 70, 229, 0.1); 
        color: #4f46e5; 
        border: 1px solid rgba(79, 70, 229, 0.15); 
    }
    
    .lop-gv { 
        font-size: 12px; 
        color: var(--dd-slate-700); 
        margin-top: 4px;
        font-weight: 500;
    }

    /* ── Stats Strip ── */
    .stats-strip {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        border-bottom: 1px solid var(--dd-slate-100);
    }

    @media (max-width: 640px) {
        .stats-strip {
            grid-template-columns: repeat(3, 1fr);
        }
        .stat-item:nth-child(4), .stat-item:nth-child(5), .stat-item:nth-child(6) {
            border-top: 1px solid var(--dd-slate-100);
        }

        .stat-item:nth-child(3) {
            border-right: none;
        }
    }

    .stat-item {
        text-align: center;
        padding: 16px 8px;
        border-right: 1px solid var(--dd-slate-100);
        position: relative;
    }

    .stat-item:last-child { 
        border-right: none; 
    }

    .stat-num {
        display: block;
        font-size: 22px;
        font-weight: 800;
        line-height: 1;
    }

    .stat-lab { 
        font-size: 10px; 
        color: var(--dd-slate-700); 
        margin-top: 6px; 
        display: block; 
        text-transform: uppercase; 
        letter-spacing: 0.5px; 
        font-weight: 700;
    }

    .stat-item.total .stat-num { color: var(--dd-slate-800); }
    .stat-item.present .stat-num { color: var(--dd-present); }
    .stat-item.absent .stat-num { color: var(--dd-absent); }
    .stat-item.late .stat-num { color: var(--dd-late); }
    .stat-item.excused .stat-num { color: var(--dd-excused); }
    .stat-item.unmarked .stat-num { color: var(--dd-slate-500); }

    /* ── Attendance Progress Bar ── */
    .att-bar-wrap { 
        padding: 20px 24px; 
    }

    .att-bar-label { 
        font-size: 12px; 
        color: var(--dd-slate-700); 
        margin-bottom: 8px; 
        display: flex; 
        justify-content: space-between; 
        font-weight: 600;
    }

    .att-bar { 
        height: 8px; 
        background: var(--dd-slate-100); 
        border-radius: 99px; 
        overflow: hidden; 
        border: 1px solid var(--dd-slate-200);
    }

    .att-bar-fill { 
        height: 100%; 
        border-radius: 99px; 
        transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1); 
    }

    .att-good { background: linear-gradient(90deg, #10b981, #34d399); }
    .att-warn { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
    .att-bad { background: linear-gradient(90deg, #ef4444, #f87171); }

    /* ── Timeline Table ── */
    .dd-table-wrap { 
        padding: 0 24px 24px; 
        overflow-x: auto; 
    }

    .dd-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .dd-table thead th {
        padding: 14px 16px;
        text-align: left;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1.5px solid var(--dd-slate-200);
        white-space: nowrap;
        background: var(--dd-slate-50);
    }

    .dd-table tbody tr { 
        border-bottom: 1px solid var(--dd-slate-100); 
        transition: background 0.15s; 
    }

    .dd-table tbody tr:hover { 
        background: #f8fafc; 
    }

    .dd-table td { 
        padding: 14px 16px; 
        color: var(--dd-slate-800); 
        vertical-align: middle; 
    }

    /* Status badge */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 12px;
        border-radius: 99px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        border: 1px solid transparent;
    }

    .status-present { 
        background: #ecfdf5;  
        color: #047857; 
        border-color: rgba(16, 185, 129, 0.2); 
    }

    .status-absent { 
        background: #fee2e2;  
        color: #b91c1c;  
        border-color: rgba(239, 68, 68, 0.2); 
    }

    .status-late { 
        background: #fffbeb; 
        color: #b45309;    
        border-color: rgba(245, 158, 11, 0.2); 
    }

    .status-excused { 
        background: #f1f5f9;
        color: #475569;        
        border-color: var(--dd-slate-200); 
    }

    .status-unknown { 
        background: var(--dd-slate-50);
        color: #64748b;        
        border-color: var(--dd-slate-200); 
    }

    .note-pill {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background: #fffbeb;
        border: 1px solid rgba(245, 158, 11, 0.25);
        color: #b45309;
        border-radius: 6px;
        padding: 3px 8px;
        font-size: 11px;
        font-weight: 600;
    }

    .content-text { 
        color: var(--dd-slate-700); 
        font-size: 13px; 
        line-height: 1.5; 
        font-weight: 500;
    }

    /* ── Empty State ── */
    .empty-state {
        text-align: center;
        padding: 64px 32px;
        color: #94a3b8;
        background: #ffffff;
        border-radius: var(--dd-radius-lg);
        border: 2px dashed var(--dd-slate-200);
        box-shadow: var(--dd-shadow);
    }

    .empty-state .es-icon { 
        font-size: 52px; 
        margin-bottom: 16px; 
        color: #cbd5e1; 
    }

    .empty-state h3 { 
        font-size: 16px; 
        color: var(--dd-slate-800); 
        margin-bottom: 8px; 
        font-weight: 800;
    }

    .empty-state p { 
        font-size: 13px; 
        color: var(--dd-slate-700);
        margin-bottom: 20px;
    }

    .empty-state a { 
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 24px;
        background: linear-gradient(135deg, #4f46e5, #6366f1);
        color: #fff !important;
        border-radius: 10px;
        font-weight: 700;
        font-size: 13px;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }
</style>
@endsection

@section('content')
<div class="dd-container">
    {{-- ── Header ── --}}
    <div class="dd-page-header">
        <div class="icon-wrap">📋</div>
        <div>
            <h1>Điểm danh của tôi</h1>
            <p>Theo dõi lịch sử tham dự buổi học trực tiếp và tóm tắt nội dung từng buổi học</p>
        </div>
    </div>

    {{-- ── Empty State / No classes ── --}}
    @if($classData->isEmpty())
        <div class="empty-state">
            <div class="es-icon">🎓</div>
            <h3>Chưa có dữ liệu lớp học</h3>
            <p>Bạn hiện tại chưa được ghi danh vào lớp học trực tiếp nào thuộc trung tâm.</p>
            <a href="{{ config('app.is_center') ? '/' : '/center' }}">
                <i class="fa fa-search"></i> Khám phá khóa học ngay
            </a>
        </div>
    @else

        {{-- ── Class Cards list ── --}}
        @foreach($classData as $item)
            <div class="lop-card">
                {{-- Header --}}
                <div class="lop-card-header">
                    <div>
                        <div class="lop-title">
                            {{ $item->lop->ten_lop ?: $item->lop->ma_lop }}
                            @if($item->la_lop_mot_mot)
                                <span class="chip-type chip-11">👤 Lớp 1:1</span>
                            @else
                                <span class="chip-type chip-group">👥 Lớp nhóm</span>
                            @endif
                        </div>
                        @if($item->ten_giang_vien_hien_thi)
                            <div class="lop-gv">👨‍🏫 Giảng viên: {{ $item->ten_giang_vien_hien_thi }}</div>
                        @endif
                    </div>
                </div>

                {{-- Stats strip --}}
                <div class="stats-strip">
                    <div class="stat-item total">
                        <span class="stat-num">{{ $item->tong }}</span>
                        <span class="stat-lab">Tổng buổi</span>
                    </div>
                    <div class="stat-item present">
                        <span class="stat-num">{{ $item->so_co_mat }}</span>
                        <span class="stat-lab">Có mặt</span>
                    </div>
                    <div class="stat-item absent">
                        <span class="stat-num">{{ $item->so_vang }}</span>
                        <span class="stat-lab">Vắng mặt</span>
                    </div>
                    <div class="stat-item late">
                        <span class="stat-num">{{ $item->so_tre }}</span>
                        <span class="stat-lab">Đi trễ</span>
                    </div>
                    <div class="stat-item excused">
                        <span class="stat-num">{{ $item->so_phep }}</span>
                        <span class="stat-lab">Có phép</span>
                    </div>
                    <div class="stat-item unmarked">
                        <span class="stat-num">{{ $item->so_chua_ghi_nhan }}</span>
                        <span class="stat-lab">Chưa ghi nhận</span>
                    </div>
                </div>

                {{-- Progress Rate Bar --}}
                <div class="att-bar-wrap">
                    <div class="att-bar-label">
                        <span>Tỷ lệ tham gia lớp học</span>
                        <span style="color:{{ $item->ty_le_mau }}">{{ $item->ty_le_hien_thi }}</span>
                    </div>
                    <div class="att-bar">
                        <div class="att-bar-fill {{ $item->ty_le_class }}" style="width:{{ $item->ty_le_tham_gia ?? 0 }}%"></div>
                    </div>
                </div>

                {{-- Timeline Table --}}
                <div class="dd-table-wrap">
                    @if($item->sessions->isEmpty())
                        <p style="text-align:center;color:var(--dd-slate-700);padding:24px 0;font-weight:500">Chưa có dữ liệu điểm danh nào được ghi nhận cho lớp này.</p>
                    @else
                        <table class="dd-table">
                            <thead>
                                <tr>
                                    <th style="width:140px">Ngày học</th>
                                    <th style="width:180px">Trạng thái điểm danh</th>
                                    <th>Nội dung buổi học</th>
                                    <th>Ghi chú phản hồi</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($item->sessions as $s)
                                <tr>
                                    <td style="white-space:nowrap;color:var(--dd-slate-700);font-weight:600">
                                        <i class="fa fa-calendar" style="color:#94a3b8;margin-right:4px"></i>
                                        {{ $s->ngay_hien_thi }}
                                    </td>
                                    <td>
                                        <span class="status-badge {{ $s->status_badge_class }}">
                                            <i class="fa {{ $s->status_icon }}"></i> {{ $s->status_label }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($s->noi_dung)
                                            <div class="content-text">{{ $s->noi_dung }}</div>
                                        @else
                                            <span style="color:#cbd5e1">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($s->ghi_chu_hv)
                                            <span class="note-pill">
                                                <i class="fa fa-comment-o"></i> {{ $s->ghi_chu_hv }}
                                            </span>
                                        @else
                                            <span style="color:#cbd5e1">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>{{-- end .lop-card --}}
        @endforeach
        
    @endif
</div>
@endsection
