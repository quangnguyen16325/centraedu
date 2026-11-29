@extends('admincp.ad_master')
@section('content')
<div class="container col-md-12 col-sm-12 col-xs-12">
	<div class="row">
		<div class="col-12 col-md-6">
			<div class="alert alert-success" role="alert" style="margin-bottom:0px; background-color: #dff0d8;border-color: #d0e9c6;color: #3c763d;">
				<h2>Chi tiết công văn</h2>
			</div>
			<table class="table table-based">

				<tr>
					<th scope="row" width="200px">Công văn số</th>
					<td>{{ $detail->index }} &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>STT nội bộ:</b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $detail->local_index }}</td>
				</tr>

				<tr>
					<th scope="row">Loại</th>
					<td>{{ $detail->belongsToType->name }}</td>
				</tr>

				<tr>
					<th scope="row">Trích yếu</th>
					<td>{{ $detail->abstract }}</td>
				</tr>

				<tr>
					<th scope="row">Ngày ban hành</th>
					<td>{{ $detail->release_date }} &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Ngày nhận</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $detail->receive_date }}</b></td>
				</tr>
				<tr>
					<th scope="row">Ngày hiệu lực</th>
					<td>{{ $detail->effective_date }}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b>Nơi ban hành</b>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{ $detail->from->name }}</td>
				</tr>




			</table>


			<b>Văn bản điện tử / scan:</b>
			@foreach ($detail->filenames as $n)
			<a target="_blank" href="/congvan/api/download/{{ $n->id }}?_token={{ csrf_token() }}">{{ $n->filename }}</a> - <span style="cursor:pointer; display:none" class="hienthi" onclick="$('.iframe<?php echo $n->id; ?>').load('/congvan/quickview/<?php echo $n->id; ?>'); $('.iframe<?php echo $n->id; ?>').css('width', '100%'); $('.iframe<?php echo $n->id; ?>').css('height', '1050px');"> <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
					<path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z" />
				</svg> Xem nhanh</span>
			<br />
			<br />
			<div class="iframe<?php echo $n->id; ?>"></div>

			<h5>Tóm tắt</h5>
			{!! $detail->summary !!}
			<hr />
			@endforeach
			<hr>
		</div>

		<div class="col-12 col-md-6">
			<div class="tabber-top alert alert-success" role="alert" style="margin-bottom:0px; background-color: #dff0d8;border-color: #d0e9c6;color: #3c763d;">
				<h2>Quản lý điều hành phân công công việc </h2>
				<?php
				$i = 0;
				foreach ($departments as $d) {
				?>
					<button style="float:right; margin-top:-35px" data-id="<?php echo $d->id; ?>" class="btntab btn btn<?php echo $d->id; ?> bstt<?php echo ++$i; ?>">TẠI <?php echo $d->tenphongkhoa; ?></button>
				<?php
				}
				?>
			</div>

			<style>
				ul.receivers {
					max-height: 500px;
					overflow-y: auto;
				}

				.list-group {
					display: -webkit-box;
					display: -ms-flexbox;
					display: flex;
					-webkit-box-orient: vertical;
					-webkit-box-direction: normal;
					-ms-flex-direction: column;
					flex-direction: column;
					padding-left: 0;
					margin-bottom: 0;
				}

				.list-group-item-action {
					width: 100%;
					color: #495057;
					text-align: inherit;
				}

				.list-group-item-action:hover,
				.list-group-item-action:focus {
					color: #495057;
					text-decoration: none;
					background-color: #f8f9fa;
				}

				.list-group-item-action:active {
					color: #212529;
					background-color: #e9ecef;
				}

				.list-group-item {
					position: relative;
					display: block;
					padding: 0px;
					margin-bottom: -1px;
					background-color: #fff;
					border: 1px solid rgba(0, 0, 0, 0.125);
				}

				.list-group-item:first-child {
					border-top-left-radius: 0.25rem;
					border-top-right-radius: 0.25rem;
				}

				.list-group-item:last-child {
					margin-bottom: 0;
					border-bottom-right-radius: 0.25rem;
					border-bottom-left-radius: 0.25rem;
				}

				.list-group-item:hover,
				.list-group-item:focus {
					z-index: 1;
					text-decoration: none;
				}

				.list-group-item.disabled,
				.list-group-item:disabled {
					color: #6c757d;
					background-color: #fff;
				}

				.list-group-item.active {
					z-index: 2;
					color: #fff;
					background-color: #007bff;
					border-color: #007bff;
				}

				.list-group-flush .list-group-item {
					border-right: 0;
					border-left: 0;
					border-radius: 0;
				}

				.list-group-flush:first-child .list-group-item:first-child {
					border-top: 0;
				}

				.list-group-flush:last-child .list-group-item:last-child {
					border-bottom: 0;
				}

				.list-group-item-primary {
					color: #004085;
					background-color: #b8daff;
				}

				.list-group-item-primary.list-group-item-action:hover,
				.list-group-item-primary.list-group-item-action:focus {
					color: #004085;
					background-color: #9fcdff;
				}

				.list-group-item-primary.list-group-item-action.active {
					color: #fff;
					background-color: #004085;
					border-color: #004085;
				}

				.list-group-item-secondary {
					color: #383d41;
					background-color: #d6d8db;
				}

				.list-group-item-secondary.list-group-item-action:hover,
				.list-group-item-secondary.list-group-item-action:focus {
					color: #383d41;
					background-color: #c8cbcf;
				}

				.list-group-item-secondary.list-group-item-action.active {
					color: #fff;
					background-color: #383d41;
					border-color: #383d41;
				}

				.list-group-item-success {
					color: #155724;
					background-color: #c3e6cb;
				}

				.list-group-item-success.list-group-item-action:hover,
				.list-group-item-success.list-group-item-action:focus {
					color: #155724;
					background-color: #b1dfbb;
				}

				.list-group-item-success.list-group-item-action.active {
					color: #fff;
					background-color: #155724;
					border-color: #155724;
				}

				.list-group-item-info {
					color: #0c5460;
					background-color: #bee5eb;
				}

				.list-group-item-info.list-group-item-action:hover,
				.list-group-item-info.list-group-item-action:focus {
					color: #0c5460;
					background-color: #abdde5;
				}

				.list-group-item-info.list-group-item-action.active {
					color: #fff;
					background-color: #0c5460;
					border-color: #0c5460;
				}

				.list-group-item-warning {
					color: #856404;
					background-color: #ffeeba;
				}

				.list-group-item-warning.list-group-item-action:hover,
				.list-group-item-warning.list-group-item-action:focus {
					color: #856404;
					background-color: #ffe8a1;
				}

				.list-group-item-warning.list-group-item-action.active {
					color: #fff;
					background-color: #856404;
					border-color: #856404;
				}

				.list-group-item-danger {
					color: #721c24;
					background-color: #f5c6cb;
				}

				.list-group-item-danger.list-group-item-action:hover,
				.list-group-item-danger.list-group-item-action:focus {
					color: #721c24;
					background-color: #f1b0b7;
				}

				.list-group-item-danger.list-group-item-action.active {
					color: #fff;
					background-color: #721c24;
					border-color: #721c24;
				}

				.list-group-item-light {
					color: #818182;
					background-color: #fdfdfe;
				}

				.list-group-item-light.list-group-item-action:hover,
				.list-group-item-light.list-group-item-action:focus {
					color: #818182;
					background-color: #ececf6;
				}

				.list-group-item-light.list-group-item-action.active {
					color: #fff;
					background-color: #818182;
					border-color: #818182;
				}

				.list-group-item-dark {
					color: #1b1e21;
					background-color: #c6c8ca;
				}

				.list-group-item-dark.list-group-item-action:hover,
				.list-group-item-dark.list-group-item-action:focus {
					color: #1b1e21;
					background-color: #b9bbbe;
				}

				.list-group-item-dark.list-group-item-action.active {
					color: #fff;
					background-color: #1b1e21;
					border-color: #1b1e21;
				}

				.close {
					float: right;
					font-size: 1.35rem;
					font-weight: 700;
					line-height: 1;
					color: #000;
					text-shadow: 0 1px 0 #fff;
					opacity: .5;
				}

				.close:hover,
				.close:focus {
					color: #000;
					text-decoration: none;
					opacity: .75;
				}

				.close:not(:disabled):not(.disabled) {
					cursor: pointer;
				}

				.input-group {
					position: relative;
					display: -webkit-box;
					display: -ms-flexbox;
					display: flex;
					-ms-flex-wrap: wrap;
					flex-wrap: wrap;
					-webkit-box-align: stretch;
					-ms-flex-align: stretch;
					align-items: stretch;
					width: 100%;
					margin: 0px !important;
				}

				.input-group>.form-control,
				.input-group>.custom-select,
				.input-group>.custom-file {
					position: relative;
					-webkit-box-flex: 1;
					-ms-flex: 1 1 auto;
					flex: 1 1 auto;
					width: 1%;
					margin-bottom: 0;
				}

				.input-group>.form-control:focus,
				.input-group>.custom-select:focus,
				.input-group>.custom-file:focus {
					z-index: 3;
				}

				.input-group>.form-control+.form-control,
				.input-group>.form-control+.custom-select,
				.input-group>.form-control+.custom-file,
				.input-group>.custom-select+.form-control,
				.input-group>.custom-select+.custom-select,
				.input-group>.custom-select+.custom-file,
				.input-group>.custom-file+.form-control,
				.input-group>.custom-file+.custom-select,
				.input-group>.custom-file+.custom-file {
					margin-left: -1px;
				}

				.input-group>.form-control:not(:last-child),
				.input-group>.custom-select:not(:last-child) {
					border-top-right-radius: 0;
					border-bottom-right-radius: 0;
				}

				.input-group>.form-control:not(:first-child),
				.input-group>.custom-select:not(:first-child) {
					border-top-left-radius: 0;
					border-bottom-left-radius: 0;
				}

				.input-group>.custom-file {
					display: -webkit-box;
					display: -ms-flexbox;
					display: flex;
					-webkit-box-align: center;
					-ms-flex-align: center;
					align-items: center;
				}

				.input-group>.custom-file:not(:last-child) .custom-file-label,
				.input-group>.custom-file:not(:last-child) .custom-file-label::before {
					border-top-right-radius: 0;
					border-bottom-right-radius: 0;
				}

				.input-group>.custom-file:not(:first-child) .custom-file-label,
				.input-group>.custom-file:not(:first-child) .custom-file-label::before {
					border-top-left-radius: 0;
					border-bottom-left-radius: 0;
				}

				.input-group-prepend,
				.input-group-append {
					display: -webkit-box;
					display: -ms-flexbox;
					display: flex;
				}

				.input-group-prepend .btn,
				.input-group-append .btn {
					position: relative;
					z-index: 2;
				}

				.input-group-prepend .btn+.btn,
				.input-group-prepend .btn+.input-group-text,
				.input-group-prepend .input-group-text+.input-group-text,
				.input-group-prepend .input-group-text+.btn,
				.input-group-append .btn+.btn,
				.input-group-append .btn+.input-group-text,
				.input-group-append .input-group-text+.input-group-text,
				.input-group-append .input-group-text+.btn {
					margin-left: -1px;
				}

				.input-group-prepend {
					margin-right: -1px;
				}

				.input-group-append {
					margin-left: -1px;
				}

				.input-group-text {
					display: -webkit-box;
					display: -ms-flexbox;
					display: flex;
					-webkit-box-align: center;
					-ms-flex-align: center;
					align-items: center;
					padding: 0.375rem 0.75rem;
					margin-bottom: 0;
					font-size: 0.9rem;
					font-weight: 400;
					line-height: 1.6;
					color: #495057;
					text-align: center;
					white-space: nowrap;
					background-color: #e9ecef;
					border: 1px solid #ced4da;
					border-radius: 0.25rem;
				}

				.input-group-text input[type="radio"],
				.input-group-text input[type="checkbox"] {
					margin-top: 0;
				}

				.input-group>.input-group-prepend>.btn,
				.input-group>.input-group-prepend>.input-group-text,
				.input-group>.input-group-append:not(:last-child)>.btn,
				.input-group>.input-group-append:not(:last-child)>.input-group-text,
				.input-group>.input-group-append:last-child>.btn:not(:last-child):not(.dropdown-toggle),
				.input-group>.input-group-append:last-child>.input-group-text:not(:last-child) {
					border-top-right-radius: 0;
					border-bottom-right-radius: 0;
				}

				.input-group>.input-group-append>.btn,
				.input-group>.input-group-append>.input-group-text,
				.input-group>.input-group-prepend:not(:first-child)>.btn,
				.input-group>.input-group-prepend:not(:first-child)>.input-group-text,
				.input-group>.input-group-prepend:first-child>.btn:not(:first-child),
				.input-group>.input-group-prepend:first-child>.input-group-text:not(:first-child) {
					border-top-left-radius: 0;
					border-bottom-left-radius: 0;
				}
			</style>

			<script>
				$(document).ready(function() {

					$(".hienthi").click();
					$(".stt1").show();
					$(".bstt1").addClass("btn-success");
					$(".btntab").click(function() {
						$(".tabber-top .btn-success").removeClass("btn-success");
						$(this).addClass("btn-success");
						id = $(this).data("id");


						$(".divhienthi").hide();
						$(".div" + id).show();


					});
					$(".checkall").click(function() {
						id_phong = $(this).data("id");

						var status = this.checked; // "select all" checked status
						$('.check' + id_phong).each(function() { //iterate all listed checkbox items
							this.checked = status; //change ".checkbox" checked status
						});

					});
					$(".btnChuyentiep").click(function() {

						if ($(".chuyentiepcongvan").css("display") == "none") {
							$(".chuyentiepcongvan").show();
						} else {
							$(".theodoicongviec").hide();
							$(".themcongviec").hide();
						}
					});
					$(".btnThemCV").click(function() {

						if ($(".themcongviec").css("display") == "none") {
							$(".themcongviec").show();
							$(".chuyentiepcongvan").hide();
							$(".theodoicongviec").hide();
						} else {

							$(".themcongviec").hide();
							$(".chuyentiepcongvan").show();
							$(".theodoicongviec").hide();
						}
					});
					$(".btnTheodoiCV").click(function() {
						if ($(".theodoicongviec").css("display") == "none") {
							$(".theodoicongviec").show();
							$(".chuyentiepcongvan").hide();
							$(".themcongviec").hide();
						} else {
							$(".theodoicongviec").hide();
							$(".chuyentiepcongvan").show();
							$(".themcongviec").hide();
						}
					});

				});
			</script>
			<hr>
			<?php
			$i = 0;
			foreach ($departments as $d) {

				// NEU LA QUAN LY
				$quanly = DB::select("SELECT * FROM table_donvi_phongban WHERE phutrach_id LIKE concat('%,', ?, '%')", [$ttGv->id]);

			?>
				<div class="row">

					<?php
					// NẾU LÀ QUẢN TRỊ VIÊN email hanhchinh@vku.udn.vn 
					if ($email == "hanhchinh@vku.udn.vn") {
					?>
						<div class="div<?php echo $d->id; ?> stt<?php echo ++$i; ?> divhienthi" style="display:none">
							@if ($receivedPeople && count($receivedPeople) > 0)
							<h3>Đã nhận</h3>
							<ul class="list-group list-group-flush">

								@foreach ($receivedPeople as $r)
								<li class="list-group-item">
									<?php

									?>
									{!! "đã gửi tới <b>" . $r->hodem . " " . $r->ten . "</b> vào " . $r->created_at !!}
								</li>
								@endforeach

							</ul>
							<hr>
							@endif


							<h3>Gửi tới</h3>

							<input class="form-control" placeholder="Tìm kiếm..." v-model="receiverSearch">
							<hr>
							<form action="/congvan/api/docs/{{ $detail->id }}/send" method="POST">
								@csrf
								<div class="form-group">
									<label for="">Người nhận</label>
									<receivers v-bind:receiversearch="receiverSearch"></receivers>
								</div>
								<div class="form-group">
									<input type="submit" value="Gửi" class="btn btn-danger form-control need-preload">
								</div>
							</form>
						</div>
					<?php
					}
					?>
					<div class="div<?php echo $d->id; ?> stt<?php echo ++$i; ?> divhienthi" style="display:none">
						<?php



						//if (count($quanly) > 0){
						//if (count($quanly) > 0 && $quanly[0]->id == $d->id){
						if (true) {
						?>
							<div>
								<center>
									<button type="button" name="button" class="btnChuyentiep btn-lg btn btn-success">1. Chuyển tiếp công văn</button>
									<button type="button" name="button" class="btnThemCV btn-lg btn btn-primary">2. Giao công việc</button>
									<button type="button" name="button" class="btnTheodoiCV btn-lg btn btn-warning">3. Theo dõi, báo cáo công việc</button>
								</center>




								<hr>
							</div>



							<hr />
							<div class="chuyentiepcongvan">
								<?php

								//if (count($quanly) > 0 && $quanly[0]->id == $d->id){
								if (true) {
								?>
									<div class="alert alert-info" role="alert">
										<b>1. Chuyển tiếp công văn</b>
									</div>

									<form action="/congvan/api/docs/{{ $detail->id }}/forward" method="POST">
										@csrf
										<ul class="list-group list-group-flush" style="height:450px; overflow: auto">

											<li class="list-group-item">
												<div class="input-group">
													<div class="input-group-prepend">
														<div class="input-group-text"><input data-id="<?php echo $d->id; ?>" class="checkall check<?php echo $d->id; ?>" type="checkbox"></div>
													</div>
													<div class="form-control">

														<?php

														$nguoitrongdonvi = DB::select("SELECT id, hodem, ten, email FROM table_giangvien WHERE 	phongban_id = ? OR doanthe_id LIKE concat('%,', ?, ',%')", [$d->id, $d->id]);
														?>
														Chọn tất cả ( <?php echo  count($nguoitrongdonvi); ?> )
													</div>
												</div>
											</li>
											<?php

											?>

											<?php

											foreach ($nguoitrongdonvi as $n) {
												//NEU ĐÃ CHUYỂN RỒI THÌ KHÔNG CHUYỂN NỮA



											?>
												<li class="list-group-item">

													<?php
													$checkguichua = DB::select("SELECT * FROM table_congvan_docpermission WHERE id_cong_van_den = ? AND id_user = ? ", [$id, $n->id]);
													$back = "";
													if (count($checkguichua) == 0) {
													?>
														<div class="input-group">
															<div class="input-group-prepend">
																<div class="input-group-text">
																	<input class="check<?php echo $d->id; ?>" type="checkbox" name="receivers[]" value="<?php echo $n->email; ?>">
																</div>
															</div>
														<?php } else {
														$back = " style='background: #e9ecef' ";
														?>
															<div class="input-group">
																<div class="input-group-prepend">
																	<div class="input-group-text">
																		Đã gửi
																	</div>
																</div>
															<?php } ?>


															<div <?php echo $back; ?> class="form-control"><b><?php echo $n->hodem; ?> <?php echo $n->ten; ?> </b></div>
															</div>
												</li>
											<?php
											}

											?>
										</ul>
										<div class="form-group">
											<br>
											<input onclick="return confirm('Bạn có chắc chắn sẽ chuyển tiếp văn bản này không?');" class="btn btn-danger form-control need-preload" type="submit" value="Gửi">
										</div>
									</form>
								<?php
								}
								?>

							</div>
							<hr />
							<?php
							//GIAO CONG VIEC XEM TIEN DO
							//if (count($quanly) > 0 && $quanly[0]->id == $d->id){
							if (true) {
							?>
								<div class="themcongviec" style="">
									<div class="alert alert-info" role="alert">
										<b>2. Giao công việc</b>
									</div>


									<br>
									<form action="{{ action('TCHC\TasksController@store') }}" method="POST">
										@csrf
										<input type="hidden" name="id_department" value="<?php echo $d->id; ?>">
										<input type="hidden" name="id_cong_van_den" value="<?php echo $id; ?>">
										<div class="form-group">
											<label for="content">Nội dung</label>
											<input type="text" name="content" id="content" value="" class="form-control">
										</div>
										<div class="row">
											<div class="form-group col-md-6">
												<label for="deadline">Thời hạn</label>
												<input type="date" name="deadline" id="deadline" value="{{ date('Y-m-d') }}" class="form-control">
											</div>
											<div class="form-group col-md-6">
												<label for="id_user_to">Người thực hiện</label>

												<?php

												?>
												<select class="form-control" name="id_user_to" id="id_user_to">
													<?php
													foreach ($nguoitrongdonvi as $n) {
													?>
														<option value="<?php echo $n->id; ?>"><?php echo $n->hodem . " " . $n->ten; ?></option>
													<?php
													}
													?>
												</select>
											</div>
										</div>

										<div class="form-group">
											<input type="submit" value="Lưu lại" class="btn btn-danger">
										</div>
									</form>
								</div>

							<?php
							}
							//GIAO CONG VIEC XEM TIEN DO
							//if (count($quanly) > 0 && $quanly[0]->id == $d->id){
							if (true) {
							?>
								<div class="theodoicongviec" style="">
									<div class="alert alert-info" role="alert">
										<b>3. Theo dõi báo cáo công việc</b>
									</div>
									<table class="table table-striped">
										<tr>
											<th scope="col">Người thực hiện</th>
											<th scope="col">Nội dung</th>
											<th scope="col">Thời hạn</th>
											<th scope="col">Trạng thái</th>
										</tr>
										<?php
										$select = DB::select("SELECT a.id AS aid, a.*, b.* FROM table_congvan_smalltasks AS a, table_giangvien AS b WHERE a.id_user_to = b.id AND a.id_cong_van_den = ? AND a.id_department = ?", [$id, $d->id]);
										foreach ($select as $s) {
										?>
											<tr>

												<td><?php echo $s->hodem . " " . $s->ten; ?> </td>
												<td><?php echo $s->content; ?></td>
												<td><?php echo $s->deadline; ?></td>
												<td>
													<?php

													// NEU LA MINH
													if ($ttGv->id == $s->id_user_to) {
													?>
														<span>
															<?php if ($s->status == 0) { ?>

																<a target="_blank" href="/congvan/tasks/<?php echo $s->aid; ?>/edit" class="btn btn-success"> Báo cáo </a>
															<?php } else { ?>
																<span style="color: green">Hoàn thành</span>
																<br />

																<?php
																$mota = DB::select("SELECT * FROM table_congvan_report WHERE id_task = ?", [$s->aid]);
																if (count($mota) > 0) {
																?>
																	- <b>Mô tả:</b> <?php echo $mota[0]->summary; ?><br />
																	<?php



																	$minhchung = DB::select("SELECT * FROM table_congvan_reportfiles WHERE id_report = ?", [$mota[0]->id]);


																	if ($minhchung != null) {
																		foreach ($minhchung as $m) {
																			if (strpos($m->filename, 'jpg') !== false || strpos($m->filename, 'png') !== false) {
?>
																				@if(\Illuminate\Support\Str::startsWith($m->filename, ['http://', 'https://']))
																					- <b>Minh chứng:</b> <a target="_blank" href="{{ $m->filename }}"><img src="{{ $m->filename }}" height='80' /></a><br />
																				@else
																					- <b>Minh chứng:</b> <a target="_blank" href="/uploads/{{ $m->filename }}"><img src="/uploads/{{ $m->filename }}" height='80' /></a><br />
																				@endif
<?php
																			} else {
?>
																				@if(\Illuminate\Support\Str::startsWith($m->filename, ['http://', 'https://']))
																					- <b>Minh chứng:</b> <a target="_blank" href="{{ $m->filename }}">Báo cáo</a><br />
																				@else
																					- <b>Minh chứng:</b> <a target="_blank" href="/uploads/{{ $m->filename }}">Báo cáo</a><br />
																				@endif
<?php
																			}
																			?>

																<?php
																		}
																	}
																}
																?>

															<?php } ?>
														</span>
													<?php
													} else {
													?>

														<span>
															<?php
															if ($s->status == 0) {
															?>
																<span style="color: blue">Đang xử lý</span>
															<?php
															} else {
															?>
																<span style="color: green">Hoàn thành</span>
															<?php } ?>
														</span>
													<?php }
													?>
												</td>
											</tr>
										<?php
										}
										?>
									</table>
								<?php } ?>
								</div>
					</div>

					{{-- <div class="d-flex">
          <button v-for="d in departments" class="btn btn-danger"> @{{ d.detail.name }} </button>
				</div> --}}




		</div>
<?php
						}
					}
?>

	</div>
</div>
</div>
@endsection