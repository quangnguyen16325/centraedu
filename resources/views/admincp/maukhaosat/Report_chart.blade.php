@extends('admincp.ad_master')
@section('content')
    <link rel="stylesheet" href="/public/css/survey-builder.css">

    {{-- Page Header --}}
    <div class="survey-builder-header">
        <h4><i class="fa fa-chart-pie"></i> Biểu Đồ Khảo Sát</h4>
        <div class="breadcrumb-trail">
            <a href="/admincp"><i class="fa fa-home"></i> Trang chủ</a>
            <span class="mx-2">›</span>
            <a href="/admincp/khao-sat/danh-sach-mau">Mẫu khảo sát</a>
            <span class="mx-2">›</span>
            <span>Biểu đồ: {{ $mau->tenmau }}</span>
        </div>
    </div>

    {{-- View Toggle --}}
    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
        <div style="display: flex; gap: 8px;">
            <a href="{{route('admin.khaosat.baocao', ['id' => $mau->id, 'xem' => 'report'])}}" class="sb-view-tab">
                <i class="fa fa-table mr-1"></i> Bảng điểm
            </a>
            <a href="{{route('admin.khaosat.baocao', ['id' => $mau->id, 'xem' => 'chart'])}}" class="sb-view-tab active">
                <i class="fa fa-chart-pie mr-1"></i> Biểu đồ
            </a>
        </div>
    </div>

    <input name="mau_id" value="{{$mau->id}}" hidden/>

    <div class="sb-card">
        {{-- Report Title --}}
        <div class="sb-report-title-bar">
            <h5 style="margin: 0; font-weight: 700; font-size: 18px;">
                <i class="fas fa-poll mr-2"></i>{{ $mau->tenmau }}
            </h5>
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

        {{-- Chart Content --}}
        <div class="sb-chart-container" style="margin-top: 20px;">
            @foreach($cauhoi as $item)
                @include('admincp.maukhaosat.Render.RenderChart', ['item' => (array) $item])
            @endforeach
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
        .sb-view-tab.active:hover { color: #fff; }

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

        /* Chart question cards */
        .sb-chart-question {
            background: #f8fafb;
            border: 1px solid #eef1f6;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 20px;
            transition: all 0.2s;
        }
        .sb-chart-question:hover {
            border-color: #1abc9c;
            box-shadow: 0 4px 16px rgba(26, 188, 156, 0.08);
        }
        .sb-chart-q-title {
            font-size: 15px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .sb-chart-q-title i {
            color: #1abc9c;
        }
        .sb-chart-section {
            background: #eef6ff;
            border-left: 4px solid #1a2a6c;
            padding: 14px 20px;
            border-radius: 0 8px 8px 0;
            margin-bottom: 20px;
            font-weight: 700;
            font-size: 15px;
            color: #1a2a6c;
            text-transform: uppercase;
        }
        .sb-chart-label {
            background: #f0fdf4;
            border-left: 4px solid #1abc9c;
            padding: 12px 20px;
            border-radius: 0 8px 8px 0;
            margin-bottom: 20px;
            font-weight: 600;
            font-size: 14px;
            color: #16a085;
        }
        .sb-chart-legend {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .sb-chart-legend li {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 0;
            font-size: 13px;
            color: #2c3e50;
        }
        .sb-chart-legend li .legend-dot {
            width: 12px;
            height: 12px;
            border-radius: 3px;
            flex-shrink: 0;
        }
        .sb-chart-legend li .legend-count {
            font-weight: 700;
            min-width: 65px;
            display: inline-block;
        }
        .sb-essay-list {
            list-style: none;
            padding: 0;
            margin: 0;
            max-height: 300px;
            overflow-y: auto;
        }
        .sb-essay-list li {
            padding: 10px 14px;
            border-bottom: 1px solid #eef1f6;
            font-size: 13px;
            color: #2c3e50;
            line-height: 1.5;
        }
        .sb-essay-list li:last-child { border-bottom: none; }
        .sb-essay-list::-webkit-scrollbar { width: 4px; }
        .sb-essay-list::-webkit-scrollbar-thumb { background: #d1d9e6; border-radius: 4px; }
    </style>

    <script src="{{asset('vendors/Chart.js/dist/Chart.min.js')}}"></script>

    @foreach($cauhoi as $item)
        @if($item->loai == 4)
            <script>
                var cData = [{{implode(',', $item->traloi)}}];
                var config{{$item->id}} = {
                    type: 'doughnut',
                    data: {
                        labels: ['Hoàn toàn không đồng ý', 'Không đồng ý', 'Phân vân', 'Đồng ý', 'Hoàn toàn đồng ý'],
                        datasets: [{
                            backgroundColor: [
                                '#ef4444',
                                '#f97316',
                                '#eab308',
                                '#22c55e',
                                '#3b82f6',
                            ],
                            borderColor: '#fff',
                            borderWidth: 3,
                            data: cData,
                        }]
                    },
                    options: {
                        responsive: true,
                        cutoutPercentage: 45,
                        legend: { display: false },
                        animation: {
                            animateScale: true,
                            animateRotate: true
                        }
                    }
                };
                $(document).ready(() => {
                    var ctx{{$item->id}} = document.getElementById('chart{{$item->id}}').getContext('2d');
                    window.myPie{{$item->id}} = new Chart(ctx{{$item->id}}, config{{$item->id}});
                });
            </script>
        @elseif($item->loai == 8)
            <script>
                var cData = [{{implode(',', $item->traloi)}}];
                var config{{$item->id}} = {
                    type: 'doughnut',
                    data: {
                        labels: @json(array_values($item->label)),
                        datasets: [{
                            backgroundColor: [
                                '#ef4444',
                                '#f97316',
                                '#eab308',
                                '#22c55e',
                                '#3b82f6',
                            ],
                            borderColor: '#fff',
                            borderWidth: 3,
                            data: cData,
                        }]
                    },
                    options: {
                        responsive: true,
                        cutoutPercentage: 45,
                        legend: { display: false },
                        animation: {
                            animateScale: true,
                            animateRotate: true
                        }
                    }
                };
                $(document).ready(() => {
                    var ctx{{$item->id}} = document.getElementById('chart{{$item->id}}').getContext('2d');
                    window.myPie{{$item->id}} = new Chart(ctx{{$item->id}}, config{{$item->id}});
                });
            </script>
        @endif
    @endforeach
@endsection
