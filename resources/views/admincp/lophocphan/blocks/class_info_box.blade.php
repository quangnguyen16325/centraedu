<div class="x_panel">
    <div class="x_title">
        <h2>Thông tin lớp học phần</h2>
        <div class="clearfix"></div>
    </div>
    <div class="x_content">
        @if($stats)
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th style="width: 40%;">Tên lớp</th>
                    <td><strong>{{ $stats->tenlop }}</strong></td>
                </tr>
                <tr>
                    <th>Giảng viên</th>
                    <td>{{ $stats->gv_chucdanh }} {{ $stats->gv_hodem }} {{ $stats->gv_ten }}</td>
                </tr>
                <tr>
                    <th>Sĩ số đăng ký</th>
                    <td>
                        <a href="/admincp/them-sinh-vien-lhp/{{ $stats->id }}" class="btn btn-xs btn-info" target="_blank">
                            <i class="fa fa-users"></i> Xem danh sách
                        </a>
                        <br><br>
                        <span class="{{ $stats->siso_hientai >= $stats->soluong ? 'text-danger' : 'text-success' }}">
                            <strong>{{ $stats->siso_hientai }}</strong>
                        </span> / {{ $stats->soluong }}
                    </td>
                </tr>
                <tr>
                    <th>Số buổi đã dạy</th>
                    <td>
                        <a href="/admincp/noi-dung-giang-day/{{ $stats->id }}" class="btn btn-xs btn-primary" target="_blank">
                            <i class="fa fa-book"></i> Xem nội dung
                        </a>
                        <br><br>
                        <span class="badge bg-primary">{{ $stats->so_buoi_da_day }}</span> buổi
                    </td>
                </tr>
                <tr>
                    <th>Số lần điểm danh</th>
                    <td><span class="badge bg-info">{{ $stats->so_lan_diem_danh }}</span> lần</td>
                </tr>
            </tbody>
        </table>
        @else
        <p class="text-muted">Không có thông tin lớp học phần</p>
        @endif
    </div>
</div>
