@extends('sv.sv_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h3>BIÊN BẢN HỌP LỚP CHI TIẾT</h3>
		<div class="d-flex justify-content-end "style="text-align:right">
				
					 <a href="{{route('sv.hoplop.suabienban', ['id' => $data->id])}}" class="delete" title="Sửa biên bản" data-toggle="tooltip"><button class="btn btn-warning">Sửa biên bản họp lớp</button></a>
					 <a href="{{route('sv.hoplop.inrenluyen', ['id' => $data->id])}}" class="delete" title="In biên bản họp lớp đánh giá rèn luyện" data-toggle="tooltip"><button class="btn btn-primary">In biên bản rèn luyện</button></a>
					
			</div>
			</h3>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
    <div class="row mb-3">
	
        <div class="col-md-4">
            <div class="bg-white p-3 mb-3">
				<div class="alert alert-warning">
				  <h6><i class="fa fa-info-circle mr-2"></i>Thông tin biên bản</h6>
				</div>
                 
                <hr/>
                <div class="row ml-3">
                    <div class="col-md-2"><h6>Lớp SH</h6></div>
                    <div class="col-md-4">{{$data->tenlop}}</div>
               
			   
                    <div class="col-md-2"><h6>Tháng</h6></div>
                    <div class="col-md-4">{{$data->thang}}</div>
                    
                </div
                ><div class="row ml-3">
				
					<div class="col-md-2"><h6>Năm học</h6></div>
                    <div class="col-md-4">{{$data->nambatdau."-".$data->namketthuc}}</div>
                    <div class="col-md-2"><h6>Học kỳ</h6></div>
                    <div class="col-md-4">{{$data->hocky}}</div>
               
                </div>
                <div class="row ml-3">
                    <div class="col-md-2"><h6>Thời gian họp</h6></div>
                    <div class="col-md-4">{{$data->thoigianhop}}</div>
                <!--
                    <div class="col-md-2"><h6>Thời gian nộp</h6></div>
                    <div class="col-md-4">{{$data->created_at}}</div>
					-->
                </div>
            </div>
            <div class="bg-white p-3 mb-3">
                <h6><i class="fa fa-user-check mr-2"></i>Thành phần tham dự</h6>
                <hr/>
				<?php 
				if ($cansu != null){
					foreach($cansu as $item){
						if ($item == null) continue;
				?>
                
                    <div class="row ml-3">
                        <div class="col-md-4"><h6>{{$item->chucvu}}</h6></div>
                        <div class="col-md-8"><img src="https://daotao.vku.udn.vn/uploads/sinhvien/{!! $item->masv  !!}.jpg" style="object-fit: cover;width: 32px;height: 32px; border-radius: 999px;margin-right: 16px" alt="">{{$item->hodem." ".$item->ten}}</div>
                    </div>
                
				<?php 
					}
				} ?>
            </div>
            
			<br/>
            <div class="alert alert-warning">
				  <h6><i class="fa fa-info-circle mr-2"></i>Thông tin điểm danh</h6>
				</div>
                
				Sinh viên vắng: <?php
				$count = DB::select("SELECT a.id, a.masv, b.hodem, b.ten FROM table_lopsh_diemdanh AS a, table_sinhvien AS b WHERE a.hoplop_id = ? AND a.masv = b.masv", [$id]);
				if (count($count) == 0) echo "0";
				else {
					echo "<span style='color: red'>".count($count)."</span><hr/>";
					foreach ($count as $c){
						?>
						- Mã SV <?php echo $c->masv;?> - <?php echo $c->hodem;?> <?php echo $c->ten;?> <br/>
						<?php
					}
				} ?>
				<br/>
				<center><a href="/sv/hoplop/diemdanh/<?php echo $id;?>"><button class="btn btn-primary">Điểm danh họp lớp</button></a></center>
                <hr/>
        </div>

        <div class="col-md-8">
            <div class="bg-white p-3 pr-6 mb-3">
				<div class="alert alert-success">
				  <h6><i class="fa fa-file-alt mr-2"></i>Nội dung thực hiện</h6>
				</div>
                
                <hr/>
                <div class="row hoplop-content">
                    <div class="col-md-12"><h4><b>1. Chương trình họp</b></h4></div>
                    <div class="col-md-12 mb-2 ml-3 border-bottom">{!! $data->chuongtrinh !!}</div>
                </div>
                <div class="row hoplop-content">
                    <div class="col-md-12"><h4><b>2. Nội dung triển khai</b></h4></div>
                    <div class="col-md-12 mb-2 ml-3 border-bottom">{!! $data->noidung !!}</div>
                </div>
                <div class="row hoplop-content">
                    <div class="col-md-12"><h4><b>3. Thảo luận và góp ý</b></h4></div>
                    <div class="col-md-12 mb-2 ml-3 border-bottom">{!! $data->gopy ? $data->gopy : "Không có góp ý" !!}</div>
                </div>
                <div class="row hoplop-content">
                    <div class="col-md-12"><h4><b>4. Góp ý của GVCN</b></h4></div>
                    <div class="col-md-12 mb-2 ml-3 border-bottom">{!! $data->gvcn_nhanxet ? $data->gvcn_nhanxet : "Không có góp ý" !!}</div>
                </div>
            </div>
            <div class="bg-white p-3 pr-6 mb-3">
			
				  <h4><b>5.<i class="fa fa-comment-dots mr-2"></i> Kiến nghị họp lớp (gửi Khoa, Phòng cấp trên xử lý)</h4>
			
                <hr/>
				<div class="row">
					<div class="col-md-6">
						<h4><u>5.1. Ý kiến</u></h4>
						<div class="phan-hoi-info pl-3 mb-3">
							@if($data->phanhoi != null)
								<a href="javascript:void(0)" id="btn_suaphanhoi" class="trang-thai-badge trang-thai-badge-open bg-primary text-white"><i class="fa fa-edit mr-1"></i> Sửa kiến nghị</a>
							@else
								<div class="trang-thai-badge trang-thai-badge-close">
									<span style="color:red">Lớp chưa có ý kiến phản hồi với Khoa, Phòng Chức năng, Nhà trường</span>
								</div>
							@endif
							<div class="lop">
								{{$data->thoigianphanhoi != null ? \Carbon\Carbon::make($data->thoigianphanhoi)->diffForHumans() : ""}}
							</div>
						</div>
						<div class="row hoplop-content" id="phanhoi_text">
							
							<div class="col-md-12 mb-2 ml-3">
								{!! $data->phanhoi ? $data->phanhoi : "Không có phản hồi!" !!}
							</div>
						</div>
						@if(!$data->phanhoi)
							<form id="form_phanhoi" method="post" action="{{route('ad.hoplop.phanhoi', ['id' => $data->id])}}" class="row ml-3 mb-3">
								{{csrf_field()}}
								<div class="col-12 mb-3 border p-3 rounded">
									<h6><i class="fa fa-edit mr-2"></i> Phản hồi</h6>
									<textarea name="phanhoi" id="phanhoi" class="form-control" rows="5">{!! $data->phanhoi !!}</textarea>
									<button class="btn btn-primary btn-sm mt-3"><i class="fa fa-save mr-2"></i> Lưu phản hồi</button>
								</div>
							</form>
						@endif
						<form id="form_suaphanhoi" method="post" action="{{route('ad.hoplop.phanhoi', ['id' => $data->id])}}" class="row ml-3 mb-3">
							{{csrf_field()}}
							<div class="col-12 mb-3 border p-3 rounded">
								<h6><i class="fa fa-edit mr-2"></i> Sửa phản hồi</h6>
								<textarea name="phanhoi" id="suaphanhoi" class="form-control" rows="5">{!! $data->phanhoi !!}</textarea>
								<button class="btn btn-primary btn-sm mt-3"><i class="fa fa-save mr-2"></i> Sửa phản hồi</button>
							</div>
						</form>
					</div>
					<div class="col-md-6">
						<h4><u>5.2. Phản hồi</u></h4>
						<h4><i>5.2.1 Phản hồi từ Khoa</i></h4>
						<h4><i>5.2.2 Phản hồi từ các Phòng chức năng</i></h4>
						
					</div>
				
				</div>
            </div>
            <!-- Xác nhận -->
			<br/>
            <div class="bg-white p-3">
			<div class="alert alert-success">
				  <h6><i class="fa fa-file-alt mr-2"></i>Tình trạng xác nhận họp lớp</h6>
				</div>
                <div class="row">
				    <div class="col-md-6">
                        @if($data->xacnhan_loptruong)
                            <div class="text-center" style="font-size: 32px"><i class="fa fa-check-circle" style="color: #008000"></i></div>
                            <div class="text-center">Ban cán sự: Đã duyệt
							@if($data->xacnhan_khoa != 1)
								<?php if ($cansu != null && $cansu[0]->masv == $ttSv->masv){?>
								<br/>
							<a href="{{route('sv.hoplop.xacnhan', ['id' => $data->id, 'role' => 'loptruong'])}}" class="btn btn-sm btn-danger w-100"><i class="fa fa-times-circle mr-2"></i> Thực hiện huỷ xác nhận</a><br/>
								<?php } ?>
							@endif
						</div>
                        @else
                            <div class="text-center" style="font-size: 32px"><i class="fa fa-times-circle"></i></div>
                            <div class="text-center">Ban cán sự: Chưa duyệt
							@if($data->xacnhan_khoa != 1)
							<?php if ($cansu != null && $cansu[0]->masv == $ttSv->masv){?>	
							<br/>
							<a href="{{route('sv.hoplop.xacnhan', ['id' => $data->id, 'role' => 'loptruong'])}}" class="btn btn-sm btn-primary w-100"><i class="fa fa-check-circle mr-2"></i> Thực hiện xác nhận</a><br/>
							<?php } ?>
							@endif
							</div>
                        @endif
                    </div>
					
					 <div class="col-md-6">
                        @if($data->xacnhan_bithu)
                            <div class="text-center" style="font-size: 32px"><i class="fa fa-check-circle" style="color: #008000"></i></div>
                            <div class="text-center">Ban chấp hành: Đã duyệt
							@if($data->xacnhan_khoa != 1)
								
								<?php if ($cansu != null && count($cansu) > 3 && $cansu[3] != null && $cansu[3]->masv == $ttSv->masv){?>	
								<br/>
							<a href="{{route('sv.hoplop.xacnhan', ['id' => $data->id, 'role' => 'bithu'])}}" class="btn btn-sm btn-danger w-100"><i class="fa fa-times-circle mr-2"></i> Thực hiện huỷ xác nhận</a><br/>
								<?php } ?>
							@endif
						</div>
                        @else
                            <div class="text-center" style="font-size: 32px"><i class="fa fa-times-circle"></i></div>
                            <div class="text-center">Ban chấp hành: Chưa duyệt
							@if($data->xacnhan_khoa != 1)
									<?php 
								
								if ($cansu != null && count($cansu) > 3 && $cansu[3] != null && $cansu[3]->masv == $ttSv->masv){?>	
							<br/>
							<a href="{{route('sv.hoplop.xacnhan', ['id' => $data->id, 'role' => 'bithu'])}}" class="btn btn-sm btn-primary w-100"><i class="fa fa-check-circle mr-2"></i> Thực hiện xác nhận</a><br/>
									<?php } ?>
							@endif
							</div>
                        @endif
                    </div>
					
                 
                </div>
              
				
				<div class="alert alert-success">
				  <h6><i class="fa fa-file-alt mr-2"></i>Tình trạng xác nhận của GVCN và đơn vị chức năng</h6>
				</div>
					 <div class="col-md-4">
                        @if($data->xacnhan_gvcn)
                            <div class="text-center" style="font-size: 32px"><i class="fa fa-check-circle" style="color: #008000"></i></div>
                            <div class="text-center">GVCN: Đã duyệt</div>
                        @else
                            <div class="text-center" style="font-size: 32px"><i class="fa fa-times-circle"></i></div>
                            <div class="text-center">GVCN: Chưa duyệt</div>
                        @endif
                    </div>
                    <div class="col-md-4">
                        @if($data->xacnhan_khoa)
                            <div class="text-center" style="font-size: 32px"><i class="fa fa-check-circle" style="color: #008000"></i></div>
                            <div class="text-center">Khoa: Đã duyệt</div>
                        @else
                            <div class="text-center" style="font-size: 32px"><i class="fa fa-times-circle"></i></div>
                            <div class="text-center">Khoa: Chưa duyệt</div>
                        @endif
                    </div>
                    <div class="col-md-4">
                        @if($data->xacnhan_ctsv)
                            <div class="text-center" style="font-size: 32px"><i class="fa fa-check-circle" style="color: #008000"></i></div>
                            <div class="text-center">CTSV: Đã duyệt</div>
                        @else
                            <div class="text-center" style="font-size: 32px"><i class="fa fa-times-circle"></i></div>
                            <div class="text-center">CTSV: Chưa duyệt</div>
                        @endif
                    </div>
                   

                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
    </div>
     <script>
       
			$('#form_suaphanhoi').hide();
        $('#btn_suaphanhoi').click(function (){
            $('#form_suaphanhoi').show();
            $('#btn_suaphanhoi').hide();
            $('#phanhoi_text').hide();
        })
    </script>
@endsection