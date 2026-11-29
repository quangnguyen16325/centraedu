@extends('gv.master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
  <?php
  $namhoc = "";
  $hocky = "";
  $select = DB::select("SELECT namhoc, hocky FROM table_namhoc_hocky_hienhanh  WHERE email = ? ", [session()->get("email")]);
	if (count($select) > 0){
		$namhoc = $select[0]->namhoc;
		$hocky = $select[0]->hocky;
	}  
	
$nh_hienhanh2 = json_decode(\App\Helpers\CacheHelper::getRaw('config/namhh2.json'));
	$tuanbatdau2 = $nh_hienhanh2->batdaunamhoc;
	
	$ngaybatdau2 = strtotime($tuanbatdau2);
	$khoangcach2 = time() - $ngaybatdau2;
	$tuanhientai = (int)ceil(($khoangcach2 / (60 * 60 * 24)) / 7);
  $tuanhientai2 = $tuanhientai;
  
  $weekday = date("l");
	$weekday = strtolower($weekday);
	switch($weekday) {
		case 'monday':
			$weekday = 'Hai';
			$css = 1;
			break;
		case 'tuesday':
			$weekday = 'Ba';
			$css = 2;
			break;
		case 'wednesday':
			$weekday = 'Tư';
			$css = 3;
			break;
		case 'thursday':
			$weekday = 'Năm';
			$css = 4;
			break;
		case 'friday':
			$weekday = 'Sáu';
			$css = 5;
			break;
		case 'saturday':
			$weekday = 'Bảy';
			$css = 6;
			break;
		default:
			$weekday = 'CN';
			$css = 7;
			break;
	}
  ?>

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      
      <div class="x_content">
        <p class="text-muted font-13 m-b-30">
		
        </p>
		<style>
		.btn-group {display:none }
		</style>
		
	

    <!-- page content -->
	<style>
	.table>tbody>tr>td {padding:1px !important}
		h2 {font-size:14px; margin:0px; padding:0px}
		table td br {height:0px; display:none}
	.color {background: #CCC; vertical-align: middle !important; text-align:center; padding: .75em;  padding: var(--space-sm);
	
-webkit-box-shadow: -4px 7px 55px -5px rgba(0,0,0,0.31);
-moz-box-shadow: -4px 7px 55px -5px rgba(0,0,0,0.31);
box-shadow: -4px 7px 55px -5px rgba(0,0,0,0.31);color: #FFF;  
}



.backgroundH {background: #f8ffdc}
th, td { 
                padding: 20px; 
                background-color:none; 
				
    vertical-align: middle !important;
            } 
table>tr:hover, table>tr>td:hover {
	background: none;
}
	.table>thead>tr>th {
    vertical-align: middle;
	}
	</style>
	<script>
	
	$(function() {
		
		
			$(".side-menu li:nth-child(3) ul").show();
			$(".side-menu li:nth-child(3) ul li:nth-child(1)").addClass("current-page");
			
	
    var colToGet = <?php echo $css;?>;

    var offsets = [];
    var skips = [1];

    function incrementOffset(index) {
        if (offsets[index]) {
            offsets[index]++;
        } else {
            offsets[index] = 1;
        }
    }

    function getOffset(index) {
        return offsets[index] || 0;
    }

    $("tr").each(function(rowIndex) {

        var thisOffset = getOffset(rowIndex);

        $(this).children().each(function(tdIndex) {

            var rowspan = $(this).attr("rowspan");

            if (tdIndex + thisOffset >= colToGet) {
                if(skips[rowIndex]) return false;
				
                 $(this).css("border-left", "solid 2px #e2f1a6");
                $(this).css("border-right", "solid 2px #e2f1a6");
                $(this).addClass("backgroundH");
                if (rowspan > 1) {
                    for (var i = 1; i < rowspan; i++) {
                        skips[rowIndex + i] = true;
                    }
                }

                return false;
            }

            if (rowspan > 1) {
                for (var i = 1; i < rowspan; i++) {
                    incrementOffset(rowIndex + i);
                }
            }
        });
    });
});
	</script>
        <!-- top tiles -->
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
				<h2 style="font-size:20px">Thời khóa biểu Học kỳ {!! $nhHienhanh->hocky !!}, năm học {!! $nhHienhanh->nambatdau !!} - {!! $nhHienhanh->namketthuc !!} - mở rộng tất cả Tuần
				<a href="/gv/tkb/"><button style="float:right" class="btn btn-primary">Thời khóa biểu Tuần thu gọn</button></a>
				</h2>
				
			</div>
		</div>
		
	<?php
	if ($nhHienhanh->hocky == 2) {
		$tuanmin = $tuanhientai;
		$tuanmax = 40;
	}else{
		$tuanmin = 1;
		$tuanmax = 21;
	}
	
	//MAX
	for ($tuan=$tuanmin; $tuan<=$tuanmax;$tuan++){
	?>
	
		<div id="load_<?php echo $tuan;?>" class="load" data-id="<?php echo $tuan;?>">
			<center><button onclick="get(<?php echo $tuan;?>)" class="btnchay btn btn-success">TKB Tuần <?php echo $tuan;?></button></center>
		</div>
		<?php
	}
	?>
			
		</div>

  <!-- /top tiles -->
<!-- /page content -->
	<script>

	const MIN_RANDOM = 100;
	const MAX_RANDOM = 300;
	const RANDOM_STEP = 100;

	function generateRandom(min, max, step) {
	  const randomNum = min + Math.random() * (max - min);
	  return Math.round(randomNum / step) * step;
	}

	ii=0;
	size = 0;
	next = false;
	var interval = null;
	function startall(){
		size = $(".load").size();
		interval = setInterval(chay,generateRandom(MIN_RANDOM, MAX_RANDOM, RANDOM_STEP));
	}
	 
	function chay(){
		if (ii > size) {
			clearInterval(interval);
			if (size > 0)  startall();
			return;
		}
		
		$(".load button").eq(ii).click();
		//ii++;
	 }
	 
	  $(document).ready(function(){
			startall();
	  });
		  
	function get(tuan){
		$.get("/gv/tkb-ajax?tuan="+tuan, function(data, status){
			$("#load_"+tuan).html(data);
		});
	}
</script>
@stop