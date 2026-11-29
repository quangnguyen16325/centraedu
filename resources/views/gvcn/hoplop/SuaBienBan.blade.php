@extends(session()->get('emailctsv') != "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h3>Sửa biên bản họp lớp tháng {{(int) $data->thang}} của lớp  <?php
		$lop = DB::select("SELECT * FROM table_lopsh WHERE id = ?", [$data->lopsh]);
		echo $lop[0]->tenlop;
		?> </h3>
       
					
        </h3>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
    <form method="post" action="{{route('gvcn.hoplop.suabienban.update', ['id' => $data->id])}}" class="row mb-3">
        {{ csrf_field() }}
        <div class="col-md-3">
				
            <div class="bg-white p-3 mb-3">
                <div class="alert alert-warning">
				  <h6><i class="fa fa-file-alt mr-2"></i>Thông tin biên bản</h6>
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
                    <div class="col-md-6">
                        <h6>Thời gian họp</h6></div>
                    <div class="col-md-6">
                        {{$data->thoigianhop}}
                    </div>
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
                        <div class="col-md-8"><img src="<?php echo env('CDN_URL');?>/sinhvien/{!! $item->masv  !!}.jpg" style="object-fit: cover;width: 32px;height: 32px; border-radius: 999px;margin-right: 16px" alt="">{{$item->hodem." ".$item->ten}}</div>
                    </div>
                
				<?php 
					}
				} ?>
            </div>
            <div class="bg-white p-3 mb-3">
                <h6><i class="fa fa-file-signature mr-2"></i>Thông tin điểm danh</h6>
                <hr/>
				 <br/> 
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
				<a href="/sv/hoplop/diemdanh/<?php echo $id;?>"><button class="btn btn-primary">Điểm danh họp lớp</button></a>
               
            </div>
        </div>

        <div class="col-md-9">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="bg-white p-3 pr-6 mb-3">
				<div class="alert alert-success">
				  <h6><i class="fa fa-file-alt mr-2"></i>Nội dung thực hiện</h6>
				</div>
                
                <hr/>
                <div class="row hoplop-content">
                    <div class="col-md-12"><h4>1. Chương trình họp</h4></div>
                    <div class="col-md-12 mb-2 ml-3">
                        <textarea id="chuongtrinh" name="chuongtrinh" cols="40" rows="5" class="form-control">{{$data->chuongtrinh}}</textarea>
                    </div>
                </div>
                <div class="row hoplop-content">
                    <div class="col-md-12"><h4>2. Nội dung triển khai</h4></div>
                    <div class="col-md-12 mb-2 ml-3">
                        <textarea id="noidung" name="noidung" cols="40" rows="5" class="form-control">{{$data->noidung}}</textarea>
                    </div>
                </div>
                <div class="row hoplop-content">
                    <div class="col-md-12"><h4>3. Thảo luận và góp ý</h4></div>
                    <div class="col-md-12 mb-2 ml-3">
                        <textarea id="gopy" name="gopy" cols="40" rows="5" class="form-control">{{$data->gopy}}</textarea>
                    </div>
                </div>
                <div class="row hoplop-content">
                    <div class="col-md-12"><h4>4. Góp ý của GVCN</h4></div>
                    <div class="col-md-12 mb-2 ml-3">
                        <textarea id="gvcn_nhanxet" name="gvcn_nhanxet" cols="40" rows="5" class="form-control">{{$data->gvcn_nhanxet}}</textarea>
                    </div>
                </div>
				
					
                <div class="row p-3" style="text-align:center">
                    <button type="submit" class="btn-lg btn btn-primary w-100 ">SỬA BIÊN BẢN</button>
                </div>
				
				</form>
				<br/>
				<div class="alert alert-success">
				  <h6><i class="fa fa-file-alt mr-2"></i>Kiến nghị của lớp</h6>
				</div>
				<div class="row">
					<div class="col-md-6">
						<h4><u>5.1. Ý kiến</u></h4>
						<div class="phan-hoi-info pl-3 mb-3">
							@if($data->phanhoi != null)
								<a href="javascript:void(0)" id="btn_suaphanhoi" class="btn trang-thai-badge trang-thai-badge-open bg-primary text-white"><i class="fa fa-edit mr-1"></i> Sửa kiến nghị</a>
							@else
								<div class="trang-thai-badge trang-thai-badge-close">
									<span style="color:red">Lớp chưa có ý kiến kiến nghị với Khoa, Phòng Chức năng, Nhà trường</span>
								</div>
							@endif
							<div class="lop">
								{{$data->thoigianphanhoi != null ? \Carbon\Carbon::make($data->thoigianphanhoi)->diffForHumans() : ""}}
							</div>
						</div>
						<div class="row hoplop-content" id="phanhoi_text">
							
							<div class="col-md-12 mb-2 ml-3">
								{!! $data->phanhoi ? $data->phanhoi : "Không có kiến nghị!" !!}
							</div>
						</div>
						@if(!$data->phanhoi)
							<form id="form_phanhoi" method="post" action="{{route('ad.hoplop.phanhoi', ['id' => $data->id])}}" class="row ml-3 mb-3">
								{{csrf_field()}}
								<div class="col-12 mb-3 border p-3 rounded">
									<h6><i class="fa fa-edit mr-2"></i> Kiến nghị</h6>
									<textarea name="phanhoi" id="phanhoi" class="form-control" rows="5">{!! $data->phanhoi !!}</textarea>
									<button class="btn btn-primary btn-sm mt-3"><i class="fa fa-save mr-2"></i> Lưu kiến nghị</button>
								</div>
							</form>
						@endif
						<form id="form_suaphanhoi" method="post" action="{{route('ad.hoplop.phanhoi', ['id' => $data->id])}}" class="row ml-3 mb-3">
							{{csrf_field()}}
							<div class="col-12 mb-3 border p-3 rounded">
								<h6><i class="fa fa-edit mr-2"></i> Sửa kiến nghị</h6>
								<textarea name="phanhoi" id="suaphanhoi" class="form-control" rows="5">{!! $data->phanhoi !!}</textarea>
								<button class="btn btn-primary btn-sm mt-3"><i class="fa fa-save mr-2"></i> Sửa kiến nghị</button>
							</div>
						</form>
					</div>
					<div class="col-md-6">
						<h4><u>5.2. Phản hồi</u></h4>
						<h4><i>5.2.1 Phản hồi từ Khoa</i></h4>
						<h4><i>5.2.2 Phản hồi từ các Phòng chức năng</i></h4>
						
					</div>
				
				</div
            </div>
        </div>
    












    ///
{{--    <div class="row">--}}
{{--        <div class="col-md-12">--}}
{{--            <div class="x_panel">--}}
{{--                <div class="x_title">--}}
{{--                    <h5>Sửa biên bản họp lớp tháng {{(int) $data->thang}}</h5>--}}
{{--                    <div class="clearfix"></div>--}}
{{--                </div>--}}
{{--                <div class="x_content">--}}
{{--                    <form method="post" action="{{route('sv.hoplop.suabienban.update', ['id' => $data->id])}}">--}}
{{--                        {{ csrf_field() }}--}}
{{--                        <div class="form-group row">--}}
{{--                            <label for="thoigianhop" class="col-3 col-form-label">Thời gian họp</label>--}}
{{--                            <div class="col-9">--}}
{{--                                <div class="input-group">--}}
{{--                                    <div class="input-group-prepend">--}}
{{--                                        <div class="input-group-text">--}}
{{--                                            <i class="fa fa-calendar"></i>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    <input id="thoigianhop" name="thoigianhop" type="datetime-local" class="form-control" value="{{Carbon\Carbon::make($data->thoigianhop)->format('Y-m-d')."T".Carbon\Carbon::make($data->thoigianhop)->format('h:s')}}">--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="form-group row">--}}
{{--                            <label for="diadiem" class="col-3 col-form-label">Địa điểm</label>--}}
{{--                            <div class="col-9">--}}
{{--                                <input id="diadiem" name="diadiem" placeholder="Địa điểm họp" type="text" class="form-control" value="{{$data->diadiem}}">--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="form-group row">--}}
{{--                            <label for="chuongtrinh" class="col-3 col-form-label">Chương trình cuộc họp</label>--}}
{{--                            <div class="col-9">--}}
{{--                                <textarea id="chuongtrinh" name="chuongtrinh" cols="40" rows="5" required="required" class="form-control"> {{$data->chuongtrinh}}</textarea>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="form-group row">--}}
{{--                            <label for="noidung" class="col-3 col-form-label">Nội dung triển khai</label>--}}
{{--                            <div class="col-9">--}}
{{--                                <textarea id="noidung" name="noidung" cols="40" rows="5" required="required" class="form-control">{{$data->noidung}}</textarea>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="form-group row">--}}
{{--                            <label for="gopy" class="col-3 col-form-label">Nội dung góp ý</label>--}}
{{--                            <div class="col-9">--}}
{{--                                <textarea id="gopy" name="gopy" cols="40" rows="5" class="form-control">{{$data->gopy}}</textarea>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="form-group row">--}}
{{--                            <label for="nhanxet_gvcn" class="col-3 col-form-label">Giảng viên chủ nhiệm nhận xét</label>--}}
{{--                            <div class="col-9">--}}
{{--                                <textarea id="nhanxet_gvcn" name="nhanxet_gvcn" cols="40" rows="5" class="form-control">{{$data->gvcn_nhanxet}}</textarea>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <div class="form-group row">--}}
{{--                            <div class="offset-3 col-9">--}}
{{--                                <button name="submit" type="submit" class="btn btn-primary">Cập nhật</button>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </form>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

    <script src="https://cdn.ckeditor.com/ckeditor5/28.0.0/classic/ckeditor.js"></script>
    <script>
        ClassicEditor
            .create( document.querySelector('#chuongtrinh' ) )
            .catch( error => {
                console.error( error );
            } );
        ClassicEditor
            .create( document.querySelector( '#noidung' ) )
            .catch( error => {
                console.error( error );
            } );
        ClassicEditor
            .create( document.querySelector( '#gopy' ) )
            .catch( error => {
                console.error( error );
            } );
        ClassicEditor
            .create( document.querySelector( '#gvcn_nhanxet' ) )
            .catch( error => {
                console.error( error );
            } );
			
			ClassicEditor
            .create( document.querySelector( '#suaphanhoi' ) )
            .catch( error => {
                console.error( error );
            } );
			ClassicEditor
            .create( document.querySelector( '#phanhoi' ) )
            .catch( error => {
                console.error( error );
            } );
			
			  $('#form_suaphanhoi').hide();
        $('#btn_suaphanhoi').click(function (){
            $('#form_suaphanhoi').show();
            $('#btn_suaphanhoi').hide();
            $('#phanhoi_text').hide();
        })
    </script>
	<script>
	$(function() {
		$(".side-menu li:nth-child(2) ul").show();
		$(".side-menu li:nth-child(2) ul li:nth-child(2)").addClass("current-page");
	});
	</script>
@endsection
