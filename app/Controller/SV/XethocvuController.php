<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use App\Handler\SV\XethocvuHandler;

class XethocvuController extends AbstractSVController
{
    protected $handler;

    public function __construct(XethocvuHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getKyHoc()
    {
        if (null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');

        $ttSv = $this->handler->getStudentByEmail($email);

        $hocvu = $this->handler->getStudentAcademicRecord($ttSv->masv);

        return view('sv.hocvu.hocvu_ky', compact('ttSv', 'hocvu'));
    }

    public function postxethocvu()
    {
        if (null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $lopsh = request()->input('lopsh');
        $namhoc = request()->input('namhoc');
        $hocky = request()->input('hocky');

        $dsSv = $this->handler->calculateSemesterGPA($lopsh, $namhoc, $hocky);

        foreach ($dsSv as $item) {
            if ((float)$item->diem4 < 2) {
                $xeploai = 'Yếu';
            } elseif ((float)$item->diem4 < 2.5) {
                $xeploai = 'Trung bình';
            } elseif ((float)$item->diem4 < 3.2) {
                $xeploai = 'Khá';
            } elseif ((float)$item->diem4 < 3.6) {
                $xeploai = 'Giỏi';
            } else {
                (float)$xeploai = 'Xuất sắc';
            }
            $this->handler->updateSemesterGPA(
                [$item->sotc, $item->dkmoi, $item->diem4, $item->diem10, $item->diem10, $item->tctlhk, $xeploai],
                $item->masv,
                $namhoc,
                $hocky
            );
        }
    }

    public function get_ajax_hocvu_hocky()
    {
        if (null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $lopsh = request()->input('lopsh');
        $namhoc = request()->input('namhoc');
        $hocky = request()->input('hocky');
        $stt = 1;

        $hocvu = $this->handler->getSemesterRecords($lopsh, $namhoc, $hocky);

        $lop = $this->handler->getClassInfo($lopsh);

        $htmlDs = '';

        foreach ($hocvu as $item) {
            $htmlDs .= '<tr class="even pointer">';
            $htmlDs .= '<td class=" " align="center">' . $stt++ . '</td>';
            $htmlDs .= '<td class=" ">' . $item->masv . '</td>';
            $htmlDs .= '<td class=" ">' . $item->hodem . '</td>';
            $htmlDs .= '<td class=" ">' . $item->ten . '</td>';
            $htmlDs .= '<td align="center">' . $item->soTCDK . '</td>';
            $htmlDs .= '<td align="center">' . $item->soTCMoi . '</td>';
            $htmlDs .= '<td align="center">' . $item->diemTB4 . '</td>';
            $htmlDs .= '<td align="center">' . $item->diemTB10 . '</td>';
            $htmlDs .= '<td align="center">' . $item->soTCTLhocki . '</td>';
            $htmlDs .= '<td>' . $item->xeploai . '</td>';

            if ($lop->namhoc == $item->namhoc && 1 == $item->hocky && $item->diemTB4 <= 0.8) {
                $htmlDs .= '<td><code>Điểm < 0.8</code></td>';
            } elseif (($lop->namhoc != $item->namhoc || 1 != $item->hocky) && $item->diemTB4 <= 1) {
                $htmlDs .= '<td><code>Điểm < 1.0</code></td>';
            } else {
                $htmlDs .= '<td></td>';
            }
            $htmlDs .= '<td></td>';
            $htmlDs .= '</tr>';
        }

        return $htmlDs;
    }

    public function get_ajax_hocvu_report()
    {
        if (null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $lopsh = request()->input('lopsh');
        $namhoc = request()->input('namhoc');
        $hocky = request()->input('hocky');
        $stt = 1;

        $thongke = $this->handler->getSemesterStatistics($lopsh, $namhoc, $hocky);

        return json_encode($thongke);
    }

    public function getdscanhbao()
    {
        $lopsh = request()->input('lopsh');
        $namhoc = request()->input('namhoc');
        $hocky = request()->input('hocky');

        if (null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        $lop = $this->handler->getClassInfo($lopsh);

        $dsCb = $this->handler->getLowGPAStudents($lopsh, $namhoc, $hocky);

        return view('sv.hocvu.hocvu_dscanhbao', compact('dsCb', 'lop', 'ttSv'));
    }

    public function getTichluy($id)
    {
        if (null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');

        $dsSv = $this->handler->getStudentsInClass($id);

        $lop = $this->handler->getClassInfo($id);

        $nhHienhanh = $this->handler->getCurrentSemester();

        $namhoc = $this->handler->getAllSemesters();

        $tichluy = $this->handler->getCumulativeRecords($id, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

        $thongke = $this->handler->getCumulativeStatistics($id, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

        return view('gvcn.hocvu.tichluy_hocky', compact('tichluy', 'nhHienhanh', 'namhoc', 'lop', 'thongke'));
    }

    public function posttichluy()
    {
        if (null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $lopsh = request()->input('lopsh');
        $namhoc = request()->input('namhoc');
        $hocky = request()->input('hocky');

        // $slnamhoc = Namhoc::select('id')->where()->get();
        if (2 == $hocky) {
            $hockyXet = 1;
            $namhocXet = $this->handler->getNextSemester($namhoc);
            $namhocXet = $namhocXet->id;
        } elseif (1 == $hocky) {
            $hockyXet = 2;
            $namhocXet = $namhoc;
        }

        $dsSv = $this->handler->calculateCumulativeGPA($lopsh, $namhocXet, $hockyXet);

        foreach ($dsSv as $item) {
            if ((float)$item->diemTL4 < 2) {
                $xeploai = 'Yếu';
            } elseif ((float)$item->diemTL4 < 2.5) {
                $xeploai = 'Trung bình';
            } elseif ((float)$item->diemTL4 < 3.2) {
                $xeploai = 'Khá';
            } elseif ((float)$item->diemTL4 < 3.6) {
                $xeploai = 'Giỏi';
            } else {
                (float)$xeploai = 'Xuất sắc';
            }
            $this->handler->updateCumulativeGPA(
                [$item->diemTL4, $item->diemTL10, $item->soTCTL, $xeploai],
                $item->masv,
                $namhoc,
                $hocky
            );
        }
    }

    public function get_ajax_tichluy_ds()
    {
        if (null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $lopsh = request()->input('lopsh');
        $namhoc = request()->input('namhoc');
        $hocky = request()->input('hocky');
        $stt = 1;

        $tichluy = $this->handler->getCumulativeRecords($lopsh, $namhoc, $hocky);

        $lop = $this->handler->getClassInfo($lopsh);

        $htmlDs = '';

        foreach ($tichluy as $item) {
            $htmlDs .= '<tr class="even pointer">';
            $htmlDs .= '<td class=" " align="center">' . $stt++ . '</td>';
            $htmlDs .= '<td class=" ">' . $item->masv . '</td>';
            $htmlDs .= '<td class=" ">' . $item->hodem . '</td>';
            $htmlDs .= '<td class=" ">' . $item->ten . '</td>';
            $htmlDs .= '<td class=" ">' . $item->ngaysinh . '</td>';
            $htmlDs .= '<td align="center">' . $item->diemTL4 . '</td>';
            $htmlDs .= '<td align="center">' . $item->diemTL10 . '</td>';
            $htmlDs .= '<td align="center">' . $item->soTCTL . '</td>';
            $htmlDs .= '<td align="center">' . $item->xeploaiTL . '</td>';
            $htmlDs .= '</tr>';
        }

        return $htmlDs;
    }

    public function get_ajax_tichluy_report()
    {
        if (null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $lopsh = request()->input('lopsh');
        $namhoc = request()->input('namhoc');
        $hocky = request()->input('hocky');
        $stt = 1;

        $thongke = $this->handler->getCumulativeStatistics($lopsh, $namhoc, $hocky);

        return json_encode($thongke);
    }

    public function getdstlyeu()
    {
        $lopsh = request()->input('lopsh');
        $namhoc = request()->input('namhoc');
        $hocky = request()->input('hocky');

        if (null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);
        $lop = $this->handler->getClassInfo($lopsh);

        $dsCb = $this->handler->getPoorCumulativeGPAStudents($lopsh, $namhoc, $hocky);

        return view('sv.hocvu.tichluy_yeu', compact('dsCb', 'lop', 'ttSv'));
    }

    public function update_ds()
    {
        $lopsh = request()->input('lopsh');
        $namhoc = request()->input('namhoc');
        $hocky = request()->input('hocky');

        $dsSv = $this->handler->getEnrolledStudents($lopsh, $namhoc, $hocky);

        foreach ($dsSv as $item) {
            $sv = $this->handler->checkStudentRecord($item->masv, $namhoc, $hocky);
            $sinhvien = $sv ? $sv->masv : null;

            if ('' == $sinhvien || null == $sinhvien) {
                $this->handler->createStudentRecord($item->masv, $namhoc, $hocky);
            }
        }
    }
}
