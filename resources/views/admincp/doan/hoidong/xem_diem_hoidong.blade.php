@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')

  <script>
					function sortTable() {
					  var table, rows, switching, i, x, y, shouldSwitch;
					  table = document.getElementById("sortable");
					  switching = true;
					  /* Make a loop that will continue until
					  no switching has been done: */
					  while (switching) {
						// Start by saying: no switching is done:
						switching = false;
						rows = table.rows;
						/* Loop through all table rows (except the
						first, which contains table headers): */
						for (i = 1; i < (rows.length - 1); i++) {
						  // Start by saying there should be no switching:
						  shouldSwitch = false;
						  /* Get the two elements you want to compare,
						  one from current row and one from the next: */
						  x = rows[i].getElementsByTagName("TD")[1];
						  y = rows[i + 1].getElementsByTagName("TD")[1];
						  // Check if the two rows should switch place:
						  if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
							// If so, mark as a switch and break the loop:
							shouldSwitch = true;
							break;
						  }
						}
						if (shouldSwitch) {
						  /* If a switch has been marked, make the switch
						  and mark that a switch has been done: */
						  rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
						  switching = true;
						}
					  }
					  
					  

					}
					</script>
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
  <div class="x_panel">
    <div class="x_title">
      <h2>Xem lại điểm hội đồng:</h2>
      <ul class="nav navbar-right panel_toolbox">
        <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
        </li>
        <li><a class="close-link"><i class="fa fa-close"></i></a>
        </li>
      </ul>
      <div class="clearfix"></div>
    </div>
	
	<!--
	<ul class="nav navbar-left panel_toolbox">
						 <li class="">
							<a onclick="myFunctionDiemDanh()" ><button type="submit"  class="btn btn-primary" style="float:right;">VÀO ĐIỂM</button></a>
						  </li>
						  <script>
						  function myFunctionDiemDanh() {
						 if (!confirm('Bạn có chắc chắn muốn nhập nhanh cột điểm chuyên cần như khuyến nghị của Hệ thống hay không?\n- Điểm Chuyên cần = Số buổi đi học / Tổng buổi điểm danh thực tế.\n- Quá trình này sẽ tốn chút ít thời gian để cập nhật tất cả điểm, vui lòng chờ đợi hoàn thành tác vụ')) return;
							$("#loading2").show();
						   var _masv = "";
						   var _value = "";
						   
						   var inputs = $(".chuyen_can");
						   for(var i = 0; i < inputs.length; i++){
							   temp = inputs[i].value;
							   masv = $(this).data("value");
							   if (temps.length>1){
								   _masv += masv+"_";
								   _value += temp+"_";
							   }
								
							}
							_masv = _masv.slice(0, -1);
							_value = _value.slice(0, -1);
						   alert(_masv);
						   
						   
						   return;
							var url = "{{ url('save_diem_lophocphan_diemdanh') }}";
							var token = '{{ csrf_token() }}';
							<?php
							//var idlophp = '{!! $lophp['id'] !!}';
							?>
						
							
							$.post(url, {
								masv: _masv,
								diem: _value,
								idlophp: idlophp,
								_token: token
							}, function (data) {
										
										setTimeout(an, 10)
							});
							
							
							function an(){
								document.removeEventListener('keydown', stopTabFunction);
						   
								$("#loading2").hide();
								reload();
							}
					   
						}
						</script>
					</ul>-->
    <div class="x_content">
      <form id="demo-form2" data-parsley-validate class="form-horizontal form-label-left">
        
      </form>
    </div>
  </div>
</div>
<script type="text/javascript">
				$(document).ready(function () {
					
					
					var chitiet = '<?php echo isset($_GET['masv']) ? $_GET['masv'] : 0;?>';
					if (chitiet != 0){
						$(".even").hide();
						$(".inbangdiem").hide();
						$("#luudiem").hide();
						$("#luudiem2 button").show();
						$("#ma"+chitiet).show();
						
					}
					
					
					$('body').on('click', 'a#pop', function (e) {
						e.preventDefault();
						var page = $(this).attr("href")
						var pagetitle = $(this).attr("title")
						var $dialog = $('<div></div>')
						.html('<iframe style="border: 0px; " src="' + page + '" width="100%" height="100%"></iframe>')
						.dialog({
							autoOpen: false,
							modal: true,
							height: 625,
							width: "90%",
							title: pagetitle
						});
						$dialog.dialog('open');
					});
				});
			</script>
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách Sinh viên Hội đồng: <b><u>{!! $tenhoidong !!}</u></b>. 
		
		Trong số: 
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
		
		</h2> 
       
        <ul class="nav navbar-right panel_toolbox">
                      
                      
                      <li class="inbangdiem dropdown">
                        <a href="{!! URL::route('ad.getInDiemHoiDong',$id) !!}" class="dropdown-toggle" role="button" ><button type="submit" class="btn btn-success" style="float:right;">IN ĐIỂM HỘI ĐỒNG</button></a>
					</li>
					<li class="inbangdiem dropdown">
                        <a href="{!! URL::route('ad.getInDiemHoiDongTongKet',$id) !!}" class="dropdown-toggle" role="button" ><button type="submit" class="btn btn-success" style="float:right;">IN ĐIỂM TỔNG KẾT</button></a>
                        
                      </li>
                      
                    </ul>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <table id="sortable" class="sortable table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            
            
            <th>Họ tên</th>
            <th id="sortt" class="sorttable">Tên đề tài</th>
            
            <th  class="hidden-xs" >Đề cương</th>
            <th>Kết quả thực hiện</th>
			
              <?php
			  
                $trongso_nhapdiem = explode(",", $dotnhapdiem['trongso']);
                $i=count($trongso_nhapdiem);
				
				
              ?>
			  
			  
            
            <th>Điểm hướng dẫn</th>
            <th>Điểm hội đồng</th>

          </tr>
          </thead>

		 
          <tbody>
          <?php $stt=1;


		  ?>
            <?php
            /*if (count($results) > 0 && sizeof($results) > 0){
            for($i=0; $i<count($results); $i++) {
                $stt = $i+1; */?>
			
            @foreach($dssvlhp as $item)
			
			<?php
			
				if ($item->nhom != ""){
					$nhom = DB::select("SELECT a.tendetai, a.dinhhuong,a.ketquadukien, a.filedecuong, a.xacnhandecuong, a.filebaocao, a.chophepbaove FROM table_doan AS a, table_doan AS b where a.doan_chitiet_id = b.nhom AND b.doan_chitiet_id = ?", [$item->doan_chitiet_id]);
					
					if (count($nhom) > 0) {
					
						$item->tendetai = $nhom[0]->tendetai."_";
						$item->dinhhuong = $nhom[0]->dinhhuong;
						$item->ketquadukien = $nhom[0]->ketquadukien;
						$item->filedecuong = $nhom[0]->filedecuong;
						$item->xacnhandecuong = $nhom[0]->xacnhandecuong;
						$item->filebaocao = $nhom[0]->filebaocao;
					}
				}
					if ($item->chophepbaove == '0') continue;
					?>
				
              <tr class="even pointer" id="ma<?php echo strtoupper($item->masv);?>">
                
                <td class=" ">{!! $item->hodem !!} {!! $item->ten !!} 
				<br/>{!! $item->masv !!}
				
				
				</td>
				
                <td align="left" width="25%" class=" ">
				<?php 
			
				
					echo $item->tendetai ? "<b>".$item->tendetai."</b>" : "";
				
					?>
				<?php
				if ($item->tendetai == ""){
					echo "";
				}else{
					echo $item->nhom ? "<i>Thành viên</i>" : "<br/>Trưởng nhóm";
				}
				?>
				</td>
				<td align="left" class="hidden-xs" >
				<?php
				if ($item->nhom == ""){?>
				
				 Đề cương đồ án 
				 <br/>&nbsp;+ <a href="/uploads/{!! str_replace("|", "", $item->filedecuong) !!}">Tải về</a>
				<br/>&nbsp;+ <a id="pop" title="<?php echo $item->tendetai;?> - SV thực hiện {!! $item->hodem !!} {!! $item->ten !!} {!! $item->masv !!}" href="https://docs.google.com/viewer?embedded=true&url=https://daotao.vku.udn.vn/uploads/<?php echo str_replace("|", "", $item->filedecuong); ?>">Xem nhanh</a>
				<?php } ?>
				
				</td>
                <td align="left" class=" ">
				<?php
				//TRUONG NHOM
				if ($item->nhom == ""){
					?>
					- Báo cáo kết quả thực hiện <?php echo $item->diemt10;?>
				<br/>&nbsp;+ <a href="/uploads/{!! str_replace("|", "", $item->filebaocao) !!}">Tải về</a>
				<br/>&nbsp;+ <a id="pop" title="<?php echo $item->tendetai;?> - SV thực hiện {!! $item->hodem !!} {!! $item->ten !!} {!! $item->masv !!}" href="https://docs.google.com/viewer?embedded=true&url=https://daotao.vku.udn.vn//uploads/<?php echo str_replace("|", "", $item->filebaocao); ?>">Xem nhanh</a>
				
				<?php
				if ($item->urlmanguon != ""){?>
				<br/>- <a target="_blank" href="{!! $item->urlmanguon !!}">Mã nguồn, CSDL + báo cáo</a>
				<?php 
				}
				}else{
				?>
				
				<!--Cùng nhóm với {!! $item->nhom !!}-->
				
				<?php
				}
				?>
				</td>
                <?php $diem_item = explode(",", $item->diem_phu); 
				$congthuc = "";
				$total = 0.0;
				$ii = 0;
				$iii=0;
				?>

                @foreach($trongso as $item_ts)
				
                    <?php 
					$iii++;
					
                      $ts = $item_ts->id - 1;
					  $real = 0.0;
                    ?>
                    <td align="center" class=" ">
                      @if(in_array($item_ts->matrongso,$trongso_nhapdiem))
						  
                        <input disabled type="text" 
						<?php if ($iii == 1) echo " ";?>
						value="{!! $diem_item[$ts] !!}" 
						class="{!! $item_ts->matrongso !!} form-control" data-value="{!! $item->masv !!}" name="{!! $item->masv !!}-{!! $item_ts->matrongso !!} {!! $item_ts->matrongso !!} diem-hoc-phan" size="5" onkeypress="return Validate(event);" maxlength="4" onchange="myFunction('{!! $item->idlop !!}','{!! $item->masv !!}','{!! $item_ts->matrongso !!}',this.value)" >
                      @else
                        <input disabled  type="text" readonly value="{!! $diem_item[$ts] !!}" disabled="disabled" class="{!! $item_ts->matrongso !!} form-control" name="{!! $item->masv !!}-{!! $item_ts->matrongso !!} {!! $item_ts->matrongso !!} diem-hoc-phan" size="5" onkeypress="return Validate(event);" maxlength="3" onchange="myFunction('{!! $item->idlop !!}','{!! $item->masv !!}','{!! $item_ts->matrongso !!}',this.value)">
                      @endif
                    </td>

					<?php 
					

					$real += round((float)$diem_item[$ts]*(float)$tsLhp[$ii]['trongso'], 1);					
					$total= $real;
					$congthuc .= $diem_item[$ts]."*".$tsLhp[$ii]['trongso']."(".$real.")"."+";
					$ii++;
					?>
                @endforeach

                  <?php $ts=0; 
						$congthuc = substr($congthuc, 0, -1);
						//$congthuc = "";
						$total = round ($total,1);
						if ($total != (double)$item->diemt10) {
							$congthuc .= $total." <span style='color:red'>(sai)</span>";
						}else{
							$congthuc = "";
						}
						
				  ?>
               
              </tr>
             @endforeach

          </tbody>
        </table>
		
		<li class="">
					
					<a href="#" id="luudiem2" onclick="window.location.reload()" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><button type="button" class="btn btn-success" style="display:none; float:right;">LƯU ĐIỂM</button></a>
				  </li>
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

    function myFunction(idlophp, _masv,_trongso,_value) {
       $("#loading").show();
        if (_value < 0 || _value > 10) {
            alert("Điểm không chính xác");
            location.reload();
        }
        else {

            var url = "{{ url('save_diem_lophocphan') }}";
            var token = '{{ csrf_token() }}';
         
            $.post(url, {
                masv: _masv,
                trongso: _trongso,
                diem: _value,
                idlophp: idlophp,
                _token: token
            }, function (data) {
setTimeout(an, 50)
            });
        }
    }

function an(){
			
	   
			$("#loading2").hide();
		}

		
	sortTable()
	
					
					
</script>
<img id="loading" src="/images/popup/loading.gif" style="display:none; width:64px;position: fixed; right:0px; bottom:0px; z-index:1000" />
	
  <!-- /top tiles -->
<!-- /page content -->
@stop