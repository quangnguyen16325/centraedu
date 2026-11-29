@extends('admincp.ad_master')
@section('content')
<style>
.ef-header { background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%); border-radius: 12px; padding: 20px 24px; margin-bottom: 16px; color: #fff; }
.ef-table { background: #fff; border-radius: 10px; border: 1px solid #e2e8f0; overflow: hidden; }
.ef-table table { width: 100%; border-collapse: collapse; }
.ef-table th { background: #1e3a5f; padding: 10px 12px; font-size: 11px; color: #fff; text-transform: uppercase; font-weight: 600; }
.ef-table td { padding: 10px 12px; border-bottom: 1px solid #f1f5f9; font-size: 13px; }
.ef-table tbody tr:hover { background: #fef2f2; }
.search-bar { background: #fff; border-radius: 10px; border: 1px solid #e2e8f0; padding: 12px 16px; margin-bottom: 16px; display:flex; gap:8px; align-items:center; flex-wrap:wrap; }
.badge-qb { display:inline-block; background:#7c3aed; color:#fff; padding:3px 10px; border-radius:12px; font-size:12px; font-weight:500; }
.badge-exam { display:inline-block; background:#dc2626; color:#fff; padding:3px 10px; border-radius:12px; font-size:12px; font-weight:500; }
.badge-empty { display:inline-block; background:#e2e8f0; color:#94a3b8; padding:3px 10px; border-radius:12px; font-size:12px; }
.badge-hk { display:inline-block; background:#fef2f2; color:#991b1b; padding:2px 10px; border-radius:10px; font-size:12px; font-weight:600; }
.ef-separator td { background:#fecaca !important; height:3px; padding:0 !important; }
</style>

<div class="col-md-12">
    <div class="ef-header">
        <h2 style="margin:0 0 4px; font-size:18px"><i class="fa fa-graduation-cap"></i> Ngân hàng đề thi — Kết thúc HP</h2>
        <p style="margin:0; opacity:0.8; font-size:13px">
            @if($selectedKhung)
                Khung: <strong>{{ $selectedKhung->tenkhungchuongtrinh }}</strong> — {{ count($dshp) }} học phần
            @else
                Chọn học phần để quản lý ngân hàng câu hỏi và đề thi kết thúc ({{ count($dshp) }} HP)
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
            <a href="{{ route('ad.examfinal.index') }}" class="btn btn-default" style="border-radius:8px">Bỏ lọc</a>
            @endif
        </form>
    </div>

    <div class="ef-table">
        <table>
            <thead>
                <tr>
                    <th width="50" style="text-align:center">STT</th>
                    <th width="100">Mã HP</th>
                    <th>Tên học phần</th>
                    <th width="50" style="text-align:center">TC</th>
                    @if($khungId)
                    <th width="60" style="text-align:center">HK</th>
                    @endif
                    <th width="130" style="text-align:center">Ngân hàng CH</th>
                    <th width="130" style="text-align:center">Đề thi</th>
                    <th width="100" style="text-align:center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @php $stt = 1; $lastHK = null; @endphp
                @forelse($dshp as $item)
                @if($khungId && isset($item->hocky) && $item->hocky != $lastHK && $lastHK !== null)
                <tr class="ef-separator"><td colspan="{{ $khungId ? 8 : 7 }}"></td></tr>
                @endif
                @php $lastHK = $item->hocky ?? null; @endphp
                <tr>
                    <td style="text-align:center">{{ $stt++ }}</td>
                    <td>
                        @if($item->mahocphan)
                        <span class="label label-info" style="font-size:12px; font-weight:normal; padding:3px 8px">{{ $item->mahocphan }}</span>
                        @else <span style="color:#94a3b8; font-style:italic">—</span>
                        @endif
                    </td>
                    <td><strong>{{ $item->tenhocphan }}</strong></td>
                    <td style="text-align:center">{{ $item->soTC }}</td>
                    @if($khungId)
                    <td style="text-align:center"><span class="badge-hk">HK{{ $item->hocky ?? '?' }}</span></td>
                    @endif
                    <td style="text-align:center">
                        @if(isset($qbCounts[$item->id]) && $qbCounts[$item->id] > 0)
                        <span class="badge-qb"><i class="fa fa-database"></i> {{ $qbCounts[$item->id] }} câu</span>
                        @else
                        <span class="badge-empty">0 câu</span>
                        @endif
                    </td>
                    <td style="text-align:center">
                        @if(isset($examCounts[$item->id]) && $examCounts[$item->id] > 0)
                        <span class="badge-exam"><i class="fa fa-file-text"></i> {{ $examCounts[$item->id] }} đề</span>
                        @else
                        <span class="badge-empty">0 đề</span>
                        @endif
                    </td>
                    <td style="text-align:center">
                        <a href="{{ route('ad.examfinal.detail', $item->id) }}" class="btn btn-danger btn-xs" style="border-radius:6px" title="Quản lý"><i class="fa fa-cogs"></i> Quản lý</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="{{ $khungId ? 8 : 7 }}" style="text-align:center; color:#94a3b8; padding:30px">Không tìm thấy HP</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop
