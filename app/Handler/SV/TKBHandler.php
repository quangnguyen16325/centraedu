<?php

namespace App\Handler\SV;

use App\DTO\SV\TKBScheduleQueryDTO;
use App\Helpers\CacheHelper;
use App\Helpers\Helper;
use App\Helpers\NamHocHelper;
use App\Repository\Center\CenterLeadRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TKBHandler
{
    public function __construct(
        private readonly CenterLeadRepository $leadRepository
    ) {
    }

    /**
     * Get system options from config.
     */
    public function getOptions()
    {
        if (!CacheHelper::exists('config/option.json')) {
            return [];
        }

        return CacheHelper::get('config/option.json');
    }

    /**
     * Get academic processing (dismissal/suspension) list.
     */
    public function getXuLyHocVu()
    {
        if (!CacheHelper::exists('config/xulyhocvu.json')) {
            return [];
        }

        return CacheHelper::get('config/xulyhocvu.json');
    }

    /**
     * Handle redirect logic when student is not found in VKU database.
     *
     * @param string $email
     *
     * @return string
     */
    public function handleNonVkuStudentRedirect(string $email): string
    {
        $centerSv = $this->leadRepository->findCenterStudentByEmail($email);

        if ($centerSv) {
            session()->put('masv', $centerSv->masv);
            session()->put('is_center_sv', true);
            session()->put('hodem_sv', $centerSv->hodem ?? '');
            session()->put('ten_sv', $centerSv->ten ?? '');

            return '/center/hocvien';
        }

        session()->put('email', null);

        return '/sv/';
    }

    /**
     * Prepare TKB view data for student.
     *
     * @param Request $req
     * @param array $ttSv
     *
     * @return array
     */
    public function prepareTkbViewData(Request $req, array $ttSv): array
    {
        $option = $this->getOptions();

        if ($option && 1 == $option[0]->value1) {
            Helper::khaosat($option[0], $ttSv['masv']);
        }

        $masvHc = $this->getXuLyHocVu();

        foreach ($masvHc as $m) {
            if (strtoupper($req->masv ?? '') == $m[1]) {
                abort(403, 'Mã SV ' . $req->masv . ' đã bị xử lý học vụ.');
            }
        }

        $dto = TKBScheduleQueryDTO::fromRequest($req);
        $term = $this->applySessionOverrides($dto);

        $lophocphan = $this->getTKB($ttSv['masv'], $term['id'], $term['hocky']);

        if (2 == $term['hocky']) {
            $dsLophp2 = $this->getTKB($ttSv['masv'], $term['id'], 3);
            $lophocphan = $lophocphan->merge($dsLophp2);
        }

        $nhHienhanh2 = NamHocHelper::getPreferredNamHoc();
        $ngaybatdau2 = strtotime($nhHienhanh2->batdaunamhoc);
        $tuanhientai = NamHocHelper::getCurrentWeek(
            isset($_GET['tuan']) ? (int)$_GET['tuan'] : null
        );
        $tuanhientai2 = $tuanhientai;

        $ngaythu2 = gmdate('Y-m-d', $ngaybatdau2 + ($tuanhientai - 1) * 7 * 24 * 60 * 60 + 7 * 60 * 60);
        $ngaythu7 = gmdate('Y-m-d', $ngaybatdau2 + ($tuanhientai - 1) * 7 * 24 * 60 * 60 + 7 * 24 * 60 * 60 + 7 * 60 * 60);

        $baonghi2 = $this->getBaoNghi($term['id'], $term['hocky'], $ngaythu2, $ngaythu7);

        foreach ($baonghi2 as $b) {
            foreach ($lophocphan as $l) {
                if ($b->id == $l->id) {
                    $l->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> <span style='color:red'>NGHỈ HỌC</span> " . $l->tenlop;
                }
            }
        }

        $baobu2 = $this->getBaoBu($term['id'], $term['hocky'], $ngaythu2, $ngaythu7);
        $arrayId = [];

        foreach ($baobu2 as $b) {
            foreach ($lophocphan as $l) {
                if ($b->id == $l->id) {
                    $b->tiet = str_replace(['-', '->>'], '->', $b->tiet);
                    $b->lhp_id = '';
                    $b->masv = $l->masv;
                    $b->trangthai = $l->trangthai;
                    $b->tuan = (string)$tuanhientai2;
                    $b->phong = $b->tenphong;
                    $b->hocky = $b->hocky;

                    $weekday = strtolower(date('l', strtotime($b->ngay)));
                    $weekdays = ['monday' => 'Hai', 'tuesday' => 'Ba', 'wednesday' => 'Tư', 'thursday' => 'Năm', 'friday' => 'Sáu', 'saturday' => 'Bảy'];
                    $b->thu = $weekdays[$weekday] ?? 'CN';

                    if (!in_array($b->bid, $arrayId)) {
                        $arrayId[] = $b->bid;
                        $b->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> HỌC BÙ <br/>" . $b->tenlop;
                        $tenphong = $this->getPhongName($b->bid);

                        if ($tenphong) {
                            $b->phong = $tenphong;
                        }
                        $lophocphan[] = $b;
                    }
                }
            }
        }

        $miengiam = $this->getMienGiam($term['id'], $term['hocky']);
        $giahan = $this->getGiaHan($term['id'], $term['hocky']);

        $gvcovids_array = [];

        $namhoc = (object)$term;

        return compact('lophocphan', 'ttSv', 'namhoc', 'baonghi2', 'baobu2', 'miengiam', 'giahan', 'option', 'gvcovids_array');
    }

    /**
     * Standardize academic year and semester retrieval.
     */
    public function applySessionOverrides(?object $dto = null): array
    {
        $nhHienhanh = NamHocHelper::getPreferredNamHoc();
        $namhocId = $nhHienhanh->id ?? 1;
        $hocky = $nhHienhanh->hocky ?? 1;

        if ($dto) {
            if ($dto->academicYearId) {
                $namhocId = (int)$dto->academicYearId;
            }

            if ($dto->semester) {
                $hocky = (int)$dto->semester;
            }
        }

        return ['id' => $namhocId, 'hocky' => $hocky];
    }

    /**
     * Get TKB for a student in a specific semester.
     */
    public function getTKB(string $masv, int $namhocId, int $hocky)
    {
        $query = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', $namhocId)
            ->where('table_lophocphan.hocky', $hocky)
            ->select(
                'table_lophocphan.id',
                'table_lophocphan.id_hocphan',
                'table_lophocphan.tenlop',
                'table_lophocphan.lhp_id',
                'table_giangvien.chucdanh',
                'table_giangvien.hodem',
                'table_giangvien.ten',
                'table_lophocphan.tuan',
                'table_lophocphan.thu',
                'table_lophocphan.tiet',
                'table_lophocphan.phong',
                'table_lophocphan.hocky',
                'table_svlophocphan.trangthai',
                'table_svlophocphan.masv',
                'table_lophocphan.id_gv'
            )
            ->orderBy('table_lophocphan.tenlop');

        return $query->get();
    }

    /**
     * Get classes for "bao nghi" (canceled classes) within a date range.
     */
    public function getBaoNghi(int $namhocId, int $hocky, string $startDate, string $endDate)
    {
        return DB::select(
            'SELECT DISTINCT(a.tenlop), a.id_hocphan, a.id, c.chucdanh, c.hodem, c.ten, a.phong AS tenphong, a.tiet, b.ngaybaonghi, a.hocky 
             FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c 
             WHERE a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND b.huy = 0 AND a.hocky = ? 
             AND DATE(b.ngaybaonghi) >= ? AND DATE(b.ngaybaonghi) < ? 
             ORDER BY b.ngaybaonghi DESC',
            [$namhocId, $hocky, $startDate, $endDate]
        );
    }

    /**
     * Get classes for "bao bu" (makeup classes) within a date range.
     */
    public function getBaoBu(int $namhocId, int $hocky, string $startDate, string $endDate)
    {
        return DB::select(
            'SELECT DISTINCT(a.tenlop), a.id_hocphan, b.id AS bid, a.id, c.chucdanh, c.hodem, c.ten, a.phong AS tenphong, a.tiet, b.ngaybaobu, a.hocky, b.tiet, DATE(b.ngaybaobu) AS ngay, c.id AS id_gv 
             FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c 
             WHERE a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 
             AND DATE(b.ngaybaobu) >= ? AND DATE(b.ngaybaobu) < ? 
             ORDER BY ngaybaobu DESC',
            [$namhocId, $hocky, $startDate, $endDate]
        );
    }

    /**
     * Get exemptions (mien giam) for a semester.
     */
    public function getMienGiam(int $namhocId, int $hocky)
    {
        $filename = "config/miengiam_{$namhocId}_{$hocky}.json";

        if (!CacheHelper::exists($filename)) {
            return [];
        }

        return CacheHelper::get($filename);
    }

    /**
     * Get extensions (gia han) for a semester.
     */
    public function getGiaHan(int $namhocId, int $hocky)
    {
        $filename = "config/giahan_{$namhocId}_{$hocky}.json";

        if (!CacheHelper::exists($filename)) {
            return [];
        }

        return CacheHelper::get($filename);
    }

    /**
     * Get room name by ID.
     */
    public function getPhongName(int $bid)
    {
        $result = DB::select('SELECT a.tenphong FROM table_phong AS a, table_daybu AS b WHERE a.id = b.phong AND b.id = ?', [$bid]);

        return $result ? $result[0]->tenphong : null;
    }

    /**
     * Get semester setting for a specific email.
     */
    public function getHocKyHienHanhSetting(string $email)
    {
        return DB::select('SELECT namhoc, hocky FROM table_namhoc_hocky_hienhanh WHERE email = ?', [$email]);
    }

    /**
     * Get course IDs for projects/thesis (doan).
     */
    public function getStringDoan()
    {
        if (!CacheHelper::exists('config/string_doan.json')) {
            return (object)['values' => ''];
        }

        return CacheHelper::get('config/string_doan.json');
    }

    /**
     * Get all registered classes for management view.
     */
    public function getLopHocPhanQuanLy(string $masv, int $namhocId, int $hocky)
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', $namhocId)
            ->where('table_lophocphan.hocky', $hocky)
            ->select('table_lophocphan.tenlop', 'table_lophocphan.id_hocphan', 'table_lophocphan.lhp_id', 'table_lophocphan.id', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_lophocphan.tuan', 'table_lophocphan.thu', 'table_lophocphan.tiet', 'table_lophocphan.phong', 'table_svlophocphan.trangthai', 'table_svlophocphan.masv')
            ->orderBy('table_lophocphan.tenlop')
            ->orderBy('table_lophocphan.lhp_id')
            ->get();
    }

    /**
     * Get detailed itinerary (lich trinh) for a class.
     */
    public function getLichTrinhDetail(int $id)
    {
        return DB::select('SELECT * FROM table_lophocphan_noidung WHERE lhp_id=?', [$id]);
    }

    /**
     * Get class content (noidung) by class ID or course ID.
     */
    public function getLopHpNoidung(int $id, int $hocPhanId)
    {
        $lichtrinh = DB::select('SELECT * FROM table_hocphan_noidung WHERE id_lhp = ?', [$id]);

        if (0 == count($lichtrinh)) {
            $lichtrinh = DB::select('SELECT * FROM table_hocphan_noidung WHERE id_hocphan = ?', [$hocPhanId]);
        }

        return $lichtrinh;
    }

    /**
     * Get course info by ID.
     */
    public function getHocPhanInfo(int $id)
    {
        return DB::select('SELECT * FROM table_hocphan WHERE id=?', [$id]);
    }

    /**
     * Get class info by ID.
     */
    public function getLopHpInfo(int $id)
    {
        return DB::select('SELECT * FROM table_lophocphan WHERE id=?', [$id]);
    }

    /**
     * Get exam schedule (lich thi) for a student with consolidated details.
     */
    public function getLichThiEnhanced(string $masv, int $namhocId, int $hocky)
    {
        // 1. Get the base classes the student is enrolled in for this term
        $classes = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->join('table_hocphan', 'table_lophocphan.id_hocphan', '=', 'table_hocphan.id')
            ->where('table_svlophocphan.masv', $masv)
            ->whereNull('table_lophocphan.lhp_id') // Regular classes only, not sub-groups
            ->whereNotIn('table_lophocphan.id_hocphan', [33, 18, 8, 63, 50])
            ->where('table_lophocphan.namhoc', $namhocId)
            ->where('table_lophocphan.hocky', $hocky)
            ->select(
                'table_svlophocphan.id AS sid',
                'table_svlophocphan.lanhoc',
                'table_lophocphan.id_hocphan',
                'table_lophocphan.tenlop',
                'table_lophocphan.id',
                'table_giangvien.chucdanh',
                'table_giangvien.hodem',
                'table_giangvien.ten',
                'table_hocphan.soTC',
                'table_svlophocphan.masv',
                'table_svlophocphan.trangthai',
                'table_svlophocphan.hocky'
            )
            ->orderBy('table_lophocphan.tenlop')
            ->get();

        // 2. Get detailed exam dates/times from the specialized exam tables
        $details = DB::table('table_lichthi_sv_chitiet as a')
            ->join('table_lichthi_chitiet as b', 'a.lichthi_chitiet_id', '=', 'b.id')
            ->join('table_lichthi as c', 'c.id', '=', 'b.lichthi_id')
            ->join('table_lichthi_hinhthuc as e', 'e.id', '=', 'c.id_hinhthuc')
            ->leftJoin('table_phong as p', 'b.phong_id', '=', 'p.id')
            ->where('a.masv', 'LIKE', $masv)
            ->select(
                'c.id_hocphan',
                'c.ngaythi',
                'b.xuat_thi',
                'p.tenphong',
                'e.tenhinhthuc'
            )
            ->get()
            ->keyBy('id_hocphan');

        // 3. Get generic exam info (if specific student detail doesn't exist yet)
        $genericLich = DB::table('table_lichthi as a')
            ->join('table_lichthi_hinhthuc as b', 'a.id_hinhthuc', '=', 'b.id')
            ->where('a.namhoc', $namhocId)
            ->where('a.hocky', $hocky)
            ->select('a.id_hocphan', 'a.ngaythi', 'b.tenhinhthuc')
            ->get()
            ->keyBy('id_hocphan');

        // 4. Merge details into the main classes collection
        foreach ($classes as $class) {
            $hocPhanId = $class->id_hocphan;

            if (isset($details[$hocPhanId])) {
                $d = $details[$hocPhanId];
                $class->ngay_thi = $d->ngaythi;
                $class->gio_thi = $this->formatExamTime($d->xuat_thi);
                $class->phong_thi = $d->tenphong;
                $class->hinh_thuc = $d->tenhinhthuc;
            } elseif (isset($genericLich[$hocPhanId])) {
                $g = $genericLich[$hocPhanId];
                $class->ngay_thi = $g->ngaythi;
                $class->hinh_thuc = $g->tenhinhthuc;
            }

            // Handle Projects/Thesis (Doan) specifically
            $this->attachDoanInfo($class, $namhocId, $hocky);
        }

        return $classes;
    }

    private function formatExamTime($xuatThi)
    {
        $map = [
            '1->2' => '07:30',
            '3->4' => '09:00',
            '6->7' => '13:30',
            '8->9' => '15:00',
        ];

        return $map[$xuatThi] ?? $xuatThi;
    }

    private function attachDoanInfo($item, $namhocId, $hocky)
    {
        $doan = $this->getStringDoan();
        $doan_value2 = explode(',', $doan->values);

        if (in_array($item->id_hocphan, $doan_value2)) {
            $temp = DB::select(
                'SELECT a.*, b.*, b.id as bid, p.tenphong, p.loaiphong 
                 FROM table_doan_dot as a 
                 JOIN table_doan_hoidong AS b ON a.id = b.dot_id 
                 JOIN table_doan AS c ON b.id = c.hoidong_id 
                 LEFT JOIN table_phong AS p ON b.phong_id = p.id
                 WHERE a.id_hocphan = ? AND a.namhoc = ? AND a.hocky = ? 
                 AND c.sv_lophocphan_id = ?',
                [$item->id_hocphan, $namhocId, $hocky, $item->sid]
            );

            if ($temp) {
                $item->hinh_thuc = 'Bảo vệ hội đồng ' . $temp[0]->ten;
                $item->ngay_thi = $temp[0]->ngaybatdau;
                $item->gio_thi = $temp[0]->giovaosang;
                $item->phong_thi = $temp[0]->tenphong . ' - ' . $temp[0]->loaiphong;
                $item->hoidong_id = $temp[0]->bid;
            }
        }
    }

    /**
     * Get exam schedule (lich thi) for a student.
     */
    public function getLichThi(string $masv, int $namhocId, int $hocky)
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->where('table_svlophocphan.masv', $masv)
            ->whereNull('table_lophocphan.lhp_id')
            ->whereNotIn('table_lophocphan.id_hocphan', [33, 18, 8, 63, 50])
            ->where('table_lophocphan.namhoc', $namhocId)
            ->where('table_lophocphan.hocky', $hocky)
            ->select('table_svlophocphan.id AS sid', 'table_svlophocphan.lanhoc', 'table_lophocphan.id_hocphan', 'table_lophocphan.tenlop', 'table_lophocphan.lhp_id', 'table_lophocphan.id', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_lophocphan.tuan', 'table_lophocphan.thu', 'table_lophocphan.tiet', 'table_lophocphan.phong', 'table_svlophocphan.masv', 'table_svlophocphan.trangthai', 'table_svlophocphan.hocky')
            ->orderBy('table_lophocphan.tenlop')
            ->orderBy('table_lophocphan.lhp_id')
            ->get();
    }

    /**
     * Get exam details (rooms, times) for a student.
     */
    public function getLichThiDetails(string $masv)
    {
        return DB::select('SELECT d.tenhocphan, a.*, b.*, c.*, e.* FROM table_lichthi_sv_chitiet AS a, table_lichthi_chitiet AS b, table_lichthi AS c, table_hocphan AS d, table_lichthi_hinhthuc as e WHERE a.lichthi_chitiet_id = b.id AND c.id = b.lichthi_id AND d.id = c.id_hocphan AND e.id = c.id_hinhthuc AND a.masv LIKE ?', [$masv]);
    }

    /**
     * Get TKB for a student with optional filters (full schedule).
     */
    public function getTKBFull(string $masv, int $namhocId, int $hocky, array $doanIds = [], bool $includeDoan = true)
    {
        $query = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', $namhocId)
            ->where('table_lophocphan.hocky', $hocky);

        if ($includeDoan) {
            $query->whereIn('table_lophocphan.id_hocphan', $doanIds);
        } else {
            $query->whereNotIn('table_lophocphan.id_hocphan', $doanIds);
        }

        return $query->select('table_lophocphan.id', 'table_lophocphan.tenlop', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_lophocphan.tuan', 'table_lophocphan.thu', 'table_lophocphan.tiet', 'table_lophocphan.phong')
            ->orderByRaw("FIELD(table_lophocphan.thu, 'Hai', 'Ba', 'Tư', 'Năm', 'Sáu', 'Bảy', '_') ASC")
            ->get();
    }

    /**
     * Get makeup classes (bao bu) for full TKB (no hocky filter).
     */
    public function getBaoBuFull(int $namhocId, int $hocky, string $startDate, string $endDate): array
    {
        return DB::select(
            'SELECT DISTINCT(a.tenlop), b.id AS bid, a.id, c.chucdanh, c.hodem, a.phong AS tenphong, a.tiet AS atiet, c.ten, b.ngaybaobu, DATE(b.ngaybaobu) AS ngay, b.tiet, a.tuan, a.thu
             FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c
             WHERE a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0
             AND DATE(b.ngaybaobu) >= ? AND DATE(b.ngaybaobu) <= ?
             ORDER BY ngaybaobu DESC',
            [$namhocId, $hocky, $startDate, $endDate]
        );
    }

    /**
     * Get list of all academic years (nam hoc) with trangthai = 0.
     */
    public function getNamHocList(): array
    {
        return DB::table('table_namhoc_hocky')
            ->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->get()
            ->toArray();
    }

    /**
     * Get lop hoc phan list for toan khoa TKB view (with optional filters).
     *
     * @param object|null $ctx
     * @param string $thu
     * @param string $giangvien
     * @param string $hocphan
     * @param string $sapxep
     *
     * @return Collection
     */
    public function getTKBToanKhoaQuery(?object $ctx = null, string $thu = '', string $giangvien = '', string $hocphan = '', string $sapxep = '')
    {
        $term = $this->applySessionOverrides($ctx);

        $query = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->leftJoin('table_giangvien AS second', 'second.id', '=', 'table_lophocphan.id_gv2')
            ->where('table_lophocphan.hocky', $term['hocky'])
            ->where('table_lophocphan.namhoc', $term['id']);

        if ('' != $thu) {
            $query->where('table_lophocphan.thu', $thu);
        }

        if ('' != $giangvien) {
            $temp = explode(' ', $giangvien);

            if (count($temp) > 1) {
                $query->where('table_giangvien.ten', 'LIKE', '%' . $temp[count($temp) - 1] . '%');
            } else {
                $query->where('table_giangvien.ten', 'LIKE', "%{$giangvien}%")
                    ->orWhere('table_giangvien.hodem', 'LIKE', "%{$giangvien}%");
            }
        }

        if ('' != $hocphan) {
            $query->where('table_lophocphan.tenlop', 'LIKE', "%{$hocphan}%");
        }

        if ('' != $sapxep) {
            if ('sapxep_hocphan' == $sapxep) {
                $query->orderBy('tenlop', 'ASC');
            } elseif ('sapxep_giangvien' == $sapxep) {
                $query->orderBy('id_gv', 'ASC');
            } elseif ('sapxep_phong' == $sapxep) {
                $query->orderBy('phong', 'ASC');
            }
        } else {
            $query->orderBy('tenlop', 'ASC');
        }

        return $query->select(
            'table_lophocphan.id',
            'table_lophocphan.id_hocphan AS hocphan_id',
            'table_lophocphan.lhp_id',
            'tenlop',
            'tuan',
            'phong',
            'thu',
            'tiet',
            'soluong',
            'table_giangvien.chucdanh',
            'table_giangvien.hodem',
            'table_giangvien.ten'
        )->get();
    }

    /**
     * Get academic term record by year ID and semester number.
     *
     * @param mixed $id
     * @param mixed $hocky
     *
     * @return object|null
     */
    public function getNamHocByIdAndHocKy($id, $hocky): ?object
    {
        return DB::table('table_namhoc_hocky')
            ->where('id', $id)
            ->where('hocky', $hocky)
            ->first();
    }

    /**
     * Get published per-lesson exams for a class section keyed by lesson content ID.
     *
     * @param mixed $lophocphanId
     *
     * @return Collection
     */
    public function getPublishedLessonExams($lophocphanId): Collection
    {
        return DB::table('table_exam')
            ->where('lophocphan_id', $lophocphanId)
            ->where('status', 'published')
            ->whereNotNull('hocphan_noidung_id')
            ->get()
            ->keyBy('hocphan_noidung_id');
    }

    /**
     * Get student exam attempts grouped by exam ID.
     *
     * @param string $masv
     * @param array $examIds
     *
     * @return Collection
     */
    public function getStudentExamAttempts(string $masv, array $examIds): Collection
    {
        if (empty($examIds)) {
            return collect();
        }

        return DB::table('table_exam_attempt')
            ->where('masv', $masv)
            ->whereIn('exam_id', $examIds)
            ->get()
            ->groupBy('exam_id');
    }
}
