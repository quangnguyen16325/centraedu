<div class="table-responsive">
    <h4>Lịch sử nộp học phí</h4>
    
    @if($hoadonlist && count($hoadonlist) > 0)
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Số biên lai</th>
                    <th>Người thu</th>
                    <th>Ngày thu</th>
                    <th>Học kỳ</th>
                    <th>Năm học</th>
                </tr>
            </thead>
            <tbody>
                @php $stt = 1; @endphp
                @foreach($hoadonlist as $item)
                    <tr>
                        <td class="text-center">{{ $stt++ }}</td>
                        <td>{{ $item->sobienlai }}</td>
                        <td>{{ $item->hodem }} {{ $item->ten }}</td>
                        <td class="text-center">{{ date('d/m/Y', strtotime($item->ngaythu)) }}</td>
                        <td class="text-center">{{ $item->hocky }}</td>
                        <td class="text-center">{{ $item->namhoc }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-info">
            <i class="fa fa-info-circle"></i> Chưa có lịch sử nộp học phí
        </div>
    @endif
    
    <div style="margin-top: 20px;">
        <h5>Thông tin khối lượng học tập</h5>
        <table class="table table-bordered">
            <tr>
                <th style="width: 200px;">Tổng số tín chỉ đã đăng ký:</th>
                <td><strong>{{ $khoiluong->sotc ?? 0 }}</strong> tín chỉ</td>
            </tr>
            <tr>
                <th>Tổng số học phần:</th>
                <td><strong>{{ $khoiluong->sohocphan ?? 0 }}</strong> học phần</td>
            </tr>
        </table>
    </div>
</div>
