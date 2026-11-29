<div class="table-responsive">
    <h4>Điểm tổng kết</h4>
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Học kỳ</th>
                <th>Số TC-ĐK</th>
                <th>Số TC-ĐK Mới</th>
                <th>Điểm 4</th>
                <th>Điểm 10</th>
                <th>TC TL HK</th>
                <th>Xếp loại</th>
                <th>Điểm 4 TL</th>
                <th>Điểm 10 TL</th>
                <th>TC Tích lũy</th>
            </tr>
        </thead>
        <tbody>
            @if(empty($hocvu))
                <tr>
                    <td colspan="11" class="text-center">Hiện tại chưa có kết quả học vụ</td>
                </tr>
            @else
                @php $stt = 1; @endphp
                @foreach($hocvu as $item)
                    <tr>
                        <td class="text-center">{{ $stt++ }}</td>
                        <td>Học kỳ {{ $item['hocky'] }}</td>
                        <td class="text-center">{{ $item['sotcDK'] }}</td>
                        <td class="text-center">{{ $item['soTCMoi'] }}</td>
                        <td class="text-center"><strong><code>{{ $item['diemTB4'] }}</code></strong></td>
                        <td class="text-center">{{ $item['diemTB10'] }}</td>
                        <td class="text-center">{{ $item['soTCTLhocki'] }}</td>
                        <td class="text-center"><strong><code>{{ $item['xeploai'] }}</code></strong></td>
                        <td class="text-center">{{ $item['diemTL4'] }}</td>
                        <td class="text-center">{{ $item['diemTL10'] }}</td>
                        <td class="text-center">{{ $item['soTCTL'] }}</td>
                    </tr>
                @endforeach
            @endif
        </tbody>
    </table>
</div>

<div class="table-responsive" style="margin-top: 20px;">
    <h4>Điểm các lớp học phần</h4>
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Tên lớp học phần</th>
                <th>Số TC</th>
                <th>Lần học</th>
                <th>Điểm CC</th>
                <th>Điểm BT</th>
                <th>Điểm GK</th>
                <th>Điểm CK</th>
                <th>Điểm T10</th>
                <th>Điểm Chữ</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $stt = 1;
                $currentSemester = null;
            @endphp
            
            @foreach($diem as $item)
                @if($currentSemester != $item->namhoc . '_' . $item->hocky)
                    @php $currentSemester = $item->namhoc . '_' . $item->hocky; @endphp
                    <tr>
                        <td colspan="10" class="text-center" style="background: #d3f1d3; font-weight: bold;">
                            Học kỳ {{ $item->hocky }} - Năm học {{ $item->namhoc }}
                        </td>
                    </tr>
                @endif
                
                @php
                    $diem_item = explode(',', $item->diem_phu);
                    if (count($diem_item) < 4) {
                        $diem_item = ['', '', '', ''];
                    }
                @endphp
                
                <tr>
                    <td class="text-center">{{ $stt++ }}</td>
                    <td>{{ $item->tenhocphan }}</td>
                    <td class="text-center">{{ $item->sotc }}</td>
                    <td class="text-center">{{ $item->lanhoc }}</td>
                    <td class="text-center">{{ $diem_item[0] }}</td>
                    <td class="text-center">{{ $diem_item[1] }}</td>
                    <td class="text-center">{{ $diem_item[2] }}</td>
                    <td class="text-center">{{ $diem_item[3] }}</td>
                    <td class="text-center"><strong>{{ $item->diemt10 }}</strong></td>
                    <td class="text-center">
                        <strong>
                            @if($item->diemchu == 'A')
                                <span style="color: #008000">{{ $item->diemchu }}</span>
                            @elseif($item->diemchu == 'B')
                                <span style="color: blue">{{ $item->diemchu }}</span>
                            @elseif($item->diemchu == 'C')
                                {{ $item->diemchu }}
                            @elseif($item->diemchu == 'D')
                                <span style="color: orange">{{ $item->diemchu }}</span>
                            @elseif($item->diemchu == 'F')
                                <span style="color: red">{{ $item->diemchu }}</span>
                            @else
                                {{ $item->diemchu }}
                            @endif
                        </strong>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
