@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Làm danh sách thi</h2>

            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <br />
            <form class="form-horizontal form-label-left">
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="tenlop">Tên lớp học phần <span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" id="ten-lop" readonly value="{!! $lophp['tenlop'] !!}" class="form-control col-md-7 col-xs-12">                       
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="Số lượng">Số lượng SV<span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="text" id="ten-lop" readonly value="{!! $soluong !!}" class="form-control col-md-7 col-xs-12">                       
                    </div>
                </div>
               <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="Số lượng">Số lượng suất thi<span class="required">*</span>
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
					<?php
					
					$echo = DB::select("SELECT a.*, b.*, a.id AS lichthi_id, c.tenphong FROM table_lichthi_chitiet AS a,  table_lichthi AS b, table_phong AS c WHERE a.lichthi_id = b.id AND a.phong_id = c.id AND b.id_hocphan = ? ORDER BY a.suat", [$lophp->id_hocphan]);
					
					//LAY CAC SUAT THI CO HOC PHAN NAY
					$echo3 = DB::select("SELECT a.id, a.suat FROM table_lichthi_chitiet AS a, table_lichthi AS b WHERE a.lichthi_id = b.id AND b.id_hocphan = ?", [$lophp->id_hocphan]);
					$string = ""; 
					$string2 = ""; 
					if ($echo3 == null) die("<br/><hr/>Chưa tạo suất thi mà nên không thể gán sinh viên");
					foreach ($echo3 as $cc){
						$string .= "'".$cc->id."',";
					}
					$string = substr($string, 0, -1);
					
					
					if ($echo == null){
						
						
						
						?>
						<a href="//daotao.vku.udn.vn/khaothi/lichthi/danh-sach"><button class="btn btn-success">Tạo danh sách thi</button></a>
						<?php
					}else{
						
						?>
						<select id="thongtin" multiple style="width:600px; font-size:16px;" size="10">
						<?php
						
						$echo2 = DB::select("SELECT masv FROM table_svlophocphan WHERE idlop = ? AND trangthai = 0", [$lophp->id]);
						$string2 = "";
						foreach ($echo2 as $cc){
							$string2 .= "'".$cc->masv."',";
						}
						$string2 = substr($string2, 0, -1);
						
						
						$echo6 = DB::select("SELECT DISTINCT(lichthi_chitiet_id) FROM table_lichthi_sv_chitiet WHERE masv IN(".$string2.") AND lichthi_chitiet_id IN (".$string.")", [$echo2[0]->masv ]);
						$array = array();
						foreach ($echo6 as $cc){
							$array[] = $cc->lichthi_chitiet_id;
						}
						
						
						foreach($echo as $e){
							$choose = "";
							if(in_array($e->lichthi_id, $array)){
								$choose = " selected ";
							}
							
							$lichthi_id = $e->lichthi_id;
							$echo = DB::select("SELECT * FROM table_lichthi_sv_chitiet WHERE lichthi_chitiet_id = ?", [$lichthi_id]);
							$bonus = "";
							$bonus2 = "";
							if ($echo != null){
								$bonus = "  ";
								$bonus2 = "ĐÃ PHÂN--------";
							}
							
							if ($e->xuat_thi == "1->2"){
								$e->xuat_thi = "7h30";
							}else if ($e->xuat_thi == "3->4"){
								$e->xuat_thi = "9h00";
							}else if ($e->xuat_thi == "6->7"){
								$e->xuat_thi = "13h30";
							}else if ($e->xuat_thi == "8->9"){
								$e->xuat_thi = "15h00";
							}
							?>
							<option <?php echo $choose.$bonus;?>><?php echo $bonus2;?>Ngày thi: <?php 
							
							
							$nam = substr($e->ngay_thi, 0,4);
							$thang = substr($e->ngay_thi, 5,2);
							$ngay = substr($e->ngay_thi, 8,2);
							
							if ($e->tenphong[0] == "A" || $e->tenphong[0] == "B"){
								$e->tenphong = "V.".$e->tenphong;
							}
							?> 
							
							<?php echo $ngay."/".$thang."/".$nam;?> _ Suất - <?php echo $e->suat;?> _ Giờ thi <?php echo $e->xuat_thi;?> _ Phòng <?php echo $e->tenphong;?> _ <?php echo $e->lichthi_id;?></option>
							<?php
						}
						?>
						</select>
						<?php
					}
					?>
                        
                    </div>
                </div>
               
                <div class="form-group">
                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="hocphan">Tối đa mỗi lớp:
                    </label>
                    <div class="col-md-6 col-sm-6 col-xs-12">
                        <input type="number" id="toidamoilop" max="{!! $soluong !!}" class="toidamoilop" name="toidamoilop" required="required" class="form-control col-md-7 col-xs-12" value="<?php
						//LAY SV DAU TIEN
						$echo2 = DB::select("SELECT * FROM table_svlophocphan WHERE idlop = ? AND trangthai = 0", [$lophp->id]);
						
						$echo4 = DB::select("SELECT * FROM table_lichthi_sv_chitiet WHERE masv = ? AND lichthi_chitiet_id IN (".$string.")", [$echo2[0]->masv ]);
						
						if ($echo4 != null){
						$echo5 = DB::select("SELECT * FROM table_lichthi_sv_chitiet WHERE lichthi_chitiet_id = ".$echo4[0]->lichthi_chitiet_id);
						
						echo count($echo5);
						}
						
						?>">
						<br/>
						<br/>
					<input type="button" id="taophong" class="btn btn-success" value="Tạo phòng" />
					<input style="display:none" type="button" id="taophong2" class="btn btn-warning" value="Đẩy data" />
                    </div>
					
                    
                </div>
				
                 <!-- editor -->
            </form>
        </div>
    </div>
</div>

<div class="col-md-12 col-sm-12 col-xs-12 lophocphan">
    
            
            
        
</div>


<script type="text/javascript">
      function createRoomtest(_loaibangdiem,_toidamoilop,_idlop)
      {
          var url   = "{{ url('get_ajax_create_roomtest_admincp') }}";
          var token = '{{ csrf_token() }}';
		  
		   _loaibangdiem = 1;
          $.post(url,{idlop:_idlop, loaibangdiem:_loaibangdiem, toidamoilop:_toidamoilop, _token:token},function(data){
              $('.lophocphan').html(data);
				$("#taophong2").click();
			  
			  
			  
          });
      }

	  function update2(){
		  if ($("#thongtin").has('option').length == 0 ) {
			  alert("Vui lòng chọn suất thi");
			  return;
		  }
		  
		  $idlop  = "{!! $lophp['id'] !!}";
		  
		  $loaibangdiem = 1;

		  $toidamoilop = $('.toidamoilop').val();
		  createRoomtest($loaibangdiem,$toidamoilop,$idlop);
	  }
      $(document).ready(function(){
		  
		  
          $('#taophong').click(function(){
				update2();
		  });
          $('#taophong2').click(function(){
				a = $("#thongtin").val()+"";
			  if (a.indexOf(",") != -1){
				temp = a.split(",");
				for(i=0; i<temp.length;i++){
					b = temp[i];
					j=i;
					temp2 = b.split(" _ ");
					temp2[0] = temp2[0].replace("ĐÃ PHÂN--------Ngày thi", "");
					temp2[0] = temp2[0].replace("Ngày thi: ", "");
					$(".ngaythi:eq("+j+")").val(temp2[0]);
				  
					  $(".giothi:eq("+j+")").parent().html("<input class='giothi form-control' id='giothi' name='giothi[]' value='"+temp2[2].replace("Giờ thi ", "")+"'/>");
					  $(".phongthi:eq("+j+")").parent().html("<input class='phongthi form-control' id='phongthi' name='phongthi[]' value='"+temp2[3].replace("Phòng ", "")+"'/>");
					  
					$(".lichthi_id:eq("+j+")").val(temp2[4]);  
					 // alert($(".ngaythi:eq("+i+")").val()+ "\n"+j);
					  //alert($("#ngay-thi").length);
					/*
					temp = b.split(" _ ");
					
					$("#ngay-thi").val(temp[i]);
				    $("#giothi").val(temp[i]);
				    $("#phongthi").val(temp[i]);
					*/
				}
			  }else{
				  temp = a.split(" _ ");
				  
				  //$("#ngay-thi:nth-child(1)").val();
				  temp[0] = temp[0].replace("ĐÃ PHÂN--------Ngày thi", "");
				  temp[0] = temp[0].replace("Ngày thi: ", "");
					
				  
				  $(".ngaythi").val(temp[0]);
				  
				  $(".giothi").parent().html("<input class='giothi form-control' id='giothi' name='giothi[]' value='"+temp[2].replace("Giờ thi ", "")+"'/>");
				  $(".phongthi").parent().html("<input class='phongthi form-control' id='phongthi' name='phongthi[]' value='"+temp[3].replace("Phòng ", "")+"'/>");
				  $(".lichthi_id").val(temp[4]);
				  
			  }
			  
			  
			  old = $('#demo-form2').attr('action');
			  ne = old.replace("danh-sach-thi", "danh-sach-thi2");
			  $('#demo-form2').attr('action', ne);
			  
		  });
          $('.toidamoilop').change(function(){
			  update2();
			  
          });
      });
</script>

  <!-- /top tiles -->
<!-- /page content -->
@stop