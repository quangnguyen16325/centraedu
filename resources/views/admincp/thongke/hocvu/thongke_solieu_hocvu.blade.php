@php
  $isIframe = request()->has('iframe') || request()->header('Sec-Fetch-Dest') === 'iframe';
@endphp
@extends($isIframe ? 'admincp.layouts.iframe' : 'admincp.ad_master')
@section('content')

@if(!$isIframe)
<style>
  .stats-card { background: #fff; border-radius: 12px; box-shadow: 0 1px 3px rgba(0,0,0,.06), 0 4px 12px rgba(0,0,0,.04); margin-bottom: 24px; overflow: hidden; border: 1px solid #e2e8f0; }
  .stats-card-header { padding: 16px 20px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid #f1f5f9; }
  .stats-card-header .icon-circle { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; color: #fff; flex-shrink: 0; }
  .icon-danger { background: linear-gradient(135deg, #ef4444, #dc2626); }
  .icon-warning { background: linear-gradient(135deg, #f59e0b, #d97706); }
  .icon-info { background: linear-gradient(135deg, #3b82f6, #2563eb); }
  .stats-card-header h3 { margin: 0; font-size: 15px; font-weight: 700; color: #1e293b; }
  .stats-card-body { padding: 0; }
  .tbl-modern { width: 100%; border-collapse: collapse; font-size: 13px; }
  .tbl-modern thead th { background: #1e293b; color: #e2e8f0; font-weight: 600; padding: 10px 14px; text-align: center; white-space: nowrap; border: 1px solid #334155; font-size: 12px; }
  .tbl-modern thead tr:first-child th { background: linear-gradient(135deg, #1e3a5f, #1e40af); font-size: 13px; text-transform: uppercase; letter-spacing: .04em; }
  .tbl-modern thead th.hk-header { background: #334155; font-size: 11px; }
  .tbl-modern tbody td { padding: 10px 14px; border-bottom: 1px solid #f1f5f9; text-align: center; vertical-align: middle; }
  .tbl-modern tbody td:nth-child(2), .tbl-modern tbody td:nth-child(3) { text-align: left; }
  .tbl-modern tbody tr:hover { background: #f0f7ff; }
  .tbl-modern tbody tr:nth-child(even) { background: #fafbfc; }
  .tbl-modern tbody td:first-child { font-weight: 600; color: #94a3b8; width: 40px; }
  .table-wrapper { overflow-x: auto; }
</style>
@endif

{{-- ============ SECTION 1: Buộc thôi học ============ --}}
<div class="stats-card">
  <div class="stats-card-header">
    <div class="icon-circle icon-danger">✕</div>
    <h3>Buộc thôi học</h3>
  </div>
  <div class="stats-card-body">
    <div class="table-wrapper">
      <table class="tbl-modern">
        <thead>
          <tr>
            <th rowspan="2">#</th>
            <th rowspan="2">Khóa</th>
            <th rowspan="2">Tên Ngành</th>
            <th colspan="2">{!! $namhoc_id->nambatdau !!} - {!! $namhoc_id->namketthuc !!}</th>
            <th colspan="2">{!! $namhoc_id->nambatdau+1 !!} - {!! $namhoc_id->namketthuc+1 !!}</th>
            <th colspan="2">{!! $namhoc_id->nambatdau+2 !!} - {!! $namhoc_id->namketthuc+2 !!}</th>
            <th colspan="2">{!! $namhoc_id->nambatdau+3 !!} - {!! $namhoc_id->namketthuc+3 !!}</th>
          </tr>
          <tr>
            <th class="hk-header">HK1</th><th class="hk-header">HK2</th>
            <th class="hk-header">HK1</th><th class="hk-header">HK2</th>
            <th class="hk-header">HK1</th><th class="hk-header">HK2</th>
            <th class="hk-header">HK1</th><th class="hk-header">HK2</th>
          </tr>
        </thead>
        <tbody>
          @php $stt=1; @endphp
          @forelse($thongtin as $item_tt)
          <tr>
            <td>{{ $stt++ }}</td>
            <td>Khóa {{ $item_tt->tenkhoa }}</td>
            <td>{{ $item_tt->tennganh }}</td>
            @foreach($buocthoihoc as $item_bth)
              @if($item_bth->nganh_id == $item_tt->nganh_id && $item_bth->id_khoa == $item_tt->id_khoa)
                <td>{{ $item_bth->bth }}</td>
              @endif
            @endforeach
          </tr>
          @empty
          <tr><td colspan="11" style="text-align:center;color:#94a3b8;padding:20px;font-style:italic;">Không có dữ liệu</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- ============ SECTION 2: Xin thôi học ============ --}}
<div class="stats-card">
  <div class="stats-card-header">
    <div class="icon-circle icon-warning">⚠</div>
    <h3>Xin thôi học</h3>
  </div>
  <div class="stats-card-body">
    <div class="table-wrapper">
      <table class="tbl-modern">
        <thead>
          <tr>
            <th rowspan="2">#</th>
            <th rowspan="2">Khóa</th>
            <th rowspan="2">Tên Ngành</th>
            <th colspan="2">{!! $namhoc_id->nambatdau !!} - {!! $namhoc_id->namketthuc !!}</th>
            <th colspan="2">{!! $namhoc_id->nambatdau+1 !!} - {!! $namhoc_id->namketthuc+1 !!}</th>
            <th colspan="2">{!! $namhoc_id->nambatdau+2 !!} - {!! $namhoc_id->namketthuc+2 !!}</th>
            <th colspan="2">{!! $namhoc_id->nambatdau+3 !!} - {!! $namhoc_id->namketthuc+3 !!}</th>
          </tr>
          <tr>
            <th class="hk-header">HK1</th><th class="hk-header">HK2</th>
            <th class="hk-header">HK1</th><th class="hk-header">HK2</th>
            <th class="hk-header">HK1</th><th class="hk-header">HK2</th>
            <th class="hk-header">HK1</th><th class="hk-header">HK2</th>
          </tr>
        </thead>
        <tbody>
          @php $stt=1; @endphp
          @forelse($thongtin as $item_tt)
          <tr>
            <td>{{ $stt++ }}</td>
            <td>Khóa {{ $item_tt->tenkhoa }}</td>
            <td>{{ $item_tt->tennganh }}</td>
            @foreach($xinthoihoc as $item_xth)
              @if($item_xth->nganh_id == $item_tt->nganh_id && $item_xth->id_khoa == $item_tt->id_khoa)
                <td>{{ $item_xth->xth }}</td>
              @endif
            @endforeach
          </tr>
          @empty
          <tr><td colspan="11" style="text-align:center;color:#94a3b8;padding:20px;font-style:italic;">Không có dữ liệu</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- ============ SECTION 3: Tạm dừng học tập ============ --}}
<div class="stats-card">
  <div class="stats-card-header">
    <div class="icon-circle icon-info">⏸</div>
    <h3>Tạm dừng học tập</h3>
  </div>
  <div class="stats-card-body">
    <div class="table-wrapper">
      <table class="tbl-modern">
        <thead>
          <tr>
            <th rowspan="2">#</th>
            <th rowspan="2">Khóa</th>
            <th rowspan="2">Tên Ngành</th>
            <th colspan="2">{!! $namhoc_id->nambatdau !!} - {!! $namhoc_id->namketthuc !!}</th>
            <th colspan="2">{!! $namhoc_id->nambatdau+1 !!} - {!! $namhoc_id->namketthuc+1 !!}</th>
            <th colspan="2">{!! $namhoc_id->nambatdau+2 !!} - {!! $namhoc_id->namketthuc+2 !!}</th>
            <th colspan="2">{!! $namhoc_id->nambatdau+3 !!} - {!! $namhoc_id->namketthuc+3 !!}</th>
          </tr>
          <tr>
            <th class="hk-header">HK1</th><th class="hk-header">HK2</th>
            <th class="hk-header">HK1</th><th class="hk-header">HK2</th>
            <th class="hk-header">HK1</th><th class="hk-header">HK2</th>
            <th class="hk-header">HK1</th><th class="hk-header">HK2</th>
          </tr>
        </thead>
        <tbody>
          @php $stt=1; @endphp
          @forelse($thongtin as $item_tt)
          <tr>
            <td>{{ $stt++ }}</td>
            <td>Khóa {{ $item_tt->tenkhoa }}</td>
            <td>{{ $item_tt->tennganh }}</td>
            @foreach($tamdung as $item_td)
              @if($item_td->nganh_id == $item_tt->nganh_id && $item_td->id_khoa == $item_tt->id_khoa)
                <td>{{ $item_td->td }}</td>
              @endif
            @endforeach
          </tr>
          @empty
          <tr><td colspan="11" style="text-align:center;color:#94a3b8;padding:20px;font-style:italic;">Không có dữ liệu</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@stop