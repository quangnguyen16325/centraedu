@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

 
  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        
		<h2>Danh sách sinh viên vắng &nbsp;
		
		<select class="hocky form-control" style="display: inline; width: auto;">
				
							<option selected value="1">ngày hôm nay</option>
							<!--
							<option  value="2">tuần qua</option>
							<option  value="3">tháng qua</option>
							<option  value="4">quý qua</option>-->
						
				</select>
		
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
            <th>Lớp học phần</th>
            <th>Lớp SH</th>
            <th>Thời gian vắng</th>
            <th>Tình trạng</th>
<!--            <th>Liên lạc gia đình</th>-->
          </tr>
          </thead>

          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; ?>
            @foreach($dsvang as $item)
			
			<?php
			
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
				
				<?php echo $item->dienthoai;?> |
				<?php echo $item->dienthoaigiadinh;?>
				
<br/><?php echo $item->email;?>
</td>
                <td class=" ">{!! $item->tenlop !!}</td>
                <td class=" ">{!! $item->tenlopsh !!}</td>
				<td class=" ">{!! Carbon\Carbon::parse($item->ngaynghi)->format("h:i:s d-m-Y") !!}</td>
                <td class=" ">Đã vắng 
				@if( $soluong >=3 )
                      <b><code style="color: red"> {!! $soluong !!} </code>
				 @else {!! $soluong !!} 
                  @endif
				
				
				buổi trong học kỳ<br/>
				<a target="_blank" href="/chunhiem/tim-gvcn?masv=<?php echo $item->masv;?>"><button class="btn btn-light">Chi tiết vắng</button></a>
				<a target="_blank" href="/admincp/xac-nhan-hoc?masv=<?php echo $item->masv;?>"><button class="btn btn-light">Xem đăng ký tín chỉ</button></a><br/>
				<a target="_blank" href="/chunhiem/tim-gvcn?masv=<?php echo $item->masv;?>"><button class="btn btn-light">Tình trạng học phí</button></a><br/>
				</td>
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