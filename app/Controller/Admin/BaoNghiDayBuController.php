<?php

namespace App\Controller\Admin;

use Illuminate\Support\Facades\Session;
use App\Controller\Base\AbstractAdminController;
use Illuminate\Http\Request;
use App\Handler\Admin\BaoNghiDayBuHandler;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

class BaoNghiDayBuController extends AbstractAdminController
{
    private $handler;

    public function __construct(BaoNghiDayBuHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getDSBN(): View|RedirectResponse|Response
    {
        if (null == session()->get('emailthanhtra') && null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $data = $this->handler->getAbsenceListPageData();

        if (null === $data) {
            exit();
        }

        return view('admincp.baonghidaybu.ds_lophocphan', $data);
    }

    public function getTimLichTrong(Request $req): View|Response|RedirectResponse|null
    {
        if ('' == $req->masv || null == $req->masv) {
            return redirect()->to('/admincp/tim-ngay-trong');
        }

        $email = session()->get('email');

        if (null == $email) {
            return null;
        }

        $tuan = $req->query('tuan') ? (int)$req->query('tuan') : null;
        $data = $this->handler->getTimLichTrongPageData($req->masv, $tuan);

        if (null === $data) {
            return response('', 204);
        }

        return view('admincp.thoikhoabieu.timtkb', $data);
    }

    public function getTimNgayTrong(Request $req): View|RedirectResponse
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        if (null == session()->get('emailthanhtra') && '' == session()->get('emailphutrach')) {
            return redirect()->to('/admincp/');
        }

        if (null == session()->get('email')) {
            return redirect()->to('/admincp/');
        }

        $data = $this->handler->getTimNgayTrongPageData($req);

        return view('admincp.baonghidaybu.timngaytrong', $data);
    }

    public function getBaoNghi(Request $req): View|RedirectResponse
    {
        if (null == session()->get('emailthanhtra') && null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $queryDate = $req->query('today') ? date('Y-m-d', strtotime($req->query('today'))) : null;
        $data = $this->handler->getBaoNghiPageData($queryDate);

        return view('admincp.baonghidaybu.ds_lophocphan_theongay', $data);
    }

    public function setBaoNghi(Request $request, $id): RedirectResponse
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        if (null == session()->get('emailthanhtra')) {
            return redirect()->to('/admincp/');
        }

        $ngaynghi = $request->ngaynghi;
        $lydo = $request->lydo;
        $email = $request->email;
        $tenhocphan = $request->tenhocphan;

        if ($this->handler->hasExistingAbsenceReport($id, $ngaynghi)) {
            Session::flash(
                'flash_message',
                '<span style=color:red>Thầy cô đã thông báo nghỉ Lớp học phần ' . $tenhocphan
                    . ' vào ngày ' . $ngaynghi . ' rồi. Vui lòng chọn ngày khác</span>'
            );

            return redirect()->to('admincp/bao-nghi?today=' . $request->today);
        }

        $this->handler->createAbsenceReport($id, $ngaynghi, $lydo);

        if (null != $email) {
            $notifData = $this->handler->getClassInfoForNotification($id);

            if ($this->handler->sendAbsenceNotificationEmail($notifData, $tenhocphan, $ngaynghi, $lydo)) {
                Session::flash(
                    'flash_message',
                    'Đã ghi nhận báo nghỉ của thầy cô và thông báo email cho Lớp học phần ' . $tenhocphan
                );
            } else {
                Session::flash(
                    'flash_message',
                    'Đã ghi nhận báo nghỉ của thầy cô Lớp học phần ' . $tenhocphan . ' (Lỗi gửi email)'
                );
            }
        } else {
            Session::flash('flash_message', 'Đã ghi nhận báo nghỉ của thầy cô Lớp học phần ' . $tenhocphan);
        }

        $today = $request->today ? $request->today : '';

        return redirect()->to('/admincp/bao-nghi?today=' . $today);
    }

    public function daybu($id): View|RedirectResponse
    {
        if (null == session()->get('emailthanhtra') && '' == session()->get('emailphutrach')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getDayBuPageData($id);

        return view('gv.baonghidaybu.daybu', $data);
    }

    public function getThongKe(): View|RedirectResponse
    {
        if (null == session()->get('emailthanhtra') && '' == session()->get('emailphutrach')) {
            return redirect()->to('/admincp');
        }

        $khoa = '' == session()->get('emailphutrach') ? null : session()->get('emailphutrach');
        $data = $this->handler->getThongKePageData($khoa);

        return view('admincp.baonghidaybu.thongke', $data);
    }

    public function getBaoDayBuFull(): View|RedirectResponse
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        if (!Auth::check() && null == session()->get('email') && null == session()->get('emailadmin')) {
            return redirect()->to('/gv/');
        }

        $data = $this->handler->getBaoDayBuFullPageData();

        return view('admincp.baonghidaybu.daybufull', $data);
    }

    public function themminhchung(Request $request, $id): RedirectResponse
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/admincp/');
        }

        if ($request->hasFile('Attachment')) {
            $this->handler->handleEvidenceUpload($request->file('Attachment'), $id, $request->type, $request->ghinhan);
        } else {
            $this->handler->createMinhChung($id, $request->type, $request->ghinhan, '');
        }

        return redirect()->back();
    }

    public function getTheoDoiDon(Request $request): View|RedirectResponse
    {
        if (!Auth::check() && null == session()->get('emailthanhtra')) {
            return redirect()->to('/admincp/');
        }

        $queryDate = $request->query('today');
        $data = $this->handler->getTheoDoiDonPageData($queryDate);

        return view('thanhtra.xulydon', $data);
    }

    public function ghinhandon($id): RedirectResponse
    {
        $this->handler->acknowledgeReport($id);

        return back()->with('Success', 'Đã cập nhật thời gian nhận đơn');
    }
}
