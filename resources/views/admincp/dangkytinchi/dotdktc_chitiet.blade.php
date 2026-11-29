@extends('admincp.ad_master')
@section('content')
    <style>
    /* DKTC Table Enhancements */
    .dktc-panel .x_title { border-bottom: 2px solid #e2e8f0; padding-bottom: 12px; }
    .dktc-panel .x_title h2 { font-size: 18px; font-weight: 600; color: #1e293b; }
    .dktc-panel .table thead th,
    .dktc-panel .table thead td {
        background: linear-gradient(135deg, #1e3a5f 0%, #2a5298 100%) !important;
        color: #fff !important; font-weight: 600; font-size: 13px;
        text-align: center; vertical-align: middle; border: none !important;
        padding: 10px 8px;
    }
    .dktc-panel .table tbody tr:hover { background: #eef2ff !important; }
    .dktc-panel .table tbody td {
        vertical-align: middle; font-size: 13px; padding: 8px 10px;
        border-color: #e2e8f0 !important;
    }
    .dktc-panel .table { border-radius: 8px; overflow: hidden; border: 1px solid #e2e8f0; }
    .dktc-panel .btn-success { background: #059669; border-color: #059669; border-radius: 6px; font-size: 12px; padding: 4px 12px; }
    .dktc-panel .btn-success:hover { background: #047857; }
    .dktc-panel .btn-primary { border-radius: 6px; font-size: 12px; padding: 4px 12px; }
    .dktc-panel .btn-danger { border-radius: 6px; font-size: 12px; padding: 4px 12px; }
    .dktc-panel code { background: #fef3c7; color: #92400e; padding: 8px 16px; border-radius: 6px; display: inline-block; border: 1px solid #fbbf24; font-size: 13px; }
    .dktc-missing-title { color: #dc2626; font-size: 16px; font-weight: 600; margin-top: 20px; }
    </style>
    <!-- page content -->
    <div role="main" class="dktc-panel">
        <!-- top tiles -->

        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">

                    <h2>Danh sách cấu hình và lịch chi tiết đăng ký tín chỉ<br/>
	
					
                    </h2>
					<br/>
					<br/>
					<code>
Trang thái phân luồng: <?php
						$option = \App\Helpers\CacheHelper::getList('config/option.json');
						$phanluong = isset($option[4]) ? ($option[4]->value1 ?? '0') : '0';
						if ($phanluong == "1"){
							echo "Đang Mở 3 server&nbsp;&nbsp;&nbsp;";
							echo "<a href='/admincp/khoa-phan-luong/0'><button class='btn btn-danger'>Đóng phân luồng(Hành động rất nguy hiểm)</button></a>";
						}else{
							echo "Đang không phân luồng&nbsp;&nbsp;&nbsp;";
							echo "<a href='/admincp/khoa-phan-luong/1'><button class='btn btn-primary'>Mở phân luồng (Hành động rất nguy hiểm)</button></a>";
						}
						?>
</code>						
					<a href="/admincp/bieudoserver/<?php echo $id;?>"><button class="btn btn-success" style="float:right">Phân bố server</button></a><a href="/admincp/cache-all?dangkytinchi=true"><button class="btn btn-primary" style="float:right">Lưu cache</button></a>

                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <p class="">

                    </p>
					
					
                    <table id="datatable-fixed-header" class="table table-striped table-bordered">
                        <thead>
                        <tr>
                            <th width="7%">STT</td>
                            <td>Tên Khóa</td>
                            <td>Tên Ngành</td>
                            <td>Ghi chú</td>
                            <td>Nhóm, khóa bắt đầu</td>
                            <td>Nhóm, khóa kết thúc</td>
                            
                            <td>Toàn trường bắt đầu</td>
                            <td>Toàn trường kết thúc</td>
                            <td>Hiệu chỉnh bắt đầu</td>
                            <td>Hiệu chỉnh kết thúc</td>
                            
                            <td>Server</td>
                            <td>#</td>
                        </tr>
                        </thead>

                        <tbody>
                        <?php $stt=1; 
						
						//LIST TAT CA CAC LOP KHOA
						//3->10
						$array_khoaid = array();
						
						$all = DB::select("SELECT * FROM table_sinhvien");
						foreach($all as $a){
							if ($a->khoahoc_id < 3 || $a->khoahoc_id > 10) continue;
							if (!in_array($a->khoahoc_id."_".$a->nganh_id, $array_khoaid)){
								$array_khoaid[] = $a->khoahoc_id."_".$a->nganh_id;
							}
						}
						//$array_khoaid;
						
						
						$dot = DB::select("SELECT c.id AS cid, c.khoahoc, c.tenkhoa, b.tennganh, a.ghichu, a.* FROM table_dangkytinchi_dot_nganh AS a, table_nganh AS b, table_khoahoc AS c WHERE a.nganh_id = b.id AND a.khoahoc_id = c.id");
						$all_nganh = DB::select("SELECT * FROM  table_nganh ");
						$all_khoahoc = DB::select("SELECT * FROM  table_khoahoc ");
						?>
                        @foreach($dot as $item)
						<?php
						if ($item->dot_id != $id) continue;
						foreach (array_keys($array_khoaid, $item->khoahoc_id."_".$item->nganh_id, true) as $key) {
							unset($array_khoaid[$key]);
						}
						?>
                            <tr class="even pointer">
                                <td class=" " align="center">{!! $stt++ !!}</td>
                                
								<td>Khóa <?php echo $item->tenkhoa."<br/> ".$item->khoahoc;?></td>
								<td><?php echo $item->tennganh;?></td>
								<td><?php echo $item->ghichu;?></td>
								<td><?php echo $item->thoigianbatdau;?></td>
								<td><?php echo $item->thoigianketthuc;?></td>
								
								<td><?php echo $item->thoigiantoantruongbatdau;?></td>
								<td><?php echo $item->thoigiantoantruongketthuc;?></td>
								
								<td><?php echo $item->thoigianhieuchinhbatdau;?></td>
								<td><?php echo $item->thoigianhieuchinhketthuc;?></td>
								<!--
								<td><?php echo $item->batbuoc_combo ? "X" : "";?></td>
								<td><?php echo $item->chohoc_caithien ? "X" : "";?></td>
								<td><?php echo $item->dangkychung_combo ? "X" : "";?></td>
								-->
								<td><?php echo $item->server;?></td>
								<td class=" last"><a href="/admincp/chinh-dot-dang-ky-tin-chi/<?php echo $item->id;?>" name="dslhp"><button class="btn btn-success">Chỉnh sửa</button></a></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
					<hr/>
					<h2 style="color: red">Các lớp, khóa chưa thiết lập Đăng ký tín chỉ

                    </h2>
					
					<div class="col-md-6">
					 <table id="datatable-fixed-header" class="table table-striped table-bordered">
                        <thead>
                        <tr>
                            <th width="7%">STT</td>
							<td width="100">Tên Khóa</td>
                            <td>Tên Ngành</td>
                            <td>Ghi chú</td>
                   
                            <td>#</td>
                        </tr>
                        </thead>

                        <tbody>
                    <?php
						$stt = 1;
						?>					
                        @foreach($array_khoaid as $item)
						<?php
						$temp = explode("_",$item);
						$khoahoc_id = $temp[0];
						$nganh_id = $temp[1];
						?>
                            <tr class="even pointer">
                                <td class=" " align="center">{!! $stt++ !!}</td>
                                
								<td><?php 
								foreach ($all_khoahoc as $n){
									if ($n->id == $khoahoc_id) {
										echo "Khóa ".$n->tenkhoa."<br/>".$n->khoahoc;
										break;
									}
								}
								?></td>  
								<td><?php 
								foreach ($all_nganh as $n){
									if ($n->id == $nganh_id) {
										echo $n->tennganh;
										break;
									}
								}
								?></td>
								<td></td>
							
								<td class=" last"></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
					</div>
					
					<div class="col-md-6">
					 <table id="datatable-fixed-header" class="table table-striped table-bordered">
                        <thead>
                        <tr>
                            <th width="7%">dot_id</td>
							<td width="100">khoahoc_id</td>
                            <td>nganh_id</td>
                            
                        </tr>
                        </thead>

                        <tbody>
                    <?php
						$stt = 1;
						?>					
                        @foreach($array_khoaid as $item)
						<?php
						$temp = explode("_",$item);
						$khoahoc_id = $temp[0];
						$nganh_id = $temp[1];
						?>
                            <tr class="even pointer">
                               
								<td class=""><?php echo $id;?></td>
								<td class=""><?php echo $khoahoc_id;?></td>
								<td class=""><?php echo $nganh_id;?></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
					<?php
					?>
                </div>
            </div>
        </div>


        <!-- /top tiles -->
    </div>
    <!-- /page content -->
@stop