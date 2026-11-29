<?php

namespace App\Controller\CTSV;

use App\Controller\Base\AbstractCTSVController;
use Illuminate\Http\Request;
use App\Handler\CTSV\HocphiHandler;
use App\DTO\CTSV\CTSVHocphiFilterDTO;

class HocphiController extends AbstractCTSVController
{
    private $handler;

    public function __construct(HocphiHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getNoHP(Request $req)
    {
        $dto = CTSVHocphiFilterDTO::fromRequest($req);
        $data = $this->handler->getScheduleAndTuitionData($dto);

        // Extract data for view
        $dsLophp = $data['dsLophp'];
        $miengiam = $data['miengiam'];
        $giahan = $data['giahan'];
        $nhHienhanh = $data['nhHienhanh'];

        return view('ctsv.hocphi.diemdanh', compact('dsLophp', 'miengiam', 'giahan', 'nhHienhanh'));
    }

    public function getDiemDanhTheoSV(Request $req, $masv)
    {
        $namhoc = $this->handler->getCurrentAcademicYear();
        $sv = $this->handler->getStudentClasses($masv, $namhoc->id, $namhoc->hocky);

        return view('ctsv.diemdanh.diemdanh', compact('sv', 'masv'));
    }

    public function xoadiemdanh(Request $req, $id)
    {
        $this->handler->deleteAttendance($id);

        return redirect()->back();
    }
}
