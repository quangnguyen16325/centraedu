<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use App\Handler\Admin\DeCuongChiTietHandler;
use App\Handler\Admin\DeCuongAjaxHandler;
use App\Handler\Admin\KhungChuongTrinhHandler;
use App\DTO\Admin\DeCuong\SyllabusDetailsDTO;
use App\DTO\Admin\DeCuong\CourseLearningOutcomeDTO;

class DeCuongChiTiet extends AbstractAdminController
{
    private $handler;
    private $ajaxHandler;
    private $kctHandler;

    public function __construct(DeCuongChiTietHandler $handler, DeCuongAjaxHandler $ajaxHandler, KhungChuongTrinhHandler $kctHandler)
    {
        parent::__construct();
        $this->handler = $handler;
        $this->ajaxHandler = $ajaxHandler;
        $this->kctHandler = $kctHandler;
    }

    public function getThemMoiDeCuong($idHocphan, $idKhung)
    {
        $data = $this->handler->getThemMoiDeCuongData($idHocphan, $idKhung);

        return view('admincp.decuong.khungchuongtrinh.them_decuongchitiet')
            ->with('khungchuongtrinh', $data['khungchuongtrinh'])
            ->with('ten_hocphan', $data['ten_hocphan'])
            ->with('id_hocphan', $idHocphan)
            ->with('id_khung', $idKhung);
    }

    public function data_khungchuongtrinh($data, $parentId = 0, $level = 0)
    {
        return $this->kctHandler->processTreeData($data, $parentId, $level);
    }

    public function getThemMoiDeCuongMoi($idHocphan, $idKhung)
    {
        $data = $this->handler->getThemMoiDeCuongMoiData($idHocphan, $idKhung);

        return view('admincp.decuong.khungchuongtrinh.them_decuongchitiet_moi')
            ->with('all_cdr_chung', $data['all_cdr_chung'])
            ->with('khungchuongtrinh', $data['khungchuongtrinh'])
            ->with('ten_hocphan', $data['ten_hocphan'])
            ->with('id_hocphan', $idHocphan)
            ->with('id_khung', $idKhung);
    }

    public function postThemMoiDeCuong(Request $request)
    {
        $dto = SyllabusDetailsDTO::fromRequest($request);

        $decuongCheck = $this->handler->checkDeCuongExists($dto->subjectId, $dto->curriculumId);

        if ($decuongCheck) {
            return Redirect::to('/admincp/quan-ly/khung-chuong-trinh/' . $dto->curriculumId);
        } else {
            $this->handler->storeDeCuong($dto);

            return Redirect::to('/admincp/quan-ly/khung-chuong-trinh/' . $dto->curriculumId);
        }
    }

    public function array_2d($array, $colCount = 2)
    {
        return $this->handler->array_2d($array, $colCount);
    }

    public function getSuaDeCuong($idDecuong)
    {
        $data = $this->handler->getSuaDeCuongData($idDecuong);

        if (!$data) {
            return back()->withErrors('Không tìm thấy đề cương');
        }

        return view('admincp.decuong.khungchuongtrinh.sua_decuong')
            ->with('all_decuong', $data['all_decuong'])
            ->with('list_gvdc', $data['list_gvdc'])
            ->with('ten_hocphan', $data['ten_hocphan'])
            ->with('khungchuongtrinh', $data['khungchuongtrinh'])
            ->with('all_tltk_giaotrinh', $data['all_tltk_giaotrinh'])
            ->with('all_tltk_sach', $data['all_tltk_sach'])
            ->with('id_hocphan', $data['id_hocphan'])
            ->with('id_khung', $data['id_khung']);
    }

    public function getSuaDeCuongMoi($idDecuong)
    {
        $data = $this->handler->getSuaDeCuongData($idDecuong);

        if (!$data) {
            return back()->withErrors('Không tìm thấy đề cương');
        }

        return view('admincp.decuong.khungchuongtrinh.sua_decuong_moi')
            ->with('all_decuong', $data['all_decuong'])
            ->with('list_gvdc', $data['list_gvdc'])
            ->with('ten_hocphan', $data['ten_hocphan'])
            ->with('khungchuongtrinh', $data['khungchuongtrinh'])
            ->with('all_tltk_giaotrinh', $data['all_tltk_giaotrinh'])
            ->with('all_tltk_sach', $data['all_tltk_sach'])
            ->with('id_hocphan', $data['id_hocphan'])
            ->with('id_khung', $data['id_khung']);
    }

    public function postSuaDeCuong($idDecuong, Request $request)
    {
        $dto = SyllabusDetailsDTO::fromRequest($request);

        // Check duplicates excluding current
        $exists = $this->handler->checkDeCuongDuplicateForEdit($dto->subjectId, $dto->curriculumId, $idDecuong);

        if ($exists) {
            Session::put('response_faild', 'Chỉnh sửa thất bại !!! Đề cương chỉnh sửa đã tồn tại');

            return Redirect::to('/admincp/quan-ly/khung-chuong-trinh/' . $dto->curriculumId);
        } else {
            $this->handler->updateDeCuong($idDecuong, $dto);

            return Redirect::to('/admincp/quan-ly/khung-chuong-trinh/' . $dto->curriculumId);
        }
    }

    public function getTenHocPhanDeCuong(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->searchHocPhan($request->query);
        }
    }

    public function getGiangVienPhuTrachDeCuong(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->searchGiangVien($request->tengiangvien);
        }
    }

    public function getGiangVienDayCungDeCuong(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->searchGiangVienDayCung($request->tengiangvien, $request->id_gvptc);
        }
    }

    public function chonNganhDeCuongMoi(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->getNganhInfoMoi($request->id_hocphan, $request->khungchuongtrinh);
        }
    }

    public function addclo(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->addCLO(CourseLearningOutcomeDTO::fromRequest($request));
        }
    }

    public function loadclo(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->getCLOList(CourseLearningOutcomeDTO::fromRequest($request));
        }
    }

    public function editclo(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->editCLO(CourseLearningOutcomeDTO::fromRequest($request));
        }
    }

    public function deleteclo(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->deleteCLO(CourseLearningOutcomeDTO::fromRequest($request));
        }
    }

    public function add_moilienhecloplo(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->addMoiLienHeCLOPLO(
                $request->id_chuandaura_chung,
                $request->id_chuandaura,
                $request->mucdo,
                $request->id_hocphan,
                $request->id_khung,
                null // id_nganh not used in handler? Handler has it in signature: addMoiLienHeCLOPLO($id_cdr_chung, $id_chuandaura, $mucdo, $id_hocphan, $idKhung, $id_nganh)
                // Wait, Handler implementation:
                /*
                public function addMoiLienHeCLOPLO($id_cdr_chung, $id_chuandaura, $mucdo, $id_hocphan, $idKhung, $id_nganh)
                {
                $moilienhe = new moilienhecloplo();
                ...
                $moilienhe->save();
                return 'Successfull';
                }
                */
                // It doesn't use $id_nganh in the body! (See step 1516 line 488).
                // So passing null is fine.
            );
        }
    }

    public function edit_moilienhecloplo_cdr(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->editMoiLienHeCLOPLO_CDR($request->id_moilienhe, $request->id_chuandaura);
        }
    }

    public function edit_moilienhecloplo_mucdo(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->editMoiLienHeCLOPLO_MucDo($request->id_moilienhe, $request->mucdo);
        }
    }

    public function delete_moilienhecloplo(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->deleteMoiLienHeCLOPLO($request->id_moilienhe);
        }
    }

    public function chonNganhDeCuong(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->getChonNganhDeCuongListHTML($request->id_hocphan, $request->khungchuongtrinh);
        }
    }

    public function add_moilienheclopi(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->addMoiLienHeCLOPI(
                $request->id_chuandaura_chung_chitiet,
                $request->id_chuandaura,
                $request->mucdo,
                $request->id_hocphan,
                $request->id_khung
            );
        }
    }

    public function delete_moilienheclopi(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->deleteMoiLienHeCLOPI($request->id_moilienhe);
        }
    }

    public function edit_moilienheclopi_cdr(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->editMoiLienHeCLOPI_CDR($request->id_moilienhe, $request->id_chuandaura);
        }
    }

    public function edit_moilienheclopi_mucdo(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->editMoiLienHeCLOPI_MucDo($request->id_moilienhe, $request->mucdo);
        }
    }

    public function getQuanLyPO($idKhung)
    {
        $khungchuongtrinh = $this->kctHandler->getKhungChuongTrinh($idKhung);
        $allKhungchuongtrinh = $this->kctHandler->getAllKhungChuongTrinh();
        $allKhungchuongtrinh = $this->data_khungchuongtrinh($allKhungchuongtrinh, 0);

        $getnamhocHientai = $this->kctHandler->getNamHocHienTai($idKhung);

        return view('admincp.decuong.khungchuongtrinh.quanly_po')
            ->with('khungchuongtrinh', $khungchuongtrinh)
            ->with('all_khungchuongtrinh', $allKhungchuongtrinh)
            ->with('id_khung', $idKhung)
            ->with('idKhung', $idKhung)
            ->with('getnamhoc_hientai', $getnamhocHientai);
    }

    public function getLoadPO(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->getPOListHTML($request->id_khung);
        }
    }

    public function getThemPO(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->addPO($request->id_khung, $request->noidung);
        }
    }

    public function getLoadSuaPO(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->getPO($request->id_muctieu);
        }
    }

    public function getSuaPO(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->editPO($request->id_muctieu, $request->stt_muctieu, $request->noidung);
        }
    }

    public function getXoaPO(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->deletePO($request->id_muctieu);
        }
    }

    public function getLoadMoiLienHePoPlo(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->loadMoiLienHePoPlo($request->id_khung);
        }
    }

    public function getThemMoiLienHePoPlo(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->addMoiLienHePoPlo($request->id_po, $request->id_plo_them, $request->id_khung);
        }
    }

    public function getSuaMoiLienHePoPlo(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->editMoiLienHePoPlo($request->id_moilienhe, $request->id_po, $request->id_plo, $request->id_khung);
        }
    }

    public function getXoaMoiLienHePoPlo(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->deleteMoiLienHePoPlo($request->id_moilienhe);
        }
    }

    public function getQuanLyPLO($idKhung)
    {
        $khungchuongtrinh = $this->kctHandler->getKhungChuongTrinh($idKhung);
        $allKhungchuongtrinh = $this->kctHandler->getAllKhungChuongTrinh();
        $allKhungchuongtrinh = $this->data_khungchuongtrinh($allKhungchuongtrinh, 0);

        $getnamhocHientai = $this->kctHandler->getNamHocHienTai($idKhung);

        return view('admincp.decuong.khungchuongtrinh.quanly_plo')
            ->with('khungchuongtrinh', $khungchuongtrinh)
            ->with('all_khungchuongtrinh', $allKhungchuongtrinh)
            ->with('id_khung', $idKhung)
            ->with('idKhung', $idKhung)
            ->with('getnamhoc_hientai', $getnamhocHientai);
    }

    public function getQuanLyPDF($idKhung)
    {
        $data = $this->kctHandler->getQuanLyPDFData($idKhung);

        $allKhungchuongtrinh = $this->data_khungchuongtrinh($data['all_khungchuongtrinh'], 0);

        return view('admincp.decuong.khungchuongtrinh.quanly_pdf')
            ->with('khungchuongtrinh', $data['khungchuongtrinh'])
            ->with('all_khungchuongtrinh', $allKhungchuongtrinh)
            ->with('id_khung', $idKhung)
            ->with('idKhung', $idKhung)
            ->with('getnamhoc_hientai', $data['getnamhoc_hientai']);
    }

    public function postQuanLyPLO(Request $req, $idKhung)
    {
        $pdfUrl = $req->pdf;

        // Handle file upload to R2
        if ($req->hasFile('pdf_file') && $req->file('pdf_file')->isValid()) {
            $file = $req->file('pdf_file');
            $year = date('Y');
            $month = date('m');
            $filename = time() . '-' . \Illuminate\Support\Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), '-') . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('uploads/pdf_ctdt/' . $year . '/' . $month, $filename, 'r2');
            /** @var \Illuminate\Filesystem\FilesystemAdapter $r2Disk */
            $r2Disk = \Illuminate\Support\Facades\Storage::disk('r2');
            $pdfUrl = $r2Disk->url($path);
        }

        if ($pdfUrl) {
            $this->kctHandler->updateKhungChuongTrinh($idKhung, ['pdf' => $pdfUrl]);
        }

        return redirect()->back();
    }

    public function getLoadPLO(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->getLoadPLO($request->id_khung);
        }
    }

    public function getThemPLO(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->addPLO($request->id_khung, $request->noidung);
        }
    }

    public function getLoadSuaPLO(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->getPLO($request->id_chuandaurachung);
        }
    }

    public function getSuaPLO(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->updatePLO($request->id_chuandaurachung, $request->ten_plo, $request->noidung);
        }
    }

    public function getCheckXoaPLO(Request $request)
    {
        if ($request->ajax()) {
            return response()->json($this->ajaxHandler->checkDeletePLOImpact($request->id_cdr_chung));
        }
    }

    public function getXoaPLO(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->deletePLO($request->id_cdr_chung);
        }
    }

    public function getLoadPI(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->buildPIListHTML($request->id_khung);
        }
    }

    public function getThemPI(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->addPI($request->id_cdr_chung, $request->noidung_pi);
        }
    }

    public function getLoadSuaPI(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->getPI($request->id_chuandaurachung_chitiet);
        }
    }

    public function getSuaPI(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->editPI($request->id_cdr_chitiet, $request->noidung_pi);
        }
    }

    public function getXoaPI(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->deletePI($request->id_cdr_chitiet);
        }
    }

    public function getThemDanhGiaHocPhan($idDecuong)
    {
        $data = $this->handler->getThemDanhGiaHocPhanData($idDecuong);

        return view('admincp.decuong.khungchuongtrinh.them_danhgiahocphan', $data);
    }

    public function postThemDanhGiaHocPhan($idDecuong, Request $request)
    {
        $khungchuongtrinh = $this->handler->storeDanhGiaHocPhan($idDecuong, $request->all());

        return Redirect::to('/admincp/decuong/khung-chuong-trinh/' . $khungchuongtrinh);
    }

    public function getSuaDanhGiaHocPhan($idDecuong)
    {
        $data = $this->handler->getSuaDanhGiaHocPhanData($idDecuong);

        return view('admincp.decuong.khungchuongtrinh.sua_danhgiahocphan', $data);
    }

    public function postSuaDanhGiaHocPhan($idDecuong, Request $request)
    {
        $khungchuongtrinh = $this->handler->updateDanhGiaHocPhan($idDecuong, $request->all());

        return Redirect::to('admincp/decuong/khung-chuong-trinh/' . $khungchuongtrinh);
    }

    public function getThemKeHoachGiangDay($idDecuong)
    {
        $data = $this->handler->getThemKeHoachGiangDayData($idDecuong);

        return view('admincp.decuong.khungchuongtrinh.them_kehoachgiangday', $data);
    }

    public function postThemKeHoachGiangDay($idDecuong, Request $request)
    {
        $khungchuongtrinh = $this->handler->storeKeHoachGiangDay($idDecuong, $request->all());

        return Redirect::to('/admincp/decuong/khung-chuong-trinh/' . $khungchuongtrinh);
    }

    public function getSuaKeHoachGiangDay($idDecuong)
    {
        $data = $this->handler->getSuaKeHoachGiangDayData($idDecuong);

        return view('admincp.decuong.khungchuongtrinh.sua_kehoachgiangday', $data);
    }

    public function postSuaKeHoachGiangDay($idDecuong, Request $request)
    {
        $khungchuongtrinh = $this->handler->updateKeHoachGiangDay($idDecuong, $request->all());

        return Redirect::to('admincp/decuong/khung-chuong-trinh/' . $khungchuongtrinh);
    }

    public function getNhanBanDeCuong($idDecuong, $idKhung)
    {
        $data = $this->handler->getNhanBanDeCuongData($idDecuong, $idKhung);

        return view('admincp.decuong.khungchuongtrinh.nhanban_decuong', $data);
    }

    public function getNhanBanDeCuongMoi($idDecuong, $idKhung)
    {
        $data = $this->handler->getNhanBanDeCuongData($idDecuong, $idKhung);

        return view('admincp.decuong.khungchuongtrinh.nhanban_decuong_moi', $data);
    }

    public function postNhanBanDeCuong(Request $request)
    {
        $khungchuongtrinh = $this->handler->duplicateDeCuong(
            $request->all(),
            $request->list_id_gvdc,
            $request->tai_lieu_tham_khao_giao_trinh,
            $request->tai_lieu_tham_khao_sach
        );

        return Redirect::to('/admincp/decuong/khung-chuong-trinh/' . $khungchuongtrinh);
    }

    public function xoaDeCuong($idDecuong)
    {
        $khungchuongtrinh = $this->handler->deleteDeCuong($idDecuong);

        if ($khungchuongtrinh) {
            return Redirect::to('/admincp/decuong/khung-chuong-trinh/' . $khungchuongtrinh);
        }

        return redirect()->back();
    }

    public function xemDeCuong($idDecuong)
    {
        $data = $this->handler->getDeCuongFullDetails($idDecuong);

        return view('admincp.decuong.khungchuongtrinh.xem_decuong', $data);
    }

    public function xemDeCuongMoi($idDecuong)
    {
        $data = $this->handler->getDeCuongMoiFullDetails($idDecuong);

        return view('admincp.decuong.khungchuongtrinh.xem_decuong_moi', $data);
    }

    public function xem_decuong_khgd($string)
    {
        return $this->handler->tach_khgd($string);
    }

    public function getTaiLieuThamKhaoGiaoTrinh(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->searchTaiLieuThamKhao($request->tentailieu);
        }
    }

    public function getThongTinTaiLieuThamKhaoGiaoTrinh(Request $request)
    {
        if ($request->ajax()) {
            echo $this->ajaxHandler->getTaiLieuThamKhaoInfo($request->id_tltk_gt);
        }
    }

    public function getMaTranLienKetPloPiHp($idKhung)
    {
        $data = $this->handler->getMaTranLienKetPloPiHpData($idKhung);

        $allMoilienhe = $data['all_moilienhe'];

        // Process moilienhe mud-do loop as in controller if needed.
        // Actually the handler returns raw `all_moilienhe`.
        // Controller lines 1233-1241 assign `ten_mucdo`.
        // Handler didn't do that loop.
        // It's view logic, let's keep it here or add to handler?
        // Better in handler but I missed it. I'll add the loop here for now.

        foreach ($allMoilienhe as $valueListMoilienhe) {
            if (0 == $valueListMoilienhe->mucdo) {
                $valueListMoilienhe->ten_mucdo = 'I';
            } elseif (1 == $valueListMoilienhe->mucdo) {
                $valueListMoilienhe->ten_mucdo = 'R';
            } elseif (2 == $valueListMoilienhe->mucdo) {
                $valueListMoilienhe->ten_mucdo = 'M';
            }
        }

        // Wait, handler returned `all_moilienhe` from `get()`.

        return view('admincp.decuong.khungchuongtrinh.matranlienket_plo_pi_hp')
            ->with('tong_pi', $data['tong_pi'])
            ->with('all_PLO', $data['all_PLO'])
            ->with('all_PI', $data['all_PI'])
            ->with('all_hocphan', $data['all_hocphan'])
            ->with('all_moilienhe', $allMoilienhe)
            ->with('tongso_TC', $data['tongso_TC']);
    }

    public function getMaTranLienKetPloPiClo($idKhung, $idHocphan)
    {
        // Use handler to find decuong
        $decuong = $this->handler->checkDeCuongExists($idHocphan, $idKhung);

        if (!$decuong) {
            return 'De cuong not found';
        }

        $data = $this->handler->getMaTranLienKetPloPiCloData($decuong->id_decuong, $idKhung);

        return view('admincp.decuong.khungchuongtrinh.matranlienket_plo_pi_clo')
            ->with('all_clo', $data['all_clo'])
            ->with('all_PLO', $data['all_PLO'])
            ->with('all_PI', $data['all_PI'])
            ->with('tong_pi', $data['tong_pi']);
    }

    public function getMaTranLienKetPoPlo($idKhung)
    {
        $data = $this->handler->getMaTranLienKetPoPloData($idKhung);

        $allPo = $data['row_po'];
        $allMoilienhe = $data['all_moilienhe'];

        foreach ($allPo as $valueAllPo) {
            $valueAllPo->list_moilienhe = []; // Ensure array exists

            foreach ($allMoilienhe as $valueMoilienhePoPlo) {
                if ($valueMoilienhePoPlo->id_po == $valueAllPo->id) {
                    $valueAllPo->list_moilienhe[] = $valueMoilienhePoPlo;
                }
            }
        }

        return view('admincp.decuong.khungchuongtrinh.matranlienket_po_plo')
            ->with('tong_pi', $data['tong_pi'])
            ->with('all_PLO', $data['column_plo'])
            ->with('all_PI', $data['all_PI'])
            ->with('all_po', $allPo);
    }

    public function getSuaKhungChuongTrinh($idKhung)
    {
        $data = $this->kctHandler->getSuaKhungChuongTrinhData($idKhung);

        return view('admincp.decuong.khungchuongtrinh.sua_khungchuongtrinh')
            ->with('getkhungchuongtrinh', $data['getkhungchuongtrinh'])
            ->with('all_khoa', $data['all_khoa'])
            ->with('all_nganh', $data['all_nganh'])
            ->with('all_namhoc_hocky', $data['all_namhoc_hocky'])
            ->with('all_khoahoc', $data['all_khoahoc'])
            ->with('all_khungchuongtrinh', $data['all_khungchuongtrinh'])
            ->with('all_trinhdo', $data['all_trinhdo'])
            ->with('all_hinhthuc', $data['all_hinhthuc'])
            ->with('id_khung', $idKhung)
            ->with('idKhung', $idKhung);
    }

    public function postSuaKhungChuongTrinh($idKhung, Request $request)
    {
        $this->kctHandler->updateKhungChuongTrinh($idKhung, $request->except(['_token']));

        return Redirect::to('/admincp/quan-ly/quan-ly-chuong-trinh-dao-tao/' . $idKhung);
    }

    public function getThemKhungChuongTrinh()
    {
        $data = $this->kctHandler->getThemKhungChuongTrinhData();

        return view('admincp.decuong.khungchuongtrinh.them_khungchuongtrinh')
            ->with('all_khoa', $data['all_khoa'])
            ->with('all_nganh', $data['all_nganh'])
            ->with('all_namhoc_hocky', $data['all_namhoc_hocky'])
            ->with('all_khoahoc', $data['all_khoahoc'])
            ->with('all_khungchuongtrinh', $data['all_khungchuongtrinh'])
            ->with('all_trinhdo', $data['all_trinhdo'])
            ->with('all_hinhthuc', $data['all_hinhthuc']);
    }

    public function postThemKhungChuongTrinh(Request $request)
    {
        $newId = $this->kctHandler->storeKhungChuongTrinh($request->except(['_token']));

        return Redirect::to('/admincp/quan-ly/quan-ly-chuong-trinh-dao-tao/' . $newId);
    }

    public function getNhanBanKhungChuongTrinh($idKhung)
    {
        $newId = $this->kctHandler->cloneKhungChuongTrinh($idKhung);

        if ($newId) {
            return Redirect::to('/admincp/quan-ly/quan-ly-chuong-trinh-dao-tao/' . $newId);
        }

        return Redirect::back()->with('error', 'Nhan ban that bai');
    }
}
