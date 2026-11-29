<?php

namespace App\Controller\DBCL;

use App\Controller\Base\AbstractDBCLController;
use Illuminate\Http\Request;
use App\Handler\DBCL\DeCuongChiTietHandler;
use Illuminate\Support\Facades\Redirect;
use App\DTO\DBCL\SyllabusDetailDTO;

class DeCuongChiTietController extends AbstractDBCLController
{
    protected $handler;

    public function __construct(DeCuongChiTietHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function themdecuong()
    {
        $data = $this->handler->getThemDeCuongData();

        return view('khaothi.decuongchitiet.them_decuong')->with('all_cdr_chung', $data['all_cdr_chung'])->with('all_nganh', $data['all_nganh']);
    }

    public function data_chuyen_nganh($data, $parentId = 0)
    {
        $result = [];
        $resultParent = [];
        $resultChild = [];
        $idChuyennganh = 0;

        foreach ($data as $valueChild) {
            if ($valueChild->id == $parentId) {
                $resultChild[] = $valueChild;
                $idChuyennganh = $valueChild->id_chuyennganh;
            }
        }

        foreach ($data as $valueParent) {
            if ($valueParent->id == $idChuyennganh) {
                $resultParent[] = $valueParent;
            }
        }

        $result = array_merge($resultParent, $resultChild);

        return $result;
    }

    public function editdecuong($idDecuong)
    {
        $data = $this->handler->getEditDeCuongData($idDecuong);

        return view('khaothi.decuongchitiet.edit_decuong')
            ->with('all_cdr_chung', $data['all_cdr_chung'])
            ->with('all_decuong', $data['all_decuong'])
            ->with('list_gvdc', $data['list_gvdc'])
            ->with('all_chuandaura', $data['all_chuandaura'])
            ->with('all_nganh', $data['all_nganh'])
            ->with('all_cdr_nganh', $data['all_cdr_nganh']);
    }

    public function danhsachdecuong()
    {
        $allDecuong = $this->handler->getDanhSachDeCuong();

        return view('khaothi.decuongchitiet.danhsach_decuong')->with('all_decuong', $allDecuong);
    }

    public function tao_decuong(Request $request)
    {
        $cdrMonhoc = $this->array_2d($request->list_cdr, 2);
        $dto = SyllabusDetailDTO::fromRequest($request);

        $this->handler->createDeCuong($dto, $cdrMonhoc);

        return Redirect::to('/admin');
    }

    public function sua_decuong($idDecuong, Request $request)
    {
        $cdrMonhoc = $this->array_2d($request->list_cdr, 2);
        $dto = SyllabusDetailDTO::fromRequest($request);

        $this->handler->updateDeCuong($idDecuong, $dto, $cdrMonhoc);

        return Redirect::to('/danh-sach-de-cuong');
    }

    public function array_2d($array, $colCount = 2)
    {
        $result = false;

        if (!empty($array) && is_array($array)) {
            $rowCount = ceil(count($array) / $colCount);
            $pointer = 0;

            for ($row = 0; $row < $rowCount; $row++) {
                for ($col = 0; $col < $colCount; $col++) {
                    if (isset($array[$pointer])) {
                        $result[$row][$col] = $array[$pointer];
                        $pointer++;
                    }
                }
            }
        }

        return $result;
    }

    public function xoa_decuong($idDecuong)
    {
        $this->handler->deleteDeCuong($idDecuong);

        return Redirect::to('/danh-sach-de-cuong');
    }

    public function xem_de_cuong($idDecuong)
    {
        $data = $this->handler->getXemDeCuongData($idDecuong);

        return view('khaothi.decuongchitiet.xem_de_cuong')
            ->with('all_decuong', $data['all_decuong'])
            ->with('list_gvdc', $data['list_gvdc'])
            ->with('all_cdr', $data['all_cdr']);
    }

    public function cau_truc_ct_dt()
    {
        return view('khaothi.decuongchitiet.cau_truc_chuong_trinh_dt');
    }

    public function danh_gia_hoc_phan($idDecuong)
    {
        $data = $this->handler->getDanhGiaHocPhanData($idDecuong);

        return view('khaothi.decuongchitiet.danh_gia_hoc_phan')
            ->with('all_cdr', $data['all_cdr'])
            ->with('all_tpdg', $data['all_tpdg'])
            ->with('all_tpdg_child', $data['all_tpdg_child']);
    }
}
