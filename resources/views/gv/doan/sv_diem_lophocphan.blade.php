@extends('gv.master')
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
      <h2>Hướng dẫn nhập điểm:</h2>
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
        - <b style="">Giảng viên nhập điểm điểm hướng dẫn đồ án</b>. Giảng viên căn cứ vào lịch gặp đồ án và kết quả thực hiện đề tài để đánh giá.<br>
		- Học phần này có trọng số là: 
		
			Điểm hướng dẫn = {!! $trongso[0]->trongsothat !!};
			Điểm hội đồng = {!! $trongso[1]->trongsothat !!};
        
		</span><br>
        - Sau khi nhập điểm, Giảng viên  <b>IN BẢNG ĐIỂM</b> và ký để nộp về Phòng KT&ĐBCLGD
      </form>
    </div>
  </div>
</div>
<script type="text/javascript">
				$(document).ready(function () {
					$(".fa-certificate").parent().parent().find('ul').show();
					$(".fa-certificate").parent().parent().find('ul>li:nth-child(2)').addClass("active");
					
					var chitiet = '<?php echo isset($_GET['masv']) ? $_GET['masv'] : 0;?>';
					if (chitiet != 0){
						//$(".even").hide();
						//$(".inbangdiem").hide();
						//$("#luudiem").hide();
						$("#luudiem2 button").show();
						
						$("#ma"+chitiet).css("background", "#fefebb");
						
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
							height: 825,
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
        <h2>Danh sách Sinh viên<br class="visible-xs">  <br class="visible-xs"><b><u>{!! $lophp['tenlop'] !!}</u></b>. 
		
		<?php if ($max_vangnghi['0']->maxnghi != null) {?>
		<br class="visible-xs"><i>Giảng viên đã điểm danh <br class="visible-xs">{{json_encode($max_vangnghi['0']->maxnghi)}} buổi gặp GVHD</i>
		<?php }else{ ?>
		<br class="visible-xs"><i>Giảng viên chưa điểm danh <br class="visible-xs">thông đồ án lần nào</i>
		<?php } ?>
		</h2> 
     
        <ul class="nav navbar-right panel_toolbox">
                      
                      
                      <li class="inbangdiem dropdown">
                        <a href="{!! URL::route('gv.bangDiemhuongdandoan',$lophp['id']) !!}" class="dropdown-toggle" role="button" ><button type="submit" class="btn btn-success" style="float:right;">IN BẢNG ĐIỂM</button></a>
                        
                      </li>
                      
                    </ul>
        <!-- <a href="{!! URL::route('gv.bangDiemgiuaky',$lophp['id']) !!}"><button type="submit" class="btn btn-success" style="float:right;">IN BẢNG ĐIỂM GIỮA KỲ</button></a>  -->
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <table id="sortable" class="sortable table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            
            
            
            <th>Họ tên</th>
            <th id="sortt" class="sorttable">Tên đề tài</th>
            
            <th  class="hidden-xs" >Đề cương</th>
            <th  class="hidden-xs">Kết quả thực hiện</th>
			
              <?php
			  
                $trongso_nhapdiem = explode(",", $dotnhapdiem['trongso']);
                $i=count($trongso_nhapdiem);
				
				
              ?>
			  
			  
            
            
            <th>Điểm hướng dẫn</th>
            <th class="hidden-xs">Điểm hội đồng</th>
            <th class="hidden-xs">Ghi chú GV</th>

          </tr>
          </thead>

		 
          <tbody>
          <?php $stt=1; ?>
            <?php
            /*if (count($results) > 0 && sizeof($results) > 0){
            for($i=0; $i<count($results); $i++) {
                $stt = $i+1; */
				
				
				?>
			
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
					//NEU CHUA NOP DE CUONG
					//if ($item->filedecuong == '') continue;
					if ($item->xacnhandecuong == '0') continue;
					
					//NEU CHUA NOP BAN CUOI
					//if ($item->filebaocao == '') continue;
					
					//NEU CHO PHEP BAO VE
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
				if ($item->filedecuong != ""){
					?>
				 &nbsp;+ <a href="/uploads/{!! str_replace("|", "", $item->filedecuong) !!}"><svg class="bi bi-cloud-download" width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
  <path d="M4.887 5.2l-.964-.165A2.5 2.5 0 103.5 10H6v1H3.5a3.5 3.5 0 11.59-6.95 5.002 5.002 0 119.804 1.98A2.501 2.501 0 0113.5 11H10v-1h3.5a1.5 1.5 0 00.237-2.981L12.7 6.854l.216-1.028a4 4 0 10-7.843-1.587l-.185.96z"/>
  <path fill-rule="evenodd" d="M5 12.5a.5.5 0 01.707 0L8 14.793l2.293-2.293a.5.5 0 11.707.707l-2.646 2.646a.5.5 0 01-.708 0L5 13.207a.5.5 0 010-.707z" clip-rule="evenodd"/>
  <path fill-rule="evenodd" d="M8 6a.5.5 0 01.5.5v8a.5.5 0 01-1 0v-8A.5.5 0 018 6z" clip-rule="evenodd"/>
</svg></a>
				
				
					&nbsp;+ 
				<a id="pop" title="<?php echo $item->tendetai;?> - SV thực hiện {!! $item->hodem !!} {!! $item->ten !!} {!! $item->masv !!}" href="https://docs.google.com/viewer?embedded=true&url=https://daotao.vku.udn.vn//uploads/<?php echo str_replace("|", "", $item->filedecuong); ?>"><span class="glyphicon glyphicon-search" aria-hidden="true"></span></a>
				<?php } ?>
				
				</td>
                <td align="left"   class="hidden-xs">
				
					<?php
				if ($item->filebaocao != ""){
					?>
				&nbsp;+ <a href="/uploads/{!! str_replace("|", "", $item->filebaocao) !!}"><svg class="bi bi-cloud-download" width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
  <path d="M4.887 5.2l-.964-.165A2.5 2.5 0 103.5 10H6v1H3.5a3.5 3.5 0 11.59-6.95 5.002 5.002 0 119.804 1.98A2.501 2.501 0 0113.5 11H10v-1h3.5a1.5 1.5 0 00.237-2.981L12.7 6.854l.216-1.028a4 4 0 10-7.843-1.587l-.185.96z"/>
  <path fill-rule="evenodd" d="M5 12.5a.5.5 0 01.707 0L8 14.793l2.293-2.293a.5.5 0 11.707.707l-2.646 2.646a.5.5 0 01-.708 0L5 13.207a.5.5 0 010-.707z" clip-rule="evenodd"/>
  <path fill-rule="evenodd" d="M8 6a.5.5 0 01.5.5v8a.5.5 0 01-1 0v-8A.5.5 0 018 6z" clip-rule="evenodd"/>
</svg></a>
				&nbsp;+ <a id="pop" title="<?php echo $item->tendetai;?> - SV thực hiện {!! $item->hodem !!} {!! $item->ten !!} {!! $item->masv !!}" href="https://docs.google.com/viewer?embedded=true&url=https://daotao.vku.udn.vn//uploads/<?php echo str_replace("|", "", $item->filebaocao); ?>"><span class="glyphicon glyphicon-search" aria-hidden="true"></span></a>
				<?php
				}else {
					echo "<span style='color: red'>Chưa có</span>";
				}
				?>
				<?php
				if ($item->urlmanguon != ""){?>
				<br/>- <a target="_blank" href="{!! $item->urlmanguon !!}">Mã nguồn, CSDL + slide báo cáo</a>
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
					//if ($iii == 2) break;
					//if ($item_ts->trongso == 0) continue;
                      $ts = $item_ts->id - 1;
					  $real = 0.0;
                    ?>
                    <td align="center" class="<?php echo $iii==2 ? "hidden-xs":"";?>">
                      @if(in_array($item_ts->matrongso,$trongso_nhapdiem))
						  
                        <input type="text" 
						<?php 
						if ($item_ts->tentrongso == "Chuyên cần") {
							if ($max_vangnghi['0']->maxnghi != null) {
							$khuyennghi = "0/".json_encode($max_vangnghi['0']->maxnghi)."=10đ";
							foreach ($arr_vangnghi as $part){
								
								if($part->masv == $item->masv){
									$khuyennghi_cc = 10 - round($part->solannghihoc / json_encode($max_vangnghi['0']->maxnghi), 1) * 10;
									$khuyennghi = "". $part->solannghihoc ."/".json_encode($max_vangnghi['0']->maxnghi)."= ".$khuyennghi_cc."đ";
								}
								
							}
							echo "placeholder='$khuyennghi' title='Hệ thống truy xuất từ điểm danh buổi gặp GVHD khuyến nghị $khuyennghi'";
						}
						}if ($iii == 2){
						?>
						disabled 						
						<?php
						}
						else{
							?>
							onchange="myFunction('{!! $item->masv !!}','{!! $item_ts->matrongso !!}',this.value)"
							<?php
						}?>
						value="{!! $diem_item[$ts] !!}" 
						class="{!! $item_ts->matrongso !!} form-control" name="{!! $item->masv !!}-{!! $item_ts->matrongso !!} {!! $item_ts->matrongso !!} diem-hoc-phan" size="5" onkeypress="return Validate(event);" maxlength="4" onchange="myFunction('{!! $item->masv !!}','{!! $item_ts->matrongso !!}',this.value)">
                      @else
						  
                        <input type="text" readonly value="{!! $diem_item[$ts] !!}" disabled="disabled" class="{!! $item_ts->matrongso !!} form-control" name="{!! $item->masv !!}-{!! $item_ts->matrongso !!} {!! $item_ts->matrongso !!} diem-hoc-phan" size="5" onkeypress="return Validate(event);" maxlength="3" >
                      @endif
                    </td>

					<?php 
					
					//$congthuc .= $diem_item[$ts]."_".$item_ts->matrongso."-".$tsLhp[$ii]['trongso']."-";
					
					$real += round((float)$diem_item[$ts]*(float)$tsLhp[$ii]['trongso'], 1);


					$total= $total + $real;
					
					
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
				<td class="hidden-xs" width="10%">
				<p class="note note-warning"><?php echo $item->ghichu ;?></p>
				</td>
              </tr>
             @endforeach

          </tbody>
        </table>
		
					<a href="#" id="luudiem2" onclick="window.location.replace('/gv/quan-ly-sinh-vien-lhp-doan/<?php echo $lophp['id'];?>?masv=<?php echo isset($item->masv) ? $item->masv : "";?>')" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-expanded="false"><button type="button" class="btn btn-success" style="float:right;">LƯU ĐIỂM</button></a>
				  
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
					setTimeout(an, 300)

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



		
	sortTable()
	
					
					
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>

	<div id="loading" style="display:none; position: fixed; width: 100%; background: #FFF; height: 100%; z-index:1000">
	<img src="<?php echo env('CDN_URL');?>/images/popup/loading.gif"  style="top: 50%; left: 70%; position:fixed; margin-top: -100px; margin-left: -250px; width:96px;" />
	</div>
  <!-- /top tiles -->
<!-- /page content -->
@stop