<div class="table-responsive">
    <h4>Chứng chỉ</h4>
    
    @if($chungchi && count($chungchi) > 0)
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Tên chứng chỉ</th>
                    <th>Loại chứng chỉ</th>
                    <th>Ngày cấp</th>
                    <th>Nơi cấp</th>
                </tr>
            </thead>
            <tbody>
                @php $stt = 1; @endphp
                @foreach($chungchi as $item)
                    <tr>
                        <td class="text-center">{{ $stt++ }}</td>
                        <td>{{ $item->tenchungchi }}</td>
                        <td>{{ $item->loaichungchi }}</td>
                        <td class="text-center">{{ date('d/m/Y', strtotime($item->ngaycap)) }}</td>
                        <td>{{ $item->noicap }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-info">
            <i class="fa fa-info-circle"></i> Chưa có chứng chỉ nào được ghi nhận
        </div>
    @endif
</div>
