<?php

namespace App\Controller\GV;

use App\Controller\Base\AbstractGVController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Handler\GV\GioGiangHandler;
use App\DTO\GV\GVAttendanceQueryDTO;

class GioGiangController extends AbstractGVController
{
    private $handler;

    public function __construct(GioGiangHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function gioGiang(Request $request)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $dto = GVAttendanceQueryDTO::fromRequest($request);
        $yearData = $this->handler->getAcademicYearData($dto);
        $namhoc = $yearData['namhoc'];
        $nhHienhanh = (array) $yearData['nhHienhanh'];

        $email = session()->get('email');

        if (null != $email) {
            $result = $this->handler->getTeacherClassData($email, $nhHienhanh);

            if (null === $result) {
                Auth::logout();
                session()->flush();
                session()->regenerate();

                return redirect()->guest(('/gv'));
            }

            $ttGv = $result['ttGv'];
            $dsLophp = $result['dsLophp'];
        }

        return view('gv.giogiang.lophocphan', compact('dsLophp', 'namhoc', 'ttGv', 'nhHienhanh'));
    }

    public function gioGiangAdmin(Request $req)
    {
        ini_set('max_execution_time', 0);

        $dto = GVAttendanceQueryDTO::fromRequest($req);
        $yearData = $this->handler->getAcademicYearData($dto);
        $namhoc = $yearData['namhoc'];
        $nhHienhanh = (array) $yearData['nhHienhanh'];

        $ttGv = $this->handler->getTeacherByEmail('natuan@vku.udn.vn');
        if (null === $ttGv) {
            $ttGv = (object)['hodem' => '', 'ten' => '', 'chucdanh' => '', 'id' => null];
        }

        if ('true' == $req->cache) {
            $output = $this->handler->buildAdminCacheData($nhHienhanh ? ($nhHienhanh instanceof \Illuminate\Database\Eloquent\Model ? $nhHienhanh->toArray() : (array)$nhHienhanh) : []);
            exit($output);
        } else {
            $dsLophp = $this->handler->loadCachedAdminData($nhHienhanh ? ($nhHienhanh instanceof \Illuminate\Database\Eloquent\Model ? $nhHienhanh->toArray() : (array)$nhHienhanh) : []);
            if (empty($dsLophp)) {
                $dsLophp = $this->handler->getAllTeachersClassData($nhHienhanh ? ($nhHienhanh instanceof \Illuminate\Database\Eloquent\Model ? $nhHienhanh->toArray() : (array)$nhHienhanh) : []);
            }
        }

        return view('gv.giogiang.lophocphan_tong', compact('dsLophp', 'namhoc', 'ttGv', 'nhHienhanh'));
    }

    public function gioGiang2(Request $req)
    {
        ini_set('max_execution_time', 0);

        $dto = GVAttendanceQueryDTO::fromRequest($req);
        $yearData = $this->handler->getAcademicYearData($dto);
        $namhoc = $yearData['namhoc'];
        $nhHienhanh = (array) $yearData['nhHienhanh'];

        $dsLophp = $this->handler->getAllTeachersClassData($nhHienhanh ? ($nhHienhanh instanceof \Illuminate\Database\Eloquent\Model ? $nhHienhanh->toArray() : (array)$nhHienhanh) : []);

        if ('' != $req->ajax) {
            return view('admincp.giogiang.lophocphan_ajax', compact('dsLophp', 'namhoc', 'nhHienhanh'));
        } else {
            return view('admincp.giogiang.lophocphan', compact('dsLophp', 'namhoc', 'nhHienhanh'));
        }
    }

    public function getGiangVien(Request $req)
    {
        ini_set('max_execution_time', 0);

        $dto = GVAttendanceQueryDTO::fromRequest($req);
        $yearData = $this->handler->getAcademicYearData($dto);
        $nhHienhanh = (array) $yearData['nhHienhanh'];

        $dsGv = $this->handler->getTeachingTeachers($nhHienhanh ? ($nhHienhanh instanceof \Illuminate\Database\Eloquent\Model ? $nhHienhanh->toArray() : (array)$nhHienhanh) : []);

        return view('admincp.giangvien.list_giangvien_dangday', compact('dsGv'));
    }
}
