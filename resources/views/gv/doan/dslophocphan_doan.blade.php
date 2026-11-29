@extends('gv.master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<style>
body {background: #FFF}
</style>

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách Đồ Án <?php
                $hk1 = "";
                $hk2 = "";
                $hk3 = "";
              ?>
              @if (Session::get('hocky')==1)
              @php
                  $hk1 = "Học kỳ 1";
              @endphp
              @elseif (Session::get('hocky')==2)
              @php
                  $hk2 = "Học kỳ 2";
              @endphp

              @elseif (Session::get('hocky')==3)
              @php
                  $hk3 = "Học kỳ hè";
              @endphp
              @endif
				{{$hk1}}{{$hk2}}{{$hk3}}
				
              @foreach ($namhoc as $item)
                <?php
                $namhientai = "";
                
                if (Session::get('namhoc')==$item['id']){
                    echo "năm học ".$item['nambatdau'] ." - ". $item['namketthuc'];
					break;
				}
				?>
              @endforeach
         
        </h2><br style="clear:both"/><br style="clear:both"/>
		<div class="alert alert-info" role="alert">Khi gặp các vấn đề liên quan đến học phần đồ án như: danh sách sinh viên thực hiện đồ án chưa đầy đủ, thay đổi nhóm thực hiện, gia hạn thời gian nộp đề cương, Quý thầy cô vui lòng liên lạc với Giáo vụ Khoa chuyên môn hoặc chuyên viên Vũ Thu Huyền - Phòng Đào tạo <i>02363667113</i> hoặc zalo <i>0935015943</i></div>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

        </p>
        <table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th class="hidden-xs">STT</th>
            <th>Lớp học phần</th>
            <th class="hidden-xs">Sỉ số </th>
            
            <th><div style="text-align:center">Lịch tiếp sinh viên</div></th>
            <th>Các mốc</th>
            <th>Thao tác</th>
            
			</tr>
          </thead>

          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; 
		  ?>
            @foreach($dsLophp as $item)
			
			
			<?php
			
			$dsdanop = DB::table('table_svlophocphan')
			->join('table_doan','table_doan.sv_lophocphan_id','=','table_svlophocphan.id')
            ->where('table_svlophocphan.idlop',$item->id)
            ->select(DB::raw('COUNT(id) AS total'))
            ->first();
			
			
			$trongso = DB::table('table_trongso_lhp')
            ->join('table_trongso','table_trongso.id','=','table_trongso_lhp.id_trongso')
            ->where('table_trongso_lhp.id_lhp',$item->id)
            ->orderBy('table_trongso.trongso')
            ->select('table_trongso.matrongso','table_trongso_lhp.trongso','tentrongso','table_trongso.id')
            ->get();
			
			$c = DB::table('table_svlophocphan')
			->where('idlop',$item->id)
			->groupBy('idlop')
            ->select(DB::raw('COUNT(id) AS total'))
            ->first();
			
			?>
              <tr class="even pointer">
                <td  class="hidden-xs" align="center">
					<?php
						
							echo $stt." ";
							$stt++;
						
					?>
				</td>
                <td class=" "><a href="/gv/quan-ly-sinh-vien-lhp-doan/<?php echo $item->id; ?>">
				<h4>{!! $item->tenlop !!}</h4>
				
				<button type="button" class="btn btn-primary">Quản lý</button></a><br/>
				</a>
				
				</td>
				<td class="hidden-xs">
				<?php echo $dsdanop != null ? $dsdanop->total : "<span style='color: red'>0</span>";?>/<?php echo $c != null ? $c->total : "<span style='color: red'>0</span>";?>
				<a href='them-sinh-vien-lhp/<?php echo $item->id;?>' style='color:white'>_</a>
				</td>
                
                
                <td class=" " align="center">
				<form action="<?php echo route('gv.setDangKyLich');?>" method="POST">
					 <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
					
				  <!-- Modal DAY BU -->
				  <div class="modal fade" id="lich_<?php echo $item->id;?>" role="dialog">
					<div class="modal-dialog modal-lg">
					  <div class="modal-content">
						<div class="modal-header">
						<h3 class="modal-title" id="exampleModalLabel">Đăng ký lịch hướng dẫn đồ án, đề án</h3>
						  
						  
						</div>
						<div class="modal-body">
						<b>Chú ý: Quý thầy cô có thể chọn buổi hướng dẫn TRÙNG với các buổi hướng dẫn các lớp đồ án khác NHƯNG KHÔNG TRÙNG VỚI LỚP HỌC PHẦN ĐANG DẠY</b>
						<div class="table-responsive">
						  <table class="classtable tblnhapdiem" id="tbl_ds_add_baonghi" style="width: 100%; " border="1">
							<thead>
								<tr>
									<th rowspan="2">Tên lớp đồ án</th>     
									<th  style="width:120px">Thứ</th>
									<th  style="width:120px">Tiết</th>
									<th  style="width:120px">Phòng</th>
								</tr>
							</thead>
									<tbody><tr>
								<td width="40%">
									{!! $item->tenlop !!}
								</td>
								
								<td>
									<select onchange="motiet(<?php echo $item->id;?>)" id="ngaybu_<?php echo $item->id;?>" name="thu" class="form-control tietdau">
										<option value="_">(Chọn Thứ)</option>
										<option value="2022-03-14">Hai</option>
										<option value="2022-03-15">Ba</option>
										<option value="2022-03-16">Tư</option>
										<option value="2022-03-17">Năm</option>
										<option value="2022-03-18">Sáu</option>
										<option value="2022-03-19">Bảy</option>
										
									</select>
								</td>
									  
								<td>
									<select  onchange="get_phong(<?php echo $item->id;?>)" id="tiet_<?php echo $item->id;?>" name="tietdau" class="form-control tietdau">
										<option value="0">(Chọn tiết)</option>
										<option value="1-2">1->2</option>
										<option value="1-3">1->3</option>
										<option value="1-4">1->4</option>
										<option value="2-3">2->3</option>
										<option value="2-4">2->4</option>
										<option value="3-4">3->4</option>
										<option value="6-7">6->7</option>
										<option value="6-8">6->8</option>
										<option value="6-9">6->9</option>
										<option value="7-8">7->8</option>
										<option value="7-9">7->9</option>
										<option value="8-9">8->9</option>
										
									</select>
								</td>
									  
								<td>
								<select style="display:none" name="phong" class="form-control phongphong phong_<?php echo $item->id;?>"></select>
								</td>															  
							</tr>
								</tbody></table>
							</div>
							
						</div>
						
						<div class="modal-footer">
						<div class="row">
						<div class="col-md-6" style="text-align:left">
						<input onclick="check('agree_<?php echo $item->id;?>')" type="checkbox" name="checkbox" value="0" class="dy" id="agree_<?php echo $item->id;?>" /> Tôi xác nhận lịch hướng dẫn như trên để các đơn vị (phòng Đào tạo, phòng Thanh tra - Pháp chế, phòng Tổ chức - Hành chính) nắm thông tin phục vụ việc thanh tra giảng dạy
						<br/>
						<input type="hidden" checked name="email" />
						<!--<input type="checkbox" checked name="email" /> Tôi muốn gửi email cho sinh viên được biết-->
						</div>

						
						<div class="col-md-6">
						
								<input type="hidden" name="tenhocphan" value="{!! $item->tenlop !!}" />
								<input type="hidden" name="id" value="{!! $item->id !!}" />
								
						  <button type="submit" class="yeucau_<?php echo $item->id;?> btn btn-warning dongy">Đăng ký lịch hướng dẫn</button>
						  </div>
						</div>
						
						</div>
						
					  </div>
					</div>
				  </div>
				  </form>
				<?php
				if ($item->thu == "_" || $item->tiet == "_" || $item->phong == "_"){
					
				?>
				<font class="cdk" style="color: red">Chưa đăng ký</font><br/>
				
				  
				<a href="#" data-toggle="modal" data-target="#lich_<?php echo $item->id;?>" >
					<button type="button" class="btn <?php
					if (time() > strtotime($item->thoigiannop)) {

					}else{
					echo "btnR ";
					} ;?>btn-primary">Đăng ký<br class="visible-xs"> lịch gặp</button></a><br/>
				
				<?php
				}else{
				?>
				<h4>Thứ {!! $item->thu !!}</br>
				Tiết {!! $item->tiet !!} tại {!! $item->phong !!}
				</h4><a href="#" data-toggle="modal" data-target="#lich_<?php echo $item->id;?>" >
				<span class="glyphicon glyphicon-edit"></span></a><br/>
				<?php
				}
				?>
				</td>
                <td class=" ">
					<?php
					
					if($item->thoigianxacnhan == '0000-00-00 00:00:00') {}else{
					?>
					<span style="color: #008000">- <b>Xác nhận đề cương chi tiết:</b> 
					<span class="badge">
					
					<?php 
						$time = strtotime($item->thoigianxacnhan);
						echo date('d-m-Y',$time);  
					?>
					</span>
					</span><br/>
					<?php 
					}
					?>
					<span style="color: red">- <b>Nộp kết quả thực hiện đề tài:</b> 
					<span class="badge">
					<?php 
						$time = strtotime($item->thoigiannop);
						echo date('d-m-Y',$time);  
					?>
					</span>
					</span>
				</td>
                
				
				<td class=" ">
					<div class="modal fade" id="email_<?php echo $item->id;?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
					  <div class="modal-dialog" role="document">
						<div class="modal-content">
						  <div class="modal-header">
							<h5 class="modal-title" id="exampleModalLabel">Danh sách nhóm sinh viên lớp {!! $item->tenlop !!}:</h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							  <span aria-hidden="true">&times;</span>
							</button>
						  </div>
						  	<?php 
							$dslop = DB::table('table_svlophocphan')
								->join('table_sinhvien','table_svlophocphan.masv','=','table_sinhvien.masv')
								->where('table_svlophocphan.idlop',$item->id)
								->select('table_sinhvien.email')
								->get();
							
							$email_tv = "";
							foreach($dslop as $d){
								
								try{
									if ($d->email != null){
										$email_tv .= $d->email."; ";
									}
								}catch(Exception $e) {
								}
							}
							
							?>
							<form action="#" method="post">
							
                          
						  <div class="modal-body">
						   <div class="form-group">
							  <label for="comment">Email:</label>
							  
							<textarea class="form-control" rows="8"><?php echo $email_tv;?></textarea>
							<input type="hidden" name="email_tv" value="<?php echo $email_tv;?>" />
							</div>
						
						  </div>
						  <div class="modal-footer">
							<?php $title = "Thông báo lớp đồ án ".$item->tenlop;?>
							<!--<button type="submit" class="btn btn-primary">Gửi email</button>-->
							<a href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=<?php echo $email_tv;?>&su=<?php echo $title;?>" target="_blank">
								<button type="button" class="btn btn-success">Gửi Thông Báo</button>
							</a>
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
							
						  </div>
						  </form>
						</div>
					  </div>
					</div>
					
					<?php
					$url = Request::segment(2);
					?>
				
				<a href="#">
					<button data-toggle="modal" data-target="#email_<?php echo $item->id;?>" type="button" class="btn btn-success">Gửi email <br class="visible-xs">cho <br class="visible-xs">sinh viên</button>
				</a><br/>
				
					<a href="/gv/diemdanh/<?php echo $item->id; ?>"><button type="button" class="btn btn-info">Điểm danh <br class="visible-xs">đi gặp <br class="visible-xs">GVHD</button></a>
					<br/>
					<?php
					
					if($item->thoigianxacnhan == '0000-00-00 00:00:00') {}else{
						$time = strtotime($item->thoigianxacnhan);
						if (time() < $time){

					?>
					<a href="/gv/quan-ly-sinh-vien-lhp-doan/<?php echo $item->id; ?>">
					<button type="button" class="btn btn-primary">Duyệt <br class="visible-xs">đề cương<br class="visible-xs"> chi tiết</button></a>
					<br/>
				<?php
					}
					}
					?>
					<a href="/gv/quan-ly-sinh-vien-lhp-doan/<?php echo $item->id; ?>">
					<button type="button" class="btn btn-primary">Duyệt <br class="visible-xs">báo cáo<br class="visible-xs"> đồ án</button></a>
				
				
				
					
				</td>
				
              </tr>
            @endforeach
			
			<?php
			if (count($dsLophp)==0){
				?>
				<tr>
					<td align="center" colspan="8">Bạn chưa được phân công hướng dẫn môn đồ án, đề án ở học kỳ này</td>
				</tr>
				<?php
			}
			?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

   <script type="text/javascript">
	var array_phong = [
	<?php
	$i = 0;
	$array_phong_sudung = array();
	foreach($dsLophp as $item){
		$i++;
		if (!in_array($item->phong, $array_phong_sudung)){
			$array_phong_sudung[] = $item->phong;
			$phong = DB::select("SELECT id FROM table_phong WHERE (tenphong LIKE '".$item->phong."' OR tenphong LIKE 'V.".$item->phong."')");
		
			if ($phong != null){
			
				echo "'".$phong[0]->id."_".$item->phong."'";
				if ($i != count($dsLophp)){
					echo ",";
				}
			}
		}
		
	}
	?>
	];
	
	function check(a){
		ketqua = $('#'+a).is(':checked');
		
		temp = $('#'+a).attr("id").split("_");
		id = temp[1];
		
		
		 if ($(".phong_"+id). children("option:selected"). val() == null || $(".phong_"+id). children("option:selected"). val() == "179" || $(".phong_"+id). children("option:selected"). val() == "undefined"){
		 
			 alert("Vui lòng chọn đầy đủ thông tin: Ngày báo bù, tiết và phòng");
			 $('#'+a).attr("checked", false);
			 
			 return;
		 }
		if ($(".phong_"+id). children("option:selected"). val() == "0"){
			alert("Vui lòng chọn phòng học dạy bù.\nGiảng viên nên chọn lại phòng học theo thời khóa biểu");
			$('#'+a).attr("checked", false);
			return;
			}

		if (ketqua){
			
			
			$(".dongy").attr("disabled", false);
		}else{
			$(".dongy").attr("disabled", true);
		}
	}
		function get_phong(id){
			ngay = $("#ngaybu_"+id).val();
			tiet = $("#tiet_"+id).val();
			
			if (tiet == 0){					
				$(".dongy").attr("disabled", true);
			}else{
				if($(".dy").is(':checked')){
					$(".dongy").attr("disabled", false);
				}else {
					$(".dongy").attr("disabled", true);
				}
			}
			
			var array_danghuongdan = [
			<?php
			$i = 0;
			foreach($dsLophp as $item){
				$i++;
				$item->tiet = str_replace(">", "", $item->tiet);
				
				echo "'".$item->thu."_".$item->tiet."_".$item->phong."'";
				if ($i != count($dsLophp)){
					echo ",";
				}
			}
			?>
			];
			$("#loading").show();
			$.getJSON( "/phong-ranh-do-an/"+ngay+"/"+tiet, function( data ) {
				$(".phong_"+id).show();
				$(".phong_"+id).html("");
				
				  $.each( data, function( key, val ) {
					  
					  temp = val.split("_");
					  if (temp.length==2){
						$(".phong_"+id).append(new Option(temp[1], temp[0]));  
					  }else{
						  
						  $(".phong_"+id).append($('<option>').val(temp[0]).text(temp[1]+" (đã sử dụng)").attr("disabled", true));

						  
						  if (ngay == "2022-03-14") ngay = "Hai";
						  if (ngay == "2022-03-15") ngay = "Ba";
						  if (ngay == "2022-03-16") ngay = "Tư";
						  if (ngay == "2022-03-17") ngay = "Năm";
						  if (ngay == "2022-03-18") ngay = "Sáu";
						  if (ngay == "2022-03-19") ngay = "Bảy";
						  
					  }
				  });
				  
				  
				  for (i=0; i<array_phong.length;i++){
							  
					  temp = array_phong[i].split("_");
					  for (j=0; j<array_danghuongdan.length;j++){							
							if(ngay+ "_"+tiet+ "_"+temp[1].replace("V.", "") == array_danghuongdan[j]){
								$('.phong_'+id+' option[value="'+temp[0]).text(temp[1]+" (đã sử dụng)"+'"]').css("color", "#008000").attr("disabled", false).text(temp[1]+" (BẠN ĐANG HƯỚNG DẪN - CÓ THỂ CHỌN LẠI PHÒNG)");
								break;
							}
							
							if(ngay+ "_"+tiet+ "_"+temp[1].replace("", "") == array_danghuongdan[j]){
								
								$('.phong_'+id+' option[value="'+temp[0]).text(temp[1]+" (đã sử dụng)"+'"]').css("color", "#008000").attr("disabled", false).text(temp[1]+" (BẠN ĐANG HƯỚNG DẪN - CÓ THỂ CHỌN LẠI PHÒNG)");
								break;
								
							}
					  }
				  }
				 
				});
				
					setTimeout(an, 500);
	
			//2019-11-30 2
		}
		
		function motiet(id){
			
			// XOA PHONG
			$(".phong_"+id).empty();
			// XOA TIET
			$("#tiet_"+id).empty();
			
			//DISABLE
			//$(".dongy").attr("disabled", false);
			
			var url = "{{ url('get_ajax_tiet_ranh') }}?time="+$.now();
            
			array_tiet = "";
			ngay = $("#ngaybu_"+id).val();
			var myDate = new Date(ngay);
			var day = "";
			switch(myDate.getDay()){
				case 0: day = "Chủ nhật"; break;
				case 1: day = "Hai"; break;
				case 2: day = "Ba"; break;
				case 3: day = "Tư"; break;
				case 4: day = "Năm"; break;
				case 5: day = "Sáu"; break;
				case 6: day = "Bảy"; break;
				default: day = "Chủ nhật";
			}
			
			$("#loading").show();
			
			 $.ajax({
				type: "GET",
				url: url,
				cache: 'false',
				data: {ngay:ngay, id:id, day:day},
				success: function (data) {
					
					console.log(data);		
					array_tiet = data.split(",");

					
					$("#tiet_"+id)
						.empty()
						.append('<option value="0">(Chọn tiết)</option>')
						.append('<option value="1-2">1->2</option>')
						.append('<option value="1-3">1->3</option>')
						.append('<option value="1-4">1->4</option>')
						.append('<option value="2-3">2->3</option>')
						.append('<option value="2-4">2->4</option>')
						.append('<option value="3-4">3->4</option>')
						.append('<option value="6-7">6->7</option>')
						.append('<option value="6-8">6->8</option>')
						.append('<option value="6-9">6->9</option>')
						.append('<option value="7-8">7->8</option>')
						.append('<option value="7-9">7->9</option>')
						.append('<option value="8-9">8->9</option>')
					;

						
					$("#tiet_"+id+"  > option").each(function() {
						no = true;
						gvbu = false;
						gvday = false;
						for (i=0;i<array_tiet.length-1;i++){
							
							//1->2(76
							temp2 = array_tiet[i].split("(");
							//console.log(temp2);
							tiet = temp2[0];
							sv = temp2[1];
							
							//KIEM TRA GV BU
							if ($(this).text()+"bu" == tiet){
								$(this).text(this.text+" (giảng viên cấn dạy bù)");
								//$(this).attr('disabled', true);
								break;
							}
							
							//KIEM TRA GV DANG DAY
							if ($(this).text()+"day" == tiet){
								$(this).text(this.text+" (giảng viên cấn dạy)");
								//$(this).attr('disabled', true);
								break;
							}
							
							//SV CAN HOC
							if ($(this).text() == tiet){
								phantram = 100 - parseInt((sv.split("/")[0] / sv.split("/")[1]) * 100);
								
								if (phantram < 55){
									$(this).text(this.text+" cấn ("+sv.split("/")[0] + " sinh viên bận học - "+phantram+"% sv rảnh)");
									//$(this).attr('disabled', true);
								}else{
									$(this).text(this.text+" ("+sv.split("/")[0] + " / "+sv.split("/")[1]+" - "+phantram+"% sv rảnh)");
								}
								break;
							}
							
						
						}
							
						
					});
					
					$("#tiet_"+id).show();
					setTimeout(an, 100);
				}
			});
			
			
			
			
			
			
		}
		function an(){
			
			$("#loading").hide();
			
		}
		
        function loadModelsSelectHocky(_hocky,_namhoc,_id_gv)
        {
            var url = "{{ url('get_ajax_hocky') }}";
            var token = '{{ csrf_token() }}';

            $.post(url,{namhoc:_namhoc, hocky:_hocky,id_gv:_id_gv,page: 1, _token:token},function(data){
                $('.lophocphan').html(data);
            });
        }

        $(document).ready(function(){
			
			

            $('.phongphong').change(function(){
                phong_id = $(this).val();
                $id_gv = "{!! $ttGv['id'] !!}";
				
				if (phong_id == 0){					
					$(".dongy").attr("disabled", true);
				}else{
					if($(".dy").is(':checked')){
						
						$(".dongy").attr("disabled", false);
					}else {
						
						$(".dongy").attr("disabled", true);
					}
				}
            });
			
            $('.hocky').change(function(){
                $hocky = $(this).val();
                $namhoc = $('.namhoc').val();
                $id_gv = "{!! $ttGv['id'] !!}";
                loadModelsSelectHocky($hocky,$namhoc,$id_gv);
            });
			
			
			$("#guiyeucau").click(function() {
				var ten = $(this).attr("class");
				tens = ten.split(" ");
				id = tens[0];
				tens = id.split("_");
				id = tens[1];
				var phong = $(".phong_"+id).val();
				
				var tiet = $("#tiet_"+id).val();
				var ngaybu = $("#ngaybu_"+id).val();
			}); 
			
        });

    </script>
	
    <script type="text/javascript">

        $(document).ready(function(){
			if ($(".cdk").html() == "Chưa đăng ký"){
				
				$(".btnR").click();
			}
			
			
      });
    </script>
<div id="loading" style="display:none; position: fixed; width: 100%; background: #FFF; height: 100%;  z-index:10000 !important; top:0px; left:0px">
	<img src="/images/popup/loading.gif"  style="top: 50%; left: 60%; position:fixed; margin-top: -100px; margin-left: -250px; width:96px;" />
	</div>
  <!-- /top tiles -->
<!-- /page content -->
@stop