@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Sửa chức năng của Giảng viên</h2>

            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <br />
            @include('admincp.blocks.error')
            <form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="{!! route('ad.posteditchucnangnhiemvu', $id) !!}" method="POST"  enctype="multipart/form-data">
			<?php
			
			$info = DB::select("SELECT * FROM table_giangvien_chucnang WHERE id_gv = ?", [$id]);
			?>
                <input type="hidden" name="id_gv" value="<?php echo $id;?>">
                <input type="hidden" name="slug" value="<?php echo $slug;?>">
                <input type="hidden" name="_token" value="{!! csrf_token() !!}">
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hodem">Chức năng quản lý<span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <textarea name="chucnangquanly" class="form-control col-md-7 col-xs-12"><?php echo $info[0]->chucnangquanly;?></textarea>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="ten">Chức năng giảng dạy<span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <textarea name="chucnanggiangday" class="form-control col-md-7 col-xs-12"><?php echo $info[0]->chucnanggiangday;?></textarea>
                    </div>
                </div>
               

                <div class="form-group">
                    <label for="mota" class="control-label col-md-3 col-sm-3 col-xs-12">Chức năng nghiên cứu khoa học<span class="required">*</span></label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <textarea name="chucnangnghiencuukhoahoc" class="form-control col-md-7 col-xs-12"><?php echo $info[0]->chucnangnghiencuukhoahoc;?></textarea>
                    </div>
                </div>

                <!-- end editor -->

                <div class="form-group">
                    <label for="files" class="control-label col-md-3 col-sm-3 col-xs-12">Chức năng phục vụ công đồng<span class="required">*</span></label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <textarea name="chucnangphucvucongdong" class="form-control col-md-7 col-xs-12"><?php echo $info[0]->chucnangphucvucongdong;?></textarea>
                    </div>
                </div>


                <div class="ln_solid"></div>
                <div class="form-group">
                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                        <button type="submit" class="btn btn-success">Sửa</button>
                        <button class="btn btn-primary" type="reset">Nhập lại</button>
                    </div>
                </div>


            </form>
        </div>
    </div>
</div>
  <!-- /top tiles -->
<!-- /page content -->
@stop