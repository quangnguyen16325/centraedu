@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Sửa Đợt bảo vệ <?php 
			
			?></h2>

            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <br />
            @include('admincp.blocks.error')
            <form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="{!! route('ad.postSuaDotBaoVe') !!}" method="POST"  enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{!! csrf_token() !!}">
                <input type="hidden" name="id" value="{!! $id !!}">
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12">Tên đợt bảo vệ<span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" name="ten" placeholder="Bảo vệ đề án ..." value="<?php echo $chitiet[0]->ten;?>" required="required" class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
				
				 <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Tên đồ án / đề án
                    </label>
					<div class="row">
                    <div class="col-md-4 col-sm-4 col-xs-12">
						<select class="form-control" name="id_hocphan">
				
						<option value="0">Tất cả đồ án cơ sở/ đề án</option>
						<?php
						$array_name = array();
						
						$doan = DB::table('table_hocphan_loai')->select('values')->where('type','1')->first();
						
						
						$doan_value2 = DB::select("SELECT id, tenhocphan FROM table_hocphan WHERE id IN(".$doan->values.")  ORDER BY tenhocphan");
						
						
						$hoidong = DB::select("SELECT a.*, b.* FROM table_doan_hoidong AS a, table_doan_dot AS b WHERE a.dot_id = b.id AND a.id = ?", [$id]);
		
						if ($hoidong == null) die();
						//$nhHienhanh['id'] = $hoidong[0]->namhoc;
						//$nhHienhanh['hocky'] = $hoidong[0]->hocky;
						
						$id_hocphans = DB::select("SELECT id_hocphan FROM table_doan_dot WHERE namhoc = ? AND hocky = ?", [$nhHienhanh['id'], $nhHienhanh['hocky']]);
						
						
						
						$array = array();
						foreach ($id_hocphans as $id){
							$array[] = $id->id_hocphan;
						}
				
						foreach ($doan_value2 as $da){
							?>
							<option <?php 
							if (in_array($da->id, $array)) echo " disabled ";
							$select = "";
							
							if ($chitiet[0]->id_hocphan == $da->id) $select = " selected ";
							?>value="<?php echo $da->id;?>" <?php echo $select;?>><?php echo $da->tenhocphan;?></option>
							<?php
						}
						?>
						
					</select>
                    </div>
				
                    </div>
                </div>
				
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Ngày bắt đầu
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="date" id="hocphan" name="ngaybatdau" value="<?php echo $chitiet[0]->ngaybatdau;?>" class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
               
			   
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Ngày kết thúc
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="date" id="hocphan" name="ngayketthuc" value="<?php echo $chitiet[0]->ngayketthuc;?>" class="form-control col-md-7 col-xs-12">
                    </div>
                </div>
			   

                <div class="ln_solid"></div>
                <div class="form-group">
                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                        <button type="submit" class="btn btn-success">Tạo hội đồng</button>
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