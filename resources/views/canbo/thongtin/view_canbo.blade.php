@extends('gv.master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Xem Thông tin cán bộ</h2>

            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <br />
            @include('gv.blocks.error')
			<div class="row">
			<div class="col-md-6">
            <form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="" method="POST"  enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{!! csrf_token() !!}">
				
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="giaotrinh">Hình<span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                         <img src="<?php 
						 
							$hinh = str_replace("@vku.udn.vn", "", $gv->email);
							echo "https://vku.udn.vn/uploads/cocau/".$hinh.".png";
							?>" style="width:300px !important" class="img-circle profile_img"/>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="giaotrinh">Họ đệm <span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" disabled id="ho-dem" name="hodem" required="required" class="form-control col-md-7 col-xs-12" value="{!! old('hodem',isset($gv) ? $gv->hodem : null) !!}" />
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="ten">Tên<span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" disabled id="ten" name="ten" required="required" class="form-control col-md-7 col-xs-12" value="{!! old('ten',isset($gv) ? $gv->ten : null) !!}">
                    </div>
                </div>
                <!-- editor -->

                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="ten">Đơn vị<span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <select disabled name="donvi" class="donvi select2_single form-control">
                            
                          @foreach ($dsDv as $item)
                            @if($gv->donvi_id == $item['id'])
                                 <option value="{!! $item['id'] !!}" selected="selected">
                                {!! $item['tendonvi'] !!}
                            </option>
                            @else
                            <option value="{!! $item['id'] !!}">
                              {!! $item['tendonvi'] !!}
                            </option>
                            @endif
                          @endforeach
                        </select>
                    </div>
                </div>
                <!-- editor -->

                <div class="form-group">
                    <label for="mota" class="control-label col-md-3 col-sm-3 col-xs-12">Username<span class="required">*</span></label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input disabled  type="text" id="username" name="username" required="required" class="form-control col-md-7 col-xs-12" value="{!! old('username',isset($gv) ? $gv->username : null) !!}">
                    </div>
                </div>

                <!-- end editor -->

                <div class="form-group">
                    <label for="files" class="control-label col-md-3 col-sm-3 col-xs-12">Chức danh<span class="required">*</span></label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input disabled  type="text" id="chucdanh" name="chucdanh" required="required" class="form-control col-md-7 col-xs-12" value="{!! old('chucdanh',isset($gv) ? $gv->chucdanh : null) !!}">
                    </div>
                </div>

                <!-- end editor -->

                <div class="form-group">
                    <label for="files" class="control-label col-md-3 col-sm-3 col-xs-12">Điện thoại<span class="required">*</span></label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input disabled type="text" id="phone" name="phone" required="required" class="form-control col-md-7 col-xs-12" value="{!! old('phone',isset($gv) ? $gv->phone : null) !!}">
                    </div>
                </div>

                <div class="form-group">
                    <label for="email" class="control-label col-md-3 col-sm-3 col-xs-12">Email<span class="required">*</span></label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input disabled type="email" id="email" name="email" required="required" class="form-control col-md-7 col-xs-12" value="{!! old('email',isset($gv) ? $gv->email : null) !!}">
                    </div>
                </div>
				<div class="form-group">
                    <label for="email" class="control-label col-md-3 col-sm-3 col-xs-12">scv.udn.vn LINK<span class="required">*</span></label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input disabled type="email" id="email" name="email" required="required" class="form-control col-md-7 col-xs-12" value="{!! old('scv',isset($gv) ? $gv->scv : null) !!}">
                    </div>
                </div>
				<div class="form-group">
                    <label for="email" class="control-label col-md-3 col-sm-3 col-xs-12">Scholar Google LINK<span class="required">*</span></label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input disabled type="email" id="email" name="email" required="required" class="form-control col-md-7 col-xs-12" value="{!! old('scholar',isset($gv) ? $gv->scholar : null) !!}">
                    </div>
                </div>

                <div class="ln_solid"></div>
                <div class="form-group">
                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                        <a href="<?php echo route('canbo.editcanbo',$gv->id);?>"><button type="button" class="btn btn-success">Yêu cầu thay đổi</button></a>
						<?php
						if (session()->get('emailadmin') != null){
							?>
							<a target="_blank" href="/admincp/doi?email=<?php echo $gv->email;?>"><button type="button" class="btn btn-primary">Nhập vai</button></a>
							<?php
						}
						?>
						<a target="_blank" href="https://hrm.udn.vn"><button type="button" class="btn btn-primary">Yêu cầu thay đổi hệ thống quản lý nhân sự - ĐHĐN</button></a>
                    </div>
                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                        
                    </div>
                </div>
                

            </form>
			</div>
			<div class="col-md-6">
				<?php
					$chucnang = DB::select("SELECT * FROM table_giangvien_chucnang WHERE id_gv = ?", [$gv->id]);
					if ($chucnang == null){
						?>
						<a href="<?php echo route('ad.themchucnangnhiemvu', $gv->id); ?>"><button class="btn btn-warning">Bổ sung gấp</button></a>
						<?php
					}else{
					?>
					<h3>CHỨC NĂNG NHIỆM VỤ</h3>
					<hr/>
					<br/>
					<h3>Công tác quản lý</h3>
					<?php echo $chucnang[0]->chucnangquanly;?>
					<hr/>
					<h3>Công tác giảng dạy</h3>
					<?php echo $chucnang[0]->chucnanggiangday;?>
					<hr/>
					<h3>Công tác Nghiên cứu Khoa học</h3>
					<?php echo $chucnang[0]->chucnangnghiencuukhoahoc;?>
					<hr/>
					<h3>Phục vụ cộng đồng và các nhiệm vụ chuyên môn khác</h3>
					<?php echo $chucnang[0]->chucnangphucvucongdong;?>
					
					<?php 
					}
					?>
			</div>
			</div>
        </div>
    </div>
</div>
  <!-- /top tiles -->
<!-- /page content -->
<script type="text/javascript">
    $(document).ready(function () {
    $('select').first().focus();
});
</script>
@stop