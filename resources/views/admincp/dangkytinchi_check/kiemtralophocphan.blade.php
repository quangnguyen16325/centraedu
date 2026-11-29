@extends('admincp.ad_master')
@section('content')
    <!-- page content -->
    <div class="" role="main">
        <!-- top tiles -->
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  
                    <div class="x_title">
					
                        <h2>Danh sách lớp học phần Thực hành trục trặc đăng ký</h2>
						
					
                    </div>
                    <div class="x_content">
						<table  class="table table-striped jambo_table bulk_action">
						  <thead>
						  <tr>
							<th align="center">STT</th>
							<th>Tên lớp</th>
							<th>Lớp cha</th>
							<th>Kiểm tra còn thiếu</th>
						  </tr>
						  </thead>

						  <tbody>
						  <?php $stt=1; ?>

							@foreach($thongtin as $item)
							  <tr class="even pointer">
								<td align="center" class=" ">{!! $stt++ !!}</td>
								<td align="" class=" "><?php echo $item->tenlop;?></td>
								<td class=" ">
									{{ $item->parent_tenlop ?? '' }}
								</td><td>
								<a href='/admincp/lop-hoc-phan/sua-lop-hp/{{ $item->id }}'>Chỉnh lại Lịch con của {{ $item->parent_tenlop ?? '' }}</a>
								</td>
								
								<td>
								<div class="row">
								
								</div>
								</td>
								
							
							  </tr>
							 @endforeach

						  </tbody>
						</table>
					</div>
					
					
                    <div class="x_title">
					
                        <h2>Danh sách lớp học phần Lý thuyết trục trặc </h2>
						
					
                    </div>
                    <div class="x_content">
						<table  class="table table-striped jambo_table bulk_action">
						  <thead>
						  <tr>
							<th align="center">STT</th>
							<th>Tên lớp</th>
							<th>Lớp cha</th>
							<th>Kiểm tra còn thiếu</th>
						  </tr>
						  </thead>

						  <tbody>
						  <?php $stt=1; ?>

							@foreach($thongtin2 as $item)
							  <tr class="even pointer">
								<td align="center" class=" ">{!! $stt++ !!}</td>
								<td align="" class=" "><?php echo $item->tenlop;?></td>
								<td class=" ">
									{{ $item->parent_tenlop ?? '' }}
								</td><td>
								@if(!empty($item->parent_classes))
									@foreach($item->parent_classes as $tt)
										<a href='/admincp/lop-hoc-phan/sua-lop-hp/{{ $tt->id }}'>Chỉnh lại Lịch con của {{ $tt->tenlop }}</a><br/>
									@endforeach
								@endif
								</td>
								
								<td>
								<div class="row">
								
								</div>
								</td>
								<td>
							
								</td>
							
							  </tr>
							 @endforeach

						  </tbody>
						</table>
					</div>
					
					
					<div class="x_title">
					
                        <h2>Danh sách sv đăng ký không có HOCPHAN_ID</h2>
						
					
                    </div>
                    <div class="x_content">
						<table  class="table table-striped jambo_table bulk_action">
						  <thead>
						  <tr>
							<th align="center">STT</th>
							<th>Tên sinh viên</th>
							<th>Tên lớp gặp vấn đề</th>
							
							<th>Khắc phục</th>

						  </tr>
						  </thead>

						  <tbody>
						  <?php $stt=1; ?>

							@foreach($thongtin3 as $item)
							  <tr class="even pointer">
								<td align="center" class=" ">{!! $stt++ !!}</td>
								<td align="" class=" ">{{ $item->masv }}</td>
								<td align="" class=" ">{{ $item->tenlop }}</td>
								
								
								<td>
								<div class="row">
									<a href="/admincp/them-sinh-vien-lhp/{{ $item->idlop }}"><button class="btn btn-success">Khắc phục</button></a>
								</div>
								</td>
								
							
							  </tr>
							 @endforeach

						  </tbody>
						</table>
					</div>
					
					<div class="x_title">
					
                        <h2>Danh sách sv đăng ký HOCPHAN_ID = 0</h2>
						
					
                    </div>
                    <div class="x_content">
						<table  class="table table-striped jambo_table bulk_action">
						  <thead>
						  <tr>
							<th align="center">STT</th>
							<th>Tên sinh viên</th>
							<th>Tên lớp gặp vấn đề</th>
							
							<th>Khắc phục</th>

						  </tr>
						  </thead>

						  <tbody>
						  <?php $stt=1; ?>

							@foreach($thongtin3b as $item)
							  <tr class="even pointer">
								<td align="center" class=" ">{!! $stt++ !!}</td>
								<td align="" class=" ">{{ $item->masv }}</td>
								<td align="" class=" ">{{ $item->tenlop }}</td>
								
								
								<td>
								<div class="row">
									<a href="/admincp/them-sinh-vien-lhp/{{ $item->idlop }}"><button class="btn btn-success">Khắc phục</button></a>
								</div>
								</td>
								
							
							  </tr>
							 @endforeach

						  </tbody>
						</table>
					</div>
					
					
					
					<div class="x_title">
					
                        <h2>Danh sách sv đăng ký có HOCPHAN_ID bị nhầm ở table_sv và table_HP</h2>
						
					
                    </div>
                    <div class="x_content">
						<table  class="table table-striped jambo_table bulk_action">
						  <thead>
						  <tr>
							<th align="center">STT</th>
							<th>Mã sinh viên</th>
							<th>Tên lớp gặp vấn đề</th>
							<th>Khắc phục</th>

						  </tr>
						  </thead>

						  <tbody>
					<?php $stt=1; ?>
					@foreach($thongtin4 as $t)
						<tr>
							<td>{{ $stt++ }}</td>
							<td>{{ $t->masv }}</td>
							<td>{{ $t->tenlop }}</td>
							<td><b>Table: SVlophocphan_id:</b> {{ $t->svlhp_id }}<br/><b>hocphan_ID cần sửa là </b>{{ $t->id_hocphan }}</td>
						</tr>
					@endforeach
					
					
						  </tbody>
						</table>
					</div>
					
					
				</div>
				</div>
				
        <!-- /top tiles -->
    </div>
    <!-- /page content -->
    
@stop