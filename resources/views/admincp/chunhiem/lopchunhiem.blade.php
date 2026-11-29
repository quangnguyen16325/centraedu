@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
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
                            <th>Ghi chú</th>
                            <th>Quản lý lớp</th>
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
                                <td class=" ">{!! $item['tenlop'] !!}</td>
                                <td class=" ">
								
								<?php
								$lydo = "";
								$sv_khongconhoc_realtime = 0;;
								$ar = array();
								foreach ($sv as $s){								
									if ($s->lopsh_id  == $item['id']){
										if (!in_array($s->masv, $ar)){
											$ar[] = $s->masv;
											$sv_khongconhoc_realtime++;
											$lydo .= "<br/>- SV: ".$s->hodem. " ".$s->ten. " - ".$s->status." - Lý do: ".$s->description. " (HK ".$s->hocky. " Năm ".$s->nambatdau. " ".$s->namketthuc.")";
										}
									}
								}
								
								$svs = DB::select("SELECT COUNT(*) AS count FROM table_sinhvien WHERE lopsh_id = ?  ", [$item['id']]);
								if(count($svs)== 0) continue;
								if ($svs[0]->count > 0){
									
									$tonglop = $svs[0]->count -  $sv_khongconhoc_realtime;
									echo "Số sinh viên lớp hiện tại:".$tonglop;
									echo "<br/><span style='cursor:pointer' onclick='$(\"#more".$item['id']."\").show()'>Chi tiết xử lý học vụ >></span><div style='display:none' id='more".$item['id']."'>".$lydo."</div>";
									
									$total +=$tonglop;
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
								
								<button class="btn btn-success">Quản lý lớp</button>
								
								</a>
								<a href="/chunhiem/lopcn-nohp/<?php echo $item['id'];?>"><button class="btn btn-primary">Nợ học phí</button></a>
								<a href="/chunhiem/xet-hoc-vu/ky-hoc/<?php echo $item['id'];?>"><button class="btn btn-warning">Xét học vụ</button></a>
								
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