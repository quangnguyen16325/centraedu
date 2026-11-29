<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\MauKhaoSatHandler;
use App\DTO\Admin\Survey\MauKhaoSatDTO;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class MauKhaoSatController extends AbstractAdminController
{
    private $handler;

    public function __construct(MauKhaoSatHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function danhSachMau(): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailctsv') && null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp/');
        }

        $dsMau = $this->handler->getDSMau();

        return view('admincp.maukhaosat.DanhSachMau')->with(['ds_mau' => $dsMau]);
    }

    public function taoKhaoSat(): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailctsv') && null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp/');
        }

        $dsLoai = $this->handler->getDSLoai();

        return view('admincp.maukhaosat.TaoKhaoSat')->with(['ds_loai' => $dsLoai]);
    }

    public function taoKhaoSatPost(Request $request): RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailctsv') && null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp/');
        }

        $dto = MauKhaoSatDTO::fromRequest($request);
        $this->handler->createKhaoSat($dto);

        return redirect('/admincp/khao-sat/danh-sach-mau')->with(['flash_level' => 'success', 'flash_message' => 'Tạo mẫu khảo sát thành công!']);
    }

    public function suaKhaoSat(Request $request, $id): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailctsv') && null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp/');
        }

        $data = $this->handler->getKhaoSatForEdit($id);

        return view('admincp.maukhaosat.SuaKhaoSat')->with($data);
    }

    public function suaKhaoSatPost(Request $request, $id): RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailctsv') && null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp/');
        }

        $dto = MauKhaoSatDTO::fromRequest($request);
        $success = $this->handler->updateKhaoSat($id, $dto);

        if (!$success) {
            return back()->with(['flash_level' => 'danger', 'flash_message' => 'Thất bại!']);
        }

        return back()->with(['flash_level' => 'success', 'flash_message' => 'Thành công!']);
    }

    public function getXoaKhaoSat(Request $request, $id): RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailctsv') && null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp/');
        }

        $deleted = $this->handler->deleteKhaoSat($id);

        if ($deleted) {
            return back()->with(['flash_level' => 'success', 'flash_message' => 'Xoá thành công!']);
        }

        return back()->with(['flash_level' => 'failed', 'flash_message' => 'Xoá thất bại!']);
    }

    public function getbaoCao2(Request $request, $id): string
    {
        return $this->handler->generateRawReport($id);
    }

    public function getbaoCao(Request $request, $id): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailctsv') && null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp/');
        }

        $data = $this->handler->generateReportData($id);

        $viewName = ('chart' == $request->xem)
            ? 'admincp.maukhaosat.Report_chart'
            : 'admincp.maukhaosat.Report';

        return view($viewName)->with($data);
    }
}
