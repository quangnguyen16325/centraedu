@extends(session()->get('emailctsv') != "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
    <!-- page content -->
    <div class="" role="main">
        <!-- top tiles -->

        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Danh sách lớp sinh hoạt</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <p class="text-muted font-13 m-b-30">

                    </p>
                    <table id="datatable-fixed-header" class="table table-striped table-bordered">
                        <thead>
                        <tr>
                            <th width="7%">STT</th>
                            <th width="20%">Lớp sinh hoạt</th>
                            <th>Tình hình xử lý học vụ</th>
                            <th></th>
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
                                <td class=" ">{!! $item['tenlop'] !!}
								<br/>
								<?php
								$lydo = "";
								$sv_khongconhoc_realtime = 0;;
								$ar = array();
								$i=0;
								foreach ($sv as $s){								
									if ($s->lopsh_id  == $item['id']){
										if (!in_array($s->masv, $ar)){
											$ar[] = $s->masv;
											$sv_khongconhoc_realtime++;
											$lydo .= ++$i.". SV: ".$s->hodem. " ".$s->ten. " - ".$s->status." (HK ".$s->hocky. " Năm ".$s->nambatdau. " ".$s->namketthuc.") <br/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Lý do: ".$s->description."<br/><br/>";
										}
									}
								}
								
								$svs = DB::select("SELECT COUNT(*) AS count FROM table_sinhvien WHERE lopsh_id = ?  ", [$item['id']]);
								if(count($svs)== 0) continue;
								if ($svs[0]->count > 0){
									
									$tonglop = $svs[0]->count -  $sv_khongconhoc_realtime;
									echo "Số sinh viên lớp hiện tại: ".$tonglop;
									
									
									$total +=$tonglop;
								}
										
								?>
								</td>
                                <td class=" ">
								<?php
									if(count($svs)== 0) continue;
									if ($svs[0]->count > 0){
										echo $lydo."<br/>";
									}
									
								?>
								
								
								</td>
                                <td class=" last">
								<?php
								$emailadmin = session('emailadmin');
								if ($emailadmin){
								?>
								<a href="{!! URL::route('gvcn.getDSSVLSH',$item['id']) !!}" name="dslhp">			
								<?php
								}else{
									?>
								<a href="{!! URL::route('gvcn.getDSSVLSH',$item['id']) !!}" name="dslhp">			
								
								<?php
								}
									?>
								<button class="btn btn-success"> GVCN thao tác
								</button>
								
								</a></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
					
					<?php
					if ($total > 0) {
						?>
					<h3>Tổng cộng sinh viên <?php echo $total;?></h3>
					<?php
					}else{
						?>
						</div>
						<div>
						<style>
						.x_content {display:none}
						</style>
						Bạn chưa được phân công lớp chủ nhiệm.
					<?php
					}
					?>
                </div>
            </div>
        </div>


        <!-- /top tiles -->
    </div>
    <!-- /page content -->
@stop