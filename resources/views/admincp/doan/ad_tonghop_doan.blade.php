@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')

<!-- page content -->
  <!-- top tiles -->

  <div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
      <div class="x_title">
        <div class="row" style="display: flex; align-items: center; justify-content: space-between;">
            <div class="col-md-4">
                <h2>Danh sách Đồ Án</h2>
            </div>
            
            <div class="col-md-8" style="display: flex; align-items: center; justify-content: flex-end;">
             
             <button data-toggle="modal" data-target="#timnhanh" class="btn btn-success" style="margin-right: 10px; margin-bottom: 0;">Tìm nhanh SV</button>

			<select class="form-control" id="doan" style="display:inline-block; width:auto; margin-right: 10px;">
				
				<option value="0">Tất cả đồ án cơ sở/ đề án</option>
				<?php
				foreach ($projectTypes as $da){
					$count_text = $da->class_count > 0 ? " (" . $da->class_count . " lớp)" : "";
					$style = $da->class_count > 0 ? "font-weight:bold; color:blue;" : "";
					$icon = $da->class_count > 0 ? "📂 " : "";
					?>
					<option style="<?php echo $style;?>" value="<?php echo $da->id;?>"><?php echo $icon . $da->tenhocphan . $count_text;?></option>
					<?php
				}
				?>
				
				
				
            </select>
            <div class="btn-group" role="group" aria-label="View Mode">
                <a href="{{ url()->current() }}?view_mode=list" class="btn btn-primary" title="Chế độ Danh sách"><i class="fa fa-list"></i></a>
                <a href="{{ url()->current() }}?view_mode=dashboard" class="btn btn-default" title="Chuyển sang chế độ Biểu đồ"><i class="fa fa-bar-chart"></i></a>
            </div>
            
			</div>
        </div>
        <div class="clearfix"></div>
      </div>
		<div class="x_content">
		<div class="">
              <div class="card-header">
                <h3 class="card-title">Danh sách các đồ án / đề án đang triển khai</h3>
              </div>
                <table  class="table table-striped jambo_table bulk_action">
                  <thead>
                    <tr>
                      <th style="width: 10px">#</th>
                      <th>Tên đồ án/ đề án</th>
                      <th>Thời gian thực hiện</th>
                      <th>Yêu cầu thực hiện</th>
                      <th>Tiến độ duyệt đề cương chi tiết</th>
                      <th>Tiến độ nộp báo cáo</th>
                      <th>Quản lý</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
					$i=1;
					foreach ($projectTypes as $da){
						$get = DB::select("SELECT a.*, b.* FROM table_lophocphan AS a, table_doan_caidat AS b WHERE a.id = b.doan_id AND a.namhoc = ? AND a.hocky = ? AND a.id_hocphan = ? AND a.lhp_id = ? AND b.yeucau is not null AND b.thoigiannop is not null", [$currentTerm['id'], $currentTerm['hocky'], $da->id, $da->id]);
						if ($get == null) continue;
						
						?>
						<tr>
                      <td><?php echo $i++;?></td>
                      <td><?php echo $da->tenhocphan;?></td>
                      <td><?php 
					  if ($get != null){
					  echo $get[0]->tuan;
					  }
					  ?></td>
					  <td><?php 
					  if ($get != null){
						  ?>
					  <a href="/uploads/<?php echo $get[0]->yeucau;?>">Xem yêu cầu</a>
					  <?php
					  }
					  ?></td>
					  
                      <td>
					  <span style="color: #008000">- <b>Xác nhận:</b> 
					<?php 
					if ($get != null){
						$time = strtotime($get[0]->thoigianxacnhan);
						echo date('d-m-Y',$time);  
					}
					?>
					
					</span>
                        <div class="progress progress-xs progress-striped active">
                          <div class="progress-bar bg-success" style="width: 90%"></div>
                        </div>
                      </td>
                      <td>
					  <span style="color: #008000">- <b>Nộp báo cáo:</b> 
					<?php 
					if ($get != null){
						$time = strtotime($get[0]->thoigiannop);
						echo date('d-m-Y',$time);  
					}
					?>
					
					   </span><br/>
					  <span class="badge bg-success">Chưa bảo vệ</span></td>
					  <td>
						<?php
						//KIEM TRA NEU DA KIEM DO KHOA DIEM THI XONG
						if ($get[0]->trangthai == 1 || $get[0]->trangthai == 2){
						?>
						<a href="{{ route('ad.getSuaLopHPDoAn', ['id' => $get[0]->doan_id]) }}"><button class="btn btn-warning">Sửa</button></a>
						<?php }else{ } ?>
						<a href="{{ route('ad.getDSLopHPDoAnChiTiet', ['id' => $da->id]) }}"><button class="btn btn-success">Quản lý</button></a>
						<a href="#"><button class="btn btn-primary">Lịch bảo vệ</button></a>
					  </td>
                    </tr>
						<?php
						//var_dump($get);
						//if ($get != null) die();
					}
					?>
                    
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
  </div>
  </div>

				<div class="modal fade" id="timnhanh" role="dialog">
					<div class="modal-dialog modal-lg">
					  <div class="modal-content">
						<div class="modal-header">
						  <button type="button" class="close" data-dismiss="modal">&times;</button>
						  <h2>Tìm nhanh sinh viên thuộc nhóm nào để chuyển nhóm, xử lý</h2>
						</div>
						<div class="modal-body">
							<form action="{{ route('ad.getDoiDoAn') }}">
								<input class="form-control" type="text" name="masv" placeholder="Nhập mã sinh viên" value="" />
								<button type="submit" class="btn btn-warning dongy">Tìm sinh viên</button>
							</form>
						  </div>
						</div>
						
						</div>
						
					  </div>
					</div>
				  </div>
          
		  <script>
		  $( document ).ready(function() {
			$('#doan').on('change', function() {
			  if ( this.value != 0){
				  $(location).attr("href", "{{ route('ad.getDSLopHPDoAn') }}/"+this.value);
			  }else{
				  $(location).attr("href", "{{ route('ad.getDSLopHPDoAn') }}");
			  }
			});
		});
		  
		  </script>



  <!-- /top tiles -->
<!-- /page content -->
@stop