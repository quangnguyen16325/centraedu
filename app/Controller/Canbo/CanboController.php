<?php

namespace App\Controller\Canbo;

use App\Controller\Base\AbstractCanboController;
use Illuminate\Http\Request;
use App\Handler\Canbo\CanboHandler;
use App\DTO\Canbo\StaffUpdateDTO;

class CanboController extends AbstractCanboController
{
    private $handler;

    public function __construct(CanboHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function viewcanbo($id)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv');
        }

        $email = session()->get('email');

        $emailadmin = session()->get('emailadmin');

        if ('admin' == $emailadmin) {
            $gv = $this->handler->getGiangvienForAdmin($id);
        } else {
            if (null != $email) {
                $ttGv = $this->handler->getGiangvienByEmail($email);
            } else {
                $user = \Illuminate\Support\Facades\Auth::user()->username;

                $ttGv = $this->handler->getGiangvienByUsername($user);
            }

            if ($ttGv->id != $id) {
                exit('Thao tác không được thực hiện vì bạn không đủ thẩm quyền');
            }

            $gv = $this->handler->getGiangvienDetailed($id);
        }
        $dsDv = $this->handler->getDanhSachDonvi();

        return view('canbo.thongtin.view_canbo', compact('id', 'gv', 'dsDv'));
    }

    public function editcanbo($id)
    {
        if (null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $email = session()->get('email');

        $gv = $this->handler->getGiangvienDetailed($id);

        if ($gv->email != session()->get('email')) {
            exit();
        }

        $dsDv = $this->handler->getDanhSachDonvi();

        return view('canbo.thongtin.edit_canbo', compact('id', 'gv', 'dsDv'));
    }

    public function posteditcanbo(Request $Request, $id)
    {
        if (null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $gv = $this->handler->findGiangvien($id);

        if ($gv->email != session()->get('email')) {
            exit();
        }

        $dto = StaffUpdateDTO::fromRequest($Request);

        $this->handler->updateGiangvien($id, $dto);

        return redirect()->route('canbo.viewcanbo', $id)->with(['flash_level' => 'success', 'flash_message' => 'Chỉnh sửa thành công cán bộ thành công!']);
    }

    public function getLienhe()
    {
        if (null == session()->get('email')) {
            return redirect()->to('/gv');
        }

        $email = session()->get('email');

        $ttGv = $this->handler->getDanhSachLienHe();

        return view('canbo.info.sv_lienhe', compact('ttGv'));
    }
}
