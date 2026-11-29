<div class="table-responsive">
    <h4>Tiến độ học tập</h4>
    
    <div class="row" style="margin-bottom: 20px;">
        <div class="col-sm-3">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <h3 class="panel-title"><i class="fa fa-graduation-cap"></i> Tín chỉ tích lũy</h3>
                </div>
                <div class="panel-body text-center">
                    <h2 style="margin: 0;">{{ $totalCreditsCompleted }}</h2>
                    <p style="margin: 0;">tín chỉ</p>
                </div>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="panel panel-success">
                <div class="panel-heading">
                    <h3 class="panel-title"><i class="fa fa-calendar"></i> Số học kỳ</h3>
                </div>
                <div class="panel-body text-center">
                    <h2 style="margin: 0;">{{ $totalSemestersCompleted }}</h2>
                    <p style="margin: 0;">học kỳ</p>
                </div>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <h3 class="panel-title"><i class="fa fa-line-chart"></i> GPA hiện tại</h3>
                </div>
                <div class="panel-body text-center">
                    <h2 style="margin: 0;">{{ number_format($latestGPA, 2) }}</h2>
                    <p style="margin: 0;">thang điểm 4</p>
                </div>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="panel panel-warning">
                <div class="panel-heading">
                    <h3 class="panel-title"><i class="fa fa-star"></i> Xếp loại</h3>
                </div>
                <div class="panel-body text-center">
                    <h2 style="margin: 0; font-size: 20px;">{{ $latestRank }}</h2>
                    <p style="margin: 0;">học lực</p>
                </div>
            </div>
        </div>
    </div>
    
    @if(count($hocvu) > 0)
        <h5>Chi tiết theo học kỳ</h5>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th class="text-center">#</th>
                    <th>Học kỳ</th>
                    <th class="text-center">TC ĐK</th>
                    <th class="text-center">TC Mới</th>
                    <th class="text-center">Điểm TB (4)</th>
                    <th class="text-center">Điểm TB (10)</th>
                    <th class="text-center">TC Tích lũy</th>
                    <th class="text-center">Xếp loại</th>
                </tr>
            </thead>
            <tbody>
                @php $stt = 1; @endphp
                @foreach($hocvu as $item)
                    <tr>
                        <td class="text-center">{{ $stt++ }}</td>
                        <td>Học kỳ {{ $item->hocky }}</td>
                        <td class="text-center">{{ $item->sotcDK }}</td>
                        <td class="text-center">{{ $item->soTCMoi }}</td>
                        <td class="text-center"><strong>{{ $item->diemTB4 }}</strong></td>
                        <td class="text-center">{{ $item->diemTB10 }}</td>
                        <td class="text-center"><strong>{{ $item->soTCTL }}</strong></td>
                        <td class="text-center">
                            @if($item->xeploai == 'Xuất sắc')
                                <span class="label label-success">{{ $item->xeploai }}</span>
                            @elseif($item->xeploai == 'Giỏi')
                                <span class="label label-primary">{{ $item->xeploai }}</span>
                            @elseif($item->xeploai == 'Khá')
                                <span class="label label-info">{{ $item->xeploai }}</span>
                            @elseif($item->xeploai == 'Trung bình')
                                <span class="label label-default">{{ $item->xeploai }}</span>
                            @else
                                <span class="label label-warning">{{ $item->xeploai }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-info">
            <i class="fa fa-info-circle"></i> Chưa có dữ liệu tiến độ học tập
        </div>
    @endif
</div>
