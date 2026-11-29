@extends('gv.master')
@section('content')

<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
  <div class="x_panel">
    <div class="x_title"> <h2>Danh sách Sinh viên lớp học phần: <b><u>{!! $lophp['tenlop'] !!}</u></b>. 
		
		<?php 
		$sobuoivang = 0;
		if (count($max_vangnghi)> 0) {
			for ($iz = 0; $iz < count($max_vangnghi); $iz++){
				$sobuoivang += $max_vangnghi[$iz]->maxnghi;
			}
			?>
		<i>Giảng viên đã điểm danh {{$sobuoivang}} buổi học</i>
		<?php }else{ ?>
		<i>Giảng viên chưa điểm điểm danh lần nào</i>
		<?php } ?>
		</h2> 
      <ul class="nav navbar-right panel_toolbox">
        <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
        </li>
        <li><a class="close-link"><i class="fa fa-close"></i></a>
        </li>
      </ul>
      <div class="clearfix"></div>
    </div>
    <div class="x_content">
      <form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left">
        - <span style="">Giảng viên nhập điểm vào các cột điểm. Học phần này có trọng số là: 
		<?php
		
		if (count($trongso) == 0){
			$trongso = array();
			$trongso[] = (object) ['id' => '1', 'matrongso' => 'chuyen_can', 'trongso' => '0.2', 'trongsothat' => '0.2',  'tentrongso' => 'Chuyên cần'];
			$trongso[] = (object) ['id' => '3', 'matrongso' => 'giua_ky', 'trongso' => '0.2', 'trongsothat' => '0.2',  'tentrongso' => 'Giữa kỳ'];
			$trongso[] = (object) ['id' => '4', 'matrongso' => 'cuoi_ky', 'trongso' => '0.6', 'trongsothat' => '0.6',  'tentrongso' => 'Cuối kỳ'];
			$tsLhp = App\Entity\TrongsoLHP::select('id','id_trongso','trongso')->where('id_lhp',568)->orderBy('id_trongso')->get()->toArray();
		}
		
		//$tsLhp = TrongsoLHP::select('id','id_trongso','trongso')->where('id_lhp',752)->orderBy('id_trongso')->get()->toArray();
		
		?>
		@foreach($trongso as $item_ts)
			<?php
			if ($item_ts->trongso == 0) continue;
			?>
                  {!! $item_ts->tentrongso !!} = {!! $item_ts->trongsothat !!};
            @endforeach
		</span><br>
        - Sau khi nhập điểm, Giảng viên <b>LƯU ĐIỂM</b> lại trước khi <b>IN BẢNG ĐIỂM HOÃN THI</b> và ký để nộp về phòng Khảo thí và ĐBCLGD.<br/>- Mọi thắc mắc liên quan tới nhập điểm, bảng điểm Quý thầy cô vui lòng liên lạc trực tiếp với cô Ngân (0905603504) để được hỗ trợ.
      </form>
    </div>
  </div>
</div>

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
       
        <ul class="nav navbar-right panel_toolbox">
                      
                      <li class="">
                        <a href="#" onclick="reload()" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><button type="submit" class="btn btn-success" style="float:right;">LƯU ĐIỂM</button></a>
                      </li>
                      <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><button type="submit" class="btn btn-success" style="float:right;">IN BẢNG ĐIỂM HOÃN THI</button></a>
                        <ul class="dropdown-menu" role="menu">
                          <li><a data-toggle="GV click vào đây để nhập điểm cuối kỳ và điểm thành phần" href="{!! URL::route('gv.bangDiemcuoikyHoanThi',$lophp['id']) !!}">Bảng điểm cuối kỳ dành cho SV hoãn thi</a>
                          </li>
                          <li><a data-toggle="Bảng điểm này chỉ phục vụ lưu điểm tổng hợp thông tin cho giảng viên, không nộp phòng KT&ĐBCLGD" href="/gv/diem-hoc-phan/<?php echo $lophp['id'];?>">Lưu điểm tổng hợp</a>
                          </li>
                        </ul>
                      </li>
                      
                    </ul>
					
        <!-- <a href="{!! URL::route('gv.bangDiemgiuaky',$lophp['id']) !!}"><button type="submit" class="btn btn-success" style="float:right;">IN BẢNG ĐIỂM GIỮA KỲ</button></a>  -->
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <table style="background: #FFF" class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th width="1%" align="center">STT</th>
            <th><span class="ma_email">Mã SV/Email</span> 
			<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-toggle-on" viewBox="0 0 16 16">
			  <path d="M5 3a5 5 0 0 0 0 10h6a5 5 0 0 0 0-10H5zm6 9a4 4 0 1 1 0-8 4 4 0 0 1 0 8z"/>
			</svg>
			<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" style="display:none" class="bi bi-toggle-off" viewBox="0 0 16 16">
			  <path d="M11 4a4 4 0 0 1 0 8H8a4.992 4.992 0 0 0 2-4 4.992 4.992 0 0 0-2-4h3zm-6 8a4 4 0 1 1 0-8 4 4 0 0 1 0 8zM0 8a5 5 0 0 0 5 5h6a5 5 0 0 0 0-10H5a5 5 0 0 0-5 5z"/>
			</svg>
			</th>
            <th>Họ đệm</th>
            <th>Tên</th>
            <th>Lớp SH</th>
			
              <?php
			  
                $trongso_nhapdiem = explode(",", $dotnhapdiem['trongso']);
                $i=count($trongso_nhapdiem);
				
				
              ?>
			  
			  
            @foreach($trongso as $item_ts)
			<?php
			if ($item_ts->matrongso == "do_an") continue;
			?>
              <!--  <th align="center">{!! $item_ts->tentrongso !!}</th>-->	
              
                  <th align="center">{!! $item_ts->tentrongso !!}</th>
            @endforeach
            <th>Điểm TB</th>
            <th>Điểm chữ</th>
            <th>Ghi chú</th>

          </tr>
          </thead>

          <tbody>
          <?php $stt=1; ?>
            <?php
            /*if (count($results) > 0 && sizeof($results) > 0){
            for($i=0; $i<count($results); $i++) {
                $stt = $i+1; */?>

            @foreach($dssvlhp as $item)
			
              <tr class="even pointer">
                <td align="center" class=" ">{!! $stt++ !!}</td>
                <td class=" "><span class="div_masv">{!! $item->masv !!}</span><span class="div_email">{!! $item->email !!}</span></td>
                <td class=" ">{!! $item->hodem !!}</td>
                <td class=" ">{!! $item->ten !!}</td>
                <td align="center" class=" ">{!! $item->tenlop !!}</td>
                <?php $diem_item = explode(",", $item->diem_phu); 
				
				if (count($diem_item) < 4) {
					$diem_item = explode(",", ",,,,"); 
				}
				
				$congthuc = "";
				$total = 0.0;
				$ii = 0;
				$hienthidiem = 0;
				?>

                @foreach($trongso as $item_ts)
                    <?php 
					if ($item_ts->matrongso == "do_an") continue;
			
			
                      $ts = $item_ts->id - 1;
					  $real = 0.0;
                    ?>
                    <td align="center" class=" ">
                      @if(in_array($item_ts->matrongso,$trongso_nhapdiem))
						  
                        <input type="text" 
						<?php 
						$khuyennghi = "";
						$khuyennghi_cc = 0.0;
						if ($item_ts->tentrongso == "Chuyên cần") {
							if ($sobuoivang != null) {
							$khuyennghi = "0/".json_encode($sobuoivang)."=10đ";
							foreach ($arr_vangnghi as $part){
								if($part->masv == $item->masv){
									$khuyennghi_cc = 10 - round($part->solannghihoc / json_encode($sobuoivang), 1) * 10;
									$khuyennghi = "". $part->solannghihoc ."/".json_encode($sobuoivang)."= ".$khuyennghi_cc."đ";
								}
								
							}
							echo "placeholder='$khuyennghi' title='Hệ thống truy xuất từ điểm danh khuyến nghị $khuyennghi'";
						}
						}?>
						value="{!! $diem_item[$ts] !!}" 
						class="{!! $item_ts->matrongso !!} form-control" name="{!! $item->masv !!}-{!! $item_ts->matrongso !!} {!! $item_ts->matrongso !!} diem-hoc-phan" size="5" onkeypress="return tabE(this,event,'{!! $item_ts->matrongso !!}')" maxlength="4" onchange="myFunction('{!! $item->masv !!}','{!! $item_ts->matrongso !!}',this.value)">
						<?php if ($item_ts->tentrongso == "Chuyên cần") {
							$khuyennghi_cc = $khuyennghi_cc ? $khuyennghi_cc  : 10;
							?>
						
						<input type="hidden" class="cc" value="<?php echo $item->masv."_".$khuyennghi_cc;?>" />
						<?php } ?>
                      @else
                        <input type="text" readonly value="{!! $diem_item[$ts] !!}" disabled="disabled" class="{!! $item_ts->matrongso !!} form-control" name="{!! $item->masv !!}-{!! $item_ts->matrongso !!} {!! $item_ts->matrongso !!} diem-hoc-phan" size="5" onkeypress="return Validate(event);" maxlength="3" onchange="myFunction('{!! $item->masv !!}','{!! $item_ts->matrongso !!}',this.value)">
                      @endif
                    </td>

					<?php 
					
					//$congthuc .= $diem_item[$ts]."_".$item_ts->matrongso."-".$tsLhp[$ii]['trongso']."-";
					if ($diem_item[$ts] != "") $hienthidiem++;
					$real += round((float)$diem_item[$ts]*(float)$tsLhp[$ii]['trongso'], 1);


					$total= $total + $real;


					$congthuc .= $diem_item[$ts]."*".$tsLhp[$ii]['trongso']."(".$real.")"."+";


					$ii++;
					?>
                @endforeach

                  <?php 
						
						$ts=0; 
						$congthuc = substr($congthuc, 0, -1);
						
						$total = round ($total,1);
						if ($total != (double)$item->diemt10) {
							$congthuc .= $total." <span class='sai' data-id='".$item->masv."' style='color:red'>(sai)</span>";
						}else{
							$congthuc = "";
						}
						if ($hienthidiem <3) {
							$item->diemt10 = "";
							$item->diemchu = "";
						}
						
				  ?>
                <td class=" "><span class="diemthang10">{!! $item->diemt10 !!}</span>
				
				<?php
				
				
				?>
				<span style="color: #CCC"><i>{!! $congthuc !!}</i></span>
				</td>
                <td class=" ">{!! $item->diemchu !!}</td>
                <td class=" ">{!! $item->ghichu !!}
				<?php
				$another = DB::select("SELECT ghichu FROM table_svlophocphan WHERE masv = ? AND hocphan_id = ?", [$item->masv, $item->hocphan_id]);
				$count = 0;
				foreach ($another as $a){
					$count++;
					if ($count == 1) continue;
					if ($a->ghichu != "") echo "<br/>- ".$a->ghichu;
				}
				//KIEM TRA XEM THU CO HOC PHAN THUC HANH KHAC KHONG
				/*
					if ($item->trangthai == 1 && $thoigiankhoa < time()){
						if (isset($_GET['nhap']) && $_GET['nhap'] == "gk"){
							echo "<span style='color: red'>SV chưa nộp HP</span>";
						}
					}
					*/
					if ($item->trangthai == 1){
						echo "<br/><span style='color: red'>Chưa nộp HP</span>";
						
					}
					
				?>
				
				
				</td>
              </tr>
             @endforeach

          </tbody>
        </table>
      </div>
	  </div>
<script type="text/javascript">
		$(function() {
			$(".side-menu li:nth-child(4) ul").show();
			$(".side-menu li:nth-child(4) ul li:nth-child(3)").addClass("current-page");
		});
		
  function reload(){
    location.reload();
  }
   

  function Validate(event) {
	    var regex = new RegExp("^[0-9-,.?]");
        var key = String.fromCharCode(event.charCode ? event.which : event.charCode);
        if (!regex.test(key)) {
            event.preventDefault();
            return false;
        }
		
    }
    
	
        $('.chuyen_can').attr("disabled", !this.checked);
    
        $('.bai_tap').attr("disabled", !this.checked);
    
        $('.giua_ky').attr("disabled", !this.checked);
    
    $('.cuoi_ky_cb').click(function() {
        $('.cuoi_ky').attr("disabled", !this.checked);
    });
    $('.do_an_cb').click(function() {
        $('.do_an').attr("disabled", !this.checked);
    });

    function sendPoint(_idlop)
    {
        var url = "{{ url('send_point') }}";
        var token = '{{ csrf_token() }}';

        $.post(url, {
            idlophp: _idlop,
            _token: token
        }, function (data) {
           location.reload();
        });
    }
	
	function stopTabFunction(e) {
		
	  if (e.keyCode == 9) {
		e.preventDefault();
	  }
	}

    function myFunction(_masv,_trongso,_value) {
       document.addEventListener('keydown', stopTabFunction);
	   
	   $("#loading").show();
        if (_value < 0 || _value > 10) {
            alert("Điểm không chính xác");
            location.reload();
        }
        else {

            var url = "{{ url('save_diem_lophocphan') }}";
            var token = '{{ csrf_token() }}';
            var idlophp = '{!! $lophp['id'] !!}';

            //var a = parseFloat(document.getElementById('diem-hoc-phan').value);

            $.post(url, {
                masv: _masv,
                trongso: _trongso,
                diem: _value,
                idlophp: idlophp,
                _token: token
            }, function (data) {
					console.log(data);
					setTimeout(an, 50)
            });
        }
		
		function an(){
			document.removeEventListener('keydown', stopTabFunction);
	   
			$("#loading").hide();
		}

        /*var idlophp = "{!! $lophp['id'] !!}";
        $.ajax({
            type: "GET",
            url: "{{ url('save_diem_lophocphan') }}",
            data:{'masv':masv,'trongso':trongso,'diem':value,'idlophp':idlophp},
            success: function (data) {
                alert("OK");
            }
        });*/
    }

	
	
    function myFunctionDiemDanh() {


	 if (!confirm('Bạn có chắc chắn muốn nhập nhanh cột điểm chuyên cần như khuyến nghị của Hệ thống hay không?\n- Điểm Chuyên cần = Số buổi đi học / Tổng buổi điểm danh thực tế.\n- Quá trình này sẽ tốn chút ít thời gian để cập nhật tất cả điểm, vui lòng chờ đợi hoàn thành tác vụ')) return;
		$("#loading2").show();
	   var _masv = "";
	   var _value = "";
	   
	   var inputs = $(".cc");
	   for(var i = 0; i < inputs.length; i++){
		   temp = inputs[i].value;
		   temps = temp.split("_");
		   if (temps.length>1){
			   _masv += temps[0]+"_";
			   _value += temps[1]+"_";
		   }
			
		}
		_masv = _masv.slice(0, -1);
		_value = _value.slice(0, -1);
	   
	   
		var url = "{{ url('save_diem_lophocphan_diemdanh') }}";
		var token = '{{ csrf_token() }}';
		var idlophp = '{!! $lophp['id'] !!}';
	
		
		$.post(url, {
			masv: _masv,
			diem: _value,
			idlophp: idlophp,
			_token: token
		}, function (data) {
					
					setTimeout(an, 50)
        });
        
		
		function an(){
			document.removeEventListener('keydown', stopTabFunction);
	   
			$("#loading2").hide();
			reload();
		}
   
    }
function tabE(obj,e, ma){ 
    
   var e=(typeof event!='undefined')?window.event:e;// IE : Moz 
   if (e.keyCode == 46) {
        //Check if the text already contains the . character
        if (txt.value.indexOf('.') === -1) {
          return true;
        } else {
          return false;
        }
      } else {
        if (e.keyCode > 31 &&
          (e.keyCode < 48 || e.keyCode > 57))
          return false;
      }
   if(e.keyCode==13){ 
      stt = $("."+ma).index(obj)+1;
      $("."+ma).eq(stt).focus();
	  
     var ele = document.forms[0].elements; 
     for(var i=0;i<ele.length;i++){ 
       var q=(i==ele.length-1)?0:i+1;// if last element : if any other 
       if(obj==ele[i]){ele[q].focus();break} 
     } 
  return false; 
   } 
  } 
  
	$( document ).ready(function() {
		$(".bi-toggle-on").click(function(){
			$(".ma_email").html("Email/Mã SV");
			$(".bi-toggle-on").hide();
			$(".bi-toggle-off").show();
			$(".div_masv").hide();
			$(".div_email").show();
			
		});
		
		$(".bi-toggle-off").click(function(){
			$(".ma_email").html("Mã SV/Email");
			$(".bi-toggle-off").hide();
			$(".bi-toggle-on").show();
			$(".div_masv").show();
			$(".div_email").hide();
		});
		
		<?php 
		if (isset($_GET['nhap']) && $_GET['nhap'] == "gk"){
		?>
		$('.chuyen_can_cb').click();
		$('.bai_tap_cb').click();
		$('.cuoi_ky_cb').click();
		$('.do_an_cb').click();
		<?php
		}
		?>
		var canhbaosai = false;
		var array_masv = "";
		$(document.body).find('*').each(function() {
				if($(this).hasClass('sai')){ //class replacing..many ways to do this :)
					canhbaosai = true;
					masv = $(this).data("id");
					array_masv += masv+"_";
					
				}
			
		});
		<?php
		$countsai = session()->get("countsai");
		$countsai = $countsai ? $countsai++ : 0;
		session()->put("countsai", $countsai);
		?>
		
		nhieulan = <?php 
			echo $countsai > 3 ? "true" : "false";
		?>
		
		if (canhbaosai && nhieulan){
			Swal.fire({
			  icon: 'error',
			  title: 'Điểm của sinh viên chưa chính xác<?php echo $countsai;?>',
			  text: 'Hiện tại hệ thống phát hiện điểm tổng kết học phần chưa chính xác của một số sinh viên ('+array_masv+'). \r\nGiảng viên vui lòng kiểm tra điểm thành phần lại, hoặc click vào đây để hệ thống tự điều chỉnh!'
			});
			window.location.href = "/save_diem_lophocphan_sv?masv="+array_masv+"&idlop=<?php echo $lophp['id'];?>";
		}
		
	});
	


</script>
<style>
.div_email {display:none}
@media only screen and (max-width: 600px) {
.bai_tap, .giua_ky, .cuoi_ky {min-width: 45px !important}
}
</style>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>

	<div id="loading2" style="display:none; position: fixed; width: 100%; background: #FFF; height: 100%;  z-index:10000 !important; top:0px; left:0px">
	<img src="<?php echo env('CDN_URL');?>/images/popup/loading.gif"  style="top: 50%; left: 60%; position:fixed; margin-top: -100px; margin-left: -250px; width:96px;" />
	<div style="top: 60%;left: 53%;position: fixed;margin-top: -100px;margin-left: -250px;width: 400px;"><center>Vui lòng chờ trong vòng 7-10 giây để hệ thống truy vết<br/>tự tính điểm chuyên cần</center></div>
	</div>

<div id="loading" style="opacity:100;display:none; position: fixed; width: 100%; background: #FFF; height: 100%;  z-index:10000 !important; top:0px; left:0px">
	<img src="<?php echo env('CDN_URL');?>/images/popup/loading.gif"  style="bottom: 0%; right: 0%; position:fixed; margin-top: -100px; margin-left: -250px; width:96px;"/>
</div>
<!-- /page content -->
@stop