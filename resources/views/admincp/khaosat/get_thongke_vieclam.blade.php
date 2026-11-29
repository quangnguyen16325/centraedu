@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Thống kê khảo sát việc làm thêm  HK2 - năm học 2020-2021
          <small>

            
          </small>
		  </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">
			<div class="alert alert-success">Thống kê sinh viên có việc làm thêm</div>
        </p>
        <table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th>STT</th>
            <th>Mã SV</th>
            <th>Câu 1: Anh/Chị đang làm công việc gì?</th>
            <th>Câu 2: Công việc làm thêm có phù hợp với ngành Anh/Chị đang theo học hay không?</th>
            <th>Câu 3: Anh/Chị đã tìm được việc làm thông qua kênh thông tin nào?</th>
            <th>Câu 4: Tiêu chí của nhà tuyển dụng đối với vị trí việc làm mà Anh/Chị đang đảm nhận?</th>
            <th>Câu 5: Mức thu nhập từ công việc của Anh/Chị?</th>
            <th>Câu 6: Anh/Chị đã làm công việc này trong thời gian ban lâu?</th>
            <th>Câu 7: Anh/Chị nhận thấy bản thân cần được bồi dưỡng kỹ năng mềm nào?</th>
            <th>Câu 8: Ngoài việc có thêm thu nhập, công việc làm thêm đã giúp ích gì cho Anh/Chị?</th>
            <th>Câu 9: Anh/Chị vui lòng cho biết Tên đơn vị Anh/Chị đang làm thêm?</th>
            <th>Thời gian khảo sát</th>
			</tr>
          </thead>

          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; ?>
            @foreach($thongke2 as $item)
			
		     <tr class="even pointer">
                <td class=" " align="center">
					<?php
						echo $stt." ";
						$stt++;												
					?>
				</td>
				<td>
				
				
				{!! $item->masv !!}
				</td>
				<td>
				{!! $item->cau1 !!}
				</td>
				<td>
				{!! $item->cau2 !!}
				</td>
				<td>
				{!! $item->cau3 !!}
				</td>
				<td>
				{!! $item->cau4 !!}
				</td>
				<td>
				{!! $item->cau5 !!}
				</td>
				<td>
				{!! $item->cau6 !!}
				</td>
				<td>
				{!! $item->cau7 !!}
				</td>
				<td>
				{!! $item->cau8 !!}
				</td>
				<td>
				{!! $item->cau9 !!}
				</td><td>
				{!! $item->thoigiankhaosat !!}
				</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
	
   <div class="x_content">
        <p class="text-muted font-13 m-b-30">
			<div class="alert alert-warning">Thống kê sinh viên chưa có việc làm thêm</div>
        </p>
        <table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th>STT</th>
            <th>Mã SV</th>
            <th>Câu 1: Anh/Chị vui lòng cho biết lý do chưa có việc làm thêm</th>
            <th>Câu 2: Lí do Anh/Chị đã ứng tuyển không thành công?</th>
            <th>Câu 3: Anh/Chị đã tìm việc làm thông qua kênh thông tin nào??</th>
            <th>Câu 4: Hiện tại công việc Anh/Chị muốn ứng tuyển là gì?</th>
            <th>Câu 5: Anh/Chị nhận thấy bản thân cần được bồi dưỡng kỹ năng mềm nào</th>
            <th>Câu 6: Ngoài việc có thêm thu nhập, công việc làm thêm đã giúp ích gì cho Anh/Chị?</th>
            <th>Câu 7: Nhà trường có thể làm gì để giúp Anh/Chị trong việc tìm kiếm việc làm?</th>
            
            <th>Thời gian khảo sát</th>
			</tr>
          </thead>

          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; ?>
            @foreach($thongke1 as $item)
			
		     <tr class="even pointer">
                <td class=" " align="center">
					<?php
						echo $stt." ";
						$stt++;												
					?>
				</td>
				<td>
				
				
				{!! $item->masv !!}
				</td>
				<td>
				{!! $item->cau1 !!}
				</td>
				<td>
				{!! $item->cau2 !!}
				</td>
				<td>
				{!! $item->cau3 !!}
				</td>
				<td>
				{!! $item->cau4 !!}
				</td>
				<td>
				{!! $item->cau5 !!}
				</td>
				<td>
				{!! $item->cau6 !!}
				</td>
				<td>
				{!! $item->cau7 !!}
				</td>
				<td>
				{!! $item->thoigiankhaosat !!}
				</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
	
   
	
	
    </div>
  </div>


  <!-- /top tiles -->
<!-- /page content -->
@stop