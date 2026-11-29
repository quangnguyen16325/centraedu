@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<div class="" role="main">
	<!-- top tiles -->
	<div class="row">
		<!-- Left Column: Info Box -->
		<div class="col-md-4 col-sm-12 col-xs-12">
			@include('admincp.lophocphan.blocks.class_info_box', ['stats' => $classStats])
		</div>

		<!-- Right Column: Registration Form -->
		<div class="col-md-8 col-sm-12 col-xs-12">
			<div class="x_panel">
				<div class="x_title">
					<h2>Thêm Sinh viên lớp <span onclick="chuyenemail()">học phần</span></h2>
					<div class="clearfix"></div>
				</div>
				<?php
				$masv_nophp = "";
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
						<div style="float:right;">
							<input class="form-check-input" type="checkbox" name="chapnhantrung" value="" onclick="$(this).val('ok')" id='trung' /> <label class="form-check-input" for="trung">Chấp nhận trùng </label>
						</div>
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

					<h2>SV LHP {!! is_array($lophp) ? $lophp['tenlop'] : $lophp->tenlop !!} - GV {!! isset($giangvienTen) ? $giangvienTen : '' !!}</h2>

					<?php
					$tenlopStr = is_array($lophp) ? $lophp['tenlop'] : $lophp->tenlop;
					if (substr($tenlopStr, -1) == "_") {
					?>
						<a href="#" onclick="copy('<?php echo isset($danhsachchitiet_id) && $danhsachchitiet_id ? $danhsachchitiet_id : 0; ?>')"><button type="button" class="btn btn-info">DS Lớp lý thuyết</button></a>
					<?php
					}
					?>

					<div style="display:flex; flex-wrap:wrap; gap:6px; margin-top:8px;">
					@php $lpId = is_array($lophp) ? $lophp["id"] : $lophp->id; @endphp
					<a href="/gv/danh-sach-lop/{!! $lpId !!}"><button type="button" class="btn btn-sm btn-primary" style="border-radius:6px"><i class="fa fa-file-pdf-o"></i> Xuất PDF</button></a>
					<a href="/gv/danh-sach-lop-excel/{!! $lpId !!}"><button type="button" class="btn btn-sm btn-success" style="border-radius:6px"><i class="fa fa-file-excel-o"></i> Xuất Excel</button></a>
					<a href="/admincp/danh-sach-email/{!! $lpId !!}"><button type="button" class="btn btn-sm btn-info" style="border-radius:6px"><i class="fa fa-envelope"></i> Email đã nộp</button></a>
					<a href="/admincp/danh-sach-email-public/{!! $lpId !!}"><button type="button" class="btn btn-sm btn-default" style="border-radius:6px; border:1px solid #ccc"><i class="fa fa-envelope-o"></i> Xuất Email</button></a>
					<a href="/admincp/danh-sach-masv/{!! $lpId !!}"><button type="button" class="btn btn-sm btn-default" style="border-radius:6px; border:1px solid #ccc"><i class="fa fa-list-ol"></i> Xuất Mã SV</button></a>
					<a href="/admincp/lich-su-dang-ky/{!! $lpId !!}"><button type="button" class="btn btn-sm btn-warning" style="border-radius:6px"><i class="fa fa-history"></i> Lịch sử ĐK</button></a>
					</div>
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
							<?php $stt = 1;
							$nohp = 0; ?>
							<?php
							/*if (count($results) > 0 && sizeof($results) > 0){
							for($i=0; $i<count($results); $i++) {
								$stt = $i+1; */ ?>

							@foreach($dssvlhp as $item)
							<tr class="even pointer">
								<td align="center" class=" ">{!! $stt++ !!}</td>
								<td class=" ">{!! $item->masv !!}


								</td>
								<td class="" <?php
												if ($item->trangthai == 1) echo " style='color: red' ";
												?>>{!! $item->hodem !!}</td>
								<td class=" " <?php
												if ($item->trangthai == 1) echo " style='color: red' ";
												?>>{!! $item->ten !!}
									<?php
									if ($item->trangthai == 1) {

										if (!in_array($item->masv, $miengiam ?? []) && !in_array($item->masv, $giahan ?? [])) {
											$nohp++;
											echo " * NỢ HP ' ";
											$masv_nophp .= $item->masv . "_";
										} else {
											if ($item->lanhoc == 1) echo "<span style='font-weight:bold;color: #008000'>MIỄN | GIA HẠN</span>";
											else {
												echo " * NỢ HP ' ";
											}
										}
									}
									?>
								</td>
								<td align="center" class=" ">{!! $item->tenlop !!}</td>
								<td style="cursor:pointer" class=" ">
									<?php if ($item->lanhoc == 1) { ?>
										<span onclick="lanhoc(<?php echo $item->svlophpid; ?>)">Bình thường</span>
									<?php } else { ?>
										<span onclick="lanhoc(<?php echo $item->svlophpid; ?>)" style="color:red">Học lại</span>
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

					<a onclick="return confirm('Hành động này rất nguy hiểm, bạn có muốn xóa hết lớp học phần này không?')" href="<?php echo route("ad.xoaAllSinhvienLHP", is_array($lophp) ? $lophp['id'] : $lophp->id); ?>"><button class="btn btn-primary">Rút hết SV lớp HP</button></a>


					<a style="float:right; color: #FFF" href="/admincp/hoc-phi/kiemtratructrac_all?hocky=2&namhoc=4&masv=<?php echo $masv_nophp; ?>">
						<button type="button" class="btn btn-info">Số SV nợ: <?php echo $nohp; ?> - Giải quyết trục trặc HP</button>
					</a>
				</div>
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


		function lanhoc(id) {
			$.get("/admincp/lanhoc/" + id, function(data) {
				location.reload();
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