@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Danh sách Giáo trình</u></b> </h2>
            <div class="clearfix"></div>
        </div>
        <div class="x_content">

            <table  class=" table table-striped jambo_table bulk_action">
                <thead>
                <tr>
                    <th>STT</th>
                    <th>Mã SV</th>
                    <th>Họ đệm</th>
                    <th>Tên</th>
                    <th>Ngày sinh</th>
                    <th>Tên học phần</th>
                    <th>Số tc</th>
                    <th>Điểm T10</th>
                    <th>Điểm T4</th>
                    <th>Điểm chữ</th>
                </tr>
                </thead>

                <tbody>
                <?php $stt=1; ?>
                @if($danhsach == NULL || $danhsach=="")
                    <tr><td colspan="5">Chưa có giáo trình</td></tr>
                @else
                    @foreach($danhsach as $item)
                        <tr class="even pointer">
                            <td class=" ">{!! $stt++ !!}</td>
                            <td class=" ">{!! $item->masv !!} <br></td>
                            <td class=" ">{!! $item->hodem !!} </td>
                            <td class=" ">{!! $item->ten !!}</td>
                            <td class=" ">{!! $item->ngaysinh !!}</td>
                            <td class=" ">{!! $item->tenhocphan !!} <br></td>
                            <td class=" ">{!! $item->sotc !!} </td>
                            <td class=" ">{!! $item->diemt10 !!}</td>
                            <td class=" ">{!! $item->diemt4 !!}</td>
                            <td class=" ">{!! $item->diemchu !!}</td>
                        </tr>
                    @endforeach
                @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
  <!-- /top tiles -->
<!-- /page content -->
@stop