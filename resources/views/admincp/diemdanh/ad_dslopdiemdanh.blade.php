@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')

@section('content')

<style>
    .dd-page .header-bar {
        background: linear-gradient(135deg, #1e3a5f 0%, #2c5282 100%);
        color: #fff;
        padding: 20px 24px;
        border-radius: 12px;
        margin-bottom: 20px;
        box-shadow: 0 4px 12px rgba(30,58,95,0.2);
    }
    .dd-page .header-bar h2 { margin: 0 0 4px 0; font-size: 20px; font-weight: 700; color: #fff !important; }
    .dd-page .header-bar .sub { opacity: 0.8; font-size: 13px; }
    .dd-page .controls-bar {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 16px 20px;
        margin-bottom: 18px;
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
        box-shadow: 0 1px 3px rgba(0,0,0,0.06);
    }
    .dd-page .controls-bar .ctrl-group {
        display: flex; align-items: center; gap: 6px;
    }
    .dd-page .controls-bar label { font-size: 12px; font-weight: 600; color: #64748b; text-transform: uppercase; margin: 0; }
    .dd-page .controls-bar select,
    .dd-page .controls-bar input[type="number"] {
        border: 1.5px solid #e2e8f0; border-radius: 6px; padding: 5px 10px; font-size: 13px;
    }
    .dd-page .week-nav { margin-left: auto; display: flex; align-items: center; gap: 8px; }
    .dd-page .week-nav .btn { padding: 5px 12px !important; }

    .dd-page .search-bar {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 16px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .dd-page .search-bar i { color: #94a3b8; font-size: 15px; }
    .dd-page .search-bar input {
        border: none !important; background: transparent !important; box-shadow: none !important;
        flex: 1; font-size: 14px; padding: 4px 0 !important; outline: none;
    }
    .dd-page .search-bar .result-count { font-size: 12px; color: #94a3b8; white-space: nowrap; }

    .dd-page .session-title {
        display: flex; align-items: center; gap: 10px;
        padding: 10px 16px;
        border-radius: 8px;
        font-weight: 600; font-size: 14px;
        margin-bottom: 12px;
    }
    .dd-page .session-title.morning { background: #fef3c7; color: #92400e; border-left: 4px solid #f59e0b; }
    .dd-page .session-title.afternoon { background: #dbeafe; color: #1e40af; border-left: 4px solid #3b82f6; }
    .dd-page .session-title .count { margin-left: auto; font-size: 12px; opacity: 0.7; }

    .dd-page .class-table { width: 100%; border-collapse: separate; border-spacing: 0; margin-bottom: 20px; }
    .dd-page .class-table thead th {
        background: #f1f5f9; color: #475569; font-weight: 600; font-size: 11px;
        text-transform: uppercase; letter-spacing: 0.05em; padding: 10px 12px;
        border-bottom: 2px solid #e2e8f0; white-space: nowrap;
    }
    .dd-page .class-table tbody td {
        padding: 10px 12px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; font-size: 13px;
    }
    .dd-page .class-table tbody tr:hover td { background: #f0f7ff; }
    .dd-page .class-table .stt { width: 40px; text-align: center; color: #94a3b8; font-weight: 600; }
    .dd-page .class-table .class-name { font-weight: 600; color: #1e293b; }
    .dd-page .class-table .gv-name { color: #475569; font-size: 12px; }

    .dd-page .badge-phong { background: #16a085; color: #fff; padding: 3px 8px; border-radius: 10px; font-size: 11px; font-weight: 500; }
    .dd-page .badge-tiet { background: #e67e22; color: #fff; padding: 3px 8px; border-radius: 10px; font-size: 11px; font-weight: 500; }
    .dd-page .status-done { color: #059669; font-weight: 600; }
    .dd-page .status-pending { color: #94a3b8; }
    .dd-page .status-ended { color: #059669; font-size: 12px; }
    .dd-page .status-last { color: #d97706; font-size: 12px; font-weight: 500; }
    .dd-page .status-remaining { color: #ef4444; font-size: 12px; }

    .dd-page .btn-detail { padding: 3px 10px !important; font-size: 11px !important; border-radius: 4px !important; }
    .dd-page .empty-row { text-align: center; padding: 30px !important; color: #94a3b8; }
</style>

@php
    $weekday = date("l");
    $weekday = strtolower($weekday);
    $dayNames = ['monday'=>'Thứ hai','tuesday'=>'Thứ ba','wednesday'=>'Thứ tư','thursday'=>'Thứ năm','friday'=>'Thứ sáu','saturday'=>'Thứ bảy'];
    $weekdayVi = $dayNames[$weekday] ?? 'Chủ nhật';

    $hk = '';
    $hocky = is_object($nhHienhanh) ? $nhHienhanh->hocky : ($nhHienhanh['hocky'] ?? '');
    if ($hocky == 1) $hk = 'Học kỳ 1';
    elseif ($hocky == 2) $hk = 'Học kỳ 2';
    elseif ($hocky == 3) $hk = 'Học kỳ hè';

    // Separate morning / afternoon
    $morningPeriods = ['1->2','1->3','1->4','2->3','2->4','3->4','3->5'];
    $afternoonPeriods = ['6->7','6->8','6->9','7->8','7->9','8->9','8->10'];

    $dssang = []; $dschieu = [];
    foreach ($dsLophp as $a) {
        $tiet = is_object($a) ? $a->tiet : ($a['tiet'] ?? '');
        if (in_array($tiet, $afternoonPeriods)) { $dschieu[] = $a; }
        else { $dssang[] = $a; }
    }

    // Build lookup sets for attendance
    $diemdanhIds = [];
    foreach ($isdiemdanh as $dd) { $diemdanhIds[is_object($dd) ? $dd->id : $dd['id']] = true; }
    $dayduIds = [];
    foreach ($isdaydu as $dd) { $dayduIds[is_object($dd) ? $dd->id : $dd['id']] = true; }
@endphp

<div class="dd-page">
    <div class="col-md-12 col-sm-12 col-xs-12" style="padding: 0;">

        {{-- Header --}}
        <div class="header-bar">
            <h2><i class="fa fa-calendar-check-o"></i> Điểm danh lớp học phần</h2>
            <div class="sub">{{ $weekdayVi }}, {{ date('d/m/Y') }} — {{ $hk }} — Tuần {{ $tuanhientai }}</div>
        </div>

        {{-- Controls --}}
        <div class="controls-bar">
            <div class="ctrl-group">
                <label>Học kỳ</label>
                <select class="hocky form-control" style="width:auto">
                    <option value="1" {{ $hocky==1?'selected':'' }}>HK1</option>
                    <option value="2" {{ $hocky==2?'selected':'' }}>HK2</option>
                    <option value="3" {{ $hocky==3?'selected':'' }}>Hè</option>
                </select>
            </div>
            <div class="ctrl-group">
                <label>Năm học</label>
                <select class="namhoc form-control" style="width:auto">
                    @php $shown = []; @endphp
                    @foreach ($namhoc as $item)
                    @php
                        $iId = is_object($item) ? $item->id : $item['id'];
                        $iStart = is_object($item) ? $item->nambatdau : $item['nambatdau'];
                        $iEnd = is_object($item) ? $item->namketthuc : $item['namketthuc'];
                        $nhId = is_object($nhHienhanh) ? $nhHienhanh->id : ($nhHienhanh['id'] ?? '');
                    @endphp
                    @if(!in_array($iId, $shown))
                        @php $shown[] = $iId; @endphp
                        <option value="{{ $iId }}" {{ $nhId==$iId?'selected':'' }}>{{ $iStart }}-{{ $iEnd }}</option>
                    @endif
                    @endforeach
                </select>
            </div>
            <div class="week-nav">
                <a href="?tuan={{ $tuanhientai - 1 }}" class="btn btn-default btn-sm"><i class="fa fa-chevron-left"></i></a>
                <form method="GET" style="display:flex; align-items:center; gap:6px; margin:0">
                    <label style="margin:0">Tuần</label>
                    <input type="number" name="tuan" value="{{ $tuanhientai }}" style="width:60px" min="1" max="52">
                    <button type="submit" class="btn btn-success btn-sm">Go</button>
                </form>
                <a href="?tuan={{ $tuanhientai + 1 }}" class="btn btn-default btn-sm"><i class="fa fa-chevron-right"></i></a>
            </div>
        </div>

        {{-- Search --}}
        <div class="search-bar">
            <i class="fa fa-filter"></i>
            <input type="text" id="quickSearch" placeholder="Tìm nhanh: tên lớp, giảng viên, phòng..." autofocus>
            <span class="result-count" id="searchCount"></span>
        </div>

        {{-- Morning --}}
        <div class="session-title morning">
            <i class="fa fa-sun-o"></i> Buổi sáng
            <span class="count" id="morningCount">{{ count($dssang) }} lớp</span>
        </div>
        @include('admincp.diemdanh._diemdanh_table', ['items' => $dssang, 'tableId' => 'tableSang', 'diemdanhIds' => $diemdanhIds, 'dayduIds' => $dayduIds, 'tuanhientai' => $tuanhientai])

        {{-- Afternoon --}}
        <div class="session-title afternoon">
            <i class="fa fa-moon-o"></i> Buổi chiều
            <span class="count" id="afternoonCount">{{ count($dschieu) }} lớp</span>
        </div>
        @include('admincp.diemdanh._diemdanh_table', ['items' => $dschieu, 'tableId' => 'tableChieu', 'diemdanhIds' => $diemdanhIds, 'dayduIds' => $dayduIds, 'tuanhientai' => $tuanhientai])

    </div>
</div>

<script type="text/javascript">
    // Client-side quick search
    $(document).ready(function(){
        $('#quickSearch').on('keyup', function(){
            var q = $(this).val().toLowerCase().trim();
            var totalVisible = 0;

            $('.class-table tbody tr').each(function(){
                var text = $(this).text().toLowerCase();
                if (q === '' || text.indexOf(q) > -1) {
                    $(this).show();
                    totalVisible++;
                } else {
                    $(this).hide();
                }
            });

            if (q) {
                $('#searchCount').text(totalVisible + ' kết quả');
            } else {
                $('#searchCount').text('');
            }
        });

        // Semester/Year AJAX change
        function loadModelsSelectHocky(_hocky, _namhoc) {
            var url = "{{ url('get_ajax_hocky_admin') }}";
            var token = '{{ csrf_token() }}';
            $.post(url, { namhoc: _namhoc, hocky: _hocky, page: 1, _token: token }, function(data) {
                location.reload();
            });
        }
        function loadModelsSelectNamhoc(_hocky, _namhoc) {
            var url = "{{ url('get_ajax_namhoc_admin') }}";
            var token = '{{ csrf_token() }}';
            $.post(url, { namhoc: _namhoc, hocky: _hocky, page: 1, _token: token }, function(data) {
                location.reload();
            });
        }
        $('.hocky').change(function(){ loadModelsSelectHocky($(this).val(), $('.namhoc').val()); });
        $('.namhoc').change(function(){ loadModelsSelectNamhoc($('.hocky').val(), $(this).val()); });
    });
</script>

@stop