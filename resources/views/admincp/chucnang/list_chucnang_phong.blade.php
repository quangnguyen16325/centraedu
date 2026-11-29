@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Danh sách Phòng Ban</u></b></h2>
			
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <table class=" table table-striped table-bordered bulk_action">
                <thead>
                <tr>
                    <th>STT</th>
                    <th>Đơn vị</th>
                    
                    <th></th>                
                </tr>
                </thead>

                <tbody>
                <?php $stt=0; ?>
              
					<?php
					$ngach = array();
					$ngach[] = array("01.009","");
					$ngach[] = array("V.07.01.03","Giảng viên");
					$ngach[] = array("01.002","Chuyên viên chính");
					$ngach[] = array("01.003","Chuyên viên");
					$ngach[] = array("01.004","Cán sự");
					$ngach[] = array("01.007","Nhân viên phòng máy");
					$ngach[] = array("01.010","Nhân viên lái xe");
					$ngach[] = array("01.011","Nhân viên cây xanh");
					$ngach[] = array("01002","Chuyên viên");
					$ngach[] = array("01004","Cán sự");
					$ngach[] = array("01009","Nhân viên phục vụ");
					$ngach[] = array("06.112","Nhân viên Y tế");
					$ngach[] = array("16.119","Y sỹ");
					$ngach[] = array("01a.003","Nhân viên");
					$ngach[] = array("06031","Kế toán viên");
					$ngach[] = array("17.171","Thư viện viên");
					$ngach[] = array("V.07.01.02","Giảng viên chính");
					$ngach[] = array("V.07.01.01","Giảng viên cao cấp");
					foreach ($sql as $g){
					?>
						<tr>
                            <td class=" ">{!! ++$stt !!}</td>
                            <td align="center">
							<div class="about-img"><img src="<?php echo env('CDN_URL');?>/cocau/<?php echo $g->username;?>.png"  style="    max-width: inherit;padding:10px" height="205"></div>
							</td>
							<td>
							
							
							<b style="text-transform:uppercase; color:#374f8a"><?php echo $g->hodem. " ".$g->ten;?></b>
								<br/>
								<b>
								<?php
								if ($g->chucdanh != "Đại học" && $g->chucdanh != "ThS" && $g->chucdanh != "TS" && $g->chucdanh != "PGS.TS"){
									
								}else{
									echo $g->chucdanh;
								}
								?><?php echo ($g->chucdanh != ""  || $g->chucdanh != "" && $g->chuc_doanthe != "" || $g->chucdanh != "" && $g->chuc_chinhquyen != "") ? "," : "";?> 
								<?php
								foreach($ngach as $n){
									if ($g->ngach == $n[0]) echo $n[1];
								}
								
								?>
								</b>
								<br/>
								<?php echo $g->chuc_doanthe;?><?php echo $g->chuc_doanthe != "" && $g->chuc_chinhquyen != "" ? "," : "";?><?php echo $g->chuc_chinhquyen;?><br/>
								<?php if ($g->is_gv == "1" && $g->scv != ""){ ?>
								<a style="color: #374f8a" target="_blank" href="http://scv.udn.vn/<?php echo $g->scv;?>">Lý lịch khoa học</a>
								<?php } ?>
								<?php if ($g->is_gv == "1" && $g->scholar != ""){ ?>
								<br/><a style="color: #374f8a" target="_blank" href="<?php echo $g->scholar;?>">Trích dẫn Google Scholar</a>
								<?php } ?>
							</td>
							<td>
							<?php
							$chucnang = DB::select("SELECT * FROM table_giangvien_chucnang WHERE id_gv = ?", [$g->id]);
							if ($chucnang == null){
								?>
								<a href="<?php echo route('ad.themchucnangnhiemvu', $g->id); ?>?slug=<?php echo $slug;?>"><button class="btn btn-warning">Bổ sung gấp</button></a>
								<?php
							}else{
							?>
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
							
							</td>
                            <td class="center">
								<a href="<?php echo route('ad.editchucnangnhiemvu', $g->id); ?>?slug=<?php echo $slug;?>"><button class="btn btn-primary"><i class="fa fa-pencil fa-fw"></i> Sửa</button></a>
							</td>
                        </tr>
					<?php 
					}
					?>
                </tbody>
            </table>
        </div>
    </div>
</div>
  <!-- /top tiles -->
<!-- /page content -->
@stop