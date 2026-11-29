<?php

namespace App\Controller\TrungTam;

use App\Controller\Base\AbstractAdminController;
use App\Handler\TrungTam\CenterReservationHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;
use Throwable;

class CenterReservationController extends AbstractAdminController
{
    public function __construct(
        private readonly CenterReservationHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Display reservation list page.
     *
     * @param Request $request
     *
     * @return View
     */
    public function index(Request $request): View
    {
        return view('trungtam.reservation.index', $this->handler->getIndexData($request));
    }

    /**
     * Display reservation create form.
     *
     * @return View
     */
    public function create(): View
    {
        return view('trungtam.reservation.create');
    }

    /**
     * Store new reservation records for selected classes created by the training department.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $adminEmail = (string)(session('emailtrungtam') ?: session('admin_email') ?: session('email') ?: 'Admin');
        $count = $this->handler->createMany($request, $adminEmail);

        return redirect('/admincp/center/bao-luu')->with('flash_message', "Đã tạo đơn bảo lưu thành công cho {$count} lớp học");
    }

    /**
     * Search center students by keyword via AJAX.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function searchStudent(Request $request): JsonResponse
    {
        return response()->json($this->handler->searchStudents((string)$request->input('q', '')));
    }

    /**
     * Get active classes for a student via AJAX.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function getStudentClasses(Request $request): JsonResponse
    {
        $masv = trim((string)$request->input('masv', ''));

        if ('' === $masv) {
            return response()->json([]);
        }

        return response()->json($this->handler->getStudentClasses($masv));
    }

    /**
     * Get available open classes for re-admitting student via AJAX.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function getTargetClasses(int $id): JsonResponse
    {
        return response()->json($this->handler->getTargetClasses($id));
    }

    /**
     * Get the class assigned after a completed reservation.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function getAssignedClass(int $id): JsonResponse
    {
        $assignedClass = $this->handler->getAssignedClass($id);

        return $assignedClass
            ? response()->json($assignedClass)
            : response()->json(['message' => 'Không tìm thấy thông tin lớp đã xếp.'], 404);
    }

    /**
     * Process re-admission and enroll student into new class.
     *
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function reAdmit(Request $request, int $id): RedirectResponse
    {
        $adminEmail = (string)(session('emailtrungtam') ?: session('admin_email') ?: session('email') ?: 'Admin');

        try {
            if (!$this->handler->processReAdmission($id, $request, $adminEmail)) {
                return back()->with('flash_error', 'Không tìm thấy hồ sơ bảo lưu hoặc xử lý tiếp nhận thất bại');
            }
        } catch (ValidationException $e) {
            return back()->with('flash_error', collect($e->errors())->flatten()->first() ?: 'Dữ liệu tiếp nhận không hợp lệ.');
        } catch (Throwable $e) {
            return back()->with('flash_error', $e->getMessage());
        }

        return redirect('/admincp/center/bao-luu?tab=tiep-nhan')->with('flash_message', 'Đã tiếp nhận học lại và xếp lớp thành công!');
    }
}
