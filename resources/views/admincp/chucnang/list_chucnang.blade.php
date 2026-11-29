@extends('admincp.ad_master')
@section('content')
<!-- page content -->
  <!-- top tiles -->
<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2>Danh sách Phòng Ban</u></b></h2>
			
            <div class="clearfix"></div>
        </div>
        <div class="x_content">
            <table class=" table table-striped table-bordered bulk_action">
                <thead>
                <tr>
                    <th>STT</th>
                    <th>Đơn vị</th>
                    <th>Số CB đã cập nhật</th>
                    
                    <th></th>                
                </tr>
                </thead>

                <tbody>
                <?php $stt=0; ?>
              
					<?php
					
					$phongban = DB::select("SELECT * FROM table_donvi_phongban");
					
					foreach ($phongban as $pb){
					?>
						<tr>
                            <td class=" ">{!! ++$stt !!}</td>
                            <td class=" "><?php echo $pb->tenphongkhoa;?></td>
                            <td class=" "><?php 
							
							
							
							
							$bonus_doanthe = "";
							$bonus_phongban = "";
		
						
							//'ThS', 'TS', 'PGS.TS'
							$result = DB::select("SELECT * FROM table_donvi_phongban WHERE slug = ? ", [$pb->slug]);

							
							if ($result[0]->duplicate){
								$bonus_doanthe = " AND doanthe_id LIKE ',".$result[0]->id.",%'";
							}else{
								$bonus_phongban = " AND phongban_id = ".$result[0]->id;
							}
							
							$orderfirst = "";
							
							$sql = "SELECT * FROM table_donvi_phongban WHERE id = ".$result[0]->id;
							//'ThS', 'TS', 'PGS.TS'
							$result = DB::select($sql);
							
							
							$sql = DB::select("SELECT * FROM table_giangvien WHERE 1=1 $bonus_doanthe $bonus_phongban ORDER BY  $orderfirst  chucdanh = 'PGS.TS' DESC, chucdanh = 'TS' DESC, chucdanh = 'ThS' DESC");
							
							$canbo = array();
							foreach ($sql as $s){
								$canbo[] = $s->id;
							}
							
					
							
							?></td>
                            <td class="center">
								<a href="danhsach/<?php echo $pb->slug;?>"><button class="btn btn-primary"><i class="fa fa-pencil fa-fw"></i> Xem chức năng</button></a>
							</td>
                        </tr>
					<?php 
					}
					?>
                </tbody>
            </table>
        </div>
    </div>
</div>
  <!-- /top tiles -->
<!-- /page content -->
@stop