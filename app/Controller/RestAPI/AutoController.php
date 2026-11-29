<?php

namespace App\Controller\RestAPI;

use App\Controller\Controller;
use Illuminate\Http\Request;
use App\Handler\RestAPI\AutoHandler;

class AutoController extends Controller
{
    private $handler;

    public function __construct(AutoHandler $handler)
    {
        $this->handler = $handler;
    }

    public function thoikhoabieu(Request $req)
    {
        $email = $req->email;

        if (null != $email) {
            $level = 2;
            $ttSv = $this->handler->getStudentByEmail($email);

            if (null == $ttSv) {
                exit();
            }
            $masv = $ttSv->masv;

            $namhoc = $this->handler->getCurrentNamhoc();

            $lophocphan = $this->handler->getLophocphanTkb($masv, $namhoc->id, $namhoc->hocky);

            //KIÊM TRA KHÓA 17, 18
            return view('admincp.rest.tkb', ['lophocphan' => $lophocphan, 'ttSv' => $ttSv]);
        }
    }

    public function getgiangvien()
    {
        $dsGv = $this->handler->getGiangVienList();

        return view('admincp.rest.list_giangvien', ['dsGv' => $dsGv]);
    }

    public function baimoinhat(Request $req)
    {
        $time = $req->time ? $req->time : 0;

        $resultsNoibat = $this->handler->getBaiMoiNhatNoibat($time);

        return view('admincp.rest.baimoinhat', ['results_noibat' => $resultsNoibat]);
    }

    public function thongbaonghi(Request $req)
    {
        $time = $req->time ? $req->time : 0;

        $namhoc = $this->handler->getCurrentNamhoc();

        $resultsNoibat = $this->handler->getThongBaoNghi($time, $namhoc->id, $namhoc->hocky);

        return view('admincp.rest.thongbaonghi', ['results_noibat' => $resultsNoibat]);
    }

    public function thongbaobu(Request $req)
    {
        $time = $req->time ? $req->time : 0;

        $namhoc = $this->handler->getCurrentNamhoc();

        $resultsNoibat = $this->handler->getThongBaoBu($namhoc->id, $namhoc->hocky);

        return view('admincp.rest.thongbaobu', ['results_noibat' => $resultsNoibat]);
    }

    public function category($cSlug)
    {
        $limit = 0;
        $offset2 = 100;
        $offset1 = 8;

        $resultsNoibat = $this->handler->getCategoryStatsNoibat($limit, $offset1);

        $results = $this->handler->getCategoryBySlug($cSlug, $limit, $offset2);

        if (null != $results) {
            return view('home.category')->with([
                'results_noibat' => $resultsNoibat,
                'results' => $results,
            ]);
        }
    }

    public function detail($cSlug, $Slug, $id)
    {
        $dt = \Carbon\Carbon::now('Asia/Ho_Chi_Minh');

        //header("Location: sv");
        //die();
        $limit = 0;
        $offset = 8;

        $resultsNoibat = $this->handler->getCategoryStatsNoibat($limit, $offset);

        $cms = $this->handler->getCmsById($id);

        if (null != $cms) {
            return view('home.detail')->with([
                'results_noibat' => $resultsNoibat,
                'cms' => $cms,
                'dt' => $dt,
            ]);
        }
    }

    public function compactDetail($cSlug, $Slug, $id)
    {
        $dt = \Carbon\Carbon::now('Asia/Ho_Chi_Minh');

        //header("Location: sv");
        //die();
        $limit = 0;
        $offset = 8;

        $resultsNoibat = $this->handler->getCategoryStatsNoibat($limit, $offset);

        $cms = $this->handler->getCmsById($id);

        if (null != $cms) {
            return view('home.compactdetail')->with([
                'results_noibat' => $resultsNoibat,
                'cms' => $cms,
                'dt' => $dt,
            ]);
        }
    }
}
