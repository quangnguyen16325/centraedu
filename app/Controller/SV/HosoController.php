<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use Illuminate\Http\Request;
use App\Handler\SV\HosoHandler;

class HosoController extends AbstractSVController
{
    protected $handler;

    public function __construct(HosoHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function suahosoStore(Request $request)
    {
        $email = session()->get('email');
        $values2 = [
            'diachi' => $request->diachitamtru,
            'thoigian' => $request->thoigiantamtru,
            'email' => $email,
        ];
        $result2 = $this->handler->createTamTru($values2);

        $values1 = [
            'dienthoaigiadinh' => $request->dienthoaigiadinh,
            'avatar' => $request->avatar,
            'ma_bhyt' => $request->ma_bhyt,
            'dienthoai' => $request->dienthoai,
            'facebook' => $request->facebook,
            'tamtru_id' => $result2,
        ];

        foreach ($values1 as $key => $value) {
            if (is_null($value)) {
                unset($values1[$key]);
            }
        }
        $result1 = $this->handler->updateStudentProfile($email, $values1);

        if ($result1) {
            return 'Thành công!';
        } else {
            return 'Thất bại!';
        }
    }

    public function imgUpload(Request $request)
    {
        $folderPath = public_path('images/');

        $imageParts = explode(';base64,', $request->image);
        $imageTypeAux = explode('image/', $imageParts[0]);
        $imageType = $imageTypeAux[1];
        $imageBase64 = base64_decode($imageParts[1]);

        $imageName = uniqid() . '.png';

        $imageFullPath = $folderPath . $imageName;

        file_put_contents($imageFullPath, $imageBase64);
        $result = 'images/' . $imageName;

        return $result;
    }

    public function suahosoIndex()
    {
        $email = session()->get('email');
        $sinhvien = $this->handler->getStudentProfileByEmail($email);

        $sinhhvienTamtru = $this->handler->getTamTruById($sinhvien->tamtru_id);

        return view('layouts.suahoso')->with('sinhvien', $sinhvien)->with('sinhvienTamtru', $sinhhvienTamtru);
    }

    public function hosoIndex()
    {
        $email = session()->get('email');
        $sinhvien = $this->handler->getStudentProfileByEmail($email);
        $sinhhvienTamtru = $this->handler->getTamTruById($sinhvien->tamtru_id);

        return view('layouts.xemhoso')->with('sinhvien', $sinhvien)->with('sinhvienTamtru', $sinhhvienTamtru);
    }
}
