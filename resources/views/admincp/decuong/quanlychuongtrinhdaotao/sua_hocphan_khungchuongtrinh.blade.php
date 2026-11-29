@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
<link href="/public/css/chuongtrinhdaotao.css" rel="stylesheet">
<style>
.shp-gradient { background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%); color: #fff; padding: 22px 28px; border-radius: 12px 12px 0 0; }
.shp-gradient h4 { font-size: 18px; font-weight: 700; margin: 0; }
.shp-gradient .subtitle { font-size: 13px; opacity: .85; margin-top: 4px; }
.shp-card { border-radius: 12px; box-shadow: 0 4px 24px rgba(0,0,0,.08); overflow: hidden; border: none; }
.shp-section-title { color: #1e3a5f; font-weight: 700; font-size: 14px; border-left: 3px solid #2563eb; padding-left: 10px; margin-bottom: 16px; }
</style>
<div class="container-fluid mt-4 mb-4">
	<div class="row justify-content-center">
		<div class="col-lg-10">
			<div class="card shp-card">
				<div class="shp-gradient">
					<h4><i class="fa fa-edit mr-2"></i>{{$all_kct->tenhocphan}}</h4>
					<div class="subtitle">Sửa học phần trong khung chương trình</div>
				</div>
				<div class="card-body bg-light">
					<form action="{{URL::to('admincp/quan-ly/sua-hoc-phan-khung-chuong-trinh')}}" method="post" class="needs-validation" novalidate>
						{{ csrf_field() }}

						<div class="row mb-4">
							<!-- Basic Information -->
							<div class="col-md-6">
								<div class="card h-100 border-0 shadow-sm">
									<div class="card-header bg-white border-bottom-0 pb-0">
										<div class="shp-section-title">I. Thông tin cơ bản</div>
									</div>
									<div class="card-body">
										<div class="form-group">
											<label class="font-weight-bold text-secondary">Tên học phần</label>
											<div class="tlhp position-relative">
												<input type="text" class="form-control input-ajax-hocphan" name="ten_hoc_phan" disabled value="{{$all_kct->tenhocphan}}" id="ip-ten-hoc-phan" placeholder="Nhập tên học phần" required>
												<input type="hidden" name="id_ten_hoc_phan" value="{{$all_kct->id_hocphan}}" id="id-ten-hoc-phan">
												<div id="tenhocphanaj" class="list-danh-sach w-100" style="position: absolute; z-index: 1000; display: none;"></div>
											</div>
										</div>

										<div class="form-group border-top pt-3 mt-3">
											<label class="font-weight-bold text-secondary">Chọn CTĐT</label>
											<select class="form-control custom-select" name="khungchuongtrinh" id="select_khoa" required>
												<option value="" disabled>-- Chọn khung chương trình --</option>
												@foreach($all_khungchuongtrinh as $value_khungchuongtrinh)
												<option value="{{$value_khungchuongtrinh->id}}" <?php if ($value_khungchuongtrinh->id == $all_kct->id_khung) {
																									echo "selected";
																								} else {
																									echo "disabled";
																								} ?>>{{$value_khungchuongtrinh->tenkhungchuongtrinh}}</option>
												@endforeach
											</select>
										</div>

										<div class="row">
											<div class="col-md-6">
												<div class="form-group border-top pt-3">
													<label class="font-weight-bold text-secondary">Học kỳ</label>
													<input type="number" name="hocky" value="{{$all_kct->hocky}}" id="ip-so-tiet-lt" placeholder="Nhập Học kỳ" required class="form-control">
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group border-top pt-3">
													<label class="font-weight-bold text-secondary">Tự chọn</label>
													<select name="tuchon" id="select_hp_tuchon" class="form-control custom-select" required>
														<option value="1" <?php if ($all_kct->tuchon == 1) {
																				echo "selected";
																			} ?>>Có</option>
														<option value="0" <?php if ($all_kct->tuchon == 0) {
																				echo "selected";
																			} ?>>Không</option>
													</select>
												</div>
											</div>
										</div>

										<div class="form-group border-top pt-3 mt-1">
											<label class="font-weight-bold text-secondary">Khối lượng kiến thức</label>
											<select name="khoiluongkienthuc" class="form-control" id="select_khoiluongkienthuc" required>
												<option value="" disabled>-- Chọn KLKT --</option>
												@foreach($all_khoiluongkienthuc as $value_all_khoiluongkienthuc)
												@if(isset($value_all_khoiluongkienthuc->hasChild))
												<option disabled class="font-weight-bold text-dark">{{$value_all_khoiluongkienthuc->tenkhoiluongkienthuc}}</option>
												@elseif($value_all_khoiluongkienthuc->level == 0)
												<option value="{{$value_all_khoiluongkienthuc->id}}" <?php if ($value_all_khoiluongkienthuc->id == $all_kct->khoikienthuc) {
																											echo "selected";
																										} ?>>&nbsp;&nbsp;&nbsp;{{$value_all_khoiluongkienthuc->tenkhoiluongkienthuc}}</option>
												@elseif($value_all_khoiluongkienthuc->level == 1)
												<option value="{{$value_all_khoiluongkienthuc->id}}" <?php if ($value_all_khoiluongkienthuc->id == $all_kct->khoikienthuc) {
																											echo "selected";
																										} ?>>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;|____{{$value_all_khoiluongkienthuc->tenkhoiluongkienthuc}}</option>
												@endif
												@endforeach
											</select>
										</div>

									</div>
								</div>
							</div>

							<!-- Relationships -->
							<div class="col-md-6 mt-4 mt-md-0">
								<div class="card h-100 border-0 shadow-sm">
									<div class="card-header bg-white border-bottom-0 pb-0">
										<div class="shp-section-title">II. Mối quan hệ học phần</div>
									</div>
									<div class="card-body" style="max-height: 600px; overflow-y: auto;">

										<!-- HP Thay the -->
										<div class="relationship-group mb-4 pb-3 border-bottom">
											<label class="font-weight-bold text-secondary mb-2 d-block">Học phần thay thế</label>
											<div class="gvdc position-relative mb-2">
												<input type="text" class="form-control form-control-sm input-ajax-hocphan" id="hoc-phan-thay-the" placeholder="Tìm và thêm học phần thay thế...">
												<div id="hocphanthaythe" class="list-danh-sach w-100" style="position: absolute; z-index: 1000; display: none;"></div>
											</div>
											<ul id="list-hptt" class="list-group list-group-flush small">
												@foreach($list_hptt as $value_list_hptt)
												<li class="list-group-item d-flex justify-content-between align-items-center px-1 py-1 border-0">
													<span><i class="fa fa-bookmark text-muted mr-2"></i>{{$value_list_hptt->mahocphan}} - {{$value_list_hptt->tenhocphan}}</span>
													<span class="delete-hp badge badge-danger badge-pill text-white btn-sm" style="cursor: pointer;"><i class="fa fa-times"></i></span>
													<input type="hidden" name="list_id_hptt[]" value="{{$value_list_hptt->id}}">
												</li>
												@endforeach
											</ul>
										</div>

										<!-- HP Tien quyet -->
										<div class="relationship-group mb-4 pb-3 border-bottom">
											<label class="font-weight-bold text-secondary mb-2 d-block">Học phần tiên quyết</label>
											<div class="gvdc position-relative mb-2">
												<input type="text" class="form-control form-control-sm input-ajax-hocphan" id="hoc-phan-tien-quyet" placeholder="Tìm và thêm học phần tiên quyết...">
												<div id="hocphantienquyet" class="list-danh-sach w-100" style="position: absolute; z-index: 1000; display: none;"></div>
											</div>
											<ul id="list-hptq" class="list-group list-group-flush small">
												@foreach($list_hptq as $value_list_hptq)
												<li class="list-group-item d-flex justify-content-between align-items-center px-1 py-1 border-0">
													<span><i class="fa fa-bookmark text-muted mr-2"></i>{{$value_list_hptq->mahocphan}} - {{$value_list_hptq->tenhocphan}}</span>
													<span class="delete-hp badge badge-danger badge-pill text-white btn-sm" style="cursor: pointer;"><i class="fa fa-times"></i></span>
													<input type="hidden" name="list_id_hptq[]" value="{{$value_list_hptq->id}}">
												</li>
												@endforeach
											</ul>
										</div>

										<!-- HP Hoc truoc -->
										<div class="relationship-group mb-4 pb-3 border-bottom">
											<label class="font-weight-bold text-secondary mb-2 d-block">Học phần học trước</label>
											<div class="gvdc position-relative mb-2">
												<input type="text" class="form-control form-control-sm input-ajax-hocphan" id="hoc-phan-hoc-truoc" placeholder="Tìm và thêm học phần học trước...">
												<div id="hocphanhoctruoc" class="list-danh-sach w-100" style="position: absolute; z-index: 1000; display: none;"></div>
											</div>
											<ul id="list-hpht" class="list-group list-group-flush small">
												@foreach($list_hpht as $value_list_hpht)
												<li class="list-group-item d-flex justify-content-between align-items-center px-1 py-1 border-0">
													<span><i class="fa fa-bookmark text-muted mr-2"></i>{{$value_list_hpht->mahocphan}} - {{$value_list_hpht->tenhocphan}}</span>
													<span class="delete-hp badge badge-danger badge-pill text-white btn-sm" style="cursor: pointer;"><i class="fa fa-times"></i></span>
													<input type="hidden" name="list_id_hpht[]" value="{{$value_list_hpht->id}}">
												</li>
												@endforeach
											</ul>
										</div>

										<!-- HP Tuong duong -->
										<div class="relationship-group mb-4 pb-3 border-bottom">
											<label class="font-weight-bold text-secondary mb-2 d-block">Học phần tương đương</label>
											<div class="gvdc position-relative mb-2">
												<input type="text" class="form-control form-control-sm input-ajax-hocphan" id="hoc-phan-tuong-duong" placeholder="Tìm và thêm học phần tương đương...">
												<div id="hocphantuongduong" class="list-danh-sach w-100" style="position: absolute; z-index: 1000; display: none;"></div>
											</div>
											<ul id="list-hptd" class="list-group list-group-flush small">
												@foreach($list_hptd as $value_list_hptd)
												<li class="list-group-item d-flex justify-content-between align-items-center px-1 py-1 border-0">
													<span><i class="fa fa-bookmark text-muted mr-2"></i>{{$value_list_hptd->mahocphan}} - {{$value_list_hptd->tenhocphan}}</span>
													<span class="delete-hp badge badge-danger badge-pill text-white btn-sm" style="cursor: pointer;"><i class="fa fa-times"></i></span>
													<input type="hidden" name="list_id_hptd[]" value="{{$value_list_hptd->id}}">
												</li>
												@endforeach
											</ul>
										</div>

										<!-- HP Song hanh -->
										<div class="relationship-group mb-4 pb-3 border-bottom">
											<label class="font-weight-bold text-secondary mb-2 d-block">Học phần song hành</label>
											<div class="gvdc position-relative mb-2">
												<input type="text" class="form-control form-control-sm input-ajax-hocphan" id="hoc-phan-song-hanh" placeholder="Tìm và thêm học phần song hành...">
												<div id="hocphansonghanh" class="list-danh-sach w-100" style="position: absolute; z-index: 1000; display: none;"></div>
											</div>
											<ul id="list-hpsh" class="list-group list-group-flush small">
												@foreach($list_hpsh as $value_list_hpsh)
												<li class="list-group-item d-flex justify-content-between align-items-center px-1 py-1 border-0">
													<span><i class="fa fa-bookmark text-muted mr-2"></i>{{$value_list_hpsh->mahocphan}} - {{$value_list_hpsh->tenhocphan}}</span>
													<span class="delete-hp badge badge-danger badge-pill text-white btn-sm" style="cursor: pointer;"><i class="fa fa-times"></i></span>
													<input type="hidden" name="list_id_hpsh[]" value="{{$value_list_hpsh->id}}">
												</li>
												@endforeach
											</ul>
										</div>

										<!-- HP Hoc ghep -->
										<div class="relationship-group mb-2">
											<label class="font-weight-bold text-secondary mb-2 d-block">Học phần học ghép</label>
											<div class="gvdc position-relative mb-2">
												<input type="text" class="form-control form-control-sm input-ajax-hocphan" id="hoc-phan-hoc-ghep" placeholder="Tìm và thêm học phần học ghép...">
												<div id="hocphanhocghep" class="list-danh-sach w-100" style="position: absolute; z-index: 1000; display: none;"></div>
											</div>
											<ul id="list-hphg" class="list-group list-group-flush small">
												@foreach($list_hphg as $value_list_hphg)
												<li class="list-group-item d-flex justify-content-between align-items-center px-1 py-1 border-0">
													<span><i class="fa fa-bookmark text-muted mr-2"></i>{{$value_list_hphg->mahocphan}} - {{$value_list_hphg->tenhocphan}}</span>
													<span class="delete-hp badge badge-danger badge-pill text-white btn-sm" style="cursor: pointer;"><i class="fa fa-times"></i></span>
													<input type="hidden" name="list_id_hphg[]" value="{{$value_list_hphg->id}}">
												</li>
												@endforeach
											</ul>
										</div>
									</div>
								</div>
							</div>
						</div>

						<div class="row pt-3 border-top pb-2">
							<div class="col-md-12 text-center text-md-right">
								<a href="javascript:history.back()" class="btn btn-outline-secondary mr-2 px-4 shadow-sm"><i class="fa fa-arrow-left mr-1"></i> Quay lại</a>
								<button type="submit" class="btn btn-primary px-4 shadow-sm" id="sua-hp-kct"><i class="fa fa-save mr-1"></i> Lưu thay đổi</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Custom CSS to handle ajax lists -->
<style>
	.list-danh-sach {
		background: #fff;
		border: 1px solid #ddd;
		box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
		max-height: 200px;
		overflow-y: auto;
		border-radius: 4px;
	}

	.list-danh-sach ul {
		list-style: none;
		padding: 0;
		margin: 0;
	}

	.list-danh-sach ul li {
		padding: 8px 12px;
		cursor: pointer;
		border-bottom: 1px solid #eee;
	}

	.list-danh-sach ul li:last-child {
		border-bottom: none;
	}

	.list-danh-sach ul li:hover {
		background: #f8f9fa;
		color: #007bff;
	}
</style>

<script type="text/javascript">
	$(document).ready(function() {

		$('#ip-ten-hoc-phan').keyup(function() {
			var query = $(this).val();

			if (query != '') {

				var _token = $('input[name="_token"]').val();
				$.ajax({
					url: "{{URL::to('admincp/quan-ly/dc-ten-hoc-phan')}}",
					type: 'GET',
					data: {
						query: query,
						_token: _token
					},

				}).done(function(data) {
					if (data != null) {
						$('#tenhocphanaj').fadeIn();
						$('#tenhocphanaj').html(data);
					}
				});

			} else {
				$('#tenhocphanaj').fadeOut();
			}

		});

		$('#tenhocphanaj').on('click', 'ul li', function() {
			$('#ip-ten-hoc-phan').val($(this).text());
			$('#tenhocphanaj').fadeOut();
			var idtenhocphan = this.dataset.value;
			document.getElementById("id-ten-hoc-phan").value = idtenhocphan;
		});

		$('#hoc-phan-thay-the').keyup(function() {
			var query = $(this).val();

			if (query != '') {
				var _token = $('input[name="_token"]').val();
				$.ajax({
					url: "{{URL::to('admincp/quan-ly/get-hoc-phan-kcthp')}}",
					method: 'POST',
					data: {
						query: query,
						_token: _token
					},
					success: function(data) {
						if (data != null) {
							$('#hocphanthaythe').fadeIn();
							$('#hocphanthaythe').html(data);
							//alert(data);
						}
					}
				});
			} else {
				$('#hocphanthaythe').fadeOut();
			}

		});


		$('#hocphanthaythe').on('click', ' ul li', function() {
			$('#hoc-phan-thay-the').val("");
			$('#hocphanthaythe').fadeOut();

			var id_hp = this.dataset.value;

			var p = document.createElement("li");

			var p1 = document.createElement("span");
			var node = document.createTextNode($(this).text());
			p1.appendChild(node);

			p2 = document.createElement("input");
			p2.setAttribute("type", "hidden");
			p2.setAttribute("name", "list_id_hptt[]");
			p2.setAttribute("value", id_hp);
			//p2.setAttribute("class", "list-gvdc-id");

			var p3 = document.createElement("span");
			p3.className = "delete-hp badge badge-danger badge-pill text-white btn-sm";
			p3.style.cursor = "pointer";
			p3.innerHTML = '<i class="fa fa-times"></i>';

			p.appendChild(p1);
			p.appendChild(p3);
			p.appendChild(p2);

			var div = document.getElementById("list-hptt");
			div.appendChild(p);

		});

		$('#hoc-phan-tien-quyet').keyup(function() {
			var query = $(this).val();

			if (query != '') {
				var _token = $('input[name="_token"]').val();
				$.ajax({
					url: "{{URL::to('admincp/quan-ly/get-hoc-phan-kcthp')}}",
					method: 'POST',
					data: {
						query: query,
						_token: _token
					},
					success: function(data) {
						if (data != null) {
							$('#hocphantienquyet').fadeIn();
							$('#hocphantienquyet').html(data);
							//alert(data);
						}
					}
				});
			} else {
				$('#hocphantienquyet').fadeOut();
			}

		});


		$('#hocphantienquyet').on('click', 'ul li', function() {
			$('#hoc-phan-tien-quyet').val("");
			$('#hocphantienquyet').fadeOut();

			var id_hp = this.dataset.value;

			var p = document.createElement("li");

			var p1 = document.createElement("span");
			var node = document.createTextNode($(this).text());
			p1.appendChild(node);

			p2 = document.createElement("input");
			p2.setAttribute("type", "hidden");
			p2.setAttribute("name", "list_id_hptq[]");
			p2.setAttribute("value", id_hp);
			//p2.setAttribute("class", "list-gvdc-id");

			var p3 = document.createElement("span");
			p3.className = "delete-hp badge badge-danger badge-pill text-white btn-sm";
			p3.style.cursor = "pointer";
			p3.innerHTML = '<i class="fa fa-times"></i>';

			p.appendChild(p1);
			p.appendChild(p3);
			p.appendChild(p2);

			var div = document.getElementById("list-hptq");
			div.appendChild(p);

		});

		$('#hoc-phan-hoc-truoc').keyup(function() {
			var query = $(this).val();

			if (query != '') {
				var _token = $('input[name="_token"]').val();
				$.ajax({
					url: "{{URL::to('admincp/quan-ly/get-hoc-phan-kcthp')}}",
					method: 'POST',
					data: {
						query: query,
						_token: _token
					},
					success: function(data) {
						if (data != null) {
							$('#hocphanhoctruoc').fadeIn();
							$('#hocphanhoctruoc').html(data);
							//alert(data);
						}
					}
				});
			} else {
				$('#hocphanhoctruoc').fadeOut();
			}

		});


		$('#hocphanhoctruoc').on('click', 'ul li', function() {
			$('#hoc-phan-hoc-truoc').val("");
			$('#hocphanhoctruoc').fadeOut();

			var id_hp = this.dataset.value;

			var p = document.createElement("li");

			var p1 = document.createElement("span");
			var node = document.createTextNode($(this).text());
			p1.appendChild(node);

			p2 = document.createElement("input");
			p2.setAttribute("type", "hidden");
			p2.setAttribute("name", "list_id_hpht[]");
			p2.setAttribute("value", id_hp);
			//p2.setAttribute("class", "list-gvdc-id");

			var p3 = document.createElement("span");
			p3.className = "delete-hp badge badge-danger badge-pill text-white btn-sm";
			p3.style.cursor = "pointer";
			p3.innerHTML = '<i class="fa fa-times"></i>';

			p.appendChild(p1);
			p.appendChild(p3);
			p.appendChild(p2);

			var div = document.getElementById("list-hpht");
			div.appendChild(p);

		});

		$('#hoc-phan-tuong-duong').keyup(function() {
			var query = $(this).val();

			if (query != '') {
				var _token = $('input[name="_token"]').val();
				$.ajax({
					url: "{{URL::to('admincp/quan-ly/get-hoc-phan-kcthp')}}",
					method: 'POST',
					data: {
						query: query,
						_token: _token
					},
					success: function(data) {
						if (data != null) {
							$('#hocphantuongduong').fadeIn();
							$('#hocphantuongduong').html(data);
							//alert(data);
						}
					}
				});
			} else {
				$('#hocphantuongduong').fadeOut();
			}

		});


		$('#hocphantuongduong').on('click', 'ul li', function() {
			$('#hoc-phan-tuong-duong').val("");
			$('#hocphantuongduong').fadeOut();

			var id_hp = this.dataset.value;

			var p = document.createElement("li");

			var p1 = document.createElement("span");
			var node = document.createTextNode($(this).text());
			p1.appendChild(node);

			p2 = document.createElement("input");
			p2.setAttribute("type", "hidden");
			p2.setAttribute("name", "list_id_hptd[]");
			p2.setAttribute("value", id_hp);
			//p2.setAttribute("class", "list-gvdc-id");

			var p3 = document.createElement("span");
			p3.className = "delete-hp badge badge-danger badge-pill text-white btn-sm";
			p3.style.cursor = "pointer";
			p3.innerHTML = '<i class="fa fa-times"></i>';

			p.appendChild(p1);
			p.appendChild(p3);
			p.appendChild(p2);

			var div = document.getElementById("list-hptd");
			div.appendChild(p);

		});

		$('#hoc-phan-song-hanh').keyup(function() {
			var query = $(this).val();

			if (query != '') {
				var _token = $('input[name="_token"]').val();
				$.ajax({
					url: "{{URL::to('admincp/quan-ly/get-hoc-phan-kcthp')}}",
					method: 'POST',
					data: {
						query: query,
						_token: _token
					},
					success: function(data) {
						if (data != null) {
							$('#hocphansonghanh').fadeIn();
							$('#hocphansonghanh').html(data);
							//alert(data);
						}
					}
				});
			} else {
				$('#hocphansonghanh').fadeOut();
			}

		});


		$('#hocphansonghanh').on('click', 'ul li', function() {
			$('#hoc-phan-song-hanh').val("");
			$('#hocphansonghanh').fadeOut();

			var id_hp = this.dataset.value;

			var p = document.createElement("li");

			var p1 = document.createElement("span");
			var node = document.createTextNode($(this).text());
			p1.appendChild(node);

			p2 = document.createElement("input");
			p2.setAttribute("type", "hidden");
			p2.setAttribute("name", "list_id_hpsh[]");
			p2.setAttribute("value", id_hp);
			//p2.setAttribute("class", "list-gvdc-id");

			var p3 = document.createElement("span");
			p3.className = "delete-hp badge badge-danger badge-pill text-white btn-sm";
			p3.style.cursor = "pointer";
			p3.innerHTML = '<i class="fa fa-times"></i>';

			p.appendChild(p1);
			p.appendChild(p3);
			p.appendChild(p2);

			var div = document.getElementById("list-hpsh");
			div.appendChild(p);

		});

		$('#hoc-phan-hoc-ghep').keyup(function() {
			var query = $(this).val();

			if (query != '') {
				var _token = $('input[name="_token"]').val();
				$.ajax({
					url: "{{URL::to('admincp/quan-ly/get-hoc-phan-kcthp')}}",
					method: 'POST',
					data: {
						query: query,
						_token: _token
					},
					success: function(data) {
						if (data != null) {
							$('#hocphanhocghep').fadeIn();
							$('#hocphanhocghep').html(data);
							//alert(data);
						}
					}
				});
			} else {
				$('#hocphanhocghep').fadeOut();
			}

		});


		$('#hocphanhocghep').on('click', 'ul li', function() {
			$('#hoc-phan-hoc-ghep').val("");
			$('#hocphanhocghep').fadeOut();

			var id_hp = this.dataset.value;

			var p = document.createElement("li");

			var p1 = document.createElement("span");
			var node = document.createTextNode($(this).text());
			p1.appendChild(node);

			p2 = document.createElement("input");
			p2.setAttribute("type", "hidden");
			p2.setAttribute("name", "list_id_hphg[]");
			p2.setAttribute("value", id_hp);
			//p2.setAttribute("class", "list-gvdc-id");

			var p3 = document.createElement("span");
			p3.className = "delete-hp badge badge-danger badge-pill text-white btn-sm";
			p3.style.cursor = "pointer";
			p3.innerHTML = '<i class="fa fa-times"></i>';

			p.appendChild(p1);
			p.appendChild(p3);
			p.appendChild(p2);

			var div = document.getElementById("list-hphg");
			div.appendChild(p);

		});


		$('.relationship-group').on('click', '.delete-hp', function() {
			$(this).closest('li').remove();
		});

	});
</script>

@endsection
