  
<style>
body{background:#fff}
</style>
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
       
        </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">
		
        </p>
		<style>
		#datatable-buttons {width: 100% !important}
		.btn-group {display:none }
		.table td:nth-child(17) {background-color: #c2e2ec}
		</style>
		
		
		<?php
		$weekday = date("l");
		$weekday = strtolower($weekday);
		switch($weekday) {
			case 'monday':
				$weekday = 'Hai';
				break;
			case 'tuesday':
				$weekday = 'Ba';
				break;
			case 'wednesday':
				$weekday = 'Tư';
				break;
			case 'thursday':
				$weekday = 'Năm';
				break;
			case 'friday':
				$weekday = 'Sáu';
				break;
			case 'saturday':
				$weekday = 'Bảy';
				break;
			default:
				$weekday = 'CN';
				break;
		}
		
			
			?>
			
		
		
		
        <table border="1" id="datatable-buttons2" class="table table-striped jambo_table bulk_action">
		
          <thead>
          <tr>
            <th class="" style="vertical-align: middle" rowspan="2">STT</th>
            
            <th style="border-left: solid 1px #ababab;vertical-align: middle" rowspan="2" >Tên lớp học phần</th>
            <th style="border-left: solid 1px #ababab;vertical-align: middle" rowspan="2" >ID giảng viên</th>
            <th style="border-left: solid 1px #ababab;vertical-align: middle" rowspan="2" >Số SV</th>
            <th style="border-left: solid 1px #ababab;vertical-align: middle; text-align:center" colspan="2" align="center">SỐ TIẾT</th>
            
            <th style="border-left: solid 1px #ababab;vertical-align: middle" rowspan="2">SỐ TIẾT</th>
		
</th>
            
          </tr>
          
          <tr>
            
            <th style="border-left: solid 1px #ababab; vertical-align: middle; text-align:center" >Lý thuyết</th>
            <th style="vertical-align: middle; text-align:center" >Thực hành</th>
            
          </tr>
          </thead>

          <tbody class="lophocphan">
          <?php $stt=1;$ten = "";
			
		  $tong = 0; $lhp_array = array();?>
            @foreach($dsLophp as $item)
			
			
			<?php
			
			
			//THAM SO
			$heso = 1;
			$tonggio = 0;
			
			$phu = 0;
			//ĐẾM SỐ LƯỢNG SV
			if ($item->lhp_id == "lopsh"){
				$soluong = 70;
			}else{
				$soluong = $item->soluong;
			}
			
			//NEU LA LOP CAO DANG
			if (strpos($item->tenlop, '*') !== false){
				continue;
			}
			$item->tenlop = str_replace("_", "", $item->tenlop);

			//KIEM TRA LOAI CAC HOC PHAN KHAC RA
			$tenlop = $item->tenlop."_".$item->id_gv;
			
			if(!in_array($tenlop, $lhp_array)){
				$lhp_array[] = $tenlop;
				
			}else{
				continue;
			}
			
			
			?>
              <tr class="even pointer">
                <td align="center">
				
				{!! $stt++ !!}
				
				</td>
				
			
				<td style="border-left: solid 1px #ddd;"title="{!! $item->tenlop !!} ({!! $item->soTC !!}TC)" class=" ">{!! $item->tenlop !!} 
				
				</td>
				
				<td>{{ $item->id_gv }}</td>
			
                <td style="border-left: solid 1px #ddd;"align="center">{!! $soluong!!}</td>
                <td style="border-left: solid 1px #ddd;" align="center">
				<?php 
				
				//LY THUYET
				if($item->lhp_id == null){
					if ($item->soTC == 3) {
						echo 45;
						$tonggio = 45;
					}
					if ($item->soTC == 2) {
						echo 30;
						$tonggio = 30;
					}
					if ($item->soTC == 1) {
						echo 15;
						$tonggio = 15;
					}
				}else if ($item->lhp_id == "lopsh"){
					echo 22.5;
					$tonggio = 22.5;
				}
				?>				
				</td>
                <td align="center">
				<?php 
				if($item->lhp_id != null){
					
			
					if ($item->soTC == 3) {
						
						echo 30;
						$tonggio = 30;
				
					}
					if ($item->soTC == 2) {
						$tonggio=15;
						echo 15;
					}
					if ($item->soTC == 1) {
						$tonggio = 15;
						echo 15;
					}
				
				}
				?>	
				</td>
           
				<td style="border-right: solid 1px #ddd;">
				
				<?php
				
				$tong+= $tonggio;
				echo $tonggio;
				?>
				</td>
                
               
              
				
				
              </tr>
            @endforeach
			<tr>
				<td></td>
				<td colspan="5">
				<b>Tổng tiết qui đổi			</b>

				</td>
				
				<td align="center"><?php echo $tong;?></td>
				
			</tr>
          </tbody>
        </table>
		
      </div>
    </div>
  </div>

  <script type="text/javascript">
   
	 function thugon(){
		 if ($(".more").html() == "-"){
			 $(".more").addClass("btn-success");
			 $(".more").removeClass("btn-warning");
			 $(".more").html("+");
			 $(".table tr:nth-child(1)>th:nth-child(7)").hide();
			 $(".table tr:nth-child(2)>th:nth-child(7)").hide();
			 $(".table tr:nth-child(2)>th:nth-child(6)").hide();
			 $(".table tr:nth-child(2)>th:nth-child(8)").hide();
			 $(".table tr:nth-child(2)>th:nth-child(9)").hide();
			 $(".table td:nth-child(15)").hide();
			 $(".table td:nth-child(12)").hide();
			 $(".table td:nth-child(13)").hide();
			 $(".table td:nth-child(14)").hide();
		 }else{
			 $(".more").addClass("btn-warning");
			 $(".more").removeClass("btn-success");
			 $(".more").html("-");
			 $(".table tr:nth-child(1)>th:nth-child(7)").show();
			 $(".table tr:nth-child(2)>th:nth-child(7)").show();
			 $(".table tr:nth-child(2)>th:nth-child(6)").show();
			 $(".table tr:nth-child(2)>th:nth-child(8)").show();
			 $(".table tr:nth-child(2)>th:nth-child(9)").show();
			 $(".table td:nth-child(15)").show();
			 $(".table td:nth-child(12)").show();
			 $(".table td:nth-child(13)").show();
			 $(".table td:nth-child(14)").show();
		 }
	 }

	 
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

  <!-- /top tiles -->
<!-- /page content -->
