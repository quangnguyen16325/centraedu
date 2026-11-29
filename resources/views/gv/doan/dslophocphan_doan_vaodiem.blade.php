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
        <h2>Nhập và in bảng điểm hướng dẫn Đồ Án <?php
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
         </h2>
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
            <th>Sỉ số </th>
            <th class="hidden-xs">Giảng viên hướng dẫn</th>
            <th>Các mốc thời gian</th>
            <th>Thao tác</th>
			</tr>
          </thead>

          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; ?>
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
                <td class="hidden-xs" align="center">
					<?php
						
							echo $stt." ";
							$stt++;
						
					?>
				</td>
                <td class=" "><a href="/gv/quan-ly-sinh-vien-lhp-doan/<?php echo $item->id; ?>">{!! $item->tenlop !!}</a>
				
				</td>
				<td>
				<?php echo $dsdanop != null ? $dsdanop->total : "<span style='color: red'>0</span>";?>/<?php echo $c != null ? $c->total : "<span style='color: red'>0</span>";?>
				<a href='them-sinh-vien-lhp/<?php echo $item->id;?>' style='color:white'>_</a>
				</td>
                
                <td  class="hidden-xs"width="">{!! $item->chucdanh !!}.{!! $item->hodem !!} {!! $item->ten !!}</td>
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
				
					<?php
					if ($item->khaothi_sokhop != ""){
					?>
					
					<a href="#"><button type="button" disabled class="btn btn-primary">Nhập điểm<br class="visible-xs"> hướng dẫn</button></a><br/>
					<?php }else{ ?>
					<a href="/gv/nhap-diem-do-an/<?php echo $item->id; ?>"><button type="button" class="btn btn-primary">Nhập điểm<br class="visible-xs"> hướng dẫn</button></a><br/>
					<?php } ?>
					<a href="/gv/bang-diem-huong-dan-do-an/<?php echo $item->id; ?>"><button type="button" class="btn btn-success">In bảng điểm<br class="visible-xs">  hướng dẫn</button></a><br/>
				
				
					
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
	
	function check(a){
		ketqua = $('#'+a).is(':checked');
		
		temp = $('#'+a).attr("id").split("_");
		id = temp[1];
		
		
		 if ($(".phong_"+id). children("option:selected"). val() == null || $(".phong_"+id). children("option:selected"). val() == "undefined"){
		 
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
				echo "'".$item->thu."_".$item->tiet."_".$item->phong."'";
				if ($i != count($dsLophp)){
					echo ",";
				}
			}
			?>
			];
			$("#loading").show();
			$.getJSON( "/phong-ranh/"+ngay+"/"+tiet, function( data ) {
				$(".phong_"+id).show();
				$(".phong_"+id).html("");
				
				  $.each( data, function( key, val ) {
					  
					  temp = val.split("_");
					  if (temp.length==2){
						$(".phong_"+id).append(new Option(temp[1], temp[0]));  
					  }else{
						  
						  
						  $(".phong_"+id).append($('<option>').val(temp[0]).text(temp[1]+" (đã sử dụng)").attr("disabled", true));
						  
						  if (ngay == "2020-11-02") ngay = "Hai";
						  if (ngay == "2020-11-03") ngay = "Ba";
						  if (ngay == "2020-11-04") ngay = "Tư";
						  if (ngay == "2020-11-05") ngay = "Năm";
						  if (ngay == "2020-11-06") ngay = "Sáu";
						  if (ngay == "2020-11-07") ngay = "Bảy";
						  for (i=0; i<array_danghuongdan.length;i++){
							  
							  
							if(ngay+ "_"+tiet+ "_"+temp[1].replace("V.", "") == array_danghuongdan[i].replace(">", "")){
								
								$('.phong_'+id+' option[value="'+temp[0]).text(temp[1]+" (đã sử dụng)"+'"]').attr("disabled", false).text(temp[1]+" (bạn đang hướng dẫn ĐA)");
							}
						  }
						
					  }
				  });
				 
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
								$(this).attr('disabled', true);
								break;
							}
							
							//KIEM TRA GV DANG DAY
							if ($(this).text()+"day" == tiet){
								$(this).text(this.text+" (giảng viên cấn dạy)");
								$(this).attr('disabled', true);
								break;
							}
							
							//SV CAN HOC
							if ($(this).text() == tiet){
								phantram = 100 - parseInt((sv.split("/")[0] / sv.split("/")[1]) * 100);
								
								
								
								if (phantram < 55){
									$(this).text(this.text+" cấn ("+sv.split("/")[0] + " sinh viên bận học - "+phantram+"% sv rảnh)");
									$(this).attr('disabled', true);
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
          $('.hocky').change(function(){
              var hocky = $(this).val();
              var namhoc = "<?php echo (isset($_GET['namhoc']) && $_GET['namhoc'] != "") ? $_GET['namhoc'] : "" ;?>";
			  window.location.href = "?hocky="+hocky+"&namhoc="+namhoc;
              
          });
		  $('.namhoc').change(function(){
              var namhoc = $(this).val();
              var hocky = "<?php echo (isset($_GET['hocky']) && $_GET['hocky'] != "") ? $_GET['hocky'] : "" ;?>";
			  window.location.href = "?hocky="+hocky+"&namhoc="+namhoc;
              
          });
      });
    </script>
<div id="loading" style="display:none; position: fixed; width: 100%; background: #FFF; height: 100%;  z-index:10000 !important; top:0px; left:0px">
	<img src="<?php echo env('CDN_URL');?>/images/popup/loading.gif"  style="top: 50%; left: 60%; position:fixed; margin-top: -100px; margin-left: -250px; width:96px;" />
	</div>
  <!-- /top tiles -->
<!-- /page content -->
@stop