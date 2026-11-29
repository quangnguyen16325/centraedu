@extends('admincp.ad_master')
@section('content')
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2><i class="fa fa-dashboard"></i> Thống kê Đồ án - Năm học {{$namhoc[$currentTerm['id']-1]['nambatdau']}} - {{$namhoc[$currentTerm['id']-1]['namketthuc']}} - Học kỳ {{$currentTerm['hocky']}}</h2>
            
            <div style="float:right">
                <a href="{{ url()->current() }}?view_mode=list" class="btn btn-default" title="Chuyển sang chế độ Danh sách"><i class="fa fa-list"></i> Danh sách</a>
                <a href="{{ url()->current() }}?view_mode=dashboard" class="btn btn-primary" title="Chế độ Biểu đồ"><i class="fa fa-bar-chart"></i> Biểu đồ</a>
            </div>
            <div class="clearfix"></div>
        </div>
        
        <div class="x_content">
            <div class="row">
                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="x_panel">
                        <div class="x_title">
                            <h2>Số lượng lớp theo Loại đồ án</h2>
                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                            <canvas id="barChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-xs-12">
                    <div class="x_panel">
                        <div class="x_title">
                            <h2>Tỷ lệ phân bố</h2>
                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                            <canvas id="pieChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12">
                    <div class="x_panel">
                         <div class="x_title">
                            <h2>Chi tiết số liệu</h2>
                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Loại đồ án</th>
                                        <th>Số lượng lớp</th>
                                        <th>Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($projectTypes as $pt)
                                    <tr>
                                        <td>{{ $pt->tenhocphan }}</td>
                                        <td><span class="badge bg-blue">{{ $pt->class_count }}</span></td>
                                        <td>
                                            <a href="{{ route('ad.getDSLopHPDoAn', ['id' => $pt->id]) }}" class="btn btn-xs btn-info"><i class="fa fa-eye"></i> Xem danh sách</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Data prep
        const labels = @json($projectTypes->pluck('tenhocphan'));
        const data = @json($projectTypes->pluck('class_count'));
        
        // Colors
        const backgroundColors = [
            'rgba(255, 99, 132, 0.6)',
            'rgba(54, 162, 235, 0.6)',
            'rgba(255, 206, 86, 0.6)',
            'rgba(75, 192, 192, 0.6)',
            'rgba(153, 102, 255, 0.6)',
            'rgba(255, 159, 64, 0.6)',
            'rgba(199, 199, 199, 0.6)',
             'rgba(83, 102, 255, 0.6)',
            'rgba(40, 159, 64, 0.6)',
            'rgba(210, 99, 132, 0.6)',
        ];

        // Bar Chart
        const ctxBar = document.getElementById('barChart').getContext('2d');
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Số lượng lớp',
                    data: data,
                    backgroundColor: backgroundColors,
                    borderColor: backgroundColors.map(c => c.replace('0.6', '1')),
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    yAxes: [{
                        ticks: {
                            beginAtZero: true,
                            stepSize: 1
                        }
                    }]
                }
            }
        });

        // Pie Chart
        const ctxPie = document.getElementById('pieChart').getContext('2d');
        new Chart(ctxPie, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: backgroundColors,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                legend: {
                    position: 'bottom'
                }
            }
        });
    });
</script>
@endsection
