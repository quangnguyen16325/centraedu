@extends(session()->get('emailctsv') != "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
    <!-- page content -->
    <div class="" role="main">
        <!-- top tiles -->

        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Sinh viên</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
				<?php
				foreach ($sv as $s){
					echo "<h2>".$s->tenlop."</h2>";
					$diemdanh = DB::select("SELECT * FROM table_diemdanh WHERE idlop = ? AND masv = ? and trangthai = 0 ORDER BY trangthai DESC", [$s->idlop, $masv]);
					if ($diemdanh != null){
						$i=0;
					?>
					<table  class="table table-striped jambo_table bulk_action">
						<?php
						foreach ($diemdanh as $d){
						?>
						<tr>
							<td><?php echo ++$i;?></td>
							<td><?php echo $d->ngaynghi;?></td>
							<td><a href="/ctsv/xoadiemdanh/<?php echo $d->id;?>"><button class="btn btn-danger">Xóa</button></a></td>
							
						</tr>
						<?php
						}
						?>
					</table>
					<?php
					}
				}
				?>
				</div>
			</div>
		</div>
	</div>
    <!-- /page content -->
@stop