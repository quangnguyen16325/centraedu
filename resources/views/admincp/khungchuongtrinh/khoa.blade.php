@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Chương trình đào tạo theo Khoa chuyên môn</h2>
		
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">
        </p>
        <table id="" class="table table-striped table-bordered">
          <thead>
          <tr>
            <th>STT</th>
            <th>Khoa</th>
            <th>Quản lý khung chương trình</th>
            <th>Trưởng khoa/Phụ trách</th>
            <th>Phó Khoa</th>
            <th>Giáo vụ/Thư ký</th>
            
            <th>Website</th>
            <th>Fanpage</th>
            <th>Email</th>
            <th>Phone</th>
          </tr>
          </thead>
          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; ?>
            @foreach($thongke as $item)
              <tr class="even pointer">
                <td class=" " align="center">{!! $stt++ !!}</td>
                <td class=" ">{!! $item->tenKhoa !!}</td>
                <td class=" " align="center"><a href="chuong-trinh-dao-tao/{!! $item->id !!}.html" class="btn btn-primary btn-xs"><i class="fa fa-folder"></i> Quản lý</a></td>
                <td class=" "></td>
                <td class=" "></td>
                <td class=" "></td>
                <td class=" "><a target="_blank" href="{!! $item->website !!}">Website</a></td>
                <td class=" "><a target="_blank" href="{!! $item->fanpage !!}">Fanpage</a></td>
                <td class=" ">{!! $item->email !!}</td>
                <td class=" ">{!! $item->phone !!}</td>
                
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  

  <!-- /top tiles -->
<!-- /page content -->
	
@stop