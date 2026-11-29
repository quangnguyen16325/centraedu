@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <h2>Thống kê khảo sát đăng ký học lại - học cải thiện 
          <small id="current-semester-info">
            @if(!empty($nhHienhanh))
            Học kỳ {{ $nhHienhanh['hocky'] }} - Năm học {{ $nhHienhanh['nambatdau'] }} - {{ $nhHienhanh['namketthuc'] }}
            @endif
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
            <th>Học phần</th>
            <th>Lớp học phần</th>
            <th>Số lượng đăng ký</th>
            <th>TKB</th>
		</tr>
          </thead>

          <tbody class="lophocphan">
          <?php $stt=1; $temp=0; $totalsv = 0; $totallop = 0; ?>
            @foreach($thongke as $item)
		
		     <tr class="even pointer">
                <td class=" " align="center">
				<?php
				$totalsv+=$item->count;
					echo $stt." ";
					$stt++;									
				?>
			</td>
                <td class=" ">{!! $item->tenhocphan !!}</a></td>
                <td class=" ">
			{!! $item->tenlop !!}
			</td> 
			<td class=" ">
			{!! $item->count !!}
			</td>
			<td class=" ">
			{!! $item->thu !!} | Tiết {!! $item->tiet !!} | {!! $item->tuan !!}
			</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
	
	 - Tổng số sinh viên đăng ký học ghép cải thiện: <?php echo $totalsv;?>
	 <br/>
	 - Tổng số lớp học phần đăng ký học ghép: <?php echo $stt;?>
	
	
    </div>
  </div>


<script src="https://code.jquery.com/jquery-1.11.1.min.js" type="text/javascript"></script>
<script src="https://code.jquery.com/ui/1.11.1/jquery-ui.min.js" type="text/javascript"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.11.1/themes/smoothness/jquery-ui.css" />

       <script>
// Handle năm học/học kỳ selector changes from header
document.addEventListener('DOMContentLoaded', function() {
    // Listen for changes from the global header selectors
    const headerSelectors = document.querySelector('#global-namhoc-selector');
    
    if (headerSelectors) {
        const namhocSelector = headerSelectors.querySelector('.namhoc-selector');
        const hockySelector = headerSelectors.querySelector('.hocky-selector');
        
        // Reload page with parameters when năm học or học kỳ changes
        function reloadWithParams() {
            const namhoc = namhocSelector ? namhocSelector.value : '';
            const hocky = hockySelector ? hockySelector.value : '';
            
            // Build URL with parameters
            const url = new URL(window.location.href);
            url.searchParams.set('namhoc', namhoc);
            url.searchParams.set('hocky', hocky);
            
            window.location.href = url.toString();
        }
        
        if (namhocSelector) {
            namhocSelector.addEventListener('change', reloadWithParams);
        }
        
        if (hockySelector) {
            hockySelector.addEventListener('change', reloadWithParams);
        }
    }
});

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