@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<div class="" role="main">
	<!-- top tiles -->
	<div class="row">
		<div class="col-md-12 col-sm-12 col-xs-12">
			<div class="x_panel">
				<div class="x_title">
					<h2>Thêm Sinh viên lớp <span onclick="chuyenemail()">học phần</span></h2>
					<div class="clearfix"></div>
				</div>
				<?php
				$masv = "";
				if (isset($_GET['masv'])) {
					$masv = $_GET['masv'];
					$ds = explode("-", $masv);
					$masv = "";
					foreach ($ds as $sv) {
						$masv .= $sv . "\n";
					}
				}
				?>
				<div class="x_content">
					<br />
					@include('gv.blocks.error')
					<form action="" method="POST" enctype="multipart/form-data" data-parsley-validate class="form-horizontal form-label-left">

						<input type="hidden" name="_token" value="{!! csrf_token() !!}">
						<div class="form-group">
							<label class="control-label col-md-3 col-sm-3 col-xs-12">Nhập mã sinh viên
							</label>
							<div class="col-md-6 col-sm-6 col-xs-12">
								<textarea class="form-control" rows="5" id="listsv" name="listsv"><?php echo $masv; ?></textarea>
							</div>
						</div>
						<!--
							   <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12">Lần học
                                </label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <select name="lanhoc">
									  <option value="1">Học lần đầu</option>
									  <option value="2">Học lại</option>
									</select> 									
									
                                </div>
                              </div>
							  -->
						<input type="hidden" name="lanhoc" value="<?php echo isset($_GET['lanhoc']) && $_GET['lanhoc'] == "2" ? "2" : "1"; ?>" />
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
			<div class="x_panel">
				<div class="x_title">

					<h2>Danh sách sinh viên lớp học phần {!! $lophp['tenlop'] !!}</h2>

					<?php
					if (substr($lophp['tenlop'], -1) == "_") {
					?>
						<a href="#" onclick="copy('<?php echo $danhsachchitiet_id; ?>')"><button type="button" class="btn btn-info">DS Lớp lý thuyết</button></a>
					<?php
					}
					?>

					<a style="float:right; color: #FFF" href="/gv/danh-sach-lop/{!! $lophp['id'] !!}">
						<button type="button" class="btn btn-info">Xuất PDF</button>
					</a>
					<a style="float:right; color: #FFF" href="/gv/danh-sach-lop-excel/{!! $lophp['id'] !!}">
						<button type="button" class="btn btn-info">Xuất Excel</button>
					</a>
					<a style="float:right; color: #FFF" href="/admincp/danh-sach-email/{!! $lophp['id'] !!}">
						<button type="button" class="btn btn-info">Xuất Email</button>
					</a>
					<a style="float:right; color: #FFF" href="/admincp/danh-sach-masv/{!! $lophp['id'] !!}">
						<button type="button" class="btn btn-info">Xuất Mã SV</button>
					</a>
					<div class="clearfix"></div>
				</div>
				<div class="x_content">
					<table class="table table-striped jambo_table bulk_action">
						<thead>
							<tr>
								<th align="center">STT</th>
								<th>Mã Sinh viên</th>
								<th>Họ đệm</th>
								<th>Tên</th>
								<th>Lớp SH</th>
								<th>Trạng thái</th>
								<th>Hành động</th>

							</tr>
						</thead>

						<tbody>
							<?php $stt = 1; ?>
							<?php
							/*if (count($results) > 0 && sizeof($results) > 0){
							for($i=0; $i<count($results); $i++) {
								$stt = $i+1; */ ?>

							@foreach($dssvlhp as $item)
							<tr class="even pointer">
								<td align="center" class=" ">{!! $stt++ !!}</td>
								<td class=" ">{!! $item->masv !!}


								</td>
								<td class=" ">{!! $item->hodem !!}</td>
								<td class=" ">{!! $item->ten !!}</td>
								<td align="center" class=" ">{!! $item->tenlop !!}</td>
								<td class=" ">
									<?php if ($item->lanhoc == 1) { ?>
										Bình thường
									<?php } else { ?>
										<span style="color:red">Học lại</span>
									<?php } ?>

								</td>
								<td class=" ">
									<a onclick="return confirm('Bạn có chắc chắn muốn xóa sv <?php echo $item->hodem . " " . $item->ten; ?> khỏi lớp học phần này')" style="color: #FFF" href="/admincp/xoa-sinh-vien-lhp/<?php echo $item->svlophpid; ?>"><button type="button" class="btn btn-danger">Xóa</button></a>
									<a style="color: #FFF" href="/admincp/chuyen-sinh-vien-lhp/<?php echo $item->svlophpid; ?>"><button type="button" class="btn btn-warning">Chuyển lớp</button></a>
									<a target="_blank" style="color: #FFF" href="/admincp/tim-sinh-vien?masv=<?php echo $item->masv; ?>"><button type="button" class="btn btn-success">Tra cứu</button></a>
									<a target="_blank" style="color: #FFF" href="/admincp/nhapvai?masv=<?php echo $item->masv; ?>"><button type="button" class="btn btn-success">Nhập vai</button></a>
								</td>
							</tr>
							@endforeach

						</tbody>
					</table>
				</div>
				<div style="float:right">

					<a href="<?php echo route("ad.xoaAllSinhvienLHP", $lophp['id']); ?>"><button class="btn btn-primary">Rút hết SV lớp HP</button></a>
				</div>
			</div>


		</div>
		<script>
			var count = 1;
			var chars = 7;

			function chuyenemail() {
				listemail = $("#listsv").val().split("\n");
				request = "";
				for (i = 0; i < listemail.length; i++) {
					request += listemail[i] + "_";
				}


				$.get("/gv/ajax-chuyen-email-to-masv?list_email=" + request, function(data) {

					var regex = /<br\s*[\/]?>/gi;
					$("#listsv").val(data.replace(regex, "\n"));

				});
			}

			function copy(id) {
				$.get("/admincp/danh-sach-masv/" + id, function(data) {
					data = data.replaceAll("<br/>", "\n");

					$("#listsv").html(data);

				});
			}
			$(document).ready(function() {

				$('#listsv').keyup(function() {
					$(this).val($(this).val().toUpperCase());
					var v = $(this).val();
					var vl = v.replace(/(\r\n|\n|\r)/gm, "").length;
					if (parseInt(vl / count) == chars) {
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