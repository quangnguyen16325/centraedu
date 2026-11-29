@extends('gv.master')
@section('content')
<?php

$khoaluan_array = array("170,171");
$hocphan_check = DB::select("SELECT id_hocphan as hocphan_id FROM table_doan_dot WHERE id = ?", [$id]);

$khoaluan = false;
foreach ($hocphan_check as $hp){
	if (in_array($hp->hocphan_id, $khoaluan_array)){
		$khoaluan = true;
		break;
	}
}
?>
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách Các hội đồng
         </h2>
		  
		<?php
		if ($khoaluan){
			?><br/><br/>
			<b>Lưu ý: Hệ thống đào tạo hỗ trợ in:
			<br/>- Phiếu chấm điểm và bảng điểm của các thành viên hội đồng; 
			<br/>- Nhận xét và bản điểm của cán bộ phản biện;
			<br/>- Nhận xét và bản điểm của cán bộ hướng dẫn;
			<br/>- Xác nhận tham gia bảo vệ hội đồng bằng hình thức trực tuyến;
			<?php
		}
		
		?>
        
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

        </p>
        <table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th class="hidden-xs">STT</th>
            <th>Tên hội đồng</th>
			<th>Phòng</th>
			<th class="hidden-xs">Số lượng</th>
            <th>Ngày bắt đầu</th>
            <th>Giờ</th>
            <th>Thành viên hội đồng</th>
            <!--<th class="hidden-xs">Thành viên hội đồng 3</th>-->
            <th>Thao tác</th>
            <th>Điểm hội đồng</th>
			</tr>
          </thead>

		  
          <tbody class="lophocphan">
          <?php $stt=1;  ?>
           
			
			<?php 
			$tong = 0;
			
			foreach($danhsachchitiet as $s){
				
			
			
			
			?>
              <tr class="even pointer">
                <td  class="hidden-xs"align="center">
					<?php echo $stt;?>
				</td>
                <td>
					<?php echo $s->ten;?>
				</td>
				<td width="">
				
				<b><?php echo $s->tenphong;?></b>
				(Khu <?php echo $s->tenkhu;?>) - <?php echo $s->loaiphong;?>
				
				</td>
				
				<td class="hidden-xs"width="">
					<?php
					$sl = DB::select("SELECT COUNT(doan_chitiet_id) AS sl FROM table_doan WHERE hoidong_id = ".$s->idhoidong);
					echo $sl[0]->sl;
					$tong+=$sl[0]->sl;
			
			
			?>
				
				</td>
				<td  width="">
				
				<?php echo date_format(new DateTime($s->ngaybatdau), "d/m/Y");?>
				</td>
				
				<td width="">
				
				<?php echo $s->giovaosang;?>
				</td>
					
				
				<td width="">
				<?php 
				if ($s->thanhvien1 != ""){
					$tv3 = DB::select("SELECT * FROM table_giangvien WHERE id = ?", [$s->thanhvien1]);
					echo($tv3[0]->chucdanh." ".$tv3[0]->hodem." ".$tv3[0]->ten."<br/>");
					
				}
				if ($s->thanhvien2 != ""){
					$tv3 = DB::select("SELECT * FROM table_giangvien WHERE id = ?", [$s->thanhvien2]);
					echo($tv3[0]->chucdanh." ".$tv3[0]->hodem." ".$tv3[0]->ten."<br/>");
					
				}
				if ($s->thanhvien3 != ""){
					$tv3 = DB::select("SELECT * FROM table_giangvien WHERE id = ?", [$s->thanhvien3]);
					echo($tv3[0]->chucdanh." ".$tv3[0]->hodem." ".$tv3[0]->ten."<br/>");
					
				}
				
				
				if ($s->thanhvien4 != ""){
					$tv3 = DB::select("SELECT * FROM table_giangvien WHERE id = ?", [$s->thanhvien4]);
					echo($tv3[0]->chucdanh." ".$tv3[0]->hodem." ".$tv3[0]->ten."<br/>");
					
				}
				
				
				if ($s->thanhvien5 != ""){
					$tv3 = DB::select("SELECT * FROM table_giangvien WHERE id = ?", [$s->thanhvien5]);
					echo($tv3[0]->chucdanh." ".$tv3[0]->hodem." ".$tv3[0]->ten."<br/>");
					
				}
				
				?>
				
				
				
				</td>
				
                <td>
				
				<a href="/gv/xem-danh-sach-hoi-dong/<?php echo $s->idhoidong;?>">
				<button class="btn btn-success">Xem trước báo cáo <br/> sinh viên thực hiện</button>
				</a> 
				
				<br/>
				<a href="/gv/in-danh-sach-hoi-dong/<?php echo $s->idhoidong;?>">
				<button class="btn btn-primary">Xuất danh sách</button>
				</a> <br/>
				
				<?php
				if ($khoaluan){
				?>
				<a href="/gv/in-phieu-cham-diem-thanh-vien/<?php echo $s->idhoidong;?>">
				<button class="btn btn-warning"><i class="fa fa-certificate"></i> In phiếu chấm điểm</button>
				</a> <br/>
				<a href="/gv/ket-qua-phan-bien/<?php echo $s->idhoidong;?>">
				<button class="btn btn-warning"><i class="fa fa-certificate"></i> In phiếu phản biện</button>
				</a> <br/>
				<a href="/gv/in-xac-nhan-bao-ve-truc-tuyen/">
				<button class="btn btn-light">Xác nhận bảo vệ trực tuyến</button>
				</a> <br/>
				
				<?php }else {?>
				<!--<a href="/gv/in-phieu-cham-diem/<?php echo $s->idhoidong;?>">
				<button class="btn btn-warning"><i class="fa fa-certificate"></i> In phiếu chấm điểm</button>
				</a> <br/>-->
				<?php }?>
				</td>
				<td>
				<a href="/gv/nhap-diem-hoi-dong/<?php echo $s->idhoidong;?>"><button class="btn btn-success">Nhập điểm hội đồng</button></a><br/>
				<a href="/gv/in-diem-hoi-dong/<?php echo $s->idhoidong;?>"><button class="btn btn-primary">In điểm hội đồng</button></a>
				<br/>
				
				</td>
				
				
              </tr>
			  <?php
			  
			  if ($s->online != ""){
				 ?>
			  <tr>
				<td colspan="10" align="center">
				<div class="alert alert-success" role="alert">
  
					<h4><i class="fa fa-map-marker" aria-hidden="true"></i> Địa chỉ phòng trực tuyến của hội đồng: <a style="color: yellow" href="<?php echo $s->online;?>" target="_blank"><?php echo $s->online;?></a></h4>
					
					Trong quá trình chấm thi Thầy, Cô sử dụng Phiếu chấm vấn đáp (tham khảo mẫu chấm thi vấn đáp <a target="_blank" style="color: yellow" href="https://vku.udn.vn/tai-nguyen/phong-khao-thi-dbclgd/28-phieu-cham-thi-van-dap.html">tại đây</a>), Thầy, Cô có thể điều chỉnh cho phù hợp theo từng học phần nếu cần
					</div>
				</td>
			  </tr>
            <?php
			  }
			}
			?>
          </tbody>
        </table>
		
		<?php
		if ($tong > 0){
			?>
		Danh sách đề tài được bảo vệ là: <?php echo $tong;?>
		<?php
		}else{
		?>
		<center>Bạn chưa được phân công trong các hội đồng phản biện đồ án học kỳ này</center>
		<?php
		}
		?>
      </div>
	
   
  
  </div>

<script type="text/javascript">
				$(document).ready(function () {
				
					$(".side-menu li:nth-child(5) ul").show();
					$(".side-menu li:nth-child(5) ul li:nth-child(3)").addClass("current-page");
					});
			</script>
  <!-- /top tiles -->
<!-- /page content -->
@stop