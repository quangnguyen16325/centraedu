<?php

namespace App\Controller\GVCN;

use App\Controller\Base\AbstractGVCNController;
use App\Handler\GVCN\QuanLyHopLopHandler;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\DTO\GV\HomeroomFilterDTO;
use App\DTO\GV\MeetingMinutesDTO;

class QuanLyHopLopController extends AbstractGVCNController
{
    private $handler;

    public function __construct(QuanLyHopLopHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function listHopLopIndex(Request $request, $namhoc = null, $hocky = null)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $email = session()->get('email');
        $kyhocHienhanh = $this->handler->getKyHocHienHanh($email);

        $result = CarbonPeriod::create($kyhocHienhanh->batdau, '1 month', $kyhocHienhanh->ketthuc);

        $loptam = $this->handler->getLopshIdForEmail($email);

        if (null == $loptam) {
            return redirect()->to('/gv/');
        }

        $lopshId = $request->lopid ? $request->lopid : $loptam[0]->id;

        $arrayMonth = [];
        $i = -1;

        foreach ($result as $dt) {
            $i++;

            if (2 == $kyhocHienhanh->hocky && 0 == $i) {
                continue;
            }

            array_push($arrayMonth, (object)[
                'thang' => $dt->format('m'),
                'thang_text' => $dt->format('m/Y'),
                'bienban' => $this->handler->getBienBanForMonth($lopshId, $dt->format('m')),
            ]);
        }

        return view('gvcn.hoplop.ListBienBan')->with([
            'request' => $request,
            'arrayMonth' => $arrayMonth,
            'kyhoc_hienhanh' => $kyhocHienhanh,
        ]);
    }

    public function listPhanHoiIndex(Request $request, $namhoc = null, $hocky = null)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $email = session()->get('email');
        $kyhocHienhanh = $this->handler->getKyHocHienHanh($email);
        $listKyhoc = $this->handler->getListKyhoc();

        $selected = [
            'namhoc' => ($namhoc) ? $namhoc : $kyhocHienhanh->id,
            'hocky' => ($hocky) ? $hocky : $kyhocHienhanh->hocky,
            'thang' => ($request->thang) ? $request->thang : (int)Carbon::now()->format('m'),
        ];

        $filterDto = new HomeroomFilterDTO(
            null,
            $selected['namhoc'],
            $selected['hocky'],
            $selected['thang']
        );

        $kyhocHienhanh = $this->handler->getKyhocByFilter($filterDto);

        $result = CarbonPeriod::create($kyhocHienhanh->batdau, '1 month', $kyhocHienhanh->ketthuc);
        $lopsh = $this->handler->getAllLopsh();
        $thang = (null != $request->thang) ? $request->thang : date('m');
        $months = [];

        foreach ($result as $dt) {
            array_push($months, $dt->format('m'));
        }

        $arrayBienBan = [];

        foreach ($lopsh as $lopItem) {
            $filterDto->classId = $lopItem->id;
            $data = $this->handler->getBienBanByFilter($filterDto);

            if ($data) {
                if ($data->gopy) {
                    $arrayBienBan[$lopItem->tenlop] = $data;
                }
            }
        }

        $thongke = [
            'danop' => 0,
            'chuanop' => 0,
            'tongso' => count($arrayBienBan),
        ];

        foreach ($arrayBienBan as $item) {
            if (null != $item) {
                $thongke['danop']++;
            } else {
                $thongke['chuanop']++;
            }
        }

        $arrayMonth = [];
        array_push($arrayMonth, (object)[
            'thang' => $thang,
            'thang_text' => Carbon::create()->month((int)$thang)->format('M'),
            'bienban' => $arrayBienBan,
        ]);

        $ttGv = $this->handler->getGvByEmail($email);

        return view('gvcn.hoplop.ListPhanHoi')->with([
            'ttGv' => $ttGv,
            'arrayMonth' => $arrayMonth,
            'kyhoc_hienhanh' => $kyhocHienhanh,
            'months' => $months,
            'thongke' => (object)$thongke,
            'list_kyhoc' => $listKyhoc,
            'selected' => $selected,
        ]);
    }

    public function xemBienBanIndex(Request $request, $id)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $data = $this->handler->getBienBanRecord($request->id);
        $cansu = $this->handler->getBanCanSu($data->lopsh);

        return view('gvcn.hoplop.XemBienBan')->with([
            'id' => $id,
            'data' => $data,
            'cansu' => $cansu,
        ]);
    }

    public function getLinkBienBan(Request $request)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        return redirect(route('gvcn.hoplop.listhoplop', ['namhoc' => $request->namhoc, 'hocky' => $request->hocky]));
    }

    public function getLinkPhanHoi(Request $request)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        return redirect(route('gvcn.hoplop.tonghopphanhoi', ['namhoc' => $request->namhoc, 'hocky' => $request->hocky]));
    }

    public function getLinkDuKien(Request $request)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        return redirect(route('gvcn.hoplop.noidungdukien', ['namhoc' => $request->namhoc, 'hocky' => $request->hocky]));
    }

    /**
     * NHÓM ROUTE XỬ LÝ
     * Phản hồi góp ý từ biên bản
     * @param $id int Mã biên bản
     */
    public function phanHoi(Request $request, $id)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $this->handler->updatePhanHoi($request->id, $request->phanhoi);

        return redirect()->back();
    }

    /**
     * NHÓM ROUTE XỬ LÝ
     * Duyệt GVCN
     * @param $id int Mã biên bản
     */
    public function duyetGvcn(Request $request, $id)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $this->handler->toggleGvcnApproval($id);

        return back();
    }

    public function noiDungDeXuatIndex(Request $request, $namhoc = null, $hocky = null)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $email = session()->get('email');
        $kyhocHienhanh = $this->handler->getKyHocHienHanh($email);
        $listKyhoc = $this->handler->getListKyhoc();

        $selected = [
            'namhoc' => ($namhoc) ? $namhoc : $kyhocHienhanh->id,
            'hocky' => ($hocky) ? $hocky : $kyhocHienhanh->hocky,
            'thang' => ($request->thang) ? $request->thang : (int)now()->format('m'),
        ];

        $filterDto = new HomeroomFilterDTO(
            null,
            $selected['namhoc'],
            $selected['hocky'],
            $selected['thang']
        );

        $kyhocHienhanh = $this->handler->getKyhocByFilter($filterDto);
        $result = CarbonPeriod::create($kyhocHienhanh->batdau, '1 month', $kyhocHienhanh->ketthuc);
        $thang = (null != $request->thang) ? $request->thang : date('m');
        $months = [];

        foreach ($result as $dt) {
            array_push($months, $dt->format('m'));
        }

        $noidung = $this->handler->getNoidungDukien($filterDto);

        $arrayMonth = [];
        array_push($arrayMonth, (object)[
            'thang' => $thang,
            'thang_text' => Carbon::create()->month((int)$thang)->format('M'),
            'bienban' => $noidung,
        ]);

        return view('gvcn.hoplop.ListDeXuat')->with([
            'kyhoc_hienhanh' => $kyhocHienhanh,
            'noidung' => $noidung,
            'months' => $months,
            'list_kyhoc' => $listKyhoc,
            'selected' => $selected,
        ]);
    }

    public function duKienStore(Request $request)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $dto = MeetingMinutesDTO::fromRequest($request);
        $dto->created_at = now()->toDateTimeString();

        $this->handler->insertNoidungDukien($dto);

        return back();
    }

    public function duKienUpdate(Request $request)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $dto = MeetingMinutesDTO::fromRequest($request);
        $dto->updated_at = now()->toDateTimeString();

        $this->handler->updateNoidungDukien($request->id, $dto);

        return back();
    }

    public function taoBienBanIndex(Request $request)
    {
        if (!Auth::check() && null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $email = session()->get('emailgv');

        if ('' != $request->namhoc && '' != $request->hocky) {
            $lopsh = $this->handler->getLopshForGv($email);

            if (null == $lopsh) {
                exit();
            }

            $lopshId = $request->lopsh_id ? $request->lopsh_id : $lopsh->id;

            $dto = new MeetingMinutesDTO(
                null,
                $lopshId,
                $request->namhoc,
                $request->hocky,
                $request->thang,
                null,
                null,
                null,
                null,
                null,
                $email,
                Carbon::now()->toDateTimeString()
            );

            $filterDto = new HomeroomFilterDTO($lopshId, (int)$request->namhoc, (int)$request->hocky, (int)$request->thang);

            if (!$this->handler->checkBienBanExists($filterDto)) {
                $id = $this->handler->insertBienBan($dto);

                return redirect()->to('/chunhiem/hoplop/' . $id . '/sua-bien-ban');
            } else {
                exit('Đã có rồi !!');
            }
        }

        $kyhocHienhanh = $this->handler->getKyHocHienHanh($email);
        $lopsh = $this->handler->getLopshForGv($email);
        $cansu = $this->handler->getBanCanSu($lopsh->id);

        $filterDto = new HomeroomFilterDTO($lopsh->id, (int)$kyhocHienhanh->id, (int)$kyhocHienhanh->hocky, (int)$request->thang);
        $dexuat = $this->handler->getNoidungDukien($filterDto);

        return view('gvcn.hoplop.TaoBienBanV2')->with([
            'lopsh' => $lopsh,
            'thang' => $request->thang,
            'kyhoc_hienhanh' => $kyhocHienhanh,
            'cansu' => $cansu,
            'dexuat' => $dexuat,
        ]);
    }

    public function taoBienBanStore(Request $request)
    {
        if (!Auth::check() && null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $email = session()->get('emailgv');
        $kyhocHienhanh = $this->handler->getKyHocHienHanh($email);

        $lopsh = $this->handler->getLopshForGv($email);

        $dto = MeetingMinutesDTO::fromRequest($request);
        $dto->lopsh = $lopsh->id;
        $dto->xacnhan_loptruong = 1;
        $dto->namhoc = $kyhocHienhanh->id;
        $dto->hocky = $kyhocHienhanh->hocky;
        $dto->nguoilapbienban = $email;
        $dto->created_at = Carbon::now()->toDateTimeString();

        if ('' == $request->thoigianhop) {
            exit('Chưa cập nhật thời gian họp');
        }

        $this->handler->insertBienBan($dto);

        return redirect(route('gvcn.hoplop.listhoplop'));
    }

    public function suaBienBanIndex(Request $request, $id)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        $data = $this->handler->getBienBanRecord($id);
        $cansu = $this->handler->getBanCanSu($data->lopsh);

        return view('gvcn.hoplop.SuaBienBan')->with([
            'id' => $id,
            'ttSv' => $ttSv,
            'data' => $data,
            'cansu' => $cansu,
        ]);
    }

    public function suaBienBanUpdate(Request $request, $id)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $dto = MeetingMinutesDTO::fromRequest($request);
        $dto->updated_at = Carbon::now()->toDateTimeString();

        $this->handler->updateBienBan($id, $dto);

        $lopid = $this->handler->getLopshIdFromBienBan($id);

        return redirect(route('gvcn.hoplop.listhoplop', ['namhoc' => $request->namhoc, 'hocky' => $request->hocky, 'lopid' => $lopid]));
    }

    public function xacNhan(Request $request, $id, $role)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $this->handler->toggleRoleApproval($id, $role);

        return back();
    }
}
