<?php

namespace App\Controller\GVCN;

use App\Controller\Base\AbstractGVCNController;
use Illuminate\Http\Request;
use App\Handler\GVCN\XethocvuHandler;
use App\DTO\GV\HomeroomFilterDTO;

class XethocvuController extends AbstractGVCNController
{
    private $handler;

    public function __construct(XethocvuHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getlopSH()
    {
        if (
            null == session()->get('emailgv')
            && null == session()->get('emailadmin')
            && null == session()->get('emailctsv')
        ) {
            return redirect()->to('/gv/');
        }

        $email = session()->get('email');
        $data = $this->handler->getLopshForGv($email);

        $dslopsh = $data['ds_lopsh'];

        return view('gvcn.hocvu.xhv_lopsh', compact('dslopsh'));
    }

    public function getKyHoc($id)
    {
        if (
            null == session()->get('emailgv')
            && null == session()->get('emailadmin')
            && null == session()->get('emailctsv')
        ) {
            return redirect()->to('/gv/');
        }

        $email = session()->get('email');
        $ttGv = $this->handler->getGvByEmail($email);

        if (null == $ttGv) {
            exit();
        }

        $dsSv = $this->handler->getSinhVienByLopsh($id);
        $lop = $this->handler->getLopsinhhoat($id);

        if (null == $lop) {
            return redirect()->to('/chunhiem/xet-hoc-vu/lopSH')
                ->with('flash_message', 'Lớp sinh hoạt không tồn tại.');
        }

        if ($lop->gv_id != $ttGv->id) {
            $emailadmin = session('emailadmin');
            $emailctsv = session('emailctsv');

            if (!$emailadmin && !$emailctsv) {
                if ('' == session()->get('emailphutrach')) {
                    exit('Vui lòng quay lại, không thể vào lớp khác');
                }
            }
        }

        $nhHienhanh = $this->handler->getNamHocHienHanh();
        $dto = HomeroomFilterDTO::fromRequest(request(), $id);
        $dto->namhoc = ($nhHienhanh->id ?? null);
        $dto->hocky = ($nhHienhanh->hocky ?? null);

        $namhoc = $this->handler->getNamHocList();

        $hocvu = $this->handler->getHocVuByLopsh($dto);
        $thongke = $this->handler->getThongKeHocVu($dto);

        return view('gvcn.hocvu.hocvu_ky', compact('hocvu', 'namhoc', 'lop', 'thongke') + ['nhHienhanh' => $nhHienhanh]);
    }

    public function postxethocvu()
    {
        if (
            null == session()->get('emailgv')
            && null == session()->get('emailadmin')
            && null == session()->get('emailctsv')
        ) {
            return redirect()->to('/gv/');
        }

        $lopsh = request()->input('lopsh');
        $dto = HomeroomFilterDTO::fromRequest(request(), $lopsh);

        $this->handler->postXetHocVu($dto);
    }

    public function get_ajax_hocvu_hocky()
    {
        if (
            null == session()->get('emailgv')
            && null == session()->get('emailadmin')
            && null == session()->get('emailctsv')
        ) {
            return redirect()->to('/gv/');
        }

        $lopsh = request()->input('lopsh');
        $dto = HomeroomFilterDTO::fromRequest(request(), $lopsh);
        $stt = 1;

        $hocvu = $this->handler->getHocVuByLopsh($dto);
        $lop = $this->handler->getLopsinhhoat((int)$lopsh);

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
        if (
            null == session()->get('emailgv')
            && null == session()->get('emailadmin')
            && null == session()->get('emailctsv')
        ) {
            return redirect()->to('/gv/');
        }

        $lopsh = request()->input('lopsh');
        $dto = HomeroomFilterDTO::fromRequest(request(), $lopsh);

        $thongke = $this->handler->getThongKeHocVu($dto);

        return json_encode($thongke);
    }

    public function getdscanhbao()
    {
        $lopsh = request()->input('lopsh');
        $dto = HomeroomFilterDTO::fromRequest(request(), $lopsh);

        if (
            null == session()->get('emailgv')
            && null == session()->get('emailadmin')
            && null == session()->get('emailctsv')
        ) {
            return redirect()->to('/gv/');
        }

        $email = session()->get('email');
        $ttGv = $this->handler->getGvByEmail($email);
        $lop = $this->handler->getLopsinhhoat((int)$lopsh);
        $dsCb = $this->handler->getDsCanhBao($dto);

        return view('gvcn.hocvu.hocvu_dscanhbao', ['dsCb' => $dsCb, 'lop' => $lop, 'ttGv' => $ttGv]);
    }

    public function getTichluy($id)
    {
        if (
            null == session()->get('emailgv')
            && null == session()->get('emailadmin')
            && null == session()->get('emailctsv')
        ) {
            return redirect()->to('/gv/');
        }

        $dsSv = $this->handler->getSinhVienByLopsh($id);
        $lop = $this->handler->getLopsinhhoat((int)$id);
        $nhHienhanh = $this->handler->getNamHocHienHanh();
        $dto = HomeroomFilterDTO::fromRequest(request(), $id);
        $dto->namhoc = ($nhHienhanh->id ?? null);
        $dto->hocky = ($nhHienhanh->hocky ?? null);

        $namhoc = $this->handler->getNamHocList();

        $dsTichLuy = $this->handler->getTichLuyByLopsh($dto);
        $tkTichLuy = $this->handler->getThongKeTichLuy($dto);

        return view('gvcn.hocvu.tichluy_hocky', compact('dsTichLuy', 'namhoc', 'lop', 'tkTichLuy') + ['nhHienhanh' => $nhHienhanh]);
    }

    public function posttichluy()
    {
        if (
            null == session()->get('emailgv')
            && null == session()->get('emailadmin')
            && null == session()->get('emailctsv')
        ) {
            return redirect()->to('/gv/');
        }

        $lopsh = request()->input('lopsh');
        $namhoc = request()->input('namhoc');
        $hocky = request()->input('hocky');

        $this->handler->postTichLuy((int)$lopsh, $namhoc, $hocky);
    }

    public function get_ajax_tichluy_ds()
    {
        if (
            null == session()->get('emailgv')
            && null == session()->get('emailadmin')
            && null == session()->get('emailctsv')
        ) {
            return redirect()->to('/gv/');
        }

        $lopsh = request()->input('lopsh');
        $dto = HomeroomFilterDTO::fromRequest(request(), $lopsh);
        $stt = 1;

        $tichluy = $this->handler->getTichLuyByLopsh($dto);
        $lop = $this->handler->getLopsinhhoat((int)$lopsh);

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
        if (
            null == session()->get('emailgv')
            && null == session()->get('emailadmin')
            && null == session()->get('emailctsv')
        ) {
            return redirect()->to('/gv/');
        }

        $lopsh = request()->input('lopsh');
        $dto = HomeroomFilterDTO::fromRequest(request(), $lopsh);

        $thongke = $this->handler->getThongKeTichLuy($dto);

        return json_encode($thongke);
    }

    public function getdstlyeu()
    {
        $lopsh = request()->input('lopsh');
        $dto = HomeroomFilterDTO::fromRequest(request(), $lopsh);

        if (
            null == session()->get('emailgv')
            && null == session()->get('emailadmin')
            && null == session()->get('emailctsv')
        ) {
            return redirect()->to('/gv/');
        }

        $lop = $this->handler->getLopsinhhoat((int)$lopsh);
        $dsCb = $this->handler->getDsTlYeu($dto);

        return view('gvcn.hocvu.tichluy_yeu', ['dsCb' => $dsCb, 'lop' => $lop]);
    }

    public function update_ds()
    {
        $lopsh = request()->input('lopsh');
        $dto = HomeroomFilterDTO::fromRequest(request(), $lopsh);

        $this->handler->updateDs($dto);
    }
}
