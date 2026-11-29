<?php

namespace App\Controller;

use App\Controller\Base\AbstractAdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Handler\Admin\HocphanHandler;
use App\DTO\Admin\Course\CourseQueryDTO;
use App\DTO\Admin\Course\CourseUpdateDTO;
use App\DTO\Admin\Course\CourseContentDTO;
use App\DTO\Admin\ClassManagement\AcademicContextDTO;

class HocphanController extends AbstractAdminController
{
    private $handler;

    public function __construct(HocphanHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
        include resource_path('views/home/common/path_config.php.inc');
        include_once resource_path('views/home/common/function.php');
        //  $this->middleware('auth');
    }

    public function getDSHocPhan(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getHocPhanListPageData(CourseQueryDTO::fromRequest($req));

        return view('admincp.hocphan.ad_dshocphan', $data);
    }

    public function getThemHocPhan()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        return view('admincp.hocphan.addhocphan');
    }

    public function postThemHocPhan(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $this->handler->storeHocPhan(CourseUpdateDTO::fromRequest($req));

        return redirect()->back();
    }

    public function suama($id, $mahp)
    {
        $this->handler->updateMaHocPhan($id, $mahp);
    }

    public function checkUniqueMaHocPhan($mahp)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        return $this->handler->checkUniqueMaHocPhan($mahp);
    }

    public function getThongKe(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getStatisticsPageData(AcademicContextDTO::fromRequest($req));

        return view('admincp.hocphan.ad_dshocphan-diem', $data);
    }

    public function getDSHocPhanNoiDung($id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getHocPhanContentPageData($id);

        return view('admincp.hocphan.noidung.view', $data);
    }

    public function postDSHocPhanNoiDung(Request $req, $id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $this->handler->saveHocPhanContent(CourseContentDTO::fromRequest($req, (int)$id));

        return redirect()->back()->with('success', 'Cập nhật lịch trình giảng dạy thành công!');
    }

    public function getKhaoSatLHP(Request $req)
    {
        $data = $this->handler->getSurveyResultPageData(AcademicContextDTO::fromRequest($req));

        return view('home.khaosat.ketqua_hocphan', $data);
    }

    public function getKhaoSatLHPChiTiet(Request $req)
    {
        $data = $this->handler->getSurveyResultDetailPageData(AcademicContextDTO::fromRequest($req));

        return view('home.khaosat.ketqua_hocphan_chitiet', $data);
    }

    public function getThongKeLopHocPhan(Request $req)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getClassStatisticsPageData(CourseQueryDTO::fromRequest($req));

        return view('admincp.hocphan.ad_dshocphan-lophocphan', $data);
    }

    /**
     * Reorder lesson content via AJAX drag-drop.
     */
    public function reorderLessonContent(Request $req, $id)
    {
        if (null == session()->get('emailadmin')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $order = $req->input('order', []);
        $this->handler->updateLessonOrder((int) $id, $order);

        return response()->json(['success' => true]);
    }

    /**
     * Delete a single lesson attachment via AJAX.
     */
    public function deleteLessonAttachment(Request $req, $id)
    {
        if (null == session()->get('emailadmin')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $result = $this->handler->deleteLessonAttachment((int) $id);

        return response()->json(['success' => $result]);
    }
}
