<?php

namespace App\Controller\SV;

use Carbon\Carbon;
use App\Controller\Base\AbstractSVController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\DTO\SV\SVTuitionQueryDTO;
use App\DTO\Admin\ClassManagement\AcademicContextDTO;
use App\Helpers\CacheHelper;

class HocphiController extends AbstractSVController
{
    protected $hocphiHandler;

    public function __construct(\App\Handler\SV\HocphiHandler $hocphiHandler)
    {
        parent::__construct();
        $this->hocphiHandler = $hocphiHandler;
    }

    public function danop(Request $request)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $studentByEmail = $this->hocphiHandler->getStudentByEmail($email);

        if (null == $studentByEmail) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }
        $masv = $studentByEmail->masv;

        $ctx = AcademicContextDTO::fromRequest($request);
        $term = $this->hocphiHandler->applySessionOverrides($ctx);

        $studentInfo = $this->hocphiHandler->getStudentByMasv($masv);
        $paymentHistory = $this->hocphiHandler->getPaymentHistory($masv);
        $accumulatedCredits = $this->hocphiHandler->getStudentCredits($masv);

        return view('sv.hocphi.sv_danop', [
            'ttSv' => $studentInfo,
            'khoiluong' => $accumulatedCredits,
            'nhHienhanh' => (object)$term,
            'hoadonlist' => $paymentHistory,
        ]);
    }

    public function xacnhanhoc(Request $request)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $studentByEmail = $this->hocphiHandler->getStudentByEmail($email);

        if (null == $studentByEmail) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $masv = $studentByEmail->masv;
        $ctx = AcademicContextDTO::fromRequest($request);
        $term = $this->hocphiHandler->applySessionOverrides($ctx);

        $studentInfo = $this->hocphiHandler->getStudentByMasv($masv);

        $unconfirmedCount = $this->hocphiHandler->countUnconfirmedCourses($masv, $term['id'], $term['hocky']);
        $confirmedCount = $this->hocphiHandler->countConfirmedCourses($masv, $term['id'], $term['hocky']);

        $projectConfig = CacheHelper::get('config/string_doan.json');
        $projectValues = explode(',', $projectConfig->values ?? '');

        $classConfig = CacheHelper::get('config/string_lopsh.json');
        $classValues = [$classConfig];

        $specificUnconfirmedCount = $this->hocphiHandler->countSpecificUnconfirmedCourses($masv, $term['id'], $term['hocky'], $projectValues, $classValues);

        $isConfirmed = false;

        if ($confirmedCount > 0) {
            $isConfirmed = true;
        } elseif ($specificUnconfirmedCount > 0) {
            $isConfirmed = 'HP';
        }

        $paymentList = $this->hocphiHandler->getPaymentList($masv, $term['id'], $term['hocky']);
        $semesterCredits = $this->hocphiHandler->getSemesterCredits($masv, $term['id'], $term['hocky']);
        $schedule = $this->hocphiHandler->getSchedule($masv, $term['id'], $term['hocky']);

        return view('sv.hocphi.sv_xacnhanhoc', [
            'ttSv' => $studentInfo,
            'xacnhan_sl' => $unconfirmedCount,
            'khoiluong' => $semesterCredits,
            'tkb' => $schedule,
            'nhHienhanh' => (object)$term,
            'xacnhan' => $isConfirmed,
            'hoadonlist' => $paymentList,
        ]);
    }

    public function xacnhanok(Request $request)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $arr = explode('_', $request->arr);

        $email = session()->get('email');

        if (null != $email) {
            $level = 2;
            $studentByEmail = $this->hocphiHandler->getStudentByEmail($email);

            if (null == $studentByEmail) {
                session()->put('email', null);

                return redirect()->to('/sv/');
            }
            $masv = $studentByEmail->masv;
            $currentTerm = $this->hocphiHandler->getCurrentSemester();
            /*
            if (session()->get("hocky")){
                    if (isset($nhHienhanh)) { $nhHienhanh->hocky = session()->get("hocky"); }
                }
                if (session()->get("namhoc")){
                    if (isset($nhHienhanh)) { $nhHienhanh->id = session()->get("namhoc"); }
                }
                */
            $paymentList = $this->hocphiHandler->getPaymentList($masv, $currentTerm->id, $currentTerm->hocky);

            //XEM SO MON

            $schedule = $this->hocphiHandler->getScheduleWithDetails($masv, $currentTerm->id, $currentTerm->hocky);

            $studentCourses = $this->hocphiHandler->getStudentCourseEntries($masv, $currentTerm->id, $currentTerm->hocky);

            foreach ($arr as $id) {
                if (null == $id or '' == $id) {
                    continue;
                }

                $this->hocphiHandler->updateCourseStatus($id, 1);
            }

            return redirect()->to('/sv/xac-nhan-hoc');

            //THEM LOP

            $studentInfo = $this->hocphiHandler->getStudentByMasv($masv);

            $unconfirmedCount = $this->hocphiHandler->countUnconfirmedCourses($masv, $currentTerm->id, $currentTerm->hocky);

            $confirmedCount = $this->hocphiHandler->countConfirmedCourses($masv, $currentTerm->id, $currentTerm->hocky);

            $projectConfig = CacheHelper::get('config/string_doan.json');
            $projectValues = explode(',', $projectConfig->values);

            $classConfig = CacheHelper::get('config/string_lopsh.json');
            $classValues = [$classConfig];

            $specificUnconfirmedCount = $this->hocphiHandler->countSpecificUnconfirmedCourses($masv, $currentTerm->id, $currentTerm->hocky, $projectValues, $classValues);

            $isConfirmed = false;

            if ($confirmedCount > 0) {
                $isConfirmed = true;
            } elseif ($specificUnconfirmedCount > 0) {
                $isConfirmed = 'HP';
            }

            $semesterCredits = $this->hocphiHandler->getSemesterCredits($masv, $currentTerm->id, $currentTerm->hocky);

            return view('sv.hocphi.sv_xacnhanhoc', [
                'ttSv' => $studentInfo,
                'khoiluong' => $semesterCredits,
                'tkb' => $schedule,
                'nhHienhanh' => $currentTerm,
                'xacnhan' => $isConfirmed,
                'hoadonlist' => $paymentList,
            ]);
        }
    }

    public function xacNhanHocAjax(Request $request)
    {
        $ctx = AcademicContextDTO::fromRequest($request);
        $term = $this->hocphiHandler->applySessionOverrides($ctx);

        $lhpHtml = '<button type="submit" class="btn btn-danger" disabled="">Đã xác nhận</button>
                     <a href="' . route('sv.getPhieudk') . '"><button type="submit" class="btn btn-success">In phiếu</button></a>';

        return $lhpHtml;
    }

    public function getXuatHoaDon(Request $req)
    {
        if (null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');

        if (null != $email) {
            $level = 2;
            $studentByEmail = $this->hocphiHandler->getStudentByEmail($email);

            if (null == $studentByEmail) {
                session()->put('email', null);

                return redirect()->to('/sv/');
            }
        }
        $dto = SVTuitionQueryDTO::fromRequest($req);
        $masv = $studentByEmail->masv;

        $tuitionFeeDetails = $this->hocphiHandler->getTuitionFeeDetails($masv, $dto->namhoc, $dto->hocky);
        $feeType = 'học phí';

        if ($dto->sobienlai) {
            $tuitionFeeDetails = $this->hocphiHandler->getTuitionFeeDetails($masv, $dto->namhoc, $dto->hocky, $dto->sobienlai);

            $temp = explode('-', $dto->sobienlai);

            if (count($temp) > 1) {
                $feeType = $temp[1];
            }
        }
        $tuitionFeeDetails = $tuitionFeeDetails->get();

        $studentInfo = $this->hocphiHandler->getStudentInfoForReceipt($masv);

        $totalAmount = 0;
        $noteCount = 0;
        $classListStr = '';

        if (count($tuitionFeeDetails) > 0) {
            $invoiceNumber = $tuitionFeeDetails[0]->sobienlai;
        } else {
            $invoiceNumber = '';
        }

        $feeCode = 'HP';

        if ($dto->sobienlai) {
            $temp = explode('-', $dto->sobienlai);

            if (count($temp) > 1) {
                $feeCode = $temp[1];
            }
        }

        $receiptNumber = $this->hocphiHandler->getReceiptNumber($dto->hocky, $dto->namhoc, $feeCode);

        $receipt = null;

        if (count($receiptNumber) > 0) {
            //$so = $sohd[0]->sohoadon + 1;
            $receipt = $receiptNumber[0];
        } else {
            $insuranceReceipts = $this->hocphiHandler->getInsuranceReceipt($dto->hocky, $dto->namhoc, $masv);

            if (null != $insuranceReceipts) {
                $receipt = $insuranceReceipts[0];
            }
        }

        foreach ($tuitionFeeDetails as $hp) {
            $totalAmount += $hp->sotien;

            //HUY HIEN THI GDGP, SINH HOAT CHUYEN MON
            if (63 == $hp->id_hocphan) {
                continue;
            }

            if (166 == $hp->id_hocphan) {
                continue;
            }

            if (167 == $hp->id_hocphan) {
                continue;
            }

            $classListStr = $classListStr . $hp->tenlop . ', ';
        }

        foreach ($tuitionFeeDetails as $hp) {
            $noteCount += (int)$hp->ghichu;
        }

        $receiptId = $tuitionFeeDetails[0]->sobienlai;

        $tuitionTerm = $tuitionFeeDetails[0]->hocky_thuhocphi;
        $tuitionYear = $tuitionFeeDetails[0]->namhoc_thuhocphi;

        $semesterInfo = $this->hocphiHandler->getSemesterByIdAndHocky($tuitionYear, $tuitionTerm);
        $amountInWords = ucfirst($this->convertNumberToWords($totalAmount));

        $classListStr = substr($classListStr, 0, -2);

        $refundDetails = $this->hocphiHandler->getDiscount($semesterInfo->hocky, $semesterInfo->id, $studentInfo->masv);

        if (count($refundDetails) > 0) {
            $discountAmount = $refundDetails[0]->tiengiam;

            $finalTotal = $totalAmount - $discountAmount;
            $amountInWords = ucfirst($this->convertNumberToWords($finalTotal));
        }

        //$nhHienhanh = Namhoc::select('id','nambatdau','namketthuc','hocky','trangthai')->where('hienhanh',1)->first();

        $currentDateParts['year'] = Carbon::now()->year;
        $currentDateParts['month'] = Carbon::now()->month;
        $currentDateParts['day'] = Carbon::now()->day;

        return view('sv.hocphi.sv_hoadon', [
            'loaithu' => $feeType,
            'sinhvien' => $studentInfo,
            'hoadon' => $receipt,
            'dshp' => $classListStr,
            'tongkinhphi' => $totalAmount,
            'nhHienhanh' => $semesterInfo,
            'bangchu' => $amountInWords,
            'now' => $currentDateParts,
            'so' => $invoiceNumber,
            'ghichu' => $noteCount,
            'hoanlai' => $refundDetails,
            'sobienlai' => $receiptId,
        ]);
    }

    public function convertNumberToWords($number)
    {
        $hyphen = ' ';
        $conjunction = '  ';
        $separator = ' ';
        $negative = '  ';
        $decimal = ' phẩy ';
        $dictionary = [
            0 => 'không',
            1 => 'một',
            2 => 'hai',
            3 => 'ba',
            4 => 'bốn',
            5 => 'năm',
            6 => 'sáu',
            7 => 'bảy',
            8 => 'tám',
            9 => 'chín',
            10 => 'mười',
            11 => 'mười một',
            12 => 'mười hai',
            13 => 'mười ba',
            14 => 'mười bốn',
            15 => 'mười năm',
            16 => 'mười sáu',
            17 => 'mười bảy',
            18 => 'mười tám',
            19 => 'mười chín',
            20 => 'hai mươi',
            30 => 'ba mươi',
            40 => 'bốn mươi',
            50 => 'năm mươi',
            60 => 'sáu mươi',
            70 => 'bảy mươi',
            80 => 'tám mươi',
            90 => 'chín mươi',
            100 => 'trăm',
            1000 => 'nghìn',
            1000000 => 'triệu',
            1000000000 => 'tỷ',
            1000000000000 => 'nghìn tỷ',
            1000000000000000 => 'ngàn triệu triệu',
            1000000000000000000 => 'tỷ tỷ',
        ];

        if (!is_numeric($number)) {
            return false;
        }

        if (($number >= 0 && (int)$number < 0) || (int)$number < 0 - PHP_INT_MAX) {
            // overflow
            trigger_error(
                'convertNumberToWords only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
                E_USER_WARNING
            );

            return false;
        }

        if ($number < 0) {
            return $negative . $this->convertNumberToWords(abs($number));
        }

        $string = $fraction = null;

        if (false !== strpos($number, '.')) {
            list($number, $fraction) = explode('.', $number);
        }

        switch (true) {
            case $number < 21:
                $string = $dictionary[$number];
                break;
            case $number < 100:
                $tens = ((int)($number / 10)) * 10;
                $units = $number % 10;
                $string = $dictionary[$tens];

                if ($units) {
                    $string .= $hyphen . $dictionary[$units];
                }
                break;
            case $number < 1000:
                $hundreds = $number / 100;
                $remainder = $number % 100;
                $le = ($remainder < 10) ? ' lẻ ' : '';
                $string = $dictionary[$hundreds] . ' ' . $dictionary[100];

                if ($remainder) {
                    $string .= $conjunction . $le . $this->convertNumberToWords($remainder);
                }
                break;
            default:
                $baseUnit = pow(1000, floor(log($number, 1000)));
                $numBaseUnits = (int)($number / $baseUnit);
                $remainder = $number % $baseUnit;
                $string = $this->convertNumberToWords($numBaseUnits) . ' ' . $dictionary[(int)$baseUnit];

                if ($remainder) {
                    $string .= $remainder < 100 ? $conjunction : $separator;
                    $string .= $this->convertNumberToWords($remainder);
                }
                break;
        }

        if (null !== $fraction && is_numeric($fraction)) {
            $string .= $decimal;
            $words = [];

            foreach (str_split((string)$fraction) as $number) {
                $words[] = $dictionary[$number];
            }
            $string .= implode(' ', $words);
        }

        return $string;
    }

    public function hpsapnop(Request $request)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $studentByEmail = $this->hocphiHandler->getStudentByEmail($email);

        if (null == $studentByEmail) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $masv = $studentByEmail->masv;
        $ctx = AcademicContextDTO::fromRequest($request);
        $term = $this->hocphiHandler->applySessionOverrides($ctx);

        $studentInfo = $this->hocphiHandler->getStudentByMasv($masv);

        $unconfirmedCount = $this->hocphiHandler->countUnconfirmedCourses($masv, $term['id'], $term['hocky']);
        $confirmedCount = $this->hocphiHandler->countConfirmedCourses($masv, $term['id'], $term['hocky']);

        $projectConfig = CacheHelper::get('config/string_doan.json');
        $projectValues = explode(',', $projectConfig->values ?? '');

        $classConfig = CacheHelper::get('config/string_lopsh.json');
        $classValues = [$classConfig];

        $specificUnconfirmedCount = $this->hocphiHandler->countSpecificUnconfirmedCourses($masv, $term['id'], $term['hocky'], $projectValues, $classValues);

        $isConfirmed = false;

        if ($confirmedCount > 0) {
            $isConfirmed = true;
        } elseif ($specificUnconfirmedCount > 0) {
            $isConfirmed = 'HP';
        }

        $paymentList = $this->hocphiHandler->getPaymentList($masv, $term['id'], $term['hocky']);
        $semesterCredits = $this->hocphiHandler->getSemesterCredits($masv, $term['id'], $term['hocky']);
        $schedule = $this->hocphiHandler->getSchedule($masv, $term['id'], $term['hocky']);

        return view('sv.hocphi.sv_sapnop', [
            'ttSv' => $studentInfo,
            'xacnhan_sl' => $unconfirmedCount,
            'khoiluong' => $semesterCredits,
            'tkb' => $schedule,
            'nhHienhanh' => (object)$term,
            'xacnhan' => $isConfirmed,
            'hoadonlist' => $paymentList,
        ]);
    }
}
