
<?php
// === DATA QUERIES ===
try {
    $danhsachchitiet = DB::select("SELECT noidung, ngaytao, hocphan_noidung_id FROM table_lophocphan_noidung WHERE lhp_id=? GROUP BY DATE(ngaytao) ORDER BY ngaytao", [$req->id]);
} catch (\Exception $e) {
    $danhsachchitiet = DB::select("SELECT noidung, ngaytao FROM table_lophocphan_noidung WHERE lhp_id=? GROUP BY DATE(ngaytao)", [$req->id]);
}

try {
    $noidung = DB::select("SELECT id, buoi, noidung_chuong FROM table_hocphan_noidung WHERE id_lhp = ? ORDER BY buoi", [$req->id]);
    if (count($noidung) == 0) {
        $noidung = DB::select("SELECT id, buoi, noidung_chuong FROM table_hocphan_noidung WHERE id_hocphan = ? ORDER BY buoi", [$req->id_hocphan]);
    }
} catch (\Exception $e) {
    $noidung = [];
}

// Build a map: buoi => taught history
$taughtMap = [];
$stt = 1;
foreach ($danhsachchitiet as $item) {
    $date2 = date_create($item->ngaytao);
    $ngaytao2 = date_format($date2, 'Y-m-d');
    $svvang2 = DB::select("SELECT id FROM table_diemdanh WHERE idlop=? AND DATE(ngaynghi) = ? AND trangthai = 0", [$req->id, $ngaytao2]);
    $taughtMap[$stt] = [
        'noidung' => $item->noidung,
        'ngaytao' => $item->ngaytao,
        'vang' => count($svvang2),
        'hocphan_noidung_id' => $item->hocphan_noidung_id ?? null,
    ];
    $stt++;
}

$totalBuoi = count($noidung);
$taughtCount = count($danhsachchitiet);
$hasSyllabus = ($totalBuoi > 0);

// Determine total rows: max of syllabus count and taught count, plus 1 for today's input
$totalRows = max($totalBuoi, $taughtCount);
$nextBuoi = $taughtCount + 1;
$today = date('d/m/Y');
?>

<div class="modal-body" style="padding:20px 24px">
  <input type="hidden" name="lhp_id" value="" />

  {{-- Stats bar --}}
  <div style="display:flex;gap:14px;margin-bottom:16px;flex-wrap:wrap">
    <?php if ($hasSyllabus) { ?>
    <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;padding:8px 14px;font-size:13px">
      📚 Đề cương: <strong style="color:#2563eb"><?php echo $totalBuoi; ?></strong> buổi
    </div>
    <?php } else { ?>
    <div style="background:#fef3c7;border:1px solid #fde68a;border-radius:8px;padding:8px 14px;font-size:13px">
      📚 Đề cương: <strong style="color:#d97706">Chưa có</strong>
    </div>
    <?php } ?>
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:8px 14px;font-size:13px">
      ✅ Đã dạy: <strong style="color:#16a34a"><?php echo $taughtCount; ?></strong> buổi
    </div>
    <div style="background:#fefce8;border:1px solid #fef08a;border-radius:8px;padding:8px 14px;font-size:13px">
      ⏭️ Buổi tiếp theo: <strong style="color:#d97706"><?php echo $nextBuoi; ?></strong>
    </div>
    <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:8px 14px;font-size:13px">
      📅 Hôm nay: <strong><?php echo $today; ?></strong>
    </div>
  </div>

  {{-- Data table --}}
  <div style="max-height:60vh;overflow-y:auto;border:1px solid #e2e8f0;border-radius:10px">
    <table class="table table-bordered" style="font-size:13px;margin:0">
      <thead>
        <tr style="background:#1e293b;color:#fff;position:sticky;top:0;z-index:2">
          <th style="width:50px;text-align:center;padding:10px 6px">Buổi</th>
          <th style="padding:10px 12px"><?php echo $hasSyllabus ? 'Nội dung đề cương' : 'Bài học chung'; ?></th>
          <th style="width:45%;padding:10px 12px">Lịch sử giảng dạy</th>
          <th style="width:50px;text-align:center;padding:10px 6px">Vắng</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($hasSyllabus) { ?>
          {{-- MODE 1: Has syllabus - show syllabus rows with inline taught history --}}
          <?php foreach ($noidung as $idx => $a) {
            $buoiNum = $idx + 1;
            $taught = $taughtMap[$buoiNum] ?? null;
            $isCurrent = ($buoiNum == $nextBuoi);
            $isPast = ($buoiNum < $nextBuoi);
            $isFuture = ($buoiNum > $nextBuoi);

            $rowBg = '';
            if ($isCurrent) $rowBg = 'background:#eff6ff;';
            elseif ($isPast) $rowBg = 'background:#f0fdf4;';
            else $rowBg = 'background:#fafafa;';
          ?>
          <tr style="<?php echo $rowBg; ?><?php if ($isCurrent) echo 'border:2px solid #3b82f6;'; ?>">
            <td style="text-align:center;font-weight:700;vertical-align:top;padding:10px 6px">
              <div style="background:<?php echo $isPast ? '#059669' : ($isCurrent ? '#3b82f6' : '#94a3b8'); ?>;color:#fff;width:28px;height:28px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:12px">
                <?php echo $buoiNum; ?>
              </div>
              <?php if ($isCurrent) { ?>
              <div style="font-size:9px;color:#3b82f6;font-weight:600;margin-top:3px">HÔM NAY</div>
              <?php } ?>
            </td>
            <td style="vertical-align:top;padding:10px 12px;line-height:1.5;color:#334155">
              <?php echo nl2br(e($a->noidung_chuong)); ?>
              <?php if ($isCurrent) { ?>
              <div style="margin-top:6px">
                <button type="button" class="btn btn-default btn-xs" style="font-size:10px;border-radius:4px" onclick="copyToInput(this)" data-content="<?php echo htmlspecialchars($a->noidung_chuong, ENT_QUOTES); ?>">
                  📋 Copy sang nội dung giảng dạy
                </button>
              </div>
              <?php } ?>
            </td>
            <td style="vertical-align:top;padding:10px 12px">
              <?php if ($isCurrent) { ?>
                <div style="background:#fff;border:2px solid #3b82f6;border-radius:8px;padding:10px;box-shadow:0 0 0 3px rgba(59,130,246,0.1)">
                  <div style="font-size:10px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;color:#3b82f6;margin-bottom:6px">
                    ✏️ Nhập nội dung giảng dạy hôm nay
                  </div>
                  <input type="text" name="noidung" required
                    class="form-control" style="border:1px solid #e2e8f0;border-radius:6px;font-size:13px;padding:8px 10px"
                    placeholder="Nhập nội dung hoặc copy từ đề cương bên trái..."
                    autocomplete="off">
                  <input type="hidden" name="hocphan_noidung_id" value="<?php echo $a->id; ?>">
                </div>
              <?php } elseif ($taught) { ?>
                <div style="font-size:12px;color:#334155;line-height:1.5">
                  <?php echo nl2br(e($taught['noidung'])); ?>
                </div>
                <div style="font-size:10px;color:#94a3b8;margin-top:4px">
                  <i class="fa fa-calendar"></i> <?php echo date('d/m/Y', strtotime($taught['ngaytao'])); ?>
                </div>
              <?php } else { ?>
                <span style="color:#cbd5e1;font-size:12px;font-style:italic">— Chưa giảng dạy</span>
              <?php } ?>
            </td>
            <td style="text-align:center;vertical-align:top;padding:10px 6px">
              <?php if ($taught) {
                if ($taught['vang'] == 0) echo '<span style="color:#059669;font-weight:600">0</span>';
                else echo '<span style="color:#dc2626;font-weight:600">'.$taught['vang'].'</span>';
              } else echo '<span style="color:#cbd5e1">—</span>'; ?>
            </td>
          </tr>
          <?php } ?>

        <?php } else { ?>
          {{-- MODE 2: No syllabus - show taught history from table_lophocphan_noidung as main rows --}}
          <?php $histStt = 1; ?>
          <?php foreach ($danhsachchitiet as $item) {
            $date3 = date_create($item->ngaytao);
            $ngaytao3 = date_format($date3, 'Y-m-d');
            $svvang3 = DB::select("SELECT id FROM table_diemdanh WHERE idlop=? AND DATE(ngaynghi) = ? AND trangthai = 0", [$req->id, $ngaytao3]);
            $vangCount = count($svvang3);
          ?>
          <tr style="background:#f0fdf4;">
            <td style="text-align:center;font-weight:700;vertical-align:top;padding:10px 6px">
              <div style="background:#059669;color:#fff;width:28px;height:28px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:12px">
                <?php echo $histStt; ?>
              </div>
            </td>
            <td style="vertical-align:top;padding:10px 12px;color:#94a3b8;font-style:italic;font-size:12px">
              Chưa có
            </td>
            <td style="vertical-align:top;padding:10px 12px">
              <div style="font-size:12px;color:#334155;line-height:1.5">
                <?php echo nl2br(e($item->noidung)); ?>
              </div>
              <div style="font-size:10px;color:#94a3b8;margin-top:4px">
                <i class="fa fa-calendar"></i> <?php echo date('d/m/Y', strtotime($item->ngaytao)); ?>
              </div>
            </td>
            <td style="text-align:center;vertical-align:top;padding:10px 6px">
              <?php if ($vangCount == 0) echo '<span style="color:#059669;font-weight:600">0</span>';
              else echo '<span style="color:#dc2626;font-weight:600">'.$vangCount.'</span>'; ?>
            </td>
          </tr>
          <?php $histStt++; } ?>

          {{-- New entry row for today --}}
          <tr style="background:#eff6ff;border:2px solid #3b82f6;">
            <td style="text-align:center;font-weight:700;vertical-align:top;padding:10px 6px">
              <div style="background:#3b82f6;color:#fff;width:28px;height:28px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:12px">
                <?php echo $nextBuoi; ?>
              </div>
              <div style="font-size:9px;color:#3b82f6;font-weight:600;margin-top:3px">HÔM NAY</div>
            </td>
            <td style="vertical-align:top;padding:10px 12px;color:#94a3b8;font-style:italic;font-size:12px">
              Chưa có
            </td>
            <td style="vertical-align:top;padding:10px 12px">
              <div style="background:#fff;border:2px solid #3b82f6;border-radius:8px;padding:10px;box-shadow:0 0 0 3px rgba(59,130,246,0.1)">
                <div style="font-size:10px;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;color:#3b82f6;margin-bottom:6px">
                  ✏️ Nhập nội dung giảng dạy hôm nay
                </div>
                <input type="text" name="noidung" required
                  class="form-control" style="border:1px solid #e2e8f0;border-radius:6px;font-size:13px;padding:8px 10px"
                  placeholder="Nhập nội dung bài học hôm nay..."
                  autocomplete="off">
                <input type="hidden" name="hocphan_noidung_id" value="">
              </div>
            </td>
            <td style="text-align:center;vertical-align:top;padding:10px 6px">
              <span style="color:#cbd5e1">—</span>
            </td>
          </tr>

          <?php if ($taughtCount == 0) { ?>
          {{-- Empty state message if no records at all --}}
          <tr>
            <td colspan="4" style="text-align:center;color:#94a3b8;padding:16px;font-size:12px;background:#fafafa">
              <?php echo $req->id_hocphan == 166 ? "Chưa có buổi sinh hoạt nào" : "Chưa có bài học nào — nhập nội dung ở trên";?>
            </td>
          </tr>
          <?php } ?>

        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<script>
function copyToInput(btn) {
  var content = btn.getAttribute('data-content');
  var input = document.querySelector('input[name="noidung"]');
  if (input) { input.value = content; input.focus(); }
}
// Auto-scroll to current buoi row
$(document).ready(function() {
  var currentRow = document.querySelector('tr[style*="border:2px solid #3b82f6"]');
  if (currentRow) {
    currentRow.scrollIntoView({behavior:'smooth', block:'center'});
  }
});
</script>