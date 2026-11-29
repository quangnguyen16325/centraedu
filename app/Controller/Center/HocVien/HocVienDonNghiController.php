<?php

namespace App\Controller\Center\HocVien;

use App\Controller\Controller;
use App\Handler\Center\HocVien\HocVienDonNghiHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HocVienDonNghiController extends Controller
{
    public function __construct(
        private readonly HocVienDonNghiHandler $handler
    ) {
    }

    /**
     * Display student leave requests.
     *
     * @return RedirectResponse|View
     */
    public function index(Request $request): RedirectResponse|View
    {
        if (!session('is_center_sv')) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/admincp');
        }

        $masv = (string)session('masv');
        $hvBase = config('app.is_center') ? '/hoc-vien' : '/sv/center';
        $filters = $request->only(['center_lhp_id', 'trang_thai', 'tu_ngay', 'den_ngay', 'search']);
        $data = $this->handler->getLeaveData($masv, $hvBase, $filters);

        return view('trungtam.hocvien.don_nghi', $data);
    }

    /**
     * Submit new student leave request.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        if (!session('is_center_sv')) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/admincp');
        }

        $masv = (string)session('masv');
        $result = $this->handler->submitLeaveRequest($masv, $request);

        if (!$result['ok']) {
            if (isset($result['errors'])) {
                return back()->withErrors($result['errors'])->withInput();
            }
            return back()->with('flash_error', $result['message'])->withInput();
        }

        return back()->with('flash_message', $result['message']);
    }

    /**
     * Get class sessions for AJAX request.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function getSessions(Request $request): JsonResponse
    {
        if (!session('is_center_sv')) {
            return response()->json(['ok' => false, 'message' => 'Unauthorized'], 401);
        }

        $classId = (int)$request->query('center_lhp_id');
        $masv = (string)session('masv');
        $result = $this->handler->getClassSessionsForLeave($classId, $masv);

        return response()->json([
            'ok' => true,
            'sessions' => $result['sessions'],
            'quota_info' => $result['quota_info'],
        ]);
    }

    /**
     * Cancel pending student leave request.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function cancel(int $id): RedirectResponse
    {
        if (!session('is_center_sv')) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/admincp');
        }

        $masv = (string)session('masv');
        $result = $this->handler->cancelLeaveRequest($id, $masv);

        if (!$result['ok']) {
            return back()->with('flash_error', $result['message']);
        }

        return back()->with('flash_message', $result['message']);
    }
}
