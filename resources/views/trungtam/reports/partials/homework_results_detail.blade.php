<div class="hw-detail-head">
    <div>
        <h3>Chi tiết bài tập Kaiwa – {{ $student->ho_ten ?: $student->masv }}</h3>
        <p>{{ $student->masv }} · {{ $student->ten_lop }} · {{ $student->email ?: 'Chưa có email' }}</p>
    </div>
    <button type="button" class="hw-detail-close" data-homework-detail-close aria-label="Đóng chi tiết"><i class="fa fa-times" aria-hidden="true"></i></button>
</div>
<div class="hw-detail-body">
    @if($details->isEmpty())
        <div class="hw-empty">Lớp Kaiwa này chưa có bài tập được giao.</div>
    @else
        <div class="center-data-table-scroll-hint" role="status"><i class="fa fa-arrows-h" aria-hidden="true"></i><span>Cuộn ngang để xem toàn bộ chi tiết bài tập</span></div>
        <x-center.data-table min-width="760" label="Chi tiết bài tập, cuộn ngang để xem các cột" table-class="hw-detail-table">
            <x-slot:head>
                <tr><th>STT</th><th>Bài tập</th><th>Điểm</th><th>Trạng thái</th><th>Hạn nộp</th><th>Ngày nộp</th></tr>
            </x-slot:head>
            @foreach($details as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $item->ten }}</strong></td>
                    <td>
                        @if(null !== $item->diem)
                            {{ number_format($item->diem, 2) }} / {{ number_format($item->diem_toi_da, 2) }}
                        @else
                            —
                        @endif
                    </td>
                    <td>
                        <span class="hw-detail-badge hw-detail-badge--{{ $item->badge }}">{{ $item->status }}</span>
                        @if($item->is_late)<span class="hw-detail-badge hw-detail-badge--warning">Nộp trễ</span>@endif
                    </td>
                    <td>{{ $item->han_nop }}</td>
                    <td>{{ $item->ngay_nop }}</td>
                </tr>
            @endforeach
        </x-center.data-table>
    @endif
</div>
