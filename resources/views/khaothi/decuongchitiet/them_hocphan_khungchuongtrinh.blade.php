@extends('admincp.ad_master')
@section('content')

<div class="them-hoc-phan-khung-chuong-trinh">
	<div class="container-fluid">
		<div class="row">
			<div class="col-md-12 nopadding title">
				<p>Thêm học phần cho khung chương trình</p>
			</div>
		</div>

		<div class="row">
			<div class="col-md-12 nopadding">
				<form action="{{URL::to('admincp/decuong/them-hoc-phan-khung-chuong-trinh')}}" method="post">
				{{ csrf_field() }}
					<table>
						<tr>
							<td>
								<p>1. Chọn khung chương trình</p>
							</td>
							<td>
								<select size="1" name="khungchuongtrinh" id="select_khoa" required="" style="margin-left:0px;height: inherit;">
									@foreach($all_khungchuongtrinh as $value_khungchuongtrinh)
									<?php
										if ($value_khungchuongtrinh->id == $id) $selected = " selected=selected ";
										else $selected = "";
									?>
									<option <?php echo $selected;?> value="{{$value_khungchuongtrinh->id}}" >{{$value_khungchuongtrinh->tenkhungchuongtrinh}}</option>
									@endforeach
								</select> 
							</td>
						</tr>
						<tr>
							<td>
								<p>2. Học kỳ</p>
							</td>
							<td>
								<input type="number" name="hocky" id="ip-so-tiet-lt" placeholder="Học kỳ" required="" class="ip2row">
							</td>
						</tr>
						<tr>
							<td>
								<p>3. Tên học phần</p>
							</td>
							<td>
								<div class="tlhp">
									<input type="text" class="input-ajax-hocphan" name="ten_hoc_phan" id="ip-ten-hoc-phan" placeholder="Nhập tên học phần" required="">
									<input type="hidden" name="id_ten_hoc_phan" id="id-ten-hoc-phan">
									<div id="tenhocphanaj" class="list-danh-sach">

									</div>
								</div>
							</td>
						</tr>
						
						<tr style="display:none">
							<td  class="c1">4. Học phần thay thế</td>
							<td class="c2-dsgvdc">
								<div class="gvdc">
									<input type="text" class="input-ajax-hocphan" name="" id="hoc-phan-thay-the" class="ip-hocphan-kct" placeholder="Nhập tên Học phần thay thế">
									<div id="hocphanthaythe" class="list-danh-sach">

									</div>
								</div>
							</td>
							<td>
								
							</td>
						</tr>

						<tr style="display:none">
							<td  class="c1">5. Học phần tiên quyết</td>
							<td class="c2-dsgvdc">
								<div class="gvdc">
									<input type="text" class="input-ajax-hocphan" name="" id="hoc-phan-tien-quyet" class="ip-hocphan-kct" placeholder="Nhập tên Học phần tiên quyết">
									<div id="hocphantienquyet" class="list-danh-sach">

									</div>
								</div>
							</td>
							<td>
								<div class="dsgvdc">
									<h4>Danh sách các Học phần tiên quyết: </h4>
									<ul id="list-hptq">
										
									</ul>
								</div>
							</td>
						</tr>

						<tr style="display:none">
							<td  class="c1">6. Học phần học trước</td>
							<td class="c2-dsgvdc">
								<div class="gvdc">
									<input type="text" class="input-ajax-hocphan" name="" id="hoc-phan-hoc-truoc" class="ip-hocphan-kct" placeholder="Nhập tên Học phần học trước">
									<div id="hocphanhoctruoc" class="list-danh-sach">

									</div>
								</div>
							</td>
							<td>
								<div class="dsgvdc">
									<h4>Danh sách các Học phần học trước: </h4>
									<ul id="list-hpht">
										
									</ul>
								</div>
							</td>
						</tr>

						<tr style="display:none">
							<td  class="c1">7. Học phần song hành</td>
							<td class="c2-dsgvdc">
								<div class="gvdc">
									<input type="text" class="input-ajax-hocphan" name="" id="hoc-phan-song-hanh" class="ip-hocphan-kct" placeholder="Nhập tên Học phần song hành">
									<div id="hocphansonghanh" class="list-danh-sach">

									</div>
								</div>
							</td>
							<td>
								<div class="dsgvdc">
									<h4>Danh sách các Học phần song hành: </h4>
									<ul id="list-hpsh">
										
									</ul>
								</div>
							</td>
						</tr>

						<tr>
							<td>
								<p class="">8. Học phần tự chọn</p>
							</td>
							<td>
								<!-- Modern toggle switch -->
								<input type="hidden" name="tuchon" id="tuchon-value" value="0">
								<div style="display:inline-flex;align-items:center;gap:10px;margin:4px 0;">
									<div onclick="toggleTuchon()" id="toggle-tuchon-track"
										style="position:relative;display:inline-block;width:52px;height:28px;background:#ccc;border-radius:14px;transition:background .25s;box-shadow:inset 0 1px 3px rgba(0,0,0,.2);cursor:pointer;">
										<span id="toggle-tuchon-knob" style="position:absolute;top:3px;left:3px;width:22px;height:22px;background:#fff;border-radius:50%;transition:left .25s;box-shadow:0 1px 4px rgba(0,0,0,.3);"></span>
									</div>
									<span id="toggle-tuchon-label" style="font-weight:500;color:#555;font-size:14px;">Không</span>
								</div>
							</td>
						</tr>
						
						<tr>
							<td></td>
							<td>
								<input class="btn btn-success" type="submit" name="" id="" value="Thêm học phần" onclick="return validateForm();">
							</td>
						</tr>

					</table>
				</form>
			</div>
		</div>

	</div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

<script type="text/javascript">
	$.noConflict();

	function toggleTuchon() {
		var val = document.getElementById('tuchon-value').value;
		var track = document.getElementById('toggle-tuchon-track');
		var knob  = document.getElementById('toggle-tuchon-knob');
		var lbl   = document.getElementById('toggle-tuchon-label');
		if (val === '0') {
			document.getElementById('tuchon-value').value = '1';
			track.style.background = '#4CAF50';
			knob.style.left = '27px';
			lbl.textContent = 'Có';
			lbl.style.color = '#2e7d32';
		} else {
			document.getElementById('tuchon-value').value = '0';
			track.style.background = '#ccc';
			knob.style.left = '3px';
			lbl.textContent = 'Không';
			lbl.style.color = '#555';
		}
	}

	function validateForm() {
		var idHocphan = document.getElementById('id-ten-hoc-phan').value;
		if (!idHocphan || idHocphan.trim() === '') {
			alert('Vui lòng nhập và chọn tên học phần từ danh sách gợi ý!');
			document.getElementById('ip-ten-hoc-phan').focus();
			return false;
		}
		return true;
	}

	$(document).ready(function() {

		$('#ip-ten-hoc-phan').keyup(function() {
			var query = $(this).val();

			if (query != '') {
				var _token = $('input[name="_token"]').val();
				$.ajax({
					url: "{{URL::to('admincp/decuong/dc-ten-hoc-phan')}}",
					method: 'get',
					data:{query:query, _token:_token},
					success: function(data) {
						if (data != null) {
							$('#tenhocphanaj').fadeIn();  
       						$('#tenhocphanaj').html(data);
						}   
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
					url: "{{URL::to('admincp/decuong/get-hoc-phan-kcthp')}}",
					method: 'post',
					data:{query:query, _token:_token},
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


		$('#hocphanthaythe').on('click', 'ul li', function() {
			$('#hoc-phan-thay-the').val(""); 
			$('#hocphanthaythe').fadeOut(); 

			var id_hp = this.dataset.value;

			var p = document.createElement("li");

			var p1 = document.createElement("p");
			var node = document.createTextNode($(this).text());
			p1.appendChild(node);

			p2 = document.createElement("input");
			p2.setAttribute("type", "hidden");
			p2.setAttribute("name", "list_id_hptt[]");
			p2.setAttribute("value", id_hp);
			//p2.setAttribute("class", "list-gvdc-id");

			var p3 = document.createElement("p")
			var node1 = document.createTextNode("Xoá");
			p3.appendChild(node1);
			p3.id = "delete-hp";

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
					url: "{{URL::to('admincp/decuong/get-hoc-phan-kcthp')}}",
					method: 'post',
					data:{query:query, _token:_token},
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
			alert("Vo");
			$('#hoc-phan-tien-quyet').val(""); 
			$('#hocphantienquyet').fadeOut(); 

			var id_hp = this.dataset.value;

			var p = document.createElement("li");

			var p1 = document.createElement("p");
			var node = document.createTextNode($(this).text());
			p1.appendChild(node);

			p2 = document.createElement("input");
			p2.setAttribute("type", "hidden");
			p2.setAttribute("name", "list_id_hptq[]");
			p2.setAttribute("value", id_hp);
			//p2.setAttribute("class", "list-gvdc-id");

			var p3 = document.createElement("p")
			var node1 = document.createTextNode("Xoá");
			p3.appendChild(node1);
			p3.id = "delete-hp";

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
					url: "{{URL::to('admincp/decuong/get-hoc-phan-kcthp')}}",
					method: 'post',
					data:{query:query, _token:_token},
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

			var p1 = document.createElement("p");
			var node = document.createTextNode($(this).text());
			p1.appendChild(node);

			p2 = document.createElement("input");
			p2.setAttribute("type", "hidden");
			p2.setAttribute("name", "list_id_hpht[]");
			p2.setAttribute("value", id_hp);
			//p2.setAttribute("class", "list-gvdc-id");

			var p3 = document.createElement("p")
			var node1 = document.createTextNode("Xoá");
			p3.appendChild(node1);
			p3.id = "delete-hp";

			p.appendChild(p1);
			p.appendChild(p3);
			p.appendChild(p2);

			var div = document.getElementById("list-hpht");
			div.appendChild(p);

		});

		$('#hoc-phan-song-hanh').keyup(function() {
			var query = $(this).val();

			if (query != '') {
				var _token = $('input[name="_token"]').val();
				$.ajax({
					url: "{{URL::to('admincp/decuong/get-hoc-phan-kcthp')}}",
					method: 'post',
					data:{query:query, _token:_token},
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

			var p1 = document.createElement("p");
			var node = document.createTextNode($(this).text());
			p1.appendChild(node);

			p2 = document.createElement("input");
			p2.setAttribute("type", "hidden");
			p2.setAttribute("name", "list_id_hpsh[]");
			p2.setAttribute("value", id_hp);
			//p2.setAttribute("class", "list-gvdc-id");

			var p3 = document.createElement("p")
			var node1 = document.createTextNode("Xoá");
			p3.appendChild(node1);
			p3.id = "delete-hp";

			p.appendChild(p1);
			p.appendChild(p3);
			p.appendChild(p2);

			var div = document.getElementById("list-hpsh");
			div.appendChild(p);

		});

		

		$('#delete-hp').on('click', function() {
			$(this).parent('li').remove();
		});

	});
</script>

@endsection