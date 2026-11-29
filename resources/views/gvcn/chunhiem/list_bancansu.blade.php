@extends(session()->get('emailctsv') != "" ? 'admincp.ad_master' : 'gv.master')


@section('content')
    <!-- page content -->
    <div class="" role="main">
        <!-- top tiles -->

        <div class="col-md-6 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Danh sách ban cán sự</h2>
					
					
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
                            <th>Ban cán sự</th>
                            <th>Cập nhật</th>
                          
                        </tr>
                        </thead>

                        <tbody>
                        <?php $stt=1; $total = 0;$total2 = 0;?>
						
						<?php
								
								$sv = DB::select("SELECT a.*, b.lopsh_id, b.hodem, b.ten, c.nambatdau, c.namketthuc FROM table_hocvu_ketqua AS a, table_sinhvien AS b, table_namhoc_hocky AS c WHERE a.masv = b.masv AND a.namhoc = c.id ORDER BY a.namhoc, a.hocky");
								
						?>
                        @foreach($lopsh as $item)
                            <tr class="even pointer">
                                <td class=" " align="center">{!! $stt++ !!}</td>
                                <td class=" ">{!! $item['tenlop'] !!}</td>
                                <td class=" ">
								<?php
								$roles = DB::table('table_lopsh_roles')
									->join('table_sinhvien', 'table_lopsh_roles.sinhvien_id', '=', 'table_sinhvien.id')
									->where('table_lopsh_roles.lopsh_id', $item['id'])
									->whereIn('table_lopsh_roles.role_id', [1, 2])
									->select('table_lopsh_roles.role_id', 'table_sinhvien.hodem', 'table_sinhvien.ten')
									->get();
								
								if ($roles->isEmpty()) {
									echo "<span style='color:red'>Chưa có</span>";
								} else {
									foreach ($roles as $role) {
										$label = ($role->role_id == 1) ? "Lớp trưởng" : "Lớp phó";
										$total++;
										echo "{$label}: {$role->hodem} {$role->ten}<br/>";
									}
								}
								?>
								</td>
                                <td class=" "><a href="/chunhiem/ban-can-su/<?php echo $item['id'];?>"><button class="btn btn-success">Cập nhật</button></a></td>
								
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
					
					<h3>Tổng cộng ban cán sự <?php echo $total;?>
                </div>
            </div>
        </div>


		<div class="col-md-6 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Danh sách ban chấp hành</h2>
					
					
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
                            <th>Ban chấp hành</th>
                            <th>Cập nhật</th>
                          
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
								$roles = DB::table('table_lopsh_roles')
									->join('table_sinhvien', 'table_lopsh_roles.sinhvien_id', '=', 'table_sinhvien.id')
									->where('table_lopsh_roles.lopsh_id', $item['id'])
									->whereIn('table_lopsh_roles.role_id', [3, 4, 5])
									->select('table_lopsh_roles.role_id', 'table_sinhvien.hodem', 'table_sinhvien.ten')
									->get();
								
								if ($roles->isEmpty()) {
									echo "<span style='color:red'>Chưa có</span>";
								} else {
									foreach ($roles as $role) {
										$label = match ($role->role_id) {
											3 => "Bí thư",
											4 => "Phó bí thư",
											5 => "Ủy viên",
											default => "Thành viên",
										};
										$total2++;
										echo "{$label}: {$role->hodem} {$role->ten}<br/>";
									}
								}
								?>
								</td>
                                <td class=" "><a href="/doanthanhnien/ban-chap-hanh/<?php echo $item['id'];?>"><button class="btn btn-success">Cập nhật</button></a></td>
								
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
					
					<h3>Tổng cộng ban chấp hành <?php echo $total2;?>
                </div>
            </div>
        </div>

        <!-- /top tiles -->
    </div>
    <!-- /page content -->
@stop