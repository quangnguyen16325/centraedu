@extends(session()->get('emailkhaothi') != "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
    <!-- page content -->

        <!-- top tiles -->



    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Điểm lớp học phần <b>{!! $tenlop->tenlop !!}</b> </h2>
				<?php
				if (session()->get('emailkhaothi') != "" && $tenlop->trangthai == 0){
				?>
                <button type="submit" class="btn btn-success" style="float:right;" onclick="sendPoint('{!! $tenlop['id'] !!}')"><a href="/khaothi/danh-sach-lop/<?php echo $id; ?>">Check điểm nhanh</a></button>
                <a href="/khaothi/nhanbangdiem/sokhop/<?php echo $id; ?>" ><button style="float:right;" class="btn btn-success">Khảo thí so khớp xong và khóa điểm</button></a>
				<?php
				}else{
					if (session()->get('emailkhaothi') != "" && $tenlop->trangthai != 2){
				?>
				<a onclick="return confirm('Bạn có chắc chắn muốn mở khóa bảng điểm')" href="/khaothi/nhanbangdiem/mokhoakhaothi/<?php echo $id; ?>" ><button style="float:right;" class="btn btn-danger">Mở khóa, sửa điểm</button></a>
				
				<?php				
					}else{
                        ?>
                <a href="{!! URL::route('gv.bangDiemtonghop',$id) !!}"><button style="float:right;" class="btn btn-success">In lưu điểm tổng hợp</button></a>
                        
                        <?php
                    }
				}
				?>
				
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                
                <div class="row">
                    <div class="col-md-8">
                <div class="table-responsive">
                    <table class="table table-striped jambo_table bulk_action">
                        <thead>
                        <tr class="headings">
                            <th class="column-title"># </th>
                            <th class="column-title">Mã sinh viên</th>
                            <th colspan="2" class="column-title" align="center">Họ và tên </th>
                            <th class="column-title">Lớp SH</th>
                            <th class="column-title">Điểm CC </th>
                            <th class="column-title">Điểm Bài tập </th>
                            <th class="column-title">Điểm Giữa kỳ </th>
                            <th class="column-title">Điểm Cuối kỳ </th>
                            <th class="column-title">Điểm Điểm T10 </th>
                            <th class="column-title">Điểm Điểm Chữ </th>
                            <th class="bulk-actions" colspan="7">
                                <a class="antoo" style="color:#fff; font-weight:500;">Bulk Actions ( <span class="action-cnt"> </span> ) <i class="fa fa-chevron-down"></i></a>
                            </th>
                        </tr>
                        </thead>

                        <tbody>
                        <?php
                            $stt=1; 
                            $thieudiem = 0;
           
                            $trongso = DB::table('table_trongso_lhp')
            ->join('table_trongso','table_trongso.id','=','table_trongso_lhp.id_trongso')
            ->where('table_trongso_lhp.trongso',"<>", 0)
            ->where('table_trongso_lhp.id_lhp',$id)
            ->orderBy('table_trongso_lhp.id_trongso')
            ->select('table_trongso.matrongso','table_trongso_lhp.trongso','table_trongso_lhp.trongso AS trongsothat','tentrongso','table_trongso.id')
            ->get();
            $sotrongdo = count($trongso);

                            

                        ?>
                        @foreach($diem_lhp as $item)
                            <tr class="even pointer">
                                <td align="center" class=" ">{!! $stt++ !!}</td>
                                <td class=" "><b>{!! $item->masv !!}</b></td>
                                <td align="left" class=" ">{!! $item->hodem !!} </td>
                                <td align="left" class=" "><b>{!! $item->ten !!}</b></td>
                                <td align="center" class=" ">{!! $item->tenlop !!}</td>
                                <?php 
								                $item->diem = $item->diem_phu != ",,,," ? $item->diem_phu : $item->diem;

								                $diem_item = explode(",", $item->diem); 
                                    //KIEM TRA THIEU
                                    if ($sotrongdo == 4){
                                        if ($diem_item[0] == "" || $diem_item[1] == "" || $diem_item[2] == "" || $diem_item[3] == ""){
                                          $thieudiem++;
                                        }
                                    }
                                    //KIEM TRA THIEU
                                    if ($sotrongdo == 3){
                                        if ($diem_item[0] == "" || $diem_item[2] == "" || $diem_item[3] == ""){
                                          $thieudiem++;
                                        }
                                    }
								                ?>

                                <td align="center" class=" ">{!! $diem_item[0] !!}</td>
                                <td align="center" class=" ">{!! $diem_item[1] !!}</td>
                                <td align="center" class=" ">{!! $diem_item[2] !!}</td>
                                <td align="center" class=" ">{!! $diem_item[3] !!}</td>
                                <td align="center" class=" "><b>{!! $item->diemt10 !!}</b></td>
                                @if($item->diemchu=='F')
                                    <td align="center" class=" "><code><b>{!! $item->diemchu !!}</b></code></td>
                                @else
                                    <td align="center" class=" "><b>{!! $item->diemchu !!}</b></td>
                                @endif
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
      		@foreach($diem_lhp as $item)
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
      		<br/><script>
                         <?php
                         if ($thieudiem > 0){
                          ?>
                          alert("Có <?php echo $thieudiem;?> sinh viên thiếu điểm CC/BT/GK/CK. Đề nghị GV kiểm tra lại.\r\nLưu ý: \r\n- Nếu SV vắng thi không có lý do phải điền 0 điểm.\r\n- Nếu được duyệt vắng thi, hoãn thi thì để trống.");
                          <?php
                          }
                          ?>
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
    </div>

<script type="text/javascript">
    function sendPoint(_idlop)
    {
        var url = "{{ url('send_point') }}";
        var token = '{{ csrf_token() }}';

        $.post(url, {
            idlophp: _idlop,
            _token: token
        }, function (data) {
           location.reload();
        });
    }
</script>
        <!-- /top tiles -->

    <!-- /page content -->
@stop