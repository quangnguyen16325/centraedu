@section('pageTitle', 'Danh sách sinh viên nợ học phí Học kỳ 2 - năm học 2019-2020')
@include('home.common.header') 

<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
    
	  
	  
      <div class="x_title">
        <h2>Danh sách Sinh viên nợ học phí học kỳ <?php echo $namhoc->hocky;?> năm học <?php echo $namhoc->nambatdau. " - ".$namhoc->namketthuc;?> </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">

<script>

$(document).ready(function () {
	
	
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
            <th align="center" >Thông tin SV</th>
            
            
            <th align="center" width="20%">Chuyên cần</th>
            <th align="center" width="20%">Học phí</th>
            
			
          </tr>
          </thead>

          <tbody>
          <?php $stt=1; ?>
            <?php
            /*if (count($results) > 0 && sizeof($results) > 0){
            for($i=0; $i<count($results); $i++) {
                $stt = $i+1;*/
				
				$sv = DB::select("SELECT a.*, b.lopsh_id, b.hodem, b.ten, c.nambatdau, c.namketthuc FROM table_hocvu_ketqua AS a, table_sinhvien AS b, table_namhoc_hocky AS c WHERE a.masv = b.masv AND a.namhoc = c.id ORDER BY a.namhoc, a.hocky");
				
				
                ?>
            @foreach($dssvlsh as $item)
				<?php
				$mienhp = false;
				foreach ($dsmien as $v){
					if (strtoupper($v->masv) == strtoupper($item->masv)){
						$mienhp = true;
					}
				}
				
				$giahanhp = false;
				foreach ($dsgiahan as $v){
					if (strtoupper($v->masv) == strtoupper($item->masv)){
						$giahanhp = true;
					}
				}
				
				$nophocphi = false;
				
				foreach ($dsdanophocphi as $v){
					if (strtoupper($v->masv) == strtoupper($item->masv)){
						
						$nophocphi = true;
						
					}
				}
				
				$nohp = false;
				foreach ($sv as $s){								
					
					if (strtoupper($s->masv) == strtoupper($item->masv)){
						$nohp = true;
						break;
					}
				}
				$hocvu = false;
				foreach ($dshocvu as $s){								
					
					if (strtoupper($s->masv) == strtoupper($item->masv)){
						$hocvu = true;
						break;
					}
				}
				
				if ($hocvu) continue;
				if ($giahanhp) continue;
				if ($mienhp) continue;
				if ($nophocphi) continue;
				if ($nohp) continue;
				
			?>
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
				  <!--<code id="{!! $item->masv !!}" style="cursor:pointer" class="dialog_link"> Chi tiết</code>-->
				  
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
				<span style='color: red'>Chưa nộp học phí</span>
				
				</td>
				
              </tr>
             @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
   </div>
	 
  </div>

  <!-- /top tiles -->
<!-- /page content -->
@include('home.common.footer') 