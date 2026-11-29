@extends(session()->get('emailctsv') != "" ? 'admincp.ad_master' : 'gv.master')

@section('content')
<!-- page content -->
<style>

.ui-dialog {width:50% !important}
</style>
<div class="" role="main">
  <!-- top tiles -->
<?php
		$cache_giangvien = json_decode(\App\Helpers\CacheHelper::getRaw('config/giangvien.json'));
		$cache_lopsh = json_decode(\App\Helpers\CacheHelper::getRaw('config/lopsh.json'));
		$gv = array();
		foreach ($cache_lopsh as $lsh){
			if ($lsh->id == $id){
				foreach ($cache_giangvien as $gvs){
					if ($gvs->id == $lsh->gv_id){
						$gv[] = $gvs->chucdanh;
						$gv[] = $gvs->hodem;
						$gv[] = $gvs->ten;
						break;
					}
				}
			}
		}
		?>
  <div class="col-md-12 col-sm-12 col-xs-12">
		<div class="x_panel">
      <div class="x_title">
        <h2>Danh sách Sinh viên lớp chủ nhiệm: <b><u>{!! $lopsh['tenlop'] !!}</u></b> </b> - Giáo viên chủ nhiệm: <b>{!! $gv[0] !!} {!! $gv[1] !!} {!! $gv[2] !!}</b> </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
<script src="https://code.jquery.com/jquery-1.11.1.min.js"></script>
 
<script src="https://code.jquery.com/ui/1.11.1/jquery-ui.min.js"></script>

<link rel="stylesheet" href="https://code.jquery.com/ui/1.11.1/themes/smoothness/jquery-ui.css" />

<script>

$.noConflict();
		jQuery( document ).ready(function( $ ) {
	
    //$('#dialog').dialog(); 
    $('.dialog_link').click(function () {
         masv = $(this).attr("id");
		 $('#dialog'+masv).dialog();
        return false;
    });
});
</script>
        <table  id="datatable-fixed-header" class="table table-striped table-bordered">
          <thead>
          <tr>
            <th width="7%">STT</th>
            <th >Thông tin SV</th>
            
            <th width="15%">Tình hình chuyên cần</th>
            <th width="20%">Đăng ký khối lượng</th>
            <th width="20%">Học phí</th>
            <th width="20%">Liên lạc</th>
			
          </tr>
          </thead>

          <tbody>
          <?php $stt=1; ?>
            <?php
            /*if (count($results) > 0 && sizeof($results) > 0){
            for($i=0; $i<count($results); $i++) {
                $stt = $i+1;*/
                ?>
            @foreach($dssvlsh as $item)
              <tr class="even pointer">
                <td class=" " align="center">{!! $stt++ !!}</td>
                <td class=" ">
                  {!! $item->masv !!} <br>
                  <b>{!! $item->hodem !!} {!! $item->ten !!}</b> <br>
                </td>
				<?php
				$results = DB::select("SELECT DISTINCT(DATE(a.ngaynghi)) AS ngaynghi, b.tenlop FROM table_diemdanh AS a, table_lophocphan AS b WHERE a.idlop = b.id AND a.masv = '$item->masv' AND a.ngaynghi > '$ngaybatdau' AND a.trangthai = 0");
				$songaynghi = count($results);
				?>
                <td class=" " align="center">
                    
                       Vắng {!! $songaynghi !!}
					<br/>
					<?php if ($songaynghi != 0) { ?>
				  <code id="{!! $item->masv !!}" style="cursor:pointer" class="dialog_link"> Chi tiết</code>
				  
				    <div class="{!! $item->masv !!}-solannghi">
                       
						<div id="dialog{!! $item->masv !!}" title="Chi tiết" style="width:50%;display:none">
							<table width="100%">
								<tr>
									<td width="40%"><b>Ngày vắng</b></td>
									<td width="60%"><b>Môn vắng</b></td>
								</tr>
								<?php 
								foreach ($results as $v){
									?>
								<tr>
									<td><?php echo $v->ngaynghi;?></td>
									<td><?php echo $v->tenlop;?></td>
								</tr>
								<?php
								}
								?>
							</table>
						</div> 
                       
                    </div>
					<?php } ?>
				</td>
				<td align="center">
				<?php
				$xacnhankhoiluong = false;
				foreach ($dsdkkhoiluong as $v){
					
					if ($v->masv == $item->masv){
						$xacnhankhoiluong = true;
						echo "Đã xác nhận ".$v->sotc. "TC";
						
						?>
						<br/>
						<a  target="_blank" href="/admincp/xac-nhan-hoc?masv=<?php echo $v->masv;?>"><code style="cursor:pointer"> Chi tiết</code></a>
						<?php
						break;
					}
				}
				
				if (!$xacnhankhoiluong) echo "<span style='color: red'>Chưa xác nhận</span>";
				?>
				
				</td>
					<td align="center">
				<?php
				$nophocphi = false;
				foreach ($dsdanophocphi as $v){
					if ($v->masv == $item->masv){
						$nophocphi = true;
						echo "Đã nộp học phí ";
						break;
						?>
						<?php
					}
				}
				if (!$nophocphi) {
					//KIEM TRA XEM CO TRONG DOI TUONG MIEN GIAM HOC PHI KHONG
					foreach ($dsmiengiam as $m){
						if ($m->masv == $item->masv){
							echo "<span style='color: #008000'>SV được miễn giảm HP</span><br/>";
						}
					}
					echo "<span style='color: red'>Chưa nộp học phí</span>";
				}
				
				?>
				
				</td>
			<td>
					SĐT: <?php echo $item->dienthoai;?>
					<br/>
					Gia đình: <?php echo $item->dienthoaigiadinh;?><br/>
					<textarea style="color:red" id="note_<?php echo $item->masv;?>" onchange="updateNote('<?php echo $item->masv;?>')" placeholder="Ghi chú lại chăm sóc sinh viên" name="ghichu"><?php echo $item->ghichu;?></textarea>
				</td>
              </tr>
             @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <!-- /top tiles -->
</div>
<!-- /page content -->
@stop