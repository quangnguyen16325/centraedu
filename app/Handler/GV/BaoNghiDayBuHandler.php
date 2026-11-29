<?php

namespace App\Handler\GV;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Entity\Namhoc;
use App\Service\GiangvienService;
use PHPMailer\PHPMailer\PHPMailer;
use App\DTO\GV\ScheduleAdjustmentDTO;

use App\Helpers\CacheHelper;
class BaoNghiDayBuHandler
{
    private GiangvienService $giangvienService;

    public function __construct(GiangvienService $giangvienService)
    {
        $this->giangvienService = $giangvienService;
    }

    /**
     * Standardize academic year and semester retrieval.
     */
    public function applySessionOverrides(?object $dto = null): array
    {
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();
        $namhocId = $nhHienhanh?->id ?? 1;
        $hocky = $nhHienhanh?->hocky ?? 1;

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
     * Get class list for leave/makeup reporting (getDSBN).
     */
    public function getLeaveReportClassList(?object $dto = null)
    {
        $email = session()->get('email');

        $teacherInfo = $this->giangvienService->findByEmail($email, ['chucdanh', 'id', 'hodem', 'ten']);

        if (null == $teacherInfo) {
            return null;
        }

        $academicYears = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('nambatdau', 'desc')->orderBy('id', 'desc')->get()->toArray();
        $context = $this->applySessionOverrides($dto);
        $currentTerm = (object)$context;

        $projectConfig = CacheHelper::get('config/string_doan.json');
        $projectValues = explode(',', $projectConfig->values);

        $classConfig = CacheHelper::get('config/string_lopsh.json');
        $classValues = [$classConfig];

        $classList = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_giangvien.email', $email)
            ->where('table_lophocphan.hocky', $currentTerm->hocky)
            ->where('table_lophocphan.namhoc', $currentTerm->id)
            ->whereNotIn('table_lophocphan.id_hocphan', $projectValues)
            ->whereNotIn('table_lophocphan.id_hocphan', $classValues)
            ->orderBy('tenlop', 'ASC')
            ->orderBy('lhp_id', 'ASC')
            ->orderBy('tuan', 'ASC')
            ->select('table_lophocphan.id', 'table_lophocphan.id_hocphan', 'table_lophocphan.lhp_id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'ghichu')->get();

        $projectClassList = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_giangvien.email', $email)
            ->where('table_lophocphan.hocky', $currentTerm->hocky)
            ->where('table_lophocphan.namhoc', $currentTerm->id)
            ->whereIn('table_lophocphan.id_hocphan', $projectValues)
            ->orderBy('tenlop', 'ASC')
            ->orderBy('lhp_id', 'ASC')
            ->orderBy('tuan', 'ASC')
            ->select('table_lophocphan.id', 'table_lophocphan.id_hocphan', 'table_lophocphan.lhp_id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'ghichu')->get();

        $allowedSubjectsRaw = DB::select('SELECT b.id FROM table_baonghi AS a, table_lophocphan AS b WHERE a.huy = 0 AND a.id_lhp = b.id AND b.namhoc = ' . $currentTerm->id . ' AND hocky = ' . $currentTerm->hocky . ' AND b.id_gv = ' . $teacherInfo->id . ' GROUP BY b.id HAVING COUNT(b.id) >=2');

        $nextTermConfig = \App\Helpers\NamHocHelper::getPreferredNamHoc();
        $startWeek = $nextTermConfig->batdaunamhoc;
        $startDate = strtotime($startWeek);
        $diff = time() - $startDate;
        $currentWeek = (int)ceil(($diff / (60 * 60 * 24)) / 7);
        $currentWeek = isset($_GET['tuan']) ? $_GET['tuan'] : $currentWeek;
        $currentWeek = (int)$currentWeek;

        if (1 == $currentTerm->hocky && $currentWeek < 25) {
            $classList2 = DB::table('table_lophocphan')
                ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
                ->where('table_giangvien.email', $email)
                ->where('table_lophocphan.hocky', 2)
                ->where('table_lophocphan.namhoc', $currentTerm->id)
                ->whereNotIn('table_lophocphan.id_hocphan', $projectValues)
                ->whereNotIn('table_lophocphan.id_hocphan', $classValues)
                ->orderBy('tenlop', 'ASC')
                ->orderBy('lhp_id', 'ASC')
                ->orderBy('tuan', 'ASC')
                ->select('table_lophocphan.id', 'table_lophocphan.id_hocphan', 'table_lophocphan.lhp_id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'ghichu')->get();

            $classList = $classList->merge($classList2);

            $dsLopdoan = DB::table('table_lophocphan')
                ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
                ->where('table_giangvien.email', $email)
                ->where('table_lophocphan.hocky', $currentTerm->hocky)
                ->where('table_lophocphan.namhoc', $currentTerm->id)
                ->whereIn('table_lophocphan.id_hocphan', $projectValues)
                ->orderBy('tenlop', 'ASC')
                ->orderBy('lhp_id', 'ASC')
                ->orderBy('tuan', 'ASC')
                ->select('table_lophocphan.id', 'table_lophocphan.id_hocphan', 'table_lophocphan.lhp_id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'ghichu')->get();

            $allowedSubjectsRaw = DB::select('SELECT b.id FROM table_baonghi AS a, table_lophocphan AS b WHERE a.huy = 0 AND  a.id_lhp = b.id AND b.namhoc = ' . $currentTerm->id . ' AND hocky = ' . $currentTerm->hocky . ' AND b.id_gv = ' . $teacherInfo->id . ' GROUP BY b.id HAVING COUNT(b.id) >=2');
        }

        $allowedSubjects = [];

        if (null != $allowedSubjectsRaw) {
            foreach ($allowedSubjectsRaw as $k) {
                $allowedSubjects[] = $k->id;
            }
        }

        return compact('classList', 'projectClassList', 'academicYears', 'teacherInfo', 'currentTerm', 'allowedSubjects');
    }

    /**
     * Process leave notification with email (setBaoNghi).
     */
    public function processLeaveNotification(ScheduleAdjustmentDTO $dto)
    {
        $id = $dto->id;
        $leaveDate = $dto->date;
        $reason = $dto->reason;
        $subjectName = $dto->subjectName;

        if (strtotime($leaveDate) - time() < 0) {
            Session::flash('flash_message', '<span style="color: red">Bạn không thể báo nghỉ lớp ' . $subjectName . ' vì thời gian báo nghỉ phải tối thiểu trước thời điểm nghỉ 01 ngày để sinh viên và các đơn vị liên quan nắm thông tin. Vui lòng chọn lại.');

            return false;
        }

        $existingRequest = DB::select('SELECT * FROM table_baonghi WHERE id_lhp = ? AND ngaybaonghi = ? AND huy = 0', [$id, $leaveDate]);

        if (count($existingRequest) > 0) {
            Session::flash('flash_message', '<span style=color:red>Thầy cô đã thông báo nghỉ Lớp học phần ' . $subjectName . ' vào ngày ' . $leaveDate . ' rồi. Vui lòng chọn ngày khác</span>');

            return false;
        }

        DB::update('insert into table_baonghi(id_lhp, ngaybaonghi, thoidiembaonghi, lydo) VALUES(?, ?, ?, ?)', [$id, $leaveDate, date('Y-m-d h:m:s'), $reason]);

        $gv = DB::select('SELECT b.email, b.hodem, b.ten,b.chucdanh FROM table_lophocphan AS a, table_giangvien AS b WHERE a.id_gv = b.id AND a.id = ?', [$id]);

        $teacherEmail = '';
        $teacherName = '';

        if (count($gv) > 0) {
            $teacherEmail = $gv[0]->email;
            $teacherName = $gv[0]->chucdanh . ' ' . $gv[0]->hodem . ' ' . $gv[0]->ten;
        }

        $emailList = DB::select('SELECT b.email FROM table_svlophocphan AS a, table_sinhvien AS b WHERE a.masv = b.masv AND a.idlop = ?', [$id]);

        if (true) {
            $temp = explode('-', $leaveDate);
            $formattedLeaveDate = $temp[2] . '/' . $temp[1] . '/' . $temp[0];

            $text = 'Hệ thống quản lý đào tạo thông báo:<br/><br/>Hệ thống ghi nhận GV <b>' . $teacherName . '</b> báo nghỉ lớp học phần <b>' . $subjectName . '</b>.<br/>Thông tin cụ thể như sau:<br/><br/>- Thời gian nghỉ: ' . $formattedLeaveDate . '<br/>- Lý do: ' . $reason . '<br/> <br/> Đây là email tự động, vui lòng không phản hồi lại email này.';

            $mail = new PHPMailer(true);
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
            $mail->SetFrom(env('MAIL_FROM_ADDRESS', $teacherEmail), $teacherName);
            $mail->Subject = '[Hệ thống quản lý đào tạo] Báo nghỉ học phần ' . $subjectName . ' ngày ' . $formattedLeaveDate;
            $mail->Body = $text;
            $mail->AddAddress($teacherEmail, $teacherName);
            $mail->AddAddress(setting('email.daotao', 'daotao@vku.udn.vn'), 'Phòng Đào tạo');
            $mail->AddAddress(setting('email.thanhtraphapche', 'thanhtraphapche@vku.udn.vn'), 'Phòng Thanh tra Pháp chế');
            $mail->AddBCC(setting('email.bcc_admin', 'natuan@vku.udn.vn'));

            foreach ($emailList as $e) {
                if ('' == trim($e->email)) {
                    continue;
                }
                $mail->AddAddress($e->email);
            }

            if ($mail->Send()) {
                Session::flash('flash_message', 'Đã ghi nhận báo nghỉ của thầy cô và thông báo email cho Lớp học phần ' . $subjectName);
            } else {
                Session::flash('flash_message', 'Đã ghi nhận báo nghỉ của thầy cô Lớp học phần ' . $subjectName);
            }
        }

        return true;
    }

    /**
     * Cancel leave notification with email (setHuyBaoNghi).
     */
    public function cancelLeaveNotification($id, $email)
    {
        if (null == $email) {
            $user = Auth::user()->username;
            $teacherInfo = $this->giangvienService->findByUsername($user, ['id', 'hodem', 'ten', 'email']);
            $email = $teacherInfo->email;
        }
        $teacherInfo = $this->giangvienService->findByEmail($email, ['chucdanh', 'id', 'hodem', 'ten']);

        $existingRequest = DB::select('SELECT b.id_gv, a.id_lhp, DATE(a.ngaybaonghi) AS ngaybaonghi, b.tenlop AS tenhocphan FROM table_baonghi AS a, table_lophocphan AS b WHERE a.id_lhp = b.id AND a.id = ? AND b.id_gv = ? ', [$id, $teacherInfo->id]);

        if (0 == count($existingRequest)) {
            Session::flash('flash_message', '<span style=color:red>Thầy cô không có quyền truy cập</span>');

            return 'gv/bao-nghi';
        }

        DB::update('update table_baonghi SET huy =? WHERE  id= ?', [1, $id]);

        $gv = DB::select('SELECT b.email, b.hodem, b.ten,b.chucdanh FROM table_baonghi AS a, table_giangvien AS b, table_lophocphan AS c  WHERE  a.id_lhp = c.id AND c.id_gv = b.id AND a.id = ?', [$id]);

        $teacherEmail = '';
        $teacherName = '';

        if (count($gv) > 0) {
            $teacherEmail = $gv[0]->email;
            $teacherName = $gv[0]->chucdanh . ' ' . $gv[0]->hodem . ' ' . $gv[0]->ten;
        }

        $emailList = DB::select('SELECT b.email FROM table_svlophocphan AS a, table_sinhvien AS b WHERE a.masv = b.masv AND a.idlop = ?', [$existingRequest[0]->id_lhp]);

        if (true) {
            $temp = explode('-', $existingRequest[0]->ngaybaonghi);
            $leaveDate = $temp[2] . '/' . $temp[1] . '/' . $temp[0];

            $text = 'Hệ thống quản lý đào tạo thông báo:<br/><br/>Hệ thống ghi nhận GV <b>' . $teacherName . '</b> HỦY BÁO NGHỈ lớp học phần <b>' . $existingRequest[0]->tenhocphan . '</b>.<br/><br/>- Thời gian hủy nghỉ: ' . $leaveDate . '<br/>- Sinh viên và giảng viên chú ý vẫn đi học theo lịch như bình thường. Bộ phận đào tạo và thanh tra giảng dạy sẽ ghi nhận việc học tập như thời khóa biểu bình thường vào ' . $leaveDate . '.<br/> <br/> Đây là email tự động, vui lòng không phản hồi lại email này.';

            $mail = new PHPMailer(true);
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
            $mail->SetFrom(env('MAIL_FROM_ADDRESS', $teacherEmail), $teacherName);
            $mail->Subject = '[Hệ thống quản lý đào tạo] GV HỦY BÁO NGHỈ học phần ' . $existingRequest[0]->tenhocphan . ' ngày ' . $leaveDate;
            $mail->Body = $text;
            $mail->AddAddress($teacherEmail, $teacherName);
            $mail->AddAddress(setting('email.daotao', 'daotao@vku.udn.vn'), 'Phòng Đào tạo');
            $mail->AddAddress(setting('email.thanhtraphapche', 'thanhtraphapche@vku.udn.vn'), 'Phòng Thanh tra Pháp chế');
            $mail->AddBCC(setting('email.bcc_admin', 'natuan@vku.udn.vn'));

            foreach ($emailList as $e) {
                if ('' == trim($e->email)) {
                    continue;
                }
                $mail->AddAddress($e->email);
            }

            if ($mail->Send()) {
                Session::flash('flash_message', 'Đã ghi nhận hủy báo nghỉ của thầy cô và thông báo email cho Lớp học phần ' . $existingRequest[0]->tenhocphan);
            } else {
                Session::flash('flash_message', 'Đã ghi nhận hủy báo nghỉ của thầy cô Lớp học phần ' . $existingRequest[0]->tenhocphan);
            }
        }

        return 'gv/bao-nghi';
    }

    /**
     * Cancel makeup class notification with email (setHuyBaoBu).
     */
    public function cancelMakeupNotification($id, $email)
    {
        if (null == $email) {
            $user = Auth::user()->username;
            $ttGv = $this->giangvienService->findByUsername($user, ['id', 'hodem', 'ten', 'email']);
            $email = $ttGv->email;
        }
        $ttGv = $this->giangvienService->findByEmail($email, ['chucdanh', 'id', 'hodem', 'ten']);

        $daco = DB::select('SELECT b.id_gv, a.id_lhp, DATE(a.ngaybaobu) AS ngaybaobu, b.tenlop AS tenhocphan FROM table_daybu AS a, table_lophocphan AS b WHERE a.id_lhp = b.id AND a.id = ? AND b.id_gv = ? ', [$id, $ttGv->id]);

        if (0 == count($daco)) {
            Session::flash('flash_message', '<span style=color:red>Thầy cô không có quyền truy cập</span>');

            return 'gv/bao-bu';
        }

        DB::update('update table_daybu SET huy =? WHERE  id= ?', [1, $id]);

        $gv = DB::select('SELECT b.email, b.hodem, b.ten,b.chucdanh FROM table_daybu AS a, table_giangvien AS b, table_lophocphan AS c  WHERE  a.id_lhp = c.id AND c.id_gv = b.id AND a.id = ?', [$id]);

        $emailgv = '';
        $ten = '';

        if (count($gv) > 0) {
            $emailgv = $gv[0]->email;
            $ten = $gv[0]->chucdanh . ' ' . $gv[0]->hodem . ' ' . $gv[0]->ten;
        }

        $listemail = DB::select('SELECT b.email FROM table_svlophocphan AS a, table_sinhvien AS b WHERE a.masv = b.masv AND a.idlop = ?', [$daco[0]->id_lhp]);

        $temp = explode('-', $daco[0]->ngaybaobu);

        $nhHienhanh = \App\Helpers\NamHocHelper::getPreferredNamHoc();
        $tuanbatdau2 = $nhHienhanh->batdaunamhoc;
        $ngaybatdau2 = strtotime($tuanbatdau2);

        $ngaynghi = 0;

        if (count($temp) > 1) {
            $y = $temp[0];
            $m = $temp[1];
            $d = $temp[2];
            $ngaynghi = strtotime($y . '-' . $m . '-' . $d);
        }

        if (time() <= $ngaynghi) {
            $temp = explode('-', $daco[0]->ngaybaobu);
            $ngaynghiFormatted = $temp[2] . '/' . $temp[1] . '/' . $temp[0];

            $text = 'Hệ thống quản lý đào tạo thông báo:<br/><br/>Hệ thống ghi nhận GV <b>' . $ten . '</b> HỦY BÁO BÙ lớp học phần <b>' . $daco[0]->tenhocphan . '</b>.<br/><br/>- Thời gian hủy báo bù: ' . $ngaynghiFormatted . '<br/>- Sinh viên và giảng viên chú ý không đi học theo lịch đã thông báo học bù trước đó. Bộ phận đào tạo và thanh tra giảng dạy sẽ KHÔNG ghi nhận việc học tập vào ' . $ngaynghiFormatted . '.<br/> <br/> Đây là email tự động, vui lòng không phản hồi lại email này.';

            $mail = new PHPMailer(true);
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
            $mail->SetFrom(env('MAIL_FROM_ADDRESS', $emailgv), $ten);
            $mail->Subject = '[Hệ thống quản lý đào tạo] GV HỦY BÁO BÙ học phần ' . $daco[0]->tenhocphan . ' ngày ' . $ngaynghiFormatted;
            $mail->Body = $text;
            $mail->AddAddress($emailgv, $ten);
            $mail->AddAddress(setting('email.daotao', 'daotao@vku.udn.vn'), 'Phòng Đào tạo');
            $mail->AddAddress(setting('email.thanhtraphapche', 'thanhtraphapche@vku.udn.vn'), 'Phòng Thanh tra Pháp chế');
            $mail->AddBCC(setting('email.bcc_admin', 'natuan@vku.udn.vn'));

            foreach ($listemail as $e) {
                if ('' == trim($e->email)) {
                    continue;
                }
                $mail->AddAddress($e->email);
            }

            if ($mail->Send()) {
                Session::flash('flash_message', 'Đã ghi nhận hủy báo bù của thầy cô và thông báo email cho Lớp học phần ' . $daco[0]->tenhocphan);
            } else {
                Session::flash('flash_message', 'Đã ghi nhận hủy báo bù của thầy cô Lớp học phần ' . $daco[0]->tenhocphan);
            }
        } else {
            Session::flash('flash_message', 'Đã ghi nhận hủy báo bù của thầy cô Lớp học phần ' . $daco[0]->tenhocphan);
        }

        return 'gv/day-bu';
    }

    /**
     * Get room search page data (getTimPhong).
     */
    public function getRoomSearchData(?object $dto = null)
    {
        $email = session()->get('email');

        if (null == $email) {
            $user = Auth::user()->username;
            $teacherInfo = $this->giangvienService->findByUsername($user, ['id', 'hodem', 'ten', 'email']);
            $email = $teacherInfo->email;
        }
        $teacherInfo = $this->giangvienService->findByEmail($email);

        $academicYears = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('nambatdau', 'desc')->orderBy('id', 'desc')->get()->toArray();
        $context = $this->applySessionOverrides($dto);
        $currentTerm = (object)$context;

        $classList = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_giangvien.email', $email)
            ->where('table_lophocphan.hocky', $currentTerm->hocky)
            ->where('table_lophocphan.namhoc', $currentTerm->id)
            ->orderBy('id_hocphan', 'asc')->orderBy('tenlop', 'asc')
            ->select('table_lophocphan.id', 'id_hocphan', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'ghichu')->get();

        return compact('classList', 'academicYears', 'teacherInfo', 'currentTerm');
    }

    /**
     * Get makeup class page data (getBaoDayBu).
     */
    public function getMakeupClassData(?object $dto = null)
    {
        $email = session()->get('email');

        if (null == $email) {
            return ['redirect' => '/gv/'];
        }
        $teacherInfo = $this->giangvienService->findByEmail($email);

        $academicYears = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('nambatdau', 'desc')->orderBy('id', 'desc')->get()->toArray();
        $context = $this->applySessionOverrides($dto);
        $currentTerm = (object)$context;

        $classList = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_giangvien.email', $email)
            ->where('table_lophocphan.hocky', $currentTerm->hocky)
            ->where('table_lophocphan.namhoc', $currentTerm->id)
            ->orderBy('id_hocphan', 'asc')->orderBy('tenlop', 'asc')
            ->select('table_lophocphan.id', 'id_hocphan', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'ghichu')->get();

        return compact('classList', 'academicYears', 'teacherInfo', 'currentTerm');
    }

    /**
     * Process makeup class notification with email (setBaoBu).
     */
    public function processMakeupNotification(ScheduleAdjustmentDTO $dto)
    {
        $id = $dto->id;
        $makeupDate = $dto->date;
        $room = $dto->room;
        $period = $dto->period;
        $subjectName = $dto->subjectName;
        $sendEmail = $dto->email;

        // Note: original used $request->ok which wasn't used in logic?
        // Let's check original. $ok = $request->ok; was assigned but not used.

        $roomInfo = DB::select('SELECT * FROM table_phong WHERE id=?', [$room]);

        $roomName = '';

        if (null != $roomInfo) {
            $roomName = $roomInfo[0]->tenphong;

            if ('A' == $roomName[0] || 'B' == $roomName[0]) {
                $roomName = 'V.' . $roomName;
            }
        }
        if ('' == $period) {
            return false;
        }

        $existingRequest = DB::select('SELECT a.*, b.tenphong FROM table_daybu AS a, table_phong AS b WHERE a.phong = b.id AND a.id_lhp = ? AND a.ngaybaobu = ? AND a.tiet = ? AND a.huy = 0', [$id, $makeupDate, $period]);

        if (count($existingRequest) > 0) {
            $newFormattedDate = explode('-', $makeupDate)[2] . '/' . explode('-', $makeupDate)[1] . '/' . explode('-', $makeupDate)[0];
            Session::flash('flash_message', '<br/><br/><span style=color:red>Thầy cô đã thông báo học bù Lớp học phần <b>' . $subjectName . '</b> vào ngày ' . $newFormattedDate . ' - tiết <b>' . $existingRequest[0]->tiet . '</b> tại phòng <b>' . $existingRequest[0]->tenphong . '</b> rồi. <br/>Vui lòng chọn ngày khác</span>');

            return false;
        }

        DB::update('insert into table_daybu(id_lhp, tiet, phong, thoidiembaobu, ngaybaobu) VALUES(?, ?, ?, ?, ?)', [$id, $period, $room, date('Y-m-d h:m:s'), $makeupDate]);

        $gv = DB::select('SELECT b.email, b.hodem, b.ten,b.chucdanh FROM table_lophocphan AS a, table_giangvien AS b WHERE a.id_gv = b.id AND a.id = ?', [$id]);

        $teacherEmail = '';
        $teacherName = '';

        if (count($gv) > 0) {
            $teacherEmail = $gv[0]->email;
            $teacherName = $gv[0]->chucdanh . ' ' . $gv[0]->hodem . ' ' . $gv[0]->ten;
        }

        $emailList = DB::select('SELECT b.email FROM table_svlophocphan AS a, table_sinhvien AS b WHERE a.masv = b.masv AND a.idlop = ?', [$id]);

        if ('on' == $sendEmail) {
            $temp = explode('-', $makeupDate);
            $formattedMakeupDate = $temp[2] . '/' . $temp[1] . '/' . $temp[0];

            $text = 'Hệ thống quản lý đào tạo thông báo:<br/><br/>Hệ thống ghi nhận GV <b>' . $teacherName . '</b> báo học bù lớp học phần <b>' . $subjectName . '</b>.<br/>Thông tin cụ thể như sau:<br/><br/>- Thời gian học bù: ' . $formattedMakeupDate . '<br/>- Tiết:' . $period . '<br/>- Phòng: ' . $roomName . '<br/> <br/> Đây là email tự động, vui lòng không phản hồi lại email này.';

            $mail = new PHPMailer(true);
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
            $mail->SetFrom(env('MAIL_FROM_ADDRESS', $teacherEmail), $teacherName);
            $mail->Subject = '[Hệ thống quản lý đào tạo] Báo học bù lớp học phần ' . $subjectName . ' ngày ' . $formattedMakeupDate;
            $mail->Body = $text;
            $mail->AddAddress($teacherEmail, $teacherName);
            $mail->AddAddress(setting('email.thanhtraphapche', 'thanhtraphapche@vku.udn.vn'), 'Phòng Thanh tra Pháp chế');
            $mail->AddBCC(setting('email.bcc_admin', 'natuan@vku.udn.vn'));
            $mail->AddAddress(setting('email.daotao', 'daotao@vku.udn.vn'), 'Phòng Đào tạo');

            foreach ($emailList as $e) {
                if ('' == trim($e->email)) {
                    continue;
                }
                $mail->AddAddress($e->email);
            }

            if ($mail->Send()) {
                Session::flash('flash_message', 'Đã ghi nhận báo dạy bù của thầy cô và thông báo email cho Lớp học phần ' . $subjectName);
            } else {
                Session::flash('flash_message', 'Đã ghi nhận báo dạy bù của thầy cô Lớp học phần ' . $subjectName);
            }
        } else {
            Session::flash('flash_message', 'Đã ghi nhận báo dạy bù  của thầy cô Lớp học phần ' . $subjectName);
        }

        return true;
    }

    /**
     * Register schedule (setDangKyLich).
     */
    public function registerSchedule($request)
    {
        $makeupDate = $request->thu;
        $room = $request->phong;

        $roomInfo = DB::select('SELECT * FROM table_phong WHERE id=?', [$room]);

        if (null == $roomInfo) {
            return false;
        }

        $timestamp = strtotime($makeupDate);
        $dayOfWeek = date('D', $timestamp);

        switch ($dayOfWeek) {
            case 'Mon':
                $dayOfWeek = 'Hai';
                break;
            case 'Tue':
                $dayOfWeek = 'Ba';
                break;
            case 'Wed':
                $dayOfWeek = 'Tư';
                break;
            case 'Thu':
                $dayOfWeek = 'Năm';
                break;
            case 'Fri':
                $dayOfWeek = 'Sáu';
                break;
            case 'Sat':
                $dayOfWeek = 'Bảy';
                break;
        }

        $roomName = $roomInfo[0]->tenphong;
        $period = $request->tietdau;
        $period = str_replace('-', '->', $period);
        $id = $request->id;

        DB::update('update table_lophocphan SET phong = ?, thu = ?, tiet = ? WHERE id = ?', [$roomName, $dayOfWeek, $period, $id]);

        return true;
    }

    /**
     * Get schedule registration page data (getDK).
     */
    public function getScheduleRegistrationData(?object $dto = null)
    {
        $email = session()->get('email');

        if ($dto && isset($dto->email) && $dto->email) {
            $email = $dto->email;
        }

        if (null == $email) {
            $user = Auth::user()->username;
            $teacherInfo = $this->giangvienService->findByUsername($user, ['id', 'hodem', 'ten', 'email']);
            $email = $teacherInfo->email;
        }
        $teacherInfo = $this->giangvienService->findByEmail($email);

        if (null == $teacherInfo) {
            return null;
        }

        $academicYears = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('nambatdau', 'desc')->orderBy('id', 'desc')->get()->toArray();
        $context = $this->applySessionOverrides($dto);
        $currentTerm = (object)$context;

        $classList = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_giangvien.email', $email)
            ->where('table_lophocphan.hocky', $currentTerm->hocky)
            ->where('table_lophocphan.namhoc', $currentTerm->id)
            ->orderBy('tenlop')
            ->select('table_lophocphan.id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'ghichu')->get();

        return compact('classList', 'academicYears', 'teacherInfo', 'currentTerm');
    }

    /**
     * Get available rooms page data (getTimPhongTrong).
     */
    public function getAvailableRoomsData(?object $dto = null)
    {
        $email = session()->get('email');
        $context = $this->applySessionOverrides($dto);
        $currentTerm = (object)$context;
        $academicYear = (object)$context;

        if (null != $email) {
            $teacherInfo = $this->giangvienService->findByEmail($email);

            if (null == $teacherInfo) {
                return ['logout' => true];
            }

            $classList = DB::select("SELECT a.lhp_id, a.id AS id, a.tenlop, a.soluong,a.tuan, a.phong, a.thu, a.tiet, a.ghichu, c.loaiphong FROM table_lophocphan AS a, table_giangvien AS b, table_phong AS c WHERE (a.id_gv = b.id OR a.id_gv2 = b.id) AND (a.phong = c.tenphong)  AND b.email LIKE '" . $email . "'  AND a.hocky= " . $currentTerm->hocky . ' AND a.namhoc = ' . $currentTerm->id . ' ORDER BY tenlop ');
        } else {
            $user = Auth::user()->username;
            $teacherInfo = $this->giangvienService->findByUsername($user);

            $classList = DB::select("SELECT a.lhp_id, a.id AS id, a.tenlop, a.soluong,a.tuan, a.phong, a.thu, a.tiet, a.ghichu FROM table_lophocphan AS a, table_giangvien AS b WHERE (a.id_gv = b.id OR a.id_gv2 = b.id) AND b.email LIKE '" . $email . "'  AND a.hocky= " . $currentTerm->hocky . ' AND a.namhoc = ' . $currentTerm->id . ' ORDER BY tenlop ');
        }

        $rooms = DB::select('SELECT a.*, b.tenphong FROM table_lophocphan AS a , table_phong AS b WHERE a.phong = b.tenphong AND a.hocky= ' . $currentTerm->hocky . ' AND a.namhoc = ' . $currentTerm->id . ' ORDER BY a.phong ');

        return compact('classList', 'academicYear', 'teacherInfo', 'currentTerm', 'rooms');
    }

    /**
     * Get request monitoring data (getTheoDoiDon).
     */
    public function getRequestMonitoringData(?object $dto = null)
    {
        $academicYears = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->get()->toArray();
        $context = $this->applySessionOverrides($dto);
        $currentTerm = (object)$context;

        $now = getdate();
        $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];
        $today = date('D');

        if (isset($_GET['today'])) {
            $current = $_GET['today'];
            $today = date('D', strtotime($current));
            $currentDate = explode('-', $current)[2] . '/' . explode('-', $current)[1] . '/' . explode('-', $current)[0];
        }

        if ('Mon' == $today) {
            $today = 'Hai';
        } elseif ('Tue' == $today) {
            $today = 'Ba';
        } elseif ('Wed' == $today) {
            $today = 'Tư';
        } elseif ('Thu' == $today) {
            $today = 'Năm';
        } elseif ('Fri' == $today) {
            $today = 'Sáu';
        } elseif ('Sat' == $today) {
            $today = 'Bảy';
        } elseif ('Sat' == $today) {
            $today = 'Chủ nhật';
        }

        $classList = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.hocky', $currentTerm->hocky)
            ->where('table_lophocphan.namhoc', $currentTerm->id)
            ->where('table_lophocphan.thu', $today)
            ->where('table_lophocphan.id_hocphan', '<>', 33)
            ->where('table_lophocphan.id_hocphan', '<>', 18)
            ->where('table_lophocphan.id_hocphan', '<>', 8)
            ->where('table_lophocphan.id_hocphan', '<>', 63)
            ->where('table_lophocphan.id_hocphan', '<>', 50)
            ->orderBy('tiet')
            ->select('table_lophocphan.id', 'phone', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'chucdanh', 'hodem', 'ten')->get();

        $termInfo = DB::select('SELECT batdau, ketthuc FROM table_namhoc_hocky WHERE hienhanh = 1');
        $startWeek = $termInfo[0]->batdau;
        $startDate = strtotime($startWeek);
        $diff = time() - $startDate;
        $currentWeek = (int)ceil(($diff / (60 * 60 * 24)) / 7);

        $currentWeek = isset($_GET['tuan']) ? $_GET['tuan'] : $currentWeek;
        $currentWeek2 = $currentWeek;

        $makeupSchedule = DB::select('SELECT DISTINCT(a.tenlop), b.id AS bid, a.id, c.phone, c.chucdanh, c.hodem,a.phong AS tenphong, a.tiet,  c.ten, b.ngaybaobu, DATE(b.ngaybaobu) AS ngay, d.tenphong, b.tiet, a.tuan, a.thu FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_phong AS d WHERE a.id = b.id_lhp AND a.id_gv = c.id AND d.id = b.phong AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 AND DATE(b.ngaybaobu) = ?  ORDER BY ngaybaobu DESC', [$currentTerm->id, $currentTerm->hocky, $currentDate]);

        if (1 == $currentTerm->hocky && $currentWeek >= 21) {
            $classList2 = DB::table('table_lophocphan')
                ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
                ->where('table_lophocphan.hocky', 2)
                ->where('table_lophocphan.namhoc', $currentTerm->id)
                ->where('table_lophocphan.thu', $today)
                ->where('table_lophocphan.id_hocphan', '<>', 33)
                ->where('table_lophocphan.id_hocphan', '<>', 18)
                ->where('table_lophocphan.id_hocphan', '<>', 8)
                ->where('table_lophocphan.id_hocphan', '<>', 63)
                ->where('table_lophocphan.id_hocphan', '<>', 50)
                ->orderBy('tiet')
                ->select('table_lophocphan.id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'chucdanh', 'hodem', 'ten')->get();

            if (null != $classList) {
                $classList = $classList->merge($classList2);
            }

            $makeupSchedule2 = DB::select('SELECT DISTINCT(a.tenlop), b.id AS bid,c.phone, a.id, c.chucdanh, c.hodem,a.phong AS tenphong, a.tiet,  c.ten, b.ngaybaobu, DATE(b.ngaybaobu) AS ngay, d.tenphong, b.tiet, a.tuan, a.thu FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c, table_phong AS d WHERE a.id = b.id_lhp AND a.id_gv = c.id AND d.id = b.phong AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 AND DATE(b.ngaybaobu) = ?  ORDER BY ngaybaobu DESC', [$currentTerm->id, 2, $currentDate]);
        }

        $arrayId = [];

        foreach ($makeupSchedule as $b) {
            $b->thu = $today;
            $b->tuan = $currentWeek2;
            $b->phong = $b->tenphong;
            $b->tiet = str_replace('-', '->', $b->tiet);

            if (!in_array($b->bid, $arrayId)) {
                $b->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> HỌC BÙ " . $b->tenlop;
                $arrayId[] = $b->bid;
                $classList[] = $b;
            }
        }

        $defenses = DB::select("SELECT DISTINCT(c.tenphong) AS phong, a.ten, b.ten AS bten, '" . $currentWeek . "' AS tuan, a.tiet FROM table_doan_hoidong AS a, table_doan_dot AS b,  table_phong AS c WHERE  a.dot_id = b.id AND a.phong_id = c.id AND  b.namhoc = " . $currentTerm->id . ' AND b.hocky = ' . $currentTerm->hocky . ' AND DATE(a.ngaybatdau) = ? ', [$currentDate]);

        foreach ($defenses as $b) {
            $b->chucdanh = '';
            $b->hodem = '';
            $b->tenlop = "<img src='" . env('CDN_URL') . "/images/new.gif' /> <b>BẢO VỆ</b> " . $b->bten;
            $b->thu = $today;
            $b->tuan = $currentWeek2;
            $b->phong = $b->phong;
            $classList[] = $b;
        }

        $attendanceCheck = DB::table('table_lophocphan')
            ->join('table_diemdanh', 'table_diemdanh.idlop', '=', 'table_lophocphan.id')
            ->whereDate('table_diemdanh.ngaynghi', $currentDate)
            ->groupBy('table_lophocphan.id')
            ->select('table_lophocphan.id')->get();

        $fullAttendanceCheck = DB::table('table_lophocphan')
            ->join('table_diemdanh', 'table_diemdanh.idlop', '=', 'table_lophocphan.id')
            ->where('table_diemdanh.ngaynghi', $currentDate)
            ->where('table_diemdanh.trangthai', '1')
            ->groupBy('table_lophocphan.id')
            ->select('table_lophocphan.id')->get();

        return compact('classList', 'currentTerm', 'academicYears', 'attendanceCheck', 'fullAttendanceCheck', 'today');
    }
}
