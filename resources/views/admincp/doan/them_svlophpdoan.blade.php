@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
    <!-- page content -->
    <div class="" role="main">
        <!-- top tiles -->
        <div class="row">
            <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>Thêm Sinh viên lớp đồ án</h2>
                        <div class="clearfix"></div>
                    </div>
					
	
                    <div class="x_content">
                        <br />
                        @include('gv.blocks.error')
                        <form action="" method="POST" enctype="multipart/form-data" data-parsley-validate class="form-horizontal form-label-left">
						
                          <input type="hidden" name="_token" value="{!! csrf_token() !!}" >
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12">Nhập mã sinh viên
                                </label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <textarea  class="form-control" rows="5" id="listsv" name="listsv"></textarea>
									
                                </div>
                              </div>
							  
							   <div style="display:none" class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12">Lần học
                                </label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <select name="lanhoc">
									  <option value="1">Học lần đầu</option>
									  <option value="2">Học lại, Học cải thiện</option>
									</select>	
									
                                </div>
                              </div>
							  
                            <div class="ln_solid"></div>
                            <div class="form-group">
                                <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
									<input type="hidden" name="hocphan_id" value="{!! $hocphanId !!}" />
                                    <button type="submit" onclick="checkvalue()" class="btn btn-success">Thêm</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
				
				<script type="text/javascript">
				$.noConflict();
				jQuery( document ).ready(function( $ ) {
 
					$('body').on('click', 'a#pop', function (e) {
						e.preventDefault();
						var page = $(this).attr("href")
						var pagetitle = $(this).attr("title")
						var $dialog = $('<div></div>')
						.html('<iframe style="border: 0px; " src="' + page + '" width="100%" height="100%"></iframe>')
						.dialog({
							autoOpen: false,
							modal: true,
							height: 625,
							width: "90%",
							title: pagetitle
						});
						$dialog.dialog('open');
					});
				});
			</script>
				<script>
					function sortTable() {
					  var table, rows, switching, i, x, y, shouldSwitch;
					  table = document.getElementById("sortable");
					  switching = true;
					  /* Make a loop that will continue until
					  no switching has been done: */
					  while (switching) {
						// Start by saying: no switching is done:
						switching = false;
						rows = table.rows;
						/* Loop through all table rows (except the
						first, which contains table headers): */
						for (i = 1; i < (rows.length - 1); i++) {
						  // Start by saying there should be no switching:
						  shouldSwitch = false;
						  /* Get the two elements you want to compare,
						  one from current row and one from the next: */
						  x = rows[i].getElementsByTagName("TD")[2];
						  y = rows[i + 1].getElementsByTagName("TD")[2];
						  // Check if the two rows should switch place:
						  if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
							// If so, mark as a switch and break the loop:
							shouldSwitch = true;
							break;
						  }
						}
						if (shouldSwitch) {
						  /* If a switch has been marked, make the switch
						  and mark that a switch has been done: */
						  rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
						  switching = true;
						}
					  }
					}
					</script>
				<div class="x_panel">
                    <div class="x_title">
                        <h2>Danh sách sinh viên lớp học phần {!! $lophp['tenlop'] !!}
						
						của GV 
						<?php 
							$sql = "SELECT * FROM table_giangvien WHERE id = ".$lophp['id_gv'];
							$a = DB::select($sql);
							if(count($a)>0)
							echo $a[0]->chucdanh." ".$a[0]->hodem." ".$a[0]->ten;
							
						?>
						</h2>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
						<table id="sortable" class="table-responsive sortTable table table-striped jambo_table bulk_action">
						  <thead>
						  <tr>
							<th align="center">STT</th>
							<th align="center">Họ đệm Tên</th>
							<th>Tên đề tài</th>
							<th>Kết quả dự kiến</th>
							<th>Định hướng</th>
							<th>Vai trò</th>
							<th>Đề cương</th>
							<!--
							
							-->
							<th align="center" >Báo cáo kết quả</th>
							<!--<th align="center" >Được bảo vệ</th>-->
							<th align="center" >Quản lý</th>
						  </tr>
						  </thead>

						  <tbody>
						  <?php $stt=1; ?>
							<?php
							/*if (count($results) > 0 && sizeof($results) > 0){
							for($i=0; $i<count($results); $i++) {
								$stt = $i+1; */?>

							@foreach($dssvlhp as $item)
							   <tr 
							   <?php if (isset($_GET['masv']) && strtoupper($_GET['masv']) == $item->masv) echo "style='background:#f5f564' ";?>
							   class="even pointer">
								<td class="hidden-xs" align="center" class=" ">{!! $stt++ !!}</td>
								<td class=" "><b>{!! $item->hodem !!} {!! $item->ten !!}</b> <br/>{!! $item->masv !!}<br/>
								
								</td>
								<td width="20%">
									<?php 
									if ($item->nhom != ""){
										$nhom = DB::select("SELECT a.tendetai, a.dinhhuong,a.ketquadukien, a.filedecuong, a.xacnhandecuong, a.filebaocao, a.chophepbaove FROM table_doan AS a, table_doan AS b where a.doan_chitiet_id = b.nhom AND b.doan_chitiet_id = ?", [$item->doan_chitiet_id]);
										
										if (count($nhom) > 0) {
										
											$item->tendetai = $nhom[0]->tendetai;
											$item->dinhhuong = $nhom[0]->dinhhuong;
											$item->ketquadukien = $nhom[0]->ketquadukien;
											$item->filedecuong = $nhom[0]->filedecuong;
											$item->xacnhandecuong = $nhom[0]->xacnhandecuong;
										}
									
										
										
									}
										echo $item->tendetai ? "<b>".$item->tendetai."</b>" : "";
										?>
								</td>
								<td class="hidden-xs"  width="10%" class=" ">
									<?php echo $item->ketquadukien ? "<b>".$item->ketquadukien."</b>" : "Chưa có";?>
								</td><td width="10%" class=" ">
									<?php echo $item->dinhhuong ? "<b>".$item->dinhhuong."</b>" : "Chưa có";?>
								</td>
								<td class="hidden-xs" >
								<?php 
									if ($item->tendetai == ""){
										echo "";
									}else{
										echo $item->nhom ? "<i>Thành viên</i>" : "Trưởng nhóm";
									}
								?>
								</td>
								<td class="hidden-xs" >
									<?php if ($item->filedecuong == "") echo "Chưa có";
									else{
									?>
									
									<a href="/uploads/<?php echo str_replace("|", "", $item->filedecuong); ?>" style="color: #008000; font-weight:bold;">Tải đề cương</a><br/>
									<a href="/admincp/them-sinh-vien-lhp-doan-chitiet/{{ $item->doan_chitiet_id }}?masv={{ $item->masv }}" style="color: #008000; font-weight:bold;">Đổi nhóm</a><br/>
			
									<a id="pop" title="<?php echo $item->tendetai;?> - SV thực hiện {!! $item->hodem !!} {!! $item->ten !!} {!! $item->masv !!}" href="https://docs.google.com/viewer?embedded=true&url=https://daotao.vku.udn.vn/uploads/<?php echo str_replace("|", "", $item->filedecuong); ?>">Xem online</a>
									<?php
									}
									?>
								</td>
								<td class="hidden-xs" >
									<?php if ($item->filebaocao == "") echo "Chưa có";
									else{
									?>
									
									<a href="/uploads/<?php echo str_replace("|", "", $item->filebaocao); ?>" style="color: #008000; font-weight:bold;">Tải báo cáo</a><br/>
			
									<a id="pop" title="<?php echo $item->tendetai;?> - SV thực hiện {!! $item->hodem !!} {!! $item->ten !!} {!! $item->masv !!}" href="https://docs.google.com/viewer?embedded=true&url=https://daotao.vku.udn.vn/uploads/<?php echo str_replace("|", "", $item->filebaocao); ?>">Xem online</a>
									<?php
									}
									?>
								</td>
								<?php $selecteddecuong = $item->xacnhandecuong ? 1 : 0;?>
											<?php $selectedbaocao = $item->chophepbaove ? 0 : 1;
								if ($selecteddecuong == 0) $selectedbaocao = 1;
								?>
									  <td width="">
									  <?php 
									  if($item->nhom == ""){
											  if (!$selecteddecuong){
												  ?>
											  <a href="{{ route('ad.duyetdecuong', ['id' => $item->doan_chitiet_id]) }}"><button type="" onclick="" class="btn btn-success">Duyệt <span class="hidden-xs">đề cương</span></button>
											  <?php
											  }else{
											  ?>
											  <a href="{{ route('ad.khongduyetdecuong', ['id' => $item->doan_chitiet_id]) }}"><button type="" onclick="" class="btn btn-danger">Không Duyệt <span class="hidden-xs">đề cương</span></button><br/>
											  
											  
											  <?php
											  }
									  }
											  ?>
											  <!--
											  <br/>
											  <button type="" onclick="" class="btn btn-danger">Không được Bảo vệ</button>
											  <br/>
											  <button type="" onclick="" class="btn btn-warning">Cho điểm hướng dẫn</button>
											  -->
											  
											  <a onclick="confirm('Bạn có chắc chắn muốn xóa sinh viên này khỏi lớp học phần không?')" href="{{ route('ad.xoaSinhvienLHP', ['id' => $item->svlophpid]) }}"> <button type="" class="btn btn-danger">Xóa</button></a>
												<a href="{{ route('ad.chuyenSinhvienLHP', ['id' => $item->svlophpid]) }}"><button type=""  class="btn btn-warning">Đổi GVHD</button></a>
								
									  </td>
							  </tr>
							 @endforeach

						  </tbody>
						</table>
						<a href="{{ route('ad.themSinhvienLHPDoAnChiTiet', ['id' => $id]) }}"><button type="submit" class="btn btn-success">Tạo dữ liệu ban đầu</button></a>
					</div>
            </div>
        </div>
<script>
sortTable();
</script>


<script>
		var count= 1;
		var chars= 7;
		$(document).ready(function () {
			$('#listsv').keyup(function() {
				 $(this).val($(this).val().toUpperCase());
					var v = $(this).val();
					var vl = v.replace(/(\r\n|\n|\r)/gm,"").length;   
				if (parseInt(vl/count) == chars) {
					$(this).val(v + '\n');
				count++;
				}
			});
		});
		</script>
        <!-- /top tiles -->
    </div>
    <!-- /page content -->
    
@stop