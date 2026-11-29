<table border=1>
    <thead>
        <tr>
            <td><b>STT</b></td>
            <td><b>Mã SV</b></td>
            <td><b>Họ đệm</b></td>
            <td><b>Tên</b></td>
            <td><b>Giới tính</b></td>
            <td><b>Ngày sinh</b></td>
            <td><b>Tên Lớp</b></td>
            <td><b>Email</b></td>
            <td><b>Số điện thoại</b></td>
        </tr>
    </thead>
    <tbody>
        @foreach($ds as $key => $sv)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $sv->masv }}</td>
            <td>{{ $sv->hodem }}</td>
            <td>{{ $sv->ten }}</td>
            <td>{{ $sv->gioitinh }}</td>
            <td>{{ $sv->ngaysinh }}</td>
            <td>{{ $sv->tenlop }}</td>
            <td>{{ $sv->email }}</td>
            <td>{{ $sv->dienthoai ?? '' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
