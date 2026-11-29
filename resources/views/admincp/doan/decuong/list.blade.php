@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')

<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Danh sách Đồ Án
          <small>
    <!-- /top tiles -->
    <script type="text/javascript">

        $(document).ready(function(){
          $('.hocky').change(function(){
              var hocky = $(this).val();
              var namhoc = "<?php echo (isset($_GET['namhoc']) && $_GET['namhoc'] != "") ? $_GET['namhoc'] : "" ;?>";
			  window.location.href = window.location.pathname+"?hocky="+hocky+"&namhoc="+namhoc;
          });
		  $('.namhoc').change(function(){
              var namhoc = $(this).val();
              var hocky = "<?php echo (isset($_GET['hocky']) && $_GET['hocky'] != "") ? $_GET['hocky'] : "" ;?>";
			  window.location.href = window.location.pathname+"?hocky="+hocky+"&namhoc="+namhoc;
              
          });
      });
    </script>
            <select class="hocky form-control" style="display: inline; width: auto;">
				  <?php
					$hk1 = "";
					$hk2 = "";
					$hk3 = "";
					if (!isset($_GET['hocky'])){
				  ?>
				  @if ($nhHienhanh["hocky"]==1)
				  @php
					  $hk1 = "selected";
				  @endphp
				  @elseif ($nhHienhanh["hocky"]==2)
				  @php
					  $hk2 = "selected";
				  @endphp

				  @elseif ($nhHienhanh["hocky"]==3)
				  @php
					  $hk3 = "selected";
				  @endphp
				  @endif

					 <option {{$hk1}} value="1">Học kỳ 1</option>
					  <option  {{$hk2}} value="2">Học kỳ 2</option>
					  <option  {{$hk3}} value="3">Học kỳ hè</option>
					<?php
					}else {
					?>
					  
							<option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "1") echo "selected"; ?> value="1">Học kỳ 1</option>
							<option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "2") echo "selected"; ?> value="2">Học kỳ 2</option>
							<option <?php if (isset($_GET['hocky']) && $_GET['hocky'] == "3") echo "selected"; ?> value="3">Học kỳ hè</option>
					<?php
					}
					?>				
				</select>
				<select class="namhoc form-control"  style="display: inline; width: auto;">
				<?php
				
				if (!isset($_GET['hocky'])){
					$array = array();
				?>
				  @foreach ($namhoc as $item)
					<?php
					if (!in_array($item['id'], $array)) $array[] = $item['id'];
					else continue;
					$namhientai = "";
					?>
					@if ($nhHienhanh["id"]==$item['id'])
					@php
						$namhientai = "selected";
					@endphp
					@else
					  $namhientai = "";
					@endif
					<option {{$namhientai}} value="{!! $item['id'] !!}">
					  Năm học {!! $item['nambatdau'] !!} - {!! $item['namketthuc'] !!}
					</option>
				  @endforeach
				 <?php
				}else {
					$array = array();
				?>
				@foreach ($namhoc as $item)
				<?php
				
				if (!in_array($item['id'], $array)) $array[] = $item['id'];
				else continue;
						    if (isset($_GET['namhoc']) && $_GET['namhoc'] != null && $_GET['namhoc'] == $item['id']) $e = "selected";
						   else $e = "";
						   ?>
                          <option <?php echo $e;?> value="{!! $item['id'] !!}">
                            Năm học {!! $item["nambatdau"] !!} - {!! $item["namketthuc"] !!}
                          </option>
						  @endforeach
					<?php
					}
					?>
				</select>
				
				<button data-toggle="modal" data-target="#timnhanh"  class="btn btn-success">Tìm nhanh SV</button>
				
				<div class="modal fade" id="timnhanh" role="dialog">
					<div class="modal-dialog modal-lg">
					  <div class="modal-content">
						<div class="modal-header">
						  <button type="button" class="close" data-dismiss="modal">&times;</button>
						  <h2>Tìm nhanh sinh viên thuộc nhóm nào để chuyển nhóm, xử lý</h2>
						</div>
						<div class="modal-body">
							<form action="/admincp/doi-do-an">
								<input class="form-control" type="text" name="masv" placeholder="Nhập mã sinh viên" value="" />
								<button type="submit" class="btn btn-warning dongy">Tìm sinh viên</button>
							</form>
						  </div>
						</div>
						
						</div>
						
					  </div>
					</div>
				  </div>
          
		  <script>
		  $( document ).ready(function() {
			$('#doan').on('change', function() {
			  if ( this.value != 0){
				  $(location).attr("href", "/admincp/danh-sach-do-an/"+this.value+"?namhoc=<?php echo isset($_GET['namhoc']) ? $_GET['namhoc'] : "";?>&hocky=<?php echo isset($_GET['hocky']) ? $_GET['hocky'] : "";?>");
			  }else{
				  $(location).attr("href", "/admincp/danh-sach-do-an?namhoc=<?php echo isset($_GET['namhoc']) ? $_GET['namhoc'] : "";?>&hocky=<?php echo isset($_GET['hocky']) ? $_GET['hocky'] : "";?>");
			  }
			});
		});
		  
		  </script>
		  
		  
		
        </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

        </p></div>
		
	<?php
				$array_name = array();
				
				$doan = DB::table('table_hocphan_loai')->select('values')->where('type','1')->first();
				
				$doan_value2 = DB::select("SELECT id, tenhocphan FROM table_hocphan WHERE id IN(".$doan->values.") ORDER BY tenhocphan");
		
				foreach ($doan_value2 as $da){
					?>
					Tải đề cương: <a style="font-weight:bold;" href="/admincp/tai-de-cuong-do-an/<?php echo $da->id;?>"><?php echo $da->tenhocphan;?> <span class="glyphicon glyphicon-envelope"></span></a> 
					<br/>
					<?php
				}
				?>
				
   
	
	
    </div>
	
  </div>

  <script type="text/javascript">

      function loadModelsSelectHocky(_hocky,_namhoc,_page)
      {
          var url = "{{ url('get_ajax_hocky_admin') }}";
          var token = '{{ csrf_token() }}';
          $.post(url,{namhoc:_namhoc, hocky:_hocky, page:_page, _token:token},function(data){
              $('.lophocphan').html(data);
          });
      }

      $(document).ready(function(){
          $('.hocky').change(function(){
              $hocky = $(this).val();
              $namhoc = $('.namhoc').val();
              $page = 2;
              loadModelsSelectHocky($hocky,$namhoc,$page);
          });
      });
  </script>

  <!-- /top tiles -->
<!-- /page content -->
@stop