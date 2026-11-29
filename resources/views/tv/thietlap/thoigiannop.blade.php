@extends('admincp.ad_master')
@section('content')
<div class="col-md-12">
<style>
    .tgn-container { max-width: 900px; margin: 20px auto; padding: 0 15px; }
    .tgn-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 24px rgba(0,0,0,.08);
        overflow: hidden;
        margin-bottom: 28px;
    }
    .tgn-header {
        background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%);
        color: #fff;
        padding: 24px 28px;
    }
    .tgn-header h2 {
        font-size: 20px;
        font-weight: 700;
        margin: 0 0 4px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .tgn-header .subtitle {
        font-size: 14px;
        opacity: .85;
    }
    .tgn-body { padding: 28px; }
    .tgn-form-row {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
        align-items: flex-end;
    }
    .tgn-form-group {
        flex: 1;
        min-width: 200px;
    }
    .tgn-form-group label {
        display: block;
        font-weight: 600;
        font-size: 13px;
        color: #475569;
        margin-bottom: 6px;
    }
    .tgn-form-group input[type="date"] {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        font-size: 14px;
        transition: border-color .2s;
        background: #f8fafc;
    }
    .tgn-form-group input[type="date"]:focus {
        border-color: #2563eb;
        outline: none;
        background: #fff;
    }
    .btn-save {
        padding: 10px 28px;
        font-size: 14px;
        font-weight: 600;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        background: linear-gradient(135deg, #2563eb, #1e40af);
        color: #fff;
        transition: all .2s;
        white-space: nowrap;
    }
    .btn-save:hover {
        background: linear-gradient(135deg, #1d4ed8, #1e3a8a);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(37,99,235,.35);
    }
    .current-info {
        display: flex;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }
    .current-info .info-chip {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        background: #eff6ff;
        color: #1e40af;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
    }
    .current-info .info-chip i { opacity: .7; }
    .history-header {
        background: linear-gradient(135deg, #334155 0%, #475569 100%);
    }
    .tgn-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .tgn-table thead th {
        background: #f1f5f9;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 12px 16px;
        border-bottom: 2px solid #e2e8f0;
        text-align: left;
    }
    .tgn-table tbody td {
        padding: 12px 16px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 14px;
        color: #334155;
    }
    .tgn-table tbody tr:hover {
        background: #f8fafc;
    }
    .tgn-table tbody tr.is-current {
        background: #eff6ff;
    }
    .tgn-table tbody tr.is-current td {
        font-weight: 600;
        color: #1e40af;
    }
    .badge-current {
        display: inline-block;
        padding: 2px 10px;
        font-size: 11px;
        font-weight: 700;
        background: #2563eb;
        color: #fff;
        border-radius: 12px;
    }
    .empty-history {
        text-align: center;
        padding: 40px;
        color: #94a3b8;
        font-size: 14px;
    }
</style>

<div class="tgn-container">
    {{-- CARD 1: Current semester + form --}}
    <div class="tgn-card">
        <div class="tgn-header">
            <h2><i class="fa fa-clock-o"></i> Thiết lập thời gian nộp học phí</h2>
            <div class="subtitle">
                @if(isset($nhHienhanh))
                    Học kỳ {{ $nhHienhanh->hocky ?? '?' }}, Năm học {{ $nhHienhanh->nambatdau ?? '?' }} - {{ $nhHienhanh->namketthuc ?? '?' }}
                @else
                    Chưa xác định học kỳ hiện hành
                @endif
            </div>
        </div>
        <div class="tgn-body">
            @if(isset($nhHienhanh))
            <div class="current-info">
                <div class="info-chip">
                    <i class="fa fa-calendar"></i>
                    Học kỳ {{ $nhHienhanh->hocky ?? '' }}
                </div>
                <div class="info-chip">
                    <i class="fa fa-graduation-cap"></i>
                    {{ $nhHienhanh->nambatdau ?? '' }} - {{ $nhHienhanh->namketthuc ?? '' }}
                </div>
                @if(!empty($thoihannop))
                <div class="info-chip" style="background:#f0fdf4; color:#166534;">
                    <i class="fa fa-check-circle"></i>
                    Đã thiết lập: {{ $thoihannop[0]->ngaybatdau }} → {{ $thoihannop[0]->ngayketthuc }}
                </div>
                @else
                <div class="info-chip" style="background:#fef2f2; color:#991b1b;">
                    <i class="fa fa-exclamation-circle"></i>
                    Chưa thiết lập thời gian nộp
                </div>
                @endif
            </div>
            @endif

            <form action="{!! route('ad.postThietLap') !!}" method="POST">
                <input type="hidden" name="_token" value="{!! csrf_token() !!}">
                <div class="tgn-form-row">
                    <div class="tgn-form-group">
                        <label for="ngaybatdau"><i class="fa fa-calendar-plus-o"></i> Từ ngày</label>
                        <input type="date" id="ngaybatdau" name="ngaybatdau"
                               value="{{ !empty($thoihannop) ? $thoihannop[0]->ngaybatdau : '' }}" required>
                    </div>
                    <div class="tgn-form-group">
                        <label for="ngayketthuc"><i class="fa fa-calendar-minus-o"></i> Đến ngày</label>
                        <input type="date" id="ngayketthuc" name="ngayketthuc"
                               value="{{ !empty($thoihannop) ? $thoihannop[0]->ngayketthuc : '' }}" required>
                    </div>
                    <div>
                        <button type="submit" class="btn-save">
                            <i class="fa fa-save"></i> Thiết lập
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- CARD 2: History --}}
    <div class="tgn-card">
        <div class="tgn-header history-header">
            <h2><i class="fa fa-history"></i> Lịch sử thời gian nộp học phí</h2>
            <div class="subtitle">Theo dõi thời gian nộp các năm học / học kỳ</div>
        </div>
        <div class="tgn-body" style="padding: 0;">
            @if(!empty($lichsu) && count($lichsu) > 0)
            <table class="tgn-table">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Năm học</th>
                        <th>Học kỳ</th>
                        <th>Từ ngày</th>
                        <th>Đến ngày</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                @php $stt = 1; @endphp
                @foreach($lichsu as $item)
                    <tr class="{{ isset($nhHienhanh) && $item->namhoc == $nhHienhanh->id && $item->hocky == $nhHienhanh->hocky ? 'is-current' : '' }}">
                        <td>{{ $stt++ }}</td>
                        <td>{{ $item->nambatdau ?? '?' }} - {{ $item->namketthuc ?? '?' }}</td>
                        <td>HK {{ $item->hocky }}</td>
                        <td>{{ $item->ngaybatdau ?? '—' }}</td>
                        <td>{{ $item->ngayketthuc ?? '—' }}</td>
                        <td>
                            @if(isset($nhHienhanh) && $item->namhoc == $nhHienhanh->id && $item->hocky == $nhHienhanh->hocky)
                                <span class="badge-current">Hiện tại</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            @else
            <div class="empty-history">
                <i class="fa fa-inbox" style="font-size: 36px; display: block; margin-bottom: 12px;"></i>
                Chưa có lịch sử thiết lập thời gian nộp
            </div>
            @endif
        </div>
    </div>
</div>
</div>
@stop