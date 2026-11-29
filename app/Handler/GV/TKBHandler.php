<?php

namespace App\Handler\GV;

use App\Helpers\Helper;
use App\Handler\BaseHandler;
use Illuminate\Support\Facades\DB;
use App\Entity\Namhoc;
use App\Service\GiangvienService;
use App\Service\Admin\AcademicYearService;
use App\Helpers\CacheHelper;

class TKBHandler extends BaseHandler
{
    private GiangvienService $giangvienService;
    private AcademicYearService $academicYearService;

    public function __construct(GiangvienService $giangvienService, AcademicYearService $academicYearService)
    {
        $this->giangvienService = $giangvienService;
        $this->academicYearService = $academicYearService;
    }

    /**
     * Standardize academic year and semester retrieval.
     */
    public function applySessionOverrides(?object $dto = null): array
    {
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();
        $namhocId = $nhHienhanh->id ?? 1;
        $hocky = $nhHienhanh->hocky ?? 1;

        if (session()->has('namhoc')) {
            $namhocId = session()->get('namhoc');
        }

        if (session()->has('hocky')) {
            $hocky = session()->get('hocky');
        }

        if ($dto) {
            if (isset($dto->namhoc) && $dto->namhoc) {
                $namhocId = (int)$dto->namhoc;
            }

            if (isset($dto->hocky) && $dto->hocky) {
                $hocky = (int)$dto->hocky;
            }
        }

        return ['id' => $namhocId, 'hocky' => $hocky, 'nambatdau' => $nhHienhanh->nambatdau ?? null, 'namketthuc' => $nhHienhanh->namketthuc ?? null];
    }

    /**
     * Get Schedule Data for Lecturer
     *
     * @param string $email
     * @param int|null $tuan
     * @param object|null $dto
     *
     * @return array
     */
    public function getScheduleData(string $email, ?int $tuan = null, ?object $dto = null): array
    {
        $context = $this->applySessionOverrides($dto);
        $namhoc = (object)$context;
        $nhHienhanh = (object)$context;

        $select = DB::select('SELECT namhoc, hocky FROM table_namhoc_hocky_hienhanh WHERE email = ?', [$email]);

        if (count($select) > 0 && !($dto && ($dto->namhoc || $dto->hocky)) && !session()->has('namhoc')) {
            if (isset($nhHienhanh)) {
                $nhHienhanh->id = $select[0]->namhoc;
            }

            if (isset($nhHienhanh)) {
                $nhHienhanh->hocky = $select[0]->hocky;
            }
            $namhoc->id = $select[0]->namhoc;
            $namhoc->hocky = $select[0]->hocky;
        }

        $nhHienhanh2 = \App\Helpers\NamHocHelper::getPreferredNamHoc();
        $ngaybatdau2 = strtotime($nhHienhanh2->batdaunamhoc);

        $tuanhientai = $tuan ?? \App\Helpers\NamHocHelper::getCurrentWeek();
        $tuanhientai = (int)$tuanhientai;
        $tuanhientai2 = $tuanhientai;

        $ttGv = $this->giangvienService->findByEmail($email);

        if (!$ttGv) {
            return ['error' => 'not_found'];
        }

        $stringDoan = '';
        $doan = DB::table('table_hocphan_loai')->select('values')->where('type', '1')->first();
        $doanValue = explode(',', $doan->values);
        $stringDoan = implode(',', $doanValue);

        $lophocphan = DB::select("
            SELECT a.lhp_id, a.id AS id, a.tenlop, a.soluong, a.tuan, a.phong, a.thu, a.tiet, a.ghichu 
            FROM table_lophocphan AS a, table_giangvien AS b 
            WHERE (a.id_gv = b.id OR a.id_gv2 = b.id) 
            AND b.email LIKE ? 
            AND a.namhoc = ? 
            AND a.id_hocphan NOT IN ($stringDoan) 
            ORDER BY tenlop
        ", [$email, ($nhHienhanh->id ?? null)]);

        $doan22 = CacheHelper::get('home/doan_info.json');
        $phong = CacheHelper::get('config/table_phong.json');

        if ($doan22 && (is_array($doan22) || is_object($doan22))) {
            foreach ($doan22 as $da) {
                if (($da->thanhvien1 == $ttGv->id || $da->thanhvien2 == $ttGv->id) && $da->namhoc == ($nhHienhanh->id ?? null) && $da->hocky == ($nhHienhanh->hocky ?? null)) {
                    $daNew = (object)[
                        'lhp_id' => '167',
                        'id' => '0',
                        'id_gv' => $ttGv->id,
                        'id_hocphan' => $da->id_hocphan,
                        'ghichu' => $da->id,
                        'tenlop' => 'Hội đồng ' . $da->ten,
                        'soluong' => null,
                    ];

                    $khoangcach3 = strtotime($da->ngaybatdau) - $ngaybatdau2;
                    $daNew->tuan = ceil(($khoangcach3 / (60 * 60 * 24)) / 7);

                    $foundRoom = false;

                    if ($phong && (is_array($phong) || is_object($phong))) {
                        foreach ($phong as $p) {
                            if ($da->phong_id == $p->id) {
                                $daNew->phong = 'Phòng<br/> ' . $p->tenphong;
                                $foundRoom = true;
                            }
                        }
                    }

                    if (!$foundRoom) {
                        $daNew->phong = '';
                    }

                    $daNew->thu = $this->translateDay(date('l', strtotime($da->ngaybatdau)));
                    $daNew->tiet = str_replace('-', '->', $da->tiet);

                    $lophocphan[] = $daNew;
                }
            }
        }

        $lopdoan = DB::select("
            SELECT a.lhp_id, a.id AS id, a.tenlop, a.soluong, a.tuan, a.phong, a.thu, a.tiet, a.ghichu 
            FROM table_lophocphan AS a, table_giangvien AS b 
            WHERE (a.id_gv = b.id OR a.id_gv2 = b.id) 
            AND b.email LIKE ? 
            AND a.namhoc = ? 
            AND a.id_hocphan IN ($stringDoan) 
            ORDER BY tenlop
        ", [$email, ($nhHienhanh->id ?? null)]);

        $weekStartTimestamp = $ngaybatdau2 + ($tuanhientai - 1) * 7 * 24 * 60 * 60 + 7 * 60 * 60;

        $ngaythu2 = gmdate('Y-m-d', $weekStartTimestamp);
        $ngaythu7 = gmdate('Y-m-d', $weekStartTimestamp + 7 * 24 * 60 * 60);

        $baonghi2 = DB::select('SELECT DISTINCT(a.tenlop), a.id, c.chucdanh, c.hodem, c.ten, a.phong AS tenphong, a.tiet, b.ngaybaonghi FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND b.huy = 0 AND a.namhoc = ? AND a.hocky = ? AND DATE(b.ngaybaonghi) >= ? AND DATE(b.ngaybaonghi) < ? AND b.huy = 0 ORDER BY b.ngaybaonghi DESC', [$namhoc->id, $namhoc->hocky, $ngaythu2, $ngaythu7]);

        $baonghi = [];

        foreach ($baonghi2 as $b) {
            foreach ($lophocphan as $l) {
                if ($b->id == $l->id) {
                    $baonghi[] = $b;
                    $l->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> ĐÃ BÁO NGHỈ <br/>" . $l->tenlop;
                }
            }
        }

        $baobu2 = DB::select('SELECT DISTINCT(a.tenlop), b.id AS bid, a.id, c.chucdanh, c.hodem, a.phong AS tenphong, a.tiet AS atiet, c.ten, b.ngaybaobu, DATE(b.ngaybaobu) AS ngay, b.tiet FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND a.hocky = ? AND DATE(b.ngaybaobu) >= ? AND DATE(b.ngaybaobu) <= ? AND b.huy = 0 ORDER BY ngaybaobu DESC', [$namhoc->id, $namhoc->hocky, $ngaythu2, $ngaythu7]);

        $monbitrung = [];
        $arrayId = [];

        foreach ($baobu2 as $b) {
            foreach ($lophocphan as $l) {
                if ($b->id == $l->id) {
                    $b->tiet = str_replace(['-', '->>'], '->', $b->tiet);
                    $b->tuan = $tuanhientai2;

                    $b->phong = '';
                    $temp = DB::select('SELECT a.tenphong FROM table_phong AS a, table_daybu AS b WHERE a.id = b.phong AND b.id = ?', [$b->bid]);

                    if (!empty($temp)) {
                        $b->phong = $temp[0]->tenphong;
                    }

                    $b->thu = $this->translateDay(date('l', strtotime($b->ngay)));

                    if (!in_array($b->bid, $arrayId)) {
                        $arrayId[] = $b->bid;
                        $b->tenlop = '<b>ĐÃ BÁO BÙ<br/></b> ' . $b->tenlop;
                        $lophocphan[] = $b;
                    }
                }
            }
        }

        $finalLophocphan = [];
        $tietdaco = [];

        foreach ($lophocphan as $key => $l) {
            $l->tuan = Helper::convert_tuan($l->tuan);

            if (false === strpos(',' . $l->tuan . ',', ',' . $tuanhientai . ',')) {
                continue;
            }

            if (false !== strpos($l->tenlop, 'ĐÃ BÁO NGHỈ')) {
                continue;
            }

            $slotKey = $l->tiet . ' ' . $l->thu;

            if (!$this->isOverlapping($slotKey, $tietdaco)) {
                $this->markSlots($l->tiet, $l->thu, $tietdaco);

                if (!empty($l->phong) && in_array($l->phong[0], ['A', 'B'])) {
                    $l->phong = 'V.' . $l->phong;
                }

                $finalLophocphan[] = $l;
            } else {
                if (!empty($l->phong) && in_array($l->phong[0], ['A', 'B'])) {
                    $l->phong = 'V.' . $l->phong;
                }
                $monbitrung[] = $l->tenlop . ' - tiết ' . $l->tiet . ' Thứ ' . $l->thu . ' - ' . $l->phong;
            }
        }

        return [
            'lophocphan' => $finalLophocphan,
            'namhoc' => $namhoc,
            'ttGv' => $ttGv,
            'nhHienhanh' => $nhHienhanh,
            'baonghi' => $baonghi,
            'lopdoan' => $lopdoan,
            'monbitrung' => $monbitrung,
            'baobu2' => $baobu2,
            'tuanhientai' => $tuanhientai,
        ];
    }

    private function translateDay($day)
    {
        $day = strtolower($day);

        switch ($day) {
            case 'monday':
                return 'Hai';
            case 'tuesday':
                return 'Ba';
            case 'wednesday':
                return 'Tư';
            case 'thursday':
                return 'Năm';
            case 'friday':
                return 'Sáu';
            case 'saturday':
                return 'Bảy';
            default:
                return 'CN';
        }
    }

    // Helper to check overlap (Simplified version of the massive if-else block)
    // Actually, preserving the exact logic is safer implicitly via the same structure,
    // but converting it to a cleaner check is better.
    // The original code builds an array of all occupied slots.

    private function markSlots($tiet, $thu, &$tietdaco)
    {
        $slots = $this->expandSlots($tiet);

        foreach ($slots as $slot) {
            $tietdaco[] = $slot . ' ' . $thu;
        }
        // Also add the raw string just in case
        $tietdaco[] = $tiet . ' ' . $thu;
    }

    private function isOverlapping($slotKey, $tietdaco)
    {
        // This is tricky because the original code checked specific ranges.
        // e.g. if '1->4', it checks if any of 1,2,3,4 are in $tietdaco.

        $parts = explode(' ', $slotKey);
        $range = $parts[0];
        $thu = isset($parts[1]) ? $parts[1] : '';

        // Reuse the expansion logic
        $slots = $this->expandSlots($range);

        foreach ($slots as $slot) {
            if (in_array($slot . ' ' . $thu, $tietdaco)) {
                return true;
            }
        }

        // Also check if the raw range is directly in the array (though unlikely to match singleton slots)
        if (in_array($slotKey, $tietdaco)) {
            return true;
        }

        return false;
    }

    private function expandSlots($range)
    {
        // Map ranges to individual slots (1->3 becomes 1,2,3... or effectively checking 1->2 vs 1->3 overlap)
        // The original code added "1->2 Mon", "1->3 Mon" etc to the checked array.
        // It seems it marks *sub-ranges* as occupied.
        // E.g. if 1->4 is taken, it marks 1->2, 1->3, 2->3 etc as taken.

        // Let's copy the logic exactly to ensure compatibility
        $generated = [];

        if ('1->4' == $range) {
            $generated = ['1->2', '1->3', '1->4', '2->3', '2->4', '2->5', '3->4', '3->5', '4->5'];
        } elseif ('1->2' == $range) {
            $generated = ['1->2', '1->3', '1->4', '2->3', '2->4', '2->5'];
        } elseif ('1->3' == $range) {
            $generated = ['1->2', '1->3', '1->4', '2->3', '2->4', '2->5', '3->4', '3->5'];
        } elseif ('2->3' == $range) {
            $generated = ['1->2', '1->3', '1->4', '2->3', '2->4', '2->5', '3->4', '3->5'];
        } elseif ('2->4' == $range) {
            $generated = ['1->2', '1->3', '1->4', '2->3', '2->4', '2->5', '3->4', '3->5', '4->5'];
        } elseif ('2->5' == $range) {
            $generated = ['1->2', '1->3', '1->4', '2->3', '2->4', '2->5', '3->4', '3->5', '4->5'];
        }
        // ... detailed mapping from original code
        // To be safe and concise, let's use a smarter expansion:
        // Parse "X->Y", generate all sub-intervals.
        // But the original code is manual.

        // Let's implement the smarter check:
        // Convert "X->Y" to [X, Y]. Overlap if max(start1, start2) < min(end1, end2).
        // But the existing `tietdaco` array stores STRINGS like "1->2 Hai".
        // So we must populate it using the same strings.

        // Actually, the original code logic is:
        // If current class is "1->4", mark "1->2", "1->3", ... as taken.
        // When checking next class, if it is "1->2", check if "1->2" is in array.

        // So I should replicate the switch case logic from Controller.
        // This is tedious but safe.

        $slots = [];

        if ('1->4' == $range) {
            $slots = ['1->2', '1->3', '1->4', '2->3', '2->4', '2->5', '3->4', '3->5', '4->5'];
        } elseif ('1->2' == $range) {
            $slots = ['1->2', '1->3', '1->4', '2->3', '2->4', '2->5'];
        } elseif ('1->3' == $range) {
            $slots = ['1->2', '1->3', '1->4', '2->3', '2->4', '2->5', '3->4', '3->5'];
        } elseif ('2->3' == $range) {
            $slots = ['1->2', '1->3', '1->4', '2->3', '2->4', '2->5', '3->4', '3->5'];
        } elseif ('2->4' == $range) {
            $slots = ['1->2', '1->3', '1->4', '2->3', '2->4', '2->5', '3->4', '3->5', '4->5'];
        } elseif ('2->5' == $range) {
            $slots = ['1->2', '1->3', '1->4', '2->3', '2->4', '2->5', '3->4', '3->5', '4->5'];
        } elseif ('3->4' == $range) {
            $slots = ['1->3', '1->4', '2->3', '2->4', '2->5', '3->4', '3->5', '4->5'];
        } elseif ('3->5' == $range) {
            $slots = ['1->3', '1->4', '2->3', '2->4', '2->5', '3->4', '3->5', '4->5'];
        } elseif ('4->5' == $range) {
            $slots = ['1->4', '2->4', '2->5', '3->4', '3->5', '4->5'];
        } elseif ('6->7' == $range) {
            $slots = ['6->7', '6->8', '6->9', '7->8', '7->9', '7->10'];
        } elseif ('6->8' == $range) {
            $slots = ['6->7', '6->8', '6->9', '7->8', '7->9', '7->10', '8->9', '8->10'];
        } elseif ('6->9' == $range) {
            $slots = ['6->7', '6->8', '6->9', '7->8', '7->9', '7->10', '8->9', '8->10', '9->10'];
        } elseif ('7->8' == $range) {
            $slots = ['6->7', '6->8', '6->9', '7->8', '7->9', '7->10', '8->9', '8->10'];
        } elseif ('7->9' == $range) {
            $slots = ['6->7', '6->8', '6->9', '7->8', '7->9', '7->10', '8->9', '8->10', '9->10'];
        } elseif ('7->10' == $range) {
            $slots = ['6->7', '6->8', '6->9', '7->8', '7->9', '7->10', '8->9', '8->10', '9->10'];
        } elseif ('8->9' == $range) {
            $slots = ['6->8', '6->9', '7->8', '7->9', '7->10', '8->9', '8->10', '9->10'];
        } elseif ('8->10' == $range) {
            $slots = ['6->8', '6->9', '7->8', '7->9', '7->10', '8->9', '8->10', '9->10'];
        } elseif ('9->10' == $range) {
            $slots = ['6->9', '7->9', '7->10', '8->9', '8->10', '9->10'];
        } else {
            $slots = [$range];
        }

        return $slots;
    }

    /**
     * Get Full Schedule/Class List for Attendance
     * Corresponding to getTKBFull in Controller
     *
     * @param string $email
     * @return array
     */
    public function getFullScheduleData(string $email, ?object $dto = null): array
    {
        $namhocList = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('id', 'DESC')->get()->toArray();

        $context = $this->applySessionOverrides($dto);
        $nhHienhanh = (object)$context;
        $namhh = (object)$context;

        // Check overrides
        $select = DB::select('SELECT namhoc, hocky FROM table_namhoc_hocky_hienhanh WHERE email = ?', [$email]);

        if (count($select) > 0 && !($dto && ($dto->namhoc || $dto->hocky)) && !session()->has('namhoc')) {
            if (isset($nhHienhanh)) {
                $nhHienhanh->id = $select[0]->namhoc;
            }

            if (isset($nhHienhanh)) {
                $nhHienhanh->hocky = $select[0]->hocky;
            }
        }

        // Current week calculation
        $nhHienhanh2 = \App\Helpers\NamHocHelper::getPreferredNamHoc();
        $ngaybatdau2 = strtotime($nhHienhanh2->batdaunamhoc);

        $tuanhientai = \App\Helpers\NamHocHelper::getCurrentWeek();
        $tuanhientai2 = $tuanhientai;

        // Lecturer Info
        $ttGv = $this->giangvienService->findByEmail($email);

        if (!$ttGv) {
            return ['error' => 'not_found'];
        }

        // Early return if academic year context is missing — prevents full table scans
        if (null === ($nhHienhanh->id ?? null) || null === ($nhHienhanh->hocky ?? null)) {
            return [
                'dsLophp' => [],
                'namhh' => $namhh,
                'namhoc' => $namhocList,
                'ttGv' => $ttGv,
                'nhHienhanh' => $nhHienhanh,
                'baonghi2' => [],
                'baobu2' => [],
                'tuanhientai' => $tuanhientai,
            ];
        }

        // Get Classes
        $dsLophp = DB::select('
            SELECT a.lhp_id, a.id_hocphan, a.id AS id, a.tenlop, a.soluong, a.tuan, a.phong, a.thu, a.tiet, a.ghichu, a.id_gv 
            FROM table_lophocphan AS a, table_giangvien AS b 
            WHERE (a.id_gv = b.id OR a.id_gv2 = b.id) 
            AND b.email LIKE ? 
            AND a.hocky = ? 
            AND a.namhoc = ? 
            ORDER BY a.id_hocphan
        ', [$email, ($nhHienhanh->hocky ?? null), ($nhHienhanh->id ?? null)]);

        // Merge Summer Semester (Between weeks 20-25 or if hocky is 2)
        if ($tuanhientai >= 20 && $tuanhientai <= 25) {
            $dsLophp2 = DB::select('
                SELECT a.lhp_id, a.id_hocphan, a.id AS id, a.tenlop, a.soluong, a.tuan, a.phong, a.thu, a.tiet, a.ghichu, a.id_gv 
                FROM table_lophocphan AS a, table_giangvien AS b 
                WHERE (a.id_gv = b.id OR a.id_gv2 = b.id) 
                AND b.email LIKE ? 
                AND a.namhoc = ? 
                ORDER BY tenlop, lhp_id
            ', [$email, ($nhHienhanh->id ?? null)]);
            // Logic in controller was re-assigning ds_lophp, losing previous data?
            // Controller: $dsLophp = DB::select(...) -- yes it overwrites if condition met!
            $dsLophp = $dsLophp2;
        }

        if (2 == ($nhHienhanh->hocky ?? null)) {
            $dsLophp2 = DB::select('
                SELECT a.lhp_id, a.id_hocphan, a.id AS id, a.tenlop, a.soluong, a.tuan, a.phong, a.thu, a.tiet, a.ghichu, a.id_gv 
                FROM table_lophocphan AS a, table_giangvien AS b 
                WHERE (a.id_gv = b.id OR a.id_gv2 = b.id) 
                AND b.email LIKE ? 
                AND a.hocky = 3 
                AND a.namhoc = ? 
                ORDER BY a.id_hocphan
            ', [$email, ($nhHienhanh->id ?? null)]);
            $dsLophp = array_merge($dsLophp2, $dsLophp);
        }

        $doan22 = CacheHelper::get('home/doan_info.json');
        $phong = CacheHelper::get('config/table_phong.json');

        $phongMap = [];

        if ($phong && (is_array($phong) || is_object($phong))) {
            foreach ($phong as $p) {
                $phongMap[$p->id] = $p->tenphong;
            }
        }

        if ($doan22 && (is_array($doan22) || is_object($doan22))) {
            foreach ($doan22 as $da) {
                if (($da->thanhvien1 == $ttGv->id || $da->thanhvien2 == $ttGv->id) && $da->namhoc == ($nhHienhanh->id ?? null) && $da->hocky == ($nhHienhanh->hocky ?? null)) {
                    $daNew = (object)[
                        'lhp_id' => '167',
                        'id' => '0',
                        'id_gv' => $ttGv->id,
                        'id_hocphan' => $da->id_hocphan,
                        'ghichu' => $da->id,
                        'tenlop' => 'Hội đồng ' . $da->ten,
                        'soluong' => null,
                    ];

                    $khoangcach3 = strtotime($da->ngaybatdau) - $ngaybatdau2;
                    $daNew->tuan = ceil(($khoangcach3 / (60 * 60 * 24)) / 7);
                    $daNew->phong = isset($phongMap[$da->phong_id]) ? 'Phòng<br/> ' . $phongMap[$da->phong_id] : '';
                    $daNew->thu = $this->translateDay(date('l', strtotime($da->ngaybatdau)));
                    $daNew->tiet = str_replace('-', '->', $da->tiet);

                    $dsLophp[] = $daNew;
                }
            }
        }

        $weekStartTimestamp = $ngaybatdau2 + ($tuanhientai - 1) * 7 * 24 * 60 * 60 + 7 * 60 * 60;
        $ngaythu2 = gmdate('Y-m-d', $weekStartTimestamp);
        $ngaythu7 = gmdate('Y-m-d', $weekStartTimestamp + 7 * 24 * 60 * 60);

        $baonghi2 = DB::select('
            SELECT DISTINCT(a.tenlop), a.id_hocphan, a.id, c.chucdanh, c.hodem, c.ten, a.phong AS tenphong, a.tiet, b.ngaybaonghi 
            FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c 
            WHERE a.id = b.id_lhp AND a.id_gv = c.id AND b.huy = 0 
            AND a.namhoc = ? AND a.hocky = ? 
            AND DATE(b.ngaybaonghi) >= ? AND DATE(b.ngaybaonghi) < ? 
            AND b.huy = 0 
            ORDER BY b.ngaybaonghi DESC
        ', [($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null), $ngaythu2, $ngaythu7]);

        foreach ($baonghi2 as $b) {
            foreach ($dsLophp as $l) {
                if ($b->id == $l->id) {
                    $l->tenlop = $l->tenlop . "<br/><img src='" . env('CDN_URL') . "/images/new.gif' /> NGHỈ HỌC";
                }
            }
        }

        $baobu2 = DB::select('
            SELECT DISTINCT(a.tenlop), a.id_hocphan, b.id AS bid, a.id, c.chucdanh, c.hodem, a.phong AS tenphong, a.tiet, c.ten, b.ngaybaobu, DATE(b.ngaybaobu) AS ngay, c.id AS id_gv, b.tiet, a.tuan, a.thu 
            FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c 
            WHERE a.id = b.id_lhp AND a.id_gv = c.id 
            AND a.namhoc = ? AND a.hocky = ? 
            AND DATE(b.ngaybaobu) >= ? AND DATE(b.ngaybaobu) < ? 
            AND b.huy = 0 
            ORDER BY ngaybaobu DESC
        ', [($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null), $ngaythu2, $ngaythu7]);

        $arrayId = [];

        foreach ($baobu2 as $b) {
            foreach ($dsLophp as $l) {
                if ($b->id == $l->id) {
                    $b->thu = $this->translateDay(date('l', strtotime($b->ngaybaobu)));
                    $b->id_hocphan = '';
                    $b->lhp_id = '';
                    $b->tuan = (string)$tuanhientai2;
                    $b->phong = $b->tenphong;
                    $b->tiet = str_replace('-->', '->', str_replace('-', '->', $b->tiet));

                    if (!in_array($b->bid, $arrayId)) {
                        $arrayId[] = $b->bid;
                        $b->tenlop = $b->tenlop . "<br/><img src='" . env('CDN_URL') . "/images/new.gif' /> HỌC BÙ";
                        $dsLophp[] = $b;
                    }
                }
            }
        }

        $slsvLhp = CacheHelper::get('config/slsv_lhp.json');

        if ($slsvLhp) {
            $slMap = [];

            foreach ($slsvLhp as $sl) {
                $slMap[$sl->idlop] = $sl->soluong;
            }

            foreach ($dsLophp as $lhp) {
                if (isset($slMap[$lhp->id])) {
                    $lhp->soluong = $slMap[$lhp->id];
                }
            }
        }

        $lhpIds = array_map(function ($l) {
            return $l->id;
        }, $dsLophp);
        $doanCountMap = [];

        if (!empty($lhpIds)) {
            $placeholders = implode(',', array_fill(0, count($lhpIds), '?'));
            $doanCounts = DB::select("SELECT doan_id, COUNT(id) AS num FROM table_doan_caidat WHERE doan_id IN ($placeholders) GROUP BY doan_id", $lhpIds);

            foreach ($doanCounts as $dc) {
                $doanCountMap[$dc->doan_id] = $dc->num;
            }
        }

        $studentEmailMap = [];

        if (!empty($lhpIds)) {
            $placeholders = implode(',', array_fill(0, count($lhpIds), '?'));
            $emails = DB::select("SELECT sv.idlop, s.email FROM table_svlophocphan AS sv JOIN table_sinhvien AS s ON sv.masv = s.masv WHERE sv.idlop IN ($placeholders)", $lhpIds);

            foreach ($emails as $e) {
                if (!isset($studentEmailMap[$e->idlop])) {
                    $studentEmailMap[$e->idlop] = [];
                }

                if ($e->email) {
                    $studentEmailMap[$e->idlop][] = $e->email;
                }
            }
        }

        return [
            'dsLophp' => $dsLophp,
            'namhh' => $namhh,
            'namhoc' => $namhocList,
            'ttGv' => $ttGv,
            'nhHienhanh' => $nhHienhanh,
            'baonghi2' => $baonghi2,
            'baobu2' => $baobu2,
            'tuanhientai' => $tuanhientai,
            'doanCountMap' => $doanCountMap,
            'studentEmailMap' => $studentEmailMap,
        ];
    }

    /**
     * Get data for getToanBoTKB — academic year + GV lookup.
     */
    public function getToanBoTKBData(string $email, ?object $dto = null): array
    {
        $context = $this->applySessionOverrides($dto);
        $namhoc = (object)$context;
        $nhHienhanh = (object)$context;

        $select = DB::select('SELECT namhoc, hocky FROM table_namhoc_hocky_hienhanh WHERE email = ?', [$email]);

        if (count($select) > 0 && !($dto && ($dto->namhoc || $dto->hocky)) && !session()->has('namhoc')) {
            if (isset($nhHienhanh)) {
                $nhHienhanh->id = $select[0]->namhoc;
            }

            if (isset($nhHienhanh)) {
                $nhHienhanh->hocky = $select[0]->hocky;
            }
        }

        $ttGv = $this->giangvienService->findByEmail($email);

        return [
            'namhoc' => $namhoc,
            'nhHienhanh' => $nhHienhanh,
            'ttGv' => $ttGv,
        ];
    }

    /**
     * Get schedule data for getTKBToanKhoa with filters.
     */
    public function getTKBToanKhoaData(string $email, $nhHienhanh, ?string $thu, ?string $giangvien, ?string $hocphan, ?string $sapxep)
    {
        $ttGv = $this->giangvienService->findByEmail($email);

        $query = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->leftJoin('table_giangvien AS second', 'second.id', '=', 'table_lophocphan.id_gv2')
            ->where('table_lophocphan.hocky', $nhHienhanh->hocky ?? ($nhHienhanh['hocky'] ?? null))
            ->where('table_lophocphan.namhoc', $nhHienhanh->id ?? ($nhHienhanh['id'] ?? null));

        if ('' != $thu) {
            $query->where('table_lophocphan.thu', $thu);
        }

        if ('' != $giangvien) {
            $temp = explode(' ', $giangvien);

            if (count($temp) > 1) {
                $query->where('table_giangvien.ten', 'LIKE', "%{$temp[count($temp) - 1]}%");
            } else {
                $query->where('table_giangvien.ten', 'LIKE', "%{$giangvien}%")
                    ->orWhere('table_giangvien.hodem', 'LIKE', "%{$giangvien}%");
            }
        }

        if ('' != $hocphan) {
            $query->where('table_lophocphan.tenlop', 'LIKE', "%{$hocphan}%");
        }

        if ('sapxep_hocphan' == $sapxep) {
            $query->orderBy('tenlop', 'ASC');
        } elseif ('sapxep_giangvien' == $sapxep) {
            $query->orderBy('id_gv', 'ASC');
        } elseif ('sapxep_phong' == $sapxep) {
            $query->orderBy('phong', 'ASC');
        } else {
            $query->orderBy('tenlop', 'ASC');
        }

        $dsLophp = $query->select(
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

        return [
            'ttGv' => $ttGv,
            'dsLophp' => $dsLophp,
        ];
    }

    /**
     * Get schedule for lich gap (meeting schedule) by email.
     */
    public function getLichGapData(string $email, $nhHienhanh): array
    {
        $ttGv = $this->giangvienService->findByEmail($email);

        if (!$ttGv) {
            return ['error' => 'not_found', 'ttGv' => null, 'dsLophp' => []];
        }

        $dsLophp = DB::select("
            SELECT a.lhp_id, a.id AS id, a.tenlop, a.soluong, a.tuan, a.phong, a.thu, a.tiet, a.ghichu
            FROM table_lophocphan AS a, table_giangvien AS b
            WHERE (a.id_gv = b.id OR a.id_gv2 = b.id)
            AND b.email LIKE '" . $email . "'
            AND a.hocky = " . ($nhHienhanh->hocky ?? ($nhHienhanh['hocky'] ?? null)) . '
            AND a.namhoc = ' . ($nhHienhanh->id ?? ($nhHienhanh['id'] ?? null)) . '
            ORDER BY tenlop
        ');

        return [
            'ttGv' => $ttGv,
            'dsLophp' => $dsLophp,
        ];
    }

    /**
     * Get all academic years for dropdown.
     */
    public function getNamHocList(): array
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->orderBy('id', 'DESC')
            ->get()
            ->toArray();
    }

    /**
     * Get current active academic year.
     */
    public function getNamHocHienHanh()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)
            ->first();
    }

    /**
     * Load start date and per-class enrollment and project counts for meeting schedule view.
     *
     * @param iterable|null $dsLophp
     *
     * @return array
     */
    public function getLichGapMetrics(?iterable $dsLophp): array
    {
        $namhoc2 = DB::select('SELECT batdaunamhoc FROM table_namhoc_hocky WHERE hienhanh = 1');
        $soluongMap = [];
        $doanMap = [];

        if ($dsLophp) {
            foreach ($dsLophp as $item) {
                $sl = DB::select('SELECT COUNT(*) AS soluong FROM table_svlophocphan WHERE idlop = ?', [$item->id]);
                $soluongMap[$item->id] = $sl[0]->soluong ?? 0;

                $da = DB::select('SELECT COUNT(*) AS num FROM table_doan_caidat WHERE doan_id = ?', [$item->id]);
                $doanMap[$item->id] = $da[0]->num ?? 0;
            }
        }

        return [
            'namhoc2' => $namhoc2,
            'soluong_map' => $soluongMap,
            'doan_map' => $doanMap,
        ];
    }
}
