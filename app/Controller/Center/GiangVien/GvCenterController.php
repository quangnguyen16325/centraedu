<?php

namespace App\Controller\Center\GiangVien;

use App\Constants\CenterTeacherLeaveConstants;
use App\Constants\CenterTeacherDashboardConstants;
use App\Constants\CenterTeacherProgramConstants;
use App\Constants\CenterNotificationConstants;
use App\Constants\CommonConstants;
use App\Controller\Controller;
use App\Handler\Center\CenterOnlineSessionLifecycleHandler;
use App\Handler\Center\GiangVien\GvCenterHandler;
use App\Handler\Center\GiangVien\GvCenterExamHandler;
use App\Handler\Center\GiangVien\TeacherAssessmentReportHandler;
use App\Validators\Request\CenterAttendanceValidator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class GvCenterController extends Controller
{
    public function __construct(
        private readonly GvCenterHandler $gvCenterHandler,
        private readonly CenterOnlineSessionLifecycleHandler $sessionLifecycleHandler,
        private readonly GvCenterExamHandler $gvCenterExamHandler,
        private readonly TeacherAssessmentReportHandler $assessmentReportHandler,
        private readonly CenterAttendanceValidator $attendanceValidator
    ) {
    }

    /**
     * @return View|RedirectResponse
     */
    public function dashboard(): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        return view(
            CenterTeacherDashboardConstants::VIEW_DASHBOARD,
            $this->gvCenterHandler->getDashboardViewData($ctx['class_ids'], $ctx['gv'] ?? null)
        );
    }

    /**
     * Display online classes assigned to the teacher.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function lopHoc(Request $request): View|RedirectResponse
    {
        return $this->gvCenterHandler->renderOnlineClassIndex($request);
    }

    /**
     * Display an assigned online class detail.
     *
     * @param int $id
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function lopHocDetail(int $id, Request $request): View|RedirectResponse
    {
        return $this->gvCenterHandler->renderOnlineClassDetail($id, $request);
    }

    /**
     * Display the online class schedule page for teacher.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function lopHocOnline(Request $request): View|RedirectResponse
    {
        return $this->gvCenterHandler->renderOnlineClassScheduleIndex($request);
    }

    /**
     * Join an online class session with selected presentation material.
     *
     * @param Request $request
     * @param int $sessionId
     *
     * @return RedirectResponse
     */
    public function vaoLopOnline(Request $request, int $sessionId): RedirectResponse
    {
        return $this->gvCenterHandler->handleJoinOnlineClassWithMaterial($sessionId, $request);
    }

    /**
     * Set selected presentation material for an online session via AJAX.
     *
     * @param Request $request
     * @param int $sessionId
     *
     * @return JsonResponse
     */
    public function selectSessionMaterial(Request $request, int $sessionId): JsonResponse
    {
        return $this->gvCenterHandler->handleSelectSessionMaterial($sessionId, $request);
    }

    /**
     * @return View|RedirectResponse
     */
    public function xepHang(): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        return view(
            'trungtam.giangvien.xep_hang',
            $this->gvCenterHandler->getRankingViewData($ctx['gv'], request('lhp_id'), request('period', 'all'))
        );
    }

    /**
     * Display the overall timetable of assigned classes.
     *
     * @return View|RedirectResponse
     */
    public function thoiKhoaBieu(): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        return view(
            'trungtam.giangvien.thoi_khoa_bieu',
            $this->gvCenterHandler->getTimetableViewData($ctx['gv'])
        );
    }

    /**
     * Display the weekly teaching timetable.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function weeklyTimetable(Request $request): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        return view('trungtam.giangvien.tkb_tuan', $this->gvCenterHandler->getWeeklyTimetableData(
            $ctx['gv'],
            $request->query->all()
        ));
    }

    /**
     * Display the monthly teaching timetable.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function monthlyTimetable(Request $request): View|RedirectResponse
    {
        return $this->gvCenterHandler->renderMonthlyTimetable($request);
    }

    /**
     * @return View|RedirectResponse
     */
    public function thongKeGio(Request $request): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        return view(
            'trungtam.giangvien.thong_ke_gio',
            $this->gvCenterHandler->getTeachingHoursViewData($ctx, $request->query->all())
        );
    }

    /**
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function chuongTrinh(Request $request): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect(CommonConstants::ADMIN_PATH);
        }

        return view(
            CenterTeacherProgramConstants::VIEW_INDEX,
            $this->gvCenterHandler->getProgramViewData($ctx['gv'], $request)
        );
    }

    /**
     * Display an assigned program's teaching plan.
     *
     * @param int $id
     *
     * @return View|RedirectResponse
     */
    public function chuongTrinhDetail(int $id): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect(CommonConstants::ADMIN_PATH);
        }

        return view(
            'trungtam.giangvien.chuong_trinh_detail',
            $this->gvCenterHandler->getTeachingProgramDetailData($ctx['gv'], $id)
        );
    }

    /**
     * Display the learning interface for an assigned program.
     *
     * @param int $id
     *
     * @return View|RedirectResponse
     */
    public function chuongTrinhLearn(int $id): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect(CommonConstants::ADMIN_PATH);
        }

        return view(
            'trungtam.giangvien.chuong_trinh_learn',
            $this->gvCenterHandler->getTeachingProgramDetailData($ctx['gv'], $id)
        );
    }

    /**
     * Stream a PDF used in the teacher's assigned program.
     *
     * @param int $id
     *
     * @return StreamedResponse
     */
    public function chuongTrinhDocumentPreview(int $id): StreamedResponse
    {
        return $this->gvCenterHandler->previewTeachingProgramDocument($id);
    }

    /**
     * Preview an Office document used in an assigned program.
     *
     * @param int $id
     *
     * @return Response|StreamedResponse
     */
    public function chuongTrinhOfficeDocumentPreview(int $id): Response|StreamedResponse
    {
        return $this->gvCenterHandler->previewTeachingProgramOfficeDocument($id);
    }

    /**
     * Display teaching history.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse|StreamedResponse|BinaryFileResponse
     */
    public function lichSu(Request $request): View|RedirectResponse|StreamedResponse|BinaryFileResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        if ('csv' === $request->query('export') || 'excel' === $request->query('export')) {
            return $this->gvCenterHandler->exportHistoryExcel($ctx['gv'], $request);
        }

        return view(
            'trungtam.giangvien.lich_su',
            $this->gvCenterHandler->getHistoryViewData($ctx['gv'], $request->query->all())
        );
    }

    /**
     * Display teaching history for a class.
     *
     * @param int $lopId
     *
     * @return RedirectResponse
     */
    public function lichSuDetail(int $lopId): RedirectResponse
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        return redirect()->route('center.gv.history', array_merge(request()->query->all(), ['lhp_id' => $lopId]));
    }

    /**
     * Export teaching history.
     *
     * @param Request $request
     *
     * @return mixed
     */
    public function exportHistoryExcel(Request $request): mixed
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        return $this->gvCenterHandler->exportHistoryExcel($ctx['gv'], $request);
    }

    /**
     * Get a student evaluation.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function getStudentEvaluation(Request $request): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return response()->json($this->gvCenterHandler->getStudentEvaluation($ctx['gv'], $request));
    }

    /**
     * Save a student evaluation.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function saveStudentEvaluation(Request $request): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return response()->json($this->gvCenterHandler->saveStudentEvaluation($ctx['gv'], $request));
    }

    /**
     * Stream a class recording.
     *
     * @param int $sessionId
     *
     * @return mixed
     */
    public function streamRecording(int $sessionId): mixed
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        return $this->gvCenterHandler->streamRecording($ctx['gv'], $sessionId);
    }

    /**
     * @return View|RedirectResponse
     */
    public function diemDanh(): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        return view(
            'trungtam.giangvien.diem_danh',
            $this->gvCenterHandler->getAttendanceViewData($ctx['gv'])
        );
    }

    /**
     * Reject teacher zoom link updates.
     *
     * @param Request $req
     *
     * @return JsonResponse
     */
    public function diemDanhData(Request $req): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated = $this->attendanceValidator->validateListQuery($req);
        $lhpId = (int)$validated['lhp_id'];
        $rawNgay = (string)($validated['ngay'] ?? date('Y-m-d'));
        $sessionId = !empty($validated['session_id']) ? (int)$validated['session_id'] : null;

        if (str_contains($rawNgay, '|')) {
            [$ngay, $parsedId] = explode('|', $rawNgay, 2);

            if (!$sessionId && is_numeric($parsedId)) {
                $sessionId = (int)$parsedId;
            }
        } else {
            $ngay = $rawNgay;
        }

        $this->gvCenterHandler->authorizeAttendanceAccess($ctx['gv'], $lhpId);

        return response()->json($this->gvCenterHandler->getAttendanceData($lhpId, $ngay, $sessionId));
    }

    /**
     * Download attendance list.
     *
     * @param Request $req
     *
     * @return BinaryFileResponse|RedirectResponse
     */
    public function downloadDiemDanh(Request $req): BinaryFileResponse|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        $lhpId = (int)$req->input('lhp_id');
        $rawNgay = (string)$req->input('ngay', date('Y-m-d'));
        $sessionId = $req->filled('session_id') ? (int)$req->input('session_id') : null;

        if (str_contains($rawNgay, '|')) {
            [$ngay, $parsedId] = explode('|', $rawNgay, 2);

            if (!$sessionId && is_numeric($parsedId)) {
                $sessionId = (int)$parsedId;
            }
        } else {
            $ngay = $rawNgay;
        }

        return $this->gvCenterHandler->downloadAttendance(
            $lhpId,
            $ngay,
            $ctx['is_admin'],
            $ctx['class_ids'],
            $sessionId
        );
    }

    /**
     * @param Request $req
     *
     * @return JsonResponse
     */
    public function saveDiemDanh(Request $req): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $data = $this->attendanceValidator->validateStatusUpdate($req);
        $this->gvCenterHandler->authorizeAttendanceAccess($ctx['gv'], (int)$data['center_lhp_id']);

        $res = $this->gvCenterHandler->saveAttendance($data);

        if (!($res['success'] ?? false)) {
            return response()->json([
                'error' => $res['message'] ?? 'Không thể cập nhật điểm danh cho học viên này.',
            ], 422);
        }

        return response()->json(['ok' => true]);
    }

    /**
     * @param Request $req
     *
     * @return JsonResponse
     */
    public function saveDiemDanhNote(Request $req): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $data = $this->attendanceValidator->validateNoteUpdate($req);
        $this->gvCenterHandler->authorizeAttendanceAccess($ctx['gv'], (int)$data['center_lhp_id']);

        $res = $this->gvCenterHandler->saveAttendanceNote($data);

        if (!($res['success'] ?? false)) {
            return response()->json([
                'error' => $res['message'] ?? 'Vui lòng chọn trạng thái điểm danh trước khi thêm ghi chú.',
            ], 422);
        }

        return response()->json(['ok' => true]);
    }

    /**
     * @param Request $req
     *
     * @return JsonResponse
     */
    public function saveNoiDung(Request $req): JsonResponse
    {
        if (!$this->guard()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $payload = $req->json()->all();
        $res = $this->gvCenterHandler->saveTeachingContent($payload);

        if (!($res['success'] ?? false)) {
            return response()->json([
                'error' => $res['message'] ?? 'Không thể lưu nội dung giảng dạy.',
            ], 422);
        }

        return response()->json(['ok' => true, 'warning' => $res['warning'] ?? null]);
    }

    /**
     * @param Request $req
     *
     * @return JsonResponse
     */
    public function saveZoomLink(Request $req): JsonResponse
    {
        if (!$this->guard()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return response()->json([
            'ok' => false,
            'error' => 'Giáo viên không được tự tạo hoặc cập nhật link Zoom.',
        ], 403);
    }

    /**
     * @param mixed $lhpId
     *
     * @return JsonResponse
     */
    public function sessionDates($lhpId): JsonResponse
    {
        return response()->json($this->gvCenterHandler->getSessionDates((int)$lhpId));
    }

    /**
     * Load teacher classes/sessions and monthly leave quota in range.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function leaveRangeSessions(Request $request): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $result = $this->gvCenterHandler->handleLeaveRangeSessionsRequest($request, $ctx);

        if (!$result['ok']) {
            return response()->json([
                'error' => $result['error'],
            ], (int)($result['status'] ?? 422));
        }

        return response()->json($result['data']);
    }

    /**
     * Finish a teaching session and close its meeting link.
     *
     * @param int $sessionId
     *
     * @return RedirectResponse
     */
    public function finishSession(int $sessionId): RedirectResponse
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $result = $this->sessionLifecycleHandler->finishForTeacher(session('emailgv'), $sessionId);

        return back()->with($result['flash_key'], $result['message']);
    }

    /**
     * Show class exam list.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function kiemTra(Request $request): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        return view(
            'trungtam.giangvien.kiem_tra',
            $this->gvCenterExamHandler->getExamListViewData(
                $ctx['is_admin'],
                $ctx['class_ids'],
                (string)$request->query('class_search', '')
            )
        );
    }

    /**
     * Show exams belonging to a class.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return View|RedirectResponse
     */
    public function kiemTraClass(Request $request, int $classId): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        return view(
            'trungtam.giangvien.kiem_tra_class',
            $this->gvCenterExamHandler->getClassExamViewData(
                $classId,
                $ctx['is_admin'],
                $ctx['class_ids'],
                (string)$request->query('exam_search', '')
            )
        );
    }

    /**
     * Show the assessment and homework report.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function assessmentReport(Request $request): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        return view('trungtam.giangvien.assessment_report', $this->assessmentReportHandler->getPageData(
            $ctx['is_admin'],
            $ctx['class_ids'],
            $request->query()
        ));
    }

    /**
     * Export the assessment and homework report.
     *
     * @param Request $request
     *
     * @return BinaryFileResponse|RedirectResponse
     */
    public function exportAssessmentReport(Request $request): BinaryFileResponse|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        return $this->assessmentReportHandler->download(
            $ctx['is_admin'],
            $ctx['class_ids'],
            $request->query()
        );
    }

    /**
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function kiemTraTogglePublish(Request $request): RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        $this->gvCenterExamHandler->togglePublishGrade(
            (string)$request->input('type', 'exam'),
            (int)$request->input('id'),
            $ctx['is_admin'],
            $ctx['class_ids']
        );

        return back()->with('flash_message', 'Đã cập nhật trạng thái công bố điểm');
    }

    /**
     * Show exam results.
     *
     * @param Request $request
     * @param string $type
     * @param int $id
     *
     * @return View|RedirectResponse
     */
    public function kiemTraResults(Request $request, string $type, int $id): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        return view(
            'trungtam.giangvien.ket_qua_kiem_tra',
            $this->gvCenterExamHandler->getKiemTraResultsViewData(
                $type,
                $id,
                $ctx['is_admin'],
                $ctx['class_ids'],
                $request->query('class_id') ? (int)$request->query('class_id') : null,
                (string)$request->query('student_search', '')
            )
        );
    }

    /**
     * Show exam submissions.
     *
     * @param Request $request
     * @param int $examId
     *
     * @return View|RedirectResponse
     */
    public function examAttempts(Request $request, int $examId): View|RedirectResponse
    {
        return view(
            'trungtam.giangvien.exam_attempts',
            $this->gvCenterExamHandler->getExamAttemptsPageData(
                $this->guard(),
                $examId,
                $request->query('class_id') ? (int)$request->query('class_id') : null,
                (string)$request->query('student_search', '')
            )
        );
    }

    /**
     * Show one exam submission.
     *
     * @param Request $request
     * @param int $examId
     * @param int $attemptId
     *
     * @return View|RedirectResponse
     */
    public function examAttempt(Request $request, int $examId, int $attemptId): View|RedirectResponse
    {
        return view(
            'trungtam.exam.attempt',
            $this->gvCenterExamHandler->getExamAttemptPageData(
                $this->guard(),
                $examId,
                $attemptId,
                $request->query('from'),
                $request->query('class_id') ? (int)$request->query('class_id') : null
            )
        );
    }

    /**
     * @param Request $request
     * @param int $examId
     * @param int $attemptId
     *
     * @return RedirectResponse
     */
    public function saveExamAttemptGrade(Request $request, int $examId, int $attemptId): RedirectResponse
    {
        $result = $this->gvCenterExamHandler->saveExamAttemptGradeWithContext(
            $this->guard(),
            $examId,
            $attemptId,
            (array)$request->input('manual_grades', []),
            $request->input('teacher_feedback')
        );

        return back()->with($result['flash_key'], $result['message']);
    }

    /**
     * @return View|RedirectResponse
     */
    public function examMarkingList(): View|RedirectResponse
    {
        return view(
            'trungtam.giangvien.cham_thi_exam',
            $this->gvCenterExamHandler->getExamMarkingListPageData($this->guard())
        );
    }

    /**
     * @return View|RedirectResponse
     */
    public function hoSo(): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        return view(
            'trungtam.giangvien.ho_so',
            $this->gvCenterHandler->getProfileViewData($ctx['gv'], $ctx['class_ids'])
        );
    }

    /**
     * @param Request $r
     *
     * @return RedirectResponse
     */
    public function capNhatHoSo(Request $r): RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        $email = (string)session('emailgv');
        $newEmail = $this->gvCenterHandler->updateTeacherProfile($email, $r->all());

        if ($newEmail) {
            session(['emailgv' => $newEmail]);
        }

        return redirect('/gv/center/ho-so')
            ->with('flash_message', 'Đã cập nhật thông tin cá nhân');
    }

    /**
     * @return View|RedirectResponse
     */
    public function baoNghi(): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        return view(
            'trungtam.giangvien.bao_nghi',
            $this->gvCenterHandler->getLeaveViewData($ctx['gv'], $ctx['is_admin'])
        );
    }

    /**
     * Display approved student leave requests for teacher classes.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function studentLeave(Request $request): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        return view(
            CenterTeacherDashboardConstants::VIEW_STUDENT_LEAVE,
            $this->gvCenterHandler->getStudentLeaveViewData(
                $ctx['class_ids'],
                $request->filled('center_lhp_id') ? (int)$request->input('center_lhp_id') : null
            )
        );
    }

    /**
     * Approve a student leave request.
     *
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function studentLeaveApprove(Request $request, int $id): RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        $result = $this->gvCenterHandler->handleApproveStudentLeave($request, $ctx, $id);

        return back()->with($result['flash_key'], $result['message']);
    }

    /**
     * Reject a student leave request.
     *
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function studentLeaveReject(Request $request, int $id): RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        $result = $this->gvCenterHandler->handleRejectStudentLeave($request, $ctx, $id);

        return back()->with($result['flash_key'], $result['message']);
    }

    /**
     * @param Request $r
     *
     * @return RedirectResponse
     */
    public function baoNghiTao(Request $r): RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        $result = $this->gvCenterHandler->handleCreateLeaveRequest(
            $r,
            $ctx,
            session('emailgv')
        );

        if (!empty($result['validation_errors'])) {
            return back()->withErrors($result['validation_errors'])->withInput();
        }

        if (!$result['ok']) {
            return back()->with('flash_error', $result['message'])->withInput();
        }

        return redirect('/gv/center/bao-nghi')
            ->with('flash_message', $result['message']);
    }

    /**
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function baoNghiDuyet(int $id): RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        if (!$this->gvCenterHandler->updateLeaveStatus($id, CenterTeacherLeaveConstants::STATUS_APPROVED)) {
            return back()->with('flash_error', 'Đơn không còn ở trạng thái chờ duyệt.');
        }

        return back()->with('flash_message', 'Đã duyệt');
    }

    /**
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function baoNghiTuChoi(int $id): RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        if (!$this->gvCenterHandler->updateLeaveStatus($id, CenterTeacherLeaveConstants::STATUS_REJECTED)) {
            return back()->with('flash_error', 'Đơn không còn ở trạng thái chờ duyệt.');
        }

        return back()->with('flash_message', 'Đã từ chối');
    }

    /**
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function baoNghiHuy(int $id): RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        $result = $this->gvCenterHandler->handleCancelLeaveRequest($id, $ctx);

        if (!$result['ok']) {
            return back()->with('flash_error', $result['message']);
        }

        return back()->with('flash_message', $result['message']);
    }

    /**
     * @return View|RedirectResponse
     */
    public function thongBao(): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        $data = $this->gvCenterHandler->getNotificationListViewData($ctx);

        if (null === $data) {
            return redirect('/admincp');
        }

        return view(CenterNotificationConstants::VIEW_NOTIFICATION_LIST, $data);
    }

    /**
     * Return recent teacher notifications for the header popup.
     *
     * @return JsonResponse
     */
    public function thongBaoPreview(): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['ok' => false], 401);
        }

        $data = $this->gvCenterHandler->getNotificationListViewData($ctx, 5);

        return response()->json([
            'ok' => true,
            'notifications' => $data['notifications'] ?? [],
            'unreadCount' => $data['unreadCount'] ?? 0,
        ]);
    }

    /**
     * Mark all teacher notifications as read.
     *
     * @return JsonResponse
     */
    public function docTatCaThongBao(): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['ok' => false], 401);
        }

        $this->gvCenterHandler->markAllTeacherNotificationsRead($ctx);

        return response()->json(['ok' => true]);
    }

    /**
     * @param mixed $id
     *
     * @return JsonResponse
     */
    public function docThongBao($id): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['ok' => false], 401);
        }

        $result = $this->gvCenterHandler->handleMarkTeacherNotificationRead($id, $ctx);

        return response()->json(
            ['ok' => $result['ok']],
            $result['status']
        );
    }

    /**
     * Display regulations applicable for teacher accounts.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function quyDinh(Request $request): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        return view(
            'trungtam.giangvien.quy_dinh',
            $this->gvCenterHandler->getQuyDinhViewData($request)
        );
    }

    /**
     * Display question bank for teacher portal.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function nganHangCauHoi(Request $request): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        return view(
            'trungtam.giangvien.ngan_hang_cauhoi',
            $this->gvCenterHandler->getQuestionBankViewData($ctx, $request->all())
        );
    }

    /**
     * Get question bank item detail.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function nganHangCauHoiChiTiet(int $id): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $detail = $this->gvCenterHandler->getQuestionBankDetail($ctx, $id);

        if (!$detail) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy câu hỏi.'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $detail,
            'question' => $detail,
            'children' => [],
        ]);
    }

    /**
     * Store new question bank item.
     *
     * @param Request $request
     *
     * @return JsonResponse|RedirectResponse
     */
    public function nganHangCauHoiThem(Request $request): JsonResponse|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }

            return redirect('/admincp');
        }

        $file = $request->file('question_attachment_file')
            ?: ($request->file('question_bank_extra_file')
            ?: ($request->file('media_file')
            ?: ($request->file('file_dinh_kem')
            ?: $request->file('file'))));

        $result = $this->gvCenterHandler->storeQuestionBankItem(
            $ctx,
            $request->all(),
            $file
        );

        if ($result['success']) {
            session()->flash('flash_message', $result['message']);
        }

        if ($request->ajax() || $request->wantsJson()) {
            $result['status'] = $result['success'] ? 'success' : 'error';

            return response()->json($result, $result['success'] ? 200 : 422);
        }

        return redirect()->route('center.gv.questionbank')->with(
            $result['success'] ? 'flash_message' : 'flash_error',
            $result['message']
        );
    }

    /**
     * Update question bank item.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse|RedirectResponse
     */
    public function nganHangCauHoiSua(Request $request, int $id): JsonResponse|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }

            return redirect('/admincp');
        }

        $file = $request->file('question_attachment_file')
            ?: ($request->file('question_bank_extra_file')
            ?: ($request->file('media_file')
            ?: ($request->file('file_dinh_kem')
            ?: $request->file('file'))));

        $result = $this->gvCenterHandler->updateQuestionBankItem(
            $ctx,
            $id,
            $request->all(),
            $file
        );

        if ($result['success']) {
            session()->flash('flash_message', $result['message']);
        }

        if ($request->ajax() || $request->wantsJson()) {
            $result['status'] = $result['success'] ? 'success' : 'error';

            return response()->json($result, $result['success'] ? 200 : 422);
        }

        return redirect()->route('center.gv.questionbank')->with(
            $result['success'] ? 'flash_message' : 'flash_error',
            $result['message']
        );
    }

    /**
     * Delete question bank item.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse|RedirectResponse
     */
    public function nganHangCauHoiXoa(Request $request, int $id): JsonResponse|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }

            return redirect('/admincp');
        }

        $result = $this->gvCenterHandler->deleteQuestionBankItem($ctx, $id);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json($result, $result['success'] ? 200 : 422);
        }

        return redirect()->route('center.gv.questionbank')->with(
            $result['success'] ? 'flash_message' : 'flash_error',
            $result['message']
        );
    }

    /**
     * Get question group detail for teacher portal.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function nganHangCauHoiNhomChiTiet(int $id): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $detail = $this->gvCenterHandler->getQuestionGroupDetail($ctx, $id);

        if (!$detail) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy nhóm câu hỏi hoặc bạn không có quyền xem.'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $detail,
        ]);
    }

    /**
     * Store new question group for teacher portal.
     *
     * @param Request $request
     *
     * @return JsonResponse|RedirectResponse
     */
    public function nganHangCauHoiNhomThem(Request $request): JsonResponse|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }

            return redirect('/admincp');
        }

        $file = $request->file('file_dinh_kem') ?: $request->file('group_attachment_file');
        $result = $this->gvCenterHandler->storeQuestionGroup($ctx, $request->all(), $file);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json($result, $result['success'] ? 200 : 422);
        }

        return redirect()->route('center.gv.questionbank', ['tab' => 'group'])->with(
            $result['success'] ? 'flash_message' : 'flash_error',
            $result['message']
        );
    }

    /**
     * Update question group for teacher portal.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse|RedirectResponse
     */
    public function nganHangCauHoiNhomSua(Request $request, int $id): JsonResponse|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }

            return redirect('/admincp');
        }

        $file = $request->file('file_dinh_kem') ?: $request->file('group_attachment_file');
        $result = $this->gvCenterHandler->updateQuestionGroup($ctx, $id, $request->all(), $file);

        if ($request->ajax() || $request->wantsJson()) {
            $status = $result['success'] ? 200 : (isset($result['forbidden']) && $result['forbidden'] ? 403 : 422);

            return response()->json($result, $status);
        }

        return redirect()->route('center.gv.questionbank', ['tab' => 'group'])->with(
            $result['success'] ? 'flash_message' : 'flash_error',
            $result['message']
        );
    }

    /**
     * Delete question group for teacher portal.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse|RedirectResponse
     */
    public function nganHangCauHoiNhomXoa(Request $request, int $id): JsonResponse|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }

            return redirect('/admincp');
        }

        $result = $this->gvCenterHandler->deleteQuestionGroup($ctx, $id);

        if ($request->ajax() || $request->wantsJson()) {
            $status = $result['success'] ? 200 : (isset($result['forbidden']) && $result['forbidden'] ? 403 : 422);

            return response()->json($result, $status);
        }

        return redirect()->route('center.gv.questionbank', ['tab' => 'group'])->with(
            $result['success'] ? 'flash_message' : 'flash_error',
            $result['message']
        );
    }

    /**
     * Quick create category for question bank.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function danhMucThemNhanh(Request $request): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'ten' => 'required|string|max:255',
            'loai' => 'nullable|string|max:100',
            'mo_ta' => 'nullable|string',
        ]);

        return response()->json($this->gvCenterHandler->danhMucThemNhanh($ctx, $validated));
    }

    /**
     * Show form to create question group.
     *
     * @return View|RedirectResponse
     */
    public function nganHangCauHoiNhomThemForm(): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        $data = $this->gvCenterHandler->getGroupCreateViewData($ctx);

        if (!$data) {
            return redirect()->route('center.gv.questionbank', ['tab' => 'group'])->with(
                'flash_error',
                'Giáo viên chỉ có quyền xem, không có quyền tạo nhóm câu hỏi.'
            );
        }

        return view('trungtam.questionbank.group_create', $data);
    }

    /**
     * Show form to edit question group.
     *
     * @param int $id
     *
     * @return View|RedirectResponse
     */
    public function nganHangCauHoiNhomSuaForm(int $id): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        $data = $this->gvCenterHandler->getGroupEditViewData($ctx, $id);

        if (!$data) {
            return redirect()->route('center.gv.questionbank', ['tab' => 'group'])->with(
                'flash_error',
                'Giáo viên chỉ có quyền xem, không có quyền chỉnh sửa nhóm câu hỏi.'
            );
        }

        return view('trungtam.questionbank.group_edit', $data);
    }

    /**
     * Search standalone bank questions for a question group.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function searchBankQuestionsForGroup(Request $request): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return response()->json(
            $this->gvCenterHandler->searchBankQuestionsForGroup($ctx, $request)
        );
    }

    /**
     * Preview bank questions for a question group.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function previewBankQuestionsForGroup(Request $request): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:50'],
            'ids.*' => ['required', 'integer', 'min:1'],
        ]);

        return response()->json([
            'questions' => $this->gvCenterHandler->previewBankQuestionsForGroup($ctx, $validated['ids']),
        ]);
    }

    /**
     * Search source groups for a question group.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function searchSourceGroupsForGroup(Request $request): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return response()->json(
            $this->gvCenterHandler->searchSourceGroupsForGroup($ctx, $request)
        );
    }

    /**
     * Get items in a source group for picker.
     *
     * @param Request $request
     * @param int $groupId
     *
     * @return JsonResponse
     */
    public function sourceGroupItemsForGroup(Request $request, int $groupId): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return response()->json(
            $this->gvCenterHandler->sourceGroupItemsForGroup($ctx, $groupId)
        );
    }

    /**
     * Preview group items for a question group.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function previewGroupItemsForGroup(Request $request): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'source_group_id' => ['nullable', 'integer', 'min:1'],
            'group_id' => ['nullable', 'integer', 'min:1'],
            'ids' => ['required', 'array', 'min:1', 'max:50'],
            'ids.*' => ['required', 'integer', 'min:1'],
        ]);

        $sourceGroupId = (int)($validated['source_group_id'] ?? ($validated['group_id'] ?? 0));

        if ($sourceGroupId < 1) {
            return response()->json(['message' => 'Vui lòng chọn nhóm nguồn hợp lệ.'], 422);
        }

        return response()->json([
            'questions' => $this->gvCenterHandler->previewGroupItemsForGroup(
                $ctx,
                $sourceGroupId,
                $validated['ids']
            ),
        ]);
    }

    /**
     * Preview single questions spreadsheet.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function previewImportQuestions(Request $request): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        try {
            return response()->json($this->gvCenterHandler->previewImportQuestions($ctx, $request));
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }
    }

    /**
     * Review edited import questions.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function reviewImportQuestions(Request $request): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        try {
            return response()->json($this->gvCenterHandler->reviewImportQuestions($ctx, $request));
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }
    }

    /**
     * Import single questions.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function importQuestions(Request $request): JsonResponse
    {
        if (!($ctx = $this->guard())) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        try {
            $result = $this->gvCenterHandler->importQuestions($ctx, $request);
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if ($result['imported'] > 0) {
            session()->flash(
                'flash_message',
                'Import thành công ' . $result['imported'] . ' câu hỏi vào ngân hàng câu hỏi.'
            );
        }

        return response()->json($result, $result['imported'] > 0 ? 200 : 422);
    }

    /**
     * Download question group import template.
     *
     * @return BinaryFileResponse|RedirectResponse
     */
    public function nganHangCauHoiNhomFileMauImport(): BinaryFileResponse|RedirectResponse
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        return $this->gvCenterHandler->downloadGroupImportTemplate();
    }

    /**
     * Import question group from spreadsheet.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function nganHangCauHoiNhomImport(Request $request): RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect('/admincp');
        }

        try {
            $result = $this->gvCenterHandler->importQuestionGroup($ctx, $request);
        } catch (InvalidArgumentException $exception) {
            $message = trim((string)$exception->getMessage());

            return redirect()->route('center.gv.questionbank', ['tab' => 'group'])
                ->withInput($request->except('file'))
                ->withErrors(preg_split('/\r\n|\r|\n/', $message) ?: ['File import chưa hợp lệ.']);
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('center.gv.questionbank', ['tab' => 'group'])
                ->withInput($request->except('file'))
                ->withErrors(['Không thể import file lúc này. Vui lòng thử lại.']);
        }

        return redirect()->route('center.gv.questionbank', ['tab' => 'group'])
            ->with('question_group_import_result', $result);
    }

    /**
     * Guard route and get context.
     *
     * @return array|false
     */
    private function guard(): array|false
    {
        return $this->gvCenterHandler->getGuardContext();
    }
}
