<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Handler\SV\SvLyLichHandler;

class SvLyLichController extends AbstractSVController
{
    protected $handler;

    public function __construct(SvLyLichHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getLyLich(Request $request, $masv)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->handler->getStudentBasicByEmail($email);

        if (null == $ttSv) {
            abort(404, 'Không có sinh viên này');
        }

        if ($ttSv->masv != $masv) {
            if ('' == session()->get('emailphutrach') && '' == session()->get('emailctsv')) {
                abort(403, '!');
            }
        }

        $sinhvien = $this->handler->getStudentInfo($masv);
        $sinhvienChitiet = $this->handler->getStudentDetails($masv);
        $sinhhvienTamtru = $this->handler->getStudentTemporaryResidence($masv);

        if (null == $sinhvien) {
            abort(404, 'Không tìm thấy sinh viên!');
        }

        return view('sv.hoso.lylich')->with([
            'sinhvien' => $sinhvien,
            'sinhvien_chitiet' => $sinhvienChitiet,
            'sinhvien_tamtru' => $sinhhvienTamtru,
        ]);
    }

}
