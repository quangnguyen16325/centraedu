@extends(session()->get('emailctsv') != "" ? 'admincp.ad_master' : 'gv.master')


@section('content')
    <!-- page content -->
    <div class="" role="main">
        <!-- top tiles -->

        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Danh sách lớp sinh hoạt</h2>
					
					<div style="float:right">
					
						<button data-toggle="modal" data-target="#timnhanh"  class="btn btn-success">Tìm nhanh SV</button>
				
							<div class="modal fade" id="timnhanh" role="dialog">
								<div class="modal-dialog modal-lg">
								  <div class="modal-content">
									<div class="modal-header">
									  <button type="button" class="close" data-dismiss="modal">&times;</button>
									  <h2>Tìm nhanh sinh viên thuộc lớp sinh hoạt nào</h2>
									</div>
									<div class="modal-body">
										<form action="/chunhiem/tim-gvcn">
											<input class="form-control" type="text" name="masv" placeholder="Nhập mã sinh viên" value="" />
											<button type="submit" class="btn btn-warning dongy">Tìm sinh viên</button>
										</form>
									  </div>
									</div>
									
									</div>
									
								  </div>
								</div>
							  </div>
					  
					</div>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <p class="text-muted font-13 m-b-30">

                    </p>
                    <table class="table table-striped table-bordered">
                        <thead>
                        <tr>
                            <th width="1%">STT</th>
                            <th width="7%">Lớp sinh hoạt</th>
                            <th width="30%">Tình hình sỉ số - cảnh báo học vụ</th>
                            <th>Quản lý rèn luyện</th>
                        </tr>
                        </thead>

                        <tbody>
                        <?php $stt=1; $total = 0;?>
						
						<?php
								
								$sv = DB::select("SELECT a.*, b.lopsh_id, b.hodem, b.ten, c.nambatdau, c.namketthuc FROM table_hocvu_ketqua AS a, table_sinhvien AS b, table_namhoc_hocky AS c WHERE a.masv = b.masv AND a.namhoc = c.id ORDER BY a.namhoc, a.hocky");
								
						?>
                        @foreach($lopsh as $item)
                            <tr class="even pointer">
                                <td class=" " align="center">{!! $stt++ !!}</td>
                                <td class=" " style="width:40%">{!! $item['tenlop'] !!}</td>
                                <td class=" ">
								
								<?php
								$lydo = "";
								$sv_khongconhoc_realtime = 0;;
								$ar = array();
								$i=0;
								
								$svs = DB::select("SELECT COUNT(*) AS count FROM table_sinhvien WHERE lopsh_id = ?  ", [$item['id']]);
								$gv = DB::select("SELECT a.*, b.*  FROM table_giangvien AS a, table_lopsh AS b WHERE a.id = b.gv_id AND b.id = ?  ", [$item['id']]);
								
								if(count($svs)== 0) continue;
								if ($svs[0]->count > 0){
									
									$tonglop = $svs[0]->count -  $sv_khongconhoc_realtime;
									
									echo "GVCN: ".(count($gv) > 0 ? $gv[0]->hodem." ".$gv[0]->ten." - <b>".$gv[0]->phone."</b>" : "(chưa phân công)");
									
									echo "<br/>Số sinh viên lớp hiện tại: ".$tonglop;
									
									
									
									?>
									
									<?php
									$total +=$tonglop;
								}
										
								?>
								
								
								</td>
                               
								<td>
								
								<a href="/chunhiem/diem-ren-luyen?lop=<?php echo $item['id'];?>"><button class="btn btn-warning">Xem chi tiết</button></a>
								
								</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
					
					<h3>Tổng cộng sinh viên <?php echo $total;?>
                </div>
            </div>
        </div>


        <!-- /top tiles -->
    </div>
    <!-- /page content -->
@stop