<?php

namespace App\Controller\TrungTam;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Center\LopHocPhanHandler;
use App\Handler\TrungTam\CenterAttendanceHandler;
use App\Traits\JsonApiTrait;
use App\Validators\Request\CenterAttendanceValidator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CenterAttendanceController extends AbstractAdminController
{
    use JsonApiTrait;

    public function __construct(
        private readonly CenterAttendanceHandler $handler,
        private readonly LopHocPhanHandler $lhpHandler,
        private readonly CenterAttendanceValidator $validator
    ) {
        parent::__construct();
    }

    /**
     * Show the attendance overview for a class.
     *
     * @param int $lhpId
     *
     * @throws HttpResponseException
     *
     * @return View
     */
    public function index(int $lhpId): View
    {
        $lhp = $this->lhpHandler->getById($lhpId);

        if (!$lhp) {
            $this->throwJsonNotFound('Không tìm thấy lớp học.');
        }

        $attendanceOverview = $this->handler->getAttendanceOverviewData($lhpId);

        return view('trungtam.attendance.index', array_merge($attendanceOverview, compact('lhp')));
    }

    /**
     * Show paginated roll call for a class date.
     *
     * @param int $lhpId
     * @param Request $request
     *
     * @throws HttpResponseException|ValidationException
     *
     * @return View
     */
    public function rollCall(int $lhpId, Request $request): View
    {
        $lhp = $this->lhpHandler->getById($lhpId);

        if (!$lhp) {
            $this->throwJsonNotFound('Không tìm thấy lớp học.');
        }

        $validated = $this->validator->validateRollCallQuery($request);
        $rollCallData = $this->handler->getRollCallData($lhpId, $validated['ngay'] ?? null);

        return view('trungtam.attendance.rollcall', array_merge($rollCallData, compact('lhp')));
    }

    /**
     * Update one student's attendance status.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return JsonResponse
     */
    public function updateStatus(Request $request): JsonResponse
    {
        $validated = $this->validator->validateStatusUpdate($request);
        $classId = (int)$validated['center_lhp_id'];
        $date = $validated['ngay'];

        $updated = $this->handler->updateStatus(
            $classId,
            $validated['masv'],
            $date,
            $validated['trang_thai'],
            $validated['ghi_chu'] ?? null
        );

        if (!$updated) {
            return response()->json([
                'success' => false,
                'message' => 'Học viên không còn thuộc lớp học này.',
            ], 422);
        }

        return response()->json([
            'success' => true,
            'stats' => $this->handler->getStatusCounts($classId, $date),
        ]);
    }

    /**
     * Show the attendance summary matrix.
     *
     * @param int $lhpId
     *
     * @throws HttpResponseException
     *
     * @return View
     */
    public function summary(int $lhpId): View
    {
        $lhp = $this->lhpHandler->getById($lhpId);

        if (!$lhp) {
            $this->throwJsonNotFound('Không tìm thấy lớp học.');
        }

        $data = $this->handler->getAttendanceSummary($lhpId);

        return view('trungtam.attendance.summary', array_merge($data, compact('lhp')));
    }

    /**
     * Show lesson contents for a class.
     *
     * @param int $lhpId
     *
     * @throws HttpResponseException
     *
     * @return View
     */
    public function lessonContent(int $lhpId): View
    {
        $lhp = $this->lhpHandler->getById($lhpId);

        if (!$lhp) {
            $this->throwJsonNotFound('Không tìm thấy lớp học.');
        }

        $contents = $this->handler->getLessonContents($lhpId);
        $syllabus = !empty($lhp->id_hocphan) ? $this->handler->getSyllabusContent((int)$lhp->id_hocphan) : [];

        return view('trungtam.attendance.lesson_content', compact('lhp', 'contents', 'syllabus'));
    }

    /**
     * Store lesson content for a class.
     *
     * @param Request $request
     * @param int $lhpId
     *
     * @return RedirectResponse
     */
    public function storeLessonContent(Request $request, int $lhpId): RedirectResponse
    {
        $this->handler->createLessonContent([
            'center_lhp_id' => $lhpId,
            'hocphan_noidung_id' => $request->input('hocphan_noidung_id') ?: null,
            'noidung' => $request->input('noidung'),
            'ngay_day' => $request->input('ngay_day'),
            'ghi_chu' => $request->input('ghi_chu'),
        ]);

        return back()->with('flash_message', 'Đã thêm nội dung buổi học');
    }

    /**
     * Delete lesson content.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function deleteLessonContent(int $id): JsonResponse
    {
        $this->handler->deleteLessonContent($id);

        return response()->json(['success' => true]);
    }
}
