<?php

namespace App\Controller\GV;

use App\Controller\Base\AbstractGVController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\Handler\GV\GiangvienHandler;

class GiangvienController extends AbstractGVController
{
    private $handler;

    public function __construct(GiangvienHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function admindoihocky(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        if (!is_numeric($req->namhoc . '') || !is_numeric($req->hocky . '')) {
            exit();
        }

        $this->handler->switchSemester($req->namhoc, $req->hocky, session()->get('email'));

        return Redirect::back();
    }

    public function doihocky(Request $req)
    {
        if (null == session()->get('email')) {
            return redirect()->to('/');
        }

        if (!is_numeric($req->namhoc . '') || !is_numeric($req->hocky . '')) {
            exit();
        }

        $this->handler->switchSemester($req->namhoc, $req->hocky, session()->get('email'));

        return Redirect::back();
    }

    public function getgiangvien()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $dsGv = $this->handler->getTeacherList();

        return view('admincp.giangvien.list_giangvien', compact('dsGv'));
    }

    public function themgiangvien()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $dsDv = $this->handler->getDepartments();

        return view('admincp.giangvien.add_giangvien', compact('dsDv'));
    }

    public function postgiangvien(Request $Request)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $this->handler->storeTeacher($Request->only(['hodem', 'ten', 'username', 'phone', 'chucdanh', 'email', 'donvi']));

        return redirect()->route('ad.getgiangvien')->with(['flash_level' => 'success', 'flash_message' => 'Tạo mới thành công!']);
    }

    public function editgiangvien($id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $gv = $this->handler->getTeacherById($id);
        $dsDv = $this->handler->getDepartments();

        return view('admincp.giangvien.edit_giangvien', compact('id', 'gv', 'dsDv'));
    }

    public function posteditgiangvien(Request $Request, $id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $this->handler->updateTeacher($id, $Request->only(['hodem', 'ten', 'username', 'phone', 'chucdanh', 'email', 'donvi']));

        return redirect()->route('ad.getgiangvien')->with(['flash_level' => 'success', 'flash_message' => 'Chỉnh sửa thành công!']);
    }
}
