<?php

namespace App\Controller;

use App\Controller\Base\AbstractAdminController;
use Illuminate\Http\Request;
use App\Handler\Admin\DonviHandler;
use App\DTO\Admin\Organization\DepartmentDTO;

class DonviController extends AbstractAdminController
{
    private $handler;

    public function __construct(DonviHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function dsdonvi()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $dsDv = $this->handler->getAllDonVi();

        return view('admincp.donvi.list_donvi', compact('dsDv'));
    }

    public function themdonvi()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        return view('admincp.donvi.add_donvi');
    }

    public function postthemdonvi(Request $Request)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $this->handler->createDonVi(DepartmentDTO::fromRequest($Request));

        return redirect()->route('ad.dsdonvi')->with(['flash_level' => 'success', 'flash_message' => 'Tạo mới thành công!']);
    }

    public function editdonvi($id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $dv = $this->handler->getDonViById($id);

        return view('admincp.donvi.edit_donvi', compact('id', 'dv'));
    }

    public function posteditdonvi(Request $Request, $id)
    {
        $this->handler->updateDonVi($id, DepartmentDTO::fromRequest($Request));

        return redirect()->route('ad.dsdonvi')->with(['flash_level' => 'success', 'flash_message' => 'Chỉnh sửa thành công!']);
    }

    public function getDVDelete($id)
    {
        $this->handler->deleteDonVi($id);

        return redirect()->route('ad.dsdonvi')->with(['flash_level' => 'success', 'flash_message' => 'Vô hiệu hóa thành công!']);
    }

    public function getThongKe($id)
    {
        $a = $this->handler->getStatistics($id);

        return view('admincp.donvi.thongke', compact('a'));
    }
}
