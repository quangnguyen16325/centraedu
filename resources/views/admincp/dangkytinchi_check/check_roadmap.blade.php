@extends('admincp.ad_master')
@section('content')
    <!-- page content -->
    <div class="" role="main">
        <!-- top tiles -->
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
				
                    <div class="x_title">
                        <h3>Kiểm tra các lớp học phần tổ chức trong học kỳ này - roadmap - học trước</h3>
						
						<?php
						$sv = json_decode(\App\Helpers\CacheHelper::getRaw('config/sinhvien.json'));
						$h = Storage::lastModified('public/config/svtungdangky.json');
						$tim = date("F d Y H:i:s.", $h);
						
						
						?>
						<a href="?cache=true"><button class="btn btn-sucess"><?php echo ("cache mới nhất ".$tim);?> Tải lại</button></a>
                    </div>
					
					Kiểm tra học phần có tổ chức lớp trong kỳ này 
					
					<select onchange="check_roadmap()" id="idroadmap" class="form-control">
						<?php
						$tenmon = "";
						foreach ($hocphan_tochucs as $hp){
							$selected = "";
							if ($hp[0] == $id_checkroadmap){
								$selected = " selected ";
								$tenmon = $hp[1];
							}
						?>
						<option <?php echo $selected;?> value="<?php echo $hp[0];?>">
						<?php echo $hp[1];?>
						</option>
						<?php
						}
						?>
						<option></option>
					</select>
					
					<br/>
					<br/>
					Kiểm tra môn <?php echo $tenmon;?>
                    <div class="x_content">
						<table  class="table table-striped jambo_table bulk_action">
						  <thead>
						  <tr>
							<th align="center">STT</th>
							<th>Mã SV</th>
							<th>Email</th>
							<th>Học phần học trước chưa đăng ký</th>
							<th>Xử lý</th>
						  </tr>
						  </thead>

						  <tbody>
						  <?php $stt=1; 
							
							if ($svgapvande != null){
							foreach($svgapvande as $item){
							?>
							  <tr class="even pointer">
								<td align="center" class=" ">{!! $stt++ !!}</td>
								<td align="" class=" "><?php echo $item[0];?></td>
								<td align="" class=" ">
									<?php
									foreach($sv as $ss){
										
										if ($ss->masv == $item[0]) {
											echo $ss->email;
											break;
										}
									}
									?>
								</td>
								
								<td align="" class=" "><span style="color:red">Chưa học môn <b><?php 
								foreach ($lophocphan as $lhp){
									if ($hoctruoc == $lhp->id){
										echo $lhp->tenhocphan;
										break;
									}
								}
								?></b></span></td>
								
								
								<td>
									<a href="/admincp/nhapvai?masv=<?php echo $item[0];?>"><button type="button" class="btn btn-light">Nhập vai </button></a>
								</td>
							
							  </tr>
							 
							<?php 
								}
							} ?>
						  </tbody>
						</table>
					</div>
					
					
					
				</div>
				</div>
				
        <!-- /top tiles -->
    </div>
	<script>
	function check_roadmap(){
		roadmap = $("#idroadmap").val();
		window.location.href = '/admincp/kiem-tra-sv-dang-ky-roadmap?id='+roadmap;
		
	}
	</script>
    <!-- /page content -->
    
@stop