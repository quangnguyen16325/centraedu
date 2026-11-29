@extends(session()->get('emailkhaothi') != "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
    <!-- page content -->

        <!-- top tiles -->


    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>Thống kê phổ điểm của các lớp học phần </h2>
				<div style="float:right"><a href="/khaothi/thong-ke-diem-hoc-phan-excel"><button class="btn btn-success">Export Excel</button></a></div>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">
                
                <div class="row">
                    <div class="col-md-12">
                <div class="table-responsive">
                  
                        <?php
                            $stt=1; 
                            $thieudiem = 0;

                        ?>
                          <table  class="table2excel table table-striped jambo_table bulk_action">
                        <thead>
                        <tr class="headings">
                            <th rowspan="2" class="column-title">STT </th>
                            <th rowspan="2" class="column-title">Khoa quản lý</th>
                            <!--<th rowspan="2" class="column-title" align="center">Khóa</th>-->
                            <th rowspan="2" class="column-title">Lớp học phần</th>
                            <th rowspan="2" class="column-title">Giảng viên giảng dạy</th>
                            <th colspan="2" class="column-title" align="center">Điểm A</th>
                            <th colspan="2" class="column-title" align="center">Điểm B </th>
                            <th colspan="2" class="column-title" align="center">Điểm C</th>
                            <th colspan="2" class="column-title" align="center">Điểm D</th>
                            <th colspan="2" class="column-title" align="center">Điểm F</th>
                            <th rowspan="2"class="column-title">Điểm cao nhất</th>
                            <th rowspan="2"class="column-title">Điểm thấp nhất</th>
                            <th rowspan="2"class="column-title">Điểm trung bình</th>
                            <th rowspan="2"class="column-title">Điểm 0 (không nợ HP)</th>
                            
                        </tr>
						<tr>
							<th>Số lượng SV</th>
							<th>Tỉ lệ</th>
							<th>Số lượng SV</th>
							<th>Tỉ lệ</th>
							<th>Số lượng SV</th>
							<th>Tỉ lệ</th>
							<th>Số lượng SV</th>
							<th>Tỉ lệ</th>
							<th>Số lượng SV</th>
							<th>Tỉ lệ</th>
						</tr>
						
                        </thead>

                        <tbody>
						<?php
							$i=0;
							$dslop = DB::select("SELECT id, id_hocphan FROM table_lophocphan WHERE lhp_id is null AND namhoc = ? AND hocky =?  ",[$nhHienhanh->id, $nhHienhanh->hocky]);
							
							
							$hp_full = json_decode(\App\Helpers\CacheHelper::getRaw("config/hp_full.json"));
							
							foreach ($dslop as $id){
								//if ($i==1) break;
								$i++;
								//if ($id->id != 3500) continue;
								
								
								 $tenlop = DB::select("SELECT a.id, a.tenlop, b.chucdanh, b.hodem, b.ten FROM table_lophocphan AS a, table_giangvien AS b WHERE a.id_gv = b.id AND a.id=?", [$id->id]);

												   
								$diema = 0;
								$ndiema = 0;
								$diemb = 0;
								$ndiemb = 0;
								$diemc = 0;
								$ndiemc = 0;
								$diemd = 0;
								$ndiemd = 0;
								$diemF = 0;
								$diemcaonhat = 0.0;
								$diemthapnhat = 10.0;
								$diemtrungbinh = 0.0;
								$diem0khongno = 0;
								 $diem_lhp = DB::table('table_svlophocphan')
								->where('table_svlophocphan.idlop',$tenlop[0]->id)
								->select('diem','diemchu','diem_phu','table_svlophocphan.trangthai')->get();

								
								if(count($diem_lhp)==0) continue;
								
								 foreach($diem_lhp as $item){

									 $item->diem = $item->diem_phu != ",,,," ? $item->diem_phu : $item->diem;

									 $diem_item = explode(",", $item->diem); 
									
									if ($diem_item[3] != "" && $diem_item[3] <= $diemthapnhat) $diemthapnhat = $diem_item[3];
									if ($diem_item[3] >= $diemcaonhat) $diemcaonhat = $diem_item[3];
									$diemtrungbinh = $diemtrungbinh + (float)$diem_item[3];
														
									 if ($item->diemchu == 'A') $diema++;
									 if ($item->diemchu == 'B') $diemb++;
									 if ($item->diemchu == 'C') $diemc++;
									 if ($item->diemchu == 'D') $diemd++;
									 if ($item->diemchu == 'F') $diemF++;
									 if ($diem_item[3] == '0' && $item->trangthai == 0) $diem0khongno++;
								 }		

								$dtb = $diemtrungbinh/count($diem_lhp);
						?>
                            <tr>
								<td><?php echo $i;?></td>
								
								<td>
								<?php
								foreach ($hp_full as $h){
									if ($h->id == $id->id_hocphan){
										echo $h->khoa;
										break;
									}
								}
								?>
								
								</td>
								<!--<td>2017</td>-->
								<td><?php echo $tenlop[0]->tenlop;?></td>
								<td><?php echo $tenlop[0]->chucdanh;?> <?php echo $tenlop[0]->hodem;?> <?php echo $tenlop[0]->ten;?></td>
								<td align="center"><?php echo $diema;?></td>
								<td><?php echo number_format($diema/count($diem_lhp)*100,2);?>%</td>
								<td align="center"><?php echo $diemb;?></td>
								<td><?php echo number_format($diemb/count($diem_lhp)*100,2);?>%</td>
								<td align="center"><?php echo $diemc;?></td>
								<td><?php echo number_format($diemc/count($diem_lhp)*100,2);?>%</td>
								<td align="center"><?php echo $diemd;?></td>
								<td><?php echo number_format($diemd/count($diem_lhp)*100,2);?>%</td>
								<td align="center"><?php echo $diemF;?></td>
								<td><?php echo number_format($diemF/count($diem_lhp)*100,2);?>%</td>
								<td align="center"><?php echo $diemcaonhat;?></td>
								<td align="center"><?php echo $diemthapnhat == 10.0 ? 0 : $diemthapnhat;?></td>
								<td align="center"><?php echo number_format($dtb,2);?></td>
					
								<td align="center"><?php echo $diem0khongno;?></td>
								
							</tr>
							<?php
							
							}
							
							?>
                        </tbody>
                    </table>
                </div>
                    </div>
                    
                    </div>
                </div>
            </div>
        </div>
    </div>



<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
<script src="https://rawgit.com/unconditional/jquery-table2excel/master/src/jquery.table2excel.js"></script>
<script>
 jQuery(document).ready(function() {
         
    $('.exportToExcel').on('click', function(e){
        e.preventDefault();
        ResultsToTable();
    });
		  function ResultsToTable(){
			
				jQuery(".table2excel").table2excel({
					exclude: ".noExl",
					name: "Excel Document Name",
					filename: "myFileName" + new Date().toISOString().replace(/[\-\:\.]/g, "") + ".xls",
					fileext: ".xls",
					exclude_img: true,
					exclude_links: true,
					exclude_inputs: true
					
				});
			}
  
      });
  </script>
        <!-- /top tiles -->

    <!-- /page content -->
@stop