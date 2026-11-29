<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\TotnghiepHandler;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\DTO\Admin\Graduation\CertificateUpdateDTO;
use App\DTO\Admin\Graduation\GraduationQueryDTO;

class TotnghiepController extends AbstractAdminController
{
    private $handler;

    public function __construct(TotnghiepHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getDanhsach(): View
    {
        $danhsach = $this->handler->getDanhSach(GraduationQueryDTO::fromRequest(request()));

        return view('admincp.totnghiep.danhsach', compact('danhsach'));
    }

    public function getDSLoptotnghiep(): View
    {
        $dslopsh = $this->handler->getDSLopTotnghiep(GraduationQueryDTO::fromRequest(request()));

        return view('admincp.totnghiep.danhsachlop', compact('dslopsh'));
    }

    public function getchungchi($id): View
    {
        $data = $this->handler->getChungChi(GraduationQueryDTO::fromRequest(request(), (int)$id));

        return view('admincp.totnghiep.chungchi', array_merge($data, compact('id')));
    }

    public function getchungchi2($id): View
    {
        $data = $this->handler->getChungChi2(GraduationQueryDTO::fromRequest(request(), (int)$id));

        return view('admincp.totnghiep.chungchi2', array_merge($data, compact('id')));
    }

    public function ad_save_chungchi(): int
    {
        $this->handler->saveChungChi(CertificateUpdateDTO::fromRequest(request()));

        return 1;
    }

    public function getCheckTC(Request $request, $id): View
    {
        $data = $this->handler->getCheckTC(GraduationQueryDTO::fromRequest($request, (int)$id));

        return view('admincp.totnghiep.danhsach_svtc', $data);
    }

    public function update_ds(): void
    {
        $this->handler->updateDS(GraduationQueryDTO::fromRequest(request()));
    }

    public function getCheckTCChitiet($id, $bb, $bbcs, $cs, $bbcn, $cn, $tn): View
    {
        $data = $this->handler->getCheckTCChiTiet(new GraduationQueryDTO(masv: $id));

        return view('admincp.totnghiep.danhsach_svtc_chitiet', array_merge($data, compact('bb', 'bbcs', 'cs', 'bbcn', 'cn', 'tn')));
    }

    public function bangdiemsv($id): View
    {
        $data = $this->handler->getBangDiemSV(new GraduationQueryDTO(masv: $id));

        return view('admincp.totnghiep.phieudiem', $data);
    }
}
