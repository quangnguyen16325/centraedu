@extends('admincp.ad_master')
@section('content')
    <link rel="stylesheet" href="/public/css/survey-builder.css">

    {{-- Page Header --}}
    <div class="survey-builder-header">
        <h4><i class="fa fa-chart-bar"></i> Báo Cáo Khảo Sát</h4>
        <div class="breadcrumb-trail">
            <a href="/admincp"><i class="fa fa-home"></i> Trang chủ</a>
            <span class="mx-2">›</span>
            <a href="/admincp/khao-sat/danh-sach-mau">Mẫu khảo sát</a>
            <span class="mx-2">›</span>
            <span>Báo cáo: {{ $mau->tenmau }}</span>
        </div>
    </div>

    {{-- View Toggle --}}
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
        <div style="display: flex; gap: 8px;">
            <a href="{{route('admin.khaosat.baocao', ['id' => $mau->id, 'xem' => 'report'])}}" class="sb-view-tab active">
                <i class="fa fa-table mr-1"></i> Bảng điểm
            </a>
            <a href="{{route('admin.khaosat.baocao', ['id' => $mau->id, 'xem' => 'chart'])}}" class="sb-view-tab">
                <i class="fa fa-chart-pie mr-1"></i> Biểu đồ
            </a>
        </div>
        <button onclick="printDiv('section-to-print')" class="sb-btn-print">
            <i class="fa fa-print mr-1"></i> In báo cáo
        </button>
    </div>

    {{-- Report Content --}}
    <div class="sb-card" id="section-to-print">
        {{-- Report Title --}}
        <div class="sb-report-title-bar">
            <div>
                <h5 style="margin: 0; font-weight: 700; font-size: 18px;">
                    <i class="fas fa-poll mr-2"></i>{{ $mau->tenmau }}
                </h5>
            </div>
        </div>

        {{-- Statistics Cards --}}
        <div class="sb-stats-row">
            <div class="sb-stat-card">
                <div class="sb-stat-icon" style="background: #eff6ff; color: #3b82f6;">
                    <i class="fa fa-calendar-alt"></i>
                </div>
                <div>
                    <div class="sb-stat-label">Năm học</div>
                    <div class="sb-stat-value">2021-2022 · HK2</div>
                </div>
            </div>
            <div class="sb-stat-card">
                <div class="sb-stat-icon" style="background: #f0fdf4; color: #22c55e;">
                    <i class="fa fa-users"></i>
                </div>
                <div>
                    <div class="sb-stat-label">Tham gia</div>
                    <div class="sb-stat-value">{{ $thamgia }}/{{ $tongso }}</div>
                </div>
            </div>
            <div class="sb-stat-card">
                <div class="sb-stat-icon" style="background: #fef3c7; color: #f59e0b;">
                    <i class="fa fa-percentage"></i>
                </div>
                <div>
                    <div class="sb-stat-label">Tỉ lệ</div>
                    <div class="sb-stat-value">{{ $tile }}%</div>
                </div>
            </div>
            <div class="sb-stat-card">
                <div class="sb-stat-icon" style="background: #fce4ec; color: #e91e63;">
                    <i class="fa fa-star"></i>
                </div>
                <div>
                    <div class="sb-stat-label">Trung bình</div>
                    <div class="sb-stat-value">{{ $tb_khaosat }}/5</div>
                </div>
            </div>
        </div>

        {{-- Data Table --}}
        @php $i = 0 @endphp
        <div class="table-responsive" style="margin-top: 16px;">
            <table class="sb-report-table">
                <thead>
                    <tr>
                        <th rowspan="2" style="width: 50px; text-align: center;">STT</th>
                        <th rowspan="2">Nội dung lấy ý kiến</th>
                        <th colspan="5" style="text-align: center; border-bottom: 2px solid #1abc9c;">Mức độ hài lòng</th>
                        <th rowspan="2" style="width: 70px; text-align: center;">Điểm</th>
                    </tr>
                    <tr>
                        <th class="sb-level-th">😡<br><small>1</small></th>
                        <th class="sb-level-th">😟<br><small>2</small></th>
                        <th class="sb-level-th">😐<br><small>3</small></th>
                        <th class="sb-level-th">🙂<br><small>4</small></th>
                        <th class="sb-level-th">😍<br><small>5</small></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cauhoi as $item)
                        @php if($item->loai == 4){$i+=1;} @endphp
                        @include('admincp.maukhaosat.Render.RenderTable', ['item' => (array) $item, 'i' => $i])
                    @endforeach
                    <tr class="sb-avg-row">
                        <td colspan="7" style="font-weight: 700; text-align: right; padding-right: 20px;">
                            <i class="fa fa-calculator mr-1"></i> Trung bình chung
                        </td>
                        <td style="text-align: center; font-weight: 800; font-size: 18px; color: #1abc9c;">
                            {{ $tb_khaosat }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <style>
        /* View toggle tabs */
        .sb-view-tab {
            display: inline-flex;
            align-items: center;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
            border: 2px solid #e8ecf1;
            color: #64748b;
            background: #fff;
        }
        .sb-view-tab:hover {
            border-color: #1abc9c;
            color: #1abc9c;
            text-decoration: none;
        }
        .sb-view-tab.active {
            background: linear-gradient(135deg, #1abc9c, #16a085);
            color: #fff;
            border-color: transparent;
        }
        .sb-view-tab.active:hover {
            color: #fff;
        }
        .sb-btn-print {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            border: 2px solid #e8ecf1;
            color: #64748b;
            background: #fff;
            cursor: pointer;
            transition: all 0.2s;
        }
        .sb-btn-print:hover {
            border-color: #22c55e;
            color: #22c55e;
        }

        /* Report title bar */
        .sb-report-title-bar {
            background: linear-gradient(135deg, #1a2a6c, #2d6a9f);
            color: #fff;
            padding: 20px 24px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        /* Statistics row */
        .sb-stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 14px;
            margin-bottom: 8px;
        }
        .sb-stat-card {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 16px;
            border-radius: 10px;
            background: #f8fafb;
            border: 1px solid #eef1f6;
        }
        .sb-stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }
        .sb-stat-label {
            font-size: 11px;
            font-weight: 600;
            color: #8899aa;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .sb-stat-value {
            font-size: 18px;
            font-weight: 700;
            color: #2c3e50;
        }

        /* Report table */
        .sb-report-table {
            width: 100%;
            border-collapse: collapse;
        }
        .sb-report-table thead th {
            background: #f8fafb;
            color: #64748b;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 12px 14px;
            border-bottom: 2px solid #eef1f6;
        }
        .sb-level-th {
            text-align: center;
            width: 60px;
            font-size: 16px !important;
        }
        .sb-level-th small {
            font-size: 11px;
            display: block;
            color: #8899aa;
        }
        .sb-report-table tbody td {
            padding: 12px 14px;
            border-bottom: 1px solid #f0f3f8;
            font-size: 14px;
            color: #2c3e50;
        }
        .sb-report-table tbody tr:hover td {
            background: #f0fdf4;
        }
        .sb-avg-row td {
            background: #f0fdf4 !important;
            border-top: 2px solid #1abc9c;
        }

        /* Section row */
        .sb-section-row td {
            background: #eef6ff !important;
            font-weight: 800 !important;
            color: #1a2a6c !important;
            font-size: 14px !important;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        /* Label row */
        .sb-label-row td {
            background: #f0fdf4 !important;
            font-weight: 700 !important;
            color: #16a085 !important;
        }

        /* Print */
        @media print {
            body * { visibility: hidden; }
            #section-to-print, #section-to-print * { visibility: visible; }
            #section-to-print {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .survey-builder-header, .sb-view-tab, .sb-btn-print { display: none !important; }
        }
    </style>

    <script>
        function printDiv(divName) {
            var printContents = document.getElementById(divName).innerHTML;
            var originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
        }
    </script>
@endsection