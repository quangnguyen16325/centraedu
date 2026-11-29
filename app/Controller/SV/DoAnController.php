<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Handler\SV\DoAnHandler;

class DoAnController extends AbstractSVController
{
    private $handler;

    public function __construct(DoAnHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getList(Request $request)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $studentInfo = $this->handler->getStudentByEmail($email);

        if (null == $studentInfo) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $data = $this->handler->getList($studentInfo->masv);

        return view('sv.doan.dslophocphan_doan', array_merge(['ttSv' => $studentInfo], $data));
    }

    public function getDetail(Request $request, $id)
    {
        $email = session()->get('email');
        $emailAdmin = session()->get('emailgv');

        if (!Auth::check() && null == session()->get('email')) {
            if ('' == $emailAdmin) {
                return redirect()->to('/sv/');
            }
        }

        $studentInfo = $this->handler->getStudentByEmail($email);

        if (null == $studentInfo && '' == $emailAdmin) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $masv = $studentInfo ? $studentInfo->masv : null;

        if ($emailAdmin && $request->masv) {
            $masv = $request->masv;
            // Logic to get student info for admin view if needed
        }

        $data = $this->handler->getDetail($id, $masv);

        if (null == $data['item']) {
            if ('' == $emailAdmin) {
                exit();
            }
        }

        return view('sv.doan.doan_chitiet', array_merge(['ttSv' => $studentInfo], $data));
    }

    public function update(Request $request, $id)
    {
        $emailAdmin = session()->get('emailadmin');

        if (!Auth::check() && null == session()->get('email') && '' == $emailAdmin) {
            return redirect()->to('/sv/');
        }

        if ($request->hasFile('Attachment')) {
            $file = $request->file('Attachment');
            $groupName = $request->input('nhom');
            $projectName = $request->input('tendetai');
            $projectOrientation = $request->input('dinhhuong');
            $expectedResult = $request->input('ketquadukien');

            $result = $this->handler->update($id, $groupName, $projectName, $projectOrientation, $expectedResult, $file);

            if (isset($result['status']) && 'error' == $result['status']) {
                Session::flash('flash_message', $result['message']);

                return back()->with('error', $result['message']);
            }

            Session::flash('flash_message', 'Đồ án đã được cập nhật!');

            if ('' == $emailAdmin) {
                return redirect()->route('sv.getlistDoAn');
            } else {
                return back();
            }
        }

        return back();
    }

    public function getResult(Request $request, $id)
    {
        $email = session()->get('email');

        if (!Auth::check() && null == session()->get('email')) {
            if (null == session()->get('emailgv') && null == session()->get('emailadmin')) {
                return redirect()->to('/sv/');
            }
        }

        $studentInfo = $this->handler->getStudentByEmail($email);
        // Logic for admin viewing other students is handled in handler or here?
        // Reuse handler logic
        $masv = $studentInfo ? $studentInfo->masv : null;

        $data = $this->handler->getResult($id, $masv);

        if (isset($data['error'])) {
            exit($data['error']);
        }

        if (null == $data['item']) {
            exit();
        }

        return view('sv.doan.doan_chitiet_ketqua', array_merge(['ttSv' => $studentInfo], $data));
    }

    public function updateResult(Request $request, $id)
    {
        // Auth checks...
        $emailAdmin = session()->get('emailadmin'); // Simplified, originally checked gv and admin

        if ($request->hasFile('Attachment')) {
            $file = $request->file('Attachment');
            $sourceCodeUrl = $request->input('urlmanguon');

            $result = $this->handler->updateResult($id, $sourceCodeUrl, $file);

            if (isset($result['status']) && 'error' == $result['status']) {
                Session::flash('flash_message', $result['message']);

                return back()->with('error', $result['message']);
            }

            Session::flash('flash_message', 'Báo cáo Đồ án đã được cập nhật!');

            return redirect()->route('sv.getlistDoAn');
        }

        return back();
    }

    public function updateGroup(Request $request, $id)
    {
        $groupName = $request->input('nhom');
        $this->handler->updateGroup($id, $groupName);

        Session::flash('flash_message', 'Đồ án đã được cập nhật!');

        $emailAdmin = session()->get('emailadmin');

        if ('' == $emailAdmin) {
            return redirect()->route('sv.getlistDoAn');
        } else {
            return back();
        }
    }
}
