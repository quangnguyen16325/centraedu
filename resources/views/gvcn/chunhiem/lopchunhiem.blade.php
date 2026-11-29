@extends(session()->get('emailctsv') != "" ? 'admincp.ad_master' : 'gv.master')

@section('content')
<style>
    .lsh-page { padding: 20px; font-family: inherit; }

    /* Header */
    .lsh-header {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        border-radius: 12px; padding: 24px 28px; margin-bottom: 20px;
        display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;
    }
    .lsh-header h2 { color: #fff; margin: 0; font-size: 22px; font-weight: 600; }
    .lsh-actions { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
    .lsh-actions .btn { border-radius: 8px; font-size: 13px; padding: 8px 16px; font-weight: 500; border: none; cursor: pointer; }
    .lsh-actions .btn-search { background: rgba(255,255,255,0.2); color: #fff; }
    .lsh-actions .btn-search:hover { background: rgba(255,255,255,0.3); }
    .lsh-actions .btn-export { background: rgba(255,255,255,0.15); color: #fff; }
    .lsh-actions .btn-export:hover { background: rgba(255,255,255,0.25); }

    /* Flash */
    .lsh-flash { background: #fef3c7; border: 1px solid #fbbf24; color: #92400e; padding: 10px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }

    /* Toolbar */
    .lsh-toolbar { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; flex-wrap: wrap; }
    .lsh-search-bar {
        background: #f8f9fa; border: 1px solid #e2e8f0; border-radius: 10px;
        padding: 8px 14px; display: flex; align-items: center; gap: 8px; flex: 1; min-width: 200px;
    }
    .lsh-search-bar input { border: none; background: transparent; flex: 1; font-size: 14px; outline: none; }
    .lsh-search-bar .search-icon { color: #94a3b8; }
    .result-count { font-size: 12px; color: #64748b; white-space: nowrap; }
    .view-toggle { display: flex; gap: 2px; background: #f1f5f9; border-radius: 8px; padding: 2px; }
    .view-toggle button { border: none; background: transparent; padding: 6px 12px; border-radius: 6px; font-size: 13px; cursor: pointer; color: #64748b; }
    .view-toggle button.active { background: #fff; color: #1e293b; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }

    /* ====== CARD VIEW ====== */
    .lsh-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(360px, 1fr)); gap: 14px; }
    .lsh-card { background: #fff; border-radius: 10px; border: 1px solid #e2e8f0; overflow: hidden; transition: all 0.2s; }
    .lsh-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.06); }
    .lsh-card-header { padding: 12px 16px; display: flex; align-items: center; justify-content: space-between; background: #f8fafc; border-bottom: 1px solid #f1f5f9; }
    .lsh-card-header .class-name { font-size: 15px; font-weight: 700; color: #1e293b; }
    .lsh-card-header .student-count { background: #3b82f6; color: #fff; padding: 2px 10px; border-radius: 10px; font-size: 12px; font-weight: 600; }
    .lsh-card-body { padding: 12px 16px; }
    .lsh-info-row { display: flex; align-items: center; gap: 6px; margin-bottom: 6px; font-size: 13px; color: #475569; }
    .lsh-info-row i { width: 14px; text-align: center; color: #94a3b8; font-size: 12px; }
    .lsh-info-row strong { color: #1e293b; }
    .lsh-warning-section { margin-top: 8px; padding: 8px 12px; background: #fef3c7; border-radius: 6px; border-left: 3px solid #f59e0b; font-size: 11px; color: #78350f; max-height: 80px; overflow-y: auto; }
    .lsh-warning-section:empty { display: none; }

    /* Button groups */
    .lsh-card-footer { padding: 10px 16px; border-top: 1px solid #f1f5f9; }
    .btn-group-lsh { display: flex; flex-wrap: wrap; gap: 4px; }
    .btn-group-lsh .btn-sm {
        font-size: 11px; padding: 4px 10px; border-radius: 5px; border: none;
        text-decoration: none; display: inline-flex; align-items: center; gap: 3px; cursor: pointer;
        color: #fff; transition: all 0.15s; font-weight: 500;
    }
    .btn-group-lsh .btn-sm:hover { opacity: 0.85; color: #fff; }
    /* Primary - Core admin */
    .btn-primary-c { background: #3b82f6; }
    /* Success - Học vụ */
    .btn-success-c { background: #16a34a; }
    /* Warning - Tài chính */
    .btn-warning-c { background: #ea580c; }
    /* Info - Giao tiếp */
    .btn-info-c { background: #0891b2; }
    /* Secondary - Thông tin */
    .btn-secondary-c { background: #64748b; }

    /* ====== LIST VIEW ====== */
    .lsh-list { display: none; }
    .lsh-list table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0; }
    .lsh-list th { background: #f8fafc; padding: 10px 12px; text-align: left; font-size: 11px; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid #e2e8f0; white-space: nowrap; }
    .lsh-list td { padding: 8px 12px; border-bottom: 1px solid #f1f5f9; font-size: 13px; color: #1e293b; vertical-align: middle; }
    .lsh-list tr:hover td { background: #fafbfe; }
    .badge-warn { background: #fef3c7; color: #92400e; padding: 2px 8px; border-radius: 4px; font-size: 11px; cursor: pointer; }
    .badge-warn:hover { background: #fde68a; }
    .lsh-list .btn-sm-l { font-size: 11px; padding: 3px 8px; border-radius: 4px; border: none; text-decoration: none; color: #fff; display: inline-block; margin: 1px; font-weight: 500; }
    .lsh-list .btn-sm-l:hover { opacity: 0.85; color: #fff; }

    /* Total */
    .lsh-total-bar { margin-top: 16px; padding: 14px 20px; background: #f0fdf4; border-radius: 8px; border: 1px solid #bbf7d0; display: flex; align-items: center; gap: 10px; }
    .lsh-total-bar i { color: #16a34a; font-size: 18px; }
    .lsh-total-bar span { font-size: 14px; color: #166534; font-weight: 600; }

    /* Modal */
    .search-modal .modal-content { border-radius: 12px; border: none; overflow: hidden; }
    .search-modal .modal-header { background: linear-gradient(135deg, #1e3c72, #2a5298); border: none; padding: 16px 20px; }
    .search-modal .modal-header h4 { color: #fff; margin: 0; font-weight: 600; font-size: 16px; }
    .search-modal .modal-header .close { color: #fff; opacity: 0.8; }
    .search-modal .modal-body { padding: 20px; }
    .search-modal .tab-btns { display: flex; gap: 4px; margin-bottom: 16px; background: #f1f5f9; border-radius: 8px; padding: 3px; }
    .search-modal .tab-btns button { flex: 1; border: none; background: transparent; padding: 8px; border-radius: 6px; font-size: 13px; cursor: pointer; color: #64748b; font-weight: 500; }
    .search-modal .tab-btns button.active { background: #fff; color: #1e293b; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
    .search-modal .search-tab { display: none; }
    .search-modal .search-tab.active { display: block; }
    .search-modal input.form-control { border-radius: 8px; margin-bottom: 10px; }
    .search-modal .btn-submit { width: 100%; background: #3b82f6; color: #fff; border: none; padding: 10px; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; }
    .search-modal .btn-submit:hover { background: #2563eb; }

    /* Warning modal */
    .warn-modal .modal-content { border-radius: 12px; border: none; }
    .warn-modal .modal-header { background: #fef3c7; border: none; padding: 14px 20px; }
    .warn-modal .modal-header h4 { margin: 0; font-size: 15px; color: #92400e; font-weight: 600; }
    .warn-modal .modal-body { padding: 16px 20px; max-height: 400px; overflow-y: auto; }
    .warn-modal .sv-warn-item { padding: 6px 0; border-bottom: 1px solid #f1f5f9; font-size: 13px; }
    .warn-modal .sv-warn-item:last-child { border: none; }
</style>

<div class="lsh-page" role="main">
    <div class="lsh-header">
        <h2><i class="fa fa-graduation-cap"></i> Danh sách lớp sinh hoạt</h2>
        <div class="lsh-actions">
            @if(session('emailadmin') != '' || session('emailctsv') != '')
                <a href="/admincp/hoc-phi/thongkeNoHP" class="btn btn-export"><i class="fa fa-file-excel-o"></i> Xuất nợ HP</a>
            @endif
            <button data-toggle="modal" data-target="#timnhanh" class="btn btn-search"><i class="fa fa-search"></i> Tìm sinh viên</button>
        </div>
    </div>

    @if(session('flash_message'))
        <div class="lsh-flash">{{ session('flash_message') }}</div>
    @endif

    <div class="lsh-toolbar">
        <div class="view-toggle">
            <button class="active" onclick="showView('card')"><i class="fa fa-th-large"></i> Card</button>
            <button onclick="showView('list')"><i class="fa fa-list"></i> Bảng</button>
        </div>
        <div class="lsh-search-bar">
            <i class="fa fa-search search-icon"></i>
            <input type="text" id="lshQuickSearch" placeholder="Lọc nhanh theo tên lớp, giảng viên..." autocomplete="off">
            <span class="result-count" id="lshResultCount"></span>
        </div>
    </div>

    {{-- Search Modal --}}
    <div class="modal fade search-modal" id="timnhanh" role="dialog">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4><i class="fa fa-search"></i> Tìm sinh viên</h4>
                </div>
                <div class="modal-body">
                    <div class="tab-btns">
                        <button class="active" onclick="switchTab('masv')">Theo mã SV</button>
                        <button onclick="switchTab('hoten')">Theo họ tên</button>
                    </div>
                    <div class="search-tab active" id="tab-masv">
                        <form action="/chunhiem/tim-gvcn">
                            <input class="form-control" type="text" name="masv" placeholder="VD: 21IT001" />
                            <button type="submit" class="btn-submit"><i class="fa fa-search"></i> Tìm theo mã SV</button>
                        </form>
                    </div>
                    <div class="search-tab" id="tab-hoten">
                        <form action="/chunhiem/tim-gvcn">
                            <input class="form-control" type="text" name="hoten" placeholder="VD: Nguyễn Văn" />
                            <button type="submit" class="btn-submit"><i class="fa fa-search"></i> Tìm theo họ tên</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Warning Modal --}}
    <div class="modal fade warn-modal" id="warnModal" role="dialog">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4><i class="fa fa-exclamation-triangle"></i> <span id="warnModalTitle"></span></h4>
                </div>
                <div class="modal-body" id="warnModalBody"></div>
            </div>
        </div>
    </div>

    {{-- Data --}}
    <?php
        $stt = 0;
        $total = 0;
        $sv = DB::select("SELECT a.*, b.lopsh_id, b.hodem, b.ten, c.nambatdau, c.namketthuc FROM table_hocvu_ketqua AS a, table_sinhvien AS b, table_namhoc_hocky AS c WHERE a.masv = b.masv AND a.namhoc = c.id ORDER BY a.namhoc, a.hocky");
        $cardData = [];

        foreach ($lopsh as $item) {
            $lydo = "";
            $sv_khongconhoc = 0;
            $warnHtml = "";
            $ar = [];
            $i = 0;
            foreach ($sv as $s) {
                if ($s->lopsh_id == $item['id']) {
                    if (!in_array($s->masv, $ar)) {
                        $ar[] = $s->masv;
                        $i++;
                        $sv_khongconhoc++;
                        $lydo .= "<div style='margin-bottom:3px;'><b>{$s->hodem} {$s->ten}</b> — {$s->status} <small>(HK{$s->hocky} {$s->nambatdau}-{$s->namketthuc})</small></div>";
                        $warnHtml .= "<div class='sv-warn-item'><b>{$i}. {$s->hodem} {$s->ten}</b> ({$s->masv})<br><small>{$s->status} — {$s->description} (HK{$s->hocky} {$s->nambatdau}-{$s->namketthuc})</small></div>";
                    }
                }
            }

            $svs = DB::select("SELECT COUNT(*) AS count FROM table_sinhvien WHERE lopsh_id = ?", [$item['id']]);
            $gv = DB::select("SELECT a.*, b.* FROM table_giangvien AS a, table_lopsh AS b WHERE a.id = b.gv_id AND b.id = ?", [$item['id']]);

            if (count($svs) == 0) continue;
            $svCount = $svs[0]->count ?? 0;
            if ($svCount == 0) continue;

            $tonglop = $svCount - $sv_khongconhoc;
            $total += $tonglop;
            $stt++;

            $gvName = (count($gv) > 0) ? ($gv[0]->hodem . ' ' . $gv[0]->ten) : 'Chưa phân công';
            $gvPhone = (count($gv) > 0 && !empty($gv[0]->phone)) ? $gv[0]->phone : '—';

            $cardData[] = [
                'item' => $item,
                'stt' => $stt,
                'tonglop' => $tonglop,
                'svCount' => $svCount,
                'sv_khongconhoc' => $sv_khongconhoc,
                'gvName' => $gvName,
                'gvPhone' => $gvPhone,
                'lydo' => $lydo,
                'warnHtml' => $warnHtml,
            ];
        }
        $emailadmin = session('emailadmin');
        $emailctsv = session('emailctsv');
    ?>

    {{-- Hidden warn data --}}
    @foreach($cardData as $cd)
        @if($cd['sv_khongconhoc'] > 0)
            <div id="warnData-{{ $cd['item']['id'] }}" style="display:none">{!! $cd['warnHtml'] !!}</div>
        @endif
    @endforeach

    {{-- ====== CARD VIEW ====== --}}
    <div class="lsh-grid" id="viewCard">
        @foreach($cardData as $cd)
        <div class="lsh-card lsh-item" data-search="{{ strtolower($cd['item']['tenlop'] . ' ' . $cd['gvName']) }}">
            <div class="lsh-card-header">
                <span class="class-name">{{ $cd['item']['tenlop'] }}</span>
                <span class="student-count">{{ $cd['tonglop'] }} SV</span>
            </div>
            <div class="lsh-card-body">
                <div class="lsh-info-row"><i class="fa fa-user"></i> GVCN: <strong>{{ $cd['gvName'] }}</strong></div>
                <div class="lsh-info-row"><i class="fa fa-phone"></i> {{ $cd['gvPhone'] }}</div>
                <div class="lsh-info-row">
                    <i class="fa fa-users"></i> {{ $cd['svCount'] }} tổng | {{ $cd['tonglop'] }} còn học
                    @if($cd['sv_khongconhoc'] > 0)
                        | <span style="color:#dc2626;cursor:pointer;" onclick="showWarn('{{ $cd['item']['tenlop'] }}', {{ $cd['item']['id'] }})">⚠ {{ $cd['sv_khongconhoc'] }} cảnh báo</span>
                    @endif
                </div>
                @if($cd['lydo'] != '')
                    <div class="lsh-warning-section">{!! $cd['lydo'] !!}</div>
                @endif
            </div>
            <div class="lsh-card-footer">
                <div class="btn-group-lsh">
                    {{-- Primary: Core admin --}}
                    <a href="{!! URL::route('gvcn.getDSSVLSH', $cd['item']['id']) !!}" class="btn-sm btn-primary-c"><i class="fa fa-cog"></i> Quản lý</a>
                    @if($emailadmin || $emailctsv)
                        <a href="{!! URL::route('gvcn.doigvcn', $cd['item']['id']) !!}" class="btn-sm btn-primary-c"><i class="fa fa-exchange"></i> Đổi GVCN</a>
                    @endif
                    @if(session('emailctsv') != '')
                        <a href="/chunhiem/ban-can-su/{{ $cd['item']['id'] }}" class="btn-sm btn-primary-c"><i class="fa fa-star"></i> Ban CS</a>
                    @endif

                    {{-- Success: Học vụ --}}
                    <a href="/chunhiem/xet-hoc-vu/ky-hoc/{{ $cd['item']['id'] }}" class="btn-sm btn-success-c"><i class="fa fa-check-square"></i> Học vụ</a>
                    <a href="{!! URL::route('covanhoctap.getDangKyKhoiLuong', $cd['item']['id']) !!}" class="btn-sm btn-success-c"><i class="fa fa-bar-chart"></i> Khối lượng</a>

                    {{-- Warning: Tài chính --}}
                    <a href="/admincp/hoc-phi/thongkeNoHP?lopsh_id={{ $cd['item']['id'] }}" class="btn-sm btn-warning-c"><i class="fa fa-money"></i> Nợ HP</a>

                    {{-- Info: Giao tiếp --}}
                    <a href="{!! URL::route('gvcn.getDSSVLSH', $cd['item']['id']) !!}?mail=true" class="btn-sm btn-info-c"><i class="fa fa-envelope"></i> Email</a>

                    {{-- Secondary: Thông tin --}}
                    <a href="/chunhiem/lylich/{{ $cd['item']['id'] }}" class="btn-sm btn-secondary-c"><i class="fa fa-id-card"></i> Lý lịch</a>
                    <a href="/chunhiem/danh-sach-lop-excel/{{ $cd['item']['id'] }}" class="btn-sm btn-secondary-c"><i class="fa fa-file-excel-o"></i> Excel</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- ====== LIST VIEW ====== --}}
    <div class="lsh-list" id="viewList">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Lớp sinh hoạt</th>
                    <th>GVCN</th>
                    <th>SĐT</th>
                    <th>Tổng SV</th>
                    <th>Còn học</th>
                    <th>Cảnh báo</th>
                    <th>Quản trị</th>
                    <th>Học vụ</th>
                    <th>Tài chính</th>
                    <th>Khác</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cardData as $cd)
                <tr class="lsh-item" data-search="{{ strtolower($cd['item']['tenlop'] . ' ' . $cd['gvName']) }}">
                    <td>{{ $cd['stt'] }}</td>
                    <td><strong>{{ $cd['item']['tenlop'] }}</strong></td>
                    <td>{{ $cd['gvName'] }}</td>
                    <td>{{ $cd['gvPhone'] }}</td>
                    <td style="text-align:center;">{{ $cd['svCount'] }}</td>
                    <td style="text-align:center;">{{ $cd['tonglop'] }}</td>
                    <td style="text-align:center;">
                        @if($cd['sv_khongconhoc'] > 0)
                            <span class="badge-warn" onclick="showWarn('{{ $cd['item']['tenlop'] }}', {{ $cd['item']['id'] }})">⚠ {{ $cd['sv_khongconhoc'] }}</span>
                        @else
                            <span style="color:#94a3b8;">—</span>
                        @endif
                    </td>
                    <td>
                        <a href="{!! URL::route('gvcn.getDSSVLSH', $cd['item']['id']) !!}" class="btn-sm-l btn-primary-c">Quản lý</a>
                        @if($emailadmin || $emailctsv)
                            <a href="{!! URL::route('gvcn.doigvcn', $cd['item']['id']) !!}" class="btn-sm-l btn-primary-c">Đổi GV</a>
                        @endif
                        @if(session('emailctsv') != '')
                            <a href="/chunhiem/ban-can-su/{{ $cd['item']['id'] }}" class="btn-sm-l btn-primary-c">Ban CS</a>
                        @endif
                    </td>
                    <td>
                        <a href="/chunhiem/xet-hoc-vu/ky-hoc/{{ $cd['item']['id'] }}" class="btn-sm-l btn-success-c">Học vụ</a>
                        <a href="{!! URL::route('covanhoctap.getDangKyKhoiLuong', $cd['item']['id']) !!}" class="btn-sm-l btn-success-c">KL</a>
                    </td>
                    <td>
                        <a href="/admincp/hoc-phi/thongkeNoHP?lopsh_id={{ $cd['item']['id'] }}" class="btn-sm-l btn-warning-c">Nợ HP</a>
                    </td>
                    <td>
                        <a href="{!! URL::route('gvcn.getDSSVLSH', $cd['item']['id']) !!}?mail=true" class="btn-sm-l btn-info-c">Email</a>
                        <a href="/chunhiem/lylich/{{ $cd['item']['id'] }}" class="btn-sm-l btn-secondary-c">Lý lịch</a>
                        <a href="/chunhiem/danh-sach-lop-excel/{{ $cd['item']['id'] }}" class="btn-sm-l btn-secondary-c">Excel</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="lsh-total-bar">
        <i class="fa fa-check-circle"></i>
        <span>Tổng cộng: {{ $total }} sinh viên</span>
    </div>
</div>

<script>
function showView(type) {
    var $card = document.getElementById('viewCard');
    var $list = document.getElementById('viewList');
    var btns = document.querySelectorAll('.view-toggle button');
    if (type === 'list') {
        $card.style.display = 'none';
        $list.style.display = 'block';
        btns[0].classList.remove('active');
        btns[1].classList.add('active');
    } else {
        $card.style.display = 'grid';
        $list.style.display = 'none';
        btns[0].classList.add('active');
        btns[1].classList.remove('active');
    }
}

function switchTab(tab) {
    document.querySelectorAll('.search-tab').forEach(function(el){ el.classList.remove('active'); });
    document.querySelectorAll('.tab-btns button').forEach(function(el){ el.classList.remove('active'); });
    document.getElementById('tab-' + tab).classList.add('active');
    if (tab === 'masv') document.querySelectorAll('.tab-btns button')[0].classList.add('active');
    else document.querySelectorAll('.tab-btns button')[1].classList.add('active');
}

function showWarn(className, classId) {
    var html = document.getElementById('warnData-' + classId);
    if (html) {
        document.getElementById('warnModalTitle').textContent = 'Cảnh báo học vụ — ' + className;
        document.getElementById('warnModalBody').innerHTML = html.innerHTML;
        $('#warnModal').modal('show');
    }
}

$(document).ready(function(){
    var $cards = $('.lsh-card.lsh-item');
    var $rows = $('tr.lsh-item');
    var totalCards = $cards.length;
    $('#lshResultCount').text(totalCards + ' lớp');

    $('#lshQuickSearch').on('input', function(){
        var q = $(this).val().toLowerCase().trim();
        var visible = 0;
        $cards.each(function(){
            var match = !q || $(this).data('search').indexOf(q) >= 0;
            $(this).toggle(match);
            if (match) visible++;
        });
        $rows.each(function(){
            var match = !q || $(this).data('search').indexOf(q) >= 0;
            $(this).toggle(match);
        });
        $('#lshResultCount').text(visible + '/' + totalCards + ' lớp');
    });
});
</script>
@stop