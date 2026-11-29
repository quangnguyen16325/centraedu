@extends('admincp.ad_master')
@section('content')
<style>
.ec-header { background: linear-gradient(135deg, #7c3aed 0%, #5b21b6 100%); border-radius: 12px; padding: 20px 24px; margin-bottom: 16px; color: #fff; }
.ec-table { background: #fff; border-radius: 10px; border: 1px solid #e2e8f0; overflow: hidden; }
.ec-table table { width: 100%; border-collapse: collapse; }
.ec-table th { background: #1e3a5f; padding: 10px 12px; font-size: 11px; color: #fff; text-transform: uppercase; font-weight: 600; }
.ec-table td { padding: 10px 12px; border-bottom: 1px solid #f1f5f9; font-size: 13px; }
.ec-table tbody tr:hover { background: #f8fafc; }
.search-bar { background: #fff; border-radius: 10px; border: 1px solid #e2e8f0; padding: 12px 16px; margin-bottom: 16px; display:flex; gap:8px; align-items:center; flex-wrap:wrap; }
.badge-noidung { display:inline-block; background:#059669; color:#fff; padding:3px 10px; border-radius:12px; font-size:12px; font-weight:500; }
.badge-exam { display:inline-block; background:#3b82f6; color:#fff; padding:3px 10px; border-radius:12px; font-size:12px; font-weight:500; }
.badge-empty { display:inline-block; background:#e2e8f0; color:#94a3b8; padding:3px 10px; border-radius:12px; font-size:12px; }
.badge-hk { display:inline-block; background:#f0fdf4; color:#166534; padding:2px 10px; border-radius:10px; font-size:12px; font-weight:600; }
.ec-separator td { background:#e0edff !important; height:3px; padding:0 !important; }
</style>

<div class="col-md-12">
    <div class="ec-header">
        <h2 style="margin:0 0 4px; font-size:18px"><i class="fa fa-book"></i> Quản lý học phần — Đề kiểm tra</h2>
        <p style="margin:0; opacity:0.8; font-size:13px">
            @if($selectedKhung)
                Khung: <strong>{{ $selectedKhung->tenkhungchuongtrinh }}</strong> — {{ count($dshp) }} học phần
            @else
                Nội dung giảng dạy và bài thi theo học phần ({{ count($dshp) }} học phần)
            @endif
        </p>
    </div>

    <div class="search-bar">
        <form method="GET" class="form-inline" style="display:flex; gap:8px; width:100%; flex-wrap:wrap; align-items:center">
            <select name="khung_id" class="form-control" style="border-radius:8px; max-width:350px" onchange="this.form.submit()">
                <option value="">— Tất cả khung chương trình —</option>
                @foreach($allKhung as $k)
                <option value="{{ $k->id }}" {{ $khungId == $k->id ? 'selected' : '' }}>{{ $k->tenkhungchuongtrinh }}</option>
                @endforeach
            </select>

            <input type="text" name="search" class="form-control" value="{{ $search }}" placeholder="Tìm theo tên hoặc mã HP..." style="border-radius:8px; flex:1; max-width:300px">
            <button type="submit" class="btn btn-primary" style="border-radius:8px"><i class="fa fa-search"></i> Tìm</button>
            @if($search || $khungId)
            <a href="{{ route('ad.examcourse.index') }}" class="btn btn-default" style="border-radius:8px">Bỏ lọc</a>
            @endif
        </form>
    </div>

    <div class="ec-table">
        <table id="ecTable">
            <thead>
                <tr>
                    <th width="50" style="text-align:center">STT</th>
                    <th width="100">Mã HP</th>
                    <th>Tên học phần</th>
                    <th width="50" style="text-align:center">TC</th>
                    @if($khungId)
                    <th width="60" style="text-align:center">HK</th>
                    @endif
                    <th width="150" style="text-align:center">Nội dung giảng dạy</th>
                    <th width="150" style="text-align:center">Bài thi</th>
                    <th width="100" style="text-align:center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @php $stt = 1; $lastHK = null; @endphp
                @forelse($dshp as $item)
                @if($khungId && isset($item->hocky) && $item->hocky != $lastHK && $lastHK !== null)
                <tr class="ec-separator"><td colspan="{{ $khungId ? 8 : 7 }}"></td></tr>
                @endif
                @php $lastHK = $item->hocky ?? null; @endphp
                <tr>
                    <td style="text-align:center">{{ $stt++ }}</td>
                    <td>
                        @if($item->mahocphan)
                        <span class="label label-info" style="font-size:12px; font-weight:normal; padding:3px 8px">{{ $item->mahocphan }}</span>
                        @else
                        <span style="color:#94a3b8; font-style:italic">—</span>
                        @endif
                    </td>
                    <td><strong>{{ $item->tenhocphan }}</strong></td>
                    <td style="text-align:center">{{ $item->soTC }}</td>
                    @if($khungId)
                    <td style="text-align:center"><span class="badge-hk">HK{{ $item->hocky ?? '?' }}</span></td>
                    @endif
                    <td style="text-align:center">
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
                            <span class="badge-noidung" title="{{ $tooltip }}"><i class="fa fa-check"></i> {{ $noiDungCounts[$item->id] }} nội dung</span>
                        </a>
                        @else
                        <a href="{{ route('ad.getDSHocPhanNoiDung', $item->id) }}">
                            <span class="badge-empty"><i class="fa fa-plus"></i> Thêm</span>
                        </a>
                        @endif
                    </td>
                    <td style="text-align:center">
                        @if(isset($examCounts[$item->id]) && $examCounts[$item->id] > 0)
                        <a href="{{ route('ad.examcourse.detail', $item->id) }}">
                            <span class="badge-exam"><i class="fa fa-file-text"></i> {{ $examCounts[$item->id] }} đề</span>
                        </a>
                        @else
                        <span class="badge-empty">0 đề</span>
                        @endif
                    </td>
                    <td style="text-align:center">
                        <a href="{{ route('ad.examcourse.detail', $item->id) }}" class="btn btn-info btn-xs" style="border-radius:6px" title="Quản lý đề kiểm tra"><i class="fa fa-cogs"></i></a>
                        <a href="{{ route('ad.getDSHocPhanNoiDung', $item->id) }}" class="btn btn-default btn-xs" style="border-radius:6px" title="Xem nội dung"><i class="fa fa-list"></i></a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="{{ $khungId ? 8 : 7 }}" style="text-align:center; color:#94a3b8; padding:30px">Không tìm thấy học phần nào</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop
