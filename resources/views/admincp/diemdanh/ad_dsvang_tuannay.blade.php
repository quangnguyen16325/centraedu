@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

 
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        
		<h2>Danh sách sinh viên vắng tuần này
		
</h2>
		
		<div class="clearfix"></div>
	</div>
	
      <div class="x_content">
      
        <table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th>STT</th>
            <th>Mã SV</th>
            <th>Sinh viên vắng</th>
            <th>Liên lạc</th>
            <th>Lớp SH</th>
            <th>Thời gian vắng</th>
            <th>Tình trạng</th>
<!--            <th>Liên lạc gia đình</th>-->
          </tr>
          </thead>

          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; 
		  

		  $masvs = array();
		  
		  
		  ?>
            @foreach($dsvang as $item)
			<?php
			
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
                <td class=" " align="center">
				
				<?php
				if (!in_array($item->masv, $masvs)){
					echo $stt++;
				}
				
				?>
				</td>
                
                <td class=" ">{!! $item->masv !!}</td>
                <td class=" " style="font-size:16px">{!! $item->hoten  !!} </td>
                <td class=" ">
			{!! $item->dienthoai !!}
			<br/>
			{!! $item->dienthoaigiadinh !!}
</td>
                <td class=" ">{!! $item->tenlopsh !!}</td>
                
				<td class=" ">{!! Carbon\Carbon::parse($item->ngaynghi)->format("h:i:s d-m-Y") !!}</td>
                <td class=" ">
				<?php
				
				if (!in_array($item->masv, $masvs)){
					?>
				<a target="_blank" href="/ctsv/quan-ly-sinh-vien/<?php echo $item->masv;?>/xem"><button class="btn btn-success">Chi tiết SV</button></a>
				<a target="_blank" href="/chunhiem/tim-gvcn?masv=<?php echo $item->masv;?>"><button class="btn btn-light">Chi tiết vắng</button></a>
				<a target="_blank" href="/admincp/xac-nhan-hoc?masv=<?php echo $item->masv;?>"><button class="btn btn-light">Xem đăng ký tín chỉ</button></a><br/>
				<a target="_blank" href="/chunhiem/tim-gvcn?masv=<?php echo $item->masv;?>"><button class="btn btn-light">Tình trạng học phí</button></a><br/>
				<?php } ?>
				</td>
				
				<?php
				
				if (!in_array($item->masv, $masvs)){
					
					$masvs[] = $item->masv;
				}
				?>
        <!--
                <td class=" ">
				
				<button class="btn btn-warning">Gửi email gia đình</button><br/>
				<button class="btn btn-success">Liên lạc ĐT gia đình</button>

				</td>-->
                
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
	</div>
  </div>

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
      });
  </script>

  <!-- /top tiles -->
<!-- /page content -->
@stop