@section('pageTitle', 'Danh sách hội đồng bảo vệ đồ án')
@include('home.common.header') 

<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách hội đồng "{!! $info[0]->ten !!}" - Học kỳ {!! $info[0]->hocky !!} Năm học {!! $info[0]->nambatdau !!}-{!! $info[0]->namketthuc !!}
          
		  </h2>
		  
		  
        
        <div class="clearfix"></div>
      </div>
	  
      <div class="x_content">
       
        <table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th>Tên hội đồng</th>
			<th>Phòng</th>
            <th>Ngày bắt đầu</th>
            <th>Giờ</th>
            <th>Thành viên hội đồng 1</th>
            <th>Thành viên hội đồng 2</th>
            <th>Thành viên hội đồng 3</th>
            
			</tr>
          </thead>

		  
          <tbody class="lophocphan">
          <?php $stt=1;  ?>
           
			
			<?php 
		 
			
			foreach($danhsachchitiet as $s){
					
			
			
			?>
              <tr class="even pointer">
              
                <td>
					<?php echo $s->ten;?>
				</td>
				<td width="">
				
				<b><?php echo $s->tenphong;?></b> (Khu <?php echo $s->tenkhu;?>) - <?php echo $s->loaiphong;?>
				
				</td>
				<td width="">
				
				<?php echo date_format(new DateTime($s->ngaybatdau), "d/m/Y");?>
				</td>
				
				<td width="">
				
				<?php echo $s->giovaosang;?>
				</td>
					
				
				<td width="">
				<?php echo $s->tenthanhvien1;?>
				
				</td>
				
			<td width="">
				<?php echo $s->tenthanhvien2;?>
				
				</td>
				
              <td width="">
				<?php 
				if ($s->thanhvien3 != ""){
					$tv3 = DB::select("SELECT * FROM table_giangvien WHERE id = ?", [$s->thanhvien3]);
					echo($tv3[0]->chucdanh." ".$tv3[0]->hodem." ".$tv3[0]->ten);
					
				}
				
				?>
				
				</td>
				
              
			
              </tr>
            <?php

			}
			?>
          </tbody>
        </table>
      </div>
	
	<div class="alert alert-warning">
		Sinh viên vào phòng bảo vệ trước khi diễn ra bảo vệ <b>10 phút</b> 
	</div>
	 <div class="x_title">
        <h2>Danh sách sinh viên được bảo vệ</h2>
          
      </div>
	   <div style="display:none" id="them">
	   <form action="<?php echo route('ad.themSinhvienVaoHoiDong',$id); ?>" method="post" enctype="multipart/form-data">
						{{ csrf_field() }}
			<textarea size="20" name="listsv" style="width:50%; height:300px"></textarea>
			<input type="hidden" name="hoidong_id" value="<?php echo $id;?>" />
			<button type="submit" class="btn btn-success">Thêm sinh viên</span>
		</form>
        </div>
	   <div id="section-to-print">
	  <table width="100%" style="display:none" id="section-to-print">
        <tr>
            <td align="center" width="55%">ĐẠI HỌC ĐÀ NẴNG</td>
            <td align="center" width="45%"><b>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</b></td>
            
        </tr>
        <tr>
            <td align="center"><b>TRƯỜNG ĐẠI HỌC CNTT & TT VIỆT - HÀN</b></td>
            <td align="center"><b>Độc lập - Tự do - Hạnh phúc</b></td>
            
        </tr>
        <tr>
            <td align="center">-----------------***-----------------</td>
            <td align="center">      -------------***-------------</td>
        </tr>
        <tr>
            <td align="center" colspan="2" height="100"><span class="title"><b>BẢNG ĐIỂM ĐỒ ÁN</b></span></td>
        </tr>

    </table>
    <table width="100%" style="display:none" id="section-to-print">
        <tr>
          <td width="50%">
            <b>Học kỳ {!! $info[0]->hocky !!} Năm học {!! $info[0]->nambatdau !!}-{!! $info[0]->namketthuc !!}</b>
          </td>
          
          <td width="50%"> </b></td>
        </tr>
        <tr>
          <td>
            Tên lớp học phần: <b></b>
          </td>
           
          <td>Số tín chỉ: <b></b></td>
        </tr>
        
    </table>
      <div class="x_content">
	  
	  <table border="1" class="">
          <thead>
				<tr>
				  <th rowspan="3" width="5%"><div style="text-align:center">STT</div></th>
				  <th colspan="5" width="50%"><div style="text-align:center">THÔNG TIN SINH VIÊN</div></th>
				  <th colspan="2" width="40%"><div style="text-align:center">TÌNH HÌNH THI</div></th>
				  
				</tr>
				<tr>
				  <th rowspan="2" width="10%"><div style="text-align:center">SỐ THẺ</div></th>
				  <th rowspan="2" colspan="2"><div style="text-align:center">HỌ VÀ TÊN</div></th>
				  <th rowspan="2" width="9%"><div style="text-align:center">NGÀY SINH</div></th>
				  <th rowspan="2" width="5%"><div style="text-align:center">LỚP SH</div></th>
				  <th rowspan="2" width="5%"><div style="text-align:center">ĐỀ TÀI</div></th>
				  <th rowspan="2" width="10%"><div style="text-align:center">GHI CHÚ</div></th>
				  
				</tr>
				
			  </thead>

		   <?php $stt=1;  ?>
           
          <tbody class="lophocphan">
		  <?php 
		  
		  $dssinhvien_new = array();
		 foreach($dssinhvien as $item){
			 
			 if ($item->nhom != ""){
				$nhom = DB::select("SELECT a.tendetai, a.dinhhuong,a.ketquadukien, a.filedecuong, a.xacnhandecuong, a.filebaocao, a.chophepbaove FROM table_doan AS a, table_doan AS b where a.doan_chitiet_id = b.nhom AND b.doan_chitiet_id = ?", [$item->doan_chitiet_id]);
				if (count($nhom) > 0) {
					$item->tendetai = $nhom[0]->tendetai."_";
					$item->dinhhuong = $nhom[0]->dinhhuong;
					$item->ketquadukien = $nhom[0]->ketquadukien;
					$item->filedecuong = $nhom[0]->filedecuong;
					$item->xacnhandecuong = $nhom[0]->xacnhandecuong;
					$item->filebaocao = $nhom[0]->filebaocao;
					$item->chophepbaove = $nhom[0]->chophepbaove;
				}				
			}
			$new = $item;
			
			$dssinhvien_new[] = $new;
			
		 }
		 
		 
		function cmp($a, $b)
		{
			return strcmp($a->tendetai, $b->tendetai);
		}
		usort($dssinhvien_new, "cmp");
		 
		foreach($dssinhvien_new as $item){
			if ($item->chophepbaove == "0") continue; 
			if ($item->filebaocao == "") continue; 
			?>
		  <tr class="content">
            <td align="center">{!! $stt++ !!}</td>
            <td><div style="text-align:center">{!! $item->masv !!}</div></td>
            <td>{!! $item->hodem !!}</td>
            <td class="name" >{!! $item->ten !!}</td>
            <td align="center">{!! date('d/m/Y', strtotime($item->ngaysinh)) !!}</td>
            <td align="center">{!! $item->tenlop !!}</td>
            <td><div style="width:300px">{!! $item->tendetai !!}</div></td>
            
            
            <td align="center"><?php
			if ($item->filebaocao == "") {
				echo "Chưa nộp báo cáo";
			}else{
				if (session()->get('emailgv') != null){
			?>
			
										<a style="color: #008000; font-weight:bold;" id="pop2" data-id2="<?php echo $item->doan_chitiet_id;?>" data-id="<?php echo $item->email;?>" data-link="/uploads/<?php echo str_replace("|", "", $item->filebaocao); ?>" title="<?php echo $item->tendetai;?> - SV thực hiện {!! $item->hodem !!} {!! $item->ten !!} {!! $item->masv !!}" href="https://docs.google.com/viewer?embedded=true&url=https://daotao.vku.udn.vn/uploads/<?php echo str_replace("|", "", $item->filebaocao); ?>">Xem báo cáo</a> 
										<br>
										<center>
										<a  href="/uploads/<?php echo str_replace("|", "", $item->filebaocao); ?>" ><svg class="bi bi-cloud-download" width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
  <path d="M4.887 5.2l-.964-.165A2.5 2.5 0 103.5 10H6v1H3.5a3.5 3.5 0 11.59-6.95 5.002 5.002 0 119.804 1.98A2.501 2.501 0 0113.5 11H10v-1h3.5a1.5 1.5 0 00.237-2.981L12.7 6.854l.216-1.028a4 4 0 10-7.843-1.587l-.185.96z"/>
  <path fill-rule="evenodd" d="M5 12.5a.5.5 0 01.707 0L8 14.793l2.293-2.293a.5.5 0 11.707.707l-2.646 2.646a.5.5 0 01-.708 0L5 13.207a.5.5 0 010-.707z" clip-rule="evenodd"/>
  <path fill-rule="evenodd" d="M8 6a.5.5 0 01.5.5v8a.5.5 0 01-1 0v-8A.5.5 0 018 6z" clip-rule="evenodd"/>
</svg></a></center>
			<?php	
				}		
			}
			?></td>
          </tr>
		 <?php } ?>
         
			
          </tbody>
        </table>
		
	  </div>
	  <span style="" id="section-to-print">* <i>Số lượng sinh viên dự thi: <?php echo --$stt;?></i></span>
    <table width="100%" style="display:none" id="section-to-print">
      <tr>
        <th align="center">CÁC CÁN BỘ CHẤM THI</th>
        <th align="center">KHOA (BỘ MÔN) DUYỆT</th>
        <th align="center">CÁC CÁN BỘ COI THI</th>
      </tr>
      <tr>
        <td align="center"><i>Ký và ghi rõ họ và tên</i></td>
        <td align="center"><i>Ký và ghi rõ họ và tên</i></td>
        <td align="center"><i>Ký và ghi rõ họ và tên</i></td>
      </tr>
    </table>
	
	  </div>
	  <br/><br/><br/>
	
	<style>
	@media print {
  body * {
    visibility: hidden;
  }
  table {width: 100% !important}
  
  #section-to-print, #section-to-print * {
    visibility: visible !important;
	display:block  !important;
  }
 
}
	</style>
    </div>
	<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
	<script type="text/javascript">
				$(document).ready(function () {
					
					
					$('body').on('click', 'a#pop2', function (e) {
						e.preventDefault();
						var page = $(this).attr("href")
						var pagetitle = $(this).attr("title")
						var link = $(this).data("link")
						var id = $(this).data("id")
						var doan_id = $(this).data("id2")
						var $dialog = $('<div></div>')
						.html('<iframe style="border: 0px; " src="' + page + '" width="100%" height="100%"></iframe>')
						.dialog({
							autoOpen: false,
							modal: true,
							width: $(window).width()-80,
							height: $(window).height()-80,
							title: pagetitle,
							   buttons: [
									{
										text: "TẢI BÁO CÁO",
										icons: { primary: "ui-icon-document" },
										click: function( e ) {
											window.location = link;
										}
									}
								]
						});
						$dialog.dialog('open');
					});
				});
				</script>
	
    </div>
	 
  </div>

  <!-- /top tiles -->
<!-- /page content -->
@include('home.common.footer') 