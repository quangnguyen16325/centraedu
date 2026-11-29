<?php

namespace App\Controller\DBCL;

use App\Controller\Base\AbstractDBCLController;
use Illuminate\Http\Request;
use App\Handler\DBCL\MinhChungHandler;
use App\DTO\DBCL\MinhChungDTO;
use App\DTO\DBCL\GradingWeightDTO;

class MinhChungController extends AbstractDBCLController
{
    protected $handler;

    public function __construct(MinhChungHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function minhchung()
    {
        if (null == session()->get('emaildbcl')) {
            return redirect()->to('/dbcl');
        }

        $email = session()->get('email');

        return view('dbcl.minhchung');
    }

    public function save_noi_ban_hanh(Request $request)
    {
        if (null == session()->get('emaildbcl')) {
            return redirect()->to('/dbcl');
        }

        $dto = MinhChungDTO::fromRequest($request);
        $noiBanHanh = strip_tags($dto->NoiBanHanh);
        $noiBanHanh = str_replace(' ', '', $noiBanHanh);

        $this->handler->saveNoiBanHanh($dto->MinhChungID, $noiBanHanh);
    }

    public function capnhatminhchung($id)
    {
        if (null == session()->get('emaildbcl')) {
            return redirect()->to('/emaildbcl');
        }

        $email = session()->get('emaildbcl');

        $ttGv = $this->handler->getGiangVienByEmail($email);
        $lophp = $this->handler->getLopHocPhan($id);
        $tsLhp = $this->handler->getTrongSoList($id);

        return view('admincp.lophocphan.set_trongso', compact('ttGv', 'tsLhp', 'lophp'));
    }

    public function postTrongso(Request $request, $id)
    {
        if (null == session()->get('emailkhoa')) {
            return redirect()->to('/khoa');
        }

        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        if ('admin' == $emailadmin) {
            $ttGv = $this->handler->getGiangVienByEmail($email);
            $lophp = $this->handler->getLopHocPhan($id);
            $dto = GradingWeightDTO::fromRequest($request);

            if ($dto->isValid()) {
                $this->handler->updateTrongSoLhp($id, $dto);
            } else {
                return redirect()->route('gv.getTrongso', $id)->with(['flash_level' => 'unsuccess', 'flash_message' => 'Thay đổi không thành công!']);
            }

            $tsLhp = $this->handler->getTrongSoList($id);

            return view('admincp.lophocphan.set_trongso', compact('ttGv', 'tsLhp', 'lophp'));
        } else {
            return redirect()->to('/admincp/');
        }
    }
}
