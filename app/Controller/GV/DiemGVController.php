<?php

namespace App\Controller\GV;

use Illuminate\Support\Facades\Storage;
use App\Controller\Base\AbstractGVController;
use Illuminate\Http\Request;
use App\Handler\GV\DiemGVHandler;
use App\DTO\GV\GradingReportDTO;
use App\DTO\GV\GVAttendanceQueryDTO;

use App\Helpers\CacheHelper;
class DiemGVController extends AbstractGVController
{
    private $handler;

    public function __construct(DiemGVHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function bangDiemdoan($id)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $info = $this->handler->getClassInfo($id);

        if (!$info) {
            abort(404);
        }
        $classInfo = $info['classInfo'];
        $credits = $info['credits'];

        $now = getdate();
        $currentDate2 = $now['mday'] . '-' . $now['mon'] . '-' . $now['year'];

        $studentList = $this->handler->getStudentGrades($id, new GradingReportDTO(
            additionalSelects: ['table_svlophocphan.id']
        ));
        $weights = $this->handler->getGradingWeights($id);
        $nhHienhanh = $this->handler->getAcademicYearContext($id);

        return view('gv.lophocphan.bangdiemdoan', [
            'lophp' => $classInfo,
            'sotc' => $credits,
            'dssvlhp' => $studentList,
            'trongso' => $weights,
            'nhHienhanh' => $nhHienhanh,
            'currentDate2' => $currentDate2,
        ]);
    }

    public function bangDiemHoiDong($id)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $info = $this->handler->getClassInfo($id);

        if (!$info) {
            abort(404);
        }
        $classInfo = $info['classInfo'];
        $credits = $info['credits'];

        $now = getdate();
        $currentDate2 = $now['mday'] . '-' . $now['mon'] . '-' . $now['year'];

        $studentList = $this->handler->getStudentGrades($id, new GradingReportDTO(
            additionalSelects: ['table_svlophocphan.id']
        ));
        $weights = $this->handler->getGradingWeights($id);
        $nhHienhanh = $this->handler->getAcademicYearContext($id);

        return view('gv.lophocphan.bangdiemdoan', [
            'lophp' => $classInfo,
            'sotc' => $credits,
            'dssvlhp' => $studentList,
            'trongso' => $weights,
            'nhHienhanh' => $nhHienhanh,
            'currentDate2' => $currentDate2,
        ]);
    }

    public function danhsachlop(Request $request, $id)
    {
        $info = $this->handler->getClassInfo($id);

        if (!$info) {
            abort(404);
        }

        $classInfo = $info['classInfo'];

        $email = session()->get('email');
        $emailadmin = session()->get('emailkhaothi');

        if ('' == $emailadmin && null != $email) {
            $authData = $this->handler->getTeacherAuth($email);
            $teacherInfo = $authData['teacher_info'];
            if ($classInfo->id_gv != $teacherInfo->id && !('' != $classInfo->id_gv2 && $classInfo->id_gv2 == $teacherInfo->id)) {
                abort(403);
            }
        }

        $credits = $info['credits'];

        $queryDto = GVAttendanceQueryDTO::fromRequest($request);
        $nhHienhanh = $this->handler->getAcademicYearContext($id, $queryDto);
 
        $now = getdate();
        $currentDate2 = $now['mday'] . '-' . $now['mon'] . '-' . $now['year'];

        $dto = new GradingReportDTO(
            additionalSelects: ['table_svlophocphan.trangthai', 'table_svlophocphan.ghichu']
        );

        $studentList = $this->handler->getStudentGrades($id, $dto);
        $weights = $this->handler->getGradingWeights($id);

        $exemptions = $this->handler->getSpecialCaseIds('miengiam', $classInfo->namhoc, $classInfo->hocky);
        $extensions = $this->handler->getSpecialCaseIds('giahan', $classInfo->namhoc, $classInfo->hocky);

        return view('gv.lophocphan.danhsachlop', [
            'dssvlhp' => $studentList,
            'lophp' => $classInfo,
            'currentDate2' => $currentDate2,
            'nhHienhanh' => $nhHienhanh,
            'sotc' => $credits,
            'trongso' => $weights,
            'miengiam' => $exemptions,
            'giahan' => $extensions,
        ]);
    }

    public function danhsachlopExcel(Request $request, $id)
    {
        $info = $this->handler->getClassInfo($id);

        if (!$info) {
            abort(404);
        }

        $classInfo = $info['classInfo'];

        $email = session()->get('email');
        $emailadmin = session()->get('emailkhaothi');

        if ('' == $emailadmin && null != $email) {
            $authData = $this->handler->getTeacherAuth($email);
            $teacherInfo = $authData['teacher_info'];
            if ($classInfo->id_gv != $teacherInfo->id && !('' != $classInfo->id_gv2 && $classInfo->id_gv2 == $teacherInfo->id)) {
                abort(403);
            }
        }
        $classInfo = $info['classInfo'];
        $credits = $info['credits'];

        $queryDto = GVAttendanceQueryDTO::fromRequest($request);
        $nhHienhanh = $this->handler->getAcademicYearContext($id, $queryDto);
 
        $now = getdate();
        $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];
        $currentDate2 = $now['mday'] . '-' . $now['mon'] . '-' . $now['year'];
 
        $dto = new GradingReportDTO(
            additionalSelects: ['table_svlophocphan.trangthai', 'table_svlophocphan.ghichu']
        );
 
        $studentList = $this->handler->getStudentGrades($id, $dto);

        $weights = $this->handler->getGradingWeights($id);

        $exemptions = $this->handler->getSpecialCaseIds('miengiam', $classInfo->namhoc, $classInfo->hocky);
        $extensions = $this->handler->getSpecialCaseIds('giahan', $classInfo->namhoc, $classInfo->hocky);
        $output = '
		<table width="100%" style="font-family: Times !important">
		<tr>
		<td colspan="3" align="center" width="55%">ĐẠI HỌC ĐÀ NẴNG</td>
		<td colspan="3" align="center" width="45%"><b>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</b></td>
		</tr>

		<tr>
		<td colspan="3" align="center"><b>TRƯỜNG ĐẠI HỌC CNTT & TT VIỆT - HÀN</b></td>
		<td colspan="3" align="center"><b>Độc lập - Tự do - Hạnh phúc</b></td>
		</tr>

		<tr>
		<td colspan="3" align="center">-----------------***-----------------</td>
		<td colspan="3" align="center">      -------------***-------------</td>
		</tr>

		<tr>
		<td align="center" colspan="7" height="100"><span style=" font-size:15px;" class="title"><b>DANH SÁCH SINH VIÊN LỚP HỌC PHẦN
		<br/>
		<div style="text-transform: uppercase; font-size:15px;">' . $classInfo->tenlop . '</div>
		</b></span></td>
		</tr>
		</table>
<br/>
		<table border = "1"  style="font-family: Times !important" width="100%">
		<tr>
		<th rowspan="3" width="5%">STT</th>
		<th colspan="5" width="30%">THÔNG TIN SINH VIÊN</th>
		<th rowspan="3" width="40%"><div style="width:200px !important">GHI CHÚ</div></th>
		</tr>
		<tr>
		<th rowspan="2" width="10%">SỐ THẺ</th>
		<th rowspan="2" colspan="2">HỌ VÀ TÊN</th>
		<th rowspan="2" width="9%">NGÀY SINH</th>
		<th rowspan="2" width="5%">LỚP SH</th>          
		</tr>
		<tr>
		</tr>
		';
        $stt = 0;

        foreach ($studentList as $row) {
            $stt++;
            $ghichu = '';

            if (1 == $row->trangthai) {
                if (!in_array($row->masv, $exemptions) && !in_array($row->masv, $extensions)) {
                    $ghichu .= " <span style='color:red'> Sinh viên nợ HP </span><br/>";
                }
            }
            $ghichu .= $row->ghichu;

            $output .= '
			<tr>
			<td>' . $stt . '</td>
			<td>' . $row->masv . '</td>
			<td>' . $row->hodem . '</td>
			<td>' . $row->ten . '</td>
			<td>' . $row->ngaysinh . '</td>
			<td>' . $row->tenlop . '</td>
			<td width="200">' . $ghichu . '</td>
			</tr>			';
        }
        $output .= '</table>';

        header('Content-Type: application/xls');
        header('Content-Disposition: attachment; filename = ds-lop-' . ($classInfo->tenlop) . '.xls');
        echo $output;
    }

    public function bangDiemgiuaky(Request $request, $id)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $info = $this->handler->getClassInfo($id);

        if (!$info) {
            return;
        }
        $classInfo = $info['classInfo'];
        $credits = $info['credits'];

        $email = session()->get('email');
        $emailadmin = session()->get('emailkhaothi');

        $queryDto = GVAttendanceQueryDTO::fromRequest($request);

        // Authorization Logic
        if ('' == $emailadmin) {
            if (null != $email) {
                $authData = $this->handler->getTeacherAuth($email, $queryDto);
                $teacherInfo = $authData['teacher_info'];

                if ('' != $classInfo->lhp_id) {
                    exit();
                }

                $activeYear = $authData['active_year'];

                if ($classInfo->namhoc != $activeYear->id || $classInfo->hocky != $activeYear->hocky) {
                    if (1 == $classInfo->trangthai) {
                        exit('Liên hệ với Phòng Khảo thí & ĐBCLGD để thực hiện thao tác trong quá khứ hoặc mở điểm');
                    }
                }

                try {
                    if ($classInfo->id_gv != $teacherInfo->id) {
                        if (!('' != $classInfo->id_gv2 && $classInfo->id_gv2 == $teacherInfo->id)) {
                            return;
                        }
                    }
                } catch (\Exception $e) {
                    return;
                }
            }
        }

        $now = getdate();
        $currentDate2 = $now['mday'] . '-' . $now['mon'] . '-' . $now['year'];

        $nhHienhanh = $this->handler->getAcademicYearContext($id, $queryDto);

        $dto = new GradingReportDTO(
            checkLock: true,
            mergeSpecialCases: true,
            includeStatus: true,
            specialCaseSelects: ['table_hocphi.trangthai']
        );

        $studentList = $this->handler->getStudentGrades($id, $dto);

        $weights = $this->handler->getGradingWeights($id, true); // true = filterZero

        return view('gv.lophocphan.bangdiemgiuaky', [
            'dssvlhp' => $studentList,
            'lophp' => $classInfo,
            'currentDate2' => $currentDate2,
            'nhHienhanh' => $nhHienhanh,
            'sotc' => $credits,
            'trongso' => $weights,
            'req' => $request,
            'id' => $id,
        ]);
    }

    public function bangDiemtonghop(Request $request, $id)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $info = $this->handler->getClassInfo($id);

        if (!$info) {
            abort(404);
        }

        $classInfo = $info['classInfo'];

        $email = session()->get('email');
        $emailadmin = session()->get('emailkhaothi');

        if ('' == $emailadmin && null != $email) {
            $authData = $this->handler->getTeacherAuth($email);
            $teacherInfo = $authData['teacher_info'];
            if ($classInfo->id_gv != $teacherInfo->id && !('' != $classInfo->id_gv2 && $classInfo->id_gv2 == $teacherInfo->id)) {
                abort(403);
            }
        }

        $credits = $info['credits'];

        $now = getdate();
        $currentDate2 = $now['mday'] . '-' . $now['mon'] . '-' . $now['year'];

        $queryDto = GVAttendanceQueryDTO::fromRequest($request);
        $nhHienhanh = $this->handler->getAcademicYearContext($id, $queryDto);
 
        $studentList = $this->handler->getTongHopGrades($id, $queryDto);
        $weights = $this->handler->getGradingWeights($id, true);

        return view('gv.lophocphan.bangdiemtonghop', [
            'dssvlhp' => $studentList,
            'lophp' => $classInfo,
            'currentDate2' => $currentDate2,
            'nhHienhanh' => $nhHienhanh,
            'sotc' => $credits,
            'trongso' => $weights,
            'req' => $request,
        ]);
    }

    public function bangDiemcuoikyQR(Request $request, $id)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $imageData = $this->handler->getQRGrades($id, 'cuoiky');

        $dir = 'storage/app/public/qrcode/';
        $timestamp = time();
        file_put_contents($dir . $timestamp . '.png', $imageData);
        echo $imageData;
    }

    public function bangDiemgiuakyQR(Request $request, $id)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $info = $this->handler->getClassInfo($id);

        if (!$info) {
            abort(404);
        }

        $classInfo = $info['classInfo'];

        $email = session()->get('email');
        $emailadmin = session()->get('emailkhaothi');

        if ('' == $emailadmin && null != $email) {
            $authData = $this->handler->getTeacherAuth($email);
            $teacherInfo = $authData['teacher_info'];
            if ($classInfo->id_gv != $teacherInfo->id && !('' != $classInfo->id_gv2 && $classInfo->id_gv2 == $teacherInfo->id)) {
                abort(403);
            }
        }

        $credits = $info['credits'];

        $now = getdate();
        $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];

        $queryDto = GVAttendanceQueryDTO::fromRequest($request);
        $nhHienhanh = $this->handler->getAcademicYearContext($id, $queryDto);

        $dto = new GradingReportDTO(
            checkLock: true,
            mergeSpecialCases: true,
            specialCaseSelects: ['table_hocphi.trangthai']
        );

        $studentList = $this->handler->getStudentGrades($id, $dto);

        $source = $id . "\r\n";
        $source .= "giuaky\r\n";
        $source .= $currentDate . "\r\n";

        foreach ($studentList as $item) {
            // Need to apply str_replace for dots?
            $diemPhu = str_replace('.', '', $item->diem_phu);
            $diemItem = explode(',', $diemPhu);

            $d1 = isset($diemItem[0]) ? $diemItem[0] : '';
            $d2 = isset($diemItem[1]) ? $diemItem[1] : '';
            $d3 = isset($diemItem[2]) ? $diemItem[2] : '';

            $diem = $d1 . "\t" . $d2 . "\t" . $d3;
            $source .= strtoupper($item->masv) . "\t" . $diem;
            $source .= "\r\n";
        }

        $barcode = new \Com\Tecnick\Barcode\Barcode();
        $dir = 'storage/app/public/qrcode/';
        $qrcodeObj = $barcode->getBarcodeObj('QRCODE,H', $source, -16, -16, 'black', [-2, -2, -2, -2])->setBackgroundColor('#f5f5f5');
        $imageData = $qrcodeObj->getPngData();
        $timestamp = time();
        file_put_contents($dir . $timestamp . '.png', $imageData);
        echo file_get_contents($dir . $timestamp . '.png', $imageData);
    }

    public function bangDiemcuoiky(Request $request, $id)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $info = $this->handler->getClassInfo($id);

        if (!$info) {
            abort(404);
        }

        $classInfo = $info['classInfo'];

        $email = session()->get('email');
        $emailadmin = session()->get('emailkhaothi');

        if ('' == $emailadmin && null != $email) {
            $authData = $this->handler->getTeacherAuth($email);
            $teacherInfo = $authData['teacher_info'];
            if ($classInfo->id_gv != $teacherInfo->id && !('' != $classInfo->id_gv2 && $classInfo->id_gv2 == $teacherInfo->id)) {
                abort(403);
            }
        }

        $credits = $info['credits'];

        $email = session()->get('email');
        $emailadmin = session()->get('emailkhaothi');

        $queryDto = GVAttendanceQueryDTO::fromRequest($request);

        if ('' == $emailadmin) {
            if (null != $email) {
                $authData = $this->handler->getTeacherAuth($email, $queryDto);
                $teacherInfo = $authData['teacher_info'];

                if ('' != $classInfo->lhp_id) {
                    exit();
                }

                $activeYear = $authData['active_year'];

                if ($classInfo->namhoc != $activeYear->id || $classInfo->hocky != $activeYear->hocky) {
                    if (1 == $classInfo->trangthai) {
                        exit('Liên hệ với Phòng Khảo thí & ĐBCLGD để thực hiện thao tác trong quá khứ hoặc mở điểm');
                    }
                }

                try {
                    if ($classInfo->id_gv != $teacherInfo->id) {
                        if (!('' != $classInfo->id_gv2 && $classInfo->id_gv2 == $teacherInfo->id)) {
                            return;
                        }
                    }
                } catch (\Exception $e) {
                    return;
                }
            }
        }

        $now = getdate();
        $currentDate2 = $now['mday'] . '-' . $now['mon'] . '-' . $now['year'];

        $nhHienhanh = $this->handler->getAcademicYearContext($id, $queryDto);

        $dto = new GradingReportDTO(
            checkLock: true,
            mergeSpecialCases: true,
            specialCaseSelects: ['table_hocphi.trangthai']
        );

        $studentList = $this->handler->getStudentGrades($id, $dto);

        try {
            $sortConfig = CacheHelper::get('config/sapxep_danhsach.json');
            $sortType = $sortConfig[0]->type;
            $studentList = $this->handler->sortStudentList($studentList, $sortType);
        } catch (\Exception $e) {
        }

        $weights = $this->handler->getGradingWeights($id, true);
        $absentStudents = $this->handler->getAbsentStudents((int)$id);

        return view('gv.lophocphan.bangdiemcuoiky', [
            'dssvlhp' => $studentList,
            'lophp' => $classInfo,
            'currentDate2' => $currentDate2,
            'nhHienhanh' => $nhHienhanh,
            'sotc' => $credits,
            'trongso' => $weights,
            'req' => $request,
            'id' => $id,
            'dsvangthi' => $absentStudents,
        ]);
    }

    public function bangDiemcuoikyHoanThi(Request $request, $id)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $info = $this->handler->getClassInfo($id);

        if (!$info) {
            abort(404);
        }

        $classInfo = $info['classInfo'];

        $email = session()->get('email');
        $emailadmin = session()->get('emailkhaothi');

        if ('' == $emailadmin && null != $email) {
            $authData = $this->handler->getTeacherAuth($email);
            $teacherInfo = $authData['teacher_info'];
            if ($classInfo->id_gv != $teacherInfo->id && !('' != $classInfo->id_gv2 && $classInfo->id_gv2 == $teacherInfo->id)) {
                abort(403);
            }
        }

        $credits = $info['credits'];

        $now = getdate();
        $currentDate2 = $now['mday'] . '-' . $now['mon'] . '-' . $now['year'];

        $queryDto = GVAttendanceQueryDTO::fromRequest($request);
        $nhHienhanh = $this->handler->getAcademicYearContext($id, $queryDto);
 
        $studentList = $this->handler->getDeferredExamGrades($id, $queryDto);
        $weights = $this->handler->getGradingWeights($id, true);

        return view('gv.lophocphan.bangdiemcuoiky_hoanthi', [
            'dssvlhp' => $studentList,
            'lophp' => $classInfo,
            'currentDate2' => $currentDate2,
            'nhHienhanh' => $nhHienhanh,
            'sotc' => $credits,
            'trongso' => $weights,
            'req' => $request,
        ]);
    }

    public function bangDiemgiuakyduthi(Request $request, $id)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $info = $this->handler->getClassInfo($id);

        if (!$info) {
            abort(404);
        }

        $classInfo = $info['classInfo'];

        $email = session()->get('email');
        $emailadmin = session()->get('emailkhaothi');

        if ('' == $emailadmin && null != $email) {
            $authData = $this->handler->getTeacherAuth($email);
            $teacherInfo = $authData['teacher_info'];
            if ($classInfo->id_gv != $teacherInfo->id && !('' != $classInfo->id_gv2 && $classInfo->id_gv2 == $teacherInfo->id)) {
                abort(403);
            }
        }

        $credits = $info['credits'];

        $now = getdate();
        $currentDate2 = $now['mday'] . '-' . $now['mon'] . '-' . $now['year'];

        $nhHienhanh = $this->handler->getAcademicYearContext($id, GVAttendanceQueryDTO::fromRequest($request));

        $studentList = $this->handler->getExamGrades($id, 'giuaky');
        $weights = $this->handler->getGradingWeights($id, true);

        return view('gv.lophocphan.bangdiemgiuaky_duthi', [
            'dssvlhp' => $studentList,
            'lophp' => $classInfo,
            'currentDate2' => $currentDate2,
            'nhHienhanh' => $nhHienhanh,
            'sotc' => $credits,
            'trongso' => $weights,
            'req' => $request,
            'id' => $id,
        ]);
    }

    public function bangDiemcuoikyduthi(Request $request, $id)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $info = $this->handler->getClassInfo($id);

        if (!$info) {
            abort(404);
        }

        $classInfo = $info['classInfo'];

        $email = session()->get('email');
        $emailadmin = session()->get('emailkhaothi');

        if ('' == $emailadmin && null != $email) {
            $authData = $this->handler->getTeacherAuth($email);
            $teacherInfo = $authData['teacher_info'];
            if ($classInfo->id_gv != $teacherInfo->id && !('' != $classInfo->id_gv2 && $classInfo->id_gv2 == $teacherInfo->id)) {
                abort(403);
            }
        }

        $credits = $info['credits'];

        $now = getdate();
        $currentDate2 = $now['mday'] . '-' . $now['mon'] . '-' . $now['year'];

        $nhHienhanh = $this->handler->getAcademicYearContext($id, GVAttendanceQueryDTO::fromRequest($request));

        $studentList = $this->handler->getExamGrades($id, 'cuoiky');
        $weights = $this->handler->getGradingWeights($id, true);
        $absentStudents = $this->handler->getAbsentStudents((int)$id);

        return view('gv.lophocphan.bangdiemcuoiky_duthi', [
            'dssvlhp' => $studentList,
            'lophp' => $classInfo,
            'currentDate2' => $currentDate2,
            'nhHienhanh' => $nhHienhanh,
            'sotc' => $credits,
            'trongso' => $weights,
            'req' => $request,
            'id' => $id,
            'dsvangthi' => $absentStudents,
        ]);
    }

    public function check_bangDiemgiuaky(Request $request, $id)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $info = $this->handler->getClassInfo($id);

        if (!$info) {
            abort(404);
        }

        $classInfo = $info['classInfo'];

        $email = session()->get('email');
        $emailadmin = session()->get('emailkhaothi');

        if ('' == $emailadmin && null != $email) {
            $authData = $this->handler->getTeacherAuth($email);
            $teacherInfo = $authData['teacher_info'];
            if ($classInfo->id_gv != $teacherInfo->id && !('' != $classInfo->id_gv2 && $classInfo->id_gv2 == $teacherInfo->id)) {
                abort(403);
            }
        }

        $credits = $info['credits'];

        $now = getdate();
        $currentDate2 = $now['mday'] . '-' . $now['mon'] . '-' . $now['year'];

        $nhHienhanh = $this->handler->getAcademicYearContext($id, GVAttendanceQueryDTO::fromRequest($request));

        $dto = new GradingReportDTO(
            mergeSpecialCases: true,
            specialCaseSelects: ['table_hocphi.trangthai']
        );

        $studentList = $this->handler->getStudentGrades($id, $dto);

        $weights = $this->handler->getGradingWeights($id, true);

        return view('gv.lophocphan.check_bangdiemgiuaky', [
            'dssvlhp' => $studentList,
            'lophp' => $classInfo,
            'currentDate2' => $currentDate2,
            'nhHienhanh' => $nhHienhanh,
            'sotc' => $credits,
            'trongso' => $weights,
            'req' => $request,
            'id' => $id,
        ]);
    }

    public function check_bangDiemcuoiky(Request $request, $id)
    {
        if (null == session()->get('emailkhaothi') && null == session()->get('emailadmin')) {
            return redirect()->to('/khaothi/');
        }

        $info = $this->handler->getClassInfo($id);

        if (!$info) {
            abort(404);
        }

        $classInfo = $info['classInfo'];
        $credits = $info['credits'];

        $now = getdate();
        $currentDate2 = $now['mday'] . '-' . $now['mon'] . '-' . $now['year'];

        $queryDto = GVAttendanceQueryDTO::fromRequest($request);
        $nhHienhanh = $this->handler->getAcademicYearContext($id, $queryDto);

        $dto = new GradingReportDTO(
            mergeSpecialCases: true,
            specialCaseSelects: ['table_hocphi.trangthai']
        );

        $studentList = $this->handler->getStudentGrades($id, $dto);

        try {
            $sortConfig = CacheHelper::get('config/sapxep_danhsach.json');
            $sortType = $sortConfig[0]->type;
            $studentList = $this->handler->sortStudentList($studentList, $sortType);
        } catch (\Exception $e) {
        }

        $weights = $this->handler->getGradingWeights($id, true);
        $absentStudents = $this->handler->getAbsentStudents((int)$id);

        return view('gv.lophocphan.bangdiemcuoiky', [
            'dssvlhp' => $studentList,
            'lophp' => $classInfo,
            'currentDate2' => $currentDate2,
            'nhHienhanh' => $nhHienhanh,
            'sotc' => $credits,
            'trongso' => $weights,
            'req' => $request,
            'id' => $id,
            'dsvangthi' => $absentStudents,
        ]);
    }
}
