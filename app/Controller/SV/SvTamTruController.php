<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Carbon\Carbon;
use App\Handler\SV\SvTamTruHandler;
use App\DTO\SV\StudentTemporaryResidenceDTO;
use App\DTO\Admin\ClassManagement\AcademicContextDTO;

class SvTamTruController extends AbstractSVController
{
    protected $handler;

    public function __construct(SvTamTruHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    /**
     * View tạm trú
     * @return \Illuminate\Contracts\View\View|\Illuminate\Http\RedirectResponse
     */
    public function tamTruIndex(Request $request)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            abort(404);
        }
        $masv = $ttSv->masv;
        $sinhvien = $this->handler->getStudentWithDetails($masv);

        if (null == $sinhvien) {
            abort(404);
        }

        $academicDto = AcademicContextDTO::fromRequest($request);
        $term = $this->handler->applySessionOverrides($academicDto);
        $khaibaohientai = $this->handler->getCurrentDeclaration($masv, $term['id'], $term['hocky']);

        $tamtru = $this->handler->getTemporaryResidenceHistory($sinhvien->masv);

        return view('sv.hoso.TamTruIndex')->with([
            'ttSv' => $ttSv,
            'tamtru' => $tamtru,
            'hocky' => (object)$term,
            'khaibaohientai' => $khaibaohientai,
        ]);
    }

    /**
     *  View tạo tạm trú
     */
    public function taoTamTru(Request $request)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);
        $masv = $ttSv->masv;
        $tamtru = $this->handler->getTemporaryResidenceById($masv, $request->tamtru_id);

        $tamtrukey = $this->handler->getLatestTemporaryResidence($masv);
        $tamtrukey = (null != $tamtrukey) ? $tamtrukey->id : null;
        $tinhthanh = $this->handler->getProvinces();

        return view('sv.hoso.TaoTamTru')->with([
            'ttSv' => $ttSv,
            'tamtru' => $tamtru,
            'tamtrukey' => $tamtrukey,
            'tinhthanh' => $tinhthanh,
        ]);
    }

    /**
     * Tạm trú mới: Mỗi lần khai báo tạm trú mới sẽ chuyển trạng thái tạm trú về 0
     */

    /**
     * Tạm trú mới: Mỗi lần khai báo tạm trú mới sẽ chuyển trạng thái tạm trú về 0
     */
    public function xoa(Request $request, $id)
    {
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);
        $masv = $ttSv->masv;

        $tamtru = $this->handler->getTemporaryResidenceForDeletion($id, $masv);

        if (null != $tamtru) {
            $this->handler->deleteTemporaryResidence($id);
        }

        return redirect()->back();
    }

    public function taoTamTruStore(Request $request)
    {
        $dto = StudentTemporaryResidenceDTO::fromRequest($request);
        $errors = $dto->validate();

        if (!empty($errors)) {
            $request->session()->flash('error', $errors);

            return redirect(route('sv.tamtru.index'));
        }

        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);
        $masv = $ttSv->masv;

        if (null == $masv) {
            abort(404);
        }

        $term = $this->handler->applySessionOverrides();

        $data = [
            'sdtchuho' => $dto->sdtchuho,
            'xaphuong_id' => $dto->xaphuong_id,
            'quanhuyen_id' => $dto->quanhuyen_id,
            'tinhthanh_id' => $dto->tinhthanh_id,
            'sonha' => $dto->sonha,
            'thonto' => $dto->thonto,
            'tenchuho' => $dto->tenchuho,
            'thoigianbatdau' => $dto->thoigianbatdau,
            'trangthai' => 1,
            'hienhanh' => 1,
            'created_at' => Carbon::now(),
            'masv' => $masv,
            'namhoc' => $term['id'],
            'hocky' => $term['hocky'],
        ];

        // Đổi trạng thái tạm trú cũ sang 0
        $this->handler->disableCurrentResidences($masv);
        // Tạo bản ghi mới
        $insert = $this->handler->insertTemporaryResidence($data);

        if ($insert) {
            $request->session()->flash('success', 'Cập nhật thành công!');
        } else {
            $request->session()->flash('error', 'Cập nhật thất bại!');
        }

        return redirect(route('sv.tamtru.index'));
    }

    /**
     * Get quan huyen
     */
    public function getQuanHuyen(Request $request)
    {
        $quanhuyen = $this->handler->getDistrictsByProvince($request->tinhthanh_id);

        return $quanhuyen;
    }

    /**
     * Get xa phuong
     */
    public function getXaPhuong(Request $request)
    {
        $xaphuong = $this->handler->getWardsByDistrict($request->quanhuyen_id);

        return $xaphuong;
    }
}
