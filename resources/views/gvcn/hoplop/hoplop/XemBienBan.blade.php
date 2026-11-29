@extends('sv.sv_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h3>BIÊN BẢN CHI TIẾT
       
					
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
                    <div class="col-md-6"><h6>Lớp sinh hoạt</h6></div>
                    <div class="col-md-6">{{$data->tenlop}}</div>
                </div>
                <div class="row ml-3">
                    <div class="col-md-6"><h6>Năm học</h6></div>
                    <div class="col-md-6">{{$data->nambatdau."-".$data->namketthuc}}</div>
                </div
                ><div class="row ml-3">
                    <div class="col-md-6"><h6>Học kỳ</h6></div>
                    <div class="col-md-6">{{$data->hocky}}</div>
                </div>
                <div class="row ml-3">
                    <div class="col-md-6"><h6>Tháng</h6></div>
                    <div class="col-md-6">{{$data->thang}}</div>
                </div>
                <div class="row ml-3">
                    <div class="col-md-6"><h6>Thời gian họp</h6></div>
                    <div class="col-md-6">{{$data->thoigianhop}}</div>
                </div>
                <div class="row ml-3">
                    <div class="col-md-6"><h6>Thời gian nộp</h6></div>
                    <div class="col-md-6">{{$data->created_at}}</div>
                </div>
            </div>
            <div class="bg-white p-3 mb-3">
                <h6><i class="fa fa-user-check mr-2"></i>Thành phần tham dự</h6>
                <hr/>
				<?php 
				if ($cansu != null){
					foreach($cansu as $item){
						
				?>
                
                    <div class="row ml-3">
                        <div class="col-md-4"><h6>{{$item->chucvu}}</h6></div>
                        <div class="col-md-8"><img src="<?php echo env('CDN_URL');?>/sinhvien/{!! $item->masv  !!}.jpg" style="object-fit: cover;width: 32px;height: 32px; border-radius: 999px;margin-right: 16px" alt="">{{$item->hodem." ".$item->ten}}</div>
                    </div>
                
				<?php 
					}
				} ?>
            </div>
            <div class="bg-white p-3 mb-3">
                <h6><i class="fa fa-file-signature mr-2"></i>Xác nhận</h6>
                <hr/>
                <div class="row ml-3">
                    <div class="col-md-6"><h6>Lớp trưởng</h6></div>
                    <div class="col-md-6">
					 @if($data->xacnhan_loptruong)  <b>đã xác nhận</b> <i class="fa fa-check-circle"></i> @else <i class="fa fa-times-circle"></i>  <b style="color: red"> chưa xác nhận</b> @endif
					@if($data->xacnhan_khoa != 1)
						<?php
						if ($cansu != null && $cansu[0]->masv == $ttSv->masv){
							if(!$data->xacnhan_loptruong){
							?>
							<a href="{{route('sv.hoplop.xacnhan', ['id' => $data->id, 'role' => 'loptruong'])}}" class="btn btn-sm btn-primary w-100"><i class="fa fa-check-circle mr-2"></i> Thực hiện xác nhận</a>
							<?php
							}else{
							?>
							<a href="{{route('sv.hoplop.xacnhan', ['id' => $data->id, 'role' => 'loptruong'])}}" class="btn btn-sm btn-danger w-100"><i class="fa fa-times-circle mr-2"></i> Thực hiện huỷ xác nhận</a>
							<?php							
							}
						}
						?>
                        @endif
					</div>
                </div>
                <div class="row ml-3">
                    <div class="col-md-6"><h6>Bí thư </h6></div>
                    <div class="col-md-6">
					@if($data->xacnhan_bithu)   <b>đã xác nhận</b> <i class="fa fa-check-circle"></i> @else <i class="fa fa-times-circle"></i><b style="color: red"> chưa xác nhận</b> @endif
					@if($data->xacnhan_khoa != 1)
						<?php
						if ($cansu != null && $cansu[3]->masv == $ttSv->masv){
							if(!$data->xacnhan_bithu){
							?>
							<a href="{{route('sv.hoplop.xacnhan', ['id' => $data->id, 'role' => 'bithu'])}}" class="btn btn-sm btn-primary w-100"><i class="fa fa-check-circle mr-2"></i> Thực hiện xác nhận</a>
							<?php
							}else{
							?>
							<a href="{{route('sv.hoplop.xacnhan', ['id' => $data->id, 'role' => 'bithu'])}}" class="btn btn-sm btn-danger w-100"><i class="fa fa-times-circle mr-2"></i> Thực hiện huỷ xác nhận</a>
							<?php							
							}
						}
						?>
                        @endif
					
					</div>
                </div>
                <div class="row ml-3">
                    <div class="col-md-6"><h6>GVCN</h6></div>
                    <div class="col-md-6">@if($data->xacnhan_gvcn) <i class="fa fa-check-circle"></i> @else <i class="fa fa-times-circle"></i> @endif</div>
                </div>
                
            </div>
            <div class="bg-white p-3 mb-3">
                <h6><i class="fa fa-file-signature mr-2"></i>Thông tin điểm danh</h6>
                <hr/>
            </div>
        </div>

        <div class="col-md-8">
            <div class="bg-white p-3 pr-6 mb-3">
				<div class="alert alert-success">
				  <h6><i class="fa fa-file-alt mr-2"></i>Nội dung thực hiện</h6>
				</div>
                
                <hr/>
                <div class="row hoplop-content">
                    <div class="col-md-12"><h6>Chương trình họp</h6></div>
                    <div class="col-md-12 mb-2 ml-3 border-bottom">{!! $data->chuongtrinh !!}</div>
                </div>
                <div class="row hoplop-content">
                    <div class="col-md-12"><h6>Nội dung triển khai</h6></div>
                    <div class="col-md-12 mb-2 ml-3 border-bottom">{!! $data->noidung !!}</div>
                </div>
                <div class="row hoplop-content">
                    <div class="col-md-12"><h6>Thảo luận và góp ý</h6></div>
                    <div class="col-md-12 mb-2 ml-3 border-bottom">{!! $data->gopy ? $data->gopy : "Không có góp ý" !!}</div>
                </div>
                <div class="row hoplop-content">
                    <div class="col-md-12"><h6>Góp ý của GVCN</h6></div>
                    <div class="col-md-12 mb-2 ml-3 border-bottom">{!! $data->gvcn_nhanxet ? $data->gvcn_nhanxet : "Không có góp ý" !!}</div>
                </div>
            </div>
            <div class="bg-white p-3 pr-6 mb-3">
                <h6><i class="fa fa-comment-dots mr-2"></i>Phản hồi từ nhà trường</h6>
                <hr/>
                <div class="phan-hoi-info pl-3">
                    @if($data->phanhoi != null)
                        <div class="trang-thai-badge trang-thai-badge-open">
                            Đã phản hồi
                        </div>
                    @else
                        <div class="trang-thai-badge trang-thai-badge-close">
                            Chờ phản hồi
                        </div>
                    @endif
                    <div class="lop">
                        {{$data->thoigianphanhoi != null ? \Carbon\Carbon::make($data->thoigianphanhoi)->diffForHumans() : ""}}
                    </div>
                </div>
                <div class="row hoplop-content">
                    <div class="col-md-12"><h6>Nội dung phản hồi</h6></div>
                    <div class="col-md-12 mb-2 ml-3">{!! $data->phanhoi ? $data->phanhoi : "Không có phản hồi!" !!}</div>
                </div>
            </div>
            <!-- Xác nhận -->
            <div class="bg-white p-3">
                <h6><i class="fa fa-signature mr-2"></i>Xác nhận</h6>
                <hr/>
                <div class="row">
                    <div class="col-md-4">
                        @if($data->xacnhan_khoa)
                            <div class="text-center" style="font-size: 32px"><i class="fa fa-check-circle"></i></div>
                            <div class="text-center">Khoa: Đã duyệt</div>
                        @else
                            <div class="text-center" style="font-size: 32px"><i class="fa fa-times-circle"></i></div>
                            <div class="text-center">Khoa: Chưa duyệt</div>
                        @endif
                    </div>
                    <div class="col-md-4">
                        @if($data->xacnhan_ctsv)
                            <div class="text-center" style="font-size: 32px"><i class="fa fa-check-circle"></i></div>
                            <div class="text-center">CTSV: Đã duyệt</div>
                        @else
                            <div class="text-center" style="font-size: 32px"><i class="fa fa-times-circle"></i></div>
                            <div class="text-center">CTSV: Chưa duyệt</div>
                        @endif
                    </div>
                    <div class="col-md-4">
                        @if($data->xacnhan_bgh)
                            <div class="text-center" style="font-size: 32px"><i class="fa fa-check-circle"></i></div>
                            <div class="text-center">BGH: Đã duyệt</div>
                        @else
                            <div class="text-center" style="font-size: 32px"><i class="fa fa-times-circle"></i></div>
                            <div class="text-center">BGH: Chưa duyệt</div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
    </div>
    
@endsection