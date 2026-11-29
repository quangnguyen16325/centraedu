<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\GVCNHandler;
use Illuminate\Http\Request;

class GVCNController extends AbstractAdminController
{
    private $handler;

    public function __construct(GVCNHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getAdDiem(Request $req, $id, $emailsv = null)
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailgv') && null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp/');
        }

        $ttSv = $this->handler->findStudent($id, $req->masv, $emailsv);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/gv/');
        }

        $data = $this->handler->getGradeData($ttSv->masv);
        $data['ttSv'] = $ttSv;

        return view('sv.diem.sv_diem', $data);
    }

    public function getAdGVCN()
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailtv') && '' == session()->get('emailphutrach')) {
            return redirect()->to('/admincp/');
        }

        $khoa = '' == session()->get('emailphutrach') ? null : session()->get('emailphutrach');
        $lopsh = $this->handler->getGVCNClassList($khoa);

        return view('admincp.chunhiem.lopchunhiem', compact('lopsh') + ['ttGv' => null]);
    }

    public function getAdDSSVLSH($id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $email = session()->get('email');

        if (null == $email) {
            return redirect()->to('/admincp/');
        }

        $data = $this->handler->getDSSVLSHData($id, $email);

        return view('gvcn.chunhiem.sv_lopsinhhoat', $data);
    }

    public function getAdDSSVLSHTongHop()
    {
        ini_set('max_execution_time', 0);

        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $email = session()->get('email');

        if (null == $email) {
            exit();
        }

        $data = $this->handler->getDSSVLSHTongHopData($email);

        return view('gv.tinchi.sv_tonghop', $data);
    }

    public function getDSSV($id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $email = session()->get('email');

        if (null == $email) {
            exit();
        }

        $data = $this->handler->getDSSVData($id, $email);

        return view('admincp.diem.thongtinsv.ad_dssv', $data);
    }

    public function getChitiet($id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $lop = $this->handler->getChitietData($id);

        return view('admincp.diem.ad_chucnang', compact('lop'));
    }
}
