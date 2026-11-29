<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\GiangvienHandler;
use App\DTO\Admin\Teacher\TeacherTaskDTO;
use Illuminate\Http\Request;

/**
 * GiangvienController - Manages teacher chucnang (role/function) only.
 *
 * Note: Teacher CRUD (list, create, edit) is handled by Admin\Teacher\TeacherController.
 * This controller only manages chucnang nhiệm vụ routes.
 */
class GiangvienController extends AbstractAdminController
{
    private $handler;

    public function __construct(GiangvienHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getchucnang()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        return view('admincp.chucnang.list_chucnang');
    }

    public function getchucnangphong($slug)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getChucNangPhong($slug);
        $sql = $data['teachers'];

        return view('admincp.chucnang.list_chucnang_phong', compact('sql', 'slug'));
    }

    public function themchucnangnhiemvu(Request $req, $id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }
        $slug = $req->slug;

        return view('admincp.chucnang.add_giangvien', compact('id', 'slug'));
    }

    public function editchucnangnhiemvu(Request $req, $id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }
        $slug = $req->slug;

        return view('admincp.chucnang.edit_giangvien', compact('id', 'slug'));
    }

    public function postchucnangnhiemvu(Request $request)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $dto = TeacherTaskDTO::fromRequest($request);
        $this->handler->createChucNang($dto);

        return redirect()->route('ad.getchucnangnhiemvuphong', $request->slug);
    }

    public function posteditchucnangnhiemvu(Request $request)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $dto = TeacherTaskDTO::fromRequest($request);
        $this->handler->updateChucNang($dto);

        return redirect()->route('ad.getchucnangnhiemvuphong', $request->slug);
    }
}
