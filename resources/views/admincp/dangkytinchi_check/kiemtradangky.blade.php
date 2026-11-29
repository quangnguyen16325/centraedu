@extends('admincp.ad_master')
@section('content')
    <!-- page content -->
    <div class="" role="main">
        <!-- top tiles -->
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                  
                    <div class="x_title">
					
                        <h2>Danh sách sinh viên lớp học phần trục trặc đăng ký</h2>
						
					
                    </div>
                    <div class="x_content">
						<table  class="table table-striped jambo_table bulk_action">
						  <thead>
						  <tr>
							<th align="center">STT</th>
							<th>Tên lớp</th>
							<th>Lớp có thực hành</th>
							<th>Kiểm tra còn thiếu</th>
							
							

						  </tr>
						  </thead>

						  <tbody>
						  <?php $stt=1; ?>
							<?php
							/*if (count($results) > 0 && sizeof($results) > 0){
							for($i=0; $i<count($results); $i++) {
								$stt = $i+1; */?>

							@foreach($thongtin as $item)
							<?php
									//LẤY TÊN LỚP
									
									$thongtinchitiet = DB::select("SELECT id, id_hocphan, tenlop FROM table_lophocphan where id=? AND namhoc = ? AND hocky = ?", [$item->lhp_id, $namhh->id, $namhh->hocky]);
									if (count($thongtinchitiet) == 0) continue;
									if ($thongtinchitiet[0]->id_hocphan == 166) continue;
									?>
							  <tr class="even pointer">
								<td align="center" class=" ">{!! $stt++ !!}</td>
								<td class=" ">
									<?php
									echo "<a href='/admincp/them-sinh-vien-lhp/".$thongtinchitiet[0]->id."'>".$thongtinchitiet[0]->tenlop."</a>";
									?>
								<br/>
								<?php
									//LẤY TẤT CẢ SINH VIÊN CỦA LỚP ĐÓ
									$sql = "SELECT masv FROM table_svlophocphan where idlop=". $item->lhp_id;
									
									$thongtinchitiet2 = DB::select($sql);
									if ($server[0]->value1 == "1"){
										$thongtinchitiet2 = DB::connection("dktc")->select($sql);
									}
									
									$svtong = array();
									foreach ($thongtinchitiet2 as $value) 
									$svtong[] = $value->masv;
									
									
									echo "Sỉ số: ".count($svtong);
									?>
								
								</td>
								
								<td>
								<div class="row">
								<?php
									//LẤY TẤT CẢ SINH VIÊN CỦA LỚP THỰC HÀNH
									$sql = "SELECT tenlop, id FROM table_lophocphan WHERE id IN (SELECT id FROM table_lophocphan where lhp_id=". $item->lhp_id.")";
									$thongtinchitiet3 = DB::select($sql);
									//$svtong = array();
									$array_sv_tongth = array();
									
									foreach ($thongtinchitiet3 as $value) {
										$sql = "SELECT masv FROM table_svlophocphan WHERE idlop = ".$value->id;
										
										$thongtinchitiet4 = DB::select($sql);
										if ($server[0]->value1 == "1"){
											$thongtinchitiet4 = DB::connection("dktc")->select($sql);
										}
										
										echo "<div class='col-md-3'><a href='/admincp/them-sinh-vien-lhp/".$value->id."'>".$value->tenlop."</a></div>";
										
									}
									echo "</div><br/><div class='row'>";
									
									foreach ($thongtinchitiet3 as $value) {
										$sql = "SELECT DISTINCT(masv) FROM table_svlophocphan WHERE idlop = ".$value->id;
										
										$thongtinchitiet4 = DB::select($sql);
										if ($server[0]->value1 == "1"){
											$thongtinchitiet4 = DB::connection("dktc")->select($sql);
										}
										
									
										echo "<div class='col-md-3'>";
										
										$svtongcon = array();
										foreach ($thongtinchitiet4 as $value1){ 
											$svtongcon[] = $value1->masv;
											
											$du = array_diff($svtongcon, $svtong); 
											$sv_trung = array();
											foreach ($du as $a){
												if (!in_array($a, $sv_trung)){
													$sv_trung[] = $a;
													echo "<span style='color:red'>".$a."</span><br/>";
												}
											}
										}
										echo count($svtongcon)."<br/>";
										echo "</div>";
										
										
										$array_sv_tongth = array_merge($svtongcon, $array_sv_tongth);
									}
									?>
								</div>
								</td>
								<td>
								<?php
								//GÔP SV CỦA 2 NƠI
								
								$du_cha = array_diff($svtong,$array_sv_tongth); 
								$sv_trung = array();
								foreach ($du_cha as $a){
									if (!in_array($a, $sv_trung)){
										$sv_trung[] = $a;
										echo "<span style='color:red'>".$a."</span><br/>";
									}
								}
								
								?>
								</td>
							
							  </tr>
							 @endforeach

						  </tbody>
						</table>
					</div>
					<div style="float:right">

				
			</div>
            </div>
			
			
        </div>
		<script>
		var count= 1;
		var chars= 7;
		
		function chuyenemail(){
			listemail = $("#listsv").val().split("\n");
			request = "";
			for(i=0; i<listemail.length;i++){
				request += listemail[i]+"_";
			}
			
			
			$.get( "/gv/ajax-chuyen-email-to-masv?list_email="+request, function( data ) {
				
				var regex = /<br\s*[\/]?>/gi;
				$("#listsv").val(data.replace(regex, "\n"));

			});
		}
		
		function copy(id)  {
			$.get( "/admincp/danh-sach-masv/"+id, function( data ) {
				data = data.replaceAll("<br/>", "\n");
				
			  $( "#listsv" ).html( data );
			  
			});
		}
		$(document).ready(function () {
			
			$('#listsv').keyup(function() {
				 $(this).val($(this).val().toUpperCase());
					var v = $(this).val();
					var vl = v.replace(/(\r\n|\n|\r)/gm,"").length;   
				if (parseInt(vl/count) == chars) {
					$(this).val(v + '\n');
				count++;
				}
			});
		});
		</script>
        <!-- /top tiles -->
    </div>
    <!-- /page content -->
    
@stop