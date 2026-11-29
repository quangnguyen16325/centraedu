@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Danh sách Giảng viên đang dạy</u></b></h2>
			<div class="clearfix"></div>
        </div>
        <div class="x_content">
            <table class=" table table-striped table-bordered bulk_action">
                <thead>
                <tr>
                    <th>STT</th>
                    <th>Họ tên</th>
                    <th>Đơn vị</th>
                    <th>Điện thoại</th>
                    <th>Email</th>   
                    <th>Tên lớp phụ trách</th>                  
                </tr>
                </thead>

                <tbody>
                <?php $stt=1; ?>
                @if($dsGv == NULL || $dsGv=="")
                    <tr><td colspan="5">Chưa có Giảng viên</td></tr>
                @else
                    @foreach($dsGv as $item)
                        <tr class="even pointer">
                            <td class=" ">{!! $stt++ !!}</td>
                            <td style="text-align:center" class=" ">
							 
							{!! $item->chucdanh !!}. {!! $item->hodem !!} {!! $item->ten !!} <br></td>
                            <td class=" ">{!! $item->tendonvi !!}</td>
                            <td class=" ">{!! $item->phone !!}</td>
                            <td class=" ">{!! $item->email !!}</td>
                            <td class=" ">{!! $item->tenlop !!}</td>
                            
							
							</td>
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