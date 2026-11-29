@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Thống kê tình hình sử dụng phòng <?php echo $id;?>
          <small>

            <select class="hocky">
              <?php
                $hk1 = "";
                $hk2 = "";
                $hk3 = "";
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
            </select>
            <!-- Năm học -->
            <select class="namhoc">
              @foreach ($namhoc as $item)
                <?php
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
            </select>
          </small>
		  </h2>
        <div class="clearfix"></div>
      </div>
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">

        </p>
        <table  class="table table-striped jambo_table bulk_action">
          <thead>
          <tr>
            <th>STT</th>
            <th width="50%">Tên lớp học phần</th>
            <th>Thứ</th>
            <th>Tiết</th>
            <th>Hành động</th>
			</tr>
          </thead>

          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; ?>
            @foreach($thongke as $item)
			
		     <tr class="even pointer">
                <td class=" " align="center">
					<?php
						echo $stt." ";
						$stt++;												
					?>
				</td>
                <td class=" ">{!! $item->tenlop !!}</a></td>
                <td class=" ">
				
				{!! $item->thu !!}
				</td>
				<td>
					
				{!! $item->tiet !!}
				</td>
				<td class=" "><a href="/admincp/lop-hoc-phan/them/"><button class="btn btn-primary">Xử lý trực tiếp</button></a></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
	
   
	
	
    </div>
  </div>


<script src="https://code.jquery.com/jquery-1.11.1.min.js" type="text/javascript"></script>
<script src="https://code.jquery.com/ui/1.11.1/jquery-ui.min.js" type="text/javascript"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.11.1/themes/smoothness/jquery-ui.css" />

       <script>
(function ($) {
				
			 $('.dialog_link').click(function () {
				 
				 if (jQuery.trim($(this).text()) != "0"){
					 
					 $(".ui-dialog").remove();
					 hp = $(this).attr("id");
					 
					 $('#dialog'+hp).dialog();
					return false;
				 }
		});
		})(jQuery);
		</script>
<style>
.ui-dialog {min-width: 700px }
.badge-danger {
    color: #fff;
    background-color: #dc3545;
}
.badge-warning {
    color: #212529;
    background-color: #ffc107;
}

.badge-success {
    color: #fff;
    background-color: #28a745;
}
</style>
  <!-- /top tiles -->
<!-- /page content -->
@stop