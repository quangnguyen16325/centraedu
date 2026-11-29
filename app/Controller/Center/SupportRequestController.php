<?php

namespace App\Controller\Center;

use App\Controller\Controller;
use App\Handler\Center\HocVien\HocVienKhoaHocHandler;
use App\Handler\Center\SupportRequestHandler;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SupportRequestController extends Controller
{
    public function __construct(
        private readonly SupportRequestHandler $handler,
        private readonly HocVienKhoaHocHandler $khoaHocHandler
    ) {
    }

    /**
     * Display support request list.
     *
     * @param Request $request
     *
     * @return Factory|View|Application
     */
    public function index(Request $request): Factory|View|Application
    {
        $isAdmin = $request->routeIs('ad.center.support.*') || $request->is('admincp/*') || (bool)session('admin_email') || (bool)session('is_center_admin');

        if ($isAdmin) {
            $createdByFilter = null;
        } else {
            $createdByFilter = session('emailtrungtam')
                ?: session('emailgv')
                ?: session('email')
                ?: session('user.email')
                ?: session('masv');

            if (!$createdByFilter) {
                abort(401, 'Unauthorized');
            }
        }

        $data = $this->handler->getIndexData($request, $createdByFilter);

        if (!$isAdmin && session('is_center_sv') && session('masv')) {
            $data = array_merge($data, $this->khoaHocHandler->getSupportFaqData((string) session('masv')));
        }

        return view('trungtam.hotro.index', $data);
    }

    /**
     * Display a support attachment.
     *
     * @param int $id
     * @param int $index
     *
     * @return StreamedResponse
     */
    public function attachment(int $id, int $index): StreamedResponse
    {
        return $this->handler->getAttachmentResponse($id, $index);
    }

    /**
     * Display support request creation form.
     *
     * @param Request $request
     *
     * @return Factory|View|Application
     */
    public function create(Request $request): Factory|View|Application
    {
        $isAdmin = $request->routeIs('ad.center.support.*') || $request->is('admincp/*') || (bool)session('admin_email') || (bool)session('is_center_admin');

        if (!$isAdmin) {
            $userIdentifier = session('emailtrungtam')
                ?: session('emailgv')
                ?: session('email')
                ?: session('user.email')
                ?: session('masv');

            if (!$userIdentifier) {
                abort(401, 'Unauthorized');
            }
        }

        return view('trungtam.hotro.create', $this->handler->getCreateData());
    }

    /**
     * Update support category visibility.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function updateCategories(Request $request): RedirectResponse
    {
        $this->handler->updateCategories($request);

        return redirect()->route('ad.center.support.index')->with('success', 'Đã cập nhật danh mục hỗ trợ.');
    }

    /**
     * Store a new support request.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $isAdmin = $request->routeIs('ad.center.support.*') || $request->is('admincp/*') || (bool)session('admin_email') || (bool)session('is_center_admin');

        if (!$isAdmin) {
            $userIdentifier = session('emailtrungtam')
                ?: session('emailgv')
                ?: session('email')
                ?: session('user.email')
                ?: session('masv');

            if (!$userIdentifier) {
                abort(401, 'Unauthorized');
            }
        }

        $isTeacher = !$isAdmin && ($request->routeIs('center.gv.support.*') || $request->is('gv/center/*'));

        try {
            $redirectRoute = $this->handler->storeSupportRequest($request, $isAdmin, $isTeacher);

            return redirect()
                ->route($redirectRoute)
                ->with('success', 'Yêu cầu hỗ trợ đã được gửi thành công!');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra khi gửi yêu cầu hỗ trợ: ' . $e->getMessage());
        }
    }

    /**
     * Update support request status and response note.
     *
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $resolvedBy = session('admin_name') ?: session('admin_email') ?: session('emailtrungtam') ?: 'admin';

        try {
            $this->handler->updateStatus($id, $request, $resolvedBy);

            return redirect()
                ->back()
                ->with('success', 'Cập nhật trạng thái xử lý yêu cầu hỗ trợ thành công.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Có lỗi xảy ra khi cập nhật trạng thái: ' . $e->getMessage());
        }
    }

    /**
     * Delete a support request.
     *
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function destroy(Request $request, int $id): RedirectResponse
    {
        $isAdmin = $request->routeIs('ad.center.support.*') || $request->is('admincp/*') || (bool)session('admin_email') || (bool)session('is_center_admin');
        $userEmail = session('emailtrungtam')
            ?: session('emailgv')
            ?: session('admin_email')
            ?: session('email')
            ?: session('user.email')
            ?: session('masv');

        if (!$isAdmin && !$userEmail) {
            abort(401, 'Unauthorized');
        }

        try {
            $this->handler->deleteSupportRequest($id, $isAdmin, $userEmail);

            return redirect()
                ->back()
                ->with('success', 'Xóa yêu cầu hỗ trợ thành công.');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Có lỗi xảy ra khi xóa yêu cầu hỗ trợ: ' . $e->getMessage());
        }
    }
}
