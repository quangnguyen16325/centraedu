@extends('admincp.ad_master')
@section('content')
<!-- page content -->

<div class="col-md-12 col-sm-12 col-xs-12">
	<div class="x_panel">
		<div class="x_title">
			<div class="row" style="display: flex; align-items: center; justify-content: space-between;">
				<div class="col-md-4">
					<h2>Danh sách học phần <small>({{ count($dshp) }} học phần)</small></h2>
				</div>
				<div class="col-md-8" style="display: flex; align-items: center; justify-content: flex-end; gap: 10px;">
					{{-- Search --}}
					<input type="text" id="searchInput" class="form-control" style="width: 200px; display: inline-block;" placeholder="Tìm kiếm..." onkeyup="filterTable()">

					{{-- Khoa filter --}}
					<select id="khoa" onchange="filterByKhoa()" class="form-control" style="width: 220px; display: inline-block;">
						<option value="">Tất cả khoa</option>
						@foreach($danhSachKhoa as $khoaItem)
						<option value="{{ $khoaItem }}" {{ $filterKhoa == $khoaItem ? 'selected' : '' }}>{{ $khoaItem }}</option>
						@endforeach
					</select>

					{{-- Add button --}}
					<a href="{{ route('ad.getThemHocPhan') }}"><button class="btn btn-success" style="margin-bottom: 0;"><i class="fa fa-plus"></i> Thêm học phần</button></a>
				</div>
			</div>
			<div class="clearfix"></div>
		</div>
		<div class="x_content">

			<table id="hocphanTable" class="table table-striped table-bordered table-hover" style="font-size: 13px;">
				<thead>
					<tr style="background: #2a3f54; color: #fff;">
						<th width="40" style="text-align: center;">STT</th>
						<th width="100">Mã HP</th>
						<th>Tên học phần</th>
						<th width="50" style="text-align: center;">TC</th>
						<th width="140">Khoa phụ trách</th>
						<th width="110" style="text-align: center;">Trạng thái</th>
						<th width="130" style="text-align: center;">Nội dung GD</th>
						<th width="200">Nhóm giảng dạy</th>
					</tr>
				</thead>
				<tbody>
					@php $stt = 1; @endphp
					@foreach($dshp as $item)
					<tr class="hp-row">
						<td style="text-align: center;">{{ $stt++ }}</td>
						<td>
							@if($item->mahocphan)
							<span class="label label-info" style="font-size: 12px; cursor: pointer; font-weight: normal; padding: 3px 8px;" onclick="doiMa({{ $item->id }}, '{{ $item->mahocphan }}')">
								{{ $item->mahocphan }}
							</span>
							@else
							<span style="cursor: pointer; color: #e67e22;" onclick="doiMa({{ $item->id }}, '')" title="Nhấn để thêm mã">
								<i class="fa fa-exclamation-triangle"></i> Chưa có mã
							</span>
							@endif
						</td>
						<td><strong>{{ $item->tenhocphan }}</strong></td>
						<td style="text-align: center;">{{ $item->soTC }}</td>
						<td>
							@if($item->khoa)
							<span class="label label-default" style="font-size: 12px; font-weight: normal; padding: 3px 8px;">{{ $item->khoa }}</span>
							@else
							<span style="color: #999; font-style: italic;">Chưa xác định</span>
							@endif
						</td>
						<td style="text-align: center;">
							@if(isset($dangGiangDay[$item->id]))
							<span class="label label-success" style="font-size: 12px;"><i class="fa fa-check"></i> Đang dạy</span>
							@else
							<span class="label label-default" style="font-size: 12px;">Không dạy kỳ này</span>
							@endif
						</td>
						<td style="text-align: center;">
							@if(isset($noiDungCounts[$item->id]) && $noiDungCounts[$item->id] > 0)
							@php
							$tooltip = '';
							if (isset($noiDungData[$item->id])) {
							foreach ($noiDungData[$item->id] as $idx => $nd) {
							$tooltip .= ($idx + 1) . '. ' . $nd . "\n";
							}
							}
							@endphp
							<a href="{{ route('ad.getDSHocPhanNoiDung', $item->id) }}">
								<button class="btn btn-success btn-xs" title="{{ $tooltip }}" style="font-size: 12px;">
									<i class="fa fa-check"></i> {{ $noiDungCounts[$item->id] }} nội dung
								</button>
							</a>
							@else
							<a href="{{ route('ad.getDSHocPhanNoiDung', $item->id) }}">
								<button class="btn btn-default btn-xs" title="Thêm nội dung" style="font-size: 12px;">
									<i class="fa fa-plus"></i> Thêm
								</button>
							</a>
							@endif
						</td>
						<td>
							@if(isset($giangVienByHp[$item->id]))
							<div style="max-height: 100px; overflow-y: auto; font-size: 12px;">
								@foreach($giangVienByHp[$item->id] as $gv)
								<div title="{{ $gv->phone }}" style="margin-bottom: 2px;">
									{{ $gv->chucdanh }} {{ $gv->hodem }} {{ $gv->ten }}
								</div>
								@endforeach
							</div>
							@else
							<span style="color: #999; font-style: italic;">Chưa có</span>
							@endif
						</td>
					</tr>
					@endforeach
				</tbody>
			</table>

		</div>
	</div>
</div>

<script>
	function filterByKhoa() {
		var khoa = $('#khoa').val();
		if (khoa) {
			location.href = '/admincp/hoc-phan/danh-sach-hoc-phan?khoa=' + encodeURIComponent(khoa);
		} else {
			location.href = '/admincp/hoc-phan/danh-sach-hoc-phan';
		}
	}

	function filterTable() {
		var input = document.getElementById('searchInput').value.toLowerCase();
		var rows = document.querySelectorAll('#hocphanTable tbody tr');
		rows.forEach(function(row) {
			var text = row.textContent.toLowerCase();
			row.style.display = text.indexOf(input) > -1 ? '' : 'none';
		});
	}

	function doiMa(id, ten) {
		var ma = prompt("Đổi mã mới!", ten);
		if (ma != null) {
			var url = "/admincp/hoc-phan/sua-ma/" + id + "-" + ma;
			$.get(url, function(data) {
				alert("Đã cập nhật mã: " + ma);
				location.reload();
			});
		}
	}
</script>

<!-- /page content -->
@stop