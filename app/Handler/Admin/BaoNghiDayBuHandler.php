<?php

namespace App\Handler\Admin;

use App\Handler\BaseHandler;
use App\Entity\Namhoc;
use App\Service\GiangvienService;
use App\Service\Admin\AcademicYearService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PHPMailer\PHPMailer\PHPMailer;

use App\Helpers\CacheHelper;
class BaoNghiDayBuHandler extends BaseHandler
{
    private GiangvienService $giangvienService;
    private AcademicYearService $academicYearService;

    public function __construct(GiangvienService $giangvienService, AcademicYearService $academicYearService)
    {
        $this->giangvienService = $giangvienService;
        $this->academicYearService = $academicYearService;
    }

    /** Excluded hocphan IDs from schedule */
    private const EXCLUDED_HOCPHAN = [33, 18, 8, 63, 50];

    private static $dayMap = [
        'Mon' => 'Hai',
        'Tue' => 'Ba',
        'Wed' => 'Tư',
        'Thu' => 'Năm',
        'Fri' => 'Sáu',
        'Sat' => 'Bảy',
        'Sun' => 'Chủ nhật',
    ];

    public function translateDay(string $engDay): string
    {
        return self::$dayMap[$engDay] ?? $engDay;
    }

    /**
     * Build base schedule query with excluded hocphan
     */
    public function buildScheduleQuery(
        $nhHienHanh,
        ?string $today = null,
        ?string $gvEmail = null,
        ?int $gvId = null,
        ?string $khoa = null
    ): \Illuminate\Database\Query\Builder {
        $query = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.hocky', $nhHienHanh->hocky ?? ($nhHienHanh['hocky'] ?? null))
            ->where('table_lophocphan.namhoc', $nhHienHanh->id ?? ($nhHienHanh['id'] ?? null))
            ->whereNotIn('table_lophocphan.id_hocphan', self::EXCLUDED_HOCPHAN);

        if (null !== $today) {
            $query->where('table_lophocphan.thu', $today);
        }

        if (null !== $gvEmail) {
            $query->where('table_giangvien.email', $gvEmail);
        }

        if (null !== $khoa) {
            $query->where('table_giangvien.phongban_id', $khoa);
        }

        return $query;
    }

    /**
     * Get class list for bao nghi
     */
    public function getClassListForBaoNghi($currentTerm)
    {
        return $this->buildScheduleQuery($currentTerm)
            ->orderBy('tenlop')
            ->select(
                'table_lophocphan.id',
                'chucdanh',
                'hodem',
                'ten',
                'tenlop',
                'soluong',
                'tuan',
                'phong',
                'thu',
                'tiet',
                'ghichu'
            )
            ->get();
    }

    /**
     * Get subjects that have been reported absent >= 2 times (parameterized)
     */
    public function getSubjectsExceedingAbsenceLimit($currentTerm, int $gvId): array
    {
        $allowedSubjects = DB::select(
            'SELECT b.id_hocphan FROM table_baonghi AS a, table_lophocphan AS b
             WHERE a.id_lhp = b.id AND b.namhoc = ? AND hocky = ? AND b.id_gv = ?
             GROUP BY b.id_hocphan HAVING COUNT(b.id_hocphan) >= 2',
            [$currentTerm->id ?? $currentTerm['id'], $currentTerm->hocky ?? $currentTerm['hocky'], $gvId]
        );

        $result = [];

        if (null != $allowedSubjects) {
            foreach ($allowedSubjects as $k) {
                $result[] = $k->id_hocphan;
            }
        }

        return $result;
    }

    /**
     * Get student schedule for finding empty time slots
     */
    public function getStudentSchedule(array $masv, $namhoc, array $doanValues, int $hocky)
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->whereNotIn('table_lophocphan.id_hocphan', $doanValues)
            ->whereIn('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', $namhoc->id ?? $namhoc['id'])
            ->where('table_lophocphan.hocky', $hocky)
            ->select(
                'table_lophocphan.id',
                'table_lophocphan.tenlop',
                'table_giangvien.chucdanh',
                'table_giangvien.hodem',
                'table_giangvien.ten',
                'table_lophocphan.tuan',
                'table_lophocphan.thu',
                'table_lophocphan.tiet',
                'table_lophocphan.phong'
            )
            ->orderByRaw("FIELD(table_lophocphan.thu, 'Hai', 'Ba', 'Tư', 'Năm', 'Sáu', 'Bảy', '_') ASC")
            ->get();
    }

    /**
     * Get doan schedule for students
     */
    public function getDoanSchedule(array $masv, $namhoc, array $doanValues, int $hocky)
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->whereIn('table_lophocphan.id_hocphan', $doanValues)
            ->whereIn('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', $namhoc->id ?? $namhoc['id'])
            ->where('table_lophocphan.hocky', $hocky)
            ->select(
                'table_lophocphan.id',
                'table_lophocphan.tenlop',
                'table_giangvien.chucdanh',
                'table_giangvien.hodem',
                'table_giangvien.ten',
                'table_lophocphan.tuan',
                'table_lophocphan.thu',
                'table_lophocphan.tiet',
                'table_lophocphan.phong'
            )
            ->orderByRaw("FIELD(table_lophocphan.thu, 'Hai', 'Ba', 'Tư', 'Năm', 'Sáu', 'Bảy', '_') ASC")
            ->get();
    }

    /**
     * Get absence reports for a date range (parameterized - fixed SQL injection)
     */
    public function getAbsenceReports($namhoc, string $startDate, string $endDate)
    {
        if (!$namhoc) {
            return [];
        }

        return DB::select(
            'SELECT DISTINCT(a.tenlop), a.id, c.chucdanh, c.hodem, c.ten, a.phong AS tenphong, a.tiet, b.ngaybaonghi
             FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c
             WHERE a.id = b.id_lhp AND a.id_gv = c.id AND b.huy = 0 AND a.namhoc = ? AND a.hocky = ?
             AND DATE(b.ngaybaonghi) >= ? AND DATE(b.ngaybaonghi) < ?
             ORDER BY b.ngaybaonghi DESC',
            [$namhoc->id, $namhoc->hocky, $startDate, $endDate]
        );
    }

    /**
     * Get makeup class reports for a date range (parameterized - fixed SQL injection)
     */
    public function getMakeupReports($namhoc, string $startDate, string $endDate)
    {
        if (!$namhoc) {
            return [];
        }

        return DB::select(
            'SELECT DISTINCT(a.tenlop), b.id AS bid, a.id, c.chucdanh, c.hodem, a.phong AS tenphong, a.tiet AS atiet,
             c.ten, b.ngaybaobu, DATE(b.ngaybaobu) AS ngay, b.tiet, a.tuan, a.thu
             FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c
             WHERE a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND a.hocky = ?
             AND b.huy = 0 AND DATE(b.ngaybaobu) >= ? AND DATE(b.ngaybaobu) < ?
             ORDER BY ngaybaobu DESC',
            [$namhoc->id, $namhoc->hocky, $startDate, $endDate]
        );
    }

    /**
     * Get makeup class reports for a specific date (used by theoDoiDon)
     */
    public function getMakeupReportsForDate($currentTerm, string $currentDate, int $hocky = null)
    {
        $hk = $hocky ?? ($currentTerm->hocky ?? $currentTerm['hocky']);

        return DB::select(
            'SELECT DISTINCT(a.tenlop), b.id AS bid, a.id, c.phone, c.chucdanh, c.hodem, a.phong AS tenphong, a.tiet,
             c.ten, b.ngaybaobu, DATE(b.ngaybaobu) AS ngay, d.tenphong, b.tiet, a.tuan, a.thu
             FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_phong AS d
             WHERE a.id = b.id_lhp AND a.id_gv = c.id AND d.id = b.phong AND a.namhoc = ? AND a.hocky = ?
             AND b.huy = 0 AND DATE(b.ngaybaobu) = ? ORDER BY ngaybaobu DESC',
            [$currentTerm->id ?? $currentTerm['id'], $hk, $currentDate]
        );
    }

    /**
     * Check if already reported absence
     */
    public function hasExistingAbsenceReport(int $lhpId, string $ngaynghi): bool
    {
        $daco = DB::select(
            'SELECT * FROM table_baonghi WHERE id_lhp = ? AND ngaybaonghi = ? AND huy = 0',
            [$lhpId, $ngaynghi]
        );

        return count($daco) > 0;
    }

    /**
     * Insert absence report (fixed: raw INSERT to query builder)
     */
    public function createAbsenceReport(int $lhpId, string $ngaynghi, string $lydo): void
    {
        DB::table('table_baonghi')->insert([
            'id_lhp' => $lhpId,
            'ngaybaonghi' => $ngaynghi,
            'thoidiembaonghi' => date('Y-m-d H:i:s'),
            'lydo' => $lydo,
        ]);
    }

    /**
     * Get class info and GV email for notification
     */
    public function getClassInfoForNotification(int $lhpId): array
    {
        $info = DB::select('SELECT * FROM table_lophocphan WHERE id = ?', [$lhpId]);
        $eGV = DB::select(
            'SELECT DISTINCT(b.email) AS email, b.chucdanh, b.hodem, b.ten
             FROM table_svlophocphan AS a, table_giangvien AS b, table_lophocphan AS c
             WHERE a.idlop = c.id AND c.id_gv = b.id AND a.idlop = ?',
            [$lhpId]
        );
        $listemail = DB::select(
            'SELECT b.email FROM table_svlophocphan AS a, table_sinhvien AS b
             WHERE a.masv = b.masv AND a.idlop = ?',
            [$lhpId]
        );

        return compact('info', 'eGV', 'listemail');
    }

    /**
     * Get class list by teacher email
     */
    public function getClassListByTeacherEmail(string $email, $currentTerm)
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_giangvien.email', $email)
            ->where('table_lophocphan.hocky', $currentTerm->hocky ?? $currentTerm['hocky'])
            ->where('table_lophocphan.namhoc', $currentTerm->id ?? $currentTerm['id'])
            ->orderBy('tenlop')
            ->select('table_lophocphan.id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'ghichu')
            ->get();
    }

    /**
     * Insert minh chung (evidence) for attendance inspection (fixed: raw INSERT to query builder)
     */
    public function createMinhChung(int $lhpId, string $type, ?string $ghinhan, string $minhchung): void
    {
        DB::table('table_thanhtra_giogiang')->insert([
            'id_lhp' => $lhpId,
            'type' => $type,
            'ghinhan' => $ghinhan,
            'minhchung' => $minhchung,
            'thoigian' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Get attendance status for classes on a date
     */
    public function getAttendanceStatus(string $currentDate): array
    {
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

        return compact('isdiemdanh', 'isdaydu');
    }

    /**
     * Get doan (defense) sessions for a date
     */
    public function getDoanSessions($currentTerm, string $currentDate, int $tuanhientai)
    {
        return DB::select(
            'SELECT DISTINCT(c.tenphong) AS phong, a.ten, b.ten AS bten, ? AS tuan, a.tiet
             FROM table_doan_hoidong AS a, table_doan_dot AS b, table_phong AS c
             WHERE a.dot_id = b.id AND a.phong_id = c.id AND b.namhoc = ? AND b.hocky = ?
             AND DATE(a.ngaybatdau) = ?',
            [
                $tuanhientai,
                $currentTerm->id ?? $currentTerm['id'],
                $currentTerm->hocky ?? $currentTerm['hocky'],
                $currentDate,
            ]
        );
    }

    /**
     * Acknowledge receipt of absence report
     */
    public function acknowledgeReport(int $id): void
    {
        DB::table('table_baonghi')
            ->where('id', $id)
            ->update(['daotao_nhandon' => 2, 'daotao_nhandon_time' => date('Y-m-d H:i:s')]);
    }

    /**
     * Add overlapping time slot markers
     */
    public function addOverlappingSlots(array &$occupiedSlots, string $tiet, string $thu): void
    {
        // Map of time slots and their overlapping variants
        $slotOverlaps = [
            '1->4' => ['1->2', '1->3', '1->4', '2->3', '2->4', '2->5', '3->4', '3->5', '4->5'],
            '1->2' => ['1->2', '1->3', '1->4', '2->3', '2->4', '2->5'],
            '1->3' => ['1->2', '1->3', '1->4', '2->3', '2->4', '2->5', '3->4', '3->5'],
            '2->3' => ['1->2', '1->3', '1->4', '2->3', '2->4', '2->5', '3->4', '3->5'],
            '2->4' => ['1->2', '1->3', '1->4', '2->3', '2->4', '2->5', '3->4', '3->5', '4->5'],
            '2->5' => ['1->2', '1->3', '1->4', '2->3', '2->4', '2->5', '3->4', '3->5', '4->5'],
            '3->4' => ['1->3', '1->4', '2->3', '2->4', '2->5', '3->4', '3->5', '4->5'],
            '3->5' => ['1->3', '1->4', '2->3', '2->4', '2->5', '3->4', '3->5', '4->5'],
            '4->5' => ['1->4', '2->4', '2->5', '3->4', '3->5', '4->5'],
            '6->7' => ['6->7', '6->8', '6->9', '6->10', '7->8', '7->9', '7->10'],
            '6->8' => ['6->7', '6->8', '6->9', '6->10', '7->8', '7->9', '7->10', '8->9', '8->10'],
            '6->9' => ['6->7', '6->8', '6->9', '6->10', '7->8', '7->9', '7->10', '8->9', '8->10', '9->10'],
            '6->10' => ['6->7', '6->8', '6->9', '6->10', '7->8', '7->9', '7->10', '8->9', '8->10', '9->10'],
            '7->8' => ['6->7', '6->8', '6->9', '6->10', '7->8', '7->9', '7->10', '8->9', '8->10'],
            '7->9' => ['6->7', '6->8', '6->9', '6->10', '7->8', '7->9', '7->10', '8->9', '8->10', '9->10'],
            '7->10' => ['6->7', '6->8', '6->9', '6->10', '7->8', '7->9', '7->10', '8->9', '8->10', '9->10'],
            '8->9' => ['6->8', '6->9', '6->10', '7->8', '7->9', '7->10', '8->9', '8->10', '9->10'],
            '8->10' => ['6->8', '6->9', '6->10', '7->8', '7->9', '7->10', '8->9', '8->10', '9->10'],
            '9->10' => ['6->9', '6->10', '7->9', '7->10', '8->9', '8->10', '9->10'],
        ];

        if (isset($slotOverlaps[$tiet])) {
            foreach ($slotOverlaps[$tiet] as $overlap) {
                $key = $overlap . ' ' . $thu;

                if (!in_array($key, $occupiedSlots)) {
                    $occupiedSlots[] = $key;
                }
            }
        }
    }

    /**
     * Process schedule conflicts
     */
    public function processScheduleConflicts($classList, int $currentWeek): array
    {
        $conflictingClasses = [];
        $occupiedSlots = [];

        // Convert to array if collection
        $classListArray = is_object($classList) && method_exists($classList, 'toArray')
            ? $classList->toArray()
            : $classList;
        // If it's a collection of objects, we need to iterate carefully.
        // The original code iterates and unsets by index.

        // We will collect valid items and return them separately or just return conflicts.
        // However, the controller modifies $lophocphan in place by removing items.
        // Let's iterate and build a new list of filtered classes and conflicts.

        $filteredClassList = [];

        foreach ($classList as $l) {
            $l->tuan = \App\Helpers\Helper::convert_tuan($l->tuan);

            if (1 == $currentWeek) {
                continue;
            }

            if (false !== strpos(',' . $l->tuan . ',', ',' . $currentWeek . ',')) {
                if (false !== strpos($l->tenlop, 'NGHỈ HỌC')) {
                    // Skip this class (it's cancelled)
                    continue;
                }

                if (!in_array($l->tiet . ' ' . $l->thu, $occupiedSlots)) {
                    $occupiedSlots[] = $l->tiet . ' ' . $l->thu;
                    $this->addOverlappingSlots($occupiedSlots, $l->tiet, $l->thu);
                    $filteredClassList[] = $l;
                } else {
                    if ('' != $l->phong && ('A' == $l->phong[0] || 'B' == $l->phong[0])) {
                        $l->phong = 'V.' . $l->phong;
                    }
                    $conflictingClasses[] = $l->tenlop . ' - ' . $l->chucdanh . ' ' . $l->hodem . ' ' . $l->ten
                        . ' - tiết ' . $l->tiet . ' Thứ ' . $l->thu . ' - ' . $l->phong;
                }
            } else {
                // Not in current week
                continue;
            }
        }

        return [
            'filteredLophocphan' => $filteredClassList,
            'monbitrung' => $conflictingClasses,
        ];
    }

    /**
     * Send absence notification email
     */
    public function sendAbsenceNotificationEmail($notifData, string $tenhocphan, string $ngaynghi, string $lydo): bool
    {
        $emailGV = $notifData['eGV'][0]->email;
        $ten = $notifData['eGV'][0]->chucdanh . ' ' . $notifData['eGV'][0]->hodem . ' ' . $notifData['eGV'][0]->ten;

        $temp = explode('-', $ngaynghi);
        $ngaynghiFormatted = $temp[2] . '/' . $temp[1] . '/' . $temp[0];

        $mail = new PHPMailer(true);
        $text = 'Hệ thống quản lý đào tạo thông báo:<br/><br/>Hệ thống ghi nhận GV <b>' . $ten
            . '</b> báo nghỉ lớp học phần <b>' . $tenhocphan
            . '</b>.<br/>Thông tin cụ thể như sau:<br/><br/>- Thời gian nghỉ: ' . $ngaynghiFormatted
            . '<br/>- Lý do: ' . $lydo
            . '<br/> <br/> Đây là email tự động, vui lòng không phản hồi lại email này.';

        try {
            $mail->isSMTP();
            $mail->SMTPDebug = 0;
            $mail->SMTPAuth = true;
            $mail->SMTPSecure = env('MAIL_ENCRYPTION', 'ssl');
            $mail->Host = env('MAIL_HOST', 'smtp.gmail.com');
            $mail->Port = env('MAIL_PORT', 465);
            $mail->IsHTML(true);
            $mail->Username = env('MAIL_USERNAME', 'no-reply@sict.udn.vn');
            $mail->Password = env('MAIL_PASSWORD', 'noreply1234');
            $mail->CharSet = 'UTF-8';
            $mail->SetFrom(env('MAIL_FROM_ADDRESS', $emailGV), $ten);
            $mail->Subject = '[Hệ thống quản lý đào tạo] Báo nghỉ học phần ' . $tenhocphan
                . ' ngày ' . $ngaynghiFormatted;
            $mail->Body = $text;
            $mail->AddAddress($emailGV, $ten);
            $mail->AddAddress(setting('email.daotao', 'daotao@vku.udn.vn'), 'Phòng Đào tạo');
            $mail->AddAddress(setting('email.thanhtraphapche', 'thanhtraphapche@vku.udn.vn'), 'Phòng Thanh tra Pháp chế');

            foreach ($notifData['listemail'] as $e) {
                $mail->AddAddress($e->email);
            }

            return $mail->Send();
        } catch (\Exception $e) {
            // Log error
            return false;
        }
    }

    public function handleEvidenceUpload($files, int $id, string $type, ?string $ghinhan): void
    {
        $minhchung = '';
        $year = date('Y');
        $month = date('m');

        foreach ($files as $file) {
            $fileType = $file->getClientOriginalExtension();
            $allowed = ['doc', 'docx', 'xls', 'xlsx', 'pptx', 'ppt', 'zip', 'rar', 'gif', 'png', 'jpg', 'pdf'];

            if (in_array(strtolower($fileType), $allowed)) {
                $filename = time() . '-' . \Illuminate\Support\Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), '-') . '.' . $fileType;
                
                $path = $file->storeAs('uploads/' . $year . '/' . $month, $filename, 'r2');
                /** @var \Illuminate\Filesystem\FilesystemAdapter $r2Disk */
                $r2Disk = \Illuminate\Support\Facades\Storage::disk('r2');
                $url = $r2Disk->url($path);
                
                $minhchung .= $url . '||';
            }
        }

        if (!empty($minhchung)) {
            $this->createMinhChung($id, $type, $ghinhan, $minhchung);
        }
    }

    /**
     * Merge summer semester schedule if applicable
     */
    public function mergeSummerSemesterSchedule(
        $classList,
        $currentTerm,
        ?string $today = null
    ): \Illuminate\Support\Collection {
        $currentWeek = $this->getCurrentWeek();

        // Merge second semester if applicable
        if (1 == $currentTerm->hocky && $currentWeek >= 21) {
            $nh2 = clone $currentTerm;
            $nh2->hocky = 2;
            $classList2 = $this->buildScheduleQuery($nh2, $today)
                ->orderBy('tiet')
                ->select(
                    'table_lophocphan.id',
                    'tenlop',
                    'soluong',
                    'tuan',
                    'phong',
                    'thu',
                    'tiet',
                    'table_lophocphan.ghichu',
                    'chucdanh',
                    'hodem',
                    'ten'
                )
                ->get();

            if (null != $classList) {
                return $classList->merge($classList2);
            }

            return $classList2;
        }

        return $classList;
    }

    /**
     * Get current week number
     */
    public function getCurrentWeek(): int
    {
        return \App\Helpers\NamHocHelper::getCurrentWeek();
    }

    /**
     * Get teacher info by email.
     */
    public function getTeacherByEmail($email, $fields = ['id', 'hodem', 'ten', 'email'])
    {
        return $this->giangvienService->findByEmail($email, $fields);
    }

    /**
     * Get teacher info by username.
     */
    public function getTeacherByUsername($username)
    {
        return $this->giangvienService->findByUsername($username, ['id', 'hodem', 'ten', 'email']);
    }

    /**
     * Get teacher by ID.
     */
    public function getTeacherById($id)
    {
        return $this->giangvienService->findById($id, ['id', 'hodem', 'ten', 'email']);
    }

    /**
     * Get all academic years.
     */
    public function getAcademicYears()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)->get()->toArray();
    }

    /**
     * Get current academic year.
     */
    public function getCurrentAcademicYear()
    {
        $nh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)->first();

        return $nh ?? null;
    }

    /**
     * Get semester preference from DB and apply to session.
     */
    public function applySemesterPreference($email, &$currentTerm)
    {
        $select = DB::select('SELECT namhoc, hocky FROM table_namhoc_hocky_hienhanh WHERE email = ?', [$email]);

        if (count($select) > 0) {
            session()->put('namhoc', $select[0]->namhoc);
            session()->put('hocky', $select[0]->hocky);
            $currentTerm->id = $select[0]->namhoc;
            $currentTerm->hocky = $select[0]->hocky;
        }
    }

    /**
     * Resolve teacher email from session.
     */
    public function resolveTeacherEmail()
    {
        $email = session()->get('email');

        if (null == $email && \Illuminate\Support\Facades\Auth::check()) {
            $user = \Illuminate\Support\Facades\Auth::user()->username;
            $teacherInfo = $this->getTeacherByUsername($user);

            if ($teacherInfo) {
                $email = $teacherInfo->email;
            }
        }

        return $email;
    }

    /**
     * Get data for the getDSBN (absence list) page.
     */
    public function getAbsenceListPageData()
    {
        $email = $this->resolveTeacherEmail();
        $teacherInfo = $this->getTeacherByEmail($email);

        if (null == $teacherInfo) {
            return null;
        }

        $namhoc = $this->getAcademicYears();
        $currentTerm = $this->getCurrentAcademicYear();
        $classList = $this->getClassListForBaoNghi($currentTerm);

        return [
            'dsLophp' => $classList,
            'namhoc' => $namhoc,
            'ttGv' => $teacherInfo,
            'nhHienhanh' => $currentTerm,
        ];
    }

    /**
     * Get data for getBaoNghi page.
     */
    public function getBaoNghiPageData($queryDate = null)
    {
        $email = session()->get('email');
        $teacherInfo = $this->getTeacherByEmail($email);
        $currentTerm = $this->getCurrentAcademicYear();

        $this->applySemesterPreference(session()->get('email'), $currentTerm);

        $current = $queryDate ?? date('Y-m-d');
        $today = date('D', strtotime($current));
        $today = $this->translateDay($today);

        $namhoc = $this->getAcademicYears();

        $classList = $this->buildScheduleQuery($currentTerm, $today)
            ->orderBy('tiet')
            ->select(
                'table_lophocphan.id',
                'tenlop',
                'soluong',
                'tuan',
                'phong',
                'thu',
                'tiet',
                'table_lophocphan.ghichu',
                'chucdanh',
                'hodem',
                'ten'
            )
            ->get();

        $currentWeek = $this->getCurrentWeek();
        $classList = $this->mergeSummerSemesterSchedule($classList, $currentTerm, $today);
        $attendance = $this->getAttendanceStatus($current);

        return [
            'dsLophp' => $classList,
            'namhoc' => $namhoc,
            'ttGv' => $teacherInfo,
            'nhHienhanh' => $currentTerm,
        ] + $attendance;
    }

    /**
     * Get data for getThongKe page.
     */
    public function getThongKePageData($khoa = null)
    {
        $email = session()->get('email');
        $namhocArr = $this->academicYearService->getAllAcademicYears();
        $namhoc = json_decode(json_encode($namhocArr));
        $currentTermArr = $this->academicYearService->getCurrentAcademicYear();
        $currentTerm = json_decode(json_encode($currentTermArr));
        $teacherInfo = $this->getTeacherByEmail($email);

        $classList = $this->buildScheduleQuery($currentTerm, null, null, null, $khoa)
            ->orderBy('tenlop')
            ->select(
                'table_lophocphan.id',
                'chucdanh',
                'hodem',
                'ten',
                'tenlop',
                'soluong',
                'tuan',
                'phong',
                'thu',
                'tiet',
                'ghichu'
            )
            ->get();

        return [
            'dsLophp' => $classList,
            'namhoc' => $namhoc,
            'ttGv' => $teacherInfo,
            'nhHienhanh' => $currentTerm,
            'khoa' => $khoa,
        ];
    }

    /**
     * Get data for getBaoDayBuFull page.
     */
    public function getBaoDayBuFullPageData()
    {
        $email = $this->resolveTeacherEmail();
        $teacherInfo = $this->giangvienService->findByEmail($email);

        $namhoc = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)->orderBy('nambatdau', 'desc')->orderBy('id', 'desc')->get()->toArray();
        $currentTerm = $this->getCurrentAcademicYear();

        $classList = $this->getClassListByTeacherEmail($email, $currentTerm);

        return [
            'dsLophp' => $classList,
            'namhoc' => $namhoc,
            'ttGv' => $teacherInfo,
            'nhHienhanh' => $currentTerm,
        ];
    }

    /**
     * Get data for daybu page.
     */
    public function getDayBuPageData($teacherId)
    {
        $teacherInfo = $this->getTeacherById($teacherId);
        $namhoc = $this->getAcademicYears();
        $currentTerm = $this->getCurrentAcademicYear();
        $classList = $this->getClassListByTeacherEmail($teacherInfo->email, $currentTerm);

        return [
            'dsLophp' => $classList,
            'namhoc' => $namhoc,
            'ttGv' => $teacherInfo,
            'nhHienhanh' => $currentTerm,
        ];
    }

    /**
     * Get data for getTimNgayTrong page.
     */
    public function getTimNgayTrongPageData($request = null)
    {
        $email = session()->get('email');
        $teacherInfo = $this->getTeacherByEmail($email);
        $namhoc = $this->getAcademicYears();
        $currentTerm = $this->getCurrentAcademicYear();

        if (null == $currentTerm) {
            $filterId = $request ? $request->query('id') : null;
            $search = $request ? $request->query('search') : null;
            $thuFilter = $request ? $request->query('thu') : null;
            $tietFilter = $request ? $request->query('tiet') : null;
            $phongFilter = $request ? $request->query('phong') : null;

            return [
                'dsLophp' => new \Illuminate\Pagination\LengthAwarePaginator([], 0, 30),
                'namhoc' => $namhoc,
                'ttGv' => $teacherInfo,
                'nhHienhanh' => null,
                'trongsoMap' => [],
                'dsdkkhoiluong' => [],
                'phongList' => collect(),
                'filters' => [
                    'search' => $search,
                    'thu' => $thuFilter,
                    'tiet' => $tietFilter,
                    'phong' => $phongFilter,
                    'id' => $filterId,
                ],
            ];
        }

        $query = $this->buildScheduleQuery($currentTerm);

        // Apply filters
        $filterId = $request ? $request->query('id') : null;
        $search = $request ? $request->query('search') : null;
        $thuFilter = $request ? $request->query('thu') : null;
        $tietFilter = $request ? $request->query('tiet') : null;
        $phongFilter = $request ? $request->query('phong') : null;

        if ($filterId) {
            $query->where('table_lophocphan.id', $filterId);
        }
        if ($search) {
            $query->where('tenlop', 'LIKE', "%{$search}%");
        }
        if ($thuFilter) {
            $query->where('table_lophocphan.thu', $thuFilter);
        }
        if ($tietFilter) {
            $query->where('table_lophocphan.tiet', $tietFilter);
        }
        if ($phongFilter) {
            $query->where('table_lophocphan.phong', 'LIKE', "%{$phongFilter}%");
        }

        $classList = $query->orderBy('tenlop')
            ->select(
                'table_lophocphan.id',
                'chucdanh',
                'hodem',
                'ten',
                'tenlop',
                'soluong',
                'tuan',
                'phong',
                'thu',
                'tiet',
                'ghichu'
            )
            ->paginate(30);

        // Pre-load trongso data for all classes on this page to avoid N+1
        $classIds = $classList->pluck('id')->toArray();
        $trongsoMap = [];
        if (!empty($classIds)) {
            $trongsoRows = DB::table('table_trongso_lhp')
                ->whereIn('id_lhp', $classIds)
                ->where('id_trongso', 6)
                ->pluck('id_lhp')
                ->toArray();
            $trongsoMap = array_flip($trongsoRows);
        }

        // Pre-load student enrollments for current page classes
        $dsdkkhoiluong = [];
        if (!empty($classIds)) {
            $enrollments = DB::table('table_svlophocphan')
                ->whereIn('idlop', $classIds)
                ->where('namhoc', $currentTerm->id ?? ($currentTerm['id'] ?? null))
                ->where('hocky', $currentTerm->hocky ?? ($currentTerm['hocky'] ?? null))
                ->select('idlop', 'masv')
                ->get();
            foreach ($enrollments as $e) {
                $dsdkkhoiluong[$e->idlop][] = $e->masv;
            }
        }

        // Get distinct rooms for filter dropdown
        $phongList = DB::table('table_lophocphan')
            ->where('namhoc', $currentTerm->id ?? ($currentTerm['id'] ?? null))
            ->where('hocky', $currentTerm->hocky ?? ($currentTerm['hocky'] ?? null))
            ->whereNotNull('phong')
            ->where('phong', '!=', '')
            ->distinct()
            ->orderBy('phong')
            ->pluck('phong');

        return [
            'dsLophp' => $classList,
            'namhoc' => $namhoc,
            'ttGv' => $teacherInfo,
            'nhHienhanh' => $currentTerm,
            'trongsoMap' => $trongsoMap,
            'dsdkkhoiluong' => $dsdkkhoiluong,
            'phongList' => $phongList,
            'filters' => [
                'search' => $search,
                'thu' => $thuFilter,
                'tiet' => $tietFilter,
                'phong' => $phongFilter,
                'id' => $filterId,
            ],
        ];
    }

    /**
     * Get data for getTheoDoiDon page.
     */
    public function getTheoDoiDonPageData($queryDate = null)
    {
        $namhoc = $this->getAcademicYears();
        $currentTerm = $this->getCurrentAcademicYear();

        $now = getdate();
        $currentDate = $queryDate ?? ($now['year'] . '-' . $now['mon'] . '-' . $now['mday']);
        $today = date('D', strtotime($currentDate));
        $today = $this->translateDay($today);

        $classList = $this->buildScheduleQuery($currentTerm, $today)
            ->orderBy('tiet')
            ->select(
                'table_lophocphan.id',
                'phone',
                'tenlop',
                'soluong',
                'tuan',
                'phong',
                'thu',
                'tiet',
                'table_lophocphan.ghichu',
                'chucdanh',
                'hodem',
                'ten'
            )
            ->get();

        $currentWeek = $this->getCurrentWeek();
        $currentWeek = isset($_GET['tuan']) ? $_GET['tuan'] : $currentWeek;

        $makeupClasses = $this->getMakeupReportsForDate($currentTerm, $currentDate);

        // Merge second semester
        if (1 == $currentTerm->hocky && $currentWeek >= 21) {
            $nh2 = clone $currentTerm;
            $nh2->hocky = 2;
            $classList2 = $this->buildScheduleQuery($nh2, $today)
                ->orderBy('tiet')
                ->select(
                    'table_lophocphan.id',
                    'tenlop',
                    'soluong',
                    'tuan',
                    'phong',
                    'thu',
                    'tiet',
                    'table_lophocphan.ghichu',
                    'chucdanh',
                    'hodem',
                    'ten'
                )
                ->get();

            if (null != $classList) {
                $classList = $classList->merge($classList2);
            }
        }

        $processedIds = [];

        foreach ($makeupClasses as $b) {
            $b->thu = $today;
            $b->tuan = $currentWeek;
            $b->phong = $b->tenphong;
            $b->tiet = str_replace('-', '->', $b->tiet);

            if (!in_array($b->bid, $processedIds)) {
                $b->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> HỌC BÙ " . $b->tenlop;
                $processedIds[] = $b->bid;
                $classList[] = $b;
            }
        }

        // Doan sessions
        $doan = $this->getDoanSessions($currentTerm, $currentDate, $currentWeek);

        foreach ($doan as $b) {
            $b->chucdanh = '';
            $b->hodem = '';
            $b->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> <b>BẢO VỆ</b> " . $b->bten;
            $b->thu = $today;
            $b->tuan = $currentWeek;
            $classList[] = $b;
        }

        $attendance = $this->getAttendanceStatus($currentDate);

        // Pending absence reports (daotao_nhandon = 0 or 1)
        $chuanopdon = DB::select(
            "SELECT b.tenlop, c.phone, c.chucdanh, c.hodem, c.ten, a.*, b.id as bid
             FROM table_baonghi AS a, table_lophocphan AS b, table_giangvien AS c
             WHERE a.id_lhp = b.id AND b.id_gv = c.id
             AND (a.daotao_nhandon = 1 OR a.daotao_nhandon = 0)
             AND date(a.ngaybaonghi) > '2021-10-07'"
        );

        // Pre-load evidence (minh chứng) for all class IDs to avoid N+1 queries in loop
        $allBids = array_map(function ($item) {
            return $item->bid;
        }, $chuanopdon);
        $minhchungMap = [];

        if (!empty($allBids)) {
            $placeholders = implode(',', array_fill(0, count($allBids), '?'));
            $minhchungRows = DB::select(
                "SELECT idlop, minhchung FROM table_thanhtra WHERE idlop IN ({$placeholders}) AND minhchung != ''",
                $allBids
            );

            foreach ($minhchungRows as $row) {
                $minhchungMap[$row->idlop] = $row->minhchung;
            }
        }

        // Completed absence reports (daotao_nhandon = 2)
        $danopdon = DB::select(
            'SELECT b.tenlop, c.phone, c.chucdanh, c.hodem, c.ten, a.*
             FROM table_baonghi AS a, table_lophocphan AS b, table_giangvien AS c
             WHERE a.id_lhp = b.id AND b.id_gv = c.id AND (a.daotao_nhandon = 2)'
        );

        return [
            'dsLophp' => $classList,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $namhoc,
            'today' => $today,
            'chuanopdon' => $chuanopdon,
            'minhchungMap' => $minhchungMap,
            'danopdon' => $danopdon,
        ] + $attendance;
    }

    /**
     * Get data for getTimLichTrong (timetable search) page.
     */
    public function getTimLichTrongPageData(string $masvStr, ?int $tuan = null)
    {
        $masvs = explode(',', $masvStr);
        $namhoc = $this->getCurrentAcademicYear();

        if (null == $namhoc) {
            return [
                'lophocphan' => [],
                'tt_sv' => null,
                'namhoc' => null,
                'tuanhientai' => $tuan ?? 1,
                'thoigiankhoa' => null,
            ];
        }

        $doan = CacheHelper::get('config/string_doan.json');
        $doanValues = isset($doan->values) ? explode(',', $doan->values) : [];

        $lophocphan = $this->getStudentSchedule($masvs, $namhoc, $doanValues, (int)$namhoc->hocky);

        if (2 == $namhoc->hocky) {
            $dsLophp2 = $this->getStudentSchedule($masvs, $namhoc, $doanValues, 3);
            $lophocphan = $lophocphan->merge($dsLophp2);
        }

        // Student info for the view (using first student from input as fallback)
        $tt_sv = \App\Entity\Sinhvien::select('id', 'hodem', 'ten', 'masv')
            ->whereIn('masv', $masvs)
            ->first();

        $tuanhientai = $tuan ?? $this->getCurrentWeek();

        $nhHienhanh2 = \App\Helpers\NamHocHelper::getPreferredNamHoc();

        $ngaybatdau2 = strtotime($nhHienhanh2->batdaunamhoc ?? date('Y-m-d'));
        $ngaythu2 = gmdate('Y-m-d', $ngaybatdau2 + ($tuanhientai - 1) * 7 * 24 * 60 * 60 + 7 * 60 * 60);
        $ngaythu7 = gmdate('Y-m-d', $ngaybatdau2 + ($tuanhientai - 1) * 7 * 24 * 60 * 60 + 7 * 24 * 60 * 60 + 7 * 60 * 60);

        $baonghi = $this->getAbsenceReports($namhoc, $ngaythu2, $ngaythu7);

        foreach ($baonghi as $b) {
            foreach ($lophocphan as $l) {
                if ($b->id == $l->id) {
                    $l->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> NGHỈ HỌC <br/>" . $l->tenlop;
                }
            }
        }

        $baobu = $this->getMakeupReports($namhoc, $ngaythu2, $ngaythu7);
        $processedIds = [];

        foreach ($baobu as $b) {
            foreach ($lophocphan as $l) {
                if ($b->id == $l->id) {
                    $dayofweek = date('w', strtotime($b->ngaybaobu));
                    $thuArr = [0 => 'CN', 1 => 'Hai', 2 => 'Ba', 3 => 'Tư', 4 => 'Năm', 5 => 'Sáu', 6 => 'Bảy'];
                    $b->thu = $thuArr[$dayofweek] ?? '';
                    $b->tuan = $tuanhientai;
                    $b->phong = $b->tenphong;
                    $b->tiet = str_replace(['-->', '-'], '->', $b->tiet);

                    if (!in_array($b->bid, $processedIds)) {
                        $processedIds[] = $b->bid;
                        $b->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> HỌC BÙ <br/>" . $b->tenlop;
                        $lophocphan[] = $b;
                    }
                }
            }
        }

        $conflictResult = $this->processScheduleConflicts($lophocphan, $tuanhientai);
        $lophocphan = $conflictResult['filteredLophocphan'];

        $trangthai = CacheHelper::get('config/hocphi_khoahethong.json');
        $thoigiankhoa = null;

        if (null != $trangthai && isset($trangthai[0]->thoigiankhoa)) {
            $thoigiankhoa = strtotime($trangthai[0]->thoigiankhoa);
        }

        return [
            'lophocphan' => $lophocphan,
            'tt_sv' => $tt_sv,
            'namhoc' => $this->getCurrentAcademicYear(),
            'tuanhientai' => $tuanhientai,
            'thoigiankhoa' => $thoigiankhoa,
        ];
    }
}
