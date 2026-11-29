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
    
    </div>
  </div>
</div>

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
       
      <script>
	  $(document).ready(function() {
			$('#printpdf').DataTable( {
				dom: 'Bfrtip',
				buttons: [
					'copyHtml5',
					'excelHtml5',
					'csvHtml5',
					'pdfHtml5'
				]
			} );
			
			$('.table').dataTable();
		} );
	  </script>
					<ul class="nav navbar-left panel_toolbox">
						 <li class="">
							<a onclick="myFunctionDiemDanh()" ><button type="submit" class="btn btn-primary" style="float:right;">ĐỒNG Ý VÀO ĐIỂM NHANH THEO KHUYẾN NGHỊ</button></a>
						  </li>
						  
					</ul>
        <!-- <a href="{!! URL::route('gv.bangDiemgiuaky',$lophp['id']) !!}"><button type="submit" class="btn btn-success" style="float:right;">IN BẢNG ĐIỂM GIỮA KỲ</button></a>  -->
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
	<style>  
	th, td {
	  padding: 15px;
	}
	</style>  
	
	<script src="https://code.jquery.com/jquery-3.5.1.js"></script> 
	<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script> 
	<script src="https://cdn.datatables.net/buttons/1.7.0/js/dataTables.buttons.min.js"></script> 
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script> 
	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script> 
	<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script> 
	<script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.html5.min.js"></script> 
	<script src="https://cdn.datatables.net/buttons/1.7.0/js/buttons.print.min.js"></script> 
<script>
$(document).ready(function() {
    $('#diemd').DataTable( {
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]
    } );
} );

$(document).ready(function () {

	$(".side-menu li:nth-child(4) ul").show();
	$(".side-menu li:nth-child(4) ul li:nth-child(3)").addClass("current-page");
	});
</script>
        <table  style="width:100%" class="table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th align="center">STT</th>
            <th>Mã Sinh viên</th>
            <th>Họ đệm</th>
            <th>Tên</th>
            <th>Lớp SH</th>
			
           
                  <th align="center">Điểm danh</th>
          
            <th>Điểm chuyên cần</th>
            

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
                <td class=" ">{!! $item->masv !!}</td>
                <td class=" ">{!! $item->hodem !!}</td>
                <td class=" ">{!! $item->ten !!}</td>
                <td align="center" class=" ">{!! $item->tenlop !!}</td>
                <td class=" ">	
					<?php
					$khuyennghi_cc = " 10";
					if ($sobuoivang != null) {
						$khuyennghi = "0/".json_encode($sobuoivang) ." buổi";
						foreach ($arr_vangnghi as $part){
							
							if($part->masv == $item->masv){
								$khuyennghi_cc = 10 - round($part->solannghihoc / json_encode($sobuoivang), 1) * 10;
								$khuyennghi = "". $part->solannghihoc ."/ ".json_encode($sobuoivang)." buổi";
							}
							
						}
						echo "Vắng ". $khuyennghi;
					}
					?>
				</td>
                <td class=" ">
					<?php
					echo $khuyennghi_cc;
					?>
				</td>
              </tr>
             @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
<script type="text/javascript">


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
    
	$('.chuyen_can_cb').click(function() {
        $('.chuyen_can').attr("disabled", !this.checked);
    });
    $('.bai_tap_cb').click(function() {
        $('.bai_tap').attr("disabled", !this.checked);
    });
    $('.giua_ky_cb').click(function() {
        $('.giua_ky').attr("disabled", !this.checked);
    });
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
		$("#loading").show();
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
	   
			$("#loading").hide();
			reload();
		}
   
    }
function tabE(obj,e, ma){ 
   var e=(typeof event!='undefined')?window.event:e;// IE : Moz 
   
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
		$(document.body).find('*').each(function() {
			if (!canhbaosai){
				if($(this).hasClass('sai')){ //class replacing..many ways to do this :)
					Swal.fire({
					  icon: 'error',
					  title: 'Điểm của sinh viên chưa chính xác',
					  text: 'Hiện tại hệ thống phát hiện điểm tổng kết học phần chưa chính xác. Giảng viên vui lòng kiểm tra điểm thành phần lại và nhập lại!'
					})
					canhbaosai = true;
				}
			
				
			}
		});
	});
	


</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>

	<div id="loading" style="display:none; position: fixed; width: 100%; background: #FFF; height: 100%; z-index:1000">
	<img src="<?php echo env('CDN_URL');?>/images/popup/loading.gif"  style="top: 50%; left: 70%; position:fixed; margin-top: -100px; margin-left: -250px; width:96px;" />
	</div>
<!-- /page content -->
@stop