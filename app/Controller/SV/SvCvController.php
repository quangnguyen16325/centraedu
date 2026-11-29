<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use Illuminate\Http\Request;
use App\Handler\SV\SvCvHandler;

class SvCvController extends AbstractSVController
{
    protected $handler;

    public function __construct(SvCvHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function taoCvView()
    {
        $sinhvien = $this->handler->getStudentWithDetails(session('masv'));

        return view('Sv/Cv/TaoCv')->with(['sinhvien' => $sinhvien]);
    }

    public function taoCvStore(Request $request)
    {
        $data = [];
        $kynang = '';
        $ngoaingu = '';
        $kinhnghiem = '';

        foreach ($request->loaikinang as $key => $value) {
            $kynang = $kynang . $value . ';' . $request->danhgia[$key] . '|';
        }

        foreach ($request->ngonngu as $key => $value) {
            $ngoaingu = $ngoaingu . $value . ';' . $request->trinhdo[$key] . '|';
        }

        foreach ($request->kinhnghiem as $key => $value) {
            $kinhnghiem = $kinhnghiem . $value . ';' . $request->batdau[$key] . ';' . $request->ketthuc[$key] . ';' . $request->mota[$key] . '|';
        }

        $data = [
            'facebook' => $request->facebook,
            'instagram' => $request->instagram,
            'github' => $request->github,
            'linkedin' => $request->linkedin,
            'diachi_cv' => $request->diachi_cv,
            'dienthoai_cv' => $request->dienthoai_cv,
            'kynang' => rtrim($kynang, '|'),
            'ngoaingu' => rtrim($ngoaingu, '|'),
            'kinhnghiem' => rtrim($kinhnghiem, '|'),
            'gioithieu' => $request->gioithieu,
            'email_cv' => $request->email,
            'masv' => session('masv'),
        ];
        $store = $this->handler->insertCV($data);
    }

    public function cvViewer(Request $request, $masv)
    {
        $sinhvien = $this->handler->getStudentWithMajor($masv);
        $cv = $this->handler->getCV($masv);

        $cv->kynang = explode('|', $cv->kynang);
        $cv->kinhnghiem = explode('|', $cv->kinhnghiem);
        $cv->ngoaingu = explode('|', $cv->ngoaingu);

        foreach ($cv->kynang as $key => $item) {
            $kynang = explode(';', $item);
            $itemTemp = (object)[];
            $itemTemp->kynang = $kynang[0];
            $itemTemp->mucdo = $kynang[1];
            $cv->kynang[$key] = $itemTemp;
        }

        foreach ($cv->ngoaingu as $key => $item) {
            $kynang = explode(';', $item);
            $itemTemp = (object)[];
            $itemTemp->ngonngu = $kynang[0];
            $itemTemp->trinhdo = $kynang[1];
            $cv->ngoaingu[$key] = $itemTemp;
        }

        foreach ($cv->kinhnghiem as $key => $item) {
            $kinhnghiem = explode(';', $item);
            $itemTemp = (object)[];
            $itemTemp->kinhnghiem = $kinhnghiem[0];
            $itemTemp->batdau = $kinhnghiem[1];
            $itemTemp->ketthuc = $kinhnghiem[2];
            $itemTemp->chitiet = $kinhnghiem[3];

            $cv->kinhnghiem[$key] = $itemTemp;
        }

        return view('sv.cv.CvTemple')->with([
            'sinhvien' => $sinhvien,
            'cv' => $cv,
        ]);
    }
}
