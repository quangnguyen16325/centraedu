@extends('admincp.ad_master')
@section('content')
    <!-- page content -->

        <!-- top tiles -->
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Điểm tổng kết <b>{!! $infoSv['masv'] !!} - {!! $infoSv['hodem'] !!} {!! $infoSv['ten'] !!}</b></h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                <p></p>

                <div class="table-responsive">
                    <table class="table table-striped jambo_table bulk_action">
                        <thead>
                        <tr class="headings">
                            <th class="column-title"># </th>
                            <th class="column-title">Học kỳ</th>
                            <th class="column-title">Số TC-ĐK</th>
                            <th class="column-title">Số TC-ĐK Mới</th>
                            <th class="column-title">Điểm 4</th>
                            <th class="column-title">Điểm 10</th>
                            <th class="column-title">Điểm HB</th>
                            <th class="column-title">TC TL HK</th>
                            <th class="column-title">Xếp loại</th>
                            <th class="column-title">Điểm 4 TL</th>
                            <th class="column-title">Điểm 10 TL</th>
                            <th class="column-title">TC Tích lũy</th>
                            <th class="bulk-actions" colspan="7">
                                <a class="antoo" style="color:#fff; font-weight:500;">Bulk Actions ( <span class="action-cnt"> </span> ) <i class="fa fa-chevron-down"></i></a>
                            </th>
                        </tr>
                        </thead>

                        <tbody>
                        <?php $stt=1; ?>
                        @foreach($hocvu as $item)
                            <tr class="even pointer">
                                <td align="center" class=" ">{!! $stt++ !!}</td>
                                <?php $namhochocky = DB::table('table_namhoc_hocky')->select('nambatdau','namketthuc','hocky')->where('id',$item['namhoc'])->first(); ?>
                                <td class=" ">Học kỳ {!! $item['hocky'] !!}, năm {!! $namhochocky->nambatdau !!} - {!! $namhochocky->namketthuc !!}</td>
                                <td class=" ">{!! $item['sotcDK'] !!}</td>
                                <td class=" ">{!! $item['soTCMoi'] !!}</td>
                                <td class=" "><b><code>{!! $item['diemTB4'] !!}</code></b></td>
                                <td class=" ">{!! $item['diemTB10'] !!}</td>
                                <td class=" ">{!! $item['diemHB'] !!}</td>
                                <td class=" ">{!! $item['soTCTLhocki'] !!}</td>
                                <td class=" "><b><code>{!! $item['xeploai'] !!}</code></b></td>
                                <td class=" ">{!! $item['diemTL4'] !!}</td>
                                <td class=" ">{!! $item['diemTL10'] !!}</td>
                                <td class=" ">{!! $item['soTCTL'] !!}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Điểm học phần sinh viên <b>{!! $infoSv['masv'] !!} - {!! $infoSv['hodem'] !!} {!! $infoSv['ten'] !!}</b></h2>
                <div class="clearfix"></div>
            </div>
			<div class="row">
			<div class="col-md-8">
            <div class="x_content">
                <p></p>

                <div class="table-responsive">
                    <table class="table table-striped jambo_table bulk_action">
                        <thead>
                        <tr class="headings">
                            <th class="column-title"># </th>
                            <th class="column-title">Tên lớp học phần </th>
                            <th class="column-title">Lần học </th>
                            <th class="column-title">Điểm CC </th>
                            <th class="column-title">Điểm Bài tập </th>
                            <th class="column-title">Điểm Giữa kỳ </th>
                            <th class="column-title">Điểm Cuối kỳ </th>
                            <th class="column-title">Điểm Đồ án </th>
                            <th class="column-title">Điểm Điểm T10 </th>
                            <th class="column-title">Điểm Điểm Chữ </th>
                            <th class="bulk-actions" colspan="7">
                                <a class="antoo" style="color:#fff; font-weight:500;">Bulk Actions ( <span class="action-cnt"> </span> ) <i class="fa fa-chevron-down"></i></a>
                            </th>
                        </tr>
                        </thead>

                        <tbody>
                        <?php $stt=1; ?>
                        @foreach($diem as $item)
                            <tr class="even pointer">
                                <td align="center" class=" ">{!! $stt++ !!}</td>
                                <td class=" ">{!! $item->tenhocphan !!}</td>
                                <td align="center" class=" ">{!! $item->lanhoc !!}</td>
                                <?php $diem_item = explode(",", $item->diem); ?>
                                <td align="center" class=" ">{!! $diem_item[0] !!}</td>
                                <td align="center" class=" ">{!! $diem_item[1] !!}</td>
                                <td align="center" class=" ">{!! $diem_item[2] !!}</td>
                                <td align="center" class=" ">{!! $diem_item[3] !!}</td>
                                <td align="center" class=" ">{!! $diem_item[4] !!}</td>
                                <td align="center" class=" "><b>{!! $item->diemt10 !!}</b></td>
                                <td align="center" class=" "><b>{!! $item->diemchu !!}</b></td>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
				
			
      	
			</div>
			
      		<div class="col-md-4">
				<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.2/Chart.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
		<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@0.7.0"></script>
      		<canvas id="pie-chart"></canvas>
      		<?php

				$a = 0;
				$b = 0;
				$c = 0;
				$d = 0;
				$f = 0;

			?>
      		@foreach($dssvlhp as $item)
      		<?php
      			$diem_item = explode(",", $item->diem_phu); 
				
				if (count($diem_item) < 4) {
					$diem_item = explode(",", ",,,,"); 
				}
				switch($item->diemchu){
					case 'A': $a++; break;
					case 'B': $b++; break;
					case 'C': $c++; break;
					case 'D': $d++; break;
					case 'F': $f++; break;
					default: $f++; break;
				}
			?>
      		@endforeach
      		<?php
				  $pa = 0;
          $pb = 0;
          $pc = 0;
          $pd = 0;
          $pf = 0;
          if ($a+$b+$c+$d+$f > 0){
          $pa = number_format($a/($a+$b+$c+$d+$f),2)*100;
          $pb = number_format($b/($a+$b+$c+$d+$f),2)*100;
          $pc = number_format($c/($a+$b+$c+$d+$f),2)*100;
          $pd = number_format($d/($a+$b+$c+$d+$f),2)*100;
          $pf = number_format($f/($a+$b+$c+$d+$f),2)*100;
        }
      		?>
      		<script>
      			var data = [{
				  data: [<?php echo $pa;?>, <?php echo $pb;?>, <?php echo $pc;?>, <?php echo $pd;?>, <?php echo $pf;?>],
				  backgroundColor: [
				    "#4b77a9",
				    "#5f255f",
				    "#B27200",
				    "#d21243",
				    
				    "#000"
				  ],
				  label: 'Phổ điểm của lớp học phần',
				  borderColor: "#fff"
				}];

				var options = {
				  tooltips: {
				    enabled: true
				  },
			        scales: {
			            
			            xAxes: [{
			            ticks: {
			            
			                   min: 0,
			                   max: 100,
			                   callback: function(value){
			                   		
			                   	return value+ "%"

			                   }
			                },  
								
			            }]
			        },plugins: {
					    datalabels: {
					      formatter: (value, ctx) => {

					        let sum = ctx.dataset._meta[0].total;
					        let percentage = value + "%";
					        return percentage;


					      },
					      color: '#fff',
					    }
					  }
					
				    
				  
				};


				var ctx = document.getElementById("pie-chart").getContext('2d');
				var myChart = new Chart(ctx, {
				  type: 'horizontalBar',
				  data: {
				  labels: ['Điểm A', 'Điểm B', 'Điểm C', 'Điểm D', 'Điểm F'],
				    datasets: data
				  },
				  options: options
				});
      		</script>
      		
      			<br/><br/>
      				<table cellspacing="2"  cellpadding="2" border="1" class="table table-striped">
      					<thead style="background: #4b77a9; color: #FFF">
      						<th>Loại điểm</th>
      						<th>Số sinh viên</th>
      						<th>%</th>
      					</thead>
      					<tr>
      						<td>A</td>
      						<td><?php echo $a;?></td>
      						<td><?php echo $pa;?></td>
      					</tr>
      					<tr>
      						<td>B</td>
      						<td><?php echo $b;?></td>
      						<td><?php echo $pb;?></td>
      					</tr>
      					<tr>
      						<td>C</td>
      						<td><?php echo $c;?></td>
      						<td><?php echo $pc;?></td>
      					</tr>
      					<tr>
      						<td>D</td>
      						<td><?php echo $d;?></td>
      						<td><?php echo $pd;?></td>
      					</tr><tr>
      						<td>F</td>
      						<td><?php echo $f;?></td>
      						<td><?php echo $pf;?></td>
      					</tr>
      					<tr style="font-weight:bold;">
      						<td>Tổng</td>
      						<td><?php echo $a+$b+$c+$d+$f;?></td>
      						<td>100%</td>
      					</tr>
      				</table>
				</div>
      
            </div>
            </div>
        </div>
    </div>


        <!-- /top tiles -->

    <!-- /page content -->
@stop