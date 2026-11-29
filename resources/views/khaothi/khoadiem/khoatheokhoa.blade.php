@extends('admincp.ad_master')
@section('content')

<div class="col-md-12 col-sm-12 col-xs-12">
	<div class="x_panel">
		<div class="x_title row">
			<div class="col-md-7">
				<h2>Khóa điểm - Danh sách lớp học phần theo khóa</h2>
			</div>
			<div class="col-md-5">
				<select class="hocky form-control" style="width:25% !important; display:inline-block">
					<option {{ (request('hocky', $nhHienhanh['hocky'] ?? '') == '1') ? 'selected' : '' }} value="1">Học kỳ 1</option>
					<option {{ (request('hocky', $nhHienhanh['hocky'] ?? '') == '2') ? 'selected' : '' }} value="2">Học kỳ 2</option>
					<option {{ (request('hocky', $nhHienhanh['hocky'] ?? '') == '3') ? 'selected' : '' }} value="3">Học kỳ hè</option>
				</select>

				<select class="namhoc form-control" style="width:40% !important; display:inline-block">
					@php $seenIds = []; @endphp
					@foreach ($namhoc as $item)
						@if (!in_array($item['id'], $seenIds))
							@php $seenIds[] = $item['id']; @endphp
							<option {{ (request('namhoc', $nhHienhanh['id'] ?? '') == $item['id']) ? 'selected' : '' }} value="{{ $item['id'] }}">
								Năm học {{ $item['nambatdau'] }} - {{ $item['namketthuc'] }}
							</option>
						@endif
					@endforeach
				</select>

				<button class="tim btn btn-success" style="display:inline-block">Tìm</button>
			</div>
			<div class="clearfix"></div>
		</div>

		<div class="x_content">
			@php $globalStt = 0; @endphp
			@foreach ($cohortMap as $tenkhoa => $classes)
				@if (count($classes) > 0)
				<div style="margin-top: 15px;">
					<h3 style="background:#34495e; color:#fff; padding:8px 15px; border-radius:4px; margin-bottom:0">
						<i class="fa fa-graduation-cap"></i> Khóa {{ $tenkhoa }}
						<span class="badge" style="background:#fff; color:#34495e; font-size:14px; margin-left:8px">{{ count($classes) }} lớp</span>
					</h3>
					<table class="table table-striped table-bordered" style="margin-top:0">
						<thead>
							<tr style="background:#ecf0f1">
								<th width="40">STT</th>
								<th width="25%">Lớp học phần</th>
								<th>Giảng viên</th>
								<th width="60">Sĩ số</th>
								<th width="120">Khảo thí khóa</th>
								<th width="120">Đào tạo khóa</th>
								<th width="100">Thao tác</th>
							</tr>
						</thead>
						<tbody>
						@foreach ($classes as $item)
							@php $globalStt++; @endphp
							<tr>
								<td align="center">{{ $globalStt }}</td>
								<td>
									<a href="/admincp/diem-hoc-phan/{{ $item->id }}">{{ $item->tenlop }}</a>
								</td>
								<td>{{ $item->giangvien }}</td>
								<td align="center">{{ $item->siso }}</td>
								<td align="center">
									@if ($item->trangthai == 2)
										<span class="btn btn-dark btn-xs">Đã khóa ĐT</span>
									@elseif ($item->trangthai == 1)
										<span class="btn btn-primary btn-xs">Đã so khớp</span>
									@else
										<a href="/khaothi/nhanbangdiem/sokhop/{{ $item->id }}">
											<button class="btn btn-success btn-xs">Khảo thí khóa</button>
										</a>
									@endif
								</td>
								<td align="center">
									@if ($item->trangthai == 2)
										<span class="btn btn-danger btn-xs">ĐT đã KHÓA</span>
									@elseif ($item->trangthai == 1)
										<a href="/khaothi/nhanbangdiem/ptkt-sokhop/{{ $item->id }}">
											<button class="btn btn-warning btn-xs">PT KT khóa</button>
										</a>
									@else
										<span class="text-muted">—</span>
									@endif
								</td>
								<td align="center">
									<a href="/admincp/diem-hoc-phan/{{ $item->id }}" class="btn btn-info btn-xs">
										<i class="fa fa-eye"></i> Xem
									</a>
								</td>
							</tr>
						@endforeach
						</tbody>
					</table>
				</div>
				@endif
			@endforeach

			@php
				$totalClasses = 0;
				foreach ($cohortMap as $classes) { $totalClasses += count($classes); }
			@endphp
			@if ($totalClasses == 0)
				<div class="alert alert-warning" style="margin-top:20px">
					<i class="fa fa-exclamation-triangle"></i> Không tìm thấy lớp học phần nào cho năm học và học kỳ đã chọn.
				</div>
			@endif

			@php
				$email = session()->get('email') ?? session()->get('emailkhaothi');
			@endphp
			@if ($email == 'lhnthao@vku.udn.vn' || $email == 'natuan@vku.udn.vn')
				<div style="margin-top:20px; text-align:center">
					<form method="POST" action="/khaothi/khoa-diem" onsubmit="return confirm('Bạn chắc chắn muốn KHÓA ĐIỂM và chuyển cho Đào tạo?')">
						@csrf
						<input type="hidden" name="namhoc" value="{{ request('namhoc', $nhHienhanh['id'] ?? '') }}" />
						<input type="hidden" name="hocky" value="{{ request('hocky', $nhHienhanh['hocky'] ?? '') }}" />
						<button type="submit" class="btn btn-danger btn-lg">
							<i class="fa fa-lock"></i> Khóa điểm, chuyển điểm đào tạo
						</button>
					</form>
				</div>
			@endif
		</div>
	</div>
</div>

<script>
$(document).ready(function() {
    $('.tim').click(function() {
        var hocky = $('.hocky').val();
        var namhoc = $('.namhoc').val();
        window.location.href = window.location.pathname + '?hocky=' + hocky + '&namhoc=' + namhoc;
    });
});
</script>

@endsection