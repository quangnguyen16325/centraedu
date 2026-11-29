@php $stt = 1; @endphp
<table class="class-table" id="{{ $tableId }}">
    <thead>
        <tr>
            <th class="stt">STT</th>
            <th>Lớp học phần</th>
            <th>SL</th>
            <th>Giảng viên</th>
            <th>TKB</th>
            <th>Điểm danh</th>
            <th>Tình trạng</th>
        </tr>
    </thead>
    <tbody>
        @php $hasRows = false; @endphp
        @foreach($items as $item)
        @php
            $itemId = is_object($item) ? $item->id : $item['id'];
            $itemThu = is_object($item) ? $item->thu : ($item['thu'] ?? '');
            $itemTuan = is_object($item) ? $item->tuan : ($item['tuan'] ?? '');
            $itemTenlop = is_object($item) ? $item->tenlop : ($item['tenlop'] ?? '');
            $itemChucdanh = is_object($item) ? $item->chucdanh : ($item['chucdanh'] ?? '');
            $itemHodem = is_object($item) ? $item->hodem : ($item['hodem'] ?? '');
            $itemTen = is_object($item) ? $item->ten : ($item['ten'] ?? '');
            $itemPhong = is_object($item) ? $item->phong : ($item['phong'] ?? '');
            $itemTiet = is_object($item) ? $item->tiet : ($item['tiet'] ?? '');
            $soluong = DB::select("SELECT COUNT(*) AS soluong FROM table_svlophocphan WHERE idlop = " . (int)$itemId);
            $soluong = $soluong[0]->soluong;

            // Week skip logic
            $skipItem = false;
            $down = -1;
            $tuanhientai2 = $tuanhientai;
            try {
                $dayOffset = ['Hai'=>1,'Ba'=>2,'Tư'=>3,'Năm'=>4,'Sáu'=>5,'Bảy'=>6];
                if (isset($dayOffset[$itemThu]) && date('w') < $dayOffset[$itemThu]) {
                    $tuanhientai2 = (int)$tuanhientai - 1;
                }
                $ahientai = explode("," . $tuanhientai2 . ",", $itemTuan);
                $itemTuanConverted = Helper::convert_tuan($itemTuan);
                if (is_object($item)) $item->tuan = $itemTuanConverted;
                else $item['tuan'] = $itemTuanConverted;

                if (strpos("," . $itemTuanConverted . ",", "," . $tuanhientai . ",") === false) {
                    $skipItem = true;
                }

                // Calculate remaining weeks
                if (count($ahientai) > 1) {
                    $aaa = explode(",", $ahientai[1]);
                    $down = count($aaa);
                } else {
                    $last = explode(",", $itemTuan);
                    $down = (int)$last[count($last) - 1] - (int)$tuanhientai2;
                }
                if ($down == 0) {
                    $tuanhientai2++;
                    $ahientai = explode($tuanhientai2 . ",", $itemTuan);
                    if (count($ahientai) > 1) {
                        $aaa = explode(",", $ahientai[1]);
                        $down = count($aaa);
                    }
                }
            } catch (Exception $e) {}

            $isDone = isset($diemdanhIds[$itemId]) || isset($dayduIds[$itemId]);
        @endphp
        @if($skipItem) @continue @endif
        @php $hasRows = true; @endphp
        <tr>
            <td class="stt">{{ $stt++ }}</td>
            <td class="class-name">{!! $itemTenlop !!}</td>
            <td>{{ $soluong }}</td>
            <td class="gv-name">{{ $itemChucdanh }} {{ $itemHodem }} {{ $itemTen }}</td>
            <td title="{{ is_object($item) ? $item->tuan : ($item['tuan'] ?? '') }}">
                @if($itemPhong)<span class="badge-phong">{{ $itemPhong }}</span>@endif
                <span class="badge-tiet">{{ $itemTiet }}</span>
            </td>
            <td>
                @if($isDone)
                    <span class="status-done"><i class="fa fa-check-circle"></i> Đã ĐD</span>
                    <a href="/gv/diemdanh/{{ $itemId }}" class="btn btn-warning btn-detail" style="margin-left:4px">Chi tiết</a>
                @else
                    <a href="/gv/diemdanh/{{ $itemId }}" class="status-pending"><i class="fa fa-circle-o"></i> Chưa</a>
                @endif
            </td>
            <td>
                @if($down < 0)
                    <span class="status-ended"><i class="fa fa-check"></i> Đã kết thúc</span>
                @elseif($down == 0)
                    <span class="status-last"><i class="fa fa-exclamation-circle"></i> Tuần cuối</span>
                @elseif($down > 0)
                    <span class="status-remaining">Còn <strong>{{ $down }}</strong> tuần</span>
                @endif
            </td>
        </tr>
        @endforeach
        @if(!$hasRows)
        <tr><td colspan="7" class="empty-row"><i class="fa fa-inbox"></i> Không có lớp nào trong buổi này</td></tr>
        @endif
    </tbody>
</table>
