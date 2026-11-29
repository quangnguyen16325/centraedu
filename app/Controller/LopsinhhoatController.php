<?php

namespace App\Controller;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\LopsinhhoatHandler;
use Illuminate\Http\Request;
use App\DTO\Admin\ClassManagement\ClassCreationDTO;

class LopsinhhoatController extends AbstractAdminController
{
    private $handler;

    public function __construct(LopsinhhoatHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function dslopsh()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $dsLsh = $this->handler->getClassList();

        return view('admincp.lopsinhhoat.list_lsh', ['ds_lsh' => $dsLsh]);
    }

    public function themlopsh()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getAddClassData();

        return view('admincp.lopsinhhoat.add_lsh', $data);
    }

    public function postthemlopsh(Request $Request)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $dto = ClassCreationDTO::fromRequest($Request);
        $this->handler->createClass($dto);

        return redirect()->route('ad.dslopsh')->with(['flash_level' => 'success', 'flash_message' => 'Tạo mới thành công!']);
    }

    public function editlopsh($id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getEditClassData($id);

        return view('admincp.lopsinhhoat.edit_lsh', $data);
    }

    public function posteditlopsh(Request $Request, $id)
    {
        $dto = ClassCreationDTO::fromRequest($Request);
        $this->handler->updateClass($dto, $id);

        return redirect()->route('ad.dslopsh')->with(['flash_level' => 'success', 'flash_message' => 'Chỉnh sửa thành công!']);
    }
}
