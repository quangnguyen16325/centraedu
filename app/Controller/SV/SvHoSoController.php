<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Handler\SV\SvHoSoHandler;
use App\DTO\SV\StudentProfileUpdateDTO;
use App\DTO\Admin\ClassManagement\AcademicContextDTO;

class SvHoSoController extends AbstractSVController
{
    protected $handler;

    public function __construct(SvHoSoHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    /**
     *   Cập nhật dữ liệu sinh viên
     */
    public function suahosoStore(Request $request)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $masv = $ttSv->masv;

        if (null == $masv) {
            abort(404);
        }

        $dto = StudentProfileUpdateDTO::fromRequest($request);
        $update = $this->handler->updateStudentDetails($masv, $dto->toArray());

        if ($update) {
            $this->handler->logStudentActivity($masv, 1);
            session()->flash('success', 'Cập nhật thành công!');
        } else {
            session()->flash('error', 'Cập nhật thất bại!');
        }

        return back();
    }

    /**
     *   View sửa hồ sơ
     */
    public function suahosoIndex()
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);
            return redirect()->to('/sv/');
        }

        $masv = $ttSv->masv;
        $sinhvien = $this->handler->getStudentWithClassAndMajor($masv);
        $term = $this->handler->applySessionOverrides();

        return view('Sv.HoSo.SuaHoSo')->with([
            'ttSv' => $ttSv,
            'sinhvien' => $sinhvien,
            'sinhvien_static' => $sinhvien,
            'hocky' => (object)$term,
        ]);
    }

    /**
     *  View hồ sơ
     */
    public function hosoIndex(Request $request)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);
            return redirect()->to('/sv/');
        }

        $masv = $ttSv->masv;
        $sinhvienChitiet = $this->handler->getStudentDetails($masv);

        if (null == $sinhvienChitiet) {
            abort(404, 'Bạn chưa có thông tin nhập học chi tiết, vui lòng liên lạc với Phòng CTSV (02363667129) để được hướng dẫn các thủ tục cập nhật');
        }

        $sinhvien = $this->handler->getStudentWithClassAndMajor($masv);
        $sinhhvienTamtru = $this->handler->getStudentTemporaryResidences($masv);
        $khenthuong = $this->handler->getStudentAwards($masv);
        $kyluat = $this->handler->getStudentDisciplines($masv);
        $tamtru = $this->handler->getStudentTemporaryResidenceWithLocation($masv);
        $logSinhvien = $this->handler->getStudentLogs($masv);
        $renluyen = $this->handler->getStudentConductRatings($masv);

        $renluyenChart = [
            'value' => [],
            'label' => [],
        ];

        foreach ($renluyen as $item) {
            $renluyenChart['value'][] = $item->diem;
            $renluyenChart['label'][] = 'HK ' . $item->hocky . ' ' . $item->nambatdau . '-' . $item->namketthuc;
        }

        return view('Sv.HoSo.xemhoso')->with([
            'ttSv' => $ttSv,
            'sinhvien' => $sinhvien,
            'sinhvien_chitiet' => $sinhvienChitiet,
            'sinhvienTamtru' => $sinhhvienTamtru,
            'kyluat' => $kyluat,
            'khenthuong' => $khenthuong,
            'log_sinhvien' => $logSinhvien,
            'renluyen' => $renluyen,
            'renluyen_chart' => $renluyenChart,
            'tamtru' => $tamtru,
        ]);
    }

    public function hosoAPI(Request $request, $masv)
    {
        $ttSv = $this->handler->getStudentByMasv($masv);

        if (null == $ttSv) {
            return response()->json(['error' => 'Sinh viên không tồn tại'], 404);
        }

        $sinhvienChitiet = $this->handler->getStudentDetails($masv);
        if (null == $sinhvienChitiet) {
            return response()->json(['error' => 'Chi tiết sinh viên không tồn tại'], 404);
        }

        $sinhvien = $this->handler->getStudentWithClassAndMajor($masv);
        $sinhhvienTamtru = $this->handler->getStudentTemporaryResidences($masv);
        $khenthuong = $this->handler->getStudentAwards($masv);
        $kyluat = $this->handler->getStudentDisciplines($masv);
        $tamtru = $this->handler->getStudentTemporaryResidenceWithLocation($masv);
        $logSinhvien = $this->handler->getStudentLogs($masv);
        $renluyen = $this->handler->getStudentConductRatings($masv);

        $return = [
            'ttSv' => $ttSv,
            'sinhvien' => $sinhvien,
            'sinhvien_chitiet' => $sinhvienChitiet,
            'kyluat' => $kyluat,
            'khenthuong' => $khenthuong,
            'log_sinhvien' => $logSinhvien,
            'renluyen' => $renluyen,
            'tamtru' => $tamtru,
        ];

        return response()->json($return);
    }
}
