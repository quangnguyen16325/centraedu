@extends('gv.master')
@section('content')
<!-- page content -->
<div class="" role="main">
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Tình hình đăng ký khối lượng học tập / nộp học phí lớp học phần: <b><u>{!! $lopsh['tenlop'] !!}</u></b> </h2>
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
            <th>Thông tin SV</th>
            
            <th width="7%">Vắng</th>
            <th width="">Chi tiết buổi vắng</th>
			<th>Thống kê điểm TL</th>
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
                    
                        {!! $songaynghi !!}
						
                </td>
				<td>
					<?php if ($songaynghi != 0) { ?>
				  <code id="{!! $item->masv !!}" style="cursor:pointer" class="dialog_link"> Chi tiết vắng</code>
				  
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
				<td>
				<a target="_blank" href="/admincp/diem/{!! $item->id !!}" name="dslhp"><span class="glyphicon glyphicon-zoom-in"></span></a>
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