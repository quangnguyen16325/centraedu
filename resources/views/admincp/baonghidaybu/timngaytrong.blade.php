
@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')

<style>
    .filter-panel {
        background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 100%);
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        border: 1px solid #ddd;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    .filter-panel .form-group { margin-bottom: 8px; }
    .filter-panel label { font-weight: 600; font-size: 12px; color: #555; text-transform: uppercase; }
    .stats-row {
        display: flex;
        gap: 15px;
        margin-bottom: 15px;
        flex-wrap: wrap;
    }
    .stat-badge {
        background: #fff;
        border-radius: 8px;
        padding: 10px 18px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.06);
        border-left: 4px solid #1abc9c;
        font-size: 14px;
    }
    .stat-badge strong { color: #2c3e50; font-size: 18px; }
    .table-modern { border-collapse: separate; border-spacing: 0; }
    .table-modern thead th {
        background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
        color: #fff;
        border: none;
        padding: 12px 15px;
        font-size: 13px;
        font-weight: 600;
    }
    .table-modern tbody tr:hover { background: #f0f7ff; }
    .table-modern tbody td { padding: 10px 15px; vertical-align: middle; border-bottom: 1px solid #eee; }
    .btn-find { background: #27ae60; color: #fff; border: none; border-radius: 5px; padding: 6px 14px; font-size: 13px; }
    .btn-find:hover { background: #219a52; color: #fff; }
    .btn-tkb { background: #2980b9; color: #fff; border: none; border-radius: 5px; padding: 6px 14px; font-size: 13px; }
    .btn-tkb:hover { background: #2471a3; color: #fff; }
    .badge-thu { background: #8e44ad; color: #fff; padding: 4px 10px; border-radius: 12px; font-size: 12px; }
    .badge-tiet { background: #e67e22; color: #fff; padding: 4px 10px; border-radius: 12px; font-size: 12px; }
    .badge-phong { background: #16a085; color: #fff; padding: 4px 10px; border-radius: 12px; font-size: 12px; }

    /* Modal styling for Tìm TKB trống */
    .modal-tkb .modal-header {
        background: linear-gradient(135deg, #27ae60, #2ecc71) !important;
        padding: 16px 20px !important;
    }
    .modal-tkb .modal-header .modal-title {
        font-size: 15px !important;
        font-weight: 600;
        color: #fff !important;
    }
    .modal-tkb .modal-header .close {
        color: #fff !important;
        opacity: 0.85 !important;
    }
    .modal-tkb .modal-body {
        padding: 24px !important;
        background: #fafbfc;
    }
    .modal-tkb .modal-body table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }
    .modal-tkb .modal-body table thead th {
        background: #f1f5f9;
        color: #475569;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 10px 14px;
        border-bottom: 2px solid #e2e8f0;
    }
    .modal-tkb .modal-body table tbody td {
        padding: 12px 14px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
    }
    .modal-tkb .modal-footer {
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        padding: 14px 20px !important;
    }
</style>

@php
    $hk = "";
    $nhHocKy = is_object($nhHienhanh) ? ($nhHienhanh->hocky ?? null) : ($nhHienhanh["hocky"] ?? null);
    $nhId = is_object($nhHienhanh) ? ($nhHienhanh->id ?? null) : ($nhHienhanh["id"] ?? null);

    if ($nhHocKy == 1) $hk = "Học kỳ 1";
    elseif ($nhHocKy == 2) $hk = "Học kỳ 2";
    elseif ($nhHocKy == 3) $hk = "Học kỳ hè";

    $namhocLabel = "";
    foreach ($namhoc as $nh) {
        $nhItemId = is_object($nh) ? ($nh->id ?? null) : ($nh['id'] ?? null);
        $nhItemStart = is_object($nh) ? ($nh->nambatdau ?? '') : ($nh['nambatdau'] ?? '');
        $nhItemEnd = is_object($nh) ? ($nh->namketthuc ?? '') : ($nh['namketthuc'] ?? '');
        if ($nhId == $nhItemId) {
            $namhocLabel = $nhItemStart . ' - ' . $nhItemEnd;
        }
    }
@endphp

<div class="col-md-12 col-sm-12 col-xs-12">
    <div class="x_panel">
        <div class="x_title">
            <h2><i class="fa fa-calendar-check-o"></i> Tìm ngày trống - {{ $hk }} Năm học {{ $namhocLabel }}</h2>
            <div class="clearfix"></div>
        </div>

        {{-- Stats --}}
        <div class="stats-row">
            <div class="stat-badge">
                <strong>{{ $dsLophp->total() }}</strong> lớp học phần
            </div>
            @if(!empty($filters['search']) || !empty($filters['thu']) || !empty($filters['tiet']) || !empty($filters['phong']))
                <div class="stat-badge" style="border-left-color: #e74c3c;">
                    <i class="fa fa-filter"></i> Đang lọc
                    @if($filters['search']) — "{{ $filters['search'] }}" @endif
                    @if($filters['thu']) — Thứ {{ $filters['thu'] }} @endif
                    @if($filters['tiet']) — Tiết {{ $filters['tiet'] }} @endif
                    @if($filters['phong']) — Phòng {{ $filters['phong'] }} @endif
                </div>
            @endif
        </div>

        {{-- Filter Panel --}}
        <div class="filter-panel">
            <form action="{{ route('ad.getTimNgayTrong') }}" method="GET">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Tìm tên lớp HP</label>
                            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="VD: CNPM, KTPM...">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Thứ</label>
                            <select name="thu" class="form-control">
                                <option value="">-- Tất cả --</option>
                                @foreach(['Hai','Ba','Tư','Năm','Sáu','Bảy'] as $t)
                                    <option value="{{ $t }}" {{ ($filters['thu'] ?? '') == $t ? 'selected' : '' }}>Thứ {{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Tiết</label>
                            <select name="tiet" class="form-control">
                                <option value="">-- Tất cả --</option>
                                @foreach(['1->2','1->3','1->4','2->3','2->4','3->4','6->7','6->8','6->9','7->8','7->9','8->9'] as $ti)
                                    <option value="{{ $ti }}" {{ ($filters['tiet'] ?? '') == $ti ? 'selected' : '' }}>{{ $ti }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Phòng</label>
                            <select name="phong" class="form-control">
                                <option value="">-- Tất cả --</option>
                                @foreach($phongList as $p)
                                    <option value="{{ $p }}" {{ ($filters['phong'] ?? '') == $p ? 'selected' : '' }}>{{ $p }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <div>
                                <button type="submit" class="btn btn-primary" onclick="event.stopPropagation();"><i class="fa fa-filter"></i> Tìm kiếm</button>
                                <a href="{{ route('ad.getTimNgayTrong') }}" class="btn btn-default"><i class="fa fa-refresh"></i> Xóa lọc</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- Table --}}
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th width="5%">STT</th>
                        <th width="30%">Lớp học phần</th>
                        <th width="20%">Giảng viên</th>
                        <th width="20%">Thời khóa biểu</th>
                        <th width="25%">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dsLophp as $index => $item)
                        @php
                            $isDoAn = isset($trongsoMap[$item->id]);
                        @endphp
                        @if(!$isDoAn)
                        <tr>
                            <td>{{ $dsLophp->firstItem() + $index }}</td>
                            <td>
                                <strong>{!! $item->tenlop !!}</strong>
                                @if($item->soluong)
                                    <br><small class="text-muted">SL: {{ $item->soluong }}</small>
                                @endif
                            </td>
                            <td>{{ $item->chucdanh }} {{ $item->hodem }} {{ $item->ten }}</td>
                            <td>
                                @if($item->thu)
                                    <span class="badge-thu">Thứ {{ $item->thu }}</span>
                                @endif
                                @if($item->tiet)
                                    <span class="badge-tiet">Tiết {{ $item->tiet }}</span>
                                @endif
                                @if($item->phong)
                                    <br><span class="badge-phong" style="margin-top: 4px; display: inline-block;">{{ $item->phong }}</span>
                                @endif
                            </td>
                            <td>
                                <a style="color: #FFF" data-toggle="modal" data-target="#daybu_{{ $item->id }}"><button class="btn btn-find"><i class="fa fa-search"></i> Tìm TKB trống</button></a>
                                @php
                                    $masvList = $dsdkkhoiluong[$item->id] ?? [];
                                    $masvStr = implode(',', $masvList);
                                @endphp
                                @if($masvStr)
                                    <a target="_blank" href="/admincp/tim-lich-trong?masv={{ $masvStr }}"><button class="btn btn-tkb"><i class="fa fa-calendar"></i> TKB tuần</button></a>
                                @endif

                                {{-- Modal --}}
                                <form onsubmit="$('#loading').show(); return true;" action="{{ route('gv.setBaoBu') }}" method="POST">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <div class="modal fade modal-tkb" id="daybu_{{ $item->id }}" role="dialog">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                    <h4 class="modal-title"><i class="fa fa-calendar-check-o"></i> Tìm TKB trống — {{ $item->tenlop }}</h4>
                                                </div>
                                                <div class="modal-body">
                                                    <div style="margin-bottom: 12px;">
                                                        <span class="badge-thu">Thứ {{ $item->thu }}</span>
                                                        <span class="badge-tiet">Tiết {{ $item->tiet }}</span>
                                                        @if($item->phong)
                                                            <span class="badge-phong">{{ $item->phong }}</span>
                                                        @endif
                                                    </div>
                                                    <div class="table-responsive">
                                                        <table>
                                                            <thead>
                                                                <tr>
                                                                    <th>Tên lớp học phần</th>
                                                                    <th style="width: 160px;">Ngày dạy bù</th>
                                                                    <th style="width: 150px;">Tiết rảnh</th>
                                                                    <th style="width: 150px;">Phòng trống</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td><strong>{!! $item->tenlop !!}</strong></td>
                                                                    <td>
                                                                        @php $datetime = new DateTime('tomorrow'); @endphp
                                                                        <input type="hidden" name="id" value="{{ $item->id }}" />
                                                                        <input type="date" class="form-control" onchange="motiet({{ $item->id }})" id="ngaybu_{{ $item->id }}" name="ngaybu" min="{{ $datetime->format('Y-m-d') }}">
                                                                    </td>
                                                                    <td>
                                                                        <select style="display:none" onchange="get_phong({{ $item->id }})" id="tiet_{{ $item->id }}" name="tietdau" class="form-control tietdau">
                                                                            <option value="0">(Chọn tiết)</option>
                                                                            @foreach(['1-2'=>'1->2','1-3'=>'1->3','1-4'=>'1->4','2-3'=>'2->3','2-4'=>'2->4','3-4'=>'3->4','6-7'=>'6->7','6-8'=>'6->8','6-9'=>'6->9','7-8'=>'7->8','7-9'=>'7->9','8-9'=>'8->9'] as $v => $l)
                                                                                <option value="{{ $v }}">{{ $l }}</option>
                                                                            @endforeach
                                                                        </select>
                                                                    </td>
                                                                    <td>
                                                                        <select style="display:none" id="phongdaybu" name="phong" class="form-control phongphong phong_{{ $item->id }}"></select>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <input type="hidden" checked name="email" />
                                                    <input type="hidden" name="tenhocphan" value="{{ $item->tenlop }}" />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </td>
                        </tr>
                        @endif
                    @empty
                        <tr><td colspan="5" class="text-center text-muted" style="padding: 30px;">
                            <i class="fa fa-info-circle fa-2x"></i><br>
                            Không tìm thấy lớp học phần nào phù hợp.
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($dsLophp->hasPages())
            <div class="text-center" style="margin-top: 15px;">
                {!! $dsLophp->appends(request()->query())->links() !!}
            </div>
        @endif

    </div>
</div>

<script type="text/javascript">
    $(document).ready(function(){
        @if(isset($filters['id']) && $filters['id'])
            id = {{ $filters['id'] }};
            $("a[data-target='#daybu_"+id+"']").first().find("button").click();
        @endif

        $('.phongphong').change(function(){
            phong_id = $(this).val();
            if (phong_id == 0){
                $(".dongy").attr("disabled", true);
            }else{
                if($(".dy").is(':checked')){
                    $(".dongy").attr("disabled", false);
                }else {
                    $(".dongy").attr("disabled", true);
                }
            }
        });
    });

    function check(a){
        ketqua = $('#'+a).is(':checked');
        if (ketqua){
            $(".dongy").attr("disabled", false);
        }else{
            $(".dongy").attr("disabled", true);
        }
    }

    function get_phong(id){
        ngay = $("#ngaybu_"+id).val();
        tiet = $("#tiet_"+id).val();

        if (tiet == 0){
            $(".dongy").attr("disabled", true);
        }else{
            if($(".dy").is(':checked')){
                $(".dongy").attr("disabled", false);
            }else {
                $(".dongy").attr("disabled", true);
            }
        }
        $("#loading").show();
        $.getJSON( "/phong-ranh/"+ngay+"/"+tiet, function( data ) {
            $(".phong_"+id).show();
            $(".phong_"+id).html("");
            $.each( data, function( key, val ) {
                temp = val.split("_");
                if (temp.length==2){
                    $(".phong_"+id).append(new Option(temp[1], temp[0]));
                }else{
                    $(".phong_"+id).append($('<option>').val(temp[0]).text(temp[1]+" (đã sử dụng)").attr("disabled", true));
                }
            });
        });
        setTimeout(an, 500);
    }

    function motiet(id){
        $(".phong_"+id).empty();
        $("#tiet_"+id).empty();

        var url = "{{ url('get_ajax_tiet_ranh') }}?time="+$.now();
        array_tiet = "";
        ngay = $("#ngaybu_"+id).val();
        var myDate = new Date(ngay);
        var day = "";
        switch(myDate.getDay()){
            case 0: day = "Chủ nhật"; break;
            case 1: day = "Hai"; break;
            case 2: day = "Ba"; break;
            case 3: day = "Tư"; break;
            case 4: day = "Năm"; break;
            case 5: day = "Sáu"; break;
            case 6: day = "Bảy"; break;
            default: day = "Chủ nhật";
        }
        $("#loading").show();
        $.ajax({
            type: "GET",
            url: url,
            cache: 'false',
            data: {ngay:ngay, id:id, day:day},
            success: function (data) {
                array_tiet = data.split(",");
                $("#tiet_"+id)
                    .empty()
                    .append('<option value="0">(Chọn tiết)</option>')
                    .append('<option value="1-2">1->2</option>')
                    .append('<option value="1-3">1->3</option>')
                    .append('<option value="1-4">1->4</option>')
                    .append('<option value="2-3">2->3</option>')
                    .append('<option value="2-4">2->4</option>')
                    .append('<option value="3-4">3->4</option>')
                    .append('<option value="6-7">6->7</option>')
                    .append('<option value="6-8">6->8</option>')
                    .append('<option value="6-9">6->9</option>')
                    .append('<option value="7-8">7->8</option>')
                    .append('<option value="7-9">7->9</option>')
                    .append('<option value="8-9">8->9</option>')
                ;

                $("#tiet_"+id+"  > option").each(function() {
                    no = true;
                    gvbu = false;
                    gvday = false;
                    for (i=0;i<array_tiet.length-1;i++){
                        temp2 = array_tiet[i].split("(");
                        tiet = temp2[0];
                        sv = temp2[1];

                        if ($(this).text()+"bu" == tiet){
                            $(this).text(this.text+" (giảng viên cấn dạy bù)");
                            $(this).attr('disabled', true);
                            break;
                        }
                        if ($(this).text()+"day" == tiet){
                            $(this).text(this.text+" (giảng viên cấn dạy)");
                            $(this).attr('disabled', true);
                            break;
                        }
                        if ($(this).text() == tiet){
                            phantram = 100 - parseInt((sv.split("/")[0] / sv.split("/")[1]) * 100);
                            if (phantram < 55){
                                $(this).text(this.text+" cấn ("+sv.split("/")[0] + " sinh viên bận học - "+phantram+"% sv rảnh)");
                                $(this).attr('disabled', true);
                            }else{
                                $(this).text(this.text+" ("+sv.split("/")[0] + " / "+sv.split("/")[1]+" - "+phantram+"% sv rảnh)");
                            }
                            break;
                        }
                    }
                });

                $("#tiet_"+id).show();
                setTimeout(an, 100);
            }
        });
    }

    function an(){
        $("#loading").hide();
    }
</script>
<div id="loading" style="display:none; position: fixed; width: 100%; background: rgba(255,255,255,0.85); height: 100%; z-index:10000 !important; top:0px; left:0px">
    <img src="{{ env('CDN_URL') }}/images/popup/loading.gif" style="top: 50%; left: 50%; position:fixed; margin-top: -48px; margin-left: -48px; width:96px;" />
</div>
@stop