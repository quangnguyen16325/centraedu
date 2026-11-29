<?php

namespace App\Controller\Center\MonHoc;

use App\Controller\Controller;
use App\Handler\Center\MonHoc\MonHocHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MonHocController extends Controller
{
    public function __construct(
        private readonly MonHocHandler $handler
    ) {
    }

    /**
     * Get index page data for MonHoc.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function index(Request $request): View|RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $data = $this->handler->getIndexData($request);

        return view('trungtam.monhoc.index', $data);
    }

    /**
     * Store a new MonHoc.
     *
     * @param Request $request
     *
     * @return RedirectResponse|JsonResponse
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        if (!session('emailtrungtam')) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.'], 401);
            }

            return redirect('/admincp');
        }

        $request->validate([
            'ma_monhoc' => 'required|unique:table_center_monhoc,ma_monhoc',
        ], [
            'ma_monhoc.required' => 'Mã môn học không được để trống.',
            'ma_monhoc.unique' => 'Mã môn học này đã tồn tại.',
        ]);

        $result = $this->handler->store($request);

        if (!$result['success']) {
            if ($request->expectsJson()) {
                return response()->json($result, 422);
            }
            $redirect = redirect('/admincp/center/mon-hoc')
                ->with('flash_error', $result['message'])
                ->withInput();

            if (!empty($result['errors'])) {
                $redirect->withErrors($result['errors']);
            }

            return $redirect;
        }

        if ($request->expectsJson()) {
            session()->flash('flash_message', $result['message']);

            return response()->json(['success' => true, 'redirect' => '/admincp/center/mon-hoc']);
        }

        return redirect('/admincp/center/mon-hoc')
            ->with('flash_message', $result['message']);
    }

    /**
     * Update an existing MonHoc.
     *
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse|JsonResponse
     */
    public function update(Request $request, int $id): RedirectResponse|JsonResponse
    {
        if (!session('emailtrungtam')) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.'], 401);
            }

            return redirect('/admincp');
        }

        $request->validate([
            'ma_monhoc' => 'required|unique:table_center_monhoc,ma_monhoc,' . $id,
        ], [
            'ma_monhoc.required' => 'Mã môn học không được để trống.',
            'ma_monhoc.unique' => 'Mã môn học này đã tồn tại.',
        ]);

        $result = $this->handler->update($request, $id);

        if (!$result['success']) {
            if ($request->expectsJson()) {
                return response()->json($result, 422);
            }
            $redirect = redirect('/admincp/center/mon-hoc')
                ->with('flash_error', $result['message'])
                ->withInput();

            if (!empty($result['errors'])) {
                $redirect->withErrors($result['errors']);
            }

            return $redirect;
        }

        if ($request->expectsJson()) {
            session()->flash('flash_message', $result['message']);

            return response()->json(['success' => true, 'redirect' => '/admincp/center/mon-hoc']);
        }

        return redirect('/admincp/center/mon-hoc')
            ->with('flash_message', $result['message']);
    }

    /**
     * Destroy a MonHoc.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function destroy(int $id): RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $result = $this->handler->destroy($id);

        if (!$result['success']) {
            return redirect('/admincp/center/mon-hoc')
                ->with('flash_message', $result['message'])
                ->with('flash_level', $result['level'] ?? 'danger');
        }

        return redirect('/admincp/center/mon-hoc')
            ->with('flash_message', $result['message']);
    }

    /**
     * Toggle status of a MonHoc.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function toggleStatus(int $id): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized']);
        }

        $result = $this->handler->toggleStatus($id);

        return response()->json($result);
    }

    /**
     * Check if a MonHoc code already exists.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function checkMa(Request $request): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $result = $this->handler->checkMa($request);

        return response()->json($result);
    }
}
