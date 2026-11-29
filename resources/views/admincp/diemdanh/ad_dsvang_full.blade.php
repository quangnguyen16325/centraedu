@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

  <?php
  
  $tuanbatdau2 = $nhHienhanh->batdaunamhoc;
  $ngaybatdau2 = strtotime($tuanbatdau2);
  $khoangcach2 = time() - $ngaybatdau2;
  $tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
   
  ?>
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        
		<h2>Danh sách sinh viên đầu học kỳ
		
	
		
</h2>
		<div style="float:right"><button class="btn btn-success exportToExcel">Export Excel</button></div>
		<div class="clearfix"></div>
	</div>
	
      <div class="x_content">
      
        <table  class="table2excel table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th>STT</th>
            <th>Mã SV</th>
            <th>Sinh viên vắng</th>
            <th>Điện thoại</th>
            <th>Gia đình</th>
			<th>Email</th>
            
            <th>Lớp SH</th>
            <th>Thời gian vắng</th>
          </tr>
          </thead>

          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; 
		  $vang_unique = 0;
		  $arr_sv = array();
		  $arr_email = array();
		  ?>
            @foreach($dsvang as $item)
			
			<?php
			if (!isset($item->hoten)) continue;
			if (!in_array($item->masv, $arr_sv)){
				$arr_sv[] = $item->masv;
				if (isset($item->email)) $arr_email[] = $item->email;
			}
			$soluong = $item->songaynghi ?? 0;
			
			//$down = 0;
			//$item->tuan = str_replace(", ", ",", $item->tuan);
			
			/*
			$congatquangkhong = explode(",", $item->tuan);
			if (count($congatquangkhong) <= 1){
				for ($i=0; $i<count($congatquangkhong); $i++){
					$tchange = "";
					$bb = explode("->", trim($congatquangkhong[$i]));
					if (count($bb)>1){
						
						for ($ii = $bb[0]; $ii<=$bb[1]; $ii++){
							
							$tchange .= $ii.",";
							
						}
						
					}
					$tchange = substr($tchange, 0, -1);
					
					
					$item->tuan = str_replace($congatquangkhong[$i], $tchange, $item->tuan);
				}	
			}
			*/
			
			?>
              <tr class="even pointer">
                <td class=" " align="center">{!! $stt++ !!}</td>
                
                <td class=" ">{!! $item->masv !!}</td>
                <td class=" " style="font-size:16px">{!! $item->hoten !!}</td>
                <td class=" ">
				
					<?php echo isset($item->dienthoai) ? $item->dienthoai : "";?>
					</td>
					<td>
					<?php echo isset($item->dienthoaigiadinh) ? $item->dienthoaigiadinh : "";?>
					</td>
					<td>					
					<?php echo $item->email;?>
				</td>
                
                <td class=" ">{!! $item->tenlopsh !!}</td>
				<td class=" ">
				
				<?php
				$date = strtotime($item->ngaynghi);
				echo date('d/m/Y', $date);
				
				?></td>
                
                
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
	  
	  <div class="row">
          <div class="col-sm-12 text-center">
              {!! $dsvang->appends(request()->all())->links() !!}
          </div>
      </div>
	  
	  <h3>Số lượng sinh viên vắng (trang hiện tại): <?php echo count($arr_sv);?> <button data-toggle="modal" data-target="#email" type="button" class="btn btn-success">Gửi email</button></h3>
	  
	  <div class="modal fade" id="email" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
		  <div class="modal-dialog" role="document">
			<div class="modal-content">
			  <div class="modal-header">
				<h5 class="modal-title" id="exampleModalLabel">Danh sách sinh viên nghỉ học</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
				  <span aria-hidden="true">&times;</span>
				</button>
			  </div>
				
			  <?php
			  $email_tv = "";
			  foreach($arr_email as $e){
				  $email_tv .= $e . ", ";
			  }
			  ?>
			  <div class="modal-body">
			   <div class="form-group">
				  <label for="comment">Email:</label>
				  
				<textarea class="form-control" rows="8"><?php echo $email_tv;?></textarea>
				
				</div>
			
			  </div>
			  <div class="modal-footer">
				<?php $title = "Thông báo  ".$item->tenlop;?>
				<!--<button type="submit" class="btn btn-primary">Gửi email</button>-->
				<a href="https://mail.google.com/mail/?view=cm&fs=1&tf=1&to=<?php echo $email_tv;?>&su=<?php echo $title;?>" target="_blank">
					<button type="button" class="btn btn-success">Gửi Thông Báo</button>
				</a>
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
				
			  </div>
			</div>
		  </div>
		</div>
	</div>
  </div>
  
		<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
<script src="/public/js/jquery.table2excel.min.js"></script>
  <script type="text/javascript">
  
			
      function loadModelsSelectHocky(_hocky,_namhoc,_page)
      {
          var url   = "{{ url('get_ajax_hocky_admin') }}";
          var token = '{{ csrf_token() }}';
          $.post(url,{namhoc:_namhoc, hocky:_hocky, page:_page, _token:token},function(data){
              $('.lophocphan').html(data);
          });
      }

      $(document).ready(function(){
          $('.hocky').change(function(){
              $hocky  = $(this).val();
              $namhoc = $('.namhoc').val();
              $page   = 1;
              loadModelsSelectHocky($hocky,$namhoc,$page);
          });
      });

      function loadModelsSelectNamhoc(_hocky,_namhoc,_page)
      {
          var url   = "{{ url('get_ajax_namhoc_admin') }}";
          var token = '{{ csrf_token() }}';
          $.post(url,{namhoc:_namhoc, hocky:_hocky, page:_page, _token:token},function(data){
              $('.lophocphan').html(data);
          });
      }

      $(document).ready(function(){
          $('.namhoc').change(function(){
              $hocky  = $('.hocky').val();
              $namhoc = $(this).val();
              $page   = 1;
              loadModelsSelectNamhoc($hocky,$namhoc,$page);
          });
		  
		  $(".exportToExcel").click(function(e){
					var table = $('.table2excel');
					if(table && table.length){
						var preserveColors = (table.hasClass('table2excel_with_colors') ? true : false);
						$(table).table2excel({
							exclude: ".noExl",
							name: "Excel Document Name",
							filename: "myFileName" + new Date().toISOString().replace(/[\-\:\.]/g, "") + ".xls",
							fileext: ".xls",
							exclude_img: true,
							exclude_links: true,
							exclude_inputs: true,
							preserveColors: preserveColors
						});
					}
				});
      });
  </script>

  <!-- /top tiles -->
<!-- /page content -->
@stop