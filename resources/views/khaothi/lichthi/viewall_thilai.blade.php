@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Xem Thông tin các suất thi thi LẠI do Hoẵn thi
			<script type="text/javascript">

        $(document).ready(function(){
          $('.hocky').change(function(){
              var hocky = $(this).val();
              var namhoc = "<?php echo (isset($_GET['namhoc']) && $_GET['namhoc'] != "") ? $_GET['namhoc'] : "" ;?>";
			  window.location.href = "/khaothi/lichthi/danh-sach?hocky="+hocky+"&namhoc="+namhoc;
          });
		  $('.namhoc').change(function(){
              var namhoc = $(this).val();
              var hocky = "<?php echo (isset($_GET['hocky']) && $_GET['hocky'] != "") ? $_GET['hocky'] : "" ;?>";
			  window.location.href = "/khaothi/lichthi/danh-sach?hocky="+hocky+"&namhoc="+namhoc;
              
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
				  @if ($nhHienhanh->hocky==1)
				  @php
					  $hk1 = "selected";
				  @endphp
				  @elseif ($nhHienhanh->hocky==2)
				  @php
					  $hk2 = "selected";
				  @endphp

				  @elseif ($nhHienhanh->hocky==3)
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
					@if ($nhHienhanh->id==$item['id'])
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
		
			</h2>
			
			
			<a href="/admincp/hoan-thi/view"><button style="float:right" class="btn btn-success">
				Quản lý danh sách SV hoãn thi
			</button></a>
            <div class="clearfix"></div>
        </div>
		<div class="x_content">

            <table  class=" table table-striped jambo_table bulk_action">
                <thead>
                <tr>
                    <th>STT</th>
                    <th>Tên lớp Học phần</th>
                    <th>Học kỳ Năm học</th>
                    <th>Tùy chọn</th>
                    
                </tr>
                </thead>

                <tbody>
                <?php $stt=1; ?>
                
                    @foreach($ds as $item)
					<?php
					
					
					?>
                        <tr class="even pointer">
                            <td class=" ">{!! $stt++ !!}</td>
                            <td class=" ">{!! $item->tenlop !!} <br></td>
                            
                            <td width="">
							Học kỳ <?php echo $item->hocky;?>
							</td>
							<td>
								<a href="/gv/nhapdiem-hoanthi/<?php echo $item->idlop;?>"><button class="btn btn-success">Nhập điểm</button></a>
								<a href="/gv/bang-diem-cuoi-ky-hoan-thi/<?php echo $item->idlop;?>"><button class="btn btn-primary">In bảng điểm kết thúc HP</button></a>
							</td>
                        </tr>
                    @endforeach
                
                </tbody>
            </table>
        </div>
    </div>
</div>
  <!-- /top tiles -->
<!-- /page content -->
<script type="text/javascript">
    $(document).ready(function () {
    $('select').first().focus();
});
</script>
@stop