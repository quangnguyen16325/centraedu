@extends(session()->get('emailctsv') != "" ? 'admincp.ad_master' : 'gv.master')


@section('content')
    <!-- page content -->
    <div class="" role="main">
        <!-- top tiles -->

        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2><i class="fa fa-users"></i> Danh sách lớp sinh hoạt bạn đang chủ nhiệm</h2>
					
					<div style="float:right">
					<?php
					if (session()->get("emailadmin") != "" || session()->get("emailctsv") != "" ){
					?>
						<a href="/admincp/hoc-phi/thongkeNoHP"><button class="btn btn-warning">Xuất nợ HP tất cả</button></a>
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
					<?php
					}
					?>
						
				
							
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
                            <th width="7%">Lớp</th>
                            <th width="30%">Tình hình sỉ số - cảnh báo học vụ</th>
                        
                            <th>Cố vấn học tập</th>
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
								<div style="height:300px; overflow:auto">
								<?php
								$lydo = "";
								$sv_khongconhoc_realtime = 0;;
								$ar = array();
								$i=0;
								foreach ($sv as $s){								
									if ($s->lopsh_id  == $item['id']){
										if (!in_array($s->masv, $ar)){
											$ar[] = $s->masv;
											$i++;
											$sv_khongconhoc_realtime++;
											$lydo .= "<br/>".$i.". <b>".$s->hodem. " ".$s->ten. "</b> - ".$s->status."<br/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Lý do: ".$s->description. " (HK ".$s->hocky. " Năm ".$s->nambatdau. " ".$s->namketthuc.")";
										}
									}
								}
								
								$svs = DB::select("SELECT COUNT(*) AS count FROM table_sinhvien WHERE lopsh_id = ?  ", [$item['id']]);
								$gv = DB::select("SELECT a.*, b.*  FROM table_giangvien AS a, table_lopsh AS b WHERE a.id = b.gv_id AND b.id = ?  ", [$item['id']]);
								
								if(count($svs)== 0) continue;
								if ($svs[0]->count > 0){
									
									$tonglop = $svs[0]->count -  $sv_khongconhoc_realtime;
									
									
									echo "<br/>Số sinh viên lớp hiện tại: ".$tonglop;
									echo "<hr/><span style='cursor:pointer;";
									if ($lydo == "") echo "display:none";
									echo "' onclick='$(\"#more".$item['id']."\").show()'></span><div style=' ' id='more".$item['id']."'>".$lydo."</div>";
									?>
									<br/>
									<a href="/chunhiem/xet-hoc-vu/ky-hoc/<?php echo $item['id'];?>"><button class="btn btn-dark">Chi tiết xét học vụ</button></a>
									<?php
									$total +=$tonglop;
								}
										
								?>
								
								</div>
								</td>
                             
								<td>
								<?php
								$emailadmin = session('emailadmin');
								if ($emailadmin){
								?>
								<a href="{!! URL::route('covanhoctap.getDangKyKhoiLuong',$item['id']) !!}" name="dslhp">			
								<?php
								}else{
									?>
								<a href="{!! URL::route('covanhoctap.getDangKyKhoiLuong',$item['id']) !!}" name="dslhp">			
								
								<?php
								}
									?>
								
								<button class="btn btn-primary btn-lg">Duyệt khối lượng đăng ký</button>
								<br/>
								<br/>
								
								<div class="alert alert-warning" role="alert">
								  
								
								 Kết thúc đợt đăng ký, cố vấn học tập (GVCN) tiến hành xác nhận khối lượng học tập trên hệ thống đào tạo và xuất Bảng tổng hợp kết quả đăng ký khối lượng học tập học kỳ gửi về Giáo vụ khoa để tổng hợp gửi phòng Đào tạo chậm nhất ngày <b>15/01/2022</b> đối với Khóa 17,18,19,20 và <b>04/03/2022</b> đối với Khóa 21.
								 
								 </div>
								</td>
								
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
					
					<h4>Tổng cộng sinh viên đang theo học: <?php echo $total;?></h4>
                </div>
            </div>
        </div>


        <!-- /top tiles -->
    </div>
    <!-- /page content -->
@stop