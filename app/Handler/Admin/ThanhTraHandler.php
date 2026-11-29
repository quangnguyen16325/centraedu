<?php

namespace App\Handler\Admin;

use App\Handler\BaseHandler;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use App\Service\Admin\AcademicYearService;
use App\DTO\Admin\Audit\InspectionFilterDTO;
use App\DTO\Admin\Audit\ViolationDTO;

class ThanhTraHandler extends BaseHandler
{
    private AcademicYearService $academicYearService;

    public function __construct(AcademicYearService $academicYearService)
    {
        $this->academicYearService = $academicYearService;
    }

    private static $excludedHocphan = [33, 18, 8, 63, 50];

    private static $dayMap = [
        'Mon' => 'Hai',
        'Tue' => 'Ba',
        'Wed' => 'Tư',
        'Thu' => 'Năm',
        'Fri' => 'Sáu',
        'Sat' => 'Bảy',
        'Sun' => 'Chủ nhật',
    ];

    /**
     * Translate English day abbreviation to Vietnamese
     */
    public function translateDay(string $engDay): string
    {
        return self::$dayMap[$engDay] ?? $engDay;
    }

    /**
     * Calculate current teaching week
     */
    public function getCurrentWeek(): int
    {
        return \App\Helpers\NamHocHelper::getCurrentWeek();
    }

    /**
     * Get schedule for a given day with inspection data
     */
    public function getScheduleData(InspectionFilterDTO $dto): array
    {
        if ($dto->today) {
            $current = $dto->today;
            $todayEng = date('D', strtotime($current));
            $currentDateArr = explode('-', $current);

            $currentDate = (3 === count($currentDateArr))
                ? $currentDateArr[2] . '/' . $currentDateArr[1] . '/' . $currentDateArr[0]
                : date('Y-m-d');
        } else {
            $now = getdate();
            $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];
            $todayEng = date('D');
        }

        $today = $this->translateDay($todayEng);
        $tuanhientai = $dto->tuan ?? $this->getCurrentWeek();

        $nhHienhanh = $this->academicYearService->getCurrentAcademicYear();

        $selectCols = ['table_lophocphan.id_elearning', 'table_lophocphan.id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'chucdanh', 'hodem', 'ten'];

        $baseQuery = function ($hocky) use ($nhHienhanh, $today, $selectCols) {
            return DB::table('table_lophocphan')
                ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
                ->where('table_lophocphan.hocky', $hocky)
                ->where('table_lophocphan.namhoc', ($nhHienhanh->id ?? null))
                ->where('table_lophocphan.thu', $today)
                ->whereNotIn('table_lophocphan.id_hocphan', self::$excludedHocphan)
                ->orderBy('tiet')
                ->select($selectCols)->get();
        };

        $dsLophp = $baseQuery(($nhHienhanh->hocky ?? null));

        // Merge adjacent semester data if necessary
        if (1 == ($nhHienhanh->hocky ?? null) && $tuanhientai >= 21) {
            $dsLophp = $dsLophp->merge($baseQuery(1));
        }

        if (2 == ($nhHienhanh->hocky ?? null)) {
            $dsLophp = $dsLophp->merge($baseQuery(3));
        }

        // Make-up class data
        $baobu2 = DB::select('SELECT DISTINCT(a.tenlop), b.id AS bid, a.id, c.chucdanh, c.hodem, a.phong AS tenphong, a.tiet, c.ten, b.ngaybaobu, DATE(b.ngaybaobu) AS ngay, d.tenphong, b.tiet, a.tuan, a.thu FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_phong AS d WHERE a.id = b.id_lhp AND a.id_gv = c.id AND d.id = b.phong AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 AND DATE(b.ngaybaobu) = ? ORDER BY ngaybaobu DESC', [($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null), $currentDate]);

        // Merge semester 2 make-up classes
        if (2 == ($nhHienhanh->hocky ?? null) && $tuanhientai <= 25) {
            $dsLophp2 = $baseQuery(1);

            if (null != $dsLophp) {
                $dsLophp = $dsLophp->merge($dsLophp2);
            }
        }

        $arrayId = [];

        foreach ($baobu2 as $b) {
            $b->thu = $today;
            $b->tuan = $tuanhientai;
            $b->phong = $b->tenphong;
            $b->tiet = str_replace('-', '->', $b->tiet);

            if (!in_array($b->bid, $arrayId)) {
                $b->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> HỌC BÙ " . $b->tenlop;
                $arrayId[] = $b->bid;
                $dsLophp[] = $b;
            }
        }

        // Thesis defense data
        $doan = DB::select('SELECT DISTINCT(c.tenphong) AS phong, a.ten, a.id, b.ten AS bten, ? AS tuan, a.tiet FROM table_doan_hoidong AS a, table_doan_dot AS b, table_phong AS c WHERE a.dot_id = b.id AND a.phong_id = c.id AND b.namhoc = ? AND b.hocky = ? AND DATE(a.ngaybatdau) = ?', [$tuanhientai, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null), $currentDate]);

        foreach ($doan as $b) {
            $b->chucdanh = '';
            $b->hodem = '';
            $b->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> <b>BẢO VỆ</b> " . $b->bten;
            $b->thu = $today;
            $b->tuan = $tuanhientai;
            $b->phong = $b->phong;
            $dsLophp[] = $b;
        }

        // Attendance check data
        $isdiemdanh = DB::table('table_lophocphan')
            ->join('table_diemdanh', 'table_diemdanh.idlop', '=', 'table_lophocphan.id')
            ->whereDate('table_diemdanh.ngaynghi', $currentDate)
            ->groupBy('table_lophocphan.id')
            ->select('table_lophocphan.id')->get();

        $isdaydu = DB::table('table_lophocphan')
            ->join('table_diemdanh', 'table_diemdanh.idlop', '=', 'table_lophocphan.id')
            ->whereDate('table_diemdanh.ngaynghi', $currentDate)
            ->where('table_diemdanh.trangthai', '1')
            ->groupBy('table_lophocphan.id')
            ->select('table_lophocphan.id')->get();

        // ---------------------------------------------------------
        // Pre-loaded data for Blade template loops (moved from login.blade.php)
        // ---------------------------------------------------------

        // Compute date for SQL queries (fixing SQL injection from original blade code)
        $datenow = date('Y-m-d');

        if ($dto->today) {
            $temp = explode('-', htmlspecialchars($dto->today));

            if (count($temp) > 2) {
                $datenow = (int)$temp[2] . '-' . (int)$temp[1] . '-' . (int)$temp[0];
            }
        }

        // 1. Bao nghi & Bao bu queries
        $baonghi = DB::select('SELECT DISTINCT(a.tenlop), a.id, b.id AS bid, b.lydo, c.chucdanh, c.hodem, c.ten, a.phong, a.tiet, b.ngaybaonghi FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND b.huy = 0 AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 AND DATE(b.ngaybaonghi) = ? ORDER BY b.ngaybaonghi DESC', [($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null), $datenow]);
        $baobu = DB::select('SELECT DISTINCT(a.tenlop), b.id AS bid, b.thoidiembaobu, a.id, c.chucdanh, c.hodem, c.ten, a.phong, a.tiet, b.ngaybaobu, d.tenphong, b.tiet FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_phong AS d WHERE a.id = b.id_lhp AND a.id_gv = c.id AND d.id = b.phong AND b.huy = 0 AND a.namhoc = ? AND a.hocky = ? AND DATE(b.ngaybaobu) = ? ORDER BY ngaybaobu DESC', [($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null), $datenow]);

        if (2 == ($nhHienhanh->hocky ?? null) && $tuanhientai <= 28) {
            $baonghi2 = DB::select('SELECT DISTINCT(a.tenlop), a.id, b.id AS bid, b.lydo, c.chucdanh, c.hodem, c.ten, a.phong, a.tiet, b.ngaybaonghi FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND b.huy = 0 AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 AND DATE(b.ngaybaonghi) = ?  ORDER BY b.ngaybaonghi DESC', [($nhHienhanh->id ?? null), 1, $datenow]);
            $baonghi = array_merge($baonghi2, $baonghi);
            $baobu2 = DB::select('SELECT DISTINCT(a.tenlop), b.id AS bid, b.thoidiembaobu, a.id, c.chucdanh, c.hodem, c.ten, a.phong, a.tiet, b.ngaybaobu, d.tenphong, b.tiet FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_phong AS d WHERE a.id = b.id_lhp AND a.id_gv = c.id AND d.id = b.phong AND b.huy = 0 AND a.namhoc = ? AND a.hocky = ? AND DATE(b.ngaybaobu) = ? ORDER BY ngaybaobu DESC', [($nhHienhanh->id ?? null), 1, $datenow]);
            $baobu = array_merge($baobu2, $baobu);
        }

        // 2. Pre-load Lophocphan content coverage map (noidungMap) to avoid N+1 queries
        $lopIds = [];

        foreach ($dsLophp as $item) {
            if (isset($item->id)) {
                $lopIds[] = $item->id;
            }
        }
        $lopIds = array_unique($lopIds);

        $noidungMap = [];

        if (!empty($lopIds)) {
            $placeholders = implode(',', array_fill(0, count($lopIds), '?'));
            $noidungData = DB::select("SELECT * FROM table_lophocphan_noidung WHERE lhp_id IN ($placeholders)", $lopIds);

            foreach ($noidungData as $row) {
                // The view just needs to know if any record exists and optionally its content/date, save the first matching
                if (!isset($noidungMap[$row->lhp_id])) {
                    $noidungMap[$row->lhp_id] = $row;
                }
            }
        }

        // 3. Pre-load Thanh tra violations (thanhtraMap) to avoid N+1 queries
        $todayStr = '';

        if ($dto->today) {
            $todayParam = $dto->today;
            $nam = substr($todayParam, 6, 4);
            $thang = substr($todayParam, 3, 2);
            $ngay = substr($todayParam, 0, 2);
            $todayStr = $nam . '-' . $thang . '-' . $ngay;
        }
        $ngaynghi = $todayStr ? $todayStr : substr(Carbon::now(), 0, 10);

        $thanhtraMap = [];
        // Fetching all violations for the specific day
        $thanhtraData = DB::select('SELECT * FROM table_thanhtra WHERE ngayvipham = ?', [$ngaynghi]);

        foreach ($thanhtraData as $row) {
            // Index by idlop and tietvipham
            $thanhtraMap[$row->idlop][$row->tietvipham] = $row;
        }

        return compact('dsLophp', 'nhHienhanh', 'isdiemdanh', 'isdaydu', 'today', 'baonghi', 'baobu', 'noidungMap', 'ngaynghi', 'thanhtraMap');
    }

    /**
     * Handle file upload for violation evidence
     */
    public function handleFileUpload($file): string
    {
        $fileType = $file->getClientOriginalExtension();

        if (!in_array(strtolower($fileType), ['jpg', 'gif', 'png'])) {
            return '';
        }

        $year = date('Y');
        $month = date('m');
        $filename = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), '-') . '.' . $fileType;

        $path = $file->storeAs('uploads/' . $year . '/' . $month, $filename, 'r2');
        /** @var \Illuminate\Filesystem\FilesystemAdapter $r2Disk */
        $r2Disk = \Illuminate\Support\Facades\Storage::disk('r2');
        $url = $r2Disk->url($path);

        return $url . '||';
    }

    /**
     * Save violation record and optionally send notifications
     */
    public function saveViolation(ViolationDTO $dto): void
    {
        $thoigian = Carbon::now();

        DB::table('table_thanhtra')->insert([
            'idlop' => $dto->idlop,
            'loai' => $dto->loai,
            'mota' => $dto->mota,
            'minhchung' => $dto->minhchung,
            'ngayvipham' => $dto->ngayvipham,
            'tietvipham' => $dto->tietvipham,
            'thoigian' => $thoigian,
        ]);

        if (3 == $dto->loai || 2 == $dto->loai) {
            $thanhtraId = DB::table('table_thanhtra')->orderBy('id', 'DESC')->value('id');

            if (null == session()->get('emailadmin')) {
                DB::table('table_baonghi')->insert([
                    'id_lhp' => $dto->idlop,
                    'ngaybaonghi' => $thoigian,
                    'thoidiembaonghi' => date('Y-m-d h:m:s'),
                    'lydo' => $dto->mota,
                    'thanhtra_id' => $thanhtraId,
                ]);
            } else {
                $info = DB::table('table_lophocphan')->where('id', $dto->idlop)->first();

                if (!$info) {
                    return;
                }
                $tenhocphan = $info->tenlop;

                $eGV = DB::select('SELECT DISTINCT(b.email) AS email, b.chucdanh, b.hodem, b.ten FROM table_svlophocphan AS a, table_giangvien AS b, table_lophocphan AS C WHERE a.idlop = c.id AND c.id_gv = b.id AND a.idlop = ?', [$dto->idlop]);

                if (empty($eGV)) {
                    return;
                }
                $emailgv = $eGV[0]->email;
                $ten = $eGV[0]->chucdanh . ' ' . $eGV[0]->hodem . ' ' . $eGV[0]->ten;

                $listemail = DB::select('SELECT b.email FROM table_svlophocphan AS a, table_sinhvien AS b WHERE a.masv = b.masv AND a.idlop = ?', [$dto->idlop]);

                DB::table('table_baonghi')->insert([
                    'id_lhp' => $dto->idlop,
                    'ngaybaonghi' => $thoigian,
                    'thoidiembaonghi' => date('Y-m-d h:m:s'),
                    'lydo' => $dto->mota,
                    'thanhtra_id' => $thanhtraId,
                    'daotao_nhandon' => 1,
                ]);

                $text = 'Hệ thống quản lý đào tạo thông báo:<br/><br/>Hệ thống ghi nhận GV <b>' . $ten . '</b> báo nghỉ lớp học phần <b>' . $tenhocphan . '</b>.<br/>Thông tin cụ thể như sau:<br/><br/>- Thời gian nghỉ: ' . $dto->ngayvipham . '<br/>- Lý do: ' . $dto->mota . '<br/> <br/> Đây là email tự động, vui lòng không phản hồi lại email này.';
                $subject = '[Hệ thống quản lý đào tạo] Báo nghỉ đột xuất học phần ' . $tenhocphan . ' ngày ' . $dto->ngayvipham;

                $to = [];

                foreach ($listemail as $e) {
                    if ('' != trim($e->email)) {
                        $to[] = $e->email;
                    }
                }
                $cc = [$emailgv, 'daotao@vku.udn.vn', 'thanhtraphapche@vku.udn.vn'];

                try {
                    if (\App\Helpers\EmailHelper::send($to, $subject, $text, $cc)) {
                        Session::flash('flash_message', 'Đã ghi nhận báo nghỉ của thầy cô và thông báo email cho Lớp học phần ' . $tenhocphan);
                    } else {
                        Session::flash('flash_message', 'Đã ghi nhận báo nghỉ của thầy cô Lớp học phần ' . $tenhocphan);
                    }
                } catch (\Exception $e) {
                    try {
                        \App\Helpers\EmailHelper::sendErrorNotification($e, 'ThanhTraHandler::saveViolation');
                    } catch (\Exception $inner) {
                        \Illuminate\Support\Facades\Log::error('Failed to send error notification: ' . $inner->getMessage());
                    }
                    Session::flash('flash_message', 'Đã ghi nhận báo nghỉ (Lỗi gửi email: ' . $e->getMessage() . ')');
                }
            }
        }
    }

    /**
     * Delete a violation record
     */
    public function deleteViolation(int $id): void
    {
        DB::table('table_thanhtra')->where('id', $id)->delete();
    }
}
