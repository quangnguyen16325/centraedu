<table width="100%" style="font-family: Times !important">
    <tr>
        <td colspan="3" align="center" width="55%">ĐẠI HỌC ĐÀ NẴNG</td>
        <td colspan="3" align="center" width="45%"><b>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</b></td>
    </tr>

    <tr>
        <td colspan="3" align="center"><b>TRƯỜNG ĐẠI HỌC CNTT & TT VIỆT - HÀN</b></td>
        <td colspan="3" align="center"><b>Độc lập - Tự do - Hạnh phúc</b></td>
    </tr>

    <tr>
        <td colspan="3" align="center">-----------------***-----------------</td>
        <td colspan="3" align="center"> -------------***-------------</td>
    </tr>

    <tr>
        <td align="center" colspan="7" height="100"><span style=" font-size:15px;" class="title"><b>DỮ LIỆU SINH VIÊN ĐĂNG KÝ KHỐI LƯỢNG HỌC TẬP HỌC KỲ {{ $nhHienhanh->hocky }} NĂM HỌC {{ $nhHienhanh->nambatdau }} - {{ $nhHienhanh->namketthuc }}
                    <br />

                </b></span></td>
    </tr>
</table>
<br />
<br />

<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>STT</th>
            <th width="20%">Lớp học phần</th>
            <th width="1%">Giảng viên</th>
            <th>Thời khóa biểu</th>
            <th>Tuần học</th>
            <th>Sỉ số</th>

        </tr>
    </thead>

    <tbody class="lophocphan">
        @php
            $stt = 1;
            $ten = '';
            // Determine special subject IDs
            $hocphan_gdtc_ids = [8, 18, 33, 50]; 
        @endphp

        @foreach ($dsLophp as $item)
            @if (100 == $item->chianhom)
                @continue
            @endif

            @php
                 $trongso = $grading_weights[$item->id] ?? collect([]);
                 $total = $student_counts[$item->id] ?? 0;
                 $doan = false;
                 $thuchanh = false;
                 
                  if ('' == $item->lhp_id) {
                     $thuchanh = false;
                  } else {
                     $thuchanh = true;
                  }
                  
                   // Check DoAn
                   if (in_array($item->hocphan_id, $doan_course_ids)) {
                        $thuchanh = true;
                        $doan = true;
                   }
                   
                   // Check GDTC
                   if (in_array($item->hocphan_id, $hocphan_gdtc_ids)) {
                        $thuchanh = true;
                   }
            @endphp

            <tr class="even pointer">
                <td class=" " align="center">
                    @if ('' == $item->lhp_id)
                        {{ $stt++ }}
                    @endif
                </td>

                <td class=" ">
                    {{ $item->tenlop }} <br />
                </td>

                <td class=" ">
                    {{ $item->chucdanh }}.{{ $item->hodem }} {{ $item->ten }}
                    @if ('' != $item->ten2)
                        <br />
                        {{ $item->chucdanh }}.{{ $item->hodem }} {{ $item->ten }}
                    @endif
                </td>

                <td class=" ">
                    {{ $item->thu }} {{ $item->tiet }} {{ $item->phong }}
                </td>
                
                <td>
                    {{ $item->tuan }}
                </td>


                <td align="center">
                     @if ($total < 20 || $total > $item->soluong)
                        <span style='color: red'>{{ $total }}</span>
                    @else
                        {{ $total }}
                    @endif
                    /{{ $item->soluong }}
                </td>

            </tr>
        @endforeach

    </tbody>
</table>
