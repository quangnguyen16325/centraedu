@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')

@section('content')
<style>
:root {
    --db-primary: #1e3a5f;
    --db-accent: #3b82f6;
    --db-success: #059669;
    --db-warning: #d97706;
    --db-danger: #dc2626;
    --db-purple: #7c3aed;
    --db-cyan: #0891b2;
    --db-pink: #db2777;
    --db-surface: #ffffff;
    --db-bg: #f1f5f9;
    --db-border: #e2e8f0;
    --db-text: #0f172a;
    --db-muted: #64748b;
    --db-subtle: #94a3b8;
}
.db-wrap { padding: 0; }

/* Header */
.db-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #1e40af 100%);
    border-radius: 16px; padding: 28px 32px; margin-bottom: 24px;
    position: relative; overflow: hidden;
}
.db-hero::before {
    content: ''; position: absolute; top: -50%; right: -10%; width: 300px; height: 300px;
    background: radial-gradient(circle, rgba(59,130,246,0.15) 0%, transparent 70%);
    border-radius: 50%;
}
.db-hero::after {
    content: ''; position: absolute; bottom: -40%; left: 30%; width: 200px; height: 200px;
    background: radial-gradient(circle, rgba(124,58,237,0.1) 0%, transparent 70%);
    border-radius: 50%;
}
.db-hero-content { position: relative; z-index: 1; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; }
.db-hero h1 { color: #fff; margin: 0; font-size: 22px; font-weight: 700; letter-spacing: -0.3px; }
.db-hero .sub { color: rgba(255,255,255,0.6); font-size: 13px; margin-top: 4px; }
.db-hero .badge-term {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(59,130,246,0.2); border: 1px solid rgba(59,130,246,0.3);
    color: #93c5fd; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 500;
}
.db-hero-actions { display: flex; gap: 8px; }
.db-hero-actions .btn-h {
    background: rgba(255,255,255,0.1); color: #fff; border: 1px solid rgba(255,255,255,0.15);
    padding: 7px 14px; border-radius: 8px; font-size: 12px; text-decoration: none;
    transition: all 0.15s; display: inline-flex; align-items: center; gap: 5px;
}
.db-hero-actions .btn-h:hover { background: rgba(255,255,255,0.18); color: #fff; text-decoration: none; }

/* KPI Row */
.kpi-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; margin-bottom: 24px; }
.kpi-card {
    background: var(--db-surface); border-radius: 12px; padding: 20px;
    border: 1px solid var(--db-border); position: relative; overflow: hidden;
    transition: box-shadow 0.2s, transform 0.2s;
}
.kpi-card:hover { box-shadow: 0 4px 20px rgba(0,0,0,0.06); transform: translateY(-2px); }
.kpi-card .kpi-icon {
    width: 40px; height: 40px; border-radius: 10px; display: flex;
    align-items: center; justify-content: center; font-size: 16px; margin-bottom: 12px;
}
.kpi-card .kpi-label { font-size: 11px; text-transform: uppercase; letter-spacing: 0.8px; color: var(--db-subtle); margin-bottom: 4px; }
.kpi-card .kpi-val { font-size: 28px; font-weight: 800; line-height: 1.1; margin-bottom: 2px; }
.kpi-card .kpi-sub { font-size: 12px; color: var(--db-muted); }
.kpi-card .kpi-stripe { position: absolute; top: 0; left: 0; right: 0; height: 3px; }

/* Section */
.db-section { margin-bottom: 24px; }
.db-section-head {
    display: flex; align-items: center; gap: 10px; margin-bottom: 14px;
    padding-bottom: 10px; border-bottom: 1px solid var(--db-border);
}
.db-section-head .sec-icon {
    width: 32px; height: 32px; border-radius: 8px; display: flex;
    align-items: center; justify-content: center; color: #fff; font-size: 13px;
}
.db-section-head h3 { margin: 0; font-size: 15px; font-weight: 600; color: var(--db-text); }
.db-section-head .sec-badge {
    margin-left: auto; font-size: 11px; color: var(--db-subtle);
    background: #f1f5f9; padding: 3px 10px; border-radius: 12px;
}

/* Two-column layout */
.db-columns { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 24px; }
@media (max-width: 992px) { .db-columns { grid-template-columns: 1fr; } }

/* Stat mini cards inside sections */
.stat-mini-row { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 10px; margin-bottom: 14px; }
.stat-mini {
    background: #f8fafc; border: 1px solid var(--db-border); border-radius: 8px;
    padding: 12px 14px; text-align: center;
}
.stat-mini .sm-val { font-size: 20px; font-weight: 700; }
.stat-mini .sm-label { font-size: 11px; color: var(--db-muted); margin-top: 2px; }

/* Quick link grid */
.ql-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(190px, 1fr)); gap: 8px; }
.ql-item {
    background: var(--db-surface); border: 1px solid var(--db-border); border-radius: 8px;
    padding: 10px 14px; font-size: 13px; color: #334155;
    display: flex; align-items: center; gap: 10px; text-decoration: none; transition: all 0.15s;
}
.ql-item:hover { background: #f1f5f9; border-color: #cbd5e1; text-decoration: none; color: #0f172a; transform: translateX(2px); }
.ql-item i { font-size: 13px; width: 28px; height: 28px; border-radius: 6px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.ql-item .ql-badge { margin-left: auto; font-size: 11px; padding: 2px 8px; border-radius: 10px; font-weight: 600; }

/* Alert card */
.alert-card {
    background: var(--db-surface); border: 1px solid var(--db-border); border-radius: 10px;
    padding: 16px; margin-bottom: 10px;
}
.alert-card .ac-head { display: flex; align-items: center; gap: 8px; margin-bottom: 8px; }
.alert-card .ac-icon { width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 14px; }
.alert-card .ac-title { font-size: 13px; font-weight: 600; color: var(--db-text); }
.alert-card .ac-val { font-size: 24px; font-weight: 800; }
.alert-card .ac-link { font-size: 12px; color: var(--db-accent); text-decoration: none; }
.alert-card .ac-link:hover { text-decoration: underline; }

/* Color utils */
.bg-a { background: rgba(59,130,246,0.1); color: var(--db-accent); }
.bg-s { background: rgba(5,150,105,0.1); color: var(--db-success); }
.bg-w { background: rgba(217,119,6,0.1); color: var(--db-warning); }
.bg-d { background: rgba(220,38,38,0.1); color: var(--db-danger); }
.bg-p { background: rgba(124,58,237,0.1); color: var(--db-purple); }
.bg-c { background: rgba(8,145,178,0.1); color: var(--db-cyan); }
.bg-pk { background: rgba(219,39,119,0.1); color: var(--db-pink); }
.bg-sl { background: rgba(71,85,105,0.1); color: #475569; }
.c-a { color: var(--db-accent); } .c-s { color: var(--db-success); }
.c-w { color: var(--db-warning); } .c-d { color: var(--db-danger); }
.c-p { color: var(--db-purple); } .c-c { color: var(--db-cyan); }
</style>

@php
    use App\Helpers\CacheHelper;
    use Illuminate\Support\Facades\DB;

    // Current term
    $currentTerm = CacheHelper::get('config/namhh.json');
    $termLabel = isset($currentTerm) ? "HK{$currentTerm->hocky} ({$currentTerm->nambatdau}-{$currentTerm->namketthuc})" : '—';
    $termId = $currentTerm->id ?? null;
    $termHK = $currentTerm->hocky ?? null;

    // ===== CORE METRICS =====
    $totalSV = DB::table('table_sinhvien')->count();
    $totalGV = DB::table('table_giangvien')->count();
    $totalLHP = $termId ? DB::table('table_lophocphan')->where('namhoc', $termId)->where('hocky', $termHK)->count() : 0;
    $totalLSH = DB::table('table_lopsh')->count();
    $totalDKTC = $termId ? DB::table('table_svlophocphan')->where('namhoc', $termId)->where('hocky', $termHK)->count() : 0;

    // ===== PHÒNG ĐÀO TẠO =====
    $lhpCoLT = $termId ? DB::table('table_lophocphan')->where('namhoc', $termId)->where('hocky', $termHK)->whereNull('lhp_id')->count() : 0;
    $lhpCoTH = $totalLHP - $lhpCoLT;

    // ===== PHÒNG KHTC =====
    $noHP = $termId ? DB::table('table_hocphi')->where('namhoc', $termId)->where('hocky', $termHK)->where('trangthai', 0)->count() : 0;
    $daNopHP = $termId ? DB::table('table_hocphi')->where('namhoc', $termId)->where('hocky', $termHK)->where('trangthai', 1)->count() : 0;

    // ===== CSVC / THANH TRA =====
    $baonghiPending = 0;
    try {
        $baonghiPending = DB::table('table_baonghi')->whereNull('daotao_nhandon')->count();
    } catch (\Exception $e) {}
    $today = date('Y-m-d');
    $svVangHomNay = 0;
    try {
        $svVangHomNay = DB::table('table_diemdanh')->whereDate('ngaynghi', $today)->where('trangthai', 0)->count();
    } catch (\Exception $e) {}

    // ===== KHẢO THÍ =====
    $lhpChuaNhapDiem = 0;
    try {
        $lhpChuaNhapDiem = $termId ? DB::table('table_lophocphan')
            ->where('namhoc', $termId)->where('hocky', $termHK)->whereNull('lhp_id')
            ->where('khaothi_trangthai', 0)->count() : 0;
    } catch (\Exception $e) {}

    // ===== CTSV =====
    $hocvuCount = 0;
    try {
        $hocvuCount = DB::table('table_hocvu_ketqua')->count();
    } catch (\Exception $e) {}

@endphp

<div class="db-wrap">
    {{-- ===== HERO HEADER ===== --}}
    <div class="db-hero">
        <div class="db-hero-content">
            <div>
                <h1><i class="fa fa-chart-line"></i>&nbsp; Bảng điều hành Quản lý Đào tạo</h1>
                <div class="sub" style="margin-top:6px">
                    <span class="badge-term"><i class="fa fa-calendar"></i> {{ $termLabel }}</span>
                    &nbsp;·&nbsp; Cập nhật {{ date('H:i d/m/Y') }}
                </div>
            </div>
            <div class="db-hero-actions">
                <a href="/admincp/cache" class="btn-h"><i class="fa fa-refresh"></i> Cache</a>
                <a href="{{ route('ad.getDSLopHP') }}" class="btn-h"><i class="fa fa-cubes"></i> DS Lớp HP</a>
                <a href="{{ route('ad.quymo') }}" class="btn-h"><i class="fa fa-chart-pie"></i> Quy mô</a>
            </div>
        </div>
    </div>

    {{-- ===== KPI CARDS ===== --}}
    <div class="kpi-row">
        <div class="kpi-card">
            <div class="kpi-stripe" style="background: var(--db-accent);"></div>
            <div class="kpi-icon bg-a"><i class="fa fa-graduation-cap"></i></div>
            <div class="kpi-label">Tổng Sinh viên</div>
            <div class="kpi-val c-a">{{ number_format($totalSV) }}</div>
            <div class="kpi-sub">Toàn trường</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-stripe" style="background: var(--db-success);"></div>
            <div class="kpi-icon bg-s"><i class="fa fa-chalkboard-user"></i></div>
            <div class="kpi-label">Giảng viên</div>
            <div class="kpi-val c-s">{{ number_format($totalGV) }}</div>
            <div class="kpi-sub">Toàn trường</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-stripe" style="background: var(--db-purple);"></div>
            <div class="kpi-icon bg-p"><i class="fa fa-cubes"></i></div>
            <div class="kpi-label">Lớp học phần</div>
            <div class="kpi-val c-p">{{ number_format($totalLHP) }}</div>
            <div class="kpi-sub">{{ $lhpCoLT }} LT · {{ $lhpCoTH }} TH</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-stripe" style="background: var(--db-cyan);"></div>
            <div class="kpi-icon bg-c"><i class="fa fa-list-check"></i></div>
            <div class="kpi-label">Lượt ĐKTC</div>
            <div class="kpi-val c-c">{{ number_format($totalDKTC) }}</div>
            <div class="kpi-sub">Học kỳ hiện tại</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-stripe" style="background: var(--db-warning);"></div>
            <div class="kpi-icon bg-w"><i class="fa fa-users"></i></div>
            <div class="kpi-label">Lớp sinh hoạt</div>
            <div class="kpi-val c-w">{{ number_format($totalLSH) }}</div>
            <div class="kpi-sub">Tổng cộng</div>
        </div>
    </div>

    {{-- ===== TWO-COLUMN: ALERTS + QUICK STATS ===== --}}
    <div class="db-columns">
        {{-- Left: Alert cards --}}
        <div>
            <div class="db-section-head">
                <div class="sec-icon" style="background: var(--db-danger);"><i class="fa fa-bell"></i></div>
                <h3>Chỉ số cần lưu ý</h3>
                <span class="sec-badge">Hôm nay · {{ date('d/m') }}</span>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px;">
                <div class="alert-card" style="border-left: 3px solid var(--db-danger);">
                    <div class="ac-head">
                        <div class="ac-icon bg-d"><i class="fa fa-money-bill"></i></div>
                        <div class="ac-title">Nợ học phí</div>
                    </div>
                    <div class="ac-val c-d">{{ number_format($noHP) }}</div>
                    <a href="{{ route('ad.thongkeNoHP') }}" class="ac-link">Xem thống kê →</a>
                </div>
                <div class="alert-card" style="border-left: 3px solid var(--db-warning);">
                    <div class="ac-head">
                        <div class="ac-icon bg-w"><i class="fa fa-calendar-xmark"></i></div>
                        <div class="ac-title">Báo nghỉ chờ duyệt</div>
                    </div>
                    <div class="ac-val c-w">{{ $baonghiPending }}</div>
                    <a href="{{ route('ad.getDSBN') }}" class="ac-link">Duyệt ngay →</a>
                </div>
                <div class="alert-card" style="border-left: 3px solid var(--db-cyan);">
                    <div class="ac-head">
                        <div class="ac-icon bg-c"><i class="fa fa-user-xmark"></i></div>
                        <div class="ac-title">SV vắng hôm nay</div>
                    </div>
                    <div class="ac-val c-c">{{ $svVangHomNay }}</div>
                    <a href="{{ route('ad.getDSSVVangHomNay') }}" class="ac-link">Xem chi tiết →</a>
                </div>
                <div class="alert-card" style="border-left: 3px solid var(--db-purple);">
                    <div class="ac-head">
                        <div class="ac-icon bg-p"><i class="fa fa-gavel"></i></div>
                        <div class="ac-title">SV xét học vụ</div>
                    </div>
                    <div class="ac-val c-p">{{ number_format($hocvuCount) }}</div>
                    <a href="{{ route('ad.getlopSH') }}" class="ac-link">Xem chi tiết →</a>
                </div>
            </div>
        </div>

        {{-- Right: Term summary --}}
        <div>
            <div class="db-section-head">
                <div class="sec-icon" style="background: var(--db-accent);"><i class="fa fa-info-circle"></i></div>
                <h3>Thống kê nhanh</h3>
            </div>
            <div style="background:#f8fafc;border:1px solid var(--db-border);border-radius:10px;padding:16px;">
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #e2e8f0;">
                    <span style="color:var(--db-muted);font-size:13px">Tỉ lệ SV/GV</span>
                    <strong style="font-size:14px">{{ $totalGV > 0 ? round($totalSV / $totalGV, 1) : '—' }} : 1</strong>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #e2e8f0;">
                    <span style="color:var(--db-muted);font-size:13px">Trung bình SV/LHP</span>
                    <strong style="font-size:14px">{{ $lhpCoLT > 0 ? round($totalDKTC / $lhpCoLT, 1) : '—' }}</strong>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #e2e8f0;">
                    <span style="color:var(--db-muted);font-size:13px">LHP Lý thuyết</span>
                    <strong style="font-size:14px;color:var(--db-accent)">{{ number_format($lhpCoLT) }}</strong>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #e2e8f0;">
                    <span style="color:var(--db-muted);font-size:13px">LHP Thực hành</span>
                    <strong style="font-size:14px;color:var(--db-purple)">{{ number_format($lhpCoTH) }}</strong>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 0;">
                    <span style="color:var(--db-muted);font-size:13px">Đã nộp HP</span>
                    <strong style="font-size:14px;color:var(--db-success)">{{ number_format($daNopHP) }}</strong>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== PHÒNG ĐÀO TẠO ===== --}}
    @if(session('emailadmin') == 'admin')
    <div class="db-section">
        <div class="db-section-head">
            <div class="sec-icon" style="background: var(--db-accent);"><i class="fa fa-university"></i></div>
            <h3>Phòng Đào tạo</h3>
            <span class="sec-badge">{{ $termLabel }}</span>
        </div>
        <div class="ql-grid">
            <a href="{{ route('ad.getDSLopHPDiemdanh') }}" class="ql-item"><i class="bg-a"><span class="fa fa-calendar-check"></span></i> Lịch học hôm nay</a>
            <a href="{{ route('ad.getTimNgayTrong') }}" class="ql-item"><i class="bg-a"><span class="fa fa-search"></span></i> Tìm TKB trống</a>
            <a href="{{ route('ad.getTKBToanKhoa') }}" class="ql-item"><i class="bg-a"><span class="fa fa-table"></span></i> TKB toàn khóa</a>
            <a href="{{ route('ad.getDSLopHP') }}" class="ql-item"><i class="bg-p"><span class="fa fa-cubes"></span></i> DS Lớp học phần  <span class="ql-badge bg-p" style="color:#7c3aed">{{ number_format($totalLHP) }}</span></a>
            <a href="{{ route('ad.getDotDKTC') }}" class="ql-item"><i class="bg-s"><span class="fa fa-pencil-square"></span></i> Cấu hình ĐKTC</a>
            <a href="{{ route('ad.getSVDaDangKy') }}" class="ql-item"><i class="bg-s"><span class="fa fa-check-square"></span></i> DS đã đăng ký KLHT</a>
            <a href="{{ route('ad.getDSLopHPDoAn') }}" class="ql-item"><i class="bg-w"><span class="fa fa-file-text"></span></i> DS Đồ án</a>
            <a href="{{ route('ad.getDSLoptotnghiep') }}" class="ql-item"><i class="bg-w"><span class="fa fa-trophy"></span></i> Xét tốt nghiệp</a>
            <a href="{{ route('ad.getDSBN') }}" class="ql-item"><i class="bg-c"><span class="fa fa-clock"></span></i> Báo nghỉ - dạy bù <span class="ql-badge bg-w" style="color:#d97706">{{ $baonghiPending }}</span></a>
            <a href="{{ route('ad.quymo') }}" class="ql-item"><i class="bg-pk"><span class="fa fa-chart-pie"></span></i> Quy mô SV</a>
            <a href="{{ route('ad.thongKeGioGiang') }}" class="ql-item"><i class="bg-sl"><span class="fa fa-chart-bar"></span></i> Thống kê giờ giảng</a>
            <a href="{{ route('ad.getDSLopHPReport') }}" class="ql-item"><i class="bg-sl"><span class="fa fa-chart-line"></span></i> Phân bổ lớp / sỉ số</a>
        </div>
    </div>
    @endif

    {{-- ===== KHẢO THÍ ===== --}}
    @if(session('emailkhaothi') || session('emailadmin') == 'admin')
    <div class="db-section">
        <div class="db-section-head">
            <div class="sec-icon" style="background: var(--db-purple);"><i class="fa fa-pen-to-square"></i></div>
            <h3>Khảo thí & Đánh giá</h3>
        </div>
        <div class="ql-grid">
            <a href="{{ route('khaothi.getDSLopHP') }}" class="ql-item"><i class="bg-p"><span class="fa fa-keyboard"></span></i> Nhập điểm lớp HP</a>
            <a href="{{ route('khaothi.getDSLopDoan') }}" class="ql-item"><i class="bg-p"><span class="fa fa-keyboard"></span></i> Nhập điểm đồ án</a>
            <a href="{{ route('khaothi.timsinhvien') }}" class="ql-item"><i class="bg-p"><span class="fa fa-search"></span></i> Truy vết điểm SV</a>
            <a href="{{ route('khaothi.phodiem') }}" class="ql-item"><i class="bg-p"><span class="fa fa-chart-area"></span></i> Thống kê phổ điểm</a>
            <a href="{{ route('khaothi.gettinhtrangnhapdiem') }}" class="ql-item"><i class="bg-w"><span class="fa fa-tasks"></span></i> Quản lý nhập điểm</a>
            <a href="/khaothi/lichthi/danh-sach" class="ql-item"><i class="bg-a"><span class="fa fa-calendar"></span></i> Quản lý đợt thi</a>
            <a href="/khaothi/khoa-diem" class="ql-item"><i class="bg-sl"><span class="fa fa-lock"></span></i> Khóa, chuyển điểm</a>
        </div>
    </div>
    @endif

    {{-- ===== PHÒNG KHTC ===== --}}
    @if(session('emailtv') || session('emailadmin') == 'admin')
    <div class="db-section">
        <div class="db-section-head">
            <div class="sec-icon" style="background: var(--db-warning);"><i class="fa fa-credit-card"></i></div>
            <h3>Phòng Kế hoạch Tài chính</h3>
            <span class="sec-badge">Nợ: {{ number_format($noHP) }}</span>
        </div>
        <div class="ql-grid">
            <a href="{{ route('ad.getHPSV') }}" class="ql-item"><i class="bg-s"><span class="fa fa-money-bill"></span></i> Nộp học phí</a>
            <a href="{{ route('ad.getBienLai') }}" class="ql-item"><i class="bg-s"><span class="fa fa-receipt"></span></i> Tra cứu biên lai</a>
            <a href="{{ route('ad.getMienGiamHocPhi') }}" class="ql-item"><i class="bg-w"><span class="fa fa-tag"></span></i> Miễn giảm HP</a>
            <a href="{{ route('ad.getMienGiamGiaHan') }}" class="ql-item"><i class="bg-w"><span class="fa fa-clock"></span></i> Gia hạn HP</a>
            <a href="{{ route('ad.getHPThongKe') }}" class="ql-item"><i class="bg-a"><span class="fa fa-chart-bar"></span></i> Thống kê HP chung</a>
            <a href="{{ route('ad.thongkeNoHP') }}" class="ql-item"><i class="bg-d"><span class="fa fa-exclamation-triangle"></span></i> Thống kê nợ HP <span class="ql-badge bg-d" style="color:#dc2626">{{ number_format($noHP) }}</span></a>
            <a href="{{ route('ad.thongkeHPTrucTrac') }}" class="ql-item"><i class="bg-sl"><span class="fa fa-bug"></span></i> Rà soát HP & lớp HP</a>
        </div>
    </div>
    @endif

    {{-- ===== PHÒNG CTSV ===== --}}
    @if(session('emailctsv') || session('emailadmin') == 'admin')
    <div class="db-section">
        <div class="db-section-head">
            <div class="sec-icon" style="background: var(--db-success);"><i class="fa fa-people-group"></i></div>
            <h3>Phòng Công tác Sinh viên</h3>
        </div>
        <div class="ql-grid">
            <a href="/ctsv/quan-ly-sinh-vien/danhsach" class="ql-item"><i class="bg-s"><span class="fa fa-users"></span></i> Quản lý sinh viên <span class="ql-badge bg-s" style="color:#059669">{{ number_format($totalSV) }}</span></a>
            <a href="{{ route('gvcn.getGVCN') }}" class="ql-item"><i class="bg-a"><span class="fa fa-chalkboard-user"></span></i> Quản lý lớp SH <span class="ql-badge bg-a" style="color:#3b82f6">{{ $totalLSH }}</span></a>
            <a href="{{ route('ad.getDSLopHPDiemdanh') }}" class="ql-item"><i class="bg-p"><span class="fa fa-clipboard-check"></span></i> Quản lý điểm danh</a>
            <a href="{{ route('ad.getDSSVVangHomNay') }}" class="ql-item"><i class="bg-w"><span class="fa fa-user-xmark"></span></i> SV vắng hôm nay <span class="ql-badge bg-w" style="color:#d97706">{{ $svVangHomNay }}</span></a>
            <a href="{{ route('ad.getlopSH') }}" class="ql-item"><i class="bg-p"><span class="fa fa-gavel"></span></i> Xét học vụ</a>
            <a href="/chunhiem/diem-ren-luyen-tat-ca" class="ql-item"><i class="bg-c"><span class="fa fa-flag"></span></i> Điểm rèn luyện</a>
            <a href="{{ route('ad.hoplop.listhoplop.nullable') }}" class="ql-item"><i class="bg-a"><span class="fa fa-comments"></span></i> Biên bản họp lớp</a>
            <a href="{{ route('ctsv.getNoHP') }}" class="ql-item"><i class="bg-w"><span class="fa fa-money-bill"></span></i> Điểm danh SV nợ HP</a>
        </div>
    </div>
    @endif

    {{-- ===== CSVC & THANH TRA ===== --}}
    @if(session('emailcsvc') || session('emailthanhtra') || session('emailadmin') == 'admin')
    <div class="db-section">
        <div class="db-section-head">
            <div class="sec-icon" style="background: var(--db-cyan);"><i class="fa fa-building"></i></div>
            <h3>Cơ sở vật chất & Thanh tra</h3>
        </div>
        <div class="ql-grid">
            <a href="{{ route('ad.dsphonghoc') }}" class="ql-item"><i class="bg-c"><span class="fa fa-building"></span></i> Sử dụng phòng</a>
            <a href="{{ route('ad.getDSSVVang') }}" class="ql-item"><i class="bg-w"><span class="fa fa-user-xmark"></span></i> Thống kê SV vắng</a>
            <a href="{{ route('ad.getThongKeGiangDay') }}" class="ql-item"><i class="bg-s"><span class="fa fa-chart-line"></span></i> Tiến độ giảng dạy</a>
            <a href="{{ route('ad.getThongKeBaoNghi') }}" class="ql-item"><i class="bg-sl"><span class="fa fa-calendar-xmark"></span></i> Thống kê nghỉ bù</a>
            <a href="{{ route('ad.getThongKeTheoDoiDon') }}" class="ql-item"><i class="bg-p"><span class="fa fa-folder-open"></span></i> Theo dõi đơn</a>
        </div>
    </div>
    @endif

    {{-- ===== QUẢN LÝ CHUNG ===== --}}
    @if(session('emailadmin') == 'admin' || session('emailtchc'))
    <div class="db-section">
        <div class="db-section-head">
            <div class="sec-icon" style="background: #475569;"><i class="fa fa-cog"></i></div>
            <h3>Quản lý chung</h3>
        </div>
        <div class="ql-grid">
            <a href="{{ route('admin.settings.index') }}" class="ql-item"><i class="bg-sl"><span class="fa fa-gear"></span></i> Cấu hình hệ thống</a>
            <a href="{{ route('ad.nguoidung.index') }}" class="ql-item"><i class="bg-w"><span class="fa fa-key"></span></i> Phân cấp người dùng</a>
            <a href="{{ route('ad.getgiangvien') }}" class="ql-item"><i class="bg-a"><span class="fa fa-user-tie"></span></i> DS Giảng viên <span class="ql-badge bg-a" style="color:#3b82f6">{{ $totalGV }}</span></a>
            <a href="{{ route('ad.cms.get.list') }}" class="ql-item"><i class="bg-s"><span class="fa fa-bullhorn"></span></i> Thông báo</a>
            <a href="/admincp/cache" class="ql-item"><i class="bg-p"><span class="fa fa-database"></span></i> Quản lý Cache</a>
        </div>
    </div>
    @endif
</div>
@stop