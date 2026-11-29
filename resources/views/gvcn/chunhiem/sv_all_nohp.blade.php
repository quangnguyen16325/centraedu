@extends(session()->get('emailctsv') != "" ? 'admincp.ad_master' : 'gv.master')

@section('content')
<!-- page content -->
<style>

.ui-dialog {width:50% !important}
</style>
<div class="" role="main">
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách Sinh viên nợ học phí học kỳ</h2>
		
		
				
		<div style="float:right; width:10% !important">
					<button  data-toggle="modal" data-target="#email" id="mailbutton" class="btn btn-warning">Gửi email</button>
				</div>
				
				
        <div class="clearfix"></div>
      </div>
	  
	  <div class="x_content">
            <!-- Học kỳ -->
            <form method="GET" action="{{route('ad.getNoHocPhi')}}" class="form-horizontal form-label-left">
              <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                      <select name="hocky" style="width:50%; float:left;" class=" hocky select2_single form-control">
                        	
                           <option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "1") echo "selected"; if (isset($nhHienhanh) && $nhHienhanh->hocky == "1") echo "selected"; ?> value="1">Học kỳ 1</option>
                            <option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "2") echo "selected"; if (isset($nhHienhanh) && $nhHienhanh->hocky == "2") echo "selected";?> value="2">Học kỳ 2</option>
                            <option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "3") echo "selected"; if (isset($nhHienhanh) && $nhHienhanh->hocky == "3") echo "selected";?> value="3">Học kỳ hè</option>
                        
                      </select>
					  <select name="namhoc"  style="width:50%; float:left;"  class="col-md-6 namhoc select2_single form-control">
                        @foreach ($namhoc as $item)
						<?php
						    if (isset($_GET['namhoc']) && $_GET['namhoc'] != null && $_GET['namhoc'] == $item['id']) $e = "selected";
						   else $e = "";
						   ?>
                          <option <?php echo $e;?> value="{!! $item['id'] !!}">
                            Năm học {!! $item["nambatdau"] !!} - {!! $item["namketthuc"] !!}
                          </option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                
                  <div class="ln_solid"></div>
                  <div class="form-group">
                    <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                      <button type="submit" class="btn btn-primary">Xem danh sách nợ học phí</button>
                    </div>
                  </div>  
      </form>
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
            <th >Thông tin SV</th>
            
            
            <th width="20%">Chuyên cần</th>
            <th width="20%">Học phí</th>
            <th width="20%">Thao tác</th>
			
          </tr>
          </thead>

          <tbody>
          <?php $stt=1; ?>
            <?php
            /*if (count($results) > 0 && sizeof($results) > 0){
            for($i=0; $i<count($results); $i++) {
                $stt = $i+1;*/
				
				$sv = DB::select("SELECT a.*, b.lopsh_id, b.hodem, b.ten, c.nambatdau, c.namketthuc FROM table_hocvu_ketqua AS a, table_sinhvien AS b, table_namhoc_hocky AS c WHERE a.masv = b.masv AND a.namhoc = c.id ORDER BY a.namhoc, a.hocky");
				$email_sv = "";
							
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
						
						?>
						<?php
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
				$email_sv .= $item->email."\r\n";

				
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
				<span style='color: red'>Chưa nộp học phí</span>
				
				</td>
				<td>
				<a href="/admincp/hoc-phi/sinhvien?hocky=<?php echo $namhh->hocky;?>&namhoc=<?php echo $namhh->id;?>&maSV=<?php echo $item->masv;?>"><button type="button" class="btn btn-warning">Nộp học phí</button>  </a>
				</td>
			
              </tr>
             @endforeach
          </tbody>
        </table>
		
		<div class="modal fade" id="email" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
					  <div class="modal-dialog" role="document">
						<div class="modal-content">
						  <div class="modal-header">
							<h5 class="modal-title" id="exampleModalLabel">Danh sách Email giảng viên tham gia giảng dạy học kỳ này</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							  <span aria-hidden="true">&times;</span>
							</button>
						  </div>
						  
							
							<form action="" method="post">
							
                          <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
						  <div class="modal-body">
						   <div class="form-group">
							  <label for="comment">Email sinh viên nợ học phí:</label>
							  
							<textarea class="form-control" rows="8"><?php echo $email_sv;?></textarea>
							</div>
						
						  </div>
						  <div class="modal-footer">
							<?php $title = "Thông báo";?>
							<!--<button type="submit" class="btn btn-primary">Gửi email</button>-->
							<a href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=<?php echo $email_sv;?>&su=<?php echo $title;?>" target="_blank">
								<button type="button" class="btn btn-success">Gửi Thông Báo</button>
							</a>
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
							
						  </div>
						  </form>
						</div>
					  </div>
					</div>
      </div>
    </div>
  </div>
  <!-- /top tiles -->
</div>
<!-- /page content -->
@stop